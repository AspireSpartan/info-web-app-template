<?php

use App\Support\ImageStore;
use App\Support\RichText;
use App\Support\SiteContent;
use Illuminate\Support\HtmlString;

if (! function_exists('content')) {
    /** An editable text from config/content.php, as plain text. */
    function content(string $key): string
    {
        return app(SiteContent::class)->text($key);
    }
}

if (! function_exists('rich')) {
    /** Escaped text in which *words* are highlighted and line breaks are kept. */
    function rich(?string $text): HtmlString
    {
        return RichText::render($text);
    }
}

if (! function_exists('image_url')) {
    /** The address of a stored upload, a file in public/, or an outside picture. */
    function image_url(?string $path, string $fallback = 'images/placeholder.svg'): string
    {
        return app(ImageStore::class)->url($path ?: $fallback);
    }
}
