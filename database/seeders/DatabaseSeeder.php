<?php

namespace Database\Seeders;

use App\Models\Treatment;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => bcrypt('password'),
        ]);

        $doctors = User::factory(10)->doctor()->create([
            'password' => bcrypt('password'),
        ]);

        $treatments = Treatment::factory(10)->create();

        foreach ($treatments as $treatment) {
            $doctorIds = $doctors->random(rand(2, 5))->pluck('id')->toArray();
            $treatment->doctors()->sync($doctorIds);
        }
    }
}