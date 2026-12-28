<?php

namespace Jargoud\LaravelBackpackDropzone\Tests;

use Jargoud\LaravelBackpackDropzone\LaravelBackpackDropzoneServiceProvider;
use Orchestra\Testbench\TestCase;

class ExampleTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [LaravelBackpackDropzoneServiceProvider::class];
    }

    /** @test */
    public function true_is_true()
    {
        $this->assertTrue(true);
    }
}
