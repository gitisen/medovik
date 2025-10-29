@extends('layouts.front')

@section('content')
@includeIf('partials.global.common-header')

<!-- breadcrumb -->
{{-- @dd($vendor) --}}
<div class="vendors-single">
  <div id="carouselExampleControls" class="carousel slide " data-ride="carousel">
    <div class="carousel-inner">
      @if(isset($vendor->shop_image) || !is_null($vendor->shop_image))
        @foreach (json_decode($vendor->shop_image) as $key => $item)
          <div style="position: relative; margin-top: 16px;" class="carousel-item {{$key == 0 ? 'active' : ''}}">
            <img class="vendors-single-banner-img" src="{{filter_var($item, FILTER_VALIDATE_URL) ? $ditem : asset('assets/images/vendor/'.$item)}}">
          </div>
        @endforeach
      @endif

    </div>
      @if(isset($vendor->shop_image) || !is_null($vendor->shop_image))
        @if(count(json_decode($vendor->shop_image)) > 1 )
        <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
          <span >
              <svg class="carousel-control-prev-icon" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="26" height="39" viewBox="0 0 26 39" fill="none">
                <g filter="url(#filter0_d_8811_46373)">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M20.7274 4.58061C21.2888 5.1601 21.2888 6.09963 20.7274 6.67912L8.32721 19.4793L20.7274 32.2795C21.2888 32.859 21.2888 33.7986 20.7274 34.378C20.166 34.9575 19.2559 34.9575 18.6945 34.378L5.27781 20.5286C4.71643 19.9491 4.71643 19.0096 5.27781 18.4301L18.6945 4.58061C19.2559 4.00112 20.166 4.00112 20.7274 4.58061Z" fill="white"/>
                </g>
                <defs>
                <filter id="filter0_d_8811_46373" x="0.859375" y="0.145996" width="24.2891" height="38.6665" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                <feOffset/>
                <feGaussianBlur stdDeviation="2"/>
                <feComposite in2="hardAlpha" operator="out"/>
                <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.25 0"/>
                <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_8811_46373"/>
                <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_8811_46373" result="shape"/>
                </filter>
                </defs>
            </svg>
          </span>
          <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
          <span class="" >
            <svg class="carousel-control-next-icon" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="26" height="39" viewBox="0 0 26 39" fill="none">
                <g filter="url(#filter0_d_8811_46375)">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M5.2726 34.4194C4.71122 33.8399 4.71122 32.9004 5.2726 32.3209L17.6728 19.5207L5.27259 6.72046C4.71121 6.14097 4.71121 5.20144 5.27259 4.62195C5.83397 4.04246 6.74414 4.04246 7.30552 4.62195L20.7222 18.4714C21.2836 19.0509 21.2836 19.9904 20.7222 20.5699L7.30553 34.4194C6.74415 34.9989 5.83398 34.9989 5.2726 34.4194Z" fill="white"/>
                </g>
                <defs>
                <filter id="filter0_d_8811_46375" x="0.851562" y="0.1875" width="24.2891" height="38.6665" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                <feOffset/>
                <feGaussianBlur stdDeviation="2"/>
                <feComposite in2="hardAlpha" operator="out"/>
                <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.25 0"/>
                <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_8811_46375"/>
                <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_8811_46375" result="shape"/>
                </filter>
                </defs>
            </svg>
          </span>
          <span class="sr-only">Next</span>
        </a>
        @endif
      @endif

  </div>
</div>
<div class="main-container">
    <nav aria-label="breadcrumb " class="breadcrumb bread-nav">
        <ol class=" d-inline-flex bg-transparent p-0">
            <li class="breadcrumb-item"><a href="{{ route('front.index') }}">{{ __('Home') }}</a></li>
            <li class="breadcrumb-item" aria-current="page" ><a href="/vendors-by-rating">{{ __('Vendors') }}</a> </li>
            <li class="breadcrumb-item active" aria-current="page">{{ $vendor->shop_name }}</li>
        </ol>
    </nav>
</div>
<div class="main-container">
    <div class="vendor-store">
        <div class="vendor-store-image">
            <div class="img">
                @if(isset($vendor->photo))
                    <img  src="{{filter_var($vendor->photo, FILTER_VALIDATE_URL) ? $vendor->photo:asset('assets/images/vendor/'.$vendor->photo)}}">
{{--                    <img src="../assets/images/vendor/bakery.png" alt="">--}}
                @endif
            </div>
            <div class="vendor-store-image-desc">
                @if(isset($vendor->shop_name))
                    <p>{{$vendor->shop_name}}</p>
                    <div class="rating-wrap">
                        @php $rating= App\Models\Rating::vendorRatings($vendor->id);@endphp
                        @for ($i = 0; $i < 5; $i++)
                            @if ($i <= $rating-0.5)
                                <i class="gold-star ico"></i>
                            @else
                                <i class="fas fa-star" style="color:#D6D6D6"></i>
                            @endif
                        @endfor
                        {{$rating}}
                    </div>
                @endif
            </div>
        </div>
        <div class="vendor-store-desc">
            @if(isset($vendor->shop_details))
                <p>{{$vendor->shop_details}}</p>
            @endif
        </div>
    </div>
</div>
<!-- breadcrumb -->


                                    @php
                                        $opacity = false;
                                        if((!is_null($vendor->active_passive_satatus)
                                              && $vendor->active_passive_satatus != 1)
                                              ||(!is_null($vendor->is_vendor) && $vendor->is_vendor != 2
                                            )
                                      ){
                                            $opacity = true;
                                      }
                                    @endphp
                                    



  @if ($opacity)
     <div class="main-container">
         <div class="closed-vendor-error-message">
             <p>кондитерская временно недоступна для заказа в связи с загруженностью. Заказы будут восстановлены завтра.</p>
         </div>
     </div>
  @endif


<div class="container">
    <div class="full-row vendor-single">
        <div class="">
            <div class="">
                @if (count($vprods) > 0)
                    <div class="">
                        <div class="showing-products" id="ajaxContent">
                            @includeIf('partials.product.vendor-product-different-view')
                        </div>
                        @include('frontend.pagination.vendor')
                    </div>
                @else
                    <div class="col-lg-9">
                        {{-- @includeIf('frontend.category') --}}
                        <div class="col-lg-9">
                            <div class="card">
                                <div class="card-body">
                                    <div class="page-center">
                                        <h4 class="text-center">{{ __('No Product Found.') }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@includeIf('partials.global.common-footer')
@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
<script>
  //   let check_view = '';
  //   $(document).on('click','.check_view',function(){
  //       check_view = $(this).attr('data-shopview');
  //       filter();

  //   });


  //   // when dynamic attribute changes
  //   $(".attribute-input, #sortby, #pageby").on('change', function() {
  //     $(".ajax-loader").show();
  //     filter();
  //   });


  // function filter() {
  //   let filterlink = '';

  //   if ($("#prod_name").val() != '') {
  //     if (filterlink == '') {
  //       filterlink += '{{route('front.category', [Request::route('category'), Request::route('subcategory'), Request::route('childcategory')])}}' + '?search='+$("#prod_name").val();
  //     } else {
  //       filterlink += '&search='+$("#prod_name").val();
  //     }
  //   }



  //   $(".attribute-input").each(function() {
  //     if ($(this).is(':checked')) {

  //       if (filterlink == '') {
  //         filterlink += '{{route('front.category', [Request::route('category'), Request::route('subcategory'), Request::route('childcategory')])}}' + '?'+$(this).attr('name')+'='+$(this).val();
  //       } else {
  //         filterlink += '&'+encodeURI($(this).attr('name'))+'='+$(this).val();

  //       }
  //     }
  //   });

  //   if ($("#sortby").val() != '') {
  //     if (filterlink == '') {
  //       filterlink += '{{route('front.category', [Request::route('category'), Request::route('subcategory'), Request::route('childcategory')])}}' + '?'+$("#sortby").attr('name')+'='+$("#sortby").val();
  //     } else {
  //       filterlink += '&'+$("#sortby").attr('name')+'='+$("#sortby").val();
  //     }
  //   }


  //   if ($("#min_price").val() != '') {
  //     if (filterlink == '') {
  //       filterlink += '{{route('front.category', [Request::route('category'), Request::route('subcategory'), Request::route('childcategory')])}}' + '?'+$("#min_price").attr('name')+'='+$("#min_price").val();
  //     } else {
  //       filterlink += '&'+$("#min_price").attr('name')+'='+$("#min_price").val();
  //     }
  //   }

  //   if ($("#max_price").val() != '') {
  //     if (filterlink == '') {
  //       filterlink += '{{route('front.category', [Request::route('category'), Request::route('subcategory'), Request::route('childcategory')])}}' + '?'+$("#max_price").attr('name')+'='+$("#max_price").val();
  //     } else {
  //       filterlink += '&'+$("#max_price").attr('name')+'='+$("#max_price").val();
  //     }
  //   }


  //   if ($("#pageby").val() != '') {
  //     if (filterlink == '') {
  //       filterlink += '{{route('front.category', [Request::route('category'), Request::route('subcategory'), Request::route('childcategory')])}}' + '?'+$("#pageby").attr('name')+'='+$("#pageby").val();
  //     } else {
  //       filterlink += '&'+$("#pageby").attr('name')+'='+$("#pageby").val();
  //     }
  //   }

  //   if(check_view){

  //       filterlink+= '&view_check='+check_view;
  //   }
  //   $("#ajaxContent").load(encodeURI(filterlink), function(data) {
  //     // add query string to pagination
  //      addToPagination();
  //     $(".ajax-loader").fadeOut(1000);
  //   });
  // }

//   append parameters to pagination links
  function addToPagination() {


    // add to attributes in pagination links
    $('ul.pagination li a').each(function() {
      let url = $(this).attr('href');
      let queryString = '?' + url.split('?')[1]; // "?page=1234...."

      let urlParams = new URLSearchParams(queryString);
      let page = urlParams.get('page'); // value of 'page' parameter

      let fullUrl = '{{route('front.category', [Request::route('category'),Request::route('subcategory'),Request::route('childcategory')])}}?page='+page+'&search='+'{{urlencode(request()->input('search'))}}';

      $(".attribute-input").each(function() {
        if ($(this).is(':checked')) {
          fullUrl += '&'+encodeURI($(this).attr('name'))+'='+encodeURI($(this).val());
        }
      });

      if ($("#sortby").val() != '') {
        fullUrl += '&sort='+encodeURI($("#sortby").val());
      }

      if ($("#min_price").val() != '') {
        fullUrl += '&min='+encodeURI($("#min_price").val());
      }

      if ($("#max_price").val() != '') {
        fullUrl += '&max='+encodeURI($("#max_price").val());
      }

      if ($("#pageby").val() != '') {
        fullUrl += '&pageby='+encodeURI($("#pageby").val());
      }


      $(this).attr('href', fullUrl);
    });
  }

</script>

<script type="text/javascript">

(function($) {
		"use strict";

  $(function () {
    $("#slider-range").slider({
    range: true,
    orientation: "horizontal",
    min: {{ $gs->min_price }},
    max: {{ $gs->max_price }},
    values: [{{ isset($_GET['min']) ? $_GET['min'] : $gs->min_price }}, {{ isset($_GET['max']) ? $_GET['max'] : $gs->max_price }}],
    step: 1,

    slide: function (event, ui) {
      if (ui.values[0] == ui.values[1]) {
        return false;
      }

      $("#min_price").val(ui.values[0]);
      $("#max_price").val(ui.values[1]);
    }
    });

    $("#min_price").val($("#slider-range").slider("values", 0));
    $("#max_price").val($("#slider-range").slider("values", 1));

  });

})(jQuery);

</script>

@endsection

