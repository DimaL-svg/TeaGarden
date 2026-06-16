@extends('layouts.app')

@section('content')
<main class="py-24 bg-[#1A1A1A] min-h-screen text-[#ffffff]">
    <div class="max-w-6xl mx-auto px-6">
        
        {{-- Навігація назад --}}
        <div class="mb-8" data-aos="fade-right">
            <a href="javascript:history.back()" class="text-[#87A08E] hover:text-[#C4A46D] transition-colors text-xs uppercase tracking-widest flex items-center gap-2 font-light">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                Назад до каталогу
            </a>
        </div>

        {{-- Головний контейнер картки --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 bg-[#262626]/40 backdrop-blur-md p-8 md:p-12 rounded-3xl border border-white/5 shadow-2xl relative z-10 items-start" data-aos="fade-up">
            
            {{-- Ліва колонка: Фото товару --}}
<div class="w-full flex items-center justify-center rounded-2xl overflow-hidden">
    <img src="{{ str_starts_with($product->image, 'http') ? $product->image : asset('storage/' . $product->image) }}" 
         alt="{{ $product->name }}" 
         class="max-h-[500px] w-full object-contain transition-transform duration-500 group-hover:scale-105">
</div>

            {{-- Права колонка: Інформаційна панель та блок замовлення --}}
            <div class="flex flex-col justify-between w-full min-h-full">
                <div>
                    {{-- Статус наявності та залишок (Динамічний через JS) --}}
                    <div class="flex items-center justify-between mb-4 text-xs tracking-wider">
                        <span class="text-[#87A08E] font-light flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#87A08E] animate-pulse"></span>
                            @if($product->stock >= 10)
                               <span id="stock-status">В наявності</span> 
                            @elseif($product->stock  < 10)
                                <span id="stock-status">В наявності: {{ $product->stock }} шт.</span>
                            @else
                                <span id="stock-status">Закінчився на складі</span>
                            @endif

                        </span>
                    </div>

                    {{-- Сорт / Підкатегорія --}}
                    <span class="text-[#C4A46D] text-xs font-medium uppercase tracking-[0.2em] block mb-2">
                        {{ $product->sub_category ?? 'Ексклюзивна колекція' }}
                    </span>

                    {{-- Назва товару --}}
                    <h1 class="font-serif text-3xl md:text-4xl text-[#ffffff] mb-6 leading-tight">
                        {{ $product->name }}
                    </h1>

                    {{--  Блок вибору факування --}}
                    <div class="mb-6">
                        <div class="flex flex-wrap gap-2.5">
                            @if($product->variants->isNotEmpty())
                                @foreach($product->variants as $variant)
                                    <button type="button" 
                                            onclick="selectOption(this)" 
                                            id="btn-option-{{ $variant->id }}"
                                            data-id="{{ $variant->id }}"
                                            data-price="{{ $variant->price }}"
                                            data-weight="{{ $variant->weight }}"
                                            data-stock="{{ $variant->stock }}"
                                            class="option-button border text-sm px-4 py-2.5 rounded-xl transition-all duration-300 font-light tracking-wide
                                                   {{ $loop->first ? 'bg-[#C4A46D] text-[#1A1A1A] border-[#C4A46D] font-medium active-variant' : 'bg-white/5 text-white/80 border-white/10 hover:border-[#C4A46D]/50' }}">
                                        {{ $variant->weight }}
                                    </button>
                                @endforeach
                            @else
                                <button type="button" class="border text-sm px-4 py-2.5 rounded-xl bg-white/5 text-white/40 border-white/10 cursor-not-allowed" disabled>
                                    Немає в наявності
                                </button>
                            @endif
                        </div>
                    </div>

                    {{-- Динамічні характеристики з бази --}}
                    @if($product->attributes && $product->attributes->isNotEmpty())
                        <div class="flex flex-wrap gap-2 mb-6">
                            @foreach($product->attributes as $attribute)
                                <span class="bg-white/5 text-white/90 text-xs px-3 py-1.5 rounded-xl border border-white/10 font-light">
                                    <span class="text-[#87A08E] font-medium">{{ $attribute->name }}:</span> {{ $attribute->pivot->value }}
                                </span>
                            @endforeach
                        </div>
                    @endif

                   
                    <div class="mb-6 bg-white/[0.02] p-4 rounded-xl border border-white/[0.03] inline-block">
                        <span class="text-xs text-white/40 uppercase tracking-widest block mb-1">Вартість</span>
                        <span id="display-price" class="text-3xl font-serif text-[#C4A46D] font-medium">
                            @if($product->variants->isNotEmpty())
                                {{ number_format($product->variants->first()->price, 0, '.', ' ') }}
                            @else
                                0
                            @endif
                        </span>
                        <span class="text-3xl font-serif text-[#C4A46D] font-medium"> ₴</span>
                    </div>

                    <div class="w-12 h-0.5 bg-[#C4A46D]/30 mb-6"></div>

                    {{-- Текст опису --}}
                    <div class="text-[#ffffff]/70 font-light leading-relaxed text-sm max-h-[180px] overflow-y-auto pr-2 custom-scrollbar mb-6">
                        <p>{{ $product->description ?? 'Опис цього товару незабаром з\'явиться на сторінках Tea Garden.' }}</p>
                    </div>
                </div>

                {{-- Форма додавання в кошик --}}
               <form action="{{ route('cart.store') }}" method="POST" class="pt-6  flex flex-wrap sm:flex-nowrap items-center gap-4 mt-auto">
    @csrf
    
    @php $variant = $product->variants->first(); @endphp

    <input type="hidden" name="product_id" value="{{ $product->id }}">

    <input type="hidden" name="variant_id" value="{{ $variant ? $variant->id : '' }}">
    
    <div class="flex items-center bg-[#1A1A1A] border border-white/10 rounded-xl h-14 p-1">
        <button type="button" onclick="decrementQty()" class="w-10 h-full flex items-center justify-center text-white/60 hover:text-[#C4A46D] transition-colors rounded-lg font-light text-xl">
            −
        </button>
        
        <input type="text" id="quantity-input" name="quantity" value="1" min="1" max="{{ $variant ? $variant->stock : 99 }}" 
               class="w-12 bg-transparent text-center text-white font-medium focus:outline-none text-sm">

        <button type="button" onclick="incrementQty()" class="w-10 h-full flex items-center justify-center text-white/60 hover:text-[#C4A46D] transition-colors rounded-lg font-light text-xl">
            +
        </button>
    </div>

    {{-- Головна кнопка додавання --}}
    <button type="submit" id="add-to-cart-btn" class="flex-grow h-14 bg-[#C4A46D] text-[#1A1A1A] text-xs uppercase font-bold tracking-widest rounded-xl hover:bg-[#ffffff] hover:text-[#1A1A1A] transition-colors shadow-lg active:scale-[0.98] transform duration-200 flex items-center justify-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/>
            <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
        </svg>
        Додати до кошика
    </button>
</form>

            </div>
        </div>

    </div>
</main>

<script>
    // Функція ініціалізації залишків для першого дефолтного варіанту при завантаженні сторінки
    document.addEventListener("DOMContentLoaded", function() {
        const firstBtn = document.querySelector('.active-variant');
        if (firstBtn) {
            updateStockDisplay(firstBtn.getAttribute('data-stock'));
        }
    });

    function selectOption(button) {
        const price = button.getAttribute('data-price');
        const variantId = button.getAttribute('data-id');
        const stock = button.getAttribute('data-stock');

        // Оновлюємо ціну на екрані
        document.getElementById('display-price').innerText = new Intl.NumberFormat('uk-UA').format(price);
        
        // Записуємо обраний ID варіанту в інпут форми
        document.getElementById('selected-variant-id').value = variantId;
        
        // Оновлюємо статус залишків на складі
        updateStockDisplay(stock);
        
        document.querySelectorAll('.option-button').forEach(btn => {
            btn.classList.remove('bg-[#C4A46D]', 'text-[#1A1A1A]', 'border-[#C4A46D]', 'font-medium', 'active-variant');
            btn.classList.add('bg-white/5', 'text-white/80', 'border-white/10');
        });
        
        button.classList.remove('bg-white/5', 'text-white/80', 'border-white/10');
        button.classList.add('bg-[#C4A46D]', 'text-[#1A1A1A]', 'border-[#C4A46D]', 'font-medium', 'active-variant');
    }

    function updateStockDisplay(stock) {
        const stockStatusNode = document.getElementById('stock-status');
        const cartBtn = document.getElementById('add-to-cart-btn');
        const qtyInput = document.getElementById('quantity-input');
        
        const currentStock = parseInt(stock) || 0;

        if (currentStock <= 0) {
            stockStatusNode.innerText = `Закінчився на складі.`;
            stockStatusNode.className = "text-red-400 font-medium";
            cartBtn.disabled = true;
            cartBtn.classList.remove('opacity-40', 'cursor-not-allowed', 'bg-gray-600');
            cartBtn.classList.add('bg-[#C4A46D]', 'hover:bg-[#ffffff]');
            qtyInput.max = currentStock;
            qtyInput.value = 1;
        } 
        else if (currentStock <=10) {
            stockStatusNode.innerText = `В наявності: ${currentStock} шт.`;
            stockStatusNode.className = "text-[#87A08E]";
            cartBtn.disabled = false;
            cartBtn.classList.remove('opacity-40', 'cursor-not-allowed', 'bg-gray-600');
            cartBtn.classList.add('bg-[#C4A46D]', 'hover:bg-[#ffffff]');
            qtyInput.max = currentStock;
        } 
        else {
            stockStatusNode.innerText = `В наявності.`;
            stockStatusNode.className = "text-[#87A08E]";
            cartBtn.disabled = false;
            cartBtn.classList.remove('opacity-40', 'cursor-not-allowed', 'bg-gray-600');
            cartBtn.classList.add('bg-[#C4A46D]', 'hover:bg-[#ffffff]');
            qtyInput.max = currentStock;
        }
    }

    function incrementQty() {
        const input = document.getElementById('quantity-input');
        const activeBtn = document.querySelector('.active-variant');
        const maxStock = activeBtn ? parseInt(activeBtn.getAttribute('data-stock')) : 99;
        
        let val = parseInt(input.value) || 1;
        if(val < maxStock && val < 99) input.value = val + 1;
    }

    function decrementQty() {
        const input = document.getElementById('quantity-input');
        let val = parseInt(input.value) || 1;
        if(val > 1) input.value = val - 1;
    }
</script>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(196, 164, 109, 0.2); border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(196, 164, 109, 0.4); }
</style>
@endsection