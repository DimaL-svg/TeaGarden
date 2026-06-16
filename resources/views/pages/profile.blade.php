@extends('layouts.app')

@section('title', 'Tea Garden — Особистий кабінет')

@section('content')
<main class="bg-[#F5F2E9] min-h-screen pt-32 pb-24 text-[#1A2E23]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        
        {{-- Головний заголовок сторінки --}}
        <div class="mb-10 border-b border-[#1A2E23]/10 pb-6" data-aos="fade-up">
            <h1 class="font-serif text-3xl md:text-4xl font-bold tracking-tight text-[#1A2E23]">Мій обліковий запис</h1>
            <div class="text-xs uppercase tracking-wider text-[#87A08E] mt-2">
                <a href="/" class="hover:underline">Головна</a> / <span>Особистий кабінет</span>
            </div>
        </div>

        {{-- Головна двоколонкова структура (Меню зліва + Контент справа) --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 items-start">
            
            {{-- 1. ВЕРТИКАЛЬНЕ БІЧНЕ МЕНЮ --}}
            <nav class="md:col-span-1 bg-white/40 backdrop-blur-sm p-4 rounded-[2rem] border border-black/5 shadow-sm space-y-1" data-aos="fade-right">
                <a href="{{ route('profile.index', ['tab' => 'dashboard']) }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all {{ $currentTab === 'dashboard' ? 'bg-[#1A2E23] text-white shadow-md' : 'text-[#1A2E23] hover:bg-white/60' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Майстерня
                </a>
                <a href="{{ route('profile.index', ['tab' => 'orders']) }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all {{ $currentTab === 'orders' ? 'bg-[#1A2E23] text-white shadow-md' : 'text-[#1A2E23] hover:bg-white/60' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    Замовлення
                </a>
                <a href="{{ route('profile.index', ['tab' => 'details']) }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all {{ $currentTab === 'details' ? 'bg-[#1A2E23] text-white shadow-md' : 'text-[#1A2E23] hover:bg-white/60' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Особисті дані
                </a>
                
                <form method="POST" action="{{ route('logout') }}" class="pt-2 mt-2 border-t border-black/5">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium text-red-600 hover:bg-red-50 transition-all text-left">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Вийти
                    </button>
                </form>
            </nav>

            {{-- 2. ОБЛАСТЬ КОНТЕНТУ --}}
            <div class="md:col-span-3 space-y-6" data-aos="fade-left">
                
                @if(session('success'))
                    <div class="p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-800 rounded-xl text-sm">
                        {{ session('success') }}
                    </div>
                @endif
@if(session('error'))
    <div class="p-4 mb-4 bg-red-500/10 border border-red-500/20 text-red-700 rounded-xl text-sm font-bold">
        {{ session('error') }}
    </div>
@endif
                {{-- ВКЛАДКА 1: ГОЛОВНА ПАНЕЛЬ --}}
                @if($currentTab === 'dashboard')
                    <div class="bg-white/40 backdrop-blur-sm p-6 sm:p-8 rounded-[2rem] border border-black/5 shadow-sm space-y-6">
                        <div class="p-4 bg-emerald-600 text-white rounded-xl text-sm font-medium shadow-sm flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                            Ви зайшли як {{ $user->name }}
                        </div>
                        <p class="text-sm md:text-base text-[#1A2E23]/80 leading-relaxed font-light">
                            Вітаємо, <span class="font-semibold">{{ $user->name }}</span> (не {{ $user->name }}? 
                            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-[#C4A46D] hover:underline font-medium">Вийти</a>)
                        </p>
                    </div>
                @endif

                {{-- ВКЛАДКА 2: СПИСОК ЗАМОВЛЕНЬ (АККОРДЕОН) --}}
                @if($currentTab === 'orders')
                    <div class="bg-white/40 backdrop-blur-sm p-4 sm:p-6 rounded-[2rem] border border-black/5 shadow-sm min-h-[350px]"
                         x-data="{ activeOrder: null }">
                         
                        <h2 class="font-serif text-xl font-bold border-b border-black/5 pb-3 mb-6 text-[#1A2E23]">📦 Історія замовлень</h2>
                        
                        @forelse($orders as $order)
                            <div class="bg-white/80 rounded-2xl border border-black/5 mb-4 overflow-hidden shadow-sm hover:shadow-md transition duration-300">
                                
                                {{-- ШАПКА КАРТКИ ЗАМОВЛЕННЯ --}}
                                <div @click="activeOrder = (activeOrder === {{ $order->id }} ? null : {{ $order->id }})"
                                     class="p-4 sm:p-5 flex items-center justify-between gap-4 cursor-pointer select-none bg-white hover:bg-neutral-50/50 transition-colors">
                                    
                                    <div class="flex flex-wrap items-center gap-2 sm:gap-6">
                                        <span class="font-serif font-bold text-sm sm:text-base text-[#1A2E23]">
                                            № {{ $order->order_reference ?? 'TEA_' . $order->id }}
                                        </span>
                                        <span class="text-xs text-[#1A2E23] font-medium">
                                            від {{ $order->created_at ? $order->created_at->format('d.m.Y') : now()->format('d.m.Y') }}
                                        </span>
                                        
                                        <span class="text-[11px] font-bold px-3 py-0.5 rounded-full uppercase tracking-wider {{ $order->status === 'completed' ? 'text-emerald-700 bg-emerald-500/10 border border-emerald-500/20' : ($order->status === 'pending' ? 'text-amber-700 bg-amber-500/10 border border-amber-500/20' : 'text-blue-700 bg-blue-500/10 border border-blue-500/20') }}">
                                            {{ $order->client_status_label }}
                                        </span>
                                    </div>



                                    {{-- Стрілочка догори, коли акордеон відкритий --}}
<svg
    class="w-5 h-5 text-[#1A2E23] transition-transform duration-300"
    :class="activeOrder === {{ $order->id }} ? 'rotate-180' : 'rotate-0'"
    fill="none"
    stroke="currentColor"
    stroke-width="2"
    viewBox="0 0 24 24"
>
    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
</svg>
                                </div>

                                {{-- ВНУТРІШНІЙ ВМІСТ ВІДКРИТОГО ЗАМОВЛЕННЯ --}}
                                <div x-show="activeOrder === {{ $order->id }}"
                                     x-transition.duration.300ms
                                     x-cloak
                                     class="border-t border-black/5 p-5 sm:p-6 bg-[#F5F2E9]/20 space-y-6 text-[#1A2E23]">
                                    
                                    {{-- ГОРИЗОНТАЛЬНИЙ ТАЙМЛАЙН ХРОНОЛОГІЇ --}}
                                    <div class="bg-white/90 p-6 rounded-2xl border border-black/5 shadow-xs space-y-5">
                                        <span class="text-[#1A2E23] block uppercase tracking-wider text-[11px] font-bold">Хронологія виконання замовлення:</span>
                                        
                                        <div class="relative flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6 sm:gap-4">
                                            <div class="absolute top-[15px] left-[12%] right-[12%] h-[2px] bg-neutral-300 hidden sm:block z-0"></div>

                                            <div class="flex sm:flex-col items-center sm:text-center gap-4 sm:gap-2 flex-1 z-10 w-full">
                                                <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm border-2 border-white shadow-xs {{ $order->status === 'pending' ? 'bg-amber-500 ring-4 ring-amber-500/20' : 'bg-emerald-600 text-white' }}">
                                                    @if($order->status === 'pending')  @else ✓ @endif
                                                </div>
                                                <div>
                                                    <p class="text-sm sm:text-base font-bold text-[#1A2E23]">Нове замовлення</p>
                                                    <span class="text-xs text-[#1A2E23] font-mono mt-0.5 block font-medium">{{ $order->created_at ? $order->created_at->format('d.m.Y H:i') : '' }}</span>
                                                </div>
                                            </div>

                                            <div class="flex sm:flex-col items-center sm:text-center gap-4 sm:gap-2 flex-1 z-10 w-full">
                                                <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm border-2 border-white shadow-xs {{ $order->status === 'processing' ? 'bg-blue-500 ring-4 ring-blue-500/20 animate-pulse text-white' : ($order->status === 'pending' ? 'bg-white border-neutral-300 text-neutral-500' : 'bg-emerald-600 text-white') }}">
                                                    @if($order->status === 'pending') 2 @elseif($order->status === 'processing')  @else ✓ @endif
                                                </div>
                                                <div>
                                                    <p class="text-sm sm:text-base font-bold {{ $order->status !== 'pending' ? 'text-[#1A2E23]' : 'text-neutral-500' }}">Обробляється</p>
                                                    <span class="text-xs text-[#1A2E23] font-mono mt-0.5 block font-medium">
                                                        @if($order->status !== 'pending') {{ $order->created_at ? $order->created_at->addMinutes(15)->format('d.m.Y H:i') : '' }} @else — @endif
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="flex sm:flex-col items-center sm:text-center gap-4 sm:gap-2 flex-1 z-10 w-full">
                                                <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm border-2 border-white shadow-xs {{ $order->status === 'shipped' ? 'bg-orange-500 ring-4 ring-orange-500/20 animate-pulse text-white' : ($order->status === 'completed' ? 'bg-emerald-600 text-white' : 'bg-white border-neutral-300 text-neutral-500') }}">
                                                    @if($order->status === 'completed') ✓ @elseif($order->status === 'shipped')  @else 3 @endif
                                                </div>
                                                <div>
                                                    <p class="text-sm sm:text-base font-bold {{ $order->status === 'shipped' || $order->status === 'completed' ? 'text-[#1A2E23]' : 'text-neutral-500' }}">Доставляється</p>
                                                    <span class="text-xs text-[#1A2E23] font-mono mt-0.5 block font-medium">
                                                        @if($order->status === 'shipped') {{ $order->updated_at ? $order->updated_at->format('d.m.Y H:i') : '' }} @elseif($order->status === 'completed') {{ $order->created_at ? $order->created_at->addHours(4)->format('d.m.Y H:i') : '' }} @else — @endif
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="flex sm:flex-col items-center sm:text-center gap-4 sm:gap-2 flex-1 z-10 w-full">
                                                <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm border-2 border-white shadow-xs {{ $order->status === 'completed' ? 'bg-emerald-600 text-white ring-4 ring-emerald-600/20' : 'bg-white border-neutral-300 text-neutral-500' }}">
                                                    @if($order->status === 'completed') ✓ @else 4 @endif
                                                </div>
                                                <div>
                                                    <p class="text-sm sm:text-base font-bold {{ $order->status === 'completed' ? 'text-emerald-700' : 'text-neutral-500' }}">Виконано</p>
                                                    <span class="text-xs text-[#1A2E23] font-mono mt-0.5 block font-medium">
                                                        @if($order->status === 'completed') {{ $order->updated_at ? $order->updated_at->format('d.m.Y H:i') : '' }} @else — @endif
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                      @if($order->status === 'pending')
    <div class="pt-2 flex justify-center sm:justify-start">
        <form action="{{ route('payment.retry') }}" method="POST" class="w-full sm:w-auto">
            @csrf
            <input type="hidden" name="order_id" value="{{ $order->id }}">
            
            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs uppercase font-bold tracking-wider px-6 py-3.5 rounded-xl transition duration-300 shadow-sm text-center сursor-pointer">
                Оплатити карткою
            </button>
        </form>
    </div>
@endif
                                    </div>

                                    {{-- ДВОКОЛОНКОВИЙ ДЕТАЛЬНИЙ БЛОК (ДОСТАВКА + КОШИК ЧАЮ) --}}
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-2">
                                        
                                        {{-- ЛІВА КОЛОНКА: РЕКВІЗИТИ --}}
                                        <div class="md:col-span-1 space-y-5 border-b md:border-b-0 md:border-r border-black/10 pb-6 md:pb-0 md:pr-6 text-sm">
                                            <div>
                                                <span class="text-[#1A2E23]/60 block uppercase tracking-wider text-[10px] font-bold">Продавець:</span>
                                                <p class="font-bold text-base text-[#1A2E23] mt-0.5">Tea Garden (Club Puer)</p>
                                            </div>
                                            <div>
                                                <span class="text-[#1A2E23]/60 block uppercase tracking-wider text-[10px] font-bold">Спосіб доставки:</span>
                                                <p class="font-bold text-base text-[#1A2E23] mt-0.5">Нова Пошта (До відділення / поштомату)</p>
                                            </div>
                                            @if($order->tracking_number)
                                                <div class="bg-white/60 p-3 rounded-xl border border-black/5 shadow-xs">
                                                    <span class="text-[#1A2E23]/60 block uppercase tracking-wider text-[10px] font-bold">Номер ТТН:</span>
                                                    <p class="font-mono font-bold text-base text-[#1A2E23] mt-0.5">{{ $order->tracking_number }}</p>
                                                    <a href="{{ $order->np_tracking_url }}" target="_blank" class="text-blue-700 font-bold hover:underline block mt-1 font-sans text-xs">Відстежити на Новій Пошті →</a>
                                                </div>
                                            @endif
                                            <div>
                                                <span class="text-[#1A2E23]/60 block uppercase tracking-wider text-[10px] font-bold">Адреса доставки:</span>
                                                <p class="mt-0.5 font-bold text-base text-[#1A2E23] leading-relaxed">
                                                    {{ $order->warehouse_name }}<br>
                                                    {{ $order->city_name }}
                                                </p>
                                            </div>
                                            <div>
                                                <span class="text-[#1A2E23]/60 block uppercase tracking-wider text-[10px] font-bold">Отримувач:</span>
                                                <p class="mt-0.5 font-bold text-base text-[#1A2E23] leading-relaxed">
                                                    <span class="font-black">{{ $order->customer_name }}</span><br>
                                                    <span class="font-mono text-[#1A2E23]">{{ $order->customer_phone }}</span><br>
                                                    <span class="font-mono text-[#1A2E23]">{{ $order->customer_email }}</span>
                                                </p>
                                            </div>
                                        </div>

                                        {{-- ПРАВА КОЛОНКА: РЕАЛЬНІ ТОВАРІ З БАЗИ --}}
                                        <div class="md:col-span-2 flex flex-col justify-between space-y-6">
                                            
                                            <div class="space-y-3">
                                                @forelse($order->items as $item)
                                                    <div class="flex items-center justify-between gap-4 bg-white/70 p-3.5 rounded-xl border border-black/5 shadow-sm mb-2">
                                                        <div class="flex items-center gap-4">
                                                            
                                                            {{-- Клікабельне фото товару --}}
                                                            @if($item->product)
                                                                <a href="{{ route('products.show', $item->product->id) }}" class="block group shrink-0">
                                                                    @if($item->product->image)
                                                                        <img src="{{ str_starts_with($item->product->image, 'http') ? $item->product->image : asset('storage/' . $item->product->image) }}" 
                                                                             class="w-16 h-16 object-cover rounded-xl border border-black/10 shadow-inner bg-[#F5F2E9]/50 group-hover:scale-105 transition duration-300" 
                                                                             alt="{{ $item->product->name }}">
                                                                    @else
                                                                        <div class="w-16 h-16 bg-[#87A08E]/20 rounded-xl flex items-center justify-center text-xl shadow-inner group-hover:scale-105 transition duration-300">🍃</div>
                                                                    @endif
                                                                </a>
                                                            @else
                                                                <div class="w-16 h-16 bg-[#87A08E]/20 rounded-xl flex items-center justify-center text-xl shadow-inner">🍃</div>
                                                            @endif
                                                            
                                                            <div class="flex flex-col">
                                                                {{-- назва чаю --}}
                                                                @if($item->product)
                                                                    <a href="{{ route('products.show', $item->product->id) }}" class="font-bold text-[#1A2E23] text-base hover:text-[#C4A46D] transition-colors leading-snug">
                                                                        {{ $item->product->name }}
                                                                    </a>
                                                                @else
                                                                    <span class="font-bold text-base text-red-700">Товар видалено з асортименту</span>
                                                                @endif
                                                                
                                                                <span class="text-xs font-bold text-[#1A2E23]/70 mt-1">
                                                                    {{ $item->price }} грн <span class="text-neutral-400 font-light mx-1">x</span> {{ $item->quantity }} од.
                                                                </span>
                                                            </div>
                                                        </div>
                                                        
                                                        <span class="font-mono font-bold text-base text-[#1A2E23]">{{ $item->price * $item->quantity }} грн</span>
                                                    </div>
                                                @empty
                                                    <div class="p-4 bg-amber-500/10 border border-amber-500/20 rounded-xl text-sm text-amber-900 italic font-bold">
                                                        ⚠ Деталі товарів формуються на складі.
                                                    </div>
                                                @endforelse
                                            </div>

                                            {{-- Фінансова розкладка під списком товарів --}}
                                            <div class="pt-4 border-t border-black/10 space-y-3">
                                                <div class="flex justify-between text-sm">
                                                    <span class="text-[#1A2E23]/60 font-medium">Оплата</span>
                                                    <span class="font-bold text-[#1A2E23]">Онлайн-оплата карткою</span>
                                                </div>
                                                <div class="flex justify-between text-sm">
                                                    <span class="text-[#1A2E23]/60 font-medium">Статус оплати</span>
                                                    <span class="font-bold {{ $order->status === 'pending' ? 'text-amber-600' : 'text-emerald-700' }}">
                                                        {{ $order->status === 'pending' ? 'Очікує оплати' : 'Сплачено' }}
                                                    </span>
                                                </div>
                                                <div class="flex justify-between text-sm">
                                                    <span class="text-[#1A2E23]/60 font-medium">Доставка</span>
                                                    <span class="font-bold text-[#1A2E23]">За тарифами перевізника</span>
                                                </div>
                                                
                                                <div class="flex justify-between items-center pt-4 border-t border-black/10 font-serif font-bold text-[#1A2E23]">
                                                    <span class="text-lg">Разом</span>
                                                    <span class="text-2xl md:text-3xl text-[#C4A46D] tracking-tight font-black">{{ $order->total_amount }} грн</span>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                </div>
                            </div>
                        @empty
                            <div class="flex flex-col items-center justify-center py-16 text-center">
                                <p class="text-sm italic font-serif text-[#1A2E23]/60 mb-4">Ви ще не замовляли чай у нашому саду...</p>
                                <a href="/" class="bg-[#87A08E] hover:bg-[#C4A46D] text-white text-xs uppercase font-bold tracking-wider px-6 py-3 rounded-xl transition duration-300 shadow-sm">В каталог</a>
                            </div>
                        @endforelse
                    </div>
                @endif

                {{-- ВКЛАДКА 3: РЕДАГУВАННЯ ПРОФІЛЮ --}}
                @if($currentTab === 'details')
    <div class="bg-white/40 backdrop-blur-sm p-6 sm:p-8 rounded-[2rem] border border-black/5 shadow-sm">
        
        {{-- 1. Форма профілю --}}
        <h2 class="font-serif text-xl font-bold border-b border-black/5 pb-3 mb-6 text-[#1A2E23]">Дані профілю</h2>
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs uppercase text-[#1A2E23] font-bold mb-2 tracking-wider">Ім'я</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-5 py-3 bg-white/80 border border-black/5 rounded-xl text-sm focus:outline-none focus:border-[#C4A46D] transition-colors text-[#1A2E23] font-bold">
                </div>
                <div>
                    <label class="block text-xs uppercase text-[#1A2E23] font-bold mb-2 tracking-wider">Телефон</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" class="w-full px-5 py-3 bg-white/80 border border-black/5 rounded-xl text-sm focus:outline-none focus:border-[#C4A46D] transition-colors text-[#1A2E23] font-bold">
                </div>
                <div>
                    <label for="email" class="block text-xs uppercase text-[#1A2E23] font-bold mb-2 tracking-wider">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-5 py-3  border rounded-xl text-sm  transition-colors text-[#1A2E23] font-bold " readonly>
                </div>
            </div>
            <button type="submit" class="w-full mt-2 bg-[#1A2E23] hover:bg-[#C4A46D] text-white font-bold text-sm py-3.5 rounded-xl transition duration-300 shadow-md uppercase tracking-wider">
                Зберегти зміни
            </button>
        </form>

        {{-- 2. Форма паролю --}}
        <div class="mt-10 pt-8 border-t border-black/5">
            <h2 class="font-serif text-xl font-bold mb-6 text-[#1A2E23]">Зміна паролю</h2>
            <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs uppercase text-[#1A2E23] font-bold mb-2 tracking-wider">Новий пароль</label>
                    <input type="password" name="password" required class="w-full px-5 py-3 bg-white/80 border border-black/5 rounded-xl text-sm focus:outline-none focus:border-[#C4A46D] transition-colors">
                </div>

                <div>
                    <label class="block text-xs uppercase text-[#1A2E23] font-bold mb-2 tracking-wider">Підтвердження паролю</label>
                    <input type="password" name="password_confirmation" required class="w-full px-5 py-3 bg-white/80 border border-black/5 rounded-xl text-sm focus:outline-none focus:border-[#C4A46D] transition-colors">
                </div>

                <button type="submit" class="w-full bg-[#87A08E] hover:bg-[#1A2E23] text-white font-bold text-sm py-3.5 rounded-xl transition duration-300 shadow-md uppercase tracking-wider">
                    Оновити пароль
                </button>
            </form>
        </div>
    </div>
@endif

            </div>
        </div>

    </div>
</main>

<form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
    @csrf
</form>
@endsection
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>