@extends('layouts.app')
@section('content')
<div class="container mx-auto py-10 max-w-2xl">
    <h1 class="text-3xl font-bold mb-4 text-green-700">{{ $blog->title }}</h1>
    <div class="flex items-center gap-4 mb-4 text-xs text-gray-400">
        <span>By {{ $blog->author }}</span>
        @if($blog->published_at)
            <span>{{ \Carbon\Carbon::parse($blog->published_at)->format('M d, Y') }}</span>
        @endif
    </div>
    @if($blog->featured_image)
        <img src="{{ asset('blog-images/' . $blog->featured_image) }}" alt="{{ $blog->title }}" class="h-64 w-full object-cover rounded mb-6">
    @endif
    <div class="prose max-w-none mb-8">{!! $blog->content !!}</div>
    <a href="/blog" class="inline-block bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition">Back to Blogs</a>
</div>
@endsection
