<?php

namespace Modules\Generator\Filament\Pages;

use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Modules\Generator\Support\ModelGenerator;

/**
 * Scaffolds a new module (model + migration + Filament resource + provider),
 * selecting which database it belongs to and optionally migrating immediately.
 */
class CrudGenerator extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static string|\UnitEnum|null $navigationGroup = 'Developer';

    protected static ?string $navigationLabel = 'CRUD Generator';

    protected static ?int $navigationSort = 20;

    protected string $view = 'generator::pages.crud-generator';

    public string $module = '';

    public string $model = '';

    public string $connection = 'tenant';

    public bool $migrate = true;

    /** @var array<int, array{name: string, type: string, nullable: bool, unique: bool}> */
    public array $fields = [
        ['name' => 'name', 'type' => 'string', 'nullable' => false, 'unique' => false],
    ];

    /** @var array<int, string> */
    public array $createdFiles = [];

    /** @return array<int, string> */
    public static function fieldTypes(): array
    {
        return ['string', 'text', 'integer', 'bigInteger', 'decimal', 'boolean', 'date', 'datetime', 'json'];
    }

    public function addField(): void
    {
        $this->fields[] = ['name' => '', 'type' => 'string', 'nullable' => false, 'unique' => false];
    }

    public function removeField(int $index): void
    {
        unset($this->fields[$index]);
        $this->fields = array_values($this->fields);
    }

    public function generate(ModelGenerator $generator): void
    {
        $this->validate([
            'module' => 'required|alpha_dash|max:60',
            'model' => 'required|alpha_dash|max:60',
            'connection' => 'required|in:central,tenant',
            'fields' => 'required|array|min:1',
            'fields.*.name' => 'required|alpha_dash|max:60',
            'fields.*.type' => 'required|in:'.implode(',', self::fieldTypes()),
        ]);

        try {
            $this->createdFiles = $generator->generate([
                'module' => $this->module,
                'model' => $this->model,
                'connection' => $this->connection,
                'fields' => collect($this->fields)->map(fn (array $field) => [
                    'name' => $field['name'],
                    'type' => $field['type'],
                    'nullable' => (bool) $field['nullable'],
                    'unique' => (bool) $field['unique'],
                ])->all(),
                'migrate' => $this->migrate,
            ]);

            Notification::make()
                ->title("Modul {$this->module} berhasil dibuat")
                ->body(count($this->createdFiles).' file dibuat'.($this->migrate ? ' & migrasi dijalankan.' : '.'))
                ->success()
                ->send();
        } catch (\Throwable $e) {
            Notification::make()
                ->title('Gagal membuat modul')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }
}
