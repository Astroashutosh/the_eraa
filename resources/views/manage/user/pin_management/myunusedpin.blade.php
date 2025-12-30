@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')



 <section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">{{ $page_title }}</h4>
            </li>
          
            <li class="breadcrumb-item">
              <a href="">
                <i data-feather="home"></i></a>
            </li>
           
          </ul>
          <div class="section-body">
            
            <div class="row">
             
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4> My Unused Pin</h4>
                    <div class="card-header-form">
                    </div>
                  </div>
                    <div class="card-body p-2">

                

                    <div class="table-responsive1">
                      <table class="table table-bordered  table-striped1" id="example">
                        <thead>
                        <tr>
                            <th> ID</th>
                            <th>Pin</th>
                            <th>Package</th>
                            <th> Price</th>
                            <th>PV</th>
                          
                            <th>Status</th>
                            </tr>
                        </thead>
                      <tbody>
                        @if($pins->count()>0)
                          @php
                            $i=1;
                             $style='';
                            @endphp
                            @foreach($pins as $pin)
                           

                             <tr class="@if($pin->status == 1) bg-success @endif ">
                              
                                <td >
                                       {{$i++}}.
                                </td>
                                <td>                                  
                                  <span class="pin">{{$pin->pin_code}}</span>
                                  <button class="btn btn-sm" type="button" onclick="copyPin(this)">
                                    <i data-feather="copy"></i>
                                  </button>
                                  <span class="copy-message" style="display: none; color: green;">Pin copied</span>
                                </td>
                                <td>{{$pin->title}} </td>
                                <td>{{ general()->symbol.' '.$pin->price}}</td>
                               <td>{{$pin->pv}} </td>

                                <td>
                                 @if($pin->status == 1)
                                        <i class = "fa fa-check-circle" style="color: green;"></i>
                                    @else
                                       <i class = "fa fa-times-circle" style="color: red;"></i>
                                    @endif
                                </td>

                            </tr>

                             @endforeach

                                @endif
                        </tbody>
                         
                      </table>
                    </dih>

                     
                  </div>
                </div>
              </div>
            </div>
           
          </div>
        </section>
   
   <script>
    function copyPin(button) {
        
        var pinElement = button.parentNode.querySelector('.pin');
        
        var tempInput = document.createElement("input");
        
        tempInput.value = pinElement.innerText;
        
        document.body.appendChild(tempInput);
        
        tempInput.select();
        document.execCommand("copy");
        document.body.removeChild(tempInput);
        var messageElement = button.parentNode.querySelector('.copy-message');
        messageElement.style.display = "inline";
        setTimeout(function() {
            messageElement.style.display = "none";
        }, 2000);
    }
</script>

@endsection
@section('scripts')

@endsection

