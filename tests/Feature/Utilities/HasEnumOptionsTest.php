<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests\Feature\Utilities;

use Indrahulu\LaravelComponents\Concerns\HasEnumOptions;
use Indrahulu\LaravelComponents\Tests\TestCase;

class HasEnumOptionsTest extends TestCase
{
    public function test_it_exposes_values_and_options_from_enum_cases(): void
    {
        $this->assertSame(['draft', 'published'], UtilityContentStatus::values());
        $this->assertSame([
            ['value' => 'draft', 'label' => 'Draft'],
            ['value' => 'published', 'label' => 'Published'],
        ], UtilityContentStatus::options());
    }
}

enum UtilityContentStatus: string
{
    use HasEnumOptions;

    case Draft = 'draft';
    case Published = 'published';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Published => 'Published',
        };
    }
}
