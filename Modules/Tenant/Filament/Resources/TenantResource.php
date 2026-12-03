<?php

namespace Modules\Tenant\Filament\Resources;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Modules\Tenant\Filament\Resources\Tenants\Pages\CreateTenant;
use Modules\Tenant\Filament\Resources\Tenants\Pages\EditTenant;
use Modules\Tenant\Filament\Resources\Tenants\Pages\ListTenants;
use Modules\Tenant\Models\Tenant;
use Modules\Tenant\Support\TenantProvisioner;

class TenantResource extends Resource
{
    protected static ?string $model = Tenant::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static string|\UnitEnum|null $navigationGroup = 'Tenancy';

    protected static ?string $navigationLabel = 'Tenant';

    protected static ?string $modelLabel = 'Tenant';

    protected static ?int $navigationSort = 1;

    /**
     * Tenants live in the central database and may only be managed from the
     * administration panel - never from inside a tenant panel.
     */
    public static function canAccess(): bool
    {
        return Filament::getCurrentPanel()?->getId() === 'admin' && static::canViewAny();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Sekolah')
                ->description('Data ini tersimpan di database pusat.')
                ->schema([
                    TextInput::make('name')->label('Nama Sekolah')->required()->maxLength(150),
                    TextInput::make('slug')
                        ->label('Slug')
                        ->required()
                        ->alphaDash()
                        ->unique(ignoreRecord: true)
                        ->helperText('Dipakai untuk nama database & username admin.'),
                    TextInput::make('domain')->label('Domain')->placeholder('sekolah.example.com'),
                ])->columns(2),

            Section::make('Administrator Tenant')
                ->description('Akun ini dibuat otomatis di database tenant dengan role Tenant Admin.')
                ->schema([
                    TextInput::make('admin_name')->label('Nama Admin')->required(),
                    TextInput::make('admin_email')->label('Email Admin')->email()->required(),
                    TextInput::make('admin_username')->label('Username Admin')
                        ->helperText('Kosongkan untuk memakai {slug}_admin.'),
                ])->columns(2),

            Section::make('Status')
                ->schema([
                    Select::make('status')
                        ->options([
                            'active' => 'Active',
                            'suspended' => 'Suspended',
                            'provisioning' => 'Provisioning',
                            'failed' => 'Failed',
                        ])
                        ->default('active')
                        ->disabled()
                        ->dehydrated(false)
                        ->native(false),
                    TextInput::make('database')
                        ->label('Database')
                        ->disabled()
                        ->dehydrated(false)
                        ->placeholder('dibuat otomatis saat provisioning'),
                ])->columns(2)
                ->visibleOn('edit'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama')->searchable()->sortable(),
                TextColumn::make('slug')->label('Slug')->badge()->color('gray'),
                TextColumn::make('domain')->label('Domain')->placeholder('—')->toggleable(),
                TextColumn::make('database')->label('Database')->placeholder('—')->toggleable(),
                TextColumn::make('status')->label('Status')->badge()->color(fn (string $state) => match ($state) {
                    'active' => 'success',
                    'provisioning' => 'warning',
                    'failed' => 'danger',
                    default => 'gray',
                }),
                TextColumn::make('admin_email')->label('Admin')->placeholder('—')->toggleable(),
                TextColumn::make('provisioned_at')->label('Provisioned')->dateTime()->placeholder('—')->sortable(),
            ])
            ->recordActions([
                Action::make('provision')
                    ->label('Provision')
                    ->icon(Heroicon::OutlinedBolt)
                    ->requiresConfirmation()
                    ->visible(fn (Tenant $record) => ! $record->isProvisioned())
                    ->action(function (Tenant $record, TenantProvisioner $provisioner): void {
                        try {
                            $provisioner->provision($record);

                            Notification::make()
                                ->title("Tenant {$record->name} berhasil di-provision")
                                ->success()
                                ->send();
                        } catch (\Throwable $e) {
                            Notification::make()
                                ->title('Provisioning gagal')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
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
            'index' => ListTenants::route('/'),
            'create' => CreateTenant::route('/create'),
            'edit' => EditTenant::route('/{record}/edit'),
        ];
    }
}
