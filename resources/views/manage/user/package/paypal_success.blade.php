@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
<script>
        setTimeout(function(){
         window.location.href = "{{url('/home')}}";
        }, 6000);
    </script>
 <section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">{{ $page_title }}</h4>
            </li>
            <li class="breadcrumb-item">
              <a href="">
                <i data-feather="home"></i></a>
            </li>
          </ul>
          <div class="section-body">
            <div class="row justify-content-center clearfix">
              <div class="col-6">
                <div class="card">
                  <div class="card-header">
                    <h4> {{$page_title}}</h4>
                    <div class="card-header-form">
                    </div>
                  </div>
                   <div class="card-body p-2">
                    <div class="panel panel-default">           
            <div class="panel-body p-b-20">
                <div class="row ">
                   <div class=" col-md-12 ">
                    
                      
                       <h3 class="card-title text-center font-weight-bold"><i class="fa fa-check-circle" style="font-size:78px;color:green"></i></h3>

                        <div class="panel-body  text-center">
                            <ul class="list-group">
                                <li class="list-group-item"><strong> Congratulations! Your  package upgraded  successfully. </strong></li>
                                
                            </ul>
                        </div>

                       
                    
                   </div>
                </div>
            </div>
        </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

@endsection

