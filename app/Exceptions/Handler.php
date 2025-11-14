<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use App\Helpers\ApiResponse;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return ApiResponse::error('Unauthenticated', 401);
        }

        return redirect()->guest(route('login'));
    }

    public function render($request, Throwable $exception)
    {
        if ($exception instanceof ValidationException) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return ApiResponse::error(
                    $exception->validator->errors()->first(),
                    422,
                    $exception->errors()
                );
            }
        }

        if ($exception instanceof AuthorizationException) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return ApiResponse::error($exception->getMessage() ?: 'Forbidden', 403);
            }
        }

        if ($exception instanceof NotFoundHttpException) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return ApiResponse::error('Resource not found', 404);
            }
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return ApiResponse::error(
                $exception->getMessage() ?: 'Server Error',
                method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : 500
            );
        }

        return parent::render($request, $exception);
    }
}
