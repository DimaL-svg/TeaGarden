@extends('layouts.app')



@section('title', 'Tea Garden — Головна')



@section('content')

<section class="relative h-[90vh] w-full flex items-center bg-[#1A2E23]">

    <div class="absolute inset-0 z-0">

        <img src="images/hero-tea1.jpg" 

             alt="Tea Garden Background" 

             class="w-full h-full object-cover">

        <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/40 to-transparent"></div>

    </div>



    <div class="relative z-10 max-w-7xl mx-auto px-6 w-full" data-aos="fade-up" data-aos-duration="1200">

        <div class="max-w-2xl">

            <h1 class="font-serif text-5xl md:text-7xl text-[#F5F2E9] leading-tight">

                Відкрийте силу

                справжнього китайського чаю

            </h1>

            <p class="mt-6 text-lg text-[#F5F2E9]/80 font-light max-w-md italic">

                Аутентичні чаї з найдавніших плантацій Китаю. Кожен лист несе в собі мудрість поколінь майстрів чайної церемонії.

            </p>

            <a href="{{ route('category.show', ['slug' => 'puerh']) }}" class="mt-10 bg-[#87A08E] hover:bg-[#C4A46D] text-white px-8 py-3 rounded-full inline-block transition transform hover:-translate-y-1 duration-300 shadow-lg">

                Переглянути колекцію

            </a>

        </div>

    </div>

</section>

<section class="relative bg-[#fdfde0] pt-15 pb-20">

    <div class="absolute top-0 left-0 w-full overflow-hidden leading-[0] -translate-y-[99%]">

        <svg class="w-full h-[60px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120" preserveAspectRatio="none">

            <path d="M0,64L80,69.3C160,75,320,85,480,80C640,75,800,53,960,48C1120,43,1280,53,1360,58.7L1440,64L1440,120L1360,120C1280,120,1120,120,960,120C800,120,640,120,480,120C320,120,160,120,80,120L0,120Z" fill="#fdfde0"></path>

        </svg>

    </div>



    <div class="max-w-7xl mx-auto px-6 mt-10 flex flex-wrap items-center gap-12">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 -mt-16 relative z-10 ">

            

            <div data-aos="fade-up" data-aos-duration="900" data-aos-delay="200">

                <div class="rounded-lg p-8 shadow-lg transition-all transform hover:-translate-y-2 hover:shadow-2xl duration-300 group bg-white/40 backdrop-blur-sm w-full h-[250px] flex flex-col items-center justify-center text-center">

                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-award w-10 h-10 text-[#C1121F]" data-fg-d3bl63="0.8:47.9337:/src/app/App.tsx:179:21:7852:46:e:Award::::::B1kh" data-fgid-d3bl63=":r1f:"><path d="m15.477 12.89 1.515 8.526a.5.5 0 0 1-.81.47l-3.58-2.687a1 1 0 0 0-1.197 0l-3.586 2.686a.5.5 0 0 1-.81-.469l1.514-8.526"></path><circle cx="12" cy="8" r="6"></circle></svg>

                    <h3 class="font-serif text-xl text-[#1A2E23] mb-2 font-bold uppercase tracking-wide mt-4">Імператорська якість</h3>

                    <p class="text-sm text-[#1A2E23]/60 leading-relaxed">Чаї з найвідоміших плантацій Китаю</p>

                </div>

            </div>



            <div data-aos="fade-up" data-aos-duration="900" data-aos-delay="400">

                <div class="rounded-lg p-8 shadow-lg transition-all transform hover:-translate-y-2 hover:shadow-2xl duration-300 group bg-white/40 backdrop-blur-sm w-full h-[250px] flex flex-col items-center justify-center text-center">

                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-flame w-10 h-10 text-[#C1121F]" data-fg-d3bl65="0.8:47.9337:/src/app/App.tsx:186:21:8121:46:e:Flame::::::DE75" data-fgid-d3bl65=":r1m:"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"></path></svg>

                    <h3 class="font-serif text-xl text-[#1A2E23] mb-2 font-bold uppercase tracking-wide mt-4">Традиційна обробка</h3>

                    <p class="text-sm text-[#1A2E23]/60 leading-relaxed">Ручне виробництво майстрами з багаторічним досвідом</p>

                </div>

            </div>



            <div data-aos="fade-up" data-aos-duration="900" data-aos-delay="600">

                <div class="rounded-lg p-8 shadow-lg transition-all transform hover:-translate-y-2 hover:shadow-2xl duration-300 group bg-white/40 backdrop-blur-sm w-full h-[250px] flex flex-col items-center justify-center text-center">

                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-heart w-10 h-10 text-[#C1121F]" data-fg-d3bl67="0.8:47.9337:/src/app/App.tsx:193:21:8405:46:e:Heart::::::Bi8G" data-fgid-d3bl67=":r1t:"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path></svg>

                    <h3 class="font-serif text-xl text-[#1A2E23] mb-2 font-bold uppercase tracking-wide mt-4">Духовна гармонія</h3>

                    <p class="text-sm text-[#1A2E23]/60 leading-relaxed">Баланс тіла, розуму та душі в кожній чашці</p>

                </div>

            </div>



        </div>

    </div>

</section>

<section>

{{-- Секція Пуер --}}

<x-product-card

    title="Пуер" 

    slug="puerh" 

    mainImage="https://filizhanka.com/upload/94c5afab683d09411ddd5d2521effb8a-large.jpg"

    :subcategories="[

        ['name' => 'Шу Пуер (Чорний пуер)', 'img' => 'https://admin.newtea.ua/files/styles/product_card_mobile_webp/public/product/shu_puer_podarok_vesny.png.webp?itok=-Pyvl73Z', 'desc' => 'Темний / Землистий'],

        ['name' => 'Шен Пуер (Зелений пуер)', 'img' => 'https://miychay.com/upload/iblock/d6e/yw5cz2px43523i98ex3of5d0q0wtxyk0/918f4f56bc400c43ec08c29e7a49e9f8.jpg', 'desc' => 'Свіжий / Фруктовий'],

        ['name' => 'Габа Шу Пуер', 'img' => 'https://do-smaku.com.ua/wp-content/uploads/lehendarnyi-haba-shu-puer-legendary-gaba-shu-puer-z-aromatom-horikhiv-ta-chornoslyvu-100h-kytai-45325213149081.webp', 'desc' => 'М\'який / Ароматний'],

        ['name' => 'Смола пуера (Ча Гао)', 'img' => 'https://tea-puer.com.ua/image/cache/1%20photo%20card/Temnaya%20smola%20shu%20puera%20cha%20gao%20100%20g/Temnaya%20smola%20shu%20puera%20cha%20gao%20100%20g1-450x450.jpg', 'desc' => 'Енергія / Концентрат']

    ]"

/>





{{-- Секція Улуни (дзеркальна) --}}

<x-product-card

    title="Улуни" 

    slug="oolong" 

    mainImage="https://tea-puer.com.ua/image/chaj%20ulun%20(1).jpg"

    :reverse="true"

    :subcategories="[

        ['name' => 'Те Гуань Інь', 'img' => 'https://admin.newtea.ua/files/styles/product_card_mobile_webp/public/product/3w7a9665_1.png.webp?itok=A7UAj1pH', 'desc' => 'Квітковий / Легкий'],

        ['name' => 'Да Хун Пао', 'img' => 'https://ch.od.ua/image/cache/catalog/ulun/da_hun_pao_premium/Da_Hun_Pao_Premium-855x855_0.JPG', 'desc' => 'Скельний / Пряний'],

        ['name' => 'Габа', 'img' => 'https://puretea.com.ua/cdn/shop/files/te-guan-in-gaba2.jpg?v=1765557033&width=1100', 'desc' => 'Спокій / Баланс'],

        ['name' => 'Молочний улун', 'img' => 'https://teahouse.ua/wp-content/uploads/2023/12/chaj-gaba-ulun-219-gaba-6.webp', 'desc' => 'Спокій / Баланс'],

        ['name' => 'Жоу Гуй', 'img' => 'https://admin.newtea.ua/files/styles/product_card_mobile_webp/public/product/ui_zhou_guj_korica_s_gor_ui-0.png.webp?itok=-ol44zPT', 'desc' => 'Тонус / Солодкість'],

        ['name' => 'Дань Цун', 'img' => 'https://teaplace.com.ua/upload/resize_cache/iblock/3e4/540_540_2/dan_cong.jpg', 'desc' => 'Тонус / Солодкість']

        

    ]"

/>



</section>

<section class="py-24 bg-[#1A1A1A]">
    <div class="max-w-7xl mx-auto px-6">

        {{-- Головний заголовок секції з описом --}}
        <div class="mb-16 text-center" data-aos="fade-up">
            <h2 class="font-serif text-4xl md:text-5xl text-[#ffffff] mb-4">Преміальна колекція</h2>
            <p class="text-[#87A08E] font-light italic text-lg">Відібрані найрідкісніші та найшанованіші чаї Китаю</p>
            <div class="w-24 h-1 bg-[#C4A46D] mx-auto mt-6"></div>
        </div>

        {{-- Сітка декоративних карток --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 relative z-10">
            
            {{-- Картка 1: Тє Гуань Інь --}}
            <div class="group bg-white/40 backdrop-blur-sm p-4 rounded-3xl border border-black/5 hover:shadow-2xl transition-all duration-500 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="100">
                <div>
                    <div class="relative overflow-hidden rounded-2xl aspect-square mb-5">
                        <img src="images/first.jpg" alt="Тє Гуань Інь" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-black/5 group-hover:bg-transparent transition-colors"></div>
                    </div>
                    
                    <div class="px-2 pb-2 text-center">
                        <h3 class="font-serif text-xl text-[#1A2E23] mb-2 group-hover:text-[#C4A46D] transition-colors">Тє Гуань Інь</h3>
                        <p class="text-sm text-[#1A2E23]/70 font-light leading-relaxed">Легендарний світлий улун з провінції Фуцзянь, який славиться своїм яскравим, свіжим ароматом квітучого бузку та довгим медовим посмаком.</p>
                    </div>
                </div>
            </div>

            {{-- Картка 2: Да Хун Пао --}}
            <div class="group bg-white/40 backdrop-blur-sm p-4 rounded-3xl border border-black/5 hover:shadow-2xl transition-all duration-500 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="200">
                <div>
                    <div class="relative overflow-hidden rounded-2xl aspect-square mb-5">
                        <img src="images/second.jpg" alt="Да Хун Пао" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    </div>
                    
                    <div class="px-2 pb-2 text-center">
                        <h3 class="font-serif text-xl text-[#1A2E23] mb-2 group-hover:text-[#C4A46D] transition-colors">Да Хун Пао</h3>
                        <p class="text-sm text-[#1A2E23]/70 font-light leading-relaxed">Знаменитий скельний улун глибокого прогріву на вугіллі. Має складний аромат з нотками сухофруктів, карамелі та легкого шляхетного диму.</p>
                    </div>
                </div>
            </div>

            {{-- Картка 3: Лунцзин --}}
            <div class="group bg-white/40 backdrop-blur-sm p-4 rounded-3xl border border-black/5 hover:shadow-2xl transition-all duration-500 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="300">
                <div>
                    <div class="relative overflow-hidden rounded-2xl aspect-square mb-5">
                        <img src="images/third.jpg" alt="Лунцзин" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    </div>
                    
                    <div class="px-2 pb-2 text-center">
                        <h3 class="font-serif text-xl text-[#1A2E23] mb-2 group-hover:text-[#C4A46D] transition-colors">Лунцзин</h3>
                        <p class="text-sm text-[#1A2E23]/70 font-light leading-relaxed">Еталонний зелений чай «Колодязь Дракона». Має витончений смак з ніжними відтінками смаженого насіння, молодого горіха та весняних трав.</p>
                    </div>
                </div>
            </div>
            
            {{-- Картка 4: Вінтажний Пуер --}}
            <div class="group bg-white/40 backdrop-blur-sm p-4 rounded-3xl border border-black/5 hover:shadow-2xl transition-all duration-500 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="400">
                <div>
                    <div class="relative overflow-hidden rounded-2xl aspect-square mb-5">
                        <img src="images/fourth.jpg" alt="Вінтажний Пуер" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    </div>
                    
                    <div class="px-2 pb-2 text-center">
                        <h3 class="font-serif text-xl text-[#1A2E23] mb-2 group-hover:text-[#C4A46D] transition-colors">Вінтажний Пуер</h3>
                        <p class="text-sm text-[#1A2E23]/70 font-light leading-relaxed">Колекційний Шу Пуер багаторічної витримки. Дарує щільний, оксамитовий настій з густим ароматом старої деревної кори, сухого чорносливу та горіхів.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section>

{{-- Секція Пуер --}}

<x-product-card

    title="Зелений чай" 

    slug="green-tea" 

    mainImage="https://fitbeauty.com.ua/wp-content/uploads/2025/11/kytajskyj-zelenyj-chaj-2-1024x651.jpg"

    :subcategories="[

        ['name' => 'Лун Цзин', 'img' => 'https://chaguan.com.ua/cdn/shop/products/1_0540a12d-3ca8-403a-aa82-9222fd2406ad.jpg?v=1767469019&width=3840', 'desc' => 'Темний / Землистий'],

        ['name' => 'Жасміновий', 'img' => 'https://teaplace.com.ua/upload/resize_cache/iblock/2b9/540_540_2/jasmine_mo_li_hua.jpg', 'desc' => 'Свіжий / Фруктовий'],

        ['name' => 'Мао Фен', 'img' => 'https://ch.od.ua/image/cache/catalog/krasnuj_chaj/krasnyj_mao_fen/krasnyj_mao_fen-855x855_0.JPG', 'desc' => 'М\'який / Ароматний'],

        ['name' => 'Бі Ло Чунь', 'img' => 'https://teaplace.com.ua/upload/resize_cache/iblock/5e7/8ux0fh71e5lpf4zpse2n3td2p7qac0am/540_540_2/bi_luo_chun_dong_ting.jpg', 'desc' => 'Енергія / Концентрат']

    ]"

/>



{{-- Секція Улуни (дзеркальна) --}}

<x-product-card

    title="Червоний чай" 

    slug="red-tea" 

    mainImage="https://puer.ua/images/blog/2023/chervonuj-chaj.jpg"

    :reverse="true"

    :subcategories="[

        ['name' => 'Дянь Хун', 'img' => 'https://teaplace.com.ua/upload/resize_cache/iblock/de0/540_540_2/dian_hong.jpg', 'desc' => 'Квітковий / Легкий'],

        ['name' => 'Лапсанг Сушонг', 'img' => 'https://teahouse.ua/wp-content/uploads/2025/05/lapsang-sushong-317-653.jpg', 'desc' => 'Скельний / Пряний'],

        ['name' => 'Цзінь Цзюнь Мей', 'img' => 'https://admin.thetea.ua/files/styles/product_page_big_webp/public/product/37591343021.jpg.webp?itok=1EwJ8PzO', 'desc' => 'Спокій / Баланс'],

        ['name' => 'Хей Ча', 'img' => 'https://dichai.com.ua/wp-content/uploads/2024/05/anhua-jinhua-heicha-2016-2.jpg', 'desc' => 'Тонус / Солодкість']

    ]"

/>



</section>

<section class="bg-white overflow-hidden">

    <div class="flex flex-col md:flex-row max-w-7xl mx-auto px-6 items-center gap-16 py-32" data-aos="fade-up">

        

        <div class="flex-1 relative">

            <div class="absolute w-full h-full border-2 border-[#C4A46D] rounded-2xl z-0"></div>

            <img src="images/fifth.jpg" alt="Tea Ritual" class="relative z-10 rounded-2xl shadow-2xl w-full h-[500px] object-cover">

        </div>



        <div class="flex-1">

            <span class="text-[#87A08E] font-medium uppercase tracking-[0.3em] text-xs mb-4 block">Наша Філософія</span>

            <h2 class="font-serif text-4xl md:text-5xl text-[#1A2E23] mb-8 leading-tight">

                Момент гармонії <br> в кожній чашці

            </h2>

            

            <p class="text-[#1A2E23]/70 text-lg leading-relaxed mb-8 font-light">

                Кожен лист нашого чаю обирається з найстаріших дерев, деяким із яких понад <span class="text-[#1A2E23] font-semibold underline decoration-[#C4A46D]">300 років</span>. Ручний збір і традиційна обробка створюють неповторний смак, що перетворює момент чаювання на ритуал насолоди.

            </p>

            

            <div class="border-l-4 border-[#C4A46D] pl-6 my-10 italic">

                <p class="text-xl text-[#1A2E23] font-serif mb-2">

                    "Чай — це не просто напій. Це медитація, це зв'язок з природою, це момент спокою в хаотичному світі."

                </p>

                <cite class="text-[#87A08E] font-medium not-italic">— Майстер Лі Вей, п'яте покоління</cite>

            </div>

        </div>

    </div>

</section>

<section>

{{-- Секція Пуер --}}

<x-product-card

    title="Білий чай " 

    slug="white-tea" 

    mainImage="https://www.rivnist.in.ua/wp-content/uploads/2021/08/001.jpg"

    :subcategories="[

        ['name' => 'Палацові брови', 'img' => 'https://teaplace.com.ua/upload/resize_cache/iblock/d9c/540_540_2/gong_mei.jpg', 'desc' => 'Темний / Землистий'],

        ['name' => 'Білий піон', 'img' => 'https://chaguan.com.ua/cdn/shop/products/2_f62a9d90-8d5c-4aad-bc60-3f643c54f0ea.jpg?v=1767532860&width=3840', 'desc' => 'Свіжий / Фруктовий'],

        ['name' => 'Брови старця', 'img' => 'https://kultura.coffee/content/images/32/536x536l50nn0/chai-bilyi-shou-mei-brovy-startsia-mingce-2019-roku-100-h-76024139952314.jpg', 'desc' => 'М\'який / Ароматний'],

        ['name' => 'Срібні голки', 'img' => 'https://tordo.com.ua/image/cache/catalog/easyphoto/307/b-liy-chay-sr-bn-golki-bao-hao-n-chzhen-2-750x750.jpg', 'desc' => 'Енергія / Концентрат'],

        

    ]"

/>



{{-- Секція Улуни (дзеркальна) --}}

<x-product-card

    title="Посуд" 

    slug="accessories" 

    mainImage="https://kovtok.com.ua/wp-content/uploads/2025/03/Annotatsyya-2025-03-10-172519.jpg"

    :reverse="true"

    :subcategories="[

        ['name' => 'Заварники для чаю', 'img' => 'https://images.prom.ua/7041766030_w640_h320_chajnik-dlya-zavarki.jpg', 'desc' => 'Квітковий / Легкий'],

        ['name' => 'Ісинські чайники', 'img' => 'https://clubpuer.com.ua/content/images/2/536x536l50nn0/avtentychnyi-isynskyi-chainyk-si-shi-omeliukh-na-hiltsi-sakury-150ml-kytai-80337803230101.jpg', 'desc' => 'Скельний / Пряний'],

        ['name' => 'Чайні набори', 'img' => 'https://nicetea.ua/uploads/shop/products/additional/66c5e8766176d94f9278eeedb4ab1b50.jpg', 'desc' => 'Спокій / Баланс'],

        ['name' => 'Піали для чаю', 'img' => 'https://clubpuer.com.ua/content/uploads/images/pali-kolekcyn.jpg', 'desc' => 'Тонус / Солодкість'],          

        ['name' => 'Гайвани', 'img' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRXXiYFSZvHedruBrpbs6VJcQibdXAHUjLmww&s', 'desc' => 'Енергія / Концентрат'],

        ['name' => 'Чахаї', 'img' => 'https://shop-cdn1-2.vigbo.tech/shops/5b85906894a3dad0f8802b531d86553b/products/26445072/images/2-317302bc338e1f8043831a37acab1f5c.png?version=undefined', 'desc' => 'Енергія / Концентрат'],

        ['name' => 'Чабань', 'img' => 'https://content2.rozetka.com.ua/goods/images/big/234723433.jpg', 'desc' => 'Енергія / Концентрат'],

        ['name' => 'Чайні фігурки', 'img' => 'https://clubpuer.com.ua/content/images/22/536x536l50nn0/fihurka-chainoho-uliublentsia-z-isynskoi-hlyny-drakon-lev-pixiu-shcho-prynosyt-bahatstvo-ta-vidhaniaie-zlykh-dukhiv-kytai-47160266100620.jpg', 'desc' => 'Енергія / Концентрат'],

        

    ]"

/>



</section>

<section class="py-24 bg-white">

    <div class="max-w-7xl mx-auto px-6">

        <div class="flex items-end justify-between mb-12" data-aos="fade-up">

            <div class="max-w-xl">

                <span class="text-[#87A08E] font-medium uppercase tracking-[0.3em] text-xs mb-4 block">Часопис Tea Garden</span>

                <h2 class="font-serif text-4xl md:text-5xl text-[#1A2E23]">Мистецтво чаювання</h2>

            </div>

        </div>



        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            

            {{-- Стаття 1 --}}

            <article class="group cursor-pointer" data-aos="fade-up" data-aos-delay="100">

                <div class="relative h-64 overflow-hidden rounded-[2rem] mb-6">

                    <img src="https://prosvetlenie.com.ua/ua/wp-content/uploads/2023/08/how-to-brew-pu-erh-tea.jpg" class="w-full h-full object-cover transition duration-700 group-hover:scale-110">

                    <div class="absolute top-4 left-4">

                        <span class="bg-white/90 backdrop-blur-md text-[#1A2E23] px-4 py-1 rounded-full text-xs font-medium uppercase tracking-wider">Ритуали</span>

                    </div>

                </div>

                <h3 class="font-serif text-2xl text-[#1A2E23] group-hover:text-[#C4A46D] transition-colors mb-3">Як правильно заварювати Пуер: 5 порад майстра</h3>

                <p class="text-[#1A2E23]/60 text-sm leading-relaxed mb-4">Розповідаємо про метод проливів, правильну температуру води та чому перший пролив завжди потрібно зливати...</p>

                <span class="text-[#1A2E23] text-xs font-bold uppercase tracking-widest">12 квітня 2026</span>

            </article>



            {{-- Стаття 2 --}}

            <article class="group cursor-pointer" data-aos="fade-up" data-aos-delay="200">

                <div class="relative h-64 overflow-hidden rounded-[2rem] mb-6">

                    <img src="https://tea-puer.com.ua/image/1%20photo%20card/vliyanie%20chaya%20na%20son.jpg" class="w-full h-full object-cover transition duration-700 group-hover:scale-110">

                    <div class="absolute top-4 left-4">

                        <span class="bg-white/90 backdrop-blur-md text-[#1A2E23] px-4 py-1 rounded-full text-xs font-medium uppercase tracking-wider">Здоров'я</span>

                    </div>

                </div>

                <h3 class="font-serif text-2xl text-[#1A2E23] group-hover:text-[#C4A46D] transition-colors mb-3">Вплив чаю Габа на нервову систему та сон</h3>

                <p class="text-[#1A2E23]/60 text-sm leading-relaxed mb-4">Чому цей чай став хітом серед мешканців мегаполісів та як амінокислоти впливають на вашу продуктивність...</p>

                <span class="text-[#1A2E23] text-xs font-bold uppercase tracking-widest">08 квітня 2026</span>

            </article>



            {{-- Стаття 3 --}}

            <article class="group cursor-pointer" data-aos="fade-up" data-aos-delay="300">

                <div class="relative h-64 overflow-hidden rounded-[2rem] mb-6">

                    <img src="https://nicetea.ua/uploads/webpn/uploads/images/articles/20250201_tea-figurines-the-magic-of-tradition-and-the-harmony-of-your-tea-ceremony/20250201_04.webp?1738418250498" class="w-full h-full object-cover transition duration-700 group-hover:scale-110">

                    <div class="absolute top-4 left-4">

                        <span class="bg-white/90 backdrop-blur-md text-[#1A2E23] px-4 py-1 rounded-full text-xs font-medium uppercase tracking-wider">Культура</span>

                    </div>

                </div>

                <h3 class="font-serif text-2xl text-[#1A2E23] group-hover:text-[#C4A46D] transition-colors mb-3">Таємниця чайних фігурок: навіщо поливати чаєм іграшки?</h3>

                <p class="text-[#1A2E23]/60 text-sm leading-relaxed mb-4">Маленька жаба або дракон на таці — це не просто декор. Дізнаємося символіку та традиції чайної церемонії...</p>

                <span class="text-[#1A2E23] text-xs font-bold uppercase tracking-widest">03 квітня 2026</span>

            </article>



        </div>

    </div>

</section>

@endsection