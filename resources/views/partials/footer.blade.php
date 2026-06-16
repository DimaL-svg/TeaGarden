<footer class="bg-[#1A2E23] text-[#F5F2E9] pt-20 pb-10">
    <div class="max-w-7xl mx-auto px-6">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            
            <div class="space-y-6">
                <div class="flex items-center gap-3">
                    <div class="bg-[#87A08E] p-2 rounded-full text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path></svg>
                    </div>
                    <span class="text-2xl font-serif font-bold tracking-widest uppercase">Tea Garden</span>
                </div>
                <p class="text-[#87A08E] font-serif italic text-lg leading-relaxed">
                    Традиція. Якість. Гармонія.
                </p>
                <p class="text-sm text-[#F5F2E9]/60 leading-relaxed max-w-xs">
                    Ми зберігаємо спадщину чайної культури, привозячи до вашого столу тільки найкраще з плантацій піднебесної.
                </p>
            </div>

            <div>
                <h4 class="font-serif text-xl mb-6 text-[#C4A46D]">Колекція</h4>
                <ul class="space-y-4 text-sm text-[#F5F2E9]/80 uppercase tracking-wider font-light">
                    <li><a href="{{ route('category.show', 'oolong') }}" class="hover:text-[#C4A46D] transition-colors">Улунські чаї</a></li>
                    <li><a href="{{ route('category.show', 'green-tea') }}" class="hover:text-[#C4A46D] transition-colors">Зелені чаї</a></li>
                    <li><a href="{{ route('category.show', 'puerh') }}" class="hover:text-[#C4A46D] transition-colors">Пуери</a></li>
                    <li><a href="{{ route('category.show', 'white-tea') }}" class="hover:text-[#C4A46D] transition-colors">Білі чаї</a></li>
                    <li><a href="{{ route('category.show', 'red-tea') }}" class="hover:text-[#C4A46D] transition-colors">Червоні чаї</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-serif text-xl mb-6 text-[#C4A46D]">Інформація</h4>
                <ul class="space-y-4 text-sm text-[#F5F2E9]/80 uppercase tracking-wider font-light">
                    <li><a href="/" class="hover:text-[#C4A46D] transition-colors">Про нас</a></li>
                    <li><a href="{{ route('articles.index') }}" class="hover:text-[#C4A46D] transition-colors">Чайна церемонія</a></li>
                    <li><a href="{{ route('category.show', 'accessories') }}" class="hover:text-[#C4A46D] transition-colors">Посуд</a></li>
                    <li><a href="{{ route('articles.index') }}" class="hover:text-[#C4A46D] transition-colors">Мудрість чаю</a></li>
                    <li><a href="/" class="hover:text-[#C4A46D] transition-colors">Доставка</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-serif text-xl mb-6 text-[#C4A46D]">Контакти</h4>
                <div class="space-y-4 text-sm text-[#F5F2E9]/80 font-light">
                    <a href="mailto:tea@longtea.ua" class="flex items-center gap-3 hover:text-[#C4A46D] transition-colors w-fit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C4A46D]"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                        tea@longtea.ua
                    </a>
                    <a href="tel:+380957035921" class="flex items-center gap-3 hover:text-[#C4A46D] transition-colors w-fit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C4A46D]"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        +380957035921
                    </a>
                    <p class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[#C4A46D]"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        Київ, вул. Китайська 88
                    </p>
                </div>
            </div>
        </div>

        <div class="border-t border-[#F5F2E9]/10 pt-10 flex flex-col md:flex-row items-center justify-between gap-6 text-[11px] uppercase tracking-[0.2em] text-[#F5F2E9]/40">
            <div>
                © 2026 龍茶 Dragon Tea House. Всі права захищено.
            </div>
            <div class="flex items-center gap-4">
                <a href="/" class="hover:text-[#C4A46D] transition-colors">Політика конфіденційності</a>
                <a href="/" class="hover:text-[#C4A46D] transition-colors">Умови використання</a>
            </div>
        </div>
    </div>
</footer>