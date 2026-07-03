<?php

namespace App\Filament\Resources\Links;

use App\Filament\Resources\Links\Pages\CreateLink;
use App\Filament\Resources\Links\Pages\EditLink;
use App\Filament\Resources\Links\Pages\ListLinks;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Link;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Schemas\Components\Grid;
use App\Domain\Link\Repositories\LinkRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class LinkResource extends Resource
{
    protected static ?string $model = Link::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'short_code';
    protected static ?string $modelLabel = 'ссылку';
    protected static ?string $pluralModelLabel = 'Ссылки';

    public static function form(Schema $form): Schema
    {
        return $form
            ->schema([
                TextInput::make('url')
                ->label('Оригинальная ссылка')
                ->url()
                ->required()
                ->placeholder('https://example.com/')
                ->columnSpanFull(),

                TextInput::make('short_code')
                ->label('Короткий код (необязательно)')
                ->alphaNum()
                ->maxLength(20)
                ->unique(ignoreRecord: true)
                ->placeholder('my-link'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('short_code')
                ->label('Короткая ссылка')
                ->formatStateUsing(fn (string $state): string => url("/{$state}"))
                ->url(fn (string $state): string => url("/{$state}"), shouldOpenInNewTab: true)
                ->copyable()
                ->copyableState(fn (string $state): string => url("/{$state}"))
                ->searchable()
                ->sortable(),
                TextColumn::make('url')
                ->label('Ваш url')
                ->limit(50)
                ->searchable(),
                TextColumn::make('clicks_count')
                ->label('Переходы')
                ->badge()
                ->color('success')
                ->sortable(),
                TextColumn::make('created_at')
                ->label('Создано')
                ->dateTime('d.m.Y H:i')
                ->sortable(),
            ])
            ->filters([
            ])
            ->recordActions([
                ViewAction::make()
                ->label('Статистика'),
                EditAction::make()
                ->label('Редактировать'),
                DeleteAction::make()
                ->label('Удалить')
                ->using(function (Link $record) {
                return app(LinkRepositoryInterface::class)->delete($record);
        }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                DeleteBulkAction::make()
                ->label('Удалить выбранные')
                ->using(function (Collection $records) {
                    $repository = app(LinkRepositoryInterface::class);
                    $records->each(function (Link $link) use ($repository) {
                    $repository->delete($link);
                });
            }),
    ])->label('Массовые действия'),
            ]);
    }

    public static function infolist(Schema $infolist): Schema
    {
        return $infolist
            ->components([
                Grid::make(2)
                ->schema([
                    TextEntry::make('url')->label('Ссылка:'),
                    TextEntry::make('clicks_count')->label('Всего переходов:')->badge()->color('info'),
                ]),
                
                RepeatableEntry::make('clicks')
                ->label('История переходов')
                ->schema([
                    Grid::make(2)
                    ->schema([
                        TextEntry::make('ip_address')
                        ->label('IP Адрес')
                        ->icon('heroicon-o-computer-desktop'),
                        TextEntry::make('clicked_at')
                        ->label('Дата и время')
                        ->dateTime('d.m.Y H:i:s')
                        ->icon('heroicon-o-clock'),
                    ]),
                ])
                ->columns(1)
                ->columnSpanFull()
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLinks::route('/'),
            'create' => CreateLink::route('/create'),
            'edit' => EditLink::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('user_id', auth()->id())->with(['clicks']);
    }
}