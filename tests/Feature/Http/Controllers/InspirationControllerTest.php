<?php

use App\Models\Quote;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

describe('store', function () {
    it("marks someone else's quote as inspiring once, even when sent twice", function () {
        $reader = User::factory()->create();
        $quote = Quote::factory()->create();

        actingAs($reader)->post(route('inspirations.store', $quote))->assertRedirect();
        actingAs($reader)->post(route('inspirations.store', $quote))->assertRedirect();

        assertDatabaseHas('inspirations', ['user_id' => $reader->id, 'quote_id' => $quote->id]);
        assertDatabaseCount('inspirations', 1);
    });

    it('forbids marking my own quote', function () {
        $author = User::factory()->create();
        $quote = Quote::factory()->for($author)->create();

        actingAs($author)->post(route('inspirations.store', $quote))->assertForbidden();

        assertDatabaseCount('inspirations', 0);
    });

    it('sends a guest to the login page', function () {
        $quote = Quote::factory()->create();

        post(route('inspirations.store', $quote))->assertRedirect(route('login'));

        assertDatabaseCount('inspirations', 0);
    });
});

describe('destroy', function () {
    it('removes my mark and leaves other readers’ marks alone', function () {
        $quote = Quote::factory()->create();
        [$me, $other] = User::factory()->count(2)->create();
        $me->inspiredQuotes()->attach($quote);
        $other->inspiredQuotes()->attach($quote);

        actingAs($me)->delete(route('inspirations.destroy', $quote))->assertRedirect();

        assertDatabaseMissing('inspirations', ['user_id' => $me->id, 'quote_id' => $quote->id]);
        assertDatabaseHas('inspirations', ['user_id' => $other->id, 'quote_id' => $quote->id]);
    });
});

describe('page', function () {
    it('shows the count to everyone and my own mark state to me', function () {
        $quote = Quote::factory()->create();
        [$me, $other] = User::factory()->count(2)->create();
        $me->inspiredQuotes()->attach($quote);
        $other->inspiredQuotes()->attach($quote);

        // The number is kept out of the page itself and lives in the spark's tooltip.
        get('/')->assertOk()->assertSee('2 readers found this inspiring');

        actingAs($me)->get('/')
            ->assertOk()
            ->assertSee(route('inspirations.destroy', $quote), false)
            ->assertSee('aria-pressed="true"', false);
    });
});
