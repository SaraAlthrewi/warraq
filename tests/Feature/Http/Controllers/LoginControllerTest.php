<?php

use App\Models\User;

use function Pest\Laravel\assertAuthenticatedAs;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\from;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

it('logs the user in with the right email and password and opens the book', function () {
    $user = User::factory()->create(['email' => 'sara@example.com', 'password' => 'secret-pass']);

    post('/login', ['email' => 'sara@example.com', 'password' => 'secret-pass'])->assertRedirect(route('home', ['page' => 1]));

    assertAuthenticatedAs($user);
});

it('sends the reader on to the page they were heading for', function () {
    $user = User::factory()->create(['email' => 'sara@example.com', 'password' => 'secret-pass']);

    get('/collection')->assertRedirect(route('login'));
    post('/login', ['email' => 'sara@example.com', 'password' => 'secret-pass'])->assertRedirect(route('collection'));

    assertAuthenticatedAs($user);
});

it('rejects a wrong password and keeps the email filled in', function () {
    User::factory()->create(['email' => 'sara@example.com', 'password' => 'secret-pass']);

    from('/login')->post('/login', ['email' => 'sara@example.com', 'password' => 'wrong-pass'])
        ->assertRedirect('/login')
        ->assertSessionHasErrors(['email' => 'The entered information is not correct'])
        ->assertSessionHasInput('email', 'sara@example.com');

    assertGuest();
});

it('rejects an unknown email', function () {
    from('/login')->post('/login', ['email' => 'nobody@example.com', 'password' => 'secret-pass'])
        ->assertRedirect('/login')
        ->assertSessionHasErrors('email');

    assertGuest();
});
