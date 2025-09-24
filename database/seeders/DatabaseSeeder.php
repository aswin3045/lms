<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Course;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::create([ 'name'=>'Admin','email'=>'admin@example.com','password'=>Hash::make('password'),'role'=>'admin' ]);
        User::create([ 'name'=>'Student','email'=>'student@example.com','password'=>Hash::make('password'),'role'=>'student' ]);

        Course::create([ 'title'=>'Intro to Laravel','description'=>'Basics of Laravel','price'=>49.99 ]);
        Course::create([ 'title'=>'Advanced PHP','description'=>'OOP and Patterns','price'=>79.99 ]);
    }
}
