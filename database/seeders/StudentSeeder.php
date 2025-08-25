<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use Illuminate\Support\Facades\File;



class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       // File::get(database_path('json/students.json'));
         $json = File::get(path:'database/json/students.json');
        $students = collect(json_decode($json));

        $students->each(function($students) {
            Student::Create([
                'name' => $students->name,
                 'email' => $students->email,
                  'age' => $students->age,
                   'city' => $students->city,
               
            ]);
        });
    }
}
