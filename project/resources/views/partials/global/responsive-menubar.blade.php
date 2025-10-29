@if (Auth::check())
    <div class="top-header-bar--main-nav container d-lg-block d-none flex-row_space-between user-logged-in">
@else
    <div class="top-header-bar--main-nav container d-lg-block d-none flex-row_space-between user-logged-out">
@endif


    <nav class="main-navbar navbar navbar-expand-lg nav-dark nav-primary-hover nav-line-active">
        <a class="logo-holder" href="{{ route('front.index') }}">
            <img class="nav-logo lazy" data-src="{{ asset('assets/images/'.$gs->logo) }}" alt="Image not found !">
        </a>
{{--        <button class="navbar-toggler" type="button" data-toggle="collapse"--}}
{{--                data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"--}}
{{--                aria-expanded="false" aria-label="Toggle navigation">--}}
{{--            <i class="flaticon-menu-2 flat-small text-primary"></i>--}}
{{--        </button>--}}

        <input id="toggleTheMobileMenu" type="checkbox">
        <div class="collapse navbar-collapse main-nav-wrapper-wrap mobile-header" id="navbarSupportedContent">
            <label aria-label="Toggle navigation" class="mobile-nav-overlay show-on-mobile" for="toggleTheMobileMenu">

            </label>
            <div class="main-nav-wrapper">
                <div class="mobile-nav-header">
                    <a class="navbar-brand" href="{{ route('front.index') }}">
                        <img class="nav-logo lazy"
                             data-src="{{ asset('assets/images/'.$gs->logo) }}"
                             alt="Image not found !">
                    </a>
                    <label aria-label="Toggle navigation" class="close-navbar" for="toggleTheMobileMenu">
                        <i class="ico ico-close-mask"></i>
                    </label>
                </div>
                @php $route_name = Route::currentRouteName(); @endphp
                <ul class="main-navbar-nav">
                    <li {{ $route_name == 'front.category' ? 'class=curent-page' : ''}}>
                        <a href="{{ route('front.category') }}">{{__('All Products')}}</a>
                    </li>
                    <li {{ $route_name == 'frontend.vendors' ? 'class=curent-page' : ''}}>
                        <a  href="{{ route('frontend.vendors') }}">{{__('Vendors')}}</a>
                    </li>
                    <li {{ $route_name == 'front.vendor' ? 'class=curent-page' : ''}}>
                        <a  href="{{ route('front.vendor', 'about') }}">{{__('About us')}}</a>
                    </li>
                    @foreach(DB::table('pages')->where('header','=',1)->get() as $data)
                        @if ($data->slug != 'about')
                            <li >
                                <a href="{{ route('front.vendor',$data->slug) }}">{{ $data->title }}</a>
                            </li>
                        @endif
                    @endforeach
                    {{-- @if (Auth::check())
                        @if (!Auth::user()->IsVendor())
                            <li>
                                <a href="{{ route('user-dashboard') }}">{{ __('User Panel') }}</a>
                            </li>
                        @endif
                        @if (Auth::user()->IsVendor())
                            <li>
                                <a href="{{ route('vendor.dashboard') }}">{{ __('Vendor Panel') }}</a>
                            </li>
                        @endif
                        <li>
                            <a href="{{ route('user-profile') }}">{{ __('Edit Profile') }}</a>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('user.login') }}">{{ __('Личный кабинет') }}</span></a>
                        </li>
                        <li>
                            <a href="{{ route('user.login') }}">{{ __('Кондитерам') }}</a>
                        </li>
                    @endif --}}
                </ul>
            </div>

        </div>
    </nav>
    <div class="header-right-part flex-row_space-between">
        <div class="cart-overlay"></div>
        <div class="header-cart-1">
            {{--{{Route::current()->getName() != 'front.cart' ? 'id="openCartPopupBtn"' : 'id="not-work"'}}--}}
            <a {{$route_name != 'front.cart' ? ' id=openCartPopupBtn ' : ' id=not_work '}}href="{{ route('front.cart') }}" class="cart has-cart-data" title="Перейти в Корзину">
                <div class="header-cart__button flex-row_space-between">
                    <i class="ico shoping-cart"></i>
                    <span class="header-cart-count"
                          id="cart-count">{{ Session::has('cart') ? count(Session::get('cart')->items) : '0' }}</span>
                </div>
                <div class="cart-wrap">
                    <div class="cart-text">Cart</div>
                    <span class="header-cart-count">{{ Session::has('cart') ? count(Session::get('cart')->items) : '0' }}</span>
                </div>
            </a>
            @if(Route::current() && Route::current()->uri() != 'carts')
            @include('load.cart')
            @endif
        </div>
        <div  class="my-account-dropdown position-relative">
            <a id="personalAreaBtn" href="my-account.html" class="has-dropdown">
                @if (Auth::check())
                        {{-- <img class="user lazy"  data-src="{{ asset('assets/images/img/avatar.svg'.Auth::user()->photo) }}" alt=""> --}}
                        {{-- <img class="user lazy"  src="/assets/images/img/avatar.svg" alt="avatar"/> --}}
                @else
                    <span class="btn-var--1 mobile-hidden">{{__('Personal area user')}}</span>
                    <img class="user lazy mobile-user"  src="/assets/images/img/customer.svg" alt="avatar"/>
                    {{--<i class="flaticon-user-3 flat-mini mx-auto text-dark"></i>--}}
                @endif
            </a>
            <ul class="my-account-popup dropdown-styles">
                @if (Auth::check())
                    @if (!Auth::user()->IsVendor())
                        <li>
                            <a href="{{ route('user-dashboard') }}">
                                <span class="menu-item-text">{{ __('User Panel') }}</span>
                            </a>
                        </li>
                    @endif
                    @if (Auth::user()->IsVendor())
                        <li>
                            <a href="{{ route('vendor.dashboard') }}">
                                <span class="menu-item-text">{{ __('Vendor Panel') }}</span>
                            </a>
                        </li>
                    @endif
                    <li>
                        <a href="{{ route('user-profile') }}">
                            <span class="menu-item-text">{{ __('Edit Profile') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('user-logout') }}">
                            <span class="menu-item-text">{{ __('Logout') }}</span>
                        </a>
                    </li>

                @else
                    <li>
                        <a href="{{ route('user.login',['type'=>'user']) }}">
                            <span  class="menu-item-text sign-in">{{ __('Login as customer') }}</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('user.register') }}">
                            <span class="menu-item-text join">{{ __('Register') }}</span>
                        </a>
                    </li>
                @endif

            </ul>
        </div>
        <div  class="my-account-dropdown position-relative">
            <a id="vendorAreaBtn" href="#" class="has-dropdown">
                @if (Auth::check())
                        {{-- <img class="user lazy"  data-src="{{ asset('assets/images/img/avatar.svg'.Auth::user()->photo) }}" alt=""> --}}
                        <img class="user lazy"  src="{{Auth::user()->IsVendor() ? '/assets/images/img/conditer.svg' : '/assets/images/img/customer.svg'}}" alt="avatar"/>
                @else
                    <span class="btn-var--2 mobile-hidden">{{__('Personal area vendor')}}</span>
                    <img class="user lazy mobile-user"  src="/assets/images/img/conditer.svg" alt="avatar"/>
                    {{--<i class="flaticon-user-3 flat-mini mx-auto text-dark"></i>--}}
                @endif
            </a>
            <ul class="my-account-popup dropdown-styles">
                @if (Auth::check())
                    @if (!Auth::user()->IsVendor())
                        <li>
                            <a href="{{ route('vendor.login') }}">
                                <span class="menu-item-text">{{ __('User Panel') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('user-profile') }}">
                                <span class="menu-item-text">{{ __('Edit Profile') }}</span>
                            </a>
                        </li>
                    @endif
                    @if (Auth::user()->IsVendor())
                        <li>
                            <a href="{{ route('vendor.dashboard') }}">
                                <span class="menu-item-text">{{ __('Vendor Panel') }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('vendor-profile') }}">
                                <span class="menu-item-text">{{ __('Edit Profile') }}</span>
                            </a>
                        </li>
                    @endif
                    <li>
                        <a href="{{ route('user-logout') }}">
                            <span class="menu-item-text">{{ __('Logout') }}</span>
                        </a>
                    </li>

                @else
                    <li>
                        <a href="{{ route('vendor.login',['type'=>'vendor']) }}">
                            <span  class="menu-item-text sign-in">{{ __('Login as vendor') }}</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('vendor.register') }}">
                            <span class="menu-item-text join">{{ __('Register') }}</span>
                        </a>
                    </li>
                @endif

            </ul>
        </div>

        <label aria-label="Toggle navigation" class="navbar-toggle mobile-burger" for="toggleTheMobileMenu">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="18" viewBox="0 0 22 18" fill="none">
                <path d="M20.6109 17.3885H1.41092C0.982171 17.3885 0.586098 17.1598 0.371652 16.7885C0.157366 16.4173 0.157366 15.9598 0.371652 15.5885C0.586116 15.2173 0.982166 14.9885 1.41092 14.9885H20.6109C21.0397 14.9885 21.4357 15.2173 21.6502 15.5885C21.8645 15.9598 21.8645 16.4173 21.6502 16.7885C21.4357 17.1598 21.0397 17.3885 20.6109 17.3885ZM21.8109 8.98854C21.8109 8.67033 21.6845 8.36495 21.4595 8.13999C21.2345 7.91503 20.9291 7.78856 20.6109 7.78856H6.21094C5.78219 7.78856 5.38612 8.01731 5.17167 8.38856C4.95739 8.75981 4.95739 9.21732 5.17167 9.58856C5.38614 9.95981 5.78219 10.1886 6.21094 10.1886H20.6109C20.9292 10.1886 21.2345 10.0621 21.4595 9.83713C21.6845 9.61213 21.8109 9.30676 21.8109 8.98859V8.98854ZM21.8109 1.78854C21.8109 1.47033 21.6845 1.16495 21.4595 0.939991C21.2345 0.715031 20.9291 0.588562 20.6109 0.588562H11.0109C10.5822 0.588562 10.1861 0.817312 9.97168 1.18856C9.75739 1.55981 9.75739 2.01732 9.97168 2.38856C10.1861 2.75981 10.5822 2.98856 11.0109 2.98856H20.6109C20.9292 2.98856 21.2345 2.86213 21.4595 2.63713C21.6845 2.41213 21.8109 2.10676 21.8109 1.78858V1.78854Z" fill="url(#paint0_linear_9215_24473)"/>
                <defs>
                    <linearGradient id="paint0_linear_9215_24473" x1="21.8109" y1="0.588562" x2="-1.14605" y2="2.711" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#FFAF36"/>
                        <stop offset="1" stop-color="#FF9332"/>
                    </linearGradient>
                </defs>
            </svg>
        </label>
    </div>



</div>
</div>
{{--<div class="header-sticky bg-light py-10">--}}

{{--    <div class="containe">--}}
{{--        @include('partials.global.top-header')--}}
{{--        <div class="row align-items-center">--}}

{{--            <div class="col-xl-7 col-md-9">--}}

{{--                <nav class="navbar navbar-expand-lg nav-dark nav-primary-hover nav-line-active">--}}
{{--                    <a class="navbar-brand" href="{{ route('front.index') }}"><img class="nav-logo lazy"--}}
{{--                                                                                   data-src="{{ asset('assets/images/'.$gs->logo) }}"--}}
{{--                                                                                   alt="Image not found !"></a>--}}
{{--                    <div class="collapse navbar-collapse" id="navbarSupportedContent">--}}
{{--                        <ul class="navbar-nav ms-md-5">--}}
{{--                            <li class="nav-item dropdown mega-dropdown">--}}
{{--                                <a class="nav-link dropdown-toggle"--}}
{{--                                   href="{{ route('front.category') }}">{{ __('Product') }}</a>--}}
{{--                            </li>--}}
{{--                            <li class="nav-item mega-dropdown">--}}
{{--                                <a class="nav-link dropdown-toggle"--}}
{{--                                   href="{{ route('frontend.vendors') }}">{{ __('Vendors') }}</a>--}}
{{--                            </li>--}}
{{--                            <li class="nav-item dropdown ">--}}
{{--                                <a class="nav-link dropdown-toggle"--}}
{{--                                   href="{{ route('front.vendor', 'about') }}">{{ __('About us') }}</a>--}}
{{--                            </li>--}}
{{--                            @foreach(DB::table('pages')->where('header','=',1)->get() as $data)--}}
{{--                                @if ($data->slug != 'about')--}}
{{--                                    <li class="nav-item dropdown ">--}}
{{--                                        <a class="nav-link dropdown-toggle"--}}
{{--                                           href="{{ route('front.vendor',$data->slug) }}">{{ $data->title }}</a>--}}
{{--                                    </li>--}}
{{--                                @endif--}}
{{--                            @endforeach--}}
{{--                        </ul>--}}
{{--                    </div>--}}
{{--                </nav>--}}
{{--            </div>--}}
{{--            <div class="col-xl-5 col-md-3">--}}
{{--                <div class="d-flex align-items-center h-100 md-py-10">--}}

{{--                    <div class="col-xxl-3 col-xl-4 col-lg-3 col-6 order-lg-3">--}}
{{--                        <div class="d-flex align-items-center justify-content-end h-100 md-py-10">--}}

{{--                            <div class="sign-in position-relative font-general my-account-dropdown">--}}
{{--                                <a href="my-account.html"--}}
{{--                                   class="has-dropdown d-flex align-items-center text-dark text-decoration-none"--}}
{{--                                   title="My Account">--}}
{{--                                    @if (Auth::check())--}}
{{--                                        <img class="img-fluid user lazy"--}}
{{--                                             data-src="{{ Auth::user()->photo? asset('assets/images/users/'.Auth::user()->photo) : '<i class="flaticon-user-3 flat-mini mx-auto text-dark"></i>' }}"--}}
{{--                                             alt="">--}}
{{--                                    @else--}}
{{--                                        <i class="flaticon-user-3 flat-mini mx-auto text-dark"></i>--}}
{{--                                    @endif--}}
{{--                                </a>--}}
{{--                                <ul class="my-account-popup">--}}
{{--                                    @if (Auth::check())--}}

{{--                                        <li><a href="{{ route('user-dashboard') }}"><span--}}
{{--                                                    class="menu-item-text">{{ ('User Panel') }}</span></a></li>--}}
{{--                                        @if (Auth::user()->IsVendor())--}}
{{--                                            <li><a href="{{ route('vendor.dashboard') }}"><span--}}
{{--                                                        class="menu-item-text">{{ __('Vendor Panel') }}</span></a></li>--}}
{{--                                        @endif--}}
{{--                                        <li><a href="{{ route('user-profile') }}"><span--}}
{{--                                                    class="menu-item-text">{{ __('Edit Profile') }}</span></a></li>--}}
{{--                                        <li><a href="{{ route('user-logout') }}"><span--}}
{{--                                                    class="menu-item-text">{{ __('Logout') }}</span></a></li>--}}

{{--                                    @else--}}
{{--                                        <li><a href="{{ route('user.login') }}"><span--}}
{{--                                                    class="menu-item-text sign-in">{{ __('Sign in') }}</span></a></li>--}}

{{--                                        <li><a href="{{ route('user.register') }}"><span--}}
{{--                                                    class="menu-item-text join">{{ __('Join') }}</span></a></li>--}}
{{--                                    @endif--}}
{{--                                </ul>--}}
{{--                            </div>--}}
{{--                            <div class="header-cart-1">--}}
{{--                                <a href="{{ route('front.cart') }}" class="cart has-cart-data" title="Перейти в Корзину">--}}
{{--                                    <div class="cart-icon"><i class="flaticon-shopping-cart flat-mini"></i> <span--}}
{{--                                            class="header-cart-count"--}}
{{--                                            id="cart-count1">{{ Session::has('cart') ? count(Session::get('cart')->items) : '0' }}</span>--}}
{{--                                    </div>--}}
{{--                                    <div class="cart-wrap">--}}
{{--                                        <div class="cart-text">Cart</div>--}}
{{--                                        <span--}}
{{--                                            class="header-cart-count">{{ Session::has('cart') ? count(Session::get('cart')->items) : '0' }}</span>--}}
{{--                                    </div>--}}
{{--                                </a>--}}
{{--                                @include('load.cart')--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="nav-leftpush-overlay">--}}
{{--                        <nav class="navbar navbar-expand-lg nav-general nav-primary-hover">--}}
{{--                            <button type="button" class="push-nav-toggle d-lg-none border-0">--}}
{{--                                <i class="flaticon-menu-2 flat-small text-primary"></i>--}}
{{--                            </button>--}}
{{--                            <div class="navbar-slide-push transation-this">--}}
{{--                                @if (Auth::user())--}}

{{--                                    <div--}}
{{--                                        class="login-signup bg-secondary d-flex justify-content-between py-10 px-20 align-items-center">--}}
{{--                                        <a href="{{ route('user-dashboard') }}"--}}
{{--                                           class="d-flex align-items-center text-white">--}}

{{--                                            <span>{{ __('Dashboard') }}</span>--}}
{{--                                        </a>--}}
{{--                                        <span class="slide-nav-close"><i--}}
{{--                                                class="flaticon-cancel flat-mini text-white"></i></span>--}}
{{--                                    </div>--}}

{{--                                @else--}}

{{--                                    <div--}}
{{--                                        class="login-signup bg-secondary d-flex justify-content-between py-10 px-20 align-items-center">--}}
{{--                                        <a href="{{ route('user.login') }}"--}}
{{--                                           class="d-flex align-items-center text-white">--}}
{{--                                            <i class="flaticon-user flat-small me-1"></i>--}}
{{--                                            <span>{{ __('Login') }}</span>--}}
{{--                                        </a>--}}
{{--                                        <a href="{{ route('user.register') }}"--}}
{{--                                           class="d-flex align-items-center text-white">--}}
{{--                                            <i class="flaticon-user flat-small me-1"></i>--}}
{{--                                            <span>{{ __('Signup') }}</span>--}}
{{--                                        </a>--}}
{{--                                        <span class="slide-nav-close"><i--}}
{{--                                                class="flaticon-cancel flat-mini text-white"></i></span>--}}
{{--                                    </div>--}}

{{--                                @endif--}}

{{--                                <div class="menu-and-category">--}}
{{--                                    <ul class="nav nav-pills wc-tabs" id="menu-and-category" role="tablist">--}}
{{--                                        <li class="nav-item" role="presentation">--}}
{{--                                            <a class="nav-link active" id="pills-push-menu-tab" data-bs-toggle="pill"--}}
{{--                                               href="#pills-push-menu" role="tab" aria-controls="pills-push-menu"--}}
{{--                                               aria-selected="true">{{ __('Menu') }}</a>--}}
{{--                                        </li>--}}
{{--                                        <li class="nav-item" role="presentation">--}}
{{--                                            <a class="nav-link" id="pills-push-categories-tab" data-bs-toggle="pill"--}}
{{--                                               href="#pills-push-categories" role="tab"--}}
{{--                                               aria-controls="pills-push-categories"--}}
{{--                                               aria-selected="true">{{ __('Categories') }}</a>--}}
{{--                                        </li>--}}
{{--                                    </ul>--}}
{{--                                    <div class="tab-content" id="menu-and-categoryContent">--}}
{{--                                        <div--}}
{{--                                            class="tab-pane fade show active woocommerce-Tabs-panel woocommerce-Tabs-panel--description"--}}
{{--                                            id="pills-push-menu" role="tabpanel" aria-labelledby="pills-push-menu-tab">--}}
{{--                                            <div class="push-navbar">--}}
{{--                                                <ul class="navbar-nav">--}}
{{--                                                    <li class="nav-item">--}}
{{--                                                        <a class="nav-link"--}}
{{--                                                           href="{{ route('frontend.vendors') }}">{{ __('Vendors') }}</a>--}}
{{--                                                    </li>--}}
{{--                                                    <li class="nav-item ">--}}
{{--                                                        <a class="nav-link"--}}
{{--                                                           href="{{ route('front.category') }}">{{ __('PRODUCT') }}</a>--}}
{{--                                                    </li>--}}
{{--                                                    <li class="nav-item">--}}
{{--                                                        <a class="nav-link"--}}
{{--                                                           href="{{ route('front.vendor', 'about') }}">{{ __('About us') }}</a>--}}
{{--                                                    </li>--}}
{{--                                                    @foreach(DB::table('pages')->where('header','=',1)->get() as $data)--}}
{{--                                                        @if ($data->slug != 'about')--}}
{{--                                                            <li class="nav-item">--}}
{{--                                                                <a class="nav-link"--}}
{{--                                                                   href="{{ route('front.vendor',$data->slug) }}">{{ $data->title }}</a>--}}
{{--                                                            </li>--}}
{{--                                                        @endif--}}
{{--                                                    @endforeach--}}
{{--                                                </ul>--}}
{{--                                                <a href="{{ route('front.category') }}"--}}
{{--                                                   class="p-20 d-block bg-secondary text-white text-uppercase font-600 hover-text-primary text-center">{{ __('Buy now!') }}</a>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                        <div class="tab-pane fade" id="pills-push-categories" role="tabpanel"--}}
{{--                                             aria-labelledby="pills-push-categories-tab">--}}
{{--                                            <div id="woocommerce_product_categories-4"--}}
{{--                                                 class="widget woocommerce widget_product_categories widget-toggle">--}}
{{--                                                <h2 class="widget-title">{{ __('Product categories') }}</h2>--}}
{{--                                                <ul class="product-categories">--}}
{{--                                                    @foreach (App\Models\Category::where('status',1)->get() as $category)--}}

{{--                                                        <li class="cat-item cat-parent">--}}
{{--                                                            <a href="{{route('front.category', $category->slug)}}{{!empty(request()->input('search')) ? '?search='.request()->input('search') : ''}}"--}}
{{--                                                               class="category-link" id="cat">{{ $category->name }}--}}
{{--                                                                <span--}}
{{--                                                                    class="count"></span></a>--}}

{{--                                                            @if($category->subs->count() > 0)--}}
{{--                                                                <span class="has-child"></span>--}}
{{--                                                                <ul class="children">--}}
{{--                                                                    @foreach (App\Models\Subcategory::where('category_id',$category->id)->get() as $subcategory)--}}
{{--                                                                        <li class="cat-item cat-parent">--}}
{{--                                                                            <a href="{{route('front.category', [$category->slug, $subcategory->slug])}}{{!empty(request()->input('search')) ? '?search='.request()->input('search') : ''}}"--}}
{{--                                                                               class="category-link {{ isset($subcat) ? ($subcat->id == $subcategory->id ? 'active' : '') : '' }}">{{$subcategory->name}}--}}
{{--                                                                                <span class="count"></span></a>--}}


{{--                                                                            @if($subcategory->childs->count()!=0)--}}
{{--                                                                                <span class="has-child"></span>--}}
{{--                                                                                <ul class="children">--}}
{{--                                                                                    @foreach (DB::table('childcategories')->where('subcategory_id',$subcategory->id)->get() as $key => $childelement)--}}
{{--                                                                                        <li class="cat-item ">--}}
{{--                                                                                            <a href="{{route('front.category', [$category->slug, $subcategory->slug, $childelement->slug])}}{{!empty(request()->input('search')) ? '?search='.request()->input('search') : ''}}"--}}
{{--                                                                                               class="category-link {{ isset($childcat) ? ($childcat->id == $childelement->id ? 'active' : '') : '' }}"> {{$childelement->name}}--}}
{{--                                                                                                <span--}}
{{--                                                                                                    class="count"></span></a>--}}
{{--                                                                                        </li>--}}
{{--                                                                                    @endforeach--}}
{{--                                                                                </ul>--}}

{{--                                                                            @endif--}}
{{--                                                                        </li>--}}
{{--                                                                    @endforeach--}}
{{--                                                                </ul>--}}
{{--                                                            @endif--}}
{{--                                                        </li>--}}
{{--                                                    @endforeach--}}
{{--                                                </ul>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </nav>--}}
{{--                    </div>--}}

{{--                </div>--}}
{{--            </div>--}}

{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}  

<!-- Modal -->
<div class="modal fade" id="removeItemModal" data-bs-keyboard="false" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
      </div>
      <div class="modal-body text-center">
        <p>Вы уверенны, что хотите удалить этот продукт из корзины?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary removeItemModal__remove" data-bs-dismiss="modal">Да</button>
        <button type="button" class="btn removeItemModal__cancel" data-bs-dismiss="modal">Нет</button>
      </div>
    </div>
  </div>
</div>
