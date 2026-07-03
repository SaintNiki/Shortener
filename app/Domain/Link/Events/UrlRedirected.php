<?php

namespace App\Domain\Link\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Link;

class UrlRedirected
{
    use Dispatchable, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public readonly Link $link, public readonly string $ip) 
    {
        //
    }
}