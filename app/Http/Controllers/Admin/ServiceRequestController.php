<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ConcernPriority;
use App\Enums\RequestStatus;
use App\Enums\RequestType;
use App\Http\Controllers\Controller;
use App\Models\Concern;
use App\Models\ServiceRequest;
use App\Support\RequestReceipt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Lists and handles the requests that citizens send, whatever their type. */
class ServiceRequestController extends Controller
{
    public function index(Request $request, RequestType $type): View
    {
        $status = RequestStatus::tryFrom($request->string('status')->toString());

        return view('admin.requests.index', [
            'type' => $type,
            'status' => $status,
            'search' => $search = $request->string('search')->toString(),
            'records' => $type->model()::search($search)
                ->when($status, fn ($query) => $query->where('status', $status))
                ->latest()->latest('id')
                ->paginate(config('site.per_page.admin'))
                ->withQueryString(),
        ]);
    }

    public function show(RequestType $type, string $record): View
    {
        return view('admin.requests.show', ['type' => $type, 'record' => $this->find($type, $record)]);
    }

    public function update(Request $request, RequestType $type, string $record): RedirectResponse
    {
        $record = $this->find($type, $record);

        $data = $request->validate([
            'status' => ['required', Rule::enum(RequestStatus::class)->only($type->statuses())],
            'priority' => ['sometimes', Rule::enum(ConcernPriority::class)],
        ]);

        $record->status = $data['status'];

        if ($record instanceof Concern && isset($data['priority'])) {
            $record->priority = $data['priority'];
        }

        $record->save();

        return back()->with('success', "{$record->reference} was updated.");
    }

    public function destroy(RequestType $type, string $record): RedirectResponse
    {
        $record = $this->find($type, $record);
        $record->delete();

        return to_route('admin.requests.index', $type)->with('success', "{$record->reference} was deleted.");
    }

    public function receipt(RequestType $type, string $record): Response
    {
        return RequestReceipt::download($this->find($type, $record));
    }

    private function find(RequestType $type, string $record): ServiceRequest
    {
        return $type->model()::findOrFail($record);
    }
}
