@extends('layouts.front')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/front/css/category/classic.css') }}">
@endsection
@section('content')

    {{--    @include('partials.global.subscription-popup') --}}

    <header class="ecommerce-header nav-on-banner">
        {{-- Top header currency and Language --}}
        @include('partials.global.top-header')
        {{-- Top header currency and Language  end --}}
        @include('partials.global.responsive-menubar')

    </header>
    <div class="product-search-wrapper product-search-mobile home-search-2">
        <div class="width-limit-639">
            <nav class="product-search-one flex-grow-1 global-search">
                <form id="searchFormMain" class="search-form-main form-inline search-pill-shape"
                    action="{{ route('front.search') }}" {{-- action="{{ route('front.category', [Request::route('category'),Request::route('subcategory'),Request::route('childcategory')]) }}" --}} method="GET">
                    {{-- <button type="button" class="btn btn-default btn-sm open_categories_class" id="open_categories" data-toggle="dropdown">
                        <span class="glyphicon glyphicon-chevron-right">{{__('Categories')}}</span>
                    </button> --}}

                    <input type="text" id="mobile_category_input_id" class="form-control search-field"
                        name="category_input_id" value="" hidden>
                    <input type="text" id="mobile_category_input_parent" class="form-control search-field"
                        name="category_input_parent" value="" hidden>
                    <input type="text" id="mobile_category_input_type" class="form-control search-field"
                        name="category_input_type" value="" hidden>

                    <nav class="navbar navbar-expand-lg navbar-dark product-search-btn">
                        <div class="container-fluid">
                            <div class="collapse navbar-collapse" id="main_nav">

                                <ul class="navbar-nav">

                                    <li class="mobile-nav-item " id="myDropdownMobile">
                                        <a class="mobile-nav-link " id="mobile_categories" href="#">
                                            {{--<i class="ico ico-burger"></i> --}}
                                            Категории </a>
                                        <ul class="mobile-dropdown-menu">

                                            @foreach ($categories as $category)
                                                <li class="mobile-dropdown-item cat-item" data-id="{{ $category->id }}"
                                                    data-name="{{ $category->name }}" data-parent="{{ null }}"
                                                    data-type="category">
                                                    <a data-id="{{ $category->id }}" data-name="{{ $category->name }}"
                                                        data-parent="{{ null }}" data-type="category"
                                                        class="category">{{ $category->name }}
                                                        <span class="count"></span></a>
                                                    @if ($category->subs->count() > 0)
                                                        <span class="ico ico-arrow-right"></span>
                                                        <ul class="submenu mobile-dropdown-menu">
                                                            @foreach (App\Models\Subcategory::where('category_id', $category->id)->get() as $subcategory)
                                                                <li class="cat-item cat-parent mobile-dropdown-item"
                                                                    data-id="{{ $subcategory->id }}"
                                                                    data-name="{{ $subcategory->name }}"
                                                                    data-parent="{{ $category->id }}"
                                                                    data-type="subcategory">
                                                                    <a data-id="{{ $subcategory->id }}"
                                                                        data-name="{{ $subcategory->name }}"
                                                                        data-parent="{{ $category->id }}"
                                                                        data-type="subcategory"
                                                                        class="subcategory {{ isset($subcat) ? ($subcat->id == $subcategory->id ? 'active' : '') : '' }}">{{ $subcategory->name }}
                                                                        <span class="count"></span></a>

                                                                    @if ($subcategory->childs->count() > 0)
                                                                        <span class="ico ico-arrow-right"></span>
                                                                        <ul class="submenu mobile-dropdown-menu">
                                                                            @foreach (DB::table('childcategories')->where('subcategory_id', $subcategory->id)->get() as $key => $childelement)
                                                                                <li class="cat-item mobile-dropdown-item"
                                                                                    data-id="{{ $childelement->id }}"
                                                                                    data-name="{{ $childelement->name }}"
                                                                                    data-parent="{{ $subcategory->id }}"
                                                                                    data-type="childcategory">
                                                                                    <a {{--                                                                                                    data-id="{{$childelement->name}}" --}}
                                                                                        data-id="{{ $childelement->id }}"
                                                                                        data-name="{{ $childelement->name }}"
                                                                                        data-parent="{{ $subcategory->id }}"
                                                                                        data-type="childcategory"
                                                                                        class="childcategory {{ isset($childcat) ? ($childcat->id == $childelement->id ? 'active' : '') : '' }}">
                                                                                        {{ $childelement->name }}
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


                    <input type="text" id="prod_name_search" class="col form-control search-field" maxlength="140" name="search"
                        placeholder="{{__('Search Product For')}}" value="{{ request()->input('search') }}">
                    <button type="submit" class="search-submit search-submit-mobile has-ico"><i class="search-ico ico"></i>
                    </button>
                </form>
            </nav>
            <div class="autocomplete">
                <div id="myInputautocomplete-list" class="autocomplete-items"></div>
            </div>
        </div>





    </div>
    <div class="position-relative home-slider-wrapper">
        @if ($ps->slider == 1)
            <section class="">
                {{--                @foreach ($sliders as $data) --}}
                @if(isset($sliders[0]))
                <div class="banner-slide-item"
                    style="background: url('{{ asset('assets/images/sliders/' . $sliders[0]->photo) }}') no-repeat center center / cover !important;">
                    <div class="container">
                        <div class="banner-wrapper-item width-limit-639 margin-center text-{{ $sliders[0]->position }}">
                            <div class="banner-content text-dark ">
                               <div class="text-from-admin">
                                   <h3 class="subtitle  slide-h4" style="font-size: {{ $sliders[0]->subtitle_size }}px; color:{{ $sliders[0]->subtitle_color }} ">{{ $sliders[0]->subtitle_text }}</h3>
                               </div>

{{--                                <h2 class="title home-title  slide-h4 " style="font-size: {{ $sliders[0]->title_size }}px;color:{{ $sliders[0]->title_color }} ">--}}
{{--                                    {{ $sliders[0]->title_text }}</h2>--}}
                                <p class="title home-title  slide-h4 " style="font-size: {{ $sliders[0]->title_size }}px;color:{{ $sliders[0]->title_color }} ">
                                    {{ $sliders[0]->title_text }}</p>

                                <p class="slide-h4" style="font-size: {{ $sliders[0]->details_size }}px;color:{{ $sliders[0]->details_color }} ">
                                    {{ $sliders[0]->details_text }}</p>
                                <div class="product-search-wrapper product-search-desktop limit-selected-product">
                                    <div class="width-limit-639">
                                        <nav class="product-search-one flex-grow-1 global-search">
                                            <form id="searchFormMain" class="search-form-main form-inline search-pill-shape"
                                                  action="{{ route('front.search') }}" {{-- action="{{ route('front.category', [Request::route('category'),Request::route('subcategory'),Request::route('childcategory')]) }}" --}} method="GET">
                                                {{-- <button type="button" class="btn btn-default btn-sm open_categories_class" id="open_categories" data-toggle="dropdown">
                                                    <span class="glyphicon glyphicon-chevron-right">{{__('Categories')}}</span>
                                                </button> --}}

                                                <input type="text" id="category_input_id" class="form-control search-field"
                                                       name="category_input_id" value="" hidden>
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
                                                                       id="categories" href="#" data-bs-toggle="dropdown">
                                                                        {{--<i class="ico ico-burger"></i> --}}
                                                                        <span>Категории</span> </a>
                                                                        <div class="drop-downs-parent">

                                                                        </div>
                                                                    <ul class="dropdown-menu">
                                                                        @foreach ($categories as $category)
                                                                            <li class="dropdown-item cat-item"
                                                                                data-id="{{ $category->id }}"
                                                                                data-name="{{ $category->name }}"
                                                                                data-parent="{{ null }}" data-type="category">
                                                                                <a data-id="{{ $category->id }}"
                                                                                   class="category">{{ $category->name }}
                                                                                    <span class="count"></span></a>
                                                                                @if ($category->subs->count() > 0)
                                                                                    <span class="ico ico-arrow-right"></span>
                                                                                    <ul class="submenu dropdown-menu">
                                                                                        @foreach (App\Models\Subcategory::where('category_id', $category->id)->get() as $subcategory)
                                                                                            <li class="cat-item cat-parent dropdown-item"
                                                                                                data-id="{{ $subcategory->id }}"
                                                                                                data-name="{{ $subcategory->name }}"
                                                                                                data-parent="{{ $category->id }}"
                                                                                                data-type="subcategory">
                                                                                                <a data-id="{{ $subcategory->id }}"
                                                                                                   class="subcategory {{ isset($subcat) ? ($subcat->id == $subcategory->id ? 'active' : '') : '' }}">{{ $subcategory->name }}
                                                                                                    <span class="count"></span></a>

                                                                                                @if ($subcategory->childs->count() > 0)
                                                                                                    <span
                                                                                                        class="ico ico-arrow-right"></span>
                                                                                                    <ul class="submenu dropdown-menu last-submenu">
                                                                                                        @foreach (DB::table('childcategories')->where('subcategory_id', $subcategory->id)->get() as $key => $childelement)
                                                                                                            <li class="cat-item dropdown-item"
                                                                                                                data-id="{{ $childelement->id }}"
                                                                                                                data-name="{{ $childelement->name }}"
                                                                                                                data-parent="{{ $subcategory->id }}"
                                                                                                                data-type="childcategory">
                                                                                                                <a data-id="{{ $childelement->name }}"
                                                                                                                   class="childcategory {{ isset($childcat) ? ($childcat->id == $childelement->id ? 'active' : '') : '' }}">
                                                                                                                    {{ $childelement->name }}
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
                                                       name="search" placeholder="{{__('Search Product For')}}"
                                                       value="{{ request()->input('search') }}">
                                                <button type="submit" class="search-submit search-submit-desktop has-ico">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="23.39" height="23.4" viewBox="0 0 24 24" fill="none">
                                                        <path d="M10.7633 0.253418C4.97818 0.253418 0.265625 4.96596 0.265625 10.7512C0.265625 16.5363 4.97818 21.258 10.7633 21.258C13.2344 21.258 15.5069 20.3921 17.3031 18.9543L21.6758 23.3247C21.8965 23.5362 22.1912 23.6529 22.4968 23.6498C22.8025 23.6467 23.0948 23.524 23.3111 23.308C23.5274 23.092 23.6505 22.8 23.654 22.4943C23.6576 22.1886 23.5413 21.8937 23.3301 21.6728L18.9574 17.3001C20.3963 15.5012 21.2633 13.225 21.2633 10.7512C21.2633 4.96596 16.5485 0.253418 10.7633 0.253418ZM10.7633 2.58679C15.2875 2.58679 18.9277 6.22702 18.9277 10.7512C18.9277 15.2753 15.2875 18.9247 10.7633 18.9247C6.2392 18.9247 2.59896 15.2753 2.59896 10.7512C2.59896 6.22702 6.2392 2.58679 10.7633 2.58679Z" fill="black"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </nav>
                                        <div class="autocomplete">
                                            <div id="myInputautocomplete-list" class="autocomplete-items"></div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="product-search-wrapper product-search-mobile " style="position: static">
                                <div class="width-limit-639">
                                    <nav class="product-search-one flex-grow-1 global-search">
                                        <form id="searchFormMain" class="search-form-main form-inline search-pill-shape"
                                              action="{{ route('front.search') }}" {{-- action="{{ route('front.category', [Request::route('category'),Request::route('subcategory'),Request::route('childcategory')]) }}" --}} method="GET">
                                            {{-- <button type="button" class="btn btn-default btn-sm open_categories_class" id="open_categories" data-toggle="dropdown">
                                                <span class="glyphicon glyphicon-chevron-right">{{__('Categories')}}</span>
                                            </button> --}}

                                            <input type="text" id="mobile_category_input_id" class="form-control search-field"
                                                   name="category_input_id" value="" hidden>
                                            <input type="text" id="mobile_category_input_parent" class="form-control search-field"
                                                   name="category_input_parent" value="" hidden>
                                            <input type="text" id="mobile_category_input_type" class="form-control search-field"
                                                   name="category_input_type" value="" hidden>

                                            <nav class="navbar navbar-expand-lg navbar-dark product-search-btn">
                                                <div class="container-fluid">
                                                    <div class="collapse navbar-collapse" id="main_nav">
                                                        <ul class="navbar-nav">
                                                            <li class="mobile-nav-item " id="myDropdownMobile">
                                                                <a class="mobile-nav-link " id="mobile_categories" href="#">
                                                                    {{--                                            <i class="ico ico-burger"></i> --}}
                                                                    Категории </a>
                                                                <ul class="mobile-dropdown-menu">
                                                                    <div class="close-all">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="10" viewBox="0 0 16 10" fill="none">
                                                                            <path d="M15 1.5L8 8.5L1 1.5" stroke="#752914" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                        </svg>
                                                                        <span>Категория</span>
                                                                    </div>
                                                                    @foreach ($categories as $category)
                                                                        <li class="mobile-dropdown-item cat-item" data-id="{{ $category->id }}"
                                                                            data-name="{{ $category->name }}" data-parent="{{ null }}"
                                                                            data-type="category">
                                                                            <a data-id="{{ $category->id }}" data-name="{{ $category->name }}"
                                                                               data-parent="{{ null }}" data-type="category"
                                                                               class="category">{{ $category->name }}
                                                                                <span class="count"></span></a>
                                                                            @if ($category->subs->count() > 0)
                                                                                <svg class="cat-svg" xmlns="http://www.w3.org/2000/svg" width="6" height="12" viewBox="0 0 6 12" fill="none">
                                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.310509 11.0202C0.115247 10.8249 0.115247 10.5083 0.310509 10.3131L4.62362 5.99996L0.310509 1.68685C0.115247 1.49158 0.115247 1.175 0.310509 0.979739C0.505771 0.784477 0.822354 0.784477 1.01762 0.979739L5.68428 5.64641C5.87954 5.84167 5.87954 6.15825 5.68428 6.35351L1.01762 11.0202C0.822354 11.2154 0.505771 11.2154 0.310509 11.0202Z" fill="#130F26"/>
                                                                                </svg>
                                                                                <ul class="submenu mobile-dropdown-menu">
{{--                                                                                    <div class="close-all">--}}
{{--                                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="10" viewBox="0 0 16 10" fill="none">--}}
{{--                                                                                            <path d="M15 1.5L8 8.5L1 1.5" stroke="#752914" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>--}}
{{--                                                                                        </svg>--}}
{{--                                                                                        <span>Категория</span>--}}
{{--                                                                                    </div>--}}
                                                                                    @foreach (App\Models\Subcategory::where('category_id', $category->id)->get() as $subcategory)
                                                                                        <li class="cat-item cat-parent mobile-dropdown-item"
                                                                                            data-id="{{ $subcategory->id }}"
                                                                                            data-name="{{ $subcategory->name }}"
                                                                                            data-parent="{{ $category->id }}"
                                                                                            data-type="subcategory">
                                                                                            <a data-id="{{ $subcategory->id }}"
                                                                                               data-name="{{ $subcategory->name }}"
                                                                                               data-parent="{{ $category->id }}"
                                                                                               data-type="subcategory"
                                                                                               class="subcategory {{ isset($subcat) ? ($subcat->id == $subcategory->id ? 'active' : '') : '' }}">{{ $subcategory->name }}
                                                                                                <span class="count"></span></a>

                                                                                            @if ($subcategory->childs->count() > 0)
                                                                                                <svg class="cat-svg" xmlns="http://www.w3.org/2000/svg" width="6" height="12" viewBox="0 0 6 12" fill="none">
                                                                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.310509 11.0202C0.115247 10.8249 0.115247 10.5083 0.310509 10.3131L4.62362 5.99996L0.310509 1.68685C0.115247 1.49158 0.115247 1.175 0.310509 0.979739C0.505771 0.784477 0.822354 0.784477 1.01762 0.979739L5.68428 5.64641C5.87954 5.84167 5.87954 6.15825 5.68428 6.35351L1.01762 11.0202C0.822354 11.2154 0.505771 11.2154 0.310509 11.0202Z" fill="#130F26"/>
                                                                                                </svg>
                                                                                                <ul class="submenu mobile-dropdown-menu">
{{--                                                                                                    <div class="close-all">--}}
{{--                                                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="10" viewBox="0 0 16 10" fill="none">--}}
{{--                                                                                                            <path d="M15 1.5L8 8.5L1 1.5" stroke="#752914" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>--}}
{{--                                                                                                        </svg>--}}
{{--                                                                                                        <span>Категория</span>--}}
{{--                                                                                                    </div>--}}
                                                                                                    @foreach (DB::table('childcategories')->where('subcategory_id', $subcategory->id)->get() as $key => $childelement)
                                                                                                        <li class="cat-item mobile-dropdown-item"
                                                                                                            data-id="{{ $childelement->id }}"
                                                                                                            data-name="{{ $childelement->name }}"
                                                                                                            data-parent="{{ $subcategory->id }}"
                                                                                                            data-type="childcategory">
                                                                                                            <a {{--                                                                                                    data-id="{{$childelement->name}}" --}}
                                                                                                               data-id="{{ $childelement->id }}"
                                                                                                               data-name="{{ $childelement->name }}"
                                                                                                               data-parent="{{ $subcategory->id }}"
                                                                                                               data-type="childcategory"
                                                                                                               class="childcategory {{ isset($childcat) ? ($childcat->id == $childelement->id ? 'active' : '') : '' }}">
                                                                                                                {{ $childelement->name }}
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


                                            <input type="text" id="prod_name_search" class="col form-control search-field" maxlength="140" name="search"
                                                   placeholder="{{__('Search Product For')}}" value="{{ request()->input('search') }}">
                                            <button type="submit" class="search-submit has-ico">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <path d="M10.7633 0.253418C4.97818 0.253418 0.265625 4.96596 0.265625 10.7512C0.265625 16.5363 4.97818 21.258 10.7633 21.258C13.2344 21.258 15.5069 20.3921 17.3031 18.9543L21.6758 23.3247C21.8965 23.5362 22.1912 23.6529 22.4968 23.6498C22.8025 23.6467 23.0948 23.524 23.3111 23.308C23.5274 23.092 23.6505 22.8 23.654 22.4943C23.6576 22.1886 23.5413 21.8937 23.3301 21.6728L18.9574 17.3001C20.3963 15.5012 21.2633 13.225 21.2633 10.7512C21.2633 4.96596 16.5485 0.253418 10.7633 0.253418ZM10.7633 2.58679C15.2875 2.58679 18.9277 6.22702 18.9277 10.7512C18.9277 15.2753 15.2875 18.9247 10.7633 18.9247C6.2392 18.9247 2.59896 15.2753 2.59896 10.7512C2.59896 6.22702 6.2392 2.58679 10.7633 2.58679Z" fill="black"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </nav>
                                    <div class="autocomplete">
                                        <div id="myInputautocomplete-list" class="autocomplete-items"></div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
                @endif


                {{--                @endforeach --}}
            </section>
        @endif

    </div>


@if(isset($hot_products) && $hot_products!= null && $hot_products !=[]  && count($hot_products) !=0)
    <div class="container product-section">
        <h2 class="product-section-title ">{{ __('Хит продаж') }}</h2>
        <div
            class="product-style-1 e-title-hover-primary e-image-bg-light e-hover-image-zoom e-info-center product-item-wrapper">
            @foreach ($hot_products as $product)
                @include('partials.product.home-product')
            @endforeach
        </div>

    </div>
@endif


    @php
        $date_now = date('Y-m-d H:i:s');
        $vendors_rating = App\Models\User::where('shop_name', '<>', null)
            ->orderby('id', 'desc')
            ->get()
            ->reject(function ($item) {
                if (strtotime($item->created_at->format('Y-m-d H:i:s')) > strtotime('-30 days')) {
                    return true;
                }
                return false;
            });
        foreach ($vendors_rating as $vendor_rating) {
            $vendor_rating->rating = App\Models\Rating::vendorRatings($vendor_rating->id);
        }
        $vendors_rating = $vendors_rating->sortByDesc('rating')->paginate(4);
    @endphp
    <div class="section-color shop-wrapper-1 position-relative  home-vendors-section">
        <div class="container product-section " style="overflow: initial">
            <h2 class="product-section-title mt--0">{{ __('Кондитерские') }}
                <a class="show-on-desktop-flex" href="{{ route('frontend.vendors') }}">Смотреть все
                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="17" viewBox="0 0 10 17" fill="none" style="margin-left: 12px;">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.96967 16.5232C0.676777 16.2209 0.676777 15.7307 0.96967 15.4284L7.43934 8.75L0.96967 2.07163C0.676777 1.76929 0.676777 1.2791 0.96967 0.976757C1.26256 0.674416 1.73744 0.674416 2.03033 0.976757L9.03033 8.20256C9.32322 8.5049 9.32322 8.9951 9.03033 9.29744L2.03033 16.5232C1.73744 16.8256 1.26256 16.8256 0.96967 16.5232Z" fill="#752914"/>
                    </svg>
                </a>
            </h2>
            <div class="shop-wrapper">
                @foreach ($vendors_rating as $vendor_rating)
                    <a href="{{ route('front.vendor', $vendor_rating->shop_name) }}"
                        class="woocommerce-LoopProduct-link shop-container">

                        <div class="star-rating padding-lr-16 as-shop-header-bg">
                            <div class="rating-wrap">
                                @php $rating= App\Models\Rating::vendorRatings($vendor_rating->id);@endphp
                                @for ($i = 0; $i < 5; $i++)
                                @if ($i < $rating)
                                <i class="gold-star ico" ></i>
                            @else
                                {{--<i class="gray-star ico"></i>--}}
                                <i class="fas fa-star star_rate-grey" style="color: #E7E7E7"></i>
                            @endif
                                @endfor
                                <span class="rate-text">{{ $rating }}</span>
                            </div>
                        </div>
                        <div class="shop-img">
{{--                            <img src="{{ $vendor->photo        ? asset('assets/images/vendor/' . $vendor->photo)        : asset('assets/images/vendor/vendor-avatar.png')}}">--}}
                                <img src="{{ $vendor_rating->photo ? asset('assets/images/vendor/' . $vendor_rating->photo) : asset('assets/images/vendor/vendor-avatar.png')}}">
                        </div>
                        <p class="shop-name">{{ Str::limit($vendor_rating->shop_name, 29, '...') }}</p>


                    </a>
                @endforeach
            </div>
            <h2 class="product-section-title mt--0 justify-end max-390  padding-0 show-on-mobile-flex">
                <a class="" href="{{ route('frontend.vendors') }}">Смотреть все
                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="17" viewBox="0 0 10 17" fill="none" style="margin-left: 12px;">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.96967 16.5232C0.676777 16.2209 0.676777 15.7307 0.96967 15.4284L7.43934 8.75L0.96967 2.07163C0.676777 1.76929 0.676777 1.2791 0.96967 0.976757C1.26256 0.674416 1.73744 0.674416 2.03033 0.976757L9.03033 8.20256C9.32322 8.5049 9.32322 8.9951 9.03033 9.29744L2.03033 16.5232C1.73744 16.8256 1.26256 16.8256 0.96967 16.5232Z" fill="#752914"/>
                    </svg>
                </a>
            </h2>
        </div>
    </div>
    @php
        $vendors = App\Models\User::where('shop_name', '<>', null)
            ->orderby('id', 'desc')
            ->paginate(4);
    @endphp
    <div class="shop-wrapper-2 position-relative home-new-vendors-section">
        <div class="container product-section ">
            <h2 class="product-section-title mt--0">{{ __('Новые кондитерские') }}
                <a class="show-on-desktop-flex" type="button" href="{{ route('frontend.vendors_new') }}">Смотреть все
                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="17" viewBox="0 0 10 17" fill="none" style="margin-left: 12px;">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.96967 16.5232C0.676777 16.2209 0.676777 15.7307 0.96967 15.4284L7.43934 8.75L0.96967 2.07163C0.676777 1.76929 0.676777 1.2791 0.96967 0.976757C1.26256 0.674416 1.73744 0.674416 2.03033 0.976757L9.03033 8.20256C9.32322 8.5049 9.32322 8.9951 9.03033 9.29744L2.03033 16.5232C1.73744 16.8256 1.26256 16.8256 0.96967 16.5232Z" fill="#752914"/>
                    </svg>
                </a>
            </h2>
            <div class="shop-wrapper">
                @foreach ($vendors as $vendor)
                    <a href="{{ route('front.vendor', $vendor->shop_name) }}"
                        class="woocommerce-LoopProduct-link shop-container has-tag">

                        @php
                            $date_now = date('Y-m-d H:i:s');
                            $date_vendor = $vendor->created_at->format('Y-m-d H:i:s');
                        @endphp
                        @if (strtotime($date_vendor) > strtotime('-30 days'))
                            <p class="tag tag-bg-green text-uppercase">{{ __('New') }}</p>
                        @endif
                        <div class="as-shop-header-bg"></div>
                        <div class="shop-img">
                            <img src="{{ $vendor->photo ? asset('assets/images/vendor/' . $vendor->photo) : asset('assets/images/vendor/vendor-avatar.png') }}">
                        </div>
                        <p class="shop-name">{{ Str::limit($vendor->shop_name, 29, '...') }}</p>


                    </a>
                @endforeach
            </div>
            <h2 class="product-section-title mt--0 justify-end max-390  padding-0 show-on-mobile-flex">
                <a class="" type="button" href="{{ route('frontend.vendors_new') }}">Смотреть все
                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="17" viewBox="0 0 10 17" fill="none" style="margin-left: 12px;">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.96967 16.5232C0.676777 16.2209 0.676777 15.7307 0.96967 15.4284L7.43934 8.75L0.96967 2.07163C0.676777 1.76929 0.676777 1.2791 0.96967 0.976757C1.26256 0.674416 1.73744 0.674416 2.03033 0.976757L9.03033 8.20256C9.32322 8.5049 9.32322 8.9951 9.03033 9.29744L2.03033 16.5232C1.73744 16.8256 1.26256 16.8256 0.96967 16.5232Z" fill="#752914"/>
                    </svg>
                </a>
            </h2>
        </div>
    </div>



{{--        @if ($ps->third_left_banner == 1)--}}
{{--            <div class="section-color--1">--}}
{{--                <div class="section-color newsletter-wrapper ">--}}
{{--                    <div class="container ">--}}
{{--                        <label class="h4" for="newsLetter">{{ __('Sign Up To News latter') }}</label>--}}
{{--                        <form action="{{ route('front.subscribe') }}" class="subscribe-form subscribeform  position-relative"--}}
{{--                            method="POST">--}}
{{--                            <input id="newsLetter" class="form-control rounded-pill mb-0" type="text"--}}
{{--                                placeholder="{{ __('Enter your email') }}" aria-label="Address" name="email">--}}
{{--                            <button type="submit" class="btn-var--1">{{ __('Send') }}</button>--}}
{{--                        </form>--}}

{{--                    </div>--}}

{{--                </div>--}}
{{--            </div>--}}
{{--        @endif--}}
    <div id="extraData">
        <div class="text-center">
            <img src="{{ asset('assets/images/' . $gs->loader) }}">
        </div>
    </div>


    @if (isset($visited))
        @if ($gs->is_cookie == 1)
            <div class="cookie-bar-wrap show">
                <div class="container d-flex justify-content-center">
                    <div class="col-xl-10 col-lg-12">
                        <div class="row justify-content-center">
                            <div class="cookie-bar">
                                <div class="cookie-bar-text">
                                    {{ __('The website uses cookies to ensure you get the best experience on our website.') }}
                                </div>
                                <div class="cookie-bar-action">
                                    <button class="btn btn-primary btn-accept">
                                        {{ __('GOT IT!') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif
    <!-- Scroll to top -->
    <a href="#" class="scroller text-white" id="scroll"><i class="fa fa-angle-up"></i></a>
    <!-- End Scroll To top -->

@endsection
@section('script')
    <script>
        let checkTrur = 0;
        $(window).on('scroll', function() {

            if (checkTrur == 0) {
                $('#extraData').load('{{ route('front.extraIndex') }}');
                checkTrur = 1;
            }
        });
        var owl = $('.home-slider').owlCarousel({
            loop: true,
            nav: false,
            dots: true,
            items: 1,
            autoplay: true,
            margin: 0,
            animateIn: 'fadeInDown',
            animateOut: 'fadeOutUp',
            mouseDrag: false,
        })


        $(document).ready(function() {
            $(window).bind("pageshow", function() {
                $('#category_input_id').val('');
                $('#category_input_parent').val('');
                $('#category_input_type').val('');
            });

        })
        $(document).ready(function() {
            $(window).bind("pageshow", function() {
                $('#mobile_category_input_id').val('');
                $('#mobile_category_input_parent').val('');
                $('#mobile_category_input_type').val('');
            });

        })
    </script>
@endsection
