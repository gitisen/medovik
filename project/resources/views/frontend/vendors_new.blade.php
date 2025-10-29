@extends('layouts.front')

@section('content')
@includeIf('partials.global.common-header')
<div style="width:100%">
<img src="assets/images/Frame 25979.png" alt="">
</div>
<br>

<nav style="padding-left: 100px;padding-top: 50px;" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
        <li class="breadcrumb-item"><a href="{{ route('front.index') }}">{{ __('Home') }}</a></li>
        <li class="breadcrumb-item active" aria-current="page" >{{ __('Новые кондитерские') }}</li>
    </ol>
</nav>
<br>
<div style="width: 100%;display:flex;justify-content: center;"><p style="

height: 48px;

font-family: 'Nunito';
font-style: normal;
font-weight: 900;
font-size: 44px;
line-height: 48px;
text-transform: capitalize;
color: #2C0902;
    ">Новые  кондитерские</p></div>
<div class="full-row">
    <div class="container">
        <div class="row">
            <div class="col-lg-9" style="width:100%;">
                <div class="showing-products pt-30 pb-50 border-2" >
                    <div class="row row-cols-xxl-3 row-cols-md-2 row-cols-1 g-3 product-style-1 shop-list product-list e-bg-light e-title-hover-primary e-hover-image-zoom">
                        @foreach($arr as $vendor)
                        <a href="{{  route('front.vendor',$vendor->shop_name) }}" class="woocommerce-LoopProduct-link">
                            <div class="col" >
                                <div class="product type-product" style="border: 1px solid #FFDFAF;border-radius: 12px;">
                                    <div class="product-wrapper" style="border-radius: 13px">
                                        @php
                                            $date_now = date('Y-m-d H:i:s');
                                            $date_vendor=$vendor->created_at->format('Y-m-d H:i:s');
                                        @endphp
                                        @if(strtotime($date_vendor) > strtotime('-30 days'))
                                            <p style="
                                            width: 64px;
                                            background-color: green;
                                            color: white;
                                            margin-inline-start: auto;
                                            transform: rotate(48deg);
                                            font-size: xx-large;
                                            margin-top: 17px;
                                        ">{{ __('New')</p>
                                        @else
                                        <div class="rating-wrap">
                                            @php $rating= App\Models\Rating::vendorRatings($vendor->id);@endphp
                                            @for ($i = 0; $i < 5; $i++)
                                                @if ($i <= $rating-0.5)
                                                    <i class="fas fa-star" style="color:gold"></i>
                                                @else
                                                    <i class="fas fa-star" style="color:grey"></i>
                                                @endif
                                            @endfor
                                            {{$rating}}
                                        </div>
                                    @endif
                                        <div class="product-info" style="width: 100%;">
                                            <div style="width: 100%;height:100px;background: #FFEFD7;" class="">
                                                <div style="justify-content: center;display: flex;">
                                                   <img style="width:120px;height:120px;margin: 50px;border-radius: 50%;" src="{{filter_var($vendor->photo, FILTER_VALIDATE_URL) ? $vendor->photo:asset('assets/images/vendor/'.$vendor->photo)}}">
                                                </div>
                                            </div>
                                            <div style="width: 100%;height:150px; display:flex;align-items:end;justify-content: center;">
                                                <p style="
                                                height: 24px;
                                                font-family: 'Nunito';
                                                font-style: normal;
                                                font-weight: 700;
                                                font-size: 16px;
                                                line-height: 24px;
                                                color: #2C0902;
                                                ">{{ $vendor->shop_name }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </a>
                        @endforeach
                        <div class="col-lg-9">
                            <div class="showing-products pt-30 pb-50 border-2 border-bottom border-light" id="ajaxContent">

                            </div>
                            @include('frontend.pagination.all_vendors')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    {{-- @foreach($vendors as $vendor)
        <tr>
            <td>{{ $vendor->id }}</td>
            <td>{{ $vendor->name }}</td>
            <td>{{ $vendor->shop_name }}</td>
        </tr>
    @endforeach --}}




@includeIf('partials.global.common-footer')
@endsection
