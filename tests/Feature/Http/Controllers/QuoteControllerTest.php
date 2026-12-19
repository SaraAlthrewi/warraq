<?php

use App\Enums\Mood;
use App\Models\Quote;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseCount;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertModelExists;
use function Pest\Laravel\assertModelMissing;
use function Pest\Laravel\delete;
use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\put;
use function Pest\Laravel\travelBack;
use function Pest\Laravel\travelTo;

describe('index', function () {
    it('shows every quote with its text, author, date and mood to a guest', function () {
        $author = User::factory()->create(['name' => 'Noura Reader']);
        $quote = Quote::factory()->for($author)->inMood(Mood::Calm)->create(['content' => 'Still water runs deep.']);

        get('/')
            ->assertOk()
            ->assertSee('Still water runs deep.')
            ->assertSee('Noura Reader')
            ->assertSee($quote->created_at->format('Y-m-d'))
            ->assertSee('Calm');
    });

    it('escapes html inside a quote', function () {
        Quote::factory()->create(['content' => '<script>alert(1)</script> careful']);

        get('/')
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    });

    it('shows only the chosen chapter and counts its pages', function () {
        Quote::factory()->inMood(Mood::Calm)->create(['content' => 'First calm page']);
        Quote::factory()->inMood(Mood::Calm)->create(['content' => 'Second calm page']);
        Quote::factory()->inMood(Mood::Love)->create(['content' => 'A love page']);

        get('/?mood=calm')
            ->assertOk()
            ->assertSee('First calm page')
            ->assertSee('Second calm page')
            ->assertDontSee('A love page')
            ->assertSeeText('of 2');
    });

    it('shows all chapters when the mood is unknown', function () {
        Quote::factory()->inMood(Mood::Calm)->create(['content' => 'A calm page']);
        Quote::factory()->inMood(Mood::Love)->create(['content' => 'A love page']);

        get('/?mood=angry')
            ->assertOk()
            ->assertSee('A calm page')
            ->assertSee('A love page');
    });

    it('shows only my quotes when I open My quotes', function () {
        $me = User::factory()->create();
        Quote::factory()->for($me)->create(['content' => 'My own page']);
        Quote::factory()->create(['content' => 'Somebody else wrote this']);

        actingAs($me)->get('/?mine=1')
            ->assertOk()
            ->assertSee('My own page')
            ->assertDontSee('Somebody else wrote this');
    });

    it('ignores My quotes for a guest', function () {
        Quote::factory()->create(['content' => 'Visible to everyone']);

        get('/?mine=1')
            ->assertOk()
            ->assertSee('Visible to everyone');
    });

    it('opens the book on page 1, the newest quote', function () {
        Quote::factory()->count(3)->create();

        get('/')->assertViewHas('openPage', 1);
    });

    it('starts with the book closed and lets anyone open it from the cover', function () {
        Quote::factory()->create();

        get('/')
            ->assertOk()
            ->assertViewHas('bookOpen', false)
            ->assertSee('data-book-open class="cover-open"', false);

        actingAs(User::factory()->create())->get('/')
            ->assertOk()
            ->assertViewHas('bookOpen', false)
            ->assertSee('data-book-open class="cover-open"', false);
    });

    it('opens the book directly when a chapter or page is in the address', function () {
        Quote::factory()->inMood(Mood::Calm)->create();

        get('/?mood=calm')->assertViewHas('bookOpen', true);
        get('/?page=1')->assertViewHas('bookOpen', true);
    });

    it('opens the book on the requested quote', function () {
        $oldest = Quote::factory()->create();
        Quote::factory()->count(2)->create();

        get('/?quote='.$oldest->id)->assertViewHas('openPage', 3);
    });

    it('clamps an out-of-range page to the last page', function () {
        Quote::factory()->count(2)->create();

        get('/?page=99')->assertViewHas('openPage', 2);
    });

    it('turns my page into the edit box only for me', function () {
        $author = User::factory()->create();
        $quote = Quote::factory()->for($author)->create();
        $stranger = User::factory()->create();

        // The edit form is the only PUT form on the page.
        actingAs($author)->get('/?edit='.$quote->id)
            ->assertOk()
            ->assertSee('value="PUT"', false);

        actingAs($stranger)->get('/?edit='.$quote->id)
            ->assertOk()
            ->assertDontSee('value="PUT"', false);
    });

    it('hides edit and delete from readers who are not the author', function () {
        $quote = Quote::factory()->create();
        $reader = User::factory()->create();

        // Delete is the only DELETE form on a page the reader has not marked or saved.
        get('/')
            ->assertOk()
            ->assertDontSee('value="DELETE"', false)
            ->assertDontSee('?edit='.$quote->id, false)
            ->assertSee('Log in to share a quote');

        actingAs($reader)->get('/')
            ->assertOk()
            ->assertDontSee('value="DELETE"', false)
            ->assertDontSee('?edit='.$quote->id, false)
            ->assertSee(route('inspirations.store', $quote), false);
    });

    it('ranks top quotes by marks received in the last 7 days, newer first on ties', function () {
        [$older, $newer, $staleStar, $single] = Quote::factory()->count(4)->create();
        $readers = User::factory()->count(5)->create();

        // Older and newer both have 2 recent marks; the tie goes to the newer quote.
        $readers[0]->inspiredQuotes()->attach([$older->id, $newer->id, $single->id]);
        $readers[1]->inspiredQuotes()->attach([$older->id, $newer->id]);

        // Marks older than 7 days do not count, however many there are.
        travelTo(now()->subDays(8));
        $readers[2]->inspiredQuotes()->attach([$older->id, $staleStar->id]);
        $readers[3]->inspiredQuotes()->attach($staleStar->id);
        $readers[4]->inspiredQuotes()->attach($staleStar->id);
        travelBack();

        get('/')
            ->assertOk()
            ->assertViewHas('topQuotes', fn ($top) => $top->pluck('id')->all() === [$newer->id, $older->id, $single->id]);
    });

    it('shows at most three top quotes', function () {
        $quotes = Quote::factory()->count(4)->create();
        $readers = User::factory()->count(4)->create();

        foreach ($quotes as $index => $quote) {
            // Quote 0 gets 4 marks, quote 1 gets 3, quote 2 gets 2, quote 3 gets 1.
            $quote->inspiredBy()->attach($readers->take(4 - $index)->pluck('id'));
        }

        get('/')->assertViewHas('topQuotes', fn ($top) => $top->pluck('id')->all() === [
            $quotes[0]->id, $quotes[1]->id, $quotes[2]->id,
        ]);
    });

    it('tells the reader when no quote was marked this week', function () {
        Quote::factory()->create();

        get('/')->assertOk()->assertSee('No sparks yet this week.');
    });
});

describe('store', function () {
    it('saves the quote with its mood and opens the book on it', function () {
        $author = User::factory()->create();

        $response = actingAs($author)->post('/quotes', ['content' => 'Write it down.', 'mood' => 'wisdom']);

        $quote = Quote::query()->firstOrFail();
        $response->assertRedirect(route('home', ['quote' => $quote->id]));
        assertDatabaseHas('quotes', ['user_id' => $author->id, 'content' => 'Write it down.', 'mood' => 'wisdom']);
    });

    it('rejects a quote without a mood', function () {
        $author = User::factory()->create();

        actingAs($author)->post('/quotes', ['content' => 'Write it down.'])
            ->assertSessionHasErrors(['mood' => 'Choose the chapter this quote belongs to.']);

        assertDatabaseCount('quotes', 0);
    });

    it('rejects a mood that is not one of the five chapters', function () {
        $author = User::factory()->create();

        actingAs($author)->post('/quotes', ['content' => 'Write it down.', 'mood' => 'angry'])
            ->assertSessionHasErrors(['mood' => 'Choose one of the five chapters.']);

        assertDatabaseCount('quotes', 0);
    });

    it('rejects text outside 3 to 155 characters', function (string $content, string $message) {
        $author = User::factory()->create();

        actingAs($author)->post('/quotes', ['content' => $content, 'mood' => 'calm'])
            ->assertSessionHasErrors(['content' => $message]);

        assertDatabaseCount('quotes', 0);
    })->with([
        'two characters' => ['ab', 'The quote field must be at least 3 characters.'],
        '156 characters' => [str_repeat('a', 156), 'The quote field must not be greater than 155 characters.'],
    ]);

    it('accepts exactly 155 characters', function () {
        $author = User::factory()->create();
        $content = str_repeat('a', 155);

        actingAs($author)->post('/quotes', ['content' => $content, 'mood' => 'calm'])->assertRedirect();

        assertDatabaseHas('quotes', ['content' => $content]);
    });

    it('sends a guest to the login page', function () {
        post('/quotes', ['content' => 'Write it down.', 'mood' => 'calm'])->assertRedirect(route('login'));

        assertDatabaseCount('quotes', 0);
    });
});

describe('update', function () {
    it('lets the author change the text and the chapter', function () {
        $author = User::factory()->create();
        $quote = Quote::factory()->for($author)->inMood(Mood::Calm)->create();

        $response = actingAs($author)->put(route('quotes.update', $quote), ['content' => 'Fixed wording.', 'mood' => 'love']);

        $response->assertRedirect(route('home', ['quote' => $quote->id]));
        assertDatabaseHas('quotes', ['id' => $quote->id, 'content' => 'Fixed wording.', 'mood' => 'love']);
    });

    it("forbids editing someone else's quote", function () {
        $quote = Quote::factory()->create(['content' => 'Original']);
        $stranger = User::factory()->create();

        actingAs($stranger)->put(route('quotes.update', $quote), ['content' => 'Hijacked', 'mood' => 'love'])
            ->assertForbidden();

        assertDatabaseHas('quotes', ['id' => $quote->id, 'content' => 'Original']);
    });

    it('sends a guest to the login page', function () {
        $quote = Quote::factory()->create();

        put(route('quotes.update', $quote), ['content' => 'Hijacked', 'mood' => 'love'])->assertRedirect(route('login'));
    });
});

describe('destroy', function () {
    it('deletes my quote right away together with its marks and bookmarks', function () {
        $author = User::factory()->create();
        $quote = Quote::factory()->for($author)->create();
        $reader = User::factory()->create();
        $reader->inspiredQuotes()->attach($quote);
        $reader->savedQuotes()->attach($quote);

        actingAs($author)->delete(route('quotes.destroy', $quote))->assertRedirect();

        assertModelMissing($quote);
        assertDatabaseCount('inspirations', 0);
        assertDatabaseCount('saved_quotes', 0);
    });

    it("forbids deleting someone else's quote", function () {
        $quote = Quote::factory()->create();
        $stranger = User::factory()->create();

        actingAs($stranger)->delete(route('quotes.destroy', $quote))->assertForbidden();

        assertModelExists($quote);
    });
});

describe('random', function () {
    it('opens the book on a quote from the chosen chapter', function () {
        Quote::factory()->count(3)->inMood(Mood::Love)->create();
        $calm = Quote::factory()->inMood(Mood::Calm)->create();

        get('/quotes/random?mood=calm')->assertRedirect(route('home', ['mood' => 'calm', 'quote' => $calm->id]));
    });

    it('returns to the empty chapter when it has no quotes', function () {
        Quote::factory()->inMood(Mood::Love)->create();

        get('/quotes/random?mood=calm')->assertRedirect(route('home', ['mood' => 'calm']));
    });

    it('picks a different quote than the one being read when there is another', function () {
        [$reading, $other] = Quote::factory()->count(2)->create();

        get('/quotes/random?except='.$reading->id)->assertRedirect(route('home', ['quote' => $other->id]));
    });
});
