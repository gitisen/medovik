@extends('layouts.front')
@section('content')
    @include('partials.global.common-header')
    <!-- breadcrumb -->
    <div class="full-row ctm-checking-phone-parent">
        <div class="container">
            <div class="row text-center text-white">
{{--                <div class="col-12">--}}
{{--                    <h3 class="mb-2">{{ __('Проверка телефона') }}</h3>--}}
{{--                </div>--}}
{{--                <div class="col-12">--}}
{{--                    <nav aria-label="breadcrumb">--}}
{{--                        <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">--}}
{{--                            <li class="breadcrumb-item"><a href="{{ route('front.index') }}">{{ __('Home') }}</a></li>--}}
{{--                            <li class="breadcrumb-item active" aria-current="page">{{ __('Проверка телефона') }}</li>--}}
{{--                        </ol>--}}
{{--                    </nav>--}}
{{--                </div>--}}
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
    <!--==================== Registration Form Start ====================-->
    <div class="full-row ctm-checking-phone">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="woocommerce">
                        <div class="row">
                            <div class="form-container">
                                <div class="registration-form">
                                    @include('includes.admin.form-login')
                                    <h3>{{ __('Проверка телефона') }}</h3>
                                    <form id="Verifiform111" action="{{route('user.phoneverify.forgot.submit')}}" method="POST">
                                        {{ csrf_field() }}
                                        <div>
{{--                                            <label for="reg_email">{{ __('код') }}<span class="required">*</span></label>--}}
                                            <input type="number" name="phone_code" class="form-control border code_fill " hidden placeholder="{{ __('присланный код') }}">
                                            <div class="input_groups_verify">
                                                <input name="1" type="text" autocomplete="off" maxlength="1" placeholder="-">
                                                <input name="2" type="text" autocomplete="off" maxlength="1" placeholder="-">
                                                <input name="3" type="text" autocomplete="off" maxlength="1" placeholder="-">
                                                <input name="4" type="text" autocomplete="off" maxlength="1" placeholder="-">
                                            </div>
                                        </div>
{{--                                        <p>{{ __('напишите код который отправлен вам') }}</p>--}}
                                          <div class="d-flex justify-content-center">
                                              <p class="new-code submit-btn for_ajax_check ">Отправить код повторно</p>
                                          </div>
                                        <div class="verify-phone-footer">
                                            <input class="authdata" type="hidden" value="{{ __('Ошибка проверки...')}}">
                                            <input type="hidden" id="count_sub" name="count_sub" value="{{Session::get('count_cl_sub')}}">
                                            <button type="submit" class=" submit-btn fill_submit_code" name="register" value="Register">Далее</button>
                                            <a  href="javascript:history.back()" class="register_back">Назад</a>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @php $num=Session::get('count_click');@endphp

    @include('partials.global.common-footer')
@endsection
@section('script')

    <script>
        $('.for_ajax_check').on('click',function () {
            let count="{{$num}}";
            $.ajax({
                type: "get",
                url: "{{route('user.resendcode')}}",
                data:{count:count },
                success:function(data){
                    console.log(data);
                    if (data == 12) {
                        toastr.success("Your new verification code has been sent.");
                    }
                    if (data==10) {
                        window.location = '/user/login';
                    }
                    if (data==11) {
                        toastr.error("Something wrong please try again later.");
                    }
                }
            });
        })



        var vcode = (function(){
            var $inputs = $(".input_groups_verify").find("input");
            $inputs.on('keyup', processInput);
            function processInput(e) {
                var x = e.charCode || e.keyCode;
                if( (x == 8 || x == 46) && this.value.length == 0) {
                    var indexNum = $inputs.index(this);
                    if(indexNum != 0) {
                        $inputs.eq($inputs.index(this) - 1).focus();
                    }
                }

                if( ignoreChar(e) )
                    return false;
                else if (this.value.length == this.maxLength) {
                    $(this).next('input').focus();
                }
            }
            function ignoreChar(e) {
                var x = e.charCode || e.keyCode;
                if (x == 37 || x == 38 || x == 39 || x == 40 )
                    return true;
                else
                    return false
            }

        })();
    </script>

@endsection
