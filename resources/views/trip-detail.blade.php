@extends('layouts.app')
@section('content')
<div class="container mx-auto py-10 text-center">
    <h1 class="text-3xl font-bold mb-4">{{ $trek->title }}</h1>
    @if($trek->featured_image)
        <img src="{{ asset('treks/' . $trek->featured_image) }}" alt="{{ $trek->title }}" class="mx-auto mb-6 rounded-lg shadow-lg max-h-96 object-cover">
    <div class="flex flex-wrap justify-center gap-6 mb-8 mx-auto" style="max-width: 32rem;">
            <!-- Difficulty -->
                <div class="flex items-center gap-3 px-6 py-3 bg-gradient-to-br from-blue-100 via-blue-50 to-blue-200 rounded-full text-base font-semibold">
                    <svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 21l9-18 9 18H3z"/></svg>
                    <span class="font-bold">Difficulty:</span>
                    {{ $trek->difficulty_level ?? 'N/A' }}
                </div>
            <!-- Duration -->
                <div class="flex items-center gap-3 px-6 py-3 bg-gradient-to-br from-green-100 via-green-50 to-green-200 rounded-full text-base font-semibold">
                    <svg class="w-5 h-5 text-green-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                    <span class="font-bold">Duration:</span>
                    {{ $trek->duration_days ? $trek->duration_days . ' days' : 'N/A' }}
                </div>
            <!-- Trek Distance -->
                <div class="flex items-center gap-3 px-6 py-3 bg-gradient-to-br from-purple-100 via-purple-50 to-purple-200 rounded-full text-base font-semibold">
                    <svg class="w-5 h-5 text-purple-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 17l6-6 4 4 6-6"/></svg>
                    <span class="font-bold">Distance:</span>
                    {{ $trek->trek_distance ? $trek->trek_distance . ' km' : 'N/A' }}
                </div>
            <!-- Max Altitude -->
                <div class="flex items-center gap-3 px-6 py-3 bg-gradient-to-br from-red-100 via-red-50 to-red-200 rounded-full text-base font-semibold">
                    <svg class="w-5 h-5 text-red-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2l6 20H6L12 2z"/></svg>
                    <span class="font-bold">Max Altitude:</span>
                    {{ $trek->max_altitude ? $trek->max_altitude . ' ft' : 'N/A' }}
                </div>
            <!-- Region -->
                <div class="flex items-center gap-3 px-6 py-3 bg-gradient-to-br from-yellow-100 via-yellow-50 to-yellow-200 rounded-full text-base font-semibold">
                    <svg class="w-5 h-5 text-yellow-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/></svg>
                    <span class="font-bold">Region:</span>
                    {{ $trek->region ?? 'N/A' }}
                </div>
            <!-- Max Participants -->
                <div class="flex items-center gap-3 px-6 py-3 bg-gradient-to-br from-teal-100 via-teal-50 to-teal-200 rounded-full text-base font-semibold">
                    <svg class="w-5 h-5 text-teal-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M8 15a4 4 0 018 0"/><path d="M6 9a2 2 0 114 0 2 2 0 01-4 0zm8 0a2 2 0 114 0 2 2 0 01-4 0z"/></svg>
                    <span class="font-bold">Participants:</span>
                    {{ $trek->max_participants ?? 'N/A' }}
                </div>
        </div>
    @endif
    <div class="max-w-2xl mx-auto text-left">
        <div class="mb-6">
            <div class="bg-white bg-opacity-90 p-6 rounded-xl border border-gray-100 text-gray-800 prose prose-lg max-w-none">
                {!! $trek->description !!}
            </div>
        </div>
        @if(!is_null($trek->price))
            <div class="mb-4 text-lg font-semibold text-green-700">Price: ${{ number_format($trek->price, 2) }}</div>
        @endif
        @if($trek->gallery && is_array($trek->gallery) && count($trek->gallery))
                <div class="mb-4">
                    <h2 class="text-lg font-bold mb-2">Gallery</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                        @foreach($trek->gallery as $img)
                            <button type="button" onclick="openModal('{{ asset('treks/' . $img) }}')" class="focus:outline-none">
                                <img src="{{ asset('treks/' . $img) }}" alt="Gallery image" class="rounded transition-transform duration-200 hover:scale-105">
                            </button>
                        @endforeach
                    </div>
                    <!-- Modal for large image view -->
                    <div id="galleryModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-70 hidden" onclick="if(event.target === this) closeModal()">
                        <button type="button" onclick="closeModal()" class="absolute top-6 right-8 text-white text-3xl font-bold">&times;</button>
                        <button id="galleryPrev" type="button" onclick="prevImg()" class="absolute left-8 top-1/2 transform -translate-y-1/2 text-white text-4xl font-bold px-2 py-1 bg-black bg-opacity-30 rounded-full hover:bg-opacity-60">&#8592;</button>
                        <div class="relative flex items-center justify-center">
                            <img id="modalImg" src="" alt="Large view" class="max-w-full max-h-[80vh] rounded-xl">
                        </div>
                        <button id="galleryNext" type="button" onclick="nextImg()" class="absolute right-8 top-1/2 transform -translate-y-1/2 text-white text-4xl font-bold px-2 py-1 bg-black bg-opacity-30 rounded-full hover:bg-opacity-60">&#8594;</button>
                    </div>
                    <script>
                        var galleryImages = @json(array_map(function($img){ return asset('treks/' . $img); }, $trek->gallery ?? []));
                        var currentImgIdx = 0;
                        function openModal(src) {
                            currentImgIdx = galleryImages.indexOf(src);
                            if (currentImgIdx === -1) currentImgIdx = 0;
                            document.getElementById('galleryModal').classList.remove('hidden');
                            document.getElementById('modalImg').src = galleryImages[currentImgIdx];
                            updateArrows();
                        }
                        function closeModal() {
                            document.getElementById('galleryModal').classList.add('hidden');
                            document.getElementById('modalImg').src = '';
                        }
                        function prevImg() {
                            if (currentImgIdx > 0) {
                                currentImgIdx--;
                                document.getElementById('modalImg').src = galleryImages[currentImgIdx];
                                updateArrows();
                            }
                        }
                        function nextImg() {
                            if (currentImgIdx < galleryImages.length - 1) {
                                currentImgIdx++;
                                document.getElementById('modalImg').src = galleryImages[currentImgIdx];
                                updateArrows();
                            }
                        }
                        function updateArrows() {
                            document.getElementById('galleryPrev').style.display = currentImgIdx > 0 ? '' : 'none';
                            document.getElementById('galleryNext').style.display = currentImgIdx < galleryImages.length - 1 ? '' : 'none';
                        }
                        // Close modal on ESC key
                        document.addEventListener('keydown', function(e) {
                            if (e.key === 'Escape') closeModal();
                            if (!document.getElementById('galleryModal').classList.contains('hidden')) {
                                if (e.key === 'ArrowLeft') prevImg();
                                if (e.key === 'ArrowRight') nextImg();
                            }
                        });
                    </script>
                </div>
        @endif
        @if($trek->youtube_iframes && is_array($trek->youtube_iframes) && count($trek->youtube_iframes))
            <div class="mb-4">
                <h2 class="text-lg font-bold mb-2">Videos</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($trek->youtube_iframes as $iframe)
                        <div class="relative w-full overflow-hidden" style="padding-top: 56.25%;">
                            {!! preg_replace('/<iframe(.*?)>/i', '<iframe$1 class="absolute top-0 left-0 w-full h-full rounded-lg shadow" allowfullscreen>', $iframe['iframe'] ?? '') !!}
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
@php
    $whatsappConfig = \App\Models\WhatsAppConfig::where('trek_id', $trek->id)->where('is_active', true)->first();
@endphp

@if($whatsappConfig)
    <a href="https://wa.me/{{ $whatsappConfig->phone_number }}?text={{ urlencode($whatsappConfig->default_message) }}" target="_blank"
       class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-5 py-3 bg-green-500 text-white font-bold rounded-full shadow-lg animate-bounce hover:bg-green-600 transition-all duration-300"
       style="box-shadow: 0 8px 24px rgba(39, 174, 96, 0.25);">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="28" height="28" fill="currentColor">
            <path d="M16 3C9.373 3 4 8.373 4 15c0 2.385.697 4.607 2.02 6.563L4 29l7.646-2.007A12.96 12.96 0 0016 27c6.627 0 12-5.373 12-12S22.627 3 16 3zm0 22c-1.98 0-3.91-.52-5.6-1.507l-.4-.23-4.52 1.187 1.207-4.406-.26-.42A9.93 9.93 0 016 15c0-5.514 4.486-10 10-10s10 4.486 10 10-4.486 10-10 10zm5.07-7.43c-.276-.138-1.63-.805-1.883-.897-.253-.092-.437-.138-.62.138-.184.276-.713.897-.874 1.083-.161.184-.322.207-.598.069-.276-.138-1.165-.429-2.22-1.366-.82-.731-1.375-1.634-1.537-1.91-.161-.276-.017-.425.121-.563.124-.123.276-.322.414-.483.138-.161.184-.276.276-.46.092-.184.046-.345-.023-.483-.069-.138-.62-1.497-.85-2.05-.224-.54-.452-.466-.62-.475l-.53-.009c-.184 0-.483.069-.737.345-.253.276-.966.945-.966 2.304s.99 2.677 1.128 2.864c.138.184 1.948 2.98 4.724 4.057.661.285 1.176.455 1.578.583.663.211 1.267.181 1.744.11.532-.08 1.63-.666 1.862-1.308.23-.643.23-1.194.161-1.308-.069-.115-.253-.184-.529-.322z"/>
        </svg>
        <span>Enquire Now</span>
    </a>
    <style>
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }
        .animate-bounce {
            animation: bounce 1.2s infinite;
        }
    </style>
@endif
