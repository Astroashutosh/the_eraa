<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EStore\Category;
use App\Models\General;
use App\Models\EStore\Product;
use App\Models\EStore\ProductCategory;
use App\Models\EStore\Products_categories;
use App\Models\EStore\ProductStock;
use App\Models\EStore\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\EStore\User;
use App\Models\ChildTeam;
use App\Models\Transaction;
use App\Models\Income;
use App\Models\Package;
use App\Models\EStore\Order;
use App\Models\WithdrawTransaction;
use App\Models\Deposit;
use App\Models\ExchangeRecord;
use App\Models\RoiTransaction;
use App\Models\TokenTransaction;
use App\Models\LendingLog;
use App\Exports\UsersExport;
use App\Imports\UsersImport;
use App\Exports\BanUsersExport;
use App\Exports\TopLeadersExport;
use App\Exports\InactiveUsersExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use App\Models\MissingPackageModel;
use Exception;
use Twilio\Rest\Client;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\LeadershipReward;
use App\Models\ProfileUpdateHistory;

use DB;
use Auth;
use Session;
use PDF;
use App\Models\Restaking;
use App\Models\RestakingPurchase;
use App\Models\RestakingTransactions;
use App\Models\LevelCommission;
use App\Models\WalletTransferLog;
use App\Models\UserWallet;
use App\Models\TransferRecord;
use App\Models\TokenTransferRecord;
use App\Models\KycRequest;
use App\Models\Advertisement;
use App\Models\AdvertisementLogs;
use App\Models\CronJob;
use App\Models\UserPersonalDetail;
use App\Models\ContactUs;
use App\Models\EStore\AssignProductAttribute;
use App\Models\CompanyTurnover;
use App\Models\Rank;
use App\Models\StakeGameHistory;
use App\Models\Admin\Franchise;
use App\Models\Admin\FranchiseWallet;
use Illuminate\Support\Str;
use DataTables;
use App\Models\Transpin;
use App\Models\EStore\ShippingMethod;
use App\Models\EStore\OrderDetail;
use App\Models\InvestmentLogs;
use App\Models\MemberExtra;
use App\Models\PoolBonus;
use App\Models\Round;
use App\Models\RoyaltyAchievedHistory;
use App\Models\RoyaltyPlan;
use Illuminate\Support\Facades\Validator;
use App\Models\VirtualBusinessHistory;

class AdminController extends Controller
{
  //
  public function __construct()
  {
    $this->middleware('auth');
  }
  public function dashboard_page()
  {
    $today = date('Y-m-d');
    $data['page_title'] = 'Dashbaord';
    $data['total_users'] = User::where('id', '!=', 1)->count();
    $data['active_users'] = User::where('status', 1)->where('type', 'user')->count();


    $data['packages'] = Package::get();
    $data['withdraw'] = WithdrawTransaction::where('status', '1')->sum('amount');
    $data['referral_commission'] = Income::whereIn('type', ['R', 'RR'])->sum('amount');
    $data['level_commission'] = Income::whereIn('type', ['Level'])->sum('amount');
    $data['performance_commission'] = Income::where('type', 'performance')->sum('amount');
    $data['withdraw_amount'] = WithdrawTransaction::where('status', 1)->sum('amount');
    $data['roi_tokens'] = RoiTransaction::sum('amount');
    $data['total_investment'] = LendingLog::sum('lend_amount');
    //  $data['total_sales']=Order::sum('total_amount');
    $data['reward_bonus'] = Income::where('type', 'Reward')->sum('amount');
    $data['trans'] = Transaction::orderBy('updated_at', 'desc')->limit(10)->get();
    $data['stakings'] = LendingLog::whereDate('created_at', Carbon::today())->get();
    // $data['turnover']=CompanyTurnover::where('id','1')->sum('amount');
    $data['user_wallet'] = 0;
    $data['direct_income'] = UserWallet::sum('referral_wallet');
    $data['binary_income'] = UserWallet::sum('matching_wallet');
        $data['autopool_income'] = Income::where('type', 'pool_bonus')->sum('amount');
 $data['total_bets'] = StakeGameHistory::count();
 $data['total_lapse'] = Transaction::whereIn('type', ['_R','_Level'])->sum('amount');
    $data['matching_bonus'] = 0;
    // $data['leadership_bonus']=LeadershipReward::sum('cash_incentive');
   // $data['active_round'] = Round::where('status', '1')->first();

    return view('manage.admin.dashboard', $data);
  }



  public function cron_jobs()
  {
    $today = date('Y-m-d');
    $data['page_title'] = 'Cron Jobs';
    return view('manage.admin.jobs', $data);
  }
  public function update_userpass(Request $request, $id)
  {
    if ($request->password_confirmation != $request->password) {
      return redirect()->back()->with("error", "New password & confirm password will be same");
    }
    $request->validate([
      'password' => 'required',
      'password' => 'required|min:6|max:15|confirmed',
    ]);
    $pass = $request->password;
    $user = User::where('id', $id)->first();
    $user->password = Hash::make($pass);
    $user->save();
    if ($user) {
      return redirect()->back()->with("success", "Password updated successfully");
    } else {
      return redirect()->back()->with("error", "Server busy, please try later");
    }
  }
  public function profile_update(Request $request)
  {
    $success = false;
    $url = '';
    $msg = '';



    $request->validate([
      'wallet_address' => 'required|regex:/^0x[a-fA-F0-9]{40}$/|unique:users,wallet_address,' . $request->id,
      'phone_no' => 'required',
      'email' => 'required',
      'remark' => 'nullable',
    ]);


    /*
    $this->validate($request,[
        'first_name' => 'required|regex:/^[a-zA-ZÑñ\s]+$/|max:50',
        'last_name' => 'regex:/^[a-zA-ZÑñ\s]+$/|max:50',
        //'father_name' => 'required|regex:/^[a-zA-ZÑñ\s]+$/|max:50',
        'email' => 'required',
        'dob' => 'required',
        'phone_no' => 'required|numeric|min:11',
         'address'=>'required',
         'country'=>'required',
        //'nominee'=>'required',
    ]);
    */

    //$remail=$request->email;
    //echo $remail;&& User::where('email',$remail)->where('id','!=',$general->id)->count() >0
    // if(empty($remail) )
    //     {
    //       $msg = "Email Required";
    //     }else{
    //      $user->first_name=$request->first_name;
    //      $user->last_name=$request->last_name;
    //      $user->email=$request->email;
    //      $user->phone_no=$request->phone_no;
    //      $user->dob=date('Y-m-d',strtotime($request->dob));

    //      if(!empty($request->rank_id))
    //      {
    //       $user->rank_id=$request->rank_id;

    //         $trans_id="RNK".rand();
    //       Transaction::create([        
    //         'user_id' => $user->id,
    //         'trans_id' => $trans_id,                        
    //         'description' => 'Rank Upgrade to  '.$request->rank_id,

    //         'type' => 'rank_upgrade_by_admin'                        
    //        ]);

    //      }

    //      $user->country=$request->country;
    //      $user->address=json_encode([
    //                       'address' => $request->address,
    //                       'state' => $request->state,
    //                       'zip' => $request->pincode,
    //                       'country' => isset($request->country) ? $request->country : null,
    //                       'country_code' =>  '',
    //                       'city' => $request->city
    //                   ]);
    //      if($request->file('image'))
    //      {
    //       $image = time().'.'.$request->image->extension();
    //       $request->image->move(public_path('uploads/user'), $image);
    //       $user->image =$image ;
    //      }
    //  $save=$user->save();
    //  if($save)
    //  {
    // $pro =UserPersonalDetail::where('user_id',$user->id)->first();
    //   $pro->dob=date('Y-m-d',strtotime($request->dob));
    //     $pro->address=$request->address;
    //      $pro->pincode=$request->pincode;
    //     $pro->country=$request->country;
    //       $pro->state=$request->state;
    //       $pro->city=$request->city;
    // $pro->pan_no=$request->pan_no;
    //  $pro_save= $pro->save();
    //print_r( $pro->addres);die();
    //       $success = true;
    //       $msg = "Profile updated successfully";
    //   }else{
    //       $msg = "Server busy please try later";
    //   }
    // }

    $user = User::where('id', $request->id)->first();
    $user->wallet_address = strtolower($request->wallet_address);
    $user->email = $request->email;
    $user->phone_no = $request->phone_no;
    $user->save();

    $history = new ProfileUpdateHistory();
    $history->user_id = $request->id;
    $history->email = $request->email;
    $history->phone_no = $request->phone_no;
    $history->wallet_address = strtolower($request->wallet_address);
    $history->remark = $request->remark;

    $history->save();

    $success = true;
    $msg = "Updated successfully";
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }
  public function profile($id = "")
  {
    $data['page_title'] = 'Profile';
    if (!empty($id)) {
      $id = $id;
    } else {
      $id = 1;
    }

    $data['user'] = User::find($id);

    $data['referrals'] = User::where('referral_id', $id)->get();


    // if(!empty($data['user']->country_id))  
    // {
    //      $co= DB::table('country')->where('id',$data['user']->country_id)->first();
    //      $country= $co->name;
    // }   

    // $data['country']=$country;  
    return view('manage.admin.users.profile', $data);
  }
  public function update_profile($id = "")
  {
    $data['page_title'] = 'Update Profile';
    if (!empty($id)) {
      $id = $id;
    } else {
      $id = 1;
    }

    $data['packages'] = Package::where('status', 1)->get();
    $data['user'] = User::join('user_wallets', 'user_wallets.user_id', 'users.id')
      //  ->join('user_personal_details','user_personal_details.user_id','users.id')         
      ->select('users.*', 'user_wallets.withdrawl_wallet')
      ->where('users.id', $id)->first();

    $data['user'] = User::where('id', $id)->first();
    $data['profile'] = UserPersonalDetail::where('user_id', $id)->first();
    $data['referrals'] = User::where('referral_id', $id)->get();
    // $data['ranks'] = Rank::get();


    $data['lendinglog'] = LendingLog::select('packages.price', 'lending_logs.*')
      ->leftJoin('packages', 'lending_logs.package_id', '=', 'packages.id')
      ->where('user_id', $id)->get();
    $data['rank_update_history'] = Transaction::where('type', 'rank_upgrade_by_admin')->where('user_id', $id)->get();

    $data['profile_history'] = ProfileUpdateHistory::where('user_id', $id)->get();


    return view('manage.admin.users.update_profile', $data);
  }
  public function user_tree($username)
  {
    $data['page_title'] = 'User  Tree';
    $user = User::where('username', $username)->first();
    if (!empty($user)) {
      $data['username'] = $username;
    } else {
      return redirect()->back()->with('delmsg', 'No user found');
    }
    return view('manage.admin.users.binary_tree', $data);
  }

  public function user_binary_tree($username)
  {
    $data['page_title'] = 'User  Tree';
    $user = User::where('username', $username)->first();
    if (!empty($user)) {
      $data['username'] = $username;
    } else {
      return redirect()->back()->with('delmsg', 'No user found');
    }
    return view('manage.admin.users.get_binary_tree', $data);
  }

  //franchise code

  public function user_franchise($id = "")
  {
    $data['page_title'] = 'Profile';
    if (!empty($id)) {
      $id = $id;
    } else {
      $id = 1;
    }
    $data['user'] = User::where('id', $id)->first();
    return view('manage.admin.users.franchise', $data);
  }

  public function save(Request $request)
  {
    $success = false;
    $url = '';
    $msg = '';
    $request->validate([
      'store_address' => 'required',
      'notes' => 'required',

    ]);

    $franch = new Franchise();
    $franch->store_address = $request->store_address;
    $franch->notes = $request->notes;
    $franch->user_id = $request->user_id;
    $franch->status = 1;
    $save = $franch->save();


    if ($save) {
      $user = User::find($request->user_id);
      $user->is_franchise = 1;
      $user->save();

      $msg = "Franchise created successfully.";
      $success = true;
      $url = url("admin/franchise-list");
    } else {
      $msg = "Server busy please try later";
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }

  public function franchise_list()
  {
    //print_r('ok');die;
    $data['page_title'] = 'Franchise List';
    $data['franchi'] = Franchise::orderBy('id', 'desc')->get();
    return view('manage.admin.users.franchise_list', $data);
  }


  public function user_franchise_wallet($id)
  {
    $data['page_title'] = 'Franchise Wallet';
    $data['franchi'] = FranchiseWallet::where('franchise_id', $id)->orderBy('id', 'desc')->get();
    $data['franchise'] = Franchise::where('id', $id)->first();
    return view('manage.admin.users.franchise_wallet', $data);
  }

  public function franchise_wallet_save(Request $request)
  {
    $success = false;
    $url = '';
    $msg = '';
    $request->validate([
      'type' => 'required',
      'amount' => 'required|numeric',
      'txn_id' => 'required',
      'notes' => 'required',
      'image' => 'required',
    ]);


    $franch = new FranchiseWallet();
    $franch->franchise_id = $request->franchise_id;
    $franch->type = $request->type;
    $franch->notes = $request->notes;
    $franch->user_id = $request->user_id;
    $franch->amount = $request->amount;
    $franch->transaction_id = $request->txn_id;
    if ($request->file('image')) {
      $image = time() . '.' . $request->image->extension();
      $request->image->move(public_path('uploads/franch_images'), $image);
      $franch->image = $image;
    }
    $save = $franch->save();


    if ($save) {

      $franchise = Franchise::where('user_id', $request->user_id)->first();
      if ($request->type == 'add') {
        $franchise->balance = $franchise->balance + $request->amount;
      } else {
        $franchise->balance = $franchise->balance - $request->amount;
      }

      $franchise->save();

      $msg = "Franchise wallet created successfully.";
      $success = true;
    } else {
      $msg = "Server busy please try later";
    }
    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }

  public function franchise_wallet_list()
  {
    //print_r('ok');die;
    $data['page_title'] = 'Franchise List';
    $data['franchi'] = FranchiseWallet::orderBy('id', 'desc')->get();
    return view('manage.admin.users.franchise_wallet_list', $data);
  }



  public function getUserBinaryTree(Request $request)
  {
    $data['page_title'] = 'User  Tree';
    $username = $request->username;
    $user = User::where('username', $username)->first();
    if (!empty($user)) {
      $data['username'] = $username;
    } else {
      $data['username'] = '';
    }
    return view('manage.admin.users.get_binary_tree', $data);
  }

  public function activeUserExportExcel()
  {
    return Excel::download(new UsersExport, 'active_users_' . time() . '.xlsx');
  }
  public function activeUserExportCSV()
  {
    return Excel::download(new UsersExport, 'active_users_' . time() . '.csv');
  }
  public function banUserExportExcel()
  {
    return Excel::download(new BanUsersExport, 'ban_users_' . time() . '.xlsx');
  }
  public function banUserExportCSV()
  {
    return Excel::download(new BanUsersExport, 'ban_users_' . time() . '.csv');
  }
  public function inactiveUserExportExcel()
  {
    return Excel::download(new InactiveUsersExport, 'inactive_users_' . time() . '.xlsx');
  }
  public function inactiveUserExportCSV()
  {
    return Excel::download(new InactiveUsersExport, 'inactive_users_' . time() . '.csv');
  }
  public function createUserPDF()
  {
    $products = User::all();
    view()->share('users', $products);
    $pdf = PDF::loadView('manage.admin.users.index', $products);
    return $pdf->download('file-pdf.pdf');
  }
  public function registered_users(Request $request)
  {
    $data['page_title'] = 'Active Members';
    $data['usercount'] = User::whereNotIn('id', [1])->count();
    return view('manage.admin.users.index', $data);
  }
  public function ajax_registered_users(Request $request)
  {
    $list = User::join('user_wallets', 'user_wallets.user_id', 'users.id')->whereNotIn('users.id', [1])->select('users.*', 'user_wallets.user_id', 'user_wallets.withdrawl_wallet');
    // echo "<pre>";
    // print_r($request->all());
    if (!empty($request->uname)) {
      //$list->where('id',$request->user_id);
      $keyword = $request->uname;
      $list->where('users.username', $keyword)->orWhere('users.email', $keyword)->orWhere('users.phone_no', $keyword);
    }
    // if(!empty($request->country)){
    //   $list->where('users.country',$request->country);
    // }
    if (isset($request->status) && $request->status != '') {
      if ($request->status == 1) {
        $list->where('users.status', $request->status);
      } else if ($request->status == 0) {
        $list->where('users.status', $request->status);
      } elseif ($request->status == 2) {
        $list->where('users.is_block', 'yes');
      } elseif ($request->status == 3) {
        $list->where('users.is_suspend', 'yes');
      }
    }

    // echo "<pre>";
    // print_r($list->get());
    // die();

    return DataTables::of($list)
      ->order(function ($query) {
        $query->orderBy('users.id', 'desc');
      })
      ->addIndexColumn()
      ->addColumn('full_name', function ($row) {
        return getUserFullName($row->id);
      })
      ->addColumn('sponsor_name', function ($row) {
        return getUserFullName($row->referral_id);
      })
      ->addColumn('sponsor_username', function ($row) {
        return getUserName($row->referral_id);
      })
      ->addColumn('sponsor_email', function ($row) {
        return getUserInfo($row->referral_id)->email;
      })
      ->addColumn('country_name', function ($row) {
        $country = "";
        if (!empty($row->country)) {
          $co = DB::table('country')->where('id', $row->country)->first();
          $country = $co->name;
        }

        return $country;
      })
      ->addColumn('packages', function ($row) {
        $packs = DB::table('lending_logs')->where('user_id', $row->id)->pluck('package_name');
        $pnames = '';
        if ($packs->count() > 0) {

          $pnames = json_decode($packs);
        }
        return $pnames;
      })
      // ->addColumn('magicloginlink', function($row){               
      //     return url('magic-login/'.$row->username);
      // })
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->make();
  }
  public function ban_users(Request $request)
  {
    $data['page_title'] = 'Banned Members';
    $data['usercount'] = User::whereNotIn('id', [1])->where('status', 2)->count();
    $queryUser = User::query();
    //Add sorting
    $queryUser->whereNotIn('id', [1])->where('status', 2)->orderBy('id', 'desc');
    //Add Conditions      
    if (isset($request->search)) {
      $keyword = $request->search;
      $queryUser->where('username', $keyword)->orWhere('email', $keyword)->orWhere('phone_no', $keyword);
    }
    //Fetch list of results
    $users = $queryUser->paginate(pageLimit());
    $data['users'] = $users;
    return view('manage.admin.users.ban_users', $data);
  }
  public function inactive_users(Request $request)
  {
    $data['page_title'] = 'Inactive Members';
    $data['usercount'] = User::whereNotIn('id', [1])->where('status', '!=', 1)->count();
    return view('manage.admin.users.inactive_users', $data);
  }
  public function get_inactive_users(Request $request)
  {
    $list = User::join('user_wallets', 'user_wallets.user_id', 'users.id')->whereNotIn('users.id', [1])->select('users.*', 'user_wallets.user_id', 'user_wallets.balance');
    // echo "<pre>";
    // print_r($request->all());
    if (!empty($request->uname)) {
      //$list->where('id',$request->user_id);
      $keyword = $request->uname;
      $list->where('users.username', $keyword)->orWhere('users.email', $keyword)->orWhere('users.phone_no', $keyword);
    }
    if (!empty($request->country)) {
      $list->where('users.country', $request->country);
    }
    if (!empty($request->status)) {
      if ($request->status == 0) {
        $list->where('users.status', $request->status);
      } elseif ($request->status == 2) {
        $list->where('users.is_block', 'yes');
      } elseif ($request->status == 3) {
        $list->where('users.is_suspend', 'yes');
      }
    } else {
      $list->where('users.status', '!=', 1);
    }
    return DataTables::of($list)
      ->order(function ($query) {
        $query->orderBy('users.id', 'asc');
      })
      ->addIndexColumn()
      ->addColumn('full_name', function ($row) {
        return getUserFullName($row->id);
      })
      ->addColumn('sponsor_name', function ($row) {
        return getUserFullName($row->referral_id);
      })
      ->addColumn('sponsor_username', function ($row) {
        return getUserName($row->referral_id);
      })
      ->addColumn('sponsor_email', function ($row) {
        return getUserInfo($row->referral_id)->email;
      })
      ->addColumn('country_name', function ($row) {
        $co = DB::table('country')->where('phonecode', $row->country)->first();
        return $co->name;
      })
      ->addColumn('packages', function ($row) {
        $packs = DB::table('lending_logs')->where('user_id', $row->id)->pluck('package_name');
        $pnames = json_decode($packs);
        return $pnames;
      })
      ->addColumn('magicloginlink', function ($row) {
        return url('magic-login/' . $row->username);
      })
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->make();
  }
  public function admin_all_transactions(Request $request)
  {
    $data['page_title'] = ' All Transactions';
    return view('manage.admin.report.transactions', $data);
  }
  public function ajax_admin_all_transactions(Request $request)
  {
    $list = Transaction::select('transactions.*', 'users.username')->leftjoin('users', 'transactions.user_id', '=', 'users.id');
    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('transactions.created_at', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('created_at', function ($row) {
        return dateFormat($row->created_at);
      })
      ->addColumn('fullname', function ($trs) {
        return getUserFullName($trs->user_id) . " [" . getUserName($trs->user_id) . "]";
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
  public function admin_referral_bonus()
  {
    $data['page_title'] = 'Referral Bonus';

    return view('manage.admin.report.referral_bonus', $data);
  }

  public function ajax_admin_referral_commission(Request $request)
  {



    $list = Income::select('incomes.*', 'users.username', 'transactions.trans_id')
      ->leftjoin('transactions', 'transactions.income_id', '=', 'incomes.id')
      ->leftjoin('users', 'incomes.from_id', '=', 'users.id')
      ->whereIn('transactions.type', ['R']);
    if (!empty($request->uname)) {
      //$list->where('id',$request->user_id);
      $keyword = $request->uname;
      $list->where('users.username', $keyword)->orWhere('users.email', $keyword)->orWhere('users.phone_no', $keyword);
    }

    return DataTables::of($list)
      ->order(function ($query) {
        $query->orderBy('incomes.created_at', 'desc');
      })
      ->addIndexColumn()
      ->addColumn('fullname', function ($row) {
        return getUserFullName($row->user_id) . ' [' . getUserName($row->user_id) . ']';
      })

      ->addColumn('from_user', function ($row) {
        return getUserName($row->from_id);
      })
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->make();
  }








  // mile stone start


  public function mile_stone()
  {
    $data['page_title'] = 'Milestone';

    return view('manage.admin.report.mile_stone', $data);
  }

  public function ajax_mile_stone(Request $request)
  {



    $list = Income::select('incomes.*', 'users.username', 'transactions.trans_id')
      ->leftjoin('transactions', 'transactions.income_id', '=', 'incomes.id')
      ->leftjoin('users', 'incomes.from_id', '=', 'users.id')
      ->whereIn('transactions.type', ['milestone', 'daily_passive']);
    if (!empty($request->uname)) {
      //$list->where('id',$request->user_id);
      $keyword = $request->uname;
      $list->where('users.username', $keyword)->orWhere('users.email', $keyword)->orWhere('users.phone_no', $keyword);
    }

    return DataTables::of($list)
      ->order(function ($query) {
        $query->orderBy('incomes.created_at', 'desc');
      })
      ->addIndexColumn()
      // ->addColumn('fullname', function($row){               
      //     return getUserFullName($row->user_id) .' ['.getUserName($row->user_id).']';
      // })

      // ->addColumn('from_user', function($row){               
      //     return getUserName($row->from_id);
      // })
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->make();
  }


  // mile stone end


  // daily passive start


  public function daily_passive()
  {
    $data['page_title'] = 'Referral Bonus';

    return view('manage.admin.report.daily_passive', $data);
  }

  public function ajax_daily_passive(Request $request)
  {



    $list = Income::select('incomes.*', 'users.username', 'transactions.trans_id')
      ->leftjoin('transactions', 'transactions.income_id', '=', 'incomes.id')
      ->leftjoin('users', 'incomes.from_id', '=', 'users.id')
      ->whereIn('transactions.type', ['daily_passive']);
    if (!empty($request->uname)) {
      //$list->where('id',$request->user_id);
      $keyword = $request->uname;
      $list->where('users.username', $keyword)->orWhere('users.email', $keyword)->orWhere('users.phone_no', $keyword);
    }

    return DataTables::of($list)
      ->order(function ($query) {
        $query->orderBy('incomes.created_at', 'desc');
      })
      ->addIndexColumn()
      // ->addColumn('fullname', function($row){               
      //     return getUserFullName($row->user_id) .' ['.getUserName($row->user_id).']';
      // })

      // ->addColumn('from_user', function($row){               
      //     return getUserName($row->from_id);
      // })
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->make();
  }


  // daily passive  end











  public function admin_level_income(Request $request)
  {
    $data['page_title'] = 'StartUp Bonus';
    return view('manage.admin.report.level_income', $data);
  }

  public function ajax_admin_level_income(Request $request)
  {

    $list = Income::select('incomes.*', 'users.username', 'transactions.trans_id')
      ->leftjoin('transactions', 'transactions.income_id', '=', 'incomes.id')
      ->leftjoin('users', 'incomes.from_id', '=', 'users.id')
      ->whereIn('transactions.type', ['Level', 'RLevel']);
    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('incomes.id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->addColumn('fullname', function ($row) {
        return getUserFullName($row->user_id) . ' [' . getUserName($row->user_id) . ']';
      })
      ->addColumn('from_user', function ($row) {
        return getUserName($row->from_id);
      })
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })

      ->make();
  }

  public function admin_coin_payments(Request $request)
  {
    $data['page_title'] = ' Coin Payments';
    return view('manage.admin.report.coin_payments', $data);
  }
  public function ajax_admin_coin_payments(Request $request)
  {
    $list = DB::table('cp_transactions')->join('lending_logs', 'lending_logs.trx_hash', 'cp_transactions.txn_id')->join('users', 'users.id', 'lending_logs.user_id')->select('cp_transactions.*', 'lending_logs.user_id', 'lending_logs.lend_amount', 'lending_logs.package_name', 'users.username', 'users.email', 'users.phone_no', 'users.country');
    // echo "<pre>";
    // print_r($request->all());
    if (!empty($request->uname)) {
      //$list->where('id',$request->user_id);
      $keyword = $request->uname;
      // /->orWhere('users.email',$keyword)->orWhere('users.phone_no',$keyword)
      $list->where('users.username', $keyword);
    }
    if (!empty($request->country)) {
      $list->where('users.country', $request->country);
    }
    return DataTables::of($list)
      ->order(function ($query) {
        $query->orderBy('cp_transactions.id', 'asc');
      })
      ->addIndexColumn()
      ->addColumn('full_name', function ($row) {
        return getUserFullName($row->user_id);
      })
      ->addColumn('country_name', function ($row) {
        $co = DB::table('country')->where('phonecode', $row->country)->first();
        return $co->name;
      })
      ->addColumn('packages', function ($row) {
        $pnames = $row->package_name;
        return $pnames;
      })
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })
      ->make();
  }
  public function daily_business_report(Request $request)
  {
    $data['page_title'] = ' Daily Business Report';
    return view('manage.admin.report.daily_business_report', $data);
  }
  public function ajax_daily_business_report(Request $request)
  {
    $success = false;
    $message = "";
    $html = "";
    $start_date = $request->start_date;
    $end_date = $request->end_date;
    //   $begin = new DateTime('2010-05-01');
    // $end = new DateTime('2010-05-10');
    // $interval = DateInterval::createFromDateString('1 day');
    // $period = new DatePeriod($begin, $interval, $end);
    // foreach ($period as $dt) {
    //     echo $dt->format("l Y-m-d H:i:s\n");
    // }
    $start = $start_date;
    $end   = $end_date;
    $datediff = strtotime($end) - strtotime($start);
    $datediff = floor($datediff / (60 * 60 * 24));
    ob_start();
    for ($i = 0; $i < $datediff + 1; $i++) {
      $start_date = date("Y-m-d", strtotime($end . '- ' . $i . 'day'));
      $signups = User::whereDate('created_at', $start_date)->count();
      $investment = LendingLog::whereDate('created_at', $start_date)->whereIn('status', [1, 2])->sum('lend_amount');
      $cash_investment = 0;
      $bonus_investment = 0;
      $power_investment = 0;
?>
      <tr>
        <td><?= date('d M Y', strtotime($start_date)); ?></td>
        <td><?= $signups; ?></td>
        <td>$<?= $investment; ?></td>
        <td>$<?= $cash_investment; ?></td>
        <td>$<?= $bonus_investment; ?></td>
        <td>$<?= $power_investment; ?></td>
      </tr>
<?php }
    $html = ob_get_clean();
    echo json_encode(array(
      "valid" => $success,
      "html" => $html,
      "msg" => $message
    ));
  }
  public function country_business_report(Request $request)
  {
    $data['page_title'] = ' Country Business Report';
    return view('manage.admin.report.country_business_report', $data);
  }
  public function ajax_country_business_report(Request $request)
  {
    $list = DB::table('country')->select('country.*')->orderBy('name', $request->order_by);
    if (!empty($request->country)) {
      $list->where('phonecode', $request->country);
    }
    return DataTables::of($list)
      // ->order(function ($query,$request) {                   
      //     $query->orderBy('name', $request->order_by);
      //     })
      ->addIndexColumn()
      ->addColumn('referral_wallet', function ($row) {
        $total = UserWallet::join('users', 'users.id', 'user_wallets.user_id')
          ->where('users.country', $row->phonecode)->sum('referral_wallet');
        return priceFormat($total);
      })
      ->addColumn('binary_wallet', function ($row) {
        $total = UserWallet::join('users', 'users.id', 'user_wallets.user_id')
          ->where('users.country', $row->phonecode)->sum('binary_wallet');
        return priceFormat($total);
      })
      ->addColumn('roi_wallet', function ($row) {
        $total = UserWallet::join('users', 'users.id', 'user_wallets.user_id')
          ->where('users.country', $row->phonecode)->sum('roi_wallet');
        return priceFormat($total);
      })
      ->addColumn('cash_payment', function ($row) {
        $total = 0;
        LendingLog::join('users', 'users.id', 'lending_logs.user_id')
          ->where('users.country', $row->phonecode)->sum('lend_amount');
        return priceFormat($total);
      })
      ->addColumn('coin_payments', function ($row) {
        $total = LendingLog::join('users', 'users.id', 'lending_logs.user_id')
          ->where('lending_logs.payment_method', 'coin_payment')
          ->whereIn('lending_logs.status', [1, 2])
          ->where('users.country', $row->phonecode)->sum('lend_amount');
        return priceFormat($total);
      })
      ->addColumn('total_payments', function ($row) {
        $total = LendingLog::join('users', 'users.id', 'lending_logs.user_id')
          ->where('lending_logs.payment_method', 'coin_payment')
          ->whereIn('lending_logs.status', [1, 2])
          ->where('users.country', $row->phonecode)->sum('lend_amount');
        return priceFormat($total);
      })
      ->addColumn('withdrawals', function ($row) {
        $total = WithdrawTransaction::join('users', 'users.id', 'withdraw_transactions.user_id')
          ->where('withdraw_transactions.status', 1)
          ->where('users.country', $row->phonecode)->sum('total_amount');
        return priceFormat($total);
      })
      ->addColumn('users', function ($row) {
        $total = UserWallet::join('users', 'users.id', 'user_wallets.user_id')
          ->where('users.country', $row->phonecode)
          ->count('user_id');
        return ($total);
      })
      ->make();
  }
    public function admin_roi_report(Request $request)
  {
    $data['page_title'] = 'ROI Income';
    return view('manage.admin.report.roi_report', $data);
  }

  public function admin_globalpool_income(Request $request)
  {
    $data['page_title'] = 'Global Pool Income';
    return view('manage.admin.report.globalpool_income', $data);
  }


  public function admin_autopool_report(Request $request)
  {
    $data['page_title'] = 'Autopool Income';
    $data['lists'] = Transaction::where('type', 'autopool_income_rece')->orderBy('created_at', 'desc')->get();
    return view('manage.admin.report.autopool_income', $data);
  }

  public function ajax_admin_autopool_report(Request $request)
  {
    $list = Transaction::select('transactions.*', 'users.username', 'users.email', 'users.phone_no', 'users.country', 'global_position.pool')->leftjoin('users', 'transactions.user_id', '=', 'users.id')->leftjoin('global_position', 'transactions.global_id', '=', 'global_position.id')
      ->where('transactions.type', 'autopool_income_rece');
    if (!empty($request->uname)) {
      //$list->where('id',$request->user_id);
      $keyword = $request->uname;
      $list->where('users.username', $keyword)->orWhere('users.email', $keyword)->orWhere('users.phone_no', $keyword);
    }
    if (!empty($request->country)) {
      $list->where('users.country', $request->country);
    }
    return DataTables::of($list)
      ->order(function ($query) {
        $query->orderBy('transactions.id', 'desc');
      })
      ->addIndexColumn()
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })

      ->addColumn('full_name', function ($row) {
        return getUserFullName($row->user_id) . ' [' . getUserName($row->user_id) . ']';
      })
      ->addColumn('created_at', function ($row) {
        return dateFormat($row->created_at);
      })
      ->make();
  }
  
  
    public function ajax_admin_globalpool_income(Request $request)
  {
    $list = Income::join('users', 'incomes.user_id', '=', 'users.id')->select('incomes.*', 'users.username', 'users.email', 'users.phone_no', 'users.country')
     ->where('incomes.type', 'pool_bonus');
    if (!empty($request->uname)) {
      //$list->where('id',$request->user_id);
      $keyword = $request->uname;
      $list->where('users.username', $keyword)->orWhere('users.email', $keyword)->orWhere('users.phone_no', $keyword);
    }
    if (!empty($request->country)) {
      $list->where('users.country', $request->country);
    }
    return DataTables::of($list)
      ->order(function ($query) {
        $query->orderBy('incomes.id', 'desc');
      })
      ->addIndexColumn()
      ->addColumn('amount', function ($row) {
        return general()->symbol . round($row->amount, 4);
      })
    ->addColumn('description', function ($row) {
            return $row->description;
        })
        ->addColumn('pool', function ($row) {
            return $row->level;
        })
      ->addColumn('full_name', function ($row) {
        return getUserFullName($row->user_id);
      })
      ->addColumn('date', function ($row) {
        return date('Y-m-d', strtotime($row->created_at));
      })
      ->make();
  }

  
  
 public function ajax_admin_roi_report(Request $request)
{
    $list = RoiTransaction::join('users', 'users.id', '=', 'roi_transactions.user_id')
        ->select('roi_transactions.*', 'users.username', 'users.email', 'users.phone_no', 'users.country')
        ->orderBy('roi_transactions.created_at', 'desc');

    if (!empty($request->uname)) {
        $keyword = $request->uname;
        $list->where(function ($query) use ($keyword) {
            $query->where('users.username', $keyword)
                  ->orWhere('users.email', $keyword)
                  ->orWhere('users.phone_no', $keyword);
        });
    }

    if (!empty($request->country)) {
        $list->where('users.country', $request->country);
    }

    return DataTables::of($list)
        ->addIndexColumn()
        ->addColumn('amount', function ($row) {
            return general()->symbol . round($row->amount, 4);
        })
        ->addColumn('description', function ($row) {
            return $row->description;
        })
        ->addColumn('trans_id', function ($row) {
            return $row->trans_id;
        })
        ->addColumn('full_name', function ($row) {
            return getUserFullName($row->user_id);
        })
        ->addColumn('date', function ($row) {
            return $row->created_at->format('Y-m-d H:i:s');
        })
        ->make(true);
}


  public function ajax_admin_roi_repor2t_test(Request $request)
  {
    $list = TokenTransaction::select('token_transactions.*', 'users.username')
      ->leftjoin('users', 'token_transactions.user_id', '=', 'users.id');
    return DataTables::of($list)
      ->order(function ($query) {
        $query->orderBy('token_transactions.created_at', 'desc');
      })
      ->addIndexColumn()
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->addColumn('fullname', function ($row) {
        return getUserFullName($row->user_id) . ' [' . getUserName($row->user_id) . ']';
      })
      ->addColumn('created_at', function ($row) {
        return dateFormat($row->created_at);
      })
      ->make();
  }
  public function binary_bonus()
  {
    $data['page_title'] = 'Royalty Bonus';
    return view('manage.admin.report.binary_report', $data);
  }
  public function ajax_binary_bonus(Request $request)
  {

    //echo "<pre>";
    // print_r($request->all());die;
    // $list=Income::select('incomes.*','users.username','transactions.trans_id')
    //   ->leftjoin('users','incomes.user_id','=','users.id')
    //   ->leftjoin('transactions','transactions.income_id','=','incomes.id')
    //   ->where('incomes.type','B');
    $list = Income::select('incomes.*', 'users.username', 'users.email', 'users.phone_no', 'transactions.trans_id')
      ->leftjoin('users', 'incomes.user_id', '=', 'users.id')
      ->leftjoin('transactions', 'transactions.income_id', '=', 'incomes.id')
      ->where('transactions.type', 'royalty')
      ->where('incomes.type', 'royalty');
    if (!empty($request->uname)) {
      //$list->where('id',$request->user_id);
      $keyword = $request->uname;
      $list->where('users.username', $keyword)->orWhere('users.email', $keyword)->orWhere('users.phone_no', $keyword);
    }


    return DataTables::of($list)
      ->order(function ($query) {
        $query->orderBy('incomes.id', 'desc');
      })
      ->addIndexColumn()
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->addColumn('full_name', function ($row) {
        return getUserFullName($row->user_id);
      })

      ->addColumn('created_at', function ($row) {
        return dateFormat($row->created_at);
      })
      ->make();
  }
  public function requestWithdraw()
  {
    $data['page_title'] = ' Withdraw Requests';
    return view('manage.admin.withdraw.withdraw_request', $data);
  }



  public function ajax_requestWithdraw(Request $request)
  {
    $list = WithdrawTransaction::join('users', 'users.id', 'withdraw_transactions.user_id')
      ->select('withdraw_transactions.*', 'users.username', 'users.email', 'users.phone_no', 'users.country');


    if (!empty($request->uname)) {
      $keyword = $request->uname;
      $list->where(function ($query) use ($keyword) {
        $query->where('users.username', $keyword)
          ->orWhere('users.email', $keyword)
          ->orWhere('users.phone_no', $keyword);
      });
    }

    if (!empty($request->country)) {
      $list->where('users.country', $request->country);
    }

    if ((!empty($request->status) && $request->status != 4) || $request->status == 0) {
      $list->where('withdraw_transactions.status', $request->status);
    } else {
      $list->where('withdraw_transactions.status', '>', 0);
    }

    return DataTables::of($list)
      ->order(function ($query) {
        $query->orderBy('withdraw_transactions.id', 'desc');
      })
      ->addIndexColumn()
      ->addColumn('full_name', function ($row) {
        return getUserFullName($row->user_id);
      })
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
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
      ->addColumn('wallet', function ($row) {
        return $row->method_name;
      })
      ->addColumn('total_amount_ws', function ($row) {
        return $row->total_amount;
      })
      ->addColumn('account_no', function ($row) {
        $bank = json_decode($row->bank_info, true);
        return $bank['account_no'] ?? '--';
      })
      ->addColumn('bank_username', function ($row) {
        $bank = json_decode($row->bank_info, true);
        return $bank['bank_username'] ?? '--';
      })
      ->addColumn('bank_name', function ($row) {
        $bank = json_decode($row->bank_info, true);
        return $bank['bank_name'] ?? '--';
      })
      ->addColumn('ifsc', function ($row) {
        $bank = json_decode($row->bank_info, true);
        return $bank['ifsc'] ?? '--';
      })
      ->make();
  }



  public function detailWithdraw($id)
  {
    $data['page_title'] = ' Withdraw Request Detail';
    $data['general'] = general();
    $data['trans'] = WithdrawTransaction::findOrFail($id);
    return view('manage.admin.withdraw.withdraw_detail', $data);
  }
  public function repondWithdraw(Request $request, $id)
  {
    $this->validate($request, [
      'message' => 'required',
      't_hash' => 'required'
    ]);
    WithdrawTransaction::whereId($id)
      ->update([
        'status' => $request->status,
        'detail' => $request->message,
        'transaction_response' => $request->t_hash
      ]);
    $general = general();
    if ($request->status == 1) {
      $id = $request->id;
      $withdraw = WithdrawTransaction::find($id);
      $user_id = $withdraw->user_id;
      $user = User::find($user_id);
      $message = $request->message;
      send_email($user['email'], 'Withdraw Request Accepted', $user->first_name, $message);
      $sms = 'Congratulations! Your Withdraw request  accepted.';
      //    send_sms($user['mobile'], $sms);
      $sms = $request->message;
      // send_email($user['email'], 'Withdraw Request Accepted', $user->first_name.' '.$user->last_name , $message);
      // echo json_encode(["status" => true,"message"=>"Withdrawal Accepted Successfully"]);
      // die;
      return redirect('admin/withdraw/requests')->with("msg", "Withdrawal Accepted Successfully");
    } else {
      $withdraw = WithdrawTransaction::find($id);
      $user_id = $withdraw->user_id;
      $user = User::find($user_id);
      $userWallet = UserWallet::where('user_id', $user_id)->first();
      if ($withdraw->withdraw_wallet == 'binary_wallet') {
        $userWallet->binary_wallet = $userWallet->binary_wallet + $withdraw->total_amount;
      } elseif ($withdraw->withdraw_wallet == 'roi_wallet') {
        $userWallet->roi_wallet = $userWallet->roi_wallet + $withdraw->total_amount;
      }
      $userWallet->save();
      $message = $request->message;
      send_email($user['email'], 'Withdraw Request Rejected', $user->first_name, $message);
      $sms = 'Sorry! Withdraw Request Rejected';
      // send_sms($user['mobile'], $sms);
      return redirect('admin/withdraw/requests')->with("msg", "Withdrawal Rejected");
    }
  }
  public function withdraw_history()
  {
    $data['page_title'] = ' Withdraw History';
    $data['general'] = general();
    $data['trans'] = WithdrawTransaction::where(['status' => 1])->orWhere(['status' => 3])->orderBy('updated_at', 'desc')->get();
    return view('manage.admin.withdraw.withdraw_history', $data);
  }
  public function showWithdrawLog(Request $request)
  {
    $data['page_title'] = ' Withdraw Log';
    $data['general'] = general();
    $search = 'all';
    if ($request->search == 'rejected') {
      $search = 3;
    } elseif ($request->search == 'approved') {
      $search = 1;
    }
    $data['wallet_address'] = $request->wallet_address;
    $data['transaction_hash'] = $request->transaction_hash;
    $data['username'] = $request->username;
    $data['search'] = $search;
    $queryUser = WithdrawTransaction::query();
    $queryUser->select('withdraw_transactions.*', 'users.username')->leftjoin('users', 'withdraw_transactions.user_id', '=', 'users.id');
    $queryUser->orderBy('withdraw_transactions.id', 'desc');
    if ($search == 'all') {
      $queryUser->where('withdraw_transactions.status', '!=', 0);
    } else {
      $queryUser->where('withdraw_transactions.status', $search);
    }
    //Add Conditions      
    if (isset($request->transaction_hash)) {
      $keyword = $request->transaction_hash;
      $queryUser->where('withdraw_transactions.transaction_response', 'like', '%' . $keyword . '%');
    }
    if (isset($request->wallet_address)) {
      $keyword = $request->wallet_address;
      $queryUser->where('withdraw_transactions.btc_address', 'like', '%' . $keyword . '%');
    }
    if (isset($request->username)) {
      $keyword = $request->username;
      $queryUser->where('users.username', 'like', '%' . $keyword . '%');
    }
    //$trans = $queryUser->paginate(pageLimit());
    $trans = $queryUser->get();
    $data['trans'] = $trans;


    return view('manage.admin.withdraw.view_log', $data);
  }
  public function depositLog()
  {
    $data['page_title'] = 'Deposit Log';
    return view('manage.admin.deposit.index', $data);
  }
  public function ajaxPendingDeposit(Request $request)
  {
    $list = Deposit::join('users', 'users.id', '=', 'deposits.user_id')
      ->where('deposits.method', '!=', 'byadmin')
      ->select("deposits.*", "users.username");
    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('created_at', function ($row) {
        return new_date($row->created_at);
      })
      ->addColumn('user', function ($row) {
        return getUserFullName($row->user_id) . "[" . getUserName($row->user_id) . "]";
      })
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->make();
  }
  public function exchangeRequest()
  {
    $data['page_title'] = 'Exchange Requests';
    $data['general'] = general();
    $data['trans'] = ExchangeRecord::where('status', 0)->orderBy('id', 'desc')->get();
    return view('manage.admin.exchange.index', $data);
  }
  public function exchangeLog()
  {
    $data['page_title'] = 'Exchange Log';
    $data['general'] = general();
    $data['trans'] = ExchangeRecord::orderBy('id', 'desc')->get();
    return view('manage.admin.exchange.exchange_log', $data);
  }
  public function change_password()
  {
    // echo "arg1";die;       
    $data['page_title'] = 'Change Password';
    $data['general'] = User::first();
    return view('manage.admin.change_password', $data);
  }
  public function updatepassword(Request $request)
  {
    if (!(Hash::check($request->old_password, Auth::user()->password))) {
      return redirect()->back()->with("error", "Your current password does not matches with the password you provided. Please try again.");
    }
    if (strcmp($request->old_password, $request->password) == 0) {
      //Current password and new password are lk
      return redirect()->back()->with("error", "New Password cannot be same as your current password. Please choose a different password.");
    }
    $request->validate([
      'old_password' => 'required',
      'password' => 'required|min:6|confirmed',
    ]);
    $pass = $request->password;
    $user = Auth::user();
    $user->password = Hash::make($pass);
    $user->save();
    if ($user) {
      //   Auth::logout();
      //  $request->session()->invalidate();
      //   $request->session()->regenerateToken();
      return redirect()->back()->with("success", "Password updated successfully");
    } else {
      return redirect()->back()->with("error", "Please try later");
    }
    // return redirect()->back();
  }
  public function delete_record(Request $request)
  {
    $success = false;
    $message = "";
    $url = "";
    $id = $request->id;
    $table = $request->list;
    if (!empty($id) && !empty($table)) {
      $delete = DB::table($table)->where('id', $id)->delete();
      if ($delete) {
        $success = true;
        $message = "Record delete successfully.";
      } else {
        $message = "Server busy please try later";
      }
    }
    echo json_encode(array(
      "valid" => $success,
      "url" => $url,
      "msg" => $message
    ));
  }
  public function update_user_status(Request $request)
  {
    //dd($request->all());
    $success = false;
    $message = "";
    $url = "";
    $id = $request->id;
    if (!empty($id)) {
      $user = UserPersonalDetail::where('user_id', $id)->first();
      if ($request->type == 'pan') {
        $user->pan_status = $request->status;
      } elseif ($request->type == 'bank') {
        $user->bank_status = $request->status;
      }
      $type = strtoupper($request->type);
      if ($user->save()) {
        $success = true;
        if ($request->status == 'verified') {
          $message = "$type marked as verified successfully";
        } elseif ($request->status == 'rejected') {
          $message = "$type marked as rejected successfully";
        }
      } else {
        $message = "Server busy please try later";
      }
    }
    echo json_encode(array(
      "valid" => $success,
      "url" => $url,
      "msg" => $message
    ));
  }
  public function update_user_ublockstatus(Request $request)
  {

    // dd($request->id);
    $success = false;
    $message = "";
    $url = "";
    $id = $request->id;
    if (!empty($id)) {
      $user = User::where('id', $id)->first();
      if ($request->status == 1) {
        $message = "User marked as active successfully";
        $user->status = $request->status;
      } elseif ($request->status == 2) {
        $message = "User unblock successfully";
        $user->is_block = 'no';
      } elseif ($request->status == 3) {
        $message = "User unsuspended successfully";
        $user->is_suspend = 'no';
      } elseif ($request->status == 4) {
        $message = "User blocked successfully";
        $user->is_block = 'yes';
      }
      if ($user->save()) {
        $success = true;
      } else {
        $message = "Server busy please try later";
      }
    }
    echo json_encode(array(
      "valid" => $success,
      "url" => $url,
      "msg" => $message
    ));
  }
  public function resend_veremail(Request $request)
  {
    $success = false;
    $message = "";
    $url = "";
    $id = $request->uid;
    if (!empty($id)) {
      $user = User::where('id', $id)->first();
      $user->email_verification_token = Str::random(32);
      $user->save();
      send_account_verify_email($user['email'], 'Account Verification Required', $user['first_name'], $user);
      $send = 1;
      if ($send) {
        $success = true;
        $message = "Verification email send successfully";
      } else {
        $message = "Server busy please try later";
      }
    } else {
      $message = "Invalid Request";
    }
    echo json_encode(array(
      "valid" => $success,
      "url" => $url,
      "msg" => $message
    ));
  }
  public function run_jobs(Request $request)
  {
    $success = false;
    $message = "";
    $url = "";
    if ($request->type == 'rank') {
      $update = CronJob::update_user_global_ranks();
    } elseif ($request->type == 'roi') {

      $update = CronJob::RoiJobs();
    } elseif ($request->type == 'award') {

      $update = CronJob::RewardJobs();
    } elseif ($request->type == 'leadership_reward') {
      $update = CronJob::leadership_bonus_jobs();
    } elseif ($request->type == 'binary') {
      $update = generateBinaryPayout();
    } elseif ($request->type == 'referal_level') {

      $update = CronJob::distribute_referal_and_level();
    } elseif ($request->type == 'matching') {

      $update = CronJob::generate_matching_bonus();
    } elseif ($request->type == 'milestone') {
      $update = CronJob::generate_milestone_bonus();
    } elseif ($request->type == 'passive') {
      $update = CronJob::generate_passive_bonus();
    }
    $update = '1';
    if ($update) {
      $success = true;
      $message = "Job executed successfully";
    } else {
      $message = "Server busy please try later";
    }
    echo json_encode(array(
      "valid" => $success,
      "url" => $url,
      "msg" => $message
    ));
  }
  public function TopLeadersExportExcel()
  {
    return Excel::download(new TopLeadersExport, 'top_leaders_' . time() . '.xlsx');
  }
  public function TopLeadersExportCSV()
  {
    return Excel::download(new TopLeadersExport, 'top_leaders_' . time() . '.csv');
  }
  public function income_testing(Request $request)
  {
    $data['page_title'] = 'Income Testing';
    $data['user'] = '';
    $data['username'] = $request->username;
    if (!empty($request->username)) {
      $username = $request->username;
      $user = User::where('username', $username)->first();
      if (!empty($user)) {
        $data['user'] = $user;
        $data['signupb'] = Income::where(['type' => 'Signup'])->where('user_id', $user->id)->sum('amount');
        $data['signups'] = Income::where(['type' => 'Signup'])->where('user_id', $user->id)->orderBy('updated_at', 'desc')->get();
        $data['levelb'] = Income::where(['type' => 'level'])->where('user_id', $user->id)->sum('amount');
        $data['levels'] = Income::where(['type' => 'level'])->where('user_id', $user->id)->orderBy('updated_at', 'desc')->get();
        $data['roib'] = LendingLog::where('user_id', $user->id)->sum('received_amount');
        $data['monthly_coin'] = LendingLog::where('user_id', $user->id)->where('coin_status', 2)->sum('send_coin');
        $data['self_purchase'] = LendingLog::where('user_id', $user->id)->get();
        $data['directs'] = User::where('referral_id', $user->id)->where('self_business', '>', 0)->get();
        $data['withdrawb'] = WithdrawTransaction::whereIn('status', [0, 1])->where('user_id', $user->id)->sum('total_amount');
      }
    }
    return view('manage.admin.income_testing', $data);
  }
  public function reward_report()
  {

    $data['page_title'] = 'Reward  Report';
    $data['incomes'] = Income::select('incomes.*', 'users.username')->leftjoin('users', 'incomes.user_id', '=', 'users.id')
      ->where('incomes.type', 'rank')
      ->get();
    return view('manage.admin.report.reward_report', $data)->with('no', 1);
  }
  public function ajax_reward_report()
  {
    $list = Income::select('incomes.*', 'users.username')->leftjoin('users', 'incomes.user_id', '=', 'users.id')
      ->where('incomes.type', 'rank');

    dd($list->get());
    return DataTables::of($list)
      ->order(function ($query) {
        $query->orderBy('incomes.created_at', 'desc');
      })
      ->addIndexColumn()
      ->addColumn('fullname', function ($row) {
        return getUserFullName($row->user_id) . ' [' . getUserName($row->user_id) . ']';;
      })
      ->addColumn('from_name', function ($row) {
        return getUserFullName($row->from_id) . ' [' . getUserName($row->from_id) . ']';;
      })
      ->addColumn('created_at', function ($row) {
        return dateFormat($row->created_at);
      })
      ->make();
  }
  public function pan_update_user_status(Request $request)
  {
    $success = false;
    $message = "";
    $url = "";
    $id = $request->id;
    if (!empty($id)) {
      $user = UserPersonalDetail::where('user_id', $id)->first();
      if ($request->type == 'pan') {
        $user->pan_status = $request->status;
      } elseif ($request->type == 'bank') {
        $user->bank_status = $request->status;
      }
      $type = strtoupper($request->type);
      if ($user->save()) {
        $success = true;
        if ($request->status == 'verified') {
          $message = "$type marked as verified successfully";
        } elseif ($request->status == 'rejected') {
          $message = "$type marked as rejected successfully";
        }
      } else {
        $message = "Server busy please try later";
      }
    }
    echo json_encode(array(
      "valid" => $success,
      "url" => $url,
      "msg" => $message
    ));
  }
  public function enquiryList()
  {
    $data['page_title'] = 'Enquiry List';
    return view('manage.admin.enquiry.index', $data);
  }
  public function getEnquiryList()
  {
    $list = ContactUs::select('contact_us.*');
    return DataTables::of($list)
      ->order(function ($query) {
        $query->orderBy('id', 'desc');
      })
      ->addIndexColumn()
      ->addColumn('created_at', function ($row) {
        return dateFormat($row->created_at);
      })
      ->make();
  }
  public function viewMessage($mid)
  {
    $data['page_title'] = 'Enquiry Detail';
    $data['info'] = ContactUs::find($mid);
    if ($data['info']->status == 0) {
      ContactUs::where('id', $mid)->update(['status' => 1]);
    }
    return view('manage.admin.enquiry.view', $data);
  }
  public function add_remove_fund()
  {
    $data['page_title'] = 'Add/Remove Fund';
    return view('manage.admin.deposit.add_remove_fund', $data);
  }
  public function add_remove_fund_history()
  {
    $data['page_title'] = 'Add/Remove Fund History';
    return view('manage.admin.deposit.add_remove_fund_history', $data);
  }
  public function getUserInfo(Request $request)
  {
    $user = User::where('username', $request->username)->where('id', '!=', Auth::user()->id)->where('id', '!=', 1)->first();
    if (!empty($user)) {
      echo "<span style='color:green;'>" . $user->first_name . ' ' . $user->last_name . "</span>";
    } else {
      echo "<span style='color:red;'>UserId does not found.</span>";
    }
  }
  public function fundtranfer(Request $request)
  {
    $url = "";
    $msg = "";
    $valid = "";
    $user = User::where('username', $request->userid)->first();
    if (empty($user)) {
      $msg = "Invalid UserId";
    } elseif ($user->id == Auth::user()->id) {
      $msg = "You can not tranfer to self";
    } elseif ($request->amount <= 0) {
      $msg = " Fund amount should be greater than 0";
    } else {
      $action = $request->action;
      $wallet = $request->wallet;
      $wallet = $request->wallet;
      $amount = $request->amount;
      $userWallet = UserWallet::where('user_id', $user->id)->first();
      if ($action == 'added') {
        if ($wallet == 'referral_wallet') {
          $bal = $userWallet->referral_wallet = $userWallet->referral_wallet + $amount;
        } elseif ($wallet == 'binary_wallet') {
          $bal = $userWallet->binary_wallet = $userWallet->binary_wallet + $amount;
        } elseif ($wallet == 'roi_wallet') {
          $bal = $userWallet->roi_wallet = $userWallet->roi_wallet + $amount;
        }
        $in = ' in ';
      } else {
        $in = ' from ';
        if ($wallet == 'referral_wallet') {
          $bal = $userWallet->referral_wallet = $userWallet->referral_wallet - $amount;
        } elseif ($wallet == 'binary_wallet') {
          $bal = $userWallet->binary_wallet = $userWallet->binary_wallet - $amount;
        } elseif ($wallet == 'roi_wallet') {
          $bal = $userWallet->roi_wallet = $userWallet->roi_wallet - $amount;
        }
      }
      $save = $userWallet->save();
      if ($save) {
        $rnd = "DP" . rand(10000, 99999);
        $deposit = new Deposit();
        $deposit->user_id = $user->id;
        $deposit->transaction_hash = $rnd;
        $deposit->amount = $amount;
        $deposit->action = $action;
        $deposit->wallet = $wallet;
        $deposit->currency = 'usd';
        $deposit->method = 'byadmin';
        $deposit->status = 'approved';
        $deposit->save();
        $wallets = str_replace('_', ' ', $wallet);
        $trans = new Transaction();
        $trans->user_id = $user->id;
        $trans->from_id = Auth::user()->id;
        $trans->trans_id = $rnd;
        $trans->amount = $amount;
        $trans->wallet = $wallet;
        $trans->description = $amount . general()->symbol . " fund $action $in $wallets by " . Auth::user()->username;
        $trans->new_balance = $bal;
        $trans->type = "byadmin";
        $trans->save();
        $valid = true;
        $msg = "Fund $action successfully";
      } else {
        $msg = "Server busy, please try later";
      }
    }
    $data = [
      "url" => $url,
      "msg" => $msg,
      "valid" => $valid,
    ];
    echo json_encode($data);
  }
  public function ajax_admin_deposits(Request $request)
  {
    $list = Deposit::join('users', 'users.id', '=', 'deposits.user_id')
      ->where('deposits.method', 'byadmin')
      ->select("deposits.*", "users.username");
    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('created_at', function ($row) {
        return new_date($row->created_at);
      })
      ->addColumn('user', function ($row) {
        return getUserFullName($row->user_id) . "[" . getUserName($row->user_id) . "]";
      })
      ->addColumn('wallet', function ($row) {
        return str_replace('_', ' ', $row->wallet);
      })
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })
      ->make();
  }
  public function kyc_request(Request $request)
  {
    $data['page_title'] = "KYC Requests";
    $query = KycRequest::query();
    //Add sorting
    //Add Conditions      
    if (isset($request->uname)) {
      $keyword = $request->uname;
      $query->where('users.username', $keyword)->orWhere('users.email', $keyword)->orWhere('users.phone_no', $keyword);
    }
    if (isset($request->status)) {
      $status = $request->status;
      $query->where('kyc_request.status', $status);
    }
    $query->join('users', 'users.id', '=', 'kyc_request.user_id')
      ->select('kyc_request.*', 'users.username', 'users.first_name', 'users.last_name', 'users.image as pro_image', 'users.email', 'users.phone_no', 'users.country')
      ->where('kyc_request.status', 'pending');
    $query->orderBy('kyc_request.id', 'desc');
    $data['users'] = $query->get();
    return view('manage.admin.kyc.request', $data);
  }
  public function kyc_request_accept(Request $request)
  {
    $request->validate([
      'description' => 'required',
    ]);
    $id = $request->id;
    $description = $request->description;
    $status = "approve";
    $kyc = KycRequest::where('id', $id)->first();
    if (empty($kyc)) {
      $type = "delmsg";
      $msg = "Something went wrong.";
    } else {
      $kyc->description = $request->description;
      $kyc->status = $status;
      $kyc->save();
      if ($kyc) {
        $user = User::where('id', $kyc->user_id)->first();
        $user->is_kyc = 'yes';
        $user->status = 1;
        $user->save();
        $type = "msg";


        // Send email start
        $message = '<p style="font-family: sans-serif; font-size: 14px; margin: 0; margin-bottom: 15px;">
 Your KYC documents have been reviewed and approved.
</p>';

        $message .= '<p style="font-family: sans-serif; font-size: 14px; margin: 0; margin-bottom: 15px;">
   You can now enjoy full platform functionality, including withdrawals.
</p>';

        // send email
        send_email($user->email, 'KYC Verified – You were Good to Go', $user->first_name, $message);


        $msg = "Request approved successfully.";
      } else {
        $type = "delmsg";
        $msg = "Server is busy.";
      }
    }
    // return redirect()->back()->with($type, $msg);
    return redirect('/admin/kyc/requests/log')->with($type, $msg);
  }
  public function kyc_request_reject(Request $request)
  {
    $request->validate([
      'description' => 'required',
    ]);
    $id = $request->id;
    $description = $request->description;
    $status = 'reject';
    $kyc = KycRequest::where('id', $id)->first();
    if (empty($kyc)) {
      $type = "delmsg";
      $msg = "Something went wrong.";
    } else {
      $kyc->description = $request->description;
      $kyc->status = $status;
      $kyc->save();
      if ($kyc) {
        $type = "msg";
        $msg = "Request rejected successfully.";
      } else {
        $type = "delmsg";
        $msg = "Server is busy.";
      }
    }
    return redirect()->back()->with($type, $msg);
  }
  public function kyc_request_log()
  {
    $data['page_title'] = "KYC Request Log";
    $data['users'] = KycRequest::join('users', 'users.id', '=', 'kyc_request.user_id')
      ->select('kyc_request.*', 'users.username', 'users.first_name', 'users.last_name', 'users.image as pro_image', 'users.email', 'users.phone_no', 'users.referral_id')
      ->orderBy('kyc_request.id', 'desc')
      ->get();
    return view('manage.admin.kyc.log', $data);
  }
  // advertisement

  public function categories()
  {
    $data['category'] = Category::get();
    return view('manage.admin.store.index', $data);
  }
  public function add_category($id = "")
  {
    $data['category'] = "";
    if (!empty($id)) {
      $data['category'] = Category::where('id', $id)->first();
    }
    return view('manage.admin.store.categories', $data);
  }

  public function save_category(Request $request)
  {
    $success = false;
    $url = '';
    $msg = '';


    $slug1 = Str::slug($request->name);
    $count = Category::whereRaw("slug RLIKE '^{$slug1}(-[0-9]+)?$'")->count();
    $slug = $count && $count > 1 ? "{$slug1}-{$count}" : $slug1;


    if (!empty($request->id)) {
      $category = Category::where('id', $request->id)->first();
      $category->name = $request->name;
      $category->slug = $slug;
      $category->meta_description = $request->meta_description;
      if ($request->file('image')) {
        $path = public_path('uploads/store/');
        $link = $path . $category->image;
        if (file_exists($link)) {
          @unlink($link);
        }
        $image = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/store'), $image);
        $category->image = $image;
      }

      $save = $category->save();
      $msg = "Category updated successfully.";
    } else {

      $category = new Category();
      $category->name = $request->name;
      $category->slug = $slug;
      $category->meta_description = $request->meta_description;
      if ($request->file('image')) {
        $image = time() . '.' . $request->image->extension();

        $request->image->move(public_path('uploads/store'), $image);
        $category->image = $image;
      }
      $save = $category->save();
      $msg = "Category added successfully.";
    }

    if ($save) {

      if ($request->file('fileuploads')) {
        $files = $request->file('fileuploads');

        foreach ($files as $file) {
          $fileName  = time() . '.' . $file->getClientOriginalName();
          $file->move(public_path('uploads/store'), $fileName);
        }
      }
      $success = true;
      $url = url("admin/categories");
    } else {
      $msg = "Server busy please try later";
    }

    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }



  public function product()
  {
    $data['product'] = Product::join('categories', 'categories.id', '=', 'products.category_id')
      ->select('products.*', 'categories.name as cat_name')
      ->get();
    $data['category'] = Category::first();
    return view('manage.admin.store.product', $data);
  }



  public function add_product($id = "")
  {
    $data['category'] = Category::get();
    $data['product'] = "";
    if (!empty($id)) {
      $data['product'] = Product::where('id', $id)->first();
    }

    return view('manage.admin.store.addproduct', $data);
  }

  public function save_product(Request $request)
  {

    $success = false;
    $url = '';
    $msg = '';

    $slug1 = Str::slug($request->name);
    $count = Product::whereRaw("slug RLIKE '^{$slug1}(-[0-9]+)?$'")->count();
    $slug = $count && $count > 1 ? "{$slug1}-{$count}" : $slug1;

    if (!empty($request->id)) {
      $product = Product::where('id', $request->id)->first();
      $product->name = $request->name;
      $product->slug = $slug;
      $product->sku = $request->sku;
      $product->category_id = $request->category_id;
      $product->meta_description = $request->meta_description;
      $product->description = $request->meta_description;
      $product->base_price = $request->base_price;
      $product->mrp = $request->mrp;
      $product->pv = $request->mrp;
      //$product->dp = $request->dp;
      //print_r($request->dp);die;
      // $product->bv = $request->bv;
      // $product->product_code = $request->product_code;
      $product->status = $request->status;

      if ($files = $request->file('gallary')) {
        $gallary = array();
        $gall = json_decode($product->gallary);
        if (!empty($gall)) {
          foreach ($gall as $img) {
            $gallary[] = $img;
          }
          foreach ($files as $file) {
            $name = rand(100000, 999999) . '.' . $file->extension();
            $file->move(public_path('uploads/store'), $name);
            array_push($gallary, $name);
          }
        } else {

          foreach ($files as $file) {
            $name = rand(100000, 999999) . '.' . $file->extension();
            $file->move(public_path('uploads/store'), $name);
            $gallary[] = $name;
          }
        }

        $product->gallary = json_encode($gallary);
      }



      if ($request->file('main_image')) {
        $path = public_path('uploads/store');
        $link = $path . $product->main_image;
        if (file_exists($link)) {
          @unlink($link);
        }
        $image = time() . '.' . $request->main_image->extension();
        $request->main_image->move(public_path('uploads/store'), $image);
        $product->main_image = $image;
      }

      $save = $product->save();

      // Save product ID and category ID manually in the pivot table
      $product->categories()->sync([$request->category_id]);

      $msg = "Product updated successfully.";
    } else {
      $product = new Product();
      $product->name = $request->name;
      $product->slug = $slug;
      $product->sku = $request->sku;
      $product->category_id = $request->category_id;
      $product->meta_description = $request->meta_description;
      $product->description = $request->meta_description;
      $product->base_price = $request->base_price;
      $product->mrp = $request->mrp;
      $product->pv = $request->pv;

      //$product->bv = $request->bv;
      // $product->dp = $request->dp;
      //  $product->product_code = $request->product_code;

      if ($files = $request->file('gallary')) {
        $gallary = array();
        foreach ($files as $file) {
          //$name=$file->getClientOriginalName();
          $name = rand(100000, 999999) . '.' . $file->extension();
          $file->move(public_path('uploads/store'), $name);
          $gallary[] = $name;
        }
        $product->gallary = json_encode($gallary);
      }
      $product->status = $request->status;
      if ($request->file('main_image')) {
        $image = time() . '.' . $request->main_image->extension();
        $request->main_image->move(public_path('uploads/store'), $image);
        $product->main_image = $image;
      }

      $save = $product->save();
      // Save product ID and category ID manually in the pivot table
      $product->categories()->sync([$request->category_id]);

      $msg = "Product added successfully.";
    }

    if ($save) {
      $success = true;
      $url = url("admin/products");
    } else {
      $msg = "Server busy, please try later";
    }

    echo json_encode(
      array(
        'valid' => $success,
        'msg' => $msg,
        'url' => $url,
      )
    );
  }



  public function del_gallary(Request $request)
  {

    $success = false;
    $url = '';
    $msg = '';
    if (!empty($request->pid)) {
      $index = $request->index;
      $package = Product::where('id', $request->pid)->first();

      $gallary = json_decode($package->gallary);
      //print_r($gallary);die();
      unset($gallary[$index]);
      $package->gallary = json_encode($gallary);
      $package->save();
      $success = true;
    }
    echo json_encode(array(
      'valid' => $success,
      'msg' => $msg,
      'url' => $url,
    ));
  }



  public function productDelete(Request $request)
  {
    $success = false;
    $message = "";
    $url = "";
    if (!empty($request->id)) {
      $product = Product::where('id', $request->id)->delete();
      if ($product) {
        $success = true;
        $url = url('admin/products');
        $message = "Request Deleted Successfully";
      } else {
        $message = "Some Problem Occur, While Deleting.";
      }
    }
    echo json_encode(array(
      "success" => $success,
      "url" => $url,
      "message" => $message
    ));
  }


  public function stockCreate($product_id)
  {
    $product  = Product::find($product_id);
    if ($product->track_inventory == 0) {
      $notify[] = ['error', 'Inventory tracking is disabled for this product'];
      return redirect()->back()->withNotify($notify);
    }
    $page_title             = 'Manage Inventory';

    $assigned_attributes    = AssignProductAttribute::where('product_id', $product_id)->with(['productAttribute'])->get()->groupBy('product_attribute_id');

    foreach ($assigned_attributes as $attributes) {
      foreach ($attributes as $attribute) {
        $attr_array[] =  $attribute->id . '-' . $attribute->productAttribute->name_for_user . '-' . $attribute->name;
      }
      $attr_data[] = $attr_array;
      unset($attr_array);
    }
    if (isset($attr_data)) {
      $combinations =  combinations($attr_data);
    } else {
      $combinations = [];
    }

    $data = [];

    foreach ($combinations as $key => $combination) {
      unset($attr_id);
      $result = '';
      $temp_result = [];
      foreach ($combination as $attribute) {
        $temp       = [];
        $exp        = explode('-', $attribute);
        $result    .= $exp[1] . ' : ' . $exp[2];
        $attr_id[]  = $exp[0];

        if (end($combination) != $attribute) {
          $result .= ' - ';
        }

        $attr_val = json_encode($attr_id);
      }

      $stock = getStockData($product->id, $attr_val);
      $data[$key]['combination']  = $result;
      $data[$key]['attributes']   = $attr_val;
      $data[$key]['sku']          = $stock['sku'] ?? null;
      $data[$key]['quantity']     = $stock['quantity'] ?? 0;
      $data[$key]['stock_id']     = $stock['id'] ?? 0;
    }

    return view('manage.admin.store.stock.create', compact('page_title', 'data', 'product'));
  }

  public function stockLog($id)
  {

    $empty_message  = 'Stock log is empty';
    $product_stock  = ProductStock::find($id);
    $page_title     = "Stock Logs For SKU:" . @$product_stock->sku;

    if ($product_stock) {
      $stock_logs     = $product_stock->stockLogs()->paginate(getPaginate());
    } else {
      $notify[] = ['error', 'No inventory created yet'];
      return redirect()->back()->withNotify($notify);
    }
    return view('manage.admin.store.stock.log', compact('page_title', 'empty_message', 'product_stock', 'stock_logs'));
  }

  public function stockAdd(Request $request, $id)
  {
    //print_r($request->all());die;
    $request->validate([
      // 'attr'      => 'sometimes|required|string',
      'quantity'  => 'required|numeric|min:0',
      // 'sku'       => 'sometimes|required|string|max:100',
      // 'type'      => 'required|numeric|between:1,2',
    ]);


    $attributes = $request->attr == 'null' ? null : $request->attr;

    if ($attributes) {
      $attributes = json_decode($attributes);
      sort($attributes);
      $attributes = json_encode($attributes);
    }

    if ($request->type == 1) {
      $qty = $request->quantity;
    } else {
      $qty = -$request->quantity;
    }


    $stock = ProductStock::where('product_id', $id)->where('attributes', $attributes)->first();

    if ($stock) {
      // Check SKU in the product table
      $check_sku = Product::where('sku', $request->sku)->where('id', '!=', $id)->first();

      if ($check_sku) {
        $notify[] = ['error', 'This SKU has already been taken'];
        return back()->withNotify($notify);
      } else {
        $check_sku = ProductStock::where('product_id', '!=', $id)
          ->where('attributes', '!=', $attributes)
          ->where('sku', $request->sku)
          ->first();

        if ($check_sku) {
          $notify[] = ['error', 'This SKU has already been taken'];
          return back()->withNotify($notify);
        } else {
          $stock->product_id = $id;
          $stock->attributes = $attributes;
          $stock->sku        = $request->sku;
          $stock->quantity   += $qty;
          $stock->save();
        }
      }
    } else {
      // Check SKU
      $check_sku = Product::where('sku', $request->sku)
        ->where('id', '!=', $id)
        ->with('stocks')
        ->orWhereHas('stocks', function ($q) use ($request) {
          $q->where('sku', $request->sku);
        })
        ->first();

      if ($check_sku) {
        $notify[] = ['error', 'This SKU has already been taken'];
        return redirect()->back()->withNotify($notify);
      }



      $stock = new ProductStock();
      $stock->product_id = $id;
      $stock->attributes = $attributes;
      $stock->sku        = $request->sku;
      $stock->quantity   = $request->quantity;
      $stock->save();
    }

    if ($qty > 0) {
      $log = new StockLog;
      $log->stock_id  = $stock->id;
      $log->quantity  = $qty;
      $log->type      = 1;
      $log->save();
    }

    $notify[] = ['success', 'Product Stock Updated Successfully'];
    return redirect()->back()->withNotify($notify);
  }

  public function maintenance_orders()
  {
    $empty_message  = 'No Data Found';
    $page_title     = "Maintenance Orders";
    $query = Order::when(request()->search, function ($query) {
      $query->where('order_number', request()->search);
    });
    $query->where('type', 'product');
    $orders = $query->with(['user'])->orderBy('id', 'DESC')->get();

    return view('manage.admin.orders.index', compact('page_title', 'orders', 'empty_message'));
  }
  public function rec_orders()
  {
    $empty_message  = 'No Data Found';
    $page_title     = "Recruitment Orders";
    $query = Order::when(request()->search, function ($query) {
      $query->where('order_number', request()->search);
    });
    $query->where('type', 'package');
    $orders = $query->with(['user'])->orderBy('id', 'DESC')->get();

    return view('manage.admin.orders.rec_orders', compact('page_title', 'orders', 'empty_message'));
  }

  public function changeStatus(Request $request)
  {
    $order = Order::find($request->id);
    if ($order->status == 3) {
      $notify[] = ['error', 'This order has already been delivered'];
      return back()->withNotify($notify);
    }


    $order->status = $request->action;

    if ($request->action == 1) {
      $action = 'Processing';
      $bv = 0;
      $order_details = DB::table('order_details')->where('order_id', $order->id)->get();
      /*foreach($order_details as $order_detail){
            $bv += Product::where('id',$order_detail->product_id)->first()->bv * $order_detail->quantity;
          }
          if($bv>0){
            $user = User::find($order->user_id);
            $user_id = $user->id;
            $referral_id = $user->referral_id;
            distribute_user_level_income($referral_id,$user_id,$bv,0,0);
          }
          */
    } elseif ($request->action == 2) {
      $action = 'Dispatched';
    } elseif ($request->action == 3) {
      $action = 'Deliverd';
    } elseif ($request->action == 4) {
      $action = 'Canceled';
    } elseif ($request->action == 0) {
      $action = 'Pending';
    }

    $notify[] = ['success', 'Order Status Changed to ' . $action];
    $order->save();
    $general = General::first('web_title', 'currency');

    $short_code = [
      'web_title' => $general->web_title,
      'order_id'  => $order->order_number
    ];

    if ($request->action == 1) {
      $act = 'ORDER_ON_PROCESSING_CONFIRMATION';
    } elseif ($request->action == 2) {
      $act = 'ORDER_DISPATCHED_CONFIRMATION';
    } elseif ($request->action == 3) {
      $act = 'ORDER_DELIVERY_CONFIRMATION';
    } elseif ($request->action == 4) {
      $act = 'ORDER_CANCELLATION_CONFIRMATION';
    } elseif ($request->action == 0) {
      $act = 'ORDER_RETAKE_CONFIRMATION';
    }
    // notify($order->user, $act, $short_code);
    return back()->withNotify($notify);
  }
  //guest orders
  public function orderGuestDetails($id)
  {
    $data['page_title'] = 'Order guest Details';
    $data['order'] = Order::where('id', $id)->with('user', 'orderDetail')->first();
    return view('manage.admin.orders.order_guest_details', $data);
  }
  //

  public function orderDetails($id)
  {
    $data['page_title'] = 'Order Details';
    $data['order'] = Order::where('id', $id)->with('user', 'orderDetail')->first();
    return view('manage.admin.orders.order_details', $data);
  }

  public function orderInfo($id)
  {
    $data['page_title'] = 'Order Details';
    $data['order'] = Order::where('id', $id)->with('user', 'orderDetail')->first();
    return view('manage.admin.orders.order_info', $data);
  }

  public function detail($id)
  {
    $page_title         = 'Customer Detail';
    $user               = User::Find($id);
    $totalOrders        = Order::where('user_id', $user->id)->where('payment_status', '!=', 0)->count();
    return view('manage.admin.users.profile', compact('page_title', 'user'));
  }

  public function company_turnover()
  {


    $total_turn = CompanyTurnover::where('id', 1)->first();
    $total_user = User::where('status', 1)->count();
    $distribute_peruser = $total_turn->amount / $total_user;
    $users = User::where('status', 1)->get();
    foreach ($users as $usr) {
      $wallet = UserWallet::where('user_id', $usr->id)->first();
      $newbal = $wallet->balance = $wallet->balance + $distribute_peruser;
      $wallet->turnover_wallet = $wallet->turnover_wallet + $distribute_peruser;
      $wallet->save();

      $trans_id = 'CT' . rand();

      Transaction::create([
        'user_id' => $usr->id,
        'trans_id' => $trans_id,
        'description' => 'Company Turnover Bonus Of ' . $distribute_peruser,
        'amount' => $distribute_peruser,
        'new_balance' => $newbal,
        'type' => 'company_turnover'
      ]);
      if ($wallet) {
        $msg = "Company profit generated successfully.";
      } else {
        $msg = "Server busy please try later";
      }
    }

    CompanyTurnover::where('id', 1)->update(['amount' => 0]);
    return redirect()->back()->with("msg", $msg);
  }

  public function company_turnover_report()
  {
    $page_title         = 'Company Turnover';
    $com_turns = Transaction::where('type', 'company_turnover')->get();

    return view('manage.admin.report.company_turnover', compact('page_title', 'com_turns'));
  }

  public function gap_income_report()
  {
    $page_title         = 'Gap Commission';
    $gap_comm = Transaction::where('type', 'gab_comm')->get();

    return view('manage.admin.report.gapincome_report', compact('page_title', 'gap_comm'));
  }

  public function admin_pairing_bonus_report(Request $request)
  {
    $data['page_title'] = 'Pairing Bonus';
    $data['lists'] = Transaction::where('type', 'pairing_bonus')->orderBy('created_at', 'desc')->get();
    return view('manage.admin.report.pairing_bonus', $data);
  }

  public function ajax_admin_pairing_bonus_report(Request $request)
  {
    $list = Transaction::select('transactions.*', 'users.username', 'users.email', 'users.phone_no', 'users.country')->leftjoin('users', 'transactions.user_id', '=', 'users.id')
      ->where('transactions.type', 'pairing_bonus');
    if (!empty($request->uname)) {
      //$list->where('id',$request->user_id);
      $keyword = $request->uname;
      $list->where('users.username', $keyword)->orWhere('users.email', $keyword)->orWhere('users.phone_no', $keyword);
    }
    if (!empty($request->country)) {
      $list->where('users.country', $request->country);
    }
    return DataTables::of($list)
      ->order(function ($query) {
        $query->orderBy('transactions.id', 'desc');
      })
      ->addIndexColumn()
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })

      ->addColumn('full_name', function ($row) {
        return getUserFullName($row->user_id) . ' [' . getUserName($row->user_id) . ']';
      })
      ->addColumn('created_at', function ($row) {
        return dateFormat($row->created_at);
      })
      ->make();
  }




  public function admin_mastership_bonus_report(Request $request)
  {
    $data['page_title'] = 'Leadership Bonus';

    return view('manage.admin.report.mastership_bonus', $data);
  }



  public function ajax_admin_mastership_bonus_report()
  {    //  echo Auth::user()->id;die;  
    $list = LeadershipReward::select('leadership_rewards.*', 'users.username', 'users.email', 'users.phone_no', 'users.country', 'transactions.trans_id')
      ->leftjoin('users', 'users.id', '=', 'leadership_rewards.user_id')
      ->leftjoin('transactions', 'transactions.income_id', '=', 'leadership_rewards.id')
      ->where('transactions.type', 'LeadershipBonus')
      //->where('leadership_rewards.user_id',Auth::user()->id)
    ;
    return DataTables::of($list)->order(function ($query) {
      $query->orderBy('leadership_rewards.id', 'desc');
    })
      ->addIndexColumn()
      ->addColumn('date', function ($row) {
        return dateFormat($row->created_at);
      })

      ->addColumn('cash_incentive', function ($row) {
        if ($row->cash_incentive > 0) {
          return priceFormat($row->cash_incentive);
        } else {
          return '-';
        }
      })
      ->addColumn('full_name', function ($row) {
        return getUserFullName($row->user_id) . ' [' . getUserName($row->user_id) . ']';
      })
      ->addColumn('created_at', function ($row) {
        return dateFormat($row->created_at);
      })
      ->make();
  }

  public function admin_mataching_bonus_report(Request $request)
  {
    $data['page_title'] = 'Matching Bonus';
    $data['lists'] = Transaction::where('type', 'mataching_bonus')->orderBy('created_at', 'desc')->get();
    return view('manage.admin.report.mataching_bonus', $data);
  }

  public function ajax_admin_mataching_bonus_report(Request $request)
  {
    $list = Transaction::select('transactions.*', 'users.username', 'users.email', 'users.phone_no', 'users.country')->leftjoin('users', 'transactions.user_id', '=', 'users.id')
      ->where('transactions.type', 'mataching_bonus');
    if (!empty($request->uname)) {
      //$list->where('id',$request->user_id);
      $keyword = $request->uname;
      $list->where('users.username', $keyword)->orWhere('users.email', $keyword)->orWhere('users.phone_no', $keyword);
    }
    if (!empty($request->country)) {
      $list->where('users.country', $request->country);
    }
    return DataTables::of($list)
      ->order(function ($query) {
        $query->orderBy('transactions.id', 'desc');
      })
      ->addIndexColumn()
      ->addColumn('amount', function ($row) {
        return priceFormat($row->amount);
      })

      ->addColumn('full_name', function ($row) {
        return getUserFullName($row->user_id) . ' [' . getUserName($row->user_id) . ']';
      })
      ->addColumn('created_at', function ($row) {
        return dateFormat($row->created_at);
      })
      ->make();
  }



  public function upgrade_user_package()
  {

    $data['page_title'] = 'Upgrade User Package';


    $data['profile'] = UserPersonalDetail::where('user_id', Auth::user()->id)->first();
    $data['user'] = User::where('type', 'user')->get();
    $data['package'] = Package::all();

    return view('manage.admin.package.upgrade_user_package', $data);
  }



  public function get_user_for_upgrade_package(Request $request)
  {
    $status = 201;
    $userid = $request->userid;
    $user = User::where('username', $userid)->first();
    if (!$user) {

      return response(array('html' => '', 'user' => '', 'status' => $status));
    }

    $max_package_id = 1;
    if ($max_package = LendingLog::where('user_id', $user->id)->orderBy('package_id', 'desc')->first()) {
      $max_package_id = $max_package->package_id;
    }
    $packages = Package::where('status', 1)->where('id', '>=', $max_package_id)->get();

    $packages_html = '';
    foreach ($packages as $p) {
      $packages_html .= '<option value="' . $p->id . '"  > ' . $p->title . '</option>';
    }
    $status = 200;
    return response(array('html' => $packages_html, 'user' => $user, 'status' => $status));


    //     $countries = '';
    //     $state = '';
    //     foreach (getCountry() as $country) {

    //       if ($profile->country == $country->id) {
    //         $countries .= '<option value="' . $country->id . '" selected> ' . $country->name . '</option>';
    //       } else {
    //         $countries .= '<option value="' . $country->id . '"  > ' . $country->name . '</option>';
    //       }
    //     }

    //     if (!empty($profile->state)) {

    //       $state = '<option value="' . $profile->state . '"> ' . getS($profile->state)->name . '</option>';
    //     }

    //     $html = '<div class="row">
    // <div class="col-sm-6 ">
    //   <div class="form-group">
    //     <label for="billing_first_name" class="billing-label">' . __("First Name") . '</label>
    //     <input class="form-control custom--style" type="text" name="billing_first_name" value="' . $user->first_name . '" placeholder="First Name">
    //   </div>
    // </div>
    // <div class="col-sm-6 ">
    //   <div class="form-group">
    //     <label for="billing_last_name" class="billing-label">' . __("Last Name") . '</label>
    //     <input class="form-control custom--style" name="billing_last_name" value="' . $user->last_name . '" type="text" placeholder="Last Name">
    //   </div>
    // </div>
    // </div>
    // <div class="row">
    // <div class="col-sm-6 ">
    //   <div class="form-group">
    //     <label for="billing_email" class="billing-label">' . __("Email") . '</label>
    //     <input class="form-control custom--style" name="billing_email" type="text" placeholder="Email " value="' . $user->email . '">
    //   </div>
    // </div>
    // <div class="col-sm-6 ">
    //   <div class="form-group">
    //     <label for="billing_mobile" class="billing-label">' . __("Mobile") . '</label>
    //     <input class="form-control custom--style " name="billing_mobile" maxlength="10" type="text" placeholder="Mobile No." value="' . $user->phone_no . '">

    //   </div>
    // </div>
    // <div class="col-sm-6 ">
    //   <div class="form-group">
    //     <label for="billing_country" class="billing-label">' . __("Country") . '</label>
    //     <div class="billing-select">
    //       <select name="billing_country" id="country-dropdown2" class="form-control" required>
    //         <option value=""> Select country</option>
    //         ' . $countries . '
    //       </select>
    //     </div>
    //   </div>
    // </div>
    // <div class="col-sm-6 ">
    //   <div class="form-group">
    //     <label for="billing_state" class="billing-label">' . __("State") . '</label>
    //     <select class="form-control select2" id="state-dropdown2" name="billing_state" required>
    //      ' . $state . '
    //     </select>
    //   </div>
    // </div>
    // <div class="col-sm-6 ">
    //   <div class="form-group">
    //     <label for="billing_city" class="billing-label">' . __("City") . '</label>
    //     <input class="form-control custom--style" name="billing_city" type="text" placeholder="City" value="' . $profile->city . '">
    //   </div>
    // </div>
    // <div class="col-sm-6 ">
    //   <div class="form-group">
    //     <label for="billing_zip" class="billing-label">' . __("Zip/Post Code") . '</label>
    //     <input class="form-control custom--style" name="billing_zip" type="text" placeholder="Post Code" value="' . $profile->pincode . '">
    //   </div>
    // </div>
    // <div class="col-sm-12 ">
    //   <div class="form-group">
    //     <label for="billing_address" class="billing-label">' . __("Address") . '</label>
    //     <input class="form-control custom--style" name="billing_address" value="' . $profile->address . '" placeholder="Address">
    //   </div>
    // </div>
    // </div>';






  }






  public function upgarde_user_package_confirm(Request $request)
  {

    $validator = Validator::make($request->all(), [
      'package_id' => 'required',
      'userid' => 'required',
    ]);

    if ($validator->fails()) {
      return response()->json([
        'status' => '422',
        'msg' => $validator->errors()->first(),
      ], 422);
    }



    $url = '';
    $status = 201;
    $msg = 'Package Purchase Failed';
    $payment_method = 'by_admin';
    $package_id = $request->package_id;
    $pack = Package::where(['id' => $package_id, 'status' => 1])->first();
    $user = User::where('username', $request->userid)->first();

    if ($user) {
      $user_wallet = UserWallet::where('user_id', $user->id)->first();
      $logs = LendingLog::where('user_id', $user->id)->exists();
      if (empty($pack)) {
        $msg = "Package is not valid";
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
          $user_wallet->save();

          $referral_bonus = $pack->price * $pack->referral_bonus / 100;
          distributeReferralCommission($user->referral_id, $user->id, $store->id, $referral_bonus);
          //binary_business_update
          updateDepositBV($user->id, $pack->price);
          //binary_business_update
          if ($pack->id > $user->package_id) {
            User::where('id', $user->id)->update(array('package_id' => $pack->id, 'capping' => $pack->capping));
          }
          $new_balance = 0;

          if (!empty($user->referral_id)) {
            update_team_business($user->referral_id, $pack->price);
          }
          $user->self_business = $user->self_business + $pack->price;
          $user->self_team_total_business = $user->self_team_total_business + $pack->price;

          if ($user->status == 0) {
            $user->status = 1;

            $user->save();
          }
          //  distribute_user_level_income($user->referral_id, $user->id, $pack->price, $store->id, 0, $payment_method);
          //  $round = Round::where('status', 1)->first();
          //$trans = substr(strtoupper($round->name), 0, 3) . rand(11111, 99999);
          $trans = 'INV' . rand(11111, 99999);
          Transaction::create([
            'user_id' => $user->id,
            'trans_id' => $trans,
            'description' => 'Package purchased Successfully',
            'amount' => $pack->price,
            'new_balance' => $user_wallet->withdrawl_wallet,
            'income_id' => $store->id,
            'type' => 'invest',
          ]);
          $status = 200;
          $msg = "Package Purchased successfully";
          $url = url('admin/upgrade_package_by_admin_history');
        } else {
          $msg = "Some problem occured please try later";
        }
      }
    } else {
      $status = 201;
      $msg = 'Invalid User';
    }
    return response()->json([
      'status' => $status,
      'msg' => $msg,
      'url' => $url
    ]);
  }



  // public function upgarde_user_package_confirm(Request $request)
  // {
  //   // dd($request->all());
  //   $request->validate([
  //     'wallet_address' => 'required',
  //     'package_id' => 'required',
  //     'type' => 'required',
  //   ]);

  //   $success = 201;
  //   $url = '';
  //   $msg = '';
  //   $payment_method = 'admin';
  //   $package_id = $request->package_id;
  //   // $pin_no = $request->transaction_pin;
  //   // $cpin = checkTransPin($pin_no);
  //   $pack = Package::where(['id' => $package_id, 'status' => 1])->first();
  //   $user = User::where('wallet_address', $request->wallet_address)->first();


  //   // $profile = UserPersonalDetail::where('user_id',  $request->user_id)->first();
  //   //  $logs = LendingLog::where('user_id', $request->user_id)->exists();
  //   //$admin_wallet = UserWallet::where('user_id', Auth::user()->id)->first();
  //   // if($user->package_id > $package_id)
  //   // {
  //   //   $msg="Package could not be downgrade";
  //   // }
  //   if (empty($pack)) {
  //     $msg = "Package is not valid";
  //   } elseif (!$user) {
  //     $msg = "User not found";

  //     // } elseif ($payment_method == 1 && Transpin::where(['pin_code' => $pin_no, 'type' => 'package'])->count() == 0) {
  //     //   $msg = 'Trasaction pin is not valid';
  //     // } elseif ($payment_method == 1 && Transpin::where(['pin_code' => $pin_no, 'type' => 'package'])->first()->status != 0) {
  //     //   $msg = 'Trasaction pin is already used';
  //     // } elseif ($payment_method == 1 && Transpin::where(['pin_code' => $pin_no, 'type' => 'package'])->first()->package_id != $package_id) {
  //     //   $msg = "This transaction pin not valid for selected package";
  //     // } elseif ($payment_method == 1 && Transpin::where(['pin_code' => $pin_no, 'type' => 'package'])->first()->pv < $pack->pv) {
  //     //   $msg = "Transaction pin  do not have enough PV";
  //     // } elseif ($payment_method == 4 &&  $pack->pv  > $admin_wallet->cash_balance) {
  //     //   $msg = 'You cash wallet balance is low';
  //     // } elseif ($payment_method == 2) {
  //     //$msg='Please change payment method';
  //   } else {
  //     $status = 1;
  //     $user_wallet = UserWallet::where('user_id', $user->id)->first();
  //     $lend['user_id'] = $user->id;
  //     $lend['lend_amount'] = $pack->price;
  //     $lend['type'] = $request->type;
  //     $lend['package_id'] = $pack->id;
  //     $lend['package_name'] = $pack->title;
  //     $lend['payment_method'] = $payment_method;
  //     $lend['capping'] = $pack->capping;
  //     $lend['roi'] = $pack->per_second_roi;
  //     $lend['total_roi'] = $pack->yearly_roi;
  //     $lend['status'] = 1;
  //     $lend['trx_hash'] = $request->transaction_id;
  //     $lend['wallet_address'] = $request->wallet_address;
  //     $lend['activated_by'] = 1;
  //     $lend['created_at'] = Carbon::now();
  //     $lend['updated_at'] = Carbon::now();
  //     $store = LendingLog::create($lend);

  //     /******************************close store order**********************************/

  //     if ($store) {

  //       //binary_business_update
  //       updateDepositBV($user->id, $pack->price);
  //       //binary_business_update

  //       if ($pack->id > $user->package_id) {
  //         User::where('id', $user->id)->update(array('package_id' => $pack->id, 'capping' => $pack->capping));
  //       }

  //       //    UserWallet::where('user_id',$user['id'])->update(['deposit_wallet' =>$pack->price  ]);

  //       $new_balance = 0;

  //       if (!empty($user->referral_id)) {
  //         update_team_business($user->referral_id, $pack->price);
  //       }
  //       $user->self_business = $user->self_business + $pack->price;
  //       $user->self_team_total_business = $user->self_team_total_business + $pack->price;

  //       $user->save();
  //       distribute_user_level_income($user->referral_id, $user->id, $pack->price, $store->id, 0, $payment_method);


  //       $round = Round::where('status', 1)->first();
  //       $trans = substr(strtoupper($round->name), 0, 3) . rand(11111, 99999);
  //       Transaction::create([
  //         'user_id' => $user->id,
  //         'trans_id' => $trans,
  //         'description' => 'Package purchased Successfully',
  //         'amount' => $pack->price,
  //         'new_balance' => $user_wallet->deposit_wallet,
  //         'income_id' => $store->id,
  //         'type' => 'invest',
  //       ]);


  //       $success = 200;
  //       $msg = "Package Activated successfully";
  //       // $url=url('/order-status/'.encrypt($order1->order_number));;
  //       //$url = url('recruitment/orders');

  //       //$message ='Congratulations, Your purchase process complete. You invested '.general()->symbol.$pack->price.' in <b>'.$pack->title.'</b>';
  //       //send_email($user['email'], 'Purchase Completed ', $user['first_name'].' '.$user['last_name'], $message); 
  //     } else {
  //       $msg = "Some problem occured please try later";
  //     }


  //     if ($store) {
  //       $success = 200;
  //       $msg = "Package Activated successfully";
  //       // $url=url('/order-status/'.encrypt($order1->order_number));;
  //       $url = url('admin/upgrade_package_by_admin_history');
  //       //$message ='Congratulations, Your purchase process complete. You invested '.general()->symbol.$pack->price.' in <b>'.$pack->title.'</b>';
  //       //send_email($user['email'], 'Purchase Completed ', $user['first_name'].' '.$user['last_name'], $message); 
  //     } else {
  //       $msg = "Some problem occured please try later";
  //     }
  //   }


  //   return response()->json(array(
  //     'msg' => $msg,
  //     'url' => $url,
  //     'status' => $success
  //   ));
  // }


  public function distribute_referal_and_level(Request $request)
  {

    CronJob::distribute_referal_and_level();
  }



  public function upgrade_user_rank()
  {

    $data['page_title'] = 'Upgrade User Rank';
    $id = 1;
    $data['rank'] = Rank::where('id', '>', 2)->get();

    $data['profile'] = UserPersonalDetail::where('user_id', Auth::user()->id)->first();
    $data['user'] = User::where('type', 'user')->get();
    $data['package'] = Package::all();

    return view('manage.admin.package.upgrade_user_rank', $data);
  }



  public function get_user_for_upgrade_rank(Request $request)
  {

    $user_id = $request->user_id;
    $user = User::find($user_id);
    $profile = UserPersonalDetail::where('user_id', $user_id)->first();
    if ($user->rank_id == 0) {
      $rank = 'MEMBER';
    } else {
      $user_rank = Rank::find($user->rank_id);
      $rank = $user_rank->rank_name;
    }
    return response($rank);
  }


  public function upgarde_user_rank_confirm(Request $request)
  {
    $request->validate([
      'user_id' => 'required',
      'rank_id' => 'required',

    ]);
    $user = User::find($request->user_id);
    $rank = Rank::find($request->rank_id);
    $user->rank_id = $rank->id;
    $user->save();
    $trans_id = "RNK" . rand();
    Transaction::create([
      'user_id' => $user->id,
      'trans_id' => $trans_id,
      'description' => 'Rank Upgrade to  ' . $rank->rank_name,

      'type' => 'rank_upgrade_by_admin'
    ]);
    $url = url('admin/upgrade_rank_by_admin_history');
    echo json_encode(
      array(
        'valid' => true,
        'msg' => 'Rank Upgraded Successfully',
        'url' => $url,
      )
    );
  }


  public function upgarde_user_rank_history(Request $request)
  {


    $data['page_title'] = 'Upgrade User Rank History';

    $data['rank_history'] = Transaction::where('type', 'rank_upgrade_by_admin')->orderBy('id', 'desc')->get();


    return view('manage.admin.package.upgrade_user_rank_history', $data);
  }

  public function repondWithdrawWeb3(Request $request)
  {

    $request->validate([
      'wid' => 'required|array|min:1',

      'txn_hash' => 'required'
    ]);

    foreach ($request->wid as $wid) {
      WithdrawTransaction::whereId($wid)
        ->update([
          'status' => 1,
          'transaction_response' => $request->txn_hash
        ]);
      $withdraw = WithdrawTransaction::find($wid);
      $user_id = $withdraw->user_id;
      $user = User::find($user_id);
      // $message = 'Congratulations! Your Withdraw request  accepted.';
      // send_email($user['email'], 'Withdraw Request Accepted', $user->first_name , $message);
      $sms = 'Congratulations! Your Withdraw request  accepted.';
      $username = $user->username;
      if (in_array($withdraw->method_name, ['INR', 'INR_Trading'])) {
        $currency = 'INR';
      } else {
        $currency = 'USDT';
      }
      $trans_id = 'WD' . rand();
      $store1 = Transaction::create([
        'user_id' => $user_id,
        'trans_id' => $trans_id,
        'description' => "Withdraw Fund in  $currency",
        'amount' => $withdraw->total_amount,
        'type' => 'withdraw_approved',
        'income_id' => $withdraw->id,
        'transaction_type' => 'debit'
      ]);
      $message = '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;color:green;"> Dear ' . $user['first_name'] . '</p>';
      $message .= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;"> Your withdrawal of $' . $withdraw->amount . '  has been processed successfully to your registered wallet. </p>';
      $message .= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;"> Tx ID : ' . $trans_id . ' </p>';
      $message .= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;"> Thank you for using Emirroi.</p>';
      //  $message ='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;color:green;"> Dear '.$user['first_name'].' '.$user['last_name'].' ,</p>';
      //  $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;"> We"re pleased to inform you that your payment of $'.$withdraw->amount.' has been successfully processed and received. </p>';
      //  $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;"> Payment Details: </p>';
      //  $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">- Payment Method:  '.$withdraw->method_name.' </p>';
      //  $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">- Amount: $'.$withdraw->amount.' </p>';
      //  $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">- Charge : $'.$withdraw->charge.' </p>';
      //  $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">- Date & Time : '.date('Y-m-d H:i:s').' </p>';
      //   $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your earnings will be reflected in your next payment cycle. If you have any questions or concerns, feel free to reach out to us. </p>';
      //   $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Thank you for your partnership and continued success with our affiliate program!</p>';
      //   $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;"> Best regards, </p>';
      //   $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">  U2U Global Validator Program</p>';
      // send_email($user['email'], 'Payment Received - Affiliate Earnings', $user['first_name'].' '.$user['last_name'], $message); 
      send_email($user['email'], 'Your Withdrawal Has Been Processed', $user['first_name'], $message);
    }

    $array = array(
      'status' => 200,
      'msg' => 'Withdrawl Approved Successfully',
      'url' => url('admin/withdraw/log')
    );

    return response()->json($array);
  }


  public function add_virtual_business()
  {

    $data['page_title'] = 'Add Virtual Business';


    $data['profile'] = UserPersonalDetail::where('user_id', Auth::user()->id)->first();
    $data['user'] = User::where('type', 'user')->get();
    $data['package'] = Package::all();

    return view('manage.admin.package.add_virtual_business', $data);
  }

  public function add_virtual_business_confirm(Request $request)
  {
    // dd($request->all());
    $request->validate([
      'userid' => 'required',
      'position' => 'required',
      'business_amount' => 'required',
    ]);
    $success = 201;
    $url = '';
    $msg = '';
    $payment_method = 'admin';
    $user = User::where('username', $request->userid)->first();
    if (!$user) {
      $msg = "User not found";
    } else {

      $virtual_business_history = new VirtualBusinessHistory;
      $virtual_business_history->user_id = $user->id;
      $virtual_business_history->business_amount = $request->business_amount;
      $virtual_business_history->position = $request->position;
      $store = $virtual_business_history->save();

      /******************************close store order**********************************/

      if ($store) {
        $round = Round::where('status', 1)->first();
        $trans = substr(strtoupper($round->name), 0, 3) . rand(11111, 99999);
        $member_extra = MemberExtra::where('user_id', $user->id)->first();
        if ($request->position == 'right') {
          $member_extra->right_virtual_bv += $request->business_amount;
          $member_extra->right_bv += $request->business_amount;
          $member_extra->right_total_bv += $request->business_amount;
        } else {
          $member_extra->left_virtual_bv += $request->business_amount;
          $member_extra->left_bv += $request->business_amount;
          $member_extra->left_total_bv += $request->business_amount;
        }
        $member_extra->save();

        Transaction::create([
          'user_id' => $user->id,
          'trans_id' => $trans,
          'description' => 'Package purchased Successfully',
          'amount' => $request->business_amount,
          'new_balance' => 0,
          'income_id' => $virtual_business_history->id,
          'type' => 'add_virtual_business',
        ]);
        $success = 200;
        $msg = "Package Activated successfully";
        // $url=url('/order-status/'.encrypt($order1->order_number));;
        //$url = url('recruitment/orders');
        //$message ='Congratulations, Your purchase process complete. You invested '.general()->symbol.$pack->price.' in <b>'.$pack->title.'</b>';
        //send_email($user['email'], 'Purchase Completed ', $user['first_name'].' '.$user['last_name'], $message); 
      } else {
        $msg = "Some problem occured please try later";
      }
      if ($store) {
        $success = 200;
        $msg = "Businesss Added successfully";
        // $url=url('/order-status/'.encrypt($order1->order_number));;
        $url = url('admin/add_virtual_business');
        //$message ='Congratulations, Your purchase process complete. You invested '.general()->symbol.$pack->price.' in <b>'.$pack->title.'</b>';
        //send_email($user['email'], 'Purchase Completed ', $user['first_name'].' '.$user['last_name'], $message); 
      } else {
        $msg = "Some problem occured please try later";
      }
    }


    return response()->json(array(
      'msg' => $msg,
      'url' => $url,
      'status' => $success
    ));
  }


  public function view_account(Request $request)
  {
    $request->validate([
      'user_id' => 'required'
    ]);
    $user = User::find($request->user_id);
    if ($user) {
      Auth::login($user);
      session(['isAdminPreview' => true]);
      return redirect()->route('user.home');
    }
  }

  public function back_to_admin_dashboard()
  {

    Session::flush();
    $admin = User::find(1);
    Auth::login($admin);
    return redirect()->route('registered.users');
  }
  
  
  
   public function total_lapse(Request $request)
  {
    $data['page_title'] = 'Total Lapse';
    // $data['lists'] = Transaction::where('type', 'autopool_income_rece')->orderBy('created_at', 'desc')->get();
    return view('manage.admin.report.total_lapse', $data);
  }
public function ajax_total_lapse(Request $request)
{
   $query = Transaction::join('users', 'transactions.user_id', '=', 'users.id')
    ->where('transactions.admin_recieved', '>', 0)
    ->select(
        'transactions.*',
        'users.username',
        'users.email',
        'users.phone_no',
        'users.country'
    );


    if (!empty($request->uname)) {
        $keyword = $request->uname;
        $query->where(function ($q) use ($keyword) {
            $q->where('users.username', 'like', "%$keyword%")
              ->orWhere('users.email', 'like', "%$keyword%")
              ->orWhere('users.phone_no', 'like', "%$keyword%");
        });
    }

   
    if (!empty($request->country)) {
        $query->where('users.country', $request->country);
    }

  
    $query->orderBy('transactions.created_at', 'desc');

    return DataTables::of($query)
        ->addIndexColumn()
        ->addColumn('amount', function ($row) {
            return general()->symbol . number_format($row->admin_recieved, 4);
        })
        ->addColumn('description', function ($row) {
            return $row->description;
        })
        ->addColumn('trans_id', function ($row) {
            return $row->trans_id;
        })
        ->addColumn('full_name', function ($row) {
            return getUserFullName($row->user_id);
        })
        ->addColumn('date', function ($row) {
            return $row->created_at->format('Y-m-d H:i:s');
        })
        ->make(true);
}


   public function pool_wallet()
  {
    $today = date('Y-m-d');
    $data['page_title'] = 'Pool Wallet';
    $data['pool']=PoolBonus::all();
   
    $data['users']=User::where('type','user')->get();
    return view('manage.admin.pool_wallet', $data);
  }

  
 
public function leadership_reward(Request $request)
{

    $user_id = $request->userid ?? null;

    $data['user_id'] = $user_id;
    $data['previous_iteration_business'] = 0;
    $data["page_title"] = "Leadership Reward Program";
    $data['user_data'] = User::where('type','user')->get();
    $data['rank_reward'] = RoyaltyPlan::all();

  
    if ($user_id == null) {
        $data["logs"] = collect();  
    } else {
        $data["logs"] = RoyaltyAchievedHistory::where("user_id", $user_id)
            ->orderBy("created_at", "desc")
            ->get();
    }

    return view("manage.admin.report.leadership_reward", $data);
}

public function investment_report()
  {
    
    
    $data['page_title'] = 'Investment Report';
   $data['investment'] = InvestmentLogs::join('users', 'investment_logs.user_id', '=', 'users.id')
    ->select(
        'investment_logs.*',
        'users.username',
        'users.first_name'
    )
    ->get();
      return view('manage.admin.report.investment_report', $data);
  
  }




  
}
