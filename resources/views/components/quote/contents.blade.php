{{--
    The inside cover: table of contents (FR-10, FR-20), top quotes this week (FR-14), pick one for me (FR-11).
    pickable: whether the open chapter has at least one page to pick from.
--}}
@props(['mood' => null, 'mine' => false, 'topQuotes', 'chapterQuery' => [], 'pickable' => true])

@php
    $isAllChapters = ! $mood && ! $mine;
@endphp

<div class="contents flex h-full min-h-0 flex-col">
    <h2 class="font-quote text-2xl md:text-3xl">Contents</h2>
    <p class="hint mb-3">Every chapter is a mood.</p>

    <ol class="space-y-0.5 text-sm">
        <li>
            <a href="{{ route('home') }}" class="toc-link" @if ($isAllChapters) aria-current="page" @endif>
                <span class="ribbon" style="--ribbon: #e6c27a" aria-hidden="true"></span>
                <span class="grow">All pages</span>
            </a>
        </li>
        @foreach (\App\Enums\Mood::cases() as $chapter)
            <li>
                <a href="{{ route('home', ['mood' => $chapter->value]) }}" class="toc-link" @if (! $mine && $mood === $chapter) aria-current="page" @endif>
                    <span class="ribbon" style="--ribbon: {{ $chapter->color() }}" aria-hidden="true"></span>
                    <span class="grow">{{ $chapter->icon() }} {{ $chapter->label() }}</span>
                </a>
            </li>
        @endforeach
        @auth
            <li>
                <a href="{{ route('home', ['mine' => 1]) }}" class="toc-link" @if ($mine) aria-current="page" @endif>
                    <span class="ribbon" style="--ribbon: transparent" aria-hidden="true"></span>
                    <span class="grow">My quotes</span>
                </a>
            </li>
        @endauth
    </ol>

    <h3 class="mt-4 font-quote text-lg md:text-xl">Top quotes this week</h3>

    <ol class="mt-1.5 shrink-0 space-y-1.5">
        @forelse ($topQuotes as $topQuote)
            <li>
                <a href="{{ route('home', ['quote' => $topQuote->id]) }}" data-quote-link="{{ $topQuote->id }}"
                    class="block border-l-2 border-tuwaiq-orange/60 py-1 pl-3 transition hover:border-tuwaiq-orange focus:outline-none focus-visible:ring-4 focus-visible:ring-tuwaiq-purple/30">
                    <span class="line-clamp-2 font-quote text-sm leading-snug" dir="auto">“{{ $topQuote->content }}”</span>
                    <span class="block text-xs text-(--ink-soft)">— {{ $topQuote->user->name }}</span>
                </a>
            </li>
        @empty
            <li class="hint">No sparks yet this week.</li>
        @endforelse
    </ol>

    <a href="{{ route('quotes.random', $chapterQuery) }}" data-random class="btn-primary mt-auto w-full" @unless ($pickable) aria-disabled="true" tabindex="-1" @endunless>
        Pick one for me
    </a>
</div>
