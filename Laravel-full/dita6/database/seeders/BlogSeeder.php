<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Blog::create([
            'title'=>'First Post',
            'post'=>'Hello Laravel'
        ]);

        $faker = Faker::create();
        for ($i = 0; $i < 10; $i++) {
            Blog::create([
                'title' => $faker->sentence,
                'post' => $faker->paragraph,
            ]);
        }
    }
}
