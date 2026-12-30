<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name_ar' => 'روايات',            'name_en' => 'Novels'],
            ['name_ar' => 'فلسفة',             'name_en' => 'Philosophy'],
            ['name_ar' => 'مسرحيات',           'name_en' => 'Drama & Plays'],
            ['name_ar' => 'غموض وتشويق',       'name_en' => 'Mystery & Thriller'],
            ['name_ar' => 'علم نفس',           'name_en' => 'Psychology'],
            ['name_ar' => 'قصص قصيرة ورسائل', 'name_en' => 'Short Stories & Letters'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['name_ar' => $category['name_ar']],
                $category
            );
        }
    }
}
