<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Citie;
use Illuminate\Support\Facades\File;

class CitieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       // $json = File::get(database_path('json/cities.json'));
         $json = File::get(path:'database/json/cities.json');
        $cities = collect(json_decode($json));

        // Insert each city
        $cities->each(function($citie) {
                 citie::Create([
                'id' => $citie->id,
                 'city_name' => $citie->city_name,
            ]);
        });
    }
    }
