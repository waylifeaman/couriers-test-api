<?php

namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourierApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_couriers_sorted_by_name_by_default(): void
    {
        Courier::factory()->create(['name' => 'Zaki Pratama', 'level' => 1]);
        Courier::factory()->create(['name' => 'Andi Wijaya', 'level' => 2]);
        Courier::factory()->create(['name' => 'Budi Santoso', 'level' => 3]);

        $response = $this->getJson('/api/couriers?per_page=2');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.name', 'Andi Wijaya')
            ->assertJsonPath('data.1.name', 'Budi Santoso')
            ->assertJsonStructure([
                'data',
                'links',
                'meta' => ['current_page', 'per_page', 'total'],
            ]);
    }

    public function test_index_can_override_sort_by_registered_at(): void
    {
        $older = Courier::factory()->create([
            'name' => 'Kurir Lama',
            'registered_at' => now()->subDays(10),
        ]);
        $newer = Courier::factory()->create([
            'name' => 'Kurir Baru',
            'registered_at' => now()->subDay(),
        ]);

        $response = $this->getJson('/api/couriers?sort=registered_at&direction=asc');

        $response->assertStatus(200)
            ->assertJsonPath('data.0.id', $older->id)
            ->assertJsonPath('data.1.id', $newer->id);
    }

    public function test_index_can_search_courier_name_by_multiple_keywords(): void
    {
        $target = Courier::factory()->create(['name' => 'Budiono Hadi Agung', 'level' => 3]);
        Courier::factory()->create(['name' => 'Budi Utomo', 'level' => 3]);
        Courier::factory()->create(['name' => 'Agung Setiawan', 'level' => 2]);

        $response = $this->getJson('/api/couriers?search=budi+agung');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $target->id)
            ->assertJsonPath('data.0.name', 'Budiono Hadi Agung');
    }

    public function test_index_can_filter_couriers_by_levels(): void
    {
        $l1 = Courier::factory()->create(['name' => 'Level Satu', 'level' => 1]);
        $l2 = Courier::factory()->create(['name' => 'Level Dua', 'level' => 2]);
        $l3 = Courier::factory()->create(['name' => 'Level Tiga', 'level' => 3]);
        $l4 = Courier::factory()->create(['name' => 'Level Empat', 'level' => 4]);
        $l5 = Courier::factory()->create(['name' => 'Level Lima', 'level' => 5]);

        $response = $this->getJson('/api/couriers?level=2,3');

        $ids = collect($response->json('data'))->pluck('id')->all();

        $response->assertStatus(200);
        $this->assertContains($l2->id, $ids);
        $this->assertContains($l3->id, $ids);
        $this->assertNotContains($l1->id, $ids);
        $this->assertNotContains($l4->id, $ids);
        $this->assertNotContains($l5->id, $ids);
    }

    public function test_show_returns_courier_data(): void
    {
        $courier = Courier::factory()->create([
            'code' => 'KUR-0099',
            'name' => 'Rizky Hidayat',
            'level' => 4,
        ]);

        $response = $this->getJson("/api/couriers/{$courier->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $courier->id)
            ->assertJsonPath('data.code', 'KUR-0099')
            ->assertJsonPath('data.name', 'Rizky Hidayat')
            ->assertJsonPath('data.level', 4);
    }

    public function test_store_validates_input_and_persists_courier_in_database(): void
    {
        $invalidResponse = $this->postJson('/api/couriers', [
            'name' => '',
            'level' => 99,
        ]);

        $invalidResponse->assertStatus(422)
            ->assertJsonValidationErrors(['code', 'name', 'level']);

        $payload = [
            'code' => 'KUR-1001',
            'name' => 'Budiono Hadi Agung',
            'phone' => '081234567890',
            'email' => 'budiono@example.com',
            'vehicle_type' => 'motorcycle',
            'license_plate' => 'B 1234 XYZ',
            'level' => 3,
            'is_active' => true,
        ];

        $response = $this->postJson('/api/couriers', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.code', 'KUR-1001')
            ->assertJsonPath('data.name', 'Budiono Hadi Agung')
            ->assertJsonPath('data.level', 3);

        $this->assertDatabaseHas('couriers', [
            'code' => 'KUR-1001',
            'name' => 'Budiono Hadi Agung',
            'level' => 3,
        ]);
    }

    public function test_update_validates_input_and_updates_courier_in_database(): void
    {
        $courier = Courier::factory()->create([
            'code' => 'KUR-2001',
            'name' => 'Nama Awal',
            'level' => 1,
        ]);

        $invalidResponse = $this->putJson("/api/couriers/{$courier->id}", [
            'level' => 0,
        ]);

        $invalidResponse->assertStatus(422)
            ->assertJsonValidationErrors(['level']);

        $response = $this->putJson("/api/couriers/{$courier->id}", [
            'name' => 'Nama Diperbarui',
            'level' => 5,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Nama Diperbarui')
            ->assertJsonPath('data.level', 5);

        $this->assertDatabaseHas('couriers', [
            'id' => $courier->id,
            'name' => 'Nama Diperbarui',
            'level' => 5,
        ]);
    }

    public function test_destroy_deletes_courier_from_database(): void
    {
        $courier = Courier::factory()->create();

        $response = $this->deleteJson("/api/couriers/{$courier->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('couriers', [
            'id' => $courier->id,
        ]);
    }
}
