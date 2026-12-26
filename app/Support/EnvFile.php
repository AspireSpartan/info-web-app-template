<?php

namespace App\Support;

use RuntimeException;

class EnvFile
{
    /** Changes one line of .env and leaves the rest as it is. */
    public function set(string $key, string $value): void
    {
        $path = $this->path();
        $text = file_get_contents($path);
        $line = "$key=$value";
        $pattern = '/^'.preg_quote($key, '/').'=.*$/m';

        $text = preg_match($pattern, $text)
            ? preg_replace($pattern, $line, $text)
            : rtrim($text).PHP_EOL.$line.PHP_EOL;

        file_put_contents($path, $text);
    }

    public function path(): string
    {
        $path = app()->environmentFilePath();

        if (! is_file($path)) {
            throw new RuntimeException('There is no .env file yet. Copy .env.example to .env first.');
        }

        return $path;
    }
}
