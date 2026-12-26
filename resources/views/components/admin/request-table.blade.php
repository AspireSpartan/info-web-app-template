@props(['records'])
<div class="relative overflow-x-auto">
    <table class="w-full min-w-2xl text-left text-sm">
        <thead class="border-b border-gray-200 text-xs text-gray-600 uppercase">
            <tr><th class="p-3">Reference</th><th class="p-3">Name</th><th class="p-3">About</th><th class="p-3">Status</th><th class="p-3">Sent</th></tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach ($records as $record)
                <tr class="hover:bg-gray-50">
                    <td class="p-3 whitespace-nowrap"><a href="{{ route('admin.requests.show', [$record->type(), $record]) }}" class="font-mono font-semibold text-blue-700 hover:underline">{{ $record->reference }}</a></td>
                    <td class="p-3 wrap-anywhere">{{ $record->applicant() }}</td>
                    <td class="p-3 wrap-anywhere">{{ $record->subject() }}</td>
                    <td class="p-3">
                        <x-ui.badge :tone="$record->status->tone()">{{ $record->status->label() }}</x-ui.badge>
                        @if ($record instanceof App\Models\Concern && $record->priority !== App\Enums\ConcernPriority::Normal)
                            <x-ui.badge :tone="$record->priority->tone()">{{ $record->priority->label() }}</x-ui.badge>
                        @endif
                    </td>
                    <td class="p-3 whitespace-nowrap">{{ $record->created_at->format('M d, Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
