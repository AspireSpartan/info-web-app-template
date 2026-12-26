<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ImageStore;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Lists, adds, edits and deletes one kind of content.
 *
 * Every content screen works the same way, so each one only says what is
 * different about it: the model, the names, the checks, and the columns.
 * Its form fields are in resources/views/admin/records/forms.
 */
abstract class RecordController extends Controller
{
    /** @var class-string<Model> */
    protected string $model;

    /** The last part of the web address, the route names and the form view. */
    protected string $resource;

    protected string $singular;

    protected string $title;

    /** Columns that hold an uploaded picture. The first one is shown in the list. @var list<string> */
    protected array $images = [];

    /** Whether an admin arranges the list by hand (see HasSortOrder). */
    protected bool $sortable = false;

    /** Choices for "Sort by": label => [column, direction]. The first is the default. @var array<string, array{string, string}> */
    protected array $sorts = [];

    /** The page in config/content.php with the heading above this list, if any. */
    protected ?string $contentPage = null;

    public function __construct(protected readonly ImageStore $imageStore) {}

    /**
     * @param  Model|null  $record  the row being edited, or null for a new one
     * @return array<string, mixed>
     */
    abstract protected function rules(?Model $record): array;

    /** @return array<string, string> attribute => column heading */
    abstract protected function columns(): array;

    public function index(Request $request): View
    {
        $sort = array_key_exists($request->string('sort')->toString(), $this->sorts)
            ? $request->string('sort')->toString()
            : array_key_first($this->sorts);
        $search = $request->string('search')->toString();

        $query = $this->filter($this->model::query()->search($search), $request);

        if ($this->sortable) {
            $query->ordered();
        } else {
            [$column, $direction] = $this->sorts[$sort];
            $query->orderBy($column, $direction)->orderByDesc('id');
        }

        return view('admin.records.index', $this->shared([
            'records' => $query->paginate(config('site.per_page.admin'))->withQueryString(),
            'columns' => $this->columns(),
            'filters' => $this->filters(),
            'sorts' => array_keys($this->sorts),
            'sort' => $sort,
            'search' => $search,
        ]));
    }

    public function create(): View
    {
        return $this->form(new $this->model);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new $this->model);

        return $this->backToList("The {$this->singular} was added.");
    }

    public function edit(string $record): View
    {
        return $this->form($this->model::findOrFail($record));
    }

    public function update(Request $request, string $record): RedirectResponse
    {
        $this->save($request, $this->model::findOrFail($record));

        return $this->backToList("The {$this->singular} was saved.");
    }

    public function destroy(string $record): RedirectResponse
    {
        $this->delete($this->model::findOrFail($record));

        return $this->backToList("The {$this->singular} was deleted.");
    }

    public function destroyMany(Request $request): RedirectResponse
    {
        $ids = $request->validate([
            'ids' => ['required', 'array', 'max:100'],
            'ids.*' => ['integer'],
        ], ['ids.required' => 'Please tick at least one row first.'])['ids'];

        $records = $this->model::findMany($ids)->each(fn (Model $record) => $this->delete($record));

        return $this->backToList("Deleted: {$records->count()}.");
    }

    public function move(Request $request, string $record): RedirectResponse
    {
        abort_unless($this->sortable, 404);

        $direction = $request->validate(['direction' => ['required', 'in:up,down']])['direction'];
        $this->model::findOrFail($record)->move($direction);

        return back();
    }

    /** Extra choices above the list: name => [value => label]. @return array<string, array<string, string>> */
    protected function filters(): array
    {
        return [];
    }

    protected function filter(Builder $query, Request $request): Builder
    {
        return $query;
    }

    /** A last chance to change the checked values before they are stored. */
    protected function prepare(array $data, Request $request): array
    {
        return $data;
    }

    private function save(Request $request, Model $record): void
    {
        $rules = $this->rules($record->exists ? $record : null);

        foreach ($this->images as $image) {
            $rules[$image] ??= ImageStore::rules();
        }

        $data = $this->prepare(Arr::except($request->validate($rules), $this->images), $request);
        $replaced = [];

        foreach ($this->images as $image) {
            if ($request->hasFile($image)) {
                $replaced[] = $record->$image;
                $data[$image] = $this->imageStore->put($request->file($image), $this->resource);
            } elseif ($request->boolean("remove_$image") && ! in_array('required', $rules[$image], true)) {
                $replaced[] = $record->$image;
                $data[$image] = null;
            }
        }

        $record->fill($data)->save();

        // Old files go last, so that a failed save never loses a picture.
        array_map($this->imageStore->delete(...), $replaced);
    }

    private function delete(Model $record): void
    {
        DB::transaction(fn () => $record->delete());

        foreach ($this->images as $image) {
            $this->imageStore->delete($record->$image);
        }
    }

    private function form(Model $record): View
    {
        return view('admin.records.form', $this->shared(['record' => $record]));
    }

    private function shared(array $data): array
    {
        return [
            'resource' => $this->resource,
            'singular' => $this->singular,
            'title' => $this->title,
            'thumbnail' => $this->images[0] ?? null,
            'sortable' => $this->sortable,
            'contentPage' => $this->contentPage,
            ...$data,
        ];
    }

    private function backToList(string $message): RedirectResponse
    {
        return to_route("admin.{$this->resource}.index")->with('success', $message);
    }
}
