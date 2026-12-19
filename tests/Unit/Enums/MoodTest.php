<?php

use App\Enums\Mood;

test('every chapter has a label, an icon and a hex ribbon color', function (Mood $mood) {
    expect($mood->label())->toBe(ucfirst($mood->value))
        ->and($mood->icon())->not->toBe('')
        ->and($mood->color())->toMatch('/^#[0-9a-f]{6}$/');
})->with(Mood::cases());

test('the chapters are the five moods of the SRS', function () {
    expect(Mood::values())->toBe(['motivation', 'calm', 'sadness', 'love', 'wisdom']);
});
