@extends('layouts.app')

@php
    use Illuminate\Support\Str;
    $locale = app()->getLocale();
@endphp

@section('title',
    $locale === 'ar'
        ? 'الكتالوج — سوبيك'
        : 'Our Catalogue — Sobek'
)

@section('content')

<section class="relative overflow-hidden py-12 md:py-16" style="background: #f8f6f1;">

    {{-- Watermark --}}
    <div class="absolute inset-0 flex items-center justify-end overflow-hidden pointer-events-none select-none">
        <span class="text-[26vw] md:text-[20vw] font-black leading-none tracking-tighter pr-2 md:pr-4"
              style="color: rgba(27,107,107,0.03);">
            {{ $locale === 'ar' ? 'الكتالوج' : 'CATALOGUE' }}
        </span>
    </div>

    {{-- Dot Pattern --}}
    <div class="absolute inset-0 pointer-events-none opacity-[0.025]"
         style="background-image: radial-gradient(circle, #1B6B6B 1px, transparent 1px);
                background-size: 32px 32px;"></div>

    {{-- Top Gold Line --}}
    <div class="absolute top-0 inset-x-0 h-px"
         style="background: linear-gradient(90deg, transparent, rgba(201,169,110,0.4) 50%, transparent);"></div>

    {{-- Left Bar --}}
    <div class="absolute left-0 top-[10%] bottom-[10%] w-[3px] pointer-events-none"
         style="background: linear-gradient(to bottom, transparent, #1B6B6B 40%, #1B6B6B 60%, transparent);"></div>

    {{-- Container --}}
    <div class="relative max-w-6xl xl:max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 md:mb-10 gap-4"
             data-aos="fade-up" data-aos-duration="500">
            <div>
                <nav class="flex items-center gap-2 mb-3 md:mb-4">
                    <a href="{{ route('home') }}"
                       class="text-[10px] sm:text-[11px] font-black uppercase tracking-[0.3em]
                              text-gray-400 hover:text-[#1B6B6B] transition-colors duration-300">
                        {{ $locale === 'ar' ? 'الرئيسية' : 'Home' }}
                    </a>
                    <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                    <span class="text-[10px] sm:text-[11px] font-black uppercase tracking-[0.3em]"
                          style="color: #1B6B6B;">
                        {{ $locale === 'ar' ? 'الكتالوج' : 'Catalogue' }}
                    </span>
                </nav>

                <span class="text-[10px] sm:text-[11px] font-black tracking-[0.4em] uppercase block mb-1.5 md:mb-2"
                      style="color: #1B6B6B; opacity: 0.7;">
                    {{ $locale === 'ar' ? '— ماذا تبحث عنه؟' : '— What Are You Looking For?' }}
                </span>

                <h1 class="font-black tracking-tight leading-[0.92]
                           text-[2rem] sm:text-[2.4rem] md:text-[2.8rem] lg:text-[3.1rem]"
                    style="color: #0d1a1a;">
                    {{ $locale === 'ar' ? 'الكتالوج الخاص بنا' : 'Our Catalogue' }}
                </h1>
            </div>

            @if($categories->isNotEmpty())
                <div class="flex items-center gap-3 flex-shrink-0">
                    <div class="h-px w-10 md:w-16 hidden md:block"
                         style="background: linear-gradient(to left, rgba(27,107,107,0.2), transparent);"></div>
                    <span class="text-[10px] sm:text-[11px] font-black uppercase tracking-[0.3em] text-gray-400">
                        @if($locale === 'ar')
                            {{ $categories->count() }}
                            {{ $categories->count() == 1 ? 'فئة' : 'فئات' }}
                        @else
                            {{ $categories->count() }}
                            {{ $categories->count() == 1 ? 'Category' : 'Categories' }}
                        @endif
                    </span>
                </div>
            @endif
        </div>

        {{-- Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5 lg:gap-6">
            @forelse($categories as $i => $category)
                <a href="{{ route('catalogue.category', $category->slug) }}"
                   class="group flex flex-col sm:flex-row overflow-hidden rounded-[1.5rem] bg-white
                          min-h-[200px] sm:min-h-[220px]
                          border border-gray-100 hover:border-[#1B6B6B]/25
                          transition-all duration-500 ease-out hover:-translate-y-1
                          shadow-[0_2px_18px_rgba(0,0,0,0.05)]
                          hover:shadow-[0_20px_45px_rgba(27,107,107,0.18)]"
                   data-aos="fade-up"
                   data-aos-delay="{{ ($i % 2) * 100 }}"
                   data-aos-duration="600">

                    {{-- Left: Image --}}
                    <div class="relative flex-shrink-0 w-full sm:w-[200px] lg:w-[240px]
                                sm:self-stretch overflow-hidden">
                        @if($category->image)
                            <img src="{{ Storage::url($category->image) }}"
                                 alt="{{ $category->name }}"
                                 loading="lazy"
                                 decoding="async"
                                 class="w-full h-full max-h-[180px] sm:max-h-none
                                        object-contain p-4 sm:p-6
                                        group-hover:scale-105
                                        transition-transform duration-700 ease-out"
                                 style="background: linear-gradient(145deg, #0a1f1f, #1B6B6B);">
                        @else
                            <div class="absolute inset-0"
                                 style="background: linear-gradient(145deg, #0a1f1f, #1B6B6B);"></div>

                            <div class="absolute inset-0 opacity-[0.07]"
                                 style="background-image:
                                            linear-gradient(rgba(201,169,110,1) 1px, transparent 1px),
                                            linear-gradient(90deg, rgba(201,169,110,1) 1px, transparent 1px);
                                        background-size: 24px 24px;"></div>

                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-12 h-12 sm:w-14 sm:h-14 flex items-center justify-center rounded-xl
                                            border border-white/15 group-hover:border-[#C9A96E]/40
                                            transition-all duration-300"
                                     style="background: rgba(255,255,255,0.07);">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white/60 group-hover:text-[#C9A96E]
                                                transition-colors duration-300"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25
                                                 a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6z
                                                 M3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18
                                                 a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25z
                                                 M13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25
                                                 A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6z
                                                 M13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18
                                                 A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
                                    </svg>
                                </div>
                            </div>
                        @endif

                        {{-- Number --}}
                        <div class="absolute bottom-1.5 left-3 sm:bottom-2 sm:left-3
                                    select-none pointer-events-none">
                            <span class="text-[2.8rem] sm:text-[3.2rem] font-black leading-none"
                                  style="color: rgba(255,255,255,0.07);">
                                {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>

                        <div class="hidden sm:block absolute top-0 left-0 w-[3px] h-full opacity-0
                                    group-hover:opacity-100 transition-opacity duration-500"
                             style="background: linear-gradient(to bottom,
                                        transparent, #C9A96E 50%, transparent);"></div>
                    </div>

                    {{-- Right: Content --}}
                    <div class="relative flex-1 flex flex-col justify-between
                                px-4 py-4 sm:px-6 sm:py-6 lg:px-7 lg:py-7 min-w-0">

                        <div class="hidden sm:block absolute top-0 inset-x-0 h-[2px]
                                    scale-x-0 group-hover:scale-x-100 origin-left
                                    transition-transform duration-500"
                             style="background: linear-gradient(90deg, #1B6B6B, #C9A96E);"></div>

                        <div class="absolute bottom-4 right-4 pointer-events-none">
                            <div class="absolute bottom-0 right-0 w-4 h-[2px] opacity-0
                                        group-hover:opacity-100 transition-opacity duration-300"
                                 style="background:#C9A96E;"></div>
                            <div class="absolute bottom-0 right-0 w-[2px] h-4 opacity-0
                                        group-hover:opacity-100 transition-opacity duration-300"
                                 style="background:#C9A96E;"></div>
                        </div>

                        <div>
                            <p class="text-[9px] sm:text-[10px] font-black uppercase tracking-[0.35em]
                                      text-gray-300 group-hover:text-[#1B6B6B]/70
                                      transition-colors duration-300 mb-1.5 sm:mb-2">
                                {{ $locale === 'ar' ? 'فئة' : 'Category' }}
                            </p>

                            <h2 class="font-black text-[16px] sm:text-[18px] leading-tight
                                       text-gray-800 group-hover:text-[#1B6B6B]
                                       transition-colors duration-300 mb-1.5 sm:mb-2 line-clamp-1">
                                {{ $category->name }}
                            </h2>

                            <div class="h-[2px] w-7 sm:w-8 group-hover:w-12 sm:group-hover:w-14
                                        rounded-full mb-3 sm:mb-4 transition-all duration-400"
                                 style="background: linear-gradient(to right, #1B6B6B, #C9A96E);"></div>

                            @if($category->description)
                                <p class="text-[11px] sm:text-[12px] text-gray-400 leading-relaxed
                                          line-clamp-3 group-hover:text-gray-500 transition-colors">
                                    {{ $category->description }}
                                </p>
                            @else
                                <p class="text-[11px] sm:text-[12px] text-gray-300 leading-relaxed italic">
                                    {{ $locale === 'ar'
                                        ? 'تصفح جميع المنتجات والماركات في هذه الفئة.'
                                        : 'Browse all ' . $category->name . ' products and brands.' }}
                                </p>
                            @endif
                        </div>

                        <div class="flex items-center justify-between mt-4 sm:mt-5 pt-3 sm:pt-4
                                    border-t border-gray-100">

                            <span class="inline-flex items-center gap-1.5 text-[9px] sm:text-[10px] font-black
                                         uppercase tracking-[0.22em] sm:tracking-[0.25em]
                                         px-2.5 sm:px-3 py-1.5 rounded-full
                                         border border-[#1B6B6B]/15 bg-[#1B6B6B]/06
                                         text-[#1B6B6B] group-hover:bg-[#1B6B6B]/12
                                         transition-all duration-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#1B6B6B] opacity-60
                                             animate-pulse"></span>
                                @if($locale === 'ar')
                                    {{ $category->brands_count }}
                                    {{ $category->brands_count == 1 ? 'ماركة' : 'ماركات' }}
                                @else
                                    {{ $category->brands_count }}
                                    {{ $category->brands_count == 1 ? 'Brand' : 'Brands' }}
                                @endif
                            </span>

                            <span class="inline-flex items-center gap-1.5 text-[10px] sm:text-[11px] font-black
                                         uppercase tracking-[0.18em] sm:tracking-[0.2em]
                                         text-gray-400 group-hover:text-[#1B6B6B]
                                         group-hover:gap-2.5 transition-all duration-300">
                                {{ $locale === 'ar' ? 'استكشف' : 'Explore' }}
                                <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M7 17L17 7M17 7H7M17 7v10"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-20 sm:py-24 flex flex-col items-center justify-center gap-5">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 flex items-center justify-center rounded-xl
                                border border-gray-200 bg-gray-50">
                        <svg class="w-6 h-6 sm:w-7 sm:h-7 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/>
                        </svg>
                    </div>
                    <div class="text-center">
                        <p class="text-gray-400 font-black uppercase tracking-[0.3em] text-[11px] mb-1">
                            {{ $locale === 'ar' ? 'لا توجد فئات' : 'No Categories Found' }}
                        </p>
                        <p class="text-gray-300 text-xs sm:text-[13px]">
                            {{ $locale === 'ar' ? 'الرجاء المحاولة لاحقاً.' : 'Check back soon.' }}
                        </p>
                    </div>
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-2 font-black text-[11px] uppercase
                              tracking-widest px-5 sm:px-6 py-2.5 sm:py-3 text-white hover:opacity-80 transition-opacity"
                       style="background: #1B6B6B;
                              clip-path: polygon(0 0, calc(100% - 8px) 0, 100% 8px,
                                                100% 100%, 8px 100%, 0 calc(100% - 8px));">
                        {{ $locale === 'ar' ? '← العودة للرئيسية' : '← Back to Home' }}
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection
