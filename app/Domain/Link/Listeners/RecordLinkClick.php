<?php

namespace App\Domain\Link\Listeners;

use App\Domain\Link\Events\UrlRedirected;
use App\Domain\Link\Repositories\ClickRepositoryInterface;

class RecordLinkClick
{
    /**
     * Create the event listener.
     */
    public function __construct(private readonly ClickRepositoryInterface $clickRepository)
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(UrlRedirected $event): void
    {
        $this->clickRepository->logClick($event->link, $event->ip);
    }
}