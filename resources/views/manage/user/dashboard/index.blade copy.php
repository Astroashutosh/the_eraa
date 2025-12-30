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
                    <select name="blog_linku_one[]" class="form-control" id="product-select_1">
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

 {{--<div class="row ">
    <h1 class="d-flex justify-content-center fs-4 text-white fw-bold"> Username : {{Auth::user()->username}} <span id='validator_status' style='font-size:0.7rem; color:yellow;'>@if(Auth::user()->validator_status==1) (Validator) @endif</span> </h1>
  </div>--}}

  <div class="row">
    <span class="float-left span">
      My Referral Links
    </span>

  
    <div class="col-12 col-md-12 col-lg-12">
      <p class="clearfix">

        <span class="float-right text-muted">
          <div class="input-group mb-3">
            <input type="text" class="form-control" value="{{my_referral_link()}}">
    <span class="input-group-text" id="basic-addon2"><b> <a href="javascript:void(0)" class="copyclipboard0"
          onclick="getClipboard('copyclipboard0')" data-bs-toggle="tooltip" data-placement="top"
          title="Copy referral link" data-clipboard-text="{{my_referral_link()}}"
          style="display: inherit;font-size: 10px">
          <i data-feather="copy"></i></a></b>
    </span>
  </div>
  </span>
  </p>
  </div>



   {{-- <div class="col-12 col-md-6 col-lg-6">

      <p class="clearfix">

        <span class="float-right text-muted">
          <div class="input-group mb-3">
            <input type="text" class="form-control" value="{{my_referral_link_left()}}">
  <span class="input-group-text" id="basic-addon2"><b> <a href="javascript:void(0)" class="copyclipboard1"
        onclick="getClipboard('copyclipboard1')" data-bs-toggle="tooltip" data-placement="top"
        title="Copy referral link" data-clipboard-text="{{my_referral_link_left()}}"
        style="display: inherit;font-size: 10px">
        <i data-feather="copy"></i></a></b>
  </span>
  </div>
  </span>
  </p>

  </div>
    <div class="col-12 col-md-6 col-lg-6">

      <p class="clearfix">

        <span class="float-right text-muted">
          <div class="input-group mb-3">
            <input type="text" class="form-control" value="{{my_referral_link_right()}}">
  <span class="input-group-text" id="basic-addon2"><b> <a href="javascript:void(0)" class="copyclipboard1"
        onclick="getClipboard('copyclipboard1')" data-bs-toggle="tooltip" data-placement="top"
        title="Copy referral link" data-clipboard-text="{{my_referral_link_right()}}"
        style="display: inherit;font-size: 10px">
        <i data-feather="copy"></i></a></b>
  </span>
  </div>
  </span>
  </p>

  </div>
 --}}

 
  </div>
  <div class="row">



<!--User detail-->
 <div class="col-12 col-md-6 col-lg-6">
  <div class="card card-danger">
    <div class="card-body d-flex justify-content-between align-items-center">
      
      <!-- Left side: user info -->
      <div class="article-image" data-background="">
        <span class="pb-6"><strong>First Name:</strong> {{ Auth::user()->first_name }}</span><br>
        <span class="pb-6"><strong>UserId:</strong> {{ Auth::user()->username }}</span><br>
        <span class="pb-6"><strong>Email:</strong> {{ Auth::user()->email }}</span><br>
        <span class="pb-6"><strong>Registration Date:</strong> {{ Auth::user()->created_at->format('d-m-Y') }}</span><br>
      </div>

      <!-- Right side: rank label -->
      <div class="text-center ms-3">
        <a  href="{{route('rankand_reward')}}"   style='color:white;' class="badge bg-primary p-3 fs-6 text-uppercase">
          
          RANK : {{\App\Models\RoyaltyPlan::find(Auth::user()->rank_id)->rank??'N/A'}}
   </a>
      </div>

    </div>
  </div>
</div>




  <!-- Capping start-->
    <div class="col-12 col-md-6 col-lg-6">
      <div class="card card-danger">
        <div class="card-header">
          <h4>Total Directs</h4>
        </div>
        <div class="card-body ">
          <div class="article-image" data-background="">
            <h2 class="mb-3 font-16 text-uppercase">
              <!-- <b>{{ general()->earning_currency }} {{ $binary->left_total_bv ?? 0 }}</b> -->
              <b>{{$referrals_count}}</b>


            </h2>
          </div>
        </div>
      </div>
    </div>


    <!-- Left team -->
    <div class="col-12 col-md-6 col-lg-6">
      <div class="card card-danger">
        <div class="card-header">
          <h4>Left Team</h4>
        </div>
        <div class="card-body">
          <div class="article-image" data-background="">
            <h2 class="mb-3 font-16 text-uppercase">
              <!-- <b>{{ general()->earning_currency }} {{ $binary->left_total_bv ?? 0 }}</b> -->
              <b> {{ Auth::user()->left_team  }}</b>


            </h2>
          </div>
        </div>
      </div>
    </div>


    <!-- Right team -->
    <div class="col-12 col-md-6 col-lg-6">
      <div class="card card-danger">
        <div class="card-header">
          <h4>Right Team</h4>
        </div>
        <div class="card-body">
          <div class="article-image" data-background="">
            <h2 class="mb-3 font-16 text-uppercase">
              <b> {{ Auth::user()->right_team  }} </b>

            </h2>
          </div>
        </div>
      </div>
    </div>

{{--

    <div class="col-12 col-md-6 col-lg-6">
      <div class="card card-danger">
        <div class="card-header">
          <h4>Left Business</h4>
        </div>
        <div class="card-body">
          <div class="article-image" data-background="">
            <h2 class="mb-3 font-16 text-uppercase">
              <b>{{ general()->earning_currency }} {{ $binary->left_total_bv ?? 0 }}</b>

            </h2>
          </div>
        </div>
      </div>
    </div>




    <div class="col-12 col-md-6 col-lg-6">
      <div class="card card-danger">
        <div class="card-header">
          <h4>Right Business</h4>
        </div>
        <div class="card-body">
          <div class="article-image" data-background="">
            <h2 class="mb-3 font-16 text-uppercase">
              <b>{{ general()->earning_currency }} {{ $binary->right_total_bv ?? 0 }}</b>

            </h2>
          </div>
        </div>
      </div>
    </div>

--}}
    <div class="col-12 col-md-6 col-lg-6">
      <div class="card card-danger">
        <div class="card-header">
          <h4>Direct Income</h4>
        </div>
        <div class="card-body">
          <div class="article-image" data-background="">
            <h2 class="mb-3 font-16 text-uppercase">
              <b>{{ general()->earning_currency }} {{ $user_wallet->referral_wallet ?? 0 }}</b>

            </h2>
          </div>
        </div>
      </div>
    </div>

       <div class="col-12 col-md-6 col-lg-6">
      <div class="card card-danger">
        <div class="card-header">
          <h4>Level Income</h4>
        </div>
        <div class="card-body">
          <div class="article-image" data-background="">
            <h2 class="mb-3 font-16 text-uppercase">
              <b>{{ general()->earning_currency }} {{ $user_wallet->level_wallet ?? 0 }}</b>

            </h2>
          </div>
        </div>
      </div>
    </div>
 
<!--milestone bonus  start   -->

 


    <div class="col-12 col-md-6 col-lg-6">
      <div class="card card-info">
        <div class="card-header">
          <h4>Binary Income </h4>
        </div>
        <div class="card-body">
          <div class="article-image" data-background="">
            <h2 class="mb-3 font-16 text-uppercase">
              <b> {{general()->earning_currency}} {{ $user_wallet->matching_wallet ?? 0 }}</b>
            </h2>
          </div>
        </div>
      </div>
    </div>
    
     {{--
    <div class="col-12 col-md-6 col-lg-6">
      <div class="card card-info">
        <div class="card-header">
          <h4>Royalty Bonus </h4>
        </div>
        <div class="card-body">
          <h2 class="mb-3 font-16"><span class="text-success1 text-uppercase">
              <b> {{general()->earning_currency}} {{ $user_wallet->royalty_wallet ?? 0 }}</b></span></h2>
        </div>
      </div>
    </div>


   
    <div class="col-12 col-md-6 col-lg-6">
      <div class="card card-primary">
        <div class="card-header">
          <h4>Cumulative Points </h4>
        </div>
        <div class="card-body">
          <h2 class="mb-3 font-16"><span class="text-success1 text-uppercase">
              <b>    {{$this_user->team_business}}</b></span></h2>
  </div>
  </div>
  </div>
  --}}

  <div class="col-12 col-md-6 col-lg-6">
    <div class="card card-info">
      <div class="card-header">
        <h4>Autopool Income </h4>
      </div>
      <div class="card-body">
        <div class="article-image" data-background="">
          <h2 class="mb-3 font-16 text-uppercase d-flex justify-content-between align-items-center">
            <b>{{ general()->symbol }}   {{$autopool_income}}</b>
            {{-- <button class="btn btn-warning btn_action" id="claimBonus">Claim Bonus</button>--}}
          </h2>
        </div>
      </div>
    </div>
  </div>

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
        <h4>Deposit Wallet Balance </h4>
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

  {{--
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
        <h4> Trip Wallet </h4>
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



     <div class="col-12 col-md-6 col-lg-3">
                <div class="card card-primary ">
                  <div class="card-header">
                    <h4> Personal Bonus</h4>
                  </div>
                  <div class="card-body">
                   <div class="article-image" data-background="">
                    <h2 class="mb-3 font-16 text-uppercase"><span class="text-success1 text-uppercase">
                        <b> {{general()->earning_currency}} {{($referral_income)}}</b></span></h2>
  </div>
  </div>
  </div>
  </div>

  <div class="col-12 col-md-6 col-lg-3">
    <div class="card card-success">
      <div class="card-header">
        <h4>Group Pairing Bonus </h4>
      </div>
      <div class="card-body">
        <div class="article-image" data-background="">
          <h2 class="mb-3 font-16 text-uppercase">
            <b> {{general()->earning_currency}} {{($binary_income)}}</b>
          </h2>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-6 col-lg-3">
    <div class="card card-danger">
      <div class="card-header">
        <h4>Leadership Bonus </h4>
      </div>
      <div class="card-body">
        <div class="article-image" data-background="">
          <h2 class="mb-3 font-16 text-uppercase">
            <b> {{general()->earning_currency}} {{($leadership_bonus)}}</b>
          </h2>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-6 col-lg-3">
    <div class="card card-info">
      <div class="card-header">
        <h4>Personal PV </h4>
      </div>
      <div class="card-body">
        <h2 class="mb-3 font-16"><span class="text-success1 text-uppercase">
            <b> {{$personal_pv}}</b></span></h2>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-6 col-lg-3">
    <div class="card card-primary">
      <div class="card-header">
        <h4>Group PV </h4>
      </div>
      <div class="card-body">
        <h2 class="mb-3 font-16"><span class="text-success1 text-uppercase">
            <b> {{$group_pv}}</b></span></h2>
      </div>
    </div>
  </div>


  <div class="col-12 col-md-6 col-lg-3">
    <div class="card card-primary">
      <div class="card-header">
        <h4>Total Left PV </h4>
      </div>
      <div class="card-body">
        <h2 class="mb-3 font-16"><span class="text-success1 text-uppercase">
            <b> {{$binary->left_total_pv}}</b></span></h2>
      </div>
    </div>
  </div>


  <div class="col-12 col-md-6 col-lg-3">
    <div class="card card-primary">
      <div class="card-header">
        <h4>Total Right PV </h4>
      </div>
      <div class="card-body">
        <h2 class="mb-3 font-16"><span class="text-success1 text-uppercase">
            <b> {{$binary->right_total_pv}}</b></span></h2>
      </div>
    </div>
  </div>


  <div class="col-12 col-md-6 col-lg-3">
    <div class="card card-success">
      <div class="card-header">
        <h4>Cash Wallet </h4>
      </div>
      <div class="card-body">
        <div class="article-image" data-background="">
          <h2 class="mb-3 font-16 text-uppercase">
            <b>PV {{ $user_wallet->cash_balance ?? 'N/A' }}</b>

          </h2>
          <a href="{{url('recharge-wallet')}}" class="btn btn-primary btn-sm"> Top-up wallet</a>
        </div>
      </div>
    </div>
  </div>



  <div class="col-12 col-md-6 col-lg-3">
    <div class="card card-danger">
      <div class="card-header">
        <h4> Activated Package </h4>
      </div>
      <div class="card-body">
        <h2 class="mb-3 font-16 text-uppercase "><span class="text-success1 text-uppercase">{{myCurrentPackage(Auth::id())}}</span></h2>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-6 col-lg-3">
    <div class="card card-info">
      <div class="card-header">
        <h4> Current Rank </h4>
      </div>
      <div class="card-body">
        <h2 class="mb-3 font-16 text-uppercase "><span class="text-success1 text-uppercase">{{myCurrentRank()}}</span></h2>
      </div>
    </div>
  </div>

  --}}


  </div>

  <div class="row">
    <div class="col-md-12 col-lg-12 col-xl-12">
      <div class="card">
        <div class="card-header">
          <h4>Latest Transactions</h4>
        </div>
        <div class="card-body">
          <div class="tableBody" id="client-details">
            <div class="table-responsive">
              <table class="table table-hover dashboard-task-infos">
                <thead>
                  <tr>
                    <th>Transaction Id</th>
                    <th>Amount</th>
                    <th>Description</th>
                  </tr>
                </thead>
                <tbody>
                  @if($trans->count()>0)
                  @foreach($trans as $trs)
                  <tr>
                    <td>
                      <a href="" class="hover-primary " style="color: orange;">
                        {{$trs->trans_id}}
                      </a>
                    </td>
                    <td> @if($trs->amount>0) {{priceFormat($trs->amount)}} @else - @endif</td>
                    <td><span class="label label-success"> {{$trs->description}}</span></td>
                  </tr>
                  @endforeach
                  @endif
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    {{--
    <div class="col-md-6 col-lg-6 col-xl-6">
      <div class="card">
        <div class="card-header">
          <h4>Last Login Activities</h4>
        </div>
        <div class="card-body">
          <div class="tableBody" id="client-details">
            <div class="table-responsive">
              <table class="table table-hover dashboard-task-infos">
                <thead>
                  <tr>
                    <th>IP</th>
                    <th>Browser</th>
                    <th>Device</th>
                    <th>OS</th>
                    <th>Datetime</th>
                  </tr>
                </thead>
                <tbody>
                  @if($logs->count()>0)
                  @foreach($logs as $log)
                  <tr>
                    <td>{{$log->ip}}</td>
    <td>{{$log->browser}}</td>
    <td>{{$log->device}}</td>
    <td>{{$log->os}}</td>
    <td>{{$log->created_at}}</td>
    </tr>
    @endforeach
    @endif
    </tbody>
    </table>
  </div>
  </div>
  </div>
  </div>
  </div>
  --}}

  </div>
  @endif
</section>
@endsection

@section('scripts')

<script type="text/javascript">
  // function getPRICE(tt,amt){
  //  // var startIndex = tt.indexOf("[") + 2;
  //  // var endIndex = tt.indexOf("]");
  //  // var value = tt.substring(startIndex, endIndex);
  //  // alert(value);
  //  // var price_input = $('option:selected',this).attr('data-val');
  //  // var price_input = $(this).val();
  //  // alert(price_input);
  //   var str = tt;
  //   var value = str.split('][')[1]; 
  //   value = value.substring(0, value.length - 1);
  //   alert(value);
  //   var total = $('#total').text();

  //   totAMT = parseFloat(total) + parseFloat(value);       
  //   $('#total').text(totAMT);

  // }


  function totalPrice() {


    // $('[id^="product_price_"]').each(function () {
    //     var price = parseFloat($(this).val());
    //     var quantity = parseFloat($('#quantity-input_' + $(this).attr('id').split('_')[1]).val());
    //     totalAmount = price * quantity;
    //     totAMT = parseFloat(total) + parseFloat(totalAmount); 

    //     $('#total').text(totAMT);
    // });     

    var count = $('#count').text();
    for (var i = 1; i <= count; i++) {

      $(document).on('change', '#product-select_' + i, function() {
        var price_input = $('option:selected', this).attr('data-val');
        $('#product_price').val(price_input);
        totalPrice();
      });


      var price_input = $('#product_price_' + i).val();
      var qty = $('#quantity-input_' + i).val();
      totalAmount = price_input * qty;
      var total = $('#total').text();
      totAMT = parseFloat(total) + parseFloat(totalAmount);

      //$('#total').text(totAMT);
    }

  }

  $(document).ready(function() {

    var i = 2;

    totalPrice();

    //  $('.appending_div').on('change','#product-select1',function() {
    //      $('#product-select1').each(function(){
    //       var price_input1 = $('option:selected',this).attr('data-val');
    //     $('#product_price1').val(price_input1);
    //   });


    //    totalPrice();         
    // });
    $('.appending_div').on('change', '[id^="product-select1_"]', function() {
      var currentId = $(this).attr('id');
      var price_input1 = $('option:selected', this).attr('data-val');
      $('#product_price1_' + currentId.split('_')[1]).val(price_input1);
      totalPrice();
    });





    $(document).on('keyup', '#user_id', function() {
      var user_id = $('#user_id').val();
      var token = "{{csrf_token()}}";
      // var postion = $('#position').val();
      //$('input[name=user_id]').val('');
      $.ajax({
        type: "POST",
        url: "{{route('get.user.id')}}",
        data: {
          'user_id': user_id,
          '_token': token
        },
        success: function(data) {
          $("#ref").html(data);
          var resp = JSON.parse(data);
          if (resp.valid == 1) {
            //$('input[name=user_id]').val(resp.usrname);
            $('#ref').html('<div>' + resp.msg + '</div><div class="text-success">Name: ' + resp.uname + '<br>Email: ' + resp.email + '<br>Phone No: ' + resp.phone_no + '</div>');
          } else {
            $('#ref').html(resp.msg);
          }

        }
      });
    });
    $("#calcAmt").submit(function(e) {
      e.preventDefault();

      $elm = $(".btn4");
      $elm.hide();
      $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
      $form = $(this).serialize();
      var formData = new FormData(this);
      if ($(document.activeElement).attr('id') === 'calc') {
        $.ajax({
          method: 'POST',
          url: "{{route('get.product.price')}}",
          data: formData,
          cache: false,
          contentType: false,
          processData: false,
          success: function(resp) {
            resp = JSON.parse(resp);
            if (resp.valid == 1) {
              $('#total').text(resp.price);
              //$('input[name=total_amount]').val(resp.price);
            } else {
              $('#error').html(resp.msg);
            }
            $(".submit-loading").remove();
            $elm.show();
            return false;
          },
          error: function(xhr) {
            $(".submit-loading").remove();
            $elm.show();
            // $('.error-msg').show();
            $('#error').html('');
            $('.error').html('');
            $.each(xhr.responseJSON.errors, function(key, value) {

              if (key == 'agree_terms') {
                $('#error_terms').html("<br><span class='error text-danger'>" + value + "</span>");
              } else {
                $('input[name=' + key + ']').after("<span class='error text-danger'>" + value + "</span>");
              }
            });
          },
        });
      } else if ($(document.activeElement).attr('id') === 'saleProd') {

        $.ajax({
          type: "POST",
          url: "{{ route('sale.product') }}",
          data: formData,
          cache: false,
          contentType: false,
          processData: false,
          success: function(resp) {
            resp = JSON.parse(resp);
            if (resp.valid == 1) {
              //window.location.href=resp.url;
              //console.log(resp);
              redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
            } else {
              //$('#error').html(resp.msg);
              notify(resp.msg, "error");
            }

          },
          error: function(xhr, status, error) {
            $(".submit-loading").remove();
            $elm.show();
            // $('.error-msg').show();
            $('#error').html('');
            $('.error').html('');
            $.each(xhr.responseJSON.errors, function(key, value) {

              if (key == 'agree_terms') {
                $('#error_terms').html("<br><span class='error text-danger'>" + value + "</span>");
              } else {
                $('input[name=' + key + ']').after("<span class='error text-danger'>" + value + "</span>");
              }
            });
          }
        });
      }


    });

  });
</script>


 

@endsection