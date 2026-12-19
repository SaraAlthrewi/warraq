@extends('Layout.app')

@section('title', 'My collection')

@section('content')
    <div class="mx-auto w-full max-w-6xl px-4 py-8 md:py-10">
        <header class="mb-6 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="font-quote text-4xl text-white drop-shadow">My collection</h1>
                <p class="text-sm text-white/80">
                    {{ $quotes->count() }} saved {{ Str::plural('page', $quotes->count()) }}. Only you can see this shelf.
                </p>
            </div>
            <a href="{{ route('home') }}" class="nav-link">← Back to the book</a>
        </header>

        @if ($quotes->isEmpty())
            <div class="page rounded-2xl p-10 text-center">
                <p class="font-quote text-2xl">Your shelf is empty.</p>
                <p class="hint mt-2">Pull the red ribbon at the top of any page to keep it here.</p>
                <a href="{{ route('home') }}" class="btn-primary mt-6">Open the book</a>
            </div>
        @else
            <ul class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($quotes as $quote)
                    <li class="page relative flex flex-col rounded-2xl px-6 pt-6 pb-5">
                        <x-quote.bookmark :quote="$quote" />

                        <x-quote.meta :quote="$quote" />

                        <blockquote class="my-6 font-quote text-xl leading-relaxed" dir="auto">“{{ $quote->content }}”</blockquote>

                        <footer class="mt-auto flex items-center justify-between gap-2 border-t border-(--paper-edge) pt-3">
                            <p class="font-quote text-sm italic">— {{ $quote->user->name }}</p>
                            <div class="flex items-center gap-0.5">
                                <x-quote.actions :quote="$quote" />
                            </div>
                        </footer>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
