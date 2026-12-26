@props(['search', 'filters' => [], 'sorts' => [], 'sort' => null])
{{-- The search box and choices above every list. Choices apply at once. --}}
<form method="GET" role="search" class="mb-5 flex flex-wrap items-center gap-3" x-data>
    <div class="relative w-full sm:w-72">
        <i class="fa-solid fa-magnifying-glass absolute top-1/2 left-3 -translate-y-1/2 text-sm text-gray-500" aria-hidden="true"></i>
        <input type="search" name="search" value="{{ $search }}" aria-label="Search" placeholder="Search" class="field pl-9">
    </div>
    @foreach ($filters as $name => $options)
        <select name="{{ $name }}" aria-label="Filter by {{ $name }}" @change="$root.requestSubmit()" class="field w-auto! max-w-full">
            @foreach ($options as $value => $text)
                <option value="{{ $value }}" @selected((string) request($name) === (string) $value)>{{ $text }}</option>
            @endforeach
        </select>
    @endforeach
    @if (count($sorts) > 1)
        <select name="sort" aria-label="Sort by" @change="$root.requestSubmit()" class="field w-auto!">
            @foreach ($sorts as $name)
                <option @selected($sort === $name)>{{ $name }}</option>
            @endforeach
        </select>
    @endif
    <x-ui.button variant="dark">Search</x-ui.button>
</form>
