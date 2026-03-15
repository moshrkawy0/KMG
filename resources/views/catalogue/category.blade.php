@extends('layouts.app')

@php
    use Illuminate\Support\Str;
    $locale = app()->getLocale(); // current locale [web:130]
@endphp

@section('title',
    $locale === 'ar'
        ? (($category->name_ar ?? $category->name) . ' — سوبيك')
        : (($category->name_en ?? $category->name) . ' — Sobek')
)

@section('content')

{{-- PAGE HERO --}}
<section class="relative overflow-hidden" style="background: #f8f6f1;">

    {{-- Background Watermark --}}
    <div class="absolute inset-0 flex items-center justify-end overflow-hidden pointer-events-none select-none">
        <span class="text-[18vw] font-black leading-none tracking-tighter pr-8"
              style="color: rgba(27,107,107,0.04);">
            {{ strtoupper($locale === 'ar' ? ($category->name_ar ?? $category->name) : ($category->name_en ?? $category->name)) }}
        </span>
    </div>

    <div class="absolute top-0 inset-x-0 h-px pointer-events-none"
         style="background: linear-gradient(90deg, transparent, rgba(201,169,110,0.4) 50%, transparent);"></div>

    <div class="absolute bottom-0 inset-x-0 h-px pointer-events-none"
         style="background: linear-gradient(90deg, transparent, rgba(27,107,107,0.2) 50%, transparent);"></div>

    <div class="absolute left-0 top-[15%] bottom-[15%] w-[3px] pointer-events-none"
         style="background: linear-gradient(to bottom, transparent, #1B6B6B 40%, #1B6B6B 60%, transparent);"></div>

    <div class="relative max-w-7xl mx-auto px-6 md:px-12 py-10">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2.5 mb-6"
             data-aos="fade-right" data-aos-duration="500">
            <a href="{{ route('catalogue.index') }}"
               class="text-[11px] font-black uppercase tracking-[0.3em]
                      text-gray-400 hover:text-[#1B6B6B] transition-colors duration-300">
                {{ $locale === 'ar' ? 'الكتالوج' : 'Catalogue' }}
            </a>
            <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-[11px] font-black uppercase tracking-[0.3em]" style="color: #1B6B6B;">
                {{ $locale === 'ar' ? ($category->name_ar ?? $category->name) : ($category->name_en ?? $category->name) }}
            </span>
        </nav>

        {{-- Title Block --}}
        <div data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
            <span class="text-[11px] font-black tracking-[0.45em] uppercase block mb-2"
                  style="color: #1B6B6B; opacity: 0.7;">
                {{ $locale === 'ar' ? '— تصفح حسب الماركة' : '— Browse by Brand' }}
            </span>
            <h1 class="font-black tracking-tight leading-[0.92]"
                style="font-size: clamp(2.5rem, 5vw, 5rem); color: #0d1a1a;">
                {{ $locale === 'ar' ? ($category->name_ar ?? $category->name) : ($category->name_en ?? $category->name) }}
            </h1>
            @if($category->description)
                <p class="mt-3 text-gray-500 text-sm leading-relaxed max-w-md">
                    {{-- لو عندك description_ar/description_en استخدمهم هنا --}}
                    {{ $category->description }}
                </p>
            @endif
        </div>

    </div>
</section>

{{-- BRANDS GRID --}}
<section class="relative pt-4 pb-20" style="background: #f8f6f1;">

    <div class="relative max-w-7xl mx-auto px-6 md:px-12">

        {{-- Count Row --}}
        @if($brands->isNotEmpty())
            <div class="flex items-center gap-4 mb-10"
                 data-aos="fade-up" data-aos-duration="500">
                <p class="text-[11px] font-black uppercase tracking-[0.35em] text-gray-400 flex-shrink-0">
                    @if($locale === 'ar')
                        {{ $brands->count() }} ماركة
                    @else
                        {{ $brands->count() }} {{ Str::plural('Brand', $brands->count()) }} Found {{-- Str::plural example [web:127][web:132] --}}
                    @endif
                </p>
                <div class="flex-1 h-px"
                     style="background: linear-gradient(to right, rgba(27,107,107,0.2), transparent);"></div>
            </div>
        @endif

        {{-- Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($brands as $i => $brand)
                <a href="{{ route('catalogue.brand', [$category->slug, $brand->slug]) }}"
                   class="group relative overflow-hidden rounded-2xl
                          border border-gray-100 hover:border-[#1B6B6B]/40
                          transition-all duration-500 ease-out hover:-translate-y-2
                          shadow-[0_2px_16px_rgba(0,0,0,0.08)]
                          hover:shadow-[0_24px_60px_rgba(27,107,107,0.18)]"
                   style="height: 360px;"
                   data-aos="fade-up"
                   data-aos-delay="{{ ($i % 3) * 80 }}"
                   data-aos-duration="600">

                    {{-- Image --}}
                    @if($brand->logo)
                        <img src="{{ Storage::url($brand->logo) }}"
                             alt="{{ $brand->name }}"
                             loading="lazy"
                             decoding="async"
                             class="absolute inset-0 w-full h-full object-cover
                                    group-hover:scale-110
                                    transition-transform duration-700 ease-out">
                    @else
                        <div class="absolute inset-0 flex items-center justify-center"
                             style="background: linear-gradient(135deg, #e8f5f5, #d0eded);">
                            <span class="text-6xl font-black"
                                  style="color: rgba(27,107,107,0.2);">
                                {{ strtoupper(substr($brand->name, 0, 1)) }}
                            </span>
                        </div>
                    @endif

                    <div class="absolute inset-0 transition-all duration-500"
                         style="background: linear-gradient(
                                    to top,
                                    rgba(10,30,30,0.88) 0%,
                                    rgba(10,30,30,0.35) 50%,
                                    rgba(10,30,30,0.05) 100%
                                );"></div>

                    <div class="absolute inset-0 opacity-0 group-hover:opacity-100
                                transition-opacity duration-500 pointer-events-none"
                         style="background: linear-gradient(
                                    to top,
                                    rgba(27,107,107,0.55) 0%,
                                    transparent 60%
                                );"></div>

                    {{-- Corner Accents --}}
                    <div class="absolute top-3.5 left-3.5 pointer-events-none">
                        <div class="absolute top-0 left-0 w-5 h-[2px] opacity-0 group-hover:opacity-100
                                    transition-opacity duration-300" style="background:#C9A96E;"></div>
                        <div class="absolute top-0 left-0 w-[2px] h-5 opacity-0 group-hover:opacity-100
                                    transition-opacity duration-300" style="background:#C9A96E;"></div>
                    </div>
                    <div class="absolute bottom-3.5 right-3.5 pointer-events-none">
                        <div class="absolute bottom-0 right-0 w-5 h-[2px] opacity-0 group-hover:opacity-100
                                    transition-opacity duration-300" style="background:#C9A96E;"></div>
                        <div class="absolute bottom-0 right-0 w-[2px] h-5 opacity-0 group-hover:opacity-100
                                    transition-opacity duration-300" style="background:#C9A96E;"></div>
                    </div>

                    {{-- Text --}}
                    <div class="absolute inset-x-0 bottom-0 px-5 pb-5 pt-4
                                flex items-end justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <p class="text-[10px] font-black uppercase tracking-[0.4em]
                                      text-white/50 group-hover:text-[#C9A96E]/80
                                      transition-colors duration-300 mb-1">
                                {{ $locale === 'ar' ? 'ماركة' : 'Brand' }}
                            </p>
                            <h2 class="font-black text-white text-base leading-snug truncate
                                       group-hover:text-[#C9A96E] transition-colors duration-300">
                                {{ $brand->name }}
                            </h2>
                            @if($brand->description)
                                <p class="mt-1 text-[11px] text-white/50 leading-relaxed
                                          line-clamp-1 group-hover:text-white/70 transition-colors">
                                    {{ $brand->description }}
                                </p>
                            @endif
                        </div>

                        <span class="flex-shrink-0 inline-flex items-center gap-1
                                     text-[11px] font-black uppercase tracking-[0.2em]
                                     text-white/40 group-hover:text-[#C9A96E]
                                     group-hover:translate-x-0.5 group-hover:-translate-y-0.5
                                     transition-all duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M7 17L17 7M17 7H7M17 7v10"/>
                            </svg>
                        </span>
                    </div>

                    <div class="absolute bottom-0 inset-x-0 h-[2px] opacity-0
                                group-hover:opacity-100 transition-opacity duration-500"
                         style="background: linear-gradient(90deg, transparent, #C9A96E 50%, transparent);"></div>

                </a>
            @empty
                {{-- Empty State --}}
                <div class="col-span-full py-32 flex flex-col items-center justify-center gap-6">
                    <div class="w-20 h-20 flex items-center justify-center rounded-2xl
                                border border-gray-200 bg-gray-50">
                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6
                                     a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5
                                     a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <div class="text-center">
                        <p class="text-gray-400 font-black uppercase tracking-[0.3em] text-xs mb-1">
                            {{ $locale === 'ar' ? 'لا توجد ماركات' : 'No Brands Found' }}
                        </p>
                        <p class="text-gray-300 text-xs">
                            {{ $locale === 'ar'
                                ? 'الرجاء المحاولة لاحقاً أو استكشاف فئات أخرى.'
                                : 'Check back soon or explore other categories.' }}
                        </p>
                    </div>
                    <a href="{{ route('catalogue.index') }}"
                       class="inline-flex items-center gap-2.5 font-black text-[11px] uppercase
                              tracking-widest px-6 py-3 text-white hover:opacity-80 transition-opacity"
                       style="background: #1B6B6B;
                              clip-path: polygon(0 0, calc(100% - 8px) 0, 100% 8px,
                                                100% 100%, 8px 100%, 0 calc(100% - 8px));">
                        {{ $locale === 'ar' ? '← العودة للكتالوج' : '← Back to Catalogue' }}
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection
