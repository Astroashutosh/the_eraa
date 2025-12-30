<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Membership;

class UserAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    // public function handle(Request $request, Closure $next)
    // {
    //     return $next($request);
    // }


    public function handle(Request $request, Closure $next, $userType)
    {
      
        // if(auth()->user()->type == 'admin'){
        //     return redirect('home');
        // }else
        if(auth()->user()->type == $userType){

       //   echo auth()->user()->is_password_updated;die;
        //   $m=Membership::where(['status'=>'active','user_id'=>auth()->user()->id])->count();
       
          /* if(auth()->user()->type=='user' && auth()->user()->email_verified==0)
           {
              return redirect('verify-account');
           }
           */
           /* if(auth()->user()->type=='user' && auth()->user()->is_password_updated==0){
              
               return redirect('update-password');
           }

           && auth()->user()->email_verified==1
           */
        //     if(auth()->user()->type=='user'  && $m==0){

        //          return redirect('membership-activation');
               
        //     }
          
        //    else{
        //        return $next($request);
        //     }
        return $next($request);
        }

      //  return response()->json(['You do not have permission to access for this page.']);
          return response()->view('errors.check-permission');
    }



}
