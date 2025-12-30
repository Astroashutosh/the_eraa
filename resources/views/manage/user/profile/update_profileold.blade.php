@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
<style type="text/css">
  .invalid-feedback{display: block;}
</style>
   <section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Profile</h4>
            </li>
          </ul>
          <div class="section-body">
            <div class="row mt-sm-4">
              <div class="col-12 col-md-12 col-lg-4">
                <div class="card author-box">
                  <div class="card-body">
                    <div class="author-box-center">
                       @if(!empty($general))
                          <img class="rounded-circle author-box-picture" src="{{asset('public/uploads/user/'.$general->image)}}" alt="image" >
                        @endif
                      <div class="clearfix"></div>
                      <div class="author-box-name">
                        <a href="#">{{Auth::user()->first_name.' '.Auth::user()->last_name}}</a>
                      </div>
                      <div class="author-box-job">Member</div>
                    </div>
                    <div class="text-center">
                      <div class="author-box-description">
                        <p>
                        </p>
                      </div>
                      {{--
                      <div class="mb-2 mt-3">
                        <div class="text-small font-weight-bold">Follow Hasan On</div>
                      </div>
                      <a href="#" class="btn btn-social-icon mr-1 btn-facebook">
                        <i class="fab fa-facebook-f"></i>
                      </a>
                      <a href="#" class="btn btn-social-icon mr-1 btn-twitter">
                        <i class="fab fa-twitter"></i>
                      </a>
                      <a href="#" class="btn btn-social-icon mr-1 btn-github">
                        <i class="fab fa-github"></i>
                      </a>
                      <a href="#" class="btn btn-social-icon mr-1 btn-instagram">
                        <i class="fab fa-instagram"></i>
                      </a>--}}
                      <div class="w-100 d-sm-none"></div>
                    </div>
                  </div>
                </div>
                <div class="card">
                  <div class="card-header">
                    <h4>Personal Details</h4>
                  </div>
                  <div class="card-body">
                    <div class="py-4">
                      {{--
                      <p class="clearfix">
                        <span class="float-left">
                          Wallet Address
                        </span>
                         <span class="float-right text-muted">
                          <b>{{substr(Auth::user()->wallet_address,0,10)}}........ &nbsp;<a href="javascript:void(0)" class="copyclipboard0" onclick="getClipboard('copyclipboard0')" data-bs-toggle="tooltip" data-placement="top"  title="Copy wallet address" data-clipboard-text="{{Auth::user()->wallet_address}}" style="display: inherit;font-size: 10px">
                                      <i data-feather="copy"></i></a></b>
                        </span>
                      </p>--}}
                      <p class="clearfix">
                        <span class="float-left">
                          Birthday
                        </span>
                        <span class="float-right text-muted">
                            {{$profile->dob}}
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                          Phone
                        </span>
                        <span class="float-right text-muted">
                           {{Auth::user()->phone_no}}
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                          Email
                        </span>
                        <span class="float-right text-muted">
                            {{Auth::user()->email}}
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                          UserId
                        </span>
                        <span class="float-right text-muted">
                            {{Auth::user()->username}}
                        </span>
                      </p>
                     
                     {{--
                       <p class="clearfix">
                        <span class="float-left">
                         PAN Verification Status
                        </span>
                        <span class="float-right text-muted">
                           @if($profile->pan_status=='pending')
                          <span class="badge badge-pill btn-warning">Pending</span>
                          @elseif($profile->pan_status=='verified')
                          <span class="badge badge-pill badge-success">Verified</span>
                          @elseif($profile->pan_status=='rejected')
                            <span class="badge badge-pill badge-danger">Rejected</span>
                          @endif
                        </span>
                      </p>

                        <p class="clearfix">
                        <span class="float-left">
                        Bank Verification Status
                        </span>
                        <span class="float-right text-muted">
                           @if($profile->bank_status=='pending')
                          <span class="badge badge-pill btn-warning">Pending</span>
                          @elseif($profile->bank_status=='verified')
                          <span class="badge badge-pill badge-success">Verified</span>
                          @elseif($profile->bank_status=='rejected')
                            <span class="badge badge-pill badge-danger">Rejected</span>
                          @endif
                        </span>
                      </p>
                      --}}
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-12 col-lg-8">
                <div class="card">
                  <div class="padding-20">
                    <ul class="nav nav-tabs" id="myTab2" role="tablist">
                      <li class="nav-item">
                        <a class="nav-link  {{ Session::has('utype') && Session::get('utype')=='profile' ? 'active' : '' }} @if(!Session::has('utype')) active @endif" id="profile-tab2" data-bs-toggle="tab" href="#settings" role="tab"
                          aria-selected="false">Personal Info</a>
                      </li>
                        {{--
                      <li class="nav-item">
                        <a class="nav-link  {{ Session::has('utype') && Session::get('utype')=='address' ? 'active' : '' }}" id="home-tab2" data-bs-toggle="tab" href="#about" role="tab"
                          aria-selected="true">Address Info</a>
                      </li>
                    
                      <li class="nav-item">
                        <a class="nav-link  {{ Session::has('utype') && Session::get('utype')=='bank' ? 'active' : '' }}" id="bank-tab3" data-bs-toggle="tab" href="#bank" role="tab"
                          aria-selected="false">Bank Info</a>
                      </li>
                      --}}
                    </ul>
                    <div class="tab-content tab-bordered" id="myTab3Content">
                      <div class="tab-pane fade  {{ Session::has('utype') && Session::get('utype')=='profile' ? 'show active' : '' }} @if(!Session::has('utype')) show active @endif" id="settings" role="tabpanel" aria-labelledby="profile-tab2">
                        <form method="post" action="{{route('profile.update')}}" class="needs-validationsa" enctype="multipart/form-data">
                          @csrf
                          <!-- <div class="card-header">
                            <h4>Your Profile</h4>
                          </div> -->
                          <div class="card-body">
                             @if ($errors->any())
                             @foreach ($errors->all() as $error)
                              {{--  <div class="invalid-feedback" style="display:block">{{$error}}</div>--}}
                             @endforeach
                          @endif
                            <div class="row">
                              <div class="form-group col-md-6 col-12">
                                <label>First Name</label>
                                  <input type="text" name="first_name" title="first name rquired" required="" class="form-control " placeholder="First Name" value="{{$general?$general->first_name:''}}"  />
                                @if ($errors->has('first_name'))
                                <div class="invalid-feedback" style="display:block">{{ $errors->first('first_name') }}</div>
                               @endif
                              </div>
                              <div class="form-group col-md-6 col-12">
                                <label>Last Name</label>
                                  <input type="text" name="last_name" title="first name required" class="form-control " placeholder="Last Name" value="{{$general?$general->last_name:''}}"  />
                                  @if ($errors->has('last_name'))
                                <div class="invalid-feedback" style="display:block">{{ $errors->first('last_name') }}</div>
                               @endif
                              </div>
                            </div>
                            <div class="row">
                              {{--
                              <div class="col-sm-6">
                              
                          <div class="form-group" >
                            <label for="father_name" class="txtlbl">Father's Name <span class="text-danger">*</span></label>
                               <input type="text" class="form-control" name="father_name" value="{{$profile?$profile->father_name:''}}"  placeholder="Father Name" >
                          @if ($errors->has('father_name'))
                                <div class="invalid-feedback" style="display:block">{
                                    <small>{{ $errors->first('father_name') }}</small>
                                </span>
                           @endif
                               </div>
                          </div>
                          --}}
                              <div class="form-group col-sm-6">
                                <label>Email</label>
                                <input type="text" name="email"  class="form-control"  required title="Email is  required" placeholder="Email"  value="{{$general?$general->email:''}}" {{$general && isset($general->email) ?'readonly':''}} />
                                 @if ($errors->has('email'))
                                <div class="invalid-feedback" style="display:block">{
                                    <small>{{ $errors->first('email') }}</small>
                                </span>
                           @endif
                              </div>
                               <div class="form-group col-sm-6">
                                <label>DOB</label>
                                <input type="text" name="dob"  class="form-control datepicker1"  required title="Dob is  required" placeholder="Dob" value="{{$profile?$profile->dob:''}}"  />
                                 @if ($errors->has('dob'))
                                <div class="invalid-feedback" style="display:block">{{ $errors->first('dob') }}</div>
                               @endif
                              </div>
                            </div>
                             <div class="row">
                               <div class="form-group col-sm-6">
                                <label>Phone No.</label>
                                <input type="text" name="phone_no" maxlength="12" class="form-control " required title="Phone No. is  required" placeholder="Phone Number" value="{{$general?$general->phone_no:''}}"  />
                                  @if ($errors->has('phone_no'))
                                <div class="invalid-feedback" style="display:block">{{ $errors->first('phone_no') }}</div>
                               @endif
                              </div>


          <div class="col-sm-6">
          <div class="form-group " >
            <label for="address" class="txtlbl">Address<span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="address"  value="{{$profile?$profile->address:''}}"     autocomplete="off" placeholder="Address" >

            @if ($errors->has('address'))
                  <span class="invalid-feedback">
                      <small>{{ $errors->first('address') }}</small>
                  </span>
             @endif
           </div>

        </div>
                            
 

                            </div>

 {{--                           
 <div class="row">
        <div class="col-sm-6">
          <div class="form-group " >
            <label for="nominee" class="txtlbl">Nominee Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control " name="nominee"  value="{{$profile?$profile->nominee:''}}"    autocomplete="off" placeholder="Nominee Name" >
            @if ($errors->has('nominee'))
                  <span class="invalid-feedback">
                      <small>{{ $errors->first('nominee') }}</small>
                  </span>
             @endif
           </div>
        </div>
         <div class="col-sm-6">
          <div class="form-group" >
            <label for="relation" class="txtlbl">Nominee Relation <span class="text-danger">*</span></label>
              <select class="form-control" id="relation" name="relation"  style="padding:0px 5px">
                <option disabled selected>Nominee Relation</option>
                  <option value="w/o" @if($profile->relation=='w/o') selected @endif >W/O</option>
                    <option value="s/o" @if($profile->relation=='s/o') selected @endif>S/O</option>
                    <option value="d/o" @if($profile->relation=='d/o') selected @endif>D/O</option>
                    <option value="c/o" @if($profile->relation=='c/o') selected @endif>C/O</option>
              </select>
              @if ($errors->has('relation'))
                    <span class="invalid-feedback">
                        <small>{{ $errors->first('relation') }}</small>
                    </span>
               @endif
        </div>
        </div>
     </div>
     --}}
     <div class="row">
      {{--
        <div class="col-sm-6">
          <div class="form-group " >
            <label for="pan_no" class="txtlbl">Pan No. <span class="text-danger"></span></label>
              <input type="text" class="form-control " maxlength="10" name="pan_no"  value="{{$profile?$profile->pan_no:''}}"   @if($profile->pan_status=='verified') readonly @endif placeholder="Pan No."  >
            @if ($errors->has('pan_no'))
                  <span class="invalid-feedback">
                      <small>{{ $errors->first('pan_no') }}</small>
                  </span>
             @endif
           </div>
        </div>--}}

        <div class="form-group col-sm-6">
         <div class="form-group">
          <label>Country</label>
          <!--   <span class="flag"><i class="login__icon flag-icon flag-icon-ad" title="af" id="af"></i></span> -->
          <select class="form-select form-control select2" name="country"  >
          @foreach(getCountry() as $country)
          <option value="{{$country->phonecode}}" {{$profile && $profile->country==$country->phonecode?'selected':''}}>{{$country->name}}</option>
          @endforeach
          </select>
          </div>
      </div>
         <div class="form-group col-md-6 col-12">
                                <label>Profile Photo</label>
                                <input type="file" name="image"  class="form-control "  title="Image required"  accept="image/jpeg,image/jpg, image/png" />
                           @if(!empty($general))
                          <img src="{{asset('public/uploads/user/'.$general->image)}}" style="width: 100px;">
                        @endif
                              </div>
    </div>
                          </div>
                          <div class="card-footer text-center">
                             <input type="hidden" name="id" value="{{$general?$general->id:''}}">
                             <input type="hidden" name="type" value="profile">
                            <button class="btn btn-primary">Save Changes</button>
                          </div>
                        </form>
                      </div>
 <div class="tab-pane fade {{ Session::has('utype') && Session::get('utype')=='address' ? 'show active' : '' }} " id="about" role="tabpanel" aria-labelledby="home-tab2">


 <form method="post" action="{{route('profile.update')}}" class="needs-validation1" enctype="multipart/form-data">
  @csrf
  <!-- <div class="card-header">
    <h4>Your Profile</h4>
  </div> -->
  <div class="card-body">


<div class="row">

          <div class="col-sm-6">
          <div class="form-group " >
            <label for="pincode" class="txtlbl">Pincode<span class="text-danger">*</span></label>
              <input type="text" class="form-control " maxlength="6" name="pincode"  value="{{$profile?$profile->pincode:''}}"   autocomplete="off" placeholder="Pincode" >

            @if ($errors->has('pincode'))
                  <span class="invalid-feedback">
                      <small>{{ $errors->first('pincode') }}</small>
                  </span>
             @endif
           </div>

        </div>

          <div class="col-sm-6">
          <div class="form-group " >
            <label for="area_locality" class="txtlbl">Area Locality <span class="text-danger">*</span></label>
              <input type="text" class="form-control " name="area_locality"  value="{{$profile?$profile->area_locality:''}}"     autocomplete="off" placeholder="Area" >

            @if($errors->has('area_locality'))
                  <span class="invalid-feedback">
                      <small>{{ $errors->first('area_locality') }}</small>
                  </span>
             @endif
           </div>

        </div>

          <div class="col-sm-6">
          <div class="form-group " >
            <label for="address" class="txtlbl">Address<span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="address"  value="{{$profile?$profile->address:''}}"     autocomplete="off" placeholder="Address" >

            @if ($errors->has('address'))
                  <span class="invalid-feedback">
                      <small>{{ $errors->first('address') }}</small>
                  </span>
             @endif
           </div>

        </div>

         <div class="col-sm-6">
          <div class="form-group " >
            <label for="district" class="txtlbl">District<span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="district"  value="{{$profile?$profile->district:''}}"     autocomplete="off" placeholder="District" >

            @if ($errors->has('district'))
                  <span class="invalid-feedback">
                      <small>{{ $errors->first('district') }}</small>
                  </span>
             @endif
           </div>

        </div>
        <div class="form-group col-sm-6">
         <div class="form-group">
          <label>Country</label>
          <!--   <span class="flag"><i class="login__icon flag-icon flag-icon-ad" title="af" id="af"></i></span> -->
          <select class="form-select form-control select2" name="country"  >
          @foreach(getCountry() as $country)
          <option value="{{$country->phonecode}}" {{$profile && $profile->country==$country->phonecode?'selected':''}}>{{$country->name}}</option>
          @endforeach
          </select>
          </div>
      </div>


         <div class="col-sm-6">
          <div class="form-group " >
            <label for="passbook" class="txtlbl">Upload Any document for Address Proof <span class="text-danger">*</span></label>
              <input type="file" class="form-control " name="document" accept=".png, .jpg, .jpeg, '.pdf">
              <i class="text-danger">(Document file  should be jpg, png or pdf format)</i>

              @if ($errors->has('document'))
                    <span class="invalid-feedback">
                        <small>{{ $errors->first('document') }}</small>
                    </span>
               @endif

            @if(!empty($profile->document))
            <br>
                <a target="_blank" href="{{url('public/uploads/doc/'.$profile->document)}}">
                 <img  class="img img-responsive img-thumbnail"   src="{{asset('public/uploads/doc/'.$profile->document)}}" style="width: 200px;">
               </a>

               @endif
           </div>

        </div>


  </div>
</div>
  <div class="card-footer text-center">
     <input type="hidden" name="id" value="{{$general?$general->id:''}}">
     <input type="hidden" name="type" value="address">
    <button class="btn btn-primary">Save Changes</button>
  </div>
</form>

 </div>


<div class="tab-pane fade {{ Session::has('utype') && Session::get('utype')=='bank' ? 'show active' : '' }} " id="bank" role="tabpanel" aria-labelledby="bank-tab3">


 <form method="post" action="{{route('profile.update')}}" class="needs-validation1" enctype="multipart/form-data">
  @csrf
  <!-- <div class="card-header">
    <h4>Your Profile</h4>
  </div> -->
  <div class="card-body">




<div class="row">

          <div class="col-sm-6">
          <div class="form-group " >
            <label for="bank_name" class="txtlbl">Bank Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control " name="bank_name"   value="{{$profile?$profile->bank_name:''}}"     @if($profile->bank_status=='verified') readonly @endif placeholder="Bank Name" >

            @if ($errors->has('bank_name'))
                  <span class="invalid-feedback">
                      <small>{{ $errors->first('bank_name') }}</small>
                  </span>
             @endif
           </div>

        </div>

          <div class="col-sm-6">
          <div class="form-group " >
            <label for="ifsc" class="txtlbl">IFSC Code <span class="text-danger">*</span></label>
              <input type="text" class="form-control " name="ifsc"   value="{{$profile?$profile->ifsc:''}}"      placeholder="IFSC" @if($profile->bank_status=='verified') readonly @endif>

            @if ($errors->has('ifsc'))
                  <span class="invalid-feedback">
                      <small>{{ $errors->first('ifsc') }}</small>
                  </span>
             @endif
           </div>

        </div>

    </div>



<div class="row">

          <div class="col-sm-6">
          <div class="form-group " >
            <label for="bank_branch" class="txtlbl">Bank Branch <span class="text-danger">*</span></label>
              <input type="text" class="form-control " name="bank_branch"   value="{{$profile?$profile->bank_branch:''}}"  placeholder="Bank Branch Name" @if($profile->bank_status=='verified') readonly @endif >

            @if ($errors->has('bank_branch'))
                  <span class="invalid-feedback">
                      <small>{{ $errors->first('bank_branch') }}</small>
                  </span>
             @endif
           </div>

        </div>

          <div class="col-sm-6">
          <div class="form-group " >
            <label for="account_no" class="txtlbl">Account Number <span class="text-danger">*</span></label>
              <input type="text" class="form-control " name="account_no"  value="{{$profile?$profile->account_no:''}}" placeholder="A/C no."  @if($profile->bank_status=='verified') readonly @endif>

            @if ($errors->has('account_no'))
                  <span class="invalid-feedback">
                      <small>{{ $errors->first('account_no') }}</small>
                  </span>
             @endif
           </div>

        </div>

    </div>


<div class="row">

          <div class="col-sm-6">
          <div class="form-group " >
            <label for="passbook" class="txtlbl">Upload Bank Passbook <span class="text-danger">*</span></label>
              <input type="file" class="form-control " name="passbook" accept=".png, .jpg, .jpeg" @if($profile->bank_status=='verified') readonly @endif>
              <i class="text-danger">(Passbook photo should be jpg,png format less than 500KB)</i>

              @if ($errors->has('passbook'))
                    <span class="invalid-feedback">
                        <small>{{ $errors->first('passbook') }}</small>
                    </span>
               @endif

                @if(!empty($profile->passbook))
            <br>
                <a target="_blank" href="{{url('public/uploads/doc/'.$profile->passbook)}}">
                 <img  class="img img-responsive img-thumbnail"   src="{{asset('public/uploads/doc/'.$profile->passbook)}}" style="width: 200px;">
               </a>

               @endif
           </div>

        </div>

          <div class="col-sm-6">


        </div>

    </div>

  <div class="card-footer text-center">

    @if($profile->bank_status!='verified')
     <input type="hidden" name="id" value="{{$general?$general->id:''}}">
     <input type="hidden" name="type" value="bank">
    <button class="btn btn-primary">Save Changes</button>
     @endif
  </div>
</form>


</div>






                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
@endsection
@section('scripts')
<script type="text/javascript">
  $(".datepicker1").daterangepicker({
        locale: { format: "YYYY-MM-DD" },
        singleDatePicker: true,
        maxDate: new Date()
      });
 function getFlag(flag){
             var flg=flag.toLowerCase();
             $(".flag").html('<i class="login__icon flag-icon flag-icon-'+flg+'" title="'+flg+'" id="'+flg+'"></i>')
          }
</script>
@endsection