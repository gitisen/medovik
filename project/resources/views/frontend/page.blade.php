@extends('layouts.front')
@section('body_class'){{\Route::current()->slug}}@stop
@section('content')
@include('partials.global.common-header')



{{--<div class="page-banner-wrapper"  style="background-image: url({{ $gs->breadcrumb_banner ? asset('assets/images/'.$gs->breadcrumb_banner):asset('assets/images/noimage.png') }}); background-position: center center; background-size: cover;">--}}

<!-- breadcrumb -->
<div class="container breadcrumb-holder margin-t-120">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
            <li class="breadcrumb-item"><a href="{{ route('front.index') }}">{{ __('Home') }}</a></li>

            <li class="breadcrumb-item active" aria-current="page">{{ $page->title }}</li>
        </ol>
    </nav>
</div>
<!-- breadcrumb -->

<section class="static-page container">

<!-- title -->
    <h2 class="container text-align-center text-align-left--mob section-title-big mb--80 mt--38 mt--18-mob mb--40-mob" >
        {{ $page->title }}
    </h2>
<!-- title -->

<!-- subtitle -->
        {{-- <h3 class="static-sub-header container">Предмет</h3> --}}
<!-- subtitle -->

<!-- content -->
    <div class="col-50 other-pages-container-item">
        {!! clean($page->details , array('Attr.EnableID' => true)) !!}
    </div>
    <div class="cols-holder col-gap-60 other-pages-container">


{{--        <div class="col-50 other-pages-container-item">--}}
{{--            <img class="gen-img" height="557" width="602" class="sm-mb-30" src="{{ $page->photo ? asset('assets/images/pages/'.$page->photo) : 'Image not found!'}}" alt="Image not found!">--}}
{{--        </div>--}}
    </div>
 <!-- content -->

</section>







@includeIf('partials.global.common-footer')

@endsection
