<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use App\Models\Category;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Etudiant Test ',
            'email' => 'etudiant@ecole.ma',
            'password'=>bcrypt('password123'),

        ]);
    
       $catInfo=Category ::create(['name' => 'Informatique & TP']);
      Book :: create([
        'title' =>'    python et java',
        'author' => 'Sarah Alami',
        'description' => 'Into aux algorithmes de machine learing ',
        'category_id'=> $catInfo->id,
      ]);
    }
}
