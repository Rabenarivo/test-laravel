<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have categories
        $categories = Category::all();
        
        if ($categories->isEmpty()) {
            $this->command->warn('Aucune catégorie trouvée. Veuillez créer des catégories d\'abord.');
            return;
        }

        $products = [
            [
                'name' => 'Ordinateur Portable Dell XPS 13',
                'price' => 1299.99,
                'category_id' => $categories->random()->id,
                'description' => 'Ordinateur portable haute performance avec écran 13 pouces.',
            ],
            [
                'name' => 'iPhone 15 Pro',
                'price' => 1199.00,
                'category_id' => $categories->random()->id,
                'description' => 'Dernier smartphone Apple avec puce A17 Pro.',
            ],
            [
                'name' => 'Samsung Galaxy S24',
                'price' => 899.00,
                'category_id' => $categories->random()->id,
                'description' => 'Smartphone Android avec écran AMOLED.',
            ],
            [
                'name' => 'MacBook Pro 14"',
                'price' => 2499.00,
                'category_id' => $categories->random()->id,
                'description' => 'MacBook Pro avec puce M3 Pro.',
            ],
            [
                'name' => 'Sony WH-1000XM5',
                'price' => 399.00,
                'category_id' => $categories->random()->id,
                'description' => 'Casque audio sans fil avec réduction de bruit.',
            ],
            [
                'name' => 'iPad Air',
                'price' => 699.00,
                'category_id' => $categories->random()->id,
                'description' => 'Tablette Apple avec écran Liquid Retina.',
            ],
            [
                'name' => 'Samsung Galaxy Tab S9',
                'price' => 599.00,
                'category_id' => $categories->random()->id,
                'description' => 'Tablette Android premium.',
            ],
            [
                'name' => 'AirPods Pro 2',
                'price' => 279.00,
                'category_id' => $categories->random()->id,
                'description' => 'Écouteurs sans fil avec ANC.',
            ],
            [
                'name' => 'Dell UltraSharp 27"',
                'price' => 549.00,
                'category_id' => $categories->random()->id,
                'description' => 'Moniteur 4K pour professionnels.',
            ],
            [
                'name' => 'Logitech MX Master 3S',
                'price' => 99.00,
                'category_id' => $categories->random()->id,
                'description' => 'Souris sans fil ergonomique.',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('Produits créés avec succès!');
    }
}
