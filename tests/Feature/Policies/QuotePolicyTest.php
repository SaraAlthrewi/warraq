<?php

use App\Models\Quote;
use App\Models\User;

test('grants update, delete and inspire by authorship', function (string $ability, bool $asAuthor, bool $expected) {
    $author = User::factory()->create();
    $quote = Quote::factory()->for($author)->create();
    $user = $asAuthor ? $author : User::factory()->create();

    expect($user->can($ability, $quote))->toBe($expected);
})->with([
    'author may update' => ['update', true, true],
    'reader may not update' => ['update', false, false],
    'author may delete' => ['delete', true, true],
    'reader may not delete' => ['delete', false, false],
    'author may not inspire own quote' => ['inspire', true, false],
    'reader may inspire' => ['inspire', false, true],
]);
