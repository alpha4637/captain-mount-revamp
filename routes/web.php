<?php

use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return redirect('/admin/login');
});

use App\Models\Blog;
use App\Models\Slider;
Route::get('/', function () {
    $blogs = Blog::orderByDesc('published_at')->take(6)->get();
    $sliders = Slider::where('is_active', true)->orderBy('order')->get();
    $treks = \App\Models\Trek::orderByDesc('created_at')->take(3)->get();
    $pages = \App\Models\Page::orderBy('title')->get();
    return view('home', compact('blogs', 'sliders', 'treks', 'pages'));
});

// Temporary fix for missing POST /admin/login route in Filament
use Filament\Facades\Filament;
Route::post('/admin/login', function () {
    return Filament::panel('admin')->getLogin()->callAction('login');
})->name('filament.admin.auth.login');

// Temporary fix for missing POST /admin/login route in Filament

// Public pages
use App\Models\Location;
use Illuminate\Pagination\Paginator;
Route::get('/treks', function () {
    $query = \App\Models\Trek::with('locations');
    if (request('location')) {
        $query->whereHas('locations', function ($q) {
            $q->where('locations.id', request('location'));
        });
    }
    if (request('difficulty')) {
        $query->where('difficulty_level', request('difficulty'));
    }
    if (request('distance')) {
        $query->where('trek_distance', request('distance'));
    }
    $treks = $query->paginate(12);
    $locations = Location::whereHas('treks')->orderBy('name')->limit(100)->get();
    $difficultyLevels = \App\Models\Trek::select('difficulty_level')->distinct()->whereNotNull('difficulty_level')->pluck('difficulty_level');
    $trekDistances = \App\Models\Trek::select('trek_distance')->distinct()->whereNotNull('trek_distance')->pluck('trek_distance');
    return view('trips', compact('treks', 'locations', 'difficultyLevels', 'trekDistances'));
});
use App\Models\Trek;
Route::get('/treks/{slug}', function ($slug) {
    $trek = Trek::where('slug', $slug)->firstOrFail();
    return view('trip-detail', ['trek' => $trek]);
});
Route::get('/locations', function () {
    return view('locations');
});
Route::get('/contact', function () {
    return view('contact');
});
Route::get('/booking', function () {
    return view('booking');
});
Route::get('/reviews', function () {
    return view('reviews');
});
Route::get('/blog', function () {
    $blogs = \App\Models\Blog::orderByDesc('published_at')->paginate(12);
    return view('blog', compact('blogs'));
});
Route::get('/blog/{slug}', function ($slug) {
    $blog = \App\Models\Blog::where('slug', $slug)->firstOrFail();
    return view('blog-detail', compact('blog'));
});

require __DIR__.'/location_search.php';

use App\Models\Page;
Route::get('/{slug}', function ($slug) {
    $page = Page::where('slug', $slug)->where('is_active', true)->firstOrFail();
    return view('static-page', compact('page'));
})->where('slug', '^[a-zA-Z0-9-_]+$');
