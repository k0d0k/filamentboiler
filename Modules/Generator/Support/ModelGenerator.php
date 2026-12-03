<?php

namespace Modules\Generator\Support;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;
use Modules\Core\Support\ModuleManager;
use RuntimeException;

/**
 * Scaffolds a brand new module from a friendly spec: model + migration +
 * Filament resource (list/create/edit) + service provider, and registers the
 * module so it boots immediately. Optionally runs the migration on the chosen
 * database (central or tenant).
 */
class ModelGenerator
{
    /** @var array<int, string> */
    protected array $created = [];

    public function __construct(protected ModuleManager $modules) {}

    /**
     * @param  array{
     *     module: string,
     *     model: string,
     *     connection: string,
     *     fields: array<int, array{name: string, type: string, nullable?: bool, unique?: bool}>,
     *     migrate?: bool
     * }  $spec
     * @return array<int, string>
     */
    public function generate(array $spec): array
    {
        $module = Str::studly($spec['module']);
        $model = Str::studly($spec['model']);
        $plural = Str::pluralStudly($model);
        $connection = $spec['connection'] ?? 'tenant';
        $fields = $spec['fields'] ?? [];

        if ($fields === []) {
            throw new RuntimeException('Minimal satu kolom harus didefinisikan.');
        }

        $this->makeDirectories($module, $plural, $connection);

        $this->write($this->providerPath($module), $this->providerStub($module));
        $this->write($this->modelPath($module, $model), $this->modelStub($module, $model, $connection, $fields));
        $this->write($this->migrationPath($module, $model, $connection), $this->migrationStub($model, $fields));
        $this->write($this->resourcePath($module, $model), $this->resourceStub($module, $model, $plural, $fields));
        $this->write($this->pagePath($module, $plural, "List{$plural}"), $this->listPageStub($module, $model, $plural));
        $this->write($this->pagePath($module, $plural, "Create{$model}"), $this->createPageStub($module, $model, $plural));
        $this->write($this->pagePath($module, $plural, "Edit{$model}"), $this->editPageStub($module, $model, $plural));

        $this->registerInConfig($module);

        if (! empty($spec['migrate'])) {
            $this->migrate($module, $connection);
        }

        return $this->created;
    }

    public function migrate(string $module, string $connection): void
    {
        $base = $this->modules->pathOrFail($module).'/database/migrations';
        $path = $connection === 'tenant' ? $base.'/tenant' : $base;

        Artisan::call('migrate', [
            '--path' => $path,
            '--realpath' => true,
            '--force' => true,
            '--database' => $connection === 'tenant' ? config('tenancy.tenant_connection') : null,
        ]);
    }

    protected function makeDirectories(string $module, string $plural, string $connection): void
    {
        $this->modules->makeDirectories($module, array_values(array_unique([
            'Providers',
            'Models',
            'Filament/Resources',
            'Filament/Resources/'.$plural,
            'Filament/Resources/'.$plural.'/Pages',
            $connection === 'tenant' ? 'database/migrations/tenant' : 'database/migrations',
        ])));
    }

    protected function write(string $path, string $contents): void
    {
        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        file_put_contents($path, $contents);
        $this->created[] = $path;
    }

    /* ------------------------------------------------------------------ */
    /* Paths                                                              */
    /* ------------------------------------------------------------------ */

    protected function providerPath(string $module): string
    {
        return $this->modules->pathOrFail($module)."/Providers/{$module}ServiceProvider.php";
    }

    protected function modelPath(string $module, string $model): string
    {
        return $this->modules->pathOrFail($module)."/Models/{$model}.php";
    }

    protected function migrationPath(string $module, string $model, string $connection): string
    {
        $sub = $connection === 'tenant' ? 'database/migrations/tenant' : 'database/migrations';
        $table = Str::snake(Str::pluralStudly($model));

        return $this->modules->pathOrFail($module)."/{$sub}/".date('Y_m_d_His')."_create_{$table}_table.php";
    }

    protected function resourcePath(string $module, string $model): string
    {
        return $this->modules->pathOrFail($module)."/Filament/Resources/{$model}Resource.php";
    }

    protected function pagePath(string $module, string $plural, string $page): string
    {
        return $this->modules->pathOrFail($module)."/Filament/Resources/{$plural}/Pages/{$page}.php";
    }

    /* ------------------------------------------------------------------ */
    /* Stubs                                                              */
    /* ------------------------------------------------------------------ */

    protected function providerStub(string $module): string
    {
        return <<<PHP
        <?php

        namespace Modules\\{$module}\\Providers;

        use Illuminate\\Support\\ServiceProvider;
        use Modules\\Core\\Support\\ModuleManager;

        class {$module}ServiceProvider extends ServiceProvider
        {
            public function boot(): void
            {
                /** @var ModuleManager \$modules */
                \$modules = \$this->app->make(ModuleManager::class);

                \$this->loadMigrationsFrom(\$modules->path('{$module}').'/database/migrations');
            }
        }

        PHP;
    }

    /**
     * @param  array<int, array{name: string, type: string}>  $fields
     */
    protected function modelStub(string $module, string $model, string $connection, array $fields): string
    {
        $fillable = collect($fields)->map(fn (array $f) => "        '{$f['name']}',")->implode("\n");

        $connectionLine = $connection === 'central'
            ? "\n    protected \$connection = 'central';\n"
            : '';

        $table = Str::snake(Str::pluralStudly($model));

        return <<<PHP
        <?php

        namespace Modules\\{$module}\\Models;

        use Modules\\Core\\Models\\BaseModel;

        class {$model} extends BaseModel
        {
            protected \$table = '{$table}';
        {$connectionLine}
            protected \$fillable = [
        {$fillable}
            ];
        }

        PHP;
    }

    /**
     * @param  array<int, array{name: string, type: string, nullable?: bool, unique?: bool}>  $fields
     */
    protected function migrationStub(string $model, array $fields): string
    {
        $columns = collect($fields)->map(function (array $field): string {
            $line = "            \$table->{$field['type']}('{$field['name']}')";
            if (! empty($field['nullable'])) {
                $line .= '->nullable()';
            }
            if (! empty($field['unique'])) {
                $line .= '->unique()';
            }

            return $line.';';
        })->implode("\n");

        $table = Str::snake(Str::pluralStudly($model));

        return <<<PHP
        <?php

        use Illuminate\\Database\\Migrations\\Migration;
        use Illuminate\\Database\\Schema\\Blueprint;
        use Illuminate\\Support\\Facades\\Schema;

        return new class extends Migration
        {
            public function up(): void
            {
                Schema::create('{$table}', function (Blueprint \$table) {
        {$columns}
                    \$table->timestamps();
                    \$table->softDeletes();
                });
            }

            public function down(): void
            {
                Schema::dropIfExists('{$table}');
            }
        };

        PHP;
    }

    /**
     * @param  array<int, array{name: string, type: string, nullable?: bool, unique?: bool}>  $fields
     */
    protected function resourceStub(string $module, string $model, string $plural, array $fields): string
    {
        $form = collect($fields)->map(fn (array $f) => '                '.$this->formComponent($f).',')->implode("\n");
        $columns = collect($fields)->map(fn (array $f) => '                '.$this->tableColumn($f).',')->implode("\n");

        return <<<PHP
        <?php

        namespace Modules\\{$module}\\Filament\\Resources;

        use Filament\\Actions\\BulkActionGroup;
        use Filament\\Actions\\DeleteAction;
        use Filament\\Actions\\DeleteBulkAction;
        use Filament\\Actions\\EditAction;
        use Filament\\Forms\\Components\\DatePicker;
        use Filament\\Forms\\Components\\DateTimePicker;
        use Filament\\Forms\\Components\\Textarea;
        use Filament\\Forms\\Components\\TextInput;
        use Filament\\Forms\\Components\\Toggle;
        use Filament\\Resources\\Resource;
        use Filament\\Schemas\\Components\\Section;
        use Filament\\Schemas\\Schema;
        use Filament\\Tables\\Columns\\IconColumn;
        use Filament\\Tables\\Columns\\TextColumn;
        use Filament\\Tables\\Table;
        use Modules\\{$module}\\Filament\\Resources\\{$plural}\\Pages\\Create{$model};
        use Modules\\{$module}\\Filament\\Resources\\{$plural}\\Pages\\Edit{$model};
        use Modules\\{$module}\\Filament\\Resources\\{$plural}\\Pages\\List{$plural};
        use Modules\\{$module}\\Models\\{$model};

        class {$model}Resource extends Resource
        {
            protected static ?string \$model = {$model}::class;

            protected static string|\\UnitEnum|null \$navigationGroup = '{$module}';

            public static function form(Schema \$schema): Schema
            {
                return \$schema->components([
                    Section::make()->schema([
        {$form}
                    ])->columns(2),
                ]);
            }

            public static function table(Table \$table): Table
            {
                return \$table
                    ->columns([
        {$columns}
                    ])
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
                    'index' => List{$plural}::route('/'),
                    'create' => Create{$model}::route('/create'),
                    'edit' => Edit{$model}::route('/{record}/edit'),
                ];
            }
        }

        PHP;
    }

    protected function listPageStub(string $module, string $model, string $plural): string
    {
        return <<<PHP
        <?php

        namespace Modules\\{$module}\\Filament\\Resources\\{$plural}\\Pages;

        use Filament\\Actions\\CreateAction;
        use Filament\\Resources\\Pages\\ListRecords;
        use Modules\\{$module}\\Filament\\Resources\\{$model}Resource;

        class List{$plural} extends ListRecords
        {
            protected static string \$resource = {$model}Resource::class;

            protected function getHeaderActions(): array
            {
                return [CreateAction::make()];
            }
        }

        PHP;
    }

    protected function createPageStub(string $module, string $model, string $plural): string
    {
        return <<<PHP
        <?php

        namespace Modules\\{$module}\\Filament\\Resources\\{$plural}\\Pages;

        use Filament\\Resources\\Pages\\CreateRecord;
        use Modules\\{$module}\\Filament\\Resources\\{$model}Resource;

        class Create{$model} extends CreateRecord
        {
            protected static string \$resource = {$model}Resource::class;
        }

        PHP;
    }

    protected function editPageStub(string $module, string $model, string $plural): string
    {
        return <<<PHP
        <?php

        namespace Modules\\{$module}\\Filament\\Resources\\{$plural}\\Pages;

        use Filament\\Resources\\Pages\\EditRecord;
        use Modules\\{$module}\\Filament\\Resources\\{$model}Resource;

        class Edit{$model} extends EditRecord
        {
            protected static string \$resource = {$model}Resource::class;
        }

        PHP;
    }

    /* ------------------------------------------------------------------ */
    /* Helpers                                                            */
    /* ------------------------------------------------------------------ */

    /**
     * @param  array{name: string, type: string, nullable?: bool, unique?: bool}  $field
     */
    protected function formComponent(array $field): string
    {
        $name = $field['name'];
        $label = Str::headline($name);
        $required = empty($field['nullable']) ? '->required()' : '->nullable()';

        return match ($field['type']) {
            'boolean' => "Toggle::make('{$name}')->label('{$label}')",
            'text' => "Textarea::make('{$name}')->label('{$label}')->columnSpanFull(){$required}",
            'integer', 'bigInteger', 'decimal' => "TextInput::make('{$name}')->label('{$label}')->numeric(){$required}",
            'date' => "DatePicker::make('{$name}')->label('{$label}'){$required}",
            'datetime' => "DateTimePicker::make('{$name}')->label('{$label}'){$required}",
            default => "TextInput::make('{$name}')->label('{$label}'){$required}",
        };
    }

    /**
     * @param  array{name: string, type: string, nullable?: bool, unique?: bool}  $field
     */
    protected function tableColumn(array $field): string
    {
        $name = $field['name'];
        $label = Str::headline($name);

        return match ($field['type']) {
            'boolean' => "IconColumn::make('{$name}')->label('{$label}')->boolean()",
            'date', 'datetime' => "TextColumn::make('{$name}')->label('{$label}')->dateTime()->sortable()",
            default => "TextColumn::make('{$name}')->label('{$label}')->searchable()->sortable()",
        };
    }

    protected function registerInConfig(string $module): void
    {
        $configPath = config_path('modules.php');
        $contents = file_get_contents($configPath);

        if (preg_match("/'{$module}'\\s*,/", $contents)) {
            return;
        }

        $contents = preg_replace(
            "/('enabled'\\s*=>\\s*\\[)/",
            "$1\n        '{$module}',",
            $contents,
            1,
        );

        file_put_contents($configPath, $contents);
    }
}
