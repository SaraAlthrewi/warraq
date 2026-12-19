@extends('Layout.app')

@section('title', $mine ? 'My quotes' : ($mood?->label() ?? 'The Book'))
@section('main-class', 'main-book')

@section('content')
    @php
        $chapterTitle = $mine ? 'My quotes' : ($mood ? $mood->label() : 'All pages');
        // Carried on every link so the reader stays in the same chapter.
        $chapterQuery = array_filter(['mood' => $mood?->value, 'mine' => $mine ? 1 : null]);
        $total = $quotes->count();
    @endphp

    {{-- On phones the inside cover is not visible, so the contents open from a button (NFR-07); the row fades in once the book is open. --}}
    <div class="book-tools mb-3 flex w-full max-w-md items-center justify-between gap-3 lg:hidden">
        <button type="button" popovertarget="contents-popover" class="nav-link">📖 Contents</button>
        <a href="{{ route('quotes.random', $chapterQuery) }}" data-random class="nav-link" @if ($total === 0) aria-disabled="true" tabindex="-1" @endif>🎲 Pick one for me</a>
    </div>

    <div class="book-area">
        {{-- Closed on arrival, the book lands on the table (is-landing); a link into the book opens it at once. --}}
        <div class="book {{ $bookOpen ? 'is-open' : 'is-landing' }}" id="book">
            <div class="book-inner">
                <div class="book-spread">
                    <div class="page-spacer" aria-hidden="true"></div>

                    <section class="page page-right p-5 md:p-8" aria-label="{{ $chapterTitle }}">
                        <header class="mb-3 flex items-center justify-between gap-2 font-quote text-sm text-(--ink-soft)">
                            <span>{{ $chapterTitle }}</span>
                            <span>Page <span data-page-current>{{ $total ? $openPage : 0 }}</span> of {{ $total }}</span>
                            <button type="button" data-book-close class="btn-ghost -mr-2 px-2" title="Close the book" aria-label="Close the book">✕</button>
                        </header>

                        <div class="sheets" id="sheets" data-open="{{ $openPage }}">
                            @forelse ($quotes as $index => $quote)
                                <x-quote.page :quote="$quote" :index="$index" :total="$total" :editing="$quote->id === $editingId"
                                    :open-page="$openPage" :chapter-query="$chapterQuery" />
                            @empty
                                <div class="flex h-full min-h-72 flex-col items-center justify-center text-center">
                                    <p class="font-quote text-2xl">No pages in this chapter yet.</p>
                                    <p class="hint mt-2">
                                        @auth Press the quill to write the first one. @else Log in to write the first one. @endauth
                                    </p>
                                </div>
                            @endforelse

                            @if ($total > 1)
                                <button type="button" data-page-corner class="page-corner" title="Turn the page" aria-label="Next page" @if ($openPage >= $total) hidden @endif></button>
                            @endif
                        </div>

                        <nav class="book-nav mt-3 flex items-center justify-between" aria-label="Pages">
                            <button type="button" data-page-prev class="btn-ghost" @disabled($openPage <= 1)>‹ Previous</button>
                            <span class="hidden text-xs text-(--ink-soft) lg:inline" aria-hidden="true">← → to turn the pages</span>
                            <button type="button" data-page-next class="btn-ghost" @disabled($openPage >= $total)>Next ›</button>
                        </nav>
                    </section>
                </div>

                {{-- The leather cover: front = the title, back = the inside cover with the contents. --}}
                <div class="book-cover" id="book-cover">
                    <div class="cover-face cover-front">
                        <span class="cover-spine" aria-hidden="true"></span>
                        <span class="cover-ribbon" aria-hidden="true"></span>
                        <div class="cover-inner">
                            <svg viewBox="0 0 120 120" class="h-16 w-16" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="60" cy="60" r="54" stroke-opacity=".5"/>
                                <path d="M60 86c-10-8-24-10-34-6V34c10-4 24-2 34 6 10-8 24-10 34-6v46c-10-4-24-2-34 6z"/>
                                <path d="M60 40v46"/>
                                <path d="M36 44c8-2 16-1 24 4M36 56c8-2 16-1 24 4M36 68c8-2 16-1 24 4M84 44c-8-2-16-1-24 4M84 56c-8-2-16-1-24 4M84 68c-8-2-16-1-24 4" stroke-opacity=".6"/>
                                <path d="M60 10l3 7 7 1-5 5 1 7-6-3-6 3 1-7-5-5 7-1z" fill="currentColor" stroke="none"/>
                            </svg>
                            {{-- The site name comes from APP_NAME in .env; the Arabic name sits under it. --}}
                            <h1 class="cover-title">{{ config('app.name') }}</h1>
                            <p class="cover-sub"><span class="font-quote text-2xl not-italic" dir="rtl">ورّاق</span> · a book of quotes</p>
                            <p class="cover-meta">{{ $totalCount }} {{ Str::plural('page', $totalCount) }} · five chapters</p>
                            <p class="cover-hint" aria-hidden="true">Open the book ›</p>
                        </div>
                        <button type="button" data-book-open class="cover-open" aria-label="Open the book"></button>
                    </div>
                    <div class="cover-face cover-back">
                        <x-quote.contents :mood="$mood" :mine="$mine" :top-quotes="$topQuotes" :chapter-query="$chapterQuery" :pickable="$total > 0" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="contents-popover" popover class="m-auto w-[92%] max-w-md rounded-2xl border border-(--paper-edge) bg-(--paper) p-6 text-(--ink) shadow-2xl backdrop:bg-black/50">
        <x-quote.contents :mood="$mood" :mine="$mine" :top-quotes="$topQuotes" :chapter-query="$chapterQuery" :pickable="$total > 0" />
    </div>

    @auth
        {{-- On wide screens the inkwell on the table opens the form; this floating quill is for small screens (FR-05, FR-08). --}}
        <button type="button" popovertarget="share-popover" aria-label="Share a quote" title="Share a quote"
            class="fixed right-5 bottom-5 z-40 flex h-16 w-16 items-center justify-center rounded-full border-2 border-gold/60 bg-tuwaiq-purple text-3xl text-white shadow-xl transition hover:scale-110 hover:bg-tuwaiq-purple-light focus:outline-none focus-visible:ring-4 focus-visible:ring-tuwaiq-orange/50 xl:hidden">
            ✒️
        </button>

        <div id="share-popover" popover data-open="{{ ($errors->any() && ! $editingId) || request()->boolean('write') ? 1 : 0 }}"
            class="m-auto w-[92%] max-w-lg rounded-3xl border border-(--paper-edge) bg-(--paper) p-0 text-(--ink) shadow-2xl backdrop:bg-black/50 backdrop:backdrop-blur-sm">
            <form method="POST" action="{{ route('quotes.store') }}" class="space-y-4 p-6">
                @csrf
                <div class="flex items-center justify-between">
                    <h2 class="font-quote text-2xl font-bold">Share a quote</h2>
                    <button type="button" popovertarget="share-popover" popovertargetaction="hide" aria-label="Close" class="btn-ghost text-xl">✕</button>
                </div>

                <x-quote.fields id-prefix="share" :use-old="! $editingId" />

                <button type="submit" class="btn-primary w-full">Send</button>
            </form>
        </div>
    @else
        <a href="{{ route('login') }}" data-book-leave class="nav-link fixed right-5 bottom-5 z-40 shadow-xl xl:hidden">✒️ Log in to share a quote</a>
    @endauth
@endsection
