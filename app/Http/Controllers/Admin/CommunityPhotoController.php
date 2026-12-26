<?php

namespace App\Http\Controllers\Admin;

use App\Models\CommunityPhoto;
use App\Support\ImageStore;
use Illuminate\Database\Eloquent\Model;

class CommunityPhotoController extends RecordController
{
    protected string $model = CommunityPhoto::class;

    protected string $resource = 'community-photos';

    protected string $singular = 'photo';

    protected string $title = 'Community photos';

    protected array $images = ['image'];

    protected bool $sortable = true;

    protected ?string $contentPage = 'about';

    protected function rules(?Model $record): array
    {
        return [
            'title' => ['nullable', 'string', 'max:255'],
            'image' => ImageStore::rules(required: $record === null),
        ];
    }

    protected function columns(): array
    {
        return ['title' => 'Title'];
    }
}
