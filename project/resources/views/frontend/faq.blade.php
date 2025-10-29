@extends('layouts.front')
@section('content')
@include('partials.global.common-header')

<!-- breadcrumb -->
<div class="container breadcrumb-holder margin-t-120">
   <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
         <li class="breadcrumb-item"><a href="{{ route('front.index') }}">{{ __('Home') }}</a></li>
         <li class="breadcrumb-item active" aria-current="page">{{ __('Faq') }}</li>
      </ol>
   </nav>
</div>
<!-- breadcrumb -->

<section class="static-page container">
   <!-- title -->
   <h2 class="container text-align-center text-align-left--mob section-title-big mb--80 mt--38 mt--18-mob mb--40-mob" >
  {{ __('Faq') }}
  </h2>
<!-- title -->

<div class="container faq-container">
   @foreach($faqs as $faq)
   <div class="simple-collaps ">
      <span class="accordion text-secondary d-block {{$loop->first ? 'active' : ''}}">{{ $faq->title }}</span>
      <div class="panel" style="{{$loop->first ? 'max-height: 330px;' : ''}}">
         {!! clean($faq->details , array('Attr.EnableID' => true)) !!}
      </div>
   </div>
   @endforeach
</div>
</section>





@include('partials.global.common-footer')
@endsection
@section('script')
@endsection
