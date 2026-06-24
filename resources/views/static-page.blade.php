@extends('layouts.app')
@section('content')
<div class="container mx-auto py-10 max-w-2xl">
    <h1 class="text-3xl font-bold mb-4 text-green-700">{{ $page->title }}</h1>
    <div class="prose max-w-none mb-8">{!! $page->content !!}</div>
    <a href="/" class="inline-block bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition">Back to Home</a>
</div>
@endsection
