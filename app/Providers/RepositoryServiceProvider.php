<?php

namespace App\Providers;

use App\Repositories\CustomerCredentials\{CustomerCredentialsRepositoryInterface,CustomerCredentialsEloquent};
use App\Repositories\PaymentHandler\{PaymentHandlerRepositoryInterface,PaymentHandlerEloquent};
use App\Repositories\Customer\{CustomerEloquent, CustomerRepositoryInterface};
use App\Repositories\CustomerPaymentMethod\{CustomerPaymentMethodEloquent, CustomerPaymentMethodRepositoryInterface};
use App\Repositories\Payment\{PaymentEloquent, PaymentRepositoryInterface};
use App\Repositories\PaymentHistory\{PaymentHistoryEloquent, PaymentHistoryRepositoryInterface};
use App\Repositories\PaymentMethod\{PaymentMethodEloquent, PaymentMethodRepositoryInterface};
use App\Repositories\PaymentStatus\{PaymentStatusRepositoryInterface};
use App\Repositories\PaymentStatus\PaymentStatusEloquent;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(abstract: CustomerRepositoryInterface::class,concrete:CustomerEloquent::class);
        $this->app->singleton(abstract: PaymentMethodRepositoryInterface::class,concrete:PaymentMethodEloquent::class);
        $this->app->singleton(abstract: CustomerPaymentMethodRepositoryInterface::class,concrete:CustomerPaymentMethodEloquent::class);
        $this->app->singleton(abstract: PaymentStatusRepositoryInterface::class,concrete:PaymentStatusEloquent::class);
        $this->app->singleton(abstract: PaymentRepositoryInterface::class,concrete:PaymentEloquent::class);
        $this->app->singleton(abstract: PaymentHistoryRepositoryInterface::class,concrete:PaymentHistoryEloquent::class);
        $this->app->singleton(abstract: PaymentHandlerRepositoryInterface::class,concrete:PaymentHandlerEloquent::class);
        $this->app->singleton(abstract: CustomerCredentialsRepositoryInterface::class,concrete:CustomerCredentialsEloquent::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
