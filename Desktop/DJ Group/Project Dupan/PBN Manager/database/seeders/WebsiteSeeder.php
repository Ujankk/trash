<?php

namespace Database\Seeders;

use App\Models\Website;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WebsiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Website::factory()->create([
            'name' => 'wordpress.test',
            'url' => 'http://wordpress.test',
            'token' => 'qwerty123',
            'user_log' => 'admin',
            'user_pwd' => 'admin'
        ]);
    }
}
