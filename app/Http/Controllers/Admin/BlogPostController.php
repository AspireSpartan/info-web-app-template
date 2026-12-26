<?php

namespace App\Http\Controllers\Admin;

use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Model;

class BlogPostController extends RecordController
{
    protected string $model = BlogPost::class;

    protected string $resource = 'blog';

    protected string $singular = 'article';

    protected string $title = 'Articles';

    protected array $images = ['image', 'author_image'];

    protected array $sorts = [
        'Newest' => ['published_at', 'desc'],
        'Oldest' => ['published_at', 'asc'],
        'Title' => ['title', 'asc'],
    ];

    protected ?string $contentPage = 'news';

    protected function rules(?Model $record): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:50000'],
            'author' => ['required', 'string', 'max:255'],
            'author_title' => ['nullable', 'string', 'max:255'],
            'published_at' => ['required', 'date_format:Y-m-d'],
        ];
    }

    protected function columns(): array
    {
        return ['title' => 'Title', 'author' => 'Author', 'published_at' => 'Published'];
    }
}
