<?php

declare(strict_types=1);

namespace Indrahulu\LaravelComponents\Tests;

use Illuminate\Support\Facades\Blade;
use Indrahulu\LaravelComponents\Tests\Fakes\FakeIconComponent;
use Indrahulu\LaravelComponents\LaravelComponentsServiceProvider;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function getPackageProviders($app): array
    {
        return [
            LaravelComponentsServiceProvider::class,
        ];
    }

    protected function setUp(): void
    {
        parent::setUp();

        Blade::component(FakeIconComponent::class, 'icon');
    }
}
