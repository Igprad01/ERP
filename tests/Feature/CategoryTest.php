<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    private function dataKategori(array $override = []): array
    {
        return array_merge([
            'nama' => 'Gaji',
            'type' => 'income',
            'warna' => '#3b82f6',
            'deskripsi' => 'Pemasukan bulanan',
        ], $override);
    }

    public function test_kategori_menyimpan_tipe(): void
    {
        $this->post(route('category.store'), $this->dataKategori())
            ->assertRedirect(route('category'));

        $this->assertDatabaseHas('table_category', [
            'nama' => 'Gaji',
            'type' => 'income',
        ]);
    }

    public function test_tipe_kategori_wajib_dan_harus_valid(): void
    {
        $tanpaTipe = $this->dataKategori();
        unset($tanpaTipe['type']);

        $this->post(route('category.store'), $tanpaTipe)->assertSessionHasErrors('type');

        $this->post(route('category.store'), $this->dataKategori(['type' => 'transfer']))
            ->assertSessionHasErrors('type');

        $this->assertDatabaseMissing('table_category', ['nama' => 'Gaji']);
    }

    public function test_tipe_kategori_bisa_diubah(): void
    {
        $kategori = Category::create($this->dataKategori(['type' => 'expense']));

        $this->put(route('category.update', $kategori->id), $this->dataKategori(['type' => 'income']))
            ->assertRedirect(route('category'));

        $this->assertSame('income', $kategori->fresh()->type);
    }

    public function test_halaman_kategori_menampilkan_tipe(): void
    {
        Category::create($this->dataKategori());

        $this->get(route('category'))
            ->assertOk()
            ->assertSee('Pemasukan');
    }
}
