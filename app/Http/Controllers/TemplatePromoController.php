<?php

namespace App\Http\Controllers;

use App\Models\PromoTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TemplatePromoController extends Controller
{
    public function index()
    {
        $templates = PromoTemplate::with('creator')->latest()->get();

        return view('marketing.template.index', compact('templates'));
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
        $this->validasi($request, false);

        $data = $request->only('title', 'body');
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

    private function validasi(Request $request, $posterWajib)
    {
        $request->validate([
            'title' => 'required|max:100',
            'body' => 'required|max:1000',
            'poster' => ($posterWajib ? 'required' : 'nullable').'|file|mimes:jpg,jpeg|max:2048',
        ], [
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
