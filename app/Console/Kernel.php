<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        // \App\Console\Commands\ImportWorldLocations::class, // removed
        // \App\Console\Commands\ListWorldTables::class, // removed
    // \App\Console\Commands\ListStatesColumns::class, // removed
    // \App\Console\Commands\ListCountriesColumns::class, // removed
    // \App\Console\Commands\ListCitiesColumns::class, // removed
    \App\Console\Commands\CountCities::class,
    ];

    protected function schedule(Schedule $schedule): void
    {
        //
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
    }
}
