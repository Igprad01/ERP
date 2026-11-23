<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Finansial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinansialTest extends TestCase
{
    use RefreshDatabase;

    private function buatUser(float $saldo = 100000): User
    {
        return User::factory()->create([
            'saldo_awal' => $saldo,
            'saldo' => $saldo,
        ]);
    }

    private function buatKategori(string $type = 'expense'): Category
    {
        return Category::create([
            'nama' => 'Kategori '.$type,
            'type' => $type,
            'warna' => '#3b82f6',
            'deskripsi' => 'Test',
        ]);
    }

    private function dataTransaksi(array $override = []): array
    {
        $data = array_merge([
            'transaksi_date' => now()->toDateString(),
            'transaksi_type' => 'expense',
            'periode' => 'monthly',
            'status' => 'Done',
            'type' => 'expense',
            'mekanisme_pembayaran' => 'Tunai',
            'total_cost' => 20000,
            'catatan' => null,
        ], $override);

        $data['category_id'] ??= $this->buatKategori($data['transaksi_type'])->id;

        return $data;
    }

    public function test_saldo_user_tersinkron_saat_transaksi_dibuat_diubah_dan_dihapus(): void
    {
        $user = $this->buatUser(100000);

        Finansial::add($this->dataTransaksi([
            'transaksi_type' => 'income',
            'type' => 'income',
            'total_cost' => 50000,
        ]), $user->id);
        $this->assertEquals(150000, $user->fresh()->saldo);

        $expense = Finansial::add($this->dataTransaksi([
            'total_cost' => 20000,
        ]), $user->id);
        $this->assertEquals(130000, $user->fresh()->saldo);

        Finansial::edit($this->dataTransaksi([
            'total_cost' => 30000,
        ]), (string) $expense->id, $user->id);
        $this->assertEquals(120000, $user->fresh()->saldo);

        Finansial::remove((string) $expense->id, $user->id);
        $this->assertEquals(150000, $user->fresh()->saldo);
    }

    public function test_nomor_referensi_dibuat_otomatis_dan_unik(): void
    {
        $user = $this->buatUser();

        $pertama = Finansial::add($this->dataTransaksi(), $user->id);
        $kedua = Finansial::add($this->dataTransaksi(), $user->id);

        $this->assertMatchesRegularExpression('/^TRX-\d{8}-[A-Z0-9]{5}$/', $pertama->reference_number);
        $this->assertNotSame($pertama->reference_number, $kedua->reference_number);

        Finansial::edit($this->dataTransaksi([
            'total_cost' => 25000,
        ]), (string) $pertama->id, $user->id);

        $this->assertSame($pertama->reference_number, $pertama->fresh()->reference_number);
    }

    public function test_status_selain_done_tidak_mengubah_saldo(): void
    {
        $user = $this->buatUser(100000);

        $transaksi = Finansial::add($this->dataTransaksi([
            'status' => 'Pending',
            'total_cost' => 25000,
        ]), $user->id);
        $this->assertEquals(100000, $user->fresh()->saldo);

        Finansial::edit($this->dataTransaksi([
            'status' => 'Done',
            'total_cost' => 25000,
        ]), (string) $transaksi->id, $user->id);
        $this->assertEquals(75000, $user->fresh()->saldo);

        Finansial::edit($this->dataTransaksi([
            'status' => 'Batal',
            'total_cost' => 25000,
        ]), (string) $transaksi->id, $user->id);
        $this->assertEquals(100000, $user->fresh()->saldo);
    }

    public function test_form_transaksi_mengarah_ke_saldo_jika_saldo_awal_belum_diisi(): void
    {
        $user = User::factory()->create(['saldo_awal' => null, 'saldo' => 0]);

        $this->actingAs($user)->get(route('finansial.create'))
            ->assertRedirect(route('finansial'))
            ->assertSessionHas('open_saldo_modal', true);
        $this->actingAs($user)->post(route('finansial.store'), $this->dataTransaksi())
            ->assertRedirect(route('finansial'))
            ->assertSessionHas('open_saldo_modal', true);
    }

    public function test_saldo_awal_bisa_disimpan_dan_diedit(): void
    {
        $user = User::factory()->create(['saldo_awal' => null, 'saldo' => 0]);

        $this->actingAs($user)->post(route('finansial.saldo.store'), [
            'saldo_awal' => 150000,
        ])->assertRedirect(route('finansial'));

        $user->refresh();
        $this->assertEquals(150000, $user->saldo_awal);
        $this->assertEquals(150000, $user->saldo);

        $this->actingAs($user)->post(route('finansial.saldo.store'), [
            'saldo_awal' => 200000,
        ])->assertRedirect(route('finansial'));

        $user->refresh();
        $this->assertEquals(200000, $user->saldo_awal);
        $this->assertEquals(200000, $user->saldo);
    }

    public function test_edit_saldo_awal_menghitung_ulang_transaksi_done_dan_mengabaikan_pending(): void
    {
        $user = $this->buatUser(100000);

        Finansial::add($this->dataTransaksi([
            'transaksi_type' => 'income',
            'type' => 'income',
            'total_cost' => 50000,
        ]), $user->id);
        Finansial::add($this->dataTransaksi([
            'total_cost' => 20000,
        ]), $user->id);
        Finansial::add($this->dataTransaksi([
            'status' => 'Pending',
            'total_cost' => 25000,
        ]), $user->id);

        $this->actingAs($user)->post(route('finansial.saldo.store'), [
            'saldo_awal' => 200000,
        ])->assertRedirect(route('finansial'));

        $user->refresh();
        $this->assertEquals(200000, $user->saldo_awal);
        $this->assertEquals(230000, $user->saldo);
    }

    public function test_saldo_awal_menerima_format_ribuan_dan_menolak_negatif(): void
    {
        $user = User::factory()->create(['saldo_awal' => null, 'saldo' => 0]);

        $this->actingAs($user)->post(route('finansial.saldo.store'), [
            'saldo_awal' => '5.000.000',
        ])->assertRedirect(route('finansial'));

        $this->assertEquals(5000000, $user->fresh()->saldo_awal);

        $this->actingAs($user)->post(route('finansial.saldo.store'), [
            'saldo_awal' => '-1',
        ])->assertSessionHasErrors('saldo_awal');

        $this->assertEquals(5000000, $user->fresh()->saldo_awal);
    }

    public function test_kategori_harus_sesuai_tipe_transaksi(): void
    {
        $user = $this->buatUser();
        $kategoriIncome = $this->buatKategori('income');

        $this->actingAs($user)->post(route('finansial.store'), [
            'transaksi_date' => now()->toDateString(),
            'transaksi_type' => 'expense',
            'category_id' => $kategoriIncome->id,
            'total_cost' => 10000,
            'status' => 'Done',
        ])->assertSessionHasErrors('category_id');

        $this->assertSame(0, Finansial::count());
    }

    public function test_halaman_finansial_dirender_dan_terfilter(): void
    {
        $user = $this->buatUser();

        $transaksi = Finansial::add($this->dataTransaksi(), $user->id);

        $this->actingAs($user)->get(route('finansial'))->assertOk();
        $this->actingAs($user)->get(route('finansial.create'))->assertOk();
        $this->actingAs($user)->get(route('finansial.edit', $transaksi->id))->assertOk();

        $this->actingAs($user)->get(route('finansial', ['transaksi_type' => 'income']))
            ->assertOk()
            ->assertDontSee($transaksi->reference_number);

        $this->actingAs($user)->get(route('finansial', ['transaksi_type' => 'expense']))
            ->assertOk()
            ->assertSee($transaksi->reference_number);
    }

    public function test_transaksi_user_lain_tidak_bisa_diakses(): void
    {
        $pemilik = $this->buatUser();
        $lain = $this->buatUser();
        $transaksi = Finansial::add($this->dataTransaksi(), $pemilik->id);

        $this->actingAs($lain)->get(route('finansial.edit', $transaksi->id))->assertNotFound();
        $this->actingAs($lain)->delete(route('finansial.destroy', $transaksi->id))->assertNotFound();
    }
}
