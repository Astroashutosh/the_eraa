@extends('layouts.front.app')
@section('title', $general->web_title)

@section('content')

 <h1 class="text-center py-5">Legal Document</h1>
    <div class="container">
         
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <!-- <a href="{{ asset('public/document/88305923133536.pdf') }}" target="_blank"> -->
                            <a href="{{ url('public/document/88305923133536.pdf') }}" target="_blank">
                            <embed src="{{ asset('public/document/88305923133536.pdf') }}" type="application/pdf" width="100%" height="400px">
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <a href="{{ asset('public/document/COI Fifth Ved.pdf') }}" target="_blank">
                            <embed src="{{ asset('public/document/COI Fifth Ved.pdf') }}" type="application/pdf" width="100%" height="400px">
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <a href="{{ asset('public/document/VED img.pdf') }}" target="_blank">
                            <embed src="{{ asset('public/document/VED img.pdf') }}" type="application/pdf" width="100%" height="400px">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection