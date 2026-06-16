<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tea Garden Receipt</title>
</head>
<body style="margin: 0; padding: 0; background-color: #1A1A1A; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #ffffff; -webkit-font-smoothing: antialiased;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #1A1A1A; padding: 40px 20px;">
        <tr>
            <td align="center">
                
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #262626; border: 1px solid rgba(255,255,255,0.05); border-radius: 24px; padding: 40px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.3);">
                    
                    <tr>
                        <td align="center" style="padding-bottom: 25px; border-bottom: 1px dashed rgba(196, 164, 109, 0.2); text-align: center;">
                            <h1 style="color: #C4A46D; font-family: Georgia, serif; font-size: 26px; margin: 0; uppercase; tracking-tight: 0.1em; text-transform: uppercase;">
                                TEA GARDEN
                            </h1>
                            <p style="color: #87A08E; font-size: 10px; tracking-widest: 0.2em; uppercase; margin: 5px 0 0 0; text-transform: uppercase;">
                                Електронний товарний чек
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 20px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
                            <table width="100%" style="font-size: 12px; color: rgba(255,255,255,0.6); line-height: 1.8;">
                                <tr>
                                    <td><strong>Чек №:</strong></td>
                                    <td align="right" style="color: #C4A46D; font-weight: bold;">51{{ $order->id ?? '807' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Тип замовлення:</strong></td>
                                    <td align="right">Доставка (Нова Пошта)</td>
                                </tr>
                                <tr>
                                    <td><strong>Відкрито/Надруковано:</strong></td>
                                    <td align="right">{{ now()->format('d.m.Y H:i') }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 20px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
                            <table width="100%" style="font-size: 12px; color: rgba(255,255,255,0.6); line-height: 1.8;">
                                <tr>
                                    <td width="30%"><strong>Клієнт:</strong></td>
                                    <td align="right" style="color: #ffffff;">{{ auth()->user()->name ?? 'Литвиненко Дмитро' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Телефон:</strong></td>
                                    <td align="right">{{ auth()->user()->phone ?? '+380957035921' }}</td>
                                </tr>
                                <tr>
                                    <td valign="top"><strong>Адреса доставки:</strong></td>
                                    <td align="right" style="color: #ffffff; max-width: 300px;">{{ $order->delivery_warehouse ?? 'Поштомат №1001, м. Херсон' }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 25px 0 15px 0;">
                            <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 13px;">
                                <tr style="color: rgba(255,255,255,0.4); text-transform: uppercase; font-size: 11px; tracking-widest: 0.05em;">
                                    <td style="padding-bottom: 10px;">Найменування</td>
                                    <td align="center" style="padding-bottom: 10px;">К-сть</td>
                                    <td align="right" style="padding-bottom: 10px;">Ціна</td>
                                    <td align="right" style="padding-bottom: 10px;">Загалом</td>
                                </tr>
                                
                                @if(!empty($cartItems))
                                    @foreach($cartItems as $item)
                                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.03);">
                                            <td style="padding: 12px 0; color: #ffffff;">
                                                {{ $item['name'] }}
                                                <div style="font-size: 11px; color: rgba(255,255,255,0.4); margin-top: 2px;">
                                                    Вага: {{ $item['weight'] ?? 'пакування' }}
                                                </div>
                                            </td>
                                            <td align="center" style="padding: 12px 0; color: rgba(255,255,255,0.8);">{{ $item['quantity'] }}</td>
                                            <td align="right" style="padding: 12px 0; color: rgba(255,255,255,0.8);">{{ number_format($item['price'], 2, ',', ' ') }} грн</td>
                                            <td align="right" style="padding: 12px 0; color: #C4A46D;">{{ number_format($item['price'] * $item['quantity'], 2, ',', ' ') }} грн</td>
                                        </tr>
                                    @endforeach
                                @else
                                    {{-- Фолбек на випадок тестування без товарів --}}
                                    <tr>
                                        <td style="padding: 12px 0; color: #ffffff;">Тестовий Пуер Блінець</td>
                                        <td align="center" style="padding: 12px 0;">1</td>
                                        <td align="right" style="padding: 12px 0;">376,00 грн</td>
                                        <td align="right" style="padding: 12px 0; color: #C4A46D;">376,00 грн</td>
                                    </tr>
                                @endif
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding-top: 15px; border-top: 1px dashed rgba(196, 164, 109, 0.2);">
                            <table width="100%" style="font-size: 13px; color: rgba(255,255,255,0.6); line-height: 2;">
                                @php 
                                    $subTotal = !empty($cartItems) ? collect($cartItems)->sum(fn($i) => $i['price'] * $i['quantity']) : 376.00;
                                @endphp
                                <tr>
                                    <td>Загалом:</td>
                                    <td align="right" style="color: #ffffff;">{{ number_format($subTotal, 2, ',', ' ') }} грн</td>
                                </tr>
                                <tr>
                                    <td>Сума з урахуванням ПДВ (20%)</td>
                                    <td align="right" style="color: #ffffff;">{{ number_format($subTotal, 2, ',', ' ') }} грн</td>
                                </tr>
                                <tr style="font-size: 16px; color: #ffffff; font-weight: bold;">
                                    <td style="padding-top: 10px; color: #ffffff;">ДО ОПЛАТИ:</td>
                                    <td align="right" style="padding-top: 10px; color: #C4A46D; font-size: 20px; font-family: Georgia, serif;">
                                        {{ number_format($order->total_price ?? $subTotal, 2, ',', ' ') }} грн
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding-top: 35px; text-align: center; border-top: 1px solid rgba(255,255,255,0.05); margin-top: 25px;">
                            <p style="font-size: 11px; color: rgba(255,255,255,0.3); margin: 0; font-style: italic;">
                                Дякуємо, що обираєте Tea Garden. Ваш чай уже пакується!
                            </p>
                        </td>
                    </tr>

                </table>
                
            </td>
        </tr>
    </table>
</body>
</html>