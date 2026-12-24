<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentTransaction;
use App\Models\ProjectRating;
use App\Models\Role;
use App\Models\Service;
use App\Services\DataDashboard;

class BerandaController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (! $user->hasRole(Role::CUSTOMER)) {
            // satu dashboard per role, Owner dan Super Admin didahulukan kalau seseorang punya lebih dari satu role
            [$jenis, $data] = match (true) {
                $user->hasRole(Role::OWNER) => ['owner', DataDashboard::owner()],
                $user->hasRole(Role::SUPER_ADMIN) => ['super-admin', DataDashboard::superAdmin()],
                $user->hasRole(Role::ADMIN) => ['admin', DataDashboard::admin()],
                $user->hasRole(Role::KEPALA_STAF_DESAINER) => ['kepala-staf', DataDashboard::kepalaStaf()],
                default => ['desainer', DataDashboard::desainer()],
            };

            return view('beranda', ['jenis' => $jenis, 'd' => $data]);
        }

        $pesanan = Order::with('service', 'status', 'pricing', 'project.rating', 'project.status')->where('customer_id', $user->id)->latest()->get();

        // layanan yang paling sering dipesan customer ini
        $layananTersering = $pesanan->groupBy('service_id')->sortByDesc(fn ($grup) => $grup->count())->first()?->first()->service;

        return view('beranda', [
            'totalNilai' => PaymentTransaction::where('customer_id', $user->id)->where('status', PaymentTransaction::VALID)->sum('amount'),
            'jumlahPesanan' => $pesanan->count(),
            'pesananAktif' => $pesanan->filter(fn ($order) => ! $order->status->is_final)->count(),
            'pesananSelesai' => $pesanan->where('status.code', 'selesai')->count(),
            'layananTersering' => $layananTersering,
            'transaksiTerakhir' => $pesanan->whereNotNull('pricing')->take(5),
            'berjalan' => $pesanan->filter(fn ($order) => ! $order->status->is_final)->values(),
            'menungguDp' => $pesanan->where('status.code', 'menunggu_dp')->values(),
            // rating hanya bisa sekali dan hanya setelah proyek selesai
            'belumDiulas' => $pesanan->filter(fn ($order) => $order->project?->status->code === 'selesai' && ! $order->project->rating)->values(),
            'kabar' => $user->unreadNotifications()->take(4)->get(),
            'layanan' => Service::where('is_active', true)->orderBy('sort_order')->get(),
            'ratingLayanan' => ProjectRating::perLayanan(),
        ]);
    }
}