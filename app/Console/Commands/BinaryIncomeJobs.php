<?php



namespace App\Console\Commands;



use Illuminate\Console\Command;
use App\Models\CronJob;
use DB;

class BinaryIncomeJobs extends Command

{

    /**

     * The name and signature of the console command.

     *

     * @var string

     */

    protected $signature = 'binary_income_jobs:cron';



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

       $reminders=CronJob::generate_matching_bonus();
        $cron=new CronJob;
        $cron->description='Matching Job executed';
        $cron->save();
        //DB::table('cron_jobs')->insert(['description'=>'Send weekly payout']);
         // \Log::info('binary_income_jobs cron job executed');

       // return 0;

    }

}

