@extends('layouts.app')

@section('title', 'Tea Garden — Мій кошик')

@section('content')
<main class="bg-[#F5F2E9] min-h-screen pt-32 pb-24 text-[#1A2E23]">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="mb-10 border-b border-[#1A2E23]/10 pb-6" data-aos="fade-up">
            <h1 class="font-serif text-3xl md:text-4xl font-bold tracking-tight">Мій кошик</h1>
            <div class="text-xs uppercase tracking-wider text-[#87A08E] mt-2">
                <a href="/" class="hover:underline">Головна</a> / <span>Кошик</span>
            </div>
        </div>

        @if(session('success'))
            <div class="p-4 mb-6 bg-emerald-500/10 border border-emerald-500/20 text-emerald-800 rounded-xl text-sm" data-aos="fade-up">
                {{ session('success') }}
            </div>
        @endif

        @if($cart && count($cart) > 0)
            <div class="flex flex-col lg:flex-row gap-8 items-start">
                
{{-- 🍵 1. СПИСОК ТОВАРІВ (Ліва колонка) --}}
<div class="w-full lg:w-2/3" data-aos="fade-right">
    <div class="bg-white/40 backdrop-blur-sm p-4 sm:p-6 rounded-[2rem] border border-black/5 shadow-sm">
        
        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[500px]">
                <thead class="border-b border-black/5 text-[#1A2E23]/60 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="px-4 pb-4">Товар</th>
                        <th class="px-4 pb-4 text-center">Ціна</th>
                        <th class="px-4 pb-4 text-center">Кількість</th>
                        <th class="px-4 pb-4 text-right">Сума</th>
                        <th class="px-4 pb-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @php $total = 0; @endphp
                    @foreach($cart as $id => $details)
                        @php $total += $details['price'] * $details['quantity']; @endphp
                        <tr class="group">
                            {{-- Фото + Назва --}}
                            <td class="px-4 py-5">
                                <div class="flex items-center space-x-4">
                                    <img src="{{ $details['image'] }}" class="w-16 h-16 object-cover rounded-2xl border border-black/5 shadow-sm" alt="{{ $details['name'] }}">
                                    <span class="font-serif font-bold text-base text-[#1A2E23]">{{ $details['name'] }}</span>
                                </div>
                            </td>
                            {{-- Ціна --}}
                            <td class="px-4 py-5 text-center text-sm font-light text-[#1A2E23]/80">
                                {{ $details['price'] }} грн
                            </td>
                            {{-- Кількість --}}
                            <td class="px-4 py-5 text-center">
                                <span class="inline-block bg-white/80 border border-black/5 rounded-xl px-4 py-1.5 text-sm font-medium shadow-sm">
                                    {{ $details['quantity'] }}
                                </span>
                            </td>
                            {{-- Сума --}}
                            <td class="px-4 py-5 text-right font-serif font-bold text-base text-[#1A2E23]">
                                {{ $details['price'] * $details['quantity'] }} грн
                            </td>
                            {{-- Кнопка видалення --}}
                            <td class="px-4 py-5 text-right">
                                <form action="{{ route('cart.remove', $id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-600 transition duration-300 p-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18m-2 0v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6m3 0V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

                <div class="w-full lg:w-1/3" data-aos="fade-left">
                    <div class="bg-white/40 backdrop-blur-sm p-6 md:p-8 rounded-[2rem] border border-black/5 shadow-sm space-y-6">
                        <h2 class="font-serif text-xl font-bold tracking-tight border-b border-black/5 pb-3">Підсумок</h2>
                        
                        <div class="space-y-3 font-light text-sm">
                            <div class="flex justify-between items-center">
                                <span class="text-[#1A2E23]/60">Товари:</span>
                                <span class="font-medium text-[#1A2E23]">{{ $total }} грн</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-[#1A2E23]/60">Доставка:</span>
                                <span class="text-[#87A08E] font-medium text-xs uppercase tracking-wider">За тарифами НП</span>
                            </div>
                        </div>

                        <div class="border-t border-black/5 pt-4 flex justify-between items-center font-serif font-bold text-[#1A2E23]">
                            <span class="text-base">Разом:</span>
                            <span class="text-2xl text-[#C4A46D]">{{ $total }} грн</span>
                        </div>

                        {{-- Кнопка переходу на екран вибору --}}
                        <div class="pt-2">
                            <a href="{{ route('checkout.choice') }}" 
                               class="w-full inline-flex items-center justify-center bg-[#1A2E23] hover:bg-[#C4A46D] text-white font-medium text-xs uppercase tracking-wider py-4 px-6 rounded-xl transition duration-300 shadow-md tracking-widest text-center group">
                                <span>Оформити замовлення →</span>

                            </a>
                        </div>

                        <a href="{{ url('/') }}" class="block text-center text-xs font-light text-[#1A2E23]/60 hover:text-[#1A2E23] transition duration-300">
                            ← Продовжити покупки
                        </a>
                    </div>
                </div>

            </div> 
        @else
            {{-- Пустий кошик --}}
            <div class="text-center py-24 bg-white/30 backdrop-blur-sm rounded-[2rem] border border-black/5 shadow-sm max-w-2xl mx-auto">
                <div class="mb-6 opacity-40 flex justify-center text-[#87A08E]">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                </div>
                <h2 class="font-serif text-2xl font-bold text-[#1A2E23] mb-2">Ваш кошик порожній</h2>
                <p class="text-sm font-light text-[#1A2E23]/60 mb-8">Час наповнити його вишуканим чаєм.</p>
<a href="{{ route('category.show', 'puerh') }}" class="inline-block bg-[#87A08E] text-white text-xs uppercase font-bold tracking-wider px-8 py-3.5 rounded-xl hover:bg-[#1A2E23] transition duration-300 shadow-md">
    Перейти до каталогу
</a>
            </div>
        @endif

    </div>
</main>
@endsection