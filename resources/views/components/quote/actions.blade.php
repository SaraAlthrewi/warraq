{{--
    The "Inspired me" spark for one quote (FR-12, FR-13). No number on the page: the count lives in the tooltip
    and feeds "Top quotes this week". Expects a quote loaded with the withReaderState scope.
--}}
@props(['quote'])

@php
    $inspiredCount = (int) ($quote->inspired_by_count ?? 0);
    $countText = $inspiredCount === 1 ? '1 reader found this inspiring' : $inspiredCount.' readers found this inspiring';
    $inspired = (bool) ($quote->inspired_by_me ?? false);
@endphp

@auth
    @unless ($quote->user_id === auth()->id())
        <form method="POST" action="{{ $inspired ? route('inspirations.destroy', $quote) : route('inspirations.store', $quote) }}">
            @csrf
            @if ($inspired)
                @method('DELETE')
            @endif
            <button type="submit" class="icon-btn" aria-pressed="{{ $inspired ? 'true' : 'false' }}"
                title="{{ $inspired ? 'You found this inspiring' : 'Inspired me' }} · {{ $countText }}">
                <x-icons.spark />
                <span class="sr-only">Inspired me</span>
            </button>
        </form>
    @endunless
@else
    <a href="{{ route('login') }}" class="icon-btn" title="Log in to mark this quote · {{ $countText }}">
        <x-icons.spark />
        <span class="sr-only">Inspired me</span>
    </a>
@endauth
