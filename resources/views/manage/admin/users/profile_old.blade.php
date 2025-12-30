@extends('layouts.admin.app')

@section('title')

    | {{ $page_title }}

@endsection

@section('content')

<!-- Content Header (Page header) -->

        <div class="content-header">

            <div class="d-flex align-items-center">

                <div class="me-auto">

                    <h4 class="page-title">{{ $page_title }}</h4>

                    <div class="d-inline-block align-items-center">

                        <nav>

                            <ol class="breadcrumb">

                                <li class="breadcrumb-item"><a href="{{url('admin/home')}}"><i class="mdi mdi-home-outline"></i></a></li>

                            <!--     <li class="breadcrumb-item" aria-current="page">Tables</li> -->

                                <li class="breadcrumb-item active" aria-current="page">Profile</li>

                            </ol>

                        </nav>

                    </div>

                </div>

            </div>

        </div>

  <!-- Main content -->

    <section class="content">

      <div class="row">

      <div class="col-12 col-lg-7 col-xl-8">

        <div class="nav-tabs-custom">

        <ul class="nav nav-tabs">
          <li><a class="active"  href="#settings" data-bs-toggle="tab">Update Profile</a></li>
          <li><a href="#rewardTab" data-bs-toggle="tab">Send Reward</a></li>

        </ul>

        <div class="tab-content">
          <div class="tab-pane" id="rewardTab">
             <div class="box no-shadow">

            <form class="form-horizontal form-element col-12" method="post"  id="manageRewardform" enctype="multipart/form-data">

              @csrf

              <div class="form-group">

              <label for="inputName" class="form-label">Amount</label>

            

                <input type="text" class="form-control" name="amount" placeholder="Enter amount">

             

              </div>


              <div class="form-group row">

              <div class="ms-auto col-sm-10">

                 <input type="hidden" name="user_id" value="{{$user->id}}">

                <button type="submit" class="btn btn-success btn4 btn-sm" id="formvalidate" data-form="manageRewardform">Send</button>

              </div>

              </div>

            </form>

          </div>
          </div>
          <div class=" active tab-pane" id="settings">

          <div class="box no-shadow">

            <form class="form-horizontal form-element col-12" method="post"  id="manageprofileform" enctype="multipart/form-data">

              @csrf

              <div class="form-group row">

              <label for="inputName" class="col-sm-2 form-label">First Name</label>

              <div class="col-sm-10">

                <input type="text" class="form-control" name="first_name" placeholder="" value="{{$user->first_name}}">

              </div>

              </div>

               <div class="form-group row">

              <label for="inputName" class="col-sm-2 form-label">Last Name</label>

              <div class="col-sm-10">

                <input type="text" class="form-control" name="last_name"  placeholder="" value="{{$user->last_name}}">

              </div>

              </div>

              <div class="form-group row">

              <label for="inputEmail" class="col-sm-2 form-label">Email</label>

              <div class="col-sm-10">

                <input type="email" class="form-control" readonly="" id="inputEmail" placeholder="" value="{{$user->email}}">

              </div>

              </div>

              <div class="form-group row">

              <label for="inputPhone" class="col-sm-2 form-label">Phone</label>

              <div class="col-sm-10">

                <input type="tel" class="form-control" name="phone_no"  placeholder="" value="{{$user->phone_no}}">

              </div>

              </div>

               <div class="form-group row">

              <label for="inputPhone" class="col-sm-2 form-label">DOB</label>

              <div class="col-sm-10">

                <input type="tel" class="form-control datepicker" name="dob"  placeholder="" value="{{$user->dob}}">

              </div>

              </div>

               <div class="form-group row">

              <label for="inputPhone" class="col-sm-2 form-label">Country</label>

              <div class="col-sm-10">

                 <select class="form-select form-control" name="country" >

                        @foreach(getCountry() as $country)

            <option  name="country"   value="{{$country->iso}}" {{$user && $user->country==$country->iso?'selected':''}}>{{$country->name}}</option>

            @endforeach

                      </select>

              </div>

              </div>

               <div class="form-group row">

              <label for="inputExperience" class="col-sm-2 form-label">Address</label>

              <div class="col-sm-10">

                <textarea class="form-control" name="address"  placeholder="">{{$user->address}}</textarea>

              </div>

              </div>

              <div class="form-group row">

              <label for="inputExperience" class="col-sm-2 form-label">About</label>

              <div class="col-sm-10">

                <textarea class="form-control" name="about"  placeholder="">{{$user->about}}</textarea>

              </div>

              </div>

               <div class="form-group row">

              <label for="inputExperience" class="col-sm-2 form-label">Profile Photo</label>

              <div class="col-sm-6">

                <input type="file" name="image"  class="form-control "  title="Image required"  accept="image/jpeg, image/png" />

              </div>

               @if(!empty($user))

                          <img id="imagePreview" class="img-thumbnail"  src="{{asset('public/uploads/user/'.$user->image)}}" style="width: 100px;">

                          @else

                          <img id="imagePreview" src=""  class="img-thumbnail"  style="width: 100px;" >

                        @endif

              </div>

           <!--    <div class="form-group row">

              <div class="ms-auto col-sm-10">

                <div class="checkbox">

                <input type="checkbox" id="basic_checkbox_1" checked="">

                <label for="basic_checkbox_1"> I agree to the</label>

                  &nbsp;&nbsp;&nbsp;&nbsp;<a href="#">Terms and Conditions</a>

                </div>

              </div>

              </div> -->

              <div class="form-group row">

              <div class="ms-auto col-sm-10">

                 <input type="hidden" name="id" value="{{$user->id}}">

                <button type="submit" class="btn btn-success btn4" id="formvalidate" data-form="manageprofileform">Update</button>

              </div>

              </div>

            </form>

          </div>

          </div>

          

         

           

          <!-- /.tab-pane -->

        </div>

        <!-- /.tab-content -->

        </div>

        <!-- /.nav-tabs-custom -->

      </div>

      <!-- /.col -->

        <div class="col-12 col-lg-5 col-xl-4">

         <div class="box box-widget widget-user">

          <!-- Add the bg color to the header using any of the bg-* classes -->

          <div class="widget-user-header bg-img bbsr-0 bber-0" style="background: url('../images/gallery/full/10.jpg') center center;" data-overlay="5">

            <h3 class="widget-user-username text-white">{{$user->first_name.' '.$user->last_name}}</h3>

            <h6 class="widget-user-desc text-white">{{$user->username}}</h6>

          </div>

          <div class="widget-user-image">

            <img class="rounded-circle" src="{{asset('public/uploads/user/'.$user->image)}}" alt="User Avatar">

          </div>

          <div class="box-footer">

            <div class="row">

            <div class="col-sm-12">

              <div class="description-block">

              <h5 class="description-header">{{$referrals->count()}}</h5>

              <span class="description-text">DIRECT REFERRALS</span>

              </div>

              <!-- /.description-block -->

            </div>

            <!-- /.row -->

          </div>

          </div>

          <div class="box">

          <div class="box-body box-profile">

            <div class="row">

            <div class="col-12">

              <div>

                <p>Email :<span class="text-gray ps-10">{{$user->email}}</span> </p>

                <p>Username :<span class="text-gray ps-10">{{$user->username}}</span> </p>

                <p>Phone :<span class="text-gray ps-10">{{$user->phone_no}}</span></p>

                <p>Address :<span class="text-gray ps-10">{{$user->address}}</span></p>

              </div>

            </div>

            <div class="col-12">

            <!--   <div class="pb-15">

                <p class="mb-10">Social Profile</p>

                <div class="user-social-acount">

                  <button class="btn btn-circle btn-social-icon btn-facebook"><i class="fa fa-facebook"></i></button>

                  <button class="btn btn-circle btn-social-icon btn-twitter"><i class="fa fa-twitter"></i></button>

                  <button class="btn btn-circle btn-social-icon btn-instagram"><i class="fa fa-instagram"></i></button>

                </div>

              </div> -->

            </div>

            <div class="col-12">

            </div>

            </div>

          </div>

          <!-- /.box-body -->

          </div>

        <div class="box">

          <div class="box-body">

            <div class="flexbox align-items-baseline mb-20">

              <h6 class="text-uppercase ls-2">Friends</h6>

              <small>{{$referrals->count()}}</small>

            </div>

            <div class="gap-items-2 gap-y">

               @if($referrals->count()>0)

                          @foreach($referrals as $refer)

                            <a class="avatar" href="{{url('admin/profile/'.$refer->id)}}">

                         <img

                                    src="{{asset('public/uploads/user/'.$refer->image)}}" alt="{{$refer->first_name.' '.$refer->last_name}}"></li>

                             </a>

                          @endforeach

                          @endif

            </div>

          </div>

          <div class="box-footer">

            <a class="text-uppercase d-blockls-1 text-fade" href="#">Invite People</a>

          </div>

        </div>

        </div>

      </div>

      <!-- /.row -->

    </section>

    <!-- /.content -->

@endsection

@section('scripts')

<script type="text/javascript">

$("#manageRewardform").submit(function(e)

{    e.preventDefault();

        $elm=$(".btn4");

        $elm.hide();

        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');

        $form=$(this);

        var formData = new FormData(this);

        $.ajax({

            method: 'POST',

            url: "{{route('admin.send.reward')}}",

            data:formData,

            cache:false,

            contentType: false,

            processData: false,

            success: function(resp) {

                resp=JSON.parse(resp);

                if(resp.valid==1){

                    redirect_notify(resp.msg,"Please wait a moment..",resp.url,"success");

                 }else{

                    notify(resp.msg,"error");

                    }

                $(".submit-loading").remove();

                $elm.show();

                return false;

            },

            error: function(data) {

            }

        });

});

$("#manageprofileform").submit(function(e)

{    e.preventDefault();

        $elm=$(".btn4");

        $elm.hide();

        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');

        $form=$(this);

        var formData = new FormData(this);

        $.ajax({

            method: 'POST',

            url: "{{route('admin.profile.update')}}",

            data:formData,

            cache:false,

            contentType: false,

            processData: false,

            success: function(resp) {

                resp=JSON.parse(resp);

                if(resp.valid==1){

                    redirect_notify(resp.msg,"Please wait a moment..",resp.url,"success");

                 }else{

                    notify(resp.msg,"error");

                    }

                $(".submit-loading").remove();

                $elm.show();

                return false;

            },

            error: function(data) {

            }

        });

});



  $("#image").on('change',function() {

                readURL(this);

            });

 function readURL(input) {

                if (input.files && input.files[0]) {

                    var reader = new FileReader();

                    reader.onload = function(e) {

                        $('#imagePreview').attr('src', e.target.result);

                        $('#imagePreview').hide();

                        $('#imagePreview').fadeIn(650);

                    }

                    reader.readAsDataURL(input.files[0]);

                }

            }

</script>

@endsection