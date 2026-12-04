<?php

namespace Modules\Menu\Filament\Resources;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\Acl\Models\Permission;
use Modules\Menu\Filament\Forms\IconField;
use Modules\Menu\Filament\Resources\MenuItems\Pages\CreateMenuItem;
use Modules\Menu\Filament\Resources\MenuItems\Pages\EditMenuItem;
use Modules\Menu\Filament\Resources\MenuItems\Pages\ListMenuItems;
use Modules\Menu\Models\MenuGroup;
use Modules\Menu\Models\MenuItem;
use Modules\Menu\Support\IconLibrary;

class MenuItemResource extends Resource
{
    protected static ?string $model = MenuItem::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedBars3BottomLeft;

    protected static string|\UnitEnum|null $navigationGroup = 'Menu Dinamis';

    protected static ?string $navigationLabel = 'Item Menu';

    protected static ?string $modelLabel = 'Item Menu';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->schema([
                Select::make('menu_group_id')
                    ->label('Grup Menu')
                    ->relationship('group', 'name')
                    ->required()
                    ->live()
                    ->native(false),

                Select::make('parent_id')
                    ->label('Induk')
                    ->options(fn (Get $get) => MenuItem::query()
                        ->where('menu_group_id', $get('menu_group_id'))
                        ->whereNull('parent_id')
                        ->pluck('label', 'id'))
                    ->searchable()
                    ->native(false)
                    ->placeholder('— Tanpa induk (item utama) —'),

                TextInput::make('label')->label('Label')->required(),

                Select::make('type')
                    ->label('Tipe')
                    ->options(['link' => 'Link', 'header' => 'Header', 'divider' => 'Divider'])
                    ->default('link')
                    ->required()
                    ->native(false),

                ...IconField::make(),

                TextInput::make('route')->label('Route name')->placeholder('contoh: filament.admin.pages.dashboard'),
                TextInput::make('url')->label('URL')->placeholder('https://...'),
                TextInput::make('target')->label('Target')->default('_self')->native(false),

                Select::make('permission')
                    ->label('Hak Akses (permission)')
                    ->options(fn () => Permission::query()->orderBy('slug')->pluck('name', 'slug'))
                    ->searchable()
                    ->native(false)
                    ->placeholder('— Semua pengguna —'),

                TextInput::make('sort')->label('Urutan')->numeric()->default(0),
                Toggle::make('is_active')->label('Aktif')->default(true),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label')
                    ->label('Label')
                    ->icon(fn (MenuItem $record) => IconLibrary::resolve($record->icon))
                    ->searchable(),
                TextColumn::make('group.name')->label('Grup')->badge()->color('gray'),
                TextColumn::make('parent.label')->label('Induk')->placeholder('—'),
                TextColumn::make('type')->label('Tipe')->badge(),
                TextColumn::make('permission')->label('Permission')->placeholder('—')->toggleable(),
                TextColumn::make('sort')->label('Urutan')->sortable(),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->defaultSort('sort')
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
            'index' => ListMenuItems::route('/'),
            'create' => CreateMenuItem::route('/create'),
            'edit' => EditMenuItem::route('/{record}/edit'),
        ];
    }
}
