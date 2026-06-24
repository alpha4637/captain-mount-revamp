<?php

use Illuminate\Support\Facades\Route;
use App\Models\Location;
use App\Models\Trek;

Route::get('/location-search', function () {
    $term = request('term', '');
    $page = max((int)request('page', 1), 1);
    $perPage = min(max((int)request('per_page', 20), 1), 100); // default 20, max 100
    \Log::debug('location-search term', ['term' => $term, 'page' => $page, 'per_page' => $perPage]);

    $locationsQuery = Location::with(['parent.parent', 'treks'])
        ->where('type', 'city')
        ->when($term, function ($query, $term) {
            $query->where('name', 'like', "%$term%")
                ->orWhereHas('parent', function ($q) use ($term) {
                    $q->where('name', 'like', "%$term%")
                        ->orWhereHas('parent', function ($qq) use ($term) {
                            $qq->where('name', 'like', "%$term%")
                        ;});
                });
        });
    $locations = $locationsQuery
        ->skip(($page - 1) * $perPage)
        ->take($perPage)
        ->get()
        ->flatMap(function ($loc) {
            $city = $loc->name;
            $state = $loc->parent ? $loc->parent->name : null;
            $country = $loc->parent && $loc->parent->parent ? $loc->parent->parent->name : null;
            $label = $city;
            if ($state) {
                $label .= ', ' . $state;
            }
            $type = 'City';
            $items = [];
            if (!empty($loc->slug)) {
                $items[] = [
                    'id' => $loc->id,
                    'label' => $label,
                    'type' => $type,
                    'slug' => $loc->slug,
                    'expanded' => $label . '    ' . $type,
                ];
            }
            // If location has treks, add each trek as a dropdown item
            if (method_exists($loc, 'treks') && $loc->relationLoaded('treks')) {
                foreach ($loc->treks as $trek) {
                    $items[] = [
                        'id' => $trek->id,
                        'label' => $trek->title . ' (Trek for ' . $label . ')',
                        'type' => 'trek',
                        'slug' => $trek->slug,
                        'expanded' => $trek->title . '    trek',
                    ];
                }
            }
            return $items;
        });
    \Log::debug('location-search locations count', ['count' => $locations->count()]);
    \Log::debug('location-search location IDs', ['ids' => $locations->pluck('id')->toArray()]);

    $treksQuery = Trek::when($term, function ($query, $term) {
            $query->where('title', 'like', "%$term%")
                ->orWhere('slug', 'like', "%$term%")
        ;});
    $treks = $treksQuery
        ->skip(($page - 1) * $perPage)
        ->take($perPage)
        ->get()
        ->map(function ($trek) {
            return [
                'id' => $trek->id,
                'label' => $trek->title,
                'type' => 'trek',
                'slug' => $trek->slug,
            ];
        });
    \Log::debug('location-search treks count', ['count' => $treks->count()]);
    \Log::debug('location-search trek IDs', ['ids' => $treks->pluck('id')->toArray()]);

    $results = $locations->concat($treks)->values();
    \Log::debug('location-search total results', ['count' => $results->count(), 'ids' => $results->pluck('id')->toArray()]);
    return response()->json([
        'results' => $results,
        'page' => $page,
        'per_page' => $perPage,
        'has_more' => $locations->count() === $perPage || $treks->count() === $perPage,
    ]);
});
