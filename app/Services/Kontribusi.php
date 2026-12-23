<?php

namespace App\Services;

// hitungan murni (tanpa database) untuk laporan kontribusi desainer
class Kontribusi
{
    // [id => poin] menjadi [id => persen bulat] berjumlah 100.
    // Sisa pembulatan diberikan ke pecahan terbesar, jadi yang 0 poin tetap 0%.
    public static function saranPorsi(array $poin): array
    {
        if (! $poin) {
            return [];
        }

        // belum ada poin sama sekali: dibagi rata
        if (array_sum($poin) <= 0) {
            $poin = array_fill_keys(array_keys($poin), 1);
        }

        $total = array_sum($poin);
        $saran = [];
        $pecahan = [];

        foreach ($poin as $id => $nilai) {
            $persen = $nilai / $total * 100;
            $saran[$id] = (int) floor($persen + 1e-9);
            $pecahan[$id] = $persen - $saran[$id];
        }

        arsort($pecahan);

        foreach (array_slice(array_keys($pecahan), 0, 100 - array_sum($saran)) as $id) {
            $saran[$id]++;
        }

        return $saran;
    }

    // daftar rincian perubahan menjadi [nama tahap => total kenaikan %]
    public static function perTahap(iterable $daftarPerubahan): array
    {
        $hasil = [];

        foreach ($daftarPerubahan as $perubahan) {
            foreach ($perubahan ?? [] as $p) {
                $hasil[$p['stage']] = ($hasil[$p['stage']] ?? 0) + $p['to'] - $p['from'];
            }
        }

        return $hasil;
    }
}
