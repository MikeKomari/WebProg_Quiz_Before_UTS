<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Writer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

          $multimedia = Category::where('string', 'interactive-multimedia')->first();
        $software = Category::where('string', 'software-engineering')->first();

        $alice = Writer::where('name', 'Alice Bethoven')->first();
        $han = Writer::where('name', 'Han Putra')->first();
        $juun = Writer::where('name', 'Kim Juun')->first();
        $mike = Writer::where('name', 'Mike Arthur')->first();

        Article::insert([
            
            [
                'title' => 'Fundamentals of User Experience Design',
                'excerpt' => 'Pelajari prinsip dasar UX untuk meningkatkan kepuasan pengguna.',
                'content' => $faker->paragraph(200),
                'image' => 'https://img.freepik.com/free-vector/video-marketing-isometric-concept_1284-10903.jpg?semt=ais_hybrid&w=740&q=80',
                'category_id' => $multimedia->id,
                'writer_id' => $alice->id,
                'published_at' => now()->subDays(12),
                'views' => 150,
            ],
            [
                'title' => 'Design Thinking in Interactive Media',
                'excerpt' => 'Pendekatan Design Thinking membantu menciptakan solusi yang berpusat pada pengguna.',
                'content' => $faker->paragraph(200),
                'image' => 'https://img.freepik.com/free-vector/video-marketing-isometric-concept_1284-10903.jpg?semt=ais_hybrid&w=740&q=80',
                'category_id' => $multimedia->id,
                'writer_id' => $alice->id,
                'published_at' => now()->subDays(9),
                'views' => 180,
            ],
            [
                'title' => 'Wireframing and Prototyping Tools for UX Designers',
                'excerpt' => 'Gunakan alat bantu modern seperti Figma dan Adobe XD untuk mempercepat proses desain.',
                'content' => $faker->paragraph(200),
                'image' => 'https://img.freepik.com/free-vector/programmer-working-flat-style_52683-15041.jpg?semt=ais_hybrid&w=740&q=80',
                'category_id' => $multimedia->id,
                'writer_id' => $alice->id,
                'published_at' => now()->subDays(7),
                'views' => 210,
            ],

          
            [
                'title' => 'Getting Started with Agile Methodology',
                'excerpt' => 'Pahami prinsip Agile dan mengapa metodologi ini populer di dunia software engineering.',
                'content' => $faker->paragraph(200),
                'image' => 'https://img.freepik.com/free-vector/programmer-working-flat-style_52683-15041.jpg?semt=ais_hybrid&w=740&q=80',
                'category_id' => $software->id,
                'writer_id' => $han->id,
                'published_at' => now()->subDays(14),
                'views' => 300,
            ],
            [
                'title' => 'Managing Software Projects with Scrum',
                'excerpt' => 'Scrum membantu tim fokus pada value delivery dan komunikasi yang efektif.',
                'content' => $faker->paragraph(200),
                'image' => 'https://img.freepik.com/free-vector/programmer-working-flat-style_52683-15041.jpg?semt=ais_hybrid&w=740&q=80',
                'category_id' => $software->id,
                'writer_id' => $han->id,
                'published_at' => now()->subDays(10),
                'views' => 190,
            ],
            [
                'title' => 'Code Review Best Practices',
                'excerpt' => 'Code review bukan hanya soal menemukan bug, tapi juga berbagi pengetahuan.',
                'content' => $faker->paragraph(200),
                'image' => 'https://img.freepik.com/free-vector/programmer-working-flat-style_52683-15041.jpg?semt=ais_hybrid&w=740&q=80',
                'category_id' => $software->id,
                'writer_id' => $han->id,
                'published_at' => now()->subDays(5),
                'views' => 260,
            ],

            [
                'title' => 'Understanding MVC Architecture in Laravel',
                'excerpt' => 'Struktur MVC memudahkan pengembangan web yang modular dan terorganisir.',
                'content' => $faker->paragraph(200),
                'image' => 'https://img.freepik.com/free-vector/programmer-working-flat-style_52683-15041.jpg?semt=ais_hybrid&w=740&q=80',
                'category_id' => $software->id,
                'writer_id' => $mike->id,
                'published_at' => now()->subDays(8),
                'views' => 220,
            ],
            [
                'title' => 'Database Seeding and Faker in Laravel',
                'excerpt' => 'Pelajari cara cepat mengisi data dummy menggunakan seeder dan Faker.',
                'content' => $faker->paragraph(200),
                'image' => 'https://img.freepik.com/free-vector/programmer-working-flat-style_52683-15041.jpg?semt=ais_hybrid&w=740&q=80',
                'category_id' => $software->id,
                'writer_id' => $mike->id,
                'published_at' => now()->subDays(6),
                'views' => 240,
            ],
            [
                'title' => 'Optimizing Laravel Performance',
                'excerpt' => 'Tingkatkan performa aplikasi Laravel dengan cache, queue, dan eager loading.',
                'content' => $faker->paragraph(200),
                'image' => 'https://img.freepik.com/free-vector/programmer-working-flat-style_52683-15041.jpg?semt=ais_hybrid&w=740&q=80',
                'category_id' => $software->id,
                'writer_id' => $mike->id,
                'published_at' => now()->subDays(4),
                'views' => 310,
            ],

            [
                'title' => 'Immersive Technology in Education',
                'excerpt' => 'Teknologi AR/VR dapat meningkatkan efektivitas pembelajaran interaktif.',
                'content' => $faker->paragraph(200),
                'image' => 'https://img.freepik.com/free-vector/video-marketing-isometric-concept_1284-10903.jpg?semt=ais_hybrid&w=740&q=80',
                'category_id' => $multimedia->id,
                'writer_id' => $juun->id,
                'published_at' => now()->subDays(11),
                'views' => 270,
            ],
            [
                'title' => 'The Future of Interactive Multimedia Learning',
                'excerpt' => 'Interaktifitas adalah kunci untuk pembelajaran digital di masa depan.',
                'content' => $faker->paragraph(200),
                'image' => 'https://img.freepik.com/free-vector/video-marketing-isometric-concept_1284-10903.jpg?semt=ais_hybrid&w=740&q=80',
                'category_id' => $multimedia->id,
                'writer_id' => $juun->id,
                'published_at' => now()->subDays(9),
                'views' => 330,
            ],
            [
                'title' => 'Creating Augmented Reality Experiences',
                'excerpt' => 'Panduan membuat pengalaman AR sederhana untuk platform web.',
                'content' => $faker->paragraph(200),
                'image' => 'https://img.freepik.com/free-vector/video-marketing-isometric-concept_1284-10903.jpg?semt=ais_hybrid&w=740&q=80',
                'category_id' => $multimedia->id,
                'writer_id' => $juun->id,
                'published_at' => now()->subDays(3),
                'views' => 350,
            ],
        ]);
    }
}
