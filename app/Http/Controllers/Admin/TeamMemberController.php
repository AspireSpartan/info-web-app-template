<?php

namespace App\Http\Controllers\Admin;

use App\Models\TeamMember;
use App\Support\Icons;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeamMemberController extends RecordController
{
    protected string $model = TeamMember::class;

    protected string $resource = 'team';

    protected string $singular = 'team member';

    protected string $title = 'Team';

    protected array $images = ['image'];

    protected bool $sortable = true;

    protected ?string $contentPage = 'about';

    protected function rules(?Model $record): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'social_links' => ['nullable', 'array', 'max:6'],
            'social_links.*.icon' => ['required', Rule::in(array_keys(Icons::SOCIAL))],
            'social_links.*.url' => ['required', 'url:http,https', 'max:2048'],
        ];
    }

    protected function columns(): array
    {
        return ['name' => 'Name', 'role' => 'Role'];
    }

    protected function prepare(array $data, Request $request): array
    {
        return [...$data, 'social_links' => array_values($data['social_links'] ?? [])];
    }
}
