<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\General;
use App\Models\Banner;
use App\Models\About_us;
use App\Models\Service;
use App\Models\Faq;
use App\Models\Team;
use App\Models\FaqCategory;
use App\Models\Cms;
use App\Models\ContactUs;
use App\Models\OurClients;
use App\Models\Testimonial;
use App\Models\Advertisement;
use App\Models\Articale;

use App\Models\Package;
use App\Models\Project;

class FrontController extends Controller
{ 

    public function index_new()
    {        
        return view('manage.front.index_new');
    }


    public function index()
    {        
        $data['page_title']='HOME'; 
       
        $data['projects']=Project::limit(9)->orderBy('id','desc')->get();
        $data['services']=Service::limit(3)->orderBy('id','desc')->get();
        $data['packages']=Package::where('status',1)->get();
        $data['pack']=Package::where('status',1)->orderBy('id','desc')->get();
        $data['slide']=Testimonial::get(['id','image']);
        $data['categories']=Category::limit(3)->orderBy('created_at','asc')->get();
        $data['about_us']=About_us::first();
         dd($data);
        //return view('manage.front.index',$data);
    }

public function ProductDetail(){

    $data['packageDetail']=Package::get();
      // dd($data);
    return view('manage.front.product_Idetail', $data);
}
   
public function about_us(){
    $data['page_title']='About Us';
    //$data['faq']=FaqCategory::orderBy('id','desc')->get();
    return view('manage.front.about_us',$data);
 }
   public function career() {
    $data['page_title'] = 'Career';
    return view('manage.front.career', $data);
}


public function contact_us(){
    $data['page_title']='Contact Us';
    $data['faq']=FaqCategory::orderBy('id','desc')->get();
    return view('manage.front.contact_us',$data);
 }
 // public function contact_us(){
 //    $data['page_title']='Contact Us';
 //    $data['faq']=FaqCategory::orderBy('id','desc')->get();
 //    return view('manage.front.contact_us',$data);
 // }
public function legal_document() {
    $data['page_title'] = 'Legal Document';
    return view('manage.front.legal_document', $data);
}


 public function Gallery(){
  $data['page_title']='Gallery';
  return view('manage.front.gallery',$data);
}

public function Blogs(){
  $data['page_title']='Blogs';
  return view('manage.front.blog',$data);
}
public function Download(){
  $data['page_title']='Download';
  return view('manage.front.download',$data);
}

public function Video(){
  $data['page_title']='Video';
  return view('manage.front.video',$data);
}

public function service_portal(){
    $data['page_title']='Service Portal';
    $data['services']=Advertisement::join('service_categories','service_categories.id','advertisements.category_id')
    ->join('service_sub_categories','service_sub_categories.id','advertisements.sub_category_id')
    ->select('advertisements.*','service_categories.name as category','service_sub_categories.name as sub_category')->limit(10)
    ->orderBy('id','desc')->get();
    $data["post_count"]=Advertisement::where('status','approve')->count();
    return view('manage.front.service_portal',$data);
 }


 public function product(){
  $data['categories']=Category::get();
  $data['products']=Product::get();
  return view('manage.front.product',$data);
 }

public function next_advertisement(Request $request)
 {
   $row=$request->row;
   $limit=10;
  
   $ads=Advertisement::join('service_categories','service_categories.id','advertisements.category_id')
    ->join('service_sub_categories','service_sub_categories.id','advertisements.sub_category_id')
    ->select('advertisements.*','service_categories.name as category','service_sub_categories.name as sub_category')->offset($row)->limit(10)
    ->orderBy('id','desc')->get();
    ob_start();
    if($ads->count() >0){
      foreach ($ads as $key => $adv) {


        foreach(json_decode($adv->image) as $gal)               
              {
                $image=$gal;
               
            }
         ?>
         <div class="col-md-12 col-lg-3 mb-4 mb-lg-0 pb-5">
           <div class="card text-black shadow zoom">
             <img src="<?=asset('public/uploads/ads/'.$image);?>"
               class="card-img-top" alt="iPhone" />
             <div class="">
               <div class="text-center mt-1 pb-2">
                 <h6 class="text-primary mb-1 pt-3" style="text-align: left; margin-left: 8px;"> <?=$adv->company_name?></h6>
                 <p>Id : #<?=$adv->id;?></p>
                 <p>Email : <?=$adv->email;?></p>
                 <p>Contact No. : <?=$adv->contact;?></p>
                 <p>Address : <?=$adv->address;?>  </p>   
                 <p>Category : <?=$ads->category;?>  </p>  
               </div>
             </div>
           </div>
         </div>
         <?php
      }
    }
    $html=ob_get_clean();
    echo json_encode(array('html' =>$html));
 }




 
public function services(){
    $data['page_title']='Our Services';
    $data['services']=Service::orderBy('id','desc')->get();
    return view('manage.front.services',$data);
 }
 

public function faqs(){
    $data['page_title']='FAQs';
    $data['faq']=FaqCategory::orderBy('id','desc')->get();
    return view('manage.front.faqs',$data);
 }



public function our_team(){
    $data['page_title']='Our Team';
    $data['teams']=Team::orderBy('id','desc')->get();
    return view('manage.front.our_team',$data);
 }



public function our_projects(){
    $data['page_title']='Our Projects';
    $data['faq']=FaqCategory::orderBy('id','desc')->get();
    return view('manage.front.our_projects',$data);
 }


public function privacy_policy(){
    $data['page_title']='Privacy Policies';
    $data['faq']=FaqCategory::orderBy('id','desc')->get();
    return view('manage.front.privacy',$data);
 }



public function terms(){
    $data['page_title']='Terms & Conditions';
    $data['faq']=FaqCategory::orderBy('id','desc')->get();
    return view('manage.front.terms',$data);
 }

 public function returns_policy(){
    $data['page_title']='Refund and Returns Policy';
    return view('manage.front.returns_policy',$data);
 }

 public function BathSoap(){
  $data['page_title']='Bath Soap';
  return view('manage.front.sital-bath-soap',$data);
}

public function BlogDetails(){
  $data['page_title']='Blog Details';
  return view('manage.front.blogs-details',$data);
}
public function ReturnExchange(){
  $data['page_title']='Return & exchange';
  return view('manage.front.return-and-exchange',$data);
}
public function ShippingDelivery(){
  $data['page_title']='Shipping delivery';
  return view('manage.front.shipping-delivery',$data);
}

public function submit_enquiry(Request $request)
{


    $success=false;
            $url='';
            $msg='';
            $this->validate($request,[
              'fullname' => 'required',             
              'phone' => 'required|numeric|min:11',             
              'email' => 'required|email',             
              'message' => 'required|min:10',             
                        
            ]);
            
  try {
         $cont['name']=$request->fullname;
         $cont['phone']=$request->phone;
         $cont['email']=$request->email;
         $cont['message']=$request->message;
        
        $save=ContactUs::insert($cont);
        if($save)
        {
          $success=true;
          $msg="Your enquiry submitted successfully";

           // send_email($user['email'], 'Account Created Successfully', $user['first_name'].' '.$user['last_name'], $message); 

        }else{
            $msg="Server busy please, try after some time";
        }

       }catch (Exception $e) {

             $msg=$e->getMessage();
    
          }

            echo json_encode(array(
              'valid'=>$success,
              'msg'=>$msg,
              'url'=>$url,
              ));







}
  public function show_about_us()
{
$data=about_us::get();
        return view('manage.front.about_us', compact('data'));
    }

 
}