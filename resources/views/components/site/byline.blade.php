@props(['post'])
<div {{ $attributes->class('flex items-center gap-3') }}>
    <img src="{{ image_url($post->author_image, 'images/person.svg') }}" alt="" class="size-10 rounded-full bg-gray-200 object-cover object-top" loading="lazy">
    <div class="min-w-0 text-sm">
        <p class="font-semibold wrap-break-word">{{ $post->author }}</p>
        <p class="text-gray-600">{{ $post->author_title }}</p>
    </div>
</div>
