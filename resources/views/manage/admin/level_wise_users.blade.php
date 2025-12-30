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
                              <!--   <li class="breadcrumb-item active" aria-current="page">Change Password</li> -->
                            </ol>
                        </nav>
                    </div>
                </div>
                
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
          <div class="row">

            <div class="col-lg-12 col-12">
            <div class="box">
            <div class="box-header with-border">
              <h4 class="box-title">{{getUserFullName($user->id)}} [{{ $user->username }}]</h4>
            </div>
            <!-- /.box-header -->
          
          
          
            
          @if(!empty($uid))
                
         	 <div class="form-group">
                <div class="row clearfix">
                

                  <div class="col-sm-12 ">
                     <table  class="table table-bordered">
                        <thead>
                             <tr>
                                    <th>Level  </th>
                                    <th>User  </th>
                               		<th>Total Invest Amount</th>
                                  
                                </tr>
                        </thead>
                        <tbody>                         
  <?php
 for ($i=0; $i < 15; $i++) {
   $j=$i+1; 
   if($i==0)
   {
     $res=GetUids($uid);
     $uids_str=implode(',', $res);
     $dtr=explode(',', $uids_str);
     $record=DB::table('users')->whereIn('id',$dtr)->where('self_business','>',0);
  }
  else
  {
     $res1=GetUids($uid);
     $funname="getLevel$j";
     $res=$funname($res1);
     $uids_str=implode(',', $res);
     $dtr=explode(',', $uids_str);
     $record=DB::table('users')->whereIn('id',$dtr)->where('self_business','>',0);
  }
  $ucount=count($res);    
  ?>
    @if($record->count()>0)
    @foreach($record->get() as $records)
                          <?php
                          	$total_amount = DB::table('lending_logs')->where('user_id',$records->id)->sum('lend_amount');
                          ?>
                          <tr>

                            <td>{{ $j }}</td>
                            <td>{{getUserFullName($records->id)}} [{{ $records->username }}]</td>
							<td>{{ $total_amount }}</td>
                          </tr>
     @endforeach
    @else
                          <tr>
                           <td>{{ $j }}</td>
                            <td>Not Active Users..</td>
                            <td>00</td>
                          </tr>
    @endif
  <?php
 }
?>

                        </tbody>                  
                      
                    </table>
                   
                 </div>
               </div>
             </div>

          @endif      

                
               
              </div>

             
              <!-- /.box-body -->
            <!--   <div class="box-footer text-center">
               
               
              </div>  --> 
           
            </div>
            <!-- /.box -->      
        </div>  




            
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </section>
        <!-- /.content -->
      
  

@endsection



@section('scripts')


@endsection