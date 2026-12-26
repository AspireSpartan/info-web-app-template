<?php

namespace App\Http\Controllers\Admin;

use App\Models\Announcement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnnouncementController extends RecordController
{
    protected string $model = Announcement::class;

    protected string $resource = 'announcements';

    protected string $singular = 'announcement';

    protected string $title = 'Announcements';

    protected array $sorts = [
        'Newest' => ['date', 'desc'],
        'Oldest' => ['date', 'asc'],
        'Title' => ['title', 'asc'],
    ];

    protected ?string $contentPage = 'home';

    protected function rules(?Model $record): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            // A category that was since taken out of the settings may be kept.
            'category' => ['required', Rule::in([...config('site.announcement_categories'), $record?->category])],
            'office' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date_format:Y-m-d'],
            'content' => ['required', 'string', 'max:5000'],
            'is_new' => ['boolean'],
        ];
    }

    protected function columns(): array
    {
        return ['title' => 'Title', 'category' => 'Category', 'office' => 'Office', 'date' => 'Date', 'is_new' => 'Recent'];
    }

    protected function filters(): array
    {
        $categories = config('site.announcement_categories');

        return ['category' => ['' => 'All categories', ...array_combine($categories, $categories)]];
    }

    protected function filter(Builder $query, Request $request): Builder
    {
        return $query->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')->toString()));
    }
}
