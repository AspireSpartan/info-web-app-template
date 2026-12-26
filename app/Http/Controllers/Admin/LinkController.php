<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LinkGroup;
use App\Models\Link;
use App\Support\Icons;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LinkController extends RecordController
{
    protected string $model = Link::class;

    protected string $resource = 'links';

    protected string $singular = 'link';

    protected string $title = 'Footer links';

    protected bool $sortable = true;

    protected ?string $contentPage = 'footer';

    protected function rules(?Model $record): array
    {
        return [
            'group' => ['required', Rule::enum(LinkGroup::class)],
            'title' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url:http,https', 'max:2048'],
            'icon' => ['nullable', 'required_if:group,social', Rule::in(array_keys(Icons::SOCIAL))],
        ];
    }

    protected function columns(): array
    {
        return ['title' => 'Title', 'group' => 'Shown in', 'url' => 'Address'];
    }

    protected function filters(): array
    {
        return ['group' => ['' => 'All links', ...collect(LinkGroup::cases())->mapWithKeys(fn (LinkGroup $group) => [$group->value => $group->label()])]];
    }

    protected function filter(Builder $query, Request $request): Builder
    {
        return $query
            ->when(LinkGroup::tryFrom($request->string('group')->toString()), fn ($query, $group) => $query->where('group', $group))
            ->orderBy('group');
    }

    protected function prepare(array $data, Request $request): array
    {
        return [...$data, 'icon' => $data['group'] === LinkGroup::Social->value ? $data['icon'] : null];
    }
}
