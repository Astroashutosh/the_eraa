@php
  use App\Models\Rank;
@endphp
@extends('layouts.user.app')
@section('title')
| {{ $page_title }}
@endsection
@section('content')
<style>
  .modal-body1 {
    padding: 0px;
  }
  .modal-footer1 {
    padding: 0px;
  }
</style>
<section class="section">
  <!--  <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Dashboard</h4>
            </li>           
            <li class="breadcrumb-item active">Dashboard </li>
          </ul> -->


  @if(Auth::user()->is_franchise==1)
  <div class="row">
     <div class="col-6 col-md-6 col-lg-3">
      <div class="card card-danger">
        <div class="card-header">
          <h4>Store Balance</h4>
        </div>
        <div class="card-body">
          <div class="article-image" data-background="">
            <h2 class="mb-3 font-16 text-uppercase">
            <b>{{ general()->symbol }} {{ $franchise->balance ?? 'N/A' }}</b>
             

            </h2>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-6 col-md-6 col-lg-6">
      <div class="card card-danger">
        <div class="card-header">
          <h4> Store Address</h4>
        </div>
        <div class="card-body">
          <h2 class="mb-3 font-16 text-uppercase">
            {{$franchise->store_address}}
          </h2>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-6 col-lg-6">
      <div class="card card-danger">
        <div class="card-header">
          <h4> Notes</h4>
        </div>
        <div class="card-body">
          <h2 class="mb-3 font-16 text-uppercase">
             {{$franchise->notes}}
          </h2>
        </div>
      </div>
    </div>
    
    
    <div class="col-6 col-md-12 col-lg-12">
      <div class="card card-danger">
        <div class="card-header">
          <h4> Sale Now</h4>
        </div>
        <div class="card-body">
          <h2 class="mb-3 font-16 text-uppercase">
            
            <form id="calcAmt">
              @csrf
              <!-- <span id="count">1</span> -->

              <div class="row">
                <div class="col-sm-6">
                  <label>User Id</label>
                  <input type="text" name="user_id" id="user_id" placeholder="Enter user id" class="form-control">
                  <span id="ref"></span>
                </div>
              </div>
              <div class="appending_div pt-2">
                <div class="row">
                  <div class="col-sm-4">
                    <label>Product : </label>
                      <select name="blog_linku_one[]" class="form-control" id="product-select_1" >
                        <option value="">Select Product</option>
                       @foreach($products as $product)
                        <option value="[{{ $product->id }}][{{ $product->base_price }}]" data-val="{{ $product->base_price }}" class="price-input">{{ $product->name }} &nbsp;{{ general()->symbol }}{{ $product->base_price }}</option>
                       @endforeach
                       
                      </select>
                   
                   {{--<input type="text" name="blog_linku_one[]" class="form-control"> --}}
                  </div>
                  
                  <div class="col-sm-4">
                   <label> Quantity:</label>
                   {{--<input type="text" name="" id="product_price_1" onchange="getPRICE(this.value)">--}}
                   <input type="text" name="quantity_linkn_one[]" class="form-control " id="quantity-input_1" value="1" onkeyup="totalPrice()">
                    
                 </div>
                 <div class="col-sm-4 pt-4">
                   <span class="fa fa-plus add" id="add"></span>
                   
                  </div>
                </div>
              </div>
              <div id="totalAmount">
                Total Amount: <span id="total">0</span>
              </div>
              <div class="box-footer pt-2 text-center">
                  <button type="submit" class="btn btn-info btn4" id="calc">Calculate Amount</button>
                  <button type="submit" class="btn btn-primary btn4" id="saleProd">
                   Submit
                  </button>
              </div>
              
           </form>
          </h2>
        </div>
      </div>
    </div>
   
     
   
    
  </div>
  
 @else
  
  <div class="row">



 
    <div class="col-12 col-md-6 col-lg-6">
      <div class="card card-info">
        <div class="card-header">
          <h4>Earning Wallet Balance </h4>
        </div>
        <div class="card-body">
          <div class="article-image" data-background="">
            <h2 class="mb-3 font-16 text-uppercase">
              <b> {{general()->earning_currency}} {{($user_wallet->withdrawl_wallet)}}</b>
            </h2>
          </div>
        </div>
      </div>
    </div>


     <div class="col-12 col-md-6 col-lg-6">
      <div class="card card-info">
        <div class="card-header">
          <h4>Registration Wallet Balance </h4>
        </div>
        <div class="card-body">
          <div class="article-image" data-background="">
            <h2 class="mb-3 font-16 text-uppercase">
              <b> {{general()->earning_currency}} {{($user_wallet->deposit_wallet)}}</b>
            </h2>
          </div>
        </div>
      </div>
    </div>


     <div class="col-12 col-md-6 col-lg-6">
      <div class="card card-info">
        <div class="card-header">
          <h4>Withdrawl Wallet Balance </h4>
        </div>
        <div class="card-body">
          <div class="article-image" data-background="">
            <h2 class="mb-3 font-16 text-uppercase">
              <b> {{general()->earning_currency}} {{($user_wallet->main_withdrawl_wallet)}}</b>
            </h2>
          </div>
        </div>
      </div>
    </div>



       <div class="col-12 col-md-6 col-lg-6">
      <div class="card card-info">
        <div class="card-header">
          <h4> Trip Wallet  </h4>
        </div>
        <div class="card-body">
          <div class="article-image" data-background="">
            <h2 class="mb-3 font-16 text-uppercase">
              <b> {{general()->earning_currency}} {{($user_wallet->trip_wallet)}}</b>
            </h2>
          </div>
        </div>
      </div>
    </div>
    

    
  </div>

 
  @endif
</section>
@endsection

@section('scripts')




@endsection

