<?php

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Paulina\Booking\Exceptions\BillableNotFoundException;
use Paulina\Booking\Exceptions\InvalidJournalException;
use Paulina\Booking\Exceptions\OutOfStockException;
use Paulina\Booking\Exceptions\CalcMismatchException;
use Paulina\Promotion\Exceptions\PromotionNotApplicableException;
use Paulina\Schedule\Exceptions\InvalidWorkHoursException;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        apiPrefix: 'api',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->statefulApi();
        $middleware->api([\App\Http\Middleware\TeamsPermission::class]);
        $middleware->web([\App\Http\Middleware\TeamsPermission::class]);
        $middleware->alias([
            'role' => \Spatie\Permission\Middlewares\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middlewares\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middlewares\RoleOrPermissionMiddleware::class,
        ]);
        $middleware->redirectTo(users: '/api/user/profile');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Throwable $e, Request $request) {
            $UNIQUE_VIOLATION = 23505;
            $CONNECTION_FAILURE = 7;   //Error class is 08
            //TODO improve renderer
            if ($request->wantsJson()) {
                //ModelNotFoundException is never rendered because it is already mapped.
                switch ($e) {
                    case $e instanceof NotFoundHttpException:
                        return response()->json(['error' => $e->getMessage()], 404);
                    case $e instanceof AuthenticationException:
                        return response()->json(['error' => 'Unauthenticated or already logged in'], 405);
                    case $e instanceof AuthorizationException:
                    case $e instanceof UnauthorizedException:
                        return response()->json(['error' => $e->getMessage()], 401);
                    case $e instanceof QueryException:
                        $messages['message'] = $e->getMessage();
                        if ($e->getCode() === $UNIQUE_VIOLATION) {
                            //$messages
                        }
                        if ($e->getCode() === $CONNECTION_FAILURE) {
                            $messages['message'] = 'Database is currently unavailable.';
                        }
                        return response()->json($messages, 422);
                    case $e instanceof InvalidWorkHoursException:
                    case $e instanceof BillableNotFoundException:
                    case $e instanceof InvalidJournalException:
                    case $e instanceof OutOfStockException:
                    case $e instanceof CalcMismatchException:
                    case $e instanceof PromotionNotApplicableException:
                        return response()->json(['message' => $e->getMessage()], $e->getCode());
                    case $e instanceof ValidationException:
                        $validationMessages['message'] = $e->getMessage();
                        foreach ($e->errors() as $field => $messages) {
                            $validationMessages['errors'][$field] = $messages[0];
                        }
                        return response()->json($validationMessages, $e->status);
                    default:
                        //return response()->json($e->getMessage(), 500);
                        return null;
                }
            }
        });
    })->create();
