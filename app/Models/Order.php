<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'order_reference',
    'customer_name',
    'customer_email',
    'customer_phone',
    'delivery_city_ref',
    'delivery_warehouse_ref',
    'total_amount',
    'status',
    'city_name',     
    'warehouse_name',
    'tracking_number',
];

    protected $appends = ['client_status_label', 'can_be_paid', 'np_tracking_url'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getClientStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'    => 'Очікує на оплату',
            'processing' => 'Оплачено (комплектується на складі)',
            'shipped'    => 'Відправлено',
            'completed'  => 'Виконано / Отримано',
            'canceled'   => 'Скасовано',
            default      => 'В обробці',
        };
    }

    public function getCanBePaidAttribute(): bool
    {
        return $this->status === 'pending';
    }

    public function getNpTrackingUrlAttribute(): ?string
    {
        if (!$this->tracking_number) {
            return null;
        }
        
        return "https://novaposhta.ua/tracking/id/{$this->tracking_number}";
    }
    public function items()
{
    return $this->hasMany(OrderItem::class); 
}
public static function generateFakeTtn() 
{
    $ttn = '';
    for ($i = 0; $i < 14; $i++) {
        $ttn .= mt_rand(0, 9);
    }
    return $ttn;
}
}