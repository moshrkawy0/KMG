@extends('layouts.app')
@section('title', $type->name . ' — ' . $brand->name)

@section('content')

{{-- Hero --}}
<section class="relative bg-[#1A1A2E] overflow-hidden">
    <div class="absolute inset-0 opacity-[0.04]"
         style="background-image: repeating-linear-gradient(45deg, #C9A96E 0, #C9A96E 1px, transparent 0, transparent 50%); background-size: 20px 20px;"></div>
    <div class="absolute bottom-0 inset-x-0 h-[2px]"
         style="background: linear-gradient(90deg, transparent, #C9A96E 30%, #f5dfa8 50%, #C9A96E 70%, transparent);"></div>

    <div class="relative max-w-7xl mx-auto px-6 md:px-12 py-16">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-xs uppercase tracking-widest text-gray-500 mb-8">
            <a href="{{ route('home') }}" class="hover:text-[#C9A96E] transition-colors">Home</a>
            <span class="text-gray-700">/</span>
            <a href="{{ route('tractors.index') }}" class="hover:text-[#C9A96E] transition-colors">Tractors</a>
            <span class="text-gray-700">/</span>
            <a href="{{ route('tractors.brand', $brand->slug) }}" class="hover:text-[#C9A96E] transition-colors">{{ $brand->name }}</a>
            <span class="text-gray-700">/</span>
            <span class="text-[#C9A96E]">{{ $type->name }}</span>
        </nav>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <div class="flex items-center gap-3 mb-3">
                    <span class="text-xs font-black uppercase tracking-[0.3em] text-[#C9A96E]">{{ $brand->name }}</span>
                    <span class="w-8 h-px bg-[#C9A96E]/40"></span>
                </div>
                <h1 class="text-4xl md:text-5xl font-black text-white tracking-tight mb-3">
                    {{ $type->name }}
                </h1>
                @if($type->description)
                <p class="text-gray-400 text-base max-w-xl leading-relaxed">{{ $type->description }}</p>
                @endif
            </div>

            {{-- Count Badge --}}
            <div class="flex-shrink-0 text-center px-6 py-4 rounded-2xl bg-white/5 border border-white/10">
                <p class="text-3xl font-black text-[#C9A96E]">{{ $models->count() }}</p>
                <p class="text-xs uppercase tracking-widest text-gray-500 mt-1">Models</p>
            </div>
        </div>

    </div>
</section>

{{-- Filters + Grid --}}
<section class="max-w-7xl mx-auto px-6 md:px-12 py-14"
         x-data="{ hp: '', year: '' }">

    {{-- Filter Bar --}}
    <div class="flex flex-wrap items-center gap-3 mb-10 p-5 bg-white rounded-2xl border border-gray-100 shadow-sm">
        <div class="flex items-center gap-2 text-xs font-black uppercase tracking-widest text-gray-400 mr-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
            </svg>
            Filter
        </div>

        {{-- Min HP --}}
        <div class="relative">
            <input type="number"
                   placeholder="Min HP"
                   x-model="hp"
                   class="pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C9A96E]/30 focus:border-[#C9A96E] outline-none transition-all w-36">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
        </div>

        {{-- Year --}}
        <div class="relative">
            <input type="number"
                   placeholder="Year"
                   x-model="year"
                   class="pl-9 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#C9A96E]/30 focus:border-[#C9A96E] outline-none transition-all w-36">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>

        {{-- Clear --}}
        <button @click="hp = ''; year = ''"
                x-show="hp || year"
                x-transition
                class="text-xs font-black uppercase tracking-widest text-gray-400 hover:text-red-400 transition-colors flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            Clear
        </button>
    </div>

    {{-- Models Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($models as $model)
        <div class="group bg-white rounded-2xl border-2 border-gray-100 hover:border-[#C9A96E]/40 hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col"
             x-show="
                (hp === '' || {{ $model->horsepower ?? 0 }} >= parseInt(hp)) &&
                (year === '' || '{{ $model->year }}' === year)
             ">

            {{-- Image --}}
            <a href="{{ route('tractors.show', [$brand->slug, $type->slug, $model->slug]) }}"
               class="relative overflow-hidden aspect-[16/10] bg-gray-100 block">
                @if($model->images->isNotEmpty())
                <img src="{{ Storage::url($model->images->first()->image_path) }}"
                     alt="{{ $model->name }}"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                <div class="w-full h-full flex items-center justify-center">
                    <svg class="w-14 h-14 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                @endif

                {{-- HP Badge --}}
                @if($model->horsepower)
                <div class="absolute top-3 left-3 px-2.5 py-1 rounded-lg text-xs font-black text-white"
                     style="background: rgba(26,26,46,0.85); backdrop-filter: blur(4px);">
                    {{ $model->horsepower }} HP
                </div>
                @endif

                {{-- Year Badge --}}
                @if($model->year)
                <div class="absolute top-3 right-3 px-2.5 py-1 rounded-lg text-xs font-black text-white"
                     style="background: rgba(201,169,110,0.9); backdrop-filter: blur(4px);">
                    {{ $model->year }}
                </div>
                @endif
            </a>

            {{-- Content --}}
            <div class="p-5 flex flex-col flex-1">
                <a href="{{ route('tractors.show', [$brand->slug, $type->slug, $model->slug]) }}">
                    <h3 class="font-black text-[#1A1A2E] text-lg mb-1 group-hover:text-[#C9A96E] transition-colors duration-200 line-clamp-1">
                        {{ $model->name }}
                    </h3>
                </a>

                @if($model->short_description ?? false)
                <p class="text-sm text-gray-400 mb-4 line-clamp-2 leading-relaxed">{{ $model->short_description }}</p>
                @endif

                {{-- Divider --}}
                <div class="h-px bg-gray-100 my-4 mt-auto"></div>

                {{-- Actions --}}
                <div class="flex gap-2">

                    {{-- Request Now --}}
                    <form action="{{ route('cart.add') }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="type" value="tractor">
                        <input type="hidden" name="id" value="{{ $model->id }}">
                        <button type="submit"
                                class="w-full flex items-center justify-center gap-1.5 py-2.5 rounded-xl font-black text-xs uppercase tracking-widest text-white bg-[#1A1A2E] hover:bg-[#2d2d4e] transition-all duration-300">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            Request
                        </button>
                    </form>

                    {{-- Compare --}}
                    <form action="{{ route('compare.add', $model->slug) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl font-black text-xs uppercase tracking-widest border-2 border-gray-200 text-gray-500 hover:border-[#C9A96E] hover:text-[#C9A96E] transition-all duration-300">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            Compare
                        </button>
                    </form>

                    {{-- View --}}
                    <a href="{{ route('tractors.show', [$brand->slug, $type->slug, $model->slug]) }}"
                       class="flex items-center justify-center w-10 h-10 rounded-xl border-2 border-gray-200 text-gray-400 hover:border-[#C9A96E] hover:text-[#C9A96E] transition-all duration-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </a>

                </div>
            </div>
        </div>
        @empty
        <div class="col-span-3 flex flex-col items-center justify-center py-24 text-center">
            <div class="w-20 h-20 rounded-2xl bg-gray-100 flex items-center justify-center mb-5">
                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <h3 class="font-black text-gray-300 text-xl mb-2">No Models Available</h3>
            <p class="text-sm text-gray-400">Check back soon for available models in this category.</p>
        </div>
        @endforelse
    </div>

</section>

@endsection
