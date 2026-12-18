<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Project extends Model
{
    protected $fillable = [
        'order_id',
        'status_id',
        'designer_id',
        'deadline',
        'progress_percentage',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function status()
    {
        return $this->belongsTo(StatusDefinition::class, 'status_id');
    }

    public function statusHistories()
    {
        return $this->hasMany(ProjectStatusHistory::class);
    }

    public function designer()
    {
        return $this->belongsTo(User::class, 'designer_id');
    }

    public function progressUpdates()
    {
        return $this->hasMany(ProjectProgressUpdate::class)->latest('id');
    }

    public function settlement()
    {
        return $this->hasOne(ProjectSettlement::class);
    }

    public function rating()
    {
        return $this->hasOne(ProjectRating::class);
    }

    public function chat()
    {
        return $this->hasOne(ProjectChat::class);
    }

    public function assignments()
    {
        return $this->hasMany(ProjectAssignment::class);
    }

    // anggota tim yang masih aktif; designer_id adalah penanggung jawabnya
    public function members()
    {
        return $this->belongsToMany(User::class, 'project_assignments', 'project_id', 'designer_id')->wherePivot('is_current', true);
    }

    public function scopeDikerjakanOleh($query, $userId)
    {
        return $query->whereHas('assignments', fn ($q) => $q->where('is_current', true)->where('designer_id', $userId));
    }

    public function diikuti($userId)
    {
        return $this->assignments()->where('is_current', true)->where('designer_id', $userId)->exists();
    }

    public function namaTim()
    {
        return $this->members->pluck('name')->implode(', ');
    }

    public function stages()
    {
        return $this->hasMany(ProjectStage::class)->orderBy('sort_order');
    }

    // menyalin template layanan; progres lama (sebelum ada tahapan) diisikan berurutan supaya tidak turun
    public function siapkanTahapan()
    {
        if ($this->stages()->exists()) {
            return;
        }

        $template = config('tahapan.'.$this->order->service->slug) ?? config('tahapan.default');
        $sisa = (int) $this->progress_percentage;
        $urutan = 0;

        foreach ($template as $nama => $bobot) {
            $isi = min($sisa, $bobot);
            $sisa -= $isi;
            $this->stages()->create(['sort_order' => ++$urutan, 'name' => $nama, 'weight' => $bobot, 'percentage' => (int) ceil($isi / $bobot * 100)]);
        }
    }

    // negatif berarti sudah lewat tenggat
    public function sisaHari()
    {
        return (int) now()->startOfDay()->diffInDays($this->deadline, false);
    }

    public function bolehPindahKe(string $kode)
    {
        return in_array($kode, $this->status->allowed_next ?? []);
    }

    public function ubahStatus(string $kode)
    {
        $statusBaru = StatusDefinition::proyek($kode);

        $this->statusHistories()->create([
            'from_status' => $this->status->code,
            'to_status' => $statusBaru->code,
            'changed_by' => Auth::id(),
            'changed_at' => now(),
        ]);

        $this->status()->associate($statusBaru);
        $this->save();
    }
}
