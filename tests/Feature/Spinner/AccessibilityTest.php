<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Spinner;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AccessibilityTest extends TestCase
{
    public function test_it_sets_status_role_on_wrapper(): void
    {
        $html = Blade::render('<x-comp::spinner />');

        $this->assertStringContainsString('role="status"', $html);
    }

    public function test_spinner_visual_is_marked_as_aria_hidden(): void
    {
        $html = Blade::render('<x-comp::spinner />');

        $this->assertStringContainsString('aria-hidden="true"', $html);
    }
}
