<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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

        $products = [
            [
                'name' => 'HP EliteBook 840 G9',
                'category' => 'Ordinateurs portables',
                'brand' => 'HP',
                'price' => 485000,
                'stock' => 8,
                'warranty_months' => 12,
                'short_description' => 'Ultrabook professionnel fin et robuste, idéal pour la bureautique avancée, le développement et la mobilité.',
                'specifications' => 'Intel Core i7-1255U • 16 Go DDR5 • SSD NVMe 512 Go • Écran 14" Full HD IPS • Windows 11 Pro',
                'image_path' => '/images/products/laptop-pro.svg',
                'is_featured' => true,
            ],
            [
                'name' => 'Dell Latitude 5530',
                'category' => 'Ordinateurs portables',
                'brand' => 'Dell',
                'price' => 430000,
                'stock' => 6,
                'warranty_months' => 12,
                'short_description' => 'PC portable fiable 15,6 pouces avec pavé numérique, autonomie longue durée et connectivité complète.',
                'specifications' => 'Intel Core i5-1235U • 16 Go RAM • SSD NVMe 512 Go • Écran 15.6" FHD Anti-reflets',
                'image_path' => '/images/products/laptop-dell.svg',
                'is_featured' => true,
            ],
            [
                'name' => 'Lenovo ThinkPad T14 Gen 3',
                'category' => 'Ordinateurs portables',
                'brand' => 'Lenovo',
                'price' => 520000,
                'stock' => 5,
                'warranty_months' => 12,
                'short_description' => 'Clavier ergonomique légendaire, châssis renforcé et sécurité matérielle avancée pour les pros.',
                'specifications' => 'Intel Core i7 12e Gén • 16 Go RAM • SSD 1 To NVMe • Écran 14" WUXGA',
                'image_path' => '/images/products/laptop-thinkpad.svg',
                'is_featured' => true,
            ],
            [
                'name' => 'Station PC Bureau Chicory Pro',
                'category' => 'PC Bureau',
                'brand' => 'Chicory Custom',
                'price' => 390000,
                'stock' => 4,
                'warranty_months' => 12,
                'short_description' => 'Tour bureautique et création assemblée et testée dans notre atelier avec garantie constructeur.',
                'specifications' => 'Intel Core i5-13400 • 16 Go DDR4 • SSD 512 Go + HDD 1 To • Alimentation 550W 80+',
                'image_path' => '/images/products/desktop-tower.svg',
                'is_featured' => true,
            ],
            [
                'name' => 'SSD NVMe Samsung 980 1 To',
                'category' => 'Composants',
                'brand' => 'Samsung',
                'price' => 65000,
                'stock' => 18,
                'warranty_months' => 24,
                'short_description' => 'Boostez instantanément le démarrage et les transferts de votre PC portable ou bureau.',
                'specifications' => 'Format M.2 2280 • PCIe 3.0 NVMe • Lecture jusqu\'à 3500 Mo/s • Capacité 1 To',
                'image_path' => '/images/products/ssd-nvme.svg',
                'is_featured' => false,
            ],
            [
                'name' => 'Kit Clavier & Souris Sans Fil Logitech MK470',
                'category' => 'Accessoires',
                'brand' => 'Logitech',
                'price' => 38000,
                'stock' => 20,
                'warranty_months' => 12,
                'short_description' => 'Ensemble ultra-silencieux, design compact et récepteur USB plug-and-play.',
                'specifications' => 'Sans fil 2.4 GHz • Portée 10 m • Touches silencieuses • Autonomie 18-36 mois',
                'image_path' => '/images/products/accessories-kit.svg',
                'is_featured' => false,
            ],
        ];

        foreach ($products as $item) {
            $slug = Str::slug($item['name']);
            Product::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    ...$item,
                    'slug' => $slug,
                    'is_active' => true,
                    'created_by' => $admin->id ?? $superAdmin->id,
                ]
            );
        }
    }
}
