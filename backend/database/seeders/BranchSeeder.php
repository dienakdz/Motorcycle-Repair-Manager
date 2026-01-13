<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        DB::table('branches')
            ->where('is_default', true)
            ->update([
                'is_default' => false,
                'updated_at' => $now,
            ]);

        $existing = DB::table('branches')
            ->where('name', 'Main Branch')
            ->first();

        if ($existing) {
            DB::table('branches')
                ->where('id', $existing->id)
                ->update([
                    'address' => $existing->address,
                    'phone' => $existing->phone,
                    'is_default' => true,
                    'updated_at' => $now,
                ]);
        } else {
            DB::table('branches')->insert([
                'name' => 'Main Branch',
                'address' => null,
                'phone' => null,
                'is_default' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
