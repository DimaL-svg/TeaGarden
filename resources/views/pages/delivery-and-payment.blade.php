@extends('layouts.app')



@section('title', 'Tea Garden — Доставка та Оплата')



@section('content')

<main class="bg-[#F5F2E9] min-h-screen pt-32 pb-24 text-[#1A2E23]">

    <div class="max-w-[800px] mx-auto px-4 sm:px-6">

        

        {{-- Заголовок сторінки --}}

        <div class="mb-12 border-b border-[#1A2E23]/10 pb-6" data-aos="fade-up">

            <span class="text-[#87A08E] font-medium uppercase tracking-[0.2em] text-xs block mb-2">Сервіс Tea Garden</span>

            <h1 class="font-serif text-4xl md:text-5xl font-bold tracking-tight">Доставка та оплата</h1>

        </div>



        {{-- Контентна частина у класичному стилі --}}

        <div class="space-y-12 font-light leading-relaxed text-base sm:text-lg">

            

            {{-- Блок 1: Доставка по Україні --}}

            <section class="space-y-4" data-aos="fade-up">

                <h2 class="font-serif text-2xl sm:text-3xl font-bold tracking-tight text-[#1A2E23]">

                    Доставка по Україні

                </h2>

                <p>Ми відправляємо ваші замовлення щодня, щоб свіжий чай якомога швидше потрапив до вашої піали. Наразі доступні такі способи:</p>

                <ul class="list-disc list-inside pl-2 space-y-2 text-[#1A2E23]/80">

                    <li><strong>Нова Пошта:</strong> у відділення або поштомат по всій Україні (1–2 дні).</li>

                    <li><strong>Адресна доставка:</strong> кур'єром Нової Пошти до вашого дому чи офісу.</li>

                </ul>

                <p class="text-sm italic text-[#87A08E]">Замовлення, оформлені та оплачені до 16:00, відправляються в той самий день.</p>

            </section>



            {{-- Блок 3: Оплата --}}

            <section class="space-y-4" data-aos="fade-up">

                <h2 class="font-serif text-2xl sm:text-3xl font-bold tracking-tight text-[#1A2E23]">

                     Способи оплати

                </h2>


                <ul class="list-disc list-inside pl-2 space-y-2 text-[#1A2E23]/80">

                    <li><strong>Онлайн-оплата на сайті:</strong> швидкий та безпечний розрахунок картками Visa / MasterCard через платіжну систему (без комісії).</li>


                </ul>

            </section>



        </div>






</main>

@endsection