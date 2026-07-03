<?php

namespace App\Filament\Resources\Links\Pages;

use App\Filament\Resources\Links\LinkResource;
use Filament\Resources\Pages\CreateRecord;
use App\Domain\Link\DTO\LinkCreateDTO;
use App\Domain\Link\Services\LinkService;
use Illuminate\Database\Eloquent\Model;

class CreateLink extends CreateRecord
{
    protected static string $resource = LinkResource::class;
    
    protected function handleRecordCreation(array $data): Model
    {
        $data['user_id'] = auth()->id();
        
        $dtoData = [
            'url' => $data['url'],
            'user_id' => $data['user_id'],
            'custom_code' => $data['short_code'] ?? null,
        ];

        $dto = LinkCreateDTO::fromArray($dtoData);

        $linkService = app(LinkService::class);

        return $linkService->create($dto);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}