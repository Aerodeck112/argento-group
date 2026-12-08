<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Initial content only. No user accounts are seeded: the first administrator
     * is created by install.php with a password chosen during installation.
     * GroupSeeder runs first: the pages and menus link to the technologies it creates.
     */
    public function run(): void
    {
        $this->call(GroupSeeder::class);
        $this->call(ContentSeeder::class);
        $this->call(RateCardSeeder::class);
    }
}
