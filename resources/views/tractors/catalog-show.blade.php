@extends('layouts.app')
@section('title', ($model->meta_title ?? $model->name) . ' — Sobek')

@section('content')
<div class="bg-[#f5f5f7]">

    {{-- HERO / BREADCRUMB --}}
    <section class="border-b border-gray-200 bg-white">
        <div class="max-w-7xl mx-auto px-6 md:px-10 lg:px-12 py-8 md:py-10">

            <nav class="flex items-center gap-2 text-[11px] uppercase tracking-[0.22em] text-gray-400 mb-4">
                <a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">Home</a>
                <span>/</span>
                <a href="{{ route('tractors.catalog') }}" class="hover:text-emerald-600 transition-colors">Product catalog</a>
                <span>/</span>
                <span class="text-gray-800">{{ $model->name }}</span>
            </nav>

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <p class="text-[11px] font-black uppercase tracking-[0.28em] text-emerald-600 mb-2">
                        Product overview
                    </p>
                    <h1 class="text-2xl md:text-3xl lg:text-[2.2rem] font-black text-gray-900 tracking-tight mb-2">
                        {{ $model->name }}
                    </h1>

                    {{-- السطر الأساسي --}}
                    <p class="text-[13px] text-gray-600 mb-3">
                        @if($mainBrand)
                            Default brand:
                            <a href="{{ route('tractors.brand', $mainBrand->slug) }}"
                               class="text-emerald-600 font-semibold hover:underline">
                                {{ $mainBrand->name }}
                            </a>
                        @endif

                        @if($type)
                            <span class="mx-1">·</span>
                            Type:
                            <a href="{{ route('tractors.type', [$mainBrand?->slug ?? $type->brand?->slug, $type->slug]) }}"
                               class="text-emerald-600 font-semibold hover:underline">
                                {{ $type->name }}
                            </a>
                        @endif

                        @if($model->horsepower)
                            <span class="mx-1">·</span>
                            {{ $model->horsepower }} HP
                        @endif
                        @if($model->year)
                            <span class="mx-1">·</span>
                            Model {{ $model->year }}
                        @endif
                    </p>

                    {{-- الـ Variants / Configurations (عرض كروت تحت بعض) --}}
                    @if(isset($variants) && $variants->isNotEmpty())
                        <div class="mt-4">
                            <p class="text-[11px] uppercase tracking-[0.22em] text-gray-500 mb-2">
                                Available configurations
                            </p>

                            <div class="space-y-3">
                                @foreach($variants as $variant)
                                    <div class="bg-white border border-gray-200 rounded-2xl px-4 py-3 flex items-center justify-between">
                                        <div>
                                            <p class="text-[12px] font-semibold text-gray-900">
                                                {{ $variant->brand?->name }}
                                                @if($variant->name) — {{ $variant->name }} @endif
                                            </p>
                                            <p class="text-[11px] text-gray-500">
                                                {{ $type?->name }}
                                                @if($variant->horsepower) · {{ $variant->horsepower }} HP @endif
                                                @if($variant->year) · Model {{ $variant->year }} @endif
                                                @if($variant->price) · {{ number_format($variant->price, 2) }} @endif
                                            </p>
                                        </div>

                                        {{-- لو لاحقاً عملت صفحة تفاصيل للـ Variant حط اللينك هنا --}}
                                        {{-- مثال مستقبلي:
                                        <a href="{{ route('tractors.variant.show', $variant) }}" ...>View details</a>
                                        --}}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- زرار التفاصيل الكاملة (على البراند / التايب الافتراضي) --}}
                @if($mainBrand && $type)
                    <div class="flex flex-col items-start md:items-end gap-2">
                        <a href="{{ route('tractors.show', [$mainBrand->slug, $type->slug, $model->slug]) }}"
                           class="inline-flex items-center gap-2 px-5 py-3 rounded-xl
                                  text-[11px] font-black uppercase tracking-[0.22em] text-white
                                  transition-all duration-300"
                           style="background:#1B6B6B;
                                  clip-path: polygon(0 0, calc(100% - 9px) 0, 100% 9px, 100% 100%, 9px 100%, 0 calc(100% - 9px));">
                            <span>View full details</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                        <p class="text-[11px] text-gray-400 max-w-xs md:text-right">
                            Goes to the full brand/type details page with gallery and related models.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT --}}
    <section class="py-10 md:py-14">
        <div class="max-w-7xl mx-auto px-6 md:px-10 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-10">

            {{-- Images --}}
            <div class="lg:col-span-6">
                @if($model->images->isNotEmpty())
                    <div class="aspect-[4/3] rounded-3xl overflow-hidden bg-gray-200 mb-4">
                        <img src="{{ Storage::url($model->images->first()->image_path) }}"
                             alt="{{ $model->name }}"
                             class="w-full h-full object-cover">
                    </div>

                    @if($model->images->count() > 1)
                        <div class="grid grid-cols-4 gap-3">
                            @foreach($model->images->skip(1) as $img)
                                <div class="aspect-[4/3] rounded-xl overflow-hidden bg-gray-100">
                                    <img src="{{ Storage::url($img->image_path) }}"
                                         alt="{{ $model->name }}"
                                         class="w-full h-full object-cover">
                                </div>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="aspect-[4/3] rounded-3xl bg-gray-100 flex items-center justify-center text-gray-400 text-sm">
                        No images available
                    </div>
                @endif
            </div>

            {{-- Specs --}}
            <div class="lg:col-span-6 space-y-6">
                <div>
                    <h2 class="text-sm font-black uppercase tracking-[0.22em] text-gray-500 mb-2">
                        Key specs
                    </h2>
                    <div class="grid grid-cols-2 gap-4 text-[13px]">
                        @if($mainBrand)
                            <div class="bg-white rounded-2xl border border-gray-200 px-4 py-3">
                                <p class="text-[11px] uppercase tracking-[0.18em] text-gray-400 mb-1">Default brand</p>
                                <p class="font-semibold text-gray-800">{{ $mainBrand->name }}</p>
                            </div>
                        @endif
                        @if($type)
                            <div class="bg-white rounded-2xl border border-gray-200 px-4 py-3">
                                <p class="text-[11px] uppercase tracking-[0.18em] text-gray-400 mb-1">Type</p>
                                <p class="font-semibold text-gray-800">{{ $type->name }}</p>
                            </div>
                        @endif
                        @if($model->horsepower)
                            <div class="bg-white rounded-2xl border border-gray-200 px-4 py-3">
                                <p class="text-[11px] uppercase tracking-[0.18em] text-gray-400 mb-1">Horsepower</p>
                                <p class="font-semibold text-gray-800">{{ $model->horsepower }} HP</p>
                            </div>
                        @endif
                        @if($model->year)
                            <div class="bg-white rounded-2xl border border-gray-200 px-4 py-3">
                                <p class="text-[11px] uppercase tracking-[0.18em] text-gray-400 mb-1">Model year</p>
                                <p class="font-semibold text-gray-800">{{ $model->year }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                @if(is_array($model->specifications) && count($model->specifications))
                    <div>
                        <h2 class="text-sm font-black uppercase tracking-[0.22em] text-gray-500 mb-3">
                            Specifications
                        </h2>
                        <div class="bg-white rounded-3xl border border-gray-200 divide-y divide-gray-100">
                            @foreach($model->specifications as $key => $value)
                                <div class="flex items-center justify-between px-5 py-3 text-[13px]">
                                    <span class="text-gray-500">{{ $key }}</span>
                                    <span class="font-semibold text-gray-800">{{ $value }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($model->brochure_path)
                    <div>
                        <a href="{{ Storage::url($model->brochure_path) }}"
                           target="_blank"
                           class="inline-flex items-center gap-2 text-[12px] font-black uppercase tracking-[0.22em] text-emerald-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 4v16m0 0l-4-4m4 4l4-4M4 4h16"/>
                            </svg>
                            Download brochure (PDF)
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </section>
</div>
@endsection
