<?php

namespace App\Domain\Link\Services;

use App\Models\Link;
use App\Domain\Link\DTO\LinkCreateDTO;
use App\Domain\Link\Repositories\LinkRepositoryInterface;
use Illuminate\Support\Str;

class LinkService 
{
    public function __construct(private readonly LinkRepositoryInterface $linkRepository)
    {}

    public function create (LinkCreateDTO $dto): Link
    {
        $code = $dto->customCode ?: $this->generateCustomCode();

        return $this->linkRepository->create($dto, $code);
    }

    public function generateCustomCode(): string
    {
        do {
            $code = Str::random(8);
        } while ($this->linkRepository->findByCode($code) !== null);

        return $code;
    }
}