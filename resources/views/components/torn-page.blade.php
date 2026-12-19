{{-- A page torn out of the book: what the error pages (403, 404, 419) show instead of the framework's screen. --}}
@props(['code', 'title'])

<div class="torn-wrap">
    <div class="page torn-page">
        <p class="font-quote text-sm tracking-widest text-(--ink-soft) uppercase">Page {{ $code }}</p>
        <h1 class="mt-2 font-quote text-4xl">{{ $title }}</h1>
        <p class="mt-3 text-(--ink-soft)">{{ $slot }}</p>
        <a href="{{ route('home') }}" class="btn-primary mt-8">Back to the book</a>
    </div>
</div>
