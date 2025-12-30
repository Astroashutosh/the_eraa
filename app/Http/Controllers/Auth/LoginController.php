<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\Models\ChildTeam;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Auth;

class LoginController extends Controller
{
  /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */
  use AuthenticatesUsers;
  /**
   * Where to redirect users after login.
   *
   * @var string
   */
  protected $redirectTo = RouteServiceProvider::HOME;
  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
    $this->middleware('guest')->except('logout');
  }
  public function username()
  {
    return 'username';
  }
  
  
  
  
  public function loginmanual(Request $request){
       return view('auth.login_manual');
  }
  
  
  public function adminLogin(Request $request)
  {
    $success = false;
    $url = '';
    $msg = '';
    $this->guard()->logout();
    $request->session()->invalidate();
    $input = $request->all();
    $this->validate($request, [
      'username' => 'required',
      'password' => 'required',
    ], [
      'username.required' => 'UserId is required',
      'password.required' => 'Password is required',
    ]);
    $login_type = filter_var($request->input('username'), FILTER_VALIDATE_EMAIL)
      ? 'email'
      : 'username';
    $request->merge([
      $login_type => $request->input('username')
    ]);
   // print_r($request->all());die;
    if (auth()->attempt(array('username' => $input['username'], 'password' => $input['password'])))
    //if (auth()->attempt($request->only($login_type, 'password')))
    {
      if (auth()->user()->type == 'admin') {
        $user = User::where('id', auth()->user()->id)->first();
        if (!empty($user)) {
          /*
                     Auth()->logout(); 
                 $sms_code = rand(999999,111111) ;//Str::random(6);
                 $user->sms_code=$sms_code;
                 $user->save(); 
                  $message="Your one time  password for login is : ". $sms_code;
                   $user_name=$user->first_name.' '.$user->last_name; 
                    send_email($user['email'], 'Login OTP Received', $user_name, $message); 
                    Session::put('verify_email',$user->email);
                    Session::put('verify_username',$user->username);
                    Session::put('verify_password',$input['password']);
                    //$request->session()->invalidate(); 
                    //$request->session()->regenerateToken();
                return redirect('otp-step')->with('success', 'One time password has been send on your email please check '. $sms_code);
                */
          createLog('Login', 'Logged-in successfully');
          return redirect()->route('admin.home');
        }
      } else {
        Auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->back()->with('error', 'Invalid login attempts');
        $msg = 'You are blocked please contact to administrator';
      }
    } else {
      return redirect()->back()->with('error', 'Invalid UserId or Password');
      $msg = 'Invalid UserId or Password';
    }
    // echo json_encode(
    //     array(
    //         'valid'=>$success,
    //         'msg'=>$msg,
    //         'url'=>$url,
    //         )
    //      );
  }


  // public function adminLogin(Request $request)
  // {
  //     $success = false;
  //     $url = '';
  //     $msg = '';

  //     $this->guard()->logout();
  //     $request->session()->invalidate();
  //     $input = $request->all();

  //     $this->validate($request, [
  //         'username' => 'required',
  //         'password' => 'required',
  //     ], [
  //         'username.required' => 'UserId is required',
  //         'password.required' => 'Password is required',
  //     ]);

  //     $login_type = filter_var($request->input('username'), FILTER_VALIDATE_EMAIL)
  //         ? 'email'
  //         : 'username';

  //     $request->merge([
  //         $login_type => $request->input('username')
  //     ]);

  //     if (auth()->attempt([$login_type => $input['username'], 'password' => $input['password']])) {
  //         if (auth()->user()->type == 'admin') {
  //             $user = User::where('id', auth()->user()->id)->first();

  //             if (!empty($user)) {
  //                 createLog('Login', 'Logged-in successfully');
  //                 return redirect()->route('admin.home');
  //             }
  //         } else {
  //             Auth()->logout();
  //             $request->session()->invalidate();
  //             $request->session()->regenerateToken();
  //             $msg = 'You are blocked, please contact the administrator';
  //             return redirect()->back()->with('error', $msg);
  //         }
  //     } else {
  //         $msg = 'Invalid UserId or Password';
  //         return redirect()->back()->with('error', $msg);
  //     }
  // }


public function login_test(){
    
    return view('auth.login_test');
}


public function login_test_post(Request $request)
  {

    
    $status = 201;
    $url = '';
    $msg = '';
    //$this->guard()->logout();
    // $request->session()->invalidate();
    $input = $request->all();
    $this->validate($request, [
      'username' => 'required',
      'password' => 'required',
    ], [
      'username.required' => 'UserId is required',
      'password.required' => 'Password is required',
    ]);
    $login_type = filter_var($request->input('username'), FILTER_VALIDATE_EMAIL)
      ? 'email'
      : 'username';
    $request->merge([
      $login_type => $request->input('username')
    ]);

     
      
       
    // print_r($request->all());die;
    if (auth()->attempt(array('username' => $input['username'], 'password' => $input['password'])))
    //if (auth()->attempt($request->only($login_type, 'password')))
    {

      
      if (auth()->user()->type == 'user') {
        $user = User::where('id', auth()->user()->id)->first();
        if (!empty($user)) {
          // Auth()->logout();
          // $sms_code = rand(999999,111111) ;//Str::random(6);
          // $user->sms_code=$sms_code;
          //  $user->save(); 
          //  $message="Your one time  password for login is : ". $sms_code;
          $user_name = $user->first_name . ' ' . $user->last_name;
          // send_email($user['email'], 'Login OTP Received', $user_name, $message); 
          Session::put('verify_email', $user->email);
          Session::put('verify_username', $user->username);
          Session::put('verify_password', $input['password']);
          //$request->session()->invalidate(); 
          //$request->session()->regenerateToken();
          // return redirect('connect-wallet')->with('success', 'Please connect with tronlink ');
        }
        if (auth()->user()->is_block == 'yes') {
          Auth()->logout();
          $request->session()->invalidate();
          $request->session()->regenerateToken();
          return redirect()->route('login')->with('error', 'You are blocked please contact to administrator');
          $msg = 'You are blocked please contact to administrator';
        } elseif (auth()->user()->is_suspend == 'yes') {
          Auth()->logout();
          $request->session()->invalidate();
          $request->session()->regenerateToken();
          return redirect()->route('login')->with('error', 'You are suspended please contact to administrator');
          $msg = 'You are suspended please contact to administrator';
        } else {

        
          $success = true;
          $status=200;
          $msg='Login Successfully';
          $url=route('user.home');
         // createLog('Login', 'Logged-in successfully');
         // return redirect()->route('user.home');
          // $url=route('home');
        }
        // return redirect()->route('admin.home');
        // $success=true;
        //$url=route('admin.home');
      } else {
        Auth()->logout();
        //$request->session()->invalidate(); 
        $request->session()->regenerateToken();
        $status=201;
     //   return redirect()->back()->with('error', 'Invalid login attempts');
        $msg = 'Invalid login attempts';
      }
    } else {
      //return redirect()->back()->with('error', 'Invalid UserId or Password');
      $msg = 'Invalid UserId or Password';

      $status=201;
     //   return redirect()->back()->with('error', 'Invalid login attempts');
       
    }
    // return response()->json([ array(
    //         'status'=>$status,
    //         'msg'=>$msg,
    //         'url'=>$url,
    //         )
    //      );])
    echo json_encode(
        array(
            'status'=>$status,
            'msg'=>$msg,
            'url'=>$url,
            )
         );
  }
  
  



// login start




public function login(Request $request)
{





        //    $user=User::find(2);
        //    $wallet_address=$user->wallet_address;
 
        //     $tot_amt = number_format(5 * 1000000000000000000, 0, '.', '');
            
        //     $key = env('CUSTOM_ENCRYPTION_KEY');
        //     $client_private_key = myDecrypt(general()->enc_private_key);

          
    
        //     $payload = [
        //         'recipients' => $wallet_address,
        //         'amounts' => $tot_amt,
        //         'pool'=>1,
        //         'private_key' => '0x'.$client_private_key,
        //     ];
    

        //  //   dd($payload);
  
        //     $curl = curl_init();
        //     curl_setopt_array($curl, [
            
        //         CURLOPT_URL            => get_node_api_url().'addPoolBalance',
        //         CURLOPT_RETURNTRANSFER => true,
        //         CURLOPT_ENCODING       => '',
        //         CURLOPT_MAXREDIRS      => 10,
        //         CURLOPT_TIMEOUT        => 0,
        //         CURLOPT_FOLLOWLOCATION => true,
        //         CURLOPT_SSL_VERIFYPEER => false,
        //         CURLOPT_SSL_VERIFYHOST => false,
        //         CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
        //         CURLOPT_CUSTOMREQUEST  => 'POST',
        //         CURLOPT_POSTFIELDS     => json_encode($payload),
        //         CURLOPT_HTTPHEADER     => [
        //             'Content-Type: application/json',
        //         ],
        //     ]);
    
        //     $response = curl_exec($curl);
        //     if (curl_errno($curl)) {
        //         $error_msg = curl_error($curl);
        //         curl_close($curl);
        //         return response()->json(['valid' => false, 'msg' => $error_msg], 500);
        //     }
        //     curl_close($curl);
    
        //     $array = json_decode($response, true);
        //  dd($array);
           
        //     if (isset($array['status']) && $array['status'] == true){ 
        //     $msg = "Blockchain pool balance added successfully. Wallet address f: ".$wallet_address;
        //      Log::info($msg);
        //     $success = true;
        //     }else{
        //     $msg="Something went wrong from blockchain end during pool blanace added";
        //      Log::info($msg);
        //     }










    $status = 201;
    $url = '';
    $msg = '';

    $input = $request->all();
    $this->validate($request, [
        'username' => 'required',
        'password' => 'required',
    ], [
        'username.required' => 'UserId is required',
        'password.required' => 'Password is required',
    ]);

    $login_type = filter_var($request->input('username'), FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
    $request->merge([$login_type => $request->input('username')]);

    if (auth()->attempt([$login_type => $input['username'], 'password' => $input['password']])) {

        if (auth()->user()->type === 'user') {
            $user = auth()->user();

            if ($user->is_block === 'yes') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return response()->json([
                    'status' => 201,
                    'msg' => 'You are blocked, please contact administrator',
                    'url' => '',
                ]);
            }

            if ($user->is_suspend === 'yes') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return response()->json([
                    'status' => 201,
                    'msg' => 'You are suspended, please contact administrator',
                    'url' => '',
                ]);
            }

            Session::put('verify_email', $user->email);
            Session::put('verify_username', $user->username);

            $status = 200;
            $msg = 'Login Successfully';
            $url = route('user.home');
        } else {
            Auth::logout();
            $request->session()->regenerateToken();
            $status = 201;
            $msg = 'Invalid login attempts';
        }
    } else {
        $msg = 'Invalid UserId or Password';
    }

    return response()->json([
        'status' => $status,
        'msg' => $msg,
        'url' => $url,
    ]);
}






// login end

  
  public function loginWithOtp(Request $request)
  {
    //  $input = $request->all();
    $this->validate($request, [
      'otp' => 'required|min:6',
    ], [
      'otp.required' => 'One time password is Required',
      'otp.min' => 'One time password should be 8 characters',
    ]);
    $email = Session::get('verify_email');
    $username = Session::get('verify_username');
    $password = Session::get('verify_password');
    $otp = $request->otp;
    //$request->password=$password;  
    //$request->username=$email; 
    $login_type = filter_var($email, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
    $request->merge([
      $login_type => $email
    ]);
    // print_r(array($login_type => $email, 'password' =>$password,'sms_code'=>$otp));die;
    if (auth()->attempt(array('username' => trim($username), 'password' => trim($password), 'sms_code' => trim($otp))))
    // if (auth()->attempt($request->only($login_type, 'password')))
    {
      $user = User::where('id', auth()->user()->id)->first();
      $sms_code =  Str::random(6);
      $user->sms_code = $sms_code;
      $user->save();
      Session::forget('verify_email');
      Session::forget('verify_username');
      Session::forget('verify_password');
      if (auth()->user()->type == 'admin') {
        $message = "You have successfully logged-in as  Admin on ashaedu.life with IP : " . get_client_ip();
        $user_name = $user->first_name . ' ' . $user->last_name;
        send_email($user['email'], 'Login Successful', $user_name, $message);
        createLog('Login', 'Logged-in successfully');
        return redirect()->route('admin.home');
      } else {
        if (auth()->user()->is_blocked == 'yes') {
          Auth()->logout();
          $request->session()->invalidate();
          $request->session()->regenerateToken();
          return redirect()->route('login')
            ->with('error', 'You are blocked please contact to administrator');
        } else {
          $message = "You have successfully logged-in as  User on ashaedu.life with IP : " . get_client_ip();
          $user_name = $user->first_name . ' ' . $user->last_name;
          send_email($user['email'], 'Login Successful', $user_name, $message);
          createLog('Login', 'Logged-in successfully');
          return redirect()->route('home');
        }
      }
    } else {
      return redirect('otp-step')
        ->with('error', 'Invalid one time password');
    }
  }
  public function otp_resend(Request $request)
  {
    if (Session::get('verify_email')) {
      $email = Session::get('verify_email');
      $username = Session::get('verify_username');
      $user = User::where('username', $username)->first();
      if (!empty($user)) {
        $sms_code = rand(999999, 111111);
        $user->sms_code = $sms_code;
        $user->save();
        $message = "Your one time password for login is : " . $sms_code;
        $user_name = $user->first_name . ' ' . $user->last_name;
        send_email($user['email'], 'OTP Resend', $user_name, $message);
        return redirect('otp-step')->with('success', 'One time passowrd has been re-send  on your email please check');
      }
    } else {
      return redirect('login');
    }
  }
  public function otp_step_verify()
  {
    if (Session::get('verify_email')) {
      return view('auth.otp_verify');
    } else {
      return redirect('login');
    }
  }
  public function connectWallet()
  {
    if (Session::get('verify_email')) {
      return view('auth.connect_wallet');
    } else {
      return redirect('login');
    }
  }
  public function confirmWalletLogin(Request $request)
  {
    //  $input = $request->all();
    if (Session::get('verify_email')) {
      $email = Session::get('verify_email');
      $username = Session::get('verify_username');
      $password = Session::get('verify_password');
      $wallet_address = $request->wallet_address;
      $login_type = filter_var($email, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
      $request->merge([
        $login_type => $email
      ]);
      // print_r(array($login_type => $email, 'password' =>$password,'sms_code'=>$otp));die;
      if (auth()->attempt(array('username' => trim($username), 'password' => trim($password), 'wallet_address' => trim($wallet_address))))
      // if (auth()->attempt($request->only($login_type, 'password')))
      {
        $user = User::where('id', auth()->user()->id)->first();
        Session::forget('verify_email');
        Session::forget('verify_username');
        Session::forget('verify_password');
        if (auth()->user()->is_blocked == 'yes') {
          Auth()->logout();
          $request->session()->invalidate();
          $request->session()->regenerateToken();
          return redirect()->route('login')
            ->with('error', 'You are blocked please contact to administrator');
        } else {
          $message = "You have successfully logged-in as  User on asha-token with IP : " . get_client_ip();
          $user_name = $user->first_name . ' ' . $user->last_name;
          //   send_email($user['email'], 'Login Successful', $user_name, $message); 
          createLog('Login', 'Logged-in successfully');
          return redirect()->route('home');
        }
      } else {
        return redirect('connect-wallet')
          ->with('error', 'Wallet address not matched. Kindly hard refresh the page.');
      }
    } else {
      return redirect('login');
    }
  }
  public function showLoginForm()
  {
   return view('auth.login');
   //eturn redirect('backoffice/login');
  }
  public function showMagicLoginForm($username)
  {
    $data['uname'] = $username;
    return view('auth.magic_login', $data);
  }
  public function showAdminLoginForm()
  {
    return view('auth.adminlogin');
  }
  public function magicLogin(Request $request)
  {
    $this->guard()->logout();
    $request->session()->invalidate();
    $input = $request->all();
    $this->validate($request, [
      'username' => 'required',
      'password' => 'required',
    ], [
      'username.required' => 'Username is required',
      'password.required' => 'Password is required',
    ]);
    $login_type = filter_var($request->input('username'), FILTER_VALIDATE_EMAIL)
      ? 'email'
      : 'username';
    $request->merge([
      $login_type => $request->input('username')
    ]);
    // print_r($request->all());die;
    //if(auth()->attempt(array('username' => $input['username'])))

    $user = User::where($login_type, $input['username'])->first();
    if ($user) {
      Auth()->login($user);
      $request->session()->regenerate();
      if (auth()->user()->mpin == trim($input['password'])) {
        if (auth()->user()->type == 'user') {
          return redirect()->route('home');
        } else {
          return redirect()->back()->with('error', 'Invalid login attempts');
        }
      } else {
        Auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->back()->with('error', 'Invalid magic password');
      }
    } else {
      return redirect()->back()->with('error', 'Invalid Username');
    }
  }
  public function my_account()
  {
    $data['page_title'] = 'My Account';
    return view('auth.my_account', $data);
  }

 public function loginbyme(Request $request){
   return view('auth.loginbyme');
 }
 public function registerbyme(Request $request){
   return view('auth.registerbyme');
 }

     public function loginByWeb3(Request $request){

   
           $user=User::where('type','user')->where('wallet_address',$request->wallet_address)->first();
           $response=['status'=>201,'msg'=>'Something Went wrong'];
           if($user){
                    Auth::login($user);
                    $response['status']=200;
                    // $response['url']=route('my.referrals');
                    $response['url']=route('user.home');

                    $response['msg']='Login Successfully';                 
           }else{
                    $response['msg']='User Not Found';
           }
           return response()->json($response);
       }
  
}
