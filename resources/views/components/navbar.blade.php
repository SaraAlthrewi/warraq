@props(['page' => ''])

<nav class="topbar" aria-label="Main">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-2">
        <a href="{{ route('home') }}" class="plaque" aria-label="{{ config('app.name') }} home">
            <img src="{{ asset('images/logo.png') }}" class="h-9 w-auto" alt="Tuwaiq Club">
        </a>

        <ul class="flex items-center gap-2">
            <li>
                <a href="{{ route('home') }}" class="nav-link" @if (request()->routeIs('home')) aria-current="page" @endif>📖 The book</a>
            </li>
            @auth
                <li>
                    <a href="{{ route('collection') }}" class="nav-link" @if (request()->routeIs('collection')) aria-current="page" @endif>🔖 My collection</a>
                </li>
            @endauth
        </ul>

        <div class="ml-auto flex flex-wrap items-center gap-2">
            <button type="button" data-theme-toggle aria-pressed="false" class="nav-link" title="Switch between day and candlelight">
                <span data-theme-icon aria-hidden="true">🕯️</span>
                <span data-theme-label>Night</span>
            </button>

            @auth
                <span class="nav-link hidden sm:inline-flex" aria-label="Signed in as {{ auth()->user()->name }}">
                    {{-- The reader's initial stands in for a profile picture; accounts have no photo (FR-02). --}}
                    <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-tuwaiq-purple text-xs font-bold text-white ring-2 ring-tuwaiq-orange/70" aria-hidden="true">{{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}</span>
                    {{ auth()->user()->name }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link">Log Out</button>
                </form>
            @else
                {{-- data-book-leave: from inside the book, the pages turn back before the library card appears. --}}
                @if ($page !== 'Log In')
                    <a href="{{ route('login') }}" data-book-leave class="nav-link">Log In</a>
                @endif
                @if ($page !== 'Sign Up')
                    <a href="{{ route('signup') }}" data-book-leave class="nav-link border-tuwaiq-orange text-tuwaiq-orange">Sign Up</a>
                @endif
            @endauth
        </div>
    </div>
</nav>
