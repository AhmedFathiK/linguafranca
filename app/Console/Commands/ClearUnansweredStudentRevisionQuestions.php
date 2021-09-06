<?php

namespace App\Console\Commands;

use App\Models\StudentsQuizzesQuestion;
use Illuminate\Console\Command;

class ClearUnansweredStudentRevisionQuestions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'StudentsRevision:ClearUnansweredQuestions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear the questions that students leave unanswered during revisions every 24 hours.';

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
        $yesterday = date("Y-m-d H:i:s", time() - 86400);
        StudentsQuizzesQuestion::where("quiz_id", -1)
                                ->where("answered_right", null)
                                ->where('created_at', '<=', $yesterday)
                                ->delete();
    }
}
