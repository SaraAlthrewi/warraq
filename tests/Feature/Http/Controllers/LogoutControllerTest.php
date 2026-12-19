<?php

use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertAuthenticated;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\post;

it('logs the user out on POST and returns to the book', function () {
    $user = User::factory()->create();

    actingAs($user)->post('/logout')->assertRedirect(route('home'));

    assertGuest();
});

it('does not log out on a GET request', function () {
    $user = User::factory()->create();

    actingAs($user)->get('/logout')->assertMethodNotAllowed();

    assertAuthenticated();
});

it('sends a guest to the login page', function () {
    post('/logout')->assertRedirect(route('login'));
});
