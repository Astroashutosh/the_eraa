<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

use App\Models\Transaction;
use App\Models\Income;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\LendingLog;
use App\Models\Guest;
use App\Models\GuestOrder;
use App\Models\TmpPurchaseOrder;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use Exception;
use Twilio\Rest\Client;
use DB;
use Auth;
use Session;
use PDF;

use Illuminate\Support\Str;
use DataTables;

class OrderController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }


  public function allRecOrders()
  {
      $data['page_title']='All Orders';
      $data['orderCount']=Order::where('type', 'package')
      ->where('status', '!=','completed')->count();
      return view('manage.admin.orders.rec_orders',$data);
  }


 public function ajax_allrecorders(Request $request)
    {        
       $list = Order::where('orders.status', '!=','completed')
       ->join('users','users.id','orders.user_id')
       ->select('orders.*','users.first_name','users.last_name','users.username');
        
        if(!empty($request->uname)){          
            $keyword=$request->uname;
             $list->where('users.username',$keyword)->orWhere('users.email',$keyword)->orWhere('users.phone_no',$keyword);
        }
        if(!empty($request->order_id)){            
              $list->where('orders.order_number',$request->order_id);
        }
        if(!empty($request->status)){    
              $status=$request->status;  
              $list->where('orders.status',$status);
        }

         $list->where('orders.type', 'package');
       return DataTables::of($list)
            ->order(function ($query) {                   
                $query->orderBy('orders.id', 'desc');
                })
            ->addIndexColumn()
            ->addColumn('full_name', function($row){               
                return getUserFullName($row->user_id);
            })
             ->addColumn('total_amount', function($row){               
                return priceFormat($row->total_amount);
            })
             ->addColumn('total_pv', function($row){               
                return number_format($row->total_pv);
            })->addColumn('payment_method', function($row){               
                $method='-';
                if($row->payment_method==1)
                {
                    $method='Transaction Pin';
                }elseif ($row->payment_method==2) {
                     $method='Online';
                }
                elseif ($row->payment_method==3) {
                    $method='Cash On Delivery';
                }
                elseif ($row->payment_method==4) {
                    $method='Cash Wallet';
                }

                return $method;
            })
           
            ->addColumn('date', function($row){               
                return date('d, M, Y',strtotime($row->created_at));
            })
            ->make(); 
    }



  public function allOrders(Request $request)
  {
      $data['page_title']='Maintenance Orders';
      $data['orderCount']=Order::where('type', 'product')
      ->where('status','!=','completed')->count();

      return view('manage.admin.orders.index',$data); 
  }

    public function ajax_orders(Request $request)
    {        
       $list = Order::where('orders.status','!=', 'completed')
        ->join('users','users.id','orders.user_id')
       ->select('orders.*','users.first_name','users.last_name','users.username');
        
        if(!empty($request->uname)){          
            $keyword=$request->uname;
             $list->where('users.username',$keyword)->orWhere('users.email',$keyword)->orWhere('users.phone_no',$keyword);
        }
        if(!empty($request->order_id)){            
              $list->where('orders.order_number',$request->order_id);
        }
        if(!empty($request->status)){    
              $status=$request->status;  
              $list->where('orders.status',$status);
        }

        $list->where('orders.type', 'product');
        return DataTables::of($list)
            ->order(function ($query) {                   
                $query->orderBy('orders.id', 'desc');
                })
            ->addIndexColumn()
            ->addColumn('full_name', function($row){               
                return getUserFullName($row->user_id);
            })
             ->addColumn('total_amount', function($row){               
                return priceFormat($row->total_amount);
            })
             ->addColumn('total_pv', function($row){               
                return number_format($row->total_pv);
            })->addColumn('payment_method', function($row){               
                $method='-';
                if($row->payment_method==1)
                {
                    $method='Transaction Pin';
                }elseif ($row->payment_method==2) {
                     $method='Online';
                }
                elseif ($row->payment_method==3) {
                    $method='Cash On Delivery';
                }
                elseif ($row->payment_method==4) {
                    $method='Cash Wallet';
                }

                return $method;
            })
           
            ->addColumn('date', function($row){               
                return date('d, M, Y',strtotime($row->created_at));
            })
            ->make(); 
    }

   


public function pendingOrders()
  {
      $data['page_title']='Pending Orders';
      $data['orderCount']=Order::where('status','pending')->count();
      return view('manage.admin.orders.pendingOrders',$data);
  }


public function packagingOrders()
  {
      $data['page_title']='Packaging Orders';
      $data['orderCount']=Order::where('status','packaging')->count();
      return view('manage.admin.orders.packagingOrders',$data);
  }

public function processingOrders()
  {
      $data['page_title']='Processing Orders';
      $data['orderCount']=Order::where('status','processing')->count();
      return view('manage.admin.orders.processingOrders',$data);
  }


public function dispatchedOrders()
  {
      $data['page_title']='Dispatched Orders';
      $data['orderCount']=Order::where('status','dispatched')->count();
      return view('manage.admin.orders.dispatchedOrders',$data);
  }

public function deliveredOrders()
  {
      $data['page_title']='Delivered Orders';
      $data['orderCount']=Order::where('status','delivered')->count();
      return view('manage.admin.orders.deliveredOrders',$data);
  }


public function canceledOrders()
  {
      $data['page_title']='Canceled Orders';
      $data['orderCount']=Order::where('status','canceled')->count();
      return view('manage.admin.orders.canceledOrders',$data);
  }


 public function updateOrder(Request $request, $id)
  {
     $order=Order::find($id);    
     $order->status_date=$request->date;
     $order->status=$request->status;
      if($order->save())
      {
         return redirect()->back()->with('msg', 'Status updated successfully');  
      }
      else{
         return redirect()->back()->with('delmsg', 'Server busy please try later');  
      }
  }

  public function markaspaidOrder(Request $request)
  {
    $success=false;
          $url='';
          $msg='';
     $order=Order::find($request->id);  
     $order->payment_status=$request->status;
      if($order->save())
      {

         
           if($order->payment_method==3 && $order->total_pv>0)
            {
            
         
            $order_pv=$order->total_pv; 
            $user=User::find($order->user_id);
            
            if($order->type=='package')
            {
                $log=LendingLog::where('order_id',$order->id)->first();
                if(!empty($user->referral_id))
                {    
                 update_team_business($user->referral_id,$order_pv); 
                }
                $user->self_business=$user->self_business+$order_pv;
                $user->package_id=$log->package_id;
                $user->save();                         
                updateDepositPV($user->id,$order_pv);

                //if($request->status=='completed'){            
                 $log->status=1;
                 $log->save();
               // }
                distributeReferralCommission($user->referral_id,$user->id,$order_pv,$log->id);  
           

            }else{

                  
                    $user->self_bv=$user->self_bv+$order_pv;
                    $user->save(); 
                    updateDepositBV($user->id,$order_pv);  

                    if(!empty($user->referral_id))
                    {    
                     update_team_bv($user->referral_id,$order_pv); 
                     $order_id=$order->id;
                     distributeReferralCommissionBV($user->referral_id,$user->id,$order_pv,$order_id);
                    ;
                    }   
                    
            }   
            

          }



         $success=true;
         $msg= 'Order marked as paid successfully';  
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


  // 
    public function orderStatus(Request $request)
    {
        
        $request->validate([
            'status'=>'required',
            'date'=>'required',
        ]);
            $success = false;
            $message = "";
            $url = "";
            // $x=0;
          if((!empty($request->ids)) && (!empty($request->status)) && (!empty($request->date)))
          {
            $ids=$request->ids;
               foreach($ids as $id)
                {
                 $order=Order::where('id',$id)->first();
                 $order->status_date=$request->date;
                 $order->status=$request->status;
                 $order->save();
                   //$login_uid=1;//Auth::user()->id();
                   
                }
                if($order)
                {
                    $success = true;
                    $message = "Request has been approved";
                }
                else
                {
                    $success = false;
                    $message="Some of the request not approved";

                    
                }
            }
            else
            {
                $success = false;
                $message= "No Request to approve";
            }
            echo json_encode(array(
                "success"=>$success,
                "url"=>$url,
                "message" => $message
            ));
    }

    public function packorderStatus(Request $request)
    {
       
        $request->validate([
            'status'=>'required',
            'date'=>'required',
        ]);
            $success = false;
            $message = "";
            $url = "";
            // $x=0;
          if((!empty($request->ids)) && (!empty($request->status)) && (!empty($request->date)))
          {
            $ids=$request->ids;

          
               foreach($ids as $id)
                {
                 $order=Order::where('id',$id)->first();
                 $order->status_date=$request->date;
                 $order->status=$request->status;
                 $order->save();
                   //$login_uid=1;//Auth::user()->id();
                   
                }
                if($order)
                {
                    $success = true;
                    $message = "Request has been approved";
                }
                else
                {
                    $success = false;
                    $message="Some of the request not approved";

                    
                }
            }
            else
            {
                $success = false;
                $message= "No Request to approve";
            }
            echo json_encode(array(
                "success"=>$success,
                "url"=>$url,
                "message" => $message
            ));
    }
     

    public function CompleteMaintenance(Request $request)
    {
        $data['page_title']='Maintenance Completed Orders';
        $data['orderCount']=Order::where('type', 'product')->where('status','completed')->count();

        return view('manage.admin.orders.mainteance_cpt',$data); 
    }

    public function ajax_complete_maintenance(Request $request)
    {        
       $list = Order::where('orders.status', 'completed')
        ->join('users','users.id','orders.user_id')
       ->select('orders.*','users.first_name','users.last_name','users.username');
        
        if(!empty($request->uname)){          
            $keyword=$request->uname;
             $list->where('users.username',$keyword)->orWhere('users.email',$keyword)->orWhere('users.phone_no',$keyword);
        }
        if(!empty($request->order_id)){            
              $list->where('orders.order_number',$request->order_id);
        }
        // if(!empty($request->status)){    
        //       $status=$request->status;  
        //       $list->where('orders.status',$status);
        // }
        
        $list->where('orders.type', 'product');
        return DataTables::of($list)
            ->order(function ($query) {                   
                $query->orderBy('orders.id', 'desc');
                })
            ->addIndexColumn()
            ->addColumn('full_name', function($row){               
                return getUserFullName($row->user_id);
            })
             ->addColumn('total_amount', function($row){               
                return priceFormat($row->total_amount);
            })
             ->addColumn('total_pv', function($row){               
                return number_format($row->total_pv);
            })->addColumn('payment_method', function($row){               
                $method='-';
                if($row->payment_method==1)
                {
                    $method='Transaction Pin';
                }elseif ($row->payment_method==2) {
                     $method='Razer Pay';
                }
                elseif ($row->payment_method==3) {
                    $method='Cash On Delivery';
                }
                elseif ($row->payment_method==4) {
                    $method='Cash Balance';
                }

                return $method;
            })
           
            ->addColumn('date', function($row){               
                return date('d, M, Y',strtotime($row->created_at));
            })
            ->make(); 
    }


    public function CompleteRecruitment(Request $request)
    {
        $data['page_title']='Recruitment Completed Orders';
        $data['orderCount']=Order::where('type', 'package')->where('status','completed')->count();

        return view('manage.admin.orders.recruitment_cpt',$data); 
    }

    public function ajax_complete_recruitment(Request $request)
    {        
       $list = Order::where('orders.status', 'completed')
        ->join('users','users.id','orders.user_id')
       ->select('orders.*','users.first_name','users.last_name','users.username');
        
        if(!empty($request->uname)){          
            $keyword=$request->uname;
             $list->where('users.username',$keyword)->orWhere('users.email',$keyword)->orWhere('users.phone_no',$keyword);
        }
        if(!empty($request->order_id)){            
              $list->where('orders.order_number',$request->order_id);
        }
        // if(!empty($request->status)){    
        //       $status=$request->status;  
        //       $list->where('orders.status',$status);
        // }
        
        $list->where('orders.type', 'package');
        return DataTables::of($list)
            ->order(function ($query) {                   
                $query->orderBy('orders.id', 'desc');
                })
            ->addIndexColumn()
            ->addColumn('full_name', function($row){               
                return getUserFullName($row->user_id);
            })
             ->addColumn('total_amount', function($row){               
                return priceFormat($row->total_amount);
            })
             ->addColumn('total_pv', function($row){               
                return number_format($row->total_pv);
            })->addColumn('payment_method', function($row){               
                $method='-';
                if($row->payment_method==1)
                {
                    $method='Transaction Pin';
                }elseif ($row->payment_method==2) {
                     $method='Razer Pay';
                }
                elseif ($row->payment_method==3) {
                    $method='Cash On Delivery';
                }
                elseif ($row->payment_method==4) {
                    $method='Cash Balance';
                }

                return $method;
            })
           
            ->addColumn('date', function($row){               
                return date('d, M, Y',strtotime($row->created_at));
            })
            ->make(); 
    }

     //Guest

public function allGuestOrders(Request $request)
  {
      $data['page_title']='Maintenance Orders';
      $data['orderCount']=Order::where('type', 'guest_product')
      ->where('status','!=','completed')->count();

      return view('manage.admin.orders.allGuestOrders',$data); 
  }


     public function ajax_guestorders(Request $request)
    {        
       $list = Order::where('orders.status','!=', 'completed')
        ->join('guests','guests.id','orders.user_id')
       ->select('orders.*','guests.first_name','guests.last_name','guests.username');
        
        if(!empty($request->uname)){          
            $keyword=$request->uname;
             $list->where('guests.username',$keyword)->orWhere('guests.email',$keyword)->orWhere('users.mobile',$keyword);
        }
        if(!empty($request->order_id)){            
              $list->where('orders.order_number',$request->order_id);
        }
        if(!empty($request->status)){    
              $status=$request->status;  
              $list->where('orders.status',$status);
        }

        $list->where('orders.type', 'guest_product');
        return DataTables::of($list)
            ->order(function ($query) {                   
                $query->orderBy('orders.id', 'desc');
                })
            ->addIndexColumn()
            ->addColumn('full_name', function($row){               
                return $row->first_name;
            })
             ->addColumn('total_amount', function($row){               
                return priceFormat($row->total_amount);
            })
             ->addColumn('total_pv', function($row){               
               // return number_format($row->total_pv);
            })->addColumn('payment_method', function($row){               
                $method='-';
                if($row->payment_method==1)
                {
                    $method='Transaction Pin';
                }elseif ($row->payment_method==2) {
                     $method='Online';
                }
                elseif ($row->payment_method==3) {
                    $method='Cash On Delivery';
                }
                elseif ($row->payment_method==4) {
                    $method='Cash Wallet';
                }

                return $method;
            })
           
            ->addColumn('date', function($row){               
                return date('d, M, Y',strtotime($row->created_at));
            })
            ->make(); 
    }

public function markaspaidOrderGuest(Request $request)
  {
    $success=false;
          $url='';
          $msg='';
     $order=Order::find($request->id);  
     $order->payment_status=$request->status;
      if($order->save())
      {

         
           if($order->payment_method==3 && $order->total_pv>0)
            {
            
         
            $order_pv=$order->total_pv; 
            $user=User::find($order->user_id);
            
            if($order->type=='package')
            {
               // $log=LendingLog::where('order_id',$order->id)->first();
                //if(!empty($user->referral_id))
                //{    
                 //update_team_business($user->referral_id,$order_pv); 
                //}
                //$user->self_business=$user->self_business+$order_pv;
                //$user->package_id=$log->package_id;
                //$user->save();                         
                //updateDepositPV($user->id,$order_pv);

                //if($request->status=='completed'){            
                 //$log->status=1;
                 //$log->save();
               // }
                //distributeReferralCommission($user->referral_id,$user->id,$order_pv,$log->id);  
           

            }else{

                  
                    //$user->self_bv=$user->self_bv+$order_pv;
                    //$user->save(); 
                    //updateDepositBV($user->id,$order_pv);  

                    //if(!empty($user->referral_id))
                    //{    
                    // update_team_bv($user->referral_id,$order_pv); 
                    // $order_id=$order->id;
                    // distributeReferralCommissionBV($user->referral_id,$user->id,$order_pv,$order_id);
                    ;
                    //}   
                    
            }   
            

          }



         $success=true;
         $msg= 'Order marked as paid successfully';  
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



public function updateGuestOrder(Request $request, $id)
  {
     $order=Order::find($id); 
     $user=Guest::find($order->user_id);  
     $order->status_date=$request->date;
     $order->status=$request->status;
      if($order->save())
      {

        $message="Your order #".$order->order_number." ".$request->status." on ".$request->date."";
        //$message ="Congratulations, your account activated successfully.";
        send_email($user['email'], 'Order ', $user['first_name'].' '.$user['last_name'], $message);

        GuestOrder::create([
            'order_id'=>$order->id,
            'guest_id'=>$order->user_id,
            'order_number'=>$order->order_number,
            'discerption'=>$message,
        ]);
         return redirect()->back()->with('msg', 'Status updated successfully');  
      }
      else{
         return redirect()->back()->with('delmsg', 'Server busy please try later');  
      }
  }


  public function CompleteMaintenanceGuest(Request $request)
    {
        $data['page_title']='Maintenance Completed Orders';
        $data['orderCount']=Order::where('type', 'guest_product')->where('status','completed')->count();

        return view('manage.admin.orders.mainteance_cpt_guest',$data); 
    }

    public function ajax_complete_maintenance_guest(Request $request)
    {        
       $list = Order::where('orders.status', 'completed')
        ->join('guests','guests.id','orders.user_id')
       ->select('orders.*','guests.first_name','guests.last_name','guests.username');
        
        if(!empty($request->uname)){          
            $keyword=$request->uname;
             $list->where('guests.username',$keyword)->orWhere('guests.email',$keyword)->orWhere('guests.mobile',$keyword);
        }
        if(!empty($request->order_id)){            
              $list->where('orders.order_number',$request->order_id);
        }
        // if(!empty($request->status)){    
        //       $status=$request->status;  
        //       $list->where('orders.status',$status);
        // }
        
        $list->where('orders.type', 'guest_product');
        return DataTables::of($list)
            ->order(function ($query) {                   
                $query->orderBy('orders.id', 'desc');
                })
            ->addIndexColumn()
            ->addColumn('full_name', function($row){               
                return $row->first_name.''.$row->last_name;
            })
             ->addColumn('total_amount', function($row){               
                return priceFormat($row->total_amount);
            })
             ->addColumn('total_pv', function($row){               
                //return number_format($row->total_pv);
            })->addColumn('payment_method', function($row){               
                $method='-';
                if($row->payment_method==1)
                {
                    $method='Transaction Pin';
                }elseif ($row->payment_method==2) {
                     $method='Razer Pay';
                }
                elseif ($row->payment_method==3) {
                    $method='Cash On Delivery';
                }
                elseif ($row->payment_method==4) {
                    $method='Cash Balance';
                }

                return $method;
            })
           
            ->addColumn('date', function($row){               
                return date('d, M, Y',strtotime($row->created_at));
            })
            ->make(); 
    }


    public function ajax_allrecorders_by_admin(Request $request)
    {        
       $list = Order::where('orders.status', '!=','completed')->where('order_by',1)
       ->join('users','users.id','orders.user_id')
       ->select('orders.*','users.first_name','users.last_name','users.username');
        
        if(!empty($request->uname)){          
            $keyword=$request->uname;
             $list->where('users.username',$keyword)->orWhere('users.email',$keyword)->orWhere('users.phone_no',$keyword);
        }
        if(!empty($request->order_id)){            
              $list->where('orders.order_number',$request->order_id);
        }
        if(!empty($request->status)){    
              $status=$request->status;  
              $list->where('orders.status',$status);
        }

         $list->where('orders.type', 'package');
       return DataTables::of($list)
            ->order(function ($query) {                   
                $query->orderBy('orders.id', 'desc');
                })
            ->addIndexColumn()
            ->addColumn('full_name', function($row){               
                return getUserFullName($row->user_id);
            })
             ->addColumn('total_amount', function($row){               
                return priceFormat($row->total_amount);
            })
             ->addColumn('total_pv', function($row){               
                return number_format($row->total_pv);
            })->addColumn('payment_method', function($row){        

                $method=$row->description2;
                // if($row->payment_method==1)
                // {
                //     $method='Transaction Pin';
                // }elseif ($row->payment_method==2) {
                //      $method='Online';
                // }
                // elseif ($row->payment_method==3) {
                //     $method='Cash On Delivery';
                // }
                // elseif ($row->payment_method==4) {
                //     $method='Cash Wallet';
                // }

                return $method;
            })
           
            ->addColumn('date', function($row){               
                return date('d, M, Y',strtotime($row->created_at));
            })
            ->make(); 
    }


    public function OrderByAdmin(Request $request)
    {
        $data['page_title']='Package Activate By Admin';
        $data['lending_log']=LendingLog::where('payment_method', 'admin')->get();
        return view('manage.admin.orders.admin_orders',$data); 
    }
}