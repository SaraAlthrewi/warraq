<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * "Inspired me" marks: one per reader and quote, never on your own quote (FR-12).
 */
class InspirationController extends Controller
{
    public function store(Request $request, Quote $quote): RedirectResponse
    {
        Gate::authorize('inspire', $quote);

        // syncWithoutDetaching keeps the mark unique even if the form is submitted twice.
        $request->user()->inspiredQuotes()->syncWithoutDetaching([$quote->id]);

        return back();
    }

    public function destroy(Request $request, Quote $quote): RedirectResponse
    {
        $request->user()->inspiredQuotes()->detach($quote);

        return back();
    }
}
