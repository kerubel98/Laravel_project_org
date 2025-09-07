<?php

namespace App\Providers;

use App\Services\MailboxService;
use Illuminate\Support\ServiceProvider;

class MailBoxProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(MailboxService::class, function () {
            return new MailboxService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
