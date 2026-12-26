<section id="projects" class="relative scroll-mt-20 overflow-hidden bg-panel py-16 text-white">
    <div class="absolute -top-24 -left-32 size-96 rounded-full bg-accent/5" aria-hidden="true"></div>
    <div class="absolute top-1/3 left-1/2 size-[44rem] -translate-x-1/2 bg-black/10 [clip-path:polygon(50%_0,100%_25%,100%_75%,50%_100%,0_75%,0_25%)]" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 text-center">
        <x-site.title :text="content('projects_title')" />
        <p class="mx-auto mt-6 max-w-5xl font-reading text-lg text-gray-100">{{ rich(content('projects_text')) }}</p>
        <div class="my-14 space-y-12">
            @forelse ($projects as $project)
                <article class="flex flex-col-reverse items-center gap-6 rounded-2xl bg-white p-6 text-left text-gray-900 md:even:flex-row-reverse md:odd:flex-row">
                    <div class="w-full min-w-0 flex-1 lg:px-4">
                        <h3 class="mb-3 font-display text-2xl font-bold wrap-break-word"><a href="{{ route('projects.show', $project) }}" class="hover:underline">{{ $project->title }}</a></h3>
                        <x-site.project-facts :$project class="text-lg" />
                    </div>
                    <img src="{{ image_url($project->image) }}" alt="" class="h-56 w-full rounded-2xl bg-gray-200 object-cover shadow-xl md:w-96" loading="lazy">
                </article>
            @empty
                <x-ui.empty>No projects have been added yet.</x-ui.empty>
            @endforelse
        </div>
        <x-ui.button variant="outline" :href="route('projects.index')" class="text-accent">Show All Projects</x-ui.button>
    </div>
</section>
