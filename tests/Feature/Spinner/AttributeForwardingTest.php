<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Spinner;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class AttributeForwardingTest extends TestCase
{
    public function test_it_forwards_wrapper_attributes(): void
    {
        $html = Blade::render('<x-comp::spinner class="mt-2" id="loading-id" data-test="spinner" />');

        $this->assertStringContainsString('mt-2', $html);
        $this->assertStringContainsString('id="loading-id"', $html);
        $this->assertStringContainsString('data-test="spinner"', $html);
    }

    public function test_it_applies_spinner_class_and_label_class_to_expected_elements(): void
    {
        $html = Blade::render(
            '<x-comp::spinner label="Memuat" spinnerClass="spinner-custom" labelClass="label-custom" />'
        );

        $this->assertStringContainsString('spinner-custom', $html);
        $this->assertStringContainsString('label-custom', $html);
    }
}
