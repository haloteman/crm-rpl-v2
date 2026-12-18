<?php

namespace App\Http\Controllers;

use App\Models\CustomerRfmScore;
use App\Models\PromoSend;
use App\Models\PromoTemplate;
use App\Models\RfmSetting;
use App\Services\WaLinkBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class KirimPromoController extends Controller
{
    public function index(Request $request)
    {
        // hanya template yang ditujukan untuk segmen terpilih
        $templates = isset(CustomerRfmScore::SEGMEN[$request->segmen]) ? PromoTemplate::where('segment', $request->segmen)->latest()->get() : collect();
        // tanpa pilihan, pakai template terbaru supaya cukup sekali klik kartu segmen
        $template = $templates->firstWhere('id', $request->template) ?? $templates->first();
        $jumlahPerSegmen = CustomerRfmScore::selectRaw('segment, COUNT(*) as jumlah')->groupBy('segment')->pluck('jumlah', 'segment');
        $antrean = collect();

        if ($template && isset(CustomerRfmScore::SEGMEN[$request->segmen])) {
            // waktu terakhir promo ini dikirim ke tiap pelanggan
            $terakhirDikirim = PromoSend::where('template_id', $template->id)->where('status', 'terkirim')
                ->selectRaw('customer_id, MAX(sent_at) as terakhir')
                ->groupBy('customer_id')
                ->pluck('terakhir', 'customer_id');
            $batasBerulang = now()->subDays(RfmSetting::aktif()->promo_repeat_days);

            $antrean = CustomerRfmScore::with('customer.customerProfile')
                ->where('segment', $request->segmen)
                ->get()
                ->map(function ($baris) use ($terakhirDikirim, $batasBerulang) {
                    $terakhir = $terakhirDikirim->get($baris->customer_id);
                    $baris->sudah_dikirim = $terakhir !== null;
                    $baris->terakhir_dikirim = $terakhir ? Carbon::parse($terakhir) : null;
                    $baris->promo_berulang = $terakhir && $baris->terakhir_dikirim->gte($batasBerulang);
                    $baris->nomor_valid = WaLinkBuilder::nomorValid($baris->customer->customerProfile?->phone);

                    return $baris;
                })
                // yang belum dikirim tampil lebih dulu
                ->sortBy(fn ($baris) => [$baris->sudah_dikirim, $baris->customer->name])
                ->values();
        }

        return view('marketing.kirim', compact('templates', 'template', 'antrean', 'jumlahPerSegmen'));
    }

    // riwayat dicatat saat tombol Kirim ditekan, lalu WhatsApp dibuka dengan pesan yang sudah terisi
    public function kirim(Request $request)
    {
        $request->validate([
            'template_id' => 'required|exists:promo_templates,id',
            'customer_id' => 'required|exists:customer_rfm_scores,customer_id',
        ]);

        $template = PromoTemplate::findOrFail($request->template_id);
        $skor = CustomerRfmScore::with('customer.customerProfile')->findOrFail($request->customer_id);
        $nomor = $skor->customer->customerProfile?->phone;

        if (! WaLinkBuilder::nomorValid($nomor)) {
            return back()->withErrors(['kirim' => 'Nomor HP '.$skor->customer->name.' tidak valid, perbarui dulu di Data Pelanggan']);
        }

        // promo yang sama dalam batas hari tertentu hanya boleh dikirim ulang setelah Admin konfirmasi
        $hari = RfmSetting::aktif()->promo_repeat_days;
        $berulang = PromoSend::where('template_id', $template->id)->where('customer_id', $skor->customer_id)->where('status', 'terkirim')->where('sent_at', '>=', now()->subDays($hari))->exists();
        if ($berulang && ! $request->boolean('konfirmasi')) {
            return back()->withErrors(['kirim' => $skor->customer->name.' sudah menerima promo ini dalam '.$hari.' hari terakhir']);
        }

        if ($template->segment != $skor->segment) {
            return back()->withErrors(['kirim' => 'Template ini ditujukan untuk segmen '.($template->namaSegmen() ?? 'lain').', bukan '.$skor->namaSegmen()]);
        }

        PromoSend::create([
            'customer_id' => $skor->customer_id,
            'template_id' => $template->id,
            'segment' => $skor->segment,
            'sent_by' => auth()->id(),
            'sent_at' => now(),
        ]);

        return redirect()->away(WaLinkBuilder::buildPromo($nomor, $template->pesanUntuk($skor->customer->name)));
    }
}
