<?php

use Carbon\Carbon;
use App\Models\Package;
use App\Models\General;
use App\Models\User;
use App\Models\ChildTeam;
use App\Models\Transaction;
use App\Models\Income;
use App\Models\Network;
use App\Models\UpgradeTeam;
use App\Models\Membership;
use App\Mail\EmailNotification;
use App\Models\LogActivity;
use App\Models\LevelCommission;
use App\Models\LendingLog;
use App\Models\TokenTransaction;
use App\Models\RoiTransaction;
use App\Models\Rank;
use Stevebauman\Location\Facades\Location;
use App\Models\FaqCategory;
use App\Models\Faq;
use App\Models\UserWallet;
use App\Models\UserGlobalTeam;
use App\Models\PoolTeam;
use App\Models\Pool2Team;
use App\Models\Pool3Team;
use App\Models\PoolBonus;
use App\Models\Product;
use App\Models\LuckyDrawParticipate;
use App\Models\MemberExtra;
use App\Models\ContactUs;
use Illuminate\Support\Str;

use App\Models\Transpin;
use App\Models\Order;
use App\Models\TransferPin;
use App\Models\Reqpin;
use App\Models\PaymentReceipt;
use App\Models\CompanyTurnover;
use App\Models\GlobalPosition;
use App\Models\LeadershipReward;
use App\Models\Cms;
use App\Models\BonusRank;
use App\Models\State;
use App\Models\Citie;
use App\Models\Country;
use App\Models\PairingBonus;
use App\Models\PerformanceCommission;
use App\Models\Round;
use App\Models\UserMonthlyBusiness;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\HomeController;
use App\Models\RoyaltyAchievedHistory;
use App\Models\RoyaltyPlan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;


function get_node_api_url(){


return 'http://theeraahub.com:3535/';
}



function GetState($countryID)
{
  return State::where('country_id', $countryID)->get();
}

function getS($stateId)
{
  return State::where('id', $stateId)->first();
}
function getC($cityId)
{
  return Citie::where('id', $cityId)->first();
}
function getCon($country_id)
{
  return Country::where('id', $country_id)->first();
}

function convertCurrency($from_currency, $to_currency, $amount)
{

  $req_url = 'https://api.exchangerate.host/latest?base=' . $from_currency . '&amount=' . $amount . '&symbols=' . $to_currency;

  $response_json = file_get_contents($req_url);

  $hasConversion = false;
  $converted_amount = 0;
  if (false !== $response_json) {
    try {
      $response = json_decode($response_json);

      if ($response->success === true) {

        // Read conversion rate
        $converted_amount = round($response->rates->$to_currency, 2);

        $hasConversion = true;
      }
    } catch (Exception $e) {
      // Handle JSON parse error...

    }
  }

  $return_arr = array(
    "success" => $hasConversion,
    "amount" => $amount,
    "converted_amount" => $converted_amount
  );

  return $return_arr;
}

function myip()
{
  $ip = Request::ip();
  return $ip;
}
function get_client_ip()
{
  return myip();
}
function pageLimit()
{
  return 25;
}
function dateFormat($cdate)
{
  return date('Y-m-d H:i:s', strtotime($cdate));
}
function MonthWiseInvest($mo)
{
  $mo = date('m', strtotime($mo));
  return  LendingLog::whereMonth('created_at', $mo)->sum('lend_amount');
}

function numberFormat($price)
{
  $price2 = 0;
  if ($price > 0) {
    $price2 = number_format($price, 4);
  }
  return $price2;
}
function priceFormat($price)
{
  $price2 = 0;
  if ($price > 0) {
    $price2 = number_format($price, 2);
  }
  return general()->symbol . $price2;
}

function myCurrentRank()
{
  $status = 'MEMBER';
  $rank1 = Rank::where('id', Auth::user()->rank_id)->first();
  if (!empty($rank1)) {
    $status = $rank1->rank_name;
  }
  return $status;
}

function userRank($user_id)
{
  $status = 'MEMBER';
  $user = User::find($user_id);
  $rank1 = Rank::where('id', $user->rank_id)->first();
  if (!empty($rank1)) {
    $status = $rank1->rank_name;
  }
  return $status;
}

function getRank($id)
{
  $status = '-';
  $rank1 = Rank::where('id', $id)->first();
  if (!empty($rank1)) {
    $status = $rank1->rank_name;
  }
  return $status;
}

function getPaginate($paginate = 15)
{
  return $paginate;
}

function myCurrentPackage($user_id)
{
  $status = 'NO PACKAGE';
  // $list=LendingLog::where('user_id',$user_id)->where('package_id',LendingLog::max('package_id'))->first();
  $list = LendingLog::where('user_id', $user_id)->where('package_id', LendingLog::where('user_id', $user_id)->max('package_id'))->orderBy('id', 'desc')->first(); //new

  if (!empty($list)) {
    $pack = Package::find($list->package_id);
    $status = $pack->title;
  }
  return $status;
}

function paginate($items, $perPage = 5, $page = null,  $options = [])
{
  $page = $page ?: (Illuminate\Pagination\Paginator::resolveCurrentPage() ?: 1);

  $items = $items instanceof Illuminate\Database\Eloquent\Collection ? $items : Illuminate\Database\Eloquent\CollectionCollection::make($items);
  return new Illuminate\Pagination\LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, [

    'path' => Illuminate\Pagination\Paginator::resolveCurrentPath(),
    'pageName' => 'page',

  ]);
}


function slug($string)
{
  return Illuminate\Support\Str::slug($string);
}


function calculateDiscount($amount, $type, $base_price)
{
  if ($type == 1) {
    $discount = $amount;
  } else {
    $discount = ($amount * $base_price) / 100;
  }
  return $discount;
}

function getImage($image, $size = null)
{
  $clean = '';
  $size = $size ? $size : 'undefined';
  if (file_exists($image) && is_file($image)) {
    return asset($image) . $clean;
  } else {
    return route('placeholder.image', $size);
  }
}

function isActiveMembership($user_id)
{
  $status = 'no';
  $list = Membership::where('user_id', $user_id)->where('status', 'active')->get();
  if ($list->count() > 0) {
    $status = 'yes';
  }
  return $status;
}
function new_date($cdate)
{
  return date('Y-m-d H:i:s', strtotime($cdate));
}
function getUserInfo($user_id)
{
  $user = User::find($user_id);
  return $user;
}
function getUserName($user_id)
{
  $user = User::find($user_id);
  return $user->username ?? '';
}
function getUserFullName($user_id)
{
  $user = User::find($user_id);
  return $user->first_name . ' ' . $user->last_name;
}



function getUserWalletAddress($user_id)
{
  $user = User::find($user_id);

  return substr($user->wallet_address, 0, 6) . '...' . substr($user->wallet_address, -4);
}


function current_era_level($user_id)
{
  $user = User::find($user_id);
  return $user->unlock_levels;
}







function getSponsorFullName($user_id)
{
  $user = User::find($user_id);
  $referral_id = $user->referral_id;
  $user1 = User::where('id', $referral_id)->first();
  return $user1->first_name . ' ' . $user1->last_name;
}

function is_membership($data)
{
  $m = Membership::where(['status' => 'active', 'user_id' => Auth::user()->id])->first();
  if (empty($m)) {
    return view('manage.user.membership_expired', $data);
  }
}

function isActiveAccount($user_id)
{
  $user = User::find($user_id);

  if ($user->status == 1 && $user->is_block == 'no') {
    return 1;
  } else {
    return 0;
  }
}

function getAccountStatus($user_id)
{
  $user = User::find($user_id);

  if ($user->status == 1 && $user->is_block == 'no') {
    return '<span class="badge badge-success ">Active</span>';
  } else {
    return  '<span class="badge badge-info ">Not Active</span>';
  }
}

function pendingEnquiryCount()
{
  $m = ContactUs::where(['status' => 0])->count();
  return $m;
}
function createLog($subject, $desc)
{
  $device = '';
  $agent = new \Jenssegers\Agent\Agent;
  $agent->platform(); // Ubuntu, Windows, OS X, ...
  $agent->browser(); // Chrome, IE, Safari, Firefox, ...
  $browser = $agent->browser();
  $version = $agent->version($browser);
  $platform = $agent->platform();
  /*
        $version = $agent->version($platform);
        $agent1['win']=$agent->is('Windows');
        $agent1['firebox']=$agent->is('Firefox');
        $agent1['iphone']=$agent->is('iPhone');
        $agent1['os']=$agent->is('OS X');
        $agent1['android']=$agent->isAndroidOS();
        $agent1['nexus']=$agent->isNexus();
        $agent1['safari']=$agent->isSafari();
        $agent1['lang']=$agent->languages();// ['nl-nl', 'nl', 'en-us', 'en']
        $agent1['device']=$agent->device();// iPhone, Nexus, AsusTablet, ...
        $agent1['desktop']=$agent->isDesktop();
        $agent1['phone']=$agent->isPhone();
        $agent1['mobile']=$agent->isMobile();
        $agent1['tablet']=$agent->isTablet();
        $agent1['isrobot']=$agent->isRobot();
        $agent1['robot']=$agent->robot();
        */
  // robot name
  if ($agent->isMobile()) {
    $device = 'Mobile';
  } elseif ($agent->isDesktop()) {
    $device = 'Desktop';
  } elseif ($agent->isPhone()) {
    $device = 'Phone';
  } elseif ($agent->isTablet()) {
    $device = 'Tablet';
  }
  //   $ip = '182.64.90.53'; /* Static IP address */
  $ip = Request::ip();
  $loc_data = Location::get($ip);
  $log['subject'] = $subject;
  $log['url'] = Request::fullUrl();
  $log['track_location'] = Request::fullUrl();
  $log['method'] = Request::method();
  $log['ip'] = Request::ip();
  $log['agent'] = Request::header('user-agent');
  $log['user_id'] = Auth::user()->id;
  $log['user_name'] = Auth::user()->first_name . ' ' . Auth::user()->last_name;
  $log['description'] = $desc;
  $log['loc_data'] = json_encode($loc_data);
  $log['browser'] = $browser;
  $log['device'] = $device;
  $log['os'] = $platform;
  //   $log['agent_data'] = json_encode($agent1);
  LogActivity::create($log);
}
function myLatestNotifications()
{
  $pins = LogActivity::where('user_id', Auth::user()->id)->where('status', 0)->get();
  return $pins->count();
}
function addFreeSubscription($user_id)
{
  $general = General::first();
  // $expiry_date=Date('Y-m-d H:i:s', strtotime('+30 days'));
  $expiry_date = Carbon::now()->addDays($general->membership_days);
  $data = array('user_id' => $user_id, 'status' => 'active');
  $q1 = Membership::where(['user_id' => $user_id])->get();
  if ($q1->count() > 0) {
    Membership::where(['user_id' => $user_id])->update($data);
  } else {
    Membership::create($data);
  }
  User::where('id', $user_id)->update(['status' => 1]);
  return true;
}



 function myEcnrypt($string){
    // Store the cipher method
    $ciphering = "AES-128-CTR";
    $iv_length = openssl_cipher_iv_length($ciphering);
    $options = 0;
    // Non-NULL Initialization Vector for encryption
    $encryption_iv = '1234567091011121';
    $encryption_key = "WEBC111PS";
    // Use openssl_encrypt() function to encrypt the data
    $encryption = openssl_encrypt($string, $ciphering,
            $encryption_key, $options, $encryption_iv);
    return $encryption;
 }
 function myDecrypt($string){
    $ciphering = "AES-128-CTR";
    $iv_length = openssl_cipher_iv_length($ciphering);
    // Non-NULL Initialization Vector for decryption
    $decryption_iv = '1234567091011121';
    $options = 0;
    // Store the decryption key
    $decryption_key = "WEBC111PS";
    // Use openssl_decrypt() function to decrypt the data
    $decryption=openssl_decrypt ($string, $ciphering, 
            $decryption_key, $options, $decryption_iv);
    return $decryption;
 }

function addSubscription($user_id, $days)
{
  $general = General::first();
  // $expiry_date=Date('Y-m-d H:i:s', strtotime('+30 days'));
  $expiry_date = Carbon::now()->addDays($days);
  $data = array('user_id' => $user_id, 'validity' => $days, 'expiry_date' => $expiry_date, 'status' => 'active');
  $q1 = Membership::where(['user_id' => $user_id])->get();
  if ($q1->count() > 0) {
    Membership::where(['user_id' => $user_id])->update($data);
  } else {
    Membership::create($data);
  }
  User::where('id', $user_id)->update(['status' => 1]);
  return true;
}


function send_account_verify_email($to, $subject, $name, $user)
{
  $general = General::first();
  if ($general->email_nfy == 1) {
    $arr = array();
    try {
      $data = array(
        'full_name' => $user['first_name'] . ' ' . $user['last_name'],
        'username' => $user['username'],
        'email_code' => $user['email_code'],
        'email_verification_token' => $user['email_verification_token'],
        'register_date' => $user['created_at'],
        'subject' => $subject,
        'admin_email' => $general->from_email,
        'template' => 'email.verify_account',
        'webtitle' =>  $general->web_title
      );
      $dd = Mail::to($to)->send(new EmailNotification($data));
      return;
    } catch (\Exception $e) {
      // echo $e->getMessage();
      $arr[] = $e->getMessage();
    }
  } else {
    return false;
  }
}
function send_welcome_email($to, $subject, $name, $user)
{
  $general = General::first();
  if ($general->email_nfy == 1) {
    $arr = array();
    try {
      $data = array(
        'full_name' => $user['first_name'] . ' ' . $user['last_name'],
        'username' => $user['username'],
        'email_code' => $user['email_code'],
        'email_verification_token' => $user['email_verification_token'],
        'register_date' => $user['created_at'],
        'subject' => $subject,
        'admin_email' => $general->from_email,
        'template' => 'email.welcome_email',
        'webtitle' =>  $general->web_title
      );
      $dd = Mail::to($to)->send(new EmailNotification($data));
      return;
    } catch (\Exception $e) {
      // echo $e->getMessage();
      $arr[] = $e->getMessage();
    }
  } else {
    return false;
  }
}

function send_email($to, $subject, $name, $message)
{
  $general = General::first();


  if ($general->email_nfy == 1) {
    $arr = array();
    try {
      $url = url('/');
      $template = $general->email_template;
      $template0 = str_replace("{name}", $name, $template);
      $template1 = str_replace("{message}", $message, $template0);
      $message = str_replace("{website_link}", $url, $template1);
      $data = array(
        'message' => $message,
        'subject' => $subject,
        'admin_email' => $general->from_email,
        'template' => 'email.mail',
        'webtitle' =>  $general->web_title,
      );
      $dd = Mail::to($to)->send(new EmailNotification($data));
      //  echo 'not error';
      //dd($dd);
      return;
    } catch (\Exception $e) {
      // echo $e->getMessage();
      $arr[] = $e->getMessage();

      //dd($e->getMessage());
    }
    //print_r($arr);

  } else {
    return false;
  }
}
function update_direct_buissness($user_id, $amount)
{
  $user = User::find($user_id);
  if (!empty($user)) {
    if ($user_id  == 1) {
      return true;
    }
    $user->direct_buissness = $user->direct_buissness + $amount;
    $user->save();
  }
  return;
}
function update_direct_users($user_id)
{
  $user = User::find($user_id);
  if (!empty($user)) {
    if ($user_id  == 1) {
      return true;
    }
    $user->direct_users = $user->direct_users + 1;
    $user->save();
  }
  return;
}
function update_team_size($user_id)
{
  $user = User::find($user_id);
  if (!empty($user)) {
    if ($user_id  == 1) {
      return true;
    }
    $user->team_size = $user->team_size + 1;
    $user->save();
    return update_team_size($user->referral_id);
  }
  return;
}
$my_array = array();

function getTeamChilds($user_id, &$my_array = [])
{

  if (!empty($user_id)) {
    $users = User::where('referral_id', $user_id)->get();
    //$total1=$total+$users->count();
    if ($users->count() > 0) {
      foreach ($users as $user) {
        $my_array[] = $user->id;
        getTeamChilds($user->id, $my_array);
      }
    }
  }
  if (!empty($my_array)) {
    return $my_array;
  } else {
    return $my_array;
  }
}




function getDirectChilds($user_id)
{
  $users = User::where('referral_id', $user_id)->count();
  return $users;
}
function getDirectActieChilds($user_id)
{
  $users = User::where('referral_id', $user_id)->where('self_business', '>', 0)->count();
  return $users;
}
function getDirectChilds_self_business($user_id)
{
  $self_business = User::where('referral_id', $user_id)->sum('self_business');
  return $self_business;
}


function printUser($uid)
{

  $user = User::where('id', $uid)->first();

  $p = Package::find($user->package_id);
  if ($p) {
    $package = $p->title;
  } else {
    $package = 'No';
  }
  if ($user) {
    $binfo = MemberExtra::where('user_id', $user->id)->first();

    $left_pv = $binfo->left_pv;
    $right_pv = $binfo->right_pv;
    $left_bv = $binfo->left_bv;
    $right_bv = $binfo->right_bv;

    $left_total_pv = $binfo->left_total_pv;
    $right_total_pv = $binfo->right_total_pv;
    $left_total_bv = $binfo->left_total_bv;
    $right_total_bv = $binfo->right_total_bv;

    echo " $user->first_name $user->last_name";
    // echo "<br><i class='text-dark'> LPV : $left_pv | RPV : $right_pv</i>"; 
    //  echo "<br><i class='text-dark'> Rank : ".userRank($uid)."</i>"; 
    // echo "<br><i class='text-dark'> Package : ".$package."</i>";

    echo "<br><i class='text-dark'>Era L - $user->unlock_levels</i>";


    //echo "<br><i class='text-dark'>Recruitment Total LPV: $left_total_pv | RPV: $right_total_pv</i>";
    // echo "<br><i class='text-dark'>Maintenance LPV: $left_bv | RPV: $right_bv</i>"; 
    //echo "<br><i class='text-dark'>Maintenance Total LPV: $left_total_bv | RPV: $right_total_bv</i>";        

  }
}

function printLevelUser($uid)
{

  $user = User::where('id', $uid)->first();

  if ($user) {
    $self_bv = $user->self_business;
    $team_bv = $user->team_business;
    echo "$user->first_name  $user->last_name";
    echo "<br><i class='text-dark'> Personal Points : $self_bv | Cumulative Points : $team_bv</i>";
    // echo "<br><i class='text-dark'> GPV : $team_bv</i>"; 
    echo "<br><i class='text-dark'> Rank : " . userRank($uid) . "</i>";
  }
}




function printUserTreeAdmin($id)
{
  $rid = User::whereId($id)->first();
  // $team_size = $rid->team_size+1;
  if (!empty($rid)) {

    echo "<h5>" . strtoupper("$rid->first_name $rid->last_name") . " </h5>";

    $binfo = MemberExtra::where('user_id', $id)->first();
    if ($id > 1) {

      $rnm = User::where('id', $rid->referral_id)->first();
      echo "<b>Referred By:</b> $rnm->first_name $rnm->last_name";
      // echo "<br><b>Team Size:</b> ".$team_size;
      //  unset($GLOBALS['my_array']);
    } else {
      echo "<b>Referred By:</b> Self ";
    }

    //echo'<span class="btn btn-primary btn-xs" onclick="return get_child1("'.$user->username.'")"  >Binary Tree</span>';
    //echo "<br><b>Left PV:</b> $binfo->left_pv";
    // echo "<br><b>Right PV:</b> $binfo->right_pv <br>";


    //  echo "<b>Active Members:</b> L-$binfo->left_paid | R-$binfo->right_paid <br>";
    // echo "<b>Inactive Members:</b> L-$binfo->left_free | R-$binfo->right_free <br>";

  } else {
  }
}


function printUserTree($id)
{


  $rid = User::whereId($id)->first();
  // $team_size = $rid->team_size+1;
  if (!empty($rid)) {

    echo "<h5>" . strtoupper("$rid->first_name $rid->last_name") . " </h5>";
    $binfo = MemberExtra::where('user_id', $id)->first();
    if ($id > 1) {

      $rnm = User::where('id', $rid->referral_id)->first();
      echo "<b>Referred By:</b> $rnm->first_name $rnm->last_name";
      // echo "<br><b>Team Size:</b> ".$team_size;
      //  unset($GLOBALS['my_array']);
    } else {
      echo "<b>Referred By:</b> Self ";
    }
    //echo "<br><b>Left PV:</b> $binfo->left_pv";
    // echo "<br><b>Right PV:</b> $binfo->right_pv <br>";


    //  echo "<b>Active Members:</b> L-$binfo->left_paid | R-$binfo->right_paid <br>";
    // echo "<b>Inactive Members:</b> L-$binfo->left_free | R-$binfo->right_free <br>";

  } else {
  }
}





function getLastChildOfLR($parentid, $position)
{

  $childid = getTreeChildId($parentid, $position);

  if ($childid != "-1") {


    $id = $childid;
  } else {
    $id = $parentid;
  }


  while ($id != "" || $id != "0") {
    if (isMemberExists($id)) {
      $nextchildid = getTreeChildId($id, $position);
      if ($nextchildid == "-1") {
        break;
      } else {
        $id = $nextchildid;
      }
    } else break;
  }
  return $id;
}

function getTreeChildId($parentid, $position)
{
  $cou = User::where(['parent_id' => $parentid, 'position' => $position])->count();
  $cid = User::where(['parent_id' => $parentid, 'position' => $position])->first();

  if ($cou == 1) {
    return $cid->id;
  } else {
    return -1;
  }
}






function isMemberExists($id)
{
  $count = User::where('id', $id)->count();
  if ($count == 1) {
    return true;
  } else {
    return false;
  }
}



function getParentId($id)
{

  $count = User::where('id', $id)->count();
  $posid = User::where('id', $id)->first();

  if ($count == 1) {
    return $posid->parent_id;
  } else {
    return 0;
  }
}



function getPositionParent($id)
{

  $count = User::whereId($id)->count();
  $user = User::whereId($id)->first();
  if ($count == 1) {
    return $user->position;
  } else {
    return 0;
  }
}

function getAmount($amount, $length = 0)
{
  if (0 < $length) {
    return number_format($amount + 0, $length);
  }
  return $amount + 0;
}

function getGstTax($gst, $amount)
{
  return $amount - ($amount * 100 / (100 + $gst));
}

function calculateGST($amount, $gstRate = 18)
{
  // Ensure the GST rate is in percentage format (e.g., 18 for 18%)
  $gstRate /= 100;

  // Calculate the GST amount
  $gstAmount = $amount * $gstRate;

  // Calculate the total amount including GST
  $totalAmount = $amount + $gstAmount;

  return [
    'gstAmount' => $gstAmount,
    'totalAmount' => $totalAmount,
  ];
}


function deductFreeMemberBelow($id = '')
{
  while ($id != "" || $id != "0") {
    if (isMemberExists($id)) {
      $posid = 0;
      $head = MemberExtra::where('user_id', $id)->first();
      //$posid=getParentId($id);
      if (!empty($head)) {
        $posid = $head->parent_id;
      }
      if ($posid == "0")
        break;
      // $position=getPositionParent($id);
      $position = $head->position;
      $currentCount = MemberExtra::where('user_id', $posid)->first();

      $new_lfree = isset($currentCount["left_free"]) ? $currentCount["left_free"] : 0;
      $new_rfree = isset($currentCount["right_free"]) ? $currentCount["right_free"] : 0;
      $new_lusers = isset($currentCount["total_left_paid"]) ? $currentCount["total_left_paid"] : 0;
      $new_rusers = isset($currentCount["total_right_paid"]) ? $currentCount["total_right_paid"] : 0;

      if ($position == "L") {
        $new_lfree = $new_lfree - 1;
        $new_lusers = $new_lusers + 1;
      } else {
        $new_rfree = $new_rfree - 1;
        $new_rusers = $new_rusers + 1;
      }
      MemberExtra::where('user_id', $posid)
        ->update([
          'left_free' => $new_lfree,
          'right_free' => $new_rfree,
          'total_left_paid' => $new_lusers,
          'total_right_paid' => $new_rusers,

        ]);
      $id = $posid;
    } else {
      break;
    }
  }
  return 0;
}



function updateMemberBelow($id = '', $type = '', $investment = '')
{
  while ($id != "" || $id != "0") {
    if (isMemberExists($id)) {
      // $posid=getParentId($id);
      // if($posid=="0")
      //     break;
      // $position=getPositionParent($id);

      $posid = 0;
      $head = MemberExtra::where('user_id', $id)->first();
      //$posid=getParentId($id);
      if (!empty($head)) {
        $posid = $head->parent_id;
      }
      if ($posid == "0")
        break;
      // $position=getPositionParent($id);
      $position = $head->position;

      $currentCount = MemberExtra::where('user_id', $posid)->first();


      $new_lpaid = isset($currentCount["left_paid"]) ? $currentCount["left_paid"] : 0;
      $new_rpaid = isset($currentCount["right_paid"]) ? $currentCount["right_paid"] : 0;
      $new_lfree = isset($currentCount["left_free"]) ? $currentCount["left_free"] : 0;
      $new_rfree = isset($currentCount["right_free"]) ? $currentCount["right_free"] : 0;
      $new_lusers = isset($currentCount["total_left_paid"]) ? $currentCount["total_left_paid"] : 0;
      $new_rusers = isset($currentCount["total_right_paid"]) ? $currentCount["total_right_paid"] : 0;

      if ($position == "L") {
        if ($type == 'FREE') {
          $new_lfree = $new_lfree + 1;
        } else {
          $new_lpaid = $new_lpaid + 1;
        }
      } else {

        if ($type == 'FREE') {
          $new_rfree = $new_rfree + 1;
        } else {
          $new_rpaid = $new_rpaid + 1;
        }
      }
      MemberExtra::where('user_id', $posid)
        ->update([
          'left_paid' => $new_lpaid,
          'right_paid' => $new_rpaid,
          'left_free' => $new_lfree,
          'right_free' => $new_rfree,
          'total_left_paid' => $new_lusers,
          'total_right_paid' => $new_rusers,

        ]);
      $id = $posid;
    } else {
      break;
    }
  }
  return 0;
}



function updateDepositBV($id, $deposit_amount)
{

  $i = 1;
  while ($id != "" || $id != "0") {
    if (isMemberExists($id)) {
      // $posid = getParentId($id);
      $posid = 0;
      $head = MemberExtra::where('user_id', $id)->first();
      //$posid=getParentId($id);
      if (!empty($head)) {
        $posid = $head->parent_id;
      }
      if ($posid == "0")
        break;
      // $position=getPositionParent($id);
      $position = $head->position;



      $currentBV = MemberExtra::where('user_id', $posid)->first();
      //echo "<pre>";print_r($currentBV);exit;

      // $position = getPositionParent($id);

      //  echo $position;
      if ($position == "L") {

        $new_total_lbv = $currentBV["left_total_bv"] + $deposit_amount;
        $new_left_bv = $currentBV["left_bv"] + $deposit_amount;
        $new_total_rbv = $currentBV["right_total_bv"];
        $new_right_bv = $currentBV["right_bv"];
        if ($i <= 10) {
          $new_lbv  = $currentBV["left_10_total_bv"] + $deposit_amount;
          $new_lbv_10  = $currentBV["left_10_level_bv"] + $deposit_amount;
        } else {
          $new_lbv  = $currentBV["left_10_total_bv"];
          $new_lbv_10  = $currentBV["left_10_level_bv"];
        }
        $new_rbv_10  = $currentBV["right_10_level_bv"];
        $new_rbv = $currentBV["right_10_total_bv"];
      } else {

        $new_total_lbv = $currentBV["left_total_bv"];
        $new_left_bv = $currentBV["left_bv"];
        $new_total_rbv = $currentBV["right_total_bv"] + $deposit_amount;
        $new_right_bv = $currentBV["right_bv"] + $deposit_amount;
        if ($i <= 10) {
          $new_rbv = $currentBV["right_10_total_bv"] + $deposit_amount;
          $new_rbv_10  = $currentBV["right_10_level_bv"] + $deposit_amount;
        } else {
          $new_rbv = $currentBV["right_10_total_bv"];
          $new_rbv_10  = $currentBV["right_10_level_bv"];
        }
        $new_lbv_10  = $currentBV["left_10_level_bv"];
        $new_lbv = $currentBV["left_10_total_bv"];
      }

      MemberExtra::where('user_id', $posid)
        ->update([
          'left_10_total_bv' => $new_lbv,
          'left_total_bv'   => $new_total_lbv,
          'right_10_total_bv'        => $new_rbv,
          'right_total_bv'  => $new_total_rbv,
          'left_10_level_bv' => $new_lbv_10,
          'right_10_level_bv' => $new_rbv_10,
          'left_bv' => $new_left_bv,
          'right_bv' => $new_right_bv,
        ]);


      $i++;
      $id = $posid;
    } else {
      break;
    }
  } //while
  return 0;
}



function updateDepositPV($id, $pv_amount)
{

  //dd($pv_amount);
  while ($id != "" || $id != "0") {
    if (isMemberExists($id)) {
      // $posid = getParentId($id);
      $posid = 0;
      $head = MemberExtra::where('user_id', $id)->first();
      //$posid=getParentId($id);
      if (!empty($head)) {
        $posid = $head->parent_id;
      }
      if ($posid == "0")
        break;
      // $position=getPositionParent($id);
      $position = $head->position;

      $currentBV = MemberExtra::where('user_id', $posid)->first();
      //echo "<pre>";print_r($currentBV);exit;

      // $position = getPositionParent($id);

      //  echo $position;
      if ($position == "L") {
        $new_lbv  = $currentBV["left_pv"] + $pv_amount;
        $new_total_lbv = $currentBV["left_total_pv"] + $pv_amount;
        $new_rbv = $currentBV["right_pv"];
        $new_total_rbv = $currentBV["right_total_pv"];
      } else {
        $new_lbv = $currentBV["left_pv"];
        $new_total_lbv = $currentBV["left_total_pv"];
        $new_rbv = $currentBV["right_pv"] + $pv_amount;
        $new_total_rbv = $currentBV["right_total_pv"] + $pv_amount;
      }
      //dd($new_lbv, $posid);
      MemberExtra::where('user_id', $posid)
        ->update([
          'left_pv'         => $new_lbv,
          'left_total_pv'   => $new_total_lbv,
          'right_pv'        => $new_rbv,
          'right_total_pv'  => $new_total_rbv,
        ]);

      $id = $posid;
    } else {
      break;
    }
  } //while
  return 0;
}






function updatePair($id)
{
  while ($id != "" || $id != "0") {
    if (isMemberExists($id)) {

      $posid = 0;
      $head = MemberExtra::where('user_id', $id)->first();
      //$posid=getParentId($id);
      if (!empty($head)) {
        $posid = $head->parent_id;
      }
      if ($posid  == "0")
        break;


      $currentCount = MemberExtra::where('parent_id', $posid)->first();
      $count = MemberExtra::where('parent_id', $posid)->count();
      if ($count >= 2) {

        $new_pair = $currentCount->pair + 1;
        $new_total_pair = $currentCount->total_pair + 1;
        MemberExtra::where('user_id', $posid)
          ->update([
            'pair' => $new_pair,
            'total_pair' => $new_total_pair
          ]);
      }

      $id = $posid;
    } else {
      break;
    }
  }
  return 0;
}

function enableBinaryIncome($parent_id)
{
  $pair = User::where(['id' => $parent_id, 'status' => 1])->first();

  if (!empty($pair) && $pair->parent_id > 0) {
    //$pairCount=$pairs->count();
    $parent_id1 = $pair->parent_id;

    $check = MemberExtra::where(['user_id' => $parent_id1, 'is_binary_income' => 1])->count();
    if ($check == 0) {
      $parentChild = User::where(['parent_id' => $parent_id1, 'status' => 1])->count();
      if ($parentChild == 2) {
        MemberExtra::where('user_id', $parent_id1)->update(['is_binary_income' => 1]);
      }
    }
  }
}



if (! function_exists('getCountry')) {
  function getCountry()
  {    //->where('iso','IN')
    return DB::table('country')->orderBy('name', 'asc')->get();
  }
}
if (! function_exists('countryCode')) {
  function countryCode($iso)
  {
    $cname = "";
    $list = DB::table('country')->where('iso', $iso)->first();
    if (!empty($list)) {
      $cname = $list->phonecode;
    }
    return $cname;
  }
}
if (! function_exists('countryName')) {
  function countryName($iso = "")
  {
    $cname = "";
    $list = DB::table('country')->where('phonecode', $iso)->first();
    if (!empty($list)) {
      $cname = $list->name;
    }
    return $cname;
  }
}
if (! function_exists('general')) {
  function general()
  {
    return General::first();
  }
}

if (! function_exists('cms')) {
  function cms()
  {
    return Cms::first();
  }
}
function referral_id($username)
{
  $user = User::where('username', $username)->first();
  print_r($user);
  die;
}

function my_referral_link()
{
  return url('register/' . Auth::user()->wallet_address);
}


function my_referral_link_left()
{
  return url('register/' . Auth::user()->username . '/left');
}


function my_referral_link_right()
{
  return url('register/' . Auth::user()->username . '/right');
}
function my_profile_photo()
{
  return asset('public/uploads/user/' . Auth::user()->image);
}

function userPic($user_id)
{

  $user = User::find($user_id);
  if (empty($user->image)) {
    return asset('public/web_assets/user/user.png');
  } else {
    return asset('public/uploads/user/' . $user->image);
  }
}



function generate_username()
{
  // $round=Round::where('status',1)->first();
  $username_prefix = 'ER';
  //$username_prefix = substr($pre_name,0,4);
  // echo $username_prefix;die;
  $rand_no = rand(1111111, 9999999);
  /*$username_parts = array_filter(explode(" ", $username_prefix));
      $username_parts = array_slice($username_parts, 0, 8);
      $part1 = (!empty($username_parts[0]))?substr($username_parts[0], 0,18):"";
      $part2 = (!empty($username_parts[1]))?substr($username_parts[1], 0,15):"";
      $part3 = ($rand_no)?rand(0, $rand_no):"";*/
  //$username = $part1. str_shuffle($part2). $part3;
  $username = $username_prefix . $rand_no;
  // Check if username is already exist
  $user = User::where('username', $username)->first();
  if (isset($user['username'])) {
    generate_username();
  } else {
    return $username;
  }
}



function generate_global_id()
{
  $username_prefix = 'FV' . date('Y');
  $rand_no = 200000;
  $username_parts = array_filter(explode(" ", $username_prefix));
  $username_parts = array_slice($username_parts, 0, 8);
  $part1 = (!empty($username_parts[0])) ? substr($username_parts[0], 0, 18) : "";
  $part2 = (!empty($username_parts[1])) ? substr($username_parts[1], 0, 15) : "";
  $part3 = ($rand_no) ? rand(0, $rand_no) : "";
  $username = $part1 . str_shuffle($part2) . $part3;
  // Check if username is already exist
  $user = UserGlobalTeam::where('global_id', $username)->first();
  if (isset($user['global_id'])) {
    $this->generate_global_id();
  } else {
    return $username;
  }
}
function generate_luckydraw_id()
{
  $username_prefix = 'FV' . date('Y m d');
  $rand_no = 200000;
  $username_parts = array_filter(explode(" ", $username_prefix));
  $username_parts = array_slice($username_parts, 0, 8);
  $part1 = (!empty($username_parts[0])) ? substr($username_parts[0], 0, 18) : "";
  $part2 = (!empty($username_parts[1])) ? substr($username_parts[1], 0, 15) : "";
  $part3 = ($rand_no) ? rand(0, $rand_no) : "";
  $username = $part1 . str_shuffle($part2) . $part3;
  // Check if username is already exist
  $user = LuckyDrawParticipate::where('game_id', $username)->first();
  if (isset($user['game_id'])) {
    $this->generate_luckydraw_id();
  } else {
    return $username;
  }
}


function update_team_business($user_id, $amount)
{
  $user = User::where('id', $user_id)->first();
  if (!empty($user)) {
    $referral_id = $user->referral_id;
    if ($user_id != 1) {
      $team_business = $user->team_business + $amount;
      $self_team_total_business = $user->self_team_total_business + $amount;

      $data = array('team_business' => $team_business, 'self_team_total_business' => $self_team_total_business);
      $q = User::where(['id' => $user_id])->update($data);
      update_team_business($referral_id, $amount);
    }
  }
  return;
}


function update_team_investment_business($user_id, $amount)
{
  $user = User::where('id', $user_id)->first();
  if (!empty($user)) {
    $referral_id = $user->referral_id;
    if ($user_id != 1) {
      $team_business = $user->team_investment_business + $amount;
      $data = array('team_investment_business' => $team_business);
      $q = User::where(['id' => $user_id])->update($data);
      update_team_business($referral_id, $amount);
    }
  }
  return;
}


function update_team_bv($user_id, $amount)
{
  $user = User::where('id', $user_id)->first();
  if (!empty($user)) {
    $referral_id = $user->referral_id;
    if ($user_id != 1) {
      $team_business = $user->team_bv + $amount;
      $data = array('team_bv' => $team_business);
      $q = User::where(['id' => $user_id])->update($data);
      update_team_bv($referral_id, $amount);
    }
  }
  return;
}


function update_remove_team_business($user_id, $amount)
{
  $user = User::where('id', $user_id)->first();
  if (!empty($user)) {
    $referral_id = $user->referral_id;
    if ($user_id != 1) {
      $team_business = $user->team_business - $amount;
      $data = array('team_business' => $team_business);
      $q = User::where(['id' => $user_id])->update($data);
      update_remove_team_business($referral_id, $amount);
    }
  }
  return;
}
function isActivePackage($user_id)
{
  $status = 'no';
  $list = LendingLog::where('user_id', $user_id)->where('status', 1)->get();
  if ($list->count() > 0) {
    $status = 'yes';
  }
  return $status;
}
function userDailyCapping($user_id)
{
  $capping = LendingLog::where(['user_id' => $user_id, 'status' => 1])->sum('capping');
  return $capping;
}
function userDailyEarning($user_id)
{
  $t1 = Income::where(['user_id' => $user_id])->whereIn('type', ['B'])->whereDate('created_at', date('Y-m-d'))->sum('amount');
  $t2 = 0; //TokenTransaction::where(['user_id'=>$user_id])->whereDate('created_at',date('Y-m-d'))->sum('amount');  
  $t3 = 0; //RoiTransaction::where(['user_id'=>$user_id])->whereDate('created_at',date('Y-m-d'))->sum('amount');

  $total = $t1 + $t2 + $t3;
  return $total;
}



function userBinaryCapping($user_id)
{
  $capping1 = LendingLog::where(['user_id' => $user_id, 'status' => 1])->orderBy('id', 'desc')->first();
  if (!empty($capping1)) {
    return $capping1->capping;
  } else {
    return 0;
  }
}
function userBinaryEarning($user_id)
{
  $cday = date('d');
  if ($cday >= 1 && $cday <= 15) {

    //$aspected_date=Carbon::now()->addMonths(1);
    $start_date = date('Y-m-01');
    $end_date = date('Y-m-15');
  } elseif ($cday >= 16 && $cday <= 31) {

    //echo $last_day= date("Y-m-t");
    $start_date = date('Y-m-16');
    $end_date = date("Y-m-t");
  }
  //echo "$start_date , $end_date";die;
  $t1 = Income::where(['user_id' => $user_id])->whereIn('type', ['B'])
    ->whereDate('created_at', '>=', $start_date)
    ->whereDate('created_at', '<=', $end_date)
    ->sum('pv');
  $total = $t1;

  //echo $total;
  return $total;
}



function userTodayBinaryEarning($user_id)
{
  $cdate = Carbon::today()->toDateString();
  $t1 = Income::where(['user_id' => $user_id])->whereIn('type', ['B'])
    ->whereDate('created_at', $cdate)
    ->sum('amount');
  $total = $t1;

  //echo $total;
  return $total;
}

function getLevelCommission($id)
{
  $per = 0;
  $co = LevelCommission::where('id', $id)->where('status', 1)->first();
  if (!empty($co)) {
    $per = $co->commission;
  }
  return $per;
}
function getLevelRoyaltyCommission($id)
{
  $per = 0;
  $co = LevelCommission::where('id', $id)->where('status', 1)->first();
  if (!empty($co)) {
    $per = $co->roi_royalty_bonus;
  }
  return $per;
}
function getRequiredDirectReferrals($id)
{
  $per = 0;
  $co = LevelCommission::where('id', $id)->where('status', 1)->first();
  if (!empty($co)) {
    $per = $co->direct_referrals;
  }
  return $per;
}

function getRequiredRequiredBusiness($id)
{
  $per = 0;
  $co = LevelCommission::where('id', $id)->where('status', 1)->first();
  if (!empty($co)) {
    $per = $co->total_sale;
  }
  return $per;
}
function get_rank_info($id)
{
  $rank = array();
  $co = LevelCommission::where('id', $id)->where('status', 1)->first();
  if (!empty($co)) {
    $rank = $co;
  }
  return $rank;
}
function earningByLevel($user_id, $level)
{
  $total = 0;
  $sum_amount = Income::where(['user_id' => $user_id, 'type' => 'Level', 'level' => $level])->sum('amount');
  if (!empty($sum_amount)) {
    $total = $sum_amount;
  }
  return $total;
}
function getLevelWiseActiveReferrals($user_id)
{
  $list = array();
  $users = User::where('referral_id', $user_id)->where('self_business', '>', 0)->get();
  if ($users->count() > 0) {
    foreach ($users as $user) {
      $list[] = $user->id;
    }
  }
  return $list;
}
function getAllReferrals($users)
{
  $list = array();
  foreach ($users as $user_id) {
    $mylist = getLevelWiseActiveReferrals($user_id);
    if (count($mylist) > 0) {
      foreach ($mylist as $user) {
        $list[] = $user;
      }
    }
  }
  return $list;
}
function getLevelWiseStaking($users)
{
  $total_share = 0;
  if (count($users) > 0) {
    foreach ($users as $user_id) {
      $stake_sum = LendingLog::where('user_id', $user_id)->sum('staking_coin');
      $total_share += $stake_sum;
    }
  }
  return $total_share;
}

$upline_ids = array();
function getMatchedUplines($user_id)
{
  global $upline_ids;
  $member = MemberExtra::where('user_id', $user_id)->first();
  if (!empty($member)) {
    if ($member->left_pv > 0 && $member->right_pv > 0) {
      $upline_ids[] = $member->user_id;
    }

    if ($member->parent_id > 1) {
      getMatchedUplines($member->parent_id);
    }
  }

  return $upline_ids;
}
// $uplines=(getMatchedUplines($data->user_id));
//   unset($GLOBALS['upline_ids']);
//  $total_uplines=count($uplines);





function distributeReferralCommission($referral_id, $from_id, $purchase_id, $referral_bonus,$transaction_hash)
{


  $user = User::where(['id' => $referral_id])->first();
  //$log=LendingLog::where('user_id',$referral_id)->latest()->first();    //old

  // $log=LendingLog::where('user_id',$referral_id)->where('package_id',LendingLog::where('user_id', $referral_id)->max('package_id'))->orderBy('id','desc')->first(); //new
  // $max_perc=Package::max('referral_bonus'); 

  if (!empty($user)) {
    //  $admin_income=2;
    //  $admin_id=1;
    $amount = $referral_bonus;
    $from_user = getUserFullName($from_id);
    $exist = Income::where(['user_id' => $referral_id, 'from_id' => $from_id, 'type' => 'R', 'purchase_id' => $purchase_id])->first();
    if (empty($exist) &&  isActiveAccount($user->id) == 1 && $user->is_block == 'no') {
      // capping start

      $userWallet = UserWallet::where('user_id', $user->id)->first();

      if (($userWallet->total_earning + $amount) > $userWallet->capping) {
        $amount = $userWallet->capping - $userWallet->total_earning;
        $admin_recieved = $referral_bonus - $amount;
        $trans_id = 'ROI' . rand();
        Transaction::create([
          'user_id' => $user->id,
          'trans_id' => $trans_id,
          'description' => 'Capping Completed during daily refferal income generation',
          'amount' => $amount,
          'receivable_amount' => $referral_bonus,
          'admin_recieved' => $admin_recieved,
          'type' => '_R',
        ]);
      }

      if ($amount > 0 && $referral_id != 1) {
        $data = [
          'user_id' => $referral_id,
          'from_id' => $from_id,
          'amount'  => $amount,
          'description' => 'Direct Income received',
          'type' => 'R',
          'level' => 1,
          'purchase_id' => $purchase_id,
          'transaction_hash'=>$transaction_hash
        ];
        $store = Income::create($data);
        if ($store) {
          $userWallet = UserWallet::where('user_id', $referral_id)->first();
          $new_balance = $userWallet->referral_wallet  = $userWallet->referral_wallet + $amount;
          //  $new_balance=$userWallet->withdrawl_wallet  = $userWallet->withdrawl_wallet + $amount;
          $new_balance = $userWallet->total_earning  = $userWallet->total_earning + $amount;
          $userWallet->save();
          $trans_id = 'REF' . rand();
          Transaction::create([
            'user_id' => $referral_id,
            'trans_id' => $trans_id,
            'description' => 'Direct Income received',
            'amount' => $amount,
            'new_balance' => $new_balance,
            'type' => 'R',
            'income_id' => $store->id
          ]);

          // $message='You have received  '.general()->symbol.$amount.' as referral bonus from  <b>'.$from_user.'</b> investment in package.';
          //$user_name=$user->first_name.' '.$user->last_name;
          //send_email($user['email'], 'Referral Bonus Received ', $user_name, $message); 
        }
      }
    }
  }
}

function gap_referral_income_send($user_id, $referral_id, $current_package_id, $from_id, $price, $purchase_id, $left_perc, $old_perc)
{
  $user = User::where(['id' => $referral_id])->first();
  $log = LendingLog::where('user_id', $referral_id)->latest()->first();
  if (!empty($user)) {
    $left_perc1 = $left_perc;
    $perc = $old_perc;
    $package_id = $current_package_id;
    if (!empty($log) && $log->package_id > $current_package_id) {
      $perc = $log->referral_bonus;
      $new_perc = $perc - $old_perc;
      $package_id = $log->package_id;

      if ($left_perc >= $new_perc) {
        $left_perc1 = $left_perc - $new_perc;
        $amount = $price * $new_perc / 100;
        $from_user = getUserFullName($from_id);
        //echo "$referral_id -- $new_perc <br>";
        $eCount = Income::where(['user_id' => $referral_id, 'from_id' => $from_id, 'type' => 'R', 'purchase_id' => $purchase_id])->count();
        if ($eCount == 0) {
          //echo "$referral_id -- $new_perc <br>";               
          // capping start
          if ($amount > 0 && $referral_id != 1  &&  isActiveAccount($user->id) == 1) {
            $data = [
              'user_id' => $referral_id,
              'uid'     => $user_id,
              'from_id' => $from_id,
              'amount'  => $amount,
              'tds'     => $new_perc,
              'pv'      => $price,
              'description' => 'Personal bonus received',
              'type' => 'R',
              'level' => 1,
              'purchase_id' => $purchase_id
            ];
            $store = Income::create($data);
            if ($store) {
              $userWallet = UserWallet::where('user_id', $referral_id)->first();
              $new_balance = $userWallet->referral_wallet  = $userWallet->referral_wallet + $amount;
              $new_balance = $userWallet->balance  = $userWallet->balance + $amount;
              $userWallet->save();

              $trans_id = 'PB' . rand();
              Transaction::create([
                'user_id' => $referral_id,
                'trans_id' => $trans_id,
                'description' => 'Personal bonus received',
                'amount' => $amount,
                'new_balance' => $new_balance,
                'type' => 'R',
                'income_id' => $store->id
              ]);

              $ref_user = User::where('id', $referral_id)->first();
              if (!empty($ref_user) && !empty($ref_user->referral_id)) {
                distribute_user_level_income($ref_user->referral_id, $from_id, $amount, $store->id, 0);
              }
            }
          }
        }
      }
    } // pack check


    if ($left_perc1 > 0) {
      if (!empty($user->referral_id)) {
        gap_referral_income_send($user->id, $user->referral_id, $package_id, $from_id, $price, $purchase_id, $left_perc1, $perc);
      }
    }
  }
}










function distributeReferralCommissionBV($referral_id, $from_id, $price, $purchase_id)
{

  $max_perc = Rank::max('direct_bonus');
  $user = User::where(['id' => $referral_id])->where('rank_id', '>', 0)->first();
  if (!empty($user)) {
    $rank = Rank::find($user->rank_id);

    if (!empty($rank)) {

      $perc = $rank->direct_bonus;
      $left_perc = $max_perc - $perc;
      $amount = $price * $perc / 100;
      $from_user = getUserFullName($from_id);
      $eCount = Income::where(['user_id' => $referral_id, 'from_id' => $from_id, 'type' => 'RR', 'purchase_id' => $purchase_id])->count();
      if ($eCount == 0) {

        if ($amount > 0 && $referral_id != 1  &&  isActiveAccount($user->id) == 1) {
          $data = [
            'user_id' => $referral_id,
            'from_id' => $from_id,
            'amount'  => $amount,
            'tds'     => $perc,
            'pv'      => $price,
            'description' => 'Personal bonus received',
            'type' => 'RR',
            'level' => 1,
            'purchase_id' => $purchase_id
          ];
          $store = Income::create($data);
          if ($store) {
            $userWallet = UserWallet::where('user_id', $referral_id)->first();
            $new_balance = $userWallet->referral_wallet  = $userWallet->referral_wallet + $amount;
            $new_balance = $userWallet->balance  = $userWallet->balance + $amount;
            $userWallet->save();

            $trans_id = 'PB' . rand();
            Transaction::create([
              'user_id' => $referral_id,
              'trans_id' => $trans_id,
              'description' => 'Personal bonus received',
              'amount' => $amount,
              'new_balance' => $new_balance,
              'type' => 'RR',
              'income_id' => $store->id
            ]);

            $ref_user = User::where('id', $referral_id)->first();
            if (!empty($ref_user) && !empty($ref_user->referral_id)) {
              distribute_user_level_incomeBV($ref_user->referral_id, $from_id, $amount, $store->id, 0);
            }
          }
        }
      }

      if ($left_perc > 0) {
        if (!empty($user->referral_id)) {
          gap_referral_income_send_bv($user->id, $user->referral_id, $user->rank_id, $from_id, $price, $purchase_id, $left_perc, $perc);
        }
      }
    }
  }
}



function gap_referral_income_send_bv($user_id, $referral_id, $current_rank_id, $from_id, $price, $purchase_id, $left_perc, $old_perc)
{
  $user = User::where(['id' => $referral_id])->where('rank_id', '>', 0)->first();
  if (!empty($user)) {
    $left_perc1 = $left_perc;
    $perc = $old_perc;
    $rank_id = $current_rank_id;
    if ($user->rank_id > $current_rank_id) {
      $rank = Rank::find($user->rank_id);
      if (!empty($rank)) {
        $rank_id = $rank->id;
        $perc = $rank->direct_bonus;
        $new_perc = $perc - $old_perc;
        if ($left_perc >= $new_perc) {
          $left_perc1 = $left_perc - $new_perc;
          $amount = $price * $new_perc / 100;
          $from_user = getUserFullName($from_id);
          $eCount = Income::where(['user_id' => $referral_id, 'from_id' => $from_id, 'type' => 'RR', 'purchase_id' => $purchase_id])->count();
          if ($eCount == 0) {
            if ($amount > 0 && $referral_id != 1  &&  isActiveAccount($user->id) == 1) {
              $data = [
                'user_id' => $referral_id,
                'uid'     => $user_id,
                'from_id' => $from_id,
                'amount'  => $amount,
                'tds'     => $new_perc,
                'pv'      => $price,
                'description' => 'Personal bonus received',
                'type' => 'RR',
                'level' => 1,
                'purchase_id' => $purchase_id
              ];
              $store = Income::create($data);
              if ($store) {
                $userWallet = UserWallet::where('user_id', $referral_id)->first();
                $new_balance = $userWallet->referral_wallet  = $userWallet->referral_wallet + $amount;
                $new_balance = $userWallet->balance  = $userWallet->balance + $amount;
                $userWallet->save();

                $trans_id = 'PB' . rand();
                Transaction::create([
                  'user_id' => $referral_id,
                  'trans_id' => $trans_id,
                  'description' => 'Personal bonus received',
                  'amount' => $amount,
                  'new_balance' => $new_balance,
                  'type' => 'RR',
                  'income_id' => $store->id
                ]);


                $ref_user = User::where('id', $referral_id)->first();
                if (!empty($ref_user) && !empty($ref_user->referral_id)) {
                  distribute_user_level_incomeBV($ref_user->referral_id, $from_id, $amount, $store->id, 0);
                }
              }
            }
          }
        }
      }
    }


    if ($left_perc1 > 0) {
      if (!empty($user->referral_id)) {
        gap_referral_income_send_bv($user->id, $user->referral_id, $rank_id, $from_id, $price, $purchase_id, $left_perc1, $perc);
      }
    }
  }
}







function distribute_user_level_income($referral_id, $user_id, $amount, $purchase_id, $i, $payment_method)
{

  $cdate = Carbon::today();
  $user = User::where('id', $referral_id)->first();
  if (!empty($user)) {

    $referral_id1 = $user->referral_id;

    $pay_amount = 0;
    $level = $i + 1;

    $level_setting = LevelCommission::where('id', $level)->first();

    if (!empty($level_setting)) {

      $lper = $level_setting->commission;
      // $tdirect=$level_setting->direct_referrals;

      $pay_amount = ($amount * $lper) / 100;

      //  $direct_referrals=User::where('referral_id',$referral_id)->where('status',1)->count();




      //  dd($pay_amount);

      if ($pay_amount > 0  && $referral_id != 1) {
        $exist = Income::where(['user_id' => $referral_id, 'type' => 'Level', 'from_id' => $user_id, 'level' => $level, 'purchase_id' => $purchase_id])->whereDate('created_at', $cdate)->count();

        // $staking=InvestLog::where(['user_id'=>$referral_id])->first();

        if ($exist == 0 && isActiveAccount($user->id) == 1) {



          $first_day_of_last_month =  date('Y-m-d', strtotime('first day of last month'));
          if (LendingLog::where('user_id', $referral_id)->whereDate('created_at', '>=', $first_day_of_last_month)->exists()) {   //condition for monthly  buy 


            if ($payment_method == 'transaction_pin') {
              $wallet = 'deposit_wallet';
            } else {
              $wallet = 'withdrawl_wallet';
            }
            $data = [
              'user_id' => $referral_id,
              'from_id' => $user_id,
              'amount' => $pay_amount,
              'net_amount' => $amount,
              'description' => 'Level bonus received',
              'type' => 'Level',
              'level' => $level,
              'purchase_id' => $purchase_id,
              'wallet' => $wallet
            ];
            $save = Income::create($data);
            if ($save) {
              //create transaction history      
              $userWallet = UserWallet::where('user_id', $referral_id)->first();
              $new_balance = $userWallet->level_wallet  += $pay_amount;
              if ($payment_method == 'transaction_pin') {
                $new_balance = $userWallet->deposit_wallet  += $pay_amount;
              } else {
                $new_balance = $userWallet->withdrawl_wallet  += $pay_amount;
              }
              $userWallet->total_earning  += $pay_amount;
              $userWallet->save();


              $trans_id = 'LB' . rand();
              Transaction::create([
                'user_id' => $referral_id,
                'trans_id' => $trans_id,
                'description' => 'Level Bonus received',
                'amount' => $pay_amount,
                'new_balance' => $new_balance,
                'type' => 'Level',
                'income_id' => $save->id,
                'wallet' => $wallet
              ]);
              /*
                       $user_name=$user->first_name.' '.$user->last_name;
                       $message='You have received  '.general()->symbol.$pay_amount.' as flat from his downline.';   
                       send_email($user['email'], 'Flat Income Received ', $user_name, $message); 
                       */
            }
          }

          //condition for monthly  buy end 

        }
      }


      $i += 1;
      distribute_user_level_income($referral_id1, $user_id, $amount, $purchase_id, $i, $payment_method);
    } // level setting

  }
  return true;
}


function distribute_performance_income($referral_id, $user_id, $amount, $purchase_id, $already_distributed_commission = 0)
{

  $cdate = Carbon::today();
  $user = User::where('id', $referral_id)->where('id', '<>', 1)->first();
  if (!empty($user)) {

    $referral_id1 = $user->referral_id;

    $pay_amount = 0;



    $level_setting = PerformanceCommission::where('id', $user->package_id)->first();

    if (!empty($level_setting)) {


      $lper = $level_setting->commission - $already_distributed_commission;

      if ($lper > 0) {
        $legs_required = $level_setting->minimum_legs;

        $pay_amount = ($amount * $lper) / 100;

        $direct_referrals = User::where('referral_id', $referral_id)->where('status', 1)->count();




        //  dd($pay_amount);

        if ($pay_amount > 0  && $referral_id != 1  && $direct_referrals >= $legs_required  && $user->team_business >= $level_setting->team_business) {

          $each_leg_condition = User::where('referral_id', $referral_id)->where('status', 1)->where('self_team_total_business', '>=', $level_setting->each_leg_business)->count();
          if (($each_leg_condition >= 2)  || ($user->self_business >= $level_setting->self_business)) {

            $exist = Income::where(['user_id' => $referral_id, 'type' => 'performance', 'from_id' => $user_id, 'level' => $user->package_id, 'purchase_id' => $purchase_id])->whereDate('created_at', $cdate)->count();

            // $staking=InvestLog::where(['user_id'=>$referral_id])->first();

            if ($exist == 0 && isActiveAccount($user->id) == 1) {

              $first_day_of_last_month =  date('Y-m-d', strtotime('first day of last month'));
              if (LendingLog::where('user_id', $referral_id)->whereDate('created_at', '>=', $first_day_of_last_month)->exists()) {   //condition for monthly  buy check


                $data = [
                  'user_id' => $referral_id,
                  'from_id' => $user_id,
                  'amount' => $pay_amount,
                  'net_amount' => $amount,
                  'description' => 'Performance Bonus received',
                  'type' => 'performance',
                  'level' => $user->package_id,
                  'purchase_id' => $purchase_id,
                ];
                $save = Income::create($data);
                if ($save) {
                  //create transaction history      
                  $userWallet = UserWallet::where('user_id', $referral_id)->first();
                  $new_balance = $userWallet->performance_wallet  += $pay_amount;
                  $new_balance = $userWallet->withdrawl_wallet  += $pay_amount;
                  $userWallet->total_earning  += $pay_amount;
                  $userWallet->save();


                  $trans_id = 'LB' . rand();
                  Transaction::create([
                    'user_id' => $referral_id,
                    'trans_id' => $trans_id,
                    'description' => 'Performance Bonus received',
                    'amount' => $pay_amount,
                    'new_balance' => $new_balance,
                    'type' => 'performance',
                    'income_id' => $save->id,
                  ]);


                  $already_distributed_commission = $level_setting->commission;

                  /*
                       $user_name=$user->first_name.' '.$user->last_name;
                       $message='You have received  '.general()->symbol.$pay_amount.' as flat from his downline.';   
                       send_email($user['email'], 'Flat Income Received ', $user_name, $message); 
                       */
                }
              }   //condition for monthly  buy check end 




            }
          }  //each leg or self end 

        }
      } //$lper>0 end

      distribute_performance_income($referral_id1, $user_id, $amount, $purchase_id, $already_distributed_commission);
    } // level setting

  }
  return true;
}




function distribute_user_level_incomeBV($referral_id, $user_id, $amount, $purchase_id, $i)
{
  $user = User::where('id', $referral_id)->first();
  if (!empty($user)) {
    $rank = Rank::where('id', $user->rank_id)->first();
    $referral_id1 = $user->referral_id;
    $pay_amount = 0;
    $level = $i + 1;

    if (!empty($rank)) {
      //echo $log->level_per_bonus;die;
      $lper = json_decode($rank->level_per);

      if (!empty($lper[$i])) {
        $perc = $lper[$i];
      } else {
        $perc = 0;
      }
      $pay_amount = $amount * $perc / 100;

      if ($pay_amount > 0 && $referral_id != 1) {
        $exist = Income::where(['user_id' => $referral_id, 'type' => 'RLevel', 'from_id' => $user_id, 'level' => $level, 'purchase_id' => $purchase_id])
          ->first();
        if (empty($exist) &&  isActiveAccount($user->id) == 1) {

          $data = [
            'user_id' => $referral_id,
            'from_id' => $user_id,
            'amount' => $pay_amount,
            'pv' => $amount,
            'tds' => $perc,
            'description' => 'Matching  bonus received from level-' . $level,
            'type' => 'RLevel',
            'level' => $level,
            'purchase_id' => $purchase_id,
          ];
          $save = Income::create($data);
          if ($save) {
            //create transaction history      
            $userWallet = UserWallet::where('user_id', $referral_id)->first();
            $userWallet->matching_bonus  += $pay_amount;
            $new_balance = $userWallet->balance  += $pay_amount;
            $userWallet->save();

            $trans_id = 'MB' . rand();
            Transaction::create([
              'user_id' => $referral_id,
              'trans_id' => $trans_id,
              'description' => 'Matching  bonus received from level-' . $level,
              'amount' => $pay_amount,
              'new_balance' => $new_balance,
              'type' => 'RLevel',
              'income_id' => $save->id,
            ]);
            // $user_name=$user->first_name.' '.$user->last_name;
            // $message='You have received  '.general()->symbol.$pay_amount.' as level bonus from his downline.';   
            //  send_email($user['email'], 'Level bonus Received ', $user_name, $message); 
          }
        }
      }
    }
    $i += 1;
    distribute_user_level_incomeBV($referral_id1, $user_id, $amount, $purchase_id, $i);
  }
  return true;
}






function distribute_user_reward_income($referral_id, $user_id, $amount, $purchase_id, $i)
{
  $user = User::where('id', $referral_id)->first();
  if (!empty($user)) {

    $direct_referrals = User::where(['referral_id' => $referral_id, 'status' => 1])->count();
    $referral_id1 = $user->referral_id;
    $pay_amount = 0;
    $level = $i + 1;
    $lper = getLevelCommission($level);
    $pay_amount = ($amount * $lper) / 100;
    //&& $user->self_business>0 


    $required_direct_referrals = getRequiredDirectReferrals($level);
    // && $direct_referrals >= $required_direct_referrals
    if ($pay_amount > 0) {
      if (!empty($user) && $referral_id != 1) {
        $exist = Income::where(['user_id' => $referral_id, 'type' => 'Reward', 'from_id' => $user_id, 'level' => $level, 'purchase_id' => $purchase_id])
          ->first();
        if (empty($exist) && $user->status == 1) {
          $user = User::where(['id' => $referral_id])->first();
          $data = [
            'user_id' => $referral_id,
            'from_id' => $user_id,
            'amount' => $pay_amount,
            'description' => 'Reward  bonus received from level-' . $level,
            'type' => 'Reward',
            'level' => $level,
            'purchase_id' => $purchase_id,
          ];
          $save = Income::create($data);
          if ($save) {
            //create transaction history      
            $userWallet = UserWallet::where('user_id', $referral_id)->first();
            $new_balance = $userWallet->reward_wallet  = $userWallet->reward_wallet + $pay_amount;
            $userWallet->save();

            $trans_id = 'RWD' . rand();
            Transaction::create([
              'user_id' => $referral_id,
              'trans_id' => $trans_id,
              'description' => 'Reward  bonus received from level-' . $level . ' #ID' . '-' . $trans_id,
              'amount' => $pay_amount,
              'new_balance' => $new_balance,
              'type' => 'Reward',
              'income_id' => $save->id,
            ]);
            $user_name = $user->first_name . ' ' . $user->last_name;
            $message = 'You have received  ' . general()->symbol . $pay_amount . ' as reward bonus from his downline.';
            //  send_email($user['email'], 'Level bonus Received ', $user_name, $message); 
          }
        } else {

          /*
                 $userWallet = UserWallet::where('user_id',1)->first();
                   $new_balance=$userWallet->balance  = $userWallet->balance + $pay_amount;
                   $userWallet->save();  

                    $trans_id='REF'.rand();
                    Transaction::create([
                      'user_id' => 1,
                      'trans_id'=> $trans_id ,      
                      'description' =>'Missing level  bonus received from level-'.$level.' #ID'.'-'.$trans_id,
                      'amount' => $pay_amount,
                      'new_balance' => $new_balance,
                      'type' => 'MissingLevel',
                      'uid' => $user_id,
                      'income_id' => $purchase_id,
                    ]); */
        }
      }
    }
    $i += 1;
    distribute_user_reward_income($referral_id1, $user_id, $amount, $purchase_id, $i);
  }
  return true;
}



function distribute_remove_user_level_income($referral_id, $user_id, $amount, $i)
{
  $user = User::where('id', $referral_id)->first();
  $direct_referrals = User::where('referral_id', $referral_id)->count();
  if (!empty($user)) {
    if (!empty($referral_id)) {
      $referral_id1 = $user->referral_id;
      $team_business = $user->team_business;
      $pay_amount = 0;
      $level = $i + 1;
      $lper = getLevelCommission($level);
      $pay_amount = ($amount * $lper) / 100;
      $required_direct_referrals = getRequiredDirectReferrals($level);
      if ($pay_amount > 0 && $direct_referrals >= $required_direct_referrals) {
        if (!empty($user) && $referral_id != 1) {
          $user = User::where(['id' => $referral_id])->first();
          $data = [
            'user_id' => $referral_id,
            'from_id' => $user_id,
            'amount' => $pay_amount,
            'description' => 'Level income reward received from level-' . $level,
            'type' => 'Level'
          ];
          $save = Income::create($data);
          if ($save) {
            //create transaction history      
            $new_balance = $user->balance = $user->balance;
            $user->save();
            $trans_id = 'LBL' . rand();
            Transaction::create([
              'user_id' => $referral_id,
              'trans_id' => $trans_id,
              'description' => 'Level income reward received from level-' . $level . ' #ID' . '-' . $trans_id,
              'amount' => $pay_amount,
              'new_balance' => $new_balance,
              'type' => 'Level',
              'income_id' => $save->id,
            ]);
            $user_name = $user->first_name . ' ' . $user->last_name;
            $message = 'You have received  ' . general()->symbol . $pay_amount . ' as level income from his downline.';
            send_email($user['email'], 'Level Income Received ', $user_name, $message);
          }
        }
      }
      $i += 1;
      distribute_remove_user_level_income($referral_id1, $user_id, $amount, $i);
    }
  }
  return true;
}
if (! function_exists('countryDetail')) {
  function countryDetail($iso = "")
  {
    $list = DB::table('country')->where('iso', $iso)->first();
    if (empty($list)) {
      return;
    } else {
      return $list;
    }
  }
}
if (! function_exists('getFaqCtg')) {
  function getFaqCtg($id)
  {
    $list = FaqCategory::where('id', $id)->first();
    if (empty($list)) {
      return;
    } else {
      return $list;
    }
  }
}
if (! function_exists('getFaq')) {
  function getFaq($id)
  {
    $list = Faq::where('ctg', $id)->orderBy('id', "desc")->get();
    if (empty($list)) {
      return;
    } else {
      return $list;
    }
  }
}
function generateGlobalIncome()
{
  $users = User::whereNotIn('id', [1])->orderBy('id', 'asc')->get();
  $general = General::first();
  if ($users->count() > 40) {
    foreach ($users as $user) {
      $package_id = $user->package_id;
      $pack = Package::where('id', $package_id)->first();
      $global_limit = $pack->global_income;
      $uplines = User::whereNotIn('id', [1])->where('id', '<', $user->id)->orderBy('id', 'desc')->limit(20)->get();
      $downlines = User::whereNotIn('id', [1])->where('id', '>', $user->id)->orderBy('id', 'asc')->limit(20)->get();
      if ($uplines->count() >= 20  && $downlines->count() >= 20) {
        $i = $j = 1;
        //  echo '<br><br> qualifier-'. $user->id.'('.gusername($user->id).')-->'. $uplines->count().' >=< '. $downlines->count().'<br><br>';
        // $bonus_income=getGlobalBonus($uplines,$downlines);
        foreach ($uplines as $up) {
          if ($i <= $global_limit) {
            $income = Income::where('user_id', $up->id)
              ->whereDate('created_at', Carbon::today())
              ->whereIn('type', ['level', 'B'])->sum('amount');
            $bonus_income = globalBonus($income);
            //    echo $user->id." (".gusername($user->id).") upline ".$up->id."(".gusername($up->id).")--".$i.'=>'.$bonus_income.'<br>';
            if ($bonus_income > 0) {
              //echo  $up->id.'=>'.$bonus_income.'<br>';   
              if ($user->package_id != 5) {
                update_global_income($user->id, $up->id, $bonus_income, $income, 'up');
              } else {
                $uid = 1;
                update_global_income($uid, $up->id, $bonus_income, $income, 'up');
              }
            }
            $i++;
          }
        }
        foreach ($downlines as $down) {
          if ($j <= $global_limit) {
            $income = Income::where('user_id', $down->id)
              ->whereDate('created_at', Carbon::today())
              ->whereIn('type', ['level', 'B'])->sum('amount');
            $bonus_income = globalBonus($income);
            //   echo $user->id." downline ".$down->id.'-'.$j.'=>'.$bonus_income.'->'.$income.'<br>';
            if ($bonus_income > 0) {
              if ($user->package_id != 5) {
                update_global_income($user->id, $down->id, $bonus_income, $income, 'down');
              } else {
                $uid = 1;
                update_global_income($uid, $down->id, $bonus_income, $income, 'down');
              }
            }
            $j++;
          }
        }
      }
    }
  }
}


function getGlobalBonus($uplines, $downlines)
{
  $up_income = $down_income = 0;
  foreach ($uplines as $up) {
    $income = Income::where('user_id', $up->id)
      ->whereDate('created_at', Carbon::today())
      ->whereIn('type', ['level', 'B'])->sum('amount');
    $up_income += $income;
  }
  foreach ($downlines as $down) {
    $income1 = Income::where('user_id', $down->id)
      ->whereDate('created_at', Carbon::today())
      ->whereIn('type', ['level', 'B'])->sum('amount');
    $down_income += $income1;
  }
  $total = $up_income + $down_income;
  return globalBonus($total);
}
function globalBonus($income)
{
  $bonus = 0;
  $amount = $income * 5 / 100;
  $per_user_amount = $amount / 40;
  if ($per_user_amount > 0) {
    $bonus = round($per_user_amount, 2);
  }
  return $bonus;
}

function update_global_income($user_id, $from_id, $bonus, $payout_amount, $level)
{
  $general = General::first();
  $tds = $bonus * $general->tds / 100;
  $service_charge = $bonus * $general->service_charge / 100;
  $net_amount = $bonus - ($tds + $service_charge);
  $user = User::whereId($user_id)->first();
  $newbal = $user->balance + $net_amount;
  $user->balance   = $newbal;
  if ($user->save()) {
    Transaction::create([
      'user_id' => $user_id,
      'trans_id' => rand(),
      'time' => Carbon::now(),
      'description' => 'Global bonus recieved',
      'amount' => $bonus,
      'new_balance' => $newbal,
      'type' => 5,
      'payout_type' => 1,
      'charge' => 0
    ]);
    Income::create([
      'user_id' => $user_id,
      'from_id' => $from_id,
      'level' => $level,
      'amount' => $bonus,
      'tds' => $tds,
      'service_charge' => $service_charge,
      'net_amount' => $net_amount,
      'payout_amount' => round($payout_amount, 2),
      'description' => 'Global bonus recieved',
      'type' => 'global'
    ]);
  }
  return;
}


function checkisFirst($user_id)
{
  $check = Income::where(['user_id' => $user_id, 'type' => 'B'])->first();

  if (empty($check)) {
    return false;
  } else {
    return true;
  }
}

function getBonusId($total_sales)
{
  $new_rank_id = 0;

  $sale_target1 = PairingBonus::find(1)->matching_pv;
  $sale_target2 = PairingBonus::find(2)->matching_pv;
  $sale_target3 = PairingBonus::find(3)->matching_pv;
  $sale_target4 = PairingBonus::find(4)->matching_pv;
  $sale_target5 = PairingBonus::find(5)->matching_pv;
  $sale_target6 = PairingBonus::find(6)->matching_pv;
  $sale_target7 = PairingBonus::find(7)->matching_pv;
  $sale_target8 = PairingBonus::find(8)->matching_pv;

  if (($total_sales >= $sale_target8)) {
    $new_rank_id = 8;
  } elseif (($total_sales >= $sale_target7) && ($total_sales < $sale_target8)) {
    $new_rank_id = 7;
  } elseif (($total_sales >= $sale_target6) && ($total_sales < $sale_target7)) {
    $new_rank_id = 6;
  } elseif (($total_sales >= $sale_target5) && ($total_sales < $sale_target6)) {
    $new_rank_id = 5;
  } elseif (($total_sales >= $sale_target4) && ($total_sales < $sale_target5)) {
    $new_rank_id = 4;
  } elseif (($total_sales >= $sale_target3) && ($total_sales < $sale_target4)) {
    $new_rank_id = 3;
  } elseif (($total_sales >= $sale_target2) && ($total_sales < $sale_target3)) {
    $new_rank_id = 2;
  } elseif (($total_sales >= $sale_target1) && ($total_sales <  $sale_target2)) {
    $new_rank_id = 1;
  }

  return $new_rank_id;
}

function generateBinaryPayout()
{
  dd('tesdtt');
  $binary_commission = general()->binary_pair_commission;
  $per_day_binary_capping = general()->per_day_binary_capping;
  //$earning=userBinaryEarning(2);
  //GENERATE
  $ddaa = MemberExtra::where('left_bv', '>', 0)
    ->where('right_bv', '>', 0)
    ->whereNotIn('user_id', [1])
    ->get();

  if ($ddaa->count() > 0) {

    foreach ($ddaa as $data) {

      // binary qualification
      // $capping=userBinaryCapping($data->user_id);
      $earning = userTodayBinaryEarning($data->user_id);
      $capping = $per_day_binary_capping;
      $lbv = $data->left_bv;
      $rbv = $data->right_bv;
      $lowest = ($lbv < $rbv) ? $lbv : $rbv;
      $matched_bv = $lowest;
      $bonus = $lowest * $binary_commission;


      // $bonus=  $lowest*$binary_commission;
      // $bonus_id=getBonusId($lowest);
      $user = User::where('id', $data->user_id)->first();
      $package_id = $user->package_id;



      if ($capping > $earning && $bonus > 0 && $package_id > 0) {

        $total = $earning + $bonus;
        if ($total > $capping) {
          Transaction::create([
            'user_id' => $data->user_id,
            'trans_id' => 'PB' . rand(),
            'description' => "Perday Paring Bonus Capping completed",
            'amount' => $bonus,
            'type' => '_B'
          ]);
          $bonus = $capping - $earning;
        }



        // echo "$data->user_id -- $lowest  <br> ";

        //&& isBinaryEnable($data->user_id)=='yes'
        if ($bonus > 0 && isActiveAccount($data->user_id) == 1) {
          $nlbv = $data->left_bv - $matched_bv;
          $nrbv = $data->right_bv - $matched_bv;

          MemberExtra::where('user_id', $data->user_id)
            ->update(['left_bv' => $nlbv, 'right_bv' => $nrbv]);

          $userWallet = UserWallet::where('user_id', $data->user_id)->first();
          $userWallet->balance = $userWallet->balance + $bonus;
          $newbal = $userWallet->binary_wallet = $userWallet->binary_wallet + $bonus;
          $user_b_update = $userWallet->save();
          $trans_id = 'PB' . rand();
          if ($user_b_update) {
            $save = Income::create([
              'user_id' => $data->user_id,
              'amount' => $bonus,
              'pv' => $matched_bv,
              'matched_bv' => $lowest,
              'left_business' => $lbv,
              'right_business' => $rbv,
              'left_carry' => $nlbv,
              'right_carry' => $nrbv,
              'description' => "Pairing bonus received",
              'type' => 'B'
            ]);
            Transaction::create([
              'user_id' => $data->user_id,
              'trans_id' => $trans_id,
              'description' => "Pairing bonus received",
              'amount' => $bonus,
              'new_balance' => $newbal,
              'income_id' => $save->id,
              'type' => 'B'
            ]);
          }
        }
      }  //close capping

      else {


        Transaction::create([
          'user_id' => $data->user_id,
          'trans_id' => 'PB' . rand(),
          'description' => "Perday Paring Bonus Capping completed",
          'amount' => $bonus,
          'type' => '_B'
        ]);
      }
    }
    return true;
  }
}


function generateBinaryBonus_without_ratio()
{

  $binary_commission = general()->binary_commission;
  //GENERATE
  $ddaa = MemberExtra::where('left_paid', '>', 0)
    ->where('right_paid', '>', 0)
    ->whereNotIn('user_id', [1])
    ->get();
  if ($ddaa->count() > 0) {
    foreach ($ddaa as $data) {
      $lbv = $data->left_bv;
      $rbv = $data->right_bv;
      $lowest = ($lbv < $rbv) ? $lbv : $rbv;
      $bonus =  $lowest * $binary_commission / 100;

      $capping = userDailyCapping($data->user_id);
      $earning = userDailyEarning($data->user_id);

      if ($capping > $earning) {

        $total = $earning + $bonus;
        if ($total > $capping) {
          $bonus = $capping - $earning;
        }

        if ($bonus > 0) {
          $bvp = $lowest;
          $nlbv = $data->left_bv - $lowest;
          $nrbv = $data->right_bv - $lowest;

          MemberExtra::where('user_id', $data->user_id)
            ->update(['left_bv' => $nlbv, 'right_bv' => $nrbv]);

          $userWallet = UserWallet::where('user_id', $data->user_id)->first();
          $newbal = $userWallet->balance = $userWallet->balance + $bonus;
          $userWallet->binary_wallet = $userWallet->binary_wallet + $bonus;
          $user_b_update = $userWallet->save();
          $trans_id = 'BIN' . rand();

          if ($user_b_update) {
            Transaction::create([
              'user_id' => $data->user_id,
              'trans_id' => $trans_id,
              'description' => 'Binary Bonus Of ' . $bvp . ' Users',
              'amount' => $bonus,
              'new_balance' => $newbal,
              'type' => 'binary'
            ]);

            Income::create([
              'user_id' => $data->user_id,
              'amount' => $bonus,
              'description' => 'Binary Bonus Of ' . $bvp . ' Users',
              'type' => 'B'
            ]);
          }
        }
      }
    }
    return true;
  }
}



function GetUids($uid)
{
  $uids = array();
  $q1 = User::where('referral_id', $uid);
  if ($q1->count() > 0) {
    foreach ($q1->get() as $q4) {
      $uid = $q4->id;
      $uids[] = $uid;
    }
    return $uids;
  } else {
    return $uids;
  }

  echo $uid . ',';
}
function getLevel2($res)
{
  $res2 = array();
  //echo "<pre>";print_r($res);
  foreach ($res as $key => $value) {
    $res1 = GetUids($value);
    if (count($res1) > 0) {
      $res2 = array_merge($res2, $res1);
    }
  }
  return $res2;
}
function getLevel3($res_arr)
{
  $res3 = array();
  $res1 = getLevel2($res_arr);
  //echo "<pre>";print_r($res1);
  foreach ($res1 as $key => $value) {
    $res2 = GetUids($value);
    // print_r($res2);
    if (count($res2) > 0 && !empty($res2[0])) {
      $res3 = array_merge($res2, $res3);
      //echo "<pre>";print_r($res3);
    }
  }
  return array_unique($res3);
}
function getLevel4($res_arr)
{
  $res3 = array();
  $res1 = getLevel3($res_arr);
  //echo "<pre>";print_r($res1);
  foreach ($res1 as $key => $value) {
    $res2 = GetUids($value);
    //print_r($res2);
    if (count($res2) > 0 && !empty($res2[0])) {
      $res3 = array_merge($res2, $res3);
      //echo "<pre>";print_r($res3);
    }
  }
  return array_unique($res3);
}
function getLevel5($res_arr)
{
  $res3 = array();
  $res1 = getLevel4($res_arr);
  //echo "<pre>";print_r($res1);
  foreach ($res1 as $key => $value) {
    $res2 = GetUids($value);
    //print_r($res2);
    if (count($res2) > 0 && !empty($res2[0])) {
      $res3 = array_merge($res2, $res3);
      //echo "<pre>";print_r($res3);
    }
  }
  return array_unique($res3);
}
function getLevel6($res_arr)
{
  $res3 = array();
  $res1 = getLevel5($res_arr);
  //echo "<pre>";print_r($res1);
  foreach ($res1 as $key => $value) {
    $res2 = GetUids($value);
    //print_r($res2);
    if (count($res2) > 0 && !empty($res2[0])) {
      $res3 = array_merge($res2, $res3);
      //echo "<pre>";print_r($res3);
    }
  }
  return array_unique($res3);
}
function getLevel7($res_arr)
{
  $res3 = array();
  $res1 = getLevel6($res_arr);
  //echo "<pre>";print_r($res1);
  foreach ($res1 as $key => $value) {
    $res2 = GetUids($value);
    //print_r($res2);
    if (count($res2) > 0 && !empty($res2[0])) {
      $res3 = array_merge($res2, $res3);
      //echo "<pre>";print_r($res3);
    }
  }
  return array_unique($res3);
}
function getLevel8($res_arr)
{
  $res3 = array();
  $res1 = getLevel7($res_arr);
  //echo "<pre>";print_r($res1);
  foreach ($res1 as $key => $value) {
    $res2 = GetUids($value);
    //print_r($res2);
    if (count($res2) > 0 && !empty($res2[0])) {
      $res3 = array_merge($res2, $res3);
      //echo "<pre>";print_r($res3);
    }
  }
  return array_unique($res3);
}
function getLevel9($res_arr)
{
  $res3 = array();
  $res1 = getLevel8($res_arr);
  //echo "<pre>";print_r($res1);
  foreach ($res1 as $key => $value) {
    $res2 = GetUids($value);
    //print_r($res2);
    if (count($res2) > 0 && !empty($res2[0])) {
      $res3 = array_merge($res2, $res3);
      //echo "<pre>";print_r($res3);
    }
  }
  return array_unique($res3);
}
function getLevel10($res_arr)
{
  $res3 = array();
  $res1 = getLevel9($res_arr);
  //echo "<pre>";print_r($res1);
  foreach ($res1 as $key => $value) {
    $res2 = GetUids($value);
    //print_r($res2);
    if (count($res2) > 0 && !empty($res2[0])) {
      $res3 = array_merge($res2, $res3);
      //echo "<pre>";print_r($res3);
    }
  }
  return array_unique($res3);
}
function getLevel11($res_arr)
{
  $res3 = array();
  $res1 = getLevel10($res_arr);
  //echo "<pre>";print_r($res1);
  foreach ($res1 as $key => $value) {
    $res2 = GetUids($value);
    //print_r($res2);
    if (count($res2) > 0 && !empty($res2[0])) {
      $res3 = array_merge($res2, $res3);
      //echo "<pre>";print_r($res3);
    }
  }
  return array_unique($res3);
}
function getLevel12($res_arr)
{
  $res3 = array();
  $res1 = getLevel11($res_arr);
  //echo "<pre>";print_r($res1);
  foreach ($res1 as $key => $value) {
    $res2 = GetUids($value);
    //print_r($res2);
    if (count($res2) > 0 && !empty($res2[0])) {
      $res3 = array_merge($res2, $res3);
      //echo "<pre>";print_r($res3);
    }
  }
  return array_unique($res3);
}
function getLevel13($res_arr)
{
  $res3 = array();
  $res1 = getLevel12($res_arr);
  //echo "<pre>";print_r($res1);
  foreach ($res1 as $key => $value) {
    $res2 = GetUids($value);
    //print_r($res2);
    if (count($res2) > 0 && !empty($res2[0])) {
      $res3 = array_merge($res2, $res3);
      //echo "<pre>";print_r($res3);
    }
  }
  return array_unique($res3);
}
function getLevel14($res_arr)
{
  $res3 = array();
  $res1 = getLevel13($res_arr);
  //echo "<pre>";print_r($res1);
  foreach ($res1 as $key => $value) {
    $res2 = GetUids($value);
    //print_r($res2);
    if (count($res2) > 0 && !empty($res2[0])) {
      $res3 = array_merge($res2, $res3);
      //echo "<pre>";print_r($res3);
    }
  }
  return array_unique($res3);
}
function getLevel15($res_arr)
{
  $res3 = array();
  $res1 = getLevel14($res_arr);
  //echo "<pre>";print_r($res1);
  foreach ($res1 as $key => $value) {
    $res2 = GetUids($value);
    //print_r($res2);
    if (count($res2) > 0 && !empty($res2[0])) {
      $res3 = array_merge($res2, $res3);
      //echo "<pre>";print_r($res3);
    }
  }
  return array_unique($res3);
}
function getLevel16($res_arr)
{
  $res3 = array();
  $res1 = getLevel15($res_arr);
  //echo "<pre>";print_r($res1);
  foreach ($res1 as $key => $value) {
    $res2 = GetUids($value);
    //print_r($res2);
    if (count($res2) > 0 && !empty($res2[0])) {
      $res3 = array_merge($res2, $res3);
      //echo "<pre>";print_r($res3);
    }
  }
  return array_unique($res3);
}






function checkTransPin($pin)
{
  $q1 = Transpin::where('pin_code', $pin)->first();
  if (!empty($q1)) {
    if ($q1->status == 0) {
      return 1;
    } else {
      return "PIN is Already Used";
    }
  } else {
    return "Not A Valid Pin";
  }
}

function checkAmount($amount)
{
  $q2 = Transpin::where('amount', $amount)->first();
  if (!empty($q2)) {
    if ($q2->status == 0) {
      return 1;
    } else {
      return "Amount is insufficient";
    }
  } else {
    return "Not A Valid Pin";
  }
}


function packageInfo($user_id)
{
  $user = User::where('id', $user_id)->first();

  $package_id = $user->package_id;
  $package = Package::where('id', $package_id)->first();
  // echo "<pre>";
  // print_r($package)
  return $package;
}
function package_pin_id($pin)
{
  $q1 = Transpin::where('pin_code', $pin)->first();
  return $q1->package_id;
}

function product_pin_id($pin)
{
  $q1 = Transpin::where('pin_code', $pin)->where('amount')->first();
  return $q1->product_id;
}


function getUser($id)
{
  $count = User::whereId($id)->count();
  $user = User::whereId($id)->first();
  if ($count == 1) {
    return $user->first_name . ' ' . $user->last_name;
  } else {
    return '';
  }
}

function updatePinStatus($pin, $uid)
{
  $pin = Transpin::where('pin_code', $pin)->first();
  $pin->status = 1;
  $pin->uid = $uid;
  $pin->used_type = 'purchase';
  $pin->save();
}

function getPinAmount($uid)
{
  $q1 = Transpin::where('transpins.uid', $uid)
    ->join('packages', 'packages.id', '=', 'transpins.package_id')
    ->select('transpins.*', 'packages.price')->first();
  if (!empty($q1)) {
    return $q1->price;
  } else {
    return 0;
  }
}


function getPackageAmountByPin($pin_code)
{
  $q1 = Transpin::where('transpins.pin_code', $pin_code)
    ->join('packages', 'packages.id', '=', 'transpins.package_id')
    ->select('transpins.*', 'packages.price')->first();
  if (!empty($q1)) {
    return $q1->price;
  } else {
    return 0;
  }
}

function getProductAmountByPin($pin_code)
{
  $q1 = Transpin::where('transpins.pin_code', $pin_code)
    ->select('transpins.*', 'transpin.amount')->first();
  if (!empty($q1)) {
    return $q1->price;
  } else {
    return 0;
  }
}


function generate_pin($package_id, $no_of_pin)
{

  $pack = Package::find($package_id);
  for ($i = 1; $i <= $no_of_pin; $i++) {

    //$chars=Str::random(6);
    $numbers = rand(111111, 999999);
    //$pin_code = substr(str_shuffle(str_repeat('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789',5)),0,8);
    $chars = substr(str_shuffle(str_repeat('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz', 5)), 0, 6);
    $pin_code = $chars . $numbers;
    $q1 = Transpin::where('pin_code', $pin_code)->get();
    if ($q1->count() > 0) {
      $i--;
    } else {
      $pin = new Transpin();
      $pin['pin_code'] = $pin_code;
      $pin['package_id'] = $package_id;
      $pin['amount'] = $pack->price;
      $pin['pv'] = $pack->pv;
      //$pin['expiry_date']=Carbon::now()->addDays($pack->validity);
      $q2 = $pin->save();
      if ($q2) {
        $c[] = 1;
      } else {
        $c[] = 0;
      }
    }
  }
  if (in_array(0, $c)) {
    return 0;
  } else {
    return 1;
  }
}

function product_pin($amount, $pv, $no_of_pin)
{


  for ($i = 1; $i <= $no_of_pin; $i++) {

    //$chars=Str::random(6);
    $numbers = rand(111111, 999999);
    $chars = substr(str_shuffle(str_repeat('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz', 5)), 0, 6);
    $pin_code = $chars . $numbers;
    $q1 = Transpin::where('pin_code', $pin_code)->get();
    if ($q1->count() > 0) {
      $i--;
    } else {
      $pin = new Transpin();
      $pin['pin_code'] = $pin_code;
      $pin['package_id'] = 0;
      $pin['amount'] = $amount;
      $pin['pv'] = $pv;
      $pin['type'] = 'product';
      $q2 = $pin->save();
      if ($q2) {
        $c[] = 1;
      } else {
        $c[] = 0;
      }
    }
  }
  if (in_array(0, $c)) {
    return 0;
  } else {
    return 1;
  }
}






/*
 * Generate and allot transfer pin to user by administrator
 */
function transferpin($login_uid, $to_uid, $package_id, $no_of_pin)
{
  $pack = Package::find($package_id);
  for ($i = 1; $i <= $no_of_pin; $i++) {
    // $pin_code = substr(str_shuffle(str_repeat('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789',5)),0,8);

    $numbers = rand(111111, 999999);
    $chars = substr(str_shuffle(str_repeat('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz', 5)), 0, 6);
    $pin_code = $chars . $numbers;
    $q1 = Transpin::where('pin_code', $pin_code)->get();
    if ($q1->count() > 0) {
      $i--;
    } else {

      $pin['pin_code'] = $pin_code;
      $pin['package_id'] = $package_id;
      $pin['amount'] = $pack->price;
      $pin['pv'] = $pack->pv;
      $pin['allot_uid'] = $to_uid;
      // echo "<pre>";
      //  print_r($pin);
      // die;
      $q2 = Transpin::create($pin);
      if ($q2) {
        $tran['pin_id'] = $q2->id;
        $tran['allot_by'] = $login_uid;
        $tran['allot_to'] = $to_uid;
        TransferPin::create($tran);
        $c[] = 1;
      } else {
        $c[] = 0;
      }
    }
  }
  if (in_array(0, $c)) {
    return 0;
  } else {
    return 1;
  }
}


function transferPackPin($login_uid, $to_uid, $amount, $pv, $no_of_pin)
{

  for ($i = 1; $i <= $no_of_pin; $i++) {
    // $pin_code = substr(str_shuffle(str_repeat('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789',5)),0,8);

    $numbers = rand(111111, 999999);
    $chars = substr(str_shuffle(str_repeat('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz', 5)), 0, 6);
    $pin_code = $chars . $numbers;
    $q1 = Transpin::where('pin_code', $pin_code)->get();
    if ($q1->count() > 0) {
      $i--;
    } else {

      $pin['pin_code'] = $pin_code;
      $pin['package_id'] = 0;
      $pin['amount'] = $amount;
      $pin['pv'] = $pv;
      $pin['type'] = 'product';
      $pin['allot_uid'] = $to_uid;

      $q2 = Transpin::create($pin);
      if ($q2) {
        $tran['pin_id'] = $q2->id;
        $tran['allot_by'] = $login_uid;
        $tran['allot_to'] = $to_uid;
        TransferPin::create($tran);
        $c[] = 1;
      } else {
        $c[] = 0;
      }
    }
  }
  if (in_array(0, $c)) {
    return 0;
  } else {
    return 1;
  }
}


function transferpin_to_user($login_uid, $uid, $pin_id)
{
  foreach ($pin_id as $pin) {
    //echo "$login_uid,$uid,$pin";die;

    $data['allot_uid'] = $uid;
    $q1 = Transpin::where('id', $pin)->update($data);
    if ($q1) {
      $check = TransferPin::where('pin_id', $pin)->count();
      if ($check > 0) {
        TransferPin::where('pin_id', $pin)->delete();
      }

      $tran['pin_id'] = $pin;
      $tran['allot_by'] = $login_uid;
      $tran['allot_to'] = $uid;
      $q2 = TransferPin::create($tran);
      $c[] = 1;
    } else {
      $c[] = 0;
    }
  }
  if (in_array(0, $c)) {
    return 0;
  } else {
    return 1;
  }
}










function getDownlineByPos($parent_id, $position)
{
  $props = array();
  $user = User::where(['parent_id' => $parent_id, 'position' => $position])->first();
  if (!empty($user)) {
    $parent_id1 = $user->id;
    $props[] = getDownlineChilds($parent_id1);

    array_push($props[0], $user->id);
  }
  return $props;
}



function getDownlineChilds($user_id, &$downline_ids = array())
{
  if (!empty($user_id)) {
    $users = User::where('parent_id', $user_id)->get();

    if ($users->count() > 0) {
      foreach ($users as $user) {
        $downline_ids[] = $user->id;
        getDownlineChilds($user->id, $downline_ids); // Recursive call with reference
      }
    }
  }

  return $downline_ids;
}

function getIdsByPos($parent_id, $pos)
{
  $uids = array();
  $user = User::where(['parent_id' => $parent_id, 'position' => $pos])->first();
  if ($user) {
    $uids = getTeamIds($user->id);
  }

  $array = $uids;
  unset($GLOBALS['downline_ids']);
  return $array;
}



function getTeamIds($id)
{

  global $downline_ids;
  $downline_ids[] = $id;
  $downlines = User::where('parent_id', $id)->get();

  if ($downlines->count() > 0) {
    foreach ($downlines as $key => $usr) {
      getTeamIds($usr->id);
    }
  }
  return $downline_ids;
}


function selfAllPV($user_id)
{
  return User::find($user_id)->self_business;

  //   return Order::where(['user_id'=>$user_id,'payment_status'=>'completed'])->whereNull('description')->sum('total_pv');
}

function groupAllPV($user_id)
{

  return User::find($user_id)->team_business;
  //   $downlines=getTeamIds($user_id);


  //   unset($GLOBALS['downline_ids']);
  //  if(count($downlines) >0)
  //  {
  //    return Order::whereIn('user_id',$downlines)->where('order_by','<>',1)->where(['payment_status'=>'completed'])->whereNull('description')->sum('total_pv');
  //  }
  //  return 0;

}


function selfPV($user_id)
{

  return Order::where(['user_id' => $user_id, 'type' => 'package', 'payment_status' => 'completed'])->sum('total_pv');
}

function groupPV($user_id)
{
  $downlines = getTeamIds($user_id);
  unset($GLOBALS['downline_ids']);
  if (count($downlines) > 0) {
    return Order::whereIn('user_id', $downlines)->where(['type' => 'package', 'payment_status' => 'completed'])->sum('total_pv');
  }
  return 0;
}

function selfBV($user_id)
{

  return Order::where(['user_id' => $user_id, 'type' => 'product', 'payment_status' => 'completed'])->sum('total_pv');
}

function groupBV($user_id)
{
  $downlines = getTeamIds($user_id);
  unset($GLOBALS['downline_ids']);
  if (count($downlines) > 0) {
    return Order::whereIn('user_id', $downlines)->where(['type' => 'product', 'payment_status' => 'completed'])->sum('total_pv');
  }
  return 0;
}



function maintain_self_pv_yearly($user_id, $targeted_pv)
{
  $end_date = Carbon::now();
  $start_date = Carbon::now()->subYear();
  $status = 'no';
  $purchase_pv = Order::where(['user_id' => $user_id, 'payment_status' => 'completed'])
    ->whereDate('created_at', '>=', $start_date)
    ->whereDate('created_at', '<=', $end_date)
    ->sum('total_pv');
  if ($purchase_pv >= $targeted_pv) {
    $status = 'yes';
  }

  return $status;
}
function maintain_self_pv_monthly($user_id, $targeted_pv)
{
  $end_date = Carbon::now();
  $start_date = Carbon::now()->subMonth();
  // echo "$end_date _ $start_date";die;
  $cdate = date('Y-m-d', strtotime('-1 day'));
  $year = date('Y', strtotime($cdate));
  $month = date('m', strtotime($cdate));
  $month_name = date('F', strtotime($cdate));

  $status = 'no';
  $purchase_pv = Order::where(['user_id' => $user_id, 'payment_status' => 'completed'])
    //->whereDate('created_at','>=',$start_date)
    //->whereDate('created_at','<=',$end_date)
    ->whereMonth('created_at', $month)->whereYear('created_at', $year)
    ->sum('total_pv');
  // echo "$purchase_pv >= $targeted_pv";die;
  if ($purchase_pv >= $targeted_pv) {
    $status = 'yes';
  }

  return $status;
}




function downRankers($user_id, $rank_id)
{
  $status = 'no';
  $left_ids = getIdsByPos($user_id, 'L');
  $right_ids = getIdsByPos($user_id, 'R');
  if (count($left_ids) > 0 && count($right_ids) > 0) {
    $Lrankers = User::whereIn('id', $left_ids)->where('rank_id', $rank_id)->count();
    $Rrankers = User::whereIn('id', $right_ids)->where('rank_id', $rank_id)->count();

    if ($Lrankers >= 2 && $Rrankers >= 2) {
      $status = 'yes';
    } else {
      $status = 'no';
    }
  }
  return $status;
}


function maintain3CycleGroupPV($user_id, $targeted_pv)
{
  $end_date = Carbon::now();
  $start_date = Carbon::now()->subMonth();
  // echo "$end_date _ $start_date";die;
  $cdate = date('Y-m-d', strtotime('-1 day'));
  $year = date('Y', strtotime($cdate));
  $month = date('m', strtotime($cdate));
  $month_name = date('F', strtotime($cdate));
  $status = 'no';

  $cdate = date('Y-m-d');
  $cday = date('d');
  $last_day = date("t");

  if ($last_day == $cday) {
    $pc1_sdate = Carbon::parse($cdate)->firstOfMonth()->addDays(15);
    $pc1_edate = Carbon::parse($cdate)->endOfMonth();

    $pc2_sdate = Carbon::parse($cdate)->firstOfMonth()->addDays(0);
    $pc2_edate = Carbon::parse($cdate)->firstOfMonth()->addDays(14);

    $start_month_date = new Carbon('first day of last month');
    $pc3_sdate = Carbon::parse($start_month_date)->firstOfMonth()->addDays(15);
    $pc3_edate = new Carbon('last day of last month');
  } else {

    $pc1_sdate = Carbon::parse($cdate)->firstOfMonth()->addDays(0);
    $pc1_edate = Carbon::parse($cdate)->firstOfMonth()->addDays(14);
    $start_month_date = new Carbon('first day of last month');
    $pc2_sdate = Carbon::parse($start_month_date)->firstOfMonth()->addDays(15);
    $pc2_edate = new Carbon('last day of last month');
    $pc3_sdate = $start_month_date;
    $pc3_edate = Carbon::parse($start_month_date)->firstOfMonth()->addDays(14);
  }

  $downlines = getTeamIds($user_id);
  unset($GLOBALS['downline_ids']);
  if (count($downlines) > 0) {

    /*$purchase_pv=Order::whereIn('user_id',$downlines)->where(['payment_status'=>'completed'])
                   //->whereDate('created_at','>=',$start_date)
                   //->whereDate('created_at','<=',$end_date)
                  ->whereMonth('created_at',$month)->whereYear('created_at',$year)
                  ->sum('total_pv');
                  */

    $purchase_pv1 = Order::whereIn('user_id', $downlines)->where(['payment_status' => 'completed'])->whereDate('created_at', '>=', $pc1_sdate)->whereDate('created_at', '<=', $pc1_edate)->sum('total_pv');

    $purchase_pv2 = Order::whereIn('user_id', $downlines)->where(['payment_status' => 'completed'])->whereDate('created_at', '>=', $pc2_sdate)->whereDate('created_at', '<=', $pc2_edate)->sum('total_pv');

    $purchase_pv3 = Order::whereIn('user_id', $downlines)->where(['payment_status' => 'completed'])->whereDate('created_at', '>=', $pc3_sdate)->whereDate('created_at', '<=', $pc3_edate)->sum('total_pv');


    if ($purchase_pv1 >= $targeted_pv && $purchase_pv2 >= $targeted_pv && $purchase_pv3 >= $targeted_pv) {
      $status = 'yes';
    } else {
      $status = 'no';
    }
  }




  return $status;
}


function check3cyclesRegularAchieved($user_id, $rank_id)
{



  $cdate = date('Y-m-d');
  $cday = date('d');
  $last_day = date("t");

  if ($last_day == $cday) {
    $pc1_sdate = Carbon::parse($cdate)->firstOfMonth()->addDays(15);
    $pc1_edate = Carbon::parse($cdate)->endOfMonth();

    $pc2_sdate = Carbon::parse($cdate)->firstOfMonth()->addDays(0);
    $pc2_edate = Carbon::parse($cdate)->firstOfMonth()->addDays(14);

    $start_month_date = new Carbon('first day of last month');
    $pc3_sdate = Carbon::parse($start_month_date)->firstOfMonth()->addDays(15);
    $pc3_edate = new Carbon('last day of last month');
  } else {

    $pc1_sdate = Carbon::parse($cdate)->firstOfMonth()->addDays(0);
    $pc1_edate = Carbon::parse($cdate)->firstOfMonth()->addDays(14);
    $start_month_date = new Carbon('first day of last month');
    $pc2_sdate = Carbon::parse($start_month_date)->firstOfMonth()->addDays(15);
    $pc2_edate = new Carbon('last day of last month');
    $pc3_sdate = $start_month_date;
    $pc3_edate = Carbon::parse($start_month_date)->firstOfMonth()->addDays(14);
  }

  // echo "dc1- $pc1_edate - $pc1_sdate <br> c2- $pc2_edate - $pc2_sdate <br> c3- $pc3_edate - $pc3_sdate ";


  $status = 'no';
  $left_ids = getIdsByPos($user_id, 'L');
  $right_ids = getIdsByPos($user_id, 'R');

  if (count($left_ids) > 0 && count($right_ids) > 0) {
    //$Lrankers=User::whereIn('id',$left_ids)->where('rank_id',$rank_id)->count();   
    //$Rrankers=User::whereIn('id',$right_ids)->where('rank_id',$rank_id)->count(); 

    /* $Lcycle1=LeadershipReward::whereIn('user_id',$left_ids)->where('reward_id',$rank_id)->whereDate('created_at','>=',$pc1_sdate)->whereDate('created_at','<=',$pc1_edate)->count(); 
           $Rcycle1=LeadershipReward::whereIn('user_id',$right_ids)->where('reward_id',$rank_id)->whereDate('created_at','>=',$pc1_sdate)->whereDate('created_at','<=',$pc1_edate)->count(); 

           $Lcycle2=LeadershipReward::whereIn('user_id',$left_ids)->where('reward_id',$rank_id)->whereDate('created_at','>=',$pc2_sdate)->whereDate('created_at','<=',$pc2_edate)->count(); 
           $Rcycle2=LeadershipReward::whereIn('user_id',$right_ids)->where('reward_id',$rank_id)->whereDate('created_at','>=',$pc2_sdate)->whereDate('created_at','<=',$pc2_edate)->count(); 


           $Lcycle3=LeadershipReward::whereIn('user_id',$left_ids)->where('reward_id',$rank_id)->whereDate('created_at','>=',$pc3_sdate)->whereDate('created_at','<=',$pc3_edate)->count(); 
           $Rcycle3=LeadershipReward::whereIn('user_id',$right_ids)->where('reward_id',$rank_id)->whereDate('created_at','>=',$pc3_sdate)->whereDate('created_at','<=',$pc3_edate)->count(); 

           */

    //print_r($left_ids);

    $Lcycle1 = Transaction::whereIn('user_id', $left_ids)->where(['income_id' => $rank_id, 'type' => 'Rank'])->whereDate('created_at', '>=', $pc1_sdate)->whereDate('created_at', '<=', $pc1_edate)->count();
    $Rcycle1 = Transaction::whereIn('user_id', $right_ids)->where(['income_id' => $rank_id, 'type' => 'Rank'])->whereDate('created_at', '>=', $pc1_sdate)->whereDate('created_at', '<=', $pc1_edate)->count();

    $Lcycle2 = Transaction::whereIn('user_id', $left_ids)->where(['income_id' => $rank_id, 'type' => 'Rank'])->whereDate('created_at', '>=', $pc2_sdate)->whereDate('created_at', '<=', $pc2_edate)->count();
    $Rcycle2 = Transaction::whereIn('user_id', $right_ids)->where(['income_id' => $rank_id, 'type' => 'Rank'])->whereDate('created_at', '>=', $pc2_sdate)->whereDate('created_at', '<=', $pc2_edate)->count();


    $Lcycle3 = Transaction::whereIn('user_id', $left_ids)->where(['income_id' => $rank_id, 'type' => 'Rank'])->whereDate('created_at', '>=', $pc3_sdate)->whereDate('created_at', '<=', $pc3_edate)->count();
    $Rcycle3 = Transaction::whereIn('user_id', $right_ids)->where(['income_id' => $rank_id, 'type' => 'Rank'])->whereDate('created_at', '>=', $pc3_sdate)->whereDate('created_at', '<=', $pc3_edate)->count();

    // echo "we- $Lcycle1 - $Rcycle1 <br> c2- $Lcycle2 - $Rcycle2 <br> c3- $Lcycle3 - $Rcycle3 ";die;
    if (($Lcycle1 >= 2 && $Rcycle1 >= 2) && ($Lcycle2 >= 2 && $Rcycle2 >= 2) && ($Lcycle3 >= 2 && $Rcycle3 >= 2)) {
      $status = 'yes';
    } else {
      $status = 'no';
    }
  }
  return $status;
}


function getInvestData($uid)
{
  $dd = LendingLog::where('user_id', $uid)->first();
  if (!empty($dd)) {
    return $dd;
  } else {
    return '';
  }
}
function getBinaryData($uid)
{
  $dd = MemberExtra::where('user_id', $uid)->first();

  return $dd;
}



// new code
$allusers = array();
function referralUsers($id, $currentLevel = 1)
{
  global $allusers;
  $users = getUsers($id);
  if ($users['status']) {
    $allusers[$currentLevel] = $users['user'];
    $currentLevel++;
    referralUsers($users['ids'], $currentLevel);
  }
  return $allusers;
}
function getUsers($id)
{
  if (isset($id)) {
    $data['user'] = User::whereIn('parent_id', $id)->where('id', '!=', 1)->get(['id']);
    if (count($data['user']) > 0) {
      $data['status'] = true;
      $data['ids'] = $data['user']->pluck('id');
      return $data;
    }
  }
  $data['status'] = false;
  return $data;
}
function findSpaceParent($uid)
{
  $referrals = referralUsers([$uid]);
  // return $referrals;
  foreach ($referrals as $referrals_all__) {
    foreach ($referrals_all__ as $referrals_all) {
      $getReferralsCount = User::where('parent_id', $referrals_all->id)->where('id', '!=', 1)->count();
      if ($getReferralsCount < 2) {
        return $referrals_all->id;
        break;
      }
    }
  }
}


function update_pool_team($team_id)
{

  $team1 = PoolTeam::where('id', $team_id)->first();
  if (!empty($team1)) {
    $team1->team_size += 1;
    $team1->save();

    if ($team1->team_id != 0) {
      $team2 = PoolTeam::where('id', $team1->team_id)->first();
      if (!empty($team2)) {

        $team2->team_size += 1;
        $team2->save();
      }
    }
  }
}




function getLastPairId()
{
  $pair = User::where(['is_pair' => 'no'])->first();
  $leg_id = $pair->id;
  $child_id = getMatrixChildId($leg_id);
  return $child_id;
}


function getMatrixChildId($parentid)
{

  $childid = getForceMatrixTreeChildId($parentid);
  if ($childid != "-1") {
    $id = $childid;
  } else {
    $id = $parentid;
  }
  while ($id != "" || $id != "0") {
    if (isMemberExists($id)) {
      $nextchildid = getForceMatrixTreeChildId($id);
      if ($nextchildid == "-1") {
        break;
      } else {
        $id = $nextchildid;
      }
    } else break;
  }
  return $id;
}
function getForceMatrixTreeChildId($parentid)
{
  $cou = User::where('child_id', $parentid)->count();
  $cid = User::where('child_id', $parentid)->first();

  if ($parentid == 1) {
    $update = User::where('id', $parentid)->update(['is_pair' => 'yes']);
  }
  if ($cou == 2) {

    $update = User::where('id', $parentid)->update(['is_pair' => 'yes']);
    // $cid = User::where('id','>', $parentid)->first();
    $cid1 = User::where('id', '>', $parentid)->first();
    return $cid1->id;
  } else {
    return -1;
  }
}





function create_pool_team($parent_id, $user_id, $referral_id, $cycle)
{

  $user = User::find($user_id);
  $username = $user->username;
  $team_id = $parent_id;
  $entryCount = PoolTeam::where(['cycle' => $cycle, 'user_id' => $user_id])->count();
  if ($entryCount > 0) {
    $username = $user->username . '_' . $cycle;
  }

  $data = [
    'user_id' => $user_id,
    'pool_username' => $username,
    'team_id' => $team_id,
    'referral_id' => $referral_id,
    'cycle' => $cycle
  ];
  $list = PoolTeam::create($data);
}


function create_pool2_team($parent_id, $user_id, $referral_id, $cycle)
{

  $user = User::find($user_id);
  $username = $user->username;
  $team_id = $parent_id;
  $entryCount = Pool2Team::where(['cycle' => $cycle, 'user_id' => $user_id])->count();
  if ($entryCount > 0) {
    $username = $user->username . '_' . $cycle;
  }

  $data = [
    'user_id' => $user_id,
    'pool_username' => $username,
    'team_id' => $team_id,
    'referral_id' => $referral_id,
    'cycle' => $cycle
  ];
  $list = Pool2Team::create($data);
  // if($list)
  // {     
  // $childCount= Pool2Team::where(['cycle'=>$cycle,'team_id'=>$team_id])->count(); 
  // }



}



function create_pool3_team($parent_id, $user_id, $referral_id, $cycle)
{

  $user = User::find($user_id);
  $username = $user->username;
  $team_id = $parent_id;
  $entryCount = Pool3Team::where(['cycle' => $cycle, 'user_id' => $user_id])->count();
  if ($entryCount > 0) {
    $username = $user->username . '_' . $cycle;
  }

  $data = [
    'user_id' => $user_id,
    'pool_username' => $username,
    'team_id' => $team_id,
    'referral_id' => $referral_id,
    'cycle' => $cycle
  ];
  $list = Pool3Team::create($data);
}





$allnewusers = array();
function referralNewUsers($id, $currentLevel = 1)
{
  global $allnewusers;
  $users = getNewUsers($id);
  if ($users['status']) {
    $allnewusers[$currentLevel] = $users['user'];
    $currentLevel++;
    referralNewUsers($users['ids'], $currentLevel);
  }
  return $allnewusers;
}

function getNewUsers($id)
{
  if (isset($id)) {
    //->where('package_id',1)
    $data['user'] = PoolTeam::whereIn('team_id', $id)->get(['id']);
    if (count($data['user']) > 0) {
      $data['status'] = true;
      $data['ids'] = $data['user']->pluck('id');
      return $data;
    }
  }
  $data['status'] = false;
  return $data;
}

function findSpacePoolParent($uid)
{
  $referrals = referralNewUsers([$uid]);
  // return $referrals;
  //->where('package_id',1)
  foreach ($referrals as $referrals_all__) {
    foreach ($referrals_all__ as $referrals_all) {
      $getReferralsCount = PoolTeam::where('team_id', $referrals_all->id)->count();
      if ($getReferralsCount < 2) {
        return $referrals_all->id;
        break;
      }
    }
  }
}



$allnewusers2 = array();
function referralNewUsers2($id, $currentLevel = 1)
{
  global $allnewusers2;
  $users = getNewUsers2($id);
  if ($users['status']) {
    $allnewusers2[$currentLevel] = $users['user'];
    $currentLevel++;
    referralNewUsers2($users['ids'], $currentLevel);
  }
  return $allnewusers2;
}

function getNewUsers2($id)
{
  if (isset($id)) {
    //->where('package_id',1)
    $data['user'] = Pool2Team::whereIn('team_id', $id)->get(['id']);
    if (count($data['user']) > 0) {
      $data['status'] = true;
      $data['ids'] = $data['user']->pluck('id');
      return $data;
    }
  }
  $data['status'] = false;
  return $data;
}

function findSpacePool2Parent($uid)
{
  $referrals = referralNewUsers2([$uid]);
  // return $referrals;
  //->where('package_id',1)
  foreach ($referrals as $referrals_all__) {
    foreach ($referrals_all__ as $referrals_all) {
      $getReferralsCount = Pool2Team::where('team_id', $referrals_all->id)->count();
      if ($getReferralsCount < 2) {
        return $referrals_all->id;
        break;
      }
    }
  }
}



$allnewusers3 = array();
function referralNewUsers3($id, $currentLevel = 1)
{
  global $allnewusers3;
  $users = getNewUsers3($id);
  if ($users['status']) {
    $allnewusers3[$currentLevel] = $users['user'];
    $currentLevel++;
    referralNewUsers3($users['ids'], $currentLevel);
  }
  return $allnewusers3;
}

function getNewUsers3($id)
{
  if (isset($id)) {
    //->where('package_id',1)
    $data['user'] = Pool3Team::whereIn('team_id', $id)->get(['id']);
    if (count($data['user']) > 0) {
      $data['status'] = true;
      $data['ids'] = $data['user']->pluck('id');
      return $data;
    }
  }
  $data['status'] = false;
  return $data;
}

function findSpacePool3Parent($uid)
{
  $referrals = referralNewUsers3([$uid]);
  // return $referrals;
  //->where('package_id',1)
  foreach ($referrals as $referrals_all__) {
    foreach ($referrals_all__ as $referrals_all) {
      $getReferralsCount = Pool3Team::where('team_id', $referrals_all->id)->count();
      if ($getReferralsCount < 2) {
        return $referrals_all->id;
        break;
      }
    }
  }
}






function getPoolTeam($team_id, $pack)
{
  // echo "$team_id,$package_id ";die;
  //,'pool_teams.package_id'=>$package_id,'pool_teams.user_id'=>$user_id
  if ($pack == 1) {
    $team = PoolTeam::where(['id' => $team_id])->first();
  } elseif ($pack == 2) {
    $team = Pool2Team::where(['id' => $team_id])->first();
  } elseif ($pack == 3) {
    $team = Pool3Team::where(['id' => $team_id])->first();
  }

  //echo $pool->id."<br>";
  //$team=PoolTeam::leftjoin('payment_receipts','payment_receipts.pool_id','pool_teams.id')->select('pool_teams.*','payment_receipts.status as pstatus')->where(['pool_teams.id'=>$pool->id])->first(); 
  //$team=PoolTeam::select('pool_teams.*','pool_teams.status as pstatus')->where(['pool_teams.id'=>$team_id,'pool_teams.package_id'=>$package_id])->first(); 
  return $team;
}

function payStatus($did, $pool_id, $plan_id)
{

  $pay = PaymentReceipt::where(['did' => $did, 'pool_id' => $pool_id, 'plan_id' => $plan_id])->orderBy('id', 'desc')->first();

  if ($pay) {
    return $pay->status;
  } else {
    return '';
  }
}

function ProdcutNAme($id)
{
  $p = Product::where('id', $id)->first();
  return $p->name;
}

function product($id)
{
  $p = Product::where('id', $id)->first();
  return $p;
}

function product_transferpin($login_uid, $to_uid, $amount, $no_of_pin)
{
  for ($i = 1; $i <= $no_of_pin; $i++) {
    $pin_code = substr(str_shuffle(str_repeat('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789', 5)), 0, 8);
    $q1 = Transpin::where('pin_code', $pin_code)->get();
    if ($q1->count() > 0) {
      $i--;
    } else {
      $pin['pin_code'] = $pin_code;
      $pin['amount'] = $amount;
      $pin['allot_uid'] = $to_uid;
      $q2 = Transpin::create($pin);
      if ($q2) {
        $tran['pin_id'] = $q2->id;
        $tran['allot_by'] = $login_uid;
        $tran['allot_to'] = $to_uid;
        TransferPin::create($tran);
        $c[] = 1;
      } else {
        $c[] = 0;
      }
    }
  }
  if (in_array(0, $c)) {
    return 0;
  } else {
    return 1;
  }
}

function updateActiveStatus($uid)
{
  $user = User::where('id', Auth::user()->id)->first();

  if ($user->self_business >= 3000 && $user->self_business <= 4000 && $user->status == 0) {
    $amts = $user->self_business * 10 / 100;
    $CompanyTurnover = CompanyTurnover::find(1);
    $CompanyTurnover->amount = $CompanyTurnover->amount + $amts;
    $CompanyTurnover->save();
    // $reqired_id_count = get_reqired_id_count(1);
    // create_global_position($user->id,1,1,1,$reqired_id_count);
  }
  if ($user->self_business >= 3000) {
    $user->status = 1;
    $user->save();
  }
}

// Global Autopool Start

function create_global_position($user_id, $pack_id, $pool, $type, $reqired_id_count)
{
  $existingArray = [];
  $mergedArray = [];
  for ($i = 1; $i <= $reqired_id_count; $i++) {
    $newArray = ['id_' . $i => 0];
    $mergedArray[] = array_merge($existingArray, $newArray);
  }
  $ids = json_encode($mergedArray);
  // echo"<pre>";
  // echo $mergedArray[0]['id_1'];
  // print_r($json);
  // die;
  GlobalPosition::create([
    "user_id" => $user_id,
    "pack_id" => $pack_id,
    "pool" => $pool,
    "type" => $type,
    "ids" => $ids,
    "reqired_id_count" => $reqired_id_count,
  ]);
  $id = DB::getPdo()->lastInsertId();
  updateUplineTeamGlobal($id, $pack_id, $pool, $reqired_id_count);
}

function updateUplineTeamGlobal($ids, $pack_id, $pool, $reqired_id_count)
{

  $user_id = DB::table("global_position")->where("id", $ids)->first()->user_id;
  $user = User::find($user_id);
  $data = findGlobalSpace($pack_id, $pool, $reqired_id_count);
  if (!empty($data)) {
    $id = $data["id"];
    if ($id != $ids) {
      //$position = $data["position"];            
      //DB::table("global_position")->where(["id" => $id])->update([$position => $ids]);   
      $id_position_no = $data["id_position_no"];
      $GlobalPosition = GlobalPosition::find($id);
      $GlobalPosition->id_count = $GlobalPosition->id_count + 1;

      $idsArray = json_decode($GlobalPosition->ids, true);
      $idsArray[$id_position_no - 1]['id_' . $id_position_no] = $ids;
      $updatedJson = json_encode($idsArray);
      $GlobalPosition->ids = $updatedJson;

      $GlobalPosition->save();
      $GlobalPosition_1 = GlobalPosition::find($id);
      $uid = $GlobalPosition_1->user_id;
      if ($GlobalPosition_1->id_count == $reqired_id_count) {
        $pool1 = $pool + 1;
        if ($pool1 < 5) {
          $reqired_id_count = get_reqired_id_count($pool1);
          create_global_position($uid, $pack_id, $pool1, 1, $reqired_id_count);
        }
      } else {
        $income = 100;
        $GlobalPosition_1->income = $GlobalPosition_1->income + $income;
        $GlobalPosition_1->save();
        $cbal = UserWallet::where('user_id', $uid)->first();
        $newbal = $cbal->balance + $income;
        $autopool_wallet = $cbal->autopool_wallet + $income;
        UserWallet::where('user_id', $uid)->update(['balance' => $newbal, 'autopool_wallet' => $autopool_wallet]);

        $save = Income::create([
          'user_id' => $uid,
          'amount' => $income,
          'service_charge' => 0,
          'matched_bv' => 0,
          'left_business' => 0,
          'right_business' => 0,
          'left_carry' => 0,
          'right_carry' => 0,
          'description' => 'Global AutoPool Bonus',
          'type' => 'G'
        ]);

        Transaction::create(['user_id' => $uid, 'trans_id' => rand(), 'description' => 'AutoPool bonus received', 'amount' => $income, 'new_balance' => $newbal, 'income_id' => $save->id, 'global_id' => $GlobalPosition_1->id, 'type' => 'autopool_income_received', 'charge' => 0]);
      }


      // $uid= $GlobalPosition->user_id;
      // if($position=='left_user'){  
      //   $income = 100;  
      //   $GlobalPosition->income = $GlobalPosition->income + $income;
      //   $GlobalPosition->save();

      //   $cbal = UserWallet::where('user_id',$uid)->first();  
      //   $newbal = $cbal->balance+$income;
      //   $autopool_wallet = $cbal->autopool_wallet+$income;
      //   UserWallet::where('user_id',$uid)->update(['balance'=>$newbal,'autopool_wallet'=>$autopool_wallet]);

      //   Transaction::create(['user_id' => $uid, 'trans_id' => rand() , 'description' => 'AutoPool bonus received', 'amount' => $income, 'new_balance' => $newbal, 'type' => 'autopool_income_received', 'charge' => 0]);                     
      // }
      // elseif($position=='middle_user'){  
      //   $income = 100;  
      //   $GlobalPosition->income = $GlobalPosition->income + $income;
      //   $GlobalPosition->save();

      //   $cbal = UserWallet::where('user_id',$uid)->first();  
      //   $newbal = $cbal->balance+$income;
      //   $autopool_wallet = $cbal->autopool_wallet+$income;
      //   UserWallet::where('user_id',$uid)->update(['balance'=>$newbal,'autopool_wallet'=>$autopool_wallet]);

      //   Transaction::create(['user_id' => $uid, 'trans_id' => rand() , 'description' => 'AutoPool bonus received', 'amount' => $income, 'new_balance' => $newbal, 'type' => 'autopool_income_received', 'charge' => 0]);                     
      // }
      // elseif($position=='right_user'){
      //     create_global_position($uid, $pack_id, 0,1);                                                     
      // }            
    }
  }
}

function get_reqired_id_count($pool)
{
  if ($pool == 1) {
    return 3;
  } elseif ($pool == 2) {
    return 9;
  } elseif ($pool == 3) {
    return 27;
  } elseif ($pool == 4) {
    return 81;
  }
}

function findGlobalSpace($pack_id, $pool, $reqired_id_count)
{
  $GlobalPosition__ = DB::table("global_position")->where(["pool" => $pool])->where('id_count', '<', $reqired_id_count)->orderBy("id", "ASC")->get();
  foreach ($GlobalPosition__ as $GlobalPosition) {
    $ids = json_decode($GlobalPosition->ids, true);
    for ($i = 0; $i < $reqired_id_count; $i++) {
      $inc = $i + 1;
      $checkID = $ids[$i]['id_' . $inc];
      if ($checkID == 0) {
        $data = [
          "id" => $GlobalPosition->id,
          "total_id_count" => $GlobalPosition->id_count,
          "id_position_no" => $inc,
        ];
        return $data;
      }
    }
  }
}

function findgloblid($id)
{
  $data = GlobalPosition::find($id);
  return User::find($data->user_id)->username;
}

// function amount_with_capping($uid,$amount){
//    $user=User::find($uid);

//    if($user){  
//     $dailyEarning = Income::where(['user_id'=>$user->id])->whereIn('type',['B'])->whereDate('created_at',date('Y-m-d'))->sum('amount'); 
//     //$dailyEarning = 9000;
//     //print_r($dailyEarning);die;
//     $capAmt = 10000;
//     //print_r($capAmt);die;
//         if($dailyEarning>=$capAmt){
//           LendingLog::where('user_id',$uid)->update(['status'=>0]);
//           return 0;
//         }
//         else{
//           if($dailyEarning<$capAmt){
//              return $capAmt-$dailyEarning;  
//           }else{

//               return $amount;

//            }
//        }

//    }else{
//     return 0;
//    }


// }

function cappingamount($uid, $send_mount)
{
  $user = User::find($uid);
  $amount = 0;
  if ($user) {
    // $totalincome = Income::where(['user_id'=>$user->id])->whereIn('type',['B'])->whereDate('created_at',date('Y-m-d'))->sum('amount');
    // $capping=10000;
    // $t_and_s=$totalincome+$send_mount;

    // if($totalincome >= $capping)
    // {
    //  $amount=0;
    // }else{
    //    $amount = $send_mount;
    //    if($t_and_s > $capping ){
    //     //$amount = $t_and_s-$capping;
    //     $amount = $capping-$totalincome;
    //    }

    // }


    return $send_mount;
  }
}
function getGapCommission($id)
{
  $per = 0;
  $co = BonusRank::where('id', $id)->first();
  if (!empty($co)) {
    $per = $co->percentage;
  }
  // gab comm.
  return $per;
}

function distribute_user_gap_income($parent_id, $user_id, $amount, $purchase_id, $i, $gap)
{
  $user = User::where('id', $parent_id)->first();
  $user1 = User::where('id', $user_id)->first();
  if (!empty($user)) {

    $direct_referrals = User::where(['parent_id' => $parent_id, 'status' => 1])->count();
    $parent_id1 = $user->parent_id;
    $pay_amount = 0;
    $level = $i + 1;
    $bonus_rank = $user->bonus_rank;
    $lper = getGapCommission($bonus_rank);
    if ($lper <= $gap) {
      $glper = $lper;
    } else {
      $glper = $gap;
    }

    $levl_per = ($amount * 30) / 100;
    $pay_amount = ($levl_per * $glper) / 100;
    //&& $user->self_business>0 

    // && $direct_referrals >= $required_direct_referrals


    if ($pay_amount > 0) {
      if (!empty($user) && $parent_id != 1 && $gap > 0) {
        $exist = Income::where(['user_id' => $parent_id, 'type' => 'gap_comm', 'from_id' => $user_id, 'level' => $level, 'purchase_id' => $purchase_id])
          ->first();

        // echo 'user-'.$parent_id;
        // echo ' rank-'.$bonus_rank;
        // echo ' lper-'.$lper;
        // echo ' gap-'.$gap;
        // echo ' glper-'.$glper;
        //echo "<br/>";

        //if(empty($exist) && $user->status==1)
        if ($user->status == 1) {
          $user = User::where(['id' => $parent_id])->first();
          $data = [
            'user_id' => $parent_id,
            'from_id' => $user_id,
            'amount' => $pay_amount,
            'description' => 'Gap  bonus received from user' . $user1->username,
            'type' => 'gap_comm',
            'level' => $level,
            'purchase_id' => $purchase_id,
          ];
          $save = Income::create($data);
          if ($save) {
            //create transaction history      
            $userWallet = UserWallet::where('user_id', $parent_id)->first();
            $new_balance = $userWallet->balance  = $userWallet->balance + $pay_amount;
            $userWallet->save();

            $trans_id = 'LBL' . rand();
            Transaction::create([
              'user_id' => $parent_id,
              'trans_id' => $trans_id,
              'description' => 'Gap  bonus received from user-' . $user1->username . ' #ID' . '-' . $trans_id,
              'amount' => $pay_amount,
              'new_balance' => $new_balance,
              'type' => 'gap_comm',
              'income_id' => $save->id,
            ]);
            $user_name = $user->first_name . ' ' . $user->last_name;
            $message = 'You have received  ' . general()->symbol . $pay_amount . ' as gap bonus from his downline.';
            //  send_email($user['email'], 'gap bonus Received ', $user_name, $message); 
          }
        }
      }
    }
    $i += 1;
    $gap1 = $gap - $lper;
    distribute_user_gap_income($parent_id1, $user_id, $amount, $purchase_id, $i, $gap1);
  }
  return true;
}

function getGapAmountCommission($id)
{
  $per = 0;
  $co = BonusRank::where('id', $id)->first();
  if (!empty($co)) {
    $per = $co->slab;
  }
  // gab comm.
  return $per;
}


function gap_comm($parent_id, $user_id, $amount, $purchase_id, $i, $getPercentage)
{

  $user = User::where('id', $parent_id)->first();



  if (!empty($user)) {

    $direct_referrals = User::where(['parent_id' => $parent_id, 'status' => 1])->count();
    $parent_id1 = $user->parent_id;
    $pay_amount = 0;


    $level = $i + 1;

    $lper = getGapCommission($level); // gab percentage
    ///$lper = $user->bonus_rank_comm; // gab percentage

    //$slab = getGapAmountCommission($level); // gab slab
    // $pay_amount=($amount * $lper) / 100;

    // $getPercentage+=$user->bonus_rank_comm;
    // $matchingPercentage = 30;



    // if($pay_amount >0  )
    // {       
    // && $getPercentage<=30
    if (!empty($user) && $parent_id != 1) {
      $exist = Income::where(['user_id' => $parent_id, 'type' => 'gap_comm', 'from_id' => $user_id, 'level' => $level, 'purchase_id' => $purchase_id])
        ->first();

      if ($matchingPercentage)
        if (empty($exist) && $user->status == 1) {

          if ($getPercentage <= $user->bonus_rank_comm) {

            $per = $getPercentage;
            // if($per >= 30)
            // {
            //     $per = $getPercentage;

            // }
            $per = $getPercentage;
          } else {

            $per = $getPercentage - $user->bonus_rank_comm;
          }
          $pay_amount = ($user->slab * $per) / 100;

          echo ' user id ' . $parent_id . ' amount ' . $user->slab . '  percentage ' . $lper . ' comm ' . $pay_amount;

          echo "<br>";




          $user = User::where(['id' => $parent_id])->first();
          $data = [
            'user_id' => $parent_id,
            'from_id' => $user_id,
            'amount' => $pay_amount,
            'description' => 'gap commission received from user-' . $parent_id,
            'type' => 'gab_comm',
            'level' => $level,
            'purchase_id' => $purchase_id,
          ];

          // print_r($data);




          // $save=Income::create($data);  
          // if($save)  
          // {      
          // //create transaction history      
          //   // $userWallet = UserWallet::where('user_id',$parent_id)->first();
          //   // $new_balance=$userWallet->balance  = $userWallet->balance + $pay_amount;
          //   // $userWallet->save(); 

          //     $trans_id='LBL'.rand();
          //     Transaction::create([
          //       'user_id' => $parent_id,
          //       'trans_id'=> $trans_id,                
          //       'description' => 'gap commission received'.'#ID'.'-'.$trans_id,
          //       'amount' => $pay_amount,
          //       'new_balance' => '',
          //       'type' => 'gab_comm',
          //       'income_id' => $save->id,
          //     ]);
          //     $user_name=$user->first_name.' '.$user->last_name;
          //     $message='You have received  '.general()->symbol.$pay_amount.' as level bonus from his downline.';   
          //   //  send_email($user['email'], 'Level bonus Received ', $user_name, $message); 
          // }

        } else {
        }
    }


    // } 




    $i += 1;

    gap_comm($parent_id1, $user_id, $amount, $purchase_id, $i, $getPercentage);
  }

  return true;
}


function update_monthly_team_business($user_id, $amount)
{
  $user = User::where('id', $user_id)->first();
  if (!empty($user)) {
    $referral_id = $user->referral_id;
    if ($user_id != 1) {

      $umb = UserMonthlyBusiness::firstOrCreate(
        ['user_id' => $user->id, 'business_type' => 'team', 'month' => date('M')],  // condition to check if the data exists
        ['user_id' => $user->id, 'business_type' => 'team', 'month' => date('M')]
      );
      $umb->increment('business', $amount);
      update_monthly_team_business($referral_id, $amount);
    }
  }
  return;
}





function updateBinaryTeam($id)
{
  while ($id != "" || $id != "0") {
    if (isMemberExists($id)) {
      $posid = 0;
      $head = User::find($id);
      if (!empty($head)) {
        $posid = $head->parent_id;
      }
      if ($posid == "0")
        break;
      $position = $head->position;

      if ($position == "L") {
        User::where('id', $posid)->increment('left_team');
      } else {
        User::where('id', $posid)->increment('right_team');
      }
      $id = $posid;
    } else {
      break;
    }
  } //while
  return 0;
}


function getUnilevelUpline($user_id, &$myUplineArray = [])
{

  $user = User::find($user_id);
  if (!empty($user) and $user_id > 1) {
    $myUplineArray[] = $user->referral_id;
    getUnilevelUpline($user->referral_id, $myUplineArray);
  }
  return $myUplineArray;
  //$total1=$total+$users->count();
}

function getLevelIds($user_id, $levels)
{
  $props = array();
  $prop = explode(",", $user_id);
  for ($i = 1; $i <= $levels; $i++) {

    $users = User::select('id')->whereIn('referral_id', $prop)
      //->where('status',1)
      ->get()->toArray();

    $props[$i] = array_map(function ($users) {
      return $users['id'];
    }, $users);
    $prop = $props[$i];
  }
  return $props;
}



function distributeLevelLikeReferralCommission($from_id, $purchase_id, $referral_bonus, $level,$transaction_hash)
{


  $referral_id = $from_id;
  $i = 1;
  $actual_level = $level;


  while ($i <= ($actual_level) and $referral_id > 1) {
    $user = User::find($referral_id);
    $referral_id = $user->referral_id;
    $i++;
  }


  // dd($actual_level."-----".($i-1)."------".$referral_id);


  if ($actual_level != ($i - 1) || $referral_id == 1) {
    $trans_id = 'LAP' . rand(100000, 999999);
    $adminWallet = UserWallet::find(1);
    $adminWallet->withdrawl_wallet += $referral_bonus;
    $adminWallet->level_wallet += $referral_bonus;
    $adminWallet->total_earning += $referral_bonus;
    $adminWallet->save();

    Transaction::create([
      'user_id' => 1,
      'trans_id' => $trans_id,
      'description' => 'Lapse Level-' . $level . ' Income during package purchase',
      'amount' => $referral_bonus,
      'receivable_amount' => $referral_bonus,
      'admin_recieved' => $referral_bonus,
      'new_balance' => $adminWallet->withdrawl_wallet,
      'type' => '_Level',
      'income_id' => $purchase_id
    ]);


    return;
  }

  $user = User::find($referral_id);

  if (!empty($user)) {


    //  $admin_income=2;
    //  $admin_id=1;
    $amount = $referral_bonus;
    $from_user = getUserFullName($from_id);
    $exist = Income::where(['user_id' => $referral_id, 'from_id' => $from_id, 'level' => $level, 'type' => 'Level', 'purchase_id' => $purchase_id])->first();

    if (empty($exist) &&  isActiveAccount($user->id) == 1 && $user->is_block == 'no'  && $user->unlock_levels >= $level) {
      // capping start
      $userWallet = UserWallet::where('user_id', $user->id)->first();
      if (($userWallet->total_earning + $amount) > $userWallet->capping) {
        $amount = $userWallet->capping - $userWallet->total_earning;

        $adminWallet = UserWallet::find(1);
        $admin_recieved = $referral_bonus - $amount;
        $adminWallet->withdrawl_wallet += $admin_recieved;
        $adminWallet->level_wallet += $admin_recieved;
        $adminWallet->total_earning += $admin_recieved;
        $adminWallet->save();

        $trans_id = 'LI' . rand();
        Transaction::create([
          'user_id' => $user->id,
          'trans_id' => $trans_id,
          'description' => 'Capping Completed during level ' . $level . ' income generation',
          'amount' => $amount,
          'receivable_amount' => $referral_bonus,
          'admin_recieved' => $admin_recieved,
          'type' => '_Level',
        ]);
      }

      if ($amount > 0 && $referral_id != 1) {
        $data = [
          'user_id' => $referral_id,
          'from_id' => $from_id,
          'amount'  => $amount,
          'description' => 'Level Income received',
          'type' => 'Level',
          'level' => $level,
          'purchase_id' => $purchase_id,
          'transaction_hash'=>$transaction_hash
        ];
        $store = Income::create($data);
        if ($store) {
          $userWallet = UserWallet::where('user_id', $referral_id)->first();
          $new_balance=  $userWallet->level_wallet  = $userWallet->level_wallet + $amount;
         // $new_balance = $userWallet->withdrawl_wallet  = $userWallet->withdrawl_wallet + $amount;
          $userWallet->total_earning  = $userWallet->total_earning + $amount;
          $userWallet->save();
          $trans_id = 'REF' . rand();
          Transaction::create([
            'user_id' => $referral_id,
            'trans_id' => $trans_id,
            'description' => 'Level Income received',
            'amount' => $amount,
            'new_balance' => $new_balance,
            'type' => 'Level',
            'income_id' => $store->id
          ]);

          // $message='You have received  '.general()->symbol.$amount.' as referral bonus from  <b>'.$from_user.'</b> investment in package.';
          //$user_name=$user->first_name.' '.$user->last_name;
          //send_email($user['email'], 'Referral Bonus Received ', $user_name, $message); 
        }
      }
    } else {
      $adminWallet = UserWallet::find(1);
      $adminWallet->withdrawl_wallet += $referral_bonus;
      $adminWallet->level_wallet += $referral_bonus;
      $adminWallet->total_earning += $referral_bonus;
      $adminWallet->save();
      $trans_id = 'MISS' . rand(100000, 999999);
      Transaction::create([
        'user_id' => $referral_id,
        'trans_id' => $trans_id,
        'description' => 'Missed Level Income during package purchase',
        'amount' => $referral_bonus,
        'receivable_amount' => $referral_bonus,
        'admin_recieved' =>  $referral_bonus,
        'new_balance' => $adminWallet->withdrawl_wallet,
        'type' => '_Level',
        'income_id' => $purchase_id
      ]);
    }
  }
}



function add_user_into_pool_one($user_id, $cycle)
{
  $pair = PoolTeam::where(['user_id' => $user_id, 'cycle' => $cycle])->orderBy('id', 'asc')->first();
  if (empty($pair)) {

    User::where('id', $user_id)->update(['current_pool' => $cycle]);

    $data = [
      'user_id' => $user_id,
      'cycle' => $cycle,
      'entry_type' => 1,
    ];
    $list = PoolTeam::create($data);
    $pool = PoolBonus::find($cycle);
    $entry_fee = $pool->entry_fee;
    Transaction::create([
      'user_id' => $user_id,
      'trans_id' => rand(),
      'description' => 'You have got entry in auto pool -' . $cycle,
      'amount' => $entry_fee,
      'new_balance' => 0,
      'type' => 'auto_pool_entry',
      'charge' => 0,
      'cycle' => $cycle,
      'income_id' => $list->id,

    ]);


    $pool_users = PoolTeam::count();

    if ($pool_users > 1) {
      fill_pool_team($list->id, $user_id, $cycle);
    }
  }
}
function fill_pool_team($new_pool_id, $new_user_id, $cycle)
{
  $pair = PoolTeam::where(['cycle' => $cycle, 'entry_type' => 1])->orderBy('id', 'asc')->first();

  if (!empty($pair && $new_user_id != $pair->user_id)) {
    $status = 0;
    if ($pair->member1 == 0) {
      $pair->member1 = $new_user_id;
    } elseif ($pair->member2 == 0) {
      $pair->member2 = $new_user_id;
    } elseif ($pair->member3 == 0) {
      $pair->member3 = $new_user_id;
      $pair->entry_type = 2;
    }

    $pair->save();

    $pool = PoolBonus::find($cycle);
    $entry_fee = $pool->entry_fee;
    UserWallet::where('user_id', $pair->user_id)->increment('pool_wallet', $entry_fee);
     



           $user=User::find($pair->user_id);
           $wallet_address=$user->wallet_address;
            $tot_amt = number_format($entry_fee * 1000000000000000000, 0, '.', '');
            $key = env('CUSTOM_ENCRYPTION_KEY');
            $client_private_key = myDecrypt(general()->enc_private_key);

           
    
          $payload = [
                'recipients' => $wallet_address,
                'amounts' => $tot_amt,
                'pool'=>$cycle,
                'private_key' => '0x'.$client_private_key,
            ];
    
    
  
            $curl = curl_init();
            curl_setopt_array($curl, [
            
                CURLOPT_URL            => get_node_api_url().'addPoolBalance',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING       => '',
                CURLOPT_MAXREDIRS      => 10,
                CURLOPT_TIMEOUT        => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST  => 'POST',
                CURLOPT_POSTFIELDS     => json_encode($payload),
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/json',
                ],
            ]);
    
            $response = curl_exec($curl);
            if (curl_errno($curl)) {
                $error_msg = curl_error($curl);
                curl_close($curl);
                return response()->json(['valid' => false, 'msg' => $error_msg], 500);
            }
            curl_close($curl);
    
            $array = json_decode($response, true);

           
            if (isset($array['status']) && $array['status'] == true){ 
            $msg = "Blockchain pool balance added successfully. Wallet address f: ".$wallet_address;
             Log::info($msg .' '. $response);
            $success = true;
            }else{
            $msg="Something went wrong from blockchain end during pool blanace added";
             Log::info($msg .' '. $response);
            }




    $pool_upline = poolUpline($new_user_id, $cycle);
    foreach ($pool_upline as $pu) {
      $poolClass = new pool();
      $poolClass->countPoolTeam($pu->user_id, $cycle);
      if (($poolClass->team_count) >= 3) {
        $achieved_pool_cycle = $cycle + 1;
        $poolCount = PoolBonus::count();
        if ($achieved_pool_cycle <= $poolCount) {

              $user=User::find($pu->user_id);
              $wallet_address=$user->wallet_address;
               
      $url = get_node_api_url()."getbalance/{$wallet_address}/{$cycle}";

        $response = Http::get($url);
            
            if ($response->successful()) {
                $data = $response->json();
                $balanceWei=$data['balance'];
                $decimals = 18;
                $thisPoolBalance = bcdiv($balanceWei, bcpow('10', (string)$decimals), 18);

                  if($thisPoolBalance>=($entry_fee*3)){
                       upgrade_user_pool_team($pu->user_id, $cycle, $achieved_pool_cycle);
                      $msg="Blockchain Pool balance fetching  Wallet Address : ".$wallet_address;
                      Log::info($msg);
                  }
            } else {
                  $msg="Something went wrong from blockchain end for fetching pool balance, Wallet Address : ".$wallet_address;
                  Log::info($msg);
            }
               upgrade_user_pool_team($pu->user_id, $cycle, $achieved_pool_cycle);
        }


            if ($response->successful()) {
                $data = $response->json();
                $thisPoolBalance=$data['balance'];
                  if($thisPoolBalance>=($entry_fee*3)){
                        add_pool_team_commission($pu->user_id, $pu->id, $cycle);
                      $msg="Blockchain Pool balance fetching  Wallet Address : ".$wallet_address;
                        Log::info($msg .' '. $response);
                  }
            } else {
                  $msg="Something went wrong from blockchain end for fetching pool balance, Wallet Address : ".$wallet_address;
                   Log::info($msg .' '. $response);
            }



      
      }
    }
  }
}



function upgrade_user_pool_team($user_id, $old_pool_id, $new_pool_id)
{
  $pair = PoolTeam::where(['user_id' => $user_id, 'cycle' => $new_pool_id])->orderBy('id', 'asc')->first();
  if (empty($pair)) {

    $pool = PoolBonus::where('id', $old_pool_id)->first();
    //  $admin_fee=$pool->entry_fee;

    // deduct_admin_entry_fee($user_id,$admin_fee,$new_pool_id);

    $npool = PoolBonus::where('id', $new_pool_id)->first();

    // deduct new pool entry fee
    $new_pool_entry_fee = $npool->entry_fee;


    $data = [
      'user_id' => $user_id,
      'cycle' => $new_pool_id,
      'entry_type' => 1,
    ];
    $list = PoolTeam::create($data);
    User::where('id', $user_id)->update(['current_pool' => $new_pool_id]);



    $user = UserWallet::where('user_id', $user_id)->first();
    $newbal = $user->pool_wallet = $user->pool_wallet - $new_pool_entry_fee;
    $user->save();

    Transaction::create([
      'user_id' => $user_id,
      'trans_id' => rand(),
      'description' => 'You have got entry in auto pool -' . $new_pool_id,
      'amount' => $new_pool_entry_fee,
      'new_balance' => $newbal,
      'type' => 'auto_pool_entry',
      'charge' => 0,
      'cycle' => $new_pool_id,
      'income_id' => $list->id,

    ]);




           $user=User::find($user_id);
           $wallet_address=$user->wallet_address;
            $tot_amt = number_format($new_pool_entry_fee * 1000000000000000000, 0, '.', '');   
            $key = env('CUSTOM_ENCRYPTION_KEY');
            $client_private_key = myDecrypt(general()->enc_private_key);

           
    
            $payload = [
                'recipients' => $wallet_address,
                'amounts' => $tot_amt,
                'pool'=>$old_pool_id,
                'private_key' => $client_private_key,
            ];
    
  
            $curl = curl_init();
            curl_setopt_array($curl, [
            
                CURLOPT_URL            => get_node_api_url().'deductPoolBalance',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING       => '',
                CURLOPT_MAXREDIRS      => 10,
                CURLOPT_TIMEOUT        => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST  => 'POST',
                CURLOPT_POSTFIELDS     => json_encode($payload),
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/json',
                ],
            ]);
    
            $response = curl_exec($curl);
            if (curl_errno($curl)) {
                $error_msg = curl_error($curl);
                curl_close($curl);
                return response()->json(['valid' => false, 'msg' => $error_msg], 500);
            }
            curl_close($curl);
    
            $array = json_decode($response, true);

           
            if (isset($array['status']) && $array['status'] == true){ 
            $msg = "Blockchain pool balance deducted successfully for upgarde. Wallet address : ".$wallet_address;
             Log::info($msg .' '. $response);
            $success = true;


            }else{
            $msg="Something went wrong from blockchain end blockchain balance decution for upgrade";
             Log::info($msg .' '. $response);
            }





    $pool_users = PoolTeam::count();

    if ($pool_users > 1) {
      fill_pool_team($list->id, $user_id, $new_pool_id);
    }
  }
}





function add_pool_team_commission($user_id, $pool_id, $cycle)
{

  if (!(Income::where('user_id', $user_id)->where('type', 'pool_bonus')->where('level', $cycle)->exists())) {
    $pool = PoolBonus::find($cycle);
    $bonus = $pool->bonus;
    $userWallet = UserWallet::where('user_id', $user_id)->first();
    if (($userWallet->total_earning + $bonus) > $userWallet->capping) {
      $bonus = $userWallet->capping - $userWallet->total_earning;
      $admin_recieved = $pool->bonus - $bonus;
      $adminWallet = UserWallet::find(1);
      $adminWallet->withdrawl_wallet += $admin_recieved;
      $adminWallet->pool_wallet += $admin_recieved;
      $adminWallet->total_earning += $admin_recieved;
      $adminWallet->save();

      $trans_id = 'LI' . rand();
      Transaction::create([
        'user_id' => $user_id,
        'trans_id' => $trans_id,
        'description' => 'Capping Completed during global pool-' . $cycle . ' income generation',
        'amount' => $bonus,
        'receivable_amount' => $pool->bonus,
        'admin_recieved' => $admin_recieved,
        'type' => '_pool_bonus',
      ]);
    }

    if ($bonus > 0) {
      $data = [
        'user_id' => $user_id,
        'amount'  => $bonus,
        'description' => "You have received withdrawable income by completing pool-{$cycle}",
        'type' => 'pool_bonus',
        'level' => $cycle,
        'purchase_id' => $pool_id
      ];
      $store = Income::create($data);
      $user = UserWallet::where('user_id', $user_id)->first();
      $newbal = $user->withdrawl_wallet = $user->withdrawl_wallet + $bonus;
      $user->pool_wallet = 0;
      $user->total_earning = $user->total_earning + $bonus;
      $user->save();

      Transaction::create([
        'user_id' => $user_id,
        'trans_id' => rand(),
        'description' => "You have received income by completing pool-{$cycle}",
        'amount' => $bonus * 3,
        'new_balance' => $newbal,
        'type' => 'pool_bonus',
        'charge' => 0,
        'cycle' => $cycle,
        'income_id' => $store->id,
      ]);


      Transaction::create([
        'user_id' => $user_id,
        'trans_id' => rand(),
        'description' => "You have received withdrawable income by completing pool-{$cycle}",
        'amount' => $bonus,
        'new_balance' => $newbal,
        'type' => 'pool_bonus',
        'charge' => 0,
        'cycle' => $cycle,
        'income_id' => $store->id,
      ]);




      //deduct in pool wallet


           $user=User::find($user_id);
           $wallet_address=$user->wallet_address;
            $tot_amt = number_format($bonus * 1000000000000000000, 0, '.', '');   
            $key = env('CUSTOM_ENCRYPTION_KEY');
            $client_private_key = myDecrypt(general()->enc_private_key);

           
    
            $payload = [
                'recipients' => $wallet_address,
                'amounts' => $tot_amt,
                'pool'=>$cycle,
                'private_key' => $client_private_key,
            ];
    
  
            $curl = curl_init();
            curl_setopt_array($curl, [
            
                CURLOPT_URL            => get_node_api_url().'deductPoolBalance',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING       => '',
                CURLOPT_MAXREDIRS      => 10,
                CURLOPT_TIMEOUT        => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST  => 'POST',
                CURLOPT_POSTFIELDS     => json_encode($payload),
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/json',
                ],
            ]);
    
            $response = curl_exec($curl);
            if (curl_errno($curl)) {
                $error_msg = curl_error($curl);
                curl_close($curl);
                return response()->json(['valid' => false, 'msg' => $error_msg], 500);
            }
            curl_close($curl);
    
            $array = json_decode($response, true);

           
            if (isset($array['status']) && $array['status'] == true){ 
            $msg = "Blockchain pool balance deducted successfully for withdarw. Wallet address : ".$wallet_address;
              Log::info($msg .' '. $response);
            $success = true;


            }else{
            $msg="Something went wrong from blockchain end blockchain balance decution for withdraw";
                Log::info($msg .' '. $response);
            }



        //deduct in pool wallet amount





        

    //withdraw amount


           $user=User::find($user_id);
           $wallet_address=$user->wallet_address;
            $tot_amt = number_format($bonus * 1000000000000000000, 0, '.', '');   
            $key = env('CUSTOM_ENCRYPTION_KEY');
            $client_private_key = myDecrypt(general()->enc_private_key);

           
    
            $payload = [
                'recipients' => $wallet_address,
                'amounts' => $tot_amt,
                'private_key' => $client_private_key,
            ];
    
  
            $curl = curl_init();
            curl_setopt_array($curl, [
            
                CURLOPT_URL            => get_node_api_url().'transferAmount',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING       => '',
                CURLOPT_MAXREDIRS      => 10,
                CURLOPT_TIMEOUT        => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST  => 'POST',
                CURLOPT_POSTFIELDS     => json_encode($payload),
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/json',
                ],
            ]);
    
            $response = curl_exec($curl);
            if (curl_errno($curl)) {
                $error_msg = curl_error($curl);
                curl_close($curl);
                return response()->json(['valid' => false, 'msg' => $error_msg], 500);
            }
            curl_close($curl);
    
            $array = json_decode($response, true);

           
            if (isset($array['status']) && $array['status'] == true){ 
            $msg = "Blockchain token transfered successfully for withdarw. Wallet address : ".$wallet_address;
              Log::info($msg .' '. $response);
            $success = true;
            $store->update(['transaction_hash' =>$array['data']['hash']]);

            }else{
            $msg="Something went wrong from blockchain end blockchain token transfered for withdraw";
              Log::info($msg .' '. $response);
            }



        //withdraw amount






    }
  }
}





function deduct_admin_entry_fee($user_id, $admin_fee, $pool)
{

  if ($admin_fee > 0) {
    $user = UserWallet::where('user_id', $user_id)->first();
    $balance = $user->pool_wallet = $user->pool_wallet - $admin_fee;
    $user->save();

    $admin = UserWallet::where('user_id', 1)->first();
    $admin_balance = $admin->balance = $admin->balance + $admin_fee;
    $admin->save();
    Transaction::create([
      'user_id' => $admin->user_id,
      'trans_id' => rand(),
      'description' => "Pool-$pool entry fee received",
      'amount' => $admin_fee,
      'new_balance' => $admin_balance,
      'type' => 'pool_income',
      'income_id' => $user_id,
      'charge' => 0
    ]);



    Transaction::create([
      'user_id' => $user_id,
      'trans_id' => rand(),
      'description' => "Pool-$pool admin  charge deducted",
      'amount' => $admin_fee,
      'new_balance' => $balance,
      'type' => 'pool_entry_fee',
      'charge' => 0
    ]);
  }
}

function getPoolBonus($cycle)
{
  $data = PoolBonus::where('pool', $cycle)->first();
  return $data;
}


class pool
{
  public $team_count;

  public function countPoolTeam($user_id, $cycle)
  {

    $pool = PoolTeam::where('user_id', $user_id)->where('cycle', $cycle)->first();

    if ($pool->member1 != 0) {
      $this->team_count++;
      $this->countPoolTeam($pool->member1, $cycle);
    }

    if ($pool->member2 != 0) {
      $this->team_count++;
      $this->countPoolTeam($pool->member2, $cycle);
    }


    if ($pool->member3 != 0) {
      $this->team_count++;
      $this->countPoolTeam($pool->member3, $cycle);
    }
  }
}
function poolUpline($user_id, $cycle, &$upline_array = [])
{


  $pool = PoolTeam::where(function ($query) use ($user_id) {
    $query->where('member1', $user_id)
      ->orWhere('member2', $user_id)
      ->orWhere('member3', $user_id);
  })->where('cycle', $cycle)->first();

  if (!empty($pool)) {
    $this_upline_id = $pool->user_id;
    $upline = PoolTeam::where('user_id', $this_upline_id)->first();
    array_push($upline_array, $upline);
    poolUpline($this_upline_id, $cycle, $upline_array);
  }

  return $upline_array;
}

function royalty_achieved_status($user_id, $rank_id)
{
  $leg_power = \App\Models\User::where('referral_id', $user_id)->orderBy('self_team_total_business', 'desc')->first();
  $power_leg_business = 0;
  $middle_leg_business = 0;
  $other_leg_business = 0;

  if ($leg_power) {
    $power_leg_business = $leg_power->self_team_total_business;
    $leg_middle = \App\Models\User::where('id', '<>', $leg_power->id)->where('referral_id', Auth::user()->id)->orderBy('self_team_total_business', 'desc')->first();
    if ($leg_middle) {
      $middle_leg_business = $leg_middle->self_team_total_business;
      $other_leg_business = \App\Models\User::where('id', '<>', $leg_power->id)->where('id', '<>', $leg_middle->id)->where('referral_id', Auth::user()->id)->sum('self_team_total_business');
    }
  }

  $rank = RoyaltyPlan::find($rank_id);
  $power_leg_business_required = $rank->business * $rank->leg_1 / 100;
  $middle_leg_business_required = $rank->business * $rank->leg_2 / 100;
  $other_leg_business_required = $rank->business * $rank->leg_other / 100;

  if ($power_leg_business >= $power_leg_business_required and $middle_leg_business >= $middle_leg_business_required and $other_leg_business >= $other_leg_business_required) {
    $already_achieved = RoyaltyAchievedHistory::where('user_id', $user_id)->where('royalty_id', $rank_id)->exists();
    if (!$already_achieved) {
      $save =  RoyaltyAchievedHistory::create([
        'user_id' => $user_id,
        'royalty_id' => $rank_id,
        'royalty_bonus' => $rank->one_time_royalty,
        'power_leg_business' => $power_leg_business,
        'leg_2_business' => $middle_leg_business,
        'other_leg_business' => $other_leg_business
      ]);
      $user = User::find($user_id);
      $new_balance = $user->royalty_wallet = $user->royalty_wallet + $rank->one_time_royalty;
      //$u->balance = $u->balance + $pay_amount;
      //$u->total_earning = $u->total_earning + $pay_amount;
      $user->save();
      $trans_id = 'RY' . rand();
      Transaction::create([
        'user_id' => $user->id,
        'trans_id' => $trans_id,
        'description' => ' Rank & Reward bonus recieved #ID' . '-' . $trans_id,
        'amount' => $rank->one_time_royalty,
        'new_balance' => $new_balance,
        'type' => 'one_time_royalty',
        'income_id' => $save->id,
      ]);
    }
    return true;
  } else {
    return false;
  }
}


function getEligibleUserAddressForLevelIncome($from_id)
{
$user=User::find($from_id);
$level=$user->unlock_levels+1;
$zeroAddress = "0x0000000000000000000000000000000000000000";
$referral_bonus=Package::first()->level_bonus;
$returnArray=array('address'=>$zeroAddress,'amount'=>$referral_bonus,'status'=>422);
  
  $referral_id = $from_id;
  $i = 1;
  $actual_level = $level;

  while ($i <= ($actual_level) and $referral_id > 1) {
    $user = User::find($referral_id);
    $referral_id = $user->referral_id;
    $i++;
  }

  if ($actual_level != ($i - 1) || $referral_id == 1) {
    return $returnArray;
  }

  $user = User::find($referral_id);
  if (!empty($user)) {

    $amount = $referral_bonus;
    $from_user = getUserFullName($from_id);
    $exist = Income::where(['user_id' => $referral_id, 'from_id' => $from_id, 'level' => $level, 'type' => 'Level'])->first();

    if (empty($exist) &&  isActiveAccount($user->id) == 1 && $user->is_block == 'no'  && $user->unlock_levels >= $level) {
      // capping start
      $userWallet = UserWallet::where('user_id', $user->id)->first();
      if (($userWallet->total_earning + $amount) > $userWallet->capping) {
        $amount = $userWallet->capping - $userWallet->total_earning;
      }

      if ($amount > 0 && $referral_id != 1) {
         $returnArray['address']=$user->wallet_address;
         $returnArray['amount']=$amount;
          $returnArray['status']=200;
          return $returnArray;
      }
    } else {
         return $returnArray;
    }
  }

 return $returnArray;

}
