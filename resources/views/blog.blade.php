@extends('layouts.app')
@section('content')
<div class="container mx-auto py-10">
    <h1 class="text-3xl font-bold mb-4 text-center text-green-700">All Blogs</h1>
    <p class="text-gray-600 text-center mb-8">Read the latest stories and tips from CaptainMount's adventure experts.</p>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
        @foreach($blogs as $blog)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col h-full">
                @if($blog->featured_image)
                    <img src="{{ asset('blog-images/' . $blog->featured_image) }}" alt="{{ $blog->title }}" class="h-40 w-full object-cover mb-4">
                @else
                    <div class="h-40 w-full bg-gray-200 flex items-center justify-center text-gray-400">No Image</div>
                @endif
                <div class="flex-1 flex flex-col px-4 pb-4">
                    <h3 class="text-lg font-bold mb-2 text-green-700">{{ $blog->title }}</h3>
                    <p class="text-gray-600 mb-3">{{ Str::limit(strip_tags($blog->content), 100) }}</p>
                    <div class="flex items-center justify-between text-xs text-gray-400 mb-2">
                        <span>By {{ $blog->author }}</span>
                        @if($blog->published_at)
                            <span>{{ \Carbon\Carbon::parse($blog->published_at)->format('M d, Y') }}</span>
                        @endif
                    </div>
                    <a href="/blog/{{ $blog->slug }}" class="mt-auto inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition text-center">Read More</a>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-8 text-center">
        {{ $blogs->links() }}
    </div>
</div>
@endsection
