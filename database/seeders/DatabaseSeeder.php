<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuario de prueba
        User::create([
            'name' => 'Usuario Demo',
            'email' => 'demo@demo.com',
            'password' => Hash::make('password123'),
        ]);

        // Crear usuario administrativo
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin123'),
        ]);

        // Crear productos de prueba
        $products = [
            [
                'name' => 'Laptop Dell Inspiron 15',
                'description' => 'Laptop Dell Inspiron 15 con procesador Intel Core i5, 8GB RAM, 256GB SSD. Ideal para trabajo y entretenimiento.',
                'cost' => 650.00,
                'image' => 'products/laptop.jpg',
            ],
            [
                'name' => 'Mouse Logitech MX Master 3',
                'description' => 'Mouse inalámbrico de alto rendimiento con sensor de 4000 DPI, conexión Bluetooth y USB, batería recargable.',
                'cost' => 65.00,
                'image' => 'products/mouse.png',
            ],
            [
                'name' => 'Teclado Mecánico RGB',
                'description' => 'Teclado mecánico con switches azules, retroiluminación RGB personalizable, teclas programables.',
                'cost' => 85.00,
                'image' => '/products/keyboard.jpg',
            ],
            [
                'name' => 'Monitor Samsung 27"',
                'description' => 'Monitor LED de 27 pulgadas, resolución Full HD 1920x1080, tasa de refresco de 75Hz, panel IPS.',
                'cost' => 180.00,
                'image' => 'products/monitor.jpg',
            ],
            [
                'name' => 'Auriculares Sony WH-1000XM4',
                'description' => 'Auriculares inalámbricos con cancelación de ruido líder en la industria, hasta 30 horas de batería.',
                'cost' => 250.00,
                'image' => 'products/auriculares.jpg',
            ],
        ];

        foreach ($products as $product) {
            Product::create([
                'name' => $product['name'],
                'description' => $product['description'],
                'cost' => $product['cost'],
                'price' => round($product['cost'] * 1.30, 2), // 30% margen
                'image' => $product['image'],
            ]);
        }
    }
}