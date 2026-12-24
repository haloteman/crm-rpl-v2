<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderTermin extends Model
{
    protected $fillable = [
        'order_id', 'urutan', 'percent', 'amount', 'trigger_progress', 'billed_at', 'notified_at',
        'due_date', 'h1_sent_at', 'h0_sent_at', 'tried_at', 'error',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'billed_at' => 'datetime',
            'notified_at' => 'datetime',
            'due_date' => 'date',
            'h1_sent_at' => 'datetime',
            'h0_sent_at' => 'datetime',
            'tried_at' => 'datetime',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // dihitung dari total pembayaran, jadi cicilan dan koreksi otomatis ikut terhitung
    public function lunas()
    {
        $sampaiSini = $this->order->termins->where('urutan', '<=', $this->urutan)->sum('amount');

        return round($this->order->totalDibayar(), 2) >= round($sampaiSini, 2);
    }

    public function sisa()
    {
        $sampaiSini = $this->order->termins->where('urutan', '<=', $this->urutan)->sum('amount');

        return max(0, min($this->amount, $sampaiSini - $this->order->totalDibayar()));
    }
}
