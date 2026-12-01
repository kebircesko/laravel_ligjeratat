<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Idea;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Seeder mbush databazën me shembuj kur ekzekutojmë migrate --seed ose db:seed.
    public function run(): void
    {
        // Krijojmë kategoritë vetëm nëse mungojnë, që përsëritja të mos i dyfishojë.
        $category = Category::firstOrCreate(['name' => 'Teknologji']);
        Category::firstOrCreate(['name' => 'Mjedis']);
        Category::firstOrCreate(['name' => 'Sport']);
        foreach ([['title' => 'Klubi i robotikës', 'description' => 'Të ndërtojmë robotë pas mësimit.'], ['title' => 'Biblioteka digjitale', 'description' => 'Të ndajmë libra dhe burime mësimore.']] as $data) {
            $data['category_id'] = $category->id;
            // Kërkojmë sipas titullit; nëse ekziston, nuk krijojmë një ide demo të dytë.
            Idea::firstOrCreate(['title' => $data['title']], $data);
        }
    }
}
