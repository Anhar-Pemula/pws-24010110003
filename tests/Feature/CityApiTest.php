<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CityApiTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save();

        return $user->fresh();
    }

    public function test_tanpa_token_ditolak_401(): void
    {
        $this->getJson('/api/cities')->assertStatus(401);
    }

    public function test_user_biasa_tidak_bisa_membuat_city_403(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'Nusa Tenggara Barat']);
        $user = $this->makeUser('user');

        $this->actingAs($user, 'api')
            ->postJson('/api/cities', [
                'province_id' => $province->id,
                'code' => '52.71',
                'name' => 'Kota Mataram',
            ])
            ->assertStatus(403);
    }

    public function test_operator_bisa_membuat_city_dengan_status_201(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'Nusa Tenggara Barat']);
        $operator = $this->makeUser('operator');

        $this->actingAs($operator, 'api')
            ->postJson('/api/cities', [
                'province_id' => $province->id,
                'code' => '52.71',
                'name' => 'Kota Mataram',
            ])
            ->assertStatus(201);
    }

    public function test_hapus_city_yang_masih_punya_district_mengembalikan_409(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'Nusa Tenggara Barat']);
        $city = City::create([
            'province_id' => $province->id,
            'code' => '52.71',
            'name' => 'Kota Mataram',
        ]);
        District::create([
            'city_id' => $city->id,
            'code' => '52.71.05',
            'name' => 'Selaparang',
        ]);

        $admin = $this->makeUser('admin');

        $this->actingAs($admin, 'api')
            ->deleteJson("/api/cities/{$city->id}")
            ->assertStatus(409);
    }
}