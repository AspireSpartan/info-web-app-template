<x-layouts.admin title="Messages">
    <x-admin.panel>
        <x-admin.search :$search :filters="['unread' => ['' => 'All messages', '1' => 'Unread']]" />
        @forelse ($messages as $message)
            <a href="{{ route('admin.messages.show', $message) }}" @class(['flex flex-wrap items-baseline gap-x-4 gap-y-1 border-b border-gray-100 px-3 py-4 text-sm last:border-0 hover:bg-gray-50', 'bg-amber-50/60 font-semibold' => ! $message->read_at])>
                <span class="w-full wrap-anywhere sm:w-48">@if (! $message->read_at)<span class="mr-1 inline-block size-2 rounded-full bg-red-600"></span><span class="sr-only">Unread: </span>@endif{{ $message->name }}</span>
                <span class="min-w-0 flex-1 truncate">{{ $message->subject }} <span class="font-normal text-gray-600">{{ $message->message }}</span></span>
                <time class="text-xs font-normal text-gray-600" datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('M d, Y') }}</time>
            </a>
        @empty
            <x-ui.empty>{{ $search === '' && ! $unreadOnly ? 'No messages yet.' : 'Nothing matches your search.' }}</x-ui.empty>
        @endforelse
        <div class="mt-5">{{ $messages->links() }}</div>
    </x-admin.panel>
</x-layouts.admin>
