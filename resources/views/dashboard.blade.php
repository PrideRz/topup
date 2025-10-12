@extends('layouts.app')

@section('content')
@include('layouts.nav')
{{-- Navbar --}}

<div class="container mx-auto px-4 py-8">
    {{-- Banner Section --}}
    @if($banners->isNotEmpty())
    <div class="mb-12 relative w-full max-w-7xl mx-auto" x-data="{ activeSlide: 0, slides: {{ $banners->count() }} }" x-init="setInterval(() => { activeSlide = (activeSlide + 1) % slides }, 5000)">
        <div class="overflow-hidden rounded-xl shadow-lg">
            <div class="flex transition-transform duration-500 ease-in-out" :style="{ transform: `translateX(-${activeSlide * 100}%)` }">
                @foreach($banners as $banner)
                    <div class="w-full flex-shrink-0 aspect-[3/1]">
                        <a href="{{ $banner->link ?? '#' }}" target="_blank" rel="noopener noreferrer">
                            <img src="{{ asset($banner->image) }}" alt="Banner" class="w-full h-full object-cover">
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        <button @click="activeSlide = (activeSlide - 1 + slides) % slides" 
                class="absolute top-1/2 left-4 -translate-y-1/2 bg-black bg-opacity-50 text-white p-2 rounded-full hover:bg-opacity-75 transition-opacity z-10">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
        </button>

        <button @click="activeSlide = (activeSlide + 1) % slides" 
                class="absolute top-1/2 right-4 -translate-y-1/2 bg-black bg-opacity-50 text-white p-2 rounded-full hover:bg-opacity-75 transition-opacity z-10">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
        </button>

        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex space-x-2">
            @foreach($banners as $key => $banner)
                <button @click="activeSlide = {{ $key }}" 
                        :class="{ 'bg-white': activeSlide === {{ $key }}, 'bg-gray-400': activeSlide !== {{ $key }} }" 
                        class="w-3 h-3 rounded-full hover:bg-white transition-colors"></button>
            @endforeach
        </div>
    </div>


    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let bannerData = document.querySelector('[x-data]');
            if (bannerData) {
                let alpineData = bannerData.__x.getUnobservedData();
                setInterval(() => {
                    alpineData.activeSlide = (alpineData.activeSlide + 1) % alpineData.slides;
                }, 5000); // Change slide every 5 seconds
            }
        });
    </script>
    @endpush
    @endif

    {{-- Games Section --}}
    <div class="mb-12">
        <h2 class="text-2xl font-bold text-white mb-6">Pilihan Game</h2>
        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 lg:grid-cols-6 xl:grid-cols-8 gap-4">
            @foreach($games as $game)
            <a href="{{ route('topup.index', ['game' => $game->id]) }}" class="bg-gray-800 rounded-xl shadow-lg group overflow-hidden transition-all duration-300 hover:shadow-blue-500/50 hover:scale-105">
                <div class="aspect-w-3 aspect-h-4">
                    <img src="{{ $game->image }}" alt="{{ $game->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                </div>
                <div class="p-3">
                    <h3 class="text-sm font-semibold text-white truncate">{{ $game->name }}</h3>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>

{{-- Footer --}}


@endsection