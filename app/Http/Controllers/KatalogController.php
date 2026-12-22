<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KatalogController extends Controller
{
    public function index()
    {
        return view('katalog.index', [
            'layanans' => Service::orderBy('sort_order')->get(),
        ]);
    }

    public function edit(Service $layanan)
    {
        return view('katalog.form', ['layanan' => $layanan]);
    }

    public function update(Request $request, Service $layanan)
    {
        $this->validasi($request, $layanan);

        $layanan->update($this->ambilData($request));

        return redirect()->route('katalog.index')->with('status', 'Layanan berhasil diperbarui');
    }

    private function validasi(Request $request, $layanan = null)
    {
        // ... tidak berubah
    }

    private function ambilData(Request $request)
    {
        // alur pengerjaan ditulis satu langkah per baris
        $langkah = collect(explode("\n", $request->workflow_steps ?? ''))
            ->map(fn ($baris) => trim($baris))
            ->filter()
            ->values()
            ->all();

        return [
            'name' => $request->name,
            // baris 'slug' => Str::slug(...) DIHAPUS
            'short_description' => $request->short_description,
            'description' => $request->description,
            'workflow_steps' => $langkah,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
