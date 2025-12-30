<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\CronJob;


class RankCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rankjobs:cron';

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
          $reminders=CronJob::update_user_global_ranks();
         // \Log::info('Rank reward job executed');
       // return 0;
    }
}
