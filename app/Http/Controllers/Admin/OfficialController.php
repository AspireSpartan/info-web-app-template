<?php

namespace App\Http\Controllers\Admin;

use App\Models\Official;
use Illuminate\Database\Eloquent\Model;

class OfficialController extends RecordController
{
    protected string $model = Official::class;

    protected string $resource = 'officials';

    protected string $singular = 'official';

    protected string $title = 'Public officials';

    protected array $images = ['picture', 'icon'];

    protected bool $sortable = true;

    protected ?string $contentPage = 'officials';

    protected function rules(?Model $record): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
        ];
    }

    protected function columns(): array
    {
        return ['name' => 'Name', 'position' => 'Position'];
    }
}
