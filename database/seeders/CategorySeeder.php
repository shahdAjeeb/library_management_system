<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $novels     = Category::firstOrCreate(['name' => 'روايات']);
        $philosophy = Category::firstOrCreate(['name' => 'فلسفة']);
        $drama      = Category::firstOrCreate(['name' => 'مسرحيات']);
        $mystery    = Category::firstOrCreate(['name' => 'غموض وتشويق']);
        $psychology = Category::firstOrCreate(['name' => 'علم نفس']);
        $stories    = Category::firstOrCreate(['name' => 'قصص قصيرة ورسائل']);


    }
}
