@extends('layouts.app')
@section('content')
<div class="container mx-auto py-10 text-center">
    <h1 class="text-3xl font-bold mb-4">Location Details</h1>
    <p class="text-gray-600">Details for location: {{ $slug }}</p>
    <div class="mt-8 text-gray-400">[Location details will appear here]</div>
</div>
@endsection
