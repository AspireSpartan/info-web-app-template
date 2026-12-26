<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

class RichText
{
    /**
     * Everything is escaped first, so whatever is typed in the admin area
     * can never become a tag or a script on the page.
     */
    public static function render(?string $text): HtmlString
    {
        $safe = preg_replace('/\*([^*\n]+)\*/u', '<span class="rich-highlight">$1</span>', e($text ?? ''));

        return new HtmlString(nl2br($safe));
    }

    public static function plain(?string $text): string
    {
        return preg_replace('/\*([^*\n]+)\*/u', '$1', $text ?? '');
    }
}
