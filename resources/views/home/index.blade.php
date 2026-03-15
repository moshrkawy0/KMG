@extends('layouts.app')
@section('title', 'MKG — Tractors & Spare Parts')

@section('content')

{{-- ============================================================ --}}
{{-- HERO --}}
{{-- ============================================================ --}}
<section
    class="relative overflow-hidden isolate"
    style="height: calc(100vh - 85px);"
    x-data="heroSection()"
    x-init="init()"
>
    {{-- ── Background Video / Fallback ── --}}
    @if($videoType === 'url' && $youtubeId)
        <div class="absolute inset-0 z-0 overflow-hidden bg-black pointer-events-none">
            <iframe
                class="absolute top-1/2 left-1/2"
                style="width:120vw;height:120vh;transform:translate(-50%,-50%);border:0;"
                src="https://www.youtube.com/embed/{{ $youtubeId }}?autoplay=1&mute=1&loop=1&controls=0&showinfo=0&rel=0&modestbranding=1&playlist={{ $youtubeId }}"
                allow="autoplay; fullscreen">
            </iframe>
        </div>
    @elseif($videoType === 'file' && $videoPath)
        <video autoplay muted loop playsinline
               class="absolute top-1/2 left-1/2 z-0 pointer-events-none"
               style="min-width:120vw;min-height:120vh;width:auto;height:auto;transform:translate(-50%,-50%);object-fit:cover;">
            <source src="{{ Storage::url($videoPath) }}" type="video/mp4">
        </video>
    @else
        {{-- Animated dark fallback --}}
        <div class="absolute inset-0 z-0"
             style="background: radial-gradient(ellipse at 30% 50%, #0d2a2a 0%, #060f0f 60%);">
        </div>
        {{-- Grid overlay --}}
        <div class="absolute inset-0 z-0 opacity-10"
             style="background-image: linear-gradient(#7cd5fe22 1px, transparent 1px),
                                      linear-gradient(90deg, #7cd5fe22 1px, transparent 1px);
                    background-size: 60px 60px;">
        </div>
    @endif

    {{-- ── Cinematic Overlay ── --}}
    <div class="absolute inset-0 z-10 pointer-events-none"
         style="background: linear-gradient(
             135deg,
             rgba(6,15,15,0.75) 0%,
             rgba(6,15,15,0.5)  40%,
             rgba(6,15,15,0.0)  70%,
             rgba(6,15,15,0.6) 100%
         );"></div>

    {{-- ── Glow Accent (bottom-left) ── --}}
    <div class="absolute bottom-0 left-0 z-10 pointer-events-none w-[500px] h-[300px]"
         style="background: radial-gradient(ellipse at bottom left, rgba(124,213,254,0.15), transparent 70%);"></div>

    {{-- ── Floating Dots ── --}}
    <div class="absolute inset-0 z-10 pointer-events-none overflow-hidden">
        @for($i = 0; $i < 6; $i++)
            <div class="absolute rounded-full bg-[#7cd5fe]/20 animate-float-dot"
                 style="
                     width:  {{ rand(4,10) }}px;
                     height: {{ rand(4,10) }}px;
                     top:    {{ rand(10,80) }}%;
                     left:   {{ rand(5,90) }}%;
                     animation-delay:   {{ $i * 0.8 }}s;
                     animation-duration:{{ 4 + $i }}s;
                 "></div>
        @endfor
    </div>

    {{-- ── Hero Content ── --}}
    <div class="absolute inset-0 z-30 flex flex-col justify-end pb-24 md:pb-28">
        <div class="{{ $locale === 'ar' ? 'pr-8 md:pr-16 text-right' : 'pl-8 md:pl-16 text-left' }} max-w-xl">
            {{-- Headline --}}
            <h1 class="font-black text-white tracking-tight leading-[0.9] mb-5 hero-title-reveal"
                style="font-size: clamp(2.2rem, 5vw, 5.5rem); text-shadow: 0 4px 40px rgba(0,0,0,0.6);">
                {!! $heroTitle !!}
            </h1>

            {{-- Accent Line --}}
            <div class="{{ $locale === 'ar' ? 'mr-auto' : 'ml-0' }} w-16 h-[3px] mb-5 rounded-full"
                 style="background: linear-gradient(90deg, #7cd5fe, rgba(124,213,254,0.1));"></div>

            {{-- Subtitle --}}
            <p class="text-gray-300 text-sm leading-relaxed max-w-[280px] mb-10
                       {{ $locale === 'ar' ? 'mr-0' : '' }}">
                {{ $heroSubtitle }}
            </p>

            {{-- CTA Buttons --}}
            <div class="flex flex-wrap gap-3 {{ $locale === 'ar' ? 'justify-end' : '' }}">
                {{-- Primary CTA --}}
                <a href="{{ route('catalogue.index') }}"
                   class="group relative inline-flex items-center gap-2.5 font-black text-[11px]
                          uppercase tracking-widest px-8 py-4 text-[#060f0f] overflow-hidden
                          transition-all duration-300 hover:scale-[1.04] active:scale-[0.98]"
                   style="background: #7cd5fe;
                          clip-path: polygon(0 0, calc(100% - 12px) 0, 100% 12px, 100% 100%, 12px 100%, 0 calc(100% - 12px));
                          box-shadow: 0 8px 32px rgba(124,213,254,0.5);">
                    <span>{{ $locale === 'ar' ? 'تصفح المنتجات' : 'View Products' }}</span>
                    <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $locale === 'ar' ? 'M10 19l-7-7m0 0l7-7m-7 7h18' : 'M14 5l7 7m0 0l-7 7m7-7H3' }}"/>
                    </svg>
                </a>

                {{-- WhatsApp CTA --}}
                @if(isset($page) && $page?->whatsapp_number)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $page->whatsapp_number) }}"
                       class="group inline-flex items-center gap-2.5 px-6 py-4 text-sm font-bold text-white
                              rounded-full border border-white/20 bg-white/8 backdrop-blur-md
                              transition-all duration-300 hover:border-[#7cd5fe]/60 hover:bg-white/15
                              hover:shadow-[0_0_24px_rgba(124,213,254,0.2)]"
                       target="_blank">
                        <svg class="h-4 w-4 text-[#25d366] group-hover:scale-110 transition-transform" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/>
                            <path d="M12 0C5.373 0 0 5.373 0 12c0 2.124.558 4.122 1.532 5.859L0 24l6.335-1.612A11.955 11.955 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.817 9.817 0 01-5.007-1.373l-.358-.213-3.76.956.998-3.657-.234-.374A9.82 9.82 0 012.182 12C2.182 6.57 6.57 2.182 12 2.182S21.818 6.57 21.818 12 17.43 21.818 12 21.818z"/>
                        </svg>
                        {{ $locale === 'ar' ? 'تحدث مع فريقنا' : 'Talk to our team' }}
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Scroll Indicator ── --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-30 flex flex-col items-center gap-2 animate-bounce-slow">
        <span class="text-[9px] font-bold tracking-[0.3em] uppercase text-white/40">
            {{ $locale === 'ar' ? 'تمرير' : 'Scroll' }}
        </span>
        <div class="w-px h-10 bg-gradient-to-b from-[#7cd5fe]/60 to-transparent"></div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- BRANDS MARQUEE --}}
{{-- ============================================================ --}}
@if($brands->isNotEmpty())
<section class="relative py-20 bg-[#060f0f] overflow-hidden">
    {{-- Background accents --}}
    <div class="pointer-events-none absolute inset-0 opacity-20">
        <div class="absolute inset-0" style="background: radial-gradient(circle at 20% 50%, rgba(124,213,254,0.06), transparent 55%);"></div>
        <div class="absolute inset-0" style="background: radial-gradient(circle at 80% 50%, rgba(27,107,107,0.12), transparent 60%);"></div>
    </div>

    {{-- Top/Bottom borders --}}
    <div class="absolute top-0    inset-x-0 h-px" style="background: linear-gradient(90deg, transparent, rgba(124,213,254,0.3) 50%, transparent);"></div>
    <div class="absolute bottom-0 inset-x-0 h-px" style="background: linear-gradient(90deg, transparent, rgba(124,213,254,0.15) 50%, transparent);"></div>

    <div class="relative w-full px-4 md:px-8 lg:px-16">
        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6
                    {{ $locale === 'ar' ? 'md:flex-row-reverse text-right' : '' }}">
            <div>
                <span class="text-[11px] font-black tracking-[0.45em] uppercase text-[#7cd5fe]/80 block mb-3">
                    {{ $locale === 'ar' ? 'شركاؤنا' : 'Our Partners' }}
                </span>
                <h2 class="font-black text-white text-2xl md:text-3xl tracking-tight leading-tight">
                    {{ $locale === 'ar'
                        ? 'أقوى علامات الجرارات وقطع الغيار'
                        : 'Leading Tractor & Spare Parts Brands' }}
                </h2>
            </div>
            <p class="text-sm text-white/40 max-w-xs {{ $locale === 'ar' ? 'md:text-right' : 'md:text-right' }}">
                {{ $locale === 'ar'
                    ? 'شبكة مختارة من المصنعين والموردين المعتمدين.'
                    : 'A hand‑picked network of OEM manufacturers and suppliers.' }}
            </p>
        </div>

        {{-- Track --}}
        <div class="relative overflow-hidden group/track" dir="ltr">
            {{-- Fade edges --}}
            <div class="absolute inset-y-0 left-0  z-10 w-16 pointer-events-none"
                 style="background: linear-gradient(to right, #060f0f, transparent);"></div>
            <div class="absolute inset-y-0 right-0 z-10 w-16 pointer-events-none"
                 style="background: linear-gradient(to left,  #060f0f, transparent);"></div>

            <div class="flex gap-5 items-stretch min-w-max
                        animate-brands-marquee
                        group-hover/track:[animation-play-state:paused]">
@foreach($brands as $b)
                    @php
                        $brandName = $locale === 'ar'
                            ? ($b->name_ar ?? $b->name_en ?? $b->name)
                            : ($b->name_en ?? $b->name_ar ?? $b->name);
                        $brandDesc = $locale === 'ar'
                            ? ($b->description_ar ?? $b->description_en ?? $b->description)
                            : ($b->description_en ?? $b->description_ar ?? $b->description);
                    @endphp

                    <div class="group/card relative flex-none
                                w-[260px] md:w-[300px] lg:w-[340px]
                                h-[240px] md:h-[260px]
                                rounded-2xl overflow-hidden bg-[#0a1a1a]
                                border border-white/8
                                hover:border-[#7cd5fe]/40
                                shadow-[0_16px_40px_rgba(0,0,0,0.7)]
                                hover:shadow-[0_20px_55px_rgba(124,213,254,0.12)]
                                transition-all duration-500 ease-out
                                hover:-translate-y-2
                                [animation-play-state:inherit]">
         @if($b->logo)
    <div class="absolute inset-0 flex items-center justify-center bg-[#050b0b]">
        <img src="{{ Storage::url($b->logo) }}"
             alt="{{ $brandName }}"
             loading="lazy"
             class="max-h-[70%] max-w-[80%] object-contain opacity-90
                    group-hover/card:opacity-100
                    transition-all duration-700">
    </div>
@else
    <div class="absolute inset-0 flex items-center justify-center
                bg-gradient-to-br from-[#050b0b] to-[#0f1f1f]">
        <span class="text-2xl font-black tracking-[0.2em] uppercase
                     text-white/60 group-hover/card:text-[#7cd5fe]
                     transition-colors duration-300">
            {{ mb_substr($brandName, 0, 3) }}
        </span>
    </div>
@endif


                        {{-- Bottom gradient --}}
                        <div class="absolute inset-x-0 bottom-0 h-28
                                    bg-gradient-to-t from-black/95 via-black/60 to-transparent"></div>

                        {{-- Card footer --}}
                        <div class="absolute inset-x-0 bottom-0 px-5 pb-4 pt-3
                                    flex items-end justify-between">
                            <div class="flex-1 min-w-0">
                                <p class="text-[10px] font-semibold tracking-[0.28em] uppercase text-white/50 mb-0.5">
                                    {{ $locale === 'ar' ? 'علامة تجارية' : 'Brand' }}
                                </p>
                                <h3 class="text-sm font-black text-white truncate
                                           group-hover/card:text-[#7cd5fe] transition-colors duration-300">
                                    {{ $brandName }}
                                </h3>
                                @if($brandDesc)
                                    <p class="mt-1 text-[11px] text-white/70 line-clamp-2">{{ $brandDesc }}</p>
                                @endif
                            </div>
                            <span class="ml-3 flex-none inline-flex items-center gap-1
                                         text-[10px] font-black uppercase tracking-wider
                                         text-[#7cd5fe]/80 group-hover/card:text-[#7cd5fe]
                                         group-hover/card:translate-x-0.5
                                         transition-all duration-300">
                                {{ $locale === 'ar' ? 'عرض' : 'View' }}
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 17L17 7M17 7H7M17 7v10"/>
                                </svg>
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

{{-- ============================================================ --}}
{{-- ABOUT US --}}
{{-- ============================================================ --}}
@php
    $aboutText = $locale === 'ar'
        ? ($page?->about_block_ar ?? $page?->about_block_en)
        : ($page?->about_block_en ?? $page?->about_block_ar);
@endphp

@if($page && $aboutText)
<section class="relative overflow-hidden bg-white">
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#7cd5fe]/30 to-transparent"></div>
    <div class="absolute inset-0 pointer-events-none"
         style="background: radial-gradient(ellipse at 80% 50%, rgba(124,213,254,0.06), transparent 60%);"></div>

    <div class="relative mx-auto max-w-6xl px-4 py-20 lg:py-28">
        {{-- Badge + Title --}}
        <div class="mb-16 text-center">
            <span class="inline-flex items-center gap-2 rounded-full border border-[#7cd5fe]/25
                          bg-[#7cd5fe]/8 px-5 py-1.5 mb-4">
                <span class="h-1.5 w-1.5 rounded-full bg-[#7cd5fe] animate-pulse"></span>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#7cd5fe]">
                    {{ $locale === 'ar' ? 'من نحن' : 'About Us' }}
                </span>
            </span>
            <h2 class="text-3xl font-black text-[#060f0f] sm:text-4xl mt-3">
                {{ $locale === 'ar' ? 'من نحن' : 'Who We Are' }}
            </h2>
            <div class="mx-auto mt-4 w-16 h-1 rounded-full bg-gradient-to-r from-[#7cd5fe] to-[#7cd5fe]/20"></div>
        </div>

        <div class="grid gap-14 lg:grid-cols-[1.2fr_1fr] lg:items-center
                    {{ $locale === 'ar' ? 'lg:grid-cols-[1fr_1.2fr]' : '' }}">
            {{-- Text --}}
            <div class="{{ $locale === 'ar' ? 'order-2 text-right' : 'order-1' }} space-y-6">
                <div class="text-[0.95rem] leading-[2] text-gray-600 space-y-4">
                    {!! nl2br(e($aboutText)) !!}
                </div>

                      
            </div>

            {{-- Image --}}
            @if($page->about_image)
                <div class="group relative overflow-hidden rounded-3xl {{ $locale === 'ar' ? 'order-1' : 'order-2' }}
                             ring-1 ring-black/8 shadow-2xl">
                    <img src="{{ asset('storage/' . $page->about_image) }}"
                         alt="MKG team"
                         loading="lazy"
                         class="h-full min-h-[400px] w-full object-cover
                                transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                </div>
            @endif
        </div>
    </div>
</section>
@endif

{{-- ============================================================ --}}
{{-- VISION & MISSION --}}
{{-- ============================================================ --}}
@php
    $vision  = $locale === 'ar' ? ($page?->vision_ar  ?? $page?->vision_en)  : ($page?->vision_en  ?? $page?->vision_ar);
    $mission = $locale === 'ar' ? ($page?->mission_ar ?? $page?->mission_en) : ($page?->mission_en ?? $page?->mission_ar);
@endphp

@if($page && ($vision || $mission))
<section class="relative bg-[#060f0f] overflow-hidden">
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#7cd5fe]/40 to-transparent"></div>
    <div class="absolute inset-0 pointer-events-none"
         style="background: radial-gradient(ellipse at 50% 100%, rgba(124,213,254,0.06), transparent 60%);"></div>

    <div class="mx-auto max-w-6xl px-4 py-20 lg:py-28">
        <div class="mb-14 text-center">
            <span class="inline-flex items-center gap-2 rounded-full border border-[#7cd5fe]/30 bg-[#7cd5fe]/10 px-5 py-1.5">
                <span class="h-1.5 w-1.5 rounded-full bg-[#7cd5fe] animate-pulse"></span>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#7cd5fe]">
                    {{ $locale === 'ar' ? 'رؤيتنا ورسالتنا' : 'Vision & Mission' }}
                </span>
            </span>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            @foreach([
                ['text' => $vision,  'title_en' => 'Our Vision',  'title_ar' => 'رؤيتنا',  'icon' => 'M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z M15 12a3 3 0 11-6 0 3 3 0 016 0z', 'color' => '#7cd5fe'],
                ['text' => $mission, 'title_en' => 'Our Mission', 'title_ar' => 'رسالتنا', 'icon' => 'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z',                                                                                                                                                                                                                                                      'color' => '#7cd5fe'],
            ] as $card)
                @if($card['text'])
                    <div class="group relative overflow-hidden rounded-3xl border border-white/10
                                 bg-white/4 p-8 backdrop-blur-sm
                                 hover:border-[#7cd5fe]/30 transition-all duration-400"
                         style="{{ $locale === 'ar' ? 'direction: rtl;' : '' }}">
                        {{-- Top accent bar --}}
                        <div class="absolute inset-x-0 top-0 h-[2px]"
                             style="background: linear-gradient(90deg, {{ $card['color'] }}, {{ $card['color'] }}44);"></div>
                        {{-- BG glow --}}
                        <div class="absolute -bottom-16 -right-16 w-48 h-48 rounded-full opacity-0
                                     group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"
                             style="background: radial-gradient(circle, {{ $card['color'] }}10, transparent 70%);"></div>

                        <div class="mb-5 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-[#7cd5fe]/12">
                            <svg class="h-6 w-6 text-[#7cd5fe]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}"/>
                            </svg>
                        </div>
                        <h3 class="mb-4 text-xl font-black text-white">
                            {{ $locale === 'ar' ? $card['title_ar'] : $card['title_en'] }}
                        </h3>
                        <p class="text-sm leading-[1.95] text-gray-400">
                            {!! nl2br(e($card['text'])) !!}
                        </p>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============================================================ --}}
{{-- CORE VALUES --}}
{{-- ============================================================ --}}
@if($page && !empty($page->values))
<section class="relative bg-white overflow-hidden">
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#7cd5fe]/30 to-transparent"></div>

    <div class="mx-auto max-w-6xl px-4 py-20 lg:py-28">
        <div class="mb-16 text-center">
            <span class="inline-flex items-center gap-2 rounded-full border border-[#7cd5fe]/20 bg-[#7cd5fe]/8 px-5 py-1.5 mb-4">
                <span class="h-1.5 w-1.5 rounded-full bg-[#7cd5fe] animate-pulse"></span>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#7cd5fe]">
                    {{ $locale === 'ar' ? 'قيمنا الأساسية' : 'Core Values' }}
                </span>
            </span>
            <h2 class="mt-3 text-3xl font-black text-[#060f0f] sm:text-4xl">
                {{ $locale === 'ar' ? 'ما يحركنا للأمام' : 'What Drives Us Forward' }}
            </h2>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($page->values as $i => $value)
                @php
                    $valLabel = $locale === 'ar'
                        ? ($value['label_ar'] ?? $value['label_en'] ?? '')
                        : ($value['label_en'] ?? $value['label_ar'] ?? '');
                    $valDesc  = $locale === 'ar'
                        ? ($value['description_ar'] ?? $value['description_en'] ?? '')
                        : ($value['description_en'] ?? $value['description_ar'] ?? '');
                @endphp
                <div class="group relative overflow-hidden rounded-3xl border border-[#7cd5fe]/10
                             bg-white p-8 shadow-sm
                             hover:border-[#7cd5fe]/35 hover:shadow-xl hover:-translate-y-1
                             transition-all duration-300"
                     style="{{ $locale === 'ar' ? 'direction: rtl;' : '' }}">
                    {{-- Number --}}
                    <span class="absolute top-6 right-6 text-4xl font-black text-[#7cd5fe]/8 select-none">
                        {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                    </span>

                    @if(!empty($value['icon']))
                        <div class="mb-5 h-14 w-14 overflow-hidden rounded-2xl bg-[#7cd5fe]/10 p-3">
                            <img src="{{ asset('storage/' . $value['icon']) }}" alt="{{ $valLabel }}" loading="lazy" class="h-full w-full object-contain">
                        </div>
                    @else
                        <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-[#7cd5fe]/10">
                            <span class="text-2xl text-[#7cd5fe]">✦</span>
                        </div>
                    @endif

                    <h4 class="text-base font-black text-[#060f0f] group-hover:text-[#1a6b7a] transition-colors">
                        {{ $valLabel }}
                    </h4>
                    @if($valDesc)
                        <p class="mt-2 text-sm leading-relaxed text-gray-500">{{ $valDesc }}</p>
                    @endif

                    {{-- Bottom accent --}}
                    <div class="absolute bottom-0 inset-x-0 h-[2px] scale-x-0 group-hover:scale-x-100
                                 origin-left transition-transform duration-400 rounded-b-3xl"
                         style="background: linear-gradient(90deg, #7cd5fe, transparent);"></div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============================================================ --}}
{{-- SERVICE & WARRANTY --}}
{{-- ============================================================ --}}
@php
    $serviceIntro = $locale === 'ar'
        ? ($page?->service_intro_block_ar    ?? $page?->service_intro_block_en)
        : ($page?->service_intro_block_en    ?? $page?->service_intro_block_ar);
    $serviceAdv   = $locale === 'ar'
        ? ($page?->service_advantages_block_ar ?? $page?->service_advantages_block_en)
        : ($page?->service_advantages_block_en ?? $page?->service_advantages_block_ar);
@endphp

@if($page && ($serviceIntro || $serviceAdv))
<section class="relative bg-[#060f0f] overflow-hidden">
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#7cd5fe]/40 to-transparent"></div>

    <div class="mx-auto max-w-6xl px-4 py-20 lg:py-28">
        <div class="mb-14 text-center">
            <span class="inline-flex items-center gap-2 rounded-full border border-[#7cd5fe]/30 bg-[#7cd5fe]/10 px-5 py-1.5">
                <span class="h-1.5 w-1.5 rounded-full bg-[#7cd5fe] animate-pulse"></span>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#7cd5fe]">
                    {{ $locale === 'ar' ? 'الخدمة والدعم' : 'Service & Support' }}
                </span>
            </span>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            @foreach([
                ['text' => $serviceIntro, 'title_en' => 'Service Overview', 'title_ar' => 'نظرة عامة على الخدمة', 'icon' => 'M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z'],
                ['text' => $serviceAdv,   'title_en' => 'Our Advantages',   'title_ar' => 'مميزاتنا',             'icon' => 'M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z'],
            ] as $card)
                @if($card['text'])
                    <div class="relative overflow-hidden rounded-3xl border border-white/10 bg-white/4 p-8 backdrop-blur-sm
                                 hover:border-[#7cd5fe]/25 transition-all duration-300"
                         style="{{ $locale === 'ar' ? 'direction: rtl;' : '' }}">
                        <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-[#7cd5fe]/10">
                            <svg class="h-6 w-6 text-[#7cd5fe]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}"/>
                            </svg>
                        </div>
                        <h3 class="mb-4 text-lg font-black text-white">
                            {{ $locale === 'ar' ? $card['title_ar'] : $card['title_en'] }}
                        </h3>
                        <div class="text-sm leading-[1.95] text-gray-400">
                            {!! nl2br(e($card['text'])) !!}
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============================================================ --}}
{{-- DOWNLOADS / CTA --}}
{{-- ============================================================ --}}
@if($page && ($page->whatsapp_pdf_1 || $page->whatsapp_pdf_2))
<section class="relative overflow-hidden bg-[#060f0f]">
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#7cd5fe]/30 to-transparent"></div>

    {{-- Glow --}}
    <div class="absolute inset-0 pointer-events-none"
         style="background: radial-gradient(ellipse at 50% 0%, rgba(124,213,254,0.1), transparent 60%);"></div>

    <div class="relative mx-auto max-w-4xl px-4 py-20 lg:py-28 text-center">
        <span class="inline-flex items-center gap-2 rounded-full border border-[#7cd5fe]/30 bg-[#7cd5fe]/10 px-5 py-1.5 mb-6">
            <span class="h-1.5 w-1.5 rounded-full bg-[#7cd5fe] animate-pulse"></span>
            <span class="text-[11px] font-bold uppercase tracking-widest text-[#7cd5fe]">
                {{ $locale === 'ar' ? 'الموارد' : 'Resources' }}
            </span>
        </span>

        <h2 class="text-3xl md:text-4xl font-black text-white mb-4">
            {{ $locale === 'ar' ? 'كتالوجات وملفات الشركة' : 'Company Catalogs & Documents' }}
        </h2>
        <p class="text-gray-400 max-w-xl mx-auto mb-12 text-sm leading-relaxed">
            {{ $locale === 'ar'
                ? 'تحميل الكتيبات التعريفية والملفات التعريفية للشركة ومنتجاتها'
                : 'Download our brochures and company profile documents' }}
        </p>

        <div class="flex flex-wrap items-center justify-center gap-4">
            @if($page->whatsapp_pdf_1)
                <a href="{{ asset('storage/' . $page->whatsapp_pdf_1) }}"
                   class="group inline-flex items-center gap-3 rounded-2xl bg-[#7cd5fe]
                          px-8 py-4 text-sm font-black text-[#060f0f]
                          shadow-[0_8px_30px_rgba(124,213,254,0.35)]
                          transition-all duration-300 hover:-translate-y-1
                          hover:shadow-[0_14px_40px_rgba(124,213,254,0.5)]
                          active:translate-y-0"
                   target="_blank" download>
                    <svg class="h-4 w-4 group-hover:translate-y-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    {{ $page->whatsapp_pdf_1_label_en ?? ($locale === 'ar' ? 'تحميل بروفايل الشركة' : 'Download Company Profile') }}
                </a>
            @endif

            @if($page->whatsapp_pdf_2)
                <a href="{{ asset('storage/' . $page->whatsapp_pdf_2) }}"
                   class="inline-flex items-center gap-3 rounded-2xl border-2 border-white/20
                          bg-white/8 px-8 py-4 text-sm font-black text-white backdrop-blur-md
                          transition-all duration-300 hover:border-[#7cd5fe]/50 hover:bg-white/15
                          hover:-translate-y-1"
                   target="_blank" download>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    {{ $page->whatsapp_pdf_2_label_en ?? ($locale === 'ar' ? 'تحميل كتالوج المنتجات' : 'Download Product Catalog') }}
                </a>
            @endif
        </div>
    </div>
</section>
@endif

@endsection

{{-- ============================================================ --}}
{{-- STYLES & ANIMATIONS --}}
{{-- ============================================================ --}}
@push('styles')
<style>
/* ── Marquee ── */
@keyframes brands-marquee {
    0%   { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
.animate-brands-marquee {
    animation: brands-marquee 80s linear infinite;
}

/* ── Floating dots in Hero ── */
@keyframes float-dot {
    0%, 100% { transform: translateY(0px) scale(1);   opacity: 0.3; }
    50%       { transform: translateY(-20px) scale(1.4); opacity: 0.7; }
}
.animate-float-dot { animation: float-dot ease-in-out infinite; }

/* ── Scroll indicator ── */
@keyframes bounce-slow {
    0%, 100% { transform: translateX(-50%) translateY(0); }
    50%       { transform: translateX(-50%) translateY(6px); }
}
.animate-bounce-slow { animation: bounce-slow 2s ease-in-out infinite; }

/* ── Hero title reveal ── */
@keyframes title-reveal {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}
.hero-title-reveal {
    animation: title-reveal 0.9s ease-out both;
    animation-delay: 0.2s;
}

/* ── Hover scale util ── */
.group-hover\/card\:scale-108:hover { transform: scale(1.08); }
</style>
@endpush
