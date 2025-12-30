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
        
         Commands\BinaryIncomeJobs::class,
         Commands\RoiCron::class,
        Commands\LeadershipCron::class,
       
      
    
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
        //->timezone('America/New_York');
           $schedule->command('binary_income_jobs:cron')->dailyAt('23:45');
           $schedule->command('royalty:cron')->dailyAt('23:');
          $schedule->command('leadership_jobs:cron')->everyMinute();
          

          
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
