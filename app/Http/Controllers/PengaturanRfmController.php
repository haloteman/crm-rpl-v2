<?php

namespace App\Http\Controllers;

use App\Models\RfmSetting;
use App\Services\SegmentasiRfm;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PengaturanRfmController extends Controller
{
    public function edit()
    {
        return view('marketing.pengaturan', ['pengaturan' => RfmSetting::aktif()]);
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'evaluation_months' => 'required|integer|min:1|max:60',
            'promo_repeat_days' => 'required|integer|min:1|max:365',
            'recency_limits' => 'required|array|size:4',
            'recency_limits.*' => 'required|integer|min:1',
            'frequency_limits' => 'required|array|size:4',
            'frequency_limits.*' => 'required|integer|min:1',
            'monetary_limits' => 'required|array|size:4',
            'monetary_limits.*' => 'required|integer|min:0',
        ], [
            'evaluation_months.required' => 'Periode evaluasi wajib diisi',
            'evaluation_months.min' => 'Periode evaluasi minimal 1 bulan',
            'evaluation_months.max' => 'Periode evaluasi maksimal 60 bulan',
            'promo_repeat_days.required' => 'Batas hari promo berulang wajib diisi',
            'promo_repeat_days.min' => 'Batas hari promo berulang minimal 1 hari',
            'promo_repeat_days.max' => 'Batas hari promo berulang maksimal 365 hari',
            // berlaku untuk recency_limits, frequency_limits, dan monetary_limits
            '*_limits.required' => 'Semua ambang batas wajib diisi',
            '*_limits.*.required' => 'Semua ambang batas wajib diisi',
            '*_limits.*.integer' => 'Ambang batas harus berupa angka bulat',
            '*_limits.*.min' => 'Ambang batas tidak boleh kurang dari :min',
        ]);

        $recency = array_map('intval', $request->recency_limits);
        $frequency = array_map('intval', $request->frequency_limits);
        $monetary = array_map('intval', $request->monetary_limits);

        // urutan isian dari skor 5 ke skor 2: recency harus makin besar, frequency dan monetary makin kecil
        $galat = [];
        if (! $this->berurutan($recency, true)) {
            $galat['recency_limits'] = 'Batas hari Recency harus makin besar dari skor 5 ke skor 2 dan tidak boleh sama';
        }
        if (! $this->berurutan($frequency, false)) {
            $galat['frequency_limits'] = 'Batas jumlah pesanan Frequency harus makin kecil dari skor 5 ke skor 2 dan tidak boleh sama';
        }
        if (! $this->berurutan($monetary, false)) {
            $galat['monetary_limits'] = 'Batas nilai belanja Monetary harus makin kecil dari skor 5 ke skor 2 dan tidak boleh sama';
        }
        if ($galat) {
            throw ValidationException::withMessages($galat);
        }

        RfmSetting::aktif()->update([
            'evaluation_months' => $request->evaluation_months,
            'recency_limits' => $recency,
            'frequency_limits' => $frequency,
            'monetary_limits' => $monetary,
            'promo_repeat_days' => $request->promo_repeat_days,
            'updated_by' => auth()->id(),
        ]);

        SegmentasiRfm::hitungSemua();

        return redirect()->route('pengaturan-rfm.edit')->with('status', 'Pengaturan RFM disimpan dan segmen seluruh pelanggan sudah dihitung ulang');
    }

    private function berurutan($angka, $naik)
    {
        for ($i = 1; $i < count($angka); $i++) {
            if ($naik ? $angka[$i] <= $angka[$i - 1] : $angka[$i] >= $angka[$i - 1]) {
                return false;
            }
        }

        return true;
    }
}
