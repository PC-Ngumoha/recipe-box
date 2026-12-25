<x-layout title="About Us">
    <section id="about" class="my-6 p-6">
        <div>
            <span class="uppercase text-terracotta text-sm tracking-tight font-semibold">about</span>
            <h1 class="md:w-[65%] text-4xl md:text-6xl font-heading font-semibold my-3">
                A small home for the food you love to make.
            </h1>
        </div>

        <div class="text-muted [word-spacing:4px] text-base">
            <p class="my-2 tracking-tight leading-tight">
                Recipe box began with a stained notebook and a pile of screenshots. We wanted one calm place
                to keep the dishes we cook again and again, without ads, feeds or noise.
            </p>

            <p class="my-2 tracking-tight leading-tight">
                It's a simple tool: write down a recipe, give it a category, and find it again in seconds.
                Your recipes belong to you, and only you can edit or delete them.
            </p>
        </div>
    </section>
    <section id="features" class="grid grid-cols-1 md:grid-cols-3 gap-4 my-6">
        @php
            $cards = [
                [
                    'icon' => 'leaf',
                    'title' => 'Keep it simple',
                    'description' => 'Only the features that help you cook.',
                ],
                [
                    'icon' => 'lock',
                    'title' => 'Yours alone',
                    'description' => 'Private recipes, owned by you.',
                ],
                [
                    'icon' => 'heart',
                    'title' => 'Made with love',
                    'description' => 'Built by people who cook at home.',
                ],
            ]
        @endphp

        @foreach($cards as $card)
            <x-featureCard 
                :icon="$card['icon']"
                :title="$card['title']"
                :description="$card['description']"
            />
        @endforeach
    </section>

    <article id="cta" class=" my-6 mx-auto flex flex-col md:flex-row gap-4 md:gap-2 p-8 
    bg-terracotta text-paper rounded-3xl">
        <div class="flex-2">
            <h2 class="text-3xl my-2 font-heading font-bold">Ready to fill your box ?</h2>
            <p class="tracking-tight text-base">Add your first recipe in under a minute.</p>
        </div>
        <div class="flex-1 flex justify-center md:justify-end items-center">
            {{-- Button --}}
            <a href="/recipes" class="h-fit w-fit flex items-center
            bg-paper text-terracotta-dark text-center justify-center border border-line
            py-3 px-6 rounded-3xl font-semibold capitalize">
                <span>New recipe</span>
            </a>
        </div>
        
    </article>
</x-layout>