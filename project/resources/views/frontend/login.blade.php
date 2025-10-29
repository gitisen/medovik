@extends('layouts.front')

@section('content')
@include('partials.global.common-header')

<!-- breadcrumb -->
<div class="full-row front-login-parent">
    <div class="container">
        <div class="row text-center text-white">
            <div class="col-12">
                <h3 class="mb-2 text-white">{{ __('Register') }}</h3>
            </div>
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
                        <li class="breadcrumb-item" style="color:black!important;"><a href="{{ route('front.index') }}">{{ __('Home') }}</a></li>
                        <li class="breadcrumb-item active" style="color:black" aria-current="page">{{ __('Login') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb -->

        <div class="full-row front-login ctm-login-page">
            <div class="container">
                <div class="row">
                    <div class="form-container">
                        <div class="woocommerce">
                            <div class="row">
                                <div class="">
                                    <div class="sign-in-form">
                                        <h3>{{($_GET['type'] ?? '') == 'vendor' ?  __('Vendor Login') : __('User Login') }}</h3>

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
                                            <div class="front-login-input-item">
                                                <label for="username">{{ __('Email Address') }}<span class="required">*</span></label>
                                                <div class="d-flex inp-item" style="background:#f8f8f8; border:1px solid var(--theme-gray-color); ">
                                                 <input type="text" name="email" class="form-control"  placeholder="{{ __('Email Address') }}" >
                                                </div>

                                            </div>
                                            <span id="phone_log_vendor"></span>
                                            <div class="front-login-input-item">
                                                <label for="password">{{ __('Password') }}<span class="required">*</span></label>
                                                <span class="password-control">
                                                    <input class="form-control password-control-input" type="password" name="password" id="password" placeholder="{{ __('Type Password') }}" >
                                                    <span class="password-control-eye" role="button"></span>
                                                </span>
                                                <p class="forgot-pass">
                                                    <a href="{{ route('user.forgot') }}"  class="text-secondary">{{ __('Lost your password?') }}</a>
                                                </p>
                                            </div>

                                            <span id="pass_log_vendor"></span>

                                            <input type="hidden" name="modal" value="1">
                                            @if(Session::has('auth-modal'))
                                            <input type="hidden" name="auth_modal" value="1">
                                            @endif
                                            <input id="authdata" type="hidden" value="{{ __('Authenticating...') }}">

                                            <button type="submit" class="woocommerce-form-login__submit btn btn-primary border-0 rounded-0 submit-btn float-none w-100 login-submit" name="login" value="Log in">{{ __('Log in') }}</button>
                                            <div class="d-flex justify-content-center">
                                                <p class="do-you-have-account">
                                                    <a href="{{ route('user.register') }}"  class="text-secondary">{{ __("Don't have any account?") }}</a>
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


@endsection
