<?php

namespace App\Support;

use App\Models\PageContent;
use InvalidArgumentException;

/**
 * Reads and saves the texts and pictures listed in config/content.php.
 * One instance lives for one request, so the table is read once per page.
 */
class SiteContent
{
    /** @var array<string, string|null>|null */
    private ?array $saved = null;

    public function __construct(private readonly ImageStore $images) {}

    public function text(string $key): string
    {
        $value = $this->saved()[$key] ?? $this->field($key)['default'];

        return strtr($value, [':site' => config('site.name'), ':place' => config('site.place')]);
    }

    /** What the admin form shows: the text as typed, with :site and :place left in. */
    public function raw(string $key): string
    {
        return $this->saved()[$key] ?? $this->field($key)['default'];
    }

    /** @return array{label: string, type: string, default: string} */
    public function field(string $key): array
    {
        foreach (config('content') as $page) {
            foreach ($page['groups'] as $fields) {
                if (isset($fields[$key])) {
                    return $fields[$key];
                }
            }
        }

        throw new InvalidArgumentException("[$key] is not listed in config/content.php.");
    }

    /** @return array<string, array{label: string, type: string, default: string}> */
    public function fieldsOf(string $page): array
    {
        return array_merge(...array_values(config("content.$page.groups")));
    }

    public function save(string $key, ?string $value): void
    {
        $field = $this->field($key);
        $previous = $this->saved()[$key] ?? null;

        if ($value === null) {
            PageContent::where('key', $key)->delete();
        } else {
            PageContent::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        if ($field['type'] === 'image' && $previous !== $value) {
            $this->images->delete($previous);
        }

        $this->saved = null;
    }

    /** @return array<string, string|null> */
    private function saved(): array
    {
        return $this->saved ??= PageContent::pluck('value', 'key')
            ->map(fn (?string $value) => $value ?? '')
            ->all();
    }
}
