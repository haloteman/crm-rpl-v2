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

    // penjelasan karakter dan saran tindak lanjut tiap segmen
    const PANDUAN = [
        self::CHAMPIONS => [
            'karakter' => 'Baru saja memesan, sering memesan, dan nilai belanjanya tinggi.',
            'saran' => 'Beri apresiasi atau akses lebih dulu ke layanan baru, minta testimoni atau rekomendasi.',
        ],
        self::CANT_LOSE => [
            'karakter' => 'Dulu belanja dalam nilai besar, tetapi sudah lama tidak memesan.',
            'saran' => 'Hubungi secara personal dan beri penawaran khusus agar kembali memesan.',
        ],
        self::AT_RISK => [
            'karakter' => 'Cukup sering memesan, tetapi sudah lama tidak kembali.',
            'saran' => 'Kirim promo pengingat atau diskon terbatas waktu.',
        ],
        self::LOYAL => [
            'karakter' => 'Memesan secara rutin dengan nilai belanja cukup baik.',
            'saran' => 'Tawarkan paket lanjutan atau layanan tambahan yang berkaitan.',
        ],
        self::POTENTIAL => [
            'karakter' => 'Baru memesan, tetapi jumlah pesanan dan nilai belanjanya masih kecil.',
            'saran' => 'Beri promo pesanan kedua agar terbiasa memesan lagi.',
        ],
        self::HIBERNATING => [
            'karakter' => 'Sudah lama tidak memesan, jumlah pesanan dan nilai belanjanya kecil.',
            'saran' => 'Kirim promo umum dengan diskon menarik, tidak perlu terlalu sering.',
        ],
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

    // alasan segmen dalam kalimat sederhana, mengikuti urutan aturan di SegmentasiRfm::segmen()
    public function alasanSegmen()
    {
        $fm = str_replace('.', ',', ($this->f_score + $this->m_score) / 2);
        $r = 'skor Recency '.$this->r_score;

        return match ($this->segment) {
            self::CHAMPIONS => "Masuk Champions karena $r (minimal 4) dan rata-rata skor Frequency dan Monetary $fm (minimal 4).",
            self::CANT_LOSE => "Masuk Can't Lose Them karena $r (maksimal 2) dan skor Monetary {$this->m_score} (minimal 4).",
            self::AT_RISK => "Masuk At Risk karena $r (maksimal 2) dan skor Frequency {$this->f_score} (minimal 3).",
            self::LOYAL => "Masuk Loyal Customers karena $r (minimal 3) dan rata-rata skor Frequency dan Monetary $fm (minimal 3).",
            self::POTENTIAL => "Masuk Potential Loyalists karena $r (minimal 3), tetapi rata-rata skor Frequency dan Monetary $fm (kurang dari 3).",
            self::HIBERNATING => "Masuk Hibernating karena $r dan skor lainnya belum memenuhi segmen lain.",
        };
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
