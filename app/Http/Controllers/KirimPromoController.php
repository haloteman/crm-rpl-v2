<?php

namespace App\Http\Controllers;

use App\Models\CustomerRfmScore;
use App\Models\PromoSend;
use App\Models\PromoTemplate;
use App\Services\WaLinkBuilder;
use Illuminate\Http\Request;

class KirimPromoController extends Controller
{
    public function index(Request $request)
    {
        $templates = PromoTemplate::latest()->get();
        $template = $templates->firstWhere('id', $request->template);
        $antrean = collect();

        if ($template && isset(CustomerRfmScore::SEGMEN[$request->segmen])) {
            $sudahDikirim = PromoSend::where('template_id', $template->id)->pluck('customer_id');

            $antrean = CustomerRfmScore::with('customer.customerProfile')
                ->where('segment', $request->segmen)
                ->get()
                ->map(function ($baris) use ($sudahDikirim) {
                    $baris->sudah_dikirim = $sudahDikirim->contains($baris->customer_id);
                    $baris->nomor_valid = WaLinkBuilder::nomorValid($baris->customer->customerProfile?->phone);

                    return $baris;
                })
                // yang belum dikirim tampil lebih dulu
                ->sortBy(fn ($baris) => [$baris->sudah_dikirim, $baris->customer->name])
                ->values();
        }

        return view('marketing.kirim', compact('templates', 'template', 'antrean'));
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
