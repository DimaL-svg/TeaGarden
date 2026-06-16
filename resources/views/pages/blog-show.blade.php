@extends('layouts.app')



@section('title', $article->title . ' — Часопис Tea Garden')


@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($article->excerpt), 150, '...'))

@section('og_image', asset('storage/' . $article->image))
@section('content')

<main class="bg-[#F5F2E9] min-h-screen pt-10 pb-24 text-[#1A2E23] container mx-auto px-4">

    <div class="max-w-[800px] mx-auto px-4 sm:px-6">


        <div class="flex items-center gap-3 text-xs md:text-sm uppercase tracking-wider text-[#87A08E] font-medium mb-4">

            <a href="{{ route('articles.index') }}" class="hover:underline transition-all">Часопис</a>

            <span class="text-neutral-300">/</span>

            <span class="text-[#C4A46D]">{{ $article->tag }}</span>

            <span class="text-neutral-300">|</span>

            <span class="font-light text-neutral-500">

                {{ \Carbon\Carbon::parse($article->published_at)->format('d.m.Y в H:i') }}

            </span>

        </div>

        <h1 class="font-serif text-3xl sm:text-4xl md:text-5xl font-bold leading-tight tracking-tight mb-8">

            {{ $article->title }}

        </h1>

        {{-- Велика картинка статті --}}

        <div class="relative w-full h-[250px] sm:h-[380px] md:h-[480px] overflow-hidden rounded-xl shadow-sm border border-black/5 bg-neutral-100 mb-8">

            <img src="{{ asset('storage/' . $article->image) }}"

                 alt="{{ $article->title }}" 

                 class="w-full h-full object-cover transition duration-700 hover:scale-[1.01]">

            <div class="absolute inset-0 bg-black/[0.02]"></div>

        </div>



        {{-- Основне тіло статті (Контент) --}}

        <div class="prose prose-neutral max-w-none text-base sm:text-lg leading-relaxed font-light space-y-6">

            

            {{-- Вступний лід-абзац  --}}

            <p class="text-lg sm:text-xl font-serif italic text-[#1A2E23]/90 border-l-4 border-[#C4A46D] pl-5 my-6 leading-normal">

                {{ $article->excerpt }}

            </p>



            {{-- Вивід HTML-контенту з бази даних --}}

            <div class="article-body space-y-5">

                {!! $article->content !!}

            </div>



        </div>



        {{-- Нижній блок: Теги та кнопка Повернення --}}

        <div class="mt-14 pt-8 border-t border-black/10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">

            <div class="flex items-center gap-2">

                <span class="text-xs uppercase text-neutral-400 font-medium tracking-wider">Тег:</span>

                <span class="bg-white px-3 py-1 text-xs rounded-full border border-black/5 shadow-sm font-medium">

                    #{{ $article->tag }}

                </span>

            </div>



            <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold tracking-wider uppercase text-[#1A2E23] hover:text-[#C4A46D] transition-colors group">

                <svg class="w-4 h-4 transform rotate-180 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>

                </svg>

                Усі матеріали

            </a>

        </div>



    </div>

</main>



{{-- Глобальні стилі для кастомізації HTML-тегів з бази даних --}}

<style>

    .article-body p {

        @apply mb-5 text-[#1A2E23]/80 font-light;

        line-height: 1.75;

    }

    .article-body h2 {

        @apply font-serif text-2xl sm:text-3xl font-bold text-[#1A2E23] mt-10 mb-4 tracking-tight;

    }

    .article-body h3 {

        @apply font-serif text-xl sm:text-2xl font-semibold text-[#1A2E23] mt-8 mb-3;

    }

    .article-body strong {

        @apply font-semibold text-[#1A2E23];

    }

    .article-body ul {

        @apply list-disc list-inside my-5 pl-2 space-y-2 text-[#1A2E23]/80 font-light;

    }

    .article-body li strong {

        @apply font-medium;

    }

</style>

@endsection