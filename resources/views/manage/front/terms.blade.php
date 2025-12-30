@extends('layouts.front.app')
@section('title') {{$general->web_title}}@endsection
@section('content')


<div class="main-page-wrapper">

      <div class="page-title  page-title-default title-size-small title-design-centered color-scheme-dark" style="text-align:center;padding:2px;">
            <div class="container">
                  <h1 class="entry-title title">
                        Terms &#038; Conditions </h1>


            </div>
      </div>

      <!-- MAIN CONTENT AREA -->
      <div class="container">
            <div class="row content-layout-wrapper align-items-start">

                  <div class="site-content col-lg-12 col-12 col-md-12" role="main">

                        <article id="post-9538" class="post-9538 page type-page status-publish hentry">

                              <div class="entry-content">

                                    {!! general()->terms !!}
                              </div>


                        </article><!-- #post -->



                  </div><!-- .site-content -->



            </div><!-- .main-page-wrapper -->
      </div> <!-- end row -->
</div> <!-- end container -->


@endsection