<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Fakes;

use Closure;
use Illuminate\View\Component;

class FakeIconComponent extends Component
{
    public function render(): Closure
    {
        return static function (array $data): string {
            $attributes = $data['attributes'];

            return '<svg '.$attributes->toHtml().' aria-hidden="true"></svg>';
        };
    }
}
