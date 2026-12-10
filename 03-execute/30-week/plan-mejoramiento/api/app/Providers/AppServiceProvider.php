<?php

namespace App\Providers;

use App\Adapters\DatabaseCostumeAdapter;
use App\Adapters\DatabaseRentalAdapter;
use App\Ports\CostumePort;
use App\Ports\RentalPort;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(RentalPort::class, DatabaseRentalAdapter::class);
        $this->app->bind(CostumePort::class, DatabaseCostumeAdapter::class);
    }

    public function boot(): void {}
}
