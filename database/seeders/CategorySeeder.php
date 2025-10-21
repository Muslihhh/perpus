<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Fiksi'],
            ['name' => 'Novel Remaja'],
            ['name' => 'Nonfiksi'],
            ['name' => 'Fantasi'],
            ['name' => 'Komik'],
            ['name' => 'Edukasi'],
            ['name' => 'Biografi'],
            ['name' => 'Sejarah'],
            ['name' => 'Teknologi'],
            ['name' => 'Agama'],
            ['name' => 'Kesehatan'],
            ['name' => 'Kuliner'],
            ['name' => 'Travel'],
            ['name' => 'Seni & Budaya'],
            ['name' => 'Psikologi'],
            ['name' => 'Ekonomi & Bisnis'],
            ['name' => 'Politik & Hukum'],
            ['name' => 'Lingkungan & Alam'],
            ['name' => 'Olahraga'],
            ['name' => 'Hobi & Kerajinan'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
