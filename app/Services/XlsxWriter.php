<?php

namespace App\Services;

use RuntimeException;

// penulis file .xlsx sederhana (satu sheet) tanpa library tambahan, hanya butuh ekstensi zip bawaan PHP
// teks ditulis sebagai teks murni, jadi isi sel yang diawali = + - @ tidak pernah dibaca Excel sebagai rumus
class XlsxWriter
{
    private array $sel = [];          // [baris][kolom] => ['t' => tipe, 'v' => nilai, 's' => gaya, 'f' => rumus]
    private array $gabung = [];       // rentang sel yang digabung
    private array $lebarKolom = [];   // [kolom] => lebar
    private array $tinggiBaris = [];  // [baris] => tinggi
    private array $gaya = [];         // daftar gaya sel, indeks 0 adalah gaya bawaan
    private array $font = [];
    private array $isian = [];
    private array $garis = [];
    private array $formatAngka = [];
    private ?string $saringan = null;
    private ?int $barisJudulCetak = null;
    private bool $landscape = true;
    private string $namaSheet;

    public function __construct(string $namaSheet = 'Sheet1')
    {
        $this->namaSheet = mb_substr(preg_replace('/[\\\\\/\?\*\[\]:]/', ' ', $namaSheet), 0, 31);

        // indeks 0 wajib ada: gaya bawaan
        $this->font = ['<font><sz val="10"/><name val="Calibri"/><family val="2"/></font>'];
        $this->isian = ['<fill><patternFill patternType="none"/></fill>', '<fill><patternFill patternType="gray125"/></fill>'];
        $this->garis = ['<border><left/><right/><top/><bottom/><diagonal/></border>'];
        $this->gaya = ['<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'];
    }

    // buat gaya sel dan kembalikan indeksnya; opsi: tebal, miring, ukuran, warna, isi, rata, tegak, bungkus, garis, format
    public function gaya(array $o = []): int
    {
        $fontXml = '<font>'.(! empty($o['tebal']) ? '<b/>' : '').(! empty($o['miring']) ? '<i/>' : '')
            .'<sz val="'.($o['ukuran'] ?? 10).'"/>'
            .'<color rgb="FF'.($o['warna'] ?? '000000').'"/><name val="Calibri"/><family val="2"/></font>';
        $fontId = $this->daftar($this->font, $fontXml);

        $isianId = 0;
        if (! empty($o['isi'])) {
            $isianId = $this->daftar($this->isian, '<fill><patternFill patternType="solid"><fgColor rgb="FF'.$o['isi'].'"/><bgColor indexed="64"/></patternFill></fill>');
        }

        // garis: 'semua' | 'atas' | 'bawah' | 'atas-tebal', warna abu-abu tipis
        $garisId = 0;
        if (! empty($o['garis'])) {
            $warna = '<color rgb="FF'.($o['warnaGaris'] ?? 'B8BEC9').'"/>';
            $tipis = fn ($sisi) => "<$sisi style=\"thin\">$warna</$sisi>";
            $kosong = fn ($sisi) => "<$sisi/>";
            $semua = $o['garis'] === 'semua';
            $garisXml = '<border>'
                .($semua ? $tipis('left') : $kosong('left'))
                .($semua ? $tipis('right') : $kosong('right'))
                .($semua || $o['garis'] === 'atas' ? $tipis('top') : ($o['garis'] === 'atas-tebal' ? '<top style="medium"><color rgb="FF111827"/></top>' : $kosong('top')))
                .($semua || $o['garis'] === 'bawah' ? $tipis('bottom') : $kosong('bottom'))
                .'<diagonal/></border>';
            $garisId = $this->daftar($this->garis, $garisXml);
        }

        $formatId = 0;
        if (! empty($o['format'])) {
            $formatId = $this->formatAngka[$o['format']] ??= 164 + count($this->formatAngka);
        }

        $xf = '<xf numFmtId="'.$formatId.'" fontId="'.$fontId.'" fillId="'.$isianId.'" borderId="'.$garisId.'" xfId="0"'
            .($formatId ? ' applyNumberFormat="1"' : '').($fontId ? ' applyFont="1"' : '').($isianId ? ' applyFill="1"' : '').($garisId ? ' applyBorder="1"' : '')
            .' applyAlignment="1"><alignment horizontal="'.($o['rata'] ?? 'general').'" vertical="'.($o['tegak'] ?? 'center').'"'
            .(! empty($o['bungkus']) ? ' wrapText="1"' : '').(isset($o['indent']) ? ' indent="'.$o['indent'].'"' : '').'/></xf>';

        return $this->daftar($this->gaya, $xf);
    }

    // isi sel; $nilai string/angka/null. Untuk tanggal pakai tanggal() agar jadi tanggal asli Excel, bukan teks
    public function isi(int $baris, int $kolom, $nilai, int $gaya = 0): void
    {
        if ($nilai === null || $nilai === '') {
            $this->sel[$baris][$kolom] = ['t' => 'kosong', 'v' => null, 's' => $gaya];
        } elseif (is_int($nilai) || is_float($nilai)) {
            $this->sel[$baris][$kolom] = ['t' => 'n', 'v' => $nilai, 's' => $gaya];
        } else {
            $this->sel[$baris][$kolom] = ['t' => 's', 'v' => (string) $nilai, 's' => $gaya];
        }
    }

    public function tanggal(int $baris, int $kolom, $tanggal, int $gaya = 0): void
    {
        $t = $tanggal instanceof \DateTimeInterface ? $tanggal : new \DateTime($tanggal);
        $serial = (int) (gmmktime(0, 0, 0, (int) $t->format('n'), (int) $t->format('j'), (int) $t->format('Y')) / 86400) + 25569;
        $this->sel[$baris][$kolom] = ['t' => 'n', 'v' => $serial, 's' => $gaya];
    }

    public function rumus(int $baris, int $kolom, string $rumus, $hasil, int $gaya = 0): void
    {
        $this->sel[$baris][$kolom] = ['t' => 'f', 'v' => $hasil, 'f' => $rumus, 's' => $gaya];
    }

    // gabungkan sel; gaya diterapkan ke semua sel di dalamnya supaya garis dan warna rata
    public function gabung(int $baris, int $kolomAwal, int $kolomAkhir, int $gaya = 0): void
    {
        $this->gabung[] = self::alamat($baris, $kolomAwal).':'.self::alamat($baris, $kolomAkhir);
        for ($k = $kolomAwal + 1; $k <= $kolomAkhir; $k++) {
            $this->sel[$baris][$k] ??= ['t' => 'kosong', 'v' => null, 's' => $gaya];
        }
    }

    public function lebarKolom(int $kolom, float $lebar): void
    {
        $this->lebarKolom[$kolom] = $lebar;
    }

    public function tinggiBaris(int $baris, float $tinggi): void
    {
        $this->tinggiBaris[$baris] = $tinggi;
    }

    public function saringan(int $baris, int $kolomAwal, int $kolomAkhir, int $barisAkhir): void
    {
        $this->saringan = self::alamat($baris, $kolomAwal).':'.self::alamat($barisAkhir, $kolomAkhir);
    }

    // baris yang diulang di tiap halaman saat dicetak
    public function judulCetak(int $baris): void
    {
        $this->barisJudulCetak = $baris;
    }

        public function simpan(string $path): void
    {
        $berkas = [];

        $berkas['[Content_Types].xml'] = ('<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'</Types>');

        $berkas['_rels/.rels'] = ('<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>');

        $nama = self::esc($this->namaSheet);
        $namaCetak = "'".str_replace("'", "''", $this->namaSheet)."'";
        $nama_ = self::esc($namaCetak);
        $definisi = '';
        if ($this->barisJudulCetak) {
            $definisi .= '<definedName name="_xlnm.Print_Titles" localSheetId="0">'.$nama_.'!$'.$this->barisJudulCetak.':$'.$this->barisJudulCetak.'</definedName>';
        }
        if ($this->saringan) {
            [$a, $b] = explode(':', $this->saringan);
            $definisi .= '<definedName name="_xlnm._FilterDatabase" localSheetId="0" hidden="1">'.$nama_.'!'.self::mutlak($a).':'.self::mutlak($b).'</definedName>';
        }

        $berkas['xl/workbook.xml'] = ('<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<bookViews><workbookView/></bookViews>'
            .'<sheets><sheet name="'.$nama.'" sheetId="1" r:id="rId1"/></sheets>'
            .($definisi ? '<definedNames>'.$definisi.'</definedNames>' : '')
            .'<calcPr calcId="191029" fullCalcOnLoad="1"/>'
            .'</workbook>');

        $berkas['xl/_rels/workbook.xml.rels'] = ('<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>');

        $berkas['xl/styles.xml'] = ($this->xmlGaya());
        $berkas['xl/worksheets/sheet1.xml'] = ($this->xmlSheet());
        if (file_put_contents($path, self::zip($berkas)) === false) {
            throw new RuntimeException('Gagal membuat file Excel.');
        }
    }

    // arsip zip tanpa kompresi (metode "store"), cukup dibuat dengan fungsi inti PHP
    private static function zip(array $berkas): string
    {
        $isi = '';
        $daftar = '';

        // tanggal file dalam format DOS
        $w = getdate();
        $jam = ($w['hours'] << 11) | ($w['minutes'] << 5) | ($w['seconds'] >> 1);
        $tgl = (($w['year'] - 1980) << 9) | ($w['mon'] << 5) | $w['mday'];

        foreach ($berkas as $nama => $data) {
            $posisi = strlen($isi);
            $info = pack('vvvvvVVVvv', 20, 0, 0, $jam, $tgl, crc32($data), strlen($data), strlen($data), strlen($nama), 0);

            $isi .= "PK\x03\x04".$info.$nama.$data;
            $daftar .= "PK\x01\x02".pack('v', 20).$info.pack('vvvVV', 0, 0, 0, 0, $posisi).$nama;
        }

        return $isi.$daftar."PK\x05\x06".pack('vvvvVVv', 0, 0, count($berkas), count($berkas), strlen($daftar), strlen($isi), 0);
    }

    private function xmlGaya(): string
    {
        $format = '';
        foreach ($this->formatAngka as $kode => $id) {
            $format .= '<numFmt numFmtId="'.$id.'" formatCode="'.self::esc($kode).'"/>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .($format ? '<numFmts count="'.count($this->formatAngka).'">'.$format.'</numFmts>' : '')
            .'<fonts count="'.count($this->font).'">'.implode('', $this->font).'</fonts>'
            .'<fills count="'.count($this->isian).'">'.implode('', $this->isian).'</fills>'
            .'<borders count="'.count($this->garis).'">'.implode('', $this->garis).'</borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="'.count($this->gaya).'">'.implode('', $this->gaya).'</cellXfs>'
            .'<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            .'</styleSheet>';
    }

    private function xmlSheet(): string
    {
        ksort($this->sel);
        $barisTerakhir = $this->sel ? max(array_keys($this->sel)) : 1;
        $kolomTerakhir = 1;
        foreach ($this->sel as $baris) {
            $kolomTerakhir = max($kolomTerakhir, max(array_keys($baris)));
        }

        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<sheetPr><pageSetUpPr fitToPage="1"/></sheetPr>'
            .'<dimension ref="A1:'.self::alamat($barisTerakhir, $kolomTerakhir).'"/>'
            .'<sheetViews><sheetView showGridLines="0" workbookViewId="0"/></sheetViews>'
            .'<sheetFormatPr defaultRowHeight="15"/>';

        if ($this->lebarKolom) {
            ksort($this->lebarKolom);
            $xml .= '<cols>';
            foreach ($this->lebarKolom as $k => $lebar) {
                $xml .= '<col min="'.$k.'" max="'.$k.'" width="'.$lebar.'" customWidth="1"/>';
            }
            $xml .= '</cols>';
        }

        $xml .= '<sheetData>';
        foreach ($this->sel as $no => $baris) {
            ksort($baris);
            $xml .= '<row r="'.$no.'"'.(isset($this->tinggiBaris[$no]) ? ' ht="'.$this->tinggiBaris[$no].'" customHeight="1"' : '').'>';
            foreach ($baris as $k => $c) {
                $ref = self::alamat($no, $k);
                $s = $c['s'] ? ' s="'.$c['s'].'"' : '';
                $xml .= match ($c['t']) {
                    'kosong' => '<c r="'.$ref.'"'.$s.'/>',
                    'n' => '<c r="'.$ref.'"'.$s.'><v>'.$c['v'].'</v></c>',
                    'f' => '<c r="'.$ref.'"'.$s.'><f>'.self::esc($c['f']).'</f><v>'.$c['v'].'</v></c>',
                    default => '<c r="'.$ref.'"'.$s.' t="inlineStr"><is><t xml:space="preserve">'.self::esc($c['v']).'</t></is></c>',
                };
            }
            $xml .= '</row>';
        }
        $xml .= '</sheetData>';

        if ($this->saringan) {
            $xml .= '<autoFilter ref="'.$this->saringan.'"/>';
        }
        if ($this->gabung) {
            $xml .= '<mergeCells count="'.count($this->gabung).'">';
            foreach ($this->gabung as $g) {
                $xml .= '<mergeCell ref="'.$g.'"/>';
            }
            $xml .= '</mergeCells>';
        }

        return $xml
            .'<printOptions horizontalCentered="1"/>'
            .'<pageMargins left="0.5" right="0.5" top="0.6" bottom="0.7" header="0.3" footer="0.3"/>'
            .'<pageSetup paperSize="9" orientation="'.($this->landscape ? 'landscape' : 'portrait').'" fitToWidth="1" fitToHeight="0"/>'
            .'<headerFooter><oddFooter>&amp;L&amp;8&amp;F&amp;R&amp;8Halaman &amp;P dari &amp;N</oddFooter></headerFooter>'
            .'</worksheet>';
    }

    private function daftar(array &$daftar, string $xml): int
    {
        $i = array_search($xml, $daftar, true);
        if ($i === false) {
            $daftar[] = $xml;
            $i = count($daftar) - 1;
        }

        return $i;
    }

    // 1 => A, 27 => AA
    public static function kolom(int $no): string
    {
        $huruf = '';
        while ($no > 0) {
            $sisa = ($no - 1) % 26;
            $huruf = chr(65 + $sisa).$huruf;
            $no = intdiv($no - 1, 26);
        }

        return $huruf;
    }

    public static function alamat(int $baris, int $kolom): string
    {
        return self::kolom($kolom).$baris;
    }

    private static function mutlak(string $alamat): string
    {
        preg_match('/^([A-Z]+)(\d+)$/', $alamat, $m);

        return '$'.$m[1].'$'.$m[2];
    }

    private static function esc(string $teks): string
    {
        // buang karakter kontrol yang tidak boleh ada di XML
        $teks = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $teks);

        return htmlspecialchars($teks, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
