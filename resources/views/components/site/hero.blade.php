{{-- The large picture at the top of the home page and the blog. --}}
<section class="relative flex min-h-svh flex-col bg-slate-800 bg-cover bg-center text-white" style="background-image: url('{{ image_url(content('home_background')) }}')">
    <div class="absolute inset-0 bg-gray-800/60"></div>
    <div class="relative flex flex-1 flex-col items-end justify-center px-4 pt-28 pb-12 sm:px-8">
        <div class="w-full max-w-4xl space-y-6 lg:space-y-9">
            <p class="animate-rise font-display text-xl sm:text-3xl lg:text-4xl">{{ rich(content('home_kicker')) }}</p>
            <h1 class="animate-rise font-display text-4xl leading-tight font-bold wrap-break-word [animation-delay:.2s] sm:text-6xl lg:text-7xl">{{ rich(content('home_title')) }}</h1>
            <p class="max-w-3xl animate-rise text-xl [animation-delay:.4s] sm:text-3xl lg:text-4xl">{{ rich(content('home_tagline')) }}</p>
            <p class="flex animate-rise items-center gap-3 font-reading text-lg [animation-delay:.6s] sm:text-2xl"><span class="h-px w-6 bg-white" aria-hidden="true"></span>{{ rich(content('home_motto')) }}</p>
        </div>
    </div>
    <div class="relative bg-zinc-500/25 px-4 py-6 sm:px-8 lg:px-16">
        <dl class="mx-auto grid max-w-7xl grid-cols-2 gap-6 text-center font-display lg:grid-cols-4">
            @foreach (range(1, 4) as $number)
                <div class="flex flex-col-reverse">
                    <dt class="text-sm sm:text-lg">{{ content("home_stat_{$number}_label") }}</dt>
                    <dd class="text-3xl font-bold sm:text-4xl" x-data="countUp({{ Js::from(content("home_stat_{$number}_number")) }})" x-text="shown">{{ content("home_stat_{$number}_number") }}</dd>
                </div>
            @endforeach
        </dl>
        <hr class="my-6 border-white/50">
        <p class="mx-auto max-w-6xl text-center font-menu text-xs sm:text-sm lg:text-base">{{ rich(content('home_intro')) }}</p>
    </div>
</section>
