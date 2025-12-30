<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Validator;
use Illuminate\Http\Request;
use Illuminate\Routing\RouteSignatureParameters;

class BlockChainController extends Controller
{
    //
  public function get_csrf(){
    return csrf_token();
   }


     public function make_validator(){
        $data['page_title']="Make Validator";
        $data['validators']=Validator::all();
        return view('manage.admin.validator.make_validator',$data);
    }

    public function store_validator(Request $request){
         $user=User::where('wallet_address',$request->wallet_address)->first();
         $validator=new Validator;
         if($user){
         $validator->user_id=$user->id;
                if($request->status=='true'){
                    $user->validator_status=1;
                }else{
                    $user->validator_status=0;
                }
                $user->save();
         }
         $validator->wallet_address=$request->wallet_address;
         $validator->status=$request->status;
         $validator->receipt=$request->receipt;
         $validator->save();
         return response()->json(array('status'=>200,'msg'=>'Action Performed Successfully'));
     }
}
 