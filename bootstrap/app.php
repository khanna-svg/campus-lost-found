<?php

use App\Http\Middleware\EnsurePasswordIsChanged;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\EnsureUserIsActive;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        $middleware->trustProxies(at: '*');

        $middleware->validateCsrfTokens(except: [
            'login',
            'logout',
        ]);

        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);

        $middleware->alias([
            'role' => EnsureRole::class,
            'active' => EnsureUserIsActive::class,
            'password.changed' => EnsurePasswordIsChanged::class,
        ]);

        $middleware->redirectUsersTo(fn (Request $request) => route('home'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, $request) {
            return redirect()->route('login')->withErrors([
                'email' => 'Your session expired. Please sign in again.',
            ]);
        });
    })->create();

if (
    isset($_ENV['VERCEL']) ||
    getenv('VERCEL') ||
    isset($_SERVER['VERCEL']) ||
    getenv('APP_SERVERLESS') === 'true'
) {
    $storage = '/tmp/storage';

    foreach (['app', 'framework/cache', 'framework/sessions', 'framework/views', 'logs'] as $dir) {
        if (! is_dir("{$storage}/{$dir}")) {
            @mkdir("{$storage}/{$dir}", 0755, true);
        }
    }

    $app->useStoragePath($storage);
}

return $app;

