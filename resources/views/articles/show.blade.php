@extends('layouts.app')
@vite(['resources/css/app.css', 'resources/js/app.js'])
@section('Weblog', 'Show')

@section('content')
<div class="font-sans">
    <h1 class="text-4xl font-bold">{{ $article->title }}</h1>
    <h3 class="italic">{{ $article->created_at }}</h3>
    <br>
    <p>{{ $article->body }}</p>
</div>
@endsection