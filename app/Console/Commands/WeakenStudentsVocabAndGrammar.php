<?php

namespace App\Console\Commands;

use App\Models\StudentsGrammarRule;
use App\Models\StudentsVocab;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class WeakenStudentsVocabAndGrammar extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'Students:WeakenVocabAndGrammar';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This is to weaken student vocab and grammar every day so that the student would need to review them again';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $vocab = StudentsVocab::where("strength", ">", 0)->update([
            'strength' => DB::raw('strength-1')
        ]);
        $grammar = StudentsGrammarRule::where("strength", ">", 0)->update([
            'strength' => DB::raw('strength-1')
        ]);
    }
}
