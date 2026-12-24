<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectRating extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'project_id',
        'customer_id',
        'rating',
        'review',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    // rata-rata dan jumlah ulasan tiap layanan, dikunci dengan service_id
    public static function perLayanan()
    {
        return static::query()
            ->join('projects', 'projects.id', '=', 'project_ratings.project_id')
            ->join('orders', 'orders.id', '=', 'projects.order_id')
            ->selectRaw('orders.service_id, AVG(project_ratings.rating) as rata, COUNT(*) as jumlah')
            ->groupBy('orders.service_id')
            ->get()->keyBy('service_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
