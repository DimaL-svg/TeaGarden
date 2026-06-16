@props(['title', 'slug', 'mainImage', 'subcategories', 'reverse' => false])

<section class="py-20 bg-[#F5F2E9]">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            {{-- Велика картка --}}
            <div class="lg:col-span-5 h-[500px] md:h-auto {{ $reverse ? 'lg:order-2' : '' }}">
                <a href="{{ route('category.show', $slug) }}" class="group relative block w-full h-full overflow-hidden rounded-[2rem] shadow-xl">
                    <img src="{{ asset($mainImage) }}" class="absolute inset-0 w-full h-full object-cover transition duration-1000 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-10 left-10">
                        <span class="text-[#C4A46D] text-xs uppercase tracking-[0.4em] mb-2 block">Категорія</span>
                        <h2 class="text-white font-serif text-5xl md:text-6xl mb-4">{{ $title }}</h2>
                    </div>
                </a>
            </div>

            {{-- Малі картки --}}
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-6 {{ $reverse ? 'lg:order-1' : '' }}">
                @foreach($subcategories as $sub)
                <a href="{{ route('category.show', ['slug' => $slug, 'sub_category' => $sub['name']]) }}" 
                   class="group relative h-64 overflow-hidden rounded-[1.5rem] shadow-lg">
                    <img src="{{ asset($sub['img']) }}" class="absolute inset-0 w-full h-full object-cover transition duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black/40 group-hover:bg-black/20 transition-all"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-8">
                        <h3 class="text-white font-serif text-2xl">{{ $sub['name'] }}</h3>
                        <p class="text-white text-[12px] uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-opacity">{{ $sub['desc'] }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</section>