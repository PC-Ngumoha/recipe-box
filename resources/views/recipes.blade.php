<x-layout title="Your Recipes">
    <header class="my-6 p-6 flex flex-col gap-4">
        <div class="flex justify-between items-center p-2">
            <h1 class="font-heading text-3xl font-semibold">Recipes</h1>
            <a href="/recipes/create" class="flex gap-2 items-center py-2 px-4 text-base
            bg-terracotta text-paper rounded-3xl font-semibold">
                <x-fas-plus class="w-4 h-4"/>
                <span>New recipe</span>
            </a>
        </div>
        <div class="flex justify-around items-center bg-paper 
        p-1 shadow-sm rounded-3xl">
            <x-fas-search class="w-4 h-4 text-muted mx-3"/>
            <form class="flex-1 flex justify-between">
                <input 
                    type="text"
                    class="flex-7 px-2 focus:outline-0"
                    placeholder="Search recipes by title or ingredients"
                />
                <button class="flex-1 bg-ink text-paper font-semibold p-2
                rounded-3xl">Search</button>
            </form>
        </div>
    </header>
    <section class="p-2 grid grid-cols-3 gap-1">
        @forelse($recipes as $recipe)
        <x-card
            :recipeId="$recipe->id"
            :category="$recipe->category"
            :difficulty="$recipe->difficulty"
            :name="$recipe->name"
            :description="$recipe->description"
            :prep_time="$recipe->prep_time"
            :favorite="$recipe->favorite"
        />
        @empty
        <article class="col-span-3 bg-paper p-3 h-[40vh] flex flex-col justify-center items-center
        gap-3 shadow rounded-xl">
            <div class="p-6 bg-terracotta-soft text-terracotta rounded-full flex justify-center items-center">
                <x-fas-bowl-food class="w-7 h-7"/>
            </div>
            <h2 class="text-2xl font-semibold font-heading">No recipes found</h2>
            <p class="text-muted tracking-wide text-sm">
                We couldn't find anything at the moment. Add a new recipe to your box
            </p>
            <a href="/recipes/create" class="flex gap-2 items-center py-2 px-4 text-base
            bg-terracotta text-paper rounded-3xl font-semibold">
                <x-fas-plus class="w-4 h-4"/>
                <span>Add a recipe</span>
            </a>
        </article>
        @endforelse
    </section>
</x-layout>