<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use DB;
use App\Models\CronJob;

class LeadershipCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'leadership_jobs:cron';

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

       $reminders=CronJob::generate_milestone_bonus();

        $cron=new CronJob;
        $cron->description='Milestone Job executed';
        $cron->save();
        
        //  $reminders=CronJob::leadership_bonus_jobs();

          //\Log::info('Daily roi job executed');
      
       //return "job running for test";
      //  return 0;
    }
}
