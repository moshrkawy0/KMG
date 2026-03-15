@extends('layouts.app')

@php
    $locale = app()->getLocale();
@endphp

@php
    $pageTitle = $locale === 'ar' ? $page->title_ar : $page->title_en;
    $heroHeading = $locale === 'ar' ? $page->hero_heading_ar : $page->hero_heading_en;
    $heroIntro   = $locale === 'ar' ? $page->hero_intro_ar   : $page->hero_intro_en;

    $serviceIntro      = $locale === 'ar' ? $page->service_intro_block_ar      : $page->service_intro_block_en;
    $serviceTypes      = $locale === 'ar' ? $page->service_types_block_ar      : $page->service_types_block_en;
    $serviceAdvantages = $locale === 'ar' ? $page->service_advantages_block_ar : $page->service_advantages_block_en;
    $warrantyTerms     = $locale === 'ar' ? $page->warranty_terms_block_ar     : $page->warranty_terms_block_en;
@endphp

@section('title', $pageTitle ?: ($locale === 'ar' ? 'الخدمة والضمان' : 'Service & Warranty'))

@push('styles')
<style>
    .cms-content p { margin-bottom: 1.5rem; line-height: 1.8; }
    .cms-content ul { list-style-type: none; padding-left: 0; margin-bottom: 1.5rem; }
    .cms-content ul li { position: relative; padding-left: 1.75rem; margin-bottom: 0.75rem; }
    .cms-content ul li::before {
        content: ''; position: absolute; left: 0; top: 0.6rem;
        width: 6px; height: 6px; border-radius: 50%; background-color: #1B6B6B;
    }
    .cms-content strong { color: #111827; font-weight: 800; }
    .cms-content-dark strong { color: #ffffff; }
    .cms-content-dark ul li::before { background-color: #a8d5d5; }
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="relative min-h-[70vh] flex items-center overflow-hidden">
    <div class="absolute inset-0 w-full h-full bg-cover bg-center scale-105"
         style="background-image: url('{{ $page->hero_image ? asset('storage/'.$page->hero_image) : asset('images/agriculture/hero.jpg') }}');">
    </div>

    <div class="absolute inset-0 bg-gradient-to-r from-gray-900/95 via-gray-900/70 to-gray-900/30"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 w-full py-20 mt-10">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-4 mb-6">
                <span class="w-12 h-[2px] bg-[#a8d5d5]"></span>
                <span class="text-xs md:text-sm font-bold uppercase tracking-[0.4em] text-[#a8d5d5]">
                    {{ $locale === 'ar' ? 'الخدمة والضمان' : 'Service & Warranty' }}
                </span>
            </div>

            @if($heroHeading)
                <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-[4rem] font-black text-white leading-[1.1] tracking-tight drop-shadow-lg mb-6">
                    {{ $heroHeading }}
                </h1>
            @endif

            @if($heroIntro)
                <p class="text-gray-300 text-lg md:text-xl max-w-2xl leading-relaxed font-light border-l-4 border-[#1B6B6B] pl-4 mb-10">
                    {{ $heroIntro }}
                </p>
            @endif

            @if($page->whatsapp_number || $page->whatsapp_pdf_1 || $page->whatsapp_pdf_2)
                <div class="flex flex-wrap items-center gap-4 p-2 rounded-2xl bg-white/5 backdrop-blur-md border border-white/10 w-fit">
                    @if($page->whatsapp_number)
                        @php
                            $wa = ltrim(preg_replace('/[^0-9+]/', '', $page->whatsapp_number), '+');
                        @endphp
                        <a href="https://wa.me/{{ $wa }}" target="_blank"
                           class="group relative inline-flex items-center gap-3 px-6 py-3.5 rounded-xl bg-[#25D366] hover:bg-[#1fa851] text-white text-sm font-bold transition-all duration-300 shadow-[0_0_20px_rgba(37,211,102,0.3)] hover:shadow-[0_0_30px_rgba(37,211,102,0.5)] hover:-translate-y-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 group-hover:animate-bounce" viewBox="0 0 32 32" fill="currentColor">
                                <path d="M16.01 5.003c-5.52 0-10.01 4.49-10.01 10.01 0 1.77.47 3.49 1.36 5.01L5 27l7.17-2.33c1.44.79 3.06 1.21 4.84 1.21h.01c5.52 0 10.01-4.49 10.01-10.01 0-2.68-1.04-5.2-2.93-7.08-1.89-1.89-4.41-2.83-7.09-2.83zm5.86 14.39c-.25.7-1.23 1.33-1.71 1.38-.44.04-.98.06-1.59-.1-.37-.1-.84-.27-1.45-.53-2.55-1.1-4.2-3.64-4.33-3.81-.13-.18-1.03-1.37-1.03-2.61 0-1.24.65-1.84.88-2.09.23-.25.51-.31.68-.31.17 0 .34 0 .49.01.16.01.37-.06.58.44.22.53.75 1.83.82 1.96.06.13.09.28.02.46-.07.18-.11.28-.22.43-.11.16-.23.35-.33.47-.11.11-.22.23-.09.45.13.22.58.96 1.25 1.55.86.76 1.58 1 1.8 1.11.22.11.36.09.49-.05.13-.13.56-.65.71-.87.16-.22.3-.18.51-.11.22.07 1.39.66 1.63.78.24.11.4.17.46.27.06.11.06.63-.19 1.33z"/>
                            </svg>
                            <span>{{ $locale === 'ar' ? 'تواصل عبر واتساب' : 'Connect on WhatsApp' }}</span>
                        </a>
                    @endif

                    @foreach (['1' => $page->whatsapp_pdf_1, '2' => $page->whatsapp_pdf_2] as $key => $pdf)
                        @if($pdf)
                            @php
                                $labelProp = $locale === 'ar'
                                    ? "whatsapp_pdf_{$key}_label_ar"
                                    : "whatsapp_pdf_{$key}_label_en";
                                $label = $page->$labelProp;
                            @endphp
                            @if($label)
                                <a href="{{ asset('storage/'.$pdf) }}" target="_blank"
                                   class="group inline-flex items-center gap-2 px-5 py-3.5 rounded-xl bg-white/5 hover:bg-white/10 text-sm font-semibold text-white transition-all duration-300">
                                    <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center group-hover:bg-[#1B6B6B] transition-colors">
                                        <svg class="w-4 h-4 text-[#a8d5d5] group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                        </svg>
                                    </div>
                                    <span>{{ $label }}</span>
                                </a>
                            @endif
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>

<div class="bg-[#f8f6f1] relative z-20">

    {{-- 01 — SERVICE OVERVIEW --}}
    @if($serviceIntro)
        <section class="py-24 md:py-32 relative overflow-hidden">
            <div class="absolute top-0 left-10 text-[15rem] font-black text-[#1B6B6B]/5 select-none pointer-events-none leading-none">01</div>

            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 lg:gap-8 items-center">
                    <div class="lg:col-span-5 space-y-8">
                        <div>
                            <span class="inline-block px-4 py-1.5 rounded-full bg-[#1B6B6B]/10 text-[#1B6B6B] font-bold tracking-[0.15em] uppercase text-xs mb-6">
                                {{ $locale === 'ar' ? '01 — نظرة عامة' : '01 — Overview' }}
                            </span>
                        </div>

                        <div class="cms-content text-gray-600 text-lg">
                            {!! nl2br(e($serviceIntro)) !!}
                        </div>
                    </div>

                    <div class="lg:col-span-7 relative lg:pl-10">
                        <div class="absolute -inset-4 bg-[#a8d5d5]/20 rounded-[3rem] transform rotate-3"></div>
                        <div class="relative rounded-tl-[4rem] rounded-br-[4rem] rounded-tr-xl rounded-bl-xl overflow-hidden shadow-2xl aspect-[4/3] group">
                            <div class="absolute inset-0 bg-[#1B6B6B]/20 group-hover:bg-transparent transition-colors duration-500 z-10"></div>
                            <img
                                src="{{ $page->service_overview_image ? asset('storage/'.$page->service_overview_image) : asset('images/agriculture/service-center.jpg') }}"
                                alt="Service Overview"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000 ease-out"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 02 — SERVICE PROGRAMS --}}
    @if($serviceTypes)
        <section class="py-24 bg-white relative">
            <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(#1B6B6B 1px, transparent 1px); background-size: 32px 32px;"></div>

            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-16">
                    <div class="max-w-2xl">
                        <span class="inline-block px-4 py-1.5 rounded-full bg-[#1B6B6B]/10 text-[#1B6B6B] font-bold tracking-[0.15em] uppercase text-xs mb-4">
                            {{ $locale === 'ar' ? '02 — البرامج' : '02 — Programs' }}
                        </span>
                    </div>
                </div>

                <div class="bg-[#f8f6f1] rounded-[2rem] p-8 md:p-12 shadow-inner border border-gray-100">
                    <div class="cms-content text-gray-700 text-base md:text-lg">
                        {!! nl2br(e($serviceTypes)) !!}
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 03 — ADVANTAGES --}}
    @if($serviceAdvantages)
        <section class="py-24 md:py-32 relative overflow-hidden">
            <div class="absolute top-0 right-10 text-[15rem] font-black text-[#1B6B6B]/5 select-none pointer-events-none leading-none">03</div>

            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
                <div class="relative bg-white rounded-[3rem] p-8 sm:p-14 shadow-[0_20px_50px_-12px_rgba(27,107,107,0.1)] border border-gray-100 overflow-hidden group">
                    <div class="absolute -top-32 -right-32 w-64 h-64 bg-gradient-to-br from-[#1B6B6B]/20 to-[#a8d5d5]/20 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-700"></div>

                    <div class="relative z-10 cms-content text-gray-700 text-lg">
                        {!! nl2br(e($serviceAdvantages)) !!}
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- 04 — WARRANTY --}}
    @if($warrantyTerms)
        <section class="py-24 md:py-32 bg-gray-900 relative overflow-hidden">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[500px] bg-[#1B6B6B] opacity-20 blur-[120px] rounded-full pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                    <div class="lg:col-span-1">
                        <div class="sticky top-24">
                            <span class="inline-block px-4 py-1.5 rounded-full bg-[#a8d5d5]/10 text-[#a8d5d5] font-bold tracking-[0.15em] uppercase text-xs mb-6 border border-[#a8d5d5]/20">
                                {{ $locale === 'ar' ? '04 — الضمان' : '04 — Warranty' }}
                            </span>
                        </div>
                    </div>

                    <div class="lg:col-span-2">
                        <div class="bg-white/5 backdrop-blur-xl rounded-[2.5rem] border border-white/10 p-8 sm:p-12 shadow-2xl">
                            <div class="cms-content cms-content-dark text-gray-300 text-base md:text-lg">
                                {!! nl2br(e($warrantyTerms)) !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

</div>

@endsection
