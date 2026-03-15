@extends('layouts.app')

@php
    $locale       = app()->getLocale();
    $branch       = $branches->first(); // ✅ فرع واحد بس
@endphp

@section('title', $branch->name ?? 'Contact Us')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-emerald-50">
    
    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-gradient-to-r from-[#1B6B6B] to-[#145555] text-white py-32 lg:py-40">
        <div class="absolute inset-0 bg-black/20"></div>
        
        @if($branch->hero_image_path)
            <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" 
                 style="background-image: url('{{ Storage::url($branch->hero_image_path) }}')"></div>
        @endif

        <div class="relative z-10 container mx-auto px-6 lg:px-8">
            <div class="max-w-4xl mx-auto text-center">
                {{-- Badge --}}
                @if($branch->hero_title)
                    <div class="inline-flex items-center gap-3 mb-8 p-4 bg-white/10 backdrop-blur-xl rounded-3xl border border-white/20">
                        <div class="w-3 h-3 bg-gradient-to-r from-emerald-400 to-teal-400 rounded-full animate-ping"></div>
                        <span class="text-lg font-bold uppercase tracking-wider">{{ $branch->hero_title }}</span>
                    </div>
                @endif

                {{-- Main Title --}}
                @if($branch->hero_subtitle)
                    <h1 class="text-5xl md:text-7xl lg:text-8xl font-black leading-none mb-8 drop-shadow-2xl">
                        {{ $branch->hero_subtitle }}
                    </h1>
                @endif

                {{-- Description --}}
                @if($branch->hero_description)
                    <p class="text-xl md:text-2xl text-white/90 max-w-2xl mx-auto mb-12 leading-relaxed">
                        {{ $branch->hero_description }}
                    </p>
                @endif
            </div>
        </div>
    </section>

    {{-- Branch Details --}}
    <section class="py-24 lg:py-32">
        <div class="container mx-auto px-6 lg:px-8">
            <div class="max-w-4xl mx-auto grid md:grid-cols-2 gap-12 lg:gap-20 items-center">
                
                {{-- Branch Info --}}
                <div class="space-y-8">
                    <div>
                        <h2 class="text-4xl lg:text-5xl font-black text-gray-900 mb-6">
                            {{ $branch->name }}
                        </h2>
                        
                        {{-- Location --}}
                        @if($branch->full_location ?? ($branch->city ?? $branch->address))
                            <div class="flex items-start gap-4 p-6 bg-white/60 backdrop-blur-xl rounded-3xl border border-white/50 shadow-xl">
                                <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl flex items-center justify-center flex-shrink-0 mt-1">
                                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657
