<div align="center">

<a href="https://cipi.sh">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="https://cipi.sh/brand/cipi-logo-dark.svg">
    <img src="https://cipi.sh/brand/cipi-logo.svg" alt="Cipi" height="48">
  </picture>
</a>

# Cipi Blog · Laravel PHP

**A small blog with an admin area, built on [Laravel 13](https://laravel.com) and PHP-FPM, deployed by [Cipi](https://cipi.sh) on your own Ubuntu VPS.**

Zero-downtime releases, MariaDB, a queue worker and the scheduler — the classic Laravel setup, with nothing to install in the app.

</div>

---

## The same blog, eight stacks

This repository is one of eight editions of the **same application**: the same pages, the same [shadcn/ui](https://ui.shadcn.com) look, the same demo posts and — where there is an admin area — the same admin account. Each is built on a different stack and deployed by [Cipi](https://cipi.sh) on a plain Ubuntu VPS.

| Edition | Stack | What it shows |
| --- | --- | --- |
| **[laravel-php](https://github.com/cipi-sh/laravel-php)** | **Laravel · PHP-FPM** | **The classic: zero-downtime releases, queue, scheduler** |
| [laravel-octane](https://github.com/cipi-sh/laravel-octane) | Laravel · Octane on FrankenPHP | An app kept in memory, with PHP-FPM as a safety net |
| [laravel-jit](https://github.com/cipi-sh/laravel-jit) | Laravel · PHP JIT | The JIT turned on for one app, with a CPU benchmark |
| [laravel-rust](https://github.com/cipi-sh/laravel-rust) | Laravel for Rust | A compiled binary, switched blue/green |
| [laravel-go](https://github.com/cipi-sh/laravel-go) | Laravel for Go | A compiled binary, switched blue/green |
| [symfony](https://github.com/cipi-sh/symfony) | Symfony | Doctrine migrations, Messenger, zero-downtime releases |
| [wordpress](https://github.com/cipi-sh/wordpress) | WordPress (Bedrock) | WordPress from Git, with the Cipi page cache |
| [node-ssr](https://github.com/cipi-sh/node-ssr) | Next.js (SSR) | A Node server, blue/green, with a seeder |

## What's inside

- **Public blog** — the home page with published posts (9 per page), and a page for each post at `/posts/{slug}`.
- **Admin area** at `/admin/posts` — sign in, see how many posts are published and how many are drafts, create, edit, publish, unpublish and delete posts. Drafts are never public.
- **The runtime on screen** — the footer of every page and the *Runtime* card of the admin say what is serving the request: Laravel and PHP versions, PHP-FPM, whether the JIT is on.
- **Stack** — Laravel 13 on PHP 8.6 with PHP-FPM, [Inertia](https://inertiajs.com) v3 + React 19 + TypeScript, Tailwind CSS v4 with [shadcn/ui](https://ui.shadcn.com) components, MariaDB.
- **Tests** — feature tests in `tests/Feature` (PHPUnit), run against MariaDB in CI.
- **Server settings in Git** — [`cipi.yml`](cipi.yml): the PHP version and its settings, the queue worker, the scheduler, the asset build.
- **CI/CD** — [`.github/workflows/deploy.yml`](.github/workflows/deploy.yml): tests on every push and pull request, deploy to your Cipi server from `main`.

### The demo account

The seeder creates one admin user:

| Email | Password |
| --- | --- |
| `demo@cipi.sh` | `Demo[123]@_CiPi!!!` |

> [!CAUTION]
> This password is public: it is written in this README. On a server reachable from the internet, change it right after seeding (see [Change the demo password](#change-the-demo-password)), or the admin area is everybody's.

---

## Run it on your computer

### What you need

| Tool | Version |
| --- | --- |
| PHP | 8.6 or newer, with `pdo_mysql`, `mbstring`, `intl` |
| Composer | 2 |
| Node.js | 22.18+ or 24 |
| MariaDB | 10.11+ (or MySQL 8) |

### Step by step

```bash
# 1. Get the code
git clone https://github.com/cipi-sh/laravel-php.git cipi-blog
cd cipi-blog

# 2. Create a database
mysql -u root -p -e "CREATE DATABASE blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"

# 3. Install and configure
composer install
cp .env.example .env              # then set DB_USERNAME and DB_PASSWORD
php artisan key:generate

# 4. Tables and demo data
php artisan migrate
php artisan db:seed

# 5. Frontend
npm install
npm run build                     # or `npm run dev` while you work on it

# 6. Start
php artisan serve
```

Open <http://localhost:8000> for the blog and <http://localhost:8000/login> for the admin. `composer run setup` does steps 3 to 5 in one go.

### Useful commands

```bash
php artisan test                  # the feature tests
vendor/bin/pint                   # format PHP
npm run types:check               # TypeScript
npm run check                     # lint and format the frontend
php artisan migrate:fresh --seed  # start the database over, with the demo data
php artisan user:password demo@cipi.sh   # set a new password (asks for it)
```

---

## Deploy it with Cipi

This takes a fresh Ubuntu VPS to a live blog with HTTPS. Commands that start with `sudo cipi` run **on the server**, over SSH.

### 1. A server with Cipi

You need a fresh **Ubuntu 24.04 or 26.04** server (a real VM, not a container), ports 22, 80 and 443 open, and a domain whose `A` record points at it.

```bash
ssh root@your-server
wget -O - https://cipi.sh/setup.sh | bash
```

The install takes about ten minutes. From then on, connect as the `cipi` user and run every command with `sudo cipi …` ([installation guide](https://cipi.sh/docs/installation)).

### 2. Create the app

Point `blog.example.com` (your domain) at the server, then:

```bash
sudo cipi app create --user=blog --domain=blog.example.com \
    --repository=https://github.com/cipi-sh/laravel-php.git --php=8.6 \
    --node-build='npm ci && npm run build'
```

| Flag | Why |
| --- | --- |
| *(no type flag)* | Laravel is the default app type: PHP-FPM, zero-downtime releases, queue worker, scheduler |
| `--user=blog` | The app's name and its Linux user |
| `--domain` | The domain Nginx answers on; it becomes `APP_URL` |
| `--repository` | This repository. A public repository given by its `https://` address needs no deploy key. For your fork, use its SSH address (`git@github.com:you/laravel-php.git`) and add the deploy key Cipi prints (`sudo cipi deploy blog --key`) as a read-only key |
| `--php=8.6` | The PHP the app runs on, the version `composer.json` asks for (8.6 or newer). Servers installed with Cipi 5.9.1 or later have it as their default; on an older one, `sudo cipi php install 8.6` first |
| `--node-build` | The frontend build, run in every release before it goes live |

Cipi creates the Linux user, a PHP-FPM pool of its own, a MariaDB database and user, a Valkey instance, the vhost, a queue worker, the scheduler's cron line and `~/shared/.env` with `APP_KEY`, `APP_URL`, `DB_*` already filled in.

**Save the summary**: the database password is shown once.

### 3. Deploy

```bash
sudo cipi deploy blog
```

What happens, in a new folder `~/releases/N` while the live release keeps serving:

1. **Clone** the commit, link the shared `.env` and `storage/`.
2. **Composer** — `composer install --no-dev --optimize-autoloader`.
3. **Assets** — `npm ci && npm run build`.
4. **Migrate** — `php artisan migrate --force`.
5. **Optimize** — config, routes, views and events cached.
6. **Switch** — `current` points at the new release in one step; PHP-FPM and the queue worker pick it up.

If any step fails, nothing is switched: the old release is still live.

### 4. HTTPS

```bash
sudo cipi ssl install blog
```

### 5. Load the demo data

```bash
sudo cipi app artisan blog db:seed --force
```

The seeder creates the demo account and the posts. It can run again at any time: it restores the demo posts, keeps the posts you added and leaves the account's password as it is.

Open `https://blog.example.com` — and `https://blog.example.com/login` to sign in.

### 6. Change the demo password

The app has an artisan command for it. As the app's user, so it can ask for the password without echoing it:

```bash
sudo su - blog
cd ~/current && php artisan user:password demo@cipi.sh     # asks for the new password
exit
```

From a script, `sudo cipi app artisan blog user:password demo@cipi.sh --password='…'` does the same in one line (the password then ends up in the shell history).

### 7. Server settings from `cipi.yml`

[`cipi.yml`](cipi.yml) keeps this app's server settings in Git: the PHP version (8.6) and settings of the app, one queue worker, the scheduler, migrations and caches at every deploy, a database snapshot before each deploy and the frontend build.

```bash
sudo cipi yml validate blog
sudo cipi yml plan blog      # shows what would change
sudo cipi yml apply blog     # applies it, all or nothing
sudo cipi yml auto blog on   # from now on, after every successful deploy
```

To have Cipi probe `/up` every five minutes and roll back an unhealthy release by itself, uncomment the `health:` block with your domain.

---

## Deploy from GitHub Actions

[`.github/workflows/deploy.yml`](.github/workflows/deploy.yml) runs the tests on every push and pull request, and deploys `main` to your Cipi server once they pass:

| Job | When | What |
| --- | --- | --- |
| **PHP** | every push and pull request | `composer install`, `pint --test`, `php artisan test` against a MariaDB service |
| **Frontend** | every push and pull request | `npm ci`, TypeScript, lint and format |
| **Deploy with Cipi** | pushes to `main` (and *Run workflow*), after the tests | asks your server to deploy, checks the health URL, rolls back if the new release does not answer |

The deploy job is **skipped until you configure it**, so forks and pull requests stay green. The server still does the build: CI gives the order and waits for the result. The script it runs is [`.github/cipi-deploy.sh`](.github/cipi-deploy.sh).

### 1. Choose how CI reaches the server

| | API (recommended) | SSH |
| --- | --- | --- |
| The secret can | deploy, roll back, read the status — nothing else | run any `cipi` command as root |
| Server needs | the Cipi API installed on a domain of its own | port 22 open to GitHub's runners |
| Waits for the result | yes (polls the deploy job) | yes |

### 2a. Set it up with the API

On the server, once. The API is a separate app on its own domain: point `api.example.com` at the server first.

```bash
sudo cipi api api.example.com
```

Create a token that can only deploy:

```bash
sudo cipi api token create --name=github-blog --abilities=deploy-manage --expires=2027-12-31
```

The token is shown once. In GitHub, open the repository → **Settings → Secrets and variables → Actions**:

| Kind | Name | Value |
| --- | --- | --- |
| Secret | `CIPI_API_URL` | `https://api.example.com` |
| Secret | `CIPI_API_TOKEN` | the token |
| Variable | `CIPI_APP` | `blog` |
| Variable | `HEALTH_URL` | `https://blog.example.com/up` |

If the API is limited by IP (`sudo cipi api ip-whitelist`), remember that GitHub's hosted runners change address at every run.

### 2b. Or set it up with SSH

On your computer, make a key used only by CI and authorize it on the server:

```bash
ssh-keygen -t ed25519 -C "github-blog" -f ./ci_deploy -N ""
ssh cipi@your-server "sudo cipi ssh add '$(cat ./ci_deploy.pub)'"
ssh-keyscan -t ed25519 your-server        # → SERVER_KNOWN_HOSTS
```

| Kind | Name | Value |
| --- | --- | --- |
| Secret | `SERVER_HOST` | the server's IP or hostname |
| Secret | `SERVER_SSH_KEY` | the whole content of `./ci_deploy` |
| Secret | `SERVER_KNOWN_HOSTS` | the `ssh-keyscan` line (check its fingerprint against the server's) |
| Variable | `CIPI_DEPLOY_VIA` | `ssh` |
| Variable | `CIPI_APP` | `blog` |
| Variable | `HEALTH_URL` | `https://blog.example.com/up` |

Then delete `./ci_deploy` and `./ci_deploy.pub` from your computer.

### 3. Optional settings

| Variable | Default | Meaning |
| --- | --- | --- |
| `CIPI_DEPLOY_VIA` | `api` | `api` or `ssh` |
| `CIPI_DEPLOY_TIMEOUT` | `20` | Minutes to wait for the deploy over the API. |

The job runs in the GitHub **environment** `production`: under **Settings → Environments → production** you can require a reviewer before each deploy, or keep the secrets there instead of at repository level.

### 4. One trigger per app

Cipi also deploys on `git push` through its own webhook. With the pipeline in charge, turn that off, or every push deploys twice (and the second deploy hits the lock):

```bash
sudo cipi app webhook auto blog off
```

If you turn on `rollback_on_unhealthy` in `cipi.yml`, Cipi rolls back an unhealthy release by itself: the pipeline then turns red without a second rollback being needed.

### 5. Try it

Push a commit to `main` and open the **Actions** tab: *PHP* and *Frontend* run first, then *Deploy with Cipi*. On the server:

```bash
sudo cipi deploy blog --status     # running, queued or idle
sudo cipi deploy blog --audit      # who deployed what, from where
```

If you'd rather deploy on every push **without** tests, skip this section: the Cipi webhook does it ([auto-deploy](https://cipi.sh/docs/auto-deploy)).

---

## Everyday operations

```bash
sudo cipi app show blog               # everything about the app
sudo cipi app status blog             # scheduler, workers, database, .env problems
sudo cipi app env blog                # edit ~/shared/.env
sudo cipi deploy blog --rollback      # back to the previous release
sudo cipi app artisan blog migrate:status
sudo cipi app artisan blog queue:failed
sudo cipi app logs blog --type=app    # storage/logs
sudo cipi app logs blog --type=deploy
sudo cipi cache blog on               # Nginx page cache for anonymous visitors
```

A rollback moves the code back, not the database: write migrations that the previous release can still run on.

## Where things are

```text
app/
├── Http/Controllers/BlogController.php         # home and post pages
├── Http/Controllers/Auth/SessionController.php # sign in (rate limited), sign out
├── Http/Controllers/Admin/PostController.php   # admin CRUD
├── Http/Middleware/HandleInertiaRequests.php   # shared props: user, flash, stack
├── Http/Requests/PostRequest.php               # validation
├── Models/Post.php                             # published scope, unique slugs
└── Support/Stack.php                           # what the footer says about the runtime
bootstrap/app.php                               # middleware, error pages
config/blog.php                                 # the edition's name and tagline
database/migrations/                            # users, cache, jobs, posts
database/seeders/DatabaseSeeder.php             # demo account and posts
database/data/posts.json                        # the demo posts, the same in every edition
resources/js/                                   # Inertia pages and shadcn/ui components
routes/web.php, routes/console.php              # routes, user:password
tests/Feature/                                  # feature tests
cipi.yml                                        # server settings
.github/workflows/deploy.yml                    # CI/CD
```

## Troubleshooting

| Problem | Fix |
| --- | --- |
| `Vite manifest not found` | The asset build did not run: `sudo cipi app edit blog --node-build='npm ci && npm run build'` (or `node_build` in `cipi.yml`), then deploy |
| `419 Page Expired` after a long pause | The session expired: the page tells you to try again |
| `SQLSTATE[HY000] [1045] Access denied` | Check `DB_*` in `sudo cipi app env blog`; a new password: `sudo cipi db password blog` |
| The admin redirects to `/login` in a loop | `APP_URL` must match the domain you use: `sudo cipi app env blog` |
| The CI deploy job is skipped | The variable `CIPI_APP` is missing, or the push is not on `main` |
| CI: `401` from the API | The token expired or lacks `deploy-manage`: `sudo cipi api token list` |

More: [Laravel on a VPS in 15 minutes](https://cipi.sh/guides/deploy-laravel-ubuntu-vps) · [cipi.yml](https://cipi.sh/docs/yml) · [CI pipelines](https://cipi.sh/docs/ci-pipelines).

## License

MIT. Built on the [Laravel skeleton](https://github.com/laravel/laravel) (MIT). [Cipi](https://cipi.sh) is free and open source under the MIT license — made in Italy by [Andrea Pollastri](https://web.ap.it).
