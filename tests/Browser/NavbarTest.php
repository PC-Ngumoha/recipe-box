<?php

it('Should display the brand name', function () {
    $page = visit('/');

    $page->assertSee('Recipe Box');
});

test('Clicking the \'Recipes\' nav item navigates to /recipes ', function () {
    $page = visit('/');
    $page->assertSee('Recipes');
    $page->click('a:has-text("Recipes")')
        ->assertPathIs('/recipes');
});

test('Clicking the \'About\' nav item navigates to /about ', function () {
    $page = visit('/');

    $page->click('a:has-text("About")')
        ->assertPathIs('/about');
});

test('Clicking the \'Login\' nav item navigates to /login ', function () {
    $page = visit('/');

    $page->click('a:has-text("Login")')
        ->assertPathIs('/login');
});

test('Clicking the \'Register\' nav item navigates to /register ', function () {
    $page = visit('/');

    $page->click('a:has-text("Register")')
        ->assertPathIs('/register');
});

