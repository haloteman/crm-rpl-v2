<?php

namespace App\Http\Controllers;

use App\Models\PromoTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
        $request->validate([
            'title' => 'required|max:100',
            'body' => 'required|max:1000',
            'poster' => 'required|file|mimes:jpg,jpeg|max:2048',
        ], [
            'title.required' => 'Judul promo wajib diisi',
            'title.max' => 'Judul promo maksimal 100 karakter',
            'body.required' => 'Teks promo wajib diisi',
            'body.max' => 'Teks promo maksimal 1000 karakter',
            'poster.required' => 'Poster promo wajib diunggah',
            'poster.mimes' => 'Poster harus berformat JPG',
            'poster.max' => 'Poster maksimal 2 MB',
        ]);

        PromoTemplate::create([
            'title' => $request->title,
            'body' => $request->body,
            'poster_path' => $request->file('poster')->store('poster-promo'),
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('template-promo.index')->with('status', 'Template promo berhasil disimpan');
    }

    // dibuka tanpa login supaya poster bisa tampil sebagai pratinjau di WhatsApp pelanggan
    public function poster(PromoTemplate $template)
    {
        return Storage::response($template->poster_path);
    }
}
