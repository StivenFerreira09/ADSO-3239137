<?php

namespace App\Providers;

use App\Adapters\DatabaseCostumeAdapter;
use App\Adapters\DatabaseCustomerAdapter;
use App\Adapters\DatabaseRentalAdapter;
use App\Ports\CostumePort;
use App\Ports\CustomerPort;
use App\Ports\RentalPort;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(RentalPort::class, DatabaseRentalAdapter::class);
        $this->app->bind(CostumePort::class, DatabaseCostumeAdapter::class);
        $this->app->bind(CustomerPort::class, DatabaseCustomerAdapter::class);
    }

    public function boot(): void {}
}
