<?php

namespace App\Http\Controllers;

use App\Models\CustomerRfmScore;
use App\Models\PromoTemplate;
use App\Services\JadwalPromo;
use App\Services\SegmentasiRfm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class TemplatePromoController extends Controller
{
    public function index()
    {
        $templates = PromoTemplate::with('creator')
            ->withCount([
                'sends as terkirim_count' => fn ($q) => $q->where('status', 'terkirim'),
                'sends as antre_count' => fn ($q) => $q->where('status', 'antre'),
                'sends as gagal_count' => fn ($q) => $q->where('status', 'gagal'),
            ])
            ->latest()->get();

        // kalender 12 bulan ke depan, mulai bulan ini
        $kalender = collect(range(0, 11))->map(fn ($i) => now()->startOfMonth()->addMonths($i))->mapWithKeys(fn ($bulan) => [
            $bulan->format('Y-m') => [
                'bulan' => $bulan,
                'isi' => $templates->filter(fn ($t) => $t->scheduled_at && $t->scheduled_at->format('Y-m') == $bulan->format('Y-m'))->sortBy('scheduled_at'),
            ],
        ]);

        return view('marketing.template.index', compact('templates', 'kalender'));
    }

    public function create()
    {
        return view('marketing.template.form');
    }

    public function store(Request $request)
    {
        $this->validasi($request, true);

        PromoTemplate::create([
            'title' => $request->title,
            'body' => $request->body,
            'poster_path' => $request->file('poster')->store('poster-promo'),
            'created_by' => auth()->id(),
            'segment' => $request->segment,
            'event_name' => $request->event_name,
            'scheduled_at' => $request->scheduled_at,
        ]);

        return redirect()->route('template-promo.index')->with('status', 'Template promo berhasil disimpan');
    }

    public function edit(PromoTemplate $template)
    {
        return view('marketing.template.form', compact('template'));
    }

    // poster boleh tidak diganti saat mengubah template
    public function update(Request $request, PromoTemplate $template)
    {
        $this->validasi($request, false, $template);

        $data = $request->only('title', 'body', 'segment', 'event_name');

        // jadwal terkunci setelah promo diantrekan
        if (! $template->dispatched_at) {
            $data['scheduled_at'] = $request->scheduled_at;
        }
        if ($request->hasFile('poster')) {
            Storage::delete($template->poster_path);
            $data['poster_path'] = $request->file('poster')->store('poster-promo');
        }
        $template->update($data);

        return redirect()->route('template-promo.index')->with('status', 'Template promo berhasil diubah');
    }

    // salinan memakai file poster sendiri supaya tidak ikut berubah saat template asal diubah
    public function duplikat(PromoTemplate $template)
    {
        $posterBaru = 'poster-promo/'.Str::random(40).'.jpg';
        Storage::copy($template->poster_path, $posterBaru);

        $salinan = PromoTemplate::create([
            'title' => Str::limit('Salinan '.$template->title, 100, ''),
            'body' => $template->body,
            'poster_path' => $posterBaru,
            'created_by' => auth()->id(),
            'segment' => $template->segment,
            'event_name' => $template->event_name,
        ]);

        return redirect()->route('template-promo.edit', $salinan)->with('status', 'Template berhasil diduplikasi, silakan ubah seperlunya');
    }

    // soft delete: riwayat promo yang memakai template ini tetap ada
    public function hapus(PromoTemplate $template)
    {
        $template->delete();

        return redirect()->route('template-promo.index')->with('status', 'Template promo berhasil dihapus');
    }

    // dibuka tanpa login supaya poster bisa tampil sebagai pratinjau di WhatsApp pelanggan
    public function poster(PromoTemplate $template)
    {
        return Storage::response($template->poster_path);
    }

    // mengantrekan sekarang juga, tanpa menunggu jadwal (untuk uji coba atau promo mendadak)
    public function kirimSekarang(PromoTemplate $template)
    {
        abort_unless($template->segment && ! $template->dispatched_at, 403);

        SegmentasiRfm::hitungSemua();
        $template->update(['scheduled_at' => now()]);
        $jumlah = JadwalPromo::antrekan($template);

        return back()->with('status', $jumlah.' pesan diantrekan ke segmen '.$template->namaSegmen().', terkirim bertahap dengan jeda');
    }

    public function kirimUlang(PromoTemplate $template)
    {
        abort_unless($template->dispatched_at, 403);

        $jumlah = JadwalPromo::ulangiGagal($template);

        return back()->with('status', $jumlah.' pesan gagal diantrekan ulang');
    }

    private function validasi(Request $request, $posterWajib, ?PromoTemplate $template = null)
    {
        // jadwal lama yang tidak diubah tidak perlu lolos aturan "harus di masa depan" lagi
        $jadwalBerubah = ! $template || $request->scheduled_at != $template->scheduled_at?->format('Y-m-d\TH:i');
        $aturanJadwal = ($template?->dispatched_at || ! $jadwalBerubah) ? 'nullable' : 'nullable|date|after:now|before_or_equal:+1 year';

        $request->validate([
            'segment' => ['required', Rule::in(array_keys(CustomerRfmScore::SEGMEN))],
            'event_name' => 'nullable|max:100',
            'scheduled_at' => $aturanJadwal,
            'title' => 'required|max:100',
            'body' => 'required|max:1000',
            'poster' => ($posterWajib ? 'required' : 'nullable').'|file|mimes:jpg,jpeg|max:2048',
        ], [
            'segment.required' => 'Segmen tujuan wajib dipilih',
            'segment.in' => 'Segmen tidak dikenal',
            'event_name.max' => 'Nama event maksimal 100 karakter',
            'scheduled_at.date' => 'Tanggal kirim tidak valid',
            'scheduled_at.after' => 'Jadwal kirim harus di masa depan',
            'scheduled_at.before_or_equal' => 'Jadwal maksimal 1 tahun ke depan',
            'title.required' => 'Judul promo wajib diisi',
            'title.max' => 'Judul promo maksimal 100 karakter',
            'body.required' => 'Teks promo wajib diisi',
            'body.max' => 'Teks promo maksimal 1000 karakter',
            'poster.required' => 'Poster promo wajib diunggah',
            'poster.mimes' => 'Poster harus berformat JPG',
            'poster.max' => 'Poster maksimal 2 MB',
        ]);
    }
}
