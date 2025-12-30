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

    <div class="col-12 col-lg-7 col-xl-7">

      <section class="invoice printableArea">
        <div class="row">

          <div class="col-12">
            <div class="page-header">
              <h2 class="d-inline"><span class="fs-20">User Profile</span></h2>
              <div class="pull-right text-end">
                <h3 class="fs-20">{{dateFormat($user->created_at)}}</h3>
              </div>
            </div>
          </div>
          <!-- /.col -->
        </div>


        <form method="post" id="manageprofileform" enctype="multipart/form-data">
          @csrf

          <div class="row">

            <div class="col-sm-12 invoice-col mb-15">
              <div class="invoice-details row no-margin">

              {{--
                <div class="col-md-6 col-lg-6 mb-15">
                  <div class="form-group ">
                    <label>First Name</label>
                    <input type="text" name="first_name" title="first name required" class="form-control " placeholder="First Name" value="{{$user?$user->first_name:''}}" />
                    @if ($errors->has('first_name'))
                    <div class="invalid-feedback" style="display:block">{{ $errors->first('first_name') }}</div>
                    @endif
                  </div>

                </div>
                <div class="col-md-6 col-lg-6 mb-15">
                  <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name" title="first name required" class="form-control " placeholder="Last Name" value="{{$user?$user->last_name:''}}" />
                    @if ($errors->has('last_name'))
                    <div class="invalid-feedback" style="display:block">{{ $errors->first('last_name') }}</div>
                    @endif
                  </div>

                </div>

                <div class="col-md-6 col-lg-6 mb-15">

                  <div class="form-group ">
                    <label>Email</label>
                    <input type="text" name="email" class="form-control" title="Email is  required" placeholder="Email" value="{{$user?$user->email:''}}" />
                    @if ($errors->has('email'))
                    <span class="invalid-feedback">
                      <small>{{ $errors->first('email') }}</small>
                    </span>

                    @endif
                  </div>

                </div>
                <div class="col-md-6 col-lg-6 mb-15">
                  <div class="form-group ">
                    <label>DOB</label>
                    <input type="text" name="dob" class="form-control datepicker1" title="Dob is  required" placeholder="Dob" value="{{$user?$user->dob:''}}" />
                    @if ($errors->has('dob'))
                    <span class="invalid-feedback">{{ $errors->first('dob') }}</span>
                    @endif
                  </div>

                </div>

                <div class="col-md-6 col-lg-6 mb-15">
                  <div class="form-group ">
                    <label>Phone No.</label>
                    <input type="text" name="phone_no" maxlength="12" class="form-control " title="Phone No. is  required" placeholder="Phone Number" value="{{$user?$user->phone_no:''}}" />
                    @if ($errors->has('phone_no'))
                    <div class="invalid-feedback" style="display:block">{{ $errors->first('phone_no') }}</div>
                    @endif
                  </div>

                </div>

                <div class="col-sm-6">
                  <div class="form-group ">
                    <label for="area_locality" class="txtlbl">City <span class="text-danger"></span></label>
                    <input type="text" class="form-control " name="city" value="{{$profile?$profile->city:''}}" placeholder="City">
                    @if($errors->has('city'))
                    <span class="invalid-feedback">
                      <small>{{ $errors->first('city') }}</small>
                    </span>
                    @endif
                  </div>
                </div>


                <div class="col-sm-12">
                  <div class="form-group ">
                    <label for="address" class="txtlbl">Address<span class="text-danger"></span></label>
                    <input type="text" class="form-control" name="address" value="{{$profile?$profile->address:''}}" autocomplete="off" placeholder="Address">
                    @if ($errors->has('address'))
                    <span class="invalid-feedback">
                      <small>{{ $errors->first('address') }}</small>
                    </span>
                    @endif
                  </div>
                </div>

                <div class="col-sm-6">
                  <div class="form-group ">
                    <label for="pincode" class="txtlbl">Rank<span class="text-danger"></span></label>
                    <select class="form-select form-control " name="rank_id">
                      <option value="">Select Rank</option>
                      @foreach($ranks as $rank)
                      <option value="{{$rank->id}}" {{$user && $user->rank_id==$rank->id?'selected':''}}>{{$rank->rank_name}}</option>
                      @endforeach
                    </select>

                    @if ($errors->has('rank_id'))
                    <span class="invalid-feedback">
                      <small>{{ $errors->first('rank_id') }}</small>
                    </span>
                    @endif
                  </div>
                </div>








                <div class="col-md-6 col-lg-6 mb-15">
                  <div class="form-group ">
                    <label>Country</label>
                    <!--   <span class="flag"><i class="login__icon flag-icon flag-icon-ad" title="af" id="af"></i></span> -->
                    <select class="form-select form-control select2" name="country" id="country-dropdown">
                      @foreach(getCountry() as $country)
                      <option value="{{$country->id}}" {{$user && $user->country==$country->id?'selected':''}}>{{$country->name}}</option>
                      @endforeach
                    </select>
                  </div>

                </div>

                <div class="col-md-6 col-lg-6 mb-15">
                  <div class="form-group ">
                    <label for="State" class="txtlbl">State<span class="text-danger"></span></label>
                    <select class="form-control select2" id="state-dropdown" name="state">
                      @if(!empty($profile->state))
                      <option value="{{@$profile->state}}">{{getS($profile->state)->name}}</option>
                      @endif
                    </select>
                    @if ($errors->has('state'))
                    <div class="invalid-feedback">
                      Please fill in the state
                    </div>
                    @endif
                  </div>

                </div>


                <div class="col-md-6 col-lg-6 mb-15">
                  <div class="form-group ">

                    <label>Profile Photo</label>
                    <input type="file" name="image" class="form-control " title="Image required" accept="image/jpeg,image/jpg, image/png" />
                    @if(!empty($user))
                    <img id="imagePreview" class="img-thumbnail" src="{{asset('public/uploads/user/'.$user->image)}}" style="width: 100px;">
                    @else
                    <img id="imagePreview" src="" class="img-thumbnail" style="width: 100px;">
                    @endif

                  </div>

                </div>
                <div class="col-md-6 col-lg-6 mb-15"></div>

                <div class="col-md-4 col-lg-4 mb-15">

                </div>
                <div class="col-md-4 col-lg-4 mb-15">

                  <input type="hidden" name="id" value="{{$user->user_id}}">
                  <input type="hidden" name="type" value="profile">


                  <button type="submit" class="btn btn-success btn4" id="formvalidate" data-form="manageprofileform">Update</button>
                </div>

                <div class="col-md-4 col-lg-4 mb-15">

                </div>

                --}}



        
     <div class="col-md-12 col-lg-12 mb-15">
                  <div class="form-group ">
                    <label>Phone</label>
                    <input type="text" name="phone_no" title="Phone required" class="form-control " placeholder="Phone" value="{{$user?$user->phone_no:''}}" />
                    @if ($errors->has('phone_no'))
                    <div class="invalid-feedback" style="display:block">{{ $errors->first('phone_no') }}</div>
                    @endif
                  </div>
                </div>

<!-- email  -->

 <div class="col-md-12 col-lg-12 mb-15">
                  <div class="form-group ">
                    <label>Email</label>
                    <input type="email" name="email" title="Email required" class="form-control " placeholder="Email" value="{{$user?$user->email:''}}" />
                    @if ($errors->has('email'))
                    <div class="invalid-feedback" style="display:block">{{ $errors->first('email') }}</div>
                    @endif
                  </div>
                </div>

                   <div class="col-md-12 col-lg-12 mb-15">
                  <div class="form-group ">
                    <label>Wallet Address</label>
                    <input type="text" name="wallet_address" title="Wallet Address required" class="form-control " placeholder="Wallet Address" value="{{$user?$user->wallet_address:''}}" />
                    @if ($errors->has('wallet_address'))
                    <div class="invalid-feedback" style="display:block">{{ $errors->first('wallet_address') }}</div>
                    @endif
                  </div>
                </div>

                 <div class="col-md-12 col-lg-12 mb-15">
                  <div class="form-group ">
                    <label>Remark</label>
                    <textarea name="remark" class="form-control" ></textarea>
                  </div>
                </div>


                 <div class="col-md-4 col-lg-4 mb-15">

                  <input type="hidden" name="id" value="{{$user->id}}">
                  <input type="hidden" name="type" value="profile">


                  <button type="submit" class="btn btn-success btn4" id="formvalidate" data-form="manageprofileform">Update</button>
                </div>


              </div>
            </div>

          </div>
        </form>


     <div class="table-responsive">
                      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                <th>Email  </th>
                                <th>Phone</th>
                              
                                <th>Wallet Address </th>
                                <th>Created At </th>
                            </tr>
                        </thead>
                        <tbody>
                          @foreach ($profile_history as $history)
                          <tr>
                            <td>{{ $history->email }}</td>
                            <td>{{ $history->phone_no}}</td>
                            <td>{{ $history->wallet_address}}</td>
                            <td>{{ $history->created_at }}</td>

                          </tr>
                          @endforeach
                        </tbody>          
                    </table>
                    </div>


      </section>


    </div>

    <div class="col-12 col-lg-5 col-xl-5">
      <div class="box box-widget widget-user">
        <!-- Add the bg color to the header using any of the bg-* classes  {{userPic($user->id)}} -->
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
                <!-- <span class="description-text">DIRECT REFERRALS</span> -->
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
                  <p>User Id :<span class="text-gray ps-10">{{$user->username}}</span> </p>
               <p>Email :<span class="text-gray ps-10">{{$user->email}}</span> </p> 
               <p>Wallet Address :<span class="text-gray ps-10">{{$user->wallet_address}}</span> </p> 
                    
            <p>Phone No. :<span class="text-gray ps-10">{{$user->phone_no}}</span></p> 

                </div>
              </div>

              <div class="col-12">
              </div>
            </div>
          </div>
          <!-- /.box-body -->
        </div>


      </div>

       {{--
      <div class="box box-widget widget-user">



        <div class="box">
          <div class="box-body box-profile">
            <div class="row">
              <div class="col-12">
                <div>

                </div>
              </div>


             
              <div class="table-responsive">
                <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                  <thead>
                    <tr>

                      <th>Transaction Id </th>
                      <th> Date</th>
                      <th>Description</th>
                    </tr>
                  </thead>
                  @foreach($rank_update_history as $ruh)
                  <tr>

                    <td>{{$ruh->trans_id}}</td>
                    <td>{{$ruh->created_at}}</td>
                    <td> {{$ruh->description}}</td>
                  </tr>

                  @endforeach
                </table>
              </div>
              
            </div>
          </div>
          <!-- /.box-body -->
        </div>


      </div>
      --}}


    </div>






  </div>
</section>
<!-- /.content -->
@endsection
@section('scripts')
<script type="text/javascript">
  $("#manageprofileform").submit(function(e) {
    e.preventDefault();
    $elm = $(".btn4");
    $elm.hide();
    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
    $form = $(this);
    var formData = new FormData(this);
    $.ajax({
      method: 'POST',
      url: "{{route('admin.profile.update')}}",
      data: formData,
      cache: false,
      contentType: false,
      processData: false,
      success: function(resp) {
        resp = JSON.parse(resp);
        if (resp.valid == 1) {
          redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
        } else {
          notify(resp.msg, "error");
        }
        $(".submit-loading").remove();
        $elm.show();
        return false;
      },
      error: function(xhr) {
        $(".submit-loading").remove();
        $elm.show();

        $.each(xhr.responseJSON.errors, function(key, value) {
          if (key == 'message') {
            $('#merror').after("<span class='error text-danger'>" + value + "</span>");
          } else if (key == 'to') {
            $('select[name=' + key + ']').after("<span class='error text-danger'>" + value + "</span>");
          } else {
            $('input[name=' + key + ']').next('.error').remove(); 
            $('input[name=' + key + ']').after("<span class='error text-danger'>" + value + "</span>");
          }
        });
      },
    });
  });
  $("#image").on('change', function() {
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




  $(document).on('click', '.updateU', function(e) {
    e.preventDefault();
    var status = $(this).attr('data-status');
    var title = $(this).attr('data-title');
    swal({
      title: 'Would you like to ' + title + ' ?',
      text: " ",
      type: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: ' Yes ',
      cancelButtonText: ' No ',
      confirmButtonClass: 'btn btn-success btn-md mybtn',
      cancelButtonClass: 'btn btn-primary btn-md mybtn',
      buttonsStyling: false,
      reverseButtons: true
    }).then((result) => {
      if (result.value) {
        var _token = $("meta[name='csrf-token']").attr("content");
        var id = $(this).attr('data-id');
        var type = $(this).attr('data-type');
        $elm = $(this);
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $.ajax({
          method: "POST",
          url: "{{route('admin.pan.status')}}",
          data: {
            id: id,
            status: status,
            type: type,
            _token: _token
          },
          success: function(data) {
            $(".submit-loading").remove();
            $elm.show();
            var data = jQuery.parseJSON(data);
            if (data.valid == 1) {
              redirect_notify(data.msg, 'Please wait while we redirect', window.location.reload(), "success");
            } else {
              notify(data.msg, "info");
              return false;
            }
          }
        });
      }
    })
  });


  $(document).ready(function() {
    $('#country-dropdown').on('change', function() {
      var idCountry = this.value;
      $("#state-dropdown").html('');
      $.ajax({
        url: "{{url('fetch-state')}}",
        type: "POST",
        data: {
          country_id: idCountry,
          _token: '{{csrf_token()}}'
        },
        dataType: 'json',
        success: function(res) {
          $('#state-dropdown').html('<option value="">-- Select State --</option>');
          $.each(res.state, function(key, value) {
            $("#state-dropdown").append('<option value="' + value
              .id + '">' + value.name + '</option>');
          });
        }
      });
    });

  });
</script>
@endsection