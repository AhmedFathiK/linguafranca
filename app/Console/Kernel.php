<?php

namespace App\Console;

use App\Console\Commands\ClearUnansweredStudentRevisionQuestions;
use App\Console\Commands\WeakenStudentsVocabAndGrammar;
use App\Console\Commands\CalcAndRecordStudentsProgress;
use App\Models\SiteSetting;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Log;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        ClearUnansweredStudentRevisionQuestions::class,
        WeakenStudentsVocabAndGrammar::class,
        CalcAndRecordStudentsProgress::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        $schedule->command('StudentsRevision:ClearUnansweredQuestions')->everyTwoHours();
        $schedule->command('Students:WeakenVocabAndGrammar')->daily();
        $schedule->command('Students:CalcAndRecordProgress')->lastDayOfMonth("23:30");
    /* 
        $schedule->call(function () {

            $site_settings = SiteSetting::first();
            $site_settings->name = "Top  2";
            $site_settings->save();
            
        Log::info('Working333');

        })->everyTwoMinutes(); */
        $schedule->call(function () {

            // your schedule code
            Log::info('Working');
            Log::channel('single')->info('Your message');
            $site_settings = SiteSetting::first();
            $site_settings->currency_to_coins = $site_settings->currency_to_coins + 1;
            $site_settings->save();
        })->everyMinute();



    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
