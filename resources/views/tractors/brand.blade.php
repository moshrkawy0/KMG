@extends('layouts.app')
@section('title', $brand->name . ' — Sobek')

@section('content')

{{-- Hero Section --}}
<section class="relative bg-[#1A1A2E] overflow-hidden">

    {{-- Background Pattern --}}
    <div class="absolute inset-0 opacity-[0.04]"
         style="background-image: repeating-linear-gradient(45deg, #C9A96E 0, #C9A96E 1px, transparent 0, transparent 50%); background-size: 20px 20px;">
    </div>

    {{-- Gold Bottom Line --}}
    <div class="absolute bottom-0 inset-x-0 h-[2px]"
         style="background: linear-gradient(90deg, transparent, #C9A96E 30%, #f5dfa8 50%, #C9A96E 70%, transparent);"></div>

    <div class="relative max-w-7xl mx-auto px-6 md:px-12 py-16">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-xs uppercase tracking-widest text-gray-500 mb-8">
            <a href="{{ route('home') }}" class="hover:text-[#C9A96E] transition-colors duration-200">Home</a>
            <span class="text-gray-700">/</span>
            <a href="{{ route('tractors.index') }}" class="hover:text-[#C9A96E] transition-colors duration-200">Tractors</a>
            <span class="text-gray-700">/</span>
            <span class="text-[#C9A96E]">{{ $brand->name }}</span>
        </nav>

        {{-- Brand Header --}}
        <div class="flex flex-col md:flex-row items-start md:items-center gap-6">

            {{-- Logo --}}
            @if($brand->logo)
            <div class="w-24 h-24 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center p-4 flex-shrink-0">
                <img src="{{ Storage::url($brand->logo) }}"
                     alt="{{ $brand->name }}"
                     class="max-h-full max-w-full object-contain">
            </div>
            @endif

            <div>
                <div class="flex items-center gap-3 mb-2">
                    <span class="text-xs font-black uppercase tracking-[0.3em] text-[#C9A96E]">Brand</span>
                    <span class="w-8 h-px bg-[#C9A96E]/40"></span>
                </div>
                <h1 class="text-4xl md:text-5xl font-black text-white tracking-tight mb-3">
                    {{ $brand->name }}
                </h1>
                @if($brand->description)
                <p class="text-gray-400 text-base max-w-xl leading-relaxed">
                    {{ $brand->description }}
                </p>
                @endif
            </div>

            {{-- Count Badge --}}
            <div class="md:ml-auto flex-shrink-0">
                <div class="text-center px-6 py-4 rounded-2xl bg-white/5 border border-white/10">
                    <p class="text-3xl font-black text-[#C9A96E]">{{ $types->count() }}</p>
                    <p class="text-xs uppercase tracking-widest text-gray-500 mt-1">Types</p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- Types Grid --}}
<section class="max-w-7xl mx-auto px-6 md:px-12 py-16">

    <div class="flex items-center gap-3 mb-10">
        <span class="w-8 h-px bg-[#C9A96E]"></span>
        <h2 class="text-xs font-black uppercase tracking-[0.3em] text-[#C9A96E]">Available Types</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($types as $type)
        <a href="{{ route('tractors.type', [$brand->slug, $type->slug]) }}"
           class="group relative flex items-center gap-5 p-6 bg-white border-2 border-gray-100 rounded-2xl hover:border-[#C9A96E]/40 hover:shadow-xl transition-all duration-300 overflow-hidden">

            {{-- Hover BG --}}
            <div class="absolute inset-0 bg-gradient-to-r from-[#C9A96E]/0 to-[#C9A96E]/0 group-hover:from-[#C9A96E]/5 group-hover:to-transparent transition-all duration-500"></div>

            {{-- Icon --}}
            <div class="relative w-16 h-16 rounded-xl bg-[#1A1A2E]/5 group-hover:bg-[#C9A96E]/10 border border-[#1A1A2E]/10 group-hover:border-[#C9A96E]/30 flex items-center justify-center flex-shrink-0 transition-all duration-300">
                <svg class="w-7 h-7 text-[#1A1A2E]/40 group-hover:text-[#C9A96E] transition-colors duration-300"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>

            {{-- Info --}}
            <div class="relative flex-1 min-w-0">
                <h3 class="font-black text-[#1A1A2E] text-lg group-hover:text-[#1A1A2E] transition-colors mb-1">
                    {{ $type->name }}
                </h3>
                @if($type->description)
                <p class="text-sm text-gray-400 leading-relaxed line-clamp-2">
                    {{ $type->description }}
                </p>
                @endif
            </div>

            {{-- Arrow --}}
            <div class="relative flex-shrink-0 w-9 h-9 rounded-lg bg-gray-100 group-hover:bg-[#C9A96E] flex items-center justify-center transition-all duration-300">
                <svg class="w-4 h-4 text-gray-400 group-hover:text-white transition-colors duration-300 group-hover:translate-x-0.5 transform"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                </svg>
            </div>

        </a>
        @empty
        <div class="col-span-2">
            <div class="flex flex-col items-center justify-center py-20 text-center">
                <div class="w-20 h-20 rounded-2xl bg-gray-100 flex items-center justify-center mb-5">
                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="font-black text-gray-300 text-xl mb-2">No Types Available</h3>
                <p class="text-sm text-gray-400">Check back later for available tractor types.</p>
            </div>
        </div>
        @endforelse
    </div>

</section>

@endsection
