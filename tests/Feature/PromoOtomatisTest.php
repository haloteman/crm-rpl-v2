<?php

namespace Tests\Feature;

use App\Models\{CustomerRfmScore, PromoSend, PromoTemplate, Role, User};
use App\Services\{JadwalPromo, WaGateway};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\{Artisan, Http, Storage};
use Tests\TestCase;

class PromoOtomatisTest extends TestCase
{
    use RefreshDatabase;

    private function pelanggan($nama, $hp, $segmen)
    {
        $u = User::create(['user_type' => 'customer', 'name' => $nama, 'email' => $nama.'@x.id', 'password' => 'Password123']);
        $u->assignRole(Role::CUSTOMER);
        $u->customerProfile()->create(['phone' => $hp, 'status' => 'lead', 'lead_source' => 'website', 'registered_at' => now()]);
        CustomerRfmScore::create(['customer_id' => $u->id, 'last_order_at' => now(), 'frequency' => 1, 'monetary' => 1, 'r_score' => 5, 'f_score' => 1, 'm_score' => 1, 'segment' => $segmen, 'calculated_at' => now()]);

        return $u;
    }

    public function test_template_jadwal_dan_kirim_otomatis(): void
    {
        $this->seed();
        $this->withoutVite();
        Storage::fake();
        $admin = User::role(Role::ADMIN)->firstOrFail();
        $poster = fn () => UploadedFile::fake()->create('p.jpg', 100, 'image/jpeg');
        $data = ['title' => 'Promo Lebaran', 'body' => 'Halo {nama}', 'poster' => $poster(), 'segment' => CustomerRfmScore::CHAMPIONS, 'event_name' => 'Idulfitri'];

        $this->actingAs($admin)->post('/marketing/template-promo', $data + ['scheduled_at' => now()->addYears(2)->format('Y-m-d\TH:i')])->assertSessionHasErrors('scheduled_at');
        $this->actingAs($admin)->post('/marketing/template-promo', $data + ['scheduled_at' => now()->subDay()->format('Y-m-d\TH:i')])->assertSessionHasErrors('scheduled_at');
        $this->actingAs($admin)->post('/marketing/template-promo', array_diff_key($data, ['segment' => 1]) + ['poster' => $poster()])->assertSessionHasErrors('segment');
        $this->actingAs($admin)->post('/marketing/template-promo', $data + ['poster' => $poster(), 'scheduled_at' => now()->addMonths(3)->format('Y-m-d\TH:i')])->assertSessionHasNoErrors();

        $t = PromoTemplate::firstOrFail();
        $this->actingAs($admin)->get('/marketing/template-promo')->assertOk()->assertSee('Idulfitri')->assertSee('Terjadwal');

        $a = $this->pelanggan('Ani', '081234567890', CustomerRfmScore::CHAMPIONS);
        $this->pelanggan('Budi', '0812', CustomerRfmScore::CHAMPIONS);
        $this->pelanggan('Cici', '081234567891', CustomerRfmScore::HIBERNATING);

        // belum waktunya
        $t->update(['scheduled_at' => now()->addDay()]);
        $this->assertCount(0, JadwalPromo::jatuhTempo());
        $t->update(['scheduled_at' => now()->subMinute()]);
        $this->assertCount(1, JadwalPromo::jatuhTempo());

        $this->assertSame(1, JadwalPromo::antrekan($t));          // hanya Ani: Budi nomor tidak valid, Cici beda segmen
        $this->assertSame(0, JadwalPromo::antrekan($t->fresh())); // tidak dobel
        $kirim = PromoSend::firstOrFail();
        $this->assertSame([$a->id, 'otomatis'], [$kirim->customer_id, $kirim->channel]);

        $this->actingAs($admin)->get('/marketing/template-promo')->assertOk();
        $this->actingAs(User::role(Role::OWNER)->firstOrFail())->get('/marketing/pantau')->assertOk()->assertSee('Otomatis');
        $this->actingAs($admin)->get('/marketing/kirim-promo?segmen=champions')->assertOk()->assertSee('Promo Lebaran');
        $this->actingAs($admin)->get('/marketing/kirim-promo?segmen=hibernating')->assertOk()->assertDontSee('Promo Lebaran');
        $this->actingAs($admin)->post('/marketing/kirim-promo', ['template_id' => $t->id, 'customer_id' => User::where('name', 'Cici')->value('id')])->assertSessionHasErrors('kirim');

        PromoSend::query()->update(['status' => 'gagal', 'sent_at' => null, 'error' => 'x']);
        $this->assertSame(1, JadwalPromo::ulangiGagal($t));
        $this->assertSame('terkirim', PromoSend::firstOrFail()->status);

        $this->assertSame(0, Artisan::call('promo:kirim-terjadwal'));
    }

    public function test_gateway_fonnte(): void
    {
        config(['services.wa.driver' => 'fonnte', 'services.wa.token' => 'abc']);
        Http::fake(['api.fonnte.com/*' => Http::sequence()->push(['status' => true])->push(['status' => false, 'reason' => 'device disconnected'])]);

        WaGateway::kirim('081234567890', 'Halo');
        Http::assertSent(fn ($r) => $r['target'] == '6281234567890' && $r['message'] == 'Halo' && ! isset($r['url']) && $r->hasHeader('Authorization', 'abc'));

        $this->expectExceptionMessage('device disconnected');
        WaGateway::kirim('081234567890', 'Halo');
    }
}
