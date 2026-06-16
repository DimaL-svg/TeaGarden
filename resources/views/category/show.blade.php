@extends('layouts.app')

{{-- Динамічний Title --}}
@section('title', isset($category) ? $category->name . ' — Tea Garden' : 'Результати пошуку — Tea Garden')

@section('content')
<main class="py-20 bg-[#F5F2E9] min-h-screen">
    <div class="max-w-7xl mx-auto px-6">

        {{-- Заголовок та навігація --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
            <div>
                <nav class="flex text-[10px] uppercase tracking-[0.3em] text-[#87A08E] mb-4 font-bold">
                    <a href="/" class="hover:text-[#C4A46D]">Головна</a>
                    <span class="mx-2">/</span>
                    <span class="text-[#1A2E23]">
                        {{ isset($category) ? 'Колекція ' . $category->name : 'Пошук' }}
                    </span>
                </nav>
                
                <h1 class="font-serif text-5xl md:text-6xl text-[#1A2E23]">
                    {{ isset($category) ? $category->name : 'Результати пошуку' }}
                </h1>
                
                {{-- Текст результатів --}}
                @if(!isset($category) && isset($query))
                    <p class="text-[#1A2E23]/70 text-lg mt-4">
                        За запитом <span class="font-bold text-[#C4A46D]">«{{ $query }}»</span> знайдено товарів: {{ $products->count() }}
                    </p>
                @endif
            </div>

            {{-- Швидкі фільтри --}}
            @if(isset($category))
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('category.show', $category->slug) }}"
                    class="px-6 py-2 rounded-full text-xs uppercase tracking-widest transition-all {{ !request('sub_category') ? 'bg-[#1A2E23] text-white shadow-lg' : 'bg-white text-[#1A2E23] hover:bg-gray-100' }}">
                    Все
                </a>
                
                @foreach($category->products->pluck('sub_category')->filter()->unique() as $sub)
                <a href="?sub_category={{ $sub }}"
                    class="px-6 py-2 rounded-full text-xs uppercase tracking-widest transition-all {{ request('sub_category') == $sub ? 'bg-[#1A2E23] text-white shadow-lg' : 'bg-white text-[#1A2E23] hover:bg-gray-100' }}">
                    {{ $sub }}
                </a>
                @endforeach
            </div>
            @endif
        </div>

        {{-- СІТКА ТОВАРІВ --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-10">
            
            @php 
                $items = isset($category) ? $category->products : $products; 
            @endphp

            @forelse($items as $product)
            <div class="group relative bg-white rounded-[2rem] p-4 shadow-sm hover:shadow-2xl transition-all duration-500 border border-[#1A2E23]/5 flex flex-col justify-between">

                <div>
                    {{-- Зображення --}}
                    <div class="relative aspect-square overflow-hidden rounded-2xl mb-6 bg-[#F9F9F7]">
                        <a href="/product/{{ $product->id }}">
                            <img src="{{ str_starts_with($product->image, 'http') ? $product->image : (str_starts_with($product->image, 'images/') ? asset($product->image) : asset('storage/' . $product->image)) }}" 
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        </a>
                    </div>

                    {{-- Інфо --}}
                    <div class="px-2">
                        <p class="text-[10px] text-[#87A08E] uppercase tracking-widest mb-1">
                            {{ $product->sub_category }}
                        </p>
                        <h3 class="font-serif text-xl text-[#1A2E23] mb-3 leading-tight h-14 line-clamp-2">
                            <a href="/product/{{ $product->id }}" class="hover:text-[#C4A46D] transition-colors">
                                {{ $product->name }}
                            </a>
                        </h3>

                        {{-- Маленькі акуратні мікро-теги --}}
                        @if($product->attributes && $product->attributes->isNotEmpty())
                            <div class="flex flex-wrap gap-1 mt-2.5 mb-2">
                                @foreach($product->attributes as $attribute)
                                    <span class="bg-[#1A2E23]/5 text-black text-[12px] px-2 py-0.5 rounded-md border border-[#1A2E23]/5 font-light tracking-wide">
                                        {{ $attribute->pivot->value }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Нижній блок картки (Ціна та кнопка додавання в кошик) --}}
                <div class="px-2 pb-2 mt-auto">
                    <div class="flex items-center justify-between mt-4">
                        <div class="flex flex-col">
                            <span class="text-[10px] text-gray-400 uppercase">від</span>
                            <span class="text-xl font-bold text-[#1A2E23]">
                                @if($product->variants->isNotEmpty())
                                    ₴{{ number_format($product->variants->first()->price, 0, '.', ' ') }}
                                @else
                                    0
                                @endif
                            </span>
                        </div>

                        <form action="{{ route('cart.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">

                            <button type="submit"
                                class="bg-[#1A2E23] text-white p-3 rounded-xl hover:bg-[#C4A46D] transition-all shadow-lg transform active:scale-95">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="8" cy="21" r="1" />
                                    <circle cx="19" cy="21" r="1" />
                                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
            @empty
            <div class="col-span-full py-20 text-center">
                <p class="text-gray-400 italic">На жаль, нічого не знайдено. Спробуйте інший запит.</p>
            </div>
            @endforelse
        </div>
    </div>
</main>
@endsection