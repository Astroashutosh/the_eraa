<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Income;
use App\Models\WithdrawMethod;
use App\Models\WithdrawTransaction;
use App\Models\BusinessValue;
use Auth;
use Illuminate\Support\Facades\Session;
use App\Models\Package;
use App\Models\Deposit;
use App\Models\Gateway;
use App\Models\Membership;
use App\Models\LogActivity;
use App\Models\LendingLog;
use Carbon\Carbon;
use App\Models\RoiTransaction;
use App\Models\MemberExtra;
use App\Models\Chat;
use App\Models\UserWallet;
use App\Models\UserPersonalDetail;
use App\Models\KycRequest;
use App\Models\Transpin;
use App\Models\PaymentReceipt;

use App\Models\Advertisement;
use App\Models\AdvertisementLogs;

use App\Models\ContactUs;
use App\Models\ServiceCategory;
use App\Models\ServiceSubCategory;
use Illuminate\Support\Str;
use DB;
use PDF;
use DataTables;
use Image;


class ServiceController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
 public function addNewService()
 {
    $data['page_title']='Add Service';
       $data['services']=ServiceCategory::where('status',1)->orderBy('name','asc')->get();
    return view('manage.user.service_portal.add_service',$data);
 }


 public function editService($id)
 {
    $id=decrypt($id);
    $data['page_title']='Edit Service';
    $data['services']=ServiceCategory::where('status',1)->orderBy('name','asc')->get();
    $data['ads']=Advertisement::join('service_categories','service_categories.id','advertisements.category_id')
    ->join('service_sub_categories','service_sub_categories.id','advertisements.sub_category_id')
    ->select('advertisements.*','service_categories.name as category','service_sub_categories.name as sub_category')
    ->where('advertisements.id',$id)
    ->first();
    return view('manage.user.service_portal.edit_service',$data);
 }

public function getSubCates(Request $request)
{
   
   $html="<option value=''>First choose service category</option> ";

   $sub_cates=ServiceSubCategory::where(['category_id'=>$request->cat_id,'status'=>1])->orderBy('name','asc')->get();
if($sub_cates->count()>0)
{
    $html ="<option value=''>Choose sub category</option>";
   foreach($sub_cates as $cate)
   {
    $html .="<option value='".$cate->id."'>".$cate->name."</option>";
   }

 
}
 echo $html;


}


public function submitService(Request $request)
{
     $success=false;
      $url='';
      $msg='';


       $this->validate($request,[
                'category_id' => 'required',
                'sub_category_id' => 'required',
                'company_name' => 'required',
                'email' => 'required',
                'contact' => 'required|numeric',             
                'address' => 'required',             
                //'image' => 'required|mimes:png,jpg,jpeg|max:10000', 
            ]);



      $adv=new Advertisement();
      $adv->user_id=Auth::user()->id;
      $adv->company_name=$request->company_name;
      $adv->category_id=$request->category_id;
      $adv->sub_category_id=$request->sub_category_id;
      $adv->email=$request->email;
      $adv->contact=$request->contact;
      $adv->address=$request->address;
      // if($request->file('image'))
      // {
      //   $image = time().'.'.$request->image->extension();
      //   $request->image->move(public_path('uploads/ads'), $image);
      //   $adv->image =$image ;
      // }
     $images=array();
      if($files=$request->file('gallary'))
          {
           
            foreach($files as $file){



               // $ImageUpload = Image::make($file);
               // $ImageUpload->resize(222,222);
                $name=rand(100, 999).'.'.$file->extension();

              //  echo $name.'<br>';
               //$storage = public_path('uploads/ads').$name;
               //$ImageUpload = $ImageUpload->save($storage);
               $file->move(public_path('uploads/ads'), $name);
               $images[]=$name;
            }
            $adv->image=json_encode($images);
          }

    $adv->save();
     if($adv){
        $advlog=new AdvertisementLogs();
        $advlog->user_id=Auth::user()->id;
        $advlog->ad_id=$adv->id;
        $advlog->adv_user_id=$adv->user_id;
        $advlog->company_name=$adv->company_name;
        $advlog->email=$adv->email;
        $advlog->contact=$adv->contact;
        $advlog->address=$adv->address;
        $advlog->image =json_encode($images);
        
        $advlog->save();
        $url=url('my-services');
        $success=true;
        $msg='Service request submitted successfully';
      }else{
        $msg='Server is busy, please try later.';
      }


        echo json_encode(
            array(
                'valid'=>$success,
                'msg'=>$msg,
                'url'=>$url,
                )
             );
}



public function updateService(Request $request)
{
     $success=false;
      $url='';
      $msg='';


       $this->validate($request,[
                'category_id' => 'required',
                'sub_category_id' => 'required',
                'company_name' => 'required',
                'email' => 'required',
                'contact' => 'required|numeric',             
                'address' => 'required',             
                //'image' => 'required|mimes:png,jpg,jpeg|max:10000', 
            ]);



      $adv=Advertisement::where('id',$request->id)->first();
      $adv->user_id=Auth::user()->id;
      $adv->company_name=$request->company_name;
      $adv->category_id=$request->category_id;
      $adv->sub_category_id=$request->sub_category_id;
      $adv->email=$request->email;
      $adv->contact=$request->contact;
      $adv->address=$request->address;
      $adv->status='pending';
      // if($request->file('image'))
      // {
      //   $image = time().'.'.$request->image->extension();
      //   $request->image->move(public_path('uploads/ads'), $image);
      //   $adv->image =$image ;
      // }
     $images=array();
      if($files=$request->file('gallary'))
          {
           

           $images=array();
            $gall=json_decode($adv->image);
            foreach($gall as $img)
            {
               $images[]=$img;
            }

            foreach($files as $file){



               // $ImageUpload = Image::make($file);
               // $ImageUpload->resize(222,222);
                $name=rand(100, 999).'.'.$file->extension();

              //  echo $name.'<br>';
               //$storage = public_path('uploads/ads').$name;
               //$ImageUpload = $ImageUpload->save($storage);
               $file->move(public_path('uploads/ads'), $name);
               //$images[]=$name;

               array_push($images,$name);
            }
            $adv->image=json_encode($images);
          }

    $adv->save();
     if($adv){
        $advlog=new AdvertisementLogs();
        $advlog->user_id=Auth::user()->id;
        $advlog->ad_id=$adv->id;
        $advlog->adv_user_id=$adv->user_id;
        $advlog->company_name=$adv->company_name;
        $advlog->email=$adv->email;
        $advlog->contact=$adv->contact;
        $advlog->address=$adv->address;
        $advlog->image =json_encode($images);
        
        $advlog->save();
        $url=url('my-services');
        $success=true;
        $msg='Service request updated successfully';
      }else{
        $msg='Server is busy, please try later.';
      }


        echo json_encode(
            array(
                'valid'=>$success,
                'msg'=>$msg,
                'url'=>$url,
                )
             );
}




 public function del_pack_gallary(Request $request)
 {

   $success=false;
   $url='';
   $msg='';
   if(!empty($request->pid))
     {
          $index=$request->index;
         $package=Advertisement::where('id',$request->pid)->first();

         $gallary=json_decode($package->image);
         unset($gallary[$index]);
        $package->image=json_encode($gallary);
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



public function myServices()
{        
     $data['page_title']='My Services';
   
    $data['ads']=Advertisement::join('service_categories','service_categories.id','advertisements.category_id')
    ->join('service_sub_categories','service_sub_categories.id','advertisements.sub_category_id')
    ->select('advertisements.*','service_categories.name as category','service_sub_categories.name as sub_category')
    ->where('advertisements.user_id',Auth::id())->orderBy('id','desc')->get();
    return view('manage.user.service_portal.my_services',$data);
}



 
}