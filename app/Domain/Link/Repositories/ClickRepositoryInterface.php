<?php

namespace App\Domain\Link\Repositories;

use App\Models\Link;

interface ClickRepositoryInterface
{
    public function logClick(Link $link, string $ip): void;
}