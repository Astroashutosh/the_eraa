
  
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="csrf-token" content="{{ csrf_token() }}">
   
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="{{asset('public/uploads/logo/'.general()->icon)}}">

    <title>Admin @yield('title')</title>
    
    <!-- Vendors Style-->
    <link rel="stylesheet" href="{!! asset('public/css/vendors_css.css')!!}">
    <!--amcharts -->
    <link href="{!! asset('public/amcharts/lib/3/plugins/export/export.css') !!}" rel="stylesheet" type="text/css" /> 
      
    <!-- Style-->  
    <link rel="stylesheet" href="{!! asset('public/css/style.css') !!}">
    <link rel="stylesheet" href="{!! asset('public/css/skin_color.css') !!}">
    <link href="{{ asset('public/web_assets/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <link href="{{ asset('public/web_assets/toastr/toastr.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{!! asset('public/css/mycustom.css') !!}">
    <style type="text/css">
      .content-header {
    display: none;
}
     .mybtn {
    margin-right: 10px;
}

/* width */
::-webkit-scrollbar {
  width: 10px;
}

/* Track */
::-webkit-scrollbar-track {
  background: #f1f1f1; 
}
 
/* Handle */
::-webkit-scrollbar-thumb {
  background: #888; 
}

/* Handle on hover */
::-webkit-scrollbar-thumb:hover {
  background: #555; 
}

.error {
    color: red;
}


.filter_right {
    margin-top: -10px;
    margin-bottom: 20px;
}
.pagination li a {
    -webkit-box-sizing: border-box;
    box-sizing: border-box;
    display: inline-block;
    min-width: 50px;
    padding: 1rem;
    margin: 0 3px;
    text-decoration: none;
    cursor: pointer;
    color: #737373;
    border: 1px solid transparent;
    border-radius: 2px;
    text-align: center;
    padding: 0.375rem 0.75rem;
}

.buttons-html5 {
    color: #141212!important;
}

@media (max-width: 767px)
{
.main-sidebar {
    margin-top: 125px;
    padding-top: 0px;
    -webkit-transform: translate(-19.29rem, 0);
    -ms-transform: translate(-19.29rem, 0);
    -o-transform: translate(-19.29rem, 0);
    transform: translate(-19.29rem, 0);
}

.dark-skin .main-sidebar {
    background-color: #0c1a32;
    border-radius: 0px;
}
}




</style>
@yield('style')