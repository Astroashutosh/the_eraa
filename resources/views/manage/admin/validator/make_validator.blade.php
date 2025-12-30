@extends('layouts.admin.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
 <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-12">
              <div class="box">
                  <div class="box-header with-border">
                  <h3 class="box-title">Validators List</h3>  <button class="btn btn-info btn-sm pull-right"  data-bs-toggle="modal" data-bs-target="#myModal"><i class = "fa fa-plus"></i> Make Validator</button>
                  <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
               @if (count($errors) > 0)
                <div class="row">
                    <div class="col-md-010">
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Alert!</h4>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
                    <div class="table-responsive">
                      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                         <thead>
                                <tr>
                                    <td align="center">Sr. No.</td>
                                    <th  class="">User Address</th>
                                        <th  class="">Status</th>
                                    <th  class="">Date Time</th>
                                   
                               </tr>
                             </thead>
                         <tbody>
                               @php
                                $i=1;
                                @endphp
                               @foreach($validators as $v)
                                <tr >
                                <td align="center">
                                 {{ $i++}}.
                                </td>
                                <td>{{$v->wallet_address}}</td>
                                 <td>@if($v->status=='true') Allow @else Not Allow @endif</td>
                                <td>{{$v->created_at}}</td>      
                            </tr><!--#31708F-->
                                   @endforeach
                        </tbody>
                    </table>
                    </div>
                </div>
                <!-- /.box-body -->
              </div>
              <!-- /.box -->
            </div>
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </section>
        <!-- /.content -->
    <div id="myModal" class="modal center-modals fade" tabindex="-1" role="dialog" aria-labelledby="comLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form  id='validatorForm' class="form-horizontal" role="form" method="post" action="#">
               {{csrf_field()}}
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="comLabel">Validator</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
              <div class="box-body">
                <div class="row">
                  <div class="col-md-12">
                     
                        <label class="form-label">Wallet Address <span class="text-danger">*</span></label>
                   
                          <input type="text" id='wallet_address'  placeholder = "Enter Wallet Address" class = "form-control" name = "wallet_address"   title = "Enter Wallet Addres!"  required>
                                
    
                 </div>
                
                   <div class="col-md-12 my-3">
                 
                    <label class="form-label">Allow<span class="text-danger">*</span></label>

                     
                           <select class = "form-control" name="status" id ="status" required>
                                <option value ="" selected disabled>Select</option>
                                  <option value ="allow" selected >Allow</option>
                                    <option value ="notallow"  >Not Allow</option>
                            </select>
                  </div>
                
              </div>
        </div>
        <div class="modal-footer text-center">
          <button type="submit" class="btn btn-success btn4" >Create</button>
        </div>
      </div>
    </form>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal -->
@endsection
@section('scripts')


    <script>
        $(document).ready(function() {
            function disableBack() { window.history.forward() }
            window.onload = disableBack();
            window.onpageshow = function(evt) { if (evt.persisted) disableBack() }
        });
    </script>
    <script type="text/javascript">
        $(function(){
           // $('#datatable').DataTable({'ordering':false})
        })
    </script>

<script src="{{asset('public/contract_assets/contract_setting.js')}}"></script>

<script>
   
$('#validatorForm').submit(function(e){
   e.preventDefault();
    var wallet_address= $('#wallet_address').val();

    var status = $('#status').val();
    var st=true;
if(status=='allow'){
st=true;
}else{
st=false;
}
    makeValidator(wallet_address,st);
})

  </script>

@endsection