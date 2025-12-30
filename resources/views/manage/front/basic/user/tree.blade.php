@extends($activeTemplate.'layouts.master')

@section('content')

<!-- Cart Section Starts Here -->
<style>
    .breadcrumb-plugins li
    {
        color: black !important;

    }
    .mypopup1
  {
    color: white;
  }
  .input-group-text, input.form-control, .sp-preview {
    height: 3rem !important;
  }
</style>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<link rel="stylesheet" href="{{ asset('assets/admin/tree/css/treeview.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/tree/css/agromass.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/tree/css/tree.css') }}">
<script src="{{asset('assets/admin/tree/jquery.mousewheel.js')}}"></script>
<script src="{{asset('assets/admin/tree/jquery.panzoom.js')}}"></script>
<script src="{{asset('assets/admin/tree/treeview.js')}}"></script>
<link rel="stylesheet" href="{{ asset($activeTemplateTrue.'css/package.css') }}">
<div class="user-profile-section padding-top padding-bottom">
    <div class="container">
         <div class="row">
            <div class="col-xl-3">
            </div>
            <div class="col-xl-9">
                <div class="row">
                    <div class="form-group col-sm-4">
                        <input type="text" class="form-control" id="sponserid" placeholder="UserID">
                    </div>
                    <div class="form-group col-sm-2">
                        <button class="btn btn-info btn-block btn-submit" id="SearchID" style="height:3rem">Search</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-3">
                <div class="dashboard-menu">
                    @include($activeTemplate.'user.partials.dp')
                    <ul>
                        @include($activeTemplate.'user.partials.sidebar')
                    </ul>
                </div>
            </div>
            <div class="col-xl-9">
                <div class="clearfix"></div>
                    <div class="col-md-12">
                      <div class="row">
                        <div class="pan-container" style="overflow: hidden; position: relative; display: block;margin-top: 0px;">
                            <div id="treeview-pan" class="pan-wrap" style="backface-visibility: hidden; transform-origin: 50% 50%; cursor: move; transition: none 0s ease 0s; transform: none;">
                            <!-- <div  class='row' style="overflow-x:scroll;"> -->
                                <div class="tree" id="genealogy_id">
                                    <ul style="min-width:700px;top: 40px;left: 30px;">
                                    <li id="main_id">
                                        <a href="javascript:void(0);" class="admin_tree">
                                          <?php
                                          $admin_id=isset($_GET['uid'])?$_GET['uid']:Auth::user()->id;
                                          $admin=\App\User::where('id',$admin_id)->first();
                                          ?>
                                            <div>
                                                <span class=" alert-info"> <img src="{{ getImage('assets/admin/tree/male.png')}}" class="user-icon" ></span>
                                                <!-- <i class="fa fa-dollar fa-5x " ></i> -->
                                                <h3> {{ $admin->username }} <br>  {{ $admin->firstname }} {{ $admin->lastname }}</h3>
                                                <div class="mypopup mypopup1">
                                                    <div class="col-md-12 plan-info">
                                                        <div class="col-md-12 text-center">
                                                           Username: {{$admin->username}}
                                                        </div>
                                                        <div class="col-md-12">
                                                           Name : {{ $admin->firstname }} {{ $admin->lastname }}
                                                        </div>
                                                        <div class="col-md-12">
                                                            <?php 
                                                                $date=date_create($admin->created_at);
                                                            ?>
                                                            Registered Date : {{ date_format($date,"Y-m-d") }}                          
                                                        </div>
                                                        <div class="col-md-12">
                                                            Sponsor Name : @if($admin->sponsor=="") It Self  @endif
                                                        </div>
                                                        <div class="clearfix"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                        <ul>
                                            @php
                                            $getParestUser1=\App\User::where('parent_id',$admin->id)->get();
                                            $arr1=array("L"=>"","R"=>"");
                                            @endphp
                                            @foreach($getParestUser1 as $s1) 
                                              @php
                                               $arr1[$s1->position]=$s1;
                                              @endphp 
                                            @endforeach    
                                            @foreach($arr1 as $key => $s1)                 
                                              @if(!empty($s1))
                        <li data-id="1">
                          <a href="tree?uid={{ $s1->id }}" class=" alert-success">
                            <div class="tree-user">
                              <div class=" alert-success">
                                <img src="{{ getImage('assets/admin/tree/male.png')}}" class="user-icon" style="background-color:#108301 !important"><h4>{{ $s1->username }}<br>{{ $s1->firstname }} {{ $s1->lastname }}</h4>
                            </div>
                            <div class="mypopup mypopup1">
                                <div class="col-md-12 plan-info">
                                    <div class="col-md-12 text-center linfest">
                                       Username: {{$s1->username}}
                                    </div>
                                    <div class="col-md-12">
                                      Name : {{ $s1->firstname }} {{ $s1->lastname }}
                                    </div>
                                    <div class="col-md-12">
                                      <?php 
                                        $date=date_create($s1->created_at);
                                      ?>
                                      Registered Date : {{ date_format($date,"Y-m-d") }}  
                                    </div>
                                    <div class="col-md-12">
                                      Sponsor Name : <?php $getParestUser1=\App\User::where('id',$s1->sponsor)->get();
                                        echo $getParestUser1[0]->username;
                                      ?>
                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                          </div>
                            </a>
                          <div class="clearfix"></div>
                          <ul>
                          @php
                          $getParestUser2=\App\User::where('parent_id',$s1->id)->get();
                          $arr2=array("L"=>"","R"=>"");
                          @endphp
                          @foreach($getParestUser2 as $s2) 
                            @php
                             $arr2[$s2->position]=$s2;
                            @endphp 
                          @endforeach    
                          @foreach($arr2 as $key => $s2) 
                          
                          @if(!empty($s2))  
                            <li data-id="1">
                              <a href="tree?uid={{ $s2->id }}" class=" alert-success">
                                  <div class="tree-user">
                                    <div class=" alert-success">
                                        <img src="{{ getImage('assets/admin/tree/male.png')}}" class="user-icon" style="background-color:#108301 !important"><h4>{{ $s2->username }}<br>{{ $s2->firstname }} {{ $s2->lastname }}</h4>
                                    </div>
                                    <div class="mypopup mypopup1">
                                        <div class="col-md-12 plan-info">
                                           <div class="col-md-12 text-center linfest">
                                           Username: {{$s2->username}}
                                        </div>
                                        <div class="col-md-12">
                                          Name : {{ $s2->firstname }} {{ $s2->lastname }}
                                        </div>
                                        <div class="col-md-12">
                                          <?php 
                                            $date=date_create($s2->created_at);
                                          ?>
                                          Registered Date : {{ date_format($date,"Y-m-d") }}  
                                        </div>
                                        <div class="col-md-12">
                                          Sponsor Name : <?php $getParestUser1=\App\User::where('id',$s1->sponsor)->get();
                                            echo $getParestUser1[0]->username;
                                          ?>
                                        </div>
                                            <div class="clearfix"></div>
                                        </div>
                                    </div>
                                  </div>
                              </a>
                              <div class="clearfix"></div>
                            </li>
                           @else
                              <li class="tree-user">
                                <div class="alert-danger">
                                  <a href="{{ url('') }}/register?parentid={{ $s1->username }}&amp;pos={{ $key }}">
                                    <span class="add-icon"><i class="fa fa-plus"></i></span>
                                    <h4 style="margin-top: 0px;">Add</h4>
                                  </a>
                                </div>
                              </li>
                            @endif
                            @endforeach

                          </ul>

                        </li>
                      @else
                        <li class="tree-user">
                          <div class="alert-danger">
                            <a href="{{ url('') }}/register?parentid={{ $admin->username }}&amp;pos={{ $key }}">
                              <span class="add-icon"><i class="fa fa-plus"></i></span>
                              <h4 style="margin-top: 0px;">Add</h4>
                            </a>
                          </div>
                        </li>
                      @endif
                    @endforeach
                   

                </ul> 
             
              </li>
              
            </ul>
            <div class="clearfix"></div>
          </div>
          <div class="clearfix"></div>
        </div>
        <div class="clearfix"></div>
      </div>
    </div>
      <div class="clearfix"></div>
      <div id="tree-loading" style="display: none;">
        <h2 style="text-align: center;padding-top: 40px;">LOADING YOUR NETWORK TREE</h2>
        <div class="clearfix"></div>
      </div>
      <div class="clearfix"></div>
    </div>
  </div>
    </section>
            </div>
        </div>
    </div>
</div>
<!-- Cart Section Ends Here -->

@endsection


@push('script')
    <script>
        'use strict';
        (function($){
            $('select[name=country]').val("{{  @$user->address->country }}");

            $("#file-input").on('change',function() {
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
        })(jQuery)

    </script>
@endpush


@push('breadcrumb-plugins')
    <li ><a href="{{route('user.package')}}">@lang('Dashboard')</a></li>
@endpush
