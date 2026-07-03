<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Domain\Link\Repositories\LinkRepositoryInterface;
use App\Domain\Link\Repositories\EloquentLinkRepository;
use App\Domain\Link\Repositories\ClickRepositoryInterface;
use App\Domain\Link\Repositories\EloquentClickRepository;
use App\Domain\Link\Events\UrlRedirected;
use App\Domain\Link\Listeners\RecordLinkClick;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(LinkRepositoryInterface::class, EloquentLinkRepository::class);
        $this->app->bind(ClickRepositoryInterface::class, EloquentClickRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(
            UrlRedirected::class,
            RecordLinkClick::class
        );
    }
}
