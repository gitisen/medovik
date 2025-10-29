@extends('layouts.front')
@section('content')
@include('partials.global.common-header')
<!-- breadcrumb -->
<div class="full-row forgot-pass">
   <div class="container">
      <div class="row text-center text-white">
         <div class="col-12">
            <h3 class="mb-2 text-white">{{ __('Forget Password') }}</h3>
         </div>
      </div>
       <div class="col-12 ">
           <nav aria-label="breadcrumb">
               <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
                   <li class="breadcrumb-item"><a href="{{ route('front.index') }}">Главная страница</a></li>
                   <li class="breadcrumb-item active" aria-current="page">Забыли пароль</li>
               </ol>
           </nav>
       </div>
   </div>
</div>
<div class="container">

</div>

<!-- breadcrumb -->
<!--==================== Registration Form Start ====================-->
<div class="full-row ctm-forgot-pass-page">
   <div class="container">
      <div class="row">
         <div class="col">
            <div class="woocommerce">
               <div class="row">
                <div class="form-container">
                    <div class="forgot-password">
                        <div class="forgot-password-inner">
                            @include('includes.admin.form-login')
                            <h3>Забыли пароль</h3>

                            <form id="forgotform" action="{{route('user.forgot.submit')}}" method="POST">
                                {{ csrf_field() }}
                                {{--                           <p>--}}
                                {{--                              <label for="reg_email">{{ __('Email address') }}<span class="required">*</span></label>--}}
                                {{--                              <input type="email" name="email" class="form-control border" placeholder="{{ __('Enter Email Address') }}" id="reg_email"  required="">--}}
                                {{--                           </p>--}}
                                <p>
                                    <label for="username">{{ __('Email Address') }} <span class="required">*</span></label>
                                <div class="d-flex inp-item">
                                    <input type="text" name="email" class="form-control"  placeholder="{{ __('Email Address') }}" >
                                </div>
                                </p>

                                {{--                           <p>{{ __('A password will be sent to your email address.') }}</p>--}}
                                <p>
                                    <input class="authdata" type="hidden" value="{{ __('Checking...')}}">
                                    <button type="submit" class="forgot-submit-btn" name="register" value="Register">Подтвердить</button>
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<!--==================== Registration Form Start ====================-->
@include('partials.global.common-footer')
@endsection
@section('script')
@endsection
