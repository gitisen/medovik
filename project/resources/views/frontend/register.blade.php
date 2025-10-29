@extends('layouts.front')

@section('content')
@include('partials.global.common-header')

 <!-- breadcrumb -->
 <div class="full-row front-register-page">
    <div class="container">
        <div class="row text-center text-white">
            <div class="col-12">
                <h3 class="mb-2 text-white">{{ __('Register') }}</h3>
            </div>
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('front.index') }}">{{ __('Home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('Register') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb -->

        <!--==================== Registration Form Start ====================-->
        <div class="full-row front-register ctm-register-page">
            <div class="container">
                <div class="row">
                    <div class="form-container">
                        <div class="woocommerce">
                            <div class="row">
                                <div class="">

                                    <div class="registration-form">
                                        @include('includes.admin.form-login')
                                        <h3>{{ __('Signup Now') }}</h3>
                                        <form id="registerform" action="{{route('user.register')}}" method="POST">
                                            @csrf
                                            <input type="hidden" name="sign" value="sign">
                                            <div class="front-reg-input-item">
                                                <input type="text" name="name" class="form-control" placeholder="{{ __('Full Name') }}"  >
                                            </div>
                                            <span id="name_reg_vendor"></span>
                                            <div class="front-reg-input-item">
                                                <input type="text" name="email" class="form-control"  placeholder="{{ __('Email Address') }}" >
                                            </div>
                                            <span id="email_reg_vendor"></span>
                                            <div class="front-reg-input-item inp-item">
                                                <div class="d-flex register-input-item">
                                                    <div style="display: flex;align-items: center;margin-left:16px;">
                                                        <img src="https://img5.goodfon.ru/wallpaper/nbig/6/5f/russian-flag-russian-flag-russia-flag-of-russia.jpg" alt="" width="24px" height="17px" style="width: 27px; height: 17px">
                                                    </div>
                                                    <p style="margin:0;display:flex;align-items: center; margin-left:2px;">+7</p>
                                                    <input style="border:0px;padding-left: 7px;" type="tel" name="phone"  minlength="10" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');" class="form-control" placeholder="Телефон">
                                                </div>
                                            </div>
{{--                                            <span id="phone_reg_vendor"></span>--}}
{{--                                            <div class="front-reg-input-item">--}}
{{--                                                <input type="text" name="address" class="form-control"   placeholder="{{ __('Address') }}" >--}}
{{--                                            </div>--}}
                                            <span id="local_address_reg_vendor"></span>
                                            <div class="front-reg-input-item password-control">
                                                <input type="password" name="password" class="form-control password-control-input" placeholder="{{ __('Password') }}" >
                                                <span class="password-control-eye" role="button"></span>
                                            </div>
                                            <span id="password_reg_vendor"></span>
                                            <div class="front-reg-input-item password-control">
                                                <input type="password" name="password_confirmation" class="form-control password-control-input"   placeholder="{{ __('Confirm Password') }}" >
                                                <span class="password-control-eye" role="button"></span>
                                            </div>
                                            <span id="password_confirmation_reg_vendor"></span>
                                            @if($gs->is_capcha == 1)
                                                <div class="form-input mb-3">
                                                    {!! NoCaptcha::display() !!}
                                                    {!! NoCaptcha::renderJs() !!}
                                                    @error('g-recaptcha-response')
                                                    <p class="my-2">{{$message}}</p>
                                                    @enderror
                                                </div>
                                             @endif
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="agre" value="1" id="flexCheckChecked" />
                                                <label class="form-check-label" for="flexCheckChecked">{{__('I agree to the processing of personal data')}}</label>
                                            </div>

                                            <input id="processdata" type="hidden" value="{{ __('Processing...') }}">
                                            <button type="submit" class="btn btn-primary float-none w-100 rounded-0 submit-btn front-reg-submit" name="register" value="Register">{{ __('Register') }}</button>

                                        </form>
                                        <p class="do-you-have-acc" style="margin-top: 18px;">
                                            {{ __("Do have any account?") }}<a href="{{ route('user.login') }}"  class="text-secondary"> {{__('Login')}}</a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--==================== Registration Form Start ====================-->
    <!-- Modal -->
    <div class="modal fade" id="vendorCodeSuccessModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content ">
                <div class="modal-header">
                    <h5 class="modal-title">{{__('You have successfully registered to Medovik marketplace!')}}</h5>
                </div>
                <div class="modal-body">
                    {{__('You will receive detailed information about further actions to connect your company to the marketplace Medovik to the email you set during registration.')}}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn reason-close-button" data-dismiss="modal">{{__('Close')}}</button>
                </div>
            </div>
        </div>
    </div>


@include('partials.global.common-footer')
@endsection

@section('script')

    <script src="https://code.jquery.com/ui/1.11.3/jquery-ui.js"></script>

    <script type="text/javascript">

        $('#vendorCodeSuccessModal .reason-close-button').click(function() {
            $('#vendorCodeSuccessModal').modal('hide');
            window.location.href = '/';
        });

    </script>


@endsection
