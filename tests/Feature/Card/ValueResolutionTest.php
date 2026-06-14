<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Card;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class ValueResolutionTest extends TestCase
{
    public function test_it_uses_custom_wrapper_tag_when_supported(): void
    {
        $html = Blade::render('<x-comp::card as="section">Body</x-comp::card>');

        $this->assertStringContainsString('<section', $html);
        $this->assertStringContainsString('</section>', $html);
    }

    public function test_it_falls_back_to_article_tag_for_unsupported_wrapper_tag(): void
    {
        $html = Blade::render('<x-comp::card as="main">Body</x-comp::card>');

        $this->assertStringContainsString('<article', $html);
        $this->assertStringContainsString('</article>', $html);
        $this->assertStringNotContainsString('<main', $html);
    }

    public function test_it_trims_title_and_subtitle_values(): void
    {
        $html = Blade::render('<x-comp::card title="  Overview  " subtitle="  Monthly Summary  ">Body</x-comp::card>');

        $this->assertStringContainsString('Overview', $html);
        $this->assertStringContainsString('Monthly Summary', $html);
    }
}

