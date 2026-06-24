@extends('layouts.app')
@section('content')
<div class="container mx-auto py-10 text-center">
    <h1 class="text-3xl font-bold mb-4">All Treks</h1>
    <p class="text-gray-600">Browse and filter all available treks with CaptainMount.</p>

    <form method="GET" action="/treks" class="flex flex-wrap gap-4 justify-center my-8">
        <select name="location" class="px-4 py-2 rounded border border-gray-300 text-black">
            <option value="">All Locations</option>
            @foreach($locations as $location)
                <option value="{{ $location->id }}" {{ request('location') == $location->id ? 'selected' : '' }}>{{ $location->full_label }}</option>
            @endforeach
        </select>
        <select name="difficulty" class="px-4 py-2 rounded border border-gray-300 text-black">
            <option value="">All Difficulty Levels</option>
            @foreach($difficultyLevels as $level)
                <option value="{{ $level }}" {{ request('difficulty') == $level ? 'selected' : '' }}>{{ $level }}</option>
            @endforeach
        </select>
        <select name="distance" class="px-4 py-2 rounded border border-gray-300 text-black">
            <option value="">All Distances</option>
            @foreach($trekDistances as $distance)
                <option value="{{ $distance }}" {{ request('distance') == $distance ? 'selected' : '' }}>{{ $distance }} km</option>
            @endforeach
        </select>
        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition">Filter</button>
    </form>

    <div id="trek-list" class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @if($treks && count($treks))
            @foreach($treks as $trek)
                <div class="bg-white rounded-lg shadow p-4 flex flex-col">
                    <img src="{{ asset('treks/' . $trek->featured_image) }}" alt="{{ $trek->title }}" class="rounded-lg h-48 w-full object-cover mb-4">
                    <h3 class="text-xl font-semibold mb-2">{{ $trek->seo_title ?? $trek->title }}</h3>
                    <p class="text-gray-600 mb-2">{{ $trek->seo_description ?? '' }}</p>
                    <p class="text-gray-500 text-sm mb-2">Difficulty: {{ $trek->difficulty_level }} | Distance: {{ $trek->trek_distance }} km</p>
                    <p class="text-gray-500 text-sm mb-2">Locations: {{ $trek->locations->pluck('full_label')->join(', ') }}</p>
                    <a href="/treks/{{ $trek->slug }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition text-center">View Details</a>
                </div>
            @endforeach
            <div class="col-span-3 mt-8">{!! $treks->withQueryString()->links() !!}</div>
        @else
            <div class="col-span-3 text-center text-red-500 font-bold py-12">No treks found.</div>
        @endif
    </div>
</div>
@endsection
