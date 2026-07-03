<?php

namespace App\Domain\Link\DTO;

class LinkCreateDTO
{
    public function __construct(public readonly string $url, public readonly ?int $userId, public readonly ?string $customCode = null)
    {}

    public static function fromArray(array $data): self
    {
        return new self(
            url: $data['url'],
            userId: $data['user_id'],
            customCode: $data['custom_code'] ?? null 
        );
    }
}