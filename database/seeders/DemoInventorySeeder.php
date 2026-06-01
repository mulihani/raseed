<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DemoInventorySeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DemoInkCatalogSeeder::class,
            DemoOpeningBalanceSeeder::class,
        ]);
    }
}
