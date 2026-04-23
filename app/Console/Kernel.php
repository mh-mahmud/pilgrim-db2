<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        \App\Console\Commands\Inspire::class,
//      \App\Console\Commands\LogDemo::class,
        \App\Console\Commands\FileTransfer::class,
        \App\Console\Commands\PilgrimArchive::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('inspire')
                 ->hourly();

//        $schedule->command('log:demo 5')->everyMinute();

//        $schedule->command('file:transfer 5')->hourly();
    }
}
