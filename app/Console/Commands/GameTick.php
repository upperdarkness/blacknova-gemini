<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GameTick extends Command
{
    protected $signature = 'game:tick';
    protected $description = 'Regenerate turns and energy';

    public function handle()
    {
        // Give everyone 5 turns and regen energy based on engine level (approx)
        DB::statement("
            UPDATE ships 
            SET turns = LEAST(turns + 5, 1000),
                energy = LEAST(energy + 100, 5000)
        ");
        $this->info('Tick processed.');
    }
}