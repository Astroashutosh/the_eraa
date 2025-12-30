<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SendEmail;
use App\Models\ContactUs;
use App\Models\Announcement;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use DB;
use Auth;
use Session;
use PDF;
use DataTables;

class EmailController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }


 public function send_emails(Request $request){
 	$data['page_title']="Send Emails";

 	 $data['info']='';

    if($request->mid)
    {
      $data['info']=SendEmail::where('id',decrypt($request->mid))->first();
    }
 	$data['users']=User::where('type','user')->get();
 	return  view('manage.admin.email.index',$data);
 }


public function compose_email(Request $request){

	 $success=false;
            $url='';
            $msg='';
            $this->validate($request,[
                      
              'to' => 'required',             
              'subject' => 'required',             
              'message' => 'required|min:100',             
                        
            ]);

            
  try {
  	   $user=User::find($request->to);
         $cont['from_user_id']=Auth::id();
         $cont['to_user_id']=$user->id;
         $cont['to_email']=$user->email;
         $cont['to_name']=$user->first_name.' '.$user->last_name;
         $cont['subject']=$request->subject;        
         $cont['message']=$request->message;
        
        $save=SendEmail::create($cont);
        if($save)
        {
          $success=true;
          $msg="Email send successfully";
          $message=$request->message;

            send_email($user['email'],$request->subject, $user['first_name'].' '.$user['last_name'], $message); 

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


 public function getEmailList(){
 	$list=SendEmail::select('send_emails.*');
      return DataTables::of($list)
            ->order(function ($query) {                   
                $query->orderBy('id','desc');
            })
            ->addIndexColumn()
           
            ->addColumn('short_message', function($row){    
              $msg=strip_tags($row->message);           
                return  \Illuminate\Support\Str::words($msg, 10,'....');
            })->addColumn('created_at', function($row){               
                return dateFormat($row->created_at);
            })->addColumn('mid', function($row){               
                return encrypt($row->id);
            })
            ->make();
 }



 public function announcements(Request $request){

 	$data['page_title']="Announcements";
 	$data['info']='';

    if($request->mid)
    {
      $data['info']=Announcement::where('id',decrypt($request->mid))->first();
    }
 	return  view('manage.admin.email.announcement',$data);
 }


  public function getAnnouncementList(){
 	$list=Announcement::select('announcements.*');
      return DataTables::of($list)
            ->order(function ($query) {                   
                $query->orderBy('id','desc');
            })
            ->addIndexColumn()
           
            ->addColumn('short_message', function($row){    
              $msg=strip_tags($row->message);           
                return  \Illuminate\Support\Str::words($msg, 10,'....');
            })->addColumn('created_at', function($row){               
                return dateFormat($row->created_at);
            })->addColumn('mid', function($row){               
                return encrypt($row->id);
            })
            ->make();
 }




public function send_announcement(Request $request){

	 $success=false;
            $url='';
            $msg='';
            $this->validate($request,[
                      
                      
              'subject' => 'required',             
              'message' => 'required|min:100',             
                        
            ]);

            
  try {
  	  
         
         $cont['subject']=$request->subject;        
         $cont['message']=$request->message;
        
        $save=Announcement::create($cont);
        if($save)
        {
          $success=true;
          $msg="Announcement send successfully";
          $message=$request->message;
          
      /*
          $users=User::where('type','user')->get();
          foreach($users as $user)
          {
            send_email($user['email'],$request->subject, $user['first_name'].' '.$user['last_name'], $message); 
           }
           */ 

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



}
