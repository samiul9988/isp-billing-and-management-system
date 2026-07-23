<?php

namespace Database\Seeders;

use App\Models\CompanySetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@isp.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $admin = User::where('email', 'admin@isp.com')->first();

        if ($admin && !$admin->hasRole('Super Admin')) {
            $admin->assignRole('Super Admin');
        }

        CompanySetting::firstOrCreate(
            ['id' => 1],
            [
                'name' => 'ISP Billing System',
                'email' => 'info@isp.com',
                'phone_number' => '+8801700000000',
                'address' => '123 Gulshan Avenue, Dhaka 1212, Bangladesh',
                'timezone' => 'Asia/Dhaka',
                'currency' => 'BDT',
                'date_format' => 'd-m-Y',
            ]
        );
    }
}
