<?php

namespace App\Domain\Link\Repositories;

use App\Models\Link;
use App\Models\Click;

class EloquentClickRepository implements ClickRepositoryInterface
{
    public function logClick(Link $link, string $ip): void
    {
        Click::create([
            'link_id' => $link->id,
            'ip_address' => $ip,
            'clicked_at' => now(),
        ]);

        $link->increment('clicks_count');
    }
}