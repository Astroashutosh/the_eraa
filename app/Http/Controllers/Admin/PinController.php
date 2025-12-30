<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\ChildTeam;
use App\Models\Transaction;
use App\Models\Income;
use App\Models\Package;
use App\Models\Order;
use App\Models\WithdrawTransaction;
use App\Models\Deposit;
use App\Models\ExchangeRecord;
use App\Models\RoiTransaction;
use App\Models\TokenTransaction;
use App\Models\TransferRecord;
use App\Models\Transpin;
use App\Models\TransferPin;
use App\Models\Reqpin;
use App\Models\PurchaseLog;
use DB;
use Auth;
use Session;
class PinController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }
     public function transactionPins(){
        $data['page_title']="Transaction Pin";
        $data['pins']=Transpin::join('packages','packages.id','=','transpins.package_id')
        ->select('transpins.*','packages.title','packages.price','packages.title as package_name')
        ->where('transpins.allot_uid',0)
        ->where('transpins.status',0)->where('transpins.type','package')->orderBy('transpins.id','desc')->get();
        $data['packages'] =Package::where('status',1)->get();
        return view('manage.admin.pins.trans_pin',$data);
    }
     public function create_pin(Request $request){
        $no_of_pin=$request->post('no_of_pin');
        $package_id=$request->post('package_id');
        if(generate_pin($package_id,$no_of_pin)==1)
        {
            return redirect()->back()->with('msg','Pin Generated Successfully');
        }else{
            return redirect()->back()->with('delmsg','Error occured');
        }
    }
     public function pin_remove($id){
        if(!empty($id))
        {
            Transpin::where('id',$id)->delete();
            return redirect()->back()->with('msg','Pin Removed Successfully');
        }else{
            return redirect()->back()->with('delmsg','Error occured');
        }
    }
     public function transferred_pins(){  
        $data['page_title']="Transferred Pin";
         $data['pins']= TransferPin::join('transpins','transpins.id','=','transfer_pins.pin_id')
         ->join('packages','packages.id','=','transpins.package_id')
         ->select('transfer_pins.*','transpins.pin_code','transpins.status','packages.title','packages.price')->where('transpins.type','package')->orderBy('transfer_pins.id','desc')->get();
        $data['packages'] =Package::where('status',1)->get();
        $data['users'] =User::where('type','user')->get();
        return view('manage.admin.pins.transferred_pins',$data);
    }
    public function my_used_pin(){
        $data['page_title']="Transaction Pin";
        $data['pins']=Transpin::join('packages','packages.id','=','transpins.package_id')
        ->select('transpins.*','packages.title','packages.price')
        ->where('transpins.status',1)->where('transpins.type','package')->orderBy('transpins.id','desc')->get();
        //dd($data['pins']);
        $data['packages'] =Package::where('status',1)->get();
        return view('manage.admin.pins.used_pin',$data);
    }
     public function transferpin(Request $request){
        $no_of_pin=$request->post('no_of_pin');
        $package_id=$request->post('package_id');
        $uid=$request->post('uid');

        $user=User::where(['username'=>$uid,'type'=>'user'])->first();

       if(empty($user))
       {
          return redirect()->back()->with('delmsg','UserId not found!');
       }
      else
      {
        $login_uid=1;//Auth::user()->id();
        $to_uid=$user->id;
        if(transferpin($login_uid,$to_uid,$package_id,$no_of_pin)==1)
        {
            return redirect()->back()->with('msg','Pin Generated Successfully');
        }else{
            return redirect()->back()->with('delmsg','Error occured');
        }
      }
    }
     public function pinRequests(){ 
        $data['page_title']="Pin Requests";
         $data['pins']= Reqpin::join('packages','packages.id','=','reqpins.package_id')
         ->select('reqpins.*','packages.title')->where('reqpins.type','package')->orderBy('reqpins.id','desc')->get();
        $data['packages'] =Package::where('status',1)->get();
       $data['users'] =User::where('type','user')->get();
       // dd($data);
        return view('manage.admin.pins.pin_requests',$data);
    }
   public function pinReject(Request $request){
            $success = false;
            $message = "";
            $url = "";
          if(!empty($request->id))
          {
            $pin=Reqpin::where('id',$request->id)->first();
            $pin['status']=2;
            if($pin->save())
            {
                $success = true;
                $url = url('admin/pin/requests');
                $message = "Request Rejected Successfully";
            }
            else
            {
                $message = "Some Problem Occur, While Deleting.";
            }
        }
            echo json_encode(array(
                "success"=>$success,
                "url"=>$url,
                "message" => $message
            ));
     }
 public function pinRejectDelete(Request $request){
            $success = false;
            $message = "";
            $url = "";
          if(!empty($request->id))
          {
            $pin=Reqpin::where('id',$request->id)->delete();
            if($pin)
            {
                $success = true;
                $url = url('admin/pin/requests');
                $message = "Request Deleted Successfully";
            }
            else
            {
                $message = "Some Problem Occur, While Deleting.";
            }
        }
            echo json_encode(array(
                "success"=>$success,
                "url"=>$url,
                "message" => $message
            ));
     }
 public function pinRejectApprove(Request $request){
            $success = false;
            $message = "";
            $url = "";
            $x=0;
          if(!empty($request->ids))
          {
            $ids=$request->ids;
               foreach($ids as $id)
                {
                 $pin=Reqpin::where('id',$id)->first();
                   $login_uid=1;//Auth::user()->id();
                   $x=transferpin($login_uid,$pin->uid,$pin->package_id,$pin->no_of_pin);
                    if($x == 1)
                    {
                         $date = date('Y-m-d G:i:s');
                         $pin['status']=1;
                         $pin['approve_date']=$date;
                         if($pin->save())
                        {
                            $c[] = 1;
                        }
                        else
                        {
                            $c[] = 0;
                        }
                    }
                    else
                    {
                        $c[] = 0;
                    }
                }
                if(in_array(0,$c))
                {
                    $message="Some of the request not approved";
                }
                else
                {
                    $success = true;
                    $message = "Request has been approved";
                }
        }
        else
        {
        $message= "No Request to approve";
        }
            echo json_encode(array(
                "success"=>$success,
                "url"=>$url,
                "message" => $message
            ));
     }


    public function check_unused_pin(Request $request)
    {
        $pin_code=$request->pin_code;
        $pins=Transpin::where(['allot_uid'=>0,'transpins.pin_code'=>$pin_code,'transpins.status'=>0])->first();
        if(!empty($pins)){
            return "<b class='text-success' style='margin-bottom:20px;margin-top:10px'>Pin is available.</b>";
        }else{
            return "<b class='text-danger' style='margin-bottom:20px;margin-top:10px'>Please enter a valid user pin.</b>";
        }
    }
  
public function product_pins(){
    $data['pins']=Transpin::where('type','product')->orderBy('id','desc')->get();   
    return view('manage.admin.product_pins.pin',$data);
}

public function generate_product_pin(Request $request){
    $no_of_pin=$request->no_of_pin;
    $amount=$request->amount;
    $pv=$request->pv;
    

   if(empty($request->amount))
    {
        return redirect()->back()->with('delmsg','Amount Required');
    }
    elseif(empty($request->pv))
    {
        return redirect()->back()->with('delmsg','PV Required');
    }
    else{
        if(product_pin($amount,$pv,$no_of_pin)==1)
        {
            return redirect()->back()->with('msg','Pin Generated Successfully');
        }else{
            return redirect()->back()->with('delmsg','Error occured');
        }
    }
    
}


public function product_transfer_pins(){
    

     $data['page_title']="Transferred Pin";
    $data['pins']= TransferPin::join('transpins','transpins.id','=','transfer_pins.pin_id')        
         ->select('transfer_pins.*','transpins.pin_code','transpins.status','transpins.amount','transpins.pv')->where('transpins.type','product')->orderBy('transfer_pins.id','desc')->get();
      
       
        return view('manage.admin.product_pins.transfer_pin',$data);
}



 public function product_transferpin(Request $request){
        $no_of_pin=$request->post('no_of_pin');
        $pv=$request->post('pv');
        $amount=$request->post('amount');
        $uid=$request->post('uid');

        $user=User::where(['username'=>$uid,'type'=>'user'])->first();

       if(empty($user))
       {
          return redirect()->back()->with('delmsg','UserId not found!');
       }
       elseif(empty($request->amount))
        {
            return redirect()->back()->with('delmsg','Amount Required');
        }
        elseif(empty($request->pv))
        {
            return redirect()->back()->with('delmsg','PV Required');
        }
      else
      {
        $login_uid=1;//Auth::user()->id();
        $to_uid=$user->id;
        if(transferPackPin($login_uid,$to_uid,$amount,$pv,$no_of_pin)==1)
        {
            return redirect()->back()->with('msg','Pin Transferred Successfully');
        }else{
            return redirect()->back()->with('delmsg','Error occured');
        }
      }
    }



   public function pinProductRequests(){ 
        $data['page_title']="Pin Requests";
         $data['pins']= Reqpin::select('reqpins.*')->where('reqpins.type','product')->orderBy('reqpins.id','desc')->get();
       //  $data['packages'] =Package::where('status',1)->get();
       // $data['users'] =User::where('type','user')->get();
       // dd($data);
        return view('manage.admin.product_pins.pin_requests',$data);
    }


    public function pinProductApprove(Request $request){
            $success = false;
            $message = "";
            $url = "";
            $x=0;
          if(!empty($request->ids))
          {
            $ids=$request->ids;
               foreach($ids as $id)
                {
                 $pin=Reqpin::where('id',$id)->first();
                   $login_uid=1;//Auth::user()->id();
                   
                   $x=transferPackPin($login_uid,$pin->uid,$pin->amount,$pin->pv,$pin->no_of_pin);
                    if($x == 1)
                    {
                         $date = date('Y-m-d G:i:s');
                         $pin['status']=1;
                         $pin['approve_date']=$date;
                        if($pin->save())
                        {
                            $c[] = 1;
                        }
                        else
                        {
                            $c[] = 0;
                        }
                    }
                    else
                    {
                        $c[] = 0;
                    }
                }
                if(in_array(0,$c))
                {
                    $message="Some of the request not approved";
                }
                else
                {
                    $success = true;
                    $message = "Request has been approved";
                }
        }
        else
        {
        $message= "No Request to approve";
        }
            echo json_encode(array(
                "success"=>$success,
                "url"=>$url,
                "message" => $message
            ));
     }




public function used_product_pins(){
        $data['page_title']="Transaction Pin";
        $data['pins']=Transpin::select('transpins.*')->where('transpins.status',1)->where('transpins.type','product')->orderBy('transpins.id','desc')->get();
        return view('manage.admin.product_pins.used_pin',$data);
        
    }





}    