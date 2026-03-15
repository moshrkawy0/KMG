@extends('layouts.app')
@section('title', 'Tractors — Sobek')

@section('content')
<div class="bg-[#f5f5f7]">

    {{-- HERO --}}
    <section class="relative overflow-hidden border-b border-gray-200 bg-white">

        {{-- خلفيات ديكورية خفيفة --}}
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-emerald-50 blur-3xl opacity-60"></div>
            <div class="absolute -bottom-32 -left-10 w-80 h-80 rounded-full bg-yellow-50 blur-3xl opacity-70"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-6 md:px-10 lg:px-12 py-12 lg:py-16">

            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 text-[11px] uppercase tracking-[0.22em] text-gray-400 mb-6">
                <a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">Home</a>
                <span>/</span>
                <span class="text-gray-800">Tractors</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8">

                <div>
                    <div class="inline-flex items-center gap-2 mb-3">
                        <span class="h-px w-8 bg-emerald-500/60"></span>
                        <span class="text-[11px] font-black uppercase tracking-[0.28em] text-emerald-600">
                            Product catalogue
                        </span>
                    </div>

                    <h1 class="text-3xl md:text-4xl lg:text-[2.5rem] font-black text-gray-900 tracking-tight mb-3">
                        Tractor brands we work with
                    </h1>

                    <p class="text-[13px] md:text-sm text-gray-600 max-w-xl leading-relaxed">
                        Discover our curated selection of agricultural and industrial tractors from trusted global manufacturers.
                        Browse by brand and type to find the right machine for your work.
                    </p>
                </div>

                {{-- Stats --}}
                <div class="flex items-stretch gap-4 flex-shrink-0">
                    <div class="flex flex-col justify-between px-5 py-4 rounded-2xl bg-gray-50 border border-gray-200 min-w-[120px]">
                        <p class="text-[11px] uppercase tracking-[0.22em] text-gray-500 mb-1">Brands</p>
                        <p class="text-3xl font-black text-gray-900 leading-none">{{ $brands->count() }}</p>
                    </div>
                    <div class="flex flex-col justify-between px-5 py-4 rounded-2xl bg-gray-50 border border-gray-200 min-w-[120px]">
                        <p class="text-[11px] uppercase tracking-[0.22em] text-gray-500 mb-1">Types</p>
                        <p class="text-3xl font-black text-gray-900 leading-none">
                            {{ $brands->sum(fn($b) => $b->types->count()) }}
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- BRANDS AS CARDS --}}
    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-6 md:px-10 lg:px-12">

            @if($brands->isEmpty())
                {{-- Empty state --}}
                <div class="flex flex-col items-center justify-center py-24 text-center">
                    <div class="w-20 h-20 rounded-2xl bg-white border border-gray-200 flex items-center justify-center mb-5 shadow-sm">
                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="font-black text-gray-800 text-2xl mb-2">No brands available</h3>
                    <p class="text-[13px] text-gray-500 max-w-sm">
                        We are currently updating our tractor catalogue. Please check back again soon.
                    </p>
                </div>
            @else

            {{-- Grid of brand cards --}}
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 lg:gap-7">
                @foreach($brands as $brand)
                <div class="group relative rounded-3xl bg-white border border-gray-200
                            shadow-[0_18px_55px_rgba(15,23,42,0.06)]
                            hover:shadow-[0_22px_70px_rgba(15,23,42,0.12)]
                            hover:border-emerald-500/60 transition-all duration-300 overflow-hidden">

                    {{-- subtle top border accent --}}
                    <div class="absolute top-0 inset-x-0 h-0.5 bg-gradient-to-r from-emerald-400 via-emerald-500 to-yellow-400 opacity-0 group-hover:opacity-100 transition-opacity"></div>

                    <div class="p-5 md:p-6 flex flex-col h-full">

                        {{-- Header row --}}
                        <div class="flex items-start gap-4 mb-4">
                            {{-- Logo / initials --}}
                            <div class="w-14 h-14 rounded-2xl bg-gray-50 border border-gray-200 flex items-center justify-center flex-shrink-0">
                                @if($brand->logo)
                                    <img src="{{ Storage::url($brand->logo) }}"
                                         alt="{{ $brand->name }}"
                                         class="max-h-[75%] max-w-[75%] object-contain">
                                @else
                                    <span class="text-lg font-black text-gray-500">
                                        {{ strtoupper(substr($brand->name,0,1)) }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <h2 class="text-[15px] md:text-[16px] font-black text-gray-900 truncate">
                                        {{ $brand->name }}
                                    </h2>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold
                                                 bg-emerald-50 text-emerald-700 border border-emerald-100 whitespace-nowrap">
                                        {{ $brand->types->count() }} {{ Str::plural('type', $brand->types->count()) }}
                                    </span>
                                </div>

                                @if($brand->description)
                                <p class="text-[12px] text-gray-500 line-clamp-2">
                                    {{ $brand->description }}
                                </p>
                                @endif
                            </div>
                        </div>

                        {{-- Types preview as little pills --}}
                        @php
                            $previewTypes = $brand->types->take(3);
                            $remaining = max($brand->types->count() - $previewTypes->count(), 0);
                        @endphp

                        <div class="mb-4">
                            @if($previewTypes->isNotEmpty())
                            <p class="text-[11px] uppercase tracking-[0.2em] text-gray-400 mb-1">
                                Popular types
                            </p>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($previewTypes as $type)
                                    <a href="{{ route('tractors.type', [$brand->slug, $type->slug]) }}"
                                       class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px]
                                              bg-gray-50 text-gray-700 border border-gray-200
                                              hover:border-emerald-400 hover:text-emerald-700 hover:bg-emerald-50
                                              transition-colors">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 mr-1"></span>
                                        {{ $type->name }}
                                    </a>
                                @endforeach
                                @if($remaining > 0)
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-[11px]
                                                 bg-gray-50 text-gray-500 border border-dashed border-gray-200">
                                        +{{ $remaining }} more
                                    </span>
                                @endif
                            </div>
                            @else
                            <p class="text-[12px] text-gray-400">
                                No types added for this brand yet.
                            </p>
                            @endif
                        </div>

                        {{-- Footer actions --}}
                        <div class="mt-auto pt-3 flex items-center justify-between border-t border-gray-100">
                            <a href="{{ route('tractors.brand', $brand->slug) }}"
                               class="inline-flex items-center gap-1.5 text-[11px] font-black uppercase tracking-[0.22em]
                                      text-gray-700 group-hover:text-emerald-600 transition-colors">
                                View brand
                                <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>

                            <span class="text-[11px] text-gray-400">
                                Updated catalogue
                            </span>
                        </div>

                    </div>
                </div>
                @endforeach
            </div>

            @endif
        </div>
    </section>
</div>
@endsection
