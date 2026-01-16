<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Response;
use Illuminate\Http\Exceptions\HttpResponseException;

use Illuminate\Validation\ValidationException;

use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }
    public function render($request, Throwable $exception)
    {
        if ($exception instanceof AuthenticationException) {
            return response()->json(['error' => 'Unauthenticated.'], 401);
        }
        if ($exception instanceof ModelNotFoundException) {
            return response()->json(['error' => 'path parameter {id} is not found !'], 404);
        }
        if ($exception instanceof ValidationException) {
            $errors = [];
    
            // Loop through the error messages
            foreach ($exception->validator->errors()->toArray() as $key => $messages) {
                // Use regular expression to extract the row index and field name
                preg_match('/^(\d+)\.(.*)$/', $key, $matches);
    
                // If row index is found, append it to the message
                if (isset($matches[1])) {
                    foreach ($messages as $message) {
                        // Append row number to the error message
                        $errors[] = $message . ' في السطر رقم ' . $matches[1];
                    }
                } else {
                    // If no row index is found, just add the message
                    foreach ($messages as $message) {
                        $errors[] = $message;
                    }
                }
            }
    
            // Create a final error message and check if there are multiple errors
            $errorMessage = $errors[0] . ((count($errors) > 1) ? __('messages.more_errors', ['number' => count($errors) - 1]) : '');
    
            // Throw the response exception with the error message and errors array
            throw new HttpResponseException(response()->json(
                [
                    'message' => $errorMessage,
                    'errors' => $errors,
                ], 422
            ));
        }
        return parent::render($request, $exception);
    }
}
