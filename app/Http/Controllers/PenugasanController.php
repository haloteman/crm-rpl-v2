<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use App\Services\TimProyek;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenugasanController extends Controller
{
    public function index()
    {
        $proyek = Project::with('order.service', 'order.references')
            ->whereRelation('status', 'code', 'menunggu_penugasan')
            ->orderBy('deadline')
            ->get();

        return view('penugasan.index', [
            'proyek' => $proyek,
            'desainer' => User::daftarDesainer(),
        ]);
    }

    public function simpan(Request $request, Project $project)
    {
        abort_unless($project->status->code == 'menunggu_penugasan', 403);

        [$anggota, $pic] = $this->tim($request);

        TimProyek::atur($project, $anggota, $pic);
        $project->siapkanTahapan();

        $project->started_at = now();
        $project->ubahStatus('dikerjakan');
        $project->order->ubahStatus('dikerjakan');

        return redirect()->route('penugasan.index')->with('status', 'Proyek berhasil ditugaskan ke '.$project->namaTim());
    }

    // menambah, mengurangi, atau mengganti anggota tim proyek yang sedang berjalan
    public function pindah(Request $request, Project $project)
    {
        abort_unless(in_array($project->status->code, ['dikerjakan', 'revisi']), 403);

        $request->validate(['note' => 'required'], ['note.required' => 'Alasan perubahan tim wajib diisi']);

        [$anggota, $pic] = $this->tim($request);

        TimProyek::atur($project, $anggota, $pic, $request->note);

        return back()->with('status', 'Tim proyek berhasil diperbarui');
    }

    // Kepala Staf Desainer boleh memilih dirinya sendiri
    private function tim(Request $request): array
    {
        $boleh = User::role([Role::DESAINER, Role::KEPALA_STAF_DESAINER])->pluck('id')->all();

        $request->validate([
            'anggota' => 'required|array',
            'anggota.*' => ['distinct', Rule::in($boleh)],
            'pic' => ['required', Rule::in((array) $request->anggota)],
        ], [
            'anggota.required' => 'Pilih minimal satu desainer',
            'anggota.*.in' => 'Desainer tidak ditemukan',
            'pic.required' => 'Penanggung jawab wajib dipilih',
            'pic.in' => 'Penanggung jawab harus anggota tim',
        ]);

        return [array_map('intval', $request->anggota), (int) $request->pic];
    }
}
