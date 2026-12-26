<?php

namespace App\Http\Controllers\Admin;

use App\Models\Offer;
use App\Support\Icons;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class OfferController extends RecordController
{
    protected string $model = Offer::class;

    protected string $resource = 'offers';

    protected string $singular = 'offer';

    protected string $title = 'What we offer';

    protected array $images = ['image'];

    protected bool $sortable = true;

    protected ?string $contentPage = 'about';

    protected function rules(?Model $record): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'icon' => ['required', Rule::in(array_keys(Icons::OFFERS))],
        ];
    }

    protected function columns(): array
    {
        return ['title' => 'Title', 'description' => 'Description'];
    }
}
