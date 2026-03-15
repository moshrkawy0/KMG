@extends('layouts.app')

@php $locale = app()->getLocale(); @endphp

@section('title',
    ($locale === 'ar'
        ? ($product->name_ar ?? $product->name_en)
        : ($product->name_en ?? $product->name_ar))
    . ' — MKG')

@section('content')

@php
    $name        = $locale === 'ar' ? ($product->name_ar ?? $product->name_en) : ($product->name_en ?? $product->name_ar);
    $description = $locale === 'ar' ? ($product->description_ar ?? $product->description_en) : ($product->description_en ?? $product->description_ar);
@endphp

{{-- ============================================================
     BREADCRUMB
============================================================ --}}
<div class="bg-white border-b border-slate-100 shadow-sm"
     style="{{ $locale === 'ar' ? 'direction: rtl;' : '' }}">
    <div class="max-w-6xl mx-auto px-4 py-3">
        <div class="flex items-center gap-2 text-xs font-semibold flex-wrap
                     {{ $locale === 'ar' ? 'flex-row-reverse justify-end' : '' }}">
            <a href="{{ route('home') }}"
               class="text-slate-400 hover:text-primary-500 transition-colors">
                {{ $locale === 'ar' ? 'الرئيسية' : 'Home' }}
            </a>
            <svg class="h-3 w-3 text-slate-300 flex-none {{ $locale === 'ar' ? 'rotate-180' : '' }}"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
            <a href="{{ route('products.index') }}"
               class="text-slate-400 hover:text-primary-500 transition-colors">
                {{ $locale === 'ar' ? 'المنتجات' : 'Products' }}
            </a>
            <svg class="h-3 w-3 text-slate-300 flex-none {{ $locale === 'ar' ? 'rotate-180' : '' }}"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-primary-500 font-black truncate max-w-[200px]">{{ $name }}</span>
        </div>
    </div>
</div>

{{-- ============================================================
     PRODUCT DETAILS
============================================================ --}}
<section class="relative overflow-hidden bg-gradient-to-br from-slate-50 via-white to-primary-50/40 py-14 lg:py-20">

    {{-- Background deco --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -right-40 -top-40 h-[500px] w-[500px] rounded-full bg-primary-100/40 blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 h-72 w-72 rounded-full bg-primary-200/20 blur-3xl"></div>
        <div class="absolute inset-0 opacity-[0.025]"
             style="background-image:
                    linear-gradient(#000 1px, transparent 1px),
                    linear-gradient(90deg, #000 1px, transparent 1px);
                    background-size: 40px 40px;"></div>
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-primary-300/30 to-transparent"></div>
    </div>

    <div class="relative max-w-6xl mx-auto px-4">
        <div class="grid gap-12 lg:grid-cols-2 lg:items-start"
             style="{{ $locale === 'ar' ? 'direction: rtl;' : '' }}"
             x-data="productGallery()">

            {{-- ══════════════════════════════════════
                 LEFT — Gallery
            ══════════════════════════════════════ --}}
            <div class="space-y-4">

                {{-- ✅ Main image — بدون إطار، على الخلفية مباشرة --}}
                <div class="group relative flex items-center justify-center min-h-[550px] lg:min-h-[700px]">
                    @if($product->main_image)
                        <img :src="activeImage"
                             alt="{{ $name }}"
                             class="w-full object-contain transition-all duration-700 group-hover:scale-105
                                    max-h-[700px] drop-shadow-2xl">
                    @else
                        <div class="w-full h-[550px] flex flex-col items-center justify-center">
                            <span class="text-6xl text-primary-200 mb-3">✦</span>
                            <span class="text-xs font-black uppercase tracking-widest text-slate-300">MKG</span>
                        </div>
                    @endif
                </div>

                {{-- Thumbnails --}}
                @php
                    $allImages = collect();
                    if($product->main_image) $allImages->push($product->main_image);
                    if($product->gallery)    $allImages = $allImages->merge($product->gallery);
                @endphp
                @if($allImages->count() > 1)
                    <div class="grid grid-cols-5 gap-2 mt-4">
                        @foreach($allImages as $i => $img)
                            <button @click="setItem(null, '{{ asset('storage/' . $img) }}')"
                                    class="aspect-square overflow-hidden rounded-xl border border-slate-100 bg-white
                                           transition-all duration-200 hover:border-primary-400 hover:ring-2 hover:ring-primary-200
                                           focus:outline-none focus:ring-2 focus:ring-primary-300"
                                    :class="activeImage === '{{ asset('storage/' . $img) }}'
                                        ? 'border-primary-400 ring-2 ring-primary-200 opacity-100'
                                        : 'opacity-60 hover:opacity-100'">
                                <img src="{{ asset('storage/' . $img) }}"
                                     alt="{{ $name }} {{ $i + 1 }}"
                                     loading="lazy"
                                     class="w-full h-full object-contain">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- ══════════════════════════════════════
                 RIGHT — Info
            ══════════════════════════════════════ --}}
            <div class="space-y-8">

                {{-- Category badge --}}
                @if(isset($product->category) && $product->category)
                    @php
                        $catName = $locale === 'ar'
                            ? ($product->category->name_ar ?? $product->category->name_en)
                            : ($product->category->name_en ?? $product->category->name_ar);
                    @endphp
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-primary-200
                                  bg-white px-4 py-1.5 shadow-sm">
                        <span class="h-1.5 w-1.5 rounded-full bg-primary-500"></span>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-primary-700">
                            {{ $catName }}
                        </span>
                    </span>
                @endif

                {{-- Name --}}
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-900 leading-[1.1] tracking-tight sm:text-4xl">
                        {{ $name }}
                    </h1>
                    <div class="mt-4 flex items-center gap-3 {{ $locale === 'ar' ? 'flex-row-reverse' : '' }}">
                        <div class="h-1 w-16 rounded-full bg-primary-500"></div>
                        <div class="h-1 w-8  rounded-full bg-primary-300"></div>
                        <div class="h-1 w-3  rounded-full bg-primary-200"></div>
                    </div>
                </div>

                {{-- Description --}}
                @if($description)
                    <div class="text-[0.95rem] leading-[1.9] text-slate-500
                                border-l-2 border-primary-200 pl-4
                                {{ $locale === 'ar' ? 'border-r-2 border-l-0 pr-4 pl-0' : '' }}">
                        {{ $description }}
                    </div>
                @endif

                {{-- Specifications --}}
                @if($product->specifications)
                    <div>
                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-700 mb-4 flex items-center gap-2
                                    {{ $locale === 'ar' ? 'flex-row-reverse' : '' }}">
                            <span class="h-px flex-1 bg-slate-100"></span>
                            {{ $locale === 'ar' ? 'المواصفات' : 'Specifications' }}
                            <span class="h-px flex-1 bg-slate-100"></span>
                        </h3>
                        <div class="rounded-2xl border border-slate-100 overflow-hidden shadow-sm">
                            @foreach($product->specifications as $i => $spec)
                                @php
                                    $specKey  = $locale === 'ar'
                                        ? ($spec['key_ar'] ?? $spec['key'] ?? $spec['name'] ?? '')
                                        : ($spec['key_en'] ?? $spec['key'] ?? $spec['name'] ?? '');
                                    $specVal  = $spec['value'] ?? '';
                                    $specUnit = $spec['unit'] ?? '';
                                @endphp
                                <div class="flex items-center {{ $locale === 'ar' ? 'flex-row-reverse' : '' }}
                                             {{ $i % 2 === 0 ? 'bg-slate-50' : 'bg-white' }}
                                             px-5 py-3 border-b border-slate-100 last:border-0">
                                    <span class="w-2/5 text-xs font-semibold text-slate-400 {{ $locale === 'ar' ? 'text-right' : '' }}">
                                        {{ $specKey }}
                                    </span>
                                    <span class="w-3/5 text-sm font-bold text-slate-800 {{ $locale === 'ar' ? 'text-right' : '' }}">
                                        {{ $specVal }}
                                        @if($specUnit)
                                            <span class="text-xs font-normal text-slate-400 ml-1">{{ $specUnit }}</span>
                                        @endif
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- ── Variants ── --}}
                @if($product->activeItems->isNotEmpty())
                    <div>
                        <h3 class="text-sm font-black uppercase tracking-widest text-slate-700 mb-4 flex items-center gap-2
                                    {{ $locale === 'ar' ? 'flex-row-reverse' : '' }}">
                            <span class="h-px flex-1 bg-slate-100"></span>
                            {{ $locale === 'ar' ? 'الأنواع المتاحة' : 'Available Variants' }}
                            <span class="text-[10px] normal-case tracking-normal font-semibold text-slate-400">
                                ({{ $product->activeItems->count() }})
                            </span>
                            <span class="h-px flex-1 bg-slate-100"></span>
                        </h3>

                        <div class="space-y-3">
                            @foreach($product->activeItems as $item)
                                @php
                                    $itemName  = $locale === 'ar'
                                        ? ($item->name_ar ?? $item->name_en)
                                        : ($item->name_en ?? $item->name_ar);
                                    $itemImage = $item->image ? asset('storage/' . $item->image) : null;
                                @endphp

                                <div class="group relative rounded-2xl border p-5 cursor-pointer
                                             bg-white transition-all duration-300 overflow-hidden shadow-sm
                                             {{ !$item->in_stock ? 'opacity-60' : '' }}"
                                     style="{{ $locale === 'ar' ? 'direction: rtl;' : '' }}"
                                     @if($itemImage)
                                         @click="setItem({{ $item->id }}, '{{ $itemImage }}')"
                                     @endif
                                     :class="activeItemId === {{ $item->id }}
                                         ? 'border-primary-400 ring-2 ring-primary-200 shadow-md bg-primary-50/50'
                                         : 'border-slate-200 hover:border-primary-300 hover:shadow-md'">

                                    {{-- Top bar --}}
                                    <div class="absolute inset-x-0 top-0 h-[3px] scale-x-0 group-hover:scale-x-100
                                                 bg-gradient-to-r from-primary-400 to-primary-200
                                                 transition-transform duration-300 rounded-t-2xl
                                                 {{ $locale === 'ar' ? 'origin-right' : 'origin-left' }}"
                                         :class="activeItemId === {{ $item->id }} ? '!scale-x-100' : ''"></div>

                                    <div class="flex items-start gap-4 {{ $locale === 'ar' ? 'flex-row-reverse' : '' }}">

                                        {{-- Item thumbnail --}}
                                        @if($item->image)
                                            <div class="flex-none w-16 h-16 rounded-xl overflow-hidden
                                                         border border-slate-100 shadow-sm bg-slate-50">
                                                <img src="{{ asset('storage/' . $item->image) }}"
                                                     alt="{{ $itemName }}"
                                                     loading="lazy"
                                                     class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500">
                                            </div>
                                        @endif

                                        {{-- Info --}}
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-start justify-between gap-3
                                                         {{ $locale === 'ar' ? 'flex-row-reverse' : '' }}">
                                                <div class="min-w-0">
                                                    <h4 class="font-black text-slate-900 leading-snug
                                                                group-hover:text-primary-600 transition-colors truncate">
                                                        {{ $itemName }}
                                                    </h4>

                                                    <div class="flex flex-wrap gap-x-4 gap-y-1 mt-1.5">
                                                        @if($item->sku)
                                                            <p class="text-[11px] text-slate-400">
                                                                SKU: <span class="font-semibold text-slate-500">{{ $item->sku }}</span>
                                                            </p>
                                                        @endif
                                                        @if($item->model_number)
                                                            <p class="text-[11px] text-slate-400">
                                                                Model: <span class="font-semibold text-slate-500">{{ $item->model_number }}</span>
                                                            </p>
                                                        @endif
                                                    </div>

                                                    {{-- Attributes --}}
                                                    @if($item->attributes)
                                                        <div class="flex flex-wrap gap-1.5 mt-2">
                                                            @foreach($item->attributes as $attr)
                                                                <span class="rounded-lg bg-slate-100 px-2.5 py-1
                                                                              text-[11px] font-semibold text-slate-600">
                                                                    {{ $attr['name'] ?? '' }}:
                                                                    <span class="text-slate-800">{{ $attr['value'] ?? '' }}</span>
                                                                </span>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>

                                                {{-- Stock badge --}}
                                                <div class="flex-none">
                                                    <div class="inline-flex items-center gap-1 rounded-full px-2.5 py-1
                                                                 {{ $item->in_stock
                                                                     ? 'bg-green-50 text-green-700'
                                                                     : 'bg-red-50 text-red-600' }}">
                                                        <span class="h-1.5 w-1.5 rounded-full
                                                                      {{ $item->in_stock ? 'bg-green-500' : 'bg-red-500' }}"></span>
                                                        <span class="text-[10px] font-bold">
                                                            {{ $item->in_stock
                                                                ? ($locale === 'ar' ? 'متوفر' : 'In Stock')
                                                                : ($locale === 'ar' ? 'غير متوفر' : 'Out of Stock') }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- WhatsApp / Out of Stock --}}
                                            @if($item->in_stock)
                                                @php
                                                    $wa = \App\Models\Setting::get('whatsapp_number') ?? '971500000000';
                                                @endphp
                                                <div class="mt-4" @click.stop>
                                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $wa) }}?text={{ urlencode(($locale === 'ar' ? 'أريد الاستفسار عن: ' : 'I want to inquire about: ') . $itemName . ' — SKU: ' . $item->sku) }}"
                                                       target="_blank"
                                                       class="inline-flex items-center gap-2 rounded-xl
                                                               bg-primary-400 hover:bg-primary-500
                                                               px-5 py-2.5 text-xs font-black
                                                               uppercase tracking-widest text-white
                                                               shadow-md shadow-primary-400/30
                                                               transition-all duration-200 hover:-translate-y-0.5
                                                               active:scale-[0.97]">
                                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/>
                                                            <path d="M12 0C5.373 0 0 5.373 0 12c0 2.124.558 4.122 1.532 5.859L0 24l6.335-1.612A11.955 11.955 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.817 9.817 0 01-5.007-1.373l-.358-.213-3.76.956.998-3.657-.234-.374A9.82 9.82 0 012.182 12C2.182 6.57 6.57 2.182 12 2.182S21.818 6.57 21.818 12 17.43 21.818 12 21.818z"/>
                                                        </svg>
                                                        {{ $locale === 'ar' ? 'استفسر عبر واتساب' : 'Inquire via WhatsApp' }}
                                                    </a>
                                                </div>
                                            @else
                                                <div class="mt-4">
                                                    <span class="inline-flex items-center gap-2 rounded-xl bg-slate-100
                                                                  px-5 py-2.5 text-xs font-black uppercase tracking-widest
                                                                  text-slate-400 cursor-not-allowed">
                                                        {{ $locale === 'ar' ? 'غير متوفر' : 'Out of Stock' }}
                                                    </span>
                                                </div>
                                            @endif

                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>{{-- end RIGHT --}}
        </div>
    </div>
</section>

{{-- ============================================================
     RELATED PRODUCTS
============================================================ --}}
@if(isset($relatedProducts) && $relatedProducts->isNotEmpty())
<section class="relative py-16 bg-white border-t border-slate-100">
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-primary-200/40 to-transparent"></div>

    <div class="max-w-6xl mx-auto px-4"
         style="{{ $locale === 'ar' ? 'direction: rtl;' : '' }}">

        <div class="mb-10 flex items-center justify-between
                     {{ $locale === 'ar' ? 'flex-row-reverse' : '' }}">
            <div>
                <span class="text-[11px] font-black uppercase tracking-[0.3em] text-primary-500 block mb-2">
                    {{ $locale === 'ar' ? 'قد يعجبك أيضاً' : 'You may also like' }}
                </span>
                <h2 class="text-2xl font-extrabold text-slate-900">
                    {{ $locale === 'ar' ? 'منتجات ذات صلة' : 'Related Products' }}
                </h2>
            </div>
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white
                       px-5 py-2.5 text-xs font-bold text-slate-600 shadow-sm
                       hover:border-primary-300 hover:text-slate-800 transition-all">
                {{ $locale === 'ar' ? 'عرض الكل' : 'View All' }}
                <svg class="h-3.5 w-3.5 {{ $locale === 'ar' ? 'rotate-180' : '' }}"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
            @foreach($relatedProducts as $related)
                @php
                    $relName = $locale === 'ar'
                        ? ($related->name_ar ?? $related->name_en)
                        : ($related->name_en ?? $related->name_ar);
                @endphp
                <a href="{{ route('products.show', $related->slug) }}"
                   class="group relative overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm
                           hover:border-primary-200 hover:shadow-lg hover:-translate-y-1
                           transition-all duration-300">

                    {{-- Top bar --}}
                    <div class="absolute inset-x-0 top-0 h-[3px] scale-x-0 group-hover:scale-x-100
                                 bg-gradient-to-r from-primary-400 to-primary-200
                                 transition-transform duration-300 rounded-t-2xl
                                 {{ $locale === 'ar' ? 'origin-right' : 'origin-left' }}"></div>

                    <div class="aspect-video overflow-hidden bg-slate-50">
                        @if($related->main_image)
                            <img src="{{ asset('storage/' . $related->main_image) }}"
                                 alt="{{ $relName }}"
                                 loading="lazy"
                                 class="w-full h-full object-contain transition-transform duration-700 group-hover:scale-110">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-50 to-slate-50">
                                <span class="text-3xl text-primary-200">✦</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-4">
                        <h4 class="text-sm font-black text-slate-900 line-clamp-2 leading-snug
                                    group-hover:text-primary-600 transition-colors">
                            {{ $relName }}
                        </h4>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection

{{-- ============================================================
     Alpine.js — Gallery
============================================================ --}}
@push('scripts')
<script>
function productGallery() {
    return {
        activeImage: '{{ $product->main_image ? asset("storage/" . $product->main_image) : "" }}',
        activeItemId: null,
        setItem(id, image) {
            this.activeItemId = id;
            this.activeImage  = image;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }
}
</script>
@endpush
