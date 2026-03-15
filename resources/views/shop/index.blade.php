@extends('layouts.app')
@section('title', 'Shop — Spare Parts')

@section('content')
<div class="min-h-screen bg-white">

    {{-- هيدر الشوب --}}
    <section class="border-b border-gray-100 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 py-10 lg:py-12 flex flex-col lg:flex-row lg:items-end justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-[11px] font-black tracking-[0.45em] uppercase text-emerald-600/80">
                        Spare Parts
                    </span>
                </div>
                <h1 class="font-black text-gray-900 text-3xl lg:text-[2.6rem] leading-tight tracking-tight mb-3">
                    Find the exact part <br class="hidden md:block">
                    your <span class="text-emerald-600">machine</span> needs
                </h1>
                <p class="text-[13px] md:text-sm text-gray-500 max-w-xl">
                    Browse genuine and high‑quality spare parts by category, part number, or tractor model — all in one
                    cinematic catalog.
                </p>
            </div>

            {{-- Search بار كبير --}}
            <form method="GET" class="w-full lg:w-[420px]">
                <input type="hidden" name="category" value="{{ request('category') }}">
                <div class="relative">
                    <span class="absolute inset-y-0 left-4 flex items-center text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z"/>
                        </svg>
                    </span>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search by name, part number, or tractor..."
                        class="w-full pl-10 pr-32 py-3.5 rounded-2xl bg-gray-50 border border-gray-200
                               text-sm text-gray-800 placeholder:text-gray-400
                               focus:outline-none focus:ring-2 focus:ring-emerald-400/80 focus:border-emerald-400/80"
                    >
                    <button
                        type="submit"
                        class="absolute right-1.5 top-1.5 bottom-1.5 px-5 rounded-xl text-[11px]
                               font-black uppercase tracking-[0.24em]
                               bg-emerald-500 hover:bg-emerald-400 text-white
                               transition-colors duration-200">
                        Search
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- محتوى الشوب --}}
    <section class="py-10 lg:py-14">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 flex flex-col lg:flex-row gap-8">

            {{-- Sidebar Filters --}}
            <aside class="w-full lg:w-72 shrink-0">
                <div class="rounded-3xl bg-white border border-gray-100 shadow-sm p-5 lg:p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xs font-black tracking-[0.35em] uppercase text-gray-700">
                            Filters
                        </h3>
                        @if(request('category') || request('search'))
                            <a href="{{ route('shop.index') }}"
                               class="text-[11px] text-emerald-600 hover:text-emerald-500 font-semibold">
                                Reset
                            </a>
                        @endif
                    </div>

                    <div class="space-y-5">
                        {{-- Categories --}}
                        <div>
                            <p class="text-[11px] font-semibold text-gray-500 uppercase tracking-[0.2em] mb-2">
                                Categories
                            </p>
                            <ul class="space-y-1.5 text-[13px]">
                                <li>
                                    <a href="{{ route('shop.index') }}"
                                       class="flex items-center justify-between px-3 py-2 rounded-xl
                                              {{ !request('category')
                                                  ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                                                  : 'text-gray-600 hover:bg-gray-50 border border-transparent' }}">
                                        <span>All Parts</span>
                                    </a>
                                </li>
                                @foreach($categories as $cat)
                                <li>
                                    <a href="{{ route('shop.index', ['category' => $cat->slug] + request()->except('page', 'category')) }}"
                                       class="flex items-center justify-between px-3 py-2 rounded-xl
                                              {{ request('category') === $cat->slug
                                                  ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                                                  : 'text-gray-600 hover:bg-gray-50 border border-transparent' }}">
                                        <span>{{ $cat->name }}</span>
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </div>

                        {{-- فلاتر إضافية فيما بعد --}}
                    </div>
                </div>
            </aside>

            {{-- Products Grid --}}
            <div class="flex-1">

                {{-- Info bar فوق الجريد --}}
                <div class="flex items-center justify-between mb-5 text-[12px] text-gray-500">
                    <div>
                        @php $count = $parts->total(); @endphp
                        <span class="font-semibold text-gray-800">{{ $count }}</span>
                        <span>parts found</span>
                        @if(request('category'))
                            <span class="mx-1">·</span>
                            <span>Category:</span>
                            <span class="font-semibold text-emerald-600">
                                {{ optional($categories->firstWhere('slug', request('category')))->name }}
                            </span>
                        @endif
                        @if(request('search'))
                            <span class="mx-1">·</span>
                            <span>Search:</span>
                            <span class="font-semibold text-emerald-600">“{{ request('search') }}”</span>
                        @endif
                    </div>
                </div>

                {{-- Grid --}}
                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-5">
                    @forelse($parts as $part)
                    <div class="group relative rounded-3xl overflow-hidden
                                bg-white border border-gray-100
                                hover:border-emerald-400/60
                                shadow-sm hover:shadow-xl
                                transition-all duration-300">

                        <a href="{{ route('shop.show', $part->slug) }}" class="block">
                            <div class="relative w-full h-36 md:h-40 lg:h-44 overflow-hidden">
                                @if($part->image)
                                    <img src="{{ Storage::url($part->image) }}"
                                         alt="{{ $part->name }}"
                                         class="absolute inset-0 w-full h-full object-cover
                                                group-hover:scale-110 group-hover:opacity-95
                                                transition-all duration-500">
                                @else
                                    <div class="absolute inset-0 flex items-center justify-center bg-gray-100 text-3xl">
                                        🔧
                                    </div>
                                @endif

                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-80"></div>

                                {{-- سعر صغير فوق الصورة في الركن --}}
                                <div class="absolute bottom-3 left-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold
                                                 bg-black/75 text-emerald-300 border border-emerald-400/40">
                                        ${{ number_format($part->price, 2) }}
                                    </span>
                                </div>
                            </div>
                        </a>

                        <div class="px-3.5 md:px-4 pb-3.5 pt-3">
                            <a href="{{ route('shop.show', $part->slug) }}">
                                <p class="text-[11px] font-semibold tracking-[0.2em] uppercase text-gray-400 mb-1">
                                    {{ $part->part_number }}
                                </p>
                                <h3 class="font-semibold text-[13px] md:text-sm text-gray-900 leading-snug line-clamp-2
                                           group-hover:text-emerald-600 transition-colors">
                                    {{ $part->name }}
                                </h3>
                            </a>

                            <div class="mt-2 flex items-center justify-between text-[11px]">
                                <span class="{{ $part->stock > 0 ? 'text-emerald-600' : 'text-red-500' }} font-semibold uppercase tracking-[0.16em]">
                                    {{ $part->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                                </span>
                                @if($part->stock > 0)
                                    <span class="text-gray-400">
                                        {{ $part->stock }} pcs
                                    </span>
                                @endif
                            </div>

                            @if($part->stock > 0)
                            <form action="{{ route('cart.add') }}" method="POST" class="mt-3">
                                @csrf
                                <input type="hidden" name="type" value="spare_part">
                                <input type="hidden" name="id" value="{{ $part->id }}">
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-1.5
                                               bg-emerald-500 hover:bg-emerald-400
                                               text-white text-[11px] font-black uppercase tracking-[0.2em]
                                               py-2 rounded-xl transition-colors">
                                    <span>Add to cart</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M3 3h2l.4 2M7 13h10l1.2-6H6.2M7 13L5.4 5M7 13l-2 6h12m0 0a2 2 0 11-4 0m4 0a2 2 0 104 0"/>
                                    </svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="col-span-2 md:col-span-3 xl:col-span-4 text-center py-16 text-gray-400">
                        No parts found for your filters.
                    </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                <div class="mt-8">
                    {{ $parts->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
