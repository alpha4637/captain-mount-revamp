<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Location;

class CountCities extends Command
{
    protected $signature = 'locations:count-cities';
    protected $description = 'Count the number of city locations in the database';

    public function handle()
    {
        $count = Location::where('type', 'city')->count();
        $this->info('City locations count: ' . $count);
        return 0;
    }
}
