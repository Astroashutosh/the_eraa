@extends('layouts.front.app')
@section('title') |Services @endsection
@section('content')




<style>
  p {
    color: #7a7a7a;
    margin-bottom: 4px;
    text-align: left;
    margin-left: 8px;
    font-size: 13px;
  }

  section {
    padding: 54px 0;
    position: relative;
  }

  b,
  strong {
    font-weight: bolder;
    font-size: 24px;
  }

  @media screen and (max-width:500px) {
    section {
      padding: 0px 0;
      position: relative;
    }

    .heading {
      text-align: center !important;
      padding-top: 36px;
      font-size: 16px;
    }

    .pb-5,
    .py-5 {
      padding-bottom: 1rem !important;
    }
  }

  .zoom:hover {
    transform: scale(1.1);
    transition: transform .7s;

  }

  .zoom:out {
    transform: scale(1.0);
    transition: transform .7s;
  }

  .zoom {
    cursor: pointer;
  }

  .blue_light_bg {
    height: 120px;
    padding: 5px 0px;
  }

  .card-img-top {
    height: 200px;
  }
</style>




{{-- <div class="hero-section section-bg py-4">
  <div class="container">
    <ul class="breadcrumb">
      <li><a href="{{url('/')}}">Home</a></li>
      <li>Service Portal</li>
    </ul>
  </div>
</div>--}}
<div class="contact-section padding-bottom padding-top oh position-relative">




  @if($services->count()==0)

  <section class="mt-5" data-z-index="1" data-parallax="scroll">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12">
          <div class="text-center">
            <h1 class="animation animated fadeInUp text-purple" data-animation="fadeInUp" data-animation-delay="1.1s"
              style="animation-delay: 1.1s; opacity: 1;"> Comming soon...</h1>

          </div>
        </div>

      </div>
    </div>


  </section>

  @else


  <div class="container">
    <div class="row justify-content-between align-items-center">
      <div class="col-lg-12">
        <div class="section-header mb-low left1-style">
          <h3 class="title">Our Service Portal</h3>
          <p class="text-center" style="font-size:16px;">we are proud of our great team. He is one of the most motivated
            and enthusiastic people we have, and is always ready and willing to help out where needed. </p>
        </div>

      </div>

    </div>
  </div>


  <section>

    <div class="container">

      <div class="row">

        <div class="col-lg-12">

        <div class="row add_more">
    @if($services->count() > 0)
        @foreach($services as $ads)
            @if($ads->status == 'approve')
                <div class="col-md-12 col-lg-3 mb-4 mb-lg-0 pb-5">
                    <div class="card text-black shadow zoom">
                        @php
                            $images = json_decode($ads->image, true);
                            $mainImage = is_array($images) && count($images) > 0 ? $images[0] : '';
                            $carouselImages = is_array($images) ? array_slice($images, 1) : [];
                        @endphp
                        <img src="{{ asset('public/uploads/ads/'.$mainImage) }}" class="card-img-top" alt="Main Image" />
                        <div class="row mt-3">
                            <div class="col-sm-12">
                                @if(!empty($carouselImages))
                                <div class=" owl-carousel owl-theme">
                                    @foreach($carouselImages as $index => $image)
                                        <div class="item">
                                            <img src="{{ asset('public/uploads/ads/'.$image) }}" alt="Image {{ $index + 2 }}" width="100%" height="50px"/>
                                        </div>
                                    @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="">
                            <div class="text-center mt-1 pb-2">
                                <h6 class="text-primary mb-1 pt-3" style="text-align: left; margin-left: 8px;">
                                    {{ $ads->company_name }}
                                </h6>
                                <p>Id: #{{ $ads->id }}</p>
                                <p>Email: {{ $ads->email }}</p>
                                <p>Contact No.: {{ $ads->contact }}</p>
                                <p>Address: {{ $ads->address }} </p>
                                <p>Category: {{ $ads->category }} </p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    @endif
</div>

          <div class="row pt-1 loadmore">
            <div class="col-12 d-flex justify-content-center  mb-4 mb-lg-0 pb-3">
              @if($services->count()>=10)
              <button class="btn btn-default nav_item justify-content-center" id="load_more"
                data-start="{{count($advertisements)}}">Load More</button>

              <input type="hidden" id="row" value="0">
              <input type="hidden" id="postCount" value="<?php echo $post_count; ?>">

              @endif

            </div>


          </div>



        </div>
      </div>

    </div>

  </section>







  @endif
</div>
@endsection
@section('scripts')

<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script> -->
<script>
   $(document).ready(function(){
    $('#load_more').click(function(){ 

      var row = Number($('#row').val());
      var count = Number($('#postCount').val());
      var limit = 10;
      row = row + limit;
      $('#row').val(row);
     
        $elm=$(this);
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $.ajax({
        type: 'POST',
        url: "{{route('show.next.ads')}}",
        data:{row:row,_token:"<?=csrf_token()?>"},
        success: function(resp) {
          var rowCount = row + limit;
      
          resp=JSON.parse(resp);
          $(".add_more").append(resp.html);
          if(rowCount >= count){
           // $elm.show();
           $('.loadmore').hide();
          }else{
            $elm.show();
          }
          $(".submit-loading").remove();
          
          return false;
        },
      });
    });

    });
</script>



<script>
 $(document).ready(function () {
  $('.owl-carousel').each(function () {
        var owl = $(this);

    owl.owlCarousel({
        margin: 10,
        nav: true,
        loop: true,
        autoplay: true,
        autoplayHoverPause: false,
        responsive: {
            0: {
                items: 1
            },
            600: {
                items: 2
            },
            1000: {
                items: 3
            }
        }
    });

    owl.on('click', '.owl-item img', function (e) {
            e.preventDefault();
            
            // Get the source of the clicked image
            var clickedImageSrc = $(this).attr('src');
            
            // Set the clicked image as the main image within the same card
            owl.closest('.card').find('.card-img-top').attr('src', clickedImageSrc);
        });
    });
});
</script>




@endsection