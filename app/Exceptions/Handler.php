<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Paulina\Booking\Exceptions\BillableNotFoundException;
use Paulina\Booking\Exceptions\InvalidJournalException;
use Paulina\Booking\Exceptions\OutOfStockException;
use Paulina\Booking\Exceptions\CalcMismatchException;
use Paulina\Promotion\Exceptions\PromotionNotApplicableException;
use Paulina\Schedule\Exceptions\InvalidWorkHoursException;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

/**
 * Class Handler
 * @package App\Exceptions
 * @author Abdul Wadood
 */
class Handler extends ExceptionHandler
{
    private const UNIQUE_VIOLATION = 23505;
    private const CONNECTION_FAILURE = 7;   //Error class is 08

    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        /**
         * Custom exceptions uses a coding scheme. If exception belongs to 
         * validation then exception code is between 423 and 429. Other
         * system level exception codes ranges between 430 and 499.
         */
        $this->renderable(function (Throwable $e, $request) {
            if ($request->wantsJson()) {
                //ModelNotFoundException is never rendered because it is already mapped.
                switch ($e) {
                    case $e instanceof NotFoundHttpException:
                        return response()->json(['error' => $e->getMessage()], 404);
                    case $e instanceof AuthenticationException:
                    case $e instanceof AuthorizationException:
                    case $e instanceof UnauthorizedException:
                        return response()->json(['error' => $e->getMessage()], 401);
                    case $e instanceof QueryException:
                        $messages['message'] = $e->getMessage();
                        if ($e->getCode() === self::UNIQUE_VIOLATION) {
                            //$messages
                        }
                        if ($e->getCode() === self::CONNECTION_FAILURE) {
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
    }
}
