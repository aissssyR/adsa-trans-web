<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // User contoh (opsional, skip kalau sudah ada)
        if (!User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        $this->syncPackages();
    }

    /**
     * Sinkronkan paket wisata + armada dari config/adsa.php.
     * - Hapus armada lama yang namanya tidak lagi di config (mis. "Sewa Hiace + Driver")
     * - Update / insert yang ada di config
     */
    public function syncPackages(): void
    {
        $desired = collect(config('adsa.packages'));
        $desiredNames = $desired->pluck('name')->all();

        // Hapus paket/armada yang sudah tidak ada di config
        Package::whereNotIn('name', $desiredNames)->delete();

        foreach ($desired as $p) {
            Package::updateOrCreate(
                ['name' => $p['name']],
                [
                    'price' => $p['price'],
                    'unit'  => $p['unit'],
                    'units' => $p['units'] ?? null,
                    // jangan timpa photo yang sudah di-upload admin
                    'photo' => Package::where('name', $p['name'])->value('photo') ?: ($p['photo'] ?? null),
                ]
            );
        }
    }
}
