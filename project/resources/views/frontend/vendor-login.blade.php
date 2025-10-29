@extends('layouts.front')

@section('content')
@include('partials.global.common-header')
<!-- breadcrumb -->
<div class="full-row login-page " style=" background-position: center center; background-size: cover;">
    <div class="container">
        <div class="row text-center text-white">
            <div class="col-12">
                <h3 class="mb-2 text-white">{{ __('Register') }}</h3>
            </div>
            <div class="col-12 d-flex">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
                        <li class="">
                            <a href="{{ route('front.index') }}" style="color:black">{{ __('Home') }}</a>
                            <svg xmlns="http://www.w3.org/2000/svg" width="6" height="10" viewBox="0 0 6 10" fill="none">
                                <path d="M0.874272 0.150125C1.09711 0.150125 1.32111 0.235291 1.49144 0.405624L5.55961 4.45396C5.72411 4.61846 5.81627 4.84129 5.81627 5.07462C5.81627 5.30679 5.72411 5.52962 5.55961 5.69412L1.49144 9.74479C1.14961 10.0855 0.596606 10.0855 0.254772 9.74246C-0.0858941 9.39946 -0.0847275 8.84529 0.257106 8.50462L3.70227 5.07462L0.257106 1.64462C-0.0847275 1.30396 -0.0858941 0.750958 0.254772 0.407958C0.425106 0.235291 0.650272 0.150125 0.874272 0.150125Z" fill="#2C0902"/>
                            </svg>
                        </li>

                        <li class="breadcrumb-item active" aria-current="page">{{ __('Vendor Login') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb -->

        <div class="full-row ctm-login-page">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <div class="woocommerce">
                            <div class="row">
                                <div class="form-container">
                                    <div class="sign-in-form">
                                        <h3>{{__('Vendor Login') }}</h3>

                                    @include('alerts.admin.form-login')

                                    @if(Session::has('auth-modal'))
                                    <div class="alert alert-danger alert-dismissible">

                                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                                                  {{ Session::get('auth-modal') }}
                                    </div>
                                    @endif

                                    @if(Session::has('forgot-modal'))
                                    <div class="alert alert-success alert-dismissible">

                                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                                                  {{ Session::get('forgot-modal') }}
                                    </div>
                                    @endif

                                        <form class="woocommerce-form-login" id="loginform" action="{{ route('user.login.submit') }}" method="POST">
                                            @csrf
                                            <p>
                                                <label for="username">{{ __('Email Address') }}<span class="required">*</span></label>
                                                <div class="d-flex">
                                                   <input type="text" name="email" class="form-control inp-item"  placeholder="{{ __('Email Address') }}" >
                                                </div>
                                            </p>

                                            <span id="phone_log_vendor"></span>
                                            <p class="input-field-parent">
                                                <label for="password">{{ __('Password') }}<span class="required">*</span></label>
                                                <span class="password-control">
                                                    <input class="form-control inp-item password-control-input" type="password" name="password" id="password" placeholder="{{ __('Type Password') }}">
                                                    <span class="password-control-eye" role="button"></span>
                                                </span>
                                                <a href="{{ route('user.forgot') }}"  class="text-secondary forger_pass">{{ __('Lost your password?') }}</a>
                                            </p>
                                            <span id="pass_log_vendor"></span>
                                            <div class="d-flex align-items-center flex-column-reverse">
                                                <p>
                                                    <a href="{{ route('vendor.register') }}"  class="text-secondary have-any-acc">{{ __("Don't have any account?") }}</a>
                                                </p>
                                                <input type="hidden" name="modal"  value="1">
                                                <input type="hidden" name="vendor"  value="1">
                                                <input id="authdata" type="hidden" value="{{ __('Authenticating...') }}">

                                                <button type="submit" class="woocommerce-form-login__submit login-submit" name="login" value="Log in">{{ __('Log in') }}</button>
                                                <p>
                                                </p>

                                            </div>





                                            @if($socialsetting->f_check == 1 || $socialsetting->g_check == 1)
                                                    <div class="social-area text-center">
                                                        <h3 class="title  mt-3">{{ ('OR') }}</h3>
                                                        <p class="text">{{ __('Sign In with social media') }}</p>
                                                        <ul class="social-links">
                                                            @if($socialsetting->f_check == 1)
                                                            <li>
                                                            <a href="{{ route('social-provider','facebook') }}">
                                                                <i class="fab fa-facebook-f"></i>
                                                            </a>
                                                            </li>
                                                            @endif
                                                            @if($socialsetting->g_check == 1)
                                                            <li>
                                                            <a href="{{ route('social-provider','google') }}">
                                                                <i class="fab fa-google-plus-g"></i>
                                                            </a>
                                                            </li>
                                                            @endif
                                                        </ul>
                                                    </div>
					              @endif
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--==================== Login Form Start ====================-->
@includeIf('partials.global.common-footer')
@endsection

@section('script')
<script>

// const phoneInputField = document.querySelector("#phone");
// const phoneInput = window.intlTelInput(phoneInputField, {
//     preferredCountries: ["ru"],
//     // utilsScript:
//     // "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
// });

</script>

@endsection
