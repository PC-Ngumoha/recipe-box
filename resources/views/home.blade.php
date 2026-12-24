<x-layout>
    <section id="hero" class="my-6 p-6 flex flex-col md:flex-row gap-2">
        <div class="md:w-1/2 flex flex-col gap-4">
            {{-- Badge --}}
            <div class="py-2 px-4 flex gap-2 items-center bg-terracotta-soft text-terracotta-dark w-fit
            text-xs rounded-3xl">
                <x-fas-heart class="w-4 h-4"/>
                <span class="font-semibold">Your own kitchen cookbook</span>
            </div>

            <h1 class="font-heading text-4xl md:text-5xl lg:text-7xl tracking-wide lg:leading-18
            font-semibold">
                Every recipe you love, <span class="text-terracotta">in one place.</span>
            </h1>
            <p class="w-[80%] text-base tracking-wider text-muted">
                Save family favorites, weeknight staples and new experiments. No clutter, just good food.
            </p>
            <div class="lg:w-3/4 flex flex-col lg:flex-row gap-4 px-3">
                <a href='/recipes' class="w-full h-full flex items-center gap-2
                bg-terracotta text-paper text-center justify-center border
                py-3 rounded-3xl font-semibold">
                    <span>Browse recipes</span>
                    <x-fas-arrow-right class="w-3 h-3" />
                </a>
                <a href="/register" class="w-full h-full flex items-center
                bg-paper text-ink text-center justify-center border border-line
                py-3 rounded-3xl font-semibold ">
                    <span>Create an account</span>
                </a>
            </div>
        </div>
        <div class="md:w-1/2 flex justify-center items-center lg:px-8">
            <div class="bg-terracotta-soft lg:w-full lg:h-full flex justify-center items-center
            rounded-4xl rotate-3">
                {{-- Card --}}
                <article class="lg:w-[95%] lg:h-[90%] bg-paper p-6 flex flex-col gap-4 border border-line
                rounded-3xl -rotate-3 shadow">
                    <header class="flex justify-between items-center">
                        <span class="uppercase text-terracotta font-bold">dinner</span>
                        {{-- status badge --}}
                        <div class="bg-green-100 text-green-900 px-4 py-2 rounded-3xl
                        font-bold">Easy</div>
                    </header>
                    <main class="p-1">
                        <h3 class="text-3xl capitalize font-heading font-semibold mb-4">Lemon Garlic Pasta</h3>
                        <p class="text-muted text-base tracking-wide font-text w-[90%]">
                            Bright, buttery and ready in twenty minutes. Our go-to for busy evenings.
                        </p>
                    </main>
                    <footer class="border-t border-line flex justify-between items-center py-4 px-2">
                        <div class="flex gap-2 items-center justify-center text-muted">
                            <x-far-clock class="w-4 h-4" />
                            <span>20 min</span>
                        </div>

                        <div class="flex justify-center items-center bg-terracotta-soft text-terracotta
                        p-3 rounded-full">
                            <x-fas-heart class="w-5 h-5"/>
                        </div>
                    </footer>
                </article>
            </div>
        </div>
    </section>
    <section id="features" class="my-6 p-6">
        <div class="mx-auto my-4 w-fit text-center">
            <h2 class="font-heading text-3xl font-semibold">Simple by design</h2>
            <span class="text-muted text-sm tracking-wide">Three things, done really well.</span>
        </div>

        @php
            $cards = [
                [
                    'icon' => 'book-bookmark',
                    'title' => 'Save recipes',
                    'description' => 'Add ingredients, steps and prep time in a clean form. Your recipes
                    are always yours.',
                ],
                [
                    'icon' => 'folder-open',
                    'title' => 'Organize by category',
                    'description' => 'Breakfast, lunch, dinner, dessert or snacks. Filter in one click
                    to find what you need.',
                ],
                [
                    'icon' => 'heart',
                    'title' => 'Mark favorites',
                    'description' => 'Tap the heart on dishes you cook again and again, then view only
                    favorites.',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
            @foreach ($cards as $card)
                <article class="bg-paper p-4 shadow-lg shadow-line rounded-2xl border border-line">
                    <div class="bg-terracotta-soft text-terracotta w-fit p-4
                    my-3 rounded-2xl">
                        <x-dynamic-component :component="'fas-' . $card['icon']" class="w-5 h-5" />
                    </div>
                    <div class="">
                        <h3 class="text-2xl font-heading my-4 font-semibold">{{ $card['title'] }}</h3>
                        <p class="text-sm text-muted">{{ $card['description'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</x-layout>