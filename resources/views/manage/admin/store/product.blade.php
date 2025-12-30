@extends('layouts.admin.app')
@section('content')

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="d-flex align-items-center">
    <div class="me-auto">
      <h4 class="page-title"></h4>
      <div class="d-inline-block align-items-center">
        <nav>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('admin/home')}}"><i class="mdi mdi-home-outline"></i></a></li>
            <li class="breadcrumb-item active" aria-current="page">Products List</li>
          </ol>
        </nav>
      </div>
    </div>

  </div>
</div>

<!-- Main content -->
<section class="content">
  <div class="row">





    <div class="col-12">


      <div class="box">
        <div class="box-header with-border">
          <h3 class="box-title">Products</h3>
          <a href="{{route('add.product')}}" class="btn btn-sm btn-success pull-right "><i class="fa fa-plus"></i> Add
            New Product</a>
          <h6 class="box-subtitle"></h6>

        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <div class="table-responsive">
            <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
              <thead>
                <tr>
                  <th>Sr. No.</th>
                  <th>Product Name </th>
                  <th>SKU</th>
                  <th>Category</th>
                  <th>MRP Price</th>
                  <th>Sale Price</th>
                  <!-- <th>PV</th> -->
                  <th>In Stock</th>
                  <th>Status</th>
                 
                  <th>Actions </th>
                </tr>
              </thead>
              <tbody>
                @if($product->count()>0)
                @php
                $i=1;
                @endphp
                @foreach($product as $key=>$product)
                <tr>
                  <td>{{$key+1}}.</td>
                  <td>
                    <img src="{{asset('public/uploads/store/'.$product->main_image)}}" style="width: 60px;">
                    <br>

                    {{$product->name}}</td>
                  <td>{{$product->sku}}</td>
                  <td>{{$product->cat_name}}</td>
                  <td>{{$product->mrp}}</td>
                  <td>{{$product->base_price}}</td>
                 {{-- <td>{{$product->pv}}</td>  --}}
                  <td><b>{{ sprintf('%02d',showAvailableStock($product->id, $attr_val=null))}}</b></td>
                  <td>
                    @if($product->status==1)
                    Enabled
                    @else
                    Disabled
                    @endif
                  </td>
                  {{--<td>  <a href="@if($product->trashed()) javascript:void(0) @else {{ route('admin.products.stock.create', [$product->id]) }} @endif" class="icon-btn btn-warning text-white {{$product->trashed()?'disabled':''}} {{ $product->track_inventory?'':'disabled' }} mr-1" data-toggle="tooltip" data-placement="top" title="@lang('Manage Inventory')">Stock</a></td>--}}
                  <td>
                    <a href="{{url('admin/edit-product/'.$product->id)}}" class="btn btn-primary btn-xs ">Edit </a>
                    <a href="@if($product->trashed()) javascript:void(0) @else {{ route('admin.products.stock.create', [$product->id]) }} @endif" title="@lang('Manage Inventory')" class="btn btn-primary btn-xs {{$product->trashed()?'disabled':''}} {{ $product->track_inventory?'':'disabled' }} mr-1"
                     data-toggle="tooltip" data-placement="top"> Stocks</a>
                    
                  </td>
                </tr>
                @endforeach
                @endif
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


@section('scripts')

<script>
  $(document).on('click', '.delete', function(e)
{
     e.preventDefault();
      swal({
        title: 'Warning',
        text: " Are You Sure to Delete?",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: ' Yes ',
        cancelButtonText: ' No ',
        confirmButtonClass: 'btn btn-success btn-md mybtn',
        cancelButtonClass: 'btn btn-primary btn-md mybtn',
        buttonsStyling: false,
        reverseButtons: true
    }).then((result) =>
    {
        if(result.value)
        {
             $elm=$(this);
            var _token = $("meta[name='csrf-token']").attr("content");
            var id = $(this).attr("data-id");
            $elm.hide();
            $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
                $.ajax({
                    type : 'POST',
                    url : "{{route('product.delete')}}",
                    data :  {
                        id : id,
                        _token : _token,
                    },
                    success : function(data)
                    {
                        $(".submit-loading").remove();
                        $elm.show();
                        var data = jQuery.parseJSON(data);
                        if(data.success)
                        {
                           redirect_notify(data.message," ",data.url,"success");
                        }
                        else
                        {
                            notify(data.message,"info");
                            return false;
                        }
                        return false;
                    }
                });
        }
    })
});
</script>

@endsection
@endsection