<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixMigrations extends Command
{
    protected $signature = 'fix:migrations';
    protected $description = 'Remove broken migration entries from the migrations table';

    public function handle()
    {
        $deleted = DB::table('migrations')
            ->where('migration', 'like', '%add_default_message_to_whats_app_configs_table%')
            ->delete();
        $this->info("Deleted $deleted broken migration entries.");
    }
}
