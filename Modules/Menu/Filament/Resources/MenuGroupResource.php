<?php

namespace Modules\Menu\Filament\Resources;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\Menu\Filament\Forms\IconField;
use Modules\Menu\Filament\Resources\MenuGroups\Pages\CreateMenuGroup;
use Modules\Menu\Filament\Resources\MenuGroups\Pages\EditMenuGroup;
use Modules\Menu\Filament\Resources\MenuGroups\Pages\ListMenuGroups;
use Modules\Menu\Models\MenuGroup;
use Modules\Menu\Support\IconLibrary;

class MenuGroupResource extends Resource
{
    protected static ?string $model = MenuGroup::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|\UnitEnum|null $navigationGroup = 'Menu Dinamis';

    protected static ?string $navigationLabel = 'Grup Menu';

    protected static ?string $modelLabel = 'Grup Menu';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->schema([
                TextInput::make('name')->label('Nama Grup')->required(),
                TextInput::make('slug')->label('Slug')->required()->unique(ignoreRecord: true),
                ...IconField::make(),
                TextInput::make('sort')->label('Urutan')->numeric()->default(0),
                Toggle::make('is_active')->label('Aktif')->default(true),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->icon(fn (MenuGroup $record) => IconLibrary::resolve($record->icon))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('slug')->label('Slug')->badge()->color('gray'),
                TextColumn::make('all_items_count')->label('Item')->counts('allItems'),
                TextColumn::make('sort')->label('Urutan')->sortable(),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->defaultSort('sort')
            ->reorderable('sort')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMenuGroups::route('/'),
            'create' => CreateMenuGroup::route('/create'),
            'edit' => EditMenuGroup::route('/{record}/edit'),
        ];
    }
}
