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
                  <h3 class="box-title">Transfer Product Pin</h3>   <button class="btn btn-info btn-sm pull-right" data-bs-toggle="modal" data-bs-target="#myModal"><i class = "fa fa-plus"></i> Transfer Pin</button>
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
                            <td align="center"> Sr. No.</td>
                            <th  class="">Pincode</th>
                           
                            <th  class="">Price</th>                         
                            <th  class="">PV</th> 
                                                      
                            <th  class="">Transferred By</th>
                            <th  class="">Transferred To</th>
                             <th  class="">Transfer Date</th>
                            <th  class="">Used</th>
                            <th  class="">Action</th>
                               </tr>
                             </thead>
                         <tbody>
                                    @php
                                    $i=1;
                                    @endphp
                                   @foreach($pins as $pin)
                                <tr class="odd @if($pin->status == 1) bg-success2 @endif ">
                                <td align="center">
                                 {{ $i++}}.
                                </td>
                                <td>{{$pin->pin_code}}</td>
                               
                               <td>{{$gen->symbol.' '.$pin->amount}}</td>
                                <td>{{$pin->pv}}</td>

                                <td>{{getUserName($pin->allot_by)}}</td>
                                <td>{{getUserName($pin->allot_to)}}</td>
                                <td>{{dateFormat($pin->created_at)}}</td>
                                <td>
                                 @if($pin->status == 1)
                                        <i class = "fa fa-check-circle" style="color: green;"></i>
                                    @else
                                        <i class = "fa fa-times-circle" style="color: red;"></i>
                                    @endif
                                </td>
                                <td  class="">
                                   @if($pin->status == 1)
                                    --
                                    @else
                                    <a href="{{url('admin/pin_remove')}}/{{$pin->id}}" title="Delete " class=" btn btn-danger btn-xs" data-id="{{$pin->pin_id}}"><i class="fa fa-trash"></i> Delete</a>
                                    @endif
                                </td>
                            </tr>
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
    

  <div id="myModal" class="modal center-modals fade"  role="dialog" aria-labelledby="comLabel" aria-hidden="true">
    <div class="modal-dialog">
         <form class="form-horizontal" role="form" method="post" action="{{route('transfer.pack.pins')}}">
               {{csrf_field()}}
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="comLabel">Transfer Pin</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
              <div class="box-body">
                 <div class="row">
                   <div class="col-md-12 form-group">
                    <label class="form-label">UserId <span class="text-danger">*</span></label>
                     <input type="text"  placeholder = "Enter UserId" class = "form-control" name = "uid" id = "uid" title = "UserId"  required>

                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <label class="form-label">No. of Pin<span class="text-danger">*</span></label>
                 <div class="input-group">
                                <input type="number"  placeholder = "Enter No. of Transaction Pin" class = "form-control" name = "no_of_pin" id = "no_of_pin" title = "Enter No. of Transaction Pin!"  required>
                                <span class="input-group-addon">  <i class="fa fa-barcode"></i></span>
                                 </div>
                            </div>
                  </div>
                <div class="row my-15">
                   <div class="col-md-6">
                
                    <label class="form-label"> Amount (in {{$gen->symbol}})<span class="text-danger">*</span></label>
                   <input type="text"  placeholder = "Enter Amount" class = "form-control" name = "amount" id = "amount" title = "Enter Amount!" value="0"  onkeyup="sumAmount()" required >   
                     <i class="text-danger"><b>Note: 1 {{$gen->currency}}  = {{$point?$point->value:'0'}} PV</b></i>                    
                  </div>
                  <div class="col-md-6">
                
                    <label class="form-label">PV<span class="text-danger">*</span></label>
                    <input type="number"  placeholder = "Enter PV" class = "form-control" name = "pv" title = "Enter PV!"  readonly required>                 
                  </div>
                </div>
              </div>
        </div>
        <div class="modal-footer text-center">
          <button type="submit" class="btn btn-success " >Transfer</button>
        </div>
      </div>
    </form>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>





@endsection
@section('scripts')


    <script>

        function sumAmount(){   

  var rate= "{{$point->value}}"; 
  var amount=($("input[name='amount']").val() !="")?parseFloat($("input[name='amount']").val()):0;       
  var total_pv=amount*rate;   
  $("input[name='pv']").val(total_pv);
}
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
@endsection