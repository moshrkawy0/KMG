@extends('layouts.app')

@php $locale = app()->getLocale(); @endphp

@section('title', $locale === 'ar' ? 'منتجاتنا — MKG' : 'Our Products — MKG')

@section('content')

{{-- ============================================================
     HERO — مضغوط
============================================================ --}}
<section
    class="relative overflow-hidden bg-gradient-to-br from-slate-50 via-white to-primary-50/40"
    style="display:flex; align-items:center;">

    <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -right-40 -top-40 h-[400px] w-[400px] rounded-full bg-primary-100/50 blur-3xl"></div>
        <div class="absolute -bottom-10 -left-10 h-52 w-52 rounded-full bg-primary-200/25 blur-3xl"></div>
        <div class="absolute inset-0 opacity-[0.03]"
             style="background-image:
                    linear-gradient(#000 1px, transparent 1px),
                    linear-gradient(90deg, #000 1px, transparent 1px);
                    background-size: 40px 40px;"></div>
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-primary-300/40 to-transparent"></div>
        <div class="absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-primary-200/30 to-transparent"></div>
    </div>

    <div class="relative mx-auto w-full max-w-6xl px-4 py-10 lg:py-12 text-center">

        <div class="mb-4 inline-flex items-center gap-2.5 rounded-full border border-primary-200
                     bg-white px-5 py-2 shadow-sm">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary-400 opacity-60"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-primary-500"></span>
            </span>
            <span class="text-[11px] font-bold uppercase tracking-[0.25em] text-primary-700">
                {{ $locale === 'ar' ? 'كتالوج المنتجات' : 'Products Catalog' }}
            </span>
        </div>

        <h1 class="text-3xl font-extrabold leading-[1.1] tracking-tight text-slate-900 sm:text-4xl lg:text-5xl mb-4">
            {{ $locale === 'ar' ? 'منتجاتنا' : 'Our Products' }}
        </h1>

        <div class="mx-auto mb-4 flex items-center justify-center gap-3">
            <div class="h-1 w-16 rounded-full bg-primary-500"></div>
            <div class="h-1 w-8  rounded-full bg-primary-300"></div>
            <div class="h-1 w-3  rounded-full bg-primary-200"></div>
        </div>

        <p class="text-slate-500 max-w-xl mx-auto text-sm leading-relaxed">
            {{ $locale === 'ar'
                ? 'مجموعة متكاملة من الجرارات الزراعية والصناعية وقطع الغيار عالية الجودة'
                : 'Complete range of agricultural & industrial tractors and high-quality spare parts' }}
        </p>
    </div>
</section>


{{-- ============================================================
     PRODUCTS GRID
============================================================ --}}
<section class="relative bg-white pt-8 pb-16">
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-primary-200/40 to-transparent"></div>

    <div class="max-w-6xl mx-auto px-4">

        {{-- Empty State --}}
        @if($products->isEmpty())
            <div class="flex flex-col items-center justify-center py-28 text-center">
                <div class="mb-6 inline-flex h-20 w-20 items-center justify-center rounded-3xl bg-primary-50 border border-primary-100">
                    <svg class="h-10 w-10 text-primary-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-black text-slate-900 mb-2">
                    {{ $locale === 'ar' ? 'لا توجد منتجات' : 'No products found' }}
                </h3>
                <p class="text-sm text-slate-400 mb-6">
                    {{ $locale === 'ar' ? 'جرّب تغيير معايير البحث' : 'Try adjusting your search or filters' }}
                </p>
                <a href="{{ request()->url() }}"
                   class="rounded-2xl bg-slate-900 px-6 py-3 text-sm font-bold text-white
                          transition hover:bg-slate-700">
                    {{ $locale === 'ar' ? 'مسح الفلاتر' : 'Clear Filters' }}
                </a>
            </div>

        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                @foreach($products as $product)
                    @php
                        $productName   = $locale === 'ar'
                            ? ($product->name_ar ?? $product->name_en)
                            : ($product->name_en ?? $product->name_ar);
                        $variantsCount = $product->activeItems->count();
                    @endphp

                    <div class="group relative bg-white rounded-3xl overflow-hidden
                                 border border-slate-100 shadow-sm
                                 hover:border-primary-200 hover:shadow-xl hover:-translate-y-2
                                 transition-all duration-300"
                         style="{{ $locale === 'ar' ? 'direction: rtl;' : '' }}">

                        {{-- Hover top bar --}}
                        <div class="absolute inset-x-0 top-0 h-[3px] scale-x-0 group-hover:scale-x-100
                                     bg-gradient-to-r from-primary-400 to-primary-200
                                     transition-transform duration-300 rounded-t-3xl
                                     {{ $locale === 'ar' ? 'origin-right' : 'origin-left' }}"></div>

                        {{-- Featured Badge --}}
                        @if($product->is_featured ?? false)
                            <div class="absolute top-3 {{ $locale === 'ar' ? 'left-3' : 'right-3' }} z-10">
                                <span class="rounded-full bg-primary-500 px-2.5 py-1 text-[10px] font-black
                                              uppercase tracking-widest text-white shadow">
                                    {{ $locale === 'ar' ? 'مميز' : 'Featured' }}
                                </span>
                            </div>
                        @endif

                        {{-- Image --}}
                        <a href="{{ route('products.show', $product->slug) }}"
                           class="block relative aspect-video overflow-hidden bg-slate-50">
                            @if($product->main_image)
                                <img src="{{ asset('storage/' . $product->main_image) }}"
                                     alt="{{ $productName }}"
                                     loading="lazy"
                                     class="w-full h-full object-contain transition-transform duration-700
                                            group-hover:scale-110">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center
                                             bg-gradient-to-br from-primary-50 to-slate-50">
                                    <span class="text-4xl text-primary-200 mb-2">✦</span>
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-slate-300">MKG</span>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-slate-900/0 group-hover:bg-slate-900/8
                                         transition-all duration-300 pointer-events-none"></div>
                        </a>

                        {{-- Info --}}
                        <div class="p-6">

                            @if(isset($product->category) && $product->category)
                                <p class="text-[10px] font-bold uppercase tracking-widest text-primary-500 mb-1">
                                    {{ $locale === 'ar'
                                        ? ($product->category->name_ar ?? $product->category->name_en)
                                        : ($product->category->name_en ?? $product->category->name_ar) }}
                                </p>
                            @endif

                            <h3 class="font-black text-slate-900 text-lg leading-snug mb-4 line-clamp-2">
                                <a href="{{ route('products.show', $product->slug) }}"
                                   class="hover:text-primary-600 transition-colors duration-200">
                                    {{ $productName }}
                                </a>
                            </h3>

                            <div class="flex items-center justify-between pt-3 border-t border-slate-100
                                         {{ $locale === 'ar' ? 'flex-row-reverse' : '' }}">

                                <span class="inline-flex items-center gap-1.5 text-[11px] text-slate-400 font-semibold">
                                    <svg class="h-3.5 w-3.5 text-primary-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                                    </svg>
                                    {{ $variantsCount }}
                                    {{ $locale === 'ar' ? ($variantsCount == 1 ? 'نوع' : 'أنواع') : ($variantsCount == 1 ? 'variant' : 'variants') }}
                                </span>

                                <a href="{{ route('products.show', $product->slug) }}"
                                   class="group/btn inline-flex items-center gap-1.5 rounded-xl
                                          bg-slate-900 px-4 py-2 text-[11px] font-black
                                          uppercase tracking-widest text-white
                                          transition-all duration-200 hover:bg-primary-500">
                                    {{ $locale === 'ar' ? 'عرض' : 'View' }}
                                    <svg class="h-3 w-3 group-hover/btn:translate-x-0.5 transition-transform"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="{{ $locale === 'ar' ? 'M10 19l-7-7m0 0l7-7m-7 7h18' : 'M14 5l7 7m0 0l-7 7m7-7H3' }}"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($products->hasPages())
                <div class="mt-14 flex justify-center"
                     style="{{ $locale === 'ar' ? 'direction: rtl;' : '' }}">
                    <div class="inline-flex items-center gap-1 rounded-2xl border border-slate-100 bg-white p-1.5 shadow-sm">

                        @if($products->onFirstPage())
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-slate-300 cursor-not-allowed">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $locale === 'ar' ? 'M9 5l7 7-7 7' : 'M15 19l-7-7 7-7' }}"/>
                                </svg>
                            </span>
                        @else
                            <a href="{{ $products->previousPageUrl() }}"
                               class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-slate-500
                                       hover:bg-slate-900 hover:text-white transition-all duration-200">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $locale === 'ar' ? 'M9 5l7 7-7 7' : 'M15 19l-7-7 7-7' }}"/>
                                </svg>
                            </a>
                        @endif

                        @foreach($products->getUrlRange(max(1, $products->currentPage()-2), min($products->lastPage(), $products->currentPage()+2)) as $page => $url)
                            @if($page == $products->currentPage())
                                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl
                                              bg-slate-900 text-sm font-black text-white">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                   class="inline-flex h-9 w-9 items-center justify-center rounded-xl
                                           text-sm font-semibold text-slate-500
                                           hover:bg-slate-100 transition-all duration-200">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        @if($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}"
                               class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-slate-500
                                       hover:bg-slate-900 hover:text-white transition-all duration-200">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $locale === 'ar' ? 'M15 19l-7-7 7-7' : 'M9 5l7 7-7 7' }}"/>
                                </svg>
                            </a>
                        @else
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl text-slate-300 cursor-not-allowed">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $locale === 'ar' ? 'M15 19l-7-7 7-7' : 'M9 5l7 7-7 7' }}"/>
                                </svg>
                            </span>
                        @endif
                    </div>
                </div>
            @endif

        @endif
    </div>
</section>

@endsection
