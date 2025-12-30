<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Listeners\OnDepositCompleteListener;
use App\Listeners\OnTransactionCompleteListener;
use App\Listeners\OnWithdrawalCompleteListener;

use Kevupton\LaravelCoinpayments\Events\Deposit\DepositComplete;
use Kevupton\LaravelCoinpayments\Events\Transaction\TransactionComplete;
use Kevupton\LaravelCoinpayments\Events\Withdrawal\WithdrawalComplete;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        DepositComplete::class => [
           OnDepositCompleteListener::class, 
        ],
    ];

    /** php artisan make:listener OnDepositCompleteListener
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
