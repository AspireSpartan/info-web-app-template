@props(['project', 'class' => ''])
<dl class="space-y-1.5 font-reading {{ $class }}">
    @foreach (['Site' => $project->site, 'Scope' => $project->scope, 'Outcome' => $project->outcome] as $name => $text)
        <div class="wrap-break-word"><dt class="inline font-semibold text-amber-700">{{ $name }}:</dt> <dd class="inline">{{ $text }}</dd></div>
    @endforeach
</dl>
