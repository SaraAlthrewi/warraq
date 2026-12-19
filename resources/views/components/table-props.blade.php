{{--
    The two things on the table you can touch (wide screens only; below that the quill button floats instead):
    the inkwell opens "Share a quote" (or sends a guest to log in), the mug serves a coffee quote.
--}}
@php
    $inkLabel = auth()->check() ? 'Share a quote' : 'Log in to share a quote';
@endphp

<div class="props">
    @if (auth()->check() && request()->routeIs('home'))
        <button type="button" popovertarget="share-popover" class="prop prop-ink" aria-label="{{ $inkLabel }}">
            <x-icons.inkwell />
            <span class="prop-label" aria-hidden="true">{{ $inkLabel }}</span>
        </button>
    @else
        <a href="{{ auth()->check() ? route('home', ['write' => 1]) : route('login') }}" class="prop prop-ink" aria-label="{{ $inkLabel }}" @guest data-book-leave @endguest>
            <x-icons.inkwell />
            <span class="prop-label" aria-hidden="true">{{ $inkLabel }}</span>
        </a>
    @endif

    <button type="button" class="prop prop-mug" data-coffee aria-label="A sip for coffee lovers">
        <svg viewBox="0 0 120 140" aria-hidden="true" focusable="false">
            <g class="steam" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round">
                <path class="steam-1" d="M44 60c-10-14 10-24 0-40"/>
                <path class="steam-2" d="M62 56c-10-14 10-24 0-40"/>
                <path class="steam-3" d="M80 60c-10-14 10-24 0-40"/>
            </g>
            <path d="M92 86c16 0 22 10 20 20-2 12-12 18-24 16" fill="none" stroke="#e8ddc8" stroke-width="10"/>
            <rect x="28" y="70" width="68" height="60" rx="10" fill="#e8ddc8"/>
            <rect x="28" y="94" width="68" height="12" fill="#2a4a7a"/>
            <ellipse cx="62" cy="134" rx="40" ry="6" fill="#000" opacity=".35"/>
        </svg>
        <span class="prop-label" aria-hidden="true">A sip for coffee lovers</span>
    </button>
</div>

<div id="coffee-note" class="coffee-note" role="status" aria-live="polite" hidden>
    <p class="font-quote text-lg leading-snug" data-coffee-text dir="auto"></p>
    <p class="hint">☕ for coffee lovers</p>
</div>
