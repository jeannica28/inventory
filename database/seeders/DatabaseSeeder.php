<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user safely
        User::firstOrCreate(
            ['email' => 'admin@inventory.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
            ]
        );

        // Create categories safely
        $categories = [
            ['name' => 'Electronics', 'description' => 'Electronic devices and accessories'],
            ['name' => 'Furniture', 'description' => 'Office and home furniture'],
            ['name' => 'Accessories', 'description' => 'Various accessories and peripherals'],
            ['name' => 'Supplies', 'description' => 'Office and general supplies'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['name' => $category['name']], $category);
        }

        // Create suppliers safely
        $suppliers = [
            ['name' => 'Tech Supplies Inc', 'email' => 'contact@techsupplies.com', 'phone' => '+1234567890'],
            ['name' => 'Office Depot', 'email' => 'sales@officedepot.com', 'phone' => '+0987654321'],
            ['name' => 'Global Electronics', 'email' => 'info@globalelectronics.com', 'phone' => '+1122334455'],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::firstOrCreate(['email' => $supplier['email']], $supplier);
        }

        // Create products safely (only if no products exist)
        if (Product::count() === 0) {
            Product::factory(50)->create();
        }
    }
}
