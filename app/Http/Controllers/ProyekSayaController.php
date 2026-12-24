<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProgressAttachment;
use App\Models\Project;
use App\Services\PengingatTermin;
use App\Services\Termin;
use Illuminate\Http\Request;

class ProyekSayaController extends Controller
{
    public function index()
    {
        $proyek = Project::with('order.service', 'order.references', 'status')
            ->dikerjakanOleh(auth()->id())
            ->orderBy('deadline')
            ->get();

        return view('proyek-saya.index', ['proyek' => $proyek]);
    }

    public function show(Project $project)
    {
        $this->pastikanMilikSendiri($project);

        if (! in_array($project->status->code, ['menunggu_penugasan', 'selesai'])) {
            $project->siapkanTahapan();
        }

        $project->load('stages', 'members', 'order.service', 'order.customer', 'order.references', 'order.consultation', 'status', 'progressUpdates.attachments', 'progressUpdates.updater', 'assignments.designer');

        return view('proyek-saya.show', ['project' => $project]);
    }

    public function progres(Request $request, Project $project)
    {
        $this->pastikanMilikSendiri($project);

        if ($project->status->is_final || $project->status->code == 'menunggu_penugasan') {
            abort(403);
        }

        $project->siapkanTahapan();

        $request->validate([
            'tahap' => 'required|array',
            'tahap.*' => 'required|integer|min:0|max:100',
            'note' => 'nullable|required_if:revisi,1',
            'lampiran_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'lampiran_link' => 'nullable|url|max:2048',
        ], [
            'note.required_if' => 'Tulis apa yang direvisi di catatan',
            'tahap.*.required' => 'Persentase setiap tahap wajib diisi',
            'tahap.*.integer' => 'Persentase harus berupa angka bulat',
            'tahap.*.min' => 'Persentase minimal 0',
            'tahap.*.max' => 'Persentase maksimal 100',
            'lampiran_file.mimes' => 'File bukti harus JPG, PNG, atau PDF',
            'lampiran_file.max' => 'File bukti maksimal 10 MB',
            'lampiran_link.url' => 'Tautan hasil harus berupa alamat web yang valid',
        ]);

        $semua = $project->stages()->get();
        $isi = collect($request->tahap)->map(fn ($v) => (int) $v);
        $berubah = [];
        $poin = 0;

        foreach ($semua as $tahap) {
            $baru = $isi->get($tahap->id, $tahap->percentage);

            // progres tidak boleh mundur
            if ($baru < $tahap->percentage) {
                return back()->withErrors(['tahap' => $tahap->name.' sudah '.$tahap->percentage.'%, tidak bisa diturunkan'])->withInput();
            }

            if ($baru > $tahap->percentage) {
                $berubah[] = [$tahap, $baru];
                $poin += ($baru - $tahap->percentage) * $tahap->weight / 100;
            }
        }

        if (! $berubah && ! $request->filled('note') && ! $request->hasFile('lampiran_file') && ! $request->filled('lampiran_link')) {
            return back()->withErrors(['tahap' => 'Belum ada perubahan progres'])->withInput();
        }

        // disalin sebelum tahap diperbarui supaya angka awalnya masih ada
        $rincian = collect($berubah)->map(fn ($b) => ['stage' => $b[0]->name, 'from' => $b[0]->percentage, 'to' => $b[1]])->all();

        foreach ($berubah as [$tahap, $baru]) {
            $tahap->update(['percentage' => $baru]);
        }

        // tidak pernah lebih kecil dari angka sebelumnya (pembulatan data lama)
        $total = max($project->progress_percentage, (int) floor($project->stages()->get()->sum(fn ($t) => $t->weight * $t->percentage) / 100));
        $ringkas = collect($berubah)->map(fn ($b) => $b[0]->name.' '.$b[1].'%')->implode(', ');

        $pembaruan = $project->progressUpdates()->create([
            'updated_by' => auth()->id(),
            'stage' => mb_substr($request->boolean('revisi') ? 'Revisi'.($ringkas ? ': '.$ringkas : '') : ($ringkas ?: 'Catatan progres'), 0, 100),
            'percentage' => $total,
            'note' => $request->note,
            'points' => $poin,
            'changes' => $rincian,
        ]);

        if ($request->hasFile('lampiran_file')) {
            $file = $request->file('lampiran_file');

            $pembaruan->attachments()->create([
                'attachment_type' => ProgressAttachment::FILE,
                'url_or_path' => $file->store('lampiran-progres'),
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }

        // tautan dipakai untuk file besar, misalnya video
        if ($request->filled('lampiran_link')) {
            $pembaruan->attachments()->create([
                'attachment_type' => ProgressAttachment::LINK,
                'url_or_path' => $request->lampiran_link,
            ]);
        }

        $project->update(['progress_percentage' => $total]);

        // progres gabungan tim menentukan kapan termin berikutnya ditagih
        Termin::tagihkan($project->order, $total);
        PengingatTermin::kirimTagihan($project->order);

        return redirect()->route('proyek-saya.show', $project)->with('status', 'Progres berhasil diperbarui');
    }

    public function selesai(Project $project)
    {
        $this->pastikanMilikSendiri($project);
        abort_unless($project->designer_id == auth()->id(), 403, 'Hanya penanggung jawab proyek');

        if (! $project->bolehPindahKe('selesai')) {
            return back()->withErrors(['status' => 'Status tidak sesuai urutan']);
        }

        $project->siapkanTahapan();

        if ($project->stages()->where('percentage', '<', 100)->exists()) {
            return back()->withErrors(['status' => 'Semua tahap harus 100% sebelum proyek ditandai Selesai']);
        }

        Termin::tagihkan($project->order, 100);
        PengingatTermin::kirimTagihan($project->order);

        if ($project->order->termins()->exists() && $project->order->payment_status != Order::LUNAS) {
            return back()->withErrors(['status' => 'Termin terakhir belum dibayar, proyek belum bisa ditandai Selesai']);
        }

        // lampiran pada pembaruan terakhir yang punya lampiran menjadi hasil akhir
        $pembaruanTerakhir = $project->progressUpdates()->has('attachments')->first();

        if ($pembaruanTerakhir) {
            $pembaruanTerakhir->attachments()->update(['is_final_result' => true]);
        }

        $project->completed_at = now();
        $project->ubahStatus('selesai');
        $project->order->ubahStatus('selesai');

        return redirect()->route('proyek-saya.show', $project)->with('status', 'Proyek ditandai Selesai');
    }

    // proyek yang sudah dipindahkan ke desainer lain tidak bisa dibuka lagi
    private function pastikanMilikSendiri(Project $project)
    {
        if (! $project->diikuti(auth()->id())) {
            abort(403);
        }
    }
}
