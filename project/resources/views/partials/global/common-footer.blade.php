@if($ps->third_left_banner==1)
    <!--==================== Newsleter Section Start ====================-->

    <div class="section-color--1 ">
    {{-- /* footer under space fix part 2-^----------------^--- */ --}}

{{--        <div class="section-color newsletter-wrapper">--}}
{{--            <div class="container ">--}}
{{--                <label class="h4" for="newsLetter" >{{__('Sign Up To News latter')}}</label>--}}
{{--                <form action="{{route('front.subscribe')}}" class="subscribe-form subscribeform  position-relative" method="POST">--}}
{{--                    @csrf--}}
{{--                    <input id="newsLetter" class="form-control rounded-pill mb-0" type="text" placeholder="Введите адрес эл. почты"--}}
{{--                           aria-label="Address" name="email">--}}
{{--                    <button type="submit" class="btn-var--1">{{__('Send')}}</button>--}}
{{--                </form>--}}

{{--            </div>--}}

{{--        </div>--}}
    </div>
    <!--==================== Newsleter Section End ====================-->
@endif

<!--==================== Footer Section Start ====================-->
<footer class="footer-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6 contact-section">
                <div class="footer-widget">
                    <div class="footer-logo " style="margin-bottom: 23px;">
                        <a href="{{ route('front.index') }}">
                            <img class="lazy" data-src="{{ asset('assets/images/'.$gs->footer_logo) }}"  alt="Image not found!"/>
                        </a>
                        @if($ps->phone != null)
                            <span class="tag-line">{{ $ps->tagline }}</span>
                        @endif
                    </div>
                    <div class="widget-ecommerce-contact">
                        @if($ps->phone != null)
                            <div class="phone-number mb--25">
                                <i class="ico ico-phone"></i>
                                <a href="tel:{{ $ps->phone }}">{{ $ps->phone }}</a>
                            </div>
                        @endif
                        {{--@if($ps->street != null)
                        <span class="h6 text-secondary mt-2">{{ __('Address :') }}</span>
                        <div class="text-general">{{ $ps->street }}</div>
                        @endif--}}
                        @if($ps->email != null)
                            {{--<span class="h6 text-secondary mt-2">{{ __('Email :') }}</span>--}}
                            <div class="email">
                                <i class="ico ico-email"></i>
                                <a href="mailto:{{ $ps->email }}">{{ $ps->email }}</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
{{--            <div class="col-lg-2 col-md-6 flor flor-1">--}}
{{--                <div class="footer-widget category-widget ">--}}
{{--                    <ul>--}}
{{--                        @foreach(DB::table('pages')->where('footer','=',1)->get() as $data)--}}
{{--                            @if ($data->slug != 'privacy' && $data->slug != 'terms' && $data->slug != 'about')--}}
{{--                                <li><a href="{{ route('front.vendor',$data->slug) }}">{{ $data->title }}</a></li>--}}
{{--                            @endif--}}
{{--                        @endforeach--}}
{{--                    </ul>--}}
{{--                </div>--}}
{{--            </div>--}}
            <div class="col-lg-6 col-md-6 flor flor-2">
                <div class="footer-widget widget-nav ">
                    <ul>
                        @foreach(DB::table('pages')->where('footer','=',1)->get() as $data)
                            {{-- @if ($data->slug != 'privacy' && $data->slug != 'terms' && $data->slug != 'about') --}}
                                <li><a href="{{ route('front.vendor',$data->slug) }}">{{ $data->title }}</a></li>
                            {{-- @endif --}}
                        @endforeach
                    </ul>
                </div>
            </div>
            {{-- <div class="col-lg-2 col-md-6 flor flor-3">
                <div class="footer-widget widget-nav ">
                    <ul>
                        @if($ps->faq == 1)
                            <li>
                                <a href="{{ route('front.faq') }}">ЧАВО</a>
                            </li>
                        @endif
                        <li>
                            <a href="{{ route('front.vendor', 'about') }}">О нас</a>
                        </li>
                        <li>
                            @if($ps->contact == 1)
                                <a href="{{ route('front.contact') }}">Связаться с нами</a>
                            @endif
                        </li>
                    </ul>
                </div>
            </div> --}}
            {{-- <div class="col-lg-3 col-md-6 flor flor-4">
                <div class="footer-widget category-widget ">
                    <ul>
                        @foreach(DB::table('pages')->where('footer','=',1)->get() as $data)
                            @if ($data->slug == 'privacy' || $data->slug == 'terms')
                                <li><a href="{{ route('front.vendor',$data->slug) }}">{{ $data->title }}</a></li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div> --}}
        </div>
    </div>
</footer>
<!--==================== Footer Section End ====================-->

<!--==================== Copyright Section Start ====================-->
<div class="sub-footer-part">
    <div class="container">
        <span >{{ $gs->copyright }}</span>
        <span class="powered-by">{{__('Powered by')}} <a href="https://www.apricotspace.com" target="_blank"><i class="apricot-space"></i></span></a>
    </div>
</div>
<!--==================== Copyright Section End ====================-->

@if(isset($visited))

    @if($gs->is_cookie == 1)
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
