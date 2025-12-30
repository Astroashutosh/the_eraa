@extends('layouts.user.app')
@section('title')
| {{ $page_title }}
@endsection
@section('content')

<style type="text/css">
  h3.card-title {
    font-size: 20px;
}
.border-bottom {
    border-bottom: 1px solid #dee2e6 !important;
    margin-bottom: 25px;
}
 .authorize_box {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 5px 30px rgba(0, 0, 0, 0.1);
    margin: 0 auto;
    max-width: 100%;
    padding: 45px 50px;
}
.select2-container .select2-selection--single {
    box-sizing: border-box;
    cursor: pointer;
    display: block;
    height: 37px!important;
    user-select: none;
    -webkit-user-select: none;
}

  .section_breadcrumb {
    padding: 0px 0 88px!important;
}
.banner_text{
  display: none!important;
}
.blue_light_bg{
  height: 120px;
  padding: 5px 0px;
}

.border-bottom{
  border-bottom: 1px solid #ddd;
}
.card-title {
    font-size: 1.25rem;
    font-weight: 400;
    margin: 0;
}

.border-bottom {
    border-bottom: 1px solid #dee2e6!important;
    margin-bottom: 20px;
    margin-top: 10px;
}

.form-control {
    border-radius: 0px;
}

label.txtlbl {
    margin-bottom: 0px;
    font-size: 16px;
    font-weight: 700;
    color: #0d6efd;
}

.table:not(.table-sm):not(.table-md):not(.dataTable) td, .table:not(.table-sm):not(.table-md):not(.dataTable) th {
    padding: 0 10px;
    height: 49px;
    vertical-align: middle;
}
td {
    font-size: 15px;
}
</style>

<section class="section">
  <ul class="breadcrumb breadcrumb-style ">
    <li class="breadcrumb-item">
      <h4 class="page-title m-b-0">{{$page_title}}</h4>
    </li>
  </ul>
  <div class="section-body">
    <div class="row mt-sm-4 ">
      <div class="col-12 col-md-12 col-lg-12">
        <div class="card">
          <div class="card-header">
            <h4>Registration Success</h4>
          </div>
          <div class="card-body">




         
               
                      <div class="row justify-content-center">
                      <div class="col-sm-6">
                        <h3 class="card-title text-success">Account creation success!</h3>
                        <div class="border-bottom"></div>
                      </div>
                    </div>
                    <div class="row justify-content-center">
                      <div class="col-sm-6">
                        <table class="table table-bordered">
                          <tr>
                            <td ><label  class="txtlbl">Sponsor Id</label></td>
                            <td>{{getUserName($user->referral_id)}}</td>
                          </tr>
                        {{--  <tr>
                            <td ><label  class="txtlbl">Sponsor's Name</label></td>
                            <td>{{getUserFullName($user->referral_id)}}</td>
                          </tr>

                           <tr>
                            <td ><label  class="txtlbl">Stream Position</label></td>
                            <td>{{isset($user->position) && ($user->position=='L')?'LEFT':'RIGHT'}}</td>
                          </tr>

                           <tr>
                            <td ><label  class="txtlbl">Full Name</label></td>
                            <td>{{($user->first_name)}} {{($user->last_name)}}</td>
                          </tr>

                           

                          <tr>
                            <td ><label  class="txtlbl">Phone No.</label></td>
                            <td> +{{($userinfo->country)}} {{($user->phone_no)}}</td>
                          </tr>

                           <tr>
                            <td ><label  class="txtlbl">Pan No.</label></td>
                            <td >{{strtoupper($userinfo->pan_no)}}</td>
                          </tr>

                           <tr>
                            <td ><label  class="txtlbl">Country</label></td>
                            <td >{{countryName($userinfo->country)}}</td>
                          </tr>
                         
                          <tr>
                            <td ><label  class="txtlbl">Email</label></td>
                            <td>{{($user->email)}}</td>
                          </tr>
                          --}}
                           <tr>
                            <td ><label  class="txtlbl">UserId</label></td>
                            <td>{{($user->username)}}</td>
                          </tr>
                            <tr>
                            <td ><label  class="txtlbl">Password</label></td>
                            <td>{{($upass)}}</td>
                          </tr>
                          




                        </table>
                      </div>
                         


                </div>


                  
                       
        
   
    <div class="row">
        <div class="col-sm-12">  
               
              <div class="form-group text-center">
              <a  href="{{url('my-binary-tree')}}" class="btn btn-primary btn-lg btn4 "> Go to Binary View</a>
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


@endsection