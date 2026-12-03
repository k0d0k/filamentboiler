<?php

namespace Modules\Generator\Filament\Pages;

use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Modules\Generator\Support\ReportBuilder;
use Modules\Generator\Support\ReportRegistry;

/**
 * Drag-and-drop report builder: pick a data source, drag the columns (and
 * related columns) you want into the report, then generate & export.
 */
class ReportGenerator extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedPresentationChartBar;

    protected static string|\UnitEnum|null $navigationGroup = 'Developer';

    protected static ?string $navigationLabel = 'Report Generator';

    protected static ?int $navigationSort = 21;

    protected string $view = 'generator::pages.report-generator';

    public string $source = 'users';

    /** @var array<int, string> */
    public array $selected = [];

    /** @var array{headers: array<int, string>, rows: array<int, array<int, mixed>>} */
    public array $preview = ['headers' => [], 'rows' => []];

    public function mount(): void
    {
        $options = app(ReportRegistry::class)->options();
        $this->source = array_key_first($options) ?: 'users';
    }

    public function addField(string $key): void
    {
        $valid = collect(app(ReportRegistry::class)->fields($this->source))->pluck('key')->all();

        if (in_array($key, $valid, true) && ! in_array($key, $this->selected, true)) {
            $this->selected[] = $key;
        }
    }

    public function removeField(string $key): void
    {
        $this->selected = array_values(array_diff($this->selected, [$key]));
    }

    /** @param array<int, string> $order */
    public function reorder(array $order): void
    {
        $this->selected = array_values(array_intersect($order, $this->selected));
    }

    public function updatedSource(): void
    {
        $this->selected = [];
        $this->preview = ['headers' => [], 'rows' => []];
        $this->dispatch('report-source-updated');
    }

    public function generate(ReportBuilder $builder): void
    {
        try {
            $this->preview = $builder->build($this->source, $this->selected);
        } catch (\Throwable $e) {
            Notification::make()->title('Gagal membuat laporan')->body($e->getMessage())->danger()->send();
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function getViewData(): array
    {
        $registry = app(ReportRegistry::class);

        return [
            'options' => $registry->options(),
            'fields' => $registry->fields($this->source),
        ];
    }
}
