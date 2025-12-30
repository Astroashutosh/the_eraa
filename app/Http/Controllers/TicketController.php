<?php
namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use App\Models\TicketComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use DB;

class TicketController extends Controller
{
    public function ticketIndex()
    {
        $data['page_title']='Support Tickets';
        $data['tickets'] =Ticket::where('customer_id', Auth::user()->id)
           ->orderBy('id', 'desc')->get();
           //->paginate(15);
        $get_ticket = Ticket::where(['customer_id'=>Auth::user()->id,'status'=>2])->get();
          foreach($get_ticket as $get_ticket123){
            TicketComment::where(['ticket_id'=>$get_ticket123->ticket])->update(['status'=>1]);
        }
        return view('manage.user.support.index' ,$data);
    }

    public function ticketCreate()
    {
         $data['page_title']='Create Ticket';
        return view('manage.user.support.add_ticket',$data);
    }

   public function ticketStore(Request $request)
    {
        $this->validate($request, [
            'subject' =>'required',
            'message' => 'required|max:200'
        ]);

        $a = strtoupper(md5(uniqid(rand(), true)));

        $ticket = Ticket::create([
           'subject' => $request->subject,
            'ticket' => substr($a, 0, 8),
            'customer_id' => Auth::user()->id,
        ]);


       $comment=new TicketComment();
       $comment->ticket_id= $ticket->ticket;
       $comment->type= 1;
       $comment->comment= $request->message;
       if($files=$request->file('gallary'))
          {
            $gallary=array();
            foreach($files as $file){
                //$name=$file->getClientOriginalName();
                  $name=rand(100000, 999999).'.'.$file->extension();
                $file->move(public_path('uploads/support'),$name);
                $gallary[]=$name;
            }
            $comment->files=json_encode($gallary);
          }
       $comment->save();
        

        Session::flash('message', 'Ticket Created');
        return redirect()->route('ticket.customer.reply',$ticket->ticket);


    }

    public function ticketReply($ticket)
    {
        $data['page_title']='Reply Ticket';
        $data['ticket_object'] = Ticket::where('customer_id', Auth::user()->id)
            ->where('ticket', $ticket)->first();
        $data['ticket_data'] = TicketComment::where('ticket_id', $ticket)->get();
        $data['general']=general();
        if ($data['ticket_object']  == '')
        {
            return redirect()->route('pagenot.found');
        }else{
            return view('manage.user.support.view_reply', $data);
        }
    }

    public function ticketReplyStore(Request $request, $ticket)
    {
        $this->validate($request, [
            'comment' => 'required'
        ]);

       
       $comment=new TicketComment();
       $comment->ticket_id= $ticket;
       $comment->type= 1;
       $comment->comment= $request->comment;
       if($files=$request->file('gallary'))
          {
          //  print_r($files);die;
            $gallary=array();
            foreach($files as $file){
                //$name=$file->getClientOriginalName();
                  $name=rand(100000, 999999).'.'.$file->extension();
                $file->move(public_path('uploads/support'),$name);
                $gallary[]=$name;
            }
            $comment->files=json_encode($gallary);
          }
       $comment->save();

        Ticket::where('ticket', $ticket)
            ->update([
               'status' => 3
            ]);

 
        return redirect()->back()->with('msg', 'Message Send Successfully');
    }


    #vikas new function 
   	public function getUserIid($user){
      return User::where('username',$user)->first()->id;
    }

    public function indexSupport($status)
    {
     
      	$data['page_title']='Support Ticket ';
        $tickets = Ticket::query();
        $tickets->orderBy('id','desc');
      
        if(isset($_GET['ticket_no']) AND $_GET['ticket_no'] !=''){
          $ticket=$_GET['ticket_no'];
          $tickets=$tickets->where('ticket',$ticket);
        }
      	if(isset($_GET['subject']) AND $_GET['subject'] !=''){
          $subject=$_GET['subject'];
          $tickets=$tickets->where('subject', 'like', '%' . $subject . '%');
          
        }
      
      	if(isset($_GET['user_name']) AND $_GET['user_name'] !=''){
          $uid=$_GET['user_name'];
          $uid=$this->getUserIid($uid);
          $tickets=$tickets->where('customer_id',$uid);
          
        }

        if(isset($_GET['date']) AND $_GET['date'] !=''){
           $date=$_GET['date'];
          if(!empty($status)){
            $status = $status;  
             $tickets->where('status',$status)->whereDate('created_at',$date);
            $data['tickets'] = $tickets->paginate(pageLimit()); ;
          }
          else{
            $tickets->whereDate('created_at',$date);
            $data['tickets'] = $tickets->paginate(pageLimit());  
          }
        }else{
          
          if(!empty($status)){
            $status = $status;  
              if(isset($status)) { 
               $tickets->where('status',$status);
               }
            $data['tickets'] =$tickets->paginate(pageLimit());
          }
          else{
            $data['tickets'] = $tickets->paginate(pageLimit());  
          }
        }
      
       	$data['status'] = $status;
      
        return view('manage.admin.support.index', $data);
    }


    public function ticketCloseadmin($id)
    {
        Ticket::where('id', $id)->update(['status'=>9]);
        return redirect()->back()->with('msg', 'Ticket Closed Successfully');
    }
    
    public function adminSupport($ticket)
    {
         $data['page_title']='View Ticket ';
        $data['ticket_object'] = Ticket::where('ticket', $ticket)->first();
        $data['ticket_data'] = TicketComment::where('ticket_id', $ticket)->get();
        return view('manage.admin.support.view_reply', $data);
    }

    public function adminReply(Request $request, $ticket)
    {
        $this->validate($request, [
            'comment' => 'required'
        ]);

        TicketComment::create([
            'ticket_id' => $ticket,
            'type' => 0,
            'comment' => $request->comment,
        ]);

        Ticket::where('ticket', $ticket)
            ->update([
                'status' => 2
            ]);

        return redirect()->back()->with('msg', 'Message Send Successfully');

    }
  
  	public function adminReplynew(Request $request)
    {
        
        $this->validate($request, [
            'comment' => 'required'
        ]);

        
      $comment=new TicketComment();
       $comment->ticket_id= $request->ticket_id;
       $comment->comment= $request->comment;
       $comment->type= 0;
       if($files=$request->file('gallary'))
          {
          //  print_r($files);die;
            $gallary=array();
            foreach($files as $file){
                //$name=$file->getClientOriginalName();
                  $name=rand(100000, 999999).'.'.$file->extension();
                $file->move(public_path('uploads/support'),$name);
                $gallary[]=$name;
            }
            $comment->files=json_encode($gallary);
          }
       $comment->save();

        Ticket::where('ticket', $request->ticket_id)
            ->update([
                'status' => 2
            ]);
      $html="";
      ob_start();
      ?>
        <div class="alert alert-info ">                           

            <h4><i class="icon fa fa-user"></i> <span style="color: #fff">Admin</span> , <small><?= \Carbon\Carbon::parse($comment->updated_at)->format('F dS, Y - h:i A') ;?></small>
            </h4>
             
            <?php  echo $comment->comment ;
             if(!empty($comment->files))
             { ?>
       <p> 
           <h4  style="color: red"> Attachments </h4>
            <?php foreach(json_decode($comment->files) as $gal){ ?>
              <a href="<?=asset('public/uploads/support/'.$gal);?>" target="_blank">
                   <img src="<?=asset('public/uploads/support/'.$gal);?>" class="img img-thumbnail" style="width: 100px;height: 100px">
              </a>     
              
             <?php } ?>
          </p> 
<?php } ?>
          </div> 

      <?php

      $html=ob_get_clean();


      echo json_encode(["comment" => $html,"ticket_id"=>$request->ticket_id]);
      
    }
  

    public function ticketClose($ticket)
    {
        Ticket::where('ticket', $ticket)
            ->update([
                'status' => 9
            ]);
        return redirect()->back()->with('msg', 'Conversation closed');
    }


}
