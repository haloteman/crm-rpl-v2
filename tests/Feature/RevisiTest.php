<?php

namespace Tests\Feature;

use App\Models\{Order, Project, Role, Service, StatusDefinition, User, ProjectSettlement};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RevisiTest extends TestCase
{
    use RefreshDatabase;

    public function test_alur_tim(): void
    {
        $this->seed();
        $this->withoutVite();
        $u = fn ($r) => User::role($r)->first();
        [$kepala, $des, $owner] = [$u(Role::KEPALA_STAF_DESAINER), $u(Role::DESAINER), $u(Role::OWNER)];
        $cust = User::create(['user_type' => 'customer', 'name' => 'Cust', 'email' => 'c@x.id', 'password' => 'Password123']);
        $cust->assignRole(Role::CUSTOMER);
        $cust->customerProfile()->create(['phone' => '628111', 'status' => 'lead', 'lead_source' => 'website', 'registered_at' => now()]);
        $order = Order::create(['order_code' => 'ORD-0001', 'customer_id' => $cust->id, 'service_id' => Service::where('slug', 'poster')->value('id'),
            'title' => 'Poster', 'description' => 'x', 'contact_name' => 'Cust', 'contact_phone' => '628111', 'expected_deadline' => now()->addWeek(),
            'status_id' => StatusDefinition::where('scope', 'order')->where('code', 'dp_diterima')->value('id'), 'payment_status' => Order::LUNAS, 'created_by' => $cust->id, 'created_via' => 'website']);
        $order->payments()->create(['customer_id' => $cust->id, 'payment_type' => 'dp', 'amount' => 350001, 'paid_at' => now(), 'method' => 'qris', 'recorded_by' => $owner->id, 'status' => 'valid']);
        $p = $order->project()->create(['status_id' => StatusDefinition::proyek('menunggu_penugasan')->id, 'deadline' => now()->addWeek()]);

        $this->actingAs($kepala)->get('/penugasan-proyek')->assertOk();
        $this->actingAs($kepala)->post("/penugasan-proyek/{$p->id}", ['anggota' => [$kepala->id, $des->id], 'pic' => $kepala->id])->assertSessionHasNoErrors();
        $p->refresh();
        $this->assertCount(2, $p->members);
        $this->assertCount(3, $p->chat->participants);
        $this->actingAs($des)->get('/proyek-saya')->assertOk()->assertSee('ORD-0001');
        $this->actingAs($des)->get("/proyek-saya/{$p->id}")->assertOk();
        $this->actingAs($des)->get("/chat/{$p->chat->id}")->assertOk();
        $this->actingAs($cust)->get("/chat/{$p->chat->id}")->assertOk();
        $this->actingAs($des)->post("/proyek-saya/{$p->id}/selesai")->assertForbidden();

        $tahap = $p->stages()->get();
        $kirim = fn ($user, array $nilai) => $this->actingAs($user)->post("/proyek-saya/{$p->id}/progres", ['tahap' => $nilai]);
        $kirim($des, [$tahap[0]->id => 100, $tahap[1]->id => 50])->assertSessionHasNoErrors();
        $this->assertSame([100, 50, 0], $p->stages()->pluck('percentage')->take(3)->all());
        $kirim($des, [$tahap[0]->id => 100, $tahap[1]->id => 40])->assertSessionHasErrors('tahap');
        $kirim($des, [$tahap[0]->id => 100, $tahap[1]->id => 50])->assertSessionHasErrors('tahap');
        $this->assertSame(25, $p->fresh()->progress_percentage);
        $this->actingAs($cust)->get("/pesanan-saya/{$order->id}/tracking")->assertOk()->assertSee($tahap[1]->name)->assertSee('Progres naik ke 25%');
        $this->actingAs($des)->get("/proyek-saya/{$p->id}")->assertOk();
        $this->actingAs($kepala)->post("/proyek-saya/{$p->id}/selesai")->assertSessionHasErrors('status');
        $kirim($kepala, $tahap->mapWithKeys(fn ($t) => [$t->id => 100])->all())->assertSessionHasNoErrors();
        $this->assertSame(100, $p->fresh()->progress_percentage);
        // tiap pembaruan tercatat siapa pengisinya beserta rincian tahapnya
        $this->assertSame($kepala->id, $p->progressUpdates()->first()->updated_by);
        $this->assertNotEmpty($p->progressUpdates()->first()->changes);
        $this->actingAs($des)->get("/proyek-saya/{$p->id}")->assertOk()->assertSee('Dikerjakan oleh '.$des->name);
        $this->actingAs($kepala)->get('/pemantauan-proyek')->assertOk();
        $this->actingAs($kepala)->get("/pemantauan-proyek/{$p->id}")->assertOk();
        $this->actingAs($kepala)->post("/proyek-saya/{$p->id}/selesai")->assertSessionHasNoErrors();
        $this->assertSame(0, ProjectSettlement::count());

        $this->actingAs($owner)->get('/rekap-bagi-hasil')->assertOk()->assertSee('Isi bagi hasil');
        $this->actingAs($owner)->get("/riwayat-pendapatan/proyek/{$p->id}")->assertOk();
        $this->actingAs($owner)->get("/rekap-bagi-hasil/proyek/{$p->id}")->assertOk()->assertSee('Laporan kontribusi desainer')->assertSee('Paling aktif');
        $this->actingAs($owner)->post("/rekap-bagi-hasil/proyek/{$p->id}", ['porsi' => [$des->id => 50, $kepala->id => 40]])->assertSessionHasErrors('porsi');
        $this->actingAs($owner)->post("/rekap-bagi-hasil/proyek/{$p->id}", ['porsi' => [$des->id => 40, $kepala->id => 60]])->assertSessionHasNoErrors();
        $this->assertEquals(350001, ProjectSettlement::first()->shares()->sum('amount'));
        $this->actingAs($owner)->get('/rekap-bagi-hasil')->assertOk()->assertSee('Gaji dan kinerja');
        $this->actingAs($owner)->get('/riwayat-pendapatan')->assertOk();
    }
}
