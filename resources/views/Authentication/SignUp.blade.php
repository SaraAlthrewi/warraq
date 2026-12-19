@extends('Layout.app')

@section('title', 'Sign Up')
@section('main-class', 'main-book')

@section('content')
    <x-open-book title="Sign Up">
        <x-slot:left>
            <x-library-card title="A new reader" link-lead="Already have a card?" :link-href="route('login')" link-text="Log in">
                A name, an email and a password are all a library card needs. Then the quill is yours: every quote you share becomes page 1 of the book.
            </x-library-card>
        </x-slot:left>

        <form method="POST" action="{{ route('signup') }}" class="flex h-full flex-col gap-3">
            @csrf
            <div>
                <h1 class="font-quote text-3xl font-bold">Sign Up</h1>
                <p class="hint">Get a library card and start writing pages.</p>
            </div>

            <x-form.input name="name" label="Name" hint="2–50 characters, letters and spaces only."
                :value="old('name')" required minlength="2" maxlength="50" pattern="[\p{L}\s]+" autocomplete="name" autofocus />

            <x-form.input name="email" type="email" label="Email" hint="A valid email, e.g. name@example.com"
                :value="old('email')" required autocomplete="email" />

            <x-form.input name="password" type="password" label="Password" hint="At least 8 characters."
                required minlength="8" autocomplete="new-password" />

            <button type="submit" class="btn-primary mt-auto w-full">Sign Up</button>

            <p class="text-center text-sm lg:hidden">
                You already have an account? <a href="{{ route('login') }}" class="font-semibold text-tuwaiq-purple hover:underline dark:text-tuwaiq-orange">Log In</a>
            </p>
        </form>
    </x-open-book>
@endsection
