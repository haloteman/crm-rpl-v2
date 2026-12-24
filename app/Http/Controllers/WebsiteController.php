<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectRating;
use App\Models\Service;
use App\Models\SystemSetting;
use App\Services\KapasitasMingguan;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function beranda()
    {
        return view('website.beranda', [
            'layanans' => Service::where('is_active', true)->orderBy('sort_order')->take(4)->get(),
            'kapasitas' => KapasitasMingguan::ringkasan(now()),
            'ratingRataRata' => round(ProjectRating::avg('rating') ?? 0, 1),
            'jumlahUlasan' => ProjectRating::count(),
            'ratingLayanan' => ProjectRating::perLayanan(),
        ]);
    }

    public function layanan()
    {
        return view('website.layanan', [
            'layanans' => Service::where('is_active', true)->orderBy('sort_order')->get(),
            'ratingLayanan' => ProjectRating::perLayanan(),
        ]);
    }

    public function detailLayanan($slug)
    {
        $layanan = Service::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return view('website.detail-layanan', [
            'layanan' => $layanan,
            'layananLain' => Service::where('is_active', true)->where('id', '!=', $layanan->id)->orderBy('sort_order')->take(3)->get(),
            'ratingLayanan' => ProjectRating::perLayanan(),
        ]);
    }

    public function tentangKami()
    {
        return view('website.tentang-kami');
    }

    public function kontak()
    {
        return view('website.kontak', ['waAdmin' => SystemSetting::get('wa_admin')]);
    }

    // semua ulasan pelanggan, bisa disaring per bintang dan per layanan
    public function ulasan(Request $request)
    {
        $layanan = Service::where('slug', (string) $request->query('layanan'))->first();
        $bintang = (int) $request->query('bintang');
        $bintang = $bintang >= 1 && $bintang <= 5 ? $bintang : null;

        $dasar = ProjectRating::query()
            ->when($layanan, fn ($q) => $q->whereIn('project_id', Project::whereRelation('order', 'service_id', $layanan->id)->select('id')));

        $distribusi = (clone $dasar)->selectRaw('rating, COUNT(*) as jumlah')->groupBy('rating')->pluck('jumlah', 'rating');

        $ulasan = (clone $dasar)->with('customer.customerProfile', 'project.order.service')
            ->when($bintang, fn ($q) => $q->where('rating', $bintang))
            ->latest('created_at')->latest('id')->paginate(9)->withQueryString();

        return view('website.ulasan', [
            'ulasan' => $ulasan,
            'distribusi' => $distribusi,
            'jumlahUlasan' => $distribusi->sum(),
            'ratingRataRata' => round((clone $dasar)->avg('rating') ?? 0, 1),
            'layanan' => $layanan,
            'bintang' => $bintang,
        ]);
    }
}