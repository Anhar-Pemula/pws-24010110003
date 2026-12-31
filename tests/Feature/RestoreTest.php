<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RestoreTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save();

        return $user->fresh();
    }

    public function test_operator_tidak_bisa_restore_city_403(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'Nusa Tenggara Barat']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);
        $city->delete();

        $operator = $this->makeUser('operator');

        $this->actingAs($operator, 'api')
            ->postJson("/api/cities/{$city->id}/restore")
            ->assertStatus(403);
    }

    public function test_restore_city_yang_tidak_ada_mengembalikan_404(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin, 'api')
            ->postJson('/api/cities/999999/restore')
            ->assertStatus(404);
    }

    public function test_restore_city_saat_province_terhapus_mengembalikan_409(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'Nusa Tenggara Barat']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);
        $city->delete();
        $province->delete();

        $admin = $this->makeUser('admin');

        $this->actingAs($admin, 'api')
            ->postJson("/api/cities/{$city->id}/restore")
            ->assertStatus(409);
    }

    public function test_admin_bisa_restore_city_yang_terhapus(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'Nusa Tenggara Barat']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);
        $city->delete();

        $admin = $this->makeUser('admin');

        $this->actingAs($admin, 'api')
            ->postJson("/api/cities/{$city->id}/restore")
            ->assertOk();
    }
}