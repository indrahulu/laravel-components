<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Modal;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\TestCase;

class RenderingTest extends TestCase
{
    public function test_it_renders_modal_panel_with_title_description_and_body(): void
    {
        $html = Blade::render(
            '<x-comp::modal id="user-modal" title="User Form" description="Fill required fields">Body</x-comp::modal>'
        );

        $this->assertStringContainsString('data-modal-id="user-modal"', $html);
        $this->assertStringContainsString('data-testid="modal-panel"', $html);
        $this->assertStringContainsString('User Form', $html);
        $this->assertStringContainsString('Fill required fields', $html);
        $this->assertStringContainsString('Body', $html);
    }

    public function test_it_renders_custom_header_and_footer_slots(): void
    {
        $html = Blade::render(
            <<<'BLADE'
            <x-comp::modal id="slot-modal">
                <x-slot:header>
                    <h2>Custom Header</h2>
                </x-slot:header>

                Body

                <x-slot:footer>
                    Footer Actions
                </x-slot:footer>
            </x-comp::modal>
            BLADE
        );

        $this->assertStringContainsString('Custom Header', $html);
        $this->assertStringContainsString('Footer Actions', $html);
    }
}


