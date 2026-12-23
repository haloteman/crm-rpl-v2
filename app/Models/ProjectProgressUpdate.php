<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectProgressUpdate extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'project_id',
        'updated_by',
        'stage',
        'percentage',
        'note',
        'points',
        'changes',
    ];

    protected function casts(): array
    {
        return ['changes' => 'array'];
    }

    // desainer yang mengisi pembaruan ini, akun yang sudah dihapus tetap ditampilkan
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by')->withTrashed();
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function attachments()
    {
        return $this->hasMany(ProgressAttachment::class, 'progress_update_id');
    }
}
