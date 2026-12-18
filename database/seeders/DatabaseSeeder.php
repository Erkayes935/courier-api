<?php

namespace Database\Seeders;

use App\Models\Courier;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Data spesifik untuk pengujian skenario brief (search & filter level)
        Courier::factory()->create([
            'code' => 'KUR-001',
            'name' => 'Budiono Hadi Agung',
            'email' => 'budiono.agung@example.com',
            'phone' => '081234567001',
            'vehicle_type' => 'motorcycle',
            'license_plate' => 'B 1234 ABC',
            'level' => 2,
            'is_active' => true,
            'registered_at' => now()->subDays(10),
        ]);

        Courier::factory()->create([
            'code' => 'KUR-002',
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@example.com',
            'phone' => '081234567002',
            'vehicle_type' => 'car',
            'license_plate' => 'B 5678 DEF',
            'level' => 3,
            'is_active' => true,
            'registered_at' => now()->subDays(5),
        ]);

        Courier::factory()->create([
            'code' => 'KUR-003',
            'name' => 'Agung Wijaya',
            'email' => 'agung.wijaya@example.com',
            'phone' => '081234567003',
            'vehicle_type' => 'van',
            'license_plate' => 'B 9012 GHI',
            'level' => 1,
            'is_active' => true,
            'registered_at' => now()->subDays(2),
        ]);

        Courier::factory()->create([
            'code' => 'KUR-004',
            'name' => 'Ahmad Fauzi',
            'email' => 'ahmad.fauzi@example.com',
            'phone' => '081234567004',
            'vehicle_type' => 'truck',
            'license_plate' => 'B 3456 JKL',
            'level' => 5,
            'is_active' => true,
            'registered_at' => now()->subDays(1),
        ]);

        // Tambahan 15 data dummy acak untuk pengujian pagination
        Courier::factory(15)->create();
    }
}
