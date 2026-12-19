<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * "My collection": the quotes a reader bookmarked (FR-15, FR-16).
 */
class SavedQuoteController extends Controller
{
    public function index(Request $request): View
    {
        $reader = $request->user();

        $quotes = $reader->savedQuotes()
            ->with('user:id,name')
            ->withReaderState($reader)
            ->orderByPivot('created_at', 'desc')
            ->orderByPivot('id', 'desc')
            ->get();

        return view('quotes.collection', ['quotes' => $quotes]);
    }

    public function store(Request $request, Quote $quote): RedirectResponse
    {
        // syncWithoutDetaching keeps the bookmark unique even if the form is submitted twice.
        $request->user()->savedQuotes()->syncWithoutDetaching([$quote->id]);

        return back();
    }

    public function destroy(Request $request, Quote $quote): RedirectResponse
    {
        $request->user()->savedQuotes()->detach($quote);

        return back();
    }
}
