@extends('layouts.app')
@section('title', $sparePart->name . ' — Sobek Shop')

@section('content')
<div class="bg-white">

    {{-- Hero + محتوى التفاصيل --}}
    <section class="pt-8 lg:pt-10 pb-14 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 md:px-8 lg:px-12">
            {{-- Breadcrumb --}}
            <nav class="text-[11px] md:text-xs text-gray-500 mb-6 flex items-center gap-1">
                <a href="{{ route('shop.index') }}" class="hover:text-emerald-600 font-semibold tracking-[0.18em] uppercase">
                    Shop
                </a>
                <span>/</span>
                <a href="{{ route('shop.index', ['category' => $sparePart->category->slug]) }}"
                   class="hover:text-emerald-600 tracking-[0.18em] uppercase">
                    {{ $sparePart->category->name }}
                </a>
                <span>/</span>
                <span class="text-gray-800 line-clamp-1">
                    {{ $sparePart->name }}
                </span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14 items-start">
                {{-- === نفس كود الصورة والتفاصيل اللي بعتّهولك في النسخة البيضاء السابقة بالظبط === --}}
                {{-- الصورة / البريفيو --}}
                <div class="relative">
                    <div class="relative rounded-3xl overflow-hidden
                                bg-white border border-gray-200
                                shadow-[0_12px_35px_rgba(15,23,42,0.12)]">
                        <div class="relative w-full h-[260px] md:h-[320px] lg:h-[360px] overflow-hidden">
                            @if($sparePart->image)
                                <img src="{{ Storage::url($sparePart->image) }}"
                                     alt="{{ $sparePart->name }}"
                                     class="absolute inset-0 w-full h-full object-cover
                                            transition-transform duration-700 ease-out
                                            hover:scale-105">
                            @else
                                <div class="absolute inset-0 flex items-center justify-center bg-gray-100 text-6xl">
                                    🔧
                                </div>
                            @endif

                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent"></div>

                            <div class="absolute bottom-4 left-4">
                                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-[12px] font-semibold
                                             bg-black/75 text-emerald-300 border border-emerald-400/50">
                                    ${{ number_format($sparePart->price, 2) }}
                                </span>
                            </div>

                            <div class="absolute top-4 left-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold uppercase tracking-[0.18em]
                                             {{ $sparePart->stock > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                                    {{ $sparePart->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 inline-flex items-center gap-2 text-[11px] text-gray-500 font-mono">
                        <span class="uppercase tracking-[0.22em] text-gray-500">Part No.</span>
                        <span class="px-2.5 py-1 rounded-full bg-gray-50 border border-gray-200 text-gray-800">
                            {{ $sparePart->part_number }}
                        </span>
                    </div>
                </div>

                {{-- التفاصيل / الشراء --}}
                <div class="relative">
                    <div class="mb-3">
                        <span class="text-[11px] font-black tracking-[0.35em] uppercase text-emerald-600/90">
                            {{ $sparePart->category->name }}
                        </span>
                    </div>

                    <h1 class="font-black text-gray-900 text-2xl md:text-3xl lg:text-[2.4rem] leading-tight mb-3">
                        {{ $sparePart->name }}
                    </h1>

                    <p class="text-[13px] md:text-sm text-gray-600 mb-5 max-w-xl">
                        High‑quality spare part for professional agricultural and industrial use. Designed to deliver reliable
                        performance and long service life when matched with the right tractor models.
                    </p>

                    @if($sparePart->tractorModels->isNotEmpty())
                    <div class="mb-6">
                        <h3 class="text-xs font-semibold tracking-[0.22em] uppercase text-gray-500 mb-2">
                            Compatible Tractor Models
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($sparePart->tractorModels as $tm)
                            <span class="px-3 py-1.5 rounded-full text-[11px] font-semibold
                                         bg-gray-50 border border-gray-200 text-gray-700">
                                {{ $tm->name }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div class="mb-6 flex items-center gap-4">
                        <div class="text-3xl md:text-4xl font-black text-emerald-600">
                            ${{ number_format($sparePart->price, 2) }}
                        </div>
                        <div>
                            <p class="text-[11px] text-gray-500 uppercase tracking-[0.18em] mb-1">
                                Availability
                            </p>
                            <p class="text-[12px] font-semibold
                                      {{ $sparePart->stock > 0 ? 'text-emerald-700' : 'text-red-600' }}">
                                {{ $sparePart->stock > 0 ? $sparePart->stock . ' pieces in stock' : 'Currently unavailable' }}
                            </p>
                        </div>
                    </div>

                    @if($sparePart->stock > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="flex flex-col sm:flex-row gap-3 mb-4">
                        @csrf
                        <input type="hidden" name="type" value="spare_part">
                        <input type="hidden" name="id" value="{{ $sparePart->id }}">

                        <div class="flex items-center gap-2 sm:w-32">
                            <label for="qty" class="text-[11px] text-gray-500 uppercase tracking-[0.18em]">Qty</label>
                            <input
                                id="qty"
                                type="number"
                                name="quantity"
                                value="1"
                                min="1"
                                max="{{ $sparePart->stock }}"
                                class="w-20 border border-gray-200 bg-gray-50 text-gray-800 text-sm
                                       rounded-xl px-3 py-2 text-center focus:ring-2 focus:ring-emerald-400/80 outline-none">
                        </div>

                        <button type="submit"
                                class="flex-1 inline-flex items-center justify-center gap-2
                                       bg-emerald-500 hover:bg-emerald-400
                                       text-white text-[11px] font-black uppercase tracking-[0.22em]
                                       py-3 rounded-2xl transition-colors">
                            <span>Add to cart</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 3h2l.4 2M7 13h10l1.2-6H6.2M7 13L5.4 5M7 13l-2 6h12m0 0a2 2 0 11-4 0m4 0a2 2 0 104 0"/>
                            </svg>
                        </button>
                    </form>
                    @endif

                    <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number') }}?text={{ urlencode('I need part: ' . $sparePart->name . ' (' . $sparePart->part_number . ')') }}"
                       target="_blank"
                       class="inline-flex w-full sm:w-auto items-center justify-center gap-2
                              mt-2 px-5 py-3 rounded-2xl
                              bg-gradient-to-r from-[#19a847] to-[#25D366]
                              text-white text-[11px] font-black uppercase tracking-[0.22em]
                              hover:opacity-95 transition-opacity">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"/>
                        </svg>
                        Ask on WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Related Parts جوّه نفس الماكس ويدث --}}
    @if($relatedParts->isNotEmpty())
    <section class="pb-16">
        <div class="max-w-7xl mx-auto px-4 md:px-8 lg:px-12">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-black text-gray-900 text-xl md:text-2xl">
                    Related <span class="text-emerald-600">Parts</span>
                </h2>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-5">
                @foreach($relatedParts as $part)
                <a href="{{ route('shop.show', $part->slug) }}"
                   class="group relative rounded-3xl overflow-hidden
                          bg-white border border-gray-100
                          hover:border-emerald-400/60
                          shadow-sm hover:shadow-xl
                          transition-all duration-300">
                    <div class="relative w-full h-32 md:h-36 overflow-hidden">
                        @if($part->image)
                            <img src="{{ Storage::url($part->image) }}"
                                 alt="{{ $part->name }}"
                                 class="absolute inset-0 w-full h-full object-cover
                                        group-hover:scale-110 group-hover:opacity-95
                                        transition-all duration-500">
                        @else
                            <div class="absolute inset-0 flex items-center justify-center bg-gray-100 text-2xl">
                                🔧
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-transparent"></div>
                        <div class="absolute bottom-2 left-2">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-[10px] font-semibold
                                         bg-black/75 text-emerald-300 border border-emerald-400/40">
                                ${{ number_format($part->price, 2) }}
                            </span>
                        </div>
                    </div>
                    <div class="px-3.5 md:px-4 pb-3.5 pt-2.5">
                        <p class="text-[10px] font-semibold tracking-[0.2em] uppercase text-gray-400 mb-0.5">
                            {{ $part->part_number }}
                        </p>
                        <h3 class="font-semibold text-[13px] text-gray-900 leading-snug line-clamp-2
                                   group-hover:text-emerald-600 transition-colors">
                            {{ $part->name }}
                        </h3>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</div>
@endsection
