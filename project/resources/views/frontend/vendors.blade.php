@extends('layouts.front')

@section('content')
    @includeIf('partials.global.common-header')
{{--    <div class="page-banner-wrapper">--}}
{{--        <img src="assets/images/Frame 25979.png" alt="">--}}
{{--    </div>--}}
    <div class="page-banner-wrapper" style="background-image: url({{ $gs->vendors_feed_banner ? asset('assets/images/'.$gs->vendors_feed_banner):asset('assets/images/noimage.png') }}); ">
    </div>
    {{-- <nav style="margin-top: 100px;" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
        <li class="breadcrumb-item"><a href="{{ route('front.index') }}">{{ __('Home') }}</a></li>
        <li class="breadcrumb-item active" aria-current="page" ></li>
    </ol>
</nav> --}}
    <nav class="container breadcrumb-holder" aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
            <li class="breadcrumb-item"><a href="{{ route('front.index') }}">{{ __('Home') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                @if(Request::path() == 'vendors-by-new')
                    {{ __('новые кондитерские') }}
                @else
                    {{ __('кондитерские') }}
                @endif
            </li>
        </ol>
    </nav>
    <div class="product-search-wrapper product-search-full-width">
        <div class="container">
            <div class="product-search-one flex-grow-1">
                <form class="search-form-main form-inline search-pill-shape candy-search-form">
                    <input type="text" class="col form-control search-field" maxlength="140"
                       name="search"
                       placeholder="{{ __('Поиск') }}">
                    <button type="submit" class="search-submit search-submit-label-text has-ico search-submit-desktop">
                        <i
                            class="search-ico ico"></i>
                        <span>{{ __('Поиск') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div> 
    <div class="container product-section ctm-vendors">
        <h2 class="container text-align-center text-align-left--mob section-title-big mb--80 mt--38 mt--18-mob mb--40-mob vendors-title text-capitalize">
            @if(Request::path() == 'vendors-by-new')
                {{ __('новые кондитерские') }}
            @else
                {{ __('кондитерские') }}
            @endif

        </h2>
        <div class="shop-wrapper vendor-3col" id="ajaxContent">
            @foreach ($arr as $vendor)
                <a href="{{ route('front.vendor', $vendor->shop_name) }}"
                    class="woocommerce-LoopProduct-link shop-container has-tag">
                    <div class="as-shop-header-bg"></div>
                    @php
                        $date_now = date('Y-m-d H:i:s');
                        $date_vendor = $vendor->created_at->format('Y-m-d H:i:s');
                    @endphp
                    @if (strtotime($date_vendor) > strtotime('-30 days'))
                        <p class="tag tag-bg-green">{{ __('New') }}</p>
                    @else
                        <div class="star-rating padding-lr-16 as-shop-header-bg">
                            <div class="rating-wrap">
                                @php $rating= App\Models\Rating::vendorRatings($vendor->id);@endphp
                                @for ($i = 0; $i < 5; $i++)
                                    @if ($i <= $rating-0.5)
                                        <i class="gold-star ico" ></i>
                                    @else
                                        <i class="fas fa-star star_rate-grey" style="color: #E7E7E7"></i>
                                    @endif
                                @endfor
                                <span class="rate-text">{{ $rating }}</span>
                            </div>
                        </div>
                    @endif

                    <div class="shop-img">
                        <img src="{{ $vendor->photo ? asset('assets/images/vendor/' . $vendor->photo) : asset('assets/images/vendor/vendor-avatar.png') }}">
                    </div>
                    {{-- <p class="shop-name">{{ $vendor->shop_name }}</p> --}}
                    <p class="shop-name">{{  mb_strlen(strip_tags($vendor->shop_name),'UTF-8') > 29 ? mb_substr(strip_tags($vendor->shop_name),0,29,'UTF-8').'...' : strip_tags($vendor->shop_name) }}</p>




                </a>
            @endforeach

                {{-- <div class="showing-products pt-30 pb-50 border-2 border-bottom border-light" id="ajaxContent">

                </div> --}}

        </div>
        @include('frontend.pagination.all_vendors')

    </div>



    @includeIf('partials.global.common-footer')
@endsection

