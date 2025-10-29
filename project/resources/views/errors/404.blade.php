@extends('layouts.front')

@section('content')
@include('partials.global.common-header')

<!-- breadcrumb -->
<div class="container breadcrumb-holder margin-t-120">
{{--<nav aria-label="breadcrumb" class="d-flex justify-content-sm-end align-items-center h-100">--}}
{{--    <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">--}}
{{--        <li class="breadcrumb-item"><a href="index.html">Home</a></li>--}}
{{--        <li class="breadcrumb-item"><a href="#">Pages</a></li>--}}
{{--        <li class="breadcrumb-item active" aria-current="page">404</li>--}}
{{--    </ol>--}}
{{--</nav>--}}
</div>
<!-- breadcrumb -->
<section class="static-page container">
        <!--==================== Error Section Start ====================-->
        <div class="text-center">
            <img src="{{ $gs->error_banner_404 ? asset('assets/images/'.$gs->error_banner_404):asset('assets/images/noimage.png') }}" alt="">
            <h2 class="title  color-3 margin-t--48">{{ __('404 Page not found') }}</h2>
            <p class="font-size--16 color-3">{{ __('The page you are looking for dosen’t exist or another error occourd go back to home or another source') }}</p>
            <a class="btn-var--1 margin-t--24" href="{{ route('front.index') }}">{{ __('Return to home') }}</a>
        </div>

        <!--==================== Error Section Form Start ====================-->

</section>


@includeIf('partials.global.common-footer')

@endsection
