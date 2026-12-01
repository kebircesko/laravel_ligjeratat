<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Idea;
use App\Models\User;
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
        // Llogari vetëm për demonstrim lokal; modeli User e ruan fjalëkalimin si hash.
        $user = User::firstOrCreate(['email' => 'nxenesi@example.com'], ['name' => 'Nxënësi Demo', 'password' => 'MesojLaravel123!']);
        foreach ([['title' => 'Klubi i robotikës', 'description' => 'Të ndërtojmë robotë pas mësimit.'], ['title' => 'Biblioteka digjitale', 'description' => 'Të ndajmë libra dhe burime mësimore.']] as $data) {
            $data['category_id'] = $category->id;
            $data['user_id'] = $user->id;
            // Kërkojmë sipas titullit; nëse ekziston, nuk krijojmë një ide demo të dytë.
            Idea::firstOrCreate(['title' => $data['title']], $data);
        }
    }
}
