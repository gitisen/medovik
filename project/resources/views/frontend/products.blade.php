@extends('layouts.front')
@section('content')
@includeIf('partials.global.common-header')
<!-- breadcrumb -->
<div class="page-banner-wrapper" style="background-image: url({{ $gs->breadcrumb_banner ? asset('assets/images/'.$gs->breadcrumb_banner):asset('assets/images/noimage.png') }}); background-position: center center; background-size: cover;">
{{--   <div class="container">--}}
{{--      <div class="row text-center text-white">--}}
{{--         <div class="col-12">--}}
{{--            <h3 class="mb-2 text-white">{{ __('Product') }}</h3>--}}
{{--         </div>--}}

{{--         <div class="col-12">--}}

{{--         </div>--}}

{{--      </div>--}}
{{--   </div>--}}
</div>
<!-- breadcrumb -->
{{-- Product Search Warpper  ***MOBILE***  START--}}
<nav class="container breadcrumb-holder search-prods" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
        <li class="breadcrumb-item"><a href="{{ route('front.index') }}">{{ __('Home') }}</a></li>
        <li class="breadcrumb-item {{isset($selected_category) && !$selected_category->isEmpty() ? 'not-active' : 'cat'}} active" aria-current="page"> {{ __('Products') }}</li>
        {{--<li class="breadcrumb-item {{isset($selected_category) && !$selected_category->isEmpty() ? ' ' : 'hide-li'}}" aria-current="page">{{isset($selected_category) && !$selected_category->isEmpty() ? $selected_category[0]->name : ''}}</li>--}}
    </ol>
</nav>
<div class="product-search-wrapper product-search-full-width product-search-mobile switch-with-breadcrumb">
    <div class="width-limit-639">
        <nav class="product-search-one flex-grow-1 global-search">
            <form id="searchFormMain" class="search-form-main form-inline search-pill-shape"
                  action="{{ route('front.search') }}"
                  {{--action="{{ route('front.category', [Request::route('category'),Request::route('subcategory'),Request::route('childcategory')]) }}"--}}
                  method="GET">
                @csrf
                {{--<button type="button" class="btn btn-default btn-sm open_categories_class" id="open_categories" data-toggle="dropdown">
                    <span class="glyphicon glyphicon-chevron-right">{{__('Categories')}}</span>
                </button>--}}

                <input type="text" id="mobile_category_input_id" class="form-control search-field"
                       name="mobile_category_input_id"
                       value="" hidden>
                <input type="text" id="mobile_category_input_parent" class="form-control search-field"
                       name="mobile_category_input_parent" value="" hidden>
                <input type="text" id="mobile_category_input_type" class="form-control search-field"
                       name="mobile_category_input_type" value="" hidden>

                <nav class="navbar navbar-expand-lg navbar-dark product-search-btn">
                    <div class="container-fluid">
                        <div class="collapse navbar-collapse" id="main_nav">
                            <ul class="navbar-nav">

                                <li class="mobile-nav-item " id="myDropdownMobile">
                                    <a class="mobile-nav-link "
                                       id="mobile_categories"
                                       href="#" >
                                        {{--                                            <i class="ico ico-burger"></i>--}}
                                        Категории </a>
                                    <ul class="mobile-dropdown-menu">
                                        <div class="close-all">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="10" viewBox="0 0 16 10" fill="none">
                                                <path d="M15 1.5L8 8.5L1 1.5" stroke="#752914" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <span>Категория</span>
                                        </div>
                                        @foreach ($categories as $category)
                                            <li class="mobile-dropdown-item cat-item"
                                                data-id="{{$category->id}}"
                                                data-name="{{ $category->name }}" data-parent="{{null}}"
                                                data-type="category">
                                                <a data-id="{{$category->id}}"
                                                   data-name="{{ $category->name }}" data-parent="{{null}}"
                                                   data-type="category"
                                                   class="category">{{ $category->name }}
                                                    <span class="count"></span></a>
                                                @if($category->subs->count() > 0)
                                                    <svg class="cat-svg" xmlns="http://www.w3.org/2000/svg" width="6" height="12" viewBox="0 0 6 12" fill="none">
                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.310509 11.0202C0.115247 10.8249 0.115247 10.5083 0.310509 10.3131L4.62362 5.99996L0.310509 1.68685C0.115247 1.49158 0.115247 1.175 0.310509 0.979739C0.505771 0.784477 0.822354 0.784477 1.01762 0.979739L5.68428 5.64641C5.87954 5.84167 5.87954 6.15825 5.68428 6.35351L1.01762 11.0202C0.822354 11.2154 0.505771 11.2154 0.310509 11.0202Z" fill="#130F26"/>
                                                    </svg>
                                                    <ul class="submenu mobile-dropdown-menu">
{{--                                                        <div class="close-all">--}}
{{--                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="10" viewBox="0 0 16 10" fill="none">--}}
{{--                                                                <path d="M15 1.5L8 8.5L1 1.5" stroke="#752914" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>--}}
{{--                                                            </svg>--}}
{{--                                                            <span>Категория</span>--}}
{{--                                                        </div>--}}
                                                        @foreach (App\Models\Subcategory::where('category_id',$category->id)->get() as $subcategory)
                                                            <li class="cat-item cat-parent mobile-dropdown-item"
                                                                data-id="{{$subcategory->id}}"
                                                                data-name="{{ $subcategory->name }}"
                                                                data-parent="{{ $category->id }}"
                                                                data-type="subcategory">
                                                                <a data-id="{{$subcategory->id}}"
                                                                   data-name="{{ $subcategory->name }}"
                                                                   data-parent="{{ $category->id }}"
                                                                   data-type="subcategory"
                                                                   class="subcategory {{ isset($subcat) ? ($subcat->id == $subcategory->id ? 'active' : '') : '' }}">{{ $subcategory->name }}
                                                                    <span class="count"></span></a>

                                                                @if($subcategory->childs->count() > 0)
                                                                    <svg class="cat-svg" xmlns="http://www.w3.org/2000/svg" width="6" height="12" viewBox="0 0 6 12" fill="none">
                                                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.310509 11.0202C0.115247 10.8249 0.115247 10.5083 0.310509 10.3131L4.62362 5.99996L0.310509 1.68685C0.115247 1.49158 0.115247 1.175 0.310509 0.979739C0.505771 0.784477 0.822354 0.784477 1.01762 0.979739L5.68428 5.64641C5.87954 5.84167 5.87954 6.15825 5.68428 6.35351L1.01762 11.0202C0.822354 11.2154 0.505771 11.2154 0.310509 11.0202Z" fill="#130F26"/>
                                                                    </svg>
                                                                    <ul class="submenu mobile-dropdown-menu">
{{--                                                                        <div class="close-all">--}}
{{--                                                                            <svg class="cat-svg" xmlns="http://www.w3.org/2000/svg" width="16" height="10" viewBox="0 0 16 10" fill="none">--}}
{{--                                                                                <path d="M15 1.5L8 8.5L1 1.5" stroke="#752914" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>--}}
{{--                                                                            </svg>--}}
{{--                                                                            <span>Категория</span>--}}
{{--                                                                        </div>--}}
                                                                        @foreach (DB::table('childcategories')->where('subcategory_id',$subcategory->id)->get() as $key => $childelement)
                                                                            <li class="cat-item mobile-dropdown-item"
                                                                                data-id="{{$childelement->id}}"
                                                                                data-name="{{ $childelement->name }}"
                                                                                data-parent="{{ $subcategory->id }}"
                                                                                data-type="childcategory">
                                                                                <a
                                                                                    {{--                                                                                                    data-id="{{$childelement->name}}"--}}
                                                                                    data-id="{{$childelement->id}}"
                                                                                    data-name="{{ $childelement->name }}"
                                                                                    data-parent="{{ $subcategory->id }}"
                                                                                    data-type="childcategory"
                                                                                    class="childcategory {{ isset($childcat) ? ($childcat->id == $childelement->id ? 'active' : '') : '' }}"> {{ $childelement->name }}
                                                                                    <span class="count"></span></a>
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>

                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>


                <input type="text" id="prod_name_search" class="col form-control search-field" maxlength="140"
                       name="search"
                       placeholder="{{ __('Search Product For') }}" value="{{ request()->input('search') }}">
                <button type="submit" class="search-submit has-ico search-submit-mobile">
                    <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
                        <path d="M9.93555 0.931641C4.97683 0.931641 0.9375 4.97096 0.9375 9.9297C0.9375 14.8884 4.97683 18.9356 9.93555 18.9356C12.0536 18.9356 14.0015 18.1933 15.541 16.961L19.2891 20.707C19.4782 20.8883 19.7308 20.9884 19.9928 20.9857C20.2548 20.983 20.5054 20.8779 20.6908 20.6927C20.8762 20.5076 20.9817 20.2572 20.9847 19.9953C20.9878 19.7333 20.8881 19.4805 20.707 19.2911L16.959 15.5431C18.1924 14.0012 18.9355 12.0502 18.9355 9.9297C18.9355 4.97096 14.8943 0.931641 9.93555 0.931641ZM9.93555 2.93167C13.8134 2.93167 16.9336 6.05187 16.9336 9.9297C16.9336 13.8075 13.8134 16.9356 9.93555 16.9356C6.05771 16.9356 2.9375 13.8075 2.9375 9.9297C2.9375 6.05187 6.05771 2.93167 9.93555 2.93167Z" fill="black"/>
                    </svg>
                </button>
            </form>
        </nav>
        <div class="autocomplete">
            <div id="myInputautocomplete-list" class="autocomplete-items"></div>
        </div>
    </div>

</div>

{{-- Product Search Warpper  ***MOBILE***  END--}}
@php
$request = request() ->all();
if (!empty($request) && isset($request['category_input_id'])) {
  $selected_cat = $request['category_input_id'];
  $selected_category = $categories->filter(function($category) use($selected_cat) {
    return $category->id == $selected_cat;
  })->values();
}
@endphp
{{-- <span>{{isset($selected_category) && !$selected_category->isEmpty() ? $selected_category[0]->name : 'Категории'}}</span> --}}


{{-- Product Search Warpper  ***DESKTOP***  START--}}
<div class="product-search-wrapper product-search-full-width product-search-desktop">
    <div class="container">
        <nav class="product-search-one flex-grow-1 global-search">
            <form id="searchFormMain" class="search-form-main form-inline search-pill-shape"
                  action="{{ route('front.search') }}"
                  {{--action="{{ route('front.category', [Request::route('category'),Request::route('subcategory'),Request::route('childcategory')]) }}"--}}
                  method="GET">
                @csrf
                {{--<button type="button" class="btn btn-default btn-sm open_categories_class" id="open_categories" data-toggle="dropdown">
                    <span class="glyphicon glyphicon-chevron-right">{{__('Categories')}}</span>
                </button>--}}

                <input type="text" id="category_input_id" class="form-control search-field"
                       name="category_input_id"
                       value="" hidden>
                <input type="text" id="category_input_parent" class="form-control search-field"
                       name="category_input_parent" value="" hidden>
                <input type="text" id="category_input_type" class="form-control search-field"
                       name="category_input_type" value="" hidden>

                <nav class="navbar navbar-expand-lg navbar-dark product-search-btn">
                    <div class="container-fluid">
                        <div class="collapse navbar-collapse" id="main_nav">
                            <ul class="navbar-nav">

                                <li class="nav-item dropdown" id="myDropdown">
                                    <a class="nav-link dropdown-toggle dropdown-toggle-split"
                                       id="categories"
                                       href="#" data-bs-toggle="dropdown">
                                        {{--                                                        <i class="ico ico-burger"></i>--}}
                                        @php
                                            $request = request() ->all();
                                            if (!empty($request) && isset($request['category_input_id'])) {
                                              $selected_cat = $request['category_input_id'];
                                              $parent_cat = $request['category_input_parent'] ?? 0;
                                              switch ($request['category_input_type']) {
                                                case 'category':
                                                  $selected_category = $categories->filter(function($category) use($selected_cat) {
                                                    return $category->id == $selected_cat;
                                                  })->first();
                                                  break;

                                                case 'subcategory':
                                                  $parent_category = $categories->filter(function($category) use($parent_cat) {
                                                      return $category->id == $parent_cat;
                                                  })->first();
                                                  $selected_category = $parent_category->subs->filter(function($subcategory) use($selected_cat) {
                                                    return $subcategory->id == $selected_cat;
                                                  })->first();
                                                  break;

                                                case 'childcategory':
                                                  $firstlevel_category = $categories->filter(function($category) use($parent_cat) {
                                                      return $category->subs->filter(function($subcategory) use($parent_cat) {
                                                        return $subcategory->id == $parent_cat;
                                                      })->first() != null;
                                                  })->first();
                                                  $parent_category = $firstlevel_category->subs->filter(function($firstlevel_category) use($parent_cat) {
                                                      return $firstlevel_category->id == $parent_cat;
                                                  })->first();
                                                  $selected_category = $parent_category->childs->filter(function($childcategory) use($selected_cat) {
                                                    return $childcategory->id == $selected_cat;
                                                  })->first();
                                                  break;
                                                
                                                default:
                                                  $selected_category == null;
                                                  break;
                                              }
                                              
                                            }
                                        @endphp
                                        <span>{{isset($selected_category) && !is_null($selected_category) ? $selected_category->name : 'Категории'}}</span> </a>
                                    <ul class="dropdown-menu">

                                        @foreach ($categories as $category)
                                            <li class="dropdown-item cat-item"
                                                data-id="{{$category->id}}"
                                                data-name="{{ $category->name }}" data-parent="{{null}}"
                                                data-type="category">
                                                <a data-id="{{$category->id}}"
                                                   class="category">{{ $category->name }}
                                                    <span class="count"></span></a>
                                                @if($category->subs->count() > 0)
                                                    <span class="ico ico-arrow-right"></span>
                                                    <ul class="submenu dropdown-menu">
                                                        @foreach (App\Models\Subcategory::where('category_id',$category->id)->get() as $subcategory)
                                                            <li class="cat-item cat-parent dropdown-item"
                                                                data-id="{{$subcategory->id}}"
                                                                data-name="{{ $subcategory->name }}"
                                                                data-parent="{{ $category->id }}"
                                                                data-type="subcategory">
                                                                <a data-id="{{$subcategory->id}}"
                                                                   class="subcategory {{ isset($subcat) ? ($subcat->id == $subcategory->id ? 'active' : '') : '' }}">{{ $subcategory->name }}
                                                                    <span class="count"></span></a>

                                                                @if($subcategory->childs->count() > 0)
                                                                    <span class="ico ico-arrow-right"></span>
                                                                    <ul class="submenu dropdown-menu last-submenu">
                                                                        @foreach (DB::table('childcategories')->where('subcategory_id',$subcategory->id)->get() as $key => $childelement)
                                                                            <li class="cat-item dropdown-item"
                                                                                data-id="{{$childelement->id}}"
                                                                                data-name="{{ $childelement->name }}"
                                                                                data-parent="{{ $subcategory->id }}"
                                                                                data-type="childcategory">
                                                                                <a data-id="{{$childelement->name}}"
                                                                                   class="childcategory {{ isset($childcat) ? ($childcat->id == $childelement->id ? 'active' : '') : '' }}"> {{ $childelement->name }}
                                                                                    <span
                                                                                        class="count"></span></a>
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                @endif
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>


                <input type="text" id="prod_name_search" class="col form-control search-field" maxlength="140"
                       name="search"
                       placeholder="Поиск" value="{{ request()->input('search') }}">
                <button type="submit" class="search-submit search-submit-label-text has-ico search-submit-desktop">
                    <i
                        class="search-ico ico"></i>
                    <span>{{ __('Поиск') }}</span>
                </button>
            </form>
        </nav>
        <div class="autocomplete">
            <div id="myInputautocomplete-list" class="autocomplete-items"></div>
        </div>
    </div>
</div>
{{-- Product Search Warpper  ***DESKTOP***  END--}}


{{-- There are two product page. you have to give condition here --}}
<div class="not-found-wrapper-parent when-isset-product">
   <div class="container">

         {{-- @includeIf('partials.catalog.catalog') --}}
         @if (count($prods) > 0)


            {{-- @includeIf('frontend.category') --}}
            <div class="mt--92 all-prods-par" id="ajaxContent">
               @includeIf('partials.product.product-different-view')
            </div>
            @include('frontend.pagination.product')
         </div>
         @else

            <div class="not-found-wrapper">
              <h4 class="text-center">{{ __('No Product Found.') }}</h4>
            </div>

         @endif
      </div>
   </div>
</div>
{{-- @includeIf('partials.product.grid') --}}
@includeIf('partials.global.common-footer')
@endsection
@section('script')
<script>

   let check_view = '';
   $(document).on('click','.check_view',function(){
       check_view = $(this).attr('data-shopview');
       filter();
       $('.check_view').removeClass('active');
       $(this).addClass('active');


   });


   // when dynamic attribute changes
   $(".attribute-input, #sortby, #pageby").on('change', function() {
     $(".ajax-loader").show();
     filter();
   });


   function filter() {
   let filterlink = '';

   if ($("#prod_name").val() != '') {
     if (filterlink == '') {
       filterlink += '{{route('front.category', [Request::route('category'), Request::route('subcategory'), Request::route('childcategory')])}}' + '?search='+$("#prod_name").val();
     } else {
       filterlink += '&search='+$("#prod_name").val();
     }
   }



   $(".attribute-input").each(function() {
     if ($(this).is(':checked')) {

       if (filterlink == '') {
         filterlink += '{{route('front.category', [Request::route('category'), Request::route('subcategory'), Request::route('childcategory')])}}' + '?'+$(this).attr('name')+'='+$(this).val();
       } else {
         filterlink += '&'+encodeURI($(this).attr('name'))+'='+$(this).val();

       }
     }
   });

   if ($("#sortby").val() != '') {
     if (filterlink == '') {
       filterlink += '{{route('front.category', [Request::route('category'), Request::route('subcategory'), Request::route('childcategory')])}}' + '?'+$("#sortby").attr('name')+'='+$("#sortby").val();
     } else {
       filterlink += '&'+$("#sortby").attr('name')+'='+$("#sortby").val();
     }
   }


   if ($("#min_price").val() != '') {
     if (filterlink == '') {
       filterlink += '{{route('front.category', [Request::route('category'), Request::route('subcategory'), Request::route('childcategory')])}}' + '?'+$("#min_price").attr('name')+'='+$("#min_price").val();
     } else {
       filterlink += '&'+$("#min_price").attr('name')+'='+$("#min_price").val();
     }
   }

   if ($("#max_price").val() != '') {
     if (filterlink == '') {
       filterlink += '{{route('front.category', [Request::route('category'), Request::route('subcategory'), Request::route('childcategory')])}}' + '?'+$("#max_price").attr('name')+'='+$("#max_price").val();
     } else {
       filterlink += '&'+$("#max_price").attr('name')+'='+$("#max_price").val();
     }
   }


   if ($("#pageby").val() != '') {
     if (filterlink == '') {
       filterlink += '{{route('front.category', [Request::route('category'), Request::route('subcategory'), Request::route('childcategory')])}}' + '?'+$("#pageby").attr('name')+'='+$("#pageby").val();
     } else {
       filterlink += '&'+$("#pageby").attr('name')+'='+$("#pageby").val();
     }
   }

   if(check_view){

       filterlink+= '&view_check='+check_view;
   }
   $("#ajaxContent").load(encodeURI(filterlink), function(data) {
     // add query string to pagination
      addToPagination();
     $(".ajax-loader").fadeOut(1000);
   });
   }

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
