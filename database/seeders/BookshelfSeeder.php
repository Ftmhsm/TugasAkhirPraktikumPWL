<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookshelfSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('bookshelves')->insert([
            [
                'code' => 'BS02',
                'name' => 'Cerpen',
            ],
            [
                'code' => 'BS03',
                'name' => 'Novel',
            ],
        ]);
    }
}
