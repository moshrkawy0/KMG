@extends('layouts.app')

@php
    $locale = app()->getLocale();

    $title = $locale === 'ar'
        ? ($post->title_ar ?? $post->title_en ?? $post->title)
        : ($post->title_en ?? $post->title_ar ?? $post->title);

    $excerpt = $locale === 'ar'
        ? ($post->excerpt_ar ?? $post->excerpt_en ?? $post->excerpt)
        : ($post->excerpt_en ?? $post->excerpt_ar ?? $post->excerpt);

    $body = $locale === 'ar'
        ? ($post->body_ar ?? $post->body_en ?? $post->body)
        : ($post->body_en ?? $post->body_ar ?? $post->body);
@endphp

@section('title',
    $title
        ? ($locale === 'ar'
            ? ($title . ' — موارد سوبيك')
            : ($title . ' — Sobek Resources'))
        : ($locale === 'ar'
            ? 'موارد سوبيك'
            : 'Sobek Resources')
)

@section('content')

<section class="relative pt-16 pb-14 md:pt-20 md:pb-20 overflow-hidden" style="background: #f8f6f1;">

    <div class="relative max-w-5xl mx-auto px-6 md:px-10 lg:px-14">

        {{-- Back + date --}}
        <div class="flex items-center justify-between gap-3 mb-6 text-[11px] uppercase tracking-[0.22em] text-gray-400">
            <a href="{{ route('blog.index') }}"
               class="inline-flex items-center gap-1.5 text-gray-500 hover:text-[#1B6B6B] transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 19l-7-7 7-7"/>
                </svg>
                {{ $locale === 'ar' ? 'العودة للمدونة' : 'Back to blog' }}
            </a>

            @if($post->published_at)
                <span>{{ $post->published_at->format('M d, Y') }}</span>
            @endif
        </div>

        {{-- Title + excerpt --}}
        <header class="mb-8 md:mb-10">
            @if($title)
                <h1 class="font-black text-2xl md:text-3xl lg:text-4xl tracking-tight leading-tight mb-3 text-[#1A1A2E]">
                    {{ $title }}
                </h1>
            @endif

            @if($excerpt)
                <p class="text-sm md:text-[15px] text-gray-500 max-w-3xl">
                    {{ $excerpt }}
                </p>
            @endif
        </header>

        {{-- Featured image --}}
        @if($post->featured_image)
            <div class="mb-8 md:mb-10 rounded-3xl overflow-hidden border border-gray-200 bg-white shadow-sm">
                <img src="{{ Storage::url($post->featured_image) }}"
                     alt="{{ $title }}"
                     class="w-full h-[220px] md:h-[320px] lg:h-[380px] object-cover">
            </div>
        @endif

        {{-- Content --}}
        <div class="max-w-3xl">
            @if($body)
                <article
                    class="prose prose-sm md:prose-base lg:prose-lg max-w-none
                           prose-headings:font-black prose-headings:tracking-tight
                           prose-h1:text-[#1A1A2E] prose-h2:text-[#1A1A2E] prose-h3:text-[#1A1A2E]
                           prose-p:text-gray-600 prose-li:text-gray-600 prose-strong:text-[#1A1A2E]
                           prose-a:text-[#1B6B6B] prose-a:no-underline hover:prose-a:underline
                           prose-img:rounded-2xl prose-img:border prose-img:border-gray-200
                           prose-blockquote:border-l-[#1B6B6B] prose-blockquote:text-gray-500
                           prose-code:text-[0.85em] prose-code:bg-gray-100 prose-code:px-1.5 prose-code:py-0.5 prose-code:rounded-md"
                >
                    {!! $body !!}
                </article>
            @endif
        </div>

        {{-- Related posts --}}
        @if($related->count())
            <section class="mt-12 md:mt-16 border-t border-gray-200 pt-8">
                <h2 class="text-[12px] font-black uppercase tracking-[0.26em] text-gray-400 mb-5">
                    {{ $locale === 'ar' ? 'موارد ذات صلة' : 'Related resources' }}
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach($related as $item)
                        @php
                            $itemTitle = $locale === 'ar'
                                ? ($item->title_ar ?? $item->title_en ?? $item->title)
                                : ($item->title_en ?? $item->title_ar ?? $item->title);
                        @endphp

                        <a href="{{ route('blog.show', $item->slug) }}"
                           class="group rounded-2xl overflow-hidden bg-white
                                  border border-gray-200 hover:border-[#1B6B6B]
                                  transition-all duration-300 hover:-translate-y-1 shadow-sm hover:shadow-md">
                            @if($item->featured_image)
                                <img src="{{ Storage::url($item->featured_image) }}"
                                     alt="{{ $itemTitle }}"
                                     class="w-full h-24 object-cover group-hover:scale-105 transition-transform duration-500">
                            @endif
                            <div class="p-4 space-y-2">
                                @if($item->published_at)
                                    <p class="text-[10px] uppercase tracking-[0.22em] text-gray-400">
                                        {{ $item->published_at->format('M d, Y') }}
                                    </p>
                                @endif
                                @if($itemTitle)
                                    <h3 class="text-[13px] font-semibold text-[#1A1A2E] group-hover:text-[#1B6B6B] leading-snug line-clamp-2">
                                        {{ $itemTitle }}
                                    </h3>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

    </div>
</section>

@endsection
