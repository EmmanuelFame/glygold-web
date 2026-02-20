<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
            ]
        );

        $this->call(PlanSeeder::class);

        Setting::putJson('manual_rub_payment_instructions', [
            'bank_name' => 'Placeholder Bank',
            'account_number' => '0000000000',
            'account_name' => 'GlyGold',
            'note' => 'Use your invoice number as transfer note. Upload your receipt after transfer.',
        ]);
    }
}
