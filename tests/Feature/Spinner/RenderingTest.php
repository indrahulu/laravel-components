<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Spinner;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class RenderingTest extends TestCase
{
    public function test_it_renders_spinner_component(): void
    {
        $html = Blade::render('<x-comp::spinner />');

        $this->assertStringContainsString('role="status"', $html);
        $this->assertStringContainsString('animate-spin', $html);
    }

    public function test_it_renders_visible_label_when_provided(): void
    {
        $html = Blade::render('<x-comp::spinner label="Memuat data..." />');

        $this->assertStringContainsString('Memuat data...', $html);
        $this->assertStringNotContainsString('Loading...</span>', $html);
    }

    public function test_it_renders_screen_reader_label_when_visible_label_is_missing(): void
    {
        $html = Blade::render('<x-comp::spinner />');

        $this->assertStringContainsString('class="sr-only"', $html);
        $this->assertStringContainsString('Loading...', $html);
    }
}
