<?php

namespace Tests\Feature;

use App\Models\{Order, Project, Role, Service, StatusDefinition, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanTest extends TestCase
{
    use RefreshDatabase;

    public function test_laporan_tampil_sebelum_dan_sesudah_dibagi(): void
    {
        $this->seed();
        $this->withoutVite();
        $owner = User::role(Role::OWNER)->first();
        $kepala = User::role(Role::KEPALA_STAF_DESAINER)->first();
        $des = User::role(Role::DESAINER)->first();
        $cust = User::create(['user_type' => 'customer', 'name' => 'Cust', 'email' => 'c@x.id', 'password' => 'Password123']);
        $cust->assignRole(Role::CUSTOMER);
        $cust->customerProfile()->create(['phone' => '628111', 'status' => 'lead', 'lead_source' => 'website', 'registered_at' => now()]);
        $order = Order::create(['order_code' => 'ORD-0001', 'customer_id' => $cust->id, 'service_id' => Service::where('slug', 'banner')->value('id'),
            'title' => 'Banner TAHUN BARU', 'description' => 'x', 'contact_name' => 'Cust', 'contact_phone' => '628111', 'expected_deadline' => now()->addWeek(),
            'status_id' => StatusDefinition::pesanan('menunggu_konsultasi')->id, 'payment_status' => Order::BELUM_BAYAR, 'created_by' => $cust->id, 'created_via' => 'website']);
        $bayar = fn ($jalur, $n) => $this->actingAs($owner)->post("/pesanan-masuk/{$order->id}/{$jalur}", ['amount' => $n, 'paid_at' => today()->toDateString(), 'method' => 'qris']);
        $this->actingAs($owner)->post("/pesanan-masuk/{$order->id}/konsultasi", ['notes' => 'x', 'deadline' => $order->expected_deadline->toDateString()]);
        $this->actingAs($owner)->post("/pesanan-masuk/{$order->id}/harga", ['final_price' => 1000000]);
        $bayar('dp', 300000);
        $p = Project::first();
        $this->actingAs($kepala)->post("/penugasan-proyek/{$p->id}", ['anggota' => [$kepala->id, $des->id], 'pic' => $kepala->id]);
        $t = $p->stages()->get();
        $kirim = fn ($u, $nilai) => $this->actingAs($u)->post("/proyek-saya/{$p->id}/progres", ['tahap' => $nilai, 'note' => 'Sketsa awal selesai'])->assertSessionHasNoErrors();
        $kirim($des, [$t[0]->id => 100, $t[1]->id => 40]);
        $kirim($kepala, $t->mapWithKeys(fn ($x) => [$x->id => 100])->all());
        $bayar('pelunasan', 700000);
        $this->actingAs($kepala)->post("/proyek-saya/{$p->id}/selesai")->assertSessionHasNoErrors();

        $html = $this->actingAs($owner)->get("/rekap-bagi-hasil/proyek/{$p->id}")->assertOk()->assertSee('Laporan kontribusi desainer')->getContent();
        $porsi = \App\Services\PembagianHasil::kontributor($p->fresh())->mapWithKeys(fn ($k) => [$k['user']->id => $k['saran']])->all();
        $this->actingAs($owner)->post("/rekap-bagi-hasil/proyek/{$p->id}", ['porsi' => $porsi])->assertSessionHasNoErrors();
        $this->actingAs($owner)->get('/rekap-bagi-hasil')->assertOk()->assertDontSee('Lihat laporan');
        $this->actingAs($owner)->get("/riwayat-pendapatan/proyek/{$p->id}")->assertOk()->assertSee('Laporan kontribusi desainer');
    }
}
