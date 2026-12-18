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
        Courier::factory()->create(['name' => 'Zulkifli']);
        Courier::factory()->create(['name' => 'Ahmad']);
        Courier::factory()->create(['name' => 'Budi']);

        $response = $this->getJson('/api/couriers?per_page=2');

        $response->assertOk()
            ->assertJsonStructure([
                'data',
                'links',
                'meta' => ['current_page', 'per_page', 'total'],
            ])
            ->assertJsonCount(2, 'data');

        $this->assertEquals('Ahmad', $response->json('data.0.name'));
        $this->assertEquals('Budi', $response->json('data.1.name'));
    }

    public function test_index_can_sort_by_registered_date_overriding_default_sort(): void
    {
        Courier::factory()->create([
            'name' => 'Ahmad',
            'registered_at' => now()->subDays(1),
        ]);
        Courier::factory()->create([
            'name' => 'Zulkifli',
            'registered_at' => now()->subDays(10),
        ]);

        $response = $this->getJson('/api/couriers?sort_by=registered_at&sort_direction=asc');

        $response->assertOk();
        $this->assertEquals('Zulkifli', $response->json('data.0.name'));
        $this->assertEquals('Ahmad', $response->json('data.1.name'));
    }

    public function test_index_can_search_partial_multi_word_names(): void
    {
        Courier::factory()->create(['name' => 'Budiono Hadi Agung']);
        Courier::factory()->create(['name' => 'Budi Santoso']);
        Courier::factory()->create(['name' => 'Agung Wijaya']);

        $response = $this->getJson('/api/couriers?search=budi+agung');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Budiono Hadi Agung');
    }

    public function test_index_can_filter_by_multiple_levels(): void
    {
        Courier::factory()->create(['name' => 'Kurir L1', 'level' => 1]);
        Courier::factory()->create(['name' => 'Kurir L2', 'level' => 2]);
        Courier::factory()->create(['name' => 'Kurir L3', 'level' => 3]);
        Courier::factory()->create(['name' => 'Kurir L5', 'level' => 5]);

        $response = $this->getJson('/api/couriers?level=2,3');

        $response->assertOk()
            ->assertJsonCount(2, 'data');

        $levels = collect($response->json('data'))->pluck('level')->sort()->values()->all();
        $this->assertEquals([2, 3], $levels);
    }

    public function test_show_returns_all_courier_details(): void
    {
        $courier = Courier::factory()->create([
            'code' => 'KUR-999',
            'name' => 'Budiono Hadi Agung',
            'level' => 4,
        ]);

        $response = $this->getJson("/api/couriers/{$courier->id}");

        $response->assertOk()
            ->assertJsonPath('data.id', $courier->id)
            ->assertJsonPath('data.code', 'KUR-999')
            ->assertJsonPath('data.name', 'Budiono Hadi Agung')
            ->assertJsonPath('data.level', 4);
    }

    public function test_store_validates_input_and_persists_courier_to_database(): void
    {
        // 1. Test validasi gagal
        $invalidResponse = $this->postJson('/api/couriers', [
            'name' => 'AB', // terlalu pendek
            'level' => 9,   // di luar 1-5
        ]);
        $invalidResponse->assertUnprocessable()
            ->assertJsonValidationErrors(['code', 'name', 'email', 'phone', 'vehicle_type', 'level']);

        // 2. Test simpan berhasil
        $payload = [
            'code' => 'KUR-101',
            'name' => 'Budiono Hadi Agung',
            'email' => 'budi.agung@example.com',
            'phone' => '081234567890',
            'vehicle_type' => 'motorcycle',
            'license_plate' => 'B 1234 XYZ',
            'level' => 3,
            'is_active' => true,
        ];

        $response = $this->postJson('/api/couriers', $payload);

        $response->assertCreated()
            ->assertJsonPath('data.code', 'KUR-101');

        $this->assertDatabaseHas('couriers', [
            'code' => 'KUR-101',
            'email' => 'budi.agung@example.com',
            'level' => 3,
        ]);
    }

    public function test_update_validates_input_and_updates_courier_in_database(): void
    {
        $courier = Courier::factory()->create([
            'name' => 'Nama Lama',
            'level' => 1,
        ]);

        // Test validasi level tidak valid
        $this->putJson("/api/couriers/{$courier->id}", ['level' => 10])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['level']);

        // Test update valid
        $response = $this->putJson("/api/couriers/{$courier->id}", [
            'name' => 'Nama Baru',
            'level' => 5,
        ]);

        $response->assertOk()
            ->assertJsonPath('data.name', 'Nama Baru')
            ->assertJsonPath('data.level', 5);

        $this->assertDatabaseHas('couriers', [
            'id' => $courier->id,
            'name' => 'Nama Baru',
            'level' => 5,
        ]);
    }

    public function test_destroy_deletes_courier_from_database(): void
    {
        $courier = Courier::factory()->create();

        $response = $this->deleteJson("/api/couriers/{$courier->id}");

        $response->assertOk();

        $this->assertDatabaseMissing('couriers', [
            'id' => $courier->id,
        ]);
    }
}
