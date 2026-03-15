@extends('layouts.app')
@section('title', 'Product Catalog — Sobek')

@section('content')
<div class="bg-[#f5f5f7]">

    {{-- HERO --}}
    <section class="relative overflow-hidden border-b border-gray-200 bg-white">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-emerald-50 blur-3xl opacity-60"></div>
            <div class="absolute -bottom-32 -left-10 w-80 h-80 rounded-full bg-yellow-50 blur-3xl opacity-70"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-6 md:px-10 lg:px-12 py-12 lg:py-16">

            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 text-[11px] uppercase tracking-[0.22em] text-gray-400 mb-6">
                <a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">Home</a>
                <span>/</span>
                <span class="text-gray-800">Product catalog</span>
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
                        Product catalog
                    </h1>

                    <p class="text-[13px] md:text-sm text-gray-600 max-w-xl leading-relaxed">
                        Explore all tractors available across our partner brands.
                        Browse models directly and see which brands and types each machine belongs to.
                    </p>
                </div>

                {{-- Stats --}}
                <div class="flex items-stretch gap-4 flex-shrink-0">
                    <div class="flex flex-col justify-between px-5 py-4 rounded-2xl bg-gray-50 border border-gray-200 min-w-[120px]">
                        <p class="text-[11px] uppercase tracking-[0.22em] text-gray-500 mb-1">Models</p>
                        <p class="text-3xl font-black text-gray-900 leading-none">
                            {{ $tractors->count() }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CATALOG GRID --}}
    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-6 md:px-10 lg:px-12">

            @if($tractors->isEmpty())
                <div class="flex flex-col items-center justify-center py-24 text-center">
                    <div class="w-20 h-20 rounded-2xl bg-white border border-gray-200 flex items-center justify-center mb-5 shadow-sm">
                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                  d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="font-black text-gray-800 text-2xl mb-2">No tractors in catalog</h3>
                    <p class="text-[13px] text-gray-500 max-w-sm">
                        We are currently updating our product catalog. Please check back again soon.
                    </p>
                </div>
            @else

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 lg:gap-7">

                    @foreach($tractors as $tractor)
                        @php
                            $type  = $tractor->tractorType;
                            $brand = $type?->brand;
                        @endphp

                        {{-- هنا بنروح لصفحة الكتالوج-موديل اللي بتعرض كل البراندات للموديل --}}
                        <a href="{{ route('tractors.catalog.show', $tractor->slug) }}"
                           class="group relative rounded-3xl bg-white border border-gray-200
                                  shadow-[0_18px_55px_rgba(15,23,42,0.06)]
                                  hover:shadow-[0_22px_70px_rgba(15,23,42,0.12)]
                                  hover:border-emerald-500/60 transition-all duration-300
                                  overflow-hidden flex flex-col">

                            {{-- Image --}}
                            @if($tractor->images->isNotEmpty())
                                <div class="relative h-44 w-full overflow-hidden">
                                    <img src="{{ Storage::url($tractor->images->first()->image_path) }}"
                                         alt="{{ $tractor->name }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-black/10 to-transparent"></div>
                                    <div class="absolute bottom-3 left-4 text-[11px] font-black uppercase tracking-[0.22em] text-white/80">
                                        {{ $brand?->name }} · {{ $type?->name }}
                                    </div>
                                </div>
                            @endif

                            <div class="p-5 md:p-6 flex-1 flex flex-col">

                                <h2 class="text-[15px] md:text-[16px] font-black text-gray-900 mb-1">
                                    {{ $tractor->name }}
                                </h2>

                                <p class="text-[12px] text-gray-500 mb-2">
                                    @if($tractor->horsepower)
                                        {{ $tractor->horsepower }} HP
                                    @endif
                                    @if($tractor->year)
                                        · Model {{ $tractor->year }}
                                    @endif
                                </p>

                                @if($brand)
                                    <p class="text-[11px] text-gray-500 mb-3">
                                        Default brand:
                                        <span class="inline-flex items-center gap-1 mr-1">
                                            <span class="w-1 h-1 rounded-full bg-emerald-500"></span>
                                            <span>{{ $brand->name }}</span>
                                        </span>
                                    </p>
                                @endif

                                <div class="mt-auto pt-3 flex items-center justify-between border-t border-gray-100">
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-black uppercase tracking-[0.22em]
                                               text-gray-700 group-hover:text-emerald-600 transition-colors">
                                        View brands & details
                                        <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  stroke-width="2.2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </span>

                                    <span class="text-[11px] text-gray-400">
                                        {{ $brand?->name }}
                                    </span>
                                </div>

                            </div>
                        </a>
                    @endforeach

                </div>

            @endif

        </div>
    </section>

</div>
@endsection
