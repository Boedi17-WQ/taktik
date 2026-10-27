<?php

namespace Database\Seeders;

use App\Console\Commands\ImportSembakoCatalogCommand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class SembakoCatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Imports 25 realistic sembako products idempotently.
     */
    public function run(): void
    {
        Artisan::call('taktik:import-sembako-catalog');
        $this->command->info(Artisan::output());
    }
}
