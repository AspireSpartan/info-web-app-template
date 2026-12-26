<x-layouts.site title="Projects">
    <div class="mx-auto max-w-7xl px-4 pt-32 pb-20">
        <div class="mx-auto mb-16 max-w-5xl text-center [--rich-color:var(--color-amber-600)]">
            <x-site.title :level="1" :text="content('projects_title')" />
            <p class="mt-6 font-reading text-lg text-gray-700">{{ rich(content('projects_text')) }}</p>
        </div>
        @if ($projects->isEmpty())
            <x-ui.empty>No projects have been added yet.</x-ui.empty>
        @else
            <div class="grid gap-x-16 gap-y-16 lg:grid-cols-2">
                @foreach ($projects as $project)
                    <article class="flex flex-col gap-8 sm:flex-row lg:even:flex-row-reverse">
                        <img src="{{ image_url($project->image) }}" alt="" class="h-56 w-full shrink-0 rounded-xl bg-gray-200 object-cover shadow-lg sm:w-1/2" loading="lazy">
                        <div class="min-w-0 flex-1">
                            <h2 class="mb-3 font-display text-2xl font-bold wrap-break-word">{{ $project->title }}</h2>
                            <x-site.project-facts :$project class="line-clamp-8" />
                            <x-ui.button :href="route('projects.show', $project)" class="mt-5">Read More<span class="sr-only">: {{ $project->title }}</span></x-ui.button>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
        <div class="mt-12">{{ $projects->links() }}</div>
    </div>
</x-layouts.site>
