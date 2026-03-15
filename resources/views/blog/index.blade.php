@extends('layouts.app')

@php
    $locale = app()->getLocale();
@endphp

@php
    $pageTitle = $locale === 'ar'
        ? 'المقالات والموارد — سوبيك'
        : 'Resources & Insights — Sobek';
@endphp

@section('title', $pageTitle)

@section('content')

<section class="relative py-16 md:py-20 overflow-hidden" style="background: #f8f6f1;">

    <div class="relative max-w-7xl mx-auto px-6 md:px-10 lg:px-14">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-10">
            <div>
                <span class="text-[11px] font-black tracking-[0.4em] uppercase text-[#1B6B6B] block mb-2">
                    {{ $locale === 'ar' ? 'المدونة' : 'Blog' }}
                </span>

                @php
                    $headerTitle = $locale === 'ar'
                        ? (config('sobek.blog.header_title_ar') ?? 'نصائح الصيانة وقصص من أرض الواقع')
                        : (config('sobek.blog.header_title_en') ?? 'Insights, maintenance tips & field stories');

                    $headerSubtitle = $locale === 'ar'
                        ? (config('sobek.blog.header_subtitle_ar')
                            ?? 'مقالات لمساعدتك على الاستفادة القصوى من الجرارات، المعدات، وقطع الغيار — من حيث الإعداد، الصيانة، وحالات الاستخدام الفعلية.')
                        : (config('sobek.blog.header_subtitle_en')
                            ?? 'Articles to help you get the most from your tractors, implements and spare parts — setup, maintenance, and real-world use cases.');
                @endphp

                <h1 class="font-black text-2xl md:text-3xl tracking-tight leading-tight text-[#1A1A2E]">
                    {{ $headerTitle }}
                </h1>

                <p class="mt-3 text-sm text-gray-500 max-w-xl">
                    {{ $headerSubtitle }}
                </p>
            </div>
        </div>

        {{-- Posts list --}}
        @if($posts->count())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-7">
                @foreach($posts as $post)
                    @php
                        $title = $locale === 'ar'
                            ? ($post->title_ar ?? $post->title_en ?? $post->title)
                            : ($post->title_en ?? $post->title_ar ?? $post->title);

                        $excerpt = $locale === 'ar'
                            ? ($post->excerpt_ar ?? $post->excerpt_en ?? $post->excerpt)
                            : ($post->excerpt_en ?? $post->excerpt_ar ?? $post->excerpt);
                    @endphp

                    <a href="{{ route('blog.show', $post->slug) }}"
                       class="group relative rounded-3xl overflow-hidden bg-white
                              border border-gray-200 hover:border-[#1B6B6B]
                              shadow-sm hover:shadow-md
                              transition-all duration-300 hover:-translate-y-1">

                        @if($post->featured_image)
                            <img src="{{ Storage::url($post->featured_image) }}"
                                 alt="{{ $title }}"
                                 class="w-full h-40 md:h-44 object-cover
                                        group-hover:scale-105 transition-transform duration-700">
                        @endif

                        <div class="p-5 md:p-6 space-y-3">
                            <p class="text-[11px] font-semibold tracking-[0.24em] uppercase text-gray-400">
                                {{ $post->published_at
                                    ? $post->published_at->format('M d, Y')
                                    : ($locale === 'ar' ? 'مسودة' : 'Draft') }}
                            </p>

                            @if($title)
                                <h2 class="text-sm md:text-[15px] font-black text-[#1A1A2E] group-hover:text-[#1B6B6B] transition-colors leading-snug">
                                    {{ $title }}
                                </h2>
                            @endif

                            @if($excerpt)
                                <p class="text-[12px] text-gray-500 line-clamp-3">
                                    {{ $excerpt }}
                                </p>
                            @endif

                            <div class="flex items-center justify-between pt-1">
                                <span class="inline-flex items-center gap-1 text-[11px] uppercase tracking-[0.18em] text-[#1B6B6B] group-hover:text-[#145555]">
                                    {{ $locale === 'ar' ? 'اقرأ' : 'Read' }}
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M7 17L17 7M17 7H7M17 7v10"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        @else
            <p class="text-sm text-gray-400">
                {{ $locale === 'ar'
                    ? 'لا توجد مقالات منشورة بعد. الرجاء التحقق لاحقاً.'
                    : 'No resources published yet. Check back soon.' }}
            </p>
        @endif

    </div>
</section>

@endsection
