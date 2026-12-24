<?php

namespace App\Http\Controllers;

use App\Models\ProfitShareScheme;
use App\Models\Project;
use App\Services\PembagianHasil;
use Illuminate\Http\Request;

class BagiHasilProyekController extends Controller
{
    public function form(Project $project)
    {
        abort_unless(PembagianHasil::bisaDibagi($project), 404);

        $project->load('order.service', 'rating', 'stages');

        return view('bagi-hasil.proyek', [
            'project' => $project,
            'kontributor' => PembagianHasil::kontributor($project),
            'skema' => ProfitShareScheme::aktif(),
        ]);
    }

    public function simpan(Request $request, Project $project)
    {
        abort_unless(PembagianHasil::bisaDibagi($project), 403);

        $request->validate([
            'porsi' => 'nullable|array',
            'porsi.*' => 'required|integer|min:0|max:100',
        ], [
            'porsi.*.required' => 'Porsi setiap desainer wajib diisi',
            'porsi.*.integer' => 'Porsi harus berupa angka bulat',
            'porsi.*.min' => 'Porsi minimal 0',
            'porsi.*.max' => 'Porsi maksimal 100',
        ]);

        $porsi = array_map('intval', $request->input('porsi', []));
        $boleh = PembagianHasil::kontributor($project)->pluck('user.id')->all();

        if (array_diff(array_keys($porsi), $boleh) || ($boleh && array_sum($porsi) !== 100)) {
            return back()->withErrors(['porsi' => 'Total porsi harus 100%, sekarang '.array_sum($porsi).'%'])->withInput();
        }

        PembagianHasil::hitung($project, $porsi);

        return redirect()->route('rekap.index')->with('status', 'Bagi hasil '.$project->order->order_code.' berhasil disimpan');
    }
}
