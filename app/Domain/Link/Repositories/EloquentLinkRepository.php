<?php

namespace App\Domain\Link\Repositories;

use App\Models\Link;
use App\Domain\Link\DTO\LinkCreateDTO;

class EloquentLinkRepository implements LinkRepositoryInterface
{
    public function create(LinkCreateDTO $dto, string $generatedCode): Link
    {
        return Link::create([
            'url' => $dto->url,
            'user_id' => $dto->userId,
            'short_code' => $dto->customCode ?? $generatedCode,
        ]);
    }

    public function findByCode(string $code): ?Link
    {
        return Link::where('short_code', $code)->first();
    }

    public function delete(Link $link): bool
    {
        $link->clicks()->delete(); 
        
        return $link->delete();
    }

    public function update(Link $link, LinkCreateDTO $dto): Link
    {
        $link->update([
            'url' => $dto->url,
            'short_code' => $dto->customCode ?? $link->short_code,
        ]);

        return $link;
    }
}