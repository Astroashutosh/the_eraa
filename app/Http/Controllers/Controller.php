<?php
namespace App\Http\Controllers;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Package; 
use App\Models\Network; 
use App\Models\User; 
use App\Models\Income; 
use App\Models\Membership; 
use Illuminate\Support\Str;
use Auth;
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
 public function testing()
{
//  echo "he";die;
}
  public function ResendEmail(Request $request)
  {
    $user=User::find(Auth::user()->id);
    $user->email_verification_token = Str::random(32);
      $user->save();
    send_account_verify_email($user['email'],'Account Verification Required',$user['first_name'],$user);
    return redirect()->back()->with('resent', 'Link resend');     
}
public function update_password()
{        
    $data['page_title']='Change Password';
    $data['general']=User::find(Auth::user()->id);;
    return view('manage.user.setting.change_password',$data);
}
public function updatepassword(Request $request)
{      
 //echo "<pre>";print_r($request->all());die;  
    if (!(Hash::check($request->old_password, Auth::user()->password))) {
        return redirect()->back()->with("error","Your current password does not matches with the password you provided. Please try again.");
    }
    if(strcmp($request->old_password, $request->password) == 0){
            //Current password and new password are lk
        return redirect()->back()->with("error","New Password cannot be same as your current password. Please choose a different password.");
    }
    $request->validate([
        'old_password'=>'required',
        'password'=>'required|min:6|max:15|confirmed',
    ]);
    $pass=$request->password;
    $user = Auth::user();
    if($user->is_password_updated==0)
    {
      $user->is_password_updated=1;
    }
    $user->password = Hash::make($pass);
    $user->save();
    if($user){
          //  Auth::logout();
           // $request->session()->invalidate(); 
          //  $request->session()->regenerateToken(); 
        return redirect('/home')->with("msg","Password updated successfully");
    }else{
       return redirect()->back()->with("delmsg","Server busy, please try later");
   }
        // return redirect()->back();
}
public function authorization(){
 $data['page_title']='Verify Account';
 if(Auth::user()->email_verified==1)
 {
    return redirect('home');     
}
$data['users']=User::where('referral_id',Auth::user()->id)->count();
return view('manage.user.setting.verify',$data);
}
public function membership_expired()
{
    $data['page_title']='Membership Expired';
    $data['general']=general();
    if(isActiveMembership(Auth::user()->id)=='yes')
   {
    return redirect('home');     
   }
    return view('manage.user.setting.membership_expired',$data);
}

}
