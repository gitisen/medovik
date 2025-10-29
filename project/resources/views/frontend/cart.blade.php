@extends('layouts.front')
@section('content')
@include('partials.global.common-header')
<!-- breadcrumb -->
<div class="full-row cart-page m-0 cart-page-top">
   <div class="container">
      <div class="row text-center text-white">
         <div class="col-12">
            <h3 class="mb-2 text-white">{{ __('Cart') }}</h3>
         </div>
         <div class="col-12">
            <nav aria-label="breadcrumb">
               <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
                  <li class="breadcrumb-item"><a href="{{ route('front.index') }}">{{ __('Home') }}</a></li>
                  <li class="breadcrumb-item active" aria-current="page">{{ __('Cart') }}</li>
               </ol>
            </nav>
         </div>
      </div>
   </div>
</div>
<!-- breadcrumb -->
@if (Session::has('change_prod'))

   <div class="alert alert-danger validation form-control" style="width: 500px;margin-top: 10px;">
      <p>{{ Session::get('change_prod') }}</p>
   </div>
@endif

@if (Session::has('no_prods'))

   <div class="alert alert-danger validation form-control" style="width: 500px;margin-top: 10px;">
      <p>{{ Session::get('no_prods') }}</p>
   </div>
@endif


<div class="load_cart cart-page-parent">
   @include('frontend.ajax.cart-page')
</div>
@include('partials.global.common-footer')
@endsection
