<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\About_us;
use App\Models\Join_us;
use App\Models\Ico_rating;
use App\Models\Feature;
use App\Models\Smart_contract;
use App\Models\Trading;
use App\Models\Token;
use App\Models\Token_d;
use App\Models\Team;
use App\Models\Blog;
use App\Models\Faq;
use App\Models\Roadmap;
use App\Models\Service;
use App\Models\Cms;
use App\Models\General;
use App\Models\InvesterBoard;
use App\Models\AmsChart;
use App\Models\OurClients;
use App\Models\VideoSlider;
use App\Models\Testimonial;
use App\Models\Project;
use App\Models\Articale;
use DB;

class CmsController extends Controller
{
      public function __construct()
      {
        $this->middleware('auth');
       }



     public function testimonials($id="")
      {
        $data['page_title']='Testimonials';
        $data['vdo']="";
        if(!empty($id)){
            $data['vdo']=Testimonial::where('id',$id)->first();
        }
        $data['sliders']=Testimonial::get();
        return view('manage.admin.front_interface.testimonials.index',$data);
      }


      public function saveTestimonails(Request $request)
      {
         $request->validate([ 
            //  'name' => 'required',
            //  'address' => 'required',
             'image' => 'required',
            //  'message' => 'required',
              ]);
         if(!empty($request->id))
         {
            $slider=Testimonial::where('id',$request->id)->first();
         }else{
             $slider=new Testimonial;
         }    
           // $slider->name=$request->input('name');
           // $slider->address=$request->input('address');
           // $slider->message=$request->input('message');
          if($request->file('image'))
          {

           if(!empty($request->id))
             {
             $path = public_path('uploads/testi/');
             $link = $path . $slider->image;
             if (file_exists($link)) {
                @unlink($link);
              }   
           }


           $fileName = $request->image->getClientOriginalName();
           $image = time().'_'.$fileName;//.'.'.$request->video->extension();
           $request->image->move(public_path('uploads/testi'), $image);
           $slider->image =$image;
          }         
          $save=$slider->save();
          if($save)
          {
             $msg = " Testimonial saved successfully.";
             return redirect('admin/testimonials')->with('msg', $msg);

           }else{
              $msg = " Please try again";
               return redirect()->back()->with('delmsg', $msg);
          }
         
     }





     public function videoSliders($id="")
      {
        $data['page_title']='Sliders';
        $data['vdo']="";
        if(!empty($id)){
            $data['vdo']=VideoSlider::where('id',$id)->first();
        }
        $data['sliders']=VideoSlider::get();
        return view('manage.admin.front_interface.slider.index',$data);
      }



      public function uploadVideoSlider(Request $request)
      {
         $request->validate([ 
             'video' => 'required|mimetypes:video/mp4|max:102400'
              ]);
         if(!empty($request->id))
         {
            $slider=VideoSlider::where('id',$request->id)->first();
         }else{
          $slider=new VideoSlider;
         }    
           $slider->heading=$request->input('heading');

          $slider->description=$request->input('description');
         if($request->file('video'))
          {

           if(!empty($request->id))
             {
             $path = public_path('uploads/video/');
             $link = $path . $slider->video;
             if (file_exists($link)) {
                @unlink($link);
              }   
           }


           $fileName = $request->video->getClientOriginalName();
           $video = time().'_'.$fileName;//.'.'.$request->video->extension();
           $request->video->move(public_path('uploads/video'), $video);
           $slider->video =$video;
          }         
          $save=$slider->save();
          if($save)
          {
             $msg = " Video saved successfully.";
             return redirect('admin/video-sliders')->with('msg', $msg);

           }else{

              $msg = " Please try again";
               return redirect()->back()->with('delmsg', $msg);
          }
         
     }
     
     public function banners()
      {
        $data['page_title']='Banner';
        $data['banners']=Banner::get();
        return view('manage.admin.front_interface.banner',$data);
      }




      public function add_banner(){ 
        $data['page_title']='Add New banner';
         $data['banners']=Banner::first();
        return view('manage.admin.front_interface.add',$data);
    }
    public function save(Request $request)
 {
          $banner=new Banner();
          $banner->heading=$request->input('heading');
          $banner->sub_heading=$request->input('sub_heading');
          $banner->description=$request->input('description');
         if($request->file('image'))
          {
           $image = time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/banner'), $image);
           $banner->image =$image;
          }         
          $save=$banner->save();
          $msg = "  Banner  added successfully.";
        return redirect()->route('banner.list')->with('msg', $msg);
     }
         public function update_banner()
         { 
        $data['page_title']='Update Banner';
        $data['banners']=Banner::first();
        return view('manage.admin.front_interface.banner.index',$data);
      }
      public function update(Request $request)
      {
         $banner=Banner::first();    
          $banner->heading=$request->input('heading');
          // $banner->sub_heading=$request->input('sub_heading');
          $banner->description=$request->input('description');
         if($request->file('image'))
          {
           $image = time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/banner'), $image);
           $banner->image =$image;
          }         
          $save=$banner->save();
          $msg = "  Banner  Update successfully.";
        return redirect()->back()->with('msg', $msg);
     }
     //about
   public function abouts()
      {
        $data['page_title']='About Section';
        $data['about']=About_us::first();
        return view('manage.admin.front_interface.about.index',$data);
      }
      public function update_about(Request $request)
      {
         $about=About_us::first();   
          $about->heading=$request->input('heading');
          $about->description=$request->input('description');
          //$about->youtube_link=$request->input('youtube_link');
         if($request->file('image'))
          {
           $image = time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/about'), $image);
           $about->image =$image;
          }         
           if($about->save())
      {
         return redirect()->back()->with('msg', 'About Update successfully');  
      }
      else{
         return redirect()->back()->with('delmsg', 'Server busy please try later');  
      }
  }
//join us
    public function joins()
      {
        $data['page_title']='Join Us';
        $data['joins']=Join_us::get();
        return view('manage.admin.front_interface.join_us.index',$data);
      }
      public function add_join(){ 
        $data['page_title']='Add New Join';
         $data['joins']=Join_us::first();
        return view('manage.admin.front_interface.join_us.add',$data);
    }
    public function join_save(Request $request)
 {
          $join=new Join_us();
          $join->nmber=$request->input('nmber');
          $join->heading=$request->input('heading');
          $join->description=$request->input('description');
          $save=$join->save();
          $msg = "added successfully.";
        return redirect()->route('join.list')->with('msg', $msg);
     }
         public function update_join($id="")
         { 
        $data['page_title']='Update Join Us';
        $data['joins']=Join_us::where('id',$id)->first();
        return view('manage.admin.front_interface.join_us.update',$data);
      }
      public function join_update(Request $request,$id="")
      {
         $join=Join_us::where('id',$id)->first();    
           $join->nmber=$request->input('nmber');
          $join->heading=$request->input('heading');
          $join->description=$request->input('description');
          $save=$join->save();
          $msg = " Update successfully.";
        return redirect()->route('join.list')->with('msg', $msg);
     }
     //rating
      public function icoratings()
      {
        $data['page_title']='Ratings';
        $data['icorating']=Ico_rating::get();
        return view('manage.admin.front_interface.rating.index',$data);
      }
      public function add_icorating(){ 
        $data['page_title']='Add New Rating';
         $data['icorating']=Ico_rating::first();
    return view('manage.admin.front_interface.rating.add',$data);
    }
    public function rating_save(Request $request)
 {
          $icorating=new Ico_rating();
          $icorating->rating=$request->input('rating');
         if($request->file('image'))
          {
           $image = time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/rating'), $image);
           $icorating->image =$image;
          }         
          $save=$icorating->save();
          $msg = " Added successfully.";
        return redirect()->route('icorating.list')->with('msg', $msg);
     }
         public function update_icorating($id="")
         { 
        $data['page_title']='Update Rating';
        $data['icorating']=Ico_rating::where('id',$id)->first();
        return view('manage.admin.front_interface.rating.update',$data);
      }   
      public function icorating_update(Request $request,$id="")
      {
         $icorating=Ico_rating::where('id',$id)->first();
          $icorating->rating=$request->input('rating');
         if($request->file('image'))
          {
           $image = time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/rating'), $image);
           $icorating->image =$image;
          }         
          $save=$icorating->save();
          $msg = "Update successfully.";
        return redirect()->route('icorating.list')->with('msg', $msg);
     }
     //feature
     public function features()
      {
        $data['page_title']='Feature';
        $data['feature']=Feature::get();
        return view('manage.admin.front_interface.feature.index',$data);
      }
      public function add_feature(){ 
        $data['page_title']='Add New Feature';
         $data['feature']=Feature::first();
    return view('manage.admin.front_interface.feature.add',$data);
    }
    public function feature_save(Request $request)
 {
          $feature=new Feature();
          $feature->heading=$request->input('heading');
          $feature->description=$request->input('description');
         if($request->file('image'))
          {
           $image = time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/feature'), $image);
           $feature->image =$image;
          }         
          $save=$feature->save();
          $msg = " Added successfully.";
        return redirect()->route('feature.list')->with('msg', $msg);
     }
         public function update_feature($id="")
         { 
        $data['page_title']='Update Feature';
       $data['feature']=Feature::where('id',$id)->first();
        return view('manage.admin.front_interface.feature.update',$data);
      }
      public function feature_update(Request $request, $id="")
      {
         $feature=Feature::where('id',$id)->first();
          $feature->heading=$request->input('heading');
          $feature->description=$request->input('description');
         if($request->file('image'))
          {
           $image = time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/feature'), $image);
           $feature->image =$image;
          }         
          $save=$feature->save();
          $msg = "Update successfully.";
        return redirect()->route('feature.list')->with('msg', $msg);
     }
//smart contact
      public function smart_contracts()
      {
        $data['page_title']='SC Feature';
       $data['smart_contracts']=Smart_contract::get();
        return view('manage.admin.front_interface.smart_contract_feature.index',$data);
      }
     public function update_smart_contract()
         { 
        $data['page_title']='Update SC Feature';
        $data['smart_contracts']=Smart_contract::first();
        return view('manage.admin.front_interface.smart_contract_feature.update',$data);
      }
      public function smart_contract_update(Request $request)
      {
         $smart_contract=Smart_contract::first();    
        $smart_contract->heading=$request->input('heading');
        $smart_contract->sub_heading=$request->input('sub_heading');
        $smart_contract->description=$request->input('description');
        $smart_contract->descriptions=$request->input('descriptions');
        $smart_contract->sub_heading_1=$request->input('sub_heading_1');
        $smart_contract->description_1=$request->input('description_1');
        $smart_contract->sub_heading_2=$request->input('sub_heading_2');
        $smart_contract->description_2=$request->input('description_2');
        $smart_contract->sub_heading_3=$request->input('sub_heading_3');
        $smart_contract->description_3=$request->input('description_3');
          $save=$smart_contract->save();
          $msg = " Update successfully.";
        return redirect()->route('smart_contract.list')->with('msg', $msg);
     }
    //trading
public function tradings()
      {
        $data['page_title']='Our Trading Platform';
       $data['tradings']=Trading::get();
        return view('manage.admin.front_interface.trading.index',$data);
      }
     public function update_trading()
         { 
        $data['page_title']='Update Trading Platform';
        $data['tradings']=Trading::first();
        return view('manage.admin.front_interface.trading.update',$data);
      }
      public function trading_update(Request $request)
      {
         $trading=Trading::first();    
        $trading->heading=$request->input('heading');
        $trading->description=$request->input('description');
        $trading->feature_1=$request->input('feature_1');
        $trading->feature_2=$request->input('feature_2');
        $trading->feature_3=$request->input('feature_3');
        $trading->feature_4=$request->input('feature_4');
        $trading->feature_5=$request->input('feature_5');
         if($request->file('image'))
          {
           $image = time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/trading'), $image);
           $trading->image =$image;
          }     
          $save=$trading->save();
          $msg = " Update successfully.";
        return redirect()->route('trading.list')->with('msg', $msg);
     }
// token
      public function tokens()
      {
        $data['page_title']='Token Details';
        $data['token']=Token::get();
        return view('manage.admin.front_interface.token.index',$data);
      }
      public function add_token(){ 
        $data['page_title']='Add New Token';
         $data['token']=Token::first();
    return view('manage.admin.front_interface.token.add',$data);
    }
    public function token_save(Request $request)
 {
          $token=new Token();
          $token->round=$request->input('round');
          $token->price=$request->input('price');
          $token->value=$request->input('value');
          $token->tokens=$request->input('tokens');
          $token->bouns=$request->input('bouns');
         if($request->file('image'))
          {
           $image = time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/token'), $image);
           $token->image =$image;
          }         
          $save=$token->save();
          $msg = " Added successfully.";
        return redirect()->route('token.list')->with('msg', $msg);
     }
         public function update_token($id="")
         { 
        $data['page_title']='Update token';
        $data['token']=Token::where('id',$id)->first();
        return view('manage.admin.front_interface.token.update',$data);
      }
      public function token_update(Request $request,$id="")
      {
         $token=Token::where('id',$id)->first();
         //$token=Token::first();    
          $token->round=$request->input('round');
          $token->price=$request->input('price');
          $token->value=$request->input('value');
          $token->tokens=$request->input('tokens');
          $token->bouns=$request->input('bouns');
          $save=$token->save();
          $msg = "Update successfully.";
        return redirect()->route('token.list')->with('msg', $msg);
     }
     // token distibution
public function token_ds()
      {
        $data['page_title']='Token_d Details';
        $data['token_d']=Token_d::get();
        return view('manage.admin.front_interface.token_d.index',$data);
      }
      public function add_token_d(){ 
        $data['page_title']='Add New Token_d';
         $data['token_d']=Token_d::first();
    return view('manage.admin.front_interface.token_d.add',$data);
    }
    public function token_d_save(Request $request)
 {
          $token_d=new Token_d();
          $token_d->token_ds=$request->input('token_ds');
          $token_d->description=$request->input('description');
         if($request->file('image'))
          {
           $image = time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/token_d'), $image);
           $token_d->image =$image;
          }         
          $save=$token_d->save();
          $msg = " Added successfully.";
        return redirect()->route('token_d.list')->with('msg', $msg);
     }
         public function update_token_d($id="")
         { 
        $data['page_title']='Update token_d';
        $data['token_d']=Token_d::where('id',$id)->first();
        return view('manage.admin.front_interface.token_d.update',$data);
      }
      public function token_d_update(Request $request,$id="")
      {
         $token_d=Token_d::where('id',$id)->first();
         //$token_d=Token_d::first();    
          $token_d->token_ds=$request->input('token_ds');
          $token_d->description=$request->input('description');
          $save=$token_d->save();
          $msg = "Update successfully.";
        return redirect()->route('token_d.list')->with('msg', $msg);
     }
// team
       public function teams()
      {
        $data['page_title']='Team Details';
        $data['team']=Team::get();
        $data['cms']=Cms::first();
        return view('manage.admin.front_interface.team.index',$data);
      }
      public function add_team(){ 
        $data['page_title']='Add New Team';
         $data['team']=Team::first();
    return view('manage.admin.front_interface.team.add',$data);
    }
    public function team_save(Request $request)
 {
          $team=new Team();
          $team->name=$request->input('name');
          $team->designation=$request->input('designation');
          $team->facebookLink=$request->input('facebookLink');
          $team->twitterLink=$request->input('twitterLink');
          $team->linkedInLink=$request->input('linkedInLink');
         if($request->file('image'))
          {
           $image =Time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/team'), $image);
           $team->image =$image;
          }         
          $save=$team->save();
          $msg = " Added successfully.";
        return redirect()->route('team.list')->with('msg', $msg);
     }
         public function update_team($id="")
         { 
        $data['page_title']='Update team';
        $data['team']=Team::where('id',$id)->first();
        return view('manage.admin.front_interface.team.update',$data);
      }
      public function team_update(Request $request,$id="")
      {
         $team=Team::where('id',$id)->first();
         //$team=team::first();    
          $team->name=$request->input('name');
          $team->designation=$request->input('designation');
          $team->facebookLink=$request->input('facebookLink');
          $team->twitterLink=$request->input('twitterLink');
          $team->linkedInLink=$request->input('linkedInLink');
          if($request->file('image'))
          {
           $image =Time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/team'), $image);
           $team->image =$image;
          }   
          $save=$team->save();
          $msg = "Update successfully.";
        return redirect()->route('team.list')->with('msg', $msg);
     }
// blog  
      public function blogs()
      {
        $data['page_title']='Blog Details';
        $data['blog']=Blog::get();
        return view('manage.admin.front_interface.blog.index',$data);
      }
      public function add_blog(){ 
        $data['page_title']='Add New Blog';
         $data['blog']=Blog::first();
    return view('manage.admin.front_interface.blog.add',$data);
    }
    public function blog_save(Request $request)
 {
          $blog=new Blog();
          $blog->heading=$request->input('heading');
          $blog->description=$request->input('description');
         if($request->file('image'))
          {
           $image =Time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/blog'), $image);
           $blog->image =$image;
          }         
          $save=$blog->save();
          $msg = " Added successfully.";
        return redirect()->route('blog.list')->with('msg', $msg);
     }
         public function update_blog($id="")
         { 
        $data['page_title']='Update Blog';
        $data['blog']=Blog::where('id',$id)->first();
        return view('manage.admin.front_interface.blog.update',$data);
      }
      public function blog_update(Request $request,$id="")
      {
         $blog=Blog::where('id',$id)->first();
         //$blog=blog::first();    
          $blog->heading=$request->input('heading');
          $blog->description=$request->input('description');
          if($request->file('image'))
          {
           $image =Time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/blog'), $image);
           $blog->image =$image;
          }   
          $save=$blog->save();
          $msg = "Update successfully.";
        return redirect()->route('blog.list')->with('msg', $msg);
     }



// articales  
      public function articales()
      {
        $data['page_title']='Articales Details';
        $data['blog']=Articale::get();
        return view('manage.admin.front_interface.articale.index',$data);
      }
      public function add_articales(){ 
        $data['page_title']='Add New Blog';
         $data['blog']=Articale::first();
    return view('manage.admin.front_interface.articale.add',$data);
    }

    public function articales_save(Request $request)
 {


          $blog=new Articale();
          $blog->title=$request->input('title');
          $blog->categoary=$request->input('categoary');
          $blog->description=$request->input('description');
         if($request->file('image'))
          {
           $image =Time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/blog'), $image);
           $blog->image =$image;
          }         
          $save=$blog->save();
          $msg = " Added successfully.";
        return redirect()->route('articales.list')->with('msg', $msg);
     }
         public function update_articales($id="")
         { 
        $data['page_title']='Update articales';
        $data['blog']=Articale::where('id',$id)->first();
        return view('manage.admin.front_interface.articale.update',$data);
      }
      public function articales_update(Request $request,$id="")
      {

        
         $blog=Articale::where('id',$id)->first();
         //$blog=blog::first();    
          $blog->title=$request->input('title');
          $blog->categoary=$request->input('categoary');
          $blog->description=$request->input('description');
          if($request->file('image'))
          {
           $image =Time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/blog'), $image);
           $blog->image =$image;
          }   
          $save=$blog->save();
          $msg = "Update successfully.";
        return redirect()->route('articales.list')->with('msg', $msg);
     }
     // upload Qr 

      public function UploadQr()
      {
        $data['page_title']='Upload QR';
        $data['qr']=DB::table('qr')->get();
        return view('manage.admin.front_interface.qr.index',$data);
      }
      public function add_qr(){ 
        $data['page_title']='Upload New Qr';
         $data['qr']=DB::table('qr')->get();
    return view('manage.admin.front_interface.qr.add',$data);
    }
    public function qr_save(Request $request)
 {
          
         if($request->file('image'))
          {
           $image =Time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads'), $image);
           $image =$image;
          }         
          $save['type']=$request->type;
          $save['image']=$image;
          $save1=DB::table('qr')->insert($save);
          $msg = " Added successfully.";
        return redirect()->route('qr.list')->with('msg', $msg);
     }
         public function update_qr($id="")
         { 
        $data['page_title']='Update QR';
        $data['qr']=DB::table('qr')->where('id',$id)->first();
        return view('manage.admin.front_interface.qr.update',$data);
      }
      public function qr_update(Request $request,$id="")
      {
       // dd($request->all());
       $image='';
         //$blog=blog::first();    
          // $blog->heading=$request->input('heading');
          // $blog->description=$request->input('description');
          if($request->file('image'))
          {
           $image =Time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads'), $image);
           $image=$image;
          }   
          $save['type']=$request->type;
          if($request->image){
            $save['image']=$image;
          }
          
          $save1=DB::table('qr')->where('id',$id)->update($save);
          $msg = "Update successfully.";
        return redirect()->route('qr.list')->with('msg', $msg);
     }

     // end qr 
//  faq
       public function faqs()
      {
        $data['page_title']='FAQ Details';
        $data['cms']=Cms::first();
        $data['faq']=Faq::get();
        return view('manage.admin.front_interface.faq.index',$data);
      }
      public function add_faq(){ 
        $data['page_title']='Add New FAQ';
        // $data['faq']=Faq::first();
    return view('manage.admin.front_interface.faq.add',$data);
    }
    public function faq_save(Request $request)
 {
          $faq=new Faq();
          $faq->question=$request->input('question');
          $faq->position=$request->input('position');
          $faq->answare=$request->input('answare');    
          $save=$faq->save();
          $msg = " Added successfully.";
        return redirect()->route('faq.list')->with('msg', $msg);
     }
         public function update_faq($id="")
         { 
        $data['page_title']='Update FAQ';
        $data['faq']=Faq::where('id',$id)->first();
        return view('manage.admin.front_interface.faq.update',$data);
      }
      public function faq_update(Request $request,$id="")
      {
         $faq=Faq::where('id',$id)->first(); 
          $faq->question=$request->input('question');
          $faq->answare=$request->input('answare');
           $faq->position=$request->input('position');
          $save=$faq->save();
          $msg = "Update successfully.";
        return redirect()->route('faq.list')->with('msg', $msg);
     }
/// roadmapp
       public function roadmaps()
      {
        $data['page_title']='Roadmap Details';
        $data['roadmap']=Roadmap::get();
        $data['cms']=Cms::first();
        return view('manage.admin.front_interface.roadmap.index',$data);
      }
      public function add_roadmap(){ 
        $data['page_title']='Add New Roadmap';
        // $data['roadmap']=roadmap::first();
    return view('manage.admin.front_interface.roadmap.add',$data);
    }
    public function roadmap_save(Request $request)
 {
          $roadmap=new Roadmap();
          // $roadmap->heading=$request->input('heading');
          $roadmap->description=$request->input('description');    
          // $roadmap->date_month=$request->input('date_month');    
          $roadmap->year=$request->input('year');    
          $save=$roadmap->save();
          $msg = " Added successfully.";
        return redirect()->route('roadmap.list')->with('msg', $msg);
     }
         public function update_roadmap($id="")
         { 
        $data['page_title']='Update Roadmap';
        $data['roadmap']=Roadmap::where('id',$id)->first();
        return view('manage.admin.front_interface.roadmap.update',$data);
      }
      public function roadmap_update(Request $request,$id="")
      {
         $roadmap=Roadmap::where('id',$id)->first(); 
         // $roadmap->heading=$request->input('heading');
          $roadmap->description=$request->input('description');    
          // $roadmap->date_month=$request->input('date_month');    
          $roadmap->year=$request->input('year');
          $save=$roadmap->save();
          $msg = "Update successfully.";
        return redirect()->route('roadmap.list')->with('msg', $msg);
     }


// services
     public function services()
      {
        $data['page_title']='Service Details';
        $data['service']=Service::get();
        $data['cms']=Cms::first();
        return view('manage.admin.front_interface.service.index',$data);
      }
      public function add_service(){ 
        $data['page_title']='Add New Service';
        // $data['service']=service::first();
    return view('manage.admin.front_interface.service.add',$data);
    }
    public function service_save(Request $request)
    {
          $service=new Service();
          $service->heading=$request->input('heading');
          $service->description=$request->input('description');    
          if($request->file('image'))
          {
           $image =Time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/service'), $image);
           $service->image =$image;
          }   
          $save=$service->save();
          $msg = " Added successfully.";
        return redirect()->route('service.list')->with('msg', $msg);
     }
     public function update_service($id="")
         { 
        $data['page_title']='Update Service';
        $data['service']=Service::where('id',$id)->first();
        return view('manage.admin.front_interface.service.update',$data);
      }
      public function service_update(Request $request,$id="")
      {
         $service=Service::where('id',$id)->first(); 
         $service->heading=$request->input('heading');
          $service->description=$request->input('description');    
           if($request->file('image'))
          {
           $image =Time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/service'), $image);
           $service->image =$image;
          }              
          $save=$service->save();
          $msg = "Update successfully.";
        return redirect()->route('service.list')->with('msg', $msg);
     }



// projects
     public function projects()
      {
        $data['page_title']='Service Details';
        $data['service']=Project::get();
        $data['cms']=Cms::first();
        return view('manage.admin.front_interface.projects.index',$data);
      }
      public function add_project(){ 
        $data['page_title']='Add New Service';
        // $data['service']=service::first();
    return view('manage.admin.front_interface.projects.add',$data);
    }
    public function project_save(Request $request)
    {
          $service=new Project();
          $service->heading=$request->input('heading');
          $service->description=$request->input('description');    
          if($request->file('image'))
          {
           $image =Time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/projects'), $image);
           $service->image =$image;
          }   
          $save=$service->save();
          $msg = " Added successfully.";
        return redirect()->route('projects.list')->with('msg', $msg);
     }
     public function update_project($id="")
         { 
        $data['page_title']='Update Project';
        $data['service']=Project::where('id',$id)->first();
        return view('manage.admin.front_interface.projects.update',$data);
      }
      public function project_update(Request $request,$id="")
      {
         $service=Project::where('id',$id)->first(); 
         $service->heading=$request->input('heading');
          $service->description=$request->input('description');    
           if($request->file('image'))
          {
           $image =Time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/projects'), $image);
           $service->image =$image;
          }              
          $save=$service->save();
          $msg = "Update successfully.";
        return redirect()->route('projects.list')->with('msg', $msg);
     }






 public function home_page_cms(){
    $data['page_title']='Home Page Content';
    $data['general']=General::first();
    $data['cms']=Cms::find(1);
    return view('manage.admin.front_interface.home_page.index',$data);
    }



     public function contact_us(){
    $data['page_title']='Home Page Content';
    $data['general']=General::first();
    $data['cms']=Cms::find(1);
    return view('manage.admin.front_interface.contact_us.index',$data);
    }
    public function token_sale(){
    $data['page_title']='Token Sale';
    $data['general']=General::first();
    $data['cms']=Cms::find(1);
    return view('manage.admin.front_interface.token.index',$data);
    }
      public function add_cms_details(Request $request){
        $cms=Cms::find(1);
        if($request->type=="service"){
            $cms->service_heading=$request->service_heading;
            $cms->service_description=$request->service_description;
            if($request->file('service_banner'))
          {
           $service_banner =rand(99,11).'_service_banner.'.$request->service_banner->extension();
           $request->service_banner->move(public_path('uploads/banner'), $service_banner);
           $cms->service_banner =$service_banner;
          }
        }
        elseif($request->type=="project"){
            $cms->project_heading=$request->project_heading;
            $cms->project_description=$request->project_description;
            if($request->file('project_banner'))
          {
           $project_banner =rand(99,11).'_project_banner.'.$request->project_banner->extension();
           $request->project_banner->move(public_path('uploads/banner'), $project_banner);
           $cms->project_banner =$project_banner;
          }
        }
        elseif($request->type=="roadmap"){
            $cms->roadmap_heading=$request->roadmap_heading;
            $cms->roadmap_description=$request->roadmap_description;
        }elseif($request->type=="faqteam"){
            $cms->faq_heading=$request->faq_heading;
            $cms->faq_description=$request->faq_description;

          if($request->file('faq_banner'))
          {
           $faq_banner =rand(99,11).'_faqs_banner.'.$request->faq_banner->extension();
           $request->faq_banner->move(public_path('uploads/banner'), $faq_banner);
           $cms->faq_banner =$faq_banner;
          }
        }
        elseif($request->type=="home"){

          if($request->file('home_left_banner'))
          {
           $home_left_banner =rand(99,11).'_home_banner.'.$request->home_left_banner->extension();
           $request->home_left_banner->move(public_path('uploads/banner'), $home_left_banner);
           $cms->home_left_banner =$home_left_banner;
          }

          if($request->file('home_right_banner'))
          {
           $home_right_banner =rand(99,11).'_home_banner.'.$request->home_right_banner->extension();
           $request->home_right_banner->move(public_path('uploads/banner'), $home_right_banner);
           $cms->home_right_banner =$home_right_banner;
          }

            if($request->file('about_image'))
          {
           $about_image =rand(99,11).'_home_banner.'.$request->about_image->extension();
           $request->about_image->move(public_path('uploads/banner'), $about_image);
           $cms->about_image =$about_image;
          }

           if($request->file('about_box_image'))
          {
           $about_box_image =rand(99,11).'_home_banner.'.$request->about_box_image->extension();
           $request->about_box_image->move(public_path('uploads/banner'), $about_box_image);
           $cms->about_box_image =$about_box_image;
          }

          if($request->file('who_image'))
          {
           $who_image =rand(99,11).'_home_banner.'.$request->who_image->extension();
           $request->who_image->move(public_path('uploads/banner'), $who_image);
           $cms->who_image =$who_image;
          }
            $cms->home_heading=$request->home_heading;
            $cms->home_description=$request->home_description;
            $cms->emp_heading=$request->emp_heading;
            $cms->box1_heading=$request->box1_heading;
            $cms->box1_sub_heading=$request->box1_sub_heading;
            $cms->box1_sdesc=$request->box1_sdesc;
            $cms->box2_heading=$request->box2_heading;
            $cms->box2_sub_heading=$request->box2_sub_heading;
            $cms->box2_sdesc=$request->box2_sdesc;
            $cms->box3_heading=$request->box3_heading;
            $cms->box3_sub_heading=$request->box3_sub_heading;
            $cms->box3_sdesc=$request->box3_sdesc;
            $cms->abt_experience=$request->abt_experience;
            $cms->abt_heading=$request->abt_heading;
            $cms->abt_description=$request->abt_description;
            $cms->abt_feature1=$request->abt_feature1;
            $cms->abt_feature2=$request->abt_feature2;
            $cms->abt_feature3=$request->abt_feature3;
            $cms->abt_wheading=$request->abt_wheading;
            $cms->abt_wdescription=$request->abt_wdescription;
            $cms->abt_vdo_link=$request->abt_vdo_link;
            $cms->abt_greview=$request->abt_greview;
            $cms->abt_ctreview=$request->abt_ctreview;
           
        }  


        elseif($request->type=="team"){

          if($request->file('team_banner'))
          {
           $team_banner =rand(99,11).'_team_banner.'.$request->team_banner->extension();
           $request->team_banner->move(public_path('uploads/team'), $team_banner);
           $cms->team_banner =$team_banner;
          }
            $cms->team_heading=$request->team_heading;
            $cms->team_description=$request->team_description;
        }elseif($request->type=="contact"){
            //$cms->contact_heading=$request->contact_heading;
            //$cms->contact_description=$request->contact_description;
            $cms->address=$request->address;
            $cms->mobile_no=$request->mobile_no;
            $cms->email=$request->email;
            $cms->calc_heading=$request->calc_heading;
            $cms->calc_description=$request->calc_description;
            $cms->price_heading=$request->price_heading;
            $cms->price_description=$request->price_description;
            $cms->spin_heading=$request->spin_heading;
            $cms->spin_description=$request->spin_description;
        }
        elseif($request->type=="token"){
            $cms->token_sale_heading=$request->token_sale_heading;
            $cms->token_sale_description=$request->token_sale_description;
            $cms->ts_addvisers=$request->ts_addvisers;
            $cms->ts_marketing=$request->ts_marketing;
            $cms->ts_public_sale=$request->ts_public_sale;
            $cms->ts_pre_sale=$request->ts_pre_sale;
            $cms->ts_project_sale=$request->ts_project_sale;
            $cms->td_ico_sale=$request->td_ico_sale;
            $cms->td_build_out=$request->td_build_out;
            $cms->td_team_advisor=$request->td_team_advisor;
            $cms->td_private_investor=$request->td_private_investor;
            $cms->td_bounty=$request->td_bounty;
            $cms->starting_time=$request->starting_time;
            $cms->starting_date=$request->starting_date;
            $cms->ending_time=$request->ending_time;
            $cms->ending_date=$request->ending_date;
            $cms->sale_raised=$request->sale_raised;
            $cms->soft_caps=$request->soft_caps;
            $cms->token_24_low=$request->token_24_low;
            $cms->token_24_high=$request->token_24_high;
        }
        $cms->save();
        $msg="Data updated successfully";
        return redirect()->back()->with('msg', $msg);
    }
    public function invester_board ()
      {
        $data['page_title']='Invester Board';
        $data['team']=InvesterBoard::get();
        return view('manage.admin.front_interface.invester.index',$data);
      }
     public function add_invester(){ 
        $data['page_title']='Add New Invester';
    return view('manage.admin.front_interface.invester.add',$data);
    }
    public function invester_save(Request $request)
 {
          $team=new InvesterBoard();
          $team->name=$request->input('name');
          $team->designation=$request->input('designation');
          $team->description=$request->input('description');
         if($request->file('image'))
          {
           $image =Time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/invester'), $image);
           $team->image =$image;
          }         
          $save=$team->save();
          $msg = " Added successfully.";
        return redirect()->route('invester.list')->with('msg', $msg);
     }
         public function update_invester($id="")
         { 
        $data['page_title']='Update team';
        $data['team']=InvesterBoard::where('id',$id)->first();
        return view('manage.admin.front_interface.invester.update',$data);
      }
      public function invester_update(Request $request,$id="")
      {
         $team=InvesterBoard::where('id',$id)->first();
         //$team=team::first();    
          $team->name=$request->input('name');
          $team->designation=$request->input('designation');
          $team->description=$request->input('description');
          if($request->file('image'))
          {
           $image =Time().'.'.$request->image->extension();
           $request->image->move(public_path('uploads/invester'), $image);
           $team->image =$image;
          }   
          $save=$team->save();
          $msg = "Update successfully.";
        return redirect()->route('invester.list')->with('msg', $msg);
     }
      public function allocation_content()
      {
        $data['page_title']='Allocation Content';
        $data['general']=AmsChart::find(1);
        $data['token_dist']=AmsChart::find(2);
        return view('manage.admin.front_interface.allocation_content',$data);
      }
      public function del_nft_feature(Request $request)
 {
   $success=false;
   $url='';
   $msg='';
   if(!empty($request->pid))
     {
          $index=$request->index;
         $package=FrontContent::where('id',$request->pid)->first();
         $property=json_decode($package->allocations,true);
       //  echo print_r($property['key']);die;
         unset($property['key'][$index]);
         unset($property['value'][$index]);
        $package->allocations=$property;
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
 public function updateAllocationc(Request $request, $id)
    {
       $link=AmsChart::find($id);
      $link->allocations=json_encode($request->property);
      if($link->save())
      {
         return redirect()->back()->with('msg', 'Content updated successfully');
      }
      else{
         return redirect()->back()->with('delmsg', 'Server busy please try later');
      }
    }
    public function our_clients()
      {
        $data['page_title']='Our Clients';
        $data['maps']=OurClients::get();
        return view('manage.admin.front_interface.our_clients',$data);
      }
public function addClients(Request $request)
         {
         $link=new OurClients();
         if($request->file('logo'))
          {
            // $path = public_path('uploads/clients/');
            // $link1 = $path . $link->logo ;
            // if (file_exists($link1)) {
            //     @unlink($link1);
            // }
            $logo = time().'_part.'.$request->logo->extension();
            $request->logo->move(public_path('uploads/clients'), $logo);
            $link->brand_logo =$logo ;
          }
           $link->brand =$request->brand;
          if($link->save())
              {
                 return redirect()->back()->with('msg', 'Clients added successfully');
              }
              else{
                 return redirect()->back()->with('delmsg', 'Server busy please try later');
              }
       }









 // public function faqs()
 //      {
 //        $data['page_title']='FAQ Details';
 //        $data['faq']=Faq::orderBy('id','desc')->get();
 //        return view('manage.admin.faq.index',$data);
 //      }
 //      public function add_faq(){ 
 //        $data['page_title']='Add New FAQ';
 //        $data['ctg']=FaqCategory::get();
 //        return view('manage.admin.faq.add',$data);
 //      }
 //      public function faq_save(Request $request){
 //        $request->validate([
 //        'ctg'=>'required',
 //        'question'=>'required',
 //        'answer'=>'required',
 //    ]);
 //          $faq=new Faq();
 //          $faq->ctg=$request->ctg;
 //          $faq->question=$request->question;
 //          $faq->answare=$request->answer;    
 //          $save=$faq->save();
 //          if($save){
 //            $msg = "Faq added successfully.";
 //            $type="msg";
 //          }else{
 //            $msg = "Something went wrong!";
 //            $type="delmsg";
 //          }
 //          return redirect()->route('faq.list')->with($type,$msg);
 //      }
 //      public function update_faq($id=""){ 
 //        $data['page_title']='Update FAQ';
 //        $data['faq']=Faq::where('id',$id)->first();
 //        $data['ctg']=FaqCategory::get();
 //        return view('manage.admin.faq.update',$data);
 //      }
 //      public function faq_update(Request $request,$id){
 //          $request->validate([
 //        'ctg'=>'required',
 //        'question'=>'required',
 //        'answer'=>'required',
 //    ]);
 //         $faq=Faq::where('id',$id)->first(); 
 //         if(!empty($id)){
 //          $faq->question=$request->question;
 //          $faq->answare=$request->answer;
 //          $faq->ctg=$request->ctg;
 //          $save=$faq->save();
 //          $msg = "Faq updated successfully.";
 //          $type="msg";
 //        }else{
 //           $msg = "Something went wrong!";
 //            $type="delmsg";
 //        }
 //        return redirect()->route('faq.list')->with($type, $msg);
 //     }
 //     public function faq_delete(Request $request){
 //        $success = false;
 //        $message = "";
 //        $url = "";
 //        $id=$request->id;
 //        $data=Faq::where('id',$id)->delete();  
 //        if($data){
 //          $success = true;
 //          $message = "Faq Deleted successfully";
 //        }else{
 //          $message = "Server busy please try later";
 //        }
 //        echo json_encode(array(
 //          "valid"=>$success,
 //          "url" => $url,
 //          "msg" => $message
 //      ));
 //     }










}
