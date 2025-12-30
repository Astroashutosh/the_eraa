@extends('layouts.admin.app')

@section('title')
| {{ $page_title }} | Upgrade Package
@endsection
@section('style')
<style>
  .purchase-card:hover {
    /* background: #5864bd!important; */
    /* border-color: #0991d5; */
    box-shadow: 0px 0px 30px -16px #ffa117;
  }

  .article .article-header {
    height: 250px;
    position: relative;
    overflow: hidden;
  }

  .article-title {
    text-align: center;
  }

  .purchase-card:hover b {
    color: #186388;
    transform: scale(1.2);
  }

  .article-title h2 {
    font-weight: 900 !important;
    text-transform: uppercase;
    font-size: 20px;
  }

  span.txthead {
    font-size: 14px;
    font-weight: 400;
    color: #ea5455;
  }

  span.txtprice {
    font-weight: 700;
    color: #831e1e;
    font-size: 14px;
  }

  .loader177 {
    position: fixed;
    left: 0px;
    width: 100%;
    height: 100%;
    z-index: 9999;
    opacity: 1;
    text-align: center;
    top: 50%;
    font-size: 70px;
    color: #ffa117;
  }

  p.waiting {
    font-size: 15px !important;
  }

  select#country-dropdown2 {
    height: 40px;
  }
</style>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endsection
@section('content')
<section class="section">

  <div class="section-body">
    <form id="buyPackageForm" method="post" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="shipping_method" value="1">
      <div class="row  justify-content-center11">
        <div class="col-sm-12">

          <div class="card">
            <div class="card-header">
              <h4>Upgrade User Rank</h4>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-sm-12 ">
                  <div class="form-group">
                    <label>User</label>
                    <select  class="form-control form-select gateChange" required="" id='user_id' name="user_id" title="User Id Required">
                      <option value="">--Select User--</option>
                      @foreach($user as $u)
                      <option value="{{$u->id}}">{{$u->first_name}} {{$u->last_name}} ( {{$u->username}} )</option>
                      @endforeach

                    </select>
                    <p class="pay_hint text-dark"></p>

                  </div>
                </div>

                  
                <div class="col-sm-12 ">
                  <div class="form-group">
                    <label>Ranks  <b id='current_rank' style='color:green;' ></b></label>
                    <select class="form-control form-select gateChange" required="" name="rank_id" title="Rank Required">
                      <option value="">--Select Rank--</option>
                      @foreach($rank as $r)
                      <option value="{{$r->id}}">{{strtoupper($r->rank_name)}} </option>
                      @endforeach

                    </select>
                    <p class="pay_hint text-dark"></p>

                  </div>
                </div>






              </div>
          

              <div class="row article-cta justify-content-center">
                <div class='col-md-4 '>


                  <button type="submit" class="btn btn-primary btn-lg btn-block btn_action" id="formvalidate"
                    data-form="buyPackageForm">UPGRADE</button>

                  <!-- <a href="{{url('minting-package')}}" class="btn btn-sm  btn-dark">Go Back</a> -->
                  <p class="waiting" style="display: none">processing.... please wait do not press back button or refresh
                  </p>
                </div>
              </div>


            </div>
          </div>
        </div>




      </div>

    </form>
  </div>
</section>
@endsection
@section('scripts')
<script type="text/javascript">
  $(document).on('change', '.gateChange', function() {
    var pay_id = $(this).val();
    if (pay_id == 1) {
      $('.pay_hint').html("<span class='small'>By using selected package unused pin you can complete your purchase securely.</span>");
      $("input[name=transaction_pin").attr('required', true);
      $('.pin_div').show();

    } else if (pay_id == 2) {
      $('.pay_hint').html("<span class='small'>You will be redirected to razer website to complete your purchase securely.</span>");
      $("input[name=transaction_pin").removeAttr('required');
      $('.pin_div').hide();
    } else if (pay_id == 3) {
      $('.pay_hint').html("<span class='small'>Pay with cash when your order is delivered.</span>");
      $("input[name=transaction_pin").removeAttr('required');
      $('.pin_div').hide();
    } else if (pay_id == 4) {
      $('.pay_hint').html("<span class='small'>By using cash wallet pv balance you can complete your purchase securely.</span>");
      $("input[name=transaction_pin").removeAttr('required');
      $('.pin_div').hide();
    } else {
      $('.pay_hint').html('');
      $("input[name=transaction_pin").removeAttr('required');
      $('.pin_div').hide();
    }



  });

  $('#selected_user_detail').on('change','#country-dropdown2', function() {
    console.log('iiiio');
    var idCountry = this.value;
    $("#state-dropdown2").html('');
    $.ajax({
      url: "{{url('fetch-state')}}",
      type: "POST",
      data: {
        country_id: idCountry,
        _token: '{{csrf_token()}}'
      },
      dataType: 'json',
      success: function(res) {
        $('#state-dropdown2').html('<option value="">-- Select State --</option>');
        $.each(res.state, function(key, value) {
          $("#state-dropdown2").append('<option value="' + value
            .id + '">' + value.name + '</option>');
        });
      }
    });
  });





  $("#buyPackageForm").submit(function(e) {
    console.log('test');
    e.preventDefault();
    // $elm = $("body");
    // $elm.hide();
    // $elm.after('<div class="loader1"><i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i><p class="waiting" >Your transaction is in process. Please do not refresh or press back button</p></div>');
    // $('.waiting').show();

    $elm = $(".btn_action");
    $elm.hide();
    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');

    $form = $(this);
    var formData = new FormData(this);
    $.ajax({
      method: 'POST',
      url: "{{route('upgarde_user_rank_confirm')}}",
      data: formData,
      cache: false,
      contentType: false,
      processData: false,
      success: function(resp) {
        resp = JSON.parse(resp);
        // $('.waiting').hide();
        if (resp.valid == 1) {
          // window.location.href = resp.url;
          redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
        } else if (resp.valid == 2) {

          redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
        } else {
          notify(resp.msg, "error");
        }
        $(".submit-loading").remove();
        $elm.show();
        return false;
      },
      error: function(xhr) {
        // $('.waiting').hide();
        $(".submit-loading").remove();
        $elm.show();

        $.each(xhr.responseJSON.errors, function(key, value) {
          toastr.error(value);
          // $('input[name='+key+']').after("<span class='error text-danger'>"+value+"</span>");

        });
      },
    });
  });


  $('#user_id').change(function(e) {

    e.preventDefault();

    var user_id = $(this).val();
    //console.log(user_id);
    $.ajax({
      method: 'GET',
      url: "{{route('get_user_for_upgrade_rank')}}",
      data: {
        user_id: user_id
      },
      cache: false,
      success: function(resp) {
        $('#current_rank').html('(Current Rank : '+ resp+')');
      //  console.log(resp);
      },
      error: function(xhr) {
        console.log(xhr.responseJSON.errors);

      },
    });



  });
</script>


<script>
  $(document).ready(function() {
    // Initialize Select2
    $('#user_id').select2({
      placeholder: "Select User",  
      allowClear: true                 
    });
  });
</script>
@endsection