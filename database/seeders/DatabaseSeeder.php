<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use App\Models\Listing;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Etta Samuel',
            'email' => 'ettasamuel8@gmail.com'
        ]);

        Listing::factory(6)->create(
            ['user_id' => $user->id]
        );
        // Listing::create([
        //     'title' => 'laravel Senior Developer',
        //     'tags' => 'laravel, javascript',
        //     'company' => 'Acme Corp',
        //     'location' => 'Buea, South-West',
        //     'email' => 'email@email.com',
        //     'website' => 'https://www.acme.com',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit.
        //      Maxime esse temporibus eos, incidunt obcaecati nostrum quaerat sequi, neque voluptatem ad tenetur enim illo.
        //       Corrupti dignissimos totam fugit sequi porro ipsa facilis minus.
        //        Maxime, reprehenderit recusandae impedit magni facere animi eum?'
        // ]);

        // Listing::create([ 
        //     'title' => 'Full-Stack Engineer',
        //     'tags' => 'laravel, backend, api',
        //     'company' => 'Stark Industries',
        //     'location' => 'Douala, Littoral',
        //     'email' => 'email2@email.com',
        //     'website' => 'https://www.startindustries.com',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit.
        //      Maxime esse temporibus eos, incidunt obcaecati nostrum quaerat sequi, neque voluptatem ad tenetur enim illo.
        //      Corrupti dignissimos totam fugit sequi porro ipsa facilis minus.
        //      Maxime, reprehenderit recusandae impedit magni facere animi eum?'
    
        // ]);


    }
}
