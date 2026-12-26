<?php

namespace App\Http\Controllers\Admin;

use App\Models\PartnerLogo;
use App\Support\ImageStore;
use Illuminate\Database\Eloquent\Model;

class PartnerLogoController extends RecordController
{
    protected string $model = PartnerLogo::class;

    protected string $resource = 'partner-logos';

    protected string $singular = 'logo';

    protected string $title = 'Partner logos';

    protected array $images = ['image'];

    protected bool $sortable = true;

    protected ?string $contentPage = 'news';

    protected function rules(?Model $record): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'image' => ImageStore::rules(required: $record === null),
        ];
    }

    protected function columns(): array
    {
        return ['name' => 'Name'];
    }
}
