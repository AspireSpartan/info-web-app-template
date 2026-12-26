<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Http\UploadedFile;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    protected function signIn(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    /** A real 1x1 picture, so that no image extension is needed. */
    protected function picture(string $name = 'photo.png'): UploadedFile
    {
        return $this->upload($name, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        ));
    }

    /**
     * An upload whose kind is read from its contents, as on a live site.
     * UploadedFile::fake() would go by the name instead.
     */
    protected function upload(string $name, string $contents): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'upload');
        file_put_contents($path, $contents);

        return new UploadedFile($path, $name, 'image/png', test: true);
    }
}
