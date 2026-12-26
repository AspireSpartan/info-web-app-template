<?php

namespace App\Http\Controllers\Admin;

use App\Models\NewsItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class NewsController extends RecordController
{
    protected string $model = NewsItem::class;

    protected string $resource = 'news';

    protected string $singular = 'news item';

    protected string $title = 'News';

    protected array $images = ['picture'];

    protected array $sorts = [
        'Newest' => ['date', 'desc'],
        'Oldest' => ['date', 'asc'],
        'Most viewed' => ['views', 'desc'],
        'Least viewed' => ['views', 'asc'],
    ];

    protected ?string $contentPage = 'news';

    protected function rules(?Model $record): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date_format:Y-m-d'],
            'url' => ['nullable', 'url:http,https', 'max:2048'],
            'sponsored' => ['boolean'],
        ];
    }

    protected function columns(): array
    {
        return ['title' => 'Title', 'author' => 'Author', 'date' => 'Date', 'sponsored' => 'Sponsored', 'views' => 'Views'];
    }

    protected function filters(): array
    {
        return ['sponsored' => ['' => 'All news', '1' => 'Sponsored', '0' => 'Not sponsored']];
    }

    protected function filter(Builder $query, Request $request): Builder
    {
        return $query->when($request->filled('sponsored'), fn ($query) => $query->where('sponsored', $request->boolean('sponsored')));
    }
}
