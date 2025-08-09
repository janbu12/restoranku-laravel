<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['category_name' => 'Makanan', 'description' => 'Kategori untuk makanan'],
            ['category_name' => 'Minuman', 'description' => 'Kategori untuk minuman'],
        ];

        DB::table('categories')->insert($categories);
    }
}
