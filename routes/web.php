<?php

use App\Models\Recipe;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/recipes', function () {
    $recipes = Recipe::all();

    // dd($recipes);

    return view('recipes', [
        'recipes' => $recipes
    ]);
});

Route::get('/recipes/create', function () {
    return view('forms.create');
});

Route::get('/recipes/edit/{recipe}', function (Recipe $recipe) {
    return view('forms.edit', [
        'recipe' => $recipe
    ]);
});

Route::get('/recipes/{recipe}', function (Recipe $recipe) {
    // dd($recipe);

    return view('recipe', [
        'recipe' => $recipe,
    ]);
});

Route::get('/login', function () {
    return view('auth.login');
});

Route::get('/register', function () {
    return view('auth.register');
});
