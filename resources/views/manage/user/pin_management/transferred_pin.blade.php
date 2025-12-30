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
                    <h4> Transferred Pin</h4>
                    <div class="card-header-form">
                         
                   
                    </div>
                  </div>
                    <div class="card-body p-2">

                

                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example">
                        <thead>
                               <tr>
                                <th align="center">Sr.no.</th>
                                <th  class="">Pin</th>
                                 <th  class="">Package</th>
                                <th> Price</th>
                                <th> PV</th>
                                <th  class="">Transferred By</th>
                                <th  class="">Transferred To</th>
                                <th  class="">Transfer Date</th>
                                <th  class="">Used</th>
                            </tr>
                            </thead>
                      <tbody>
                        @if($pins->count()>0)
                            @php
                            $i=1
                            @endphp
                            @foreach($pins as $pin)
                               <tr class="@if($pin->status == 1) bg-success  @endif " >
                                    <td align="center">
                                      {{$i++}}.
                                    </td>
                                    <td>{{$pin->pin_code}}</td>
                                    <td>{{$pin->title}}</td>
                                    <td>{{ $general->symbol.' '.$pin->price}}</td>
                                    <td>{{$pin->pv}}</td>
                                    <td>
                                    @if($pin->allot_by !='')
                                      {{getUserName($pin->allot_by)}}
                                    @endif
                                    </td>
                                    <td>
                                    @if($pin->allot_to !='')
                                      {{getUserName($pin->allot_to)}}
                                    @endif
                                    </td>

                                   <td>{{dateFormat($pin->updated_at)}}</td>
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
                    </div>

                     
                  </div>
                </div>
              </div>
            </div>
           
          </div>
        </section>
   
   

@endsection
@section('scripts')

@endsection