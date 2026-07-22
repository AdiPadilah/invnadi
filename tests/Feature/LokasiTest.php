<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Lokasi;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LokasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed roles & permissions before each test
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_admin_can_access_lokasi_index()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $lokasi = Lokasi::create(['nama_lokasi' => 'Ruang Rapat A']);

        $response = $this->actingAs($admin)->get(route('lokasi.index'));

        $response->assertStatus(200);
        $response->assertSee('Ruang Rapat A');
        $response->assertSee('Tambah Lokasi');
    }

    public function test_admin_can_create_lokasi()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->post(route('lokasi.store'), [
            'nama_lokasi' => 'Ruang Server'
        ]);

        $response->assertRedirect(route('lokasi.index'));
        $this->assertDatabaseHas('lokasis', ['nama_lokasi' => 'Ruang Server']);
    }

    public function test_petugas_can_view_but_cannot_manage_lokasi()
    {
        $petugas = User::factory()->create();
        $petugas->assignRole('petugas');

        $lokasi = Lokasi::create(['nama_lokasi' => 'Ruang Rapat B']);

        // Can view index
        $response = $this->actingAs($petugas)->get(route('lokasi.index'));
        $response->assertStatus(200);
        $response->assertSee('Ruang Rapat B');
        $response->assertDontSee('Tambah Lokasi');

        // Cannot create
        $response = $this->actingAs($petugas)->post(route('lokasi.store'), [
            'nama_lokasi' => 'Ruang Forbidden'
        ]);
        $response->assertStatus(403);
    }
}
