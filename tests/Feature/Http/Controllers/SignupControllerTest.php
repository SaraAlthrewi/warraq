<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertAuthenticatedAs;
use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\post;

it('creates the account, hashes the password and logs the user in', function () {
    $response = post('/signup', ['name' => 'Sara Altherwi', 'email' => 'sara@example.com', 'password' => 'secret-pass']);

    $response->assertRedirect(route('home', ['page' => 1]));
    $user = User::where('email', 'sara@example.com')->firstOrFail();
    assertAuthenticatedAs($user);
    expect(Hash::check('secret-pass', $user->password))->toBeTrue();
});

it('accepts an Arabic name', function () {
    post('/signup', ['name' => 'سارة الثروي', 'email' => 'sara@example.com', 'password' => 'secret-pass'])
        ->assertRedirect(route('home', ['page' => 1]));

    assertDatabaseCount('users', 1);
});

it('rejects a name with digits or symbols', function (string $name) {
    post('/signup', ['name' => $name, 'email' => 'sara@example.com', 'password' => 'secret-pass'])
        ->assertSessionHasErrors(['name' => 'The name may contain letters and spaces only.']);

    assertDatabaseCount('users', 0);
})->with([
    'digits' => 'Sara2',
    'symbols' => 'Sara!',
]);

it('rejects a name outside 2 to 50 characters', function (string $name, string $message) {
    post('/signup', ['name' => $name, 'email' => 'sara@example.com', 'password' => 'secret-pass'])
        ->assertSessionHasErrors(['name' => $message]);

    assertDatabaseCount('users', 0);
})->with([
    'one letter' => ['S', 'The name field must be at least 2 characters.'],
    '51 letters' => [str_repeat('a', 51), 'The name field must not be greater than 50 characters.'],
]);

it('rejects an email that is already registered', function () {
    User::factory()->create(['email' => 'sara@example.com']);

    post('/signup', ['name' => 'Sara', 'email' => 'sara@example.com', 'password' => 'secret-pass'])
        ->assertSessionHasErrors(['email' => 'This email is already registered. Try logging in instead.']);

    assertDatabaseCount('users', 1);
});

it('rejects a password shorter than 8 characters', function () {
    post('/signup', ['name' => 'Sara', 'email' => 'sara@example.com', 'password' => 'short12'])
        ->assertSessionHasErrors(['password' => 'The password field must be at least 8 characters.']);

    assertDatabaseCount('users', 0);
});

it('sends a logged-in user back to the book instead of the signup page', function () {
    $user = User::factory()->create();

    actingAs($user)->get('/signup')->assertRedirect(route('home'));
});
