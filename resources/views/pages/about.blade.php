@extends('layouts.app')

@php
    $locale = app()->getLocale();
@endphp

@section('title', $locale === 'ar'
    ? (optional($page)->title_ar ?? optional($page)->title_en ?? 'من نحن')
    : (optional($page)->title_en ?? optional($page)->title_ar ?? 'About MKG'))

@section('content')

{{-- ============================================================
     HERO
============================================================ --}}
<section
    class="relative overflow-hidden bg-gradient-to-br from-slate-50 via-white to-primary-50/40"
    style="min-height: 80vh; display:flex; align-items:center;"
>
    {{-- Background --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -right-40 -top-40 h-[600px] w-[600px] rounded-full bg-primary-100/50 blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 h-80 w-80 rounded-full bg-primary-200/25 blur-3xl"></div>
        <div class="absolute inset-0 opacity-[0.03]"
             style="background-image:
                    linear-gradient(#000 1px, transparent 1px),
                    linear-gradient(90deg, #000 1px, transparent 1px);
                    background-size: 40px 40px;"></div>
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-primary-300/40 to-transparent"></div>
    </div>

    <div class="relative mx-auto w-full max-w-6xl px-4 py-16 lg:py-24"
         style="{{ $locale === 'ar' ? 'direction: rtl;' : '' }}">

        {{-- Badge + meta --}}
        <div class="mb-10 flex flex-col items-start gap-3
                    lg:flex-row lg:items-center
                    {{ $locale === 'ar' ? 'lg:flex-row-reverse justify-between' : 'lg:justify-between' }}">

            <div class="inline-flex items-center gap-2.5 rounded-full border border-primary-200
                         bg-white px-5 py-2 shadow-sm">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary-400 opacity-60"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-primary-500"></span>
                </span>
                <span class="text-[11px] font-bold uppercase tracking-[0.25em] text-primary-700">
                    {{ $locale === 'ar' ? 'نبذة عن MKG' : 'About MKG' }}
                </span>
            </div>

            <p class="text-xs font-semibold uppercase tracking-widest text-slate-400">
                {{ $locale === 'ar'
                    ? 'دبي – الإمارات · منذ 2010'
                    : 'Dubai, UAE · Since 2010' }}
            </p>
        </div>

        <div class="grid grid-cols-1 gap-14 lg:grid-cols-2 lg:items-center">

            {{-- Text column --}}
            <div class="space-y-8 {{ $locale === 'ar' ? 'order-2 text-right' : 'order-1' }}">

                <div class="space-y-5">
                    <h1 class="text-4xl font-extrabold leading-[1.1] tracking-tight text-slate-900 sm:text-5xl lg:text-[3.2rem]">
                        {{ $locale === 'ar'
                            ? (optional($page)->hero_heading_ar ?? 'شريكك لجرارات ومعدات موثوقة')
                            : (optional($page)->hero_heading_en ?? 'Your partner for reliable tractors & machinery') }}
                    </h1>

                    <div class="flex items-center gap-3 {{ $locale === 'ar' ? 'flex-row-reverse justify-end' : '' }}">
                        <div class="h-1 w-16 rounded-full bg-primary-500"></div>
                        <div class="h-1 w-8  rounded-full bg-primary-300"></div>
                        <div class="h-1 w-3  rounded-full bg-primary-200"></div>
                    </div>
                </div>

                @php
                    $heroIntro = $locale === 'ar'
                        ? (optional($page)->hero_intro_ar ?? optional($page)->hero_intro_en)
                        : (optional($page)->hero_intro_en ?? optional($page)->hero_intro_ar);
                @endphp

                @if($heroIntro)
                    <p class="max-w-lg text-[1.05rem] leading-[1.9] text-slate-500">
                        {!! nl2br(e($heroIntro)) !!}
                    </p>
                @endif

                {{-- CTAs --}}
                <div class="flex flex-wrap items-center gap-3 {{ $locale === 'ar' ? 'justify-end' : '' }}">

                    {{-- WhatsApp primary --}}
                    @if(optional($page)->whatsapp_number)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $page->whatsapp_number) }}"
                           class="group inline-flex items-center gap-2.5 rounded-2xl bg-primary-500
                                  px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-primary-400/25
                                  transition-all duration-200 hover:-translate-y-0.5 hover:bg-primary-400 active:translate-y-0"
                           target="_blank">
                            <svg class="h-4 w-4 text-white group-hover:scale-110 transition-transform"
                                 viewBox="0 0 24 24" fill="currentColor">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/>
                                <path d="M12 0C5.373 0 0 5.373 0 12c0 2.124.558 4.122 1.532 5.859L0 24l6.335-1.612A11.955 11.955 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.817 9.817 0 01-5.007-1.373l-.358-.213-3.76.956.998-3.657-.234-.374A9.82 9.82 0 012.182 12C2.182 6.57 6.57 2.182 12 2.182S21.818 6.57 21.818 12 17.43 21.818 12 21.818z"/>
                            </svg>
                            {{ $locale === 'ar' ? 'تواصل عبر واتساب' : 'Chat on WhatsApp' }}
                        </a>
                    @endif

                    {{-- Company profile PDF --}}
                    @if(optional($page)->whatsapp_pdf_1)
                        <a href="{{ asset('storage/' . $page->whatsapp_pdf_1) }}"
                           class="inline-flex items-center gap-3 rounded-2xl border-2 border-primary-200
                                  bg-white px-6 py-3.5 text-sm font-bold text-primary-600 shadow-sm
                                  transition hover:border-primary-400 hover:bg-primary-50"
                           target="_blank" download>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            {{ $locale === 'ar'
                                ? (optional($page)->whatsapp_pdf_1_label_ar ?? 'تحميل بروفايل الشركة')
                                : (optional($page)->whatsapp_pdf_1_label_en ?? 'Download Company Profile') }}
                        </a>
                    @endif
                </div>
            </div>

            {{-- Image column --}}
            <div class="flex flex-col gap-5 {{ $locale === 'ar' ? 'order-1' : 'order-2' }}">
                @if(optional($page)->hero_image)
                    <div class="group relative">
                        <div class="absolute inset-0 translate-x-3 translate-y-3 rounded-3xl bg-primary-100
                                     transition-transform duration-300 group-hover:translate-x-1.5 group-hover:translate-y-1.5"></div>
                        <div class="relative overflow-hidden rounded-3xl border border-primary-100 bg-white shadow-xl">
                            <img src="{{ asset('storage/' . $page->hero_image) }}"
                                 alt="{{ optional($page)->title_en }}"
                                 loading="lazy"
                                 class="h-72 w-full object-cover transition duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/25 to-transparent"></div>
                            <div class="absolute bottom-4 {{ $locale === 'ar' ? 'right-4' : 'left-4' }}
                                         flex items-center gap-2 rounded-full bg-white/90 px-3 py-1.5 shadow backdrop-blur-sm">
                                <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-primary-500"></span>
                                <span class="text-[11px] font-bold text-slate-700">MKG</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
</section>

{{-- ============================================================
     ABOUT BLOCK (detailed text)
============================================================ --}}
@php
    $aboutText = $locale === 'ar'
        ? (optional($page)->about_block_ar ?? optional($page)->about_block_en)
        : (optional($page)->about_block_en ?? optional($page)->about_block_ar);
@endphp

@if($page && $aboutText)
<section class="relative bg-white">
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-primary-300/30 to-transparent"></div>

    <div class="relative mx-auto max-w-6xl px-4 py-16 lg:py-24"
         style="{{ $locale === 'ar' ? 'direction: rtl;' : '' }}">

        <div class="grid gap-12 lg:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)] lg:items-start">
            <div>
                <h2 class="mb-6 text-2xl font-black text-slate-900">
                    {{ $locale === 'ar' ? 'من نحن' : 'Who We Are' }}
                </h2>

                <div class="text-[0.95rem] leading-[2] text-slate-600 space-y-4">
                    {!! nl2br(e($aboutText)) !!}
                </div>
            </div>

            @if(optional($page)->about_image)
                <div class="group relative overflow-hidden rounded-3xl ring-1 ring-black/8 shadow-2xl">
                    <img src="{{ asset('storage/' . $page->about_image) }}"
                         alt="MKG"
                         loading="lazy"
                         class="h-full min-h-[320px] w-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                </div>
            @endif
        </div>
    </div>
</section>
@endif

{{-- ============================================================
     STRATEGIC PARTNERS
============================================================ --}}
@php
    $partnersIntro = $locale === 'ar'
        ? (optional($page)->partners_intro_ar ?? optional($page)->partners_intro_en)
        : (optional($page)->partners_intro_en ?? optional($page)->partners_intro_ar);

    $partners = $page->partners ?? [];
@endphp

@if(($partnersIntro && trim($partnersIntro) !== '') || (is_array($partners) && count($partners)))
<section class="relative bg-[#060f0f] overflow-hidden">
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#7cd5fe]/40 to-transparent"></div>

    <div class="mx-auto max-w-6xl px-4 py-20 lg:py-24"
         style="{{ $locale === 'ar' ? 'direction: rtl;' : '' }}">

        <div class="mb-10 text-center">
            <span class="inline-flex items-center gap-2 rounded-full border border-[#7cd5fe]/30 bg-[#7cd5fe]/10 px-5 py-1.5">
                <span class="h-1.5 w-1.5 rounded-full bg-[#7cd5fe] animate-pulse"></span>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#7cd5fe]">
                    {{ $locale === 'ar' ? 'شركاء النجاح' : 'Strategic Partners' }}
                </span>
            </span>
        </div>

        @if($partnersIntro)
            <p class="mx-auto mb-10 max-w-3xl text-sm leading-relaxed text-gray-300 text-center">
                {!! nl2br(e($partnersIntro)) !!}
            </p>
        @endif

        @if(is_array($partners) && count($partners))
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($partners as $partner)
                    @php
                        $name = $locale === 'ar'
                            ? ($partner['name_ar'] ?? $partner['name_en'] ?? '')
                            : ($partner['name_en'] ?? $partner['name_ar'] ?? '');
                        $country = $locale === 'ar'
                            ? ($partner['country_ar'] ?? $partner['country_en'] ?? '')
                            : ($partner['country_en'] ?? $partner['country_ar'] ?? '');
                        $desc = $locale === 'ar'
                            ? ($partner['description_ar'] ?? $partner['description_en'] ?? '')
                            : ($partner['description_en'] ?? $partner['description_ar'] ?? '');
                    @endphp

                    <div class="relative overflow-hidden rounded-3xl border border-white/10 bg-white/5 p-6 backdrop-blur-sm">
                        @if(!empty($partner['logo']))
                            <div class="mb-4 h-12">
                                <img src="{{ asset('storage/' . $partner['logo']) }}"
                                     alt="{{ $name }}"
                                     class="h-full w-auto object-contain">
                            </div>
                        @endif

                        <h3 class="text-sm font-black text-white">{{ $name }}</h3>

                        @if($country)
                            <p class="mt-1 text-[11px] font-semibold uppercase tracking-widest text-[#7cd5fe]/70">
                                {{ $country }}
                            </p>
                        @endif

                        @if($desc)
                            <p class="mt-3 text-xs leading-relaxed text-gray-300">{{ $desc }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endif

{{-- ============================================================
     VISION, MISSION & VALUES
============================================================ --}}
@php
    $vision  = $locale === 'ar'
        ? (optional($page)->vision_ar ?? optional($page)->vision_en)
        : (optional($page)->vision_en ?? optional($page)->vision_ar);

    $mission = $locale === 'ar'
        ? (optional($page)->mission_ar ?? optional($page)->mission_en)
        : (optional($page)->mission_en ?? optional($page)->mission_ar);

    $values  = $page->values ?? [];
@endphp

@if($page && ($vision || $mission || (is_array($values) && count($values))))
<section class="relative bg-[#060f0f] overflow-hidden">
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#7cd5fe]/40 to-transparent"></div>

    <div class="mx-auto max-w-6xl px-4 py-20 lg:py-28"
         style="{{ $locale === 'ar' ? 'direction: rtl;' : '' }}">

        {{-- Vision & Mission --}}
        @if($vision || $mission)
            <div class="grid gap-6 lg:grid-cols-2 mb-12">
                @if($vision)
                    <div class="group relative overflow-hidden rounded-3xl border border-white/10 bg-white/4 p-8 backdrop-blur-sm">
                        <h3 class="mb-3 text-lg font-black text-white">
                            {{ $locale === 'ar' ? 'رؤيتنا' : 'Our Vision' }}
                        </h3>
                        <p class="text-sm leading-[1.9] text-gray-300">
                            {!! nl2br(e($vision)) !!}
                        </p>
                    </div>
                @endif

                @if($mission)
                    <div class="group relative overflow-hidden rounded-3xl border border-white/10 bg-white/4 p-8 backdrop-blur-sm">
                        <h3 class="mb-3 text-lg font-black text-white">
                            {{ $locale === 'ar' ? 'رسالتنا' : 'Our Mission' }}
                        </h3>
                        <p class="text-sm leading-[1.9] text-gray-300">
                            {!! nl2br(e($mission)) !!}
                        </p>
                    </div>
                @endif
            </div>
        @endif

        {{-- Core Values --}}
        @if(is_array($values) && count($values))
            <div class="mb-6">
                <h3 class="mb-6 text-xl font-black text-white text-center">
                    {{ $locale === 'ar' ? 'قيمنا الأساسية' : 'Our Core Values' }}
                </h3>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($values as $i => $value)
                        @php
                            $label = $locale === 'ar'
                                ? ($value['label_ar'] ?? $value['label_en'] ?? '')
                                : ($value['label_en'] ?? $value['label_ar'] ?? '');
                        @endphp

                        <div class="group relative overflow-hidden rounded-3xl border border-[#7cd5fe]/15
                                     bg-white/5 p-7 backdrop-blur-sm">
                            @if(!empty($value['icon']))
                                <div class="mb-4 h-10 w-10 overflow-hidden rounded-2xl bg-[#7cd5fe]/10 p-2">
                                    <img src="{{ asset('storage/' . $value['icon']) }}"
                                         alt="{{ $label }}"
                                         class="h-full w-full object-contain">
                                </div>
                            @endif
                            <h4 class="text-sm font-black text-white">{{ $label }}</h4>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</section>
@endif

{{-- ============================================================
     SERVICE & WARRANTY
============================================================ --}}
@php
    $serviceIntro  = $locale === 'ar'
        ? (optional($page)->service_intro_block_ar ?? optional($page)->service_intro_block_en)
        : (optional($page)->service_intro_block_en ?? optional($page)->service_intro_block_ar);

    $serviceTypes  = $locale === 'ar'
        ? (optional($page)->service_types_block_ar ?? optional($page)->service_types_block_en)
        : (optional($page)->service_types_block_en ?? optional($page)->service_types_block_ar);

    $serviceAdv    = $locale === 'ar'
        ? (optional($page)->service_advantages_block_ar ?? optional($page)->service_advantages_block_en)
        : (optional($page)->service_advantages_block_en ?? optional($page)->service_advantages_block_ar);

    $warrantyTerms = $locale === 'ar'
        ? (optional($page)->warranty_terms_block_ar ?? optional($page)->warranty_terms_block_en)
        : (optional($page)->warranty_terms_block_en ?? optional($page)->warranty_terms_block_ar);
@endphp

@if($page && ($serviceIntro || $serviceTypes || $serviceAdv || $warrantyTerms))
<section class="relative bg-[#060f0f] overflow-hidden">
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#7cd5fe]/40 to-transparent"></div>

    <div class="mx-auto max-w-6xl px-4 py-20 lg:py-28"
         style="{{ $locale === 'ar' ? 'direction: rtl;' : '' }}">

        @if($serviceIntro)
            <div class="mb-10">
                <h3 class="mb-3 text-lg font-black text-white">
                    {{ $locale === 'ar' ? 'نظرة عامة على الخدمة' : 'Service Overview' }}
                </h3>
                <p class="text-sm leading-[1.9] text-gray-300">
                    {!! nl2br(e($serviceIntro)) !!}
                </p>
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-2">
            @if($serviceTypes)
                <div class="rounded-3xl border border-white/10 bg-white/4 p-7 backdrop-blur-sm">
                    <h4 class="mb-3 text-base font-black text-white">
                        {{ $locale === 'ar' ? 'أنواع الخدمات' : 'Service Types' }}
                    </h4>
                    <p class="text-sm leading-[1.9] text-gray-300">
                        {!! nl2br(e($serviceTypes)) !!}
                    </p>
                </div>
            @endif

            @if($serviceAdv)
                <div class="rounded-3xl border border-white/10 bg-white/4 p-7 backdrop-blur-sm">
                    <h4 class="mb-3 text-base font-black text-white">
                        {{ $locale === 'ar' ? 'مميزات الخدمة' : 'Our Advantages' }}
                    </h4>
                    <p class="text-sm leading-[1.9] text-gray-300">
                        {!! nl2br(e($serviceAdv)) !!}
                    </p>
                </div>
            @endif
        </div>

        @if($warrantyTerms)
            <div class="mt-10 rounded-3xl border border-white/10 bg-white/3 p-7 backdrop-blur-sm">
                <h4 class="mb-3 text-base font-black text-white">
                    {{ $locale === 'ar' ? 'شروط الضمان' : 'Warranty Terms' }}
                </h4>
                <p class="text-sm leading-[1.9] text-gray-300">
                    {!! nl2br(e($warrantyTerms)) !!}
                </p>
            </div>
        @endif
    </div>
</section>
@endif

{{-- ============================================================
     BOARD MESSAGE
============================================================ --}}
@php
    $boardMsg = $locale === 'ar'
        ? (optional($page)->board_message_ar ?? optional($page)->board_message_en)
        : (optional($page)->board_message_en ?? optional($page)->board_message_ar);
@endphp

@if($boardMsg)
<section class="relative bg-[#060f0f] overflow-hidden">
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#7cd5fe]/40 to-transparent"></div>

    <div class="mx-auto max-w-6xl px-4 py-20 lg:py-28"
         style="{{ $locale === 'ar' ? 'direction: rtl;' : '' }}">

        <div class="mb-10 text-center">
            <span class="inline-flex items-center gap-2 rounded-full border border-[#7cd5fe]/30 bg-[#7cd5fe]/10 px-5 py-1.5">
                <span class="h-1.5 w-1.5 rounded-full bg-[#7cd5fe] animate-pulse"></span>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#7cd5fe]">
                    {{ $locale === 'ar' ? 'كلمة الإدارة' : 'Board Message' }}
                </span>
            </span>
        </div>

        <div class="grid gap-10 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)] lg:items-center">
            <div class="text-[0.95rem] leading-[1.95] text-gray-200">
                {!! nl2br(e($boardMsg)) !!}
            </div>

            @if(optional($page)->board_image)
                <div class="relative overflow-hidden rounded-3xl ring-1 ring-white/10 shadow-2xl">
                    <img src="{{ asset('storage/' . $page->board_image) }}"
                         alt="{{ $locale === 'ar' ? 'مجلس الإدارة' : 'Board of Directors' }}"
                         loading="lazy"
                         class="h-full min-h-[320px] w-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                </div>
            @endif
        </div>
    </div>
</section>
@endif

@endsection
