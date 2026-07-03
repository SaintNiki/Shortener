<?php

namespace App\Domain\Link\Repositories;

use App\Models\Link;
use App\Domain\Link\DTO\LinkCreateDTO;

interface LinkRepositoryInterface
{
    public function create(LinkCreateDTO $dto, string $generatedCode): Link;
    public function findByCode(string $code): ?Link;
    public function delete(Link $link): bool;
    public function update(Link $link, LinkCreateDTO $dto): Link;
}