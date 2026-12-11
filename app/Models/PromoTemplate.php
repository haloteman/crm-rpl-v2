<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PromoTemplate extends Model
{
    use SoftDeletes;

    // penanda yang diganti nama pelanggan saat promo dikirim
    const PENANDA_NAMA = '{nama}';

    protected $fillable = [
        'title',
        'body',
        'poster_path',
        'created_by',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function sends()
    {
        return $this->hasMany(PromoSend::class, 'template_id');
    }

    // teks promo lengkap untuk satu pelanggan, tautan poster di akhir supaya tampil sebagai pratinjau di WhatsApp
    public function pesanUntuk($nama)
    {
        return str_replace(self::PENANDA_NAMA, $nama, $this->body)."\n\n".route('promo.poster', $this);
    }
}
