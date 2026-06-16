<header class="bg-[#F5F2E9]/90 backdrop-blur-md sticky top-0 z-50 border-b border-black/5">
  <nav class="max-w-7xl mx-auto flex items-center justify-between h-20 px-6 relative">
    
    {{-- Логотип --}}
    <a href="{{ route('home') }}" class="flex items-center gap-3 group flex-shrink-0">
      <div class="bg-[#87A08E] p-1.5 rounded-full text-white group-hover:bg-[#C4A46D] transition">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
          <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
        </svg>
      </div>
      <span class="text-xl font-serif font-bold text-[#1A2E23] uppercase tracking-tight">
        Tea Garden
      </span>
    </a>

    {{-- Головне десктопне меню --}}
    <div class="hidden md:flex items-center gap-8 font-medium text-xs tracking-wide text-[#1A2E23]/80 absolute left-1/2 transform -translate-x-1/2">
    
        {{-- 1. Каталог чаю --}}
        <div class="relative group">
            <a href="#catalog" class="hover:text-[#C4A46D] transition-colors py-2 flex items-center gap-1">
                КАТАЛОГ ЧАЮ
                <svg class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </a>
            <div class="absolute top-full left-0 w-56 bg-white/95 backdrop-blur-md shadow-xl rounded-2xl p-4 opacity-0 pointer-events-none group-hover:opacity-100 group-hover:pointer-events-auto transition-all duration-300 z-50 border border-black/5">
                <ul class="space-y-2 text-[#1A2E23]">
                    <li><a href="{{ route('category.show', 'puerh') }}" class="block px-3 py-2 rounded-xl hover:bg-[#87A08E]/10 hover:text-[#1A2E23] transition-all">Puerh (Шу / Шен)</a></li>
                    <li><a href="{{ route('category.show', 'oolong') }}" class="block px-3 py-2 rounded-xl hover:bg-[#87A08E]/10 hover:text-[#1A2E23] transition-all">Улуни & Габа</a></li>
                    <li><a href="{{ route('category.show', 'green-tea') }}" class="block px-3 py-2 rounded-xl hover:bg-[#87A08E]/10 hover:text-[#1A2E23] transition-all">Зелений чай</a></li>
                    <li><a href="{{ route('category.show', 'white-tea') }}" class="block px-3 py-2 rounded-xl hover:bg-[#87A08E]/10 hover:text-[#1A2E23] transition-all">Білий чай</a></li>
                    <li><a href="{{ route('category.show', 'red-tea') }}" class="block px-3 py-2 rounded-xl hover:bg-[#87A08E]/10 hover:text-[#1A2E23] transition-all">Червоний чай</a></li>
                </ul>
            </div>
        </div>

        {{-- 2. Посуд --}}
        <div class="relative group">
            <a href="{{ route('category.show', 'accessories') }}" class="hover:text-[#C4A46D] transition-colors py-2 flex items-center gap-1">
                ПОСУД
                <svg class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </a>

            <div class="absolute top-full left-0 w-56 bg-white/95 backdrop-blur-md shadow-xl rounded-2xl p-4 opacity-0 pointer-events-none group-hover:opacity-100 group-hover:pointer-events-auto transition-all duration-300 z-50 border border-black/5">
                <ul class="space-y-2 text-[#1A2E23]">
                    <li><a href="{{ route('category.show', 'accessories') }}?sub_category=Заварники для чаю" class="block px-3 py-2 rounded-xl hover:bg-[#87A08E]/10 transition-all">Заварники для чаю</a></li>
                    <li><a href="{{ route('category.show', 'accessories') }}?sub_category=Ісинські чайники" class="block px-3 py-2 rounded-xl hover:bg-[#87A08E]/10 transition-all">Ісинські чайники</a></li>
                    <li><a href="{{ route('category.show', 'accessories') }}?sub_category=Піали для чаю" class="block px-3 py-2 rounded-xl hover:bg-[#87A08E]/10 transition-all">Піали для чаю</a></li>
                    <li><a href="{{ route('category.show', 'accessories') }}?sub_category=Гайвані" class="block px-3 py-2 rounded-xl hover:bg-[#87A08E]/10 transition-all">Гайвані</a></li>
                    <li><a href="{{ route('category.show', 'accessories') }}?sub_category=Чахаї" class="block px-3 py-2 rounded-xl hover:bg-[#87A08E]/10 transition-all">Чахаї</a></li>
                    <li><a href="{{ route('category.show', 'accessories') }}?sub_category=Чабань" class="block px-3 py-2 rounded-xl hover:bg-[#87A08E]/10 transition-all">Чабань (Чайні дошки)</a></li>
                    <li><a href="{{ route('category.show', 'accessories') }}?sub_category=Чайні фігурки" class="block px-3 py-2 rounded-xl hover:bg-[#87A08E]/10 transition-all">Чайні фігурки</a></li>
                    <li><a href="{{ route('category.show', 'accessories') }}?sub_category=Чайні аксесуари" class="block px-3 py-2 rounded-xl hover:bg-[#87A08E]/10 transition-all">Чайні аксесуари</a></li>
                </ul>
            </div>
        </div>

        <a href="{{ route('articles.index') }}" class="hover:text-[#C4A46D] transition-colors py-2">ЖУРНАЛ</a>
        <a href="{{ route('page.show', 'delivery-and-payment') }}" class="hover:text-[#C4A46D] transition-colors py-2">ДОСТАВКА ТА ОПЛАТА</a>
    </div>


    <div class="hidden md:flex items-center gap-5 text-[#1A2E23] relative z-50">
        

        <button id="search-btn" class="hover:text-[#C4A46D] transition-colors" title="Пошук">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        </button>

       <div id="search-bar" class="absolute top-full right-6 w-[250px] max-h-0 opacity-0 overflow-hidden rounded-2xl transition-all duration-300 ease-in-out z-40 left-0 -ml-8">
    <div class="p-3">

      <form action="{{ url('/search') }}" method="GET" class="relative flex items-center">
            
            <input id="search-input" type="text" name="query" value="{{ request('query') }}" placeholder="Шукати в каталозі..." 
                   class="w-full px-4 py-2 bg-[#F5F2E9]/80 border border-black/5 rounded-full text-sm focus:outline-none focus:border-[#C4A46D] text-[#1A2E23] transition-all">
            
            <button type="submit" class="absolute right-3 p-1 text-[#1A2E23]/60 hover:text-[#C4A46D] transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            </button>
            
        </form>
    </div>
</div>

        {{-- Профіль --}}
        @auth
            <div class="flex items-center gap-3">
                <a href="{{ route('profile.index') }}" class="hover:text-[#C4A46D] transition-colors p-1 flex items-center gap-1 group" title="Кабінет клубу">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </a>
                @if(auth()->user()?->role === 'admin')
                    <a href="{{ url('/admin') }}" class="text-[#10b981] hover:text-[#059669] transition-colors p-1" title="Панель керування">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                    </a>
                @endif
            </div>
        @else
            <a href="{{ route('filament.admin.auth.login') }}" class="hover:text-[#C4A46D] transition-colors p-1" title="Увійти в акаунт">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </a>
        @endauth

        {{-- Кошик --}}
        @php $cartCount = count(session('cart', [])); @endphp
        <a href="{{ route('cart.index') }}" class="hover:text-[#C4A46D] transition-colors p-1 relative" title="Кошик">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            @if($cartCount > 0)
                <span class="absolute -top-1.5 -right-1.5 bg-[#C4A46D] text-white text-[10px] font-bold min-w-[16px] h-4 px-1 rounded-full flex items-center justify-center scale-90">
                    {{ $cartCount }}
                </span>
            @endif
        </a>
    </div>

    <button id="menu-toggle" class="md:hidden p-2 text-[#1A2E23] hover:bg-black/5 rounded-lg transition z-50 relative">
      <svg id="menu-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
      </svg>
    </button>

  </nav>

  {{-- Мобільне меню --}}
  <div id="mobile-menu" class="hidden md:hidden absolute top-full left-0 w-full bg-[#F5F2E9] border-b border-black/5 shadow-xl transition-all duration-300 ease-in-out z-40">
    <ul class="flex flex-col p-6 space-y-4 text-[#1A2E23] text-lg font-medium uppercase tracking-widest">
      <li><a href="{{ route('category.show', 'puerh') }}" class="block hover:text-[#C4A46D] transition border-b border-black/5 pb-2">Каталог чаю</a></li>
      <li><a href="{{ route('category.show', 'accessories') }}" class="block hover:text-[#C4A46D] transition border-b border-black/5 pb-2">Посуд</a></li>
      <li><a href="{{ route('articles.index') }}" class="block hover:text-[#C4A46D] transition border-b border-black/5 pb-2">Журнал</a></li>
      <li><a href="{{ route('page.show', 'delivery-and-payment') }}" class="block hover:text-[#C4A46D] transition border-b border-black/5 pb-2">Доставка та оплата</a></li>
      
      <li class="flex gap-6 pt-4 border-t border-black/5 items-center flex-wrap">
        @auth
            <a href="{{ route('profile.index') }}" class="text-[#1A2E23] hover:text-[#C4A46D] flex items-center gap-1 normal-case text-base">
                Профіль ({{ auth()->user()->name }})
            </a>
            @if(auth()->user()->role === 'admin')
                <a href="{{ url('/admin') }}" class="text-[#10b981] hover:text-[#059669] font-bold text-base flex items-center gap-1 normal-case transition-colors">
                    Панель керування
                </a>
            @endif
        @else
            <a href="{{ route('filament.admin.auth.login') }}" class="text-[#1A2E23] hover:text-[#C4A46D] text-base">
                Увійти
            </a>
        @endauth

        <a href="{{ route('cart.index') }}" class="text-[#1A2E23] hover:text-[#C4A46D] text-base">
            Кошик ({{ $cartCount }})
        </a>
      </li>
    </ul>
  </div>
</header>

<script>
  // Логіка перемикання бургер-меню
  const menuToggle = document.getElementById('menu-toggle');
  const mobileMenu = document.getElementById('mobile-menu');
  const menuIcon = document.getElementById('menu-icon');

  menuToggle.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
    const isOpen = !mobileMenu.classList.contains('hidden');
    menuIcon.innerHTML = isOpen 
      ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>'
      : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>';
  });

  // Логіка розгортання пошуку на десктопі
  const searchBtn = document.getElementById('search-btn');
  const searchBar = document.getElementById('search-bar');
  const searchInput = document.getElementById('search-input');

  searchBtn.addEventListener('click', () => {
    if (searchBar.classList.contains('max-h-0')) {
        searchBar.classList.remove('max-h-0', 'opacity-0');
        searchBar.classList.add('max-h-24', 'opacity-100'); // Змінено на стандартний макс-висоту для плавної анімації
        searchInput.focus();
    } else {
        searchBar.classList.add('max-h-0', 'opacity-0');
        searchBar.classList.remove('max-h-24', 'opacity-100');
    }
  });
</script>