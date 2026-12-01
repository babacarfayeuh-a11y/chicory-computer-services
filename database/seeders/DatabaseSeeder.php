<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::query()->firstOrCreate(
            ['id' => 1],
            [
                'company_name' => 'Chicory Computer Services',
                'address' => 'En face Djolof Chicken Keur Massar',
                'city_country' => 'Keur Massar',
                'opening_hours' => 'Lundi - Samedi : 09h30 - 19h00',
                'phone_call' => '+221 70 545 05 32',
                'whatsapp_number' => '221705450532',
                'contact_email' => 'contact@chicory-computer-service.com',
                'tiktok_url' => 'https://www.tiktok.com/@chicorycomputerservice',
                'facebook_url' => 'https://www.facebook.com/profile.php?id=61574137641285',
                'maps_embed_url' => 'https://www.google.com/maps?q=Djolof+Chicken+Keur+Massar&output=embed',
                'maps_directions_url' => 'https://maps.google.com/?q=Djolof+Chicken+Keur+Massar',
            ]
        );

        $superAdmin = User::query()->firstOrCreate(
            ['email' => 'superadmin@chicory.com'],
            [
                'nom' => 'Chicory',
                'prenom' => 'SuperAdmin',
                'name' => 'SuperAdmin Chicory',
                'telephone' => '+221 70 545 05 32',
                'adresse' => 'Siège Chicory Computer Service',
                'role' => User::ROLE_SUPER_ADMIN,
                'is_blocked' => false,
                'email_verified_at' => now(),
                'password' => Hash::make('SuperAdmin@2506'),
            ]
        );

        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@chicory.com'],
            [
                'nom' => 'Support',
                'prenom' => 'Admin',
                'name' => 'Admin Support',
                'telephone' => '+221 70 545 05 32',
                'adresse' => 'Atelier Chicory Computer Service',
                'role' => User::ROLE_ADMIN,
                'is_blocked' => false,
                'email_verified_at' => now(),
                'password' => Hash::make('Admin@2026'),
            ]
        );

        User::query()->firstOrCreate(
            ['email' => 'client@chicory.com'],
            [
                'nom' => 'Diallo',
                'prenom' => 'Moussa',
                'name' => 'Moussa Diallo',
                'telephone' => '+221 77 200 00 03',
                'adresse' => 'Plateau, Rue Carnot, Dakar',
                'role' => User::ROLE_USER,
                'is_blocked' => false,
                'email_verified_at' => now(),
                'password' => Hash::make('Client@2026'),
            ]
        );
    }
}
