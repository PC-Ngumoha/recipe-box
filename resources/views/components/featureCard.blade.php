@props([
    'icon',
    'title',
    'description'
])

<article class="bg-paper p-4 shadow-lg shadow-line rounded-2xl border border-line">
    <div class="bg-terracotta-soft text-terracotta w-fit p-4
    my-3 rounded-2xl">
        <x-dynamic-component :component="'fas-' . $icon" class="w-5 h-5" />
    </div>
    <div class="">
        <h3 class="text-2xl font-heading my-4 font-semibold">{{ $title }}</h3>
        <p class="text-sm text-muted">{{ $description }}</p>
    </div>
</article>