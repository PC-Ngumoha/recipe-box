<x-recipe-page-layout>
    <div class="p-3 grid grid-cols-[1fr_2fr] gap-8">
        <article class="col-span-2 bg-paper px-10 py-6 shadow-lg rounded-3xl border border-line">
            <header class="flex items-center gap-4 p-2">
                <span class="uppercase text-terracotta font-bold text-sm">{{ $recipe->category }}</span>
                {{-- status badge --}}
                <div class="bg-green-100 text-green-900 px-2 py-1 rounded-3xl
                font-bold capitalize text-xs">{{ $recipe->difficulty }}</div>
                <div class="flex gap-2 items-center justify-center text-muted">
                    <x-far-clock class="w-4 h-4" />
                    <span>{{ $recipe->prep_time }} prep</span>
                </div>
            </header>
            <main class="px-2 py-4 mt-2 mb-4">
                <h1 class="my-2 text-5xl font-heading font-semibold">
                    {{ $recipe->name }}
                </h1>
                <p class="text-base text-muted tracking-wide">{{ $recipe->description }}</p>
            </main>
            <footer class="border-t border-line py-4 px-6 flex justify-between items-center">
                <form>
                    <button @class([
                        'py-2 px-4 flex items-center gap-2 rounded-3xl font-semibold',
                        'bg-terracotta-soft text-terracotta' => $recipe->favorite,
                        'border border-line text-ink' => !$recipe->favorite
                    ])>
                        @if($recipe->favorite)
                            <x-fas-heart class="w-4 h-4" />
                            <span>Favorited</span>
                        @else
                            <x-far-heart class="w-4 h-4" />
                            <span>Favorite ?</span>
                        @endif
                    </button>
                </form>
                <form class="flex gap-4 items-center">
                    <a href="/recipes/edit/{{ $recipe->id }}" class="flex gap-2 items-center py-2 px-4 border border-ink/30 
                    text-ink font-semibold rounded-3xl">
                        <x-fas-pencil class="w-4 h-4" />
                        <span>Edit</span>
                    </a>
                    <button class="flex gap-2 items-center py-2 px-4 border border-red-800/30
                    text-red-800 font-semibold rounded-3xl">
                        <x-far-trash-can class="w-4 h-4" />
                        <span>Delete</span>
                    </button>
                </form>
            </footer>
        </article>
        <aside class="bg-paper p-8 shadow-lg rounded-3xl border border-line">
            <h2 class="text-3xl font-heading font-semibold mb-3">Ingredients</h2>
            @php
                $ingredients = explode(';', $recipe->ingredients);
            @endphp

            <ul class="flex flex-col gap-4">
                @foreach($ingredients as $ingredient)
                    <li class="flex items-center gap-3">
                        <div class="h-2 w-2 rounded-full bg-terracotta"></div>
                        <span>{{ $ingredient }}</span>
                    </li>
                @endforeach
            </ul>
        </aside>
        <aside class="bg-paper p-8 shadow-lg rounded-3xl border border-line">
            <h2 class="text-3xl font-heading font-semibold mb-3">Instructions</h2>
            @php
                $instructions = explode(';', $recipe->instructions);
            @endphp

            <ol class="flex flex-col gap-4">
                @foreach($instructions as $step => $instruction)
                    <li class="flex items-center gap-3">
                        <div class="h-8 w-8 rounded-full bg-terracotta flex items-center justify-center
                        text-paper font-semibold">
                            {{ $step + 1 }}
                        </div>
                        <span>{{ $instruction }}</span>
                    </li>
                @endforeach
            </ol>
        </aside>
    </div>
</x-recipe-page-layout>