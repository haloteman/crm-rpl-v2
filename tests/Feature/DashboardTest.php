<?php

namespace Tests\Feature;

use App\Models\{Order, Project, PromoTemplate, Role, Service, StatusDefinition, User};
use App\Services\{PembagianHasil, TimProyek};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private function pesanan($pelanggan, $kode, $statusPesanan, $tenggat)
    {
        return Order::create(['order_code' => $kode, 'customer_id' => $pelanggan->id, 'service_id' => Service::where('slug', 'poster')->value('id'),
            'title' => 'Poster '.$kode, 'description' => 'x', 'contact_name' => 'Cust', 'contact_phone' => '628111', 'expected_deadline' => $tenggat,
            'status_id' => StatusDefinition::where('scope', 'order')->where('code', $statusPesanan)->value('id'), 'payment_status' => Order::LUNAS,
            'created_at' => now(), 'created_by' => $pelanggan->id, 'created_via' => 'website']);
    }

    public function test_semua_dashboard_tampil(): void
    {
        $this->seed();
        $this->withoutVite();
        $u = fn ($r) => User::role($r)->firstOrFail();
        [$owner, $super, $admin, $kepala, $des] = [$u(Role::OWNER), $u(Role::SUPER_ADMIN), $u(Role::ADMIN), $u(Role::KEPALA_STAF_DESAINER), $u(Role::DESAINER)];

        // kosong pun harus tampil
        foreach ([$owner, $super, $admin, $kepala, $des] as $user) {
            $this->actingAs($user)->get('/beranda')->assertOk();
        }

        $cust = User::create(['user_type' => 'customer', 'name' => 'Budi Pelanggan', 'email' => 'b@x.id', 'password' => 'Password123']);
        $cust->assignRole(Role::CUSTOMER);
        $cust->customerProfile()->create(['phone' => '628111', 'status' => 'lead', 'lead_source' => 'website', 'registered_at' => now()]);

        $this->pesanan($cust, 'ORD-0100', 'menunggu_konsultasi', now()->addDays(10));

        // proyek berjalan, tenggat besok, dikerjakan Desainer dan Kepala Staf
        $o = $this->pesanan($cust, 'ORD-0101', 'dikerjakan', now()->addDay());
        $o->payments()->create(['customer_id' => $cust->id, 'payment_type' => 'dp', 'amount' => 400000, 'paid_at' => now(), 'method' => 'qris', 'recorded_by' => $owner->id, 'status' => 'valid']);
        $p = $o->project()->create(['status_id' => StatusDefinition::proyek('dikerjakan')->id, 'deadline' => now()->addDay(), 'started_at' => now()]);
        $this->actingAs($kepala);
        TimProyek::atur($p, [$des->id, $kepala->id], $des->id);

        // proyek menunggu penugasan
        $o2 = $this->pesanan($cust, 'ORD-0102', 'dp_diterima', now()->addDays(5));
        $o2->project()->create(['status_id' => StatusDefinition::proyek('menunggu_penugasan')->id, 'deadline' => now()->addDays(5)]);

        // proyek selesai bulan ini, lunas dan sudah dibagi
        $o3 = $this->pesanan($cust, 'ORD-0103', 'selesai', now());
        $o3->payments()->create(['customer_id' => $cust->id, 'payment_type' => 'dp', 'amount' => 300000, 'paid_at' => now(), 'method' => 'qris', 'recorded_by' => $owner->id, 'status' => 'valid']);
        $p3 = $o3->project()->create(['status_id' => StatusDefinition::proyek('selesai')->id, 'deadline' => now(), 'completed_at' => now()]);
        $this->actingAs($kepala);
        TimProyek::atur($p3, [$des->id], $des->id);
        PembagianHasil::hitung($p3, [$des->id => 100]);

        PromoTemplate::create(['title' => 'Promo Natal', 'body' => 'Halo {nama}', 'poster_path' => 'x.jpg', 'created_by' => $admin->id, 'segment' => 'champions', 'event_name' => 'Natal', 'scheduled_at' => now()->addDays(5)]);

        $this->actingAs($owner)->get('/beranda')->assertOk()->assertSee('Pendapatan bersih')->assertSee('Top customer')->assertSee('Budi Pelanggan')->assertSee('Kapasitas minggu ini')->assertSee('Informasi terbaru')->assertSee('ORD-0101')->assertSee('ORD-0100')->assertDontSee('kotor');
        $this->actingAs($super)->get('/beranda')->assertOk()->assertSee('Jumlah akun per role')->assertSee('Akun baru bulan ini');
        $this->actingAs($admin)->get('/beranda')->assertOk()->assertSee('Jumlah pelanggan')->assertSee('Segmentasi RFM')->assertSee('Jadwal kirim otomatis')->assertSee('Natal')->assertSee('H-5');
        $this->actingAs($kepala)->get('/beranda')->assertOk()->assertSee('Pesanan masuk baru')->assertSee('Penugasan proyek masuk')->assertSee('ORD-0102')->assertSee('Tenggat mendekati')->assertSee('Selesai bulan ini');
        $this->actingAs($des)->get('/beranda')->assertOk()->assertSee('Tenggat mendekati')->assertSee('ORD-0101')->assertDontSee('Pesanan masuk baru')->assertDontSee('Penugasan proyek masuk');
    }
}
