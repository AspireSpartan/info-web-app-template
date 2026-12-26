<?php

namespace App\Http\Controllers\Site;

use App\Enums\RequestType;
use App\Http\Controllers\Controller;
use App\Support\RequestReceipt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

/** The online forms, their receipts, and "Track a request". */
class ServiceRequestController extends Controller
{
    public function create(RequestType $type): View
    {
        abort_unless($type->isEnabled(), 404);

        return view("site.services.{$type->value}", ['type' => $type]);
    }

    public function store(RequestType $type): RedirectResponse
    {
        abort_unless($type->isEnabled(), 404);

        // Resolving the form request runs its checks.
        $record = $type->model()::create(app($type->formRequest())->answers());

        // Signed links cannot be guessed or changed, and stop working after a day.
        return redirect(URL::temporarySignedRoute('services.done', now()->addDay(), $record->reference));
    }

    public function done(string $reference): View
    {
        $record = RequestType::find($reference) ?? abort(404);

        return view('site.services.done', [
            'record' => $record,
            'receiptUrl' => URL::temporarySignedRoute('services.receipt', now()->addDay(), $record->reference),
        ]);
    }

    public function receipt(string $reference): Response
    {
        return RequestReceipt::download(RequestType::find($reference) ?? abort(404));
    }

    public function track(): View
    {
        return view('site.services.track', ['reference' => null, 'record' => null]);
    }

    public function lookUp(Request $request): View
    {
        $data = $request->validate(['reference' => ['required', 'string', 'max:20']]);

        // Only the status is shown, because anybody can type a number here.
        return view('site.services.track', [
            'reference' => $data['reference'],
            'record' => RequestType::find($data['reference']),
        ]);
    }
}
