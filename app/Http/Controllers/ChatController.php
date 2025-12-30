<?php
namespace App\Http\Controllers;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Income;
use App\Models\WithdrawMethod;
use App\Models\WithdrawTransaction;
use Auth;
use Illuminate\Support\Facades\Session;
use App\Models\Package;
use App\Models\Deposit;
use App\Models\Gateway;
use App\Models\Membership;
use App\Models\LogActivity;
use App\Models\ExchangeRecord;
use App\Models\LendingLog;
use Carbon\Carbon;
use App\Models\RoiTransaction;
use App\Models\TokenTransaction;
use App\Models\MembershipTokenTransaction;
use App\Models\TransferRecord;
use App\Models\LotteryWinner;
use App\Models\General;
use App\Models\WithdrawToken;
use App\Models\Chat;
use App\Models\GroupChat;
use App\Models\EmailNotification;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;


class ChatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $data['page_title']='Chat';
        return view('manage.user.chat.index',$data);
    }
    public function search_user(Request $request){
      $success = false;
      $message = "";
      ob_start();
      $login_uid=Auth::user()->id;
      $login_id=Auth::user()->id;
      $text = $request->text;
      $users=User::where('id','!=',1)->where('id','!=',$login_uid)->where('username', 'LIKE', '%'.$text.'%')->get();
 ?>
    <ul id="country-list" class="chat-list list-unstyled m-b-0">
    <?php
  if(count($users) >0)
  {
     foreach($users as $user)
     {
        $path = 'public/uploads/user/';
        $imgsrc=asset($path.$user->image);
        ?>
        <li class="clearfix" >
          <a href="javascript:void(0)" onclick="selectuser(<?php echo $user->id; ?>)" id="act<?php echo  $user->id; ?>" data-aid="<?php echo  $user->id; ?>">
          <img src="<?php echo $imgsrc;?>" alt="avatar">
          <div class="about">
            <div class="name"><?php echo $user->first_name." ".$user->last_name?></div>
            <div class="status">
              <!-- <i class="material-icons offline">fiber_manual_record</i> left 7 mins ago </div> 
                    <div class="text"><=$this->last_message($user->id,$login_id);?></div>
                    <=$this->count_unseen_message($user->id,$login_id);?>
              -->
              <!--<i class="material-icons offline">fiber_manual_record</i>-->
             <?php echo $this->last_message($user->id,$login_id);?><span class="text-right"><?php echo $this->count_unseen_message($user->id,$login_id);?></span>
              </div>
              </div>
          </div>
          </a>
        </li>
    <?php
      }
  }else{ ?>
<li class="clearfix">
    Not found
</li>
 <?php }
 ?>
</ul>
 <?php
  $data=ob_get_clean();
 echo json_encode(array(
    "data"=>$data,
    "success"=>$success,
    "message" => $message
  ));
}
function count_unseen_message($from_user_id, $to_user_id)
{
    $output = '';
    $count=Chat::where(['from_user_id'=>$from_user_id,'to_user_id'=>$to_user_id,'status'=>0])->count();
    if($count > 0)
    {
        $output = '<span style="padding:4px 7px;border-radius: 100%;font-size:10px;background-color:green;float: right;color:#fff;">'.$count.'</span>';
    }
    return '';
}
public function last_message($from_user_id, $to_user_id)
{
    $output = '';
    $data=Chat::where('from_user_id',$to_user_id)->where('to_user_id',$from_user_id)->orderBy('id','DESC')->get();
    // DB::select( DB::raw("SELECT * FROM chats 
    // WHERE from_user_id = '$to_user_id' 
    // AND to_user_id = '$from_user_id' 
    //  ORDER by id desc") );   
    if(count($data) > 0)
    {        
        $output = 'You: '. $data[0]->message;
    }
    return $output;
}
public function showchat(Request $request)
{
    $success = true;
  $message = "";
  $to_user_id=$request->to_user_id;
  $login_uid=Auth::user()->id;
  $chat_header=$this->get_user_chat_header($to_user_id);
  $data=$this->fetch_user_chat_history($login_uid, $to_user_id);
  // $videos=$this->fetch_user_videos($login_uid, $to_user_id);
  // $attachments=$this->fetch_user_attachments($login_uid, $to_user_id);
  echo json_encode(array(
    "data"=>$data,
    "chat_header"=>$chat_header,
    "success"=>$success,
    "message" => $message
  ));
}
public function short_name($name) {
 //The strtoupper() function converts a string to uppercase.
    $name  = strtoupper($name); 
    //prefixes that needs to be removed from the name
    $remove = ['.', 'MRS', 'MISS', 'MS', 'MASTER', 'DR', 'MR'];
    $nameWithoutPrefix=str_replace($remove," ",$name);
    $words = explode(" ", $nameWithoutPrefix);
    //this will give you the first word of the $words array , which is the first name
    $firtsName = reset($words); 
    //this will give you the last word of the $words array , which is the last name
    $lastName  = end($words);
    echo substr($firtsName,0,1); 
    echo substr($lastName ,0,1); 
}
public function get_user_chat_header($to_user_id){
     ob_start();
     $login_ago='';
     $user=User::where('id',$to_user_id)->first();
     $userlog=LogActivity::where("subject","Login")->where('user_id',$to_user_id)->orderBy('id','desc')->first();
     if (!empty($userlog)) {
       $last_login=$userlog->created_at;
       $login_ago=\Carbon\Carbon::parse($last_login)->diffForHumans();
     }
     $aaid = Auth::user()->email;
    if(Auth::user()->id != 1){
    $affiliate_banner ="";
     }
    ?>
    
    <div class="row">
            <div class="col-md-8">
                <div class="chat-header clearfix">
      <img src="<?php echo asset('public/uploads/user/'.$user->image)?>" alt="avatar">
      <div class="chat-about">
                <div class="chat-with">
                    Chat With <?php echo $user->first_name." ".$user->last_name?>
               </div>
            </div>

            </div>
    </div>
            <div class="col-md-4">
                 <div class="chat-header clearfix">
              <div class="chat-about">
                <div class="chat-with" style="font-size:12px;">Username: <?php echo $user->username; ?>
               </div>
               <div class="chat-num-messages"><?php echo $login_ago?></div>
         
        </div>

    </div>
       </div>
   </div>        
            
    <?php 
    $data1=ob_get_clean();
    return $data1;
}
public function fetch_user_chat_history($from_user_id, $to_user_id)
{
    $output='';
     $chats = DB::select("select * from chats where from_user_id = $from_user_id  and to_user_id = $to_user_id or from_user_id=$to_user_id and to_user_id = $from_user_id order by created_at asc");
    ob_start();
    foreach($chats as $chat)
    {
        $user_name = '';
        $dynamic_background = '';
        $chat_message = '';
        $date = date('d M' , strtotime($chat->created_at));
        $time = date('h:m:A' , strtotime($chat->created_at));
        
        if($chat->from_user_id == $from_user_id)
        {
            if($chat->status == '2')
            {
                $chat_message = '<em><i class="fa fa-ban"></i>You deleted this message</em>';
                $user_name = '<b class="text-success">You</b>';
                $user_name1='';
            }else
            {
                $chat_message = $chat->message;
                $user_name1 = '<button type="button" class="btn btn-danger btn-xs remove_chat" id="'.$chat->id.'"  data-toid="'.$to_user_id.'">x</button>&nbsp;<b class="text-success"></b>';
                $user_name = '<button type="button" class="btn btn-danger btn-xs remove_chat" id="'.$chat->id.'">x</button>&nbsp;<b class="text-success">You</b>';
            }
            ?>
            <div class="chat-item chat-right">
              <div class="chat-details">
                 <?php 
                   if($chat->reply_uid !=0  && $chat->status != '2') 
                    { 
                        $reply=Chat::find($chat->reply_uid);
                    ?>
                   <div class="chat-msg-reply" >You
                    <br>
                    <?php echo $reply->message;?>
                    </div>
                   <?php } ?>
                   <?php if($chat->status != '2'){ ?>
                 <a href="javascript:void(0)" class="reply_chat" data-id="<?php echo $chat->id;?>" data-toid="<?php echo $to_user_id;?>"><i class="icon fa fa-reply"></i></a>

<a href="javascript:void(0)" class="remove_chat" data-id="<?php echo $chat->id;?>" data-toid="<?php echo $to_user_id;?>"><i class="icon fa fa-trash"></i></a>
                            <?php } ?>
                <div class="chat-text" id="msg-box<?php echo $chat->id;?>" ><?php echo $chat_message;?>
               
                            <?php if(!empty($chat->video_link) && $chat->status != '2'){ ?>
                                <br>
                                <?php echo $video_link;?>
                            <?php  } ?>
              </div>
              <div class="chat-time"><?php echo $date;?> | <?php echo $time;?></div>
            </div>
          </div>
<?php
        }
        else
        {
            if($chat->status == '2')
            {
                $chat_message = '<em><i class="fa fa-ban"></i> This message has been removed</em>';
            }
            else
            {
                $chat_message = $chat->message;
            }
            $getname=User::find($chat->from_user_id);
            $get_user_name=$getname->first_name." ".$getname->last_name."<br/>";
            $user_name = '<b class="text-danger"> Chat with '.$get_user_name.'</b>';
            ?>
            <div class="chat-item chat-left">
              <div class="chat-details">
                <?php if($chat->status != '2') { ?>
                  <a href="javascript:void(0)" class="reply_chat" data-id="<?php echo $chat->id;?>" data-toid="<?php echo $from_user_id;?>"><i class="icon fa fa-reply"></i></a>
                <?php } ?>
                        <div class="chat-text" id="msg-box<?php echo $chat->id;?>"><?php echo $chat_message;?>
           
                                            <?php if(!empty($chat->video_link) && $chat->status != '2'){ ?>                           
                                            <br>
                                             <?php echo $video_link;?>
                                            <?php  } ?>
              </div>
              <div class="chat-time"><?php echo $date;?> | <?php echo $time;?></div>
            </div>
          </div>
            <?php
        }
    }
    $data2=ob_get_clean();
    $output .= $data2;
  $update=Chat::where(['from_user_id'=>$to_user_id,'to_user_id'=>$from_user_id,'status'=>0])->update(['status'=>1,'seen_date'=>date('Y-m-d H:i:s')]);
    return $output;
}
public function fetch_user_videos($from_user_id, $to_user_id)
{
    $output='';
    $videos =Chat::where(["from_user_id"=>$from_user_id,"to_user_id"=>$to_user_id])
    ->orWhere(["from_user_id"=>$to_user_id,"to_user_id"=>$from_user_id])->orderBy('created_at','ASC')->get();
    $output = "";
  if(count($videos) >0)  
  {
     foreach($videos as $video)
     {    
        if($video->video_link!=''){
            $output .= "<div>";
            $output .= "<video width='150' height='150' controls><source src='".asset('public/videos/'.$video->video_link)."' type='video/mp4'></video>";
            $output .= "</div><br />"; 
        }
       }
    }else{ 
    $output .= "<div>No videos found!</div>";
    }
  return $output;
}
public function fetch_user_attachments($from_user_id, $to_user_id)
{
    $output='';
    $attachments =Chat::where(["from_user_id"=>$from_user_id,"to_user_id"=>$to_user_id])
    ->orWhere(["from_user_id"=>$to_user_id,"to_user_id"=>$from_user_id])->orderBy('created_at','ASC')->get();
    $output = "";
      if(count($attachments) >0)  
      {
            foreach($attachments as $attachment)
            {    
                if($attachment->attachment!=''){
                    $output .= "<div>";
                    $output .= "<img src='".asset('public/uploads/attachment/images/'.$attachment->attachment)."' class='img-thumbnail' width='150' height='150'/>";
                    $output .= "</div><br />";
                }
            }
       }else{ 
        $output .= "<div>No attachments found!</div>";
      }
      return $output;
}
 public function getChatusers(Request $request)
    {
     $login_id=Auth::user()->id;     
      $output = '';
$users = User::where('id','!=',1)->where('id','!=',$login_id)->orderBy('first_name','ASC')->get();
foreach($users as $user)
{
    $status = '';
    $current_timestamp = strtotime(date("Y-m-d H:i:s") . '- 10 second');
    $current_timestamp = date('Y-m-d H:i:s', $current_timestamp);
    $user_last_activity ='';// fetch_user_last_activity($row['uid'], $db);
    ob_start();
    if($user_last_activity > $current_timestamp)
    {
        $status = '<span class="label label-success">Online</span>';
    }
    else
    {
        $status = '<span class="label label-danger">Offline</span>';
    }
         // $affiliate=AffiliateRegistration::where('email',$user->email)->first();
         $path = 'public/uploads/user/';
         $imgsrc=asset($path.$user->image);
    ?>
<li class="clearfix" >
  <a class="chat-open current" href="javascript:void(0)"  onclick="selectuser(<?php echo $user->id; ?>)" id="act<?php echo  $user->id; ?>" data-aid="<?php echo  $user->id; ?>" >
          <img src="<?php echo $imgsrc;?>" alt="avatar">
          <div class="about">
            <div class="name"><?php echo $user->first_name." ".$user->last_name?></div>
            <div class="status">
              <i class="material-icons offline">fiber_manual_record</i><?php echo $this->last_message($user->id,$login_id);?> &emsp;<?php echo $this->count_unseen_message($user->id,$login_id);?></div> 
              <!-- <i class="material-icons offline">fiber_manual_record</i> -->
             <!-- <=$this->last_message($user->id,$login_id);?> -->
              </div>
              </div>
          </div>
          <a>
        </li>
    <?php
   }
$output=ob_get_clean();
echo $output;
}
public function msg_send_write_msg(Request $request)
{
    $success = false;
    $message = "";
    $attachment = "";
    $video_link = "";
    $to_user_id=$request->to_user_id;
    $login_uid=Auth::user()->id;
    $chat_message=$request->chat_message;
    $msg_id=$request->msg_id;
    $reply_uid=$request->reply_uid;
    $userlist=$request->user_list;
    // if($request->hasFile('file'))
    // {
    // $file = $request->file('file');
    // $filenames = explode('.', $file->getClientOriginalName());
    // $filename = $filenames[0];
    // $extension = $file->getClientOriginalExtension();
    // $attachment = 'image_'.time().'.'.$extension;
    // $destinationPath = 'public/uploads/attachment/images';
    // $file->move($destinationPath,$attachment);
    // }
    // if($request->hasFile('video_link'))
    // {
    // $file = $request->file('video_link');
    // $filenames = explode('.', $file->getClientOriginalName());
    // $filename = $filenames[0];
    // $extension = $file->getClientOriginalExtension();
    // $video_link ='vdo_'.time().'.'.$extension;
    // $destinationPath = 'public/uploads/attachment/videos';
    // $file->move($destinationPath,$video_link);
    // }
    if(empty($msg_id) && empty($reply_uid))
     {
      if(!empty($userlist))
       {
       foreach ($userlist as $to_user_id) {
            $data=array(
                   "to_user_id"   =>$to_user_id,
                   "from_user_id" =>$login_uid,
                   "reply_uid"    =>0,
                   "message"      =>$chat_message,
                   "attachment"   =>$attachment,
                   "video_link"   =>$video_link,
               ); 
       $try=Chat::insert($data);
       }
      }else{
            $data=array(
                   "to_user_id"   =>$to_user_id,
                   "from_user_id" =>$login_uid,
                   "reply_uid"    =>0,
                   "message"      =>$chat_message,
                   "attachment"   =>$attachment,
                   "video_link"   =>$video_link,
               );
        $try=Chat::insert($data); 
      }   
     }elseif (!empty($reply_uid)) {
         if(!empty($userlist))
       {
        $chat_message=str_replace('x',' ', $chat_message);
       foreach ($userlist as $to_user_id) {
            $data=array(
                   "to_user_id"   =>$to_user_id,
                   "from_user_id" =>$login_uid,
                   "reply_uid"    =>$reply_uid,
                   "message"      =>$chat_message,
                   "attachment"   =>$attachment,
                   "video_link"   =>$video_link,
               ); 
       $try=Chat::insert($data);
       }
      }else{
            $data=array(
                   "to_user_id"   =>$to_user_id,
                   "from_user_id" =>$login_uid,
                   "reply_uid"    =>$reply_uid,
                   "message"      =>$chat_message,
                   "attachment"   =>$attachment,
                   "video_link"   =>$video_link,
               ); 
        $try=Chat::insert($data);   
      }  
     }
     elseif(!empty($msg_id)){
            $data=array(                   
               "message"      =>$chat_message,
               "attachment"   =>$attachment,
               "video_link"   =>$video_link,
               ); 
        $try=Chat::where('id',$msg_id)->update($data);   
     }
  if($try) {
    $data = "1";
  }else{
    $data = "2";
  } 
  // $this->sendEmailNotification($login_uid, $to_user_id,$chat_message);

   $data1=$this->fetch_user_chat_history($login_uid, $to_user_id);
  
   echo json_encode(array(
    "data"=>$data1,
    "success"=>$success,
    "message" => $message
  ));
}

public function sendEmailNotification($login_uid, $to_user_id,$chat_message)
{
  $sender=User::find($login_uid);
  $receiver=User::find($to_user_id);
  $checkCount=EmailNotification::where('receiver_id',$to_user_id)->whereDate('created_at',date('Y-m-d'))->count();
  if($checkCount==0)
  {
   
    $sender_name=$sender['first_name'].' '.$sender['last_name']; 

    $message=' There are new messages on your qverse.me chat. Login in to your account and check your news. ';

     $receiver_name=$receiver['first_name'].' '.$receiver['last_name'];  
     $receiver_email=$receiver['email']; 
    
    send_email($receiver_email, 'New Message Received', $receiver_name, $message);  
     EmailNotification::create(['sender_id'=>$login_uid,'receiver_id'=>$to_user_id,'status'=>1]);           
  }
}




public function DeleteChat(Request $request){
  $success = false;
  $message = "";
  $chat_message_id=$request->chat_message_id;
  $try=Chat::where('id',$chat_message_id)->update(['status'=>2]);
  if($try) {
    $data = "1";
  }else{
    $data = "2";
  }
  $data1=$this->fetch_user_chat_history(Auth::user()->id, $request->to_user_id);
 echo json_encode(array(
    "data"=>$data1,
    "success"=>$success,
    "message" => $message
  ));
}
public function DeleteGroupChat(Request $request){
  $success = false;
  $message = "";
  $chat_message_id=$request->chat_message_id;
  $try=GroupChat::where('id',$chat_message_id)->update(['status'=>2]);
  if($try) {
    $data = "1";
  }else{
    $data = "2";
  }
  $data1=$this->fetch_group_chat_history(Auth::user()->id);
 echo json_encode(array(
    "data"=>$data1,
    "success"=>$success,
    "message" => $message
  ));
}
public function group_chat(){
  $data['page_title']='Group Chat';
  $login_uid=Auth::user()->id;
  $data["login_id"]=$login_id=Auth::user()->id; 
  addGroupMember($login_id);
  return view('manage.user.chat.group_chat',$data);
}
public function getGroupChatusers(Request $request){
  $login_id=Auth::user()->id;     
  $output = '';
  $group=getGroupMember($login_id);
  $users = DB::table('group_member')->where('group_member_id',$group)->get();
  // $users = User::where('id','!=',1)->where('id','!=',$login_id)->orderBy('first_name','ASC')->get();
  foreach($users as $user){
    $status = '';
    $current_timestamp = strtotime(date("Y-m-d H:i:s") . '- 10 second');
    $current_timestamp = date('Y-m-d H:i:s', $current_timestamp);
    $user_last_activity ='';// fetch_user_last_activity($row['uid'], $db);
    ob_start();
    if($user_last_activity > $current_timestamp)
    {
        $status = '<span class="label label-success">Online</span>';
    }
    else
    {
        $status = '<span class="label label-danger">Offline</span>';
    }
    $path = 'public/uploads/user/';
   $imgsrc=asset($path.getUserInfo($user->member_id)->image);
    ?>
<li class="clearfix" >
  <a class="chat-open current" href="javascript:void(0)" id="act<?php echo  $user->id; ?>" data-aid="<?php echo  $user->id; ?>" >
          <img src="<?php echo $imgsrc;?>" alt="avatar">
          <div class="about">
            <div class="name"><?php echo getUserInfo($user->member_id)->first_name." ".getUserInfo($user->member_id)->last_name?></div>
              </div>
              </div>
          </div>
          <a>
        </li>
    <?php
   }
$output=ob_get_clean();
echo $output;
}
public function submitGroupChat(Request $request)
{
    $success = false;
    $message = "";
    $attachment = "";
    $video_link = "";
    $to_user_id=$request->to_user_id;
    $group_id=$request->group_id;
    $login_uid=Auth::user()->id;
    $chat_message=$request->chat_message;
    $msg_id=$request->msg_id;
    $reply_uid=$request->reply_uid;
    $userlist=$request->user_list;
    if($request->hasFile('file'))
    {
    $file = $request->file('file');
    $filenames = explode('.', $file->getClientOriginalName());
    $filename = $filenames[0];
    $extension = $file->getClientOriginalExtension();
    $attachment = 'image_'.time().'.'.$extension;
    $destinationPath = 'public/uploads/attachment/images';
    $file->move($destinationPath,$attachment);
    }
    if($request->hasFile('video_link'))
    {
    $file = $request->file('video_link');
    $filenames = explode('.', $file->getClientOriginalName());
    $filename = $filenames[0];
    $extension = $file->getClientOriginalExtension();
    $video_link ='vdo_'.time().'.'.$extension;
    $destinationPath = 'public/uploads/attachment/videos';
    $file->move($destinationPath,$video_link);
    }
    if(empty($msg_id) && empty($reply_uid))
     {
      if(!empty($userlist))
       {
       foreach ($userlist as $to_user_id) {
            $data=array(
                   // "to_user_id"   =>$to_user_id,
                   // "from_user_id" =>$login_uid,
                   "user_id" =>$login_uid,
                   "group_id" =>$group_id,
                   "reply_uid"    =>0,
                   "message"      =>$chat_message,
                   "attachment"   =>$attachment,
                   "video_link"   =>$video_link,
               ); 
       $try=GroupChat::insert($data);
       }
      }else{
            $data=array(
                   // "to_user_id"   =>$to_user_id,
                   // "from_user_id" =>$login_uid,
                  "user_id" =>$login_uid,
                   "reply_uid"    =>0,
                   "group_id" =>$group_id,
                   "message"      =>$chat_message,
                   "attachment"   =>$attachment,
                   "video_link"   =>$video_link,
               );
        $try=GroupChat::insert($data); 
      }   
     }elseif (!empty($reply_uid)) {
         if(!empty($userlist))
       {
        $chat_message=str_replace('x',' ', $chat_message);
       foreach ($userlist as $to_user_id) {
            $data=array(
                   // "to_user_id"   =>$to_user_id,
                   // "from_user_id" =>$login_uid,
                    "user_id" =>$login_uid,
                   "reply_uid"    =>$reply_uid,
                   "group_id" =>$group_id,
                   "message"      =>$chat_message,
                   "attachment"   =>$attachment,
                   "video_link"   =>$video_link,
               ); 
       $try=GroupChat::insert($data);
       }
      }else{
            $data=array(
                   // "to_user_id"   =>$to_user_id,
                   // "from_user_id" =>$login_uid,
                  "user_id" =>$login_uid,
                   "reply_uid"    =>$reply_uid,
                   "group_id" =>$group_id,
                   "message"      =>$chat_message,
                   "attachment"   =>$attachment,
                   "video_link"   =>$video_link,
               ); 
        $try=GroupChat::insert($data);   
      }  
     }
     elseif(!empty($msg_id)){
            $data=array(                   
               "message"      =>$chat_message,
               "attachment"   =>$attachment,
               "video_link"   =>$video_link,
               ); 
        $try=GroupChat::where('id',$msg_id)->update($data);   
     }
  if($try) {
    $data = "1";
  }else{
    $data = "2";
  } 
   $data1=$this->fetch_group_chat_history($login_uid);
   echo json_encode(array(
    "data"=>$data1,
    "success"=>$success,
    "message" => $message
  ));
}
public function ShowGroupChat(Request $request)
{
    $success = true;
    $message = "";
    // $to_user_id=$request->to_user_id;
    $login_uid=Auth::user()->id;
    $chat_header=$this->get_group_chat_header();
    $data=$this->fetch_group_chat_history($login_uid);
    $videos=$this->fetch_group_videos($login_uid);
    $attachments=$this->fetch_group_attachments($login_uid);
    echo json_encode(array(
      "data"=>$data,
      "chat_header"=>$chat_header,
      "videos"=>$videos,
      "attachments"=>$attachments,
      "success"=>$success,
      "message" => $message
    ));
}
public function get_group_chat_header(){
     ob_start();
     $login_ago='';
     ?>
    <div class="chat-header clearfix">
      <img src="<?php echo asset('public/uploads/user/default.png')?>" alt="avatar">
      <div class="chat-about">
        <div class="chat-with">Group Chat</div>
      </div>
    </div>      
    <?php 
    $data1=ob_get_clean();
    return $data1;
}
public function fetch_group_chat_history($from_user_id)
{
    $output='';
    $group_id=getGroupMember($from_user_id);
    $chats = GroupChat::where('group_id',$group_id)->orderBy('created_at','ASC')->get();
    ob_start();
    foreach($chats as $chat)
    {
        $user_name = '';
        $dynamic_background = '';
        $chat_message = '';
        $date = date('d M' , strtotime($chat->created_at));
        $time = date('h:m:A' , strtotime($chat->created_at));
        $target_path=asset('public/uploads/attachment/images/'.$chat->attachment);
        $target_path1=asset('public/uploads/attachment/videos/'.$chat->video_link);
        $attachment='<p><img src="'.$target_path.'" class="img-thumbnail" width="200" height="160" /></p><br />';
        $video_link='<video width="200" height="120" controls><source src="'.$target_path1.'" type="video/mp4"></video><br />';
        if($chat->user_id == $from_user_id)
        {
            if($chat->status == '2')
            {
                $chat_message = '<em><i class="fa fa-ban"></i>You deleted this message</em>';
                $user_name = '<b class="text-success">You</b>';
                $user_name1='';
            }else
            {
                $chat_message = $chat->message;
                $user_name1 = '<button type="button" class="btn btn-danger btn-xs remove_chat" id="'.$chat->id.'"  data-toid="'.$chat->user_id.'">x</button>&nbsp;<b class="text-success"></b>';
                $user_name = '<button type="button" class="btn btn-danger btn-xs remove_chat" id="'.$chat->id.'">x</button>&nbsp;<b class="text-success">You</b>';
            }
            ?>
            <div class="chat-item chat-right">
              <img src="<?php echo asset('public/uploads/user/'.getUserInfo($from_user_id)->image)?>">
              <div class="chat-details">
                <span>
                 <?php 
                   if($chat->reply_uid !=0  && $chat->status != '2') 
                    { 
                        $reply=GroupChat::find($chat->reply_uid);
                    ?>
                   <div class="chat-msg-reply" >
                    <b><?php echo getUserInfo($chat->reply_uid)->first_name." ".getUserInfo($chat->reply_uid)->last_name?></b>
                                       <br>
                    <?php echo $reply->message;?>
                    </div>
                   <?php } ?>
                   <?php if($chat->status != '2'){ ?>
                 <a href="javascript:void(0)" class="reply_chat" data-id="<?php echo $chat->id;?>" data-toid="<?php echo $chat->user_id;?>"><i class="icon fa fa-reply"></i></a>
<a href="javascript:void(0)" class="remove_chat" data-id="<?php echo $chat->id;?>" data-toid="<?php echo $chat->user_id;?>"><i class="icon fa fa-trash"></i></a>
                            <?php } ?>
                <div class="chat-text" id="msg-box<?php echo $chat->id;?>" ><?php echo $chat_message;?>
                <?php if(!empty($chat->attachment) && $chat->status != '2'){ ?>
                                <br>
                                <?php echo $attachment;?>
                            <?php  } ?>
                            <?php if(!empty($chat->video_link) && $chat->status != '2'){ ?>
                                <br>
                                <?php echo $video_link;?>
                            <?php  } ?>
              </div>
              <div class="chat-time"><?php echo $date;?> | <?php echo $time;?></div>
            </div>
          </div>
<?php
        }
        else
        {
            if($chat->status == '2')
            {
                $chat_message = '<em><i class="fa fa-ban"></i> This message has been removed</em>';
            }
            else
            {
                $chat_message = $chat->message;
            }
            $getname=User::find($chat->user_id);
            $get_user_name=$getname->first_name." ".$getname->last_name."<br>";
            $user_name = '<b class="text-danger"> Chat With '.$get_user_name.'</b>';
            ?>
            <div class="chat-item chat-left">
              <img src="<?php echo asset('public/uploads/user/'.getUserInfo($chat->user_id)->image)?>">
              <div class="chat-details">
                <?php if($chat->status != '2') { ?>
                  <a href="javascript:void(0)" class="reply_chat" data-id="<?php echo $chat->id;?>" data-toid="<?php echo $from_user_id;?>"><i class="icon fa fa-reply"></i></a>
                <?php } ?>
                        <div class="chat-text" id="msg-box<?php echo $chat->id;?>"> 
                          <?php if($chat->status != '2'){ ?>          
                          <span><b><?php echo  $user_name ?></b></span><hr style="padding: 0px;margin: 1px;">
                        <?php } ?><?php echo $chat_message;?>
                
                <?php if(!empty($chat->attachment) && $chat->status != '2'){ ?>                           
                                            <br>
                                             <?php echo $attachment;?>
                                            <?php  } ?> 
                                            <?php if(!empty($chat->video_link) && $chat->status != '2'){ ?>                           
                                            <br>
                                             <?php echo $video_link;?>
                                            <?php  } ?>
              </div>
              <div class="chat-time"><?php echo $date;?> | <?php echo $time;?></div>
            </div>
          </div>
            <?php
        }
    }
    $data2=ob_get_clean();
    $output .= $data2;
   $update=GroupChat::where(['user_id'=>$from_user_id,'group_id'=>$group_id,'status'=>0])->update(['status'=>1,'seen_date'=>date('Y-m-d H:i:s')]);
    return $output;
}
public function fetch_group_videos($from_user_id)
{
    $output='';
    $videos =GroupChat::get();
    $output = "";
  if(count($videos) >0)  
  {
     foreach($videos as $video)
     {    
        if($video->video_link!=''){
            $output .= "<div>";
            $output .= "<video width='150' height='150' controls><source src='".asset('public/videos/'.$video->video_link)."' type='video/mp4'></video>";
            $output .= "</div><br />"; 
        }
       }
    }else{ 
    $output .= "<div>No videos found!</div>";
    }
  return $output;
}
public function fetch_group_attachments($from_user_id)
{
    $output='';
    $attachments =Chat::get();
    $output = "";
      if(count($attachments) >0)  
      {
            foreach($attachments as $attachment)
            {    
                if($attachment->attachment!=''){
                    $output .= "<div>";
                    $output .= "<img src='".asset('public/uploads/attachment/images/'.$attachment->attachment)."' class='img-thumbnail' width='150' height='150'/>";
                    $output .= "</div><br />";
                }
            }
       }else{ 
        $output .= "<div>No attachments found!</div>";
      }
      return $output;
}
public function getReplyUser(Request $request)
{
  $chatId=$request->chat_message_id;
  $s=Chat::where('id',$chatId)->first();
  $uid=$s->from_user_id;
  if($uid==auth()->user()->id){
    echo "You";
  }else{
    echo getUserInfo($uid)->first_name." ".getUserInfo($uid)->last_name;
  }
}
public function getGroupReplyUser(Request $request)
{
  $chatId=$request->chat_message_id;
  $s=GroupChat::where('id',$chatId)->first();
  $uid=$s->user_id;
  if($uid==auth()->user()->id){
    echo "You";
  }else{
    // echo getUserInfo($uid)->first_name." ".getUserInfo($uid)->last_name;
  }
}
}
