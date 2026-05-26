<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\EnergyWallet;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['Admin VoltShare', 'admin@voltshare.test', UserRole::Admin,    true,  'Bandung Wetan'],
            ['Budi Santoso',    'budi@voltshare.test',  UserRole::Prosumer, true,  'Bandung Wetan'],
            ['Sari Dewi',       'sari@voltshare.test',  UserRole::Prosumer, true,  'Cibeunying'],
            ['UMKM Tani',       'tani@voltshare.test',  UserRole::Prosumer, true,  'Lembang'],
            ['Andi Wijaya',     'andi@voltshare.test',  UserRole::Consumer, true,  'Coblong'],
            ['Rina Putri',      'rina@voltshare.test',  UserRole::Consumer, false, 'Sukajadi'],
        ];

        foreach ($users as [$name, $email, $role, $verified, $district]) {
            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'role' => $role,
                    'is_verified' => $verified,
                    'email_verified_at' => now(),
                ],
            );

            UserProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'district' => $district,
                    'phone' => '0812' . str_pad((string) $user->id, 8, '0', STR_PAD_LEFT),
                    'verified_at' => $verified ? now() : null,
                ],
            );

            EnergyWallet::firstOrCreate(
                ['user_id' => $user->id],
                ['available_kwh' => $role === UserRole::Prosumer ? 50.0 : 0],
            );
        }
    }
}
