@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
<section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Change Password</h4>
            </li>
          </ul>
          <div class="section-body">
            <div class="row">
               <div class="col-xs-12 col-sm-12 col-lg-3"></div>
              <div class="col-xs-12 col-sm-12 col-lg-6">
                <div class="card">
                  <div class="card-header">
                    <h4>Change Password</h4>
                  </div>
                  <div class="card-body">
                    @if (session('error')) 
                        <div class="alert alert-danger alert-dismissible show fade">
                      <div class="alert-body">
                        <button class="close" data-dismiss="alert">
                          <span>×</span>
                        </button>
                         {{ session('error') }}
                      </div>
                    </div>
                    @endif
          <form method="post" action="{{url('update-passwords')}}" enctype="multipart/form-data">
                @csrf
                    <div class="form-group">
                     <label>Old Password<span class="text-danger">*</span></label>
                       <div class="input-group">
                        <input type="password" name="old_password"  class="form-control"  />
                        <div class="input-group-append">
                          <div class="input-group-text">
                           <a href="javascript:void(0)" class="showpass" data-id="old_password"><i class="fas fa-eye old_password"></i></a> 
                          </div>
                        </div>
                      </div>
                          @if ($errors->has('old_password'))
                      <span class="text-danger"><small>{{ $errors->first('old_password') }}</small></span>
                        @endif
                    </div>  
                    <div class="form-group">
                     <label>New Password<span class="text-danger">*</span></label>
                       <div class="input-group">
                        <input type="password" name="password"  class="form-control"  />
                        <div class="input-group-append">
                          <div class="input-group-text">
                            <a href="javascript:void(0)" class="showpass" data-id="password"><i class="fas fa-eye password"></i></a> 
                          </div>
                        </div>
                      </div>
                @if ($errors->has('password'))
                    <span class="text-danger">{{ $errors->first('password') }}</span>
                @endif
                    </div>  
                    <div class="form-group">
                      <label>Confirm New Password<span class="text-danger">*</span></label>
                       <div class="input-group">
                        <input type="password" name="password_confirmation"  class="form-control"  />
                        <div class="input-group-append">
                          <div class="input-group-text">
                             <a href="javascript:void(0)" class="showpass" data-id="password_confirmation"><i class="fas fa-eye password_confirmation" ></i></a> 
                          </div>
                        </div>
                      </div>
                       @if ($errors->has('password_confirmation'))
                    <span class="text-danger">{{ $errors->first('password_confirmation') }}</span>
                @endif
                    </div>  
                        <div class="form-group text-center">
                     <button type="submit" class="btn btn-primary btn-lg "> Update</button>
                      </div>
                  </form>   
                  </div>
                </div>
              </div>
                <div class="col-xs-12 col-sm-12 col-lg-3"></div>
            </div>
          </div>
        </section>
@endsection
@section('scripts')
<script>
 $(".showpass").on('click', function(event) {
                 event.preventDefault();
   var name=$(this).attr('data-id');
                 if($("input[name='"+name+"']").attr("type") == "text"){
                     $("input[name='"+name+"']").attr('type', 'password');                         
                     $('.'+name).addClass( "fa-eye-slash" );
                     $('.'+name).removeClass( "fa-eye" );
                 }else if($("input[name='"+name+"']").attr("type") == "password"){
                     $("input[name='"+name+"']").attr('type', 'text');                    
                     $('.'+name).removeClass( "fa-eye-slash" );
                     $('.'+name).addClass( "fa-eye" );
                 }
             });
</script>
@endsection