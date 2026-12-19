{{-- The line above a quote: its chapter ribbon, the mood name and the date (FR-01, FR-09). --}}
@props(['quote'])

<div {{ $attributes->merge(['class' => 'flex items-center justify-between pr-12 text-xs tracking-wide text-(--ink-soft) uppercase']) }}>
    <span class="inline-flex items-center gap-2">
        <span class="ribbon" style="--ribbon: {{ $quote->mood->color() }}" aria-hidden="true"></span>
        {{ $quote->mood->label() }}
    </span>
    <time datetime="{{ $quote->created_at->toDateString() }}">{{ $quote->created_at->format('d M Y') }}</time>
</div>
