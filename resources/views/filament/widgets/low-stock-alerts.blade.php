<x-filament-widgets::widget>
    <x-filament::section heading="Сповіщення про низькі запаси чаю">
        <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400 border-collapse">
                <thead class="bg-gray-50 dark:bg-gray-800 text-xs uppercase text-gray-700 dark:text-gray-300">
                    <tr>
                        <th class="px-6 py-3 font-semibold">Назва чаю / Варіант</th>
                        <th class="px-6 py-3 font-semibold">Поточний запас</th>
                        <th class="px-6 py-3 font-semibold">Статус залишку</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-900">
                    @forelse($this->getLowStockProducts() as $item)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                {{ $item->product->name ?? 'Чайний товар' }} 
                                @if($item->name)
                                    <span class="text-xs text-gray-400">({{ $item->name }})</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-700 dark:text-gray-300 font-bold">
                                {{ $item->stock }} шт.
                            </td>
                            <td class="px-6 py-4">
                                @if($item->stock <= 3)
                                    <span class="inline-flex items-center gap-x-1.5 rounded-md bg-red-100 px-2 py-1 text-xs font-medium text-red-700 dark:bg-red-900/30 dark:text-red-400 animate-pulse">
                                        Терміново поповнити
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-x-1.5 rounded-md bg-amber-100 px-2 py-1 text-xs font-medium text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">
                                        Низький запас
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-8 text-center text-gray-400 italic">
                                Усі запаси чаю в повному порядку! Товарів, що закінчуються, немає.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>