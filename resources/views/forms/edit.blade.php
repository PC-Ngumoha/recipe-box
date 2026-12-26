<x-recipe-page-layout>
    <h1 class="text-4xl font-heading font-semibold my-3">Edit recipe</h1>
    <section class="p-3 my-6 bg-white mx-auto shadow-lg rounded-3xl">
        <form class="w-full p-4">
            <div class="grid grid-cols-3 gap-2">
                <div class="col-span-3 flex flex-col my-4 gap-2">
                    <label for="name" class="font-semibold">Title</label>
                    <input 
                        id="name"
                        name="name"
                        type="text"
                        value="{{ $recipe->name }}"
                        class="border border-line p-2 focus:outline-0 focus:border-terracotta
                        rounded-lg"
                    />
                </div>
                <div class="flex flex-col my-4 gap-2">
                    <label for="category" class="font-semibold">Category</label>
                    <input
                        id="category"
                        name="category"
                        type="text"
                        value="{{ $recipe->category }}"
                        class="border border-line p-2 focus:outline-0 focus:border-terracotta
                        rounded-lg"
                    />
                </div>
                <div class="flex flex-col my-4 gap-2">
                    <label for="prep_time" class="font-semibold">Prep time</label>
                    <input
                        id="prep_time"
                        name="prep_time"
                        type="text"
                        value="{{ $recipe->prep_time }}"
                        class="border border-line p-2 focus:outline-0 focus:border-terracotta
                        rounded-lg"
                    />
                </div>
                <div class="flex flex-col my-4 gap-2">
                    <label for="difficulty" class="font-semibold">Difficulty</label>
                    @php
                        $difficulties = ['easy' => 'Easy', 'medium' => 'Medium', 'hard' => 'Hard'];
                    @endphp

                    <select
                        id="difficulty"
                        name="difficulty"
                        class="border border-line p-2 focus:outline-0 focus:border-terracotta rounded-lg"
                    >
                        @foreach ($difficulties as $value => $label)
                            <option value="{{ $value }}" @selected($recipe->difficulty === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>   
                </div>
            </div>
            <div class="flex flex-col my-4 gap-2">
                <label for="description" class="font-semibold">Description</label>
                <textarea
                    id="description"
                    rows="3"
                    class="border border-line p-2 focus:outline-0 focus:border-terracotta
                        rounded-lg"
                >{{ $recipe->description }}</textarea>
            </div>
            <div class="flex flex-col my-4 gap-2">
                <label for="ingredients" class="font-semibold">Ingredients</label>
                @php
                    $ingredients = str_replace(';', "\n", $recipe->ingredients)
                @endphp
                <textarea 
                    id="ingredients"
                    rows="4"
                    class="border border-line p-2 focus:outline-0 focus:border-terracotta
                        rounded-lg"
                >{{ $ingredients }}</textarea>
                <span class="text-sm tracking-wide text-muted italic font-semibold">One per line</span>
            </div>
            <div class="flex flex-col my-4 gap-2">
                <label for="instructions" class="font-semibold">Instructions</label>
                @php
                    $instructions = str_replace(';', "\n", $recipe->instructions)
                @endphp
                <textarea
                    id="instructions"
                    rows="4"
                    class="border border-line p-2 focus:outline-0 focus:border-terracotta
                        rounded-lg"
                >{{ $instructions }}</textarea>
                <span class="text-sm tracking-wide text-muted italic font-semibold">One per line</span>
            </div>

            <footer class="px-2 py-4 border-t border-line flex gap-2 items-center my-4">
                <button class="flex gap-2 items-center py-2 px-4 border border-line
                text-paper bg-terracotta font-semibold rounded-3xl">
                    <x-fas-check class="w-4 h-4" />
                    <span>Save recipe</span>
                </button>

                <a href="/recipes" class="flex gap-2 items-center py-2 px-4 border border-line
                text-ink font-semibold rounded-3xl">
                    <span>Cancel</span>
                </a>
            </footer>
        </form>
    </section>
</x-recipe-page-layout>