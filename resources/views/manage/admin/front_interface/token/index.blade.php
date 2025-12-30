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

                                <li class="breadcrumb-item active" aria-current="page">Teams List</li>

                            </ol>

                        </nav>

                    </div>

                </div>

                

            </div>

        </div>

      <section class="content">

          <div class="row">

           

            <div class="col-12">

                <div class="box">

                
                <div class="box-header with-border">

                  <h3 class="box-title">{{ $page_title }}</h3>


                  <h6 class="box-subtitle"></h6>

                </div>
                <form method="post" action="{{url('admin/add/cms_details')}}">
                    @csrf

                <div class="box-body">
                    <div class="row">
                        
                            <div class="form-group col-sm-6">
                                <label>Title</label>
                                <input type="text" name="token_sale_heading"  class="form-control" value="{{$cms->token_sale_heading}}">
                                
                            </div>
                            <div class="form-group col-sm-6">
                                <label>Description</label>
                                <textarea name="token_sale_description" class="form-control" >{!!$cms->token_sale_description!!}</textarea>
                            </div>
                             <div class="form-group col-sm-6">
                                <label>Starting Date</label>
                                <input type="date" class="form-control" name="starting_date" value="{{$cms->starting_date}}">
                            </div>
                            <div class="form-group col-sm-6">
                                <label>Starting time</label>
                                <input type="time" class="form-control" name="starting_time" value="{{$cms->starting_time}}">
                            </div>
                            
                             <div class="form-group col-sm-6">
                                <label>Ending date</label>
                                <input type="date" class="form-control" name="ending_date" value="{{$cms->ending_date}}">
                            </div>
                             <div class="form-group col-sm-6">
                                <label>Ending time</label>
                                <input type="time" class="form-control" name="ending_time" value="{{$cms->ending_time}}">
                            </div>
                            
                            <div class="form-group col-sm-6">
                                <label>Low (In 24 Hour) </label>
                               <input type="text" class="form-control" name="token_24_low" value="{{$cms->token_24_low}}">
                            </div>
                            <div class="form-group col-sm-6">
                                <label>High (In 24 Hour) </label>
                               <input type="text" class="form-control" name="token_24_high" value="{{$cms->token_24_high}}">
                            </div>
                             <div class="form-group col-sm-6">
                                <label>Sale Raised</label>
                                <input type="number" class="form-control" name="sale_raised" value="{{$cms->sale_raised}}">
                            </div>
                             <div class="form-group col-sm-6">
                                <label>Soft-caps</label>
                               <input type="number" class="form-control" name="soft_caps" value="{{$cms->soft_caps}}">
                            </div>
                          
                           
                        
                    </div>

                    <div class="row mt-4">
                        <div class="col-sm-6">
                            <strong><h4>Token Sale Proceeds</h4></strong>
                            <hr>
                            <div class="form-group">
                                <label>Addvisers</label>
                                <input type="text" name="ts_addvisers"  class="form-control" value="{{$cms->ts_addvisers}}">
                                
                            </div>
                            <div class="form-group">
                                <label>Marketing</label>
                                <input type="text" name="ts_marketing"  class="form-control" value="{{$cms->ts_marketing}}">
                                
                            </div>
                            <div class="form-group">
                                <label>Public Sale</label>
                                <input type="text" name="ts_public_sale"  class="form-control" value="{{$cms->ts_public_sale}}">
                                
                            </div>
                            <div class="form-group">
                                <label>Pre Sale</label>
                                <input type="text" name="ts_pre_sale"  class="form-control" value="{{$cms->ts_pre_sale}}">
                                
                            </div>
                            <div class="form-group">
                                <label>Projects</label>
                                <input type="text" name="ts_project_sale"  class="form-control" value="{{$cms->ts_project_sale}}">
                                
                            </div>

                        </div>
                        <div class="col-sm-6">
                            <strong><h4>Token Distribution</h4></strong>
                            <hr>

                             <div class="form-group">
                                <label>ICO Sale</label>
                                <input type="text" name="td_ico_sale"  class="form-control" value="{{$cms->td_ico_sale}}">
                                
                            </div>
                            <div class="form-group">
                                <label>Build Out</label>
                                <input type="text" name="td_build_out"  class="form-control" value="{{$cms->td_build_out}}">
                                
                            </div>
                            <div class="form-group">
                                <label> Team & Advisers</label>
                                <input type="text" name="td_team_advisor"  class="form-control" value="{{$cms->td_team_advisor}}">
                                
                            </div>
                            <div class="form-group">
                                <label>Private Investors</label>
                                <input type="text" name="td_private_investor"  class="form-control" value="{{$cms->td_private_investor}}">
                                
                            </div>
                            <div class="form-group">
                                <label>Bounty</label>
                                <input type="text" name="td_bounty"  class="form-control" value="{{$cms->td_bounty}}">
                                
                            </div>

                        </div>
                    </div> 
                </div>
                <div class="box-footer text-center">

               <input type="hidden" name="type" value="token">

                <button type="submit" class="btn btn-primary btn4 btn-sm"  >

                  </i> Save

                </button>

              </div> 
              </form>
            </div>
       

            </div>

            <!-- /.col -->

          </div>

          <!-- /.row -->

        </section>

        <!-- /.content -->

      






@endsection





@section('scripts')


@endsection