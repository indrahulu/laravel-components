<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Checkbox;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class RenderingTest extends TestCase
{
    public function test_it_renders_checkbox_component(): void
    {
        $html = Blade::render('<x-comp::checkbox name="agree_terms" label="Agree Terms" />');

        $this->assertStringContainsString('type="checkbox"', $html);
        $this->assertStringContainsString('name="agree_terms"', $html);
        $this->assertStringContainsString('Agree Terms', $html);
    }

    public function test_it_renders_description_when_provided(): void
    {
        $html = Blade::render('<x-comp::checkbox name="agree_terms" description="Required before submit" />');

        $this->assertStringContainsString('Required before submit', $html);
        $this->assertStringContainsString('-description', $html);
    }
}

