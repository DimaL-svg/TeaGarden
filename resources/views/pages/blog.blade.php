@extends('layouts.app')

@section('title', 'Tea Garden — Часопис')

@section('meta_description', 'Чайний часопис Мистецтво чаювання. Гайди з правильного заварювання Шу та Шен пуерів, ефекти Габа чаю та чайні ритуали.')

@section('content')
    <div class="bg-[#F5F2E9] min-h-screen pt-10 pb-24">
        <div class="max-w-7xl mx-auto px-6">

            {{-- Заголовок розділу --}}
            <div class="mb-16 text-center" data-aos="fade-up">
                <span class="text-[#87A08E] font-medium uppercase tracking-[0.3em] text-xs mb-3 block">
                    Часопис Tea Garden
                </span>
                <h1 class="font-serif text-4xl md:text-6xl text-[#1A2E23] font-bold">Мистецтво чаювання</h1>
                <div class="w-24 h-[2px] bg-[#C4A46D] mx-auto mt-6"></div>
            </div>

            {{-- Сітка статей з бази даних --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 relative z-10">

                @forelse($articles as $article)
                    <article
                        class="group bg-white/40 backdrop-blur-sm p-5 rounded-[2.5rem] border border-black/5 shadow-sm hover:shadow-xl transition-all duration-500"
                        data-aos="fade-up">

                        <div class="relative h-64 overflow-hidden rounded-[2rem] mb-6">
                            <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}"
                                 class="w-full h-full object-cover transition duration-700 group-hover:scale-105">

                            <div class="absolute top-4 left-4">
                                <span class="bg-[#1A2E23] text-[#F5F2E9] px-4 py-1 rounded-full text-xs font-medium uppercase tracking-wider">
                                    {{ $article->tag }}
                                </span>
                            </div>
                        </div>

                        <div class="px-2 pb-2">
                            <span class="text-[#87A08E] text-xs font-bold uppercase tracking-widest block mb-2">
                                {{ \Carbon\Carbon::parse($article->published_at)->isoFormat('DD MMMM YYYY') }}
                            </span>

                            <h3 class="font-serif text-2xl text-[#1A2E23] group-hover:text-[#C4A46D] transition-colors mb-3 leading-snug">
                                {{ $article->title }}
                            </h3>

                            <p class="text-[#1A2E23]/60 text-sm leading-relaxed mb-6 line-clamp-3 font-light">
                                {{ $article->excerpt }}
                            </p>

                            <a href="{{ route('articles.show', $article->slug) }}"
                               class="inline-flex items-center gap-2 text-sm text-[#1A2E23] font-semibold tracking-wider uppercase group-hover:text-[#C4A46D] transition-colors">
                                Читати далі
                                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                </svg>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-center py-12 text-[#1A2E23]/50 italic font-serif">
                        Свіжі статті ще заварюються майстром...
                    </div>
                @endforelse

            </div>

        </div>
    </div>
@endsection