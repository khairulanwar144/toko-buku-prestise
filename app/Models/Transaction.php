<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'invoice_number','user_id','subtotal','shipping_cost',
        'total','payment_method','shipping_method','shipping_address','status','notes'
    ];

    protected $casts = [
        'subtotal'      => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'total'         => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending'   => '<span class="badge-pending">Menunggu</span>',
            'confirmed' => '<span class="badge-confirmed">Dikonfirmasi</span>',
            'shipped'   => '<span class="badge-shipped">Dikirim</span>',
            'delivered' => '<span class="badge-delivered">Selesai</span>',
            'cancelled' => '<span class="badge-cancelled">Dibatalkan</span>',
            default     => '<span class="badge-pending">'.$this->status.'</span>',
        };
    }

    public static function generateInvoiceNumber(): string
    {
        return 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    }
}
