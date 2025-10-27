<?php

namespace App\Providers;


use App\Services\PaymentHandler\PaymentHandlerServiceInterface;

use App\Exceptions\PaymentHandlerServiceNotFound;
use Illuminate\Support\ServiceProvider;

use App\Jobs\{
    PaymentProcessedNotification,
    ProcessPayment
};

use App\Services\Webhook\{
    WebhookCustomerServiceInterface,
    WebhookCustomerService
};

use App\Services\PaymentStatus\{
    PaymentStatusServiceInterface,
    PaymentStatusService
};
use App\Services\PaymentMethod\{
    PaymentMethodServiceInterface,
    PaymentMethodService
};
use App\Services\Customer\{
    CustomerServiceInterface,
    CustomerService
};
use App\Services\CustomerPaymentMethod\{
    CustomerPaymentMethodServiceInterface,
    CustomerPaymentMethodService
};

use App\Services\Payment\{
    PaymentServiceInterface,
    PaymentService
};

use App\Services\CustomerCredentials\{
    CustomerCredentialsServiceInterface,
    CustomerCredentialsService
};

use App\Services\HandlerExternalAuth\{
    HandlerExternalAuthInterface,
    HandlerExternalAuthService
};
use App\Services\PaymentHandler\EFI\EfiPaymentHandlerService;
use App\Services\PaymentHandler\ONZ\OnzPaymentHandlerService;
use App\Services\PaymentHandler\Picpay\{PicpayWalletPaymentHandlerService,PicpayPixPaymentHandlerService};
use App\Services\PaymentHandler\PagStar\PagStarPaymentHandlerService;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(abstract: CustomerServiceInterface::class,concrete:CustomerService::class);
        $this->app->bind(abstract: PaymentMethodServiceInterface::class,concrete:PaymentMethodService::class);
        $this->app->bind(abstract: CustomerPaymentMethodServiceInterface::class,concrete:CustomerPaymentMethodService::class);
        $this->app->bind(abstract: PaymentStatusServiceInterface::class,concrete:PaymentStatusService::class);
        $this->app->bind(abstract: PaymentServiceInterface::class,concrete:PaymentService::class);
        $this->app->bind(abstract: WebhookCustomerServiceInterface::class,concrete:WebhookCustomerService::class);
        $this->app->bind(abstract: CustomerCredentialsServiceInterface::class,concrete:CustomerCredentialsService::class);
        $this->app->when(ProcessPayment::class)
            ->needs(PaymentServiceInterface::class)
                ->give(PaymentService::class);

        $this->app->when(PaymentProcessedNotification::class)
            ->needs(WebhookCustomerServiceInterface::class)
                ->give(WebhookCustomerService::class);

        $this->app->bind(PaymentHandlerServiceInterface::class, function ($app,$parameters) {
            $slug = $parameters['slug'];
            return match ($slug) {
                PaymentHandlerServiceInterface::PAYMENT_HANDLER_ONZ => $app->make(OnzPaymentHandlerService::class),
                PaymentHandlerServiceInterface::PAYMENT_HANDLER_EFI => $app->make(EfiPaymentHandlerService::class),
                PaymentHandlerServiceInterface::PAYMENT_HANDLER_PICPAY_WALLET => $app->make(PicpayWalletPaymentHandlerService::class),
                PaymentHandlerServiceInterface::PAYMENT_HANDLER_PICPAY_PIX => $app->make(PicpayPixPaymentHandlerService::class),
                PaymentHandlerServiceInterface::PAYMENT_HANDLER_PAGSTAR => $app->make(PagStarPaymentHandlerService::class),
                default => throw new PaymentHandlerServiceNotFound("Payment handler service not found"),
            };
        });



    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
