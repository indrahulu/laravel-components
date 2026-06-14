<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Concerns;

trait HasEnumOptions
{
    /** @return list<int|string> */
    public static function values(): array
    {
        return array_column(static::cases(), 'value');
    }

    /** @return list<array{value:int|string,label:string}> */
    public static function options(): array
    {
        return array_map(
            static fn (self $case): array => [
                'value' => $case->value,
                'label' => $case->label(),
            ],
            static::cases(),
        );
    }
}
