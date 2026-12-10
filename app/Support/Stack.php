<?php

namespace App\Support;

use Illuminate\Foundation\Application;

/**
 * What is serving the request: shown in the footer and in the admin's Runtime card.
 */
class Stack
{
    /**
     * Requests this PHP process has described so far: always 1 on PHP-FPM, which starts
     * from nothing at every request; it keeps growing on Octane, which stays in memory...
     */
    private static int $served = 0;

    /**
     * @return array{name: string, tagline: string, repository: string, benchmark: bool, details: list<array{label: string, value: string}>}
     */
    public static function describe(): array
    {
        return [
            ...config('blog.stack'),
            'details' => [
                ['label' => 'Framework', 'value' => 'Laravel '.Application::VERSION],
                ['label' => 'Runtime', 'value' => 'PHP '.PHP_VERSION],
                ['label' => 'Server', 'value' => self::server()],
                ['label' => 'Process', 'value' => 'PID '.getmypid().' · request #'.++self::$served],
                ['label' => 'JIT', 'value' => self::jit()],
                ['label' => 'Database', 'value' => 'MariaDB'],
            ],
        ];
    }

    public static function server(): string
    {
        return match (PHP_SAPI) {
            'fpm-fcgi' => 'PHP-FPM',
            'frankenphp' => 'Octane · FrankenPHP',
            'cli', 'cli-server' => isset($_SERVER['LARAVEL_OCTANE']) ? 'Octane' : 'CLI',
            default => PHP_SAPI,
        };
    }

    public static function jit(): string
    {
        $status = function_exists('opcache_get_status') ? @opcache_get_status(false) : false;
        $jit = is_array($status) ? ($status['jit'] ?? null) : null;

        if (! is_array($jit) || ! ($jit['enabled'] ?? false)) {
            return 'Off';
        }

        $mode = (string) ini_get('opcache.jit');

        return ($jit['on'] ?? false) ? "On ({$mode})" : 'Enabled, not running';
    }
}
