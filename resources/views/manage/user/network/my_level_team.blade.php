@extends('layouts.user.app')
@section('title') | {{ $page_title }}
@endsection
@section('content')
<style>
  .form-group .control-label, .form-group>label {
    font-weight: 600;
    color: #34395e;
    font-size: 14px;
    letter-spacing: .5px;
}
</style>
  <section class="section">
         
    <div class="section-body">

    <div class="card">
                <div class="card-body">
                    <div class="basic-form">
                        <form method="get">
                            <div class="d-flex align-items-center">
                                <div class="mb-3 mb-2">
                                    <label class="form-control-plaintext text-white">Select Level</label>
                                </div>
                                <div class="mb-2 mx-sm-3">
                                    <select name="level" id="" class="form-control">
                                        @for($i = 1; $i <= 18; $i++)
                                            <option class="bg-dark" value="{{$i}}" {{$level && $level == $i ? "selected" : ""}}>Level {{$i}}</
                                            option>
                                        @endfor
                                    </select>
                                </div>
                                <input type="submit" name="" value="Filter" id="" class="btn btn-primary mb-2">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <div class="card">
              <div class="card-header">
                <h4>{{$page_title}}</h4>
              </div>

              <div class="card-body">
              
                   <div class="table-responsive">
                      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                  
                                <th>Sr. No </th>
                            
                                <th>Level </th>
                               
                                <th>UserId</th>
                                <th>Wallet Address</th>
                                 
                                <th>Date Of Activation </th>
                            </tr>
                        </thead> 
                        <tbody>

                        	@if(!empty($userList))

                        	@foreach($userList as $key=>$user_id)

                          @php
                                            $user = getUserInfo($user_id);
                                             
                                        @endphp
                        	<tr>
                            <td>{{$key+1}}.</td>
                            <td>Level {{$level}}</td>

                        		<td>{{$user->username}}</td>
                            <td>{{substr($user->wallet_address,0,4).'...'.substr($user->wallet_address,-5)}}</td>
                                <td> {{$user->created_at}}</td>
                            
                        		 
                        		
                        	</tr>
                        	@endforeach
                        	
                        	@else
                        	<tr>
                        		<td colspan="6" class="text-center"> No record found.</td>
                        	</tr>
                        	@endif
                        </tbody>                 
                    </table>
                    </div>



              </div>



              <div class="card-footer text-end">
              </div>
        </div>
  
      </div>
  </section>
@endsection
@section('scripts')
<script type="text/javascript">



</script>
</script>
@endsection