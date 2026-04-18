<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = [
            'Entrées' => [
                ['name' => 'Pain à l\'Ail', 'price' => 250, 'description' => 'Pain grillé au beurre d\'ail.'],
                ['name' => 'Ailes de Poulet', 'price' => 450, 'description' => 'Ailes croustillantes à la sauce épicée.'],
            ],
            'Plats Principaux' => [
                ['name' => 'Poulet Grillé', 'price' => 850, 'description' => 'Poulet tendre aux herbes et légumes.'],
                ['name' => 'Steak Frites', 'price' => 1200, 'description' => 'Steak grillé avec des frites croustillantes.'],
            ],
            'Desserts' => [
                ['name' => 'Gâteau au Chocolat', 'price' => 350, 'description' => 'Gâteau au chocolat riche avec de la crème fouettée.'],
                ['name' => 'Salade de Fruits', 'price' => 300, 'description' => 'Fruits frais de saison.'],
            ],
            'Boissons' => [
                ['name' => 'Jus d\'Orange Frais', 'price' => 200, 'description' => 'Pressé quotidiennement.'],
                ['name' => 'Thé à la Menthe', 'price' => 150, 'description' => 'Thé à la menthe algérien traditionnel.'],
            ],
        ];

        foreach ($categories as $categoryName => $products) {
            $category = Category::create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
            ]);

            foreach ($products as $productData) {
                Product::create([
                    'category_id' => $category->id,
                    'name' => $productData['name'],
                    'price' => $productData['price'],
                    'description' => $productData['description'],
                    'is_available' => true,
                ]);
            }
        }

        $this->call(AdminSeeder::class);
    }
}
