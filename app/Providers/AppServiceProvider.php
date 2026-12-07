<?php

namespace App\Providers;

use App\Models\SarjIslemi;
use App\Patterns\Observer\SarjIslemiObserver;
use App\Patterns\Repository\SarjRepository;
use App\Patterns\Repository\SarjRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Dependency Injection: Controller "SarjRepositoryInterface" isterse otomatik "SarjRepository" ver!
        $this->app->bind(SarjRepositoryInterface::class, SarjRepository::class);
    }

    public function boot(): void
    {
        // Observer Kaydı: SarjIslemi tablosuna kayıt eklendiğinde SarjIslemiObserver otomatik çalışsın!
        SarjIslemi::observe(SarjIslemiObserver::class);
    }
}