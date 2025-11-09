<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Writer;

class WriterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Writer::insert([
            [
                'name' => 'John Doe',
                'description' => 'Expert in Data Science'
            ],
            [
                'name' => 'Jane Smith',
                'description' => 'Network Security Specialist'
            ],
        ]);
    }
}
