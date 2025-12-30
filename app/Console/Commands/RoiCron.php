<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use DB;
use App\Models\CronJob;

class RoiCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'roi:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        
          $reminders=CronJob::RoiJobs();
           $cron=new CronJob;
        $cron->description='Roi Job executed';
        $cron->save();
         // \Log::info('Daily roi job executed');
       //return "job running for test";
        //  return 0;
    }
}
