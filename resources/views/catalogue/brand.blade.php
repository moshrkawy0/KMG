@extends('layouts.app')

@php
    use Illuminate\Support\Str;
    $locale = app()->getLocale();
@endphp

@section('title',
    ($locale === 'ar'
        ? ($brand->name_ar ?? $brand->name) . ' — ' . ($category->name_ar ?? $category->name) . ' — سوبيك'
        : ($brand->name_en ?? $brand->name) . ' — ' . ($category->name_en ?? $category->name) . ' — Sobek')
)

@section('content')

<section class="py-12 md:py-16" style="background:#ffffff;">
    <div class="max-w-6xl xl:max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2.5 mb-6 text-[11px] uppercase tracking-[0.3em] text-gray-400 flex-wrap">
            <a href="{{ route('catalogue.index') }}"
               class="hover:text-[#1B6B6B] transition-colors duration-300">
                {{ $locale === 'ar' ? 'الكتالوج' : 'Catalogue' }}
            </a>
            <span>/</span>
            <a href="{{ route('catalogue.category', $category->slug) }}"
               class="hover:text-[#1B6B6B] transition-colors duration-300">
                {{ $locale === 'ar' ? ($category->name_ar ?? $category->name) : ($category->name_en ?? $category->name) }}
            </a>
            <span>/</span>
            <span class="text-[#1B6B6B] font-black">
                {{ $locale === 'ar' ? ($brand->name_ar ?? $brand->name) : ($brand->name_en ?? $brand->name) }}
            </span>
        </nav>

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
            <div class="flex items-center gap-4">
                @if($brand->logo_path)
                    <div class="h-10 md:h-12 flex items-center">
                        <img src="{{ Storage::url($brand->logo_path) }}"
                             alt="{{ $brand->name }}"
                             class="h-full w-auto object-contain">
                    </div>
                @endif
                <div>
                    <h1 class="text-[2rem] md:text-[2.4rem] font-black tracking-tight text-[#0d1a1a] leading-none">
                        {{ $locale === 'ar' ? ($brand->name_ar ?? $brand->name) : ($brand->name_en ?? $brand->name) }}
                    </h1>
                    <p class="text-xs text-gray-400 mt-1 uppercase tracking-[0.3em]">
                        {{ $locale === 'ar' ? ($category->name_ar ?? $category->name) : ($category->name_en ?? $category->name) }}
                    </p>
                </div>
            </div>

            @php
                $totalModels = $types->sum(fn($t) => $t->models->count());
            @endphp

            @if($totalModels > 0)
                <span class="text-[10px] md:text-[11px] font-black uppercase tracking-[0.3em] text-gray-400">
                    @if($locale === 'ar')
                        {{ $totalModels }} موديل
                    @else
                        {{ $totalModels }} {{ Str::plural('Model', $totalModels) }}
                    @endif
                </span>
            @endif
        </div>

        {{-- TYPES + MODELS --}}
        @forelse($types as $type)
            @if($type->models->isNotEmpty())
                <h2 class="text-sm md:text-base font-semibold text-[#1B6B6B]
                           tracking-[0.25em] uppercase mb-4 mt-8">
                    {{ $locale === 'ar' ? ($type->name_ar ?? $type->name) : ($type->name_en ?? $type->name) }}
                </h2>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                    @foreach($type->models as $model)
                        <div class="border border-gray-200 rounded-2xl bg-white
                                    hover:shadow-md transition-shadow duration-300 overflow-hidden">
                            <div class="grid grid-cols-1 sm:grid-cols-12 min-h-[220px] lg:min-h-[260px]">

                                {{-- Image --}}
                                <div class="sm:col-span-5 bg-white">
                                    <div class="w-full h-full min-h-[220px] lg:min-h-[260px] flex items-center justify-center">
                                        @if($model->images->isNotEmpty())
                                            <img src="{{ Storage::url($model->images->first()->image_path) }}"
                                                 alt="{{ $model->name }}"
                                                 loading="lazy"
                                                 decoding="async"
                                                 class="max-h-[220px] lg:max-h-[260px] w-auto object-contain">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-gray-50">
                                                <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2
                                                             l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6
                                                             a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Data --}}
                                <div class="sm:col-span-7 border-t sm:border-t-0 sm:border-l border-gray-100">
                                    <div class="px-6 py-5 lg:py-7 flex flex-col justify-between h-full gap-4">
                                        <div>
                                            <h3 class="text-lg md:text-xl font-bold text-[#1A1A2E] mb-2">
                                                {{ $model->name }}
                                            </h3>

                                            <div class="grid grid-cols-1 gap-1 text-sm">
                                                <p class="text-gray-500">
                                                    <span class="font-semibold">
                                                        {{ $locale === 'ar' ? 'القدرة:' : 'Power:' }}
                                                    </span>
                                                    @if($model->horsepower)
                                                        {{ $model->horsepower }} hp
                                                    @else
                                                        —
                                                    @endif
                                                </p>
                                                <p class="text-gray-500">
                                                    <span class="font-semibold">
                                                        {{ $locale === 'ar' ? 'المحرك:' : 'Engine:' }}
                                                    </span>
                                                    {{ $model->engine ?? '—' }}
                                                </p>
                                                @if($model->year)
                                                    <p class="text-gray-500">
                                                        <span class="font-semibold">
                                                            {{ $locale === 'ar' ? 'السنة:' : 'Year:' }}
                                                        </span>
                                                        {{ $model->year }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-end gap-3">
                                            @if($model->brochure_path)
                                                <a href="{{ Storage::url($model->brochure_path) }}"
                                                   target="_blank"
                                                   class="hidden sm:inline-flex items-center gap-1 text-xs font-semibold
                                                          text-gray-500 hover:text-[#1B6B6B] transition">
                                                    {{ $locale === 'ar' ? 'البروشور' : 'Brochure' }}
                                                </a>
                                            @endif

                                            <a href="{{ route('catalogue.model', [$category->slug, $brand->slug, $type->slug, $model->slug]) }}"
                                               class="inline-flex items-center justify-center
                                                      bg-[#1B6B6B] hover:bg-[#145151]
                                                      text-white text-xs font-semibold tracking-wide
                                                      px-4 py-2.5 rounded-full uppercase">
                                                {{ $locale === 'ar' ? 'مزيد من التفاصيل' : 'More details' }}
                                            </a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @empty
            <div class="py-24 text-center text-gray-400">
                {{ $locale === 'ar' ? 'لا توجد موديلات لهذه الماركة.' : 'No models found for this brand.' }}
            </div>
        @endforelse

    </div>
</section>

@endsection
