<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\General;
use App\Models\User;
use App\Models\LevelCommission;
use App\Models\Rank;
use App\Models\TokenSetting;
use App\Models\TokenLog;
use App\Models\Reward;
use App\Models\Gateway;
use App\Models\PairingBonus;
use App\Models\Package;
use App\Models\Question;
use App\Models\GameSetiing;
use App\Models\RoyaltyPlan;
use Auth;
use DB;



//use Intervention\Image\Facades\Image;
//use config;
class GeneralController extends Controller
{
    //
  public function __construct()
  {
    $this->middleware('auth');
}
public function general_setting()
{
    $data['page_title']='General Setting';
    $data['general']=General::first();
    return view('manage.admin.general.index',$data);
}
public function smtp_setting()
{
    $data['page_title']='SMTP Setting';
    $data['general']=General::first();
    return view('manage.admin.general.smtp_setting',$data);
}
public function setEnv($name, $value)
{
   $general = General::find(1);
   $path = base_path('.env');
   if (file_exists($path)) {
    $val1=config('myconfig.'.$name);
    file_put_contents($path, str_replace(
        $name . '=' . $val1, $name . '=' . $value, file_get_contents($path)
    ));
}
}

 public function update_smtp_setting(Request $request)
    {
        $success = false;
        $url = '';
        $msg = '';
        $general = General::find(1);
        $general->smtp_username = $request->smtp_username;
        $general->smtp_password = $request->smtp_password;
        $general->smtp_host = $request->smtp_host;
        $general->smtp_port = $request->smtp_port;
        $general->smtp_enctype = $request->smtp_enctype;
        $general->smtp_driver = $request->smtp_driver;
        $save = $general->save();
        if ($save) {
            $this->setEnv('MAIL_ENCRYPTION', $request->smtp_enctype);
            $this->setEnv('MAIL_DRIVER', $request->smtp_driver);
            $this->setEnv('MAIL_HOST', $request->smtp_host);
            $this->setEnv('MAIL_PORT', $request->smtp_port);
            $this->setEnv('MAIL_USERNAME', $request->smtp_username);
            $this->setEnv('MAIL_PASSWORD', $request->smtp_password);
            $this->setEnv('MAIL_FROM_ADDRESS', $request->smtp_username);
            \Artisan::call('cache:clear');
            \Artisan::call('view:clear');
            \Artisan::call('config:cache');
            \Artisan::call('route:clear');
            $success = true;
            $msg = "SMTP updated successfully";
            $url = url("admin/smtp-setting");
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


public function testEmailSend(Request $request)
{
  $success=false;
  $url='';
  $msg='';
  $to=$request->email; 
  if(!empty($to))
  {
    $subject="Test Email";
    $name="User";
    $message="Hello dear this is testing email from CMACHINE";
    $send=send_email($to, $subject, $name, $message);
    $success = true;
    $msg = "Email send successfully";
    $url = url("admin/smtp-setting");
          // if($send)
          //  {
          //     $success = true;
          //      $msg = "Email send successfully";
          //     $url = url("admin/smtp-setting");
          //  }else{
          //     $msg = "Server busy please try later";
          //  }
}else{
    $msg = "Email could not be empty";
}
echo json_encode(
    array(
        'valid'=>$success,
        'msg'=>$msg,
        'url'=>$url,
    )
);
}
public function privacy_policy_setting()
{
    $data['page_title']='Privacy Policy';
    $data['general']=General::first();
    return view('manage.admin.general.policy_setting',$data);
}
public function email_template()
{
    $data['page_title']='Email Template';
    $data['general']=General::first();
    return view('manage.admin.general.email_template',$data);
}
public function updateTemplate(Request $request, $id)
{
  $general=General::find($id);    
  $general->from_email=$request->from_email;
  $general->email_template=$request->email_template;     
  if($general->save())
  {
     return redirect()->back()->with('msg', 'Template updated successfully');  
 }
 else{
     return redirect()->back()->with('delmsg', 'Server busy please try later');  
 }
} 
public function updateprivacy_policy(Request $request, $id)
{
  $general=General::find($id);    
  $general->privacy_policy=$request->privacy_policy;
  if($general->save())
  {
     return redirect()->back()->with('msg', 'Privacy policy updated successfully');  
 }
 else{
     return redirect()->back()->with('delmsg', 'Server busy please try later');  
 }
}
public function update_general_setting(Request $request)
{
 $success=false;
 $url='';
 $msg='';
 $general = General::find(1);
 $general->web_title=$request->web_title;
 // if($general->enc_private_key != $request->enc_private_key)
 // {
 //    $general->enc_private_key = encrypt($request->enc_private_key);
 // }
  
  
  $post_admin_key      = $request->enc_private_key;
           
if($general->enc_private_key){
    $admin_key  = myDecrypt($general->enc_private_key);
    $admin_key2 = myDecrypt($post_admin_key);
    if($admin_key != $admin_key2){ 
        $general->enc_private_key = myEcnrypt($post_admin_key);
    }
}else{
    $general->enc_private_key = myEcnrypt($post_admin_key);
}
  
$general->currency=$request->currency;
  $general->investment_amount=$request->investment_amount;
  $general->roi_percentage=$request->roi_percentage;
  $general->per_day_binary_capping=$request->per_day_binary_capping;
  $general->binary_pair_commission=$request->binary_pair_commission;

$general->cur_sym=$request->symbol;
$general->symbol=$request->symbol;
$general->is_registration_enable=$request->is_registration_enable;
$general->registration_message=$request->registration_message;
//$general->package_password=$request->package_password;
if($request->file('logo'))
{
 $path = public_path('uploads/logo/');
 $link = $path . $general->logo ;
 if (file_exists($link)) {
    @unlink($link);
}
$logo = time().'_logo.'.$request->logo->extension();
$request->logo->move(public_path('uploads/logo'), $logo);
$general->logo =$logo ;
}
if($request->file('favicon'))
{
 $path = public_path('uploads/logo/');
 $link = $path . $general->icon ;
 if (file_exists($link)) {
    @unlink($link);
}
$favicon = time().'_favicon.'.$request->favicon->extension();
$request->favicon->move(public_path('uploads/logo'), $favicon);
$general->icon =$favicon ;
}
$save=$general->save();
if( $save)
{
    $success = true;
    $msg = "Setting updated successfully";
    $url = url("admin/general-settings");
}else{
    $msg = "Server busy please try later";
}
echo json_encode(
    array(
        'valid'=>$success,
        'msg'=>$msg,
        'url'=>$url,
    )
);
}
public function update_charge_setting(Request $request)
{
  $success=false;
  $url='';
  $msg='';
  $general = General::find(1);         
    
  $general->admin_fee=$request->admin_fee;
  $general->widthraw_fee=$request->widthraw_fee;
  $general->min_withdraw=$request->min_withdraw;
  $general->max_withdraw=$request->max_withdraw;
  /*
  $general->is_withdraw_enable=$request->is_withdraw_enable;
 */
  $save=$general->save();
  if( $save)
  {
      $success = true;
      $msg = "Setting updated successfully";
      $url = url("admin/charge-setting");
  }else{
      $msg = "Server busy please try later";
  }
  echo json_encode(
    array(
        'valid'=>$success,
        'msg'=>$msg,
        'url'=>$url,
    )
);
}
public function charge_setting()
{
    $data['page_title']='Charges & Fees';
    $data['general']=General::first();
    return view('manage.admin.general.charge',$data);
}



public function gateway_setting()
{
    $data['page_title']='Gateway Setting';
    $data['gateways']=Gateway::where('id',10)->get();
    return view('manage.admin.general.gateway_setting',$data);
}


public function updateGateway(Request $request, $id)
{
     // echo "<pre>";print_r($request->all());die;
    $this->validate($request,array(          
        'name' => 'required',
        'mode' => 'required',
        'val1' => 'required',
        'val2' => 'required',
        'val3' => 'required'),
       array(
         'name.required' => 'Gateway name required',
         'mode.required' => 'Payment mode required',
         'val1.required' => 'Merchant Id required',
         'val2.required' => 'Verify key required',
         'val3.required' => 'Secret key required'
       )

     );
    $gateway=Gateway::find($id);
    $gateway->name=$request->name;
    $gateway->mode=$request->mode;
    $gateway->val1=$request->val1;
    $gateway->val2=$request->val2;
    $gateway->val3=$request->val3;
   
    if($gateway->save())
    {
     return redirect()->back()->with('msg', 'Setting updated successfully');  
    }
    else{
     return redirect()->back()->with('delmsg', 'Server busy please try later');  
    }
}

public function pair_bonus_setting()
{
    $data['page_title']='Pairing Bonus';
    $data['pairs']=PairingBonus::get();
    $data['packs']=Package::get();
    return view('manage.admin.general.pair_setting',$data);
}

public function update_pair_pvs_setting(Request $request, $id)
{
   
    $this->validate($request,array(          
        'pv_data'=>'required'
         ),array(
            'pv_data.required'=>'Please add PV amount'
        ));
    
    $pv_data=$request->pv_data;

    if(!empty($pv_data))
    {
        foreach ($pv_data as $key => $pv) {
            
            $rid=$key+1;
            $data['matching_pv']=$pv;
            $save=PairingBonus::where('id',$rid)->update($data);
        }
        
        if($save)
        {
         return redirect()->back()->with('msg', 'PV updated successfully');  
        }
        else{
         return redirect()->back()->with('delmsg', 'Server busy please try later');  
        }
    }
    
       
        
}


public function update_pair_bonus_setting(Request $request, $id)
{
   
    $this->validate($request,array(          
        'bonus'=>'required'
         ),array(
            'bonus.required'=>'Please add pair bonus PV wise'
        ));
    
    $reward_bonus=$request->bonus;
    $pair=DB::table('pairing_bonus')->where('package_id',$id)->first();
    if(!empty($pair))
    {
        $data['reward_bonus']=json_encode($reward_bonus);
        $data['updated_at']=date('Y-m-d H:i:s');

        $save=DB::table('pairing_bonus')->where('package_id',$id)->update($data);
    }else{
        $data['package_id']=$id;
        $data['reward_bonus']=json_encode($reward_bonus);
        $data['updated_at']=date('Y-m-d H:i:s'); 
        $data['created_at']=date('Y-m-d H:i:s'); 

        $save=DB::table('pairing_bonus')->insert($data);
    }
    
    
    if($save)
    {
     return redirect()->back()->with('msg', 'Bonus updated successfully');  
    }
    else{
     return redirect()->back()->with('delmsg', 'Server busy please try later');  
    }
}


public function level_commission()
{
    $data['page_title']='Level Commission';
    $data['levels']=LevelCommission::get();
    return view('manage.admin.general.level_setting',$data);
}

public function updateCommission(Request $request, $id)
{
     // echo "<pre>";print_r($request->all());die;
    $this->validate($request,array(          
        'commission' => 'required',
      //  'roi_royalty_bonus' => 'required',
         //'downline_users' => 'required|numeric',
        //    'total_sale' => 'required',
           // 'reward_amount' => 'required',            
            //'prize' => 'required',            
    ));
    $level=LevelCommission::find($id);
      //$level->total_sale=$request->total_sale;
     // $level->rank=$request->rank;
    $level->direct_referrals=isset($request->downline_users)?$request->downline_users:0;
   // $level->roi_royalty_bonus=$request->roi_royalty_bonus;
    $level->commission=isset($request->commission)?$request->commission:0;
     // $level->reward_amount=isset($request->reward_amount)?$request->reward_amount:0;
     $level->prize=isset($request->prize)?$request->prize:'';
    if($level->save())
    {
     return redirect()->back()->with('msg', 'Setting updated successfully');  
 }
 else{
     return redirect()->back()->with('delmsg', 'Server busy please try later');  
 }
}


public function reward_setting()
{
    $data['page_title']='Reward Settings';
    $data['ranks']=Reward::join('ranks','ranks.id','rewards.rank_id')->select('rewards.*','ranks.rank_name')->get();
    return view('manage.admin.general.reward_setting',$data);
}

public function reward_update($id)
{
    $data['page_title']='Reward Settings';
    $data['rank']=Reward::where('rewards.id',$id)->join('ranks','ranks.id','rewards.rank_id')->select('rewards.*','ranks.rank_name')->first();
    $data['pre_ranks']=0;
    if($id>1)
    {
        $new_rank_id=$data['rank']->rank_id-1;
        $data['pre_rank']=Rank::where('id',$new_rank_id)->first();  
    }
   
    return view('manage.admin.general.reward_update',$data);
}



public function updateReward(Request $request, $id)
{

    $success=false;
   $url='';
   $msg=''; 
     // echo "<pre>";print_r($request->all());die;
    $this->validate($request,array(          
        'pre_rank' => 'required|numeric',
        'personal_pv' => 'required|numeric',
        
        'prize' => 'required'
    ),array( 
            'pre_rank.required' => 'Requirement field is required',
            'personal_pv.required' => 'Level gap bonus is required',
            'prize.required' => 'Reward/Gift name is required',
            
       ));


    $rank=Reward::find($id);    
    $rank->pre_rank=$request->pre_rank;  
    $rank->personal_pv=$request->personal_pv;     
    $rank->group_bv=$request->group_bv;  
    $rank->self_bv=$request->self_bv;  
    $rank->cash_incentive=$request->cash_incentive;  
    $rank->prize=$request->prize;  
   
     if($rank->save())
     {
      $msg='Reward setting updated successfully';
       $success=true;  
       $url=url('admin/reward-setting');  
     }
     else{
         $msg='Server busy please try later';  
     }

    

   echo json_encode(
            array(
                'valid'=>$success,
                'msg'=>$msg,
                'url'=>$url,
                )
             );

}


public function rank_setting()
{
    $data['page_title']='Maintenance Ranks Settings';
    $data['ranks']=Rank::where('id','>','2')->get();
    return view('manage.admin.general.rank_setting',$data);
}


public function rank_update($id)
{
    $data['page_title']='Maintenance Rank Settings';
    $data['rank']=Rank::find($id);
    $data['pre_ranks']=0;
    if($id>1)
    {
        $new_rank_id=$id-1;
        $data['pre_ranks']=Rank::where('id',$new_rank_id)->get();  
    }
   
    return view('manage.admin.general.rank_update',$data);
}


public function updateRank(Request $request, $id)
{

    $success=false;
   $url='';
   $msg=''; 
     // echo "<pre>";print_r($request->all());die;
    $this->validate($request,array(          
        'rank_name' => 'required',
        'personal_pv' => 'required|numeric',
        'level_bonus' => 'required|numeric',
        'direct_bonus' => 'required|numeric'
    ),array( 
            'rank_name.required' => 'Rank name is required',
            'direct_bonus.required' => 'Level gap bonus is required',
            'direct_bonus.numeric' => 'Level gap bonus should be numeric value', 
            'level_bonus.required' => 'Matching bonus is required',
            'level_bonus.numeric' => 'Matching bonus should be numeric value',
       ));

    $total_per=array_sum($request->level_per);

   if($total_per > $request->level_bonus)
   {
       $msg = "Levels % is greater than matching bonus";
       
   }
   elseif($total_per < $request->level_bonus)
   {
       $msg = "Levels % is less than matching bonus";
      
   }
   elseif(!empty($request->pre_rank_id) && empty($request->pre_rank_no))
   {
       $msg = "Please enter no. of pre rank members";
      
   }
   elseif(empty($request->pre_rank_id) && !empty($request->pre_rank_no))
   {
       $msg = "Please select pre rank also";
      
   }
   else{

    $rank=Rank::find($id);    
    $rank->rank_name=$request->rank_name;  
    $rank->personal_pv=$request->personal_pv;     
    $rank->level_bonus=$request->level_bonus;  
    $rank->direct_bonus=$request->direct_bonus;  
    $rank->pre_rank_id=$request->pre_rank_id;  
    $rank->pre_rank_no=$request->pre_rank_no;  
    $rank->level_per=json_encode($request->level_per);  
     if($rank->save())
     {
      $msg='Rank setting updated successfully';
       $success=true;  
       $url=url('admin/rank-setting');  
     }
     else{
         $msg='Server busy please try later';  
     }

    }

   echo json_encode(
            array(
                'valid'=>$success,
                'msg'=>$msg,
                'url'=>$url,
                )
             );

}
 

public function delete_rank_level(Request $request)
 {
   $success=false;
   $url='';
   $msg='';
   if(!empty($request->pid))
     {
         $index=$request->index;
         $package=Rank::where('id',$request->pid)->first();         
         $level_percentage=json_decode($package->level_per);
         unset($level_percentage[$index]);
         $items=$level_percentage;
        $package->level_per=json_encode($items);
        $package->save();
        $success=true;
     }
   echo json_encode(
            array(
                'valid'=>$success,
                'msg'=>$msg,
                'url'=>$url,
                )
             );
 }






    ///// sumit
public function social_link()
{
    $data['page_title']='Soial Media';
    $data['general']=General::first();
    return view('manage.admin.front_interface.social_link.index',$data);
}



public function updatesocial_link(Request $request, $id)
{
  $request->validate([
        'facebook_link'=>'required',
        'twitter_link'=>'required',
        'linkedin_link'=>'required',
        'instagram_link'=>'required',
        'telegram_link'=>'required',
    ]);
  $general=General::find($id);    
  $general->facebook_link=$request->facebook_link;
  $general->twitter_link=$request->twitter_link;
  //$general->gmail_link=$request->gmail_link;
  $general->linkedin_link=$request->linkedin_link;
  $general->instagram_link=$request->instagram_link;
  $general->telegram_link=$request->telegram_link;
  if($general->save())
  {
     return redirect()->back()->with('msg', 'Address Update successfully');  
 }
 else{
     return redirect()->back()->with('delmsg', 'Server busy please try later');  
 }
}
public function contact_us()
{
    $data['page_title']='Address';
    $data['general']=General::first();
    return view('manage.admin.front_interface.contact_us.index',$data);
}
public function updatecontact_us(Request $request, $id)
{
  $general=General::find($id);    
  $general->address=$request->address;
  if($general->save())
  {
     return redirect()->back()->with('msg', 'Address Update successfully');  
 }
 else{
     return redirect()->back()->with('delmsg', 'Server busy please try later');  
 }
}
public function footer_content()
{
    $data['page_title']='Footer-content';
    $data['general']=General::first();
    return view('manage.admin.front_interface.footer_content.index',$data);
}
public function updatefooter_content(Request $request, $id)
{
   $request->validate([
        'footer_content'=>'required',
        'copy_right_text'=>'required',
    ]);
  $general=General::find($id);    
  $general->footer_content=$request->footer_content;
  $general->copy_right_text=$request->copy_right_text;
  $general->get_started_text=$request->get_started_text;
  if($request->file('help_banner'))
    {
     $image = time().'.'.$request->help_banner->extension();
     $request->help_banner->move(public_path('uploads/banner'), $image);
     $general->help_banner =$image;
    }
  if($general->save())
  {
     return redirect()->back()->with('msg', 'Footer Content Update successfully');  
 }
 else{
     return redirect()->back()->with('delmsg', 'Server busy please try later');  
 }
}
public function ad_aggrement()
{
    $data['page_title']='Ad-aggrement';
    $data['general']=General::first();
    return view('manage.admin.front_interface.ad_aggrement.index',$data);
}
public function updatead_aggrement(Request $request, $id)
{
  $general=General::find($id);    
  $general->ad_aggrement=$request->ad_aggrement;
  if($general->save())
  {
     return redirect()->back()->with('msg', 'Ad-Agreement Update successfully');  
 }
 else{
     return redirect()->back()->with('delmsg', 'Server busy please try later');  
 }
}
public function tech_policy()
{
    $data['page_title']='Tech-Policy';
    $data['general']=General::first();
    return view('manage.admin.front_interface.tech_policy.index',$data);
}
public function updatetech_policy(Request $request, $id)
{
  $general=General::find($id);    
  $general->tech_policy=$request->tech_policy;
  if($general->save())
  {
     return redirect()->back()->with('msg', 'Tech-Policy Update successfully');  
 }
 else{
     return redirect()->back()->with('delmsg', 'Server busy please try later');  
 }
}
public function use_policy()
{
    $data['page_title']='Accept Use Policy';
    $data['general']=General::first();
    return view('manage.admin.front_interface.use_policy.index',$data);
}
public function updateuse_policy(Request $request, $id)
{
  $general=General::find($id);    
  $general->use_policy=$request->use_policy;
  if($general->save())
  {
     return redirect()->back()->with('msg', 'Use-policy Update successfully');  
 }
 else{
     return redirect()->back()->with('delmsg', 'Server busy please try later');  
 }
}
    ##vikas
public function PackagePassword(){
   $data['page_title']='Package Password';
   $data['general']=General::first();
   return view('manage.admin.general.package_password',$data);
}
public function update_package_pass(Request $request)
{        
    $user =User::where('id',Auth::user()->id)->first();
    if(Hash::check($request->oldpasswrod, $user->package_password)==true){
      if($request->password_confirmation != $request->password){
        return redirect()->back()->with("error","New password & confirm password will be same");
    }
    $request->validate([
      'password'=>'required',
      'password'=>'required|min:6|max:15|confirmed',
  ]);
    $pass=$request->password;
    $user->package_password = Hash::make($pass);   
    $user->save();
    if($user){
      return redirect()->back()->with("success","Password updated successfully");
  }else{
     return redirect()->back()->with("error","Server busy, please try later");
 } 
}else{
 return redirect()->back()->with("error","Old Password Not Match");
}
}
// endsumit 
  public function welcome_template()
{
    $data['page_title']='Welcome Template';
    $data['general']=General::first();
          $data['qnas'] = Question::all(); // fetch all for global use

    return view('manage.admin.general.welcome_template',$data);
}
public function update_welcome_template(Request $request, $id)
{
  $general=General::find($id);    
  $general->welcome_template=$request->welcome_template;  
   $general->website_template=$request->website_template;     
  $general->legal_template=$request->legal_template;     

//   if($request->file('image'))
//       {
//         $image = time().'.'.$request->image->extension();
//         $request->image->move(public_path('uploads/welcome'), $image);
//         $general->welcome_temp_bg =$image ;
//     }
  if($general->save())
  {
     return redirect()->back()->with('msg', 'Template updated successfully');  
 }
 else{
     return redirect()->back()->with('delmsg', 'Server busy please try later');  
 }
}







// question start

  public function Update_question(Request $request)
    {
        $validated = $request->validate([
            'questions'   => 'required|array|min:1',
            'questions.*' => 'required|string',
            'answers'     => 'required|array|min:1',
            'answers.*'   => 'required|string',
        ]);

        // Delete all existing QnAs before updating
        Question::truncate();

        foreach ($request->questions as $index => $question) {
            Question::create([
                'question' => $question,
                'answer'   => $request->answers[$index],
            ]);
        }

        return redirect()->back()->with('success', 'Q&A saved successfully.');
    }












public function token_setting(){
    $data['page_title']=general()->token_name." value setting";
    $data['token_val']=TokenSetting::first();
    $data['token_log']=TokenLog::orderBy('id','desc')->get();
    return view('manage.admin.general.token_setting',$data);
}
public function update_token_value(Request $request)
{
  $success=false;
  $url='';
  $msg='';
  $general = TokenSetting::find(1);    
  $old_value=$general->value;     
  $general->value=$request->value;
  $general->price=1;
  $save=$general->save();
  if( $save)
  {
    $log=new TokenLog;
    $log->current_value=$request->value;
    $log->old_value=!empty($old_value)?$old_value:$request->value;
    $log->description="PV updated";
    $log->save();
      $success = true;
      $msg = "PV updated successfully";
      $url = url("admin/token-settings");
  }else{
      $msg = "Server busy please try later";
  }
  echo json_encode(
    array(
        'valid'=>$success,
        'msg'=>$msg,
        'url'=>$url,
    )
);
}
public function terms_and_conditions()
{
    $data['page_title']='Terms & Conditions';
    $data['general']=General::first();
    return view('manage.admin.general.terms',$data);
}
public function update_terms(Request $request, $id)
{
  $general=General::find($id);    
  $general->terms=$request->terms;
  if($general->save())
  {
     return redirect()->back()->with('msg', 'Terms & Conditions updated successfully');  
 }
 else{
     return redirect()->back()->with('delmsg', 'Server busy please try later');  
 }
}
 
 
  public function update_user_password(Request $request)
    {

        // dd($request->all());
        $success = false;
        $url = '';
        $msg = '';
        // $request->validate([
        //        'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        //    ]);
        if (!empty($request->user_id)) {
            $user = User::where('id', $request->user_id)->first();
            $pass = $request->new_pass;
            $user->password = Hash::make($pass);
            $user->show_password = $pass;
            $save = $user->save();
            $msg = "Password updated successfully.";
        }
        if ($save) {
            $message = '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">This is to inform you that your account password was reset by an administrator. </p>';
            $message .= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your New Password is </p>';
            $message .= '<div style="width: 100%; text-align: center;">
  <b style="font-family: sans-serif; font-size: 20px; font-weight: normal; margin: 0; margin-bottom: 15px;">' . $pass . '</b>
</div>';
            $message .= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px; color:red;">Remember, never share your password with otherone. </p>';
            send_email($user->email, 'Your Password Has Been Reset by an Administrator', $user->first_name, $message);
            $success = true;
            $url = url("admin/members");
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
  
  
  
public function game_setting()
{
    $data['page_title']='Game Setting';
      $data['general']=General::latest()->first();

    $data['game_setting']=GameSetiing::get();
    return view('manage.admin.general.game_setting',$data);
}



public function update_game_setting(Request $request, $id)
{
   
    $this->validate($request,array(          
        'mines' => 'required',
       'profit' => 'required',
               
    ));
    $game_setting=GameSetiing::find($id);
      
    $game_setting->mines=$request->mines;
   $game_setting->profit=$request->profit;

    if($game_setting->save())
    {
      
      
     return redirect()->back()->with('msg', 'Setting updated successfully');  
 }
 else{
     return redirect()->back()->with('delmsg', 'Server busy please try later');  
 }
}

  
  
public function update_game_profit_margin(Request $request)
{
   
    $this->validate($request,array(          
        'minimum_game_profit_margin' => 'required',
     
               
    ));
    $general=General::where('id',1)->first();
      
    $general->minimum_game_profit_margin=$request->minimum_game_profit_margin;


    if($general->save())
    {
      
      
     return redirect()->back()->with('msg', 'Setting updated successfully');  
 }
 else{
     return redirect()->back()->with('delmsg', 'Server busy please try later');  
 }
}

    
public function rewards_setting()
{
    $data['page_title']='Leadership Reward ';
    $data['rewards_setting']=RoyaltyPlan::get();
    return view('manage.admin.general.rewards_setting',$data);
}



public function update_rewards_setting(Request $request, $id)
{
   
    $this->validate($request,array(          
        'business' => 'required',
       'one_time_royalty'=>'required',
       'rank' => 'required',
    ));
    $rewards_setting=RoyaltyPlan::find($id);
        $rewards_setting->business=$request->business;

$rewards_setting->one_time_royalty=$request->one_time_royalty;

   $rewards_setting->rank=$request->rank;
    $rewards_setting->leg_1_show=40*$request->business/100;
      $rewards_setting->leg_2_show=30*$request->business/100;
      $rewards_setting->leg_other_show=30*$request->business/100;
   

    if($rewards_setting->save())
    {
     return redirect()->back()->with('msg', 'Setting updated successfully');  
 }
 else{
     return redirect()->back()->with('delmsg', 'Server busy please try later');  
 }
}

  
 
 
}
