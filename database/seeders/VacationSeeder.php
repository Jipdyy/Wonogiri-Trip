<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Vacation;
use Illuminate\Database\Seeder;

class VacationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::pluck('id', 'code');
        $fallbackId = Category::firstOrFail()->id;

        $codes = ['KAT-01', 'KAT-02', 'KAT-03'];
        $categoryIds = [];

        foreach($codes as $code) {
            $categoryIds[$code] = $categories[$code] ?? $fallbackId;
        }

        $vacations = [
            [
                'category_id' => $categoryIds['KAT-01'],
                'code' => 'PAKET-001',
                'name' => 'Air Terjun Girimanik',
                'location' => 'Girimanik',
                'price' => '5000',
                'kuota' => '50',
                'status' => 'Tersedia',
            ],  
            [
                'category_id' => $categoryIds['KAT-02'],
                'code' => 'PAKET-002',
                'name' => 'Museum Karst',
                'location' => 'Pokoh Kidul',
                'price' => '2000',
                'kuota' => '10',
                'status' => 'Tersedia',
            ],  
            [
                'category_id' => $categoryIds['KAT-03'],
                'code' => 'PAKET-003',
                'name' => 'Taman Safari',
                'location' => 'Jatiroto',
                'price' => '15000',
                'kuota' => '50',
                'status' => 'Nonaktif',
            ],  
            [
                'category_id' => $categoryIds['KAT-01'],
                'code' => 'PAKET-004',
                'name' => 'Candi Muncar',
                'location' => 'Girimarto',
                'price' => '10000',
                'kuota' => '20',
                'status' => 'Tersedia',
            ],  
            [
                'category_id' => $categoryIds['KAT-02'],
                'code' => 'PAKET-005',
                'name' => 'Museum Mie Ayam',
                'location' => 'Sidoharjo',
                'price' => '5000',
                'kuota' => '15',
                'status' => 'Tersedia',
            ],  
        ];

        foreach($vacations as $vacation) {
            Vacation::updateOrCreate([
                'category_id' => $vacation['category_id'],
                'code' => $vacation['code'],
                'name' => $vacation['name'],
                'location' => $vacation['location'],
                'price' => $vacation['price'],
                'kuota' => $vacation['kuota'],
                'status' => $vacation['status'],
            ]);
        };
    }
}
