{{--
    The red ribbon at the top edge of a page: one press saves the quote to My collection, another removes it (FR-15).
    Expects a quote loaded with the withReaderState scope (saved_by_me).
--}}
@props(['quote'])

@php
    $saved = (bool) ($quote->saved_by_me ?? false);
@endphp

@auth
    <form method="POST" action="{{ $saved ? route('saved-quotes.destroy', $quote) : route('saved-quotes.store', $quote) }}" class="bookmark-form">
        @csrf
        @if ($saved)
            @method('DELETE')
        @endif
        <button type="submit" class="bookmark-tab" aria-pressed="{{ $saved ? 'true' : 'false' }}"
            title="{{ $saved ? 'In my collection · press to remove' : 'Save to my collection' }}">
            <span class="sr-only">{{ $saved ? 'Saved to my collection' : 'Save to my collection' }}</span>
        </button>
    </form>
@else
    <a href="{{ route('login') }}" class="bookmark-form bookmark-tab" aria-pressed="false" title="Log in to save this quote">
        <span class="sr-only">Save to my collection</span>
    </a>
@endauth
