<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Department;
use App\Models\Counter;

class SeedBasics extends Command {
    protected $signature = 'seed:basics';
    protected $description = 'Seed departments and counters';

    public function handle() {
        Department::updateOrCreate(['_id'=>'FG'], ['name'=>'Figure','prefix'=>'FG']);
        Department::updateOrCreate(['_id'=>'CM'], ['name'=>'Comic','prefix'=>'CM']);
        Counter::updateOrCreate(['_id'=>'employee:FG'], ['seq'=>0]);
        Counter::updateOrCreate(['_id'=>'employee:CM'], ['seq'=>0]);
        Counter::updateOrCreate(['_id'=>'customer:CTM'], ['seq'=>0]);

        $this->info('Seeded departments & counters.');
        return self::SUCCESS;
    }
}
