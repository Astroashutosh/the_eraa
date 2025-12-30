@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
<style>
  .pendingpoint{
    display: none
  }
</style>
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
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>  Rewards</h4>
                    <div class="card-header-form">
                    </div>
                  </div>
                    <div class="card-body p-2">
                    <!--  <p class="text-danger text-center">Disclaimer : Group size means Example: 10 member = 10×500rs.</p> -->
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1 ctable" >
                               <tr>
                                <th>Level</th>
                                 <th>Reward</th>
                                <th>Required Users </th>
                                <!-- <th>Reward Collection </th> -->
                               
                                <th>Current Active Users </th>
                                <th>Reward Status</th>
                            </tr>
                        @if($rewards->count()>0)
                              @php
                              $i=1;
                            @endphp
                            @foreach($rewards as $lvl)
                               <tr>
                                 <td class="text-info">Level-{{$lvl->id}}</td>
                                  <td  class="text-success">{{$lvl->prize}}</td>
                                 <td  class="text-danger">{{$lvl->direct_referrals}}</td>
                               
                                
                                 <td  class="text-info">

                                    <?php               
                                      if($lvl->id==1)
                                      {
                                       $res=GetUids(Auth::user()->id);
                                       $funname="getLevel";                                     
                                      }else{
                                        $j=$lvl->id;
                                        $res1=GetUids(Auth::user()->id);
                                        $funname="getLevel$j";
                                        $res=$funname($res1);                                       
                                      }
                                        $total_users=0;
                                        $uids_str=implode(',', $res);
                                        $dtr=explode(',', $uids_str);

                                          foreach($dtr as $id)
                                          {
                                            if(!empty($id))
                                            {

                                              $user1=\App\Models\User::where(['id'=>$id,'status'=>1])->first();
                                              if($user1)
                                              {
                                                $total_users +=1;
                                              }
                                              
                                            }
                                            
                                          }
                                       /* $aUsers=DB::table('users')->whereIn('id',$dtr)->where('status',1)->pluck('id')->toArray();

                                        $total_purchase=\App\Models\Transpin::where(['transpins.status'=>1])->whereIn('transpins.uid',$aUsers)
                                         ->join('packages','packages.id','=','transpins.package_id')->sum('packages.price');  
                                        $points=$total_purchase/500;*/  
                                       // print_r($dtr);

                                        //$total_users=count($dtr);

                                       // echo $total_users;     
                                      ?>
                                   



                                 
                                    
                                       <b>{{$total_users}}</b>
                                    
                                  
                                 </td>
                                  <td  class="text-success">

                                     @if($total_users >=$lvl->direct_referrals) 
                                     <span class="badge badge-success">  Achieved </span>
                                      @else

                                      <b>-</b>
                                    
                                    @endif
                                   </td>
                                </tr>
                             @endforeach
                            @endif
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
@endsection
