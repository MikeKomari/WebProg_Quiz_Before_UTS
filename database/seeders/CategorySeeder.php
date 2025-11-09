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
        Category::insert([
          ['name'=>'Interactive Multimedia', 'string'=>'interactive-multimedia'],
          ['name'=>'Software Engineering', 'string'=>'software-engineering']
        ]);
    }
}
