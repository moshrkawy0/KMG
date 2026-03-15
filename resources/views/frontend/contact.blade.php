@extends('layouts.app')

@php
    $locale = app()->getLocale();

    $companyName = $locale === 'ar'
        ? ($contact->company_name_ar ?: $contact->company_name_en ?: $contact->company_name)
        : ($contact->company_name_en ?: $contact->company_name_ar ?: $contact->company_name);

    $address = $locale === 'ar'
        ? ($contact->address_ar ?: $contact->address_en ?: $contact->location_text)
        : ($contact->address_en ?: $contact->address_ar ?: $contact->location_text);
@endphp

@section('title', $locale === 'ar' ? 'اتصل بنا' : 'Contact Us')

@section('content')
    {{-- =========================
         HERO (فوق لوحده)
       ========================== --}}
    <section
        class="relative overflow-hidden bg-gradient-to-br from-slate-50 via-white to-primary-50/40"
        style="min-height: 70vh;"
    >
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute -right-40 -top-40 h-[600px] w-[600px] rounded-full bg-primary-100/40 blur-3xl"></div>
            <div class="absolute -bottom-20 -left-20 h-80 w-80 rounded-full bg-primary-200/25 blur-3xl"></div>
            <div class="absolute inset-0 opacity-[0.03]"
                 style="
                    background-image:
                        linear-gradient(0deg, #000 1px, transparent 1px),
                        linear-gradient(90deg, #000 1px, transparent 1px);
                    background-size: 40px 40px;
                 ">
            </div>
            <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-primary-300/40 to-transparent"></div>
        </div>

        <div class="relative mx-auto w-full max-w-6xl px-4 py-16 lg:py-20" style="{{ $locale === 'ar' ? 'direction: rtl;' : '' }}">
            <div class="flex flex-col gap-10 lg:flex-row lg:items-center {{ $locale === 'ar' ? 'lg:flex-row-reverse justify-between' : 'justify-between' }}">
                {{-- Left text --}}
                <div class="flex-1 space-y-5 {{ $locale === 'ar' ? 'text-right' : '' }}">
                    <div class="inline-flex items-center gap-2.5 rounded-full border border-primary-200 bg-white px-5 py-2 shadow-sm">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-primary-400 opacity-60"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-primary-500"></span>
                        </span>
                        <span class="text-[11px] font-bold uppercase tracking-[0.25em] text-primary-700">
                            {{ $locale === 'ar' ? 'تواصل معنا' : 'Get in touch' }}
                        </span>
                    </div>

                    <h1 class="text-4xl font-extrabold leading-[1.1] tracking-tight text-slate-900 sm:text-5xl lg:text-[3.2rem]">
                        {{ $locale === 'ar' ? 'نحن هنا لدعم مشروعك' : 'We are here to support your operation' }}
                    </h1>

                    <div class="flex items-center gap-3 {{ $locale === 'ar' ? 'flex-row-reverse justify-end' : '' }}">
                        <div class="h-1 w-16 rounded-full bg-primary-500"></div>
                        <div class="h-1 w-8 rounded-full bg-primary-300"></div>
                        <div class="h-1 w-3 rounded-full bg-primary-200"></div>
                    </div>

                    <p class="max-w-xl text-[1.05rem] leading-[1.9] text-slate-500 {{ $locale === 'ar' ? 'ml-auto' : '' }}">
                        @php
                            $intro = $locale === 'ar'
                                ? 'سواء كنت تدير مزرعة، مصنع، أو أسطول معدات، فريق MKG جاهز يجاوب على استفساراتك ويساعدك في اختيار الحل المناسب.'
                                : 'Whether you run a farm, factory, or machinery fleet, our MKG team is ready to answer your questions and help you choose the right solution.';
                        @endphp
                        {!! nl2br(e($intro)) !!}
                    </p>

                    {{-- Main contact actions --}}
                    <div class="flex flex-wrap items-center gap-3 {{ $locale === 'ar' ? 'justify-end' : '' }}">
                        @if($contact->whatsapp)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->whatsapp) }}"
                               target="_blank"
                               class="group inline-flex items-center gap-3 rounded-2xl bg-primary-500 px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-primary-400/25 transition-all duration-200 hover:-translate-y-0.5 hover:bg-primary-400 active:translate-y-0">
                                <svg class="h-4 w-4 group-hover:translate-y-0.5 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"></path>
                                </svg>
                                <span>
                                    {{ $locale === 'ar' ? 'تواصل عبر واتساب' : 'Chat on WhatsApp' }}
                                </span>
                            </a>
                        @endif

                        @if($contact->email)
                            <a href="mailto:{{ $contact->email }}"
                               class="inline-flex items-center gap-3 rounded-2xl border-2 border-primary-200 bg-white px-6 py-3.5 text-sm font-bold text-primary-600 shadow-sm transition hover:border-primary-400 hover:bg-primary-50">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <span>
                                    {{ $locale === 'ar' ? 'راسل فريق المبيعات' : 'Email sales team' }}
                                </span>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Right card --}}
                <div class="flex-1 {{ $locale === 'ar' ? 'order-first lg:order-none' : '' }}">
                    <div class="relative overflow-hidden rounded-3xl border border-slate-100 bg-white p-6 shadow-lg">
                        <div class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-primary-500 to-primary-300"></div>
                        <div class="space-y-4 {{ $locale === 'ar' ? 'text-right' : '' }}">
                            @if($companyName)
                                <h2 class="text-lg font-black text-slate-900">
                                    {{ $companyName }}
                                </h2>
                            @endif

                            <p class="text-sm leading-relaxed text-slate-500">
                                @if($locale === 'ar')
                                    مركز عمليات وخدمة لجرارات ومعدات MKG مع دعم فني وقطع غيار تغطي مصر والشرق الأوسط.
                                @else
                                    Operational and service hub for MKG tractors and machinery with technical support and spare parts coverage across Egypt and the Middle East.
                                @endif
                            </p>

                            <div class="mt-3 space-y-2 border-t border-slate-100 pt-3 text-xs text-slate-600">
                                @if($contact->phone)
                                    <div class="flex items-center gap-2 {{ $locale === 'ar' ? 'flex-row-reverse text-right' : '' }}">
                                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-primary-50 text-primary-500">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.69l1.5 4.5a1 1 0 01-.51 1.22L9.5 10.5a11.05 11.05 0 005 5l1.09-1.7a1 1 0 011.22-.51l4.5 1.5a1 1 0 01.69.95V19a2 2 0 01-2 2h-1C9.72 21 3 14.28 3 6V5z" />
                                            </svg>
                                        </span>
                                        <span>
                                            {{ $contact->phone }}
                                        </span>
                                    </div>
                                @endif

                                @if($address)
                                    <div class="flex items-center gap-2 {{ $locale === 'ar' ? 'flex-row-reverse text-right' : '' }}">
                                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-primary-50 text-primary-500">
                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M12 2.25c-3.314 0-6 2.686-6 6 0 4.5 6 13.5 6 13.5s6-9 6-13.5c0-3.314-2.686-6-6-6z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M12 10.5a2.25 2.25 0 100-4.5 2.25 2.25 0 000 4.5z" />
                                            </svg>
                                        </span>
                                        <span>
                                            {{ $address }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- =========================
         MAP (سكشن مستقل بعرض كامل)
       ========================== --}}
    <section class="bg-white py-10">
        <div class="mx-auto w-full max-w-6xl px-4" style="{{ $locale === 'ar' ? 'direction: rtl;' : '' }}">
            <div class="mb-4 {{ $locale === 'ar' ? 'text-right' : '' }}">
                <h2 class="text-xl font-black text-slate-900">
                    {{ $locale === 'ar' ? 'موقعنا على الخريطة' : 'Our location on the map' }}
                </h2>
            </div>

            <div class="overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-md">
                @if($contact->latitude && $contact->longitude)
                    @php
                        $lat = $contact->latitude;
                        $lng = $contact->longitude;
                        $mapUrl = "https://www.google.com/maps?q={$lat},{$lng}&hl=en&z=15&output=embed";
                    @endphp
                    <div class="relative w-full" style="padding-bottom: 55%;">
                        <iframe
                            src="{{ $mapUrl }}"
                            class="absolute inset-0 h-full w-full"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        ></iframe>
                    </div>
                @elseif($contact->location_link)
                    <div class="flex h-64 flex-col items-center justify-center gap-3 text-sm text-slate-500 px-6 text-center">
                        <p>
                            {{ $locale === 'ar'
                                ? 'افتح موقعنا مباشرة على خرائط جوجل من هنا:'
                                : 'Open our location directly in Google Maps:' }}
                        </p>

                        <a href="{{ $contact->location_link }}" target="_blank"
                           class="inline-flex items-center gap-2 text-sm font-semibold text-primary-600 hover:text-primary-700">
                            {{ $locale === 'ar' ? 'افتح الخريطة على Google Maps' : 'Open in Google Maps' }}
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M13.5 4.5H19.5M19.5 4.5V10.5M19.5 4.5L10.5 13.5M9 6.75H6.75A2.25 2.25 0 004.5 9v8.25A2.25 2.25 0 006.75 19.5H15a2.25 2.25 0 002.25-2.25V15" />
                            </svg>
                        </a>
                    </div>
                @else
                    <div class="flex h-64 items-center justify-center text-sm text-slate-400">
                        {{ $locale === 'ar' ? 'لم يتم إضافة خريطة بعد.' : 'Map has not been added yet.' }}
                    </div>
                @endif
            </div>
        </div>
    </section>
{{-- =========================
     DIRECT CHANNELS (سكشن مستقل)
   ========================== --}}
<section class="bg-slate-50 py-12">
    <div class="mx-auto w-full max-w-6xl px-4" style="{{ $locale === 'ar' ? 'direction: rtl;' : '' }}">

        <div class="mb-6 {{ $locale === 'ar' ? 'text-right' : '' }}">
            <h2 class="text-xl font-black text-slate-900">
                {{ $locale === 'ar' ? 'طرق التواصل المباشرة' : 'Direct contact channels' }}
            </h2>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                @if($locale === 'ar')
                    اختر الطريقة الأنسب للتواصل مع فريق MKG، سواء عبر الهاتف، البريد الإلكتروني أو واتساب.
                @else
                    Choose the most convenient way to reach our MKG team, whether by phone, email, or WhatsApp.
                @endif
            </p>
        </div>

        {{-- Grid عمودين: cards يسار + صورة يمين --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-stretch">

            {{-- العمود الأيسر: الـ cards --}}
            <div class="space-y-3">

                @if($contact->phone)
                    <div class="group flex items-center gap-3 rounded-2xl border border-slate-100 bg-white px-4 py-3 shadow-sm hover:border-primary-200 hover:bg-primary-50/40 transition-all {{ $locale === 'ar' ? 'flex-row-reverse text-right' : '' }}">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary-50 text-primary-500">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.69l1.5 4.5a1 1 0 01-.51 1.22L9.5 10.5a11.05 11.05 0 005 5l1.09-1.7a1 1 0 011.22-.51l4.5 1.5a1 1 0 01.69.95V19a2 2 0 01-2 2h-1C9.72 21 3 14.28 3 6V5z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                {{ $locale === 'ar' ? 'الهاتف' : 'Phone' }}
                            </p>
                            <a href="tel:{{ $contact->phone }}" class="text-sm font-bold text-slate-800">
                                {{ $contact->phone }}
                            </a>
                        </div>
                    </div>
                @endif

                @if($contact->whatsapp)
                    <div class="group flex items-center gap-3 rounded-2xl border border-slate-100 bg-white px-4 py-3 shadow-sm hover:border-[#25D366]/60 hover:bg-[#25D366]/5 transition-all {{ $locale === 'ar' ? 'flex-row-reverse text-right' : '' }}">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#25D366]/10 text-[#25D366]">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                WhatsApp
                            </p>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->whatsapp) }}"
                               target="_blank"
                               class="text-sm font-bold text-slate-800">
                                {{ $contact->whatsapp }}
                            </a>
                        </div>
                    </div>
                @endif

                @if($contact->email)
                    <div class="group flex items-center gap-3 rounded-2xl border border-slate-100 bg-white px-4 py-3 shadow-sm hover:border-primary-200 hover:bg-primary-50/40 transition-all {{ $locale === 'ar' ? 'flex-row-reverse text-right' : '' }}">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary-50 text-primary-500">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Email
                            </p>
                            <a href="mailto:{{ $contact->email }}" class="text-sm font-bold text-slate-800">
                                {{ $contact->email }}
                            </a>
                        </div>
                    </div>
                @endif

            </div>

            {{-- ✅ العمود الأيمن: الصورة الكبيرة --}}
            @if($contact->section_image)
                <div class="flex items-center justify-center">
                    <img
                        src="{{ Storage::url($contact->section_image) }}"
                        alt=""
                        class="w-full object-cover rounded-2xl shadow-sm"
                        style="min-height: 280px; max-height: 400px;"
                    >
                </div>
            @endif

        </div>
    </div>
</section>


    {{-- =========================
         BRANCHES GRID
       ========================== --}}
    @if(isset($branches) && $branches->count())
        <section class="relative bg-dark-500 overflow-hidden py-16">
            <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-primary-400/40 to-transparent"></div>

            <div class="relative mx-auto max-w-6xl px-4" style="{{ $locale === 'ar' ? 'direction: rtl;' : '' }}">
                <div class="mb-10 flex items-center justify-between {{ $locale === 'ar' ? 'flex-row-reverse' : '' }}">
                    <div class="{{ $locale === 'ar' ? 'text-right' : '' }}">
                        <span class="inline-flex items-center gap-2 rounded-full border border-primary-400/30 bg-primary-400/10 px-5 py-1.5 mb-3">
                            <span class="h-1.5 w-1.5 rounded-full bg-primary-400 animate-pulse"></span>
                            <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-primary-300">
                                {{ $locale === 'ar' ? 'فروع MKG' : 'MKG Branch Network' }}
                            </span>
                        </span>
                        <h2 class="mt-1 text-2xl font-extrabold text-white sm:text-3xl">
                            {{ $locale === 'ar' ? 'اختر أقرب فرع لك' : 'Choose the branch closest to you' }}
                        </h2>
                        <p class="mt-3 max-w-xl text-sm leading-relaxed text-slate-300">
                            @if($locale === 'ar')
                                تغطي فروعنا الرئيسية المبيعات، الدعم الفني، وخدمات ما بعد البيع، مع فرق متخصصة لكل قطاع.
                            @else
                                Our main branches cover sales, technical support, and after-sales services with dedicated teams for each segment.
                            @endif
                        </p>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    @foreach($branches as $branch)
                        @php
                            $bName    = $locale === 'ar' ? ($branch->name_ar ?: $branch->name_en) : ($branch->name_en ?: $branch->name_ar);
                            $bCity    = $locale === 'ar' ? ($branch->city_ar ?: $branch->city_en) : ($branch->city_en ?: $branch->city_ar);
                            $bCountry = $locale === 'ar' ? ($branch->country_ar ?: $branch->country_en) : ($branch->country_en ?: $branch->country_ar);
                            $bAddress = $locale === 'ar' ? ($branch->address_ar ?: $branch->address_en) : ($branch->address_en ?: $branch->address_ar);
                        @endphp

                        <div class="group relative overflow-hidden rounded-3xl border border-white/8 bg-white/5 p-6 backdrop-blur-sm hover:border-primary-400/40 hover:bg-white/8 hover:-translate-y-1 transition-all duration-300">
                            <div class="absolute inset-x-0 top-0 h-2 scale-x-0 group-hover:scale-x-100 bg-gradient-to-r from-primary-400 to-transparent {{ $locale === 'ar' ? 'origin-right' : 'origin-left' }} transition-transform duration-300 rounded-t-3xl"></div>

                            <div class="flex flex-col gap-4 {{ $locale === 'ar' ? 'text-right' : '' }}">
                                <div class="flex items-start justify-between {{ $locale === 'ar' ? 'flex-row-reverse' : '' }}">
                                    <div>
                                        <h3 class="text-base font-black text-white">
                                            {{ $bName ?: ($locale === 'ar' ? 'فرع بدون اسم' : 'Unnamed Branch') }}
                                        </h3>
                                        @if($bCity || $bCountry)
                                            <p class="mt-1 text-xs font-semibold text-primary-200 flex items-center gap-1.5 {{ $locale === 'ar' ? 'flex-row-reverse justify-end' : '' }}">
                                                <svg class="h-3.5 w-3.5 flex-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M12 2.25c-3.314 0-6 2.686-6 6 0 4.5 6 13.5 6 13.5s6-9 6-13.5c0-3.314-2.686-6-6-6z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="M12 10.5a2.25 2.25 0 100-4.5 2.25 2.25 0 000 4.5z" />
                                                </svg>
                                                <span>{{ trim($bCity . ' ' . $bCountry) }}</span>
                                            </p>
                                        @endif
                                    </div>

                                    @if($branch->cover_image_path)
                                        <div class="h-12 w-12 overflow-hidden rounded-2xl ring-1 ring-white/20 bg-white/10">
                                            <img src="{{ asset('storage/' . $branch->cover_image_path) }}"
                                                 alt="{{ $bName }}"
                                                 class="h-full w-full object-cover">
                                        </div>
                                    @endif
                                </div>

                                @if($bAddress)
                                    <p class="text-xs leading-relaxed text-slate-300">
                                        {{ $bAddress }}
                                    </p>
                                @endif

                                @if($branch->contacts && $branch->contacts->count())
                                    <div class="mt-1 space-y-2 border-t border-white/10 pt-3">
                                        @foreach($branch->contacts->sortBy('sort_order') as $contactItem)
                                            @php
                                                $icon = match($contactItem->type) {
                                                    'whatsapp' => 'whatsapp',
                                                    'email'    => 'email',
                                                    'fax'      => 'fax',
                                                    default    => 'phone',
                                                };
                                                $label = $contactItem->label ?: match($contactItem->type) {
                                                    'whatsapp' => ($locale === 'ar' ? 'واتساب' : 'WhatsApp'),
                                                    'email'    => ($locale === 'ar' ? 'بريد إلكتروني' : 'Email'),
                                                    'fax'      => 'Fax',
                                                    default    => ($locale === 'ar' ? 'هاتف' : 'Phone'),
                                                };
                                            @endphp

                                            <div class="flex items-center gap-2 text-xs text-slate-200 {{ $locale === 'ar' ? 'flex-row-reverse text-right' : '' }}">
                                                <span class="inline-flex h-7 w-7 items-center justify-center rounded-xl bg-white/10">
                                                    @if($icon === 'phone')
                                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                  d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.69l1.5 4.5a1 1 0 01-.51 1.22L9.5 10.5a11.05 11.05 0 005 5l1.09-1.7a1 1 0 011.22-.51l4.5 1.5a1 1 0 01.69.95V19a2 2 0 01-2 2h-1C9.72 21 3 14.28 3 6V5z" />
                                                        </svg>
                                                    @elseif($icon === 'whatsapp')
                                                        <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"></path>
                                                        </svg>
                                                    @elseif($icon === 'email')
                                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                        </svg>
                                                    @else
                                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                  d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                                        </svg>
                                                    @endif
                                                </span>
                                                <span class="flex flex-col {{ $locale === 'ar' ? 'items-end' : '' }}">
                                                    <span class="font-semibold text-slate-200">{{ $label }}</span>
                                                    <span class="text-[11px] text-slate-400">{{ $contactItem->value }}</span>
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                @if($branch->teamMembers && $branch->teamMembers->count())
                                    <div class="mt-3 border-t border-white/10 pt-3">
                                        <p class="mb-2 text-[11px] font-bold uppercase tracking-[0.18em] text-primary-300">
                                            {{ $locale === 'ar' ? 'فريق الفرع' : 'Branch Team' }}
                                        </p>
                                        <div class="flex flex-wrap gap-2 {{ $locale === 'ar' ? 'justify-end' : '' }}">
                                            @foreach($branch->teamMembers->sortBy('sort_order')->take(3) as $member)
                                                @php
                                                    $mName = $locale === 'ar'
                                                        ? ($member->name_ar ?: $member->name_en)
                                                        : ($member->name_en ?: $member->name_ar);
                                                    $mPos  = $locale === 'ar'
                                                        ? ($member->position_ar ?: $member->position_en)
                                                        : ($member->position_en ?: $member->position_ar);
                                                @endphp
                                                <div class="flex items-center gap-2 rounded-2xl bg-white/5 px-2.5 py-1.5 text-[11px] text-slate-200 {{ $locale === 'ar' ? 'flex-row-reverse' : '' }}">
                                                    @if($member->photo_path)
                                                        <img src="{{ asset('storage/' . $member->photo_path) }}"
                                                             alt="{{ $mName }}"
                                                             class="h-7 w-7 rounded-full object-cover ring-1 ring-white/30">
                                                    @else
                                                        <div class="flex h-7 w-7 items-center justify-center rounded-full bg-primary-500/40 text-[10px] font-bold text-white">
                                                            {{ mb_substr($mName, 0, 1) }}
                                                        </div>
                                                    @endif
                                                    <div class="{{ $locale === 'ar' ? 'text-right' : '' }}">
                                                        <div class="font-semibold leading-tight">{{ $mName }}</div>
                                                        @if($mPos)
                                                            <div class="text-[10px] text-slate-400">{{ $mPos }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
