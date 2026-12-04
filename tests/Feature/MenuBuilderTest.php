<?php

namespace Tests\Feature;

use Filament\Navigation\NavigationBuilder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Menu\Support\MenuBuilder;
use Tests\TestCase;

class MenuBuilderTest extends TestCase
{
    public function test_it_returns_the_navigation_builder_when_no_menu_groups_exist(): void
    {
        Schema::create('menu_groups', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->string('icon')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        $builder = new NavigationBuilder;

        $result = app(MenuBuilder::class)->build($builder);

        $this->assertSame($builder, $result);
    }
}
