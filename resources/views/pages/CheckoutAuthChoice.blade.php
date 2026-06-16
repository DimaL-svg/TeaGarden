@extends('layouts.app')

@section('title', 'Tea Garden — Оформлення замовлення')

@section('content')
<main class="bg-[#F5F2E9] min-h-screen pt-32 pb-24 text-[#1A2E23]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
        
        {{-- Заголовок сторінки --}}
        <div class="mb-10 text-center" data-aos="fade-up">
            <h1 class="font-serif text-3xl md:text-4xl font-bold tracking-tight">Оформлення замовлення</h1>
            <div class="text-xs uppercase tracking-wider text-[#87A08E] mt-2">
                <a href="/cart" class="hover:underline">Кошик</a> / <span>Оформлення</span>
            </div>
        </div>

        {{-- Вивід помилок валідації --}}
        @if ($errors->any())
            <div class="max-w-2xl mx-auto mb-6 p-4 bg-red-500/10 border border-red-500/20 text-red-700 rounded-2xl text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Одноколонкова структура по центру --}}
        <div class="max-w-2xl mx-auto space-y-6" data-aos="fade-up">
            
@guest
<div class="bg-white p-8 rounded-[2rem] border border-black/5 shadow-sm text-center">
    <h2 class="font-serif text-xl font-bold mb-6">Вхід до акаунта</h2>
    
    <form action="{{ route('login') }}" method="GET" class="space-y-4 max-w-sm mx-auto">
        @csrf
        <button type="submit" class="w-full bg-[#1A2E23] text-white py-3 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-[#C4A46D] transition">
            Увійти
        </button>
    </form>
</div>
@endguest

            {{-- ГОЛОВНА ФОРМА ОФОРМЛЕННЯ --}}
            <form id="order_form" action="{{ route('payment.create') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="total_amount" value="{{ $totalAmount }}">

                {{-- БЛОК 1: КОНТАКТИ --}}
                <div class="bg-white p-8 sm:p-10 rounded-[2rem] border border-black/5 shadow-sm">
                    <div class="flex items-center justify-center gap-2 border-b border-black/5 pb-4 mb-6">
                        <svg class="w-5 h-5 text-[#1A2E23]/60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <h2 class="font-serif text-xs font-bold tracking-wider uppercase">1. Контакти отримувача</h2>
                    </div>
                    
                    <div class="max-w-2xl mx-auto space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] uppercase text-neutral-400 font-bold mb-2 tracking-wider">Ім'я та прізвище</label>
                                <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" required 
                                       class="w-full px-4 py-3.5 bg-neutral-50/50 border border-neutral-200 rounded-xl text-sm focus:outline-none focus:border-[#1A2E23] transition-colors">
                            </div>
                            <div>
                                <label class="block text-[10px] uppercase text-neutral-400 font-bold mb-2 tracking-wider">Мобільний телефон</label>
                                <input type="tel" name="customer_phone" placeholder="+380" value="{{ old('customer_phone', auth()->user()?->phone) }}" required 
                                       class="w-full px-4 py-3.5 bg-neutral-50/50 border border-neutral-200 rounded-xl text-sm focus:outline-none focus:border-[#1A2E23] transition-colors">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] uppercase text-neutral-400 font-bold mb-2 tracking-wider">Електронна пошта</label>
                            <input type="email" name="customer_email" value="{{ old('customer_email', auth()->user()?->email) }}" required 
                                   class="w-full px-4 py-3.5 bg-neutral-50/50 border border-neutral-200 rounded-xl text-sm focus:outline-none focus:border-[#1A2E23] transition-colors">
                        </div>
                    </div>
                </div>

                {{-- БЛОК 2: ДОСТАВКА --}}
                <div class="bg-white p-8 sm:p-10 rounded-[2rem] border border-black/5 shadow-sm space-y-4">
                    <div class="flex items-center justify-center gap-2 border-b border-black/5 pb-4 mb-2">
                        <svg class="w-5 h-5 text-[#1A2E23]/60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <h2 class="font-serif text-xs font-bold tracking-wider uppercase">2. Спосіб доставки</h2>
                    </div>

                    {{-- Місто --}}
                    <div>
                        <label for="city-input" class="text-[10px] uppercase text-neutral-400 font-bold mb-2 tracking-wider block">Місто доставки (Нова Пошта):</label>
                        <input type="text" list="cities-list" id="city-input" placeholder="Почніть вводити місто..." class="w-full h-14 px-4 bg-neutral-50/50 border border-neutral-200 rounded-xl text-sm text-black focus:outline-none focus:border-[#1A2E23] transition-colors" autocomplete="off">
                        <datalist id="cities-list"></datalist>
                        <input type="hidden" id="real-city-ref" name="city_ref">
                        <input type="hidden" id="real-city-name" name="city_name">
                        <input type="hidden" id="real-warehouse-name" name="warehouse_name">
                    </div>

                    {{-- Відділення --}}
                    <div>
                        <label for="warehouse-select" class="text-[10px] uppercase text-neutral-400 font-bold mb-2 tracking-wider block">Відділення або Поштомат:</label>
                        <div class="relative">
                            <select id="warehouse-select" name="warehouse_ref" class="w-full h-14 px-4 bg-neutral-50/50 border border-neutral-200 rounded-xl text-sm focus:outline-none focus:border-[#1A2E23] text-black font-medium appearance-none transition-colors" disabled>
                                <option value="" class="text-black bg-white">Спочатку введіть та оберіть місто...</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- БЛОК 3: ОПЛАТА --}}
                <div class="bg-white p-8 sm:p-10 rounded-[2rem] border border-black/5 shadow-sm">
                    <div class="flex items-center justify-center gap-2 border-b border-black/5 pb-4 mb-6">
                        <svg class="w-5 h-5 text-[#1A2E23]/60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        <h2 class="font-serif text-xs font-bold tracking-wider uppercase">3. Метод оплати</h2>
                    </div>
                    <div class="max-w-2xl mx-auto">
                        <div class="p-4 bg-white border-2 border-[#1A2E23] rounded-xl flex items-center justify-between text-sm shadow-sm">
                            <div class="flex items-center gap-3">
                                <div class="w-2 h-2 rounded-full bg-[#1A2E23]"></div>
                                <span class="font-medium text-[#1A2E23]">Електронна оплата карткою (WayForPay)</span>
                            </div>
                            <span class="text-[10px] font-bold text-[#C4A46D] uppercase tracking-wider">Онлайн</span>
                        </div>
                    </div>
                </div>

                {{-- БЛОК 4: ВАШЕ ЗАМОВЛЕННЯ ТА ПІДСУМОК --}}
                <div class="bg-[#1A2E23] text-white p-8 sm:p-10 rounded-[2rem] shadow-xl space-y-6">
                    <h3 class="font-serif font-bold text-xl border-b border-white/10 pb-3 tracking-tight text-center text-neutral-100">Ваше замовлення</h3>
                    
                    <div class="max-w-2xl mx-auto space-y-4 max-h-60 overflow-y-auto pr-1 divide-y divide-white/5">
                        @foreach($cart as $id => $item)
                            <div class="flex gap-4 items-center pt-4 first:pt-0">
                                <img src="{{ $item['image'] }}" class="w-14 h-14 object-cover rounded-xl border border-white/10 shadow-sm" alt="">
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-serif font-medium truncate text-neutral-100">{{ $item['name'] }}</h4>
                                    <p class="text-xs opacity-60 mt-0.5">{{ $item['price'] }} грн × {{ $item['quantity'] }}</p>
                                </div>
                                <span class="text-sm font-serif font-bold text-[#C4A46D]">{{ $item['price'] * $item['quantity'] }} грн</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="max-w-2xl mx-auto border-t border-white/10 pt-4 space-y-3 text-xs font-light">
                        <div class="flex justify-between">
                            <span class="opacity-70">Всього позицій:</span>
                            <span>{{ count($cart) }} шт.</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="opacity-70">Доставка:</span>
                            <span class="text-[#87A08E] font-medium text-[10px] uppercase tracking-wider">за тарифами перевізника</span>
                        </div>
                    </div>

                    <div class="max-w-2xl mx-auto border-t border-white/10 pt-4 flex justify-between items-center font-serif font-bold">
                        <span class="text-sm tracking-wide text-neutral-200">До сплати:</span>
                        <span class="text-2xl text-[#C4A46D]">{{ $totalAmount }} грн</span>
                    </div>

                    <div class="max-w-md mx-auto pt-4">
                        <button type="submit" class="w-full text-center bg-[#C4A46D] hover:bg-[#b3935d] text-[#1A2E23] font-bold py-4 rounded-xl transition duration-300 uppercase tracking-widest text-xs shadow-md">
                            Замовлення підтверджую
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
let searchTimeout = null;

// Функція для пошуку міст
document.getElementById('city-input').addEventListener('input', function() {
    const query = this.value.trim();
    const datalist = document.getElementById('cities-list');
    const warehouseSelect = document.getElementById('warehouse-select');
    const hiddenCityInput = document.getElementById('real-city-ref');
    const hiddenCityName = document.getElementById('real-city-name'); // Нове поле

    clearTimeout(searchTimeout);

    const options = document.querySelectorAll('#cities-list option');
    let selectedCityRef = null;
    
    options.forEach(option => {
        if (option.value === query) {
            selectedCityRef = option.getAttribute('data-ref');
        }
    });

    if (selectedCityRef) {
        hiddenCityInput.value = selectedCityRef;
        hiddenCityName.value = query; // ЗАПИСУЄМО НАЗВУ МІСТА
        loadCityWarehouses(selectedCityRef);
        return;
    }

    if (query.length < 2) {
        datalist.innerHTML = '';
        warehouseSelect.innerHTML = '<option value="" class="text-black bg-white">Спочатку введіть та оберіть місто...</option>';
        warehouseSelect.disabled = true;
        hiddenCityInput.value = '';
        hiddenCityName.value = ''; // ОЧИЩАЄМО
        return;
    }

    searchTimeout = setTimeout(() => {
        fetch(`/api/nova-poshta/cities?query=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                datalist.innerHTML = '';
                data.forEach(city => {
                    const option = document.createElement('option');
                    option.setAttribute('data-ref', city.Ref);
                    option.value = city.Description;
                    datalist.appendChild(option);
                });
            })
            .catch(err => console.error('Помилка пошуку міст:', err));
    }, 300);
});

// Додаємо обробник зміни відділення
document.getElementById('warehouse-select').addEventListener('change', function() {
    const warehouseNameInput = document.getElementById('real-warehouse-name');
    const selectedOption = this.options[this.selectedIndex];
    
    // Записуємо текст вибраного відділення
    warehouseNameInput.value = selectedOption.text; 
});

function loadCityWarehouses(cityRef) {
    const warehouseSelect = document.getElementById('warehouse-select');
    warehouseSelect.innerHTML = '<option value="" class="text-black bg-white">Завантаження відділень...</option>';
    warehouseSelect.disabled = false;

    fetch(`/api/nova-poshta/warehouses?city_ref=${cityRef}`)
        .then(response => response.json())
        .then(data => {
            warehouseSelect.innerHTML = '<option value="" class="text-black bg-white">-- Оберіть відділення або поштомат --</option>';
            
            if (!data || data.length === 0) {
                warehouseSelect.innerHTML = '<option value="" class="text-black bg-white">У цьому місті немає відділень</option>';
                return;
            }

            data.forEach(warehouse => {
                const option = document.createElement('option');
                option.value = warehouse.Ref;
                option.text = warehouse.Description; // Це назва відділення
                option.className = "text-black bg-white py-2 font-medium"; 
                warehouseSelect.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Помилка завантаження складів:', error);
            warehouseSelect.innerHTML = '<option value="" class="text-black bg-white">Помилка завантаження</option>';
        });
}
document.getElementById('order_form').addEventListener('submit', function() {
    const btn = this.querySelector('button[type="submit"]');
    btn.disabled = true;
    btn.innerText = 'Оформлюємо...';
});
</script>
@endsection