<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $settings = [
            [
                'key' => 'max_discount_percent',
                'value' => '10',
                'type' => 'integer',
            ],
            [
                'key' => 'allow_negative_stock',
                'value' => 'false',
                'type' => 'boolean',
            ],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'type' => $setting['type'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
