@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')   
<style>
  #reply-msg{
  /*width: 80%;*/
  padding: 6px;
}
  .pip {
  display: inline-block;
  margin: 10px 10px 0 0;
}
.remove {
  display: block;
  background: #444;
  border: 1px solid black;
  color: white;
  text-align: center;
  cursor: pointer;
}
.remove:hover {
  background: white;
  color: black;
}
.chat-msg-reply {
    background: #dddddd73;
    font-size: 12px;
    padding: 2px;
}
.imageThumb {
    max-height: 40px;
    border: 1px solid;
    padding: 1px;
    cursor: pointer;
}
#chat_message {
   /*width: 80%;*/
}
#country-list {
    float: left;
    list-style: none;
    /*margin-top: -3px;*/
    padding: 0;
    width: 90%;
    position: absolute;
}
#suggesstion-box{
  width: 100%;
}
#country-list li {
    padding: 10px;
    background: #f0f0f0;
    border-bottom: #bbb9b9 1px solid;
}
#country-list li:hover {
    background: #ece3d2;
    cursor: pointer;
}
.chat-box .chat-content {
    /*height: 368px;*/
}
/*.chat-box .chat-form .fa-image{
    padding: 0;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    position: absolute;
    top: 61%;
    right: 34px;
    color: #ffa117;
    -webkit-transform: translate(-50%, -50%);
    transform: translate(-50%, -50%);
    box-shadow: 0 4px 25px 0 rgb(0 0 0 / 10%);
  }
  .chat-box .chat-form .fa-camera{
    padding: 0;
    width: 40px;
    color: #ffa117;
    height: 40px;
    border-radius: 50%;
    position: absolute;
    top: 61%;
    right: 72px;
    -webkit-transform: translate(-50%, -50%);
    transform: translate(-50%, -50%);
    box-shadow: 0 4px 25px 0 rgb(0 0 0 / 10%);
  }*/
</style>
<section class="section">
 <!--  <ul class="breadcrumb breadcrumb-style ">
    <li class="breadcrumb-item">
      <h4 class="page-title m-b-0">{{ $page_title }}</h4>
    </li>
    <li class="breadcrumb-item">
      <a href="">
        <i data-feather="home"></i></a>
    </li>
  </ul> -->
  <div class="section-body">
            <div class="row">
             <!--  <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">
                <div class="card">
                  <div class="body">
                    <div id="plist" class="people-list">
                      <div class="chat-search frmSearch">
                        <input type="text" class="form-control" placeholder="Search..." onkeyup="search_user(this.value)" id="searchbox"/>
                        <div id="suggesstion-box"></div>
                      </div>
                      <div class="m-b-20">
                        <div id="chat-scroll">
                            <ul class="chat-list list-unstyled m-b-0">
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div> -->

              <div class="col-xs-12 col-sm-12 col-md-1 col-lg-1"></div>
              <div class="col-xs-12 col-sm-12 col-md-10 col-lg-10">
                <div class="card">
                  <input value="<?php echo $_GET['chatid']; ?>" name="" type="hidden" id="chatme">
                  <div class="chat chat-header">
                  </div>
                  <div class="chat-box" id="mychatbox">
                    <div class="card-body chat-content">
                    </div>
                    <div class="card-footer chat-form">
                      <form id="managechatform" class="chat-form" enctype="multipart/form-data">
                        @csrf
                         <div class="row">
                          <div class="col-sm-12">
                             <div id="reply-msg"></div>
                              <input type="text" placeholder="Type something..." id="chat_message" class="col-sm-10 form-control form-control-simple no-resize write_msg" style="border: 1px solid #d5cfc5">
                              <!-- <textarea id="chat_message" class="col-sm-10 form-control form-control-simple no-resize write_msg" style="padding-left: 10px; padding-right: 10px; border: 1px solid #ffa117"></textarea> -->
                              <input type="hidden" name="to_user_id" id="to_user_id" >
                                 <input type="hidden" name="msg_id" id="msg_id" >
                                 <input type="hidden" name="reply_uid" id="reply_uid" >
                                 <!-- <div class="attach-sec"> -->
                                <!-- <button type="button" class="btn btn-primary" onclick="$('input[id=my_file]').click();" style="margin-right: 12%;margin-top: 5px;"> <i class="fa fa-image" ></i></button> -->
                                <!-- <button type="button" class="btn btn-primary" onclick="$('input[id=my_file1]').click();" style="margin-right: 6%;margin-top: 5px;">  -->
                                <!-- <i class="fa fa-camera" ></i></button> -->
                                <!-- <input type="file" id="my_file" name="file" style="display: none;" accept="image/*" /> -->
                                <!-- <input type="file" id="my_file1" name="video_link" style="display: none;" accept="video/*" /> -->
                          <!-- </div> -->
                          <button type="submit" class="btn btn-primary" style="margin-top: 5px;">
                          <i class="far fa-paper-plane"></i>
                        </button>
                          </div>
                         </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-xs-12 col-sm-12 col-md-1 col-lg-1"></div>
            </div>
          </div>
</section>
@endsection
@section('scripts')
<script>
if ($("#chat-scroll").length) {
  $("#chat-scroll")
    .css({
      height: 400,
    })
    .niceScroll();
}
if ($(".chat-content").length) {
  $(".chat-content").niceScroll({
    cursoropacitymin: 0.3,
    cursoropacitymax: 0.8,
  });
}
</script>
<script>
  setInterval(function(){  
    // fetch_user();
    update_chat_history_data();
  }, 5000);
 //  function search_user(text){
 //  var _token = $("meta[name='csrf-token']").attr("content"); 
 //  $.ajax({
 //     type: "POST",
 //     url : "{{route('search_user')}}",
 //     data :  {
 //         text  :  text,
 //         _token : _token },
 //     success: function(resp){ 
 //       resp=jQuery.parseJSON(resp);
 //       if(text==""){
 //        $("#suggesstion-box").hide();
 //       }else{
 //        $("#suggesstion-box").show();
 //        $("#suggesstion-box").html(resp.data);
 //       }
 //       // $(".chat-list1").html(resp.data);   
 //      }
 //  });
 // }
 // get id of chat user
 var chatme = document.getElementById('chatme').value;

 if(chatme !=null){
  // alert(chatme);
  selectuser(chatme);
 }
 function selectuser(to_user_id){
  $("#to_user_id").val(to_user_id);

  // alert(to_user_id);
  $(".chat-link").removeClass("chat-open current");
  // $("#act"+to_user_id).addClass("chat-open current");
  $(".chat_history").attr("data-touserid",to_user_id);
  var _token = $("meta[name='csrf-token']").attr("content"); 
   $.ajax({
      type: "POST",
      url : "{{route('showchat')}}",
      data :  {
          to_user_id : to_user_id,                    
          _token : _token                    
           },
      success: function(resp){ 
        resp=jQuery.parseJSON(resp);
        // alert(resp.data);
        // console.log(resp.data);
        $("#searchbox").val("");
        $("#suggesstion-box").hide();
        $(".chat-header").html(resp.chat_header);
        $(".chat-content").html(resp.data);
        // $("div#videos").html(resp.videos);
        // $("div#attachments").html(resp.attachments);
                 var target_height = 0;
            $(".chat-content").each(function () {
              target_height += $(".chat-content").outerHeight();
            }); 
            $(".chat-content").scrollTop(target_height, -1);
      }
  });
}
$("#managechatform").submit(function(e)
{  
    e.preventDefault();
    var to_user_id = $("#to_user_id").val();
    // var user_checked = $("#user_checked").val();
    var chat_message = $('.write_msg').val();
    var _token = $("meta[name='csrf-token']").attr("content"); 
    if(to_user_id == '')
    {
      alert('Select atleast one user ');
      return false;
    }
    if(chat_message == '')
    {
      alert('Type something');
      return false;
    }
    else{ 
           var formData = new FormData(this);
            var reply_uid= $("#reply_uid").val();
             formData.append('chat_message', chat_message);
      $.ajax({
        url : "{{route('msg_send_write_msg')}}" ,
        method:"POST",
         data:formData,
                 cache:false,
                 contentType: false,
                 processData: false,   
        success:function(resp)
        {
           resp=jQuery.parseJSON(resp);
           $("#managechatform")[0].reset();
           $(".remove" ).trigger( "click" );
             $('.write_msg').val('');
             $("#reply-msg").html('');
              $(".chat-content").html(resp.data); 
              // fetch_user();
            var target_height = 0;
            $(".chat-content").each(function () {
              target_height += $(".chat-content").outerHeight();
            }); 
            $(".chat-content").scrollTop(target_height, -1);               
        }
      })
    }
  });
// function fetch_user()
//   {
//    var _token = $("meta[name='csrf-token']").attr("content"); 
//     $.ajax({      
//       method:"POST",
//       url :"{{route('getChatusers')}}" ,
//            data :{_token:_token},
//       success:function(data){
//         $('.chat-list').html(data);
//       }
//     })
//   }
  $(document).on('click', '.remove_reply', function(){
   $("#reply-msg").html('');
   $("#reply_uid").val('');
});
$(document).on('click', '.reply_chat', function(){
    var chat_message_id = $(this).attr('data-id');  
    var to_user_id = $(this).attr('data-toid'); 
    var uid = <?=auth()->user()->id?>;    
    var msg_box = $("#msg-box"+chat_message_id).html(); 
    var _token = $("meta[name='csrf-token']").attr("content"); 
    $.ajax({      
      method:"POST",
      url :"{{route('getReplyUser')}}" ,
           data :{_token:_token,chat_message_id:chat_message_id},
      success:function(data){
        $("#reply_uid").val(chat_message_id);
        $("#reply-msg").html('<div class="chat-msg" ><span class="float-right remove_reply" style="float:right;cursor:pointer">x</span><strong>'+data+'</strong><br>'+msg_box+' </div> '); 
        var target_height = 0;
            $(".chat-content").each(function () {
              target_height += $(".chat-content").outerHeight();
            }); 
            $(".chat-content").scrollTop(target_height, -1);
      }
    })
});
$(document).ready(function() {
  if (window.File && window.FileList && window.FileReader) {
    $("#my_file").on("change", function(e) {
      var files = e.target.files,
        filesLength = files.length;
      for (var i = 0; i < filesLength; i++) {
        var f = files[i]
        var fileReader = new FileReader();
        fileReader.onload = (function(e) {
          var file = e.target;
          $("<span class=\"pip\">" +
            "<img class=\"imageThumb\" src=\"" + e.target.result + "\" title=\"" + file.name + "\"/>" +
            "<span class=\"remove\">x</span>" +
            "</span>").insertAfter("#chat_message");
          $(".remove").click(function(){
            $(this).parent(".pip").remove();
          }); 
        });
        fileReader.readAsDataURL(f);
      }
    });
  } else {
    alert("Your browser doesn't support to File API")
  }
  if (window.File && window.FileList && window.FileReader) {
    $("#my_file1").on("change", function(e) {
      var files = e.target.files,
        filesLength = files.length;
      for (var i = 0; i < filesLength; i++) {
        var f = files[i]
        var fileReader = new FileReader();
        fileReader.onload = (function(e) {
          var file = e.target;
          $("<span class=\"pip\">" +
            "<video class=\"imageThumb\" title=\"" + file.name + "\"controls><source src=\"" + e.target.result + "\"  type=\"video/mp4\"></video>"+           
            "<span class=\"remove\">x</span>" +
            "</span>").insertAfter("#chat_message");
          $(".remove").click(function(){
            $(this).parent(".pip").remove();
          }); 
        });
        fileReader.readAsDataURL(f);
      }
    });
  } else {
    alert("Your browser doesn't support to File API")
  }
});
$(document).on('click', '.remove_chat', function(){
    var chat_message_id = $(this).attr('data-id');
    var to_user_id = $(this).attr('data-toid');
    var _token = $("meta[name='csrf-token']").attr("content"); 
    //if(confirm("Are you sure you want to remove this chat?"))
    //{ }
      $.ajax({
        url:"{{route('DeleteChat')}}",
        method:"POST",
        data:{chat_message_id:chat_message_id,to_user_id:to_user_id,_token:_token},
        success:function(resp)
        {
          update_chat_history_data();
          resp=jQuery.parseJSON(resp);
            // $('.write_msg').val('');
              $(".chat-content").html(resp.data); 
                }
      });
});
function update_chat_history_data()
  { 
      var to_user_id = $("#to_user_id").val();
      //alert(to_user_id);
      // if(to_user_id == '')
      // {       
      //   return false;
      // }     
      fetch_user_chat_history(to_user_id);
  }
  function fetch_user_chat_history(to_user_id)
  {
    var _token = $("meta[name='csrf-token']").attr("content"); 
    $.ajax({
      type: "POST",
            url : "{{route('showchat')}}" ,
           data :  {
                   to_user_id : to_user_id,                    
                 _token : _token                    
            },
      success:function(data){
      resp=jQuery.parseJSON(data);
      $(".chat-header").html(resp.chat_header);
        $(".chat-content").html(resp.data);
      }
    })
  }
</script>
@endsection