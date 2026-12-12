<?php

use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            HandleInertiaRequests::class,
        ]);

        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo('/admin/posts');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api', 'api/*') || $request->expectsJson(),
        );

        // Error pages with the blog's own look, outside local development...
        $exceptions->respond(function (Response $response, Throwable $exception, Request $request) {
            $status = $response->getStatusCode();

            if ($status === 419) {
                return back()->with('status', 'The page expired. Please try again.');
            }

            if (app()->environment(['local', 'testing']) || ! in_array($status, [403, 404, 500, 503], true)) {
                return $response;
            }

            return Inertia::render('error', [
                'error' => [
                    'status' => $status,
                    'message' => match ($status) {
                        403 => 'Forbidden',
                        404 => 'Not Found',
                        503 => 'Service Unavailable',
                        default => 'Server Error',
                    },
                ],
            ])->toResponse($request)->setStatusCode($status);
        });
    })->create();
