<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Modal;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AccessibilityTest extends TestCase
{
    public function test_it_uses_generated_aria_labelledby_and_describedby_when_title_and_description_exist(): void
    {
        $html = Blade::render(
            '<x-comp::modal id="user-modal" title="User Form" description="Fill required fields">Body</x-comp::modal>'
        );

        $this->assertStringContainsString('aria-labelledby="user-modal-title"', $html);
        $this->assertStringContainsString('aria-describedby="user-modal-description"', $html);
        $this->assertStringContainsString('id="user-modal-title"', $html);
        $this->assertStringContainsString('id="user-modal-description"', $html);
    }

    public function test_it_uses_explicit_aria_overrides_when_provided(): void
    {
        $html = Blade::render(
            '<x-comp::modal id="user-modal" ariaLabelledBy="custom-title" ariaDescribedBy="custom-description">Body</x-comp::modal>'
        );

        $this->assertStringContainsString('aria-labelledby="custom-title"', $html);
        $this->assertStringContainsString('aria-describedby="custom-description"', $html);
    }
}


