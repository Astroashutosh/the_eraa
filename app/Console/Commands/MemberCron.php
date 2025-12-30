<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\Membership;
use App\Models\User;

class MemberCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'member:cron';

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

       $users=User::where('id','!=',1)->orderBy('id','asc')->get();

       foreach($users as $user1)
      {
       $team_size=getTeamChilds($user1->id);
        unset($GLOBALS['my_array']);

        $user=User::find($user1->id);
        $user->team_size=$team_size;
        $user->save();
      }
       \Log::info('Membership count jobs executed');

     // $dd=Membership::membership_expired_reminder();
     // \Log::info('Membership jobs executed');
      
       // return "job running for test";

    }
}
