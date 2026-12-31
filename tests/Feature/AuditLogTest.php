<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save();

        return $user->fresh();
    }

    public function test_pembuatan_city_tercatat_di_audit_log(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'Nusa Tenggara Barat']);
        $operator = $this->makeUser('operator');
        $logPath = $this->captureLog('audit');

        $this->actingAs($operator, 'api')
            ->postJson('/api/cities', [
                'province_id' => $province->id,
                'code' => '52.71',
                'name' => 'Mataram',
            ])
            ->assertStatus(201);

        $lines = $this->logLines($logPath);
        $this->assertCount(1, $lines);
        $this->assertSame('city.created', $lines[0]['message']);
        $this->assertSame($operator->id, $lines[0]['context']['user_id']);
        $this->assertArrayNotHasKey('id', $lines[0]['context']['changes']);
        $this->assertArrayNotHasKey('created_at', $lines[0]['context']['changes']);
        $this->assertArrayNotHasKey('updated_at', $lines[0]['context']['changes']);
        $this->assertArrayNotHasKey('deleted_at', $lines[0]['context']['changes']);
    }

    public function test_perubahan_city_tercatat_di_audit_log(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'Nusa Tenggara Barat']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Mataram']);
        $operator = $this->makeUser('operator');
        $logPath = $this->captureLog('audit');

        $this->actingAs($operator, 'api')
            ->patchJson("/api/cities/{$city->id}", ['name' => 'Kota Mataram'])
            ->assertOk();

        $lines = $this->logLines($logPath);
        $this->assertCount(1, $lines);
        $this->assertSame('city.updated', $lines[0]['message']);
        $this->assertSame($operator->id, $lines[0]['context']['user_id']);
        $this->assertSame(
            ['old' => 'Mataram', 'new' => 'Kota Mataram'],
            $lines[0]['context']['changes']['name'] ?? null
        );
    }

    public function test_restore_city_menulis_tepat_satu_baris_restored(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'Nusa Tenggara Barat']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);
        $admin = $this->makeUser('admin');

        $this->actingAs($admin, 'api')
            ->deleteJson("/api/cities/{$city->id}")
            ->assertNoContent();

        $logPath = $this->captureLog('audit');

        $this->actingAs($admin, 'api')
            ->postJson("/api/cities/{$city->id}/restore")
            ->assertOk();

        $lines = $this->logLines($logPath);
        $this->assertCount(1, $lines);
        $this->assertSame('city.restored', $lines[0]['message']);
    }

    public function test_request_ditolak_403_tidak_menulis_audit_log(): void
    {
        $province = Province::create(['code' => '52', 'name' => 'Nusa Tenggara Barat']);
        $city = City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);
        $user = $this->makeUser('user');
        $logPath = $this->captureLog('audit');

        $this->actingAs($user, 'api')
            ->patchJson("/api/cities/{$city->id}", ['name' => 'Gagal'])
            ->assertStatus(403);

        $this->assertSame([], $this->logLines($logPath));
    }
}