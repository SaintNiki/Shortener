<?php

namespace App\Filament\Resources\Links\Pages;

use App\Filament\Resources\Links\LinkResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use App\Domain\Link\DTO\LinkCreateDTO;
use App\Domain\Link\Repositories\LinkRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class EditLink extends EditRecord
{
    protected static string $resource = LinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $dtoData = [
            'url' => $data['url'],
            'user_id' => $record->user_id,
            'custom_code' => $data['short_code'] ?? null,
        ];

        $dto = LinkCreateDTO::fromArray($dtoData);

        return app(LinkRepositoryInterface::class)->update($record, $dto);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
