<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>{{$page_title}}</title>
  </head>
  <body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="section-header left-style mt-5">
                    <h3 class="title"></h3>
                    
                </div>
                <div class="card mt-5 bg-success">
                    <div class="card-header">
                        @if ($message = Session::get('error'))
                        <div class="alert alert-danger alert-block">
                            <strong>{{ $message }}</strong>
                        </div>
                        @endif
                        @if (session('success'))
                        <div class="alert alert-success">
                            {!! session('success') !!}
                        </div>
                        @endif
                        <h6 class="title text-center text-white"></h6>
                        <div class="card-body">
                            <h5 class="text-white">Payment Successfully </h5>
                            <h6 class="text-white">Transaction Id : {{$transactionId}}</h6>
                            <h6 class="text-white">Provider ReferenceId : {{$providerReferenceId}}</h6>
                            <a href="{{url('product')}}" style="color:#fff;">Continue to shopping</a>
                            
                        </div>
                            
                    </div>
                </div>
                    
            </div>
        </div>
    </div>

   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  </body>
</html>