@extends('layouts.admin.app')
@section('content')
<div class="row">

    <div class="col-lg-12 mb-4">
        <div class="card-body bg--10 py-2">
            <h4>@lang('Product Name') : {{ __($product->name) }}</h4>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="card">
            <div class="card">
                <div class="card-body p-0">
                     
                <div class="table-responsive--md table-responsive">
                            <table class="table table--light">
                                <tr>
                                    <th>@lang('SKU')</th>
                                    <th>@lang('Quantity')</th>
                                    <th class="text-center">@lang('Action')</th>
                                </tr>
                                <tr>
                                    <td data-label="@lang('SKU')">{{$product->sku}}</td>
                                    <td data-label="@lang('Quantity')">{{ sprintf('%02d',showAvailableStock($product->id, $attr_val=null))}}</td>
                                    <td class="text-center">
                                        <a href="javascript:void(0)" data-sku="{{ $product->sku }}" data-bs-toggle="modal" data-bs-target="#editModal" data-attributes="0" class="icon-btn btn-primary btn-sm mr-1 editBtn" data-toggle="tooltip" data-title="@lang('Update Inventory')">
                                         Update
                                        </a>                                   
                                    </td>
                                </tr>
                            </table>
                        </div>
                     
                    
                </div>
            </div>
        </div>


        <!-- Modal -->
        <div class="modal fade" id="editModal">
            <div class="modal-dialog modal-dialog-centered" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">@lang('Update Inventory')</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                    </div>

                    <form action="{{route('admin.products.stock.add', $product->id)}}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <input type="hidden" name="attr" value="">
                            <div class="form-group sku">
                                <label for="">@lang('SKU')</label>
                                <input type="text" name="sku" id="" class="form-control" placeholder="@lang('Type Here').." value="{{$product->sku}}" />

                                <span class="text--small text-info"> <i class="fas fa-info-circle"> @lang('If you want to update only SKU keep the Quantity field 0')</i></span>
                            </div>

                            <label>@lang('Quantity')</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <select class="btn btn-dark group-select-left" name="type">
                                    <option value="1">+</option>
                                    <option value="2">-</option>
                                    </select>
                                </div>
                                <input type="text" class="form-control integer-validation" name="quantity" placeholder="@lang('Type Here')..." value="1">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-dark" data-bs-dismiss="modal">@lang('Close')</button>
                            <button type="submit" class="btn btn-primary">@lang('Save')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@push('script')
<script>
    'use strict';
    (function($){

        $('.editBtn').on('click', function(){
            var modal       = $('#editModal');
            var attrArray   = $(this).data('attributes');
            modal.find('input[name=sku]').val($(this).data('sku'));
            if(attrArray != 0){
                modal.find('input[name=attr]').val(JSON.stringify(attrArray));
            }else{
                modal.find('.sku').hide();
                modal.find('input[name=attr]').remove();

            }
            modal.modal('show');
        });
    })(jQuery)

</script>
@endpush
