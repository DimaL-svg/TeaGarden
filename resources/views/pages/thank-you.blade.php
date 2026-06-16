@extends('layouts.app')
@section('content')
<main class="py-32 text-center">
    <h1 class="font-serif text-4xl mb-4">Дякуємо за замовлення!</h1>
    <p class="mb-8">Ваш чай вже готується до відправки.</p>
    <a href="{{ route('home') }}" 
       class="bg-[#1A2E23] text-white px-8 py-3 rounded-xl hover:bg-[#C4A46D] transition">
       Перейти до головної сторінки
    </a>
</main>
@endsection