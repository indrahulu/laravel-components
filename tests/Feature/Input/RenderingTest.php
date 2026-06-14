<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Input;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class RenderingTest extends TestCase
{
    public function test_it_renders_input_component(): void
    {
        $html = Blade::render('<x-comp::input name="email" />');

        $this->assertStringContainsString('<input', $html);
        $this->assertStringContainsString('name="email"', $html);
    }

    public function test_it_renders_basic_input_attributes(): void
    {
        $html = Blade::render(
            '<x-comp::input name="email" type="email" placeholder="nama@email.com" />'
        );

        $this->assertStringContainsString('type="email"', $html);
        $this->assertStringContainsString('placeholder="nama@email.com"', $html);
    }

    public function test_it_renders_label_and_hint_when_provided(): void
    {
        $html = Blade::render(
            '<x-comp::input name="name" label="Nama" hint="Masukkan nama lengkap" />'
        );

        $this->assertStringContainsString('<label', $html);
        $this->assertStringContainsString('Nama', $html);
        $this->assertStringContainsString('Masukkan nama lengkap', $html);
    }
}
