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
use App\Models\LuckydrawWalletTransferLog;
use App\Models\LuckyDrawParticipate;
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
use App\Models\ServiceCategory;
use App\Models\ServiceSubCategory;
use Illuminate\Support\Str;
use DataTables;
class ServiceController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }


 public function serviceCategory(){
    
    $data['page_title']='Service Category';
    $data['list']=ServiceCategory::orderBy('id','desc')->get();
    return view('manage.admin.service_portal.service_category',$data);
 }


public function serviceCategorySave(Request $request){
        $request->validate([
            'name'=>'required',
         ],[           
           'name.required'=>'Category name required'   
         ]);
      
    $check=ServiceCategory::where('name',$request->name)->count();
    if($check==0) 
    {       
       $cate=new ServiceCategory();
       $cate->name=$request->name;
       $cate->status=$request->status;
      
        if($cate->save()){
            $type="msg";
            $msg="Category added successfully.";
        }else{
            $type="delmsg";
            $msg="Server is busy, please try after sometimes.";
        }
    }else{
        $type="delmsg";
        $msg="Category already added."; 
    }
       
        return redirect()->back()->with($type, $msg);
}



public function update_category(Request $request,$id){
        $request->validate([
            'name'=>'required',
         ],[           
           'name.required'=>'Category name required'   
         ]);
      
    $check=ServiceCategory::where('name',$request->name)->where('id','!=',$id)->count();
    if($check==0) 
    {       
       $cate=ServiceCategory::where('id',$id)->first();
       $cate->name=$request->name;
       $cate->status=$request->status;
      
        if($cate->save()){
            $type="msg";
            $msg="Category updated successfully.";
        }else{
            $type="delmsg";
            $msg="Server is busy, please try after sometimes.";
        }
    }else{
        $type="delmsg";
        $msg="Category already added."; 
    }
       
        return redirect()->back()->with($type, $msg);
}


 public function subCategory(){
    
    $data['page_title']='Service Sub Category';
     $data['cates']=ServiceCategory::where('status',1)->orderBy('name','asc')->get();
    $data['list']=ServiceSubCategory::join('service_categories','service_categories.id','service_sub_categories.category_id')->select('service_sub_categories.*','service_categories.name as service_category')->orderBy('id','desc')->get();
    return view('manage.admin.service_portal.sub_category',$data);
 }





public function serviceSubCategorySave(Request $request){
        $request->validate([
            'category_id'=>'required',
            'name'=>'required',
         ],[           
           'category_id.required'=>'Service category  required',   
           'name.required'=>'Sub category name required',   
         ]);
      
    $check=ServiceSubCategory::where('name',$request->name)->count();
    if($check==0) 
    {       
       $cate=new ServiceSubCategory();
       $cate->name=$request->name;
       $cate->category_id=$request->category_id;
       $cate->status=$request->status;
      
        if($cate->save()){
            $type="msg";
            $msg="Sub category added successfully.";
        }else{
            $type="delmsg";
            $msg="Server is busy, please try after sometimes.";
        }
    }else{
        $type="delmsg";
        $msg="Sub category already added."; 
    }
       
        return redirect()->back()->with($type, $msg);
}

public function update_sub_category(Request $request,$id){
        $request->validate([
            'category_id'=>'required',
            'name'=>'required',
         ],[           
           'category_id.required'=>'Service category  required',   
           'name.required'=>'Sub category name required',   
         ]);
      
    $check=ServiceSubCategory::where('name',$request->name)->where('id','!=',$id)->count();
    if($check==0) 
    {       
       $cate=ServiceSubCategory::where('id',$id)->first();
       $cate->name=$request->name;
       $cate->category_id=$request->category_id;
       $cate->status=$request->status;
      
        if($cate->save()){
            $type="msg";
            $msg="Sub category added successfully.";
        }else{
            $type="delmsg";
            $msg="Server is busy, please try after sometimes.";
        }
    }else{
        $type="delmsg";
        $msg="Sub category already added."; 
    }
       
        return redirect()->back()->with($type, $msg);
}


public function viewdetails(){

     $data['ads']=Advertisement::join('service_categories','service_categories.id','advertisements.category_id')
    ->join('service_sub_categories','service_sub_categories.id','advertisements.sub_category_id')
    ->select('advertisements.*','service_categories.name as category','service_sub_categories.name as sub_category')->limit(10)
    ->orderBy('id','desc')->get();
    return view('manage.admin.service_portal.view',$data);
 }
 
 public function view_service($id){
    $id=decrypt($id);
    $data['services']=ServiceCategory::where('status',1)->orderBy('name','asc')->get();
    $data['ads']=Advertisement::join('service_categories','service_categories.id','advertisements.category_id')
    ->join('service_sub_categories','service_sub_categories.id','advertisements.sub_category_id')
    ->select('advertisements.*','service_categories.name as category','service_sub_categories.name as sub_category')
    ->where('advertisements.id',$id)
    ->first();
    return view('manage.admin.service_portal.viewService',$data);
 }


 public function service_status(Request $request){
    {
      
       $success=false;
       $url='';
       $msg='';
 
       
 
        $ads = Advertisement::where('id', $request->id)->first();
        if(empty($ads))
        {
            $msg= "Invalid Request";
        }
        else{ 
 
        
        if($request->status=='approve')
        {
          $ads->status=$request->status;
          $ads->save();
          
          // if both upline approved then mark id as active
 
          
           $msg="Request approved successfully.";
          $success=true;
        }else{
 
          $ads->status=$request->status;
          $ads->save();
 
          $msg="Request rejected successfully.";
          $success=true;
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
 


 }


}
