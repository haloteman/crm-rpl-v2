<?php

namespace App\Services;

use App\Models\ChatParticipant;
use App\Models\Project;
use App\Models\ProjectAssignment;

class TimProyek
{
    // menyamakan anggota tim proyek dan peserta grup chat dengan daftar yang dipilih
    public static function atur(Project $project, array $anggota, int $pic, ?string $catatan = null)
    {
        $lama = $project->members()->pluck('users.id')->all();
        $jenis = $lama ? ProjectAssignment::PINDAH : ProjectAssignment::AWAL;
        $keluar = array_diff($lama, $anggota);

        $project->assignments()->where('is_current', true)->whereIn('designer_id', $keluar)
            ->update(['is_current' => false, 'ended_at' => now()]);

        foreach (array_diff($anggota, $lama) as $id) {
            $project->assignments()->create([
                'designer_id' => $id,
                'assigned_by' => auth()->id(),
                'assignment_type' => $jenis,
                'assigned_at' => now(),
                'note' => $catatan,
            ]);
        }

        $project->update(['designer_id' => $pic]);

        $chat = $project->chat()->firstOrCreate([], ['opened_at' => now()]);

        $chat->participants()->firstOrCreate(
            ['user_id' => $project->order->customer_id],
            ['participant_role' => ChatParticipant::CUSTOMER, 'joined_at' => now()]
        );

        $chat->participants()->whereIn('user_id', $keluar)->update(['left_at' => now()]);

        foreach (array_diff($anggota, $lama) as $id) {
            $chat->participants()->updateOrCreate(
                ['user_id' => $id],
                ['participant_role' => ChatParticipant::DESAINER, 'joined_at' => now(), 'left_at' => null]
            );
        }
    }
}
