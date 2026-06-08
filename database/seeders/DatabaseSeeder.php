<?php

namespace Database\Seeders;


use App\Models\Patient;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {





        $this->call([
            PermissionSeeeder::class, 
            RoleSeeeder::class,   
            UserSeeder::class,



   
      

       ]);

       Patient::factory(10)->create();
            
/* 
        User::factory()->create([
            
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('12345678'),

        ]); */
    }
}
