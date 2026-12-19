{{--
    One page of the book = one quote (FR-17).
    Pages before the open one start "turned"; JavaScript takes over from there.
--}}
@props(['quote', 'index', 'total', 'editing' => false, 'openPage' => 1, 'chapterQuery' => []])

@php
    $isMine = auth()->check() && $quote->user_id === auth()->id();
    $pageNumber = $index + 1;
    // The page the reader has just written glows for a moment (set by QuoteController::store).
    $isFresh = session('fresh') === $quote->id;
@endphp

<article class="sheet px-6 pt-6 pb-8 md:px-9 md:pt-7 {{ $pageNumber < $openPage ? 'is-turned' : '' }} {{ $isFresh ? 'is-fresh' : '' }}" data-id="{{ $quote->id }}" style="z-index: {{ $total - $index }}">
    <x-quote.bookmark :quote="$quote" />

    <x-quote.meta :quote="$quote" />

    @if ($editing && $isMine)
        {{-- Edit mode: the page turns into the edit box (US-06, US-15). --}}
        <form method="POST" action="{{ route('quotes.update', $quote) }}" class="mt-4 flex min-h-0 grow flex-col gap-3 overflow-auto">
            @csrf
            @method('PUT')

            <x-quote.fields :content="$quote->content" :selected-mood="$quote->mood->value" :id-prefix="'edit-'.$quote->id" :use-old="true" />

            <div class="flex gap-2">
                <button type="submit" class="btn-primary">Save</button>
                <a href="{{ route('home', $chapterQuery + ['quote' => $quote->id]) }}" class="btn-ghost">Cancel</a>
            </div>
        </form>
    @else
        <div class="my-auto flex min-h-0 flex-col items-center gap-3 py-4 text-center">
            <span class="quote-mark" aria-hidden="true">“</span>
            {{-- data-ink: app.js makes the words appear one after another when the page is turned to. --}}
            <blockquote class="font-quote text-[clamp(1.3rem,2.4vw,1.9rem)] leading-relaxed" dir="auto" data-ink>
                {{ $quote->content }}
            </blockquote>
        </div>

        <footer class="mt-auto flex items-center justify-between gap-3 border-t border-(--paper-edge) pt-3">
            <p class="font-quote text-sm italic">— {{ $quote->user->name }}</p>

            <div class="flex items-center gap-0.5">
                <x-quote.actions :quote="$quote" />

                @if ($isMine)
                    <a href="{{ route('home', $chapterQuery + ['edit' => $quote->id]) }}" class="icon-btn" title="Edit this page">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h4l10.5-10.5a2.1 2.1 0 0 0-3-3L5 17v3z"/><path d="M13.5 6.5l3 3"/></svg>
                        <span class="sr-only">Edit</span>
                    </a>
                    <form method="POST" action="{{ route('quotes.destroy', $quote) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="icon-btn" title="Tear this page out (deletes right away)">
                            <svg viewBox="0 0 24 24" class="h-5 w-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                            <span class="sr-only">Delete</span>
                        </button>
                    </form>
                @endif
            </div>
        </footer>
    @endif

    <span class="absolute bottom-2 left-1/2 -translate-x-1/2 font-quote text-xs text-(--ink-soft)" aria-hidden="true">— {{ $pageNumber }} —</span>
</article>
