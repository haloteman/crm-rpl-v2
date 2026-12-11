<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RfmSetting extends Model
{
    protected $fillable = [
        'evaluation_months',
        'recency_limits',
        'frequency_limits',
        'monetary_limits',
        'promo_repeat_days',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'recency_limits' => 'array',
            'frequency_limits' => 'array',
            'monetary_limits' => 'array',
        ];
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function aktif()
    {
        return static::first();
    }
}
