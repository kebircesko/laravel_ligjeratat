<?php

namespace Database\Seeders;

use App\Models\Idea;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Seeder mbush databazën me shembuj kur ekzekutojmë migrate --seed ose db:seed.
    public function run(): void
    {
        foreach ([['title' => 'Klubi i robotikës', 'description' => 'Të ndërtojmë robotë pas mësimit.'], ['title' => 'Biblioteka digjitale', 'description' => 'Të ndajmë libra dhe burime mësimore.']] as $data) {
            // Kërkojmë sipas titullit; nëse ekziston, nuk krijojmë një ide demo të dytë.
            Idea::firstOrCreate(['title' => $data['title']], $data);
        }
    }
}
