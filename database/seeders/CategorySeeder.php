<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'code' => 'KAT-01',
                'name' => 'Wisata Alam',
                'description' => 'ini adalah wisata alam',
            ],
            [
                'code' => 'KAT-02',
                'name' => 'Wisata Edukasi & Karst',
                'description' => 'ini adalah wisata edukasi',
            ],
            [
                'code' => 'KAT-03',
                'name' => 'Wisata Bahari',
                'description' => 'ini adalah wisata bahari',
            ],
        ];

        foreach($categories as $category) {
            Category::updateOrCreate([
                'code' => $category['code'], 
                'name' => $category['name'], 
                'description' => $category['description'], 
            ]);
        }
    }
}
