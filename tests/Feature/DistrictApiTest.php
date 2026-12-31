<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DistrictApiTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save();

        return $user->fresh();
    }

    public function test_daftar_district_memerlukan_autentikasi_401(): void
    {
        $this->getJson('/api/districts')->assertStatus(401);
    }

    public function test_user_biasa_tidak_bisa_membuat_district_403(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'Nusa Tenggara Barat']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);
        $user = $this->makeUser('user');

        $this->actingAs($user, 'api')
            ->postJson('/api/districts', [
                'city_id' => $city->id,
                'code' => '52.71.05',
                'name' => 'Selaparang',
            ])
            ->assertStatus(403);
    }

    public function test_operator_bisa_membuat_district_dengan_status_201(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'Nusa Tenggara Barat']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);
        $operator = $this->makeUser('operator');

        $this->actingAs($operator, 'api')
            ->postJson('/api/districts', [
                'city_id' => $city->id,
                'code' => '52.71.05',
                'name' => 'Selaparang',
            ])
            ->assertStatus(201);
    }

    public function test_daftar_district_mendukung_parameter_page(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'Nusa Tenggara Barat']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);

        for ($i = 1; $i <= 12; $i++) {
            District::create([
                'city_id' => $city->id,
                'code' => sprintf('52.71.%02d', $i),
                'name' => "Kecamatan {$i}",
            ]);
        }

        $user = $this->makeUser('user');

        $this->actingAs($user, 'api')
            ->getJson('/api/districts?page=2')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }
}