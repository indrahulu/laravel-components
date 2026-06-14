<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Card;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class RenderingTest extends TestCase
{
    public function test_it_renders_card_with_default_wrapper_and_body(): void
    {
        $html = Blade::render('<x-comp::card>Card Content</x-comp::card>');

        $this->assertStringContainsString('<article', $html);
        $this->assertStringContainsString('Card Content', $html);
        $this->assertStringContainsString('text-text-secondary', $html);
    }

    public function test_it_renders_header_actions_and_footer_slots(): void
    {
        $html = Blade::render(
            <<<'BLADE'
            <x-comp::card title="Title" subtitle="Subtitle">
                <x-slot:actions>
                    <button type="button">More</button>
                </x-slot:actions>

                Body

                <x-slot:footer>
                    Footer Content
                </x-slot:footer>
            </x-comp::card>
            BLADE
        );

        $this->assertStringContainsString('<header', $html);
        $this->assertStringContainsString('Title', $html);
        $this->assertStringContainsString('Subtitle', $html);
        $this->assertStringContainsString('More', $html);
        $this->assertStringContainsString('<footer', $html);
        $this->assertStringContainsString('Footer Content', $html);
    }
}

