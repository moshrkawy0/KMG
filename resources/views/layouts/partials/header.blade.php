@php
    use App\Models\Setting;

    $locale = app()->getLocale();
    $isRtl  = $locale === 'ar';

    // BRANDING
    $headerLogo    = Setting::get('header_logo');
    $headerTagline = Setting::get($locale === 'ar' ? 'header_tagline_ar' : 'header_tagline_en');

    // COLORS (تم ضبطها على لون الهوية #7cd5fe)
    $primaryColor       = '#7cd5fe';
    $secondaryColor     = '#7cd5fe';
    $headerBgScrolled   = Setting::get('header_bg_scrolled')  ?: '#ffffff';
    $headerTextScrolled = Setting::get('header_text_scrolled') ?: '#0a1a1a';
    $headerBgDefault    = Setting::get('header_bg_default')   ?: 'transparent';
    $accentColor        = '#7cd5fe';

    // CONTACT
    $whatsappNumber = Setting::get('whatsapp_number');

    // COUNTERS
    $compareCount = count(session()->get('compare', []));
    $cartCount    = count(session()->get('cart',    []));

// NAV LINKS (Home + Products + About Us + Contact Us)
$navLinks = [
    [
        'label' => $locale === 'ar' ? 'الرئيسية' : 'Home',
        'route' => 'home',
        'match' => 'home',
        'icon'  => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
    ],
    [
        'label' => $locale === 'ar' ? 'المنتجات' : 'Products',
        'route' => 'products.index',
        'match' => 'products.*',
        'icon'  => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
    ],
    [
        'label' => $locale === 'ar' ? 'من نحن' : 'About Us',
        'route' => 'about-us',
        'match' => 'about-us',
        'icon'  => 'M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2zm0 4h14M9 16h6',
    ],
    [
        'label' => $locale === 'ar' ? 'اتصل بنا' : 'Contact Us',
        'route' => 'contact.page',   // اسم الراوت الجديد
        'match' => 'contact.page',   // لمطابقة الـ active
        'icon'  => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
    ],
];


    $baseInactiveScrolled = 'text-gray-700 hover:text-gray-900';
    $baseInactiveDefault  = 'text-white hover:text-white/90';
@endphp

<header
    x-data="{
        mobileOpen: false,
        scrolled: false,
        init() {
            const notHome = {{ request()->routeIs('home') ? 'false' : 'true' }};
            if (notHome) {
                this.scrolled = true;
            } else {
                this.scrolled = window.scrollY > 60;
                window.addEventListener(
                    'scroll',
                    () => this.scrolled = window.scrollY > 60,
                    { passive: true }
                );
            }
        }
    }"
    class="fixed top-0 inset-x-0 z-50 transition-all duration-500 ease-in-out border-b"
    :class="scrolled
        ? 'shadow-[0_2px_20px_rgba(0,0,0,0.06)] border-gray-100/80'
        : 'border-transparent'"
    :style="scrolled
        ? 'background: {{ $headerBgScrolled }}; backdrop-filter: blur(18px);'
        : 'background: {{ $headerBgDefault }};'"
>
    {{-- Gradient Bar --}}
    <div class="absolute top-0 inset-x-0 h-[2px] pointer-events-none"
         style="background: linear-gradient(90deg, transparent 0%, {{ $accentColor }} 40%, #f5dfa8 50%, {{ $accentColor }} 60%, transparent 100%); opacity: 0.9;">
    </div>

    <div class="px-6 sm:px-6 lg:px-14">
        <div class="flex items-center justify-between h-[72px] md:h-[84px] lg:h-[90px] {{ $isRtl ? 'flex-row-reverse' : 'flex-row' }}">

{{-- LOGO + TAGLINE --}}
<a href="{{ route('home') }}"
   class="group flex items-center gap-3 flex-shrink-0 {{ $isRtl ? 'flex-row-reverse text-right' : '' }}">
    @if($headerLogo)
        <img src="{{ asset('storage/'.$headerLogo) }}"
             alt="Logo"
             class="transition-all duration-500 object-contain"
             :style="scrolled
                 ? 'height: 110px; filter: drop-shadow(0 2px 8px rgba(0,0,0,0.25));'
                 : 'height: 140px; filter: drop-shadow(0 2px 8px rgba(0,0,0,0.35));'">
    @endif
    @if($headerTagline)
        <div class="hidden sm:block leading-none">
            <p class="text-[9px] font-medium tracking-[0.22em] uppercase mt-0.5 transition-colors duration-500"
               :class="scrolled ? 'text-gray-500' : 'text-white/80'">
                {{ $headerTagline }}
            </p>
        </div>
    @endif
</a>
            {{-- NAV + ACTIONS --}}
            <div class="flex-1">
                <div class="max-w-7xl mx-auto flex items-center {{ $isRtl ? 'flex-row-reverse justify-between' : 'justify-end' }} gap-6">

                    {{-- DESKTOP NAV --}}
                    <nav class="hidden md:flex items-center gap-4 {{ $isRtl ? 'flex-row-reverse' : '' }}">
                        @foreach($navLinks as $link)
                            @php $active = $link['route'] ? request()->routeIs($link['match']) : false; @endphp

                            <a href="{{ route($link['route']) }}"
                               class="px-2.5 py-1.5 text-[11px] font-black uppercase
                                      tracking-[0.26em] transition-colors duration-200"
                               :class="scrolled
                                   ? '{{ $active ? 'text-[#7cd5fe]' : 'text-gray-700 hover:text-gray-900' }}'
                                   : '{{ $active ? 'text-[#7cd5fe]' : 'text-white hover:text-white/90' }}'">
                                {{ $link['label'] }}
                            </a>
                        @endforeach
                    </nav>

                    {{-- RIGHT ACTIONS --}}
                    <div class="flex items-center gap-3 {{ $isRtl ? 'flex-row-reverse' : '' }}">

                 
                        {{-- WhatsApp --}}
                        @if($whatsappNumber)
                            <a href="https://wa.me/{{ $whatsappNumber }}"
                               target="_blank"
                               class="hidden lg:inline-flex items-center gap-2 px-4 py-2 rounded-full
                                      text-[10px] font-black uppercase tracking-[0.22em]
                                      transition-colors duration-300"
                               :class="scrolled
                                   ? 'text-[#1f7ea8] bg-[#7cd5fe33] hover:bg-[#7cd5fe55]'
                                   : 'text-white bg:white/10 hover:bg-white/20'">
                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"/>
                                </svg>
                                WhatsApp
                            </a>
                        @endif

                        {{-- Hamburger --}}
                        <button type="button"
                                @click="mobileOpen = !mobileOpen"
                                class="md:hidden relative w-10 h-10 flex flex-col items-center justify-center
                                       gap-[5px] rounded-full border border-white/40 bg-black/20
                                       transition-all duration-300">
                            <span class="block h-[1.5px] rounded-full transition-all duration-300 origin-center"
                                  :class="[mobileOpen ? 'w-[16px] rotate-45 translate-y-[6.5px]' : 'w-[18px]',
                                           'bg-white']"></span>
                            <span class="block h-[1.5px] rounded-full transition-all duration-300"
                                  :class="[mobileOpen ? 'w-0 opacity-0' : 'w-[14px]', 'bg-white']"></span>
                            <span class="block h-[1.5px] rounded-full transition-all duration-300 origin-center"
                                  :class="[mobileOpen ? 'w-[16px] -rotate-45 -translate-y-[6.5px]' : 'w-[18px]',
                                           'bg-white']"></span>
                        </button>

                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- OVERLAY --}}
    <div x-show="mobileOpen"
         x-cloak
         x-transition:enter="transition duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileOpen = false"
         class="md:hidden fixed inset-0 z-40"
         style="background: rgba(6,15,15,0.5); backdrop-filter: blur(4px); top: 72px;">
    </div>

    {{-- MOBILE MENU: Home + About + Contact --}}
    <div x-show="mobileOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-180"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="md:hidden absolute top-full inset-x-0 z-50"
         style="background: #0d1f1f; border-bottom: 1px solid rgba(124,213,254,0.25);">

        <div class="h-px"
             style="background: linear-gradient(90deg, transparent, rgba(124,213,254,0.5) 50%, transparent);">
        </div>

        <div class="px-4 pt-3 pb-5 space-y-1">
            @foreach($navLinks as $link)
                @php $active = request()->routeIs($link['match']); @endphp
                <a href="{{ route($link['route']) }}"
                   @click="mobileOpen = false"
                   class="flex items-center gap-3.5 px-3.5 py-3 rounded-xl transition-all duration-200 {{ $isRtl ? 'flex-row-reverse text-right' : '' }}"
                   style="{{ $active ? 'background: rgba(124,213,254,0.12);' : '' }}">
                    <svg class="w-4 h-4 flex-shrink-0 {{ $isRtl ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                         style="color: {{ $active ? $accentColor : 'rgba(255,255,255,0.35)' }};">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                              d="{{ $link['icon'] }}"/>
                    </svg>
                    <span class="text-[12px] font-black uppercase tracking-[0.2em]"
                          style="color: {{ $active ? $accentColor : 'rgba(255,255,255,0.7)' }};">
                        {{ $link['label'] }}
                    </span>
                </a>
            @endforeach

            {{-- Language Switcher (Mobile) --}}
            <div class="pt-2 mt-1" style="border-top: 1px solid rgba(255,255,255,0.06);">
                <div class="flex items-center gap-2 px-3.5 pb-2 {{ $isRtl ? 'flex-row-reverse' : '' }}">
                    <a href="{{ route('language.switch', ['locale' => 'en']) }}"
                       @click="mobileOpen = false"
                       class="flex-1 text-center py-2 text-[11px] font-black uppercase tracking-[0.2em] rounded-lg transition-all duration-200
                              {{ $locale === 'en'
                                    ? 'bg-white text-[#0a1a1a]'
                                    : 'bg-[#7cd5fe] text-white/85 hover:text-white' }}">
                        EN
                    </a>
                    <a href="{{ route('language.switch', ['locale' => 'ar']) }}"
                       @click="mobileOpen = false"
                       class="flex-1 text-center py-2 text-[11px] font-black uppercase tracking-[0.2em] rounded-lg transition-all duration-200
                              {{ $locale === 'ar'
                                    ? 'bg-white text-[#0a1a1a]'
                                    : 'bg-[#7cd5fe] text-white/85 hover:text-white' }}">
                        AR
                    </a>
                </div>
            </div>

            {{-- WhatsApp (Mobile) --}}
            @if($whatsappNumber)
                <div class="pt-2" style="border-top: 1px solid rgba(255,255,255,0.05);">
                    <a href="https://wa.me/{{ $whatsappNumber }}"
                       target="_blank"
                       @click="mobileOpen = false"
                       class="flex items-center justify-center gap-2.5 py-3.5 rounded-xl
                              font-black text-[11px] uppercase tracking-[0.22em] text-white
                              transition-opacity duration-200 hover:opacity-90 mt-1"
                       style="background: linear-gradient(135deg, #19a847, #25D366);">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"/>
                        </svg>
                        {{ $locale === 'ar' ? 'تواصل معنا' : 'Chat With Us' }}
                    </a>
                </div>
            @endif

        </div>
    </div>
</header>

@if(!request()->routeIs('home'))
    <div class="h-[72px] md:h-[84px] lg:h-[90px]"></div>
@endif
