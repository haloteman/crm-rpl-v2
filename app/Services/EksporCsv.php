<?php

namespace App\Services;

class EksporCsv
{
    // file csv yang bisa langsung dibuka di Excel; pemisah titik koma karena Excel berbahasa Indonesia memakai titik koma
    public static function unduh($namaFile, $judulKolom, $baris)
    {
        return response()->streamDownload(function () use ($judulKolom, $baris) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // penanda UTF-8 supaya huruf tidak rusak di Excel
            fputcsv($file, $judulKolom, ';');
            foreach ($baris as $isi) {
                fputcsv($file, $isi, ';');
            }
            fclose($file);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
