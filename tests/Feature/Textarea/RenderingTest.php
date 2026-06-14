<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Textarea;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class RenderingTest extends TestCase
{
    public function test_it_renders_textarea_component(): void
    {
        $html = Blade::render('<x-comp::textarea name="notes" />');

        $this->assertStringContainsString('<textarea', $html);
        $this->assertStringContainsString('name="notes"', $html);
    }

    public function test_it_renders_basic_textarea_attributes(): void
    {
        $html = Blade::render(
            '<x-comp::textarea name="notes" rows="6" placeholder="Tulis catatan" />'
        );

        $this->assertStringContainsString('rows="6"', $html);
        $this->assertStringContainsString('placeholder="Tulis catatan"', $html);
    }

    public function test_it_renders_label_and_hint_when_provided(): void
    {
        $html = Blade::render(
            '<x-comp::textarea name="notes" label="Catatan" hint="Gunakan deskripsi singkat" />'
        );

        $this->assertStringContainsString('<label', $html);
        $this->assertStringContainsString('Catatan', $html);
        $this->assertStringContainsString('Gunakan deskripsi singkat', $html);
    }
}
