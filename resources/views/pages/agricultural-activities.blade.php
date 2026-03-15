@extends('layouts.app')

@php
    $locale = app()->getLocale();
@endphp

@section('title', $locale === 'ar' ? 'الأنشطة الزراعية — سوبيك' : 'Agricultural Activities — Sobek')

@push('styles')
<style>
    .cms-content p { margin-bottom: 1.5rem; line-height: 1.8; }
    .cms-content p:last-child { margin-bottom: 0; }
    .cms-content strong { color: #111827; font-weight: 800; }
</style>
@endpush

@section('content')

{{-- HERO --}}
@php
    $heroTitle = $locale === 'ar'
        ? ($page->hero_title_ar ?? $page->hero_title ?? 'الأنشطة الزراعية')
        : ($page->hero_title_en ?? $page->hero_title ?? 'Agricultural Activities');

    $heroSubtitle = $locale === 'ar'
        ? ($page->hero_subtitle_ar ?? $page->hero_subtitle
            ?? 'زراعة مستدامة، واستصلاح أراضٍ، وإنتاج محاصيل عالية الجودة تسهم في دعم الاقتصاد القومي المصري.')
        : ($page->hero_subtitle_en ?? $page->hero_subtitle
            ?? "Sustainable farming, land reclamation, and high-quality crop production contributing to Egypt's national economy.");
@endphp

<section class="relative min-h-[75vh] flex items-center overflow-hidden">
    <div class="absolute inset-0 w-full h-full bg-cover bg-center scale-105"
         style="background-image: url('{{ $page->hero_image ? asset('storage/'.$page->hero_image) : asset('images/agriculture/hero.jpg') }}');">
    </div>

    <div class="absolute inset-0 bg-gradient-to-r from-gray-900/95 via-gray-900/70 to-gray-900/30"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 w-full py-20 mt-10">
        <div class="max-w-4xl">
            <div class="inline-flex items-center gap-4 mb-6">
                <span class="w-12 h-[2px] bg-[#a8d5d5]"></span>
                <span class="text-xs md:text-sm font-bold uppercase tracking-[0.4em] text-[#a8d5d5]">
                    {{ $locale === 'ar' ? 'أنشطتنا' : 'Our Activities' }}
                </span>
            </div>

            <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-[4.5rem] font-black text-white leading-[1.1] tracking-tight drop-shadow-lg mb-6">
                {{ $heroTitle }}
            </h1>

            <p class="text-gray-300 text-lg md:text-xl max-w-2xl leading-relaxed font-light border-l-4 border-[#1B6B6B] pl-4 mb-10">
                {{ $heroSubtitle }}
            </p>

            {{-- WhatsApp & PDFs --}}
            @if($page->whatsapp_number || $page->whatsapp_pdf_1 || $page->whatsapp_pdf_2)
                <div class="flex flex-col sm:flex-row flex-wrap items-start sm:items-center gap-4">
                    <div class="flex flex-wrap items-center gap-4 p-2 rounded-2xl bg-white/5 backdrop-blur-md border border-white/10 w-fit">
                        @if($page->whatsapp_number)
                            @php
                                $wa = ltrim(preg_replace('/[^0-9+]/', '', $page->whatsapp_number), '+');
                            @endphp
                            <a href="https://wa.me/{{ $wa }}" target="_blank"
                               class="group relative inline-flex items-center gap-3 px-6 py-3.5 rounded-xl bg-[#25D366] hover:bg-[#1fa851] text-white text-sm font-bold transition-all duration-300 shadow-[0_0_20px_rgba(37,211,102,0.3)] hover:shadow-[0_0_30px_rgba(37,211,102,0.5)] hover:-translate-y-1">
                                <svg class="w-5 h-5 group-hover:animate-bounce" viewBox="0 0 32 32" fill="currentColor">
                                    <path d="M16.01 5.003c-5.52 0-10.01 4.49-10.01 10.01 0 1.77.47 3.49 1.36 5.01L5 27l7.17-2.33c1.44.79 3.06 1.21 4.84 1.21h.01c5.52 0 10.01-4.49 10.01-10.01 0-2.68-1.04-5.2-2.93-7.08-1.89-1.89-4.41-2.83-7.09-2.83zm5.86 14.39c-.25.7-1.23 1.33-1.71 1.38-.44.04-.98.06-1.59-.1-.37-.1-.84-.27-1.45-.53-2.55-1.1-4.2-3.64-4.33-3.81-.13-.18-1.03-1.37-1.03-2.61 0-1.24.65-1.84.88-2.09.23-.25.51-.31.68-.31.17 0 .34 0 .49.01.16.01.37-.06.58.44.22.53.75 1.83.82 1.96.06.13.09.28.02.46-.07.18-.11.28-.22.43-.11.16-.23.35-.33.47-.11.11-.22.23-.09.45.13.22.58.96 1.25 1.55.86.76 1.58 1 1.8 1.11.22.11.36.09.49-.05.13-.13.56-.65.71-.87.16-.22.3-.18.51-.11.22.07 1.39.66 1.63.78.24.11.4.17.46.27.06.11.06.63-.19 1.33z"/>
                                </svg>
                                <span>{{ $locale === 'ar' ? 'تواصل معنا' : 'Connect with Us' }}</span>
                            </a>
                        @endif

                        @foreach (['1' => $page->whatsapp_pdf_1, '2' => $page->whatsapp_pdf_2] as $key => $pdf)
                            @if($pdf)
                                @php
                                    $labelProp = $locale === 'ar'
                                        ? "whatsapp_pdf_{$key}_label_ar"
                                        : "whatsapp_pdf_{$key}_label_en";

                                    $legacyProp = "whatsapp_pdf_{$key}_label";

                                    $label = $page->$labelProp
                                        ?? $page->$legacyProp
                                        ?? ($locale === 'ar' ? 'ملف النشاط' : 'Activity PDF');
                                @endphp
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
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

<div class="bg-[#f8f6f1] relative z-20">

    {{-- 01 — OVERVIEW --}}
    @php
        $overviewDescription = $locale === 'ar'
            ? ($page->overview_description_ar ?? $page->overview_description)
            : ($page->overview_description_en ?? $page->overview_description);
    @endphp

    <section class="py-24 md:py-32 relative overflow-hidden">
        <div class="absolute top-0 right-10 text-[15rem] font-black text-[#1B6B6B]/5 select-none pointer-events-none leading-none">01</div>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 lg:gap-8 items-center">
                <div class="lg:col-span-6 space-y-8 lg:pr-10">
                    <div>
                        <span class="inline-block px-4 py-1.5 rounded-full bg-[#1B6B6B]/10 text-[#1B6B6B] font-bold tracking-[0.15em] uppercase text-xs mb-6">
                            {{ $locale === 'ar' ? '01 — ركيزة استراتيجية' : '01 — Strategic Pillar' }}
                        </span>
                        <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-gray-900 leading-[1.1] tracking-tight">
                            @if($locale === 'ar')
                                رؤية نحو <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#1B6B6B] to-[#25D366]">الاستدامة</span>
                            @else
                                A Vision for <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#1B6B6B] to-[#25D366]">Sustainability</span>
                            @endif
                        </h2>
                    </div>

                    <div class="cms-content text-gray-600 text-lg md:text-xl font-light">
                        @if($overviewDescription)
                            <p>{{ $overviewDescription }}</p>
                        @else
                            @if($locale === 'ar')
                                <p>تضع الشركة القطاع الزراعي كأحد أهم ركائزها الاستراتيجية لتحقيق التنمية المستدامة ودعم الاقتصاد القومي المصري.</p>
                            @else
                                <p>The Company places significant strategic emphasis on the agricultural sector as a key pillar for achieving sustainable development and supporting the national economy of Egypt.</p>
                            @endif
                        @endif
                    </div>

                    <div class="grid grid-cols-3 gap-8 pt-8 border-t border-gray-200/60 mt-8">
                        <div>
                            <span class="block text-4xl font-black text-[#1B6B6B] mb-1">{{ $page->overview_feddans ?? '900' }}</span>
                            <span class="text-[10px] uppercase tracking-[0.2em] text-gray-500 font-bold">
                                {{ $locale === 'ar' ? 'فدان' : 'Feddans' }}
                            </span>
                        </div>
                        <div>
                            <span class="block text-4xl font-black text-[#1B6B6B] mb-1">{{ $page->overview_project ?? '1.5M' }}</span>
                            <span class="text-[10px] uppercase tracking-[0.2em] text-gray-500 font-bold">
                                {{ $locale === 'ar' ? 'الهدف الكلي' : 'Project Goal' }}
                            </span>
                        </div>
                        <div>
                            <span class="block text-4xl font-black text-[#1B6B6B] mb-1">{{ $page->overview_since ?? '2022' }}</span>
                            <span class="text-[10px] uppercase tracking-[0.2em] text-gray-500 font-bold">
                                {{ $locale === 'ar' ? 'سنة التوسع' : 'Expansion Year' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 relative">
                    <div class="absolute -inset-4 bg-[#a8d5d5]/20 rounded-[3rem] transform -rotate-3"></div>
                    <div class="relative rounded-tr-[4rem] rounded-bl-[4rem] rounded-tl-xl rounded-br-xl overflow-hidden shadow-2xl aspect-[4/5] group">
                        <img src="{{ $page->overview_image ? asset('storage/'.$page->overview_image) : asset('images/agriculture/overview.jpg') }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000 ease-out"/>
                        <div class="absolute bottom-6 left-6 bg-white/90 backdrop-blur-md p-4 rounded-2xl shadow-xl">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-[#1B6B6B]">
                                {{ $locale === 'ar' ? 'الموقع' : 'Location' }}
                            </p>
                            <p class="text-sm font-black text-gray-900">
                                {{ $locale === 'ar' ? 'طريق دشلوت – الفرافرة' : 'Deshlout–Farafra Road' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 02 — PRODUCTION --}}
    @php
        $productionSubtitle = $locale === 'ar'
            ? ($page->production_subtitle_ar ?? $page->production_subtitle)
            : ($page->production_subtitle_en ?? $page->production_subtitle);
    @endphp

    <section class="py-24 md:py-32 bg-white relative">
        <div class="absolute inset-0 opacity-[0.02]" style="background-image: radial-gradient(#1B6B6B 1px, transparent 1px); background-size: 40px 40px;"></div>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-32">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center relative">
                <div class="absolute top-1/2 left-0 -translate-y-1/2 text-[15rem] font-black text-[#f8f6f1] select-none pointer-events-none leading-none z-0">02</div>

                <div class="relative z-10 order-2 lg:order-1">
                    <span class="inline-block px-4 py-1.5 rounded-full bg-[#1B6B6B]/10 text-[#1B6B6B] font-bold tracking-[0.15em] uppercase text-xs mb-6">
                        {{ $locale === 'ar' ? '02 — الإنتاج' : '02 — Production' }}
                    </span>
                    <h2 class="text-3xl md:text-5xl font-black text-gray-900 tracking-tight mb-8">
                        @if($locale === 'ar')
                            ريّ <span class="text-[#1B6B6B]">متطور</span> وإنتاج متنوع
                        @else
                            Advanced <span class="text-[#1B6B6B]">Irrigation</span> & Production
                        @endif
                    </h2>
                    <div class="cms-content text-gray-600 text-lg font-light leading-relaxed">
                        {{ $productionSubtitle ?? ($locale === 'ar'
                            ? 'مجموعة متنوعة من المحاصيل والأشجار المثمرة باستخدام تقنيات حديثة وأنظمة ري متطورة وبرامج إدارة مزرعية احترافية.'
                            : 'A diverse range of crops and fruit-bearing trees using advanced techniques, modern irrigation systems, and best-practice farm management programs.') }}
                    </div>
                </div>

                <div class="relative z-10 order-1 lg:order-2 group">
                    <div class="absolute -inset-4 bg-[#1B6B6B]/5 rounded-[3rem] transform rotate-3"></div>
                    <div class="relative rounded-[2.5rem] overflow-hidden shadow-2xl h-[450px]">
                        <img
                            src="{{ $page->production_image
                                    ? asset('storage/'.$page->production_image)
                                    : asset('images/agriculture/production.jpg') }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                            alt="Production">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 03 — NATIONAL DEVELOPMENT --}}
    @php
        $nationalDescription = $locale === 'ar'
            ? ($page->national_description_ar ?? $page->national_description)
            : ($page->national_description_en ?? $page->national_description);
    @endphp

    <section class="py-24 md:py-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
                <div class="lg:col-span-6 relative">
                    <div class="absolute -inset-4 bg-[#a8d5d5]/20 rounded-[3rem] transform -rotate-3"></div>
                    <div class="relative rounded-tr-[4rem] rounded-bl-[4rem] rounded-tl-xl rounded-br-xl overflow-hidden shadow-2xl aspect-[4/3] group">
                        <img src="{{ $page->national_image ? asset('storage/'.$page->national_image) : asset('images/agriculture/national-project.jpg') }}"
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000"/>
                    </div>
                </div>

                <div class="lg:col-span-6 lg:pl-10 relative">
                    <div class="absolute top-0 right-0 text-[15rem] font-black text-white select-none pointer-events-none leading-none z-0">03</div>
                    <div class="relative z-10">
                        <span class="inline-block px-4 py-1.5 rounded-full bg-[#1B6B6B]/10 text-[#1B6B6B] font-bold tracking-[0.15em] uppercase text-xs mb-6">
                            {{ $locale === 'ar' ? '03 — التوسع' : '03 — Growth' }}
                        </span>
                        <h2 class="text-3xl md:text-5xl font-black text-gray-900 tracking-tight mb-8">
                            @if($locale === 'ar')
                                مشروع <span class="text-[#1B6B6B]">التوسع</span> القومي
                            @else
                                National <span class="text-[#1B6B6B]">Expansion</span> Project
                            @endif
                        </h2>
                        <p class="text-gray-600 text-lg font-light mb-8">
                            {{ $nationalDescription ?? ($locale === 'ar'
                                ? 'في عام 2022، انضمت الشركة رسمياً لمشروع الاستصلاح القومي في غرب المنيا.'
                                : 'In 2022, the Company officially entered the national reclamation project in West Minya.') }}
                        </p>

                        <div class="space-y-4">
                            @foreach($nationalBullets as $point)
                                @if ($point->is_active)
                                    <div class="flex items-center gap-4 p-4 rounded-2xl bg-white border border-gray-100 shadow-sm transition-all hover:bg-[#1B6B6B]/5">
                                        <div class="w-8 h-8 rounded-full bg-[#1B6B6B]/10 flex items-center justify-center text-[#1B6B6B]">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </div>
                                        <span class="text-gray-700 font-semibold">{{ $point->text }}</span>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 04 — IMPACT --}}
    <section class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-16">
                <div class="max-w-2xl">
                    <span class="inline-block px-4 py-1.5 rounded-full bg-[#1B6B6B]/10 text-[#1B6B6B] font-bold tracking-[0.15em] uppercase text-xs mb-4">
                        {{ $locale === 'ar' ? '04 — الأثر الاقتصادي' : '04 — Economic Impact' }}
                    </span>
                    <h2 class="text-3xl md:text-5xl font-black text-gray-900 tracking-tight">
                        {{ $locale === 'ar' ? 'المساهمة في الاقتصاد القومي' : 'National Economy Contribution' }}
                    </h2>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($contributions as $item)
                    @if ($item->is_active)
                        <div class="group relative bg-[#f8f6f1] p-8 rounded-[2.5rem] overflow-hidden transition-all duration-500 hover:shadow-2xl hover:-translate-y-2 hover:bg-white border border-transparent hover:border-gray-100">
                            <div class="relative z-10">
                                <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-sm group-hover:scale-110 transition-transform">
                                    {{ $item->icon }}
                                </div>
                                <h3 class="text-lg font-black text-gray-900 mb-3 group-hover:text-[#1B6B6B]">
                                    {{ $item->title }}
                                </h3>
                                <p class="text-gray-500 text-sm leading-relaxed font-light">
                                    {{ $item->description }}
                                </p>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    {{-- 05 — VISION --}}
    @php
        $visionQuote = $locale === 'ar'
            ? ($page->vision_quote_ar ?? $page->vision_quote)
            : ($page->vision_quote_en ?? $page->vision_quote);
    @endphp

    <section class="py-24 md:py-32 bg-gray-900 mx-4 sm:mx-8 rounded-[3rem] relative overflow-hidden shadow-2xl mb-24">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-[#1B6B6B] opacity-20 blur-[150px] rounded-full"></div>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10 text-center">
            <span class="inline-block px-4 py-1.5 rounded-full bg-[#a8d5d5]/10 text-[#a8d5d5] font-bold tracking-[0.15em] uppercase text-xs mb-6 border border-[#a8d5d5]/20">
                {{ $locale === 'ar' ? '05 — الرؤية' : '05 — Vision' }}
            </span>
            <h2 class="text-4xl md:text-6xl font-black text-white tracking-tight mb-16">
                {{ $locale === 'ar' ? 'آفاق المستقبل' : 'Future Outlook' }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 text-left mb-20">
                @foreach ($visionItems as $item)
                    @if ($item->is_active)
                        <div class="p-8 rounded-[2rem] bg-white/5 border border-white/10 backdrop-blur-xl hover:bg-white/10 transition-all">
                            <span class="text-2xl font-black text-[#1B6B6B] block mb-4">{{ $item->number }}</span>
                            <h4 class="text-white font-bold mb-3">{{ $item->title }}</h4>
                            <p class="text-white/40 text-sm leading-relaxed">{{ $item->description }}</p>
                        </div>
                    @endif
                @endforeach
            </div>

            <div class="max-w-4xl mx-auto border-t border-white/10 pt-16">
                <span class="text-[#1B6B6B] text-5xl font-serif block mb-6">“</span>
                <p class="text-2xl md:text-3xl font-light text-white/90 italic leading-relaxed">
                    {{ $visionQuote ?? ($locale === 'ar'
                        ? 'ترى الشركة أن الزراعة ليست مجرد نشاط تجاري، بل التزام وطني تجاه نمو الاقتصاد وتحقيق الأمن الغذائي.'
                        : 'The Company views agriculture not merely as a business activity, but as a national commitment to economic growth.') }}
                </p>
            </div>
        </div>
    </section>

</div>

@endsection
