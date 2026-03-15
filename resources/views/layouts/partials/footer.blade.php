@php
    use App\Models\Setting;

    $locale = app()->getLocale();

    // BRANDING & CONTACT
    $footerLogo = Setting::get('footer_logo') ?: Setting::get('header_logo');

    $footerTagline = $locale === 'ar'
        ? (Setting::get('footer_tagline_ar') ?? Setting::get('footer_tagline_en') ?? Setting::get('footer_tagline'))
        : (Setting::get('footer_tagline_en') ?? Setting::get('footer_tagline_ar') ?? Setting::get('footer_tagline'));

    $whatsappNumber = Setting::get('whatsapp_number');

    // COLORS
    $primaryColor   = '#7cd5fe';
    $secondaryColor = '#7cd5fe';
    $accentColor    = '#7cd5fe';

    // Social
    $facebookUrl  = Setting::get('facebook_url')  ?: 'https://www.instagram.com/mkg_vet?igsh=MXVidGVldzFpYWppeQ%3D%3D&utm_source=qr';
    $instagramUrl = Setting::get('instagram_url') ?: 'https://www.instagram.com/mkg_vet?igsh=MXVidGVldzFpYWppeQ%3D%3D&utm_source=qr';
    $linkedinUrl  = Setting::get('linkedin_url')  ?: 'https://www.linkedin.com/company/mkg-veterinary-medicine-trading/';
@endphp

<footer class="relative overflow-hidden bg-[#060f0f] text-gray-300 mt-16">
    {{-- خلفية --}}
    <div class="pointer-events-none absolute inset-0 opacity-[0.06]">
        <div class="absolute inset-0"
             style="background-image: radial-gradient(circle, rgba(124,213,254,0.85) 1px, transparent 1px); background-size: 44px 44px;"></div>
        <div class="absolute top-[-20%] right-[-10%] w-[55vw] h-[55vw]"
             style="background: radial-gradient(circle, rgba(124,213,254,0.25) 0%, transparent 60%);"></div>
    </div>

    {{-- خط علوي --}}
    <div class="relative h-[3px] w-full">
        <div class="absolute inset-0"
             style="background: linear-gradient(90deg, transparent, {{ $accentColor }} 30%, #f5dfa8 50%, {{ $accentColor }} 70%, transparent);"></div>
    </div>

    {{-- شريط CTA --}}
    <div class="relative border-b border-white/10 bg-black/20 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-6 md:px-10 lg:px-14 py-6 flex flex-col md:flex-row items-center gap-4 md:gap-6">
            <div class="flex-1">
                <p class="text-[11px] font-black tracking-[0.3em] uppercase text-[{{ $accentColor }}] mb-1 flex items-center gap-2">
                    <span class="w-6 h-[2px] rounded-full" style="background: {{ $accentColor }}"></span>
                    {{ $locale === 'ar' ? 'فلنبدأ العمل معاً' : "Let’s work together" }}
                </p>
                <p class="text-sm md:text-[15px] text-gray-100 leading-relaxed">
                    @if($locale === 'ar')
                        محتاج مساعدة في اختيار الجرار أو قطع الغيار المناسبة؟ فريقنا جاهز يدعم مشروعك أو مزرعتك في كل خطوة.
                    @else
                        Need help choosing the right tractor or spare parts? Our specialists are ready to support your next operation.
                    @endif
                </p>
            </div>

            {{-- Newsletter (placeholder) --}}
            <form method="POST" action="#"
                  class="w-full md:w-auto flex flex-col sm:flex-row gap-2">
                @csrf
                <input type="email"
                       name="email"
                       placeholder="{{ $locale === 'ar' ? 'أدخل بريدك الإلكتروني' : 'Enter your email' }}"
                       class="flex-1 md:w-64 px-3 py-2.5 rounded-xl bg-white/5 border border-white/15
                              text-xs md:text-sm text-gray-100 placeholder:text-gray-500
                              focus:outline-none focus:border-[{{ $accentColor }}] focus:ring-1 focus:ring-[{{ $accentColor }}]
                              backdrop-blur-sm">
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl
                               text-[11px] font-black uppercase tracking-[0.22em] text-[#0b1b24]
                               transition-all duration-300"
                        style="background: {{ $accentColor }}; box-shadow: 0 8px 24px rgba(124,213,254,0.35);">
                    <span>{{ $locale === 'ar' ? 'اشترك' : 'Subscribe' }}</span>
                    <span class="w-1 h-1 rounded-full bg-[#0b1b24]"></span>
                </button>
            </form>
        </div>
    </div>

    {{-- محتوى الفوتر --}}
    <div class="relative max-w-7xl mx-auto px-6 md:px-10 lg:px-14 pt-12 pb-10">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10 lg:gap-12">
            {{-- Logo & About --}}
            <div class="md:col-span-4 space-y-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    @if($footerLogo)
                        <img src="{{ asset('storage/'.$footerLogo) }}"
                             alt="MKG"
                             class="h-16 md:h-20 object-contain" {{-- مكبر --}}
                             style="max-height: 80px;"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block'">
                    @endif
                    <p class="hidden text-2xl font-black tracking-[0.4em]"
                       style="color: {{ $accentColor }}; display:none;">
                        MKG
                    </p>
                </a>

                @if($footerTagline)
                    <p class="text-[11px] font-medium tracking-[0.22em] uppercase text-gray-400">
                        {{ $footerTagline }}
                    </p>
                @endif

                <p class="text-sm leading-relaxed text-gray-400 max-w-sm">
                    @if($locale === 'ar')
                        حلول جرارات ومعدات صناعية وقطع غيار بدقة عالية، مع دعم يغطي مصر والشرق الأوسط، لضمان استمرارية عمل معداتك بدون توقف.
                    @else
                        Precision-driven agricultural and industrial machinery, parts, and support across Egypt and the Middle East — engineered to keep your operations moving.
                    @endif
                </p>

                {{-- Social + WhatsApp --}}
                <div class="flex flex-wrap items-center gap-2.5 mt-1">
                    @foreach([
                        ['href' => $facebookUrl,  'icon' => 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z'],
                        ['href' => $instagramUrl, 'icon' => 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z'],
                        ['href' => $linkedinUrl,  'icon' => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z'],
                    ] as $social)
                        <a href="{{ $social['href'] }}"
                           target="_blank"
                           class="w-9 h-9 flex items-center justify-center rounded-xl
                                  bg-white/5 border border-white/10
                                  hover:bg-[{{ $accentColor }}]/20 hover:border-[{{ $accentColor }}]/40
                                  text-gray-400 hover:text-[{{ $accentColor }}]
                                  transition-all duration-300">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="{{ $social['icon'] }}"/>
                            </svg>
                        </a>
                    @endforeach

                    @if($whatsappNumber)
                        <a href="https://wa.me/{{ $whatsappNumber }}"
                           target="_blank"
                           class="w-9 h-9 flex items-center justify-center rounded-xl
                                  bg-[#25D366]/10 border border-[#25D366]/40
                                  text-[#25D366] hover:bg-[#25D366]/18
                                  transition-all duration-300">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Quick Links --}}
            <div class="md:col-span-3 md:col-start-6">
                <h4 class="text-white font-black mb-6 uppercase tracking-[0.22em] text-[11px] flex items-center gap-2">
                    <span class="w-7 h-[2px] rounded-full" style="background: {{ $accentColor }}"></span>
                    {{ $locale === 'ar' ? 'روابط سريعة' : 'Quick Links' }}
                </h4>
                <ul class="space-y-2.5 text-sm">
                    @php
                        $quickLinks = $locale === 'ar'
                            ? [
                                ['label' => 'الرئيسية',    'route' => 'home'],
                                ['label' => 'المنتجات',    'route' => 'products.index'],
                                ['label' => 'من نحن',      'route' => 'about-us'],
                                ['label' => 'اتصل بنا',    'route' => 'contact.page'],
                            ]
                            : [
                                ['label' => 'Home',        'route' => 'home'],
                                ['label' => 'Products',    'route' => 'products.index'],
                                ['label' => 'About Us',    'route' => 'about-us'],
                                ['label' => 'Contact Us',  'route' => 'contact.page'],
                            ];
                    @endphp

                    @foreach($quickLinks as $link)
                        <li>
                            <a href="{{ route($link['route']) }}"
                               class="group flex items-center gap-2 text-gray-400 hover:text-[{{ $accentColor }}] transition-all duration-200">
                                <span class="w-0 group-hover:w-3 h-[1.5px] rounded-full transition-all duration-300"
                                      style="background: {{ $accentColor }}"></span>
                                <span class="text-[13px]">{{ $link['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Contact --}}
            <div class="md:col-span-4 md:col-start-9">
                <h4 class="text-white font-black mb-6 uppercase tracking-[0.22em] text-[11px] flex items-center gap-2">
                    <span class="w-7 h-[2px] rounded-full" style="background: {{ $accentColor }}"></span>
                    {{ $locale === 'ar' ? 'التواصل والموقع' : 'Contact & Location' }}
                </h4>
                <ul class="space-y-4 text-sm">
                    @php
                        $contactItems = $locale === 'ar'
                            ? [
                                ['icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'text' => 'info@mkg.ae'],
                                ['icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z', 'text' => '+9710502089250'],
                                ['icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', 'text' => 'القاهرة، مصر'],
                            ]
                            : [
                                ['icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'text' => 'info@mkg.ae'],
                                ['icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z', 'text' => '+9710502089250'],
                                ['icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', 'text' => 'Dubai – Al Ain Road, Blue Wave Tower – Office 52, Dubai, AE'],
                            ];
                    @endphp

                    @foreach($contactItems as $item)
                        <li class="flex items-start gap-3">
                            <div class="mt-0.5 w-8 h-8 rounded-xl bg-[{{ $accentColor }}]/10 border border-[{{ $accentColor }}]/30 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4" style="color: {{ $accentColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="{{ $item['icon'] }}"/>
                                </svg>
                            </div>
                            <span class="text-gray-400 leading-relaxed pt-0.5">
                                {{ $item['text'] }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    {{-- الشريط السفلي --}}
    <div class="relative border-t border-white/10 bg-black/30">
        <div class="max-w-7xl mx-auto px-6 md:px-10 lg:px-14 py-4 flex flex-col md:flex-row items-center justify-between gap-3">
            <p class="text-[11px] text-gray-500">
                © {{ date('Y') }}
                <span class="font-bold" style="color: {{ $accentColor }}">MKG</span>.
                {{ $locale === 'ar' ? 'جميع الحقوق محفوظة.' : 'All rights reserved.' }}
            </p>
            <p class="text-[11px] text-gray-600">
                @if($locale === 'ar')
                @else
                @endif
            </p>
        </div>
    </div>
</footer>
