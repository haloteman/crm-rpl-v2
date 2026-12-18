<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoSend extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'template_id',
        'segment',
        'sent_by',
        'sent_at',
        'channel',
        'status',
        'queued_at',
        'error',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
            'queued_at' => 'datetime',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function template()
    {
        return $this->belongsTo(PromoTemplate::class, 'template_id')->withTrashed();
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sent_by');
    }
}
