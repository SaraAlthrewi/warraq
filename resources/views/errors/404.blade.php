@extends('Layout.app')

@section('title', 'Page not found')

@section('content')
    <x-torn-page code="404" title="This page was torn out">
        The address you followed leads to no page of the book.
    </x-torn-page>
@endsection
