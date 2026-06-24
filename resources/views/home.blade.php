@extends('layouts.app')
@section('content')

<div class="relative min-h-[60vh] flex items-center justify-center overflow-hidden">
    <div id="slider-bg" class="absolute inset-0 w-full h-full z-0"></div>
    <div class="bg-black bg-opacity-60 w-full h-full absolute top-0 left-0"></div>
    <div class="relative z-10 text-center text-white py-24 px-4">
        <h1 id="slider-title" class="text-4xl md:text-6xl font-bold mb-4 drop-shadow-lg">{{ $sliders->first()->title ?? '' }}</h1>
        <p id="slider-caption" class="text-lg md:text-2xl mb-8 drop-shadow">{{ $sliders->first()->caption ?? '' }}</p>
        <form class="max-w-2xl mx-auto flex flex-col md:flex-row gap-4" autocomplete="off" style="margin-top:0;">
            <div class="relative w-full">
                <input id="location-search" type="text" placeholder="Search for a trek, location, or keyword..." class="flex-1 px-4 py-2 rounded border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 w-full text-black" style="width:100%; min-width:500px; max-width:700px;">
                <ul id="location-results" class="absolute left-0 right-0 bg-white border border-gray-200 rounded shadow z-50 hidden max-h-80 overflow-y-auto text-black"></ul>
            </div>
            <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition">Search</button>
        </form>
    </div>
</div>

<script>
    const sliderData = @json($sliders->map(fn($s) => [
        'image' => asset('sliders/' . $s->image_path),
        'title' => $s->title,
        'caption' => $s->caption
    ]));
    let currentSlide = 0;
    const sliderBg = document.getElementById('slider-bg');
    const sliderTitle = document.getElementById('slider-title');
    const sliderCaption = document.getElementById('slider-caption');
    function setKenBurnsBg(idx) {
        // Alternate direction: even slides left, odd slides right
        const direction = idx % 2 === 0 ? 'kenburns-left' : 'kenburns-right';
        // Only update the background image, not the whole sliderBg innerHTML
        let bgDiv = sliderBg.querySelector('.kenburns-img');
        if (!bgDiv) {
            bgDiv = document.createElement('div');
            bgDiv.className = `kenburns-img ${direction}`;
            sliderBg.appendChild(bgDiv);
        } else {
            bgDiv.className = `kenburns-img ${direction}`;
        }
        bgDiv.style.backgroundImage = `url('${sliderData[idx].image}')`;
        sliderTitle.textContent = sliderData[idx].title;
        sliderCaption.textContent = sliderData[idx].caption;
    }
    setKenBurnsBg(currentSlide);
    setInterval(() => {
        currentSlide = (currentSlide + 1) % sliderData.length;
        setKenBurnsBg(currentSlide);
    }, 7000);
</script>
<style>
    #slider-bg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
    }
    .kenburns-img {
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
    }
    .kenburns-left {
        animation: kenburns-left 7s ease-in-out forwards;
    }
    .kenburns-right {
        animation: kenburns-right 7s ease-in-out forwards;
    }
    @keyframes kenburns-left {
        0% { transform: scale(1) translate(0,0); }
        100% { transform: scale(1.12) translate(-2%, -2%); }
    }
    @keyframes kenburns-right {
        0% { transform: scale(1) translate(0,0); }
        100% { transform: scale(1.12) translate(2%, 2%); }
    }
</style>

<div class="container mx-auto py-12 px-4">

    <!-- Search box moved to slider hero section above -->

    <script>
    let searchTerm = '';
    let page = 1;
    let perPage = 20;
    let hasMore = true;
    let loading = false;
    let resultsArr = [];

    const input = document.getElementById('location-search');
    const results = document.getElementById('location-results');

    function fetchResults(reset = false) {
        if (loading || !searchTerm || !hasMore) return;
        loading = true;
        fetch(`/location-search?term=${encodeURIComponent(searchTerm)}&page=${page}&per_page=${perPage}`)
            .then(res => res.json())
            .then(data => {
                if (reset) resultsArr = [];
                resultsArr = resultsArr.concat(data.results);
                hasMore = data.has_more;
                renderResults();
                loading = false;
            });
    }

    function renderResults() {
        if (resultsArr.length === 0) {
            results.innerHTML = '';
            results.classList.add('hidden');
            return;
        }
        results.innerHTML = resultsArr.map(l => {
            if (l.type === 'trek' && l.featured_image) {
                return `<li class='px-4 py-2 hover:bg-green-100 cursor-pointer flex items-center gap-3' data-id='${l.id}' data-type='${l.type}' data-slug='${l.slug}'>
                    <img src='/treks/${l.featured_image}' alt='thumb' class='w-10 h-10 object-cover rounded mr-2 border border-gray-200'>
                    <span class='font-semibold'>${l.label}</span>
                    <span class='ml-2 text-xs text-gray-400'>Trek</span>
                </li>`;
            } else {
                return `<li class='px-4 py-2 hover:bg-green-100 cursor-pointer flex items-center gap-3' data-id='${l.id}' data-type='${l.type}' data-slug='${l.slug}'>
                    <span class='font-semibold'>${l.label}</span>
                    <span class='ml-2 text-xs text-gray-400'>${l.type === 'trek' ? 'Trek' : 'Location'}</span>
                </li>`;
            }
        }).join('');
        results.classList.remove('hidden');
    }

    input.addEventListener('input', function() {
        searchTerm = this.value.toLowerCase();
        page = 1;
        hasMore = true;
        fetchResults(true);
    });

    results.addEventListener('scroll', function() {
        if (results.scrollTop + results.clientHeight >= results.scrollHeight - 10 && hasMore && !loading) {
            page += 1;
            fetchResults();
        }
    });

    results.addEventListener('click', function(e) {
        let li = e.target;
        if (li.tagName !== 'LI') li = li.closest('li');
        if (li && li.tagName === 'LI') {
            const type = li.getAttribute('data-type');
            const slug = li.getAttribute('data-slug');
            if (type === 'trek' && slug) {
                window.location.href = `/treks/${slug}`;
            } else if ((type === 'location' || type === 'City') && slug) {
                window.location.href = `/locations/${slug}`;
            } else {
                input.value = li.textContent;
            }
            results.innerHTML = '';
            results.classList.add('hidden');
        }
    });

    document.addEventListener('click', function(e) {
        if (!input.contains(e.target) && !results.contains(e.target)) {
            results.classList.add('hidden');
        }
    });
    </script>

    <h2 class="text-2xl font-bold mb-6 text-center">Featured Treks</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($treks as $trek)
            <a href="/treks/{{ $trek->slug }}" class="group block">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col h-full transition ring-1 ring-transparent group-hover:ring-green-400">
                    <img src="{{ asset('treks/' . $trek->featured_image) }}" alt="{{ $trek->title }}" class="h-40 w-full object-cover mb-4 group-hover:opacity-90">
                    <div class="flex-1 flex flex-col px-4 pb-4">
                        <h3 class="text-xl font-semibold mb-2">{{ $trek->seo_title ?? $trek->title }}</h3>
                        <p class="text-gray-600 mb-4 flex-1">{{ $trek->seo_description ?? '' }}</p>
                        <span class="mt-auto inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition text-center cursor-pointer">View Details</span>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
    <div class="mt-8 text-center">
        <a href="/treks" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition">View All Treks</a>
    </div>

<div class="bg-green-50 py-12 mt-12">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-2xl font-bold mb-4">Why Book With Us?</h2>
        <div class="flex flex-col md:flex-row justify-center gap-8">
            <div class="flex-1">
                <div class="text-green-700 text-4xl mb-2">★</div>
                <h3 class="font-semibold mb-1">Expert Guides</h3>
                <p class="text-gray-600">All treks led by certified, experienced guides.</p>
            </div>
            <div class="flex-1">
                <div class="text-green-700 text-4xl mb-2">⛰️</div>
                <h3 class="font-semibold mb-1">Unforgettable Destinations</h3>
                <p class="text-gray-600">Handpicked routes in the world's most stunning locations.</p>
            </div>
            <div class="flex-1">
                <div class="text-green-700 text-4xl mb-2">🔒</div>
                <h3 class="font-semibold mb-1">Secure Booking</h3>
                <p class="text-gray-600">Easy, safe, and instant online booking process.</p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Blogs Section -->
<div class="mt-16">
    <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">Recent Blogs</h2>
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
        <a href="/blog" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition">View All Blogs</a>
    </div>
</div>
@endsection
