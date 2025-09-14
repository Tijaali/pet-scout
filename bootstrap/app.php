<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->appendToGroup('api', \App\Http\Middleware\ForceJson::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->shouldRenderJsonWhen(function ($request) {
            return $request->is('api/*') || $request->wantsJson();
        });

        // 422 Validation
        $exceptions->render(function (\Illuminate\Validation\ValidationException $e, $request) {
            return response()->json([
                'ok'      => false,
                'code'    => 'VALIDATION_FAILED',
                'message' => 'The given data was invalid.',
                'errors'  => $e->errors(),
            ], 422);
        });

        // 401 Unauth (if you ever use auth on API)
        $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, $request) {
            return response()->json([
                'ok'      => false,
                'code'    => 'UNAUTHORIZED',
                'message' => $e->getMessage() ?: 'Unauthorized.',
            ], 401);
        });

        // 404 Model not found
        $exceptions->render(function (\Illuminate\Database\Eloquent\ModelNotFoundException $e, $request) {
            return response()->json([
                'ok'      => false,
                'code'    => 'NOT_FOUND',
                'message' => 'Resource not found.',
            ], 404);
        });

        // 403/404/405/429 … any HttpException with a status code
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e, $request) {
            $status = $e->getStatusCode();
            $map = [
                403 => ['FORBIDDEN', 'Forbidden.'],
                404 => ['NOT_FOUND', 'Not found.'],
                405 => ['METHOD_NOT_ALLOWED', 'Method not allowed.'],
                429 => ['RATE_LIMITED', 'Too many requests.'],
            ];
            [$code, $msg] = $map[$status] ?? ['HTTP_ERROR', $e->getMessage() ?: 'HTTP error.'];
            return response()->json([
                'ok'      => false,
                'code'    => $code,
                'message' => $msg,
            ], $status);
        });

        // CSRF (if someone hits web routes by mistake)
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, $request) {
            return response()->json([
                'ok'      => false,
                'code'    => 'CSRF_TOKEN_MISMATCH',
                'message' => 'CSRF token mismatch.',
            ], 419);
        });

        // Catch-all 500
        $exceptions->render(function (\Throwable $e, $request) {
            $payload = [
                'ok'      => false,
                'code'    => 'INTERNAL_ERROR',
                'message' => 'Something went wrong.',
            ];
            if (config('app.debug')) {
                $payload['exception'] = class_basename($e);
                $payload['hint']      = $e->getMessage();
            }
            return response()->json($payload, 500);
        });
    })->create();
