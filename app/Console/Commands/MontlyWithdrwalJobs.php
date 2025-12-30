<?php



namespace App\Console\Commands;



use Illuminate\Console\Command;
use App\Models\CronJob;
use DB;

class MontlyWithdrwalJobs extends Command

{

    /**

     * The name and signature of the console command.

     *

     * @var string

     */

    protected $signature = 'generateMonthlyPayoutJobs:cron';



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



       //$reminders=CronJob::levelIncomeJobs();
       $reminders=CronJob::generateMonthlyPayoutJobs();
        //DB::table('cron_jobs')->insert(['description'=>'Send weekly payout']);
          \Log::info('Monthly Withdrwal cron job executed');

       // return 0;

    }

}

