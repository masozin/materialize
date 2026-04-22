<?php

use Illuminate\Foundation\Application;
use App\Http\Middleware\LocaleMiddleware;
use App\Http\Middleware\SemesterSessionMiddleware;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
  ->withRouting(
    web: __DIR__ . '/../routes/web.php',
    commands: __DIR__ . '/../routes/console.php',
    health: '/up',
  )
  ->withMiddleware(function (Middleware $middleware) {
    $middleware->web(append: [
      LocaleMiddleware::class,
      SemesterSessionMiddleware::class
    ]);
    $middleware->alias([
      'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
      'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
      'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
      'semester.session' => \App\Http\Middleware\SemesterSessionMiddleware::class,
      'semester.lock' => \App\Http\Middleware\CheckSemesterLock::class,
      'fitur' => \App\Http\Middleware\CheckFitur::class,
    ]);
  })
  ->withExceptions(function (Exceptions $exceptions) {
    //
  })->create();
