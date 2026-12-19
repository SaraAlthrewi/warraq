@extends('Layout.app')

@section('title', 'Not your page')

@section('content')
    <x-torn-page code="403" title="Not your page to change">
        Only the reader who wrote a page can edit it or tear it out.
    </x-torn-page>
@endsection
