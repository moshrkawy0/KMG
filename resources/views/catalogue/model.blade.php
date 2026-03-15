@extends('layouts.app')

@php
    $locale = app()->getLocale(); // current locale in Blade [web:123]
@endphp

@section('title',
    $locale === 'ar'
        ? ($model->name . ' — ' . $brand->name . ' — سوبيك')
        : ($model->name . ' — ' . $brand->name . ' — Sobek')
)

@section('content')

<section class="py-12 md:py-16" style="background:#f8f6f1;">
    <div class="max-w-6xl xl:max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <nav class="text-[11px] text-gray-400 mb-8 flex items-center gap-2 flex-wrap uppercase tracking-[0.3em]">
            <a href="{{ route('catalogue.index') }}" class="hover:text-[#1B6B6B] transition">
                {{ $locale === 'ar' ? 'الكتالوج' : 'Catalogue' }}
            </a>
            <span>/</span>
            <a href="{{ route('catalogue.category', $category->slug) }}" class="hover:text-[#1B6B6B] transition">
                {{ $locale === 'ar' ? ($category->name_ar ?? $category->name) : ($category->name_en ?? $category->name) }}
            </a>
            <span>/</span>
            <a href="{{ route('catalogue.brand', [$category->slug, $brand->slug]) }}" class="hover:text-[#1B6B6B] transition">
                {{ $locale === 'ar' ? ($brand->name_ar ?? $brand->name) : ($brand->name_en ?? $brand->name) }}
            </a>
            <span>/</span>
            <span class="text-[#1A1A2E] font-black">
                {{ $model->name }}
            </span>
        </nav>

        {{-- Hero: Text Left / Image Right --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center mb-16">

            {{-- LEFT: Info --}}
            <div class="flex flex-col gap-5">

                {{-- Brand logo + type --}}
                <div class="flex items-center gap-3">
                    @if($brand->logo_path)
                        <img src="{{ Storage::url($brand->logo_path) }}"
                             alt="{{ $brand->name }}"
                             class="h-8 md:h-10 object-contain">
                    @endif
                    <span class="text-gray-400 text-sm">
                        {{ $locale === 'ar' ? ($brand->name_ar ?? $brand->name) : ($brand->name_en ?? $brand->name) }}
                        ·
                        {{ $locale === 'ar' ? ($type->name_ar ?? $type->name) : ($type->name_en ?? $type->name) }}
                    </span>
                    @if($model->is_featured)
                        <span class="bg-[#1B6B6B] text-white text-xs font-semibold px-3 py-1 rounded-full">
                            {{ $locale === 'ar' ? 'مميز' : 'Featured' }}
                        </span>
                    @endif
                </div>

                {{-- Name --}}
                <h1 class="text-4xl md:text-5xl font-black text-[#1A1A2E] leading-tight">
                    {{ $model->name }}
                </h1>

                {{-- Quick Specs Pills --}}
                @if($model->horsepower || $model->year || $model->engine)
                    <div class="flex flex-wrap gap-3">
                        @if($model->horsepower)
                            <div class="flex items-center gap-2 bg-[#f0f4f4] rounded-xl px-4 py-2">
                                <svg class="w-4 h-4 text-[#1B6B6B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                <span class="text-sm font-semibold text-gray-800">
                                    {{ $model->horsepower }} HP
                                </span>
                            </div>
                        @endif
                        @if($model->year)
                            <div class="flex items-center gap-2 bg-[#f0f4f4] rounded-xl px-4 py-2">
                                <svg class="w-4 h-4 text-[#1B6B6B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-sm font-semibold text-gray-800">{{ $model->year }}</span>
                            </div>
                        @endif
                        @if($model->engine)
                            <div class="flex items-center gap-2 bg-[#f0f4f4] rounded-xl px-4 py-2">
                                <svg class="w-4 h-4 text-[#1B6B6B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 10h2l1 2h12l1-2h2M5 10V7a2 2 0 012-2h10a2 2 0 012 2v3"/>
                                </svg>
                                <span class="text-sm font-semibold text-gray-800">{{ $model->engine }}</span>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Description --}}
                @if($model->description)
                    <div class="text-gray-600 text-[15px] leading-relaxed prose max-w-none">
                        {!! $model->description !!}
                    </div>
                @endif

                {{-- Actions --}}
                <div class="flex flex-wrap gap-3 pt-2">
                    @if($model->brochure_path)
                        <a href="{{ Storage::url($model->brochure_path) }}"
                           target="_blank"
                           class="inline-flex items-center gap-2 bg-white border border-gray-200
                                  hover:border-[#1B6B6B] hover:bg-gray-50 text-gray-800 font-medium
                                  px-5 py-3 rounded-xl transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            {{ $locale === 'ar' ? 'تحميل البروشور' : 'Download Brochure' }}
                        </a>
                    @endif

                    @if($model->whatsapp_number)
                        @php
                            $wa = ltrim(preg_replace('/[^0-9+]/', '', $model->whatsapp_number), '+');
                            $msg = $locale === 'ar'
                                ? 'أنا مهتم بالموديل ' . $model->name
                                : 'I am interested in ' . $model->name;
                        @endphp
                        <a href="https://wa.me/{{ $wa }}?text={{ urlencode($msg) }}"
                           target="_blank"
                           class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-600
                                  text-white font-semibold px-6 py-3 rounded-xl transition text-[15px]">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                                <path d="M12 0C5.373 0 0 5.373 0 12c0 2.123.554 4.116 1.527 5.845L.057 23.882l6.206-1.448A11.934 11.934 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.795 9.795 0 01-5.003-1.374l-.36-.214-3.683.859.874-3.596-.234-.371A9.794 9.794 0 012.182 12C2.182 6.57 6.57 2.182 12 2.182S21.818 6.57 21.818 12 17.43 21.818 12 21.818z"/>
                            </svg>
                            {{ $locale === 'ar' ? 'استعلام عبر واتساب' : 'Enquire on WhatsApp' }}
                        </a>
                    @endif
                </div>
            </div>

            {{-- RIGHT: Main Image --}}
            <div>
                @if($model->images->isNotEmpty())
                    <div class="aspect-[4/3] flex items-center justify-center">
                        <img
                            id="main-image"
                            src="{{ Storage::url($model->images->first()->image_path) }}"
                            alt="{{ $model->name }}"
                            class="max-h-full max-w-full object-contain transition-transform duration-500 ease-out"
                        />
                    </div>

                    @if($model->images->count() > 1)
                        <div class="flex gap-3 flex-wrap mt-4">
                            @foreach($model->images as $image)
                                @php $src = Storage::url($image->image_path); @endphp
                                <button type="button"
                                    onclick="document.getElementById('main-image').src = '{{ $src }}'"
                                    class="w-20 h-20 rounded-xl overflow-hidden border-2 border-transparent
                                           bg-white shadow-sm hover:border-[#1B6B6B] hover:shadow-md
                                           transition-all duration-200 focus:outline-none">
                                    <div class="w-full h-full flex items-center justify-center bg-gray-50">
                                        <img src="{{ $src }}" alt="{{ $model->name }}"
                                             class="max-h-full max-w-full object-contain"/>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="aspect-[4/3] flex items-center justify-center">
                        <svg class="w-20 h-20 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                @endif
            </div>
        </div>

        {{-- Specifications Groups --}}
        @if($model->specificationGroups->count())
            <div class="mt-16">
                <h2 class="text-2xl font-bold text-[#1A1A2E] mb-6">
                    {{ $locale === 'ar' ? 'المواصفات' : 'Specifications' }}
                </h2>

                @php
                    $valueLabel     = $model->value_label     ?: ($locale === 'ar' ? 'القيمة'      : 'Value');
                    $valueMaxLabel  = $model->value_max_label ?: ($locale === 'ar' ? 'الحد الأقصى' : 'Max Value');
                    $valueUnitLabel = $model->value_unit_label?: ($locale === 'ar' ? 'الوحدة'      : 'Unit');
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($model->specificationGroups->load('items.values') as $group)
                        @php
                            $hasMaxForGroup = $group->items->contains(function ($item) use ($model) {
                                return $item->values
                                    ->where('tractor_model_id', $model->id)
                                    ->whereNotNull('value_max')
                                    ->isNotEmpty();
                            });

                            $hasUnitForGroup = $group->items->contains(function ($item) use ($model) {
                                return $item->values
                                    ->where('tractor_model_id', $model->id)
                                    ->whereNotNull('unit')
                                    ->isNotEmpty();
                            });
                        @endphp

                        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
                            <div class="px-4 md:px-6 py-3 border-b border-gray-100 bg-gray-50">
                                <h3 class="text-sm font-bold text-[#1A1A2E] uppercase tracking-wide">
                                    {{ $group->group_name }}
                                </h3>
                            </div>

                            <div class="px-2 md:px-4 py-3">
                                <table class="text-[13px] table-auto w-full">
                                    <thead>
                                        <tr class="bg-white">
                                            <th class="px-2 md:px-3 py-2 text-left text-[11px] uppercase tracking-[0.2em] text-gray-400 w-1/3">
                                                {{ $locale === 'ar' ? 'البند' : 'Property' }}
                                            </th>
                                            <th class="px-2 md:px-3 py-2 text-left text-[11px] uppercase tracking-[0.2em] text-gray-400">
                                                {{ $valueLabel }}
                                            </th>

                                            @if($hasMaxForGroup)
                                                <th class="px-2 md:px-3 py-2 text-left text-[11px] uppercase tracking-[0.2em] text-gray-400">
                                                    {{ $valueMaxLabel }}
                                                </th>
                                            @endif

                                            @if($hasUnitForGroup)
                                                <th class="px-2 md:px-3 py-2 text-left text-[11px] uppercase tracking-[0.2em] text-gray-400">
                                                    {{ $valueUnitLabel }}
                                                </th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach($group->items as $item)
                                            @php
                                                $value = $item->values
                                                    ->where('tractor_model_id', $model->id)
                                                    ->first();
                                            @endphp

                                            <tr class="hover:bg-gray-50">
                                                {{-- Property --}}
                                                <td class="px-2 md:px-3 py-2 align-top text-gray-600 w-1/3">
                                                    {{ $item->key }}
                                                </td>

                                                {{-- Value --}}
                                                <td class="px-2 md:px-3 py-2 align-top text-gray-800">
                                                    @if($value && $value->value)
                                                        {{ $value->value }}
                                                    @else
                                                        <span class="text-[12px] text-gray-300">—</span>
                                                    @endif
                                                </td>

                                                {{-- Max Value --}}
                                                @if($hasMaxForGroup)
                                                    <td class="px-2 md:px-3 py-2 align-top text-gray-800">
                                                        @if($value && $value->value_max)
                                                            {{ $value->value_max }}
                                                        @else
                                                            <span class="text-[12px] text-gray-300">—</span>
                                                        @endif
                                                    </td>
                                                @endif

                                                {{-- Unit --}}
                                                @if($hasUnitForGroup)
                                                    <td class="px-2 md:px-3 py-2 align-top text-gray-500 text-[12px]">
                                                        @if($value && $value->unit)
                                                            {{ $value->unit }}
                                                        @else
                                                            <span class="text-gray-300">—</span>
                                                        @endif
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</section>

{{-- Related Models --}}
@if($relatedModels->isNotEmpty())
    <section class="py-12 bg-gray-50 border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-[#1A1A2E] mb-8">
                {{ $locale === 'ar' ? 'موديلات مرتبطة' : 'Related Models' }}
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedModels as $related)
                    <a href="{{ route('catalogue.model', [$category->slug, $brand->slug, $type->slug, $related->slug]) }}"
                       class="group bg-white rounded-2xl overflow-hidden shadow
                              hover:shadow-lg transition border border-transparent hover:border-[#1B6B6B]">
                        <div class="aspect-[4/3] bg-gray-100 overflow-hidden flex items-center justify-center">
                            @if($related->images->isNotEmpty())
                                <img src="{{ Storage::url($related->images->first()->image_path) }}"
                                     alt="{{ $related->name }}"
                                     class="max-h-full max-w-full object-contain group-hover:scale-105 transition duration-300"/>
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-[#1A1A2E] group-hover:text-[#1B6B6B] transition text-sm">
                                {{ $related->name }}
                            </h3>
                            <div class="flex gap-2 mt-2">
                                @if($related->horsepower)
                                    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-lg">
                                        {{ $related->horsepower }} HP
                                    </span>
                                @endif
                                @if($related->year)
                                    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-lg">
                                        {{ $related->year }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif

@endsection
