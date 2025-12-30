@extends('layouts.admin.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
<style type="text/css" media="screen">
  .per_check,.grant_all {
    position: absolute;
    left: 63%!important;
    opacity: none!important;
}
/* The container */
.lbldiv {
  display: block;
  position: relative;
  padding-left: 35px;
  margin-bottom: 15px;
  cursor: pointer;
  font-size: 22px;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
}
/* Hide the browser's default checkbox */
.lbldiv input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
  height: 0;
  width: 0;
}
/* Create a custom checkbox */
.checkmark {
  position: absolute;
  top: 0;
  left: 0;
  height: 20px;
  width: 20px;
  background-color: #eee;
}
/* On mouse-over, add a grey background color */
.lbldiv:hover input ~ .checkmark {
  background-color: #ccc;
}
/* When the checkbox is checked, add a blue background */
.lbldiv input:checked ~ .checkmark {
  background-color: #2196F3;
}
/* Create the checkmark/indicator (hidden when not checked) */
.checkmark:after {
  content: "";
  position: absolute;
  display: none;
}
/* Show the checkmark when checked */
.lbldiv input:checked ~ .checkmark:after {
  display: block;
}
/* Style the checkmark/indicator */
.lbldiv .checkmark:after {
  left: 9px;
  top: 5px;
  width: 5px;
  height: 10px;
  border: solid white;
  border-width: 0 3px 3px 0;
  -webkit-transform: rotate(45deg);
  -ms-transform: rotate(45deg);
  transform: rotate(45deg);
}
label.lbldiv.texttop {
    font-size: 16px!important;
    margin-bottom: -25px!important;
}
.table > tbody > tr > td, .table > tbody > tr > th {
    padding: 7px;
    vertical-align: middle;
}
</style>
<!-- Content Header (Page header) -->
       
        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-12">
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title"> Rank Upgration History</h3>
                  <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
              
                
                    <div class="table-responsive">
                      <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                              <th>S.no</th>
                                <th>Transaction Id </th>
                                <th>User </th>
                                <th>Date </th>
                                <th>Description </th>
                                
                            </tr>

                        
                        </thead>
@foreach($rank_history as $rh)
                        <tr>
                            <td>{{$loop->iteration}}</td>
                            <td>{{$rh->trans_id}}</td>
                            <td>{{$rh->getUser->first_name}} {{$rh->getUser->last_name}}</td>
                            <td>{{date('d, M, Y',strtotime($rh->created_at))}}</td>
                            <td>{{$rh->description}}</td>
                        </tr>
@endforeach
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



    


@endsection
@section('scripts')


<script> 
  $('#dtable_1').DataTable();
</script>

@endsection