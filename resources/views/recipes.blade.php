<x-layout title="Your Recipes">
    <header>

    </header>
    <section>
        <h2>Available Recipes</h2>
        @forelse($recipes as $recipe)
        <article>
            {{ $recipe->name }}
        </article>
        @empty
        <article>
            Currently no recipes to view
        </article>
        @endforelse
    </section>
</x-layout>