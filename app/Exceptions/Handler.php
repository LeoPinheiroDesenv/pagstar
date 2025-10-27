<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Laravel\Passport\Exceptions\OAuthServerException;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;
use Throwable;
use App\Traits\HttpResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Auth\AuthenticationException;

class Handler extends ExceptionHandler
{
    use HttpResponse;

    private const EXCEPTIONS_HTTP_CODE = [
        ModelNotFoundException::class => ResponseAlias::HTTP_NOT_FOUND,
        AuthenticationException::class => ResponseAlias::HTTP_UNAUTHORIZED,
        OAuthServerException::class=> ResponseAlias::HTTP_UNAUTHORIZED
    ];

    protected $levels = [
        PaymentServiceException::class => 'emergency',
        PaymentIdempotenceException::class=>'warning',
        CustomerWebhookException::class=>'emergency'
    ];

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

    public function report(Throwable $exception): void {
        $this->logException($exception);
    }

    public function render($request, Throwable $e): Response {
        $content = [];
        if ($e instanceof ValidationException) {
            $content = $e->errors();
        }
        $statusCode = $this->getHttpCodeFromException($e);

        return $this->sendResponse($statusCode, $content);
    }

    private function logException(Throwable $exception): void {
        $notGeneratedLog = [
            ValidationException::class,
            ModelNotFoundException::class,
            AuthenticationException::class,
            OAuthServerException::class
        ];

        $class = $exception::class;
        if (in_array($class, $notGeneratedLog, true)) return;

        // Captura o IP do cliente, se disponível
        $clientIp = request()->ip();

        $level = $this->levels[$class] ?? 'error';
        $context['locale']['file'] = $exception->getFile();
        $context['locale']['line'] = $exception->getLine();

        // Inclui o IP do cliente no contexto do log
        if ($clientIp) {
            $context['client_ip'] = $clientIp;
        }

        Log::$level($exception->getMessage(), $context);
    }

    private function getHttpCodeFromException(Throwable $exception): int {
        $exceptionClass = get_class($exception);
        if (isset($exception->status)) {
            return $exception->status;
        }
        return $this::EXCEPTIONS_HTTP_CODE[$exceptionClass] ?? ResponseAlias::HTTP_INTERNAL_SERVER_ERROR;
    }
}
