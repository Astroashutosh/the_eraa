@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')


        <section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Verify Your Account</h4>
            </li>
          
          </ul>
          <div class="section-body">
           <div class="row clearfix">
          
              <div class="col-12 col-md-12 col-lg-12 ">
                <div class="card">
                  <div class="card-header">
                    <h4>Confirm Account</h4>
                  </div>
                  <div class="card-body">
                    <div class="form-group">
                      <ul class="list-group">
                                <li class="list-group-item" style="color:red"><strong>  {{ __('Before proceeding, please check your email for a verification link.') }}
                    {{ __('If you did not receive the email') }},</strong></li>
                                
                            </ul>


                    </div>
                    <div class="form-group">
                    
                        
                    @if (session('resent'))
                      <br>
                        <div class="alert alert-success" role="alert">
                            {{ __('A fresh verification link has been sent to your email address.') }}
                        </div>
                    @endif
                    </div>
                   
                  </div>
                  <div class="card-footer text-center">
                 
                       <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary mr-1">Click here to request another</button>
                    </form>
                  </div>
                </div>
                
              </div>
              
                    
                     
          </div>
              
      </div>
    </section>
        

@endsection
