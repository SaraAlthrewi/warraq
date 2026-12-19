<?php

namespace App\Http\Controllers;

use App\Enums\Mood;
use App\Http\Requests\QuoteRequest;
use App\Models\Quote;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class QuoteController extends Controller
{
    /**
     * The book: every quote of the chosen chapter, newest first (page 1).
     *
     * Query string: mood (chapter), mine (only my quotes), page (open on this page),
     * quote (open on this quote), edit (open this quote in edit mode).
     */
    public function index(Request $request): View
    {
        $reader = $request->user();
        $mood = Mood::tryFrom((string) $request->query('mood'));
        $mine = $reader !== null && $request->boolean('mine');

        $quotes = Quote::query()
            ->with('user:id,name')
            ->withReaderState($reader)
            ->inMood($mood)
            ->when($mine, fn (Builder $query) => $query->whereBelongsTo($reader))
            ->latest()
            ->orderByDesc('id')
            ->get();

        $editingId = $request->integer('edit') ?: null;
        $focusId = $editingId ?? ($request->integer('quote') ?: null);
        $openPage = $request->integer('page', 1);

        if ($focusId !== null) {
            $position = $quotes->search(fn (Quote $quote) => $quote->id === $focusId);
            $openPage = $position === false ? $openPage : $position + 1;
        }

        return view('quotes.index', [
            'quotes' => $quotes,
            'mood' => $mood,
            'mine' => $mine,
            // The page count printed on the cover counts every chapter.
            'totalCount' => Quote::count(),
            'topQuotes' => Quote::query()->with('user:id,name')->topThisWeek()->get(),
            'editingId' => $editingId,
            'openPage' => min(max($openPage, 1), max($quotes->count(), 1)),
            // Arriving at a chapter, a page or the edit box means the reader is already inside the book.
            'bookOpen' => $request->hasAny(['mood', 'mine', 'page', 'quote', 'edit']) || $request->session()->has('errors'),
        ]);
    }

    /**
     * Share a quote; the book then opens on it (page 1 of all chapters).
     */
    public function store(QuoteRequest $request): RedirectResponse
    {
        $quote = $request->user()->quotes()->create($request->validated());

        // "fresh" lets the new page glow once when the book opens on it.
        return redirect()->route('home', ['quote' => $quote->id])
            ->with('status', 'Your quote is now page 1 of the book.')
            ->with('fresh', $quote->id);
    }

    /**
     * Edit my own quote, then open the book on it.
     */
    public function update(QuoteRequest $request, Quote $quote): RedirectResponse
    {
        Gate::authorize('update', $quote);

        $quote->update($request->validated());

        return redirect()->route('home', ['quote' => $quote->id])->with('status', 'Your page was updated.');
    }

    /**
     * Delete my own quote immediately, no confirmation (SRS constraints).
     */
    public function destroy(Quote $quote): RedirectResponse
    {
        Gate::authorize('delete', $quote);

        $quote->delete();

        return back()->with('status', 'The page was torn out of the book.');
    }

    /**
     * "Pick one for me": open the book on a random quote of the chosen chapter (FR-11).
     */
    public function random(Request $request): RedirectResponse
    {
        $mood = Mood::tryFrom((string) $request->query('mood'));

        $quote = Quote::query()
            ->inMood($mood)
            ->whereKeyNot($request->integer('except') ?: 0)
            ->inRandomOrder()
            ->first()
            ?? Quote::query()->inMood($mood)->first();

        $parameters = array_filter([
            'mood' => $mood?->value,
            'quote' => $quote?->id,
        ]);

        return redirect()->route('home', $parameters);
    }
}
