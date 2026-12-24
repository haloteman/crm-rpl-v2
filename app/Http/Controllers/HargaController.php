<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderPricing;
use App\Services\PengingatTermin;
use App\Services\Termin;
use Illuminate\Http\Request;

class HargaController extends Controller
{
    public function simpan(Request $request, Order $order)
    {
        if ($order->status->code != 'menunggu_konsultasi') {
            abort(403);
        }

        if (! $order->deadline_agreed_at) {
            return back()->withErrors(['final_price' => 'Catat dulu tenggat yang disepakati di langkah 1'])->withInput();
        }

        $this->validasi($request);

        // jumlah dan besar termin mengikuti jarak ke tenggat
        $pertama = Termin::buat($order, $request->final_price)[0];

        $order->pricing()->create([
            'final_price' => $request->final_price,
            ...$this->kolomDp($pertama),
            'set_by' => auth()->id(),
            'set_at' => now(),
        ]);

        // catatan konsultasi dikunci setelah harga ditetapkan
        $order->consultation()->updateOrCreate([], ['locked_at' => now()]);

        $order->ubahStatus('menunggu_dp');

        PengingatTermin::kirimTagihan($order);

        return redirect()->route('pesanan-masuk.show', $order)->with('status', 'Harga akhir dan jadwal termin berhasil ditetapkan');
    }

    // harga masih bisa dikoreksi selama termin 1 belum diterima
    public function ubah(Request $request, Order $order)
    {
        if ($order->status->code != 'menunggu_dp' || $order->totalDibayar() > 0) {
            abort(403);
        }

        $this->validasi($request);
        $request->validate(['deadline' => 'nullable|date|after:today'], ['deadline.after' => 'Tenggat harus setelah hari ini']);

        // tenggat masih bisa disepakati ulang selama termin 1 belum dibayar
        if ($request->filled('deadline') && $request->deadline != $order->expected_deadline->toDateString()) {
            $order->sepakatiTenggat($request->deadline);
        }

        $pertama = Termin::buat($order, $request->final_price)[0];
        $baru = $this->kolomDp($pertama);

        $order->pricingHistories()->create([
            'old_final_price' => $order->pricing->final_price,
            'old_dp_type' => $order->pricing->dp_type,
            'old_dp_value' => $order->pricing->dp_value,
            'new_final_price' => $request->final_price,
            'new_dp_type' => $baru['dp_type'],
            'new_dp_value' => $baru['dp_value'],
            'changed_by' => auth()->id(),
            'changed_at' => now(),
        ]);

        $order->pricing->update([
            'final_price' => $request->final_price,
            ...$baru,
            'set_by' => auth()->id(),
            'set_at' => now(),
        ]);

        PengingatTermin::kirimTagihan($order->unsetRelation('pricing'));

        return redirect()->route('pesanan-masuk.show', $order)->with('status', 'Harga akhir dan jadwal termin berhasil diubah');
    }

    // kolom DP lama sekarang menyimpan termin 1
    private function kolomDp($termin): array
    {
        return ['dp_type' => OrderPricing::PERSEN, 'dp_value' => $termin->percent, 'dp_amount' => $termin->amount];
    }

    private function validasi(Request $request): void
    {
        $request->validate([
            'final_price' => 'required|numeric|min:100',
        ], [
            'final_price.required' => 'Harga akhir wajib diisi',
            'final_price.min' => 'Harga akhir minimal Rp100',
        ]);
    }
}
