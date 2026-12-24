<?php

namespace Tests\Feature;

use App\Models\{Order, Project, Role, Service, StatusDefinition, User, ProjectSettlement};
use App\Services\PembagianHasil;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TerminTest extends TestCase
{
    use RefreshDatabase;

    private function siapkan(int $hari): array
    {
        $this->travelTo(today()->setTime(10, 0));
        $this->seed();
        $this->withoutVite();
        $u = fn ($r) => User::role($r)->first();
        $cust = User::create(['user_type' => 'customer', 'name' => 'Cust', 'email' => 'c@x.id', 'password' => 'Password123']);
        $cust->assignRole(Role::CUSTOMER);
        $cust->customerProfile()->create(['phone' => '628111', 'status' => 'lead', 'lead_source' => 'website', 'registered_at' => now()]);
        $order = Order::create(['order_code' => 'ORD-0001', 'customer_id' => $cust->id, 'service_id' => Service::where('slug', 'poster')->value('id'),
            'title' => 'Poster', 'description' => 'x', 'contact_name' => 'Cust', 'contact_phone' => '628111', 'expected_deadline' => today()->addDays($hari),
            'status_id' => StatusDefinition::pesanan('menunggu_konsultasi')->id, 'payment_status' => Order::BELUM_BAYAR, 'created_by' => $cust->id, 'created_via' => 'website']);

        return [$order, $u(Role::OWNER), $u(Role::DESAINER), $u(Role::KEPALA_STAF_DESAINER), $cust];
    }

    private function bayar($owner, Order $order, string $jalur, int $nominal)
    {
        return $this->actingAs($owner)->post("/pesanan-masuk/{$order->id}/{$jalur}", ['amount' => $nominal, 'paid_at' => today()->toDateString(), 'method' => 'qris']);
    }

    public function test_jumlah_termin_mengikuti_tenggat(): void
    {
        [$order, $owner] = $this->siapkan(5);
        foreach ([5 => [50, 50], 6 => [30, 40, 30], 30 => [30, 40, 30], 180 => [25, 25, 25, 25]] as $hari => $persen) {
            $this->assertSame($persen, array_column(\App\Services\Termin::skema(today()->addDays($hari)), 0));
        }
    }

    public function test_tagih_ingatkan_batal_dan_bagi_hasil(): void
    {
        [$order, $owner, $des, $kepala, $cust] = $this->siapkan(7);
        $this->actingAs($owner)->post("/pesanan-masuk/{$order->id}/konsultasi", ['notes' => 'x', 'deadline' => $order->expected_deadline->toDateString()]);
        $this->actingAs($owner)->get("/pesanan-masuk/{$order->id}")->assertOk()->assertSee('Termin 3');
        $this->actingAs($owner)->post("/pesanan-masuk/{$order->id}/harga", ['final_price' => 1000000])->assertSessionHasNoErrors();
        $this->assertEquals([300000, 400000, 300000], $order->termins()->pluck('amount')->map(fn ($a) => (int) $a)->all());

        // terkirim saat itu juga, tanpa menunggu penjadwal
        $this->assertNotNull($order->termins()->first()->notified_at);
        $this->assertEquals(today()->addDays(2)->toDateString(), $order->termins()->first()->due_date->toDateString());

        $this->bayar($owner, $order, 'dp', 200000)->assertSessionHasErrors('amount');
        $this->bayar($owner, $order, 'dp', 300000)->assertSessionHasNoErrors();
        $project = Project::first();
        $this->actingAs($kepala)->post("/penugasan-proyek/{$project->id}", ['anggota' => [$des->id], 'pic' => $des->id]);
        $this->assertNull($order->termins()->get()[1]->billed_at);

        $tahap = $project->stages()->get();
        $this->actingAs($des)->post("/proyek-saya/{$project->id}/progres", ['tahap' => [$tahap[0]->id => 100, $tahap[1]->id => 100, $tahap[2]->id => 100]]);
        $this->assertGreaterThanOrEqual(50, $project->fresh()->progress_percentage);
        $this->assertNotNull($order->termins()->get()[1]->notified_at);

        $this->travel(1)->days();
        $this->artisan('termin:ingatkan');
        $this->assertNotNull($order->termins()->get()[1]->h1_sent_at);
        $this->travel(1)->days();
        $this->artisan('termin:ingatkan');
        $this->assertNotNull($order->termins()->get()[1]->h0_sent_at);
        $this->assertSame('dikerjakan', $order->fresh()->status->code);
        $this->travel(1)->days();
        $this->artisan('termin:ingatkan');

        $this->assertSame('dibatalkan', $order->fresh()->status->code);
        $this->assertSame('dibatalkan', $project->fresh()->status->code);
        $this->assertTrue(PembagianHasil::bisaDibagi($project->fresh()));
        $this->actingAs($owner)->get("/pesanan-masuk/{$order->id}")->assertOk()->assertSee('hangus');
        $this->actingAs($cust)->get("/pesanan-saya/{$order->id}")->assertOk();
        $this->actingAs($des)->get("/proyek-saya/{$project->id}")->assertOk()->assertSee('Pengerjaan dihentikan');
        $this->actingAs($des)->get('/proyek-saya')->assertOk();
        $this->actingAs($kepala)->get('/pemantauan-proyek')->assertOk();
        $this->actingAs($kepala)->get("/pemantauan-proyek/{$project->id}")->assertOk();
        $this->actingAs($owner)->get('/rekap-bagi-hasil')->assertOk()->assertSee('dana hangus');
        $this->actingAs($owner)->get("/rekap-bagi-hasil/proyek/{$project->id}")->assertOk();
        $this->actingAs($owner)->post("/rekap-bagi-hasil/proyek/{$project->id}", ['porsi' => [$des->id => 100]])->assertSessionHasNoErrors();
        $this->assertEquals(300000, ProjectSettlement::first()->shares()->sum('amount'));
        $this->actingAs($owner)->get('/riwayat-pendapatan')->assertOk();
    }

    public function test_wa_gagal_tidak_membatalkan(): void
    {
        [$order, $owner] = $this->siapkan(7);
        config(['services.wa.driver' => 'fonnte', 'services.wa.token' => null]);
        $this->actingAs($owner)->post("/pesanan-masuk/{$order->id}/konsultasi", ['notes' => 'x', 'deadline' => $order->expected_deadline->toDateString()]);
        $this->actingAs($owner)->post("/pesanan-masuk/{$order->id}/harga", ['final_price' => 1000000]);
        $this->artisan('termin:ingatkan');
        $this->travel(10)->days();
        $this->artisan('termin:ingatkan');
        $this->assertSame('menunggu_dp', $order->fresh()->status->code);
        $this->assertNull($order->termins()->first()->due_date);
        $this->actingAs($owner)->get("/pesanan-masuk/{$order->id}")->assertOk()->assertSee('WhatsApp gagal');
    }

    public function test_batal_manual_sebelum_ditugaskan_dan_selesai_harus_lunas(): void
    {
        [$order, $owner, $des] = $this->siapkan(3);
        $this->actingAs($owner)->post("/pesanan-masuk/{$order->id}/konsultasi", ['notes' => 'x', 'deadline' => $order->expected_deadline->toDateString()]);
        $this->actingAs($owner)->post("/pesanan-masuk/{$order->id}/harga", ['final_price' => 100000]);
        $this->bayar($owner, $order, 'dp', 50000);
        $project = Project::first();
        $alasan = \App\Models\ClosureReason::where('code', 'permintaan_customer')->value('id');
        $admin = User::role(Role::ADMIN)->first();
        $this->actingAs($admin)->post("/pesanan-masuk/{$order->id}/batal", ['reason_id' => $alasan, 'reason_note' => 'x'])->assertForbidden();
        $this->actingAs($owner)->post("/pesanan-masuk/{$order->id}/batal", ['reason_id' => $alasan, 'reason_note' => 'x'])->assertSessionHasNoErrors();
        $this->bayar($owner, $order, 'pelunasan', 50000)->assertForbidden();
        $this->actingAs($owner)->post("/rekap-bagi-hasil/proyek/{$project->id}", [])->assertSessionHasNoErrors();
        $this->assertEquals(50000, ProjectSettlement::first()->shares()->sum('amount'));
    }

    public function test_tidak_bisa_selesai_sebelum_lunas(): void
    {
        [$order, $owner, $des, $kepala] = $this->siapkan(3);
        $this->actingAs($owner)->post("/pesanan-masuk/{$order->id}/konsultasi", ['notes' => 'x', 'deadline' => $order->expected_deadline->toDateString()]);
        $this->actingAs($owner)->post("/pesanan-masuk/{$order->id}/harga", ['final_price' => 100000]);
        $this->bayar($owner, $order, 'dp', 50000);
        $project = Project::first();
        $this->actingAs($kepala)->post("/penugasan-proyek/{$project->id}", ['anggota' => [$des->id], 'pic' => $des->id]);
        $this->actingAs($des)->post("/proyek-saya/{$project->id}/progres", ['tahap' => $project->stages()->pluck('id')->mapWithKeys(fn ($i) => [$i => 100])->all()]);
        $this->actingAs($des)->post("/proyek-saya/{$project->id}/selesai")->assertSessionHasErrors('status');
        $this->bayar($owner, $order, 'pelunasan', 50000);
        $this->actingAs($des)->post("/proyek-saya/{$project->id}/selesai")->assertSessionHasNoErrors();
    }

    public function test_tenggat_dicatat_owner_sebelum_termin(): void
    {
        [$order, $owner] = $this->siapkan(3);
        $usulan = $order->expected_deadline->toDateString();
        $this->actingAs($owner)->post("/pesanan-masuk/{$order->id}/harga", ['final_price' => 100000])->assertSessionHasErrors('final_price');
        $this->actingAs($owner)->get("/pesanan-masuk/{$order->id}")->assertOk()->assertSee('tenggat yang disepakati di langkah 1');

        $this->actingAs($owner)->post("/pesanan-masuk/{$order->id}/konsultasi", ['notes' => 'x', 'deadline' => today()->addDays(7)->toDateString()])->assertSessionHasNoErrors();
        $this->actingAs($owner)->post("/pesanan-masuk/{$order->id}/harga", ['final_price' => 100000])->assertSessionHasNoErrors();

        $order->refresh();
        $this->assertSame($usulan, $order->requested_deadline->toDateString());
        $this->assertSame(3, $order->termins()->count());
        $this->actingAs($owner)->get("/pesanan-masuk/{$order->id}")->assertOk()->assertSee('Tenggat disepakati');
    }
}
