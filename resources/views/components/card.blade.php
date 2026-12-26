@props([
    'recipeId',
    'category',
    'difficulty',
    'name',
    'description',
    'prep_time',
    'favorite'
])

<article class="lg:w-[95%] lg:h-[90%] bg-paper p-6 flex flex-col gap-4 border border-line
                rounded-3xl shadow">
    <header class="flex justify-between items-center">
        <span class="uppercase text-terracotta font-bold text-sm">{{ $category }}</span>
        {{-- status badge --}}
        <div class="bg-green-100 text-green-900 px-4 py-2 rounded-3xl
        font-bold capitalize text-xs">{{ $difficulty }}</div>
    </header>
    <main class="p-1">
        <h3 class="text-xl capitalize font-heading font-semibold mb-4 flex gap-2 items-center">
            <a href="/recipes/{{ $recipeId }}">
                {{ mb_strlen($name, 'UTF-8') <= 20 ? $name : mb_substr($name, 0, 20, 'UTF-8') . ' ...' }}
            </a>
            <x-fas-up-right-from-square class="w-4 h-4 text-muted"/>
        </h3>
        <p class="text-muted text-base tracking-wide font-text w-[90%]">
            {{ mb_strlen($description, 'UTF-8') <= 60 ? $description : mb_substr($description, 0, 60, 'UTF-8') . ' ...' }}
        </p>
    </main>
    <footer class="border-t border-line flex justify-between items-center py-4 px-2">
        <div class="flex gap-2 items-center justify-center text-muted">
            <x-far-clock class="w-4 h-4" />
            <span>{{ $prep_time }}</span>
        </div>

        <form>
            <button {{ $attributes->class([
                "flex justify-center items-center p-3 rounded-full",
                'bg-terracotta-soft text-terracotta' => $favorite,
                'bg-paper text-ink' => !$favorite,
            ])}}>
                @if($favorite)
                    <x-fas-heart class="w-5 h-5"/>
                @else
                    <x-far-heart class="w-5 h-5"/>
                @endif
            </button>
        </form>
    </footer>
</article>