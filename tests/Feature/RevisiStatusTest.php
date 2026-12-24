<?php

namespace Tests\Feature;

use App\Models\{Order, Project, Role, Service, StatusDefinition, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RevisiStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_revisi_masuk_riwayat_dan_kesepakatan_tampil(): void
    {
        $this->seed();
        $this->withoutVite();
        $u = fn ($r) => User::role($r)->first();
        [$owner, $kepala, $des] = [$u(Role::OWNER), $u(Role::KEPALA_STAF_DESAINER), $u(Role::DESAINER)];
        $cust = User::create(['user_type' => 'customer', 'name' => 'Cust', 'email' => 'c@x.id', 'password' => 'Password123']);
        $cust->assignRole(Role::CUSTOMER);
        $cust->customerProfile()->create(['phone' => '628111', 'status' => 'lead', 'lead_source' => 'website', 'registered_at' => now()]);
        $order = Order::create(['order_code' => 'ORD-0001', 'customer_id' => $cust->id, 'service_id' => Service::where('slug', 'poster')->value('id'),
            'title' => 'Poster', 'description' => 'x', 'contact_name' => 'Cust', 'contact_phone' => '628111', 'expected_deadline' => today()->addDays(7),
            'status_id' => StatusDefinition::pesanan('menunggu_konsultasi')->id, 'payment_status' => Order::BELUM_BAYAR, 'created_by' => $cust->id, 'created_via' => 'website']);

        $this->actingAs($owner)->post("/pesanan-masuk/{$order->id}/konsultasi", ['notes' => 'Ukuran A3 dua sisi', 'revision_terms' => 'Maksimal 2 kali', 'deadline' => today()->addDays(7)->toDateString()]);
        $this->actingAs($owner)->post("/pesanan-masuk/{$order->id}/harga", ['final_price' => 100000]);
        $this->actingAs($owner)->post("/pesanan-masuk/{$order->id}/dp", ['amount' => 30000, 'paid_at' => today()->toDateString(), 'method' => 'qris']);
        $p = Project::first();
        $this->actingAs($kepala)->post("/penugasan-proyek/{$p->id}", ['anggota' => [$des->id], 'pic' => $des->id]);

        $tahap = $p->stages()->pluck('percentage', 'id')->all();
        $this->actingAs($des)->post("/proyek-saya/{$p->id}/progres", ['tahap' => $tahap, 'revisi' => 1])->assertSessionHasErrors('note');
        $this->actingAs($des)->post("/proyek-saya/{$p->id}/progres", ['tahap' => $tahap, 'revisi' => 1, 'note' => 'Judul diperbesar'])->assertSessionHasNoErrors();
        $this->assertSame('dikerjakan', $p->fresh()->status->code);

        foreach ([[$des, "/proyek-saya/{$p->id}"], [$des, "/chat/{$p->chat->id}"], [$kepala, "/pemantauan-proyek/{$p->id}"], [$cust, "/pesanan-saya/{$order->id}/tracking"]] as [$siapa, $url]) {
            $this->actingAs($siapa)->get($url)->assertOk()->assertSee('Ukuran A3 dua sisi')->assertSee('Maksimal 2 kali')->assertDontSee('Tandai Revisi');
        }
        $this->actingAs($cust)->get("/pesanan-saya/{$order->id}/tracking")->assertSee('Pengerjaan revisi')->assertSee('Judul diperbesar');

        foreach (['/beranda', '/proyek-saya'] as $url) {
            $this->actingAs($des)->get($url)->assertOk();
            $this->actingAs($kepala)->get($url)->assertOk();
        }
        $this->actingAs($owner)->get("/pesanan-masuk/{$order->id}")->assertOk()->assertDontSee('Koreksi');
        $this->assertDatabaseMissing('status_definitions', ['code' => 'revisi']);
        $this->assertFalse(Route::has('pembayaran.koreksi'));
    }
}
