<?php

namespace Jargoud\LaravelBackpackDropzone\Tests;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Jargoud\LaravelBackpackDropzone\Providers\LaravelBackpackDropzoneServiceProvider;
use Jargoud\LaravelBackpackDropzone\Rules\Dropzone;
use Orchestra\Testbench\TestCase;

class DropzoneRuleTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [LaravelBackpackDropzoneServiceProvider::class];
    }

    public function test_it_checks_the_stored_file_mime_type(): void
    {
        config(['dropzone.storage.destination_disk' => 'dropzone']);
        Storage::fake('dropzone')->put('file.txt', 'content');

        $valid = Validator::make(['file' => 'file.txt'], ['file' => [new Dropzone(['text/plain'])]]);
        $invalid = Validator::make(['file' => 'file.txt'], ['file' => [new Dropzone(['image/png'])]]);

        $this->assertTrue($valid->passes());
        $this->assertSame(
            'The file field must be a file of type: image/png.',
            $invalid->errors()->first('file')
        );
    }
}
