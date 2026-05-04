<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Website;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create sample clients
        $client1 = Client::create(['email' => 'client1@example.com']);
        $client2 = Client::create(['email' => 'client2@example.com']);

        // Create websites for client1
        Website::create(['client_id' => $client1->id, 'url' => 'https://google.com']);
        Website::create(['client_id' => $client1->id, 'url' => 'https://github.com']);
        Website::create(['client_id' => $client1->id, 'url' => 'https://laravel.com']);

        // Create websites for client2
        Website::create(['client_id' => $client2->id, 'url' => 'https://stackoverflow.com']);
        Website::create(['client_id' => $client2->id, 'url' => 'https://php.net']);
    }
}
