<x-layout>
    <a href="/recipes" class="text-muted text-sm flex gap-2 items-center my-3">
        <x-fas-arrow-left class="w-3 h-3"/>
        <span>Back to recipes</span>
    </a>
    {{ $slot }}
</x-layout>