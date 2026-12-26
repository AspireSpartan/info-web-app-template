<x-layouts.site :title="$project->title">
    <article class="mx-auto max-w-4xl px-4 pt-28 pb-16">
        <a href="{{ route('projects.index') }}" class="text-sm font-semibold text-indigo-700 hover:underline"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> All projects</a>
        <h1 class="mt-6 font-display text-3xl leading-tight font-bold wrap-break-word sm:text-4xl">{{ $project->title }}</h1>
        <img src="{{ image_url($project->image) }}" alt="" class="mt-8 max-h-[30rem] w-full rounded-xl bg-gray-200 object-cover">
        <x-site.project-facts :$project class="mt-8 text-lg leading-relaxed" />
        @if ($project->url)
            <x-ui.button :href="$project->url" target="_blank" rel="noopener noreferrer" class="mt-8" icon="fa-solid fa-arrow-up-right-from-square">More about this project</x-ui.button>
        @endif
    </article>
</x-layouts.site>
