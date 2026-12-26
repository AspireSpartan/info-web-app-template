<?php

namespace App\Http\Controllers\Admin;

use App\Models\Project;
use Illuminate\Database\Eloquent\Model;

class ProjectController extends RecordController
{
    protected string $model = Project::class;

    protected string $resource = 'projects';

    protected string $singular = 'project';

    protected string $title = 'Projects';

    protected array $images = ['image'];

    protected array $sorts = [
        'Newest' => ['created_at', 'desc'],
        'Oldest' => ['created_at', 'asc'],
        'Title' => ['title', 'asc'],
    ];

    protected ?string $contentPage = 'news';

    protected function rules(?Model $record): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'site' => ['required', 'string', 'max:255'],
            'scope' => ['required', 'string', 'max:5000'],
            'outcome' => ['required', 'string', 'max:5000'],
            'url' => ['nullable', 'url:http,https', 'max:2048'],
        ];
    }

    protected function columns(): array
    {
        return ['title' => 'Title', 'site' => 'Site', 'created_at' => 'Added'];
    }
}
