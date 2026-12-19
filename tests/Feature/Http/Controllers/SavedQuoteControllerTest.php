<?php

use App\Models\Quote;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\travelBack;
use function Pest\Laravel\travelTo;

describe('index', function () {
    it('lists only my saved quotes, newest saved first', function () {
        $me = User::factory()->create();
        $other = User::factory()->create();
        $savedFirst = Quote::factory()->create(['content' => 'Saved a while ago']);
        $savedLast = Quote::factory()->create(['content' => 'Saved just now']);
        $theirs = Quote::factory()->create(['content' => 'On somebody else’s shelf']);

        travelTo(now()->subHour());
        $me->savedQuotes()->attach($savedFirst);
        travelBack();
        $me->savedQuotes()->attach($savedLast);
        $other->savedQuotes()->attach($theirs);

        actingAs($me)->get('/collection')
            ->assertOk()
            ->assertSeeInOrder(['Saved just now', 'Saved a while ago'])
            ->assertDontSee('On somebody else’s shelf');
    });

    it('shows an empty shelf message when nothing is saved', function () {
        $me = User::factory()->create();

        actingAs($me)->get('/collection')->assertOk()->assertSee('Your shelf is empty.');
    });

    it('sends a guest to the login page', function () {
        get('/collection')->assertRedirect(route('login'));
    });
});

describe('store', function () {
    it('saves a quote once, even when sent twice', function () {
        $me = User::factory()->create();
        $quote = Quote::factory()->create();

        actingAs($me)->post(route('saved-quotes.store', $quote))->assertRedirect();
        actingAs($me)->post(route('saved-quotes.store', $quote))->assertRedirect();

        assertDatabaseHas('saved_quotes', ['user_id' => $me->id, 'quote_id' => $quote->id]);
        assertDatabaseCount('saved_quotes', 1);
    });

    it('lets me save my own quote', function () {
        $me = User::factory()->create();
        $quote = Quote::factory()->for($me)->create();

        actingAs($me)->post(route('saved-quotes.store', $quote))->assertRedirect();

        assertDatabaseHas('saved_quotes', ['user_id' => $me->id, 'quote_id' => $quote->id]);
    });

    it('sends a guest to the login page', function () {
        $quote = Quote::factory()->create();

        post(route('saved-quotes.store', $quote))->assertRedirect(route('login'));

        assertDatabaseCount('saved_quotes', 0);
    });
});

describe('destroy', function () {
    it('removes the quote from my collection only', function () {
        $quote = Quote::factory()->create();
        [$me, $other] = User::factory()->count(2)->create();
        $me->savedQuotes()->attach($quote);
        $other->savedQuotes()->attach($quote);

        actingAs($me)->delete(route('saved-quotes.destroy', $quote))->assertRedirect();

        assertDatabaseMissing('saved_quotes', ['user_id' => $me->id, 'quote_id' => $quote->id]);
        assertDatabaseHas('saved_quotes', ['user_id' => $other->id, 'quote_id' => $quote->id]);
    });
});
