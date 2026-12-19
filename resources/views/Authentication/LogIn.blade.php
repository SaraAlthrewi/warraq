@extends('Layout.app')

@section('title', 'Log In')
@section('main-class', 'main-book')

@section('content')
    <x-open-book title="Log In">
        <x-slot:left>
            <x-library-card title="Welcome back" link-lead="New here?" :link-href="route('signup')" link-text="Get a library card">
                Your card opens the book: write new pages, mark the ones that inspired you, and keep your own collection on the shelf.
            </x-library-card>
        </x-slot:left>

        <form method="POST" action="{{ route('login') }}" class="flex h-full flex-col gap-4">
            @csrf
            <div>
                <h1 class="font-quote text-3xl font-bold">Log In</h1>
                <p class="hint">Welcome back to the library.</p>
            </div>

            <x-form.input name="email" type="email" label="Email" hint="A valid email, e.g. name@example.com"
                :value="old('email')" required autocomplete="email" autofocus />

            <x-form.input name="password" type="password" label="Password" hint="At least 8 characters."
                required minlength="8" autocomplete="current-password" />

            <button type="submit" class="btn-primary mt-auto w-full">Log In</button>

            <p class="text-center text-sm lg:hidden">
                New here? <a href="{{ route('signup') }}" class="font-semibold text-tuwaiq-purple hover:underline dark:text-tuwaiq-orange">Sign Up</a>
            </p>
        </form>
    </x-open-book>
@endsection
