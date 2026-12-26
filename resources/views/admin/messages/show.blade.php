<x-layouts.admin title="Message">
    <x-slot:actions>
        <x-ui.button variant="quiet" :href="route('admin.messages.index')" icon="fa-solid fa-arrow-left">Back to the list</x-ui.button>
        <form action="{{ route('admin.messages.update', $message) }}" method="POST">
            @csrf
            @method('PUT')
            <x-ui.button variant="quiet" name="read" value="0">Mark as unread</x-ui.button>
        </form>
        <x-admin.delete :action="route('admin.messages.destroy', $message)" name="this message" />
    </x-slot:actions>
    <x-admin.panel>
        <h2 class="text-xl font-semibold wrap-anywhere">{{ $message->subject }}</h2>
        <p class="mt-2 text-sm wrap-anywhere text-gray-700">{{ $message->name }} · <a href="mailto:{{ rawurlencode($message->email) }}?subject={{ rawurlencode('Re: '.$message->subject) }}" class="text-blue-700 hover:underline">{{ $message->email }}</a> · {{ $message->created_at->format('F j, Y, g:i A') }}</p>
        <p class="mt-6 border-t border-gray-100 pt-6 wrap-anywhere whitespace-pre-line">{{ $message->message }}</p>
    </x-admin.panel>
</x-layouts.admin>
