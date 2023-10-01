<?php

namespace Database\Seeders;

use App\Models\IndicadorItem;
use Illuminate\Database\Seeder;

class IndicadorItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        IndicadorItem::factory(500)->create();
    }
}
