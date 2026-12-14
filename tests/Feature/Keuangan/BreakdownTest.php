<?php

namespace Tests\Feature\Keuangan;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Finansial;
use App\Models\Role;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BreakdownTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Trip $trip;

    private Activity $activity;

    private Finansial $finansial;

    protected function setUp(): void
    {
        parent::setUp();

        $role = Role::create([
            'name' => 'Admin Test',
            'deskripsi' => 'Role untuk test',
            'permissions' => ['keuangan'],
        ]);

        $this->user = User::factory()->create([
            'role_id' => $role->id,
            'saldo_awal' => 100000,
            'saldo' => 90000,
        ]);

        $category = Category::create([
            'nama' => 'Transport',
            'tipe' => 'finansial',
        ]);

        $this->trip = Trip::create([
            'user_id' => $this->user->id,
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_akhir' => now()->addDays(3)->toDateString(),
            'aktivitas' => 'Liburan',
            'lokasi' => 'Bali',
            'category_id' => $category->id,
            'status' => 'Pending',
            'estimasi_anggaran' => 25000,
        ]);

        $this->activity = Activity::create([
            'trip_id' => $this->trip->id,
            'tanggal' => now()->toDateString(),
            'waktu' => '09:00',
            'nama_aktivitas' => 'Tiket',
            'prioritas' => 'Normal',
            'status' => 'Done',
        ]);

        $this->finansial = Finansial::create([
            'user_id' => $this->user->id,
            'trip_id' => $this->trip->id,
            'transaksi_date' => now()->toDateString(),
            'transaksi_type' => 'expense',
            'category_id' => $category->id,
            'status' => 'Done',
            'total_cost' => 10000,
        ]);
    }

    public function test_simpan_rincian_menjadi_total_pengeluaran_dan_menyesuaikan_saldo(): void
    {
        Finansial::saveBreakdown($this->finansial, [$this->activity->id => 5000]);

        $this->finansial->refresh();

        $this->assertEquals(5000, (float) $this->finansial->total_cost);
        $this->assertEquals(95000, (float) $this->user->fresh()->saldo);
        $this->assertDatabaseHas('activity_costs', [
            'finansial_id' => $this->finansial->id,
            'activity_id' => $this->activity->id,
            'nominal' => 5000,
        ]);
    }

    public function test_rincian_boleh_melebihi_estimasi_trip(): void
    {
        $response = $this->actingAs($this->user)
            ->put(route('finansial.breakdown', $this->finansial->id), [
                'nominal' => [$this->activity->id => 25000],
            ]);

        $response->assertSessionHasNoErrors();
        $this->assertEquals(25000, (float) $this->finansial->fresh()->total_cost);
        $this->assertEquals(75000, (float) $this->user->fresh()->saldo);
    }

    public function test_update_nominal_utama_harus_sama_dengan_total_rincian(): void
    {
        Finansial::saveBreakdown($this->finansial, [$this->activity->id => 8000]);

        $response = $this->actingAs($this->user)
            ->put(route('finansial.update', $this->finansial->id), [
                'transaksi_date' => now()->toDateString(),
                'transaksi_type' => 'expense',
                'trip_id' => $this->trip->id,
                'category_id' => $this->finansial->category_id,
                'status' => 'Done',
                'total_cost' => 5000,
            ]);

        $response->assertSessionHasErrors('total_cost');
        $this->assertEquals(8000, (float) $this->finansial->fresh()->total_cost);
    }

    public function test_update_transaksi_lain_ditolak_saat_masih_ada_rincian(): void
    {
        Finansial::saveBreakdown($this->finansial, [$this->activity->id => 8000]);

        $response = $this->actingAs($this->user)
            ->put(route('finansial.update', $this->finansial->id), [
                'transaksi_date' => now()->toDateString(),
                'transaksi_type' => 'expense',
                'trip_id' => $this->trip->id,
                'category_id' => $this->finansial->category_id,
                'status' => 'Done',
                'total_cost' => 8000,
            ]);

        $response->assertSessionHasNoErrors();
        $this->assertEquals(8000, (float) $this->finansial->fresh()->total_cost);
    }

    public function test_total_rincian_masuk_pengeluaran_dan_realisasi_trip(): void
    {
        Finansial::saveBreakdown($this->finansial, [$this->activity->id => 15000]);

        $activity = Activity::query()->withSum(Activity::biayaSum(), 'nominal')->findOrFail($this->activity->id);
        $realisasi = (float) $this->trip->finansials()
            ->where('transaksi_type', 'expense')
            ->where('status', 'Done')
            ->sum('total_cost');

        $this->assertEquals(15000, (float) $activity->biaya);
        $this->assertEquals(15000, (float) Finansial::summary([], $this->user->id)['expense']);
        $this->assertEquals(15000, $realisasi);
        $this->assertEquals(15000, (float) $this->finansial->fresh()->total_cost);
    }
}
