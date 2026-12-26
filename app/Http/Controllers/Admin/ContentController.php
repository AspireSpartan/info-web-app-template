<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ImageStore;
use App\Support\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Edits the texts and pictures listed in config/content.php. */
class ContentController extends Controller
{
    public function __construct(
        private readonly SiteContent $content,
        private readonly ImageStore $images,
    ) {}

    public function edit(string $page): View
    {
        return view('admin.content', [
            'page' => $page,
            'settings' => config("content.$page") ?? abort(404),
            'content' => $this->content,
        ]);
    }

    public function update(Request $request, string $page): RedirectResponse
    {
        abort_unless(config()->has("content.$page"), 404);

        $fields = $this->content->fieldsOf($page);
        $rules = $names = [];

        foreach ($fields as $key => $field) {
            $rules[$key] = match ($field['type']) {
                'image' => ImageStore::rules(),
                'text' => ['nullable', 'string', 'max:255'],
                'textarea' => ['nullable', 'string', 'max:5000'],
            };
            $names[$key] = strtolower($field['label']);
        }

        $request->validate($rules, attributes: $names);

        foreach ($fields as $key => $field) {
            if ($field['type'] !== 'image') {
                if ($request->has($key)) {
                    $value = $request->string($key)->toString();
                    $this->content->save($key, $value === $field['default'] ? null : $value);
                }
            } elseif ($request->hasFile($key)) {
                $this->content->save($key, $this->images->put($request->file($key), 'pages'));
            } elseif ($request->boolean("remove_$key")) {
                $this->content->save($key, null);
            }
        }

        return back()->with('success', 'The page was saved.');
    }
}
