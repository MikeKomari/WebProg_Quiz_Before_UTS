<?php

namespace Database\Seeders;

use App\Models\Writer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WriterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {


        Writer::insert([
          [
            'name'=> 'Alice Bethoven',
            'bio'=> 'Spesialis UI/UX',
            'photo'=>'/images/writers/alice.jpg'
          ],
          [
            'name'=> 'Han Putra',
            'bio'=> 'Spesialis Agile',
            'photo'=>'/images/writers/han.jpg'
          ],
          [
            'name'=> 'Kim Juun',
            'bio'=> 'Spesialis Interactive Multimedia',
            'photo'=>'/images/writers/juun21.jpg'
          ],
          [
            'name'=> 'Mike Arthur',
            'bio'=> 'Fullstack Developer',
            'photo'=>'/images/writers/sh.jpg'
          ]
        ]);
    }
}
