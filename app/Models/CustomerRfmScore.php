<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerRfmScore extends Model
{
    const CHAMPIONS = 'champions';

    const CANT_LOSE = 'cant_lose_them';

    const AT_RISK = 'at_risk';

    const LOYAL = 'loyal_customers';

    const POTENTIAL = 'potential_loyalists';

    const HIBERNATING = 'hibernating';

    const SEGMEN = [
        self::CHAMPIONS => 'Champions',
        self::CANT_LOSE => "Can't Lose Them",
        self::AT_RISK => 'At Risk',
        self::LOYAL => 'Loyal Customers',
        self::POTENTIAL => 'Potential Loyalists',
        self::HIBERNATING => 'Hibernating',
    ];

    // simbol supaya segmen tetap bisa dibedakan tanpa melihat warna
    const SIMBOL = [
        self::CHAMPIONS => '★',
        self::CANT_LOSE => '⚠',
        self::AT_RISK => '!',
        self::LOYAL => '♥',
        self::POTENTIAL => '↗',
        self::HIBERNATING => '☾',
    ];

    protected $primaryKey = 'customer_id';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'last_order_at',
        'frequency',
        'monetary',
        'r_score',
        'f_score',
        'm_score',
        'segment',
        'calculated_at',
    ];

    protected function casts(): array
    {
        return [
            'last_order_at' => 'date',
            'monetary' => 'decimal:2',
            'calculated_at' => 'datetime',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function namaSegmen()
    {
        return self::SEGMEN[$this->segment];
    }

    public function simbolSegmen()
    {
        return self::SIMBOL[$this->segment];
    }

    // Admin hanya melihat kategori, bukan nominal belanja
    public function kategoriBelanja()
    {
        if ($this->m_score >= 4) {
            return 'Tinggi';
        }

        return $this->m_score == 3 ? 'Sedang' : 'Rendah';
    }
}
