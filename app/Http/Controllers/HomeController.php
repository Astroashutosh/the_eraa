<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Income;
use App\Models\WithdrawMethod;
use App\Models\WithdrawTransaction;
use App\Models\LeadershipReward;
use App\Models\BusinessValue;
use Auth;
use Illuminate\Support\Facades\Session;
use App\Models\Package;
use App\Models\Product;
use App\Models\Deposit;
use App\Models\Gateway;
use App\Models\Membership;
use App\Models\LogActivity;
use App\Models\LendingLog;
use Carbon\Carbon;
use App\Models\RoiTransaction;
use App\Models\MemberExtra;
use App\Models\Chat;
use App\Models\UserWallet;
use App\Models\UserPersonalDetail;
use App\Models\KycRequest;
use App\Models\Transpin;
use App\Models\PoolTeam;
use App\Models\Pool2Team;
// use App\Models\Order;
// use App\Models\OrderDetail;
use App\Models\Sale;
use App\Models\EStore\Cart;
use App\Models\EStore\Order;
use App\Models\EStore\GeneralSetting;
use App\Models\EStore\OrderDetail;
use App\Models\EStore\ProductStock;
use App\Models\EStore\ShippingMethod;
use App\Models\PandingRegistration;

use App\Models\Pool3Team;
use App\Models\PaymentReceipt;
use App\Models\GlobalPosition;
use Illuminate\Support\Str;
use App\Models\Admin\Franchise;
use App\Models\Allowance;
use App\Models\ClaimHistory;
use App\Models\InvestLog;
use App\Models\InvestmentLogs;
use App\Models\PackageInvestment;
use App\Models\StakeGameHistory;
use DB;
use PDF;
use DataTables;

use App\Models\RegisterPayment;
use App\Models\Round;
use App\Models\RoyaltyAchievedHistory;
use App\Models\RoyaltyPlan;
use App\Models\TokenSetting;
use App\Models\TransferRecord;
use App\Models\UserMonthlyBusiness;
use Illuminate\Support\Facades\Validator;
use RazerMerchantServices\Payment;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
    $gateway = Gateway::find(10);
    $this->RMS_MERCHANT_ID = $gateway->val1;
    $this->RMS_VERIFY_KEY = $gateway->val2;
    $this->RMS_SECRET_KEY = $gateway->val3;
    $this->RMS_ENVIRONMENT = $gateway->mode;

    $this->middleware('auth');
  }
  /**
   * Show the application dashboard.
   *
   * @return \Illuminate\Contracts\Support\Renderable
   */
  public function index()
  {

    $s_id =  session()->get('session_id');

    //return view('home');
    $data['page_title'] = ' Dashboard';
    $data['users'] = User::where('referral_id', Auth::user()->id)->count();
    $data['referrals_count'] = User::where('referral_id', Auth::user()->id)->orderBy('id', 'desc')->count();
    $data['logs'] = LogActivity::where('user_id', Auth::user()->id)->orderBy('id', 'desc')->limit(5)->get();
    $data['trans'] = Transaction::where('user_id', Auth::user()->id)->orderBy('updated_at', 'desc')->limit(5)->get();
    $data['performance_bonus'] = Income::where('user_id', Auth::user()->id)->whereIn('type', ['performance_bonus'])->sum('amount');
    $data['referral_income'] = Income::where('user_id', Auth::user()->id)->whereIn('type', ['R', 'RR'])->sum('amount');
    $data['binary_income'] = Income::where('user_id', Auth::user()->id)->where('type', 'B')->sum('amount');
    //  $data['leadership_bonus'] = LeadershipReward::where('user_id', Auth::user()->id)->sum('cash_incentive');
    $data['earning'] = RoiTransaction::where('user_id', Auth::user()->id)->sum('amount');
    //->whereDate('created_at',date('Y-m-d'))
    $data['activation'] = LendingLog::where('user_id', Auth::id())->first();
    $data['package'] = Package::first();
    $data['user_wallet'] = UserWallet::where('user_id', Auth::id())->first();
    //$data['franchise'] = Franchise::where('user_id', Auth::id())->first();
    $data['binary'] = MemberExtra::where('user_id', Auth::id())->first();
    $data['total_withdrawals'] = WithdrawTransaction::where('user_id', Auth::id())->where('status', '!=', 3)->sum('total_amount');
    $invest = [];
    $coins = [];
    $months = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];
    $data['years'] = LendingLog::where('user_id', Auth::user()->id)->selectRaw('year(created_at) year')
      ->groupBy('year')
      ->orderBy('year', 'desc')
      ->limit(5)
      ->get();
    foreach ($months as $mo) {
      $invest1 = LendingLog::where('user_id', Auth::user()->id)->whereMonth('created_at', $mo)->whereYear('created_at', date('Y'))->sum('lend_amount');
      $coins1 = RoiTransaction::where('user_id', Auth::user()->id)->whereMonth('created_at', $mo)->whereYear('created_at', date('Y'))->sum('amount');
      $invest[] = $invest1;
      $coins[] = $coins1;
    }


    // $downlines=getDownlineChilds(Auth::id());
    //  unset($GLOBALS['my_binary_array']);



    // $data['personal_pv']=Order::where('user_id',Auth::id())->sum('total_pv');

    // $data['group_pv']=0;
    // if(!empty($downlines))
    // {
    //  $data['group_pv']=Order::whereIn('user_id',$downlines)->sum('total_pv');   
    // }



    $data['unlock_next_eraa'] = $data['user_wallet']
      ? ($data['user_wallet']->capping - $data['user_wallet']->total_earning)
      : 0;


    $data['roi_income'] = Income::where('user_id', Auth::user()->id)->sum('amount');


    $data['capping'] = $data['user_wallet']->capping_5x - $data['user_wallet']->total_earning;

    $data['personal_pv'] = selfAllPV(Auth::user()->id);
    $data['autopool_income'] = Income::where('user_id', Auth::user()->id)
      ->where('type', 'pool_bonus')->sum('amount');

    $data['group_pv'] = groupAllPV(Auth::user()->id);

    $data['this_user'] = User::find(Auth::user()->id);


    return view('manage.user.dashboard.index', $data);
  }


  public function wallet()
  {
    $data['page_title'] = ' Dashboard';
    $data['user_wallet'] = UserWallet::where('user_id', Auth::id())->first();
    return view('manage.user.transfer.wallet', $data);
  }

  public function update_profile()
  {
    $data['page_title'] = 'My Profile';
    $data['user'] =   User::find(Auth::user()->id);
    $data['profile'] = UserPersonalDetail::where('user_id', Auth::id())->first();


    $referralId = Auth::user()->referral_id;
    $sponsor = User::where('id', $referralId)->first();
    $data['sponsor_id'] = $sponsor ? $sponsor->username : 'N/A';

    $data['package'] = Package::where('id', Auth::user()->package_id)->first();


    return view('manage.user.profile.update_profile', $data);
  }
  public function change_password()
  {
    $data['page_title'] = 'Change Password';
    $data['general'] = User::find(Auth::user()->id);;
    return view('manage.user.setting.change_password', $data);
  }
  public function updatepassword(Request $request)
  {
    // echo "<pre>";print_r($request->all());die;  
    if (!(Hash::check($request->old_password, Auth::user()->password))) {
      return redirect()->back()->with("error", "Your current password does not matches with the password you provided. Please try again.");
    }
    if (strcmp($request->old_password, $request->password) == 0) {
      //Current password and new password are lk
      return redirect()->back()->with("error", "New Password cannot be same as your current password. Please choose a different password.");
    }
    $request->validate([
      'old_password' => 'required',
      'password' => 'required|min:6|max:15|confirmed',
    ]);
    $pass = $request->password;
    $user = Auth::user();
    $user->password = Hash::make($pass);
    $user->save();
    if ($user) {
      //  Auth::logout();
      // $request->session()->invalidate(); 
      //  $request->session()->regenerateToken(); 
      Session::flash('utype', 'address');
      return redirect()->back()->with("msg", "Password updated successfully");
    } else {
      return redirect()->back()->with("delmsg", "Server busy, please try later");
    }
    // return redirect()->back();
  }
  public function my_referrals()
  {
    $data['page_title'] = 'My Referrals';
    // $data['users']=User::where('referral_id',Auth::user()->id)->orderBy('id','asc')->get();    
    $data['users'] = User::select('users.*', 'member_extras.left_total_bv', 'member_extras.right_total_bv')->join('member_extras', 'users.id', 'member_extras.user_id')->where('users.referral_id', Auth::user()->id)->where('users.id', '!=', '1')->orderBy('users.id', 'asc')->get();
    $data['mysponsor'] = User::where('id', Auth::user()->referral_id)->orderBy('id', 'asc')->where('id', '!=', '1')->get();
    return view('manage.user.network.my_referrals', $data);
  }
  public function tree_view($package_id = '')
  {
    $data['page_title'] = 'Tree View';
    if (empty($package_id)) {
      $package_id = 1;
    }
    $cycle = 1;
    $data['pack_id'] = $package_id;
    if ($package_id == 1) {
      //,'cycle'=>$cycle
      $data['pools'] = PoolTeam::where(['user_id' => Auth::id()])->whereIn('status', ['0', '1'])->orderBy('id', 'desc')->limit(1)->get();
    } elseif ($package_id == 2) {
      $data['pools'] = Pool2Team::where(['user_id' => Auth::id()])->whereIn('status', ['0', '1'])->orderBy('id', 'desc')->limit(1)->get();
    } elseif ($package_id == 3) {
      $data['pools'] = Pool3Team::where(['user_id' => Auth::id()])->whereIn('status', ['0', '1'])->orderBy('id', 'desc')->limit(1)->get();
    }
    return view('manage.user.network.board_view', $data);
  }
  public function board_tree_view($package_id, $team_id)
  {
    $data['page_title'] = ' Tree View';
    $data['back'] = 'no';
    if (empty($package_id)) {
      return redirect('tree-view')->with('delmsg', 'No tree found');
    } elseif (empty($team_id)) {
      return redirect('tree-view')->with('delmsg', 'No tree found');
    } else {
      $team_id = decrypt($team_id);
      if ($package_id == 1) {
        $data['root'] = PoolTeam::where(['id' => $team_id])->whereIn('status', ['0', '1'])->first();
        if (!empty($data['root'])) {
          $package = DB::table('plans')->where('id', $package_id)->first();
          $data['package_id'] = $package_id;
          $data['pack'] = $package->title;
          $data['cycle'] = 1;
        } else {
          return redirect('tree-view')->with('delmsg', 'No tree found');
        }
        return view('manage.user.network.board_tree_view', $data);
      } elseif ($package_id == 2) {
        $data['root'] = Pool2Team::where(['id' => $team_id])->whereIn('status', ['0', '1'])->first();
        if (!empty($data['root'])) {
          $package = DB::table('plans')->where('id', $package_id)->first();
          $data['package_id'] = $package_id;
          $data['pack'] = $package->title;
          $data['cycle'] = 1;
        } else {
          return redirect('tree-view')->with('delmsg', 'No tree found');
        }
        return view('manage.user.network.board_tree_view2', $data);
      } elseif ($package_id == 3) {
        $data['root'] = Pool3Team::where(['id' => $team_id])->whereIn('status', ['0', '1'])->first();
        if (!empty($data['root'])) {
          $package = DB::table('plans')->where('id', $package_id)->first();
          $data['package_id'] = $package_id;
          $data['pack'] = $package->title;
          $data['cycle'] = 1;
        } else {
          return redirect('tree-view')->with('delmsg', 'No tree found');
        }
        return view('manage.user.network.board_tree_view3', $data);
      }
    }
  }
  public function my_team($username = "")
  {
    $data['page_title'] = 'My Binary Tree';
    $data['back'] = 'no';
    if ($username == "") {
      $data['username'] = Auth::user()->username;
    } else {
      $user = User::where(['username' => $username])->first();
      if (!empty($user)) {
        $data['back'] = 'yes';
        $data['username'] = $username;
      } else {
        return redirect('my-tree')->with('delmsg', 'No tree found');
      }
    }
    return view('manage.user.network.my_team', $data);
  }
  public function my_binary_team($username = "")
  {
    $data['page_title'] = 'My Binary Tree';
    $data['back'] = 'no';
    if ($username == "") {
      $data['username'] = Auth::user()->username;
    } else {
      $user = User::where(['username' => $username])->first();
      if (!empty($user)) {
        $data['back'] = 'yes';
        $data['username'] = $username;
      } else {
        return redirect('my-binary-tree')->with('delmsg', 'No tree found');
      }
    }

    $data['rank_id'] = Auth::user()->rank_id;
    $data['child_id'] = Auth::user()->id;
    return view('manage.user.network.my_binary_team', $data);
  }
  public function get_binary_team(Request $request)
  {
    $username = $request->username;
    //$exp = explode("_", $request->username);
    // /     echo explode(, string)
    // print_r($exp);die;
    $data['back_id'] = '';
    if (empty($request->username)) {
      $data['username'] = Auth::user()->username;
    } else {
      $data['back'] = 'yes';
      $data['username'] = $username;
    }

    $data['rank_id'] = Auth::user()->rank_id;
    $data['child_id'] = Auth::user()->id;
    return view('manage.user.network.get_my_binary_team', $data);
  }
  public function withdraw()
  {    //  echo Auth::user()->id;die;  
    $data['page_title'] = 'Withdraw Fund';
    $data['userWallet'] = UserWallet::where('user_id', Auth::id())->first();
    $data['logs'] = WithdrawTransaction::where(['user_id' => Auth::user()->id, 'status' => 0])->orderBy('created_at', 'desc')->get();
    return view('manage.user.withdraw.index', $data);
  }
  public function withdrawPreview(Request $request)
  {
    $this->validate($request, [
      'gateway' => 'required',
      'amount' => 'required|numeric|min:1'
    ]);
    $general = general();
    $data['general'] = $general;
    $data['page_title'] = "Confirm Withdraw";
    $data['amount'] = $request->amount;
    $method = WithdrawMethod::find($request->gateway);
    $data['method'] = $method;
    $data['widthraw_fee'] = $general->widthraw_fee;
    $data['withdraw_charge'] = $request->amount * $general->widthraw_fee / 100;
    $data['total_amount'] = $request->amount + $data['withdraw_charge'];
    $amount_after_charge = Auth::user()->balance - $data['total_amount'];
    $data['amount_after_charge'] = $amount_after_charge;
    //echo $request->amount .'<='. $amount_after_charge;die;
    if ($request->amount <= Auth::user()->balance) {
      if ($request->amount >= $method->min_amo && $request->amount <= $method->max_amo) {
        return view('manage.user.withdraw.preview', $data);
      } else {
        return redirect()->back()->with('alert', "You can withdrawal  amount  between " . $general->symbol . ' ' . $method->min_amo . " and " . $general->symbol . ' ' . $method->max_amo);
      }
    } else {
      return redirect()->back()->with("alert", "Requested amount is greater than your wallet balance ");
      // return redirect()->back()->with("alert", "Total available amount for withdrawal after withdrawal charges(".$widthraw_fee."%) : $general->symbol"."$amount_after_charge");
    }
  }
  /* function create 27/05/2023 */
  public function storeWithdraw(Request $request)
  {
    $success = false;
    $url = '';
    $msg = '';
    $charge = general()->widthraw_fee;

    $this->validate($request, [
      'amount' => 'required',
    ]);
    $today = date('Y-m-d');
    $user = Auth::user();
    $userWallet = UserWallet::where('user_id', Auth::id())->first();
    $game_history = StakeGameHistory::where('user_id', Auth::id())->count();


    //$kyc=KycRequest::where('user_id',$user->id)->get()->last();
    //$withdraw_wallet = $request->withdraw_wallet;
    /*if($withdraw_wallet=='referral_wallet')
       {
         $available_balance=$userWallet->referral_wallet;
       }elseif ($withdraw_wallet=='binary_wallet') {
         $available_balance=$userWallet->binary_wallet;
       }elseif ($withdraw_wallet=='roi_wallet') {
         $available_balance=$userWallet->roi_wallet;
       }*/
    $available_balance = $userWallet->withdrawl_wallet;
    $request_amount = $request->amount;
    $total_fee = $request_amount * $charge / 100;

    $amount = $request_amount - $total_fee;

    $total_amount =  $request_amount;
    $cdate = Carbon::today();

    $is_withdraw_open = 'yes';
    /*
      $directLeftUsers=User::where(['referral_id'=>Auth::id(),'position'=>'L'])->count(); 
      $directRightUsers=User::where(['referral_id'=>Auth::id(),'position'=>'R'])->count(); 
       if($directLeftUsers >0 && $directRightUsers > 0)
       {
        $is_withdraw_open='yes';
       }
      */
    /* if($userPersnal->bank_status !='verified'){
          $msg = "Please update your bank details first";
        }
        else*/
    // if ($is_withdraw_open == 'no') {
    //   $msg = "Your need to add atleast 1 user left side and 1 user right side with your referral";
    // } else


    if ($request->amount <= 0) {
      $msg = "Amount should be greater than 0";
    } elseif ($request_amount > $available_balance) {
      $msg = "Your wallet balance is low";
    } elseif ($request_amount < general()->min_withdraw) {
      $msg = "Minimum withdraw amount is  " . general()->min_withdraw;
      // }elseif($userPersnal->bank_status !='verified'){
      //   $msg = "Please verify your bank status by admin first";

      // }elseif($user->is_kyc=='no'){
      //   $msg = "!Sorry your kyc is not approved by admin yet";



    } elseif ($request_amount > general()->max_withdraw) {
      $msg = "Maximum withdraw amount is  " . general()->max_withdraw;
    } elseif ($game_history < 30 && $request->wallet == 'game_wallet') {
      $msg = "Please place at least 30 bets for withdraw ";
    } else {


      // $today_withdraw = WithdrawTransaction::where('user_id', Auth::user()->id)->whereDate('created_at', $today)->sum('amount');
      // if ($user->capping > $today_withdraw) {

      //   $total = $today_withdraw + $total_amount;
      //   if ($total <= $user->capping) {

      $trans_id = 'WD' . rand();


      $withdraw = WithdrawTransaction::create([
        'amount' => $amount,
        'charge' => $total_fee,
        'tds' => 0,
        'total_amount' => $total_amount,
        'method_name' => $request->wallet,
        'processing_time' => general()->processing_time,
        'status' => 0,
        'withdraw_id' => $trans_id,
        'user_id' => Auth::user()->id,
        'withdraw_wallet' => Auth::user()->wallet_address,
      ]);


      if ($request->wallet == 'game_wallet') {
        $new_balance = $userWallet->game_wallet = $userWallet->game_wallet - $total_amount;
      } else {

        $new_balance = $userWallet->withdrawl_wallet = $userWallet->withdrawl_wallet - $total_amount;
      }


      $userWallet->save();
      Transaction::create([
        'user_id' => $withdraw->user_id,
        'trans_id' => $withdraw->withdraw_id,
        'description' => 'Withdraw requested ' . '#ID' . '-' . $withdraw->withdraw_id,
        'amount' => $total_amount,
        'new_balance' => $new_balance,
        'type' => 'withdraw',
        'charge' => $total_fee,
        'withdraw_wallet' => Auth::user()->wallet_address,
      ]);

      $user = User::find(Auth::user()->id);
      //  $message = 'Welcome! Your withdraw request is success, Your Withdraw Amount : ' . $withdraw->amount . '
      // your current  balance is ' . $new_balance . ' .';
      //  send_email($user['email'], 'Successfully Withdraw', $user['first_name'] . ' ' . $user['last_name'], $message);
      //   return redirect('home')->with('message', 'Withdrawal has been requested successfully, Please wait upto processing days');
      $msg = "Withdrawal has been requested successfully";
      $success = true;


      //   } else {
      //     $msg = "!Sorry your capping limit exceeded you can't withdraw this amount today.";
      //   }


      // } else {

      //   $msg = "!Sorry your capping limit exceeded you can't withdraw this amount today.";
      // }




    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }
  public function withdrawCancelled(Request $request)
  {
    $success = false;
    $url = '';
    $msg = '';
    $charge = general()->widthraw_fee;
    if (!empty($request->id)) {
      $id = $request->id;
      $withdraw = WithdrawTransaction::where('id', $id)->where('status', 0)->first();
      if (!empty($withdraw)) {
        $withdraw->detail = 'self cancelled';
        $withdraw->status = 3;
        $save = $withdraw->save();
        if ($save) {
          $user_id = $withdraw->user_id;
          $user = User::where('id', $user_id)->first();
          $userWallet = UserWallet::where('user_id', $user_id)->first();
          $userWallet->balance = $userWallet->balance + $withdraw->total_amount;
          $userWallet->save();
          $msg = "Withdrawal has been cancelled successfully";
          $success = true;
        } else {
          $msg = "Server busy please try later";
        }
      } else {
        $msg = "Request not found";
      }
    } else {
      $msg = "Invalid Request";
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }
  public function withdrawHistory()
  {
    $data['general'] = general();
    $data['page_title'] = "Withdraw History";
    $data['whistory'] = WithdrawTransaction::where('user_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();
    return view('manage.user.withdraw.history', $data);
  }
  public function update_profile_setting(Request $request)
  {
    Session::flash('utype', $request->type);

    //echo "<pre>";
    //print_r($request->all());die;
    if ($request->type == 'profile') {
      /*   $this->validate($request,[
        'first_name' => 'required|regex:/^[a-zA-ZÑñ\s]+$/|max:50',
        'last_name' => 'regex:/^[a-zA-ZÑñ\s]+$/|max:50',
        //'father_name' => 'required|regex:/^[a-zA-ZÑñ\s]+$/|max:50',
        'dob' => 'required',
        'phone_no' => 'required|numeric|min:11',
        // 'address'=>'required',
         //'country'=>'required',
        //'nominee'=>'required',
    ]);
 */
      if (!empty($request->email) && User::where('email', $request->email)->where('id', '!=', Auth::user()->id)->count() > 0) {
        $msg = "Email already in used please use another email";
        return redirect()->back()->with('delmsg', $msg);
      }
      // elseif (isset($request->pan_no) && !preg_match("/^([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}?$/", trim($request->pan_no)))
      // {
      //          $msg='Invalid pan no. format you have entered';
      //       return redirect()->back()->with('delmsg', $msg );
      // }
      else {
        $general = User::where('id', Auth::user()->id)->first();
        $general->first_name = $request->first_name;
        $general->last_name = $request->last_name;
        $general->email = $request->email;
        $general->country = $request->country;
        $general->phone_no = $request->phone_no;
        if ($request->file('image')) {
          $image = time() . '.' . $request->image->extension();
          $request->image->move(public_path('uploads/user'), $image);
          $general->image = $image;
        }
        $save = $general->save();
        if ($save) {
          $pro = UserPersonalDetail::where('user_id', Auth::id())->first();
          //print_r($pro);die;
          $pro->dob = date('Y-m-d', strtotime($request->dob));
          //$pro->dob=$request->father_name;
          // $pro->nominee=$request->nominee;
          // $pro->relation=$request->relation;
          // if($pro->pan_status!='verified')
          // {
          //  $pro->pan_status='pending';
          //   $pro->pan_no=$request->pan_no;
          // }
          $pro->address = $request->address;
          $pro->country = $request->country;
          $pro->save();
          $success = true;
          $msg = "Profile updated successfully";
          $url = url("/profile");
          return redirect()->back()->with('msg', $msg);
        } else {
          $msg = "Server busy please try later";
          return redirect()->back()->with('delmsg', $msg);
        }
      }
    } elseif ($request->type == 'address') {
      /*   $this->validate($request,[
        'pincode'=>'required|min:6|max:6',
        'area_locality'=>'required',
        'address'=>'required',
        'district'=>'required',
        'country'=>'required',
        'document' =>'mimes:jpeg,png,jpg,pdf',
    ]);
*/

      $pro = UserPersonalDetail::where('user_id', Auth::id())->first();
      $pro->pincode = $request->pincode;
      //$pro->area_locality=$request->area_locality;
      $pro->address = $request->address;
      //$pro->district=$request->district;
      $pro->country = $request->country;
      $pro->state = $request->state;
      $pro->city = $request->city;
      /* if($request->file('document'))
       {
        $image = time().'.'.$request->document->extension();
        $request->document->move(public_path('uploads/doc'), $image);
        $pro->document =$image ;
       }*/
      if ($pro->save()) {
        $user = User::where('id', Auth::user()->id)->first();
        $user->address = json_encode([
          'address' => $request->address,
          'state' => $request->state,
          'zip' => $request->pincode,
          'country' => isset($request->country) ? $request->country : null,
          'country_code' =>  '',
          'city' => $request->city
        ]);
        $user->save();


        $success = true;
        $msg = "Address info updated successfully";
        $url = url("/profile");
        return redirect()->back()->with('msg', $msg);
      } else {
        $msg = "Server busy please try later";
        return redirect()->back()->with('delmsg', $msg);
      }
    } elseif ($request->type == 'bank') {
      /*   $this->validate($request,[
        'bank_name'=>['required'],
        'ifsc'=>['required'],
        'bank_branch'=>['required'],
        'account_no'=>['required'],
        'passbook' => ['mimes:jpeg,png,jpg'],
    ]);
    */
      // echo "<pre>";
      // print_r($request->all());die;
      $pro = UserPersonalDetail::where('user_id', Auth::id())->first();
      if ($request->payment_method == 'bank') {
        $this->validate($request, [
          'bank_name' => ['required'],
          'ifsc' => ['required'],
          'account_holder_name' => ['required'],
          'account_no' => ['required']
        ]);
        $pro->bank_name = $request->bank_name;
        $pro->ifsc = $request->ifsc;
        $pro->account_holder_name = $request->account_holder_name;
        $pro->account_no = $request->account_no;
        //$pro->bank_status='pending';
      } elseif ($request->payment_method == 'upi') {
        $this->validate($request, [
          'upi_address' => ['required']
        ]);
        $pro->upi_address = $request->upi_address;
      } elseif ($request->payment_method == 'qr_code') {
        $this->validate($request, [
          'qr_code' => ['required', 'image', 'mimes:jpeg,png,jpg']
        ]);
        if ($request->file('qr_code')) {
          $image = time() . '.' . $request->qr_code->extension();
          $request->qr_code->move(public_path('uploads/doc'), $image);
          $pro->qr_code = $image;
        }
      }
      $pro->payment_method = $request->payment_method;
      $pro->bank_status = 'verified';
      if ($pro->save()) {
        $success = true;
        $msg = "Bank info updated successfully";
        $url = url("/profile");
        return redirect()->back()->with('msg', $msg);
      } else {
        $msg = "Server busy please try later";
        return redirect()->back()->with('delmsg', $msg);
      }
    }
  }
  public function packageList()
  {
    $data['page_title'] = 'Minting Packages';
    $max_package_id = 0;
    if ($max_package = LendingLog::where('user_id', Auth::user()->id)->orderBy('package_id', 'desc')->first()) {
      $max_package_id = $max_package->package_id;
    }

    $data['packages'] = Package::where('status', 1)->where('id', '>=', $max_package_id)->get();
    //dd(Package::where('status', 1)->whereNotIn('id',$lending_log_ids)->toSql());
    $data['logs'] = LendingLog::where('user_id', Auth::user()->id)->exists();
    $data['rounds'] = Round::where('status', 1)->get();
    return view('manage.user.package.index', $data);
  }

  public function package_details($id)
  {


    $data['page_title'] = 'Package Overview';
    $id = decrypt($id);
    $data['pack'] = Package::where('id', $id)->where('status', 1)->first();
    $data['userWallet'] = UserWallet::where('user_id', Auth::user()->id)->first();
    $data['lending_log'] = LendingLog::where('user_id', Auth::user()->id)
      ->latest()->get();
    if (!empty($data['pack'])) {
      return view('manage.user.package.overview', $data);
    } else {
      return redirect('minting-package');
    }
  }
  public function lendPreview(Request $request)
  {
    $data['page_title'] = "Package Overview";
    $data['pack'] = Package::find(decrypt($request->package_id));
    if (!empty($data['pack'])) {
      $amount = $request->invest_amount;
      //  dd($amount);
      //$user=UserWallet::where('user_id',Auth::user()->id)->first();
      if ($amount > 0) {
        if ($data['pack']->min_price <= $amount && $amount <= $data['pack']->max_price) {
          $data['amount'] = $amount;
          return view('manage.user.package.overview', $data);
        } else {
          return redirect()->back()->with('delmsg', 'Please Select amount between ' . $data['pack']->min_price . ' to ' . $data['pack']->max_price . '.');
        }
      } else {
        return redirect()->back()->with('delmsg', 'Invalid Amount.');
      }
    } else {
      return redirect('/minting-package');
    }
  }
  public function membershipConfirm(Request $request)
  {
    $success = false;
    $url = '';
    $msg = '';
    $gnl = general();
    if ($request->membership_fee == $gnl->membership_fee) {
      Transaction::create([
        'user_id' => Auth::user()->id,
        'trans_id' => 'MEM' . rand(),
        'description' => 'Membership subscription done with ' . $gnl->membership_fee . ' ' . $gnl->currency . ' ',
        'amount' => $gnl->membership_fee,
        'type' => 'membership',
        'charge' => 0
      ]);
      $user = User::find(Auth::user()->id);
      $member = Membership::where('user_id', $user['id'])->first();
      if (!empty($user['referral_id']) && empty($member)) {
        update_team_size($user['id']);
      }
      addSubscription($user['id']);
      $message = 'Congratulations,Your account has been activated successfully. You paid ' . general()->symbol . general()->membership_fee . ' as membership fee for  ' . general()->membership_days . ' days.';
      send_email($user['email'], 'Account Activated ', $user['first_name'] . '' . $user['last_name'], $message);
      $success = true;
      $msg = "Membership activated successfully";
      $url = url('/home');
    } else {
      $msg = "Invalid Request";
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }
  public function depositIndex()
  {
    //$dd=convertCurrency($from_currency="USD",$to_currency="BTC",$amount=1);
    //dd($dd);
    $data['page_title'] = 'Deposit';
    $data['userWallet'] = UserWallet::where('user_id', Auth::user()->id)->first();
    $data['logs'] = Deposit::where('user_id', Auth::user()->id)->orderBy('id', 'asc')->get();
    return view('manage.user.deposit.index', $data);
  }
  public function binary_income_report()
  {
    $data['page_title'] = 'Binary Income Report';
    return view('manage.user.report.binary_income_report', $data);
  }
  public function ajax_binary_income_report()
  {
    $list = Income::select('incomes.*', 'users.username', 'transactions.trans_id')
      ->leftjoin('users', 'incomes.user_id', '=', 'users.id')
      ->leftjoin('transactions', 'transactions.income_id', '=', 'incomes.id')
      ->where('incomes.type', 'B')
      ->where('transactions.type', 'B')
      ->where('incomes.user_id', Auth::user()->id);
    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('incomes.id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->addColumn('name', function ($row) {
        return getUserFullName($row->user_id) . "[" . getUserName($row->user_id) . "]";
      })
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->addColumn('matched_bv', function ($row) {
        return priceFormat($row->matched_bv);
      })
      ->make();
  }

  public function ajax_binary_income_reporet()
  {
    $list = Income::select('incomes.*', 'users.username', 'transactions.trans_id')
      ->leftjoin('users', 'incomes.user_id', '=', 'users.id')
      ->leftjoin('transactions', 'transactions.income_id', '=', 'incomes.id')
      ->where('transactions.type', 'B')
      ->where('incomes.user_id', Auth::user()->id);
    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('incomes.id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->addColumn('name', function ($row) {
        return getUserFullName($row->user_id) . "[" . getUserName($row->user_id) . "]";
      })
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->make();
  }
  public function roi_royalty_bonus()
  {
    $data['page_title'] = 'ROI Royalty Bonus';
    $incomes = Income::where(['user_id' => Auth::user()->id, 'type' => 'ROIRoyalty'])
      ->orderBy('created_at', 'desc')->get();
    $data['logs'] = $incomes;
    return view('manage.user.report.roi_royalty_report', $data);
  }
  public function ajax_roi_royalty_bonus()
  {
    $list = RoiTransaction::where(['user_id' => Auth::user()->id])
      ->orderBy('created_at', 'desc');
    return DataTables::of($list)
      ->order(function ($query) {
        $query->orderBy('roi_transactions.created_at', 'desc');
      })
      ->addIndexColumn()
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->addColumn('username', function ($row) {
        return getUserFullName($row->user_id) . ' [' . getUserName($row->user_id) . ']';
      })
      ->addColumn('from_user', function ($row) {
        return getUserFullName($row->from_id);
      })
      ->addColumn('created_at', function ($row) {
        return dateFormat($row->created_at);
      })
      ->make();
  }
  public function all_transactions()
  {
    $data['page_title'] = ' All Transactions';
    $data['trans'] = Transaction::where('user_id', Auth::user()->id)
      ->orderBy('created_at', 'desc')->get();
    return view('manage.user.report.transactions', $data);
  }
  public function ajax_all_transactions(Request $request)
  {
    $list = Transaction::where('user_id', Auth::user()->id);
    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('created_at', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('created_at', function ($row) {
        return ($row->created_at);
      })
      ->addColumn('name', function ($row) {
        return getUserFullName($row->user_id) . "[" . getUserName($row->user_id) . "]";
      })
      ->addColumn('amount', function ($row) {

        if ($row->amount > 0) {
          return priceFormat($row->amount);
        } else {
          return '-';
        }
      })
      ->make();
  }
  public function referral_income()
  {    //  echo Auth::user()->id;die;  
    $data['page_title'] = 'Referral Bonus';
    return view('manage.user.report.referral_income', $data);
  }
  public function ajax_referral_income()
  {    //  echo Auth::user()->id;die;  


    $list = Income::select('incomes.*', 'users.username', 'users.register_transaction_hash', 'transactions.trans_id')
      ->leftjoin('transactions', 'transactions.income_id', '=', 'incomes.id')
      ->leftjoin('users', 'incomes.from_id', '=', 'users.id')
      ->whereIn('transactions.type', ['R'])
      ->where(['incomes.user_id' => Auth::user()->id]);

    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('incomes.id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      // ->addColumn('from_name', function ($row) {
      //   return getUserWalletAddress($row->from_id);
      // })


      // ->addColumn('from_name', function ($row) {
      //     $name = getUserWalletAddress($row->from_id);
      //     return substr($name, 0, 7) . '...' . substr($name, -4);
      //   })



      ->addColumn('from_username', function ($row) {
        return $row->username;
      })


      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->addColumn('transaction_hash', function ($row) {
        return $row->trans_id;
      })
      ->rawColumns(['transaction_hash'])
      ->make();
  }








  // Mile stone bonus start

  public function mile_stone()
  {    //  echo Auth::user()->id;die;  
    $data['page_title'] = 'Mile Stone Bonus';
    return view('manage.user.report.mile_stone', $data);
  }


  public function ajax_mile_stone()
  {    //  echo Auth::user()->id;die;  


    $list = Income::select('incomes.*', 'users.username', 'users.register_transaction_hash', 'transactions.trans_id')
      ->leftjoin('transactions', 'transactions.income_id', '=', 'incomes.id')
      ->leftjoin('users', 'incomes.from_id', '=', 'users.id')
      ->whereIn('transactions.type', ['milestone'])
      ->where(['incomes.user_id' => Auth::user()->id]);

    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('incomes.id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      // ->addColumn('from_name', function ($row) {
      //   return getUserWalletAddress($row->from_id);
      // })

      //   ->addColumn('from_name', function ($row) {
      //     $name = getUserWalletAddress($row->from_id);
      //     return substr($name, 0, 7) . '...' . substr($name, -4);
      //   })



      //   ->addColumn('from_username', function ($row) {
      //     return $row->username;
      //   })


      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->addColumn('transaction_hash', function ($row) {
        return $row->trans_id;
      })
      ->rawColumns(['transaction_hash'])
      ->make();
  }



  // mile stone end







  // daily passive bonus

  public function daily_passive()
  {    //  echo Auth::user()->id;die;  
    $data['page_title'] = 'Mile Stone Bonus';
    return view('manage.user.report.daily_passive', $data);
  }


  public function ajax_daily_passive()
  {    //  echo Auth::user()->id;die;  


    $list = Income::select('incomes.*', 'users.username', 'users.register_transaction_hash', 'transactions.trans_id')
      ->leftjoin('transactions', 'transactions.income_id', '=', 'incomes.id')
      ->leftjoin('users', 'incomes.from_id', '=', 'users.id')
      ->whereIn('transactions.type', ['daily_passive'])
      ->where(['incomes.user_id' => Auth::user()->id]);

    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('incomes.id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      // ->addColumn('from_name', function ($row) {
      //   return getUserWalletAddress($row->from_id);
      // })

      //   ->addColumn('from_name', function ($row) {
      //     $name = getUserWalletAddress($row->from_id);
      //     return substr($name, 0, 7) . '...' . substr($name, -4);
      //   })



      //   ->addColumn('from_username', function ($row) {
      //     return $row->username;
      //   })


      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->addColumn('transaction_hash', function ($row) {
        return  $row->trans_id;
      })
      ->rawColumns(['transaction_hash'])
      ->make();
  }



  // daily passive end







  #gap income
  public function gap_income()
  {    //  echo Auth::user()->id;die;  
    $data['page_title'] = 'My Gap Income';
    return view('manage.user.report.gap_income', $data);
  }
  public function ajax_gap_income()
  {    //  echo Auth::user()->id;die;  
    $list = Income::select('incomes.*', 'users.username')->leftjoin('users', 'incomes.user_id', '=', 'users.id')->where('incomes.type', 'gap_comm')->where('incomes.user_id', Auth::user()->id);
    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('incomes.id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->addColumn('from_name', function ($row) {
        if (!empty($row->from_id)) {
          return getUserFullName($row->from_id) . "[" . getUserName($row->from_id) . "]";
        }
      })
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->addColumn('created_at', function ($row) {
        return dateFormat($row->created_at);
      })
      ->make();
  }
  public function level_income()
  {    //  echo Auth::user()->id;die;  
    $data['page_title'] = 'Matching Bonus';
    return view('manage.user.report.level_income', $data);
  }

  public function ajax_level_income()
  {    //  echo Auth::user()->id;die;  

    $list = Income::select('incomes.*', 'users.username', 'transactions.trans_id', 'lending_logs.package_name')
      ->leftjoin('transactions', 'transactions.income_id', '=', 'incomes.id')
      ->leftjoin('lending_logs', 'lending_logs.id', 'incomes.purchase_id')
      ->leftjoin('users', 'incomes.from_id', '=', 'users.id')
      ->whereIn('incomes.type', ['Level'])
      ->whereIn('transactions.type', ['Level'])
      ->where(['incomes.user_id' => Auth::user()->id]);
    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('incomes.id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->addColumn('from_name', function ($row) {
        return getUserFullName($row->from_id) . " [" . getUserName($row->from_id) . "]";
      })
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })

      ->make();
  }


  public function reward_income()
  {    //  echo Auth::user()->id;die;  
    $data['page_title'] = 'Leadership Bonus';
    $data['report'] = Income::where('user_id', Auth::user()->id)->where('type', 'rank_reward')->get();
    return view('manage.user.report.reward_report', $data);
  }



  // public function ajax_reward_income()
  // {    //  echo Auth::user()->id;die;  
  //   $list = LeadershipReward::select('leadership_rewards.*', 'users.username', 'transactions.trans_id')
  //     ->leftjoin('users', 'users.id', '=', 'leadership_rewards.user_id')
  //     ->leftjoin('transactions', 'transactions.income_id', '=', 'leadership_rewards.id')
  //     ->where('transactions.type', 'LeadershipBonus')
  //     ->where('leadership_rewards.user_id', Auth::user()->id);
  //   return DataTables::of($list)->order(function ($query) {
  //     $query->orderBy('leadership_rewards.id', 'desc');
  //   })
  //     ->addIndexColumn()
  //     ->addColumn('date', function ($row) {
  //       return dateFormat($row->created_at);
  //     })

  //     ->addColumn('cash_incentive', function ($row) {
  //       if ($row->cash_incentive > 0) {
  //         return priceFormat($row->cash_incentive);
  //       } else {
  //         return '-';
  //       }
  //     })
  //     ->addColumn('created_at', function ($row) {
  //       return dateFormat($row->created_at);
  //     })
  //     ->make();
  // }

  public function reward_rank()
  {
    $data['page_title'] = 'Rewards';
    return view('manage.user.reward.rank_reward', $data);
  }



  public function rank_reward()
  {    //  echo Auth::user()->id;die;  
    $data['page_title'] = 'Rank Reward ';
    return view('manage.user.report.rank_reward', $data);
  }
  public function ajax_rank_reward()
  {    //  echo Auth::user()->id;die;  
    $list = Transaction::select('transactions.*', 'users.username')->leftjoin('users', 'transactions.user_id', '=', 'users.id')->where('transactions.type', 'RankReward')->where('transactions.user_id', Auth::user()->id);
    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('transactions.id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->addColumn('name', function ($row) {
        return getUserFullName($row->user_id) . "[" . getUserName($row->user_id) . "]";
      })
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->make();
  }

  public function roi_report()
  {    //  echo Auth::user()->id;die;  
    $data['page_title'] = 'Global Pool Income';
    return view('manage.user.report.roi_report', $data);
  }



  /*public function ajax_roi_report()
{
    $list = Income::where('user_id', Auth::id())
                  ->where('type', 'pool_bonus'); 

    return DataTables::of($list)
        ->addIndexColumn()
        ->addColumn('date', function ($row) {
            return dateFormat($row->created_at);
        })
        ->addColumn('description', function ($row) {
            return $row->description;
        })
        ->addColumn('pool', function ($row) {
            return $row->level;
        })
        ->addColumn('amount', function ($row) {
            return general()->symbol . round($row->amount, 4);
        })
        ->rawColumns([])
        ->make(true);
}
*/

  public function ajax_roi_report()
  {
    $list = PoolTeam::where('pool_teams.user_id', Auth::id())
      ->leftJoin('incomes', function ($join) {
        $join->on('pool_teams.user_id', '=', 'incomes.user_id')
          ->on('pool_teams.cycle', '=', 'incomes.level')
          ->where('incomes.type', 'pool_bonus');
      })
      ->leftJoin('pool_bonus', 'pool_bonus.id', '=', 'pool_teams.cycle')
      ->select(
        'pool_teams.*',
        'incomes.amount',
        'pool_bonus.bonus',
        // 'incomes.created_at as income_date'
      )
      ->orderBy('pool_teams.id', 'DESC');

    return DataTables::of($list)
      ->addIndexColumn()
      ->addColumn('date', function ($row) {
        return  dateFormat($row->created_at);
      })
      ->addColumn('pool', function ($row) {
        return 'Eraa Global Autopool - ' . $row->cycle;
      })
      ->addColumn('amount', function ($row) {
        return $row->amount
          ? general()->symbol . round($row->amount, 4)
          : general()->symbol . round($row->bonus, 4);
      })
      ->addColumn('status', function ($row) {
        return $row->amount
          ? "<span class='badge bg-success'>Paid</span>"
          : "<span class='badge' style=\"background: linear-gradient(135deg, #00191b 0%, #00393f 50%, #00444a 100%) !important;color:#00e3e8\">Active</span>";
      })

      ->addColumn('view_tree', function ($row) {
        $url = route('my_pool_team');

        return "<a href='{$url}' class='badge' style=\"background: linear-gradient(135deg, #00191b 0%, #00393f 50%, #00444a 100%) !important;color:#00e3e8\">View</a>";
      })

      ->rawColumns(['status', 'view_tree'])
      ->make(true);
  }



  public function roi_report_original()
  {    //  echo Auth::user()->id;die;  
    $data['page_title'] = 'Roi Report';
    return view('manage.user.report.roi_report_original', $data);
  }



  public function ajax_roi_report_original()
  {    //  echo Auth::user()->id;die;  
    $list = RoiTransaction::where('user_id', Auth::user()->id);
    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->addColumn('name', function ($row) {
        return getUserFullName($row->user_id) . "[" . getUserName($row->user_id) . "]";
      })
      ->addColumn('amount', function ($row) {
        return general()->symbol . round($row->amount, 4);
      })
      ->make();
  }





  public function ajax_pending_deposits(Request $request)
  {    //  echo Auth::user()->id;die;  
    $list = Deposit::select('deposits.*', 'users.username')->leftjoin('users', 'deposits.user_id', '=', 'users.id')
      ->where('deposits.method', '!=', 'byadmin')
      ->where('deposits.user_id', Auth::user()->id);
    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('deposits.id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->addColumn('name', function ($row) {
        return getUserFullName($row->user_id) . "[" . getUserName($row->user_id) . "]";
      })
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->make();
  }
  public function depositFund(Request $request)
  {
    $success = false;
    $url = '';
    $msg = '';
    if ($request->amount <= 0) {
      $msg = "Please enter valid amount";
    } else {
      $amount = $request->amount;
      $trans_id = "DP" . rand(10000, 99999);
      $cost = $request->amount;
      $currency1 = 'USD';
      $request->deposit_currency;
      $currency2 = $request->deposit_currency;
      $data = [
        "buyer_email" => Auth::user()->email,
        "buyer_name" => Auth::user()->first_name . " " . Auth::user()->last_name,
        "item_name" => 'Deposit into wallet',
        "item_number" => $trans_id
      ];
      $statusUrl = url('/cp/ipn');
      // $transaction = \Coinpayments::createTransactionSimple($cost, $currency1, $currency2, $data, [
      //   'callback_url' => $statusUrl,
      // ]);

      // if ($transaction) {
      $deposit['trans_id'] = $trans_id;
      $deposit['user_id'] = Auth::id();
      // $deposit['transaction_hash'] = $transaction->txn_id;
      $deposit['transaction_hash'] = $request->transaction_id;

      $deposit['wallet_address'] = $request->wallet_address;


      $deposit['amount'] = $request->amount;
      $deposit['currency'] = 'usd';
      $deposit['action'] = 'added';
      $deposit['status'] = 'approved';
      $deposit['method'] = 'usdt-bep20';
      $save = Deposit::create($deposit);
      /*  
             $userWallet=UserWallet::where('user_id',Auth::id())->first();        
             $bal= $userWallet->balance=$userWallet->balance+$amount;
             $store=$userWallet->save();
            $trans=new Transaction();
            $trans->user_id=Auth::user()->id;           
            $trans->trans_id=$rnd;
            $trans->amount=$amount;            
            $trans->description=$amount.general()->symbol." fund added into wallet  ";
            $trans->new_balance=$bal;           
            $trans->save();
            */
      // $url = $transaction->status_url;

      $user = User::find(Auth::id());
      if (is_null($user->wallet_address)) {
        $user->wallet_address = $request->wallet_address;
        $user->save();
      }



      UserWallet::where('user_id', Auth::user()->id)->increment('deposit_wallet', $amount);
      $url = url('deposit-history');
      $success = true;
      $msg = "Fund Deposited successfully";

      // } else {
      //   $msg = "Some problem occured please try later";
      // }
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => 'deposit',
      )
    );
  }



  public function payment_status($payment_id)
  {
    $data['page_title'] = 'Payment status';
    $payment_id = decrypt($payment_id);
    $payment = RegisterPayment::where('id', $payment_id)->first();

    $data['payment'] = $payment;
    if ($payment->status == 1) {
      return view('manage.user.package.paypal_success', $data);
    } else {
      return view('manage.user.package.paypal_cancel', $data);
    }
  }





  public function package_confirm(Request $request)
  {

    if ($request->payment_method == 'transaction_pin') {
      $this->validate($request, [
        'payment_method' => 'required',
        'transaction_pin' => 'required',

      ]);
    } else {
      $this->validate($request, [
        'payment_method' => 'required',

      ]);
    }


    $success = false;
    $url = '';
    $msg = '';
    $payment_method = $request->payment_method;
    $package_id = decrypt($request->package_id);
    //  $pin_no = $request->transaction_pin;
    //  $cpin = checkTransPin($pin_no);
    $pack = Package::where(['id' => $package_id, 'status' => 1])->first();
    $user = User::where('id', Auth::user()->id)->first();

    $referral_count = User::where('referral_id', $user->id)->count();

    $user_wallet = UserWallet::where('user_id', Auth::id())->first();
    // $profile = UserPersonalDetail::where('user_id', Auth::id())->first();
    $logs = LendingLog::where('user_id', Auth::user()->id)->exists();

    // if($user->package_id > $package_id)
    // {
    //   $msg="Package could not be downgrade";
    // }
    // $regsitartion_wallet_deduction_amount = $pack->price * 40 / 100;

    if (empty($pack)) {
      $msg = "Package is not valid";
      // } elseif ($payment_method == 'transaction_pin' && Transpin::where(['pin_code' => $pin_no, 'type' => 'package'])->count() == 0) {
      //   $msg = 'Trasaction pin is not valid';
      // } elseif ($payment_method == 'transaction_pin' && Transpin::where(['pin_code' => $pin_no, 'type' => 'package'])->first()->status != 0) {
      //   $msg = 'Trasaction pin is already used';
      // } elseif ($payment_method == 'transaction_pin' && Transpin::where(['pin_code' => $pin_no, 'type' => 'package'])->first()->package_id != $package_id) {
      //   $msg = "This transaction pin not valid for selected package";
      //  } elseif ($payment_method == 'deposit_wallet' &&  $user_wallet->deposit_wallet < $pack->price) {
      //   $msg = 'Deposit Balance is low';
      // } elseif ($payment_method == 'earning_wallet' &&  $user_wallet->earning_wallet < $pack->price) {
      //    $msg = 'Earning Balance is low';
    } else {
      $status = 1;
      $current_level = $user->unlock_levels + 1;
      $lend['user_id'] = $user->id;
      $lend['lend_amount'] = $pack->price;
      $lend['package_id'] = $pack->id;
      $lend['package_name'] = $pack->title;
      $lend['payment_method'] = $payment_method;
      $lend['capping'] = $pack->capping;
      $lend['level_bonus'] = $pack->level_bonus;
      $lend['referral_bonus'] = $pack->referral_bonus;
      $lend['status'] = 1;
      $lend['level'] = $current_level;
      $lend['description'] = "Upgradation-" . $current_level - 1;
      $lend['trx_hash'] = $request->txn_hash;
      $lend['wallet_address'] = $request->wallet_address;
      $lend['created_at'] = Carbon::now();
      $lend['updated_at'] = Carbon::now();
      $store = LendingLog::create($lend);

      /******************************close store order**********************************/


      if ($store) {
        $user_wallet->capping += $pack->capping;
        $user_wallet->save();


        // if ($payment_method == 'deposit_wallet') {
        //   $user_wallet->deposit_wallet = $user_wallet->deposit_wallet - $pack->price;
        //   $user_wallet->save();
        // } elseif ($payment_method == 'earning_wallet') {
        //   $user_wallet->deposit_wallet = $user_wallet->deposit_wallet - $pack->price;
        //   $user_wallet->save();
        // }
        $level_bonus =  $pack->level_bonus;

        if ($current_level <= $pack->maximum_level_commission) {
          distributeLevelLikeReferralCommission($user->id, $store->id, $level_bonus, $current_level, $request->txn_hash);
        }


        //AUTOPOOL ENTRY
        if (
          $current_level >= 2 &&
          $referral_count >= $pack->autopool_referral_count &&
          !(PoolTeam::where('user_id', $user->id)->exists())
        ) {
          add_user_into_pool_one($user->id, 1);
        }
        //AUTOPOOL ENTRY END 


        //binary_business_update
        //updateDepositBV($user->id, $pack->price);
        //binary_business_update

        // if ($pack->id > $user->package_id) {
        User::where('id', $user->id)->update(array('unlock_levels' => $current_level, 'capping' => $user_wallet->capping));
        //  }

        //    UserWallet::where('user_id',$user['id'])->update(['deposit_wallet' =>$pack->price  ]);

        $new_balance = 0;

        if (!empty($user->referral_id)) {
          update_team_business($user->referral_id, $pack->price);
        }
        $user->self_business = $user->self_business + $pack->price;
        $user->self_team_total_business = $user->self_team_total_business + $pack->price;

        $user->save();
        //  distribute_user_level_income($user->referral_id, $user->id, $pack->price, $store->id, 0, $payment_method);


        //  $round = Round::where('status', 1)->first();
        //$trans = substr(strtoupper($round->name), 0, 3) . rand(11111, 99999);
        $trans = 'INV' . rand(11111, 99999);
        Transaction::create([
          'user_id' => $user->id,
          'trans_id' => $trans,
          'description' => 'Package upgraded Successfully',
          'amount' => $pack->price,
          'new_balance' => $user_wallet->deposit_wallet,
          'income_id' => $store->id,
          'type' => 'invest',
        ]);


        $success = true;
        $msg = "Package upgraded successfully";
        // $url=url('/order-status/'.encrypt($order1->order_number));;
        //   $url = url('recruitment/orders');
        $url = url('pack/' . encrypt(1));


        //$message ='Congratulations, Your purchase process complete. You invested '.general()->symbol.$pack->price.' in <b>'.$pack->title.'</b>';
        //send_email($user['email'], 'Purchase Completed ', $user['first_name'].' '.$user['last_name'], $message); 
      } else {
        $msg = "Some problem occured please try later";
      }
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }



  public function package_confirm_old(Request $request)
  {

    if ($request->payment_method == 'transaction_pin') {
      $this->validate($request, [
        'payment_method' => 'required',
        'transaction_pin' => 'required',

      ]);
    } else {
      $this->validate($request, [
        'payment_method' => 'required',

      ]);
    }


    $success = false;
    $url = '';
    $msg = '';
    $payment_method = $request->payment_method;
    $package_id = decrypt($request->package_id);
    //  $pin_no = $request->transaction_pin;
    //  $cpin = checkTransPin($pin_no);
    $pack = Package::where(['id' => $package_id, 'status' => 1])->first();
    $user = User::where('id', Auth::user()->id)->first();
    $user_wallet = UserWallet::where('user_id', Auth::id())->first();
    // $profile = UserPersonalDetail::where('user_id', Auth::id())->first();
    $logs = LendingLog::where('user_id', Auth::user()->id)->exists();

    // if($user->package_id > $package_id)
    // {
    //   $msg="Package could not be downgrade";
    // }
    // $regsitartion_wallet_deduction_amount = $pack->price * 40 / 100;

    if (empty($pack)) {
      $msg = "Package is not valid";
      // } elseif ($payment_method == 'transaction_pin' && Transpin::where(['pin_code' => $pin_no, 'type' => 'package'])->count() == 0) {
      //   $msg = 'Trasaction pin is not valid';
      // } elseif ($payment_method == 'transaction_pin' && Transpin::where(['pin_code' => $pin_no, 'type' => 'package'])->first()->status != 0) {
      //   $msg = 'Trasaction pin is already used';
      // } elseif ($payment_method == 'transaction_pin' && Transpin::where(['pin_code' => $pin_no, 'type' => 'package'])->first()->package_id != $package_id) {
      //   $msg = "This transaction pin not valid for selected package";
    } elseif ($payment_method == 'deposit_wallet' &&  $user_wallet->deposit_wallet < $pack->price) {
      $msg = 'Deposit Balance is low';
    } elseif ($payment_method == 'earning_wallet' &&  $user_wallet->earning_wallet < $pack->price) {
      $msg = 'Earning Balance is low';
    } else {
      $status = 1;
      $lend['user_id'] = $user->id;
      $lend['lend_amount'] = $pack->price;
      $lend['package_id'] = $pack->id;
      $lend['package_name'] = $pack->title;
      $lend['payment_method'] = $payment_method;
      $lend['binary_capping'] = $pack->capping;
      $lend['roi'] = $pack->price * $pack->per_day_roi / 100;
      $lend['referral_bonus'] = $pack->price * $pack->referral_bonus / 100;
      $lend['status'] = 1;
      $lend['created_at'] = Carbon::now();
      $lend['updated_at'] = Carbon::now();
      $store = LendingLog::create($lend);

      /******************************close store order**********************************/

      if ($store) {
        $user_wallet->capping_5x += 5 * $pack->price;
        if ($payment_method == 'deposit_wallet') {
          $user_wallet->deposit_wallet = $user_wallet->deposit_wallet - $pack->price;
          $user_wallet->save();
        } elseif ($payment_method == 'earning_wallet') {
          $user_wallet->deposit_wallet = $user_wallet->deposit_wallet - $pack->price;
          $user_wallet->save();
        }

        $referral_bonus = $pack->price * $pack->referral_bonus / 100;
        distributeReferralCommission($user->referral_id, $user->id, $store->id, $referral_bonus);
        //binary_business_update
        updateDepositBV($user->id, $pack->price);
        //binary_business_update

        if ($pack->id > $user->package_id) {
          User::where('id', $user->id)->update(array('package_id' => $pack->id, 'capping' => $pack->capping));
        }

        //    UserWallet::where('user_id',$user['id'])->update(['deposit_wallet' =>$pack->price  ]);

        $new_balance = 0;

        if (!empty($user->referral_id)) {
          update_team_business($user->referral_id, $pack->price);
        }
        $user->self_business = $user->self_business + $pack->price;
        $user->self_team_total_business = $user->self_team_total_business + $pack->price;

        $user->save();
        //  distribute_user_level_income($user->referral_id, $user->id, $pack->price, $store->id, 0, $payment_method);


        //  $round = Round::where('status', 1)->first();
        //$trans = substr(strtoupper($round->name), 0, 3) . rand(11111, 99999);
        $trans = 'INV' . rand(11111, 99999);
        Transaction::create([
          'user_id' => $user->id,
          'trans_id' => $trans,
          'description' => 'Package purchased Successfully',
          'amount' => $pack->price,
          'new_balance' => $user_wallet->deposit_wallet,
          'income_id' => $store->id,
          'type' => 'invest',
        ]);


        $success = true;
        $msg = "Package Purchased successfully";
        // $url=url('/order-status/'.encrypt($order1->order_number));;
        $url = url('recruitment/orders');

        //$message ='Congratulations, Your purchase process complete. You invested '.general()->symbol.$pack->price.' in <b>'.$pack->title.'</b>';
        //send_email($user['email'], 'Purchase Completed ', $user['first_name'].' '.$user['last_name'], $message); 
      } else {
        $msg = "Some problem occured please try later";
      }
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }



  public function income_summary(Request $request)
  {
    $data['page_title'] = 'Income Summary';
    $data['user'] = '';
    $data['username'] = Auth::user()->username;
    // if(!empty($request->username))
    // {
    $username = Auth::user()->username;;
    $user = User::where('username', $username)->first();
    if (!empty($user)) {
      $data['user'] = $user;
      $data['signupb'] = Income::where(['type' => 'R'])->where('user_id', $user->id)->sum('amount');
      $data['signups'] = Income::where(['type' => 'R'])->where('user_id', $user->id)->orderBy('updated_at', 'desc')->get();
      $data['levelb'] = Income::where(['type' => 'level'])->where('user_id', $user->id)->sum('amount');
      $data['levels'] = Income::where(['type' => 'level'])->where('user_id', $user->id)->orderBy('updated_at', 'desc')->get();
      $data['roib'] = LendingLog::where('user_id', $user->id)->sum('received_amount');
      $data['monthly_coin'] = LendingLog::where('user_id', $user->id)->sum('received_amount');
      $data['self_purchase'] = LendingLog::where('user_id', $user->id)->get();
      $data['directs'] = User::where('referral_id', $user->id)->where('self_business', '>', 0)->get();
      $data['withdrawb'] = WithdrawTransaction::whereIn('status', [0, 1])->where('user_id', $user->id)->sum('total_amount');
    }
    // }
    return view('manage.user.report.income_summary', $data);
  }
  public function downloadPDF()
  {
    // $user =  User::orderBy('id', 'desc')->paginate(15);
    $data['webtitle'] = "Cmachine";
    $data['general'] = general();
    $data['logo'] = general()->logo;
    $user = Auth::user();
    $data['name'] = $user->first_name . " " . $user->last_name;
    $data['user_name'] = $user->username;
    $data['email'] = $user->email;
    $data['mobile'] = $user->phone_no;
    // $data['user_name']=$user->user_name;
    if (!empty(general()->welcome_temp_bg)) {
      $data['bg'] = asset("public/uploads/welcome/" . general()->welcome_temp_bg);
    } else {
      $data['bg'] = asset('public/images/Certificate-Template.png');
    }
    $template = 'manage.user.welcome.index';
    $pdf = PDF::loadView($template, $data);
    return $pdf->download('welcome.pdf');
    //   return view('manage.user.welcome.index',$data);
  }
  public function get_my_team(Request $request)
  {
    $username = $request->username;
    //$exp = explode("_", $request->username);
    // /     echo explode(, string)
    // print_r($exp);die;
    $data['back_id'] = '';
    if (empty($request->username)) {
      $data['username'] = Auth::user()->username;
    } else {
      $data['back'] = 'yes';
      $data['username'] = $username;
    }
    return view('manage.user.network.get_my_team', $data);
  }

  public function spinReward()
  {
    $data['page_title'] = 'Spin & Win';
    $data['total_deposit'] = Deposit::where(['user_id' => Auth::id(), 'status' => 1])->sum('amount');
    return view('manage.user.spin.index', $data);
  }
  public function updateSpinWinning(Request $request)
  {
    $success = false;
    $url = '';
    $msg = '';
    $reward_amount = $request->amount;
    $user = User::find(Auth::id());
    $total_deposit = Deposit::where(['user_id' => $user->id, 'status' => 1])->sum('amount');
    $check = Income::where(['user_id' => $user->id, 'type' => 'Reward'])->first();
    if (!$check) {
      if ($total_deposit < 500) {
        $msg = "You are not eligible for reward";
      } else if ($reward_amount == 0) {
        $user->is_rewarded = 'yes';
        $user->save();
        $msg = "Better luck try next time";
      } else {
        $data = [
          'user_id' => $user->id,
          'amount' => $reward_amount,
          'description' => 'Spin winning reward received',
          'type' => 'Reward'
        ];
        $save = Income::create($data);
        if ($save) {
          $user->is_rewarded = 'yes';
          $user->save();
          //create transaction history      
          $userWallet = UserWallet::where('user_id', $user->id)->first();
          $new_balance = $userWallet->balance  = $userWallet->balance + $reward_amount;
          $userWallet->save();
          $trans_id = 'SPIN' . rand();
          Transaction::create([
            'user_id' => $user->id,
            'trans_id' => $trans_id,
            'description' => 'Spin winning reward received',
            'amount' => $reward_amount,
            'new_balance' => $new_balance,
            'type' => 'Reward',
            'income_id' => $save->id,
          ]);
          $user_name = $user->first_name . ' ' . $user->last_name;
          $message = 'Congratulations! You have received  ' . general()->symbol . $reward_amount . ' as reward from spin & win game.';
          send_email($user['email'], 'Spin Reward Received ', $user_name, $message);
          $msg = "Congratulations! You have won $reward_amount " . general()->symbol;
          $success = true;
        } else {
          $msg = "Something went wrong please try after sometime";
        }
      }
    } else {
      $msg = "Already Rewarded ";
    }
    echo json_encode(array(
      'valid' => $success,
      'msg' => $msg,
      'url' => $url
    ));
  }


  public function bank_kyc()
  {
    $data['page_title'] = "Bank KYC";
    $data['status'] = KycRequest::where('user_id', Auth::user()->id)->orderBy('id', 'DESC')->first();
    $data['profile'] = UserPersonalDetail::where('user_id', Auth::id())->first();
    return view('manage.user.kyc.bank_info', $data);
  }


  public function updateBankKyc(Request $request)
  {

    $success = false;
    $url = '';
    $msg = '';


    $this->validate($request, [
      'account_holder_name' => ['required'],
      'bank_name' => ['required'],
      'ifsc' => ['required'],
      'bank_branch' => ['required'],
      'account_no' => ['required'],
      'passbook' => ['mimes:jpeg,png,jpg'],

    ]);


    $pro = UserPersonalDetail::where('user_id', Auth::id())->first();
    $pro->account_holder_name = $request->account_holder_name;
    $pro->bank_name = $request->bank_name;
    $pro->ifsc = $request->ifsc;
    $pro->bank_branch = $request->bank_branch;
    $pro->account_no = $request->account_no;
    $pro->bank_status = 'pending';


    if ($request->file('passbook')) {
      $image = time() . '.' . $request->passbook->extension();
      $request->passbook->move(public_path('uploads/doc'), $image);
      $pro->passbook = $image;
    }

    if ($pro->save()) {

      $success = true;
      $msg = "Bank details submitted successfully";
      $url = url("/bank-kyc");
      // return redirect()->back()->with('msg', $msg );
    } else {

      $msg = "Server busy please try later";
      //return redirect()->back()->with('delmsg', $msg );
    }

    echo json_encode(array(
      'valid' => $success,
      'msg' => $msg,
      'url' => $url,
    ));
  }


  public function kyc()
  {
    $data['page_title'] = "KYC";
    $data['status'] = KycRequest::where('user_id', Auth::user()->id)->orderBy('id', 'DESC')->first();
    return view('manage.user.kyc.index', $data);
  }
  public function update_kyc(Request $request)
  {

    $request->pancard_number = "ABCTY1234D"; //actually no need 

    $success = false;
    $url = '';
    $msg = '';
    $this->validate(
      $request,
      [
        'adhaar_number' => 'required',

        'adhaar_front' => 'required|mimes:png,jpg,jpeg|max:10000',
        'adhaar_back' => 'required|mimes:png,jpg,jpeg|max:10000',

      ],
      [
        'adhaar_number.required' => 'Gov Id is required',
        'adhaar_front.required' => 'Gov Front is required',
        'adhaar_back.required' => 'Gov Back is required',
      ]

    );
    $data_exist = KycRequest::where('user_id', Auth::user()->id)->where('status', 'accepted')->first();
    if (empty($data_exist) && Auth::user()->is_kyc == "no") {

      if (!preg_match("/^([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}?$/", trim($request->pancard_number))) {
        $msg = 'Invalid pan no. format you have entered';
      } else {

        $kyc_request = new KycRequest();
        $kyc_request->user_id = Auth::user()->id;
        $kyc_request->adhaar_number = $request->adhaar_number;
        $kyc_request->pancard_number = $request->pancard_number;
        if ($request->file('adhaar_front')) {
          $adhaar_front = 'adhaar_front_' . time() . '.' . $request->adhaar_front->extension();
          $request->adhaar_front->move(public_path('uploads/kyc_doc'), $adhaar_front);
          $kyc_request->adhaar_front = $adhaar_front;
        }
        if ($request->file('adhaar_back')) {
          $adhaar_back = 'adhaar_back_' . time() . '.' . $request->adhaar_back->extension();
          $request->adhaar_back->move(public_path('uploads/kyc_doc'), $adhaar_back);
          $kyc_request->adhaar_back = $adhaar_back;
        }
        if ($request->file('pan_front')) {
          $pan_front = 'pan_front_' . time() . '.' . $request->pan_front->extension();
          $request->pan_front->move(public_path('uploads/kyc_doc'), $pan_front);
          $kyc_request->pan_front = $pan_front;
        }
        if ($request->file('pan_back')) {
          $pan_back = 'pan_back_' . time() . '.' . $request->pan_back->extension();
          $request->pan_back->move(public_path('uploads/kyc_doc'), $pan_back);
          $kyc_request->pan_back = $pan_back;
        }
        $kyc_request->save();
        if ($kyc_request) {
          $success = true;
          $msg = 'KYC request sent successfully';
        } else {
          $msg = 'Server is busy, please try later.';
        }
      }
    } else {
      if ($data_exist->status == 0) {
        $msg = 'You request is already in process.';
      } elseif ($data_exist->status == 1) {
        $msg = 'Your KYC is already updated.';
      }
    }
    echo json_encode(array(
      'valid' => $success,
      'msg' => $msg,
      'url' => $url,
    ));
  }
  public function update_kyc_OLDD(Request $request)
  {
    $success = false;
    $url = '';
    $msg = '';
    $this->validate($request, [
      'document_type' => 'required',
      'document_number' => 'required',
      'front_image' => 'required|mimes:png,jpg,jpeg|max:10000',
      'back_image' => 'required|mimes:png,jpg,jpeg|max:10000',
    ]);
    $data_exist = KycRequest::where('user_id', Auth::user()->id)->where('status', 'accepted')->first();
    if (empty($data_exist) && Auth::user()->is_kyc == "no") {
      $kyc_request = new KycRequest();
      $kyc_request->user_id = Auth::user()->id;
      $kyc_request->document_type = $request->document_type;
      $kyc_request->document_number = $request->document_number;
      if ($request->file('front_image')) {
        $front_image = 'front_image_' . time() . '.' . $request->front_image->extension();
        $request->front_image->move(public_path('uploads/kyc_doc'), $front_image);
        $kyc_request->front_image = $front_image;
      }
      if ($request->file('back_image')) {
        $back_image = 'back_image_' . time() . '.' . $request->back_image->extension();
        $request->back_image->move(public_path('uploads/kyc_doc'), $back_image);
        $kyc_request->back_image = $back_image;
      }
      $kyc_request->save();
      if ($kyc_request) {
        $success = true;
        $msg = 'KYC request sent successfully';
      } else {
        $msg = 'Server is busy, please try later.';
      }
    } else {
      if ($data_exist->status == 0) {
        $msg = 'You request is already in process.';
      } elseif ($data_exist->status == 1) {
        $msg = 'Your KYC is already updated.';
      }
    }
    echo json_encode(array(
      'valid' => $success,
      'msg' => $msg,
      'url' => $url,
    ));
  }
  public function my_rewards()
  {
    $data['page_title'] = "Rewards";
    // $data['rewards']=DB::table('rewards')->get();
    $data['rewards'] = DB::table('level_commissions')->get();
    $data['wallet'] = UserWallet::where('user_id', Auth::id())->first();
    $data['directUsers'] = User::where('referral_id', Auth::id())->where('status', 1)->count();

    return view('manage.user.setting.rewards', $data);
  }

  public function rechargeWallet()
  {
    $data['page_title'] = "Recharge Wallet";
    return view('manage.user.setting.recharge_wallet', $data);
  }

  public function check_unusedcash_pin(Request $request)
  {
    $pin_code = $request->pin_code;
    //'allot_uid'=>Auth::user()->id,
    $pins = Transpin::where(['pin_code' => $pin_code, 'type' => 'product'])->first();
    if (!empty($pins)) {
      if ($pins->status == 0) {
        return "<b class='text-success' style='margin-bottom:20px;margin-top:10px'> You will receive PV $pins->pv .</b>";
      } else {
        return "<b class='text-danger' style='margin-bottom:20px;margin-top:10px'>Transaction pin already used.</b>";
      }
    } else {
      return "<b class='text-danger' style='margin-bottom:20px;margin-top:10px'>Invalid transaction pin.</b>";
    }
  }

  public function topupCashWallet(Request $request)
  {
    $validatedData = $request->validate([

      'transaction_pin' => 'required',
    ], [
      'transaction_pin.required' => 'Pin is required',
    ]);
    $pin_code = $request->transaction_pin;

    $trans_pin = Transpin::where(['pin_code' => $pin_code, 'type' => 'product'])->first();
    if (empty($trans_pin)) {
      return redirect()->back()->with('delmsg', 'Invalid transaction pin');
    } elseif ($trans_pin->status != 0) {
      return redirect()->back()->with('delmsg', 'Transaction pin already used.');
    } else {


      $trans = 'TP' . rand();
      $store = Transaction::create([
        'user_id' => Auth::id(),
        'trans_id' => $trans,
        'description' => 'Cash balance topup with pin code-' . $pin_code,
        'amount' => $trans_pin->pv,
        'new_balance' => $trans_pin->amount,
        'income_id' => $trans_pin->id,
        'transaction_hash' => $trans_pin->pin_code,
        'type' => 'topup_wallet',
      ]);
      if ($store) {

        $user_wallet = UserWallet::where('user_id', Auth::id())->first();
        $user_wallet->cash_balance += $trans_pin->pv;
        $user_wallet->save();

        $trans_pin->status = 1;
        $trans_pin->uid = Auth::id();
        $trans_pin->used_type = 'cash';
        $trans_pin->save();

        $url = url('recharge-wallet');
        $message = "Congratulations, your account activated successfully.";
        //send_email($user['email'], 'Account Activated ', $user['first_name'].' '.$user['last_name'], $message);
        return redirect($url)->with('msg', 'Cash balance topup successfully.');
      } else {
        return redirect()->back()->with('delmsg', "Something went wrong please try again");
      }
    }
  }



  public function ActivateAccount()
  {
    $data['page_title'] = "Activate Account";
    return view('manage.user.setting.activate_account', $data);
  }


  public function check_unused_pin(Request $request)
  {
    $pin_code = $request->pin_code;
    //'allot_uid'=>Auth::user()->id,
    $pins = Transpin::where(['transpins.pin_code' => $pin_code, 'transpins.status' => 0])->first();
    if (!empty($pins)) {
      return "<b class='text-success' style='margin-bottom:20px;margin-top:10px'>Valid pin</b>";
    } else {
      return "<b class='text-danger' style='margin-bottom:20px;margin-top:10px'>Invalid pin</b>";
    }
  }
  public function activate_account_validate(Request $request)
  {
    $validatedData = $request->validate([
      'userid' => 'required',
      'coupon' => 'required|max:10',
    ], [
      'userid.required' => 'UserId is required',
      'coupon.required' => 'Pin is required',
    ]);
    $pin_no = $request->coupon;
    $userid = $request->userid;
    $user = User::where('username', $userid)->where('type', 'user')->first();
    if (empty($user)) {
      return redirect()->back()->with('delmsg', 'UserId does not exist');
    } elseif ($user->status == 1) {
      return redirect()->back()->with('delmsg', 'UserId already activated');
    } else {
      $cpin = checkTransPin($pin_no);
      if ($cpin == 1) {
        $package_id = package_pin_id($pin_no);
        $package_price = getPackageAmountByPin($pin_no);
        $pack = Package::where('id', $package_id)->first();
        $pv = $pack->pv;
        $user_id = $user->id;
        $lend['user_id'] = $user_id;
        $lend['lend_amount'] = $package_price;
        $lend['package_id'] = $pack->id;
        $lend['package_name'] = $pack->title;
        $lend['pv'] = $pack->pv;
        //$lend['duration']= $pack->duration; 
        //$lend['remaining_days']= $pack->duration; 
        // $lend['total_return']= $pack->total_return; 
        //$lend['roi_amount']= $pack->roi;                 
        $lend['capping'] = $pack->capping;
        $lend['payment_method'] = 'pin';
        $lend['trx_hash'] = $pin_no;
        $lend['status'] = 1;
        $lend['activated_by'] = Auth::id();
        $save = LendingLog::create($lend);
        if ($save) {
          if ($user->status == 0) {
            deductFreeMemberBelow($user['id'], 'FREE');
            updateMemberBelow($user['id'], 'PAID');
            updatePair($user['id']);
            enableBinaryIncome($user->parent_id);
          }
          $user->package_id = $package_id;
          $user->self_business += $package_price;
          $user->mpin = $pin_no;
          $user->status = 1;
          updatePinStatus($pin_no, $user['id']);
          $user->save();
          $user_wallet = UserWallet::where('user_id', $user_id)->first();
          $new_balance = $user_wallet->binary_wallet;
          $trans = 'ACT' . rand();
          Transaction::create([
            'user_id' => $user->id,
            'trans_id' => $trans,
            'description' => ' Account activation with pin code-' . $pin_no,
            'amount' => $package_price,
            'new_balance' => $new_balance,
            'income_id' => $save->id,
            'type' => 'invest',
          ]);
          $total_bv = new BusinessValue();
          $total_bv->user_id = $user->id;
          $total_bv->parent_id = $user->parent_id;
          $total_bv->amount = $package_price;
          $total_bv->pv = $pv;
          $total_bv->save();
          updateDepositPV($user->id, $pv);
          updateDepositBV($user->id, $package_price);
          updateActiveStatus($user['id']);
          generateBinaryPayout();
          $url = url('activate-account');
          $message = "Congratulations, your account activated successfully.";
          send_email($user['email'], 'Account Activated ', $user['first_name'] . ' ' . $user['last_name'], $message);
          return redirect($url)->with('msg', 'Account activated successfully.');
        } else {
          return redirect()->back()->with('delmsg', "Something went wrong please try again");
        }
      } else {
        $msg = $cpin;
        return redirect()->back()->with('delmsg', $msg);
      }
    }
  }
  public function reg_success(Request $request)
  {
    $data['page_title'] = "Registration Success";
    // Session::put('uid',Auth::id());
    // Session::put('upass','123333');   
    if (!empty(Session::get('upass')) && !empty(Session::get('uid'))) {
      $data['upass'] = Session::get('upass');
      $uid = Session::get('uid');
      $buid = Session::get('buid');
      $data['user'] = User::find($uid);
      $data['userinfo'] = UserPersonalDetail::where(['user_id' => $data['user']->id])->first();
      //Session::forget('upass');
      //Session::forget('uid');
      $data['buser'] = User::find($buid);
      $data['buid'] = $data['buser']->username;
      return view('manage.user.network.reg_success', $data);
    } else {
      return redirect('home');
    }
  }
  public function add_user(Request $request)
  {

    $data['page_title'] = "Add New User";
    $data['sponsor_id'] = Auth::user()->username;
    $data['sponsor_name'] = Auth::user()->first_name . ' ' . Auth::user()->last_name;
    $position = "";
    $parent_id = "";
    $ref_id = "";
    if ($request->ref) {
      $ref_id = decrypt($request->ref);
    }

    if ($request->pos) {
      $position = $request->pos;
    }

    if ($request->parentid) {
      $parent_id = $request->parentid;
    }


    $data['pos'] = $position;
    $data['parent_id'] = $parent_id;
    $data['ref_id'] = $ref_id;
    $data['user_wallet'] = UserWallet::where('user_id', Auth::id())->first();
    $data['packs'] = Package::where('status', 1)->get();

    return view('manage.user.network.add_user', $data);
  }
  public function getUserRefId(Request $request)
  {
    // print_r($request->all());die;
    $success = false;
    $uname = '';
    $msg = '';
    //->where('id','!=',1)
    $id = User::where('username', $request->ref_id)->first();
    if (empty($id)) {
      $msg = "<i style='color: #f90808'>Invalid Sponsor Id</i>";
    } else {
      $uname = getUserFullName($id->id);
      $success = true;
      $uname = $uname;
      $msg = "
            <input type='hidden' id='referral_id' value='" . $id->id . "' name='referral_id'>
                    ";
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'uname' => $uname,
      )
    );
  }
  public function getUserPosition(Request $request)
  {
    if ($request->referrer_id == '') {
      return "<span class='help-block'><strong style='color: #f90808'>Please enter your Sponsor ID</strong></span>";
    } else {
      $referrer_id = $request->referrer_id;
      $poss = $request->pos;
      $willPosition = getLastChildOfLR($referrer_id, $poss);
      $pos = User::where('id', $willPosition)->first();
      // return "<span class='help-block'><strong style='color: #1ed81e'>You Will Join Under - $pos->username </strong></span>";
      return "<span class='help-block'><strong style='color: #1ed81e'></strong></span>";
    }
  }


  protected function pandingRegistrations(array $data)
  {
    $referral_id = $data['sponsor_id'];
    $ref_user = User::where(['username' => $referral_id])->first();
    $ref_id = $ref_user->id;
    $sponsor_id = $ref_id;
    $poss = $data['position'];
    $parent_id = ''; //  getLastChildOfLR($sponsor_id,$poss);
    $package_id = $data['package_id'];
    $pack = Package::where(['id' => $package_id, 'status' => 1])->first();

    $shipping_address = [
      'first_name' => $data['first_name'],
      'last_name'  => $data['last_name'],
      'email'      => $data['email'],
      'mobile'    => $data['phone_no'],
      'country'   => $data['country'],
      'city'      => $data['city'],
      'state'     => $data['state'],
      'zip'       => $data['zip'],
      'address'   => $data['address'],
    ];

    if (empty($data['is_same_billing'])) {
      $billing_address = [
        'first_name' => $data['billing_first_name'],
        'last_name'  => $data['billing_last_name'],
        'email'      => $data['billing_email'],
        'mobile'    => $data['billing_mobile'],
        'country'   => $data['billing_country'],
        'city'      => $data['billing_city'],
        'state'     => $data['billing_state'],
        'zip'       => $data['billing_zip'],
        'address'   => $data['billing_address'],
      ];
    } else {
      $billing_address = $shipping_address;
    }





    $user = PandingRegistration::create([
      //'username' => generate_username(),
      'first_name' => $data['first_name'],
      'last_name' => $data['last_name'],
      'referral_id' => $ref_id,
      'added_by' => Auth::id(),
      'parent_id' => $data['parent_id'],
      'position' => $data['position'],
      'country' => $data['country'],
      'country_code' => $data['country_code'],
      'email' => $data['email'],
      'phone_no' => $data['phone_no'],
      'password' => $data['password'],
      'package_id' => $package_id,
      'address' => json_encode([
        'address' => $data['address'],
        'state' => $data['state'],
        'zip' => $data['zip'],
        'country' => isset($data['country']) ? $data['country'] : null,
        'country_code' => isset($data['country_code']) ? $data['country_code'] : null,
        'city' => $data['city']
      ]),
      'shipping_address'  => json_encode($shipping_address),
      'billing_address'  => json_encode($billing_address),
      'payment_method' => $data['payment_method'],
      'shipping_method' => $data['shipping_method'],
      'price' => $pack->price,
      'ip' => myip(),
    ]);
    return $user;
  }





  public function createNewAccount(Request $request)
  {
    // print_r($request->all());die;
    $success = false;
    $url = '';
    $msg = '';
    //'regex:/^[a-zA-ZÑñ\s]+$/',
    $this->validate($request, [

      'first_name' => ['required',  'max:50'],
      'sponsor_id' => ['required', 'max:10'],
      //'username' => ['required', 'max:12'],           
      'position' => ['required'],
      'country' => ['required'],
      'country_code' => ['required'],
      'phone_no' => ['required', 'numeric', 'min:11'],
      'email' => ['string', 'email', 'max:50'],
      'password' => ['required', 'string', 'min:6', 'max:16', 'confirmed'],
      // 'otp'=>['required','min:6','max:6'],       
      // 'transaction_pin'=>['required'],
      //'agree_terms'=>['required'],
      'shipping_method'   => ['required'],
      'payment_method'   => ['required'],
      'address'           => ['required'],
      'city'              => ['required', 'max:50'],
      'state'             => ['required', 'max:50'],
      'zip'               => ['required', 'max:50'],


    ], [
      'sponsor_id.required' => "Sponsor Id could not be empty",
      'sponsor_id.max' => "Sponsor Id is not a valid format",
      'first_name.required' => "Please enter your name",
      'first_name.regex' => "First Name is not a  valid format",
      //'username.required'=>"Please enter your username",
      'position.required' => "Please select your stream position",
      //'country.required'=>"Please select country code",
      'phone_no.required' => "Phone no. is required",
      'phone_no.numeric' => "Phone no. is not a valid format",
      'email.required' => "Email is required",
      'email.email' => "Invalid Email",
    ]);
    $user0 = User::where(['username' => $request->sponsor_id])->where('id', '!=', 1)->first();
    $exitEmail = User::where(['email' => $request->email])->count();
    $exitPhone = User::where(['phone_no' => $request->phone_no])->count();
    $user_wallet = UserWallet::where(['user_id' => Auth::id()])->first();

    $pin_no = $request->transaction_pin;
    $payment_method = $request->payment_method;
    $package_id = ($request->package_id);
    $pack = Package::where(['id' => $package_id, 'status' => 1])->first();


    if (empty($pack)) {
      $msg = 'Invalid Package ';
    } elseif (empty($user0)) {
      // return redirect()->back()->with('error', 'Invalid Sponsor Id');
      $msg = 'Invalid Sponsor Id';
      // die;
    } elseif (isset($request->email) && $exitEmail > 0) {
      $msg = 'Email Id already exist';
    } elseif ($exitPhone > 0) {
      $msg = 'Mobile no. already exist';
    } elseif ($payment_method == 1 && Transpin::where(['pin_code' => $pin_no, 'type' => 'package'])->count() == 0) {
      $msg = 'Trasaction pin is not valid';
    } elseif ($payment_method == 1 && Transpin::where(['pin_code' => $pin_no, 'type' => 'package'])->first()->status != 0) {
      $msg = 'Trasaction pin is already used';
    } elseif ($payment_method == 1 && Transpin::where(['pin_code' => $pin_no, 'type' => 'package'])->first()->package_id != $package_id) {
      $msg = "This transaction pin not valid for selected package";
    } elseif ($payment_method == 1 && Transpin::where(['pin_code' => $pin_no, 'type' => 'package'])->first()->pv < $pack->pv) {
      $msg = "Transaction pin  do not have enough PV";
    } elseif ($payment_method == 4 &&  $pack->pv  > $user_wallet->cash_balance) {
      $msg = 'You cash wallet balance is low';
    } elseif (general()->is_registration_enable == 'no') {
      $msg = general()->registration_message;
      //die;
    } elseif ($payment_method == 2) {
      // online payment gateway
      $user = $this->pandingRegistrations($request->all());

      $orderid = $user->id;
      $amount = $pack->price;
      $bill_name = $user->first_name . ' ' . $user->last_name;
      $bill_email = $user->email;
      $bill_mobile = $user->phone_no;
      $bill_desc = 'Geongangmi  purchase';
      $channel = '';
      $currency = 'RM';

      $returnUrl = url('pay/notify');
      $callbackurl = url('pay/callback');
      $cancelurl = url('pay/notify');


      $reg_pay_id = RegisterPayment::insertGetId([
        'user_id' => $user->id,
        'email' => $user->email,
        'pay_amount' => $pack->price,
        'payment_id' => $user->id,
        'package_id' => $pack->id,
        'shipping_method' => $request->shipping_method,
        'payment_method' => $payment_method,
        'type' => 'new_register',
        'payment_details' => json_encode($pack)
      ]);

      Session::put('reg_panding_id', $reg_pay_id);

      //  $rms = new Payment(env('RMS_MERCHANT_ID'), env('RMS_VERIFY_KEY'), env('RMS_SECRET_KEY'), env('RMS_ENVIRONMENT'));
      $rms = new Payment($this->RMS_MERCHANT_ID, $this->RMS_VERIFY_KEY, $this->RMS_SECRET_KEY, $this->RMS_ENVIRONMENT);
      $paymentUrl = $rms->getPaymentUrl($orderid, $amount, $bill_name, $bill_email, $bill_mobile, $bill_desc, $channel, $currency, $returnUrl, $callbackurl, $cancelurl);
      $success = true;
      $url = $paymentUrl;
      $msg = 'Please wait sending you merchant site for complete payment.';
    } else {

      $data = $request->all();

      $sponsor_id = $user0->id;
      $ref_id = $user0->id;
      $sms_code = substr(time(), 4);
      $email_code = substr(rand(), 0, 6);
      $ref_id = 1;
      if (isset($data['sponsor_id']) && !empty($data['sponsor_id'])) {
        $usp = User::where('username', $data['sponsor_id'])->first();
        $ref_id = $usp->id;
      }

      $password = $data['password'];
      // $pass=123456;

      Session::put('mpass', $password);

      $sponsor_id = $ref_id;
      $poss = $data['position'];
      //$parent_id =  getLastChildOfLR($sponsor_id,$poss);

      if (isset($data['parent_id']) && !empty($data['parent_id'])) {
        $parent_id = $data['parent_id'];
        $childs = User::where('parent_id', $parent_id)->count();
        if ($childs >= 2) {
          $parent_id =  getLastChildOfLR($sponsor_id, $poss);
        }
      } else {
        $parent_id =  getLastChildOfLR($sponsor_id, $poss);
      }


      $user = User::create([
        'username' => generate_username(),
        'first_name' => $data['first_name'],
        'last_name' => $data['last_name'],
        'added_by' => Auth::id(),
        'referral_id' => $ref_id,
        'parent_id' => $parent_id,
        'position' => $data['position'],
        'email' => $data['email'],
        'phone_no' => $data['phone_no'],
        'country' => $data['country'],
        'country_code' => $data['country_code'],
        'password' => Hash::make($password),
        'address' => json_encode([
          'address' => $data['address'],
          'state' => $data['state'],
          'zip' => $data['zip'],
          'country' => isset($data['country']) ? $data['country'] : null,
          'country_code' =>  isset($data['country_code']) ? $data['country_code'] : null,
          'city' => $data['city']
        ]),
        'email_verified' => 0,
        'status' => 1,
        'smsv' => 1,
        'email_code' => $email_code,
        'sms_code' => $sms_code,
        'email_verification_token' => Str::random(32),
        'ip' => myip(),
      ]);
      if ($user) {

        UserWallet::create(['user_id' => $user['id']]);
        UserPersonalDetail::create(['user_id' => $user['id'], 'country' => $data['country'], 'pincode' => $data['zip'], 'address' => $data['address'], 'city' => $data['city'], 'state' => $data['state']]);
        MemberExtra::create(['user_id' => $user['id'], 'parent_id' => $user['parent_id'], 'position' => $data['position']]);
        updateMemberBelow($user['id'], 'Paid');
        update_team_size($user['referral_id']);
        updatePair($user['id']);


        $payment_status = 'pending';
        $status = 0;
        if ($payment_method == 1 || $payment_method == 4) {
          $payment_status = 'completed';
          $status = 1;
        }
        $shipping_address = [
          'first_name' => $request->first_name,
          'last_name'  => $request->last_name,
          'email'  => $request->email,
          'mobile'    => $request->phone_no,
          'country'   => $request->country,
          'city'      => $request->city,
          'state'     => $request->state,
          'zip'       => $request->zip,
          'address'   => $request->address,
        ];
        //isset($request->is_same_billing) && !
        if (empty($request->is_same_billing)) {
          $billing_address = [
            'first_name' => $request->billing_first_name,
            'last_name'  => $request->billing_last_name,
            'email'  => $request->billing_email,
            'mobile'    => $request->billing_mobile,
            'country'   => $request->billing_country,
            'city'      => $request->billing_city,
            'state'     => $request->billing_state,
            'zip'       => $request->billing_zip,
            'address'   => $request->billing_address,
          ];
        } else {
          $billing_address = $shipping_address;
        }



        /**********************store order**********************/
        $shipping_data  = ShippingMethod::find($request->shipping_method);
        $order = new Order;
        $order->order_number        = getTrx();
        $order->user_id             = $user->id;
        $order->shipping_address    = json_encode($shipping_address);
        $order->billing_address     = json_encode($billing_address);
        $order->shipping_method_id  = $request->shipping_method;
        $order->shipping_charge     = $shipping_data->charge;
        $order->transaction_no      = rand();;
        $order->order_type          = 1;
        $order->type                = 'package';
        $order->pin                 = $pin_no;
        $order->payment_status      = $payment_status;
        $order->payment_method      = $payment_method;
        $order->amount              = $pack->price;
        $order->total_pv            = $pack->pv;
        $order->total_amount        = $pack->price;
        $order->save();

        $order1 = Order::where('id', $order->id)->first();
        $od = new OrderDetail();
        $od->order_id       = $order1->id;
        $od->product_id     = $pack->id;
        $od->quantity       = 1;
        $od->base_price     = $pack->price;
        $od->pv             = $pack->pv;
        $od->total_pv       = $pack->pv * 1;
        $od->total_price    = $pack->price;
        $od->details        = json_encode($pack);
        $od->save();


        $lend['user_id'] = $user->id;
        $lend['activated_by'] = Auth::id();
        $lend['order_id'] = $order1->id;
        $lend['lend_amount'] = $pack->price;
        $lend['package_id'] = $pack->id;
        $lend['package_name'] = $pack->title;
        $lend['pv'] = $pack->pv;
        $lend['level_per_bonus'] = $pack->level_percentage;
        $lend['referral_bonus'] = $pack->referral_bonus;
        $lend['pairing_bonus'] = $pack->pairing_bonus;
        $lend['items'] = $pack->items;
        $lend['trx_hash'] = $pin_no;
        $lend['payment_method'] = $payment_method;
        $lend['capping'] = '500000';
        $lend['status'] = $status;
        $save = LendingLog::create($lend);

        $new_balance = 0;
        if ($payment_method == 4) {
          $new_balance = $user_wallet->cash_balance -= $pack->pv;
          $user_wallet->save();
        }



        if ($payment_method == 1 || $payment_method == 4) {
          if ($payment_method == 1) {
            updatePinStatus($pin_no, $user->id);
          }
          $order_pv = $pack->pv;

          if (!empty($user->referral_id)) {
            update_team_business($user->referral_id, $order_pv);
          }
          $user->self_business = $user->self_business + $order_pv;
          $user->package_id = $pack->id;
          $user->save();
          if ($order_pv > 0) {
            updateDepositPV($user->id, $order_pv);
          }

          if ($status == 1) {
            distributeReferralCommission($user->referral_id, $user->id, $order_pv, $save->id);
          }
        }



        $trans = rand();
        Transaction::create([
          'user_id' => $user->id,
          'trans_id' => $trans,
          'description' => 'Recruitment plan order placed with order Id#' . $order1->order_number,
          'amount' => $pack->pv,
          'new_balance' => $pack->price,
          'income_id' => $save->id,
          'type' => 'invest',
        ]);

        /******************************close store order**********************************/




        $message = '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;color:green;">Our warmest congratulations on your new account opening! This only shows that you have grown your business well. I pray for your prosperous.</p>';
        $message .= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">You have taken this path knowing that you can do it. Good luck with your new business. I wish you all the success and fulfillment towards your goal.</p>';
        $message .= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your email  :' . $user['email'] . ' </p>';
        $message .= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your User Id  :' . $user['username'] . ' </p>';
        $message .= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your password  :' . $password . ' </p>';
        $message .= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px; color:red;">Remember, never share your password with otherone. </p>';
        send_email($user['email'], 'Account Created Successfully', $user['first_name'] . ' ' . $user['last_name'], $message);
        $mgss = "<br> User Id: " . $user['username'] . "<br> Password: " . $password . "<br>";
        Session::put('uid', $user['id']);
        Session::put('buid', $user['parent_id']);
        Session::put('upass', $password);
        $success = true;
        $url = url('/reg-success');
        $msg = 'Account created successfully';
      } else {
        $msg = 'Something went wrong please try later';
      }
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }
  public function leftTeamSales()
  {
    $data['page_title'] = 'Left Team Sales';
    $data['uids'] = getDownlineByPos(Auth::id(), 'L');
    unset($GLOBALS['my_binary_array']);
    //  echo "<pre>";
    //print_r($data['uids'][0]);
    // die;
    return view('manage.user.team_sales.left_team_sales', $data);
  }
  public function rightTeamSales()
  {
    $data['page_title'] = 'Right Team Sales';
    $data['uids'] = getDownlineByPos(Auth::id(), 'R');
    unset($GLOBALS['my_binary_array']);
    // echo "<pre>";
    // print_r($data['uids'][0]);
    // die;
    return view('manage.user.team_sales.right_team_sales', $data);
  }
  public function getUserPaymentInfo(Request $request)
  {
    $success = false;
    $uname = '';
    $msg = '';
    $payment_info = '';
    if ($request->type == 1) {
      $pool = PoolTeam::where('id', $request->pool_id)->first();
    } elseif ($request->type == 2) {
      $pool = Pool2Team::where('id', $request->pool_id)->first();
    } elseif ($request->type == 3) {
      $pool = Pool3Team::where('id', $request->pool_id)->first();
    }
    if (empty($pool)) {
      $msg = "User not active";
    } else {
      $user_id = $pool->user_id;
      $uP = UserPersonalDetail::where('user_id', $user_id)->first();
      $plan = DB::table('plans')->where('id', $request->type)->first();
      $price = '<b>' . general()->symbol . ' ' . $plan->price . '</b>';
      $username = $pool->pool_username;
      if ($uP->payment_method == '') {
        $msg = "Payment details not updated";
      } else {
        if ($uP->payment_method == 'bank') {
          $success = true;
          $payment_info =  " 
                             <table class='table table-bordered'>
                                  <tr>
                                   <th>Bank Name</th>
                                   <td>$uP->bank_name</td>
                                  </tr>
                                  <tr>
                                   <th>Bank's IFSC </th>
                                   <td>$uP->ifsc</td>
                                  </tr>
                                   <tr>
                                   <th>Account No </th>
                                   <td>$uP->account_no</td>
                                  </tr>
                                  <tr>
                                   <th>Account Holder Name </th>
                                   <td>$uP->account_holder_name</td>
                                  </tr>
                                  <tr>
                                   <th>UserId</th>
                                   <td>$username</td>
                                  </tr>
                                  <tr>
                                   <th>Payment Amount</th>
                                   <td>$price</td>
                                  </tr>
                             </table>
                           ";
        } elseif ($uP->payment_method == 'upi') {
          $success = true;
          $payment_info =  " 
                             <table class='table table-bordered'>
                                  <tr>
                                   <th>UPI Address</th>
                                   <td>$uP->upi_address</td>
                                  </tr>
                                  <tr>
                                   <th>UserId</th>
                                   <td>$username</td>
                                  </tr>
                                  <tr>
                                   <th>Payment Amount</th>
                                   <td>$price</td>
                                  </tr>
                             </table>
                           ";
        } elseif ($uP->payment_method == 'qr_code') {
          $success = true;
          $img_path = asset('public/uploads/doc/' . $uP->qr_code);
          $payment_info =  " 
                                     <div class='row justify-content-center'> 
                                     <div class='col-sm-8'>
                                    <table class='table table-bordered'>
                                   <tr>
                                   <th>UserId</th>
                                   <td>$username</td>
                                  </tr>
                                  <tr>
                                   <th>Payment Amount</th>
                                   <td>$price</td>
                                  </tr>
                                  </table>
                                     <p>QR Code</p> 
                                     <img  class='img img-responsive img-thumbnail'  src='$img_path'>
                                     </div>
                                     </div>
                                  ";
        }
      }
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'payment_info' => $payment_info,
      )
    );
  }
  public function getUserPaymentForm(Request $request)
  {
    $success = false;
    $uname = '';
    $msg = '';
    $payment_info = '';
    if ($request->type == 1) {
      $pool = PoolTeam::where('id', $request->pool_id)->first();
    } elseif ($request->type == 2) {
      $pool = Pool2Team::where('id', $request->pool_id)->first();
    } elseif ($request->type == 3) {
      $pool = Pool3Team::where('id', $request->pool_id)->first();
    }
    if (empty($pool)) {
      $msg = "User not active";
    } else {
      $user_id = $pool->user_id;
      $parent_id = $pool->team_id;
      $pool_id = $pool->id;
      $uP = UserPersonalDetail::where('user_id', $user_id)->first();
      $plan = DB::table('plans')->where('id', $request->type)->first();
      $price = '<b>' . general()->symbol . ' ' . $plan->price . '</b>';
      $username = $pool->pool_username;
      if ($uP->payment_method == '') {
        $msg = "Payment details not updated";
      } else {
        $method_name = "";
        if ($uP->payment_method == 'bank') {
          $method_name = "Bank Account Transfer";
        } elseif ($uP->payment_method == 'upi') {
          $method_name = "Paid with UPI Address";
        } elseif ($uP->payment_method == 'qr_code') {
          $method_name = "Paid with QR code";
        }
        $success = true;
        $payment_info =  ' 
                      <div class="col-sm-6">
                         <div class="form-group">                   
                           <label>Payment Mode</label>
                            <select name="payment_mode"  class="form-control">
                            <option value="' . $uP->payment_method . '">' . $method_name . '</option>
                            </select>
                          </div>
                     </div>
                        <div class="col-sm-6">
                         <div class="form-group">                   
                           <label>Payment amount</label>
                           <input type="text" readonly min="0" name="payment_amount" class="form-control" placeholder="Amount " value="' . $plan->price . '">
                          </div>
                     </div>
                     <div class="col-sm-12">
                         <div class="form-group">                   
                           <label>Payment Reciept</label>
                           <input type="file" name="receipt" class="form-control" accept="image/jpeg,image/jpg, image/png">
                           <br><i class="text-danger"><b>Note:</b> Receipt should be .jpeg,.jpg and .png format</i>
                          </div>
                      <input type="hidden" name="package_id" value="' . $request->type . '" >
                      <input type="hidden" name="did" value="' . $request->did . '" >
                      <input type="hidden" name="pool_id" value="' . $pool_id . '" >
                     </div>
                           ';
      }
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'payment_info' => $payment_info,
      )
    );
  }
  public function uploadPaymentReciept(Request $request)
  {
    $success = false;
    $msg = '';
    $url = '';
    // $this->validate($request,[
    // 'qr_code' => ['required','image','mimes:jpeg,png,jpg']
    // ]);
    $this->validate($request, [
      'payment_mode' => 'required',
      'payment_amount' => 'required|numeric',
      'receipt' => 'required|mimes:png,jpg,jpeg|max:10000',
    ], [
      'payment_mode.required' => "Please choose payment mode",
      'payment_amount.required' => "Payment amount required",
      'payment_amount.numeric' => "Payment amount should be numeric value",
      'receipt.numeric' => "Payment receipt required",
    ]);
    $pool = PoolTeam::where('id', $request->pool_id)->first();
    $type = "1k";
    if ($request->package_id == 2) {
      $type = "2k";
      $pool = Pool2Team::where('id', $request->pool_id)->first();
    } elseif ($request->package_id == 3) {
      $type = "4k";
      $pool = Pool3Team::where('id', $request->pool_id)->first();
    }
    Session::flash('utype', $type);
    // $plan=DB::table('plans')->where('id', $request->package_id)->first();
    $receipt = new PaymentReceipt();
    $receipt->payment_mode = $request->payment_mode;
    $receipt->payment_amount = $request->payment_amount;
    $receipt->plan_id = $request->package_id;
    $receipt->pool_id = $request->pool_id;
    $receipt->did = $request->did;
    $receipt->parent_id = $pool->user_id;
    $receipt->user_id = Auth::user()->id;
    if ($request->file('receipt')) {
      $image_name = time() . '.' . $request->receipt->extension();
      $request->receipt->move(public_path('uploads/receipts'), $image_name);
      $receipt->receipt = $image_name;
    }
    if ($receipt->save()) {
      $success = true;
      $msg = "Receipt uploaded successfully.";
    } else {
      $msg = "Something went wrong please try again.";
    }
    echo json_encode(
      array(
        'valid' => $success,
        'url' => $url,
        'msg' => $msg
      )
    );
  }
  public function getReceiptInfo(Request $request)
  {
    $success = false;
    $uname = '';
    $msg = '';
    $payment_info = '';
    $receipt = PaymentReceipt::where('id', $request->receipt_id)->first();
    if (empty($receipt)) {
      $msg = "Invalid Request";
    } else {
      $receipt_id = $receipt->id;
      $mode = $receipt->payment_mode;
      $amount = $receipt->payment_amount;
      $img_path = asset('public/uploads/receipts/' . $receipt->receipt);
      $success = true;
      $payment_info =  ' 
                      <div class="col-sm-6">
                         <div class="form-group">                   
                           <label>Payment Mode</label><br>
                            <label><b>' . $mode . '</b></label>                            
                          </div>
                     </div>
                        <div class="col-sm-6">
                         <div class="form-group">                   
                           <label>Payment Amount</label><br>
                             <label><b>' . general()->symbol . priceFormat($amount) . '</b></label>
                          </div>
                     </div>
                     <div class="col-sm-12">
                         <div class="form-group">                   
                           <label>Payment Reciept</label><br>
                            <img src="' . $img_path . '" class="img-responsive img-thumbnail" style="height:150px">
                          </div>
                      <input type="hidden" name="pool_id" value="' . $receipt_id . '" >
                     </div>
                    <div class="col-sm-12">      
                 <a href="javascript:void(0)" class="btn btn-success text-light receipt-action" data-id="' . $receipt_id . '" data-status="approved" data-title="approve this request">Approve</a>
                  <a href="javascript:void(0)" class="btn btn-danger text-light receipt-action" data-id="' . $receipt_id . '" data-status="rejected" data-title="reject this request">Reject</a>
                 </div>
                           ';
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'payment_info' => $payment_info,
      )
    );
  }
  public function updateReceiptStatus(Request $request)
  {
    $success = false;
    $url = '';
    $msg = '';
    $receipt = PaymentReceipt::where('id', $request->receipt_id)->first();
    if (empty($receipt)) {
      $msg = "Invalid Request";
    } else {
      if ($request->status == 'approved') {
        $receipt->status = $request->status;
        $receipt->save();
        // if both upline approved then mark id as active
        $uplineApproved = PaymentReceipt::where(['did' => $receipt->did, 'plan_id' => $receipt->plan_id, 'status' => 'approved'])->count();
        if ($uplineApproved == 2) {
          if ($receipt->plan_id == 1) {
            $pool = PoolTeam::where('id', $receipt->did)->first();
            $pool->status = 1;
            $pool->save();
          } elseif ($receipt->plan_id == 2) {
            $pool = Pool2Team::where('id', $receipt->did)->first();
            $pool->status = 1;
            $pool->save();
          } elseif ($receipt->plan_id == 3) {
            $pool = Pool3Team::where('id', $receipt->did)->first();
            $pool->status = 1;
            $pool->save();
          }
        }
        $dTotal = PaymentReceipt::where(['pool_id' => $receipt->pool_id, 'plan_id' => $receipt->plan_id, 'status' => 'approved'])->count();
        if ($dTotal == 6 && $receipt->plan_id == 1) {
          $pool = PoolTeam::where('id', $receipt->pool_id)->first();
          $pool->status = 3;
          $pool->save();
          $cycle = PoolTeam::where('user_id', $pool->user_id)->count() + 1;
          if ($pool['referral_id'] > 0) {
            $head = PoolTeam::where('user_id', $pool['referral_id'])->whereIn('status', ['0', '1'])->orderBy('id', 'desc')->first();
            $ref_id1 = $head->id;
            $getReferCount = PoolTeam::where('team_id', $ref_id1)->whereIn('status', ['0', '1'])->count();
            if ($getReferCount >= 2) {
              $parentid = findSpacePoolParent($ref_id1);
            } else {
              $parentid = $ref_id1;
            }
            create_pool_team($parentid, $pool['user_id'], $pool['referral_id'], $cycle);
          }
        } elseif ($dTotal == 6 && $receipt->plan_id == 2) {
          $pool = Pool2Team::where('id', $receipt->pool_id)->first();
          $pool->status = 3;
          $pool->save();
          $cycle = Pool2Team::where('user_id', $pool->user_id)->count() + 1;
          if ($pool['referral_id'] > 0) {
            $head = Pool2Team::where('user_id', $pool['referral_id'])->whereIn('status', ['0', '1'])->orderBy('id', 'desc')->first();
            $ref_id1 = $head->id;
            $getReferCount = Pool2Team::where('team_id', $ref_id1)->whereIn('status', ['0', '1'])->count();
            if ($getReferCount >= 2) {
              $parentid = findSpacePool2Parent($ref_id1);
            } else {
              $parentid = $ref_id1;
            }
            create_pool2_team($parentid, $pool['user_id'], $pool['referral_id'], $cycle);
          }
        } elseif ($dTotal == 6 && $receipt->plan_id == 3) {
          $pool = Pool3Team::where('id', $receipt->pool_id)->first();
          $pool->status = 3;
          $pool->save();
          $cycle = Pool3Team::where('user_id', $pool->user_id)->count() + 1;
          if ($pool['referral_id'] > 0) {
            $head = Pool3Team::where('user_id', $pool['referral_id'])->whereIn('status', ['0', '1'])->orderBy('id', 'desc')->first();
            $ref_id1 = $head->id;
            $getReferCount = Pool3Team::where('team_id', $ref_id1)->whereIn('status', ['0', '1'])->count();
            if ($getReferCount >= 2) {
              $parentid = findSpacePool3Parent($ref_id1);
            } else {
              $parentid = $ref_id1;
            }
            create_pool3_team($parentid, $pool['user_id'], $pool['referral_id'], $cycle);
          }
        }
        $msg = "Request approved successfully.";
        $success = true;
      } else {
        $receipt->status = $request->status;
        $receipt->save();
        $msg = "Request rejected successfully.";
        $success = true;
      }
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }

  public function autopool_income_report()
  {
    $data['page_title'] = 'Autopool Income Report';
    return view('manage.user.report.autopool_income', $data);
  }

  public function ajax_autopool_income_report()
  {
    $list = Transaction::where([
      'transactions.user_id' => Auth::user()->id,
      'transactions.type' => 'autopool_income_rece'
    ])
      ->join('global_position', 'transactions.global_id', '=', 'global_position.id')
      ->select('transactions.*', 'global_position.pool')
      ->get();
    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('transactions.id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->addColumn('name', function ($row) {
        return getUserFullName($row->user_id) . "[" . getUserName($row->user_id) . "]";
      })
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->make();
  }

  public function autopool_position()
  {

    $data['page_title'] = "Autopool List";

    $data['title'] = "Autopool List";

    //$data['position'] =GlobalPosition::where('user_id',1)->paginate(10);

    // $data['general']  = General::first();

    $data['optional_club'] = GlobalPosition::where(['user_id' => auth::user()->id, 'type' => 2])->count();
    $data['bonus_ids'] = GlobalPosition::where(['user_id' => auth::user()->id, 'type' => 1])->count();
    $data['position'] = GlobalPosition::where('user_id', auth::user()->id)->paginate(10);
    //$data['position'] =GlobalPosition::where('user_id',1)->paginate(10);

    return view('manage.user.autopool.autopool_list', $data);
  }
  public function getUserId(Request $request)
  {
    // print_r($request->all());die;
    $success = false;
    $uname = '';
    $msg = '';
    //->where('id','!=',1)
    $id = User::where('username', $request->user_id)->first();
    if (empty($id)) {
      $msg = "<i style='color: #f90808'>Invalid User Id</i>";
    } else {
      $uname = getUserFullName($id->id);

      $success = true;
      $email = $id->email;
      $phone_no = $id->phone_no;
      $uname = $uname;
      $msg = "
            <input type='hidden' id='user_id' value='" . $id->id . "' name='user_id'>
                    ";
      // $msg= "

      //        ";
    }

    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'uname' => $uname,
        'email' => $email,
        'phone_no' => $phone_no,
        'id' => $id,
      )
    );
  }
  public function getProductPrice(Request $request)
  {
    $success = false;
    $price = 0;
    //$msg='';
    $formData = $request->all();
    $product_id = $formData['blog_linku_one'];
    $qty = $formData['quantity_linkn_one'];
    if (count($product_id) > 0) {
      $totalAmount = 0;
      for ($i = 0; $i <= count($product_id) - 1; $i++) {
        $string = $product_id[$i];
        $parts = explode("[", $string);
        $price = rtrim($parts[2], "]");
        $totalAmount += $price * $qty[$i];
        //echo $value; 
      }
      $success = 1;
      $price = $totalAmount;
    }
    echo json_encode(array(
      'valid' => $success,
      //'msg'=>$msg,
      'price' => $price
    ));



    // print_r($product_id);

    //   $qty = $formData['quantity_linkn_one'];
    //    $products = Product::whereIn('id', $product_id)->get();
    //    $totalAmount = 0;
    //    $i=count($qty)-1;
    //    foreach ($products as $index => $product) {  
    //      echo"<br>";
    //      echo $product->base_price;
    //      $quantity = $qty[$i];
    //      $totalAmount += $product->base_price * $quantity;
    //      $i--;
    //    }
    //    $success=1;
    //    $price=$totalAmount
    // echo json_encode(array(
    //        'valid'=>$success,
    //        'msg'=>$msg,
    //        'price'=>$price));
  }

  public function fr_sold($id)
  {
    $sales = Sale::where('id', $id)->first();
    if (!empty($sales)) {
      $seller_id = $sales->from_user_id;
      $user_id = $sales->to_user_id;
      $total_amount = $sales->total_amount;
      $products = json_decode($sales->products, true);


      $order = new Order;
      $order->order_number    = getTrx();
      $order->user_id         = $user_id;
      $order->seller_id       = $seller_id;
      $order->total_amount    = $total_amount;
      $order->amount    = $total_amount;
      $order->status          = 1;
      $order->payment_status  = 1;
      $order->order_type  = 3;
      $order->save();


      foreach ($products as $key => $item) {
        $p = Product::where('id', $item['product_id'])->first();
        if (!empty($p)) {
          $gst = $p->gst;
        } else {
          $gst = 0;
        }

        $OrderDetail = new OrderDetail;
        $OrderDetail->order_id = $order->id;
        $OrderDetail->product_id = $p->id;
        $OrderDetail->quantity = $item['quantity'];
        $OrderDetail->base_price = $p->base_price;
        $OrderDetail->total_price = $item['product_amount'] * $item['quantity'];
        $OrderDetail->gst = $p->gst;
        $OrderDetail->save();
      }
    }
  }

  public function saleProduct(Request $request)
  {
    $success = false;
    $msg = '';
    $url = '';
    $request->validate([
      'user_id' => 'required',
    ]);

    $formData = $request->all();
    $to_user_id = $request->user_id;
    $product_id = $formData['blog_linku_one'];
    $qty = $formData['quantity_linkn_one'];
    $fr2 = Franchise::where('user_id', Auth::id())->first();



    if (count($product_id) > 0) {
      $totalAmount = 0;
      for ($i = 0; $i <= count($product_id) - 1; $i++) {
        $string = $product_id[$i];
        $parts = explode("[", $string);
        $price = rtrim($parts[2], "]");
        $totalAmount += $price * $qty[$i];
      }
    }

    $products = [];
    foreach ($request['blog_linku_one'] as $key => $prod) {
      preg_match('/\[(\d+)\]\[(\d+\.\d+)\]/', $prod, $matches);
      $productId = $matches[1];
      $productAmount = $matches[2];
      $quantity = $request['quantity_linkn_one'][$key];
      $products[] = [
        'product_id' => $productId,
        'product_amount' => $productAmount,
        'quantity' => $quantity,
      ];
    }

    if ($to_user_id != Auth::user()->id) {
      $save = Sale::create([
        'to_user_id' => $to_user_id,
        'from_user_id' => Auth::user()->id,
        'products' => json_encode($products),
        'total_amount' => $totalAmount,
      ]);
      if ($save) {
        $success = 1;
        $this->fr_sold($save->id);
        $fr = Franchise::where('user_id', Auth::id())->first();
        $fr->balance = $fr->balance - $totalAmount;
        $fr->save();


        $msg = "Product sold successfully.";
      } else {
        $msg = "Something went wrong.";
      }
    } else {
      $msg = "You can not sale product to yourself.";
    }
    echo json_encode(array(
      'valid' => $success,
      'msg' => $msg,
      'url' => $url,
    ));
  }
  public function sale_log()
  {
    $data['page_title'] = 'Sale History';
    $data['sales'] = Sale::select('sales.*', 'users.username')
      ->leftjoin('users', 'sales.to_user_id', '=', 'users.id')
      ->where('sales.from_user_id', Auth::user()->id)
      ->get();

    return view('manage.user.order.sale_log', $data);
  }

  public function sale_log_detail($id)
  {


    $data['sales'] = Sale::select('sales.*', 'users.username')
      ->leftjoin('users', 'sales.to_user_id', '=', 'users.id')
      ->where('sales.from_user_id', Auth::user()->id)
      ->where('sales.id', $id)
      ->first();

    return view('manage.user.order.sale_log_details', $data);
  }

  public function pairing_bonus_report()
  {
    $data['page_title'] = 'Pairing Bonus';
    return view('manage.user.report.pairing_bonus', $data);
  }
  public function ajax_pairing_bonus_report()
  {
    $list = Income::select('incomes.*', 'users.username')->leftjoin('users', 'incomes.user_id', '=', 'users.id')
      ->where('incomes.type', 'pairing_bonus')
      ->where('incomes.user_id', Auth::user()->id);
    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('incomes.id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->addColumn('name', function ($row) {
        return getUserFullName($row->user_id) . "[" . getUserName($row->user_id) . "]";
      })
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->make();
  }

  public function mastership_bonus_report()
  {
    $data['page_title'] = 'Mastership Bonus';
    return view('manage.user.report.mastership_bonus', $data);
  }
  public function ajax_mastership_bonus_report()
  {
    $list = Income::select('incomes.*', 'users.username')->leftjoin('users', 'incomes.user_id', '=', 'users.id')
      ->where('incomes.type', 'mastership_bonus')
      ->where('incomes.user_id', Auth::user()->id);
    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('incomes.id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->addColumn('name', function ($row) {
        return getUserFullName($row->user_id) . "[" . getUserName($row->user_id) . "]";
      })
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->make();
  }


  public function matching_bonus_report()
  {
    $data['page_title'] = 'Matching Bonus';
    return view('manage.user.report.matching_bonus', $data);
  }
  public function ajax_matching_bonus_report()
  {
    $list = Income::select('incomes.*', 'users.username')->leftjoin('users', 'incomes.user_id', '=', 'users.id')
      ->where('incomes.type', 'matching_bonus')
      ->where('incomes.user_id', Auth::user()->id);
    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('incomes.id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->addColumn('name', function ($row) {
        return getUserFullName($row->user_id) . "[" . getUserName($row->user_id) . "]";
      })
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->make();
  }



  public function investment_index()
  {
    $data['page_title'] = 'Minting Investment Packages';
    $data['packages'] = PackageInvestment::where('status', 1)->get();
    $data['user_wallet'] = UserWallet::where('user_id', Auth::user()->id)->first();
    // $data['logs'] = LendingLog::where('user_id', Auth::user()->id)->exists();
    return view('manage.user.package.investment_index', $data);
  }

  public function investment_package_details()
  {

    $referrals = User::where('referral_id', Auth::user()->id)->count();
    if ($referrals < 3) {
      return redirect()->back();
    }

    $data['page_title'] = 'Investment Package Overview';
    $data['investment'] = InvestmentLogs::where('user_id', Auth::id())->first();
    $data['user_wallet'] = UserWallet::where('user_id', Auth::user()->id)->first();
    $data['package'] = Package::first();
    return view('manage.user.package.overview_investment', $data);
  }





  public function investment_package_confirm(Request $request)
  {

    if ($request->payment_method == 1) {
      $this->validate($request, [
        'payment_method' => 'required',
        'transaction_pin' => 'required',
      ]);
    } else {
      $this->validate($request, [
        'payment_method' => 'required',

      ]);
    }


    $success = false;
    $url = '';
    $msg = '';
    $payment_method = $request->payment_method;

    $user = User::where('id', Auth::user()->id)->first();
    $user_wallet = UserWallet::where('user_id', Auth::id())->first();

    $package_price = general()->investment_amount;

    if (general()->investment_amount <= 0) {
      $msg = "Package is not valid";
    } elseif (InvestmentLogs::where('user_id', Auth::id())->exists()) {
      $msg = "You have already purchased this package";
    } elseif ($payment_method == 'deposit_wallet' && UserWallet::where(['user_id' => Auth::user()->id])->first()->deposit_wallet < $package_price) {
      $msg = "Insufficient Deposit Wallet Balance";
    } elseif ($payment_method == 'withdrawl_wallet' && UserWallet::where(['user_id' => Auth::user()->id])->first()->withdrawl_wallet < $package_price) {
      $msg = "Insufficient Withdrawl Wallet Balance";
    } else {
      $status = 1;
      $lend['user_id'] = $user->id;
      $lend['type'] = 'investment';
      $lend['lend_amount'] = $package_price;
      $lend['roi_amount'] =  $package_price * general()->roi_percentage / 100;
      $lend['trx_hash'] = '0x000000';
      $lend['wallet_address'] = '0x00000';
      $lend['payment_method'] = $payment_method;
      $lend['capping'] = 2 * $package_price;
      $lend['status'] = 1;
      $store = InvestmentLogs::create($lend);

      if ($store) {


        if ($payment_method == 'withdrawl_wallet') {
          UserWallet::where('user_id', Auth::user()->id)->decrement('withdrawl_wallet', $package_price);
          $balance =  UserWallet::where('user_id', Auth::id())->first()->withdrawl_wallet;
        } else {
          UserWallet::where('user_id', Auth::user()->id)->decrement('deposit_wallet', $package_price);
          $balance =  UserWallet::where('user_id', Auth::id())->first()->deposit_wallet;
        }

        $log = $store;



        $new_balance = 0;




        // if ($payment_method == 1 || $payment_method == 4) {
        //   if ($payment_method == 1) {
        //     updatePinStatus($pin_no, $user->id);
        //   }
        //   $order_pv = $pack->pv;

        //   if (!empty($user->referral_id)) {
        //     update_team_investment_business($user->referral_id, $order_pv);
        //   }
        //   $user->self_investment_business = $user->self_investment_business + $pack->price;


        //   $user->save();
        // }


        $trans = rand();
        Transaction::create([
          'user_id' => $user->id,
          'trans_id' => $trans,
          'description' => 'Investment Package purchased',
          'amount' =>  $package_price,
          'new_balance' => $balance,
          'income_id' => $store->id,
          'type' => 'invest',
        ]);






        $success = true;
        $msg = "Investment done successfully";
        // $url=url('/order-status/'.encrypt($order1->order_number));;
        $url = route('investment_package_details');

        //$message ='Congratulations, Your purchase process complete. You invested '.general()->symbol.$pack->price.' in <b>'.$pack->title.'</b>';
        //send_email($user['email'], 'Purchase Completed ', $user['first_name'].' '.$user['last_name'], $message); 
      } else {
        $msg = "Some problem occured please try later";
      }
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }


  public function royalty_income()
  {    //  echo Auth::user()->id;die;  
    $data['page_title'] = 'Royalty Bonus';
    return view('manage.user.report.royalty_income', $data);
  }


  public function ajax_royalty_income()
  {    //  echo Auth::user()->id;die;  


    $list = Income::select('incomes.*', 'users.username', 'transactions.trans_id')
      ->leftjoin('transactions', 'transactions.income_id', '=', 'incomes.id')
      ->leftjoin('users', 'incomes.from_id', '=', 'users.id')
      ->whereIn('transactions.type', ['royalty'])
      ->where(['incomes.user_id' => Auth::user()->id]);

    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('incomes.id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->addColumn('from_name', function ($row) {
        return getUserName($row->from_id);
      })
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->addColumn('royalty_type', function ($row) {
        if ($row->level == 1) {
          return 'Silver';
        } elseif ($row->level == 2) {
          return 'Gold';
        } else {
          return 'Platinum';
        }
      })
      ->make();
  }




  public function transferPage()
  {
    $data['page_title'] = 'Person to Person Transfer';
    $data['userWallet'] = UserWallet::where('user_id', Auth::id())->first();
    return view('manage.user.transfer.usdt_transfer', $data);
  }


  public function transferFund(Request $request)
  {


    $success = false;
    $url = '';
    $msg = '';
    $this->validate(
      $request,
      [
        'amount' => 'required|numeric',
        'username' => 'required',
        'wallet' => 'required',
        // "otp" => "required|digits:6|numeric",
        // 'check_me' => 'required',             
      ],
      [
        'amount.required' => 'Amount is required',
        'username.required' => 'Please enter to Wallet Address',
        'wallet.required' => 'Please select transfer wallet',
        // 'otp.required'=>'One time password is required',
        // 'otp.digits'=>'One time password should be 6 digits',
        // 'check_me.required'=>'Please check this checkbox if you want to proceed'
      ]

    );

    // $pass_username= Session::get('transfer_username');
    //  $pass_otp=Session::get('transfer_otp');

    // $charge = $request->amount*general()->transfer_fee/100;
    //  $amount = $request->amount;
    $final_amount = $request->amount;
    $username = $request->username;
    $user = User::where('wallet_address', $request->username)->first();
    $from = User::where('id', Auth::id())->first();


    $transfererWallet = UserWallet::where('user_id', Auth::id())->first();
    $downline = getTeamChilds($from->id);
    $upline = getUnilevelUpline($from->id);
    $downline_upline = array_merge($downline, $upline);


    if ($request->wallet == 'r2r') {
      $available_balance = $transfererWallet->deposit_wallet;
    } else {
      $available_balance = $transfererWallet->withdrawl_wallet;
    }

    if (empty($user)) {
      $msg = 'Invalid User ';
    } elseif ($final_amount <= 0) {
      $msg = 'Invalid Amount Enter';
    } elseif ($user->id == $from->id) {
      $msg = "You can't transfer fund to yourself";
    } elseif ($available_balance < $final_amount) {
      $msg = 'Insufficient Balance';
    } elseif (!(in_array($user->id, $downline_upline))) {
      $msg = '!Sorry User is not in your upline/downline';
    }
    /*elseif($amount < general()->min_transfer)
            {
              $msg='Minimum transfer is '.general()->min_transfer;
            }
            elseif($amount > general()->max_transfer)
            {
              $msg= 'Maximum transfer is '.general()->max_transfer;
            }*/ else {
      $userWallet = UserWallet::where('user_id', $user->id)->first();
      $new_balance = $userWallet->deposit_wallet += $final_amount;
      $userWallet->update();

      $transferer = UserWallet::where('user_id', Auth::user()->id)->first();

      if ($request->wallet == 'r2r') {
        $new_balance1 = $transfererWallet->deposit_wallet -= $final_amount;
        $type = 'r2r';
      } else {
        $new_balance1 = $transfererWallet->withdrawl_wallet -= $final_amount;
        $type = 'e2r';
        //  $new_balance1=$transfererWallet->balance -= $amount;
      }
      $transfererWallet->update();

      $rand1 = 'FT' . rand();


      $inc = TransferRecord::create(
        [
          'from_user_id' => Auth::user()->id,
          'to_user_id' => $user['id'],
          'amount' => $final_amount,
          'type' => $type,
          //'charge'=>$charge,
          'total_amount' => $final_amount,
          'from_wallet' => $request->wallet,
          'status' => 1,
          'trans_id' => $rand1,
          'description' => "You have transferred $" . $final_amount . " to User Id " . strtoupper($user['username'])
        ]
      );


      Transaction::create([
        'user_id' => Auth::id(),
        'trans_id' => $rand1,
        'description' => "Fund transferred to User Id (" . strtoupper($user['username']) . ")",
        'amount' => $final_amount,
        'new_balance' => $new_balance,
        'wallet' => $request->wallet,
        'income_id' => $inc->id,
        'type' => 'transferer',

      ]);



      $rand2 = 'FTR' . rand();
      Transaction::create([
        'user_id' => $user['id'],
        'trans_id' => $rand2,
        'description' => "Fund received from User Id (" . strtoupper($from['username']) . ")",
        'amount' => $final_amount,
        'new_balance' => $new_balance1,
        'wallet' => $request->wallet,
        'income_id' => $inc->id,
        'type' => 'transfer',

      ]);




      /*
              $message="Your fund transfer process is completed. You have tranferred ".$request->amount." USDT to ".$user['username'].". Your current balance is ".$transfererWallet->balance." USDT.";
              $email=$transferer->email;
              send_email($email, 'USDT TRANSFERRED' ,$transferer->first_name.' '.$transferer->last_name, $message);
              $message1 =' You have just received  '.$final_amount.' USDT from  <b> '.$transferer['username'].'</b>. Your current balance is '.$userWallet['balance'].' USDT.';
              send_email($user->email, 'USDT RECEIVED' ,$user->first_name.' '.$user->last_name, $message1);
              */



      //Session::forget('ver_email');
      // Session::forget('ver_otp');
      $msg = "Fund transferred successfully";
      $success = true;
      $url = url('transferPage');
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }




  public function p2pTransferLog()
  {
    $data['page_title'] = 'Person to Person History';
    $data['userWallet'] = UserWallet::where('user_id', Auth::id())->first();
    return view('manage.user.transfer.fund_transfer_log', $data);
  }


  public function ajaxP2PTransferLog(Request $request)
  {
    $list = TransferRecord::join('users', 'users.id', '=', 'transfer_records.from_user_id')
      ->select("transfer_records.*", "users.username", "users.first_name", "users.last_name")
      ->where('transfer_records.to_user_id', '!=', Auth::user()->id)
      ->where(function ($query) {
        $query->where('transfer_records.from_user_id', Auth::user()->id)
          ->orWhere('transfer_records.to_user_id', Auth::user()->id);
      });

    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('created_at', function ($row) {
        return new_date($row->created_at);
      })
      ->addColumn('to_user_name', function ($row) {
        return substr(getUserWalletAddress($row->to_user_id), 0, 5) . '...' . substr(getUserWalletAddress($row->to_user_id), -5);
      })
      ->addColumn('from_user_name', function ($row) {
        return substr(getUserWalletAddress($row->from_user_id), 0, 5) . '...' . substr(getUserWalletAddress($row->from_user_id), -5);
      })
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->addColumn('charge', function ($row) {
        return priceFormat($row->charge);
      })
      ->addColumn('total_amount', function ($row) {
        return priceFormat($row->total_amount);
      })
      ->make();
  }


  public function ajaxwalletTransferLog(Request $request, $type = 'w2r')
  {

    $list = TransferRecord::join('users', 'users.id', '=', 'transfer_records.from_user_id')
      ->select("transfer_records.*", "users.username", 'users.first_name', 'users.last_name')
      ->where(['transfer_records.from_user_id' => Auth::user()->id])
      ->where(['transfer_records.to_user_id' => Auth::user()->id])
      ->where(['transfer_records.type' => $type]);

    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('created_at', function ($row) {
        return new_date($row->created_at);
      })
      ->addColumn('to_user_name', function ($row) {
        return getUserFullName($row->to_user_id) . "[" . getUserName($row->to_user_id) . "]";
      })
      ->addColumn('from_user_name', function ($row) {
        return getUserFullName($row->from_user_id) . "[" . getUserName($row->from_user_id) . "]";
      })
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->addColumn('charge', function ($row) {
        return priceFormat($row->charge);
      })
      ->addColumn('total_amount', function ($row) {
        return priceFormat($row->total_amount);
      })
      ->make();
  }


  public function get_user_id_for_fund_transfer(Request $request)
  {
    // print_r($request->all());die;
    $success = false;
    $uname = '';
    $msg = '';
    $status = 201;
    //->where('id','!=',1)
    $id = User::where('type', 'user')->where('wallet_address', $request->user_id)->first();


    if (empty($id)) {
      $msg = "<i style='color: #f90808'>Invalid User</i>";
    } else {

      $status = 200;
      $success = true;
      $msg = "<i class='fa fa-check' style='color:green;'></i>";
    }

    echo json_encode(
      array(
        'status' => $status,
        'valid' => $success,
        'msg' => $msg,


      )
    );
  }



  public function wallettransferPage()
  {
    $data['page_title'] = 'Wallet Transfer';
    $data['userWallet'] = UserWallet::where('user_id', Auth::id())->first();
    return view('manage.user.transfer.wallet_transfer', $data);
  }



  public function wallet_transfer_confirm(Request $request)
  {


    $success = false;
    $url = '';
    $msg = '';
    $this->validate(
      $request,
      [
        'amount' => 'required|numeric',

        // 'wallet' => 'required',    
        // "otp" => "required|digits:6|numeric",
        // 'check_me' => 'required',             
      ],
      [
        'amount.required' => 'Amount is required',

        // 'wallet.required'=>'Plwallet',
        // 'otp.required'=>'One time password is required',
        // 'otp.digits'=>'One time password should be 6 digits',
        // 'check_me.required'=>'Please check this checkbox if you want to proceed'
      ]

    );

    // $pass_username= Session::get('transfer_username');
    //  $pass_otp=Session::get('transfer_otp');

    // $charge = $request->amount*general()->transfer_fee/100;
    //  $amount = $request->amount;
    $final_amount = $request->amount;


    $from = User::where('id', Auth::id())->first();
    $transfererWallet = UserWallet::where('user_id', Auth::id())->first();

    $available_balance = $transfererWallet->withdrawl_wallet;

    if ($final_amount <= 0) {
      $msg = 'Invalid Amount Enter';
    } elseif ($available_balance < $final_amount) {
      $msg = 'Insufficient Balance';
    }
    /*elseif($amount < general()->min_transfer)
            {
              $msg='Minimum transfer is '.general()->min_transfer;
            }
            elseif($amount > general()->max_transfer)
            {
              $msg= 'Maximum transfer is '.general()->max_transfer;
            }*/ else {
      $trip_amount = $final_amount * 15 / 100;
      $user_amount = $final_amount * 85 / 100;
      $adminWallet = UserWallet::where('id', 1)->first();
      $new_balance_admin = $adminWallet->main_withdrawl_wallet += $trip_amount;
      $adminWallet->trip_wallet += $trip_amount;
      $adminWallet->update();

      $userWallet = UserWallet::where('user_id', $from->id)->first();
      $new_balance = $userWallet->main_withdrawl_wallet += $user_amount;
      $userWallet->trip_wallet += $trip_amount;
      $userWallet->update();

      $transferer = UserWallet::where('user_id', Auth::user()->id)->first();
      $new_balance1 = $transfererWallet->withdrawl_wallet -= $final_amount;

      $transfererWallet->update();

      $rand1 = 'WT' . rand();


      $inc = TransferRecord::create(
        [
          'from_user_id' => Auth::user()->id,
          'to_user_id' => Auth::user()->id,
          'amount' => $final_amount,
          'charge' => $trip_amount,
          'total_amount' => $user_amount,
          'from_wallet' => $request->wallet,
          'status' => 1,
          'trans_id' => $rand1,
          'description' => "You have transfer $" . $final_amount . " from earning wallet to withdrawl wallet"
        ]
      );


      Transaction::create([
        'user_id' => Auth::id(),
        'trans_id' => $rand1,
        'description' => "You have transfer $" . $final_amount . " from earning wallet to withdrawl wallet",
        'amount' => $final_amount,
        'new_balance' => $new_balance,
        'wallet' => $request->wallet,
        'income_id' => $inc->id,
        'type' => 'wallet_transfer',

      ]);

      $rand2 = 'AF' . rand();
      Transaction::create([
        'user_id' => 1,
        'trans_id' => $rand2,
        'description' => "Amount added in admin trip wallet",
        'amount' => $trip_amount,
        'new_balance' => $new_balance_admin,
        'wallet' => $request->wallet,
        'income_id' => $inc->id,
        'type' => 'wallet_transfer',

      ]);




      /*
              $message="Your fund transfer process is completed. You have tranferred ".$request->amount." USDT to ".$user['username'].". Your current balance is ".$transfererWallet->balance." USDT.";
              $email=$transferer->email;
              send_email($email, 'USDT TRANSFERRED' ,$transferer->first_name.' '.$transferer->last_name, $message);
              $message1 =' You have just received  '.$final_amount.' USDT from  <b> '.$transferer['username'].'</b>. Your current balance is '.$userWallet['balance'].' USDT.';
              send_email($user->email, 'USDT RECEIVED' ,$user->first_name.' '.$user->last_name, $message1);
              */



      //Session::forget('ver_email');
      // Session::forget('ver_otp');
      $msg = "Fund transferred successfully";
      $success = true;
      $url = url('wallettransferPage');
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }

  public function wallet_transfer_confirm_w2r(Request $request)
  {


    $success = false;
    $url = '';
    $msg = '';
    $this->validate(
      $request,
      [
        'amount' => 'required|numeric',
      ],
      [
        'amount.required' => 'Amount is required',
      ]

    );


    $final_amount = $request->amount;


    $from = User::where('id', Auth::id())->first();
    $transfererWallet = UserWallet::where('user_id', Auth::id())->first();

    $available_balance = $transfererWallet->main_withdrawl_wallet;

    if ($final_amount <= 0) {
      $msg = 'Invalid Amount Enter';
    } elseif ($available_balance < $final_amount) {
      $msg = 'Insufficient Balance';
    }
    /*elseif($amount < general()->min_transfer)
            {
              $msg='Minimum transfer is '.general()->min_transfer;
            }
            elseif($amount > general()->max_transfer)
            {
              $msg= 'Maximum transfer is '.general()->max_transfer;
            }*/ else {


      $new_balance = $transfererWallet->deposit_wallet += $final_amount;
      $new_balance1 = $transfererWallet->main_withdrawl_wallet -= $final_amount;
      $transfererWallet->update();

      $rand1 = 'WT' . rand();


      $inc = TransferRecord::create(
        [
          'from_user_id' => Auth::user()->id,
          'to_user_id' => Auth::user()->id,
          'amount' => $final_amount,
          'charge' => 0,
          'type' => 'w2r',
          'total_amount' => $final_amount,
          'from_wallet' => $request->wallet,
          'status' => 1,
          'trans_id' => $rand1,
          'description' => "You have transfer $" . $final_amount . " from withdrawl wallet to registration wallet"
        ]
      );


      Transaction::create([
        'user_id' => Auth::id(),
        'trans_id' => $rand1,
        'description' => "You have transfer $" . $final_amount . " from withdrawl wallet to registration wallet",
        'amount' => $final_amount,
        'new_balance' => $new_balance,
        'wallet' => $request->wallet,
        'income_id' => $inc->id,
        'type' => 'wallet_transfer',

      ]);






      $msg = "Fund transferred successfully";
      $success = true;
      $url = url('wallettransferPage');
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }


  public function check_transaction_pin(Request $request)
  {
    $pin_no = $request->transaction_pin;
    $package_id = $request->package_id;
    if (Transpin::where(['pin_code' => $pin_no, 'type' => 'package', 'package_id' => $package_id, 'status' => 0])->exists()) {

      return response()->json(array('status' => 200, 'msg' => 'Valid Pin'));
    } else {

      return response()->json(array('status' => 201, 'msg' => 'Invalid Pin'));
    }
  }


  public function my_level_team(Request $request)
  {
    $data["page_title"] = "My Team";
    $data["back"] = "no";
    $data['userList'] = User::where('referral_id', Auth::id())->get();
    $level = 1;

    if (!empty($request->level)) {
      $level = $request->level;
    }

    $userList = getLevelIds(Auth::id(), $level)[$level];
    $data['userList'] = $userList;
    $data['level'] = $level;

    return view("manage.user.network.my_level_team", $data);
  }

  public function storeclaimhistory(Request $request)
  {

    $ch = new ClaimHistory();
    $ch->user_id = Auth::user()->id;
    $ch->reciept = $request->reciept;
    $ch->created_at = Carbon::now();

    if ($ch->save()) {
      return response()->json(array('msg' => 'Action Performed Successfully.', 'status' => 200));
    } else {
      return response()->json(array('msg' => 'Something went wrong', 'status' => 201));
    }
  }

  public function claim()
  {
    $data['page_title'] = 'Minting Packages';
    $data['packages'] = Package::join('lending_logs', 'lending_logs.package_id', '=', 'packages.id')
      ->where('lending_logs.user_id', Auth::user()->id)
      ->groupBy('lending_logs.package_id')
      ->get();
    $data['logs'] = LendingLog::where('user_id', Auth::user()->id)->exists();
    $data['rounds'] = Round::where('status', 1)->get();
    $data['claim_history'] = ClaimHistory::where('user_id', Auth::user()->id)->get();
    return view('manage.user.package.claim', $data);
  }

  public function allowance()
  {
    $data['page_title'] = 'Allowance';
    if (Auth::user()->validator_status == 0) {
      return redirect()->back();
    }
    $data['allowance'] = Allowance::where('validator_id', Auth::id())->orderBy('id', 'desc')->get();
    return view('manage.user.package.allowance', $data);
  }


  public function allowance_action(Request $request)
  {
    $user = User::where('wallet_address', $request->wallet_address)->first();
    $validator = new Allowance;
    if ($user) {
      $validator->user_id = $user->id;
      if ($request->status == 'allow') {
        $user->allowance_status = 1;
      } else {
        $user->allowance_status = 0;
      }
      $user->save();
    }
    $validator->validator_id = Auth::id();
    $validator->wallet_address = $request->wallet_address;
    $validator->status = $request->status;
    $validator->receipt = $request->receipt;
    $validator->save();
    return response()->json(array('status' => 200, 'msg' => 'Action Performed Successfully'));
  }

  public function rankand_reward()
  {
    $data['previous_iteration_business'] = 0;
    $data["page_title"] = "Rank And Reward";
    $data['rank_reward'] = RoyaltyPlan::all();
    $data["logs"] = RoyaltyAchievedHistory::where([
      "user_id" => Auth::user()->id,
    ])
      ->orderBy("created_at", "desc")
      ->get();
    return view("manage.user.report.rankand_reward", $data);
  }

  public function my_pool_team()
  {
    $data['page_title'] = ' My Pool';
    $data['userWallet'] = UserWallet::where('user_id', Auth::id())->first();
    $data['pool_team_members'] = PoolTeam::where('user_id', Auth::user()->id)->get();
    return view('manage.user.network.my_pool_team', $data);
  }





  public function validate_package(Request $request)
  {

    $validator = Validator::make($request->all(), [
      'referral_id'     => 'required|exists:users,referral_id',
      'wallet_address'  => 'required|exists:users,wallet_address',
    ]);


    if ($validator->fails()) {
      return response()->json([
        'status' => 0,
        'errors' => $validator->errors(),
      ], 422);
    }



 $key = env('CUSTOM_ENCRYPTION_KEY');
    $client_private_key = '0x'.myDecrypt(general()->enc_private_key);


       $url=get_node_api_url()."get-address";
      $response = Http::post($url, [
        'privateKey' => $client_private_key,
    ]);


     if ($response->failed()) {
             return response()->json([
        'status' => 0,
        'errors' => [['Admin Key wrong or not found']],
      ], 201);
    }
    $address = $response->json()['address'];

    

    $pool_wallet_address = general()->pool_wallet_address;


    if (strtolower($pool_wallet_address) != strtolower($address)) {
      return response()->json([
        'status' => 0,
        'errors' => [['Admin Key is wrong.']],
      ], 201);
    }





    $user_id = Auth::user()->id;
    $package = Package::first();
    $eligibleUserAddress = getEligibleUserAddressForLevelIncome($user_id);
    $sponsor = User::where('referral_id', $request->referral_id)->first();
    $package_price = $package->price;
    $user = User::find($user_id);
    if (!$sponsor) {
      return response()->json([
        'status' => 0,
        'msg'    => 'Invalid referral ID',
      ], 404);
    }



    //AUTOPOOL ENTRY START
    $pool_entry = false;
    $referral_count = User::where('referral_id', $user->id)->count();
    $total_unlock_levels = $user->unlock_levels + 1;    //plus 1 for current unlock;

    if (
      ($total_unlock_levels) >= 2 &&
      $referral_count >= $package->autopool_referral_count &&
      !(PoolTeam::where('user_id', $user->id)->exists())
    ) {
      $pool_entry = true;
    }

    //AUTOPOOL ENTRY END  

    $data = [
      'sponsor_id'      => $sponsor->wallet_address,
      'wallet_address'  => $request->wallet_address,
      'package_price' => $package_price,
      'eligibleUserAddress' => $eligibleUserAddress,
      'pool_entry' => $pool_entry,
    ];

    return response()->json([
      'status' => 1,
      'msg'    => 'Validation OK',
      'data'   => $data,
    ], 200);
  }
}
