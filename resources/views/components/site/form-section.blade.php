@props(['title'])
<fieldset class="min-w-0 border-b border-gray-200 pb-8">
    <legend class="mb-4 text-xl font-semibold text-gray-700 sm:text-2xl">{{ $title }}</legend>
    <div class="grid gap-5 md:grid-cols-2">{{ $slot }}</div>
</fieldset>
