@extends('layouts.front')

@section('content')
@include('partials.global.common-header')

<!-- breadcrumb -->
<div class="full-row reg-page  py-5" style=" background-position: center center; background-size: cover;">
    <div class="container">
        <div class="row text-center text-white">
            <div class="col-12">
                <h3 class="mb-2 text-white">{{ __('Register') }}</h3>
            </div>
            <div class="col-12">
                <nav aria-label="breadcrumb" class="d-flex">
                    <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
                        <li class="breadcrumb-item" style="color:black!important;"><a href="{{ route('front.index') }}">{{ __('Home') }}</a></li>
                        <li class="breadcrumb-item active" style="color:black" aria-current="page">{{ __('Vendor Register') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb -->
        <!--==================== Registration Form Start ====================-->
        <div class="full-row ctm-register-page">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <div class="woocommerce">
                            <div class="row">
                                <div class="unic_vendor-register">
                                    <div class="registration-form">
                                        @include('includes.admin.form-login')
                                        <h3>{{ __('Vendor Registration') }}</h3>
                                        <form id="registerformv" action="{{route('user-register-submit')}}" method="POST">
                                            @csrf
                                            {{-- <p>
                                                <input type="text" name="shop_name" class="form-control" placeholder="{{ __('Shop Name') }}"  >
                                            </p> --}}
                                            <span id="name_reg_vendor"></span>
                                            <p>
                                                <input type="text" name="confectionery_name_full" class="form-control" placeholder="{{ __('Confectionery Name Full') }}"  >
                                            </p>
                                            <span id="confectionery_name_full_reg_vendor"></span>
{{--                                            <p>--}}
{{--                                                <input type="text" name="confectionery_name_abbreviated" class="form-control" placeholder="{{ __('Confectionery Name Abbreviated') }}" >--}}
{{--                                            </p>--}}
{{--                                            <span id="confectionery_name_abbreviated_reg_vendor"></span>--}}
{{--                                            <p>--}}
{{--                                                <input type="text" class="input-field form-control" name="auth_person_fullname" placeholder="{{ __("ФИО лица уполномоченного представлять компанию") }}">--}}
{{--                                            </p>--}}
{{--                                            <p>--}}
{{--                                                <input type="text" class="input-field form-control" name="auth_person_fullname_rod" placeholder="{{ __("ФИО лица уполномоченного представлять компанию в родительском падеже") }}">--}}
{{--                                            </p>--}}
{{--                                            <p>--}}
{{--                                                <input type="text" class="input-field form-control" name="auth_person_doc" placeholder="{{ __("Наименование документа, на основании которого действует уполномоченное лицо") }}">--}}
{{--                                            </p>--}}
{{--                                            <p>--}}
{{--                                                <input type="text" class="input-field form-control" name="auth_person_doc_rod" placeholder="{{ __("Наименование документа, на основании которого действует уполномоченное лицо в родительском падеже") }}">--}}
{{--                                            </p>--}}
                                            <p>
                                                <input type="text" name="ogrn" class="form-control" placeholder="{{ __('Ogrn') }}" >
                                            </p>
                                            <span id="ogrn_reg_vendor"></span>
                                            <p>
                                                <input type="text" name="inn" class="form-control" placeholder="{{ __('Inn') }}" >
                                            </p>
                                            <span id="inn_reg_vendor"></span>
                                            <p class="form-group form-select-wr">
                                                <select id="vendor_type" name="vendor_type" class="form-control form-select">
                                                    <option value="" selected disabled>Тип регистрации</option>
                                                    <option value="legal_entity">Юр. лицо</option>
                                                    <option value="self_employed">ИП/Самозанятый</option>
                                                </select>
                                            </p>
                                            <div id="kpp_field" style="display: none;">
                                                <p>
                                                    <input type="text" id="kpp_input" class="form-control" placeholder="{{ __('Kpp') }}">
                                                </p>
                                                <span id="kpp_reg_vendor"></span>
                                            </div>
                                            {{-- <p>
                                                <input type="text" name="okved" class="form-control" placeholder="{{ __('Okved') }}" >
                                            </p>
                                            <span id="okved_reg_vendor"></span> --}}
                                            {{-- <p>
                                                <input onpaste="return false"onkeydown="return false" autocomplete="off"   id="localizatedata1" type="text"   name="date_of_state_registration" class="form-control" placeholder="{{ __('Date Of State Registration') }}" >
                                            </p>
                                            <span id="date_of_state_registration_reg_vendor"></span> --}}
                                            <p>
                                                <input type="text" name="legal_address" class="form-control" placeholder="{{ __('Legal Address') }}" >
                                            </p>
                                            <span id="legal_address_reg_vendor"></span>
                                            <p>
                                                <input type="text" name="actual_address" class="form-control" placeholder="{{ __('Actual Address') }}" >
                                            </p>
                                            <span id="actual_address_reg_vendor"></span>
                                            <p>
                                                <div class="d-flex inp-item">
                                                    <div style="display: flex;align-items: center;margin-left:16px;">
                                                        <img src="https://img5.goodfon.ru/wallpaper/nbig/6/5f/russian-flag-russian-flag-russia-flag-of-russia.jpg" alt="" width="24px" height="17px" style="width: 24px;height: 17px;">
                                                    </div>
                                                         <p style="margin:0;display:flex;align-items: center; margin-left:2px;">{{ __("+7") }}</p>
                                                        <input style="border:0px;padding-left: 7px;" type="tel" name="phone"  maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');" class="form-control" >
                                                </div>
                                            </p>
                                            <span id="phone_reg_vendor"></span>
                                            <p>
                                                <input type="text" name="email" class="form-control" placeholder="{{ __('Email') }}" >
                                            </p>
                                            <span id="email_reg_vendor"></span>
                                            {{-- <p>
                                                <input type="text" name="authorized_capital" class="form-control"  placeholder="{{ __('Authorized Capital') }}" >
                                            </p>
                                            <span id="authorized_capital_reg_vendor"></span> --}}
                                            {{-- <p>
                                                <input type="text" name="founders" class="form-control" placeholder="{{ __('Founders') }}" >
                                            </p>
                                            <span id="founders_reg_vendor"></span> --}}
                                            {{-- <p>
                                                <input type="number" name="date_of_filling_employees_count" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');" class="form-control" placeholder="{{ __('date Of Filling Employees Count') }}" >
                                            </p>
                                            <span id="date_of_filling_employees_count_reg_vendor"></span> --}}
                                            {{-- <p>
                                                <input type="text" name="confectionery_specialization" class="form-control" placeholder="{{ __('Confectionery Specialization') }}" >
                                            </p>
                                            <span id="confectionery_specialization_reg_vendor"></span> --}}
{{--                                            <p>--}}
{{--                                                <input type="text" name="bank_name" class="form-control" placeholder="{{ __('Полное наименование банка') }}" >--}}
{{--                                            </p>--}}
{{--                                            <span id="bank_name"></span>--}}
{{--                                            <p>--}}
{{--                                                <input type="text" name="bank_account" class="form-control" placeholder="{{ __('Номер расчетного счета') }}" >--}}
{{--                                            </p>--}}
{{--                                            <span id="bank_account"></span>--}}
{{--                                            <p>--}}
{{--                                                <input type="text" name="correspondent_account" class="form-control" placeholder="{{ __('Номер корреспондентского счета') }}" >--}}
{{--                                            </p>--}}
{{--                                            <span id="correspondent_account"></span>--}}
{{--                                            <p>--}}
{{--                                                <input type="text" name="bank_bik" class="form-control" placeholder="{{ __('БИК банка') }}" >--}}
{{--                                            </p>--}}
{{--                                            <span id="bank_bik"></span>--}}
{{--                                            <div class="shareholder-label">--}}
{{--                                                <div class="form-check">--}}
{{--                                                    <input class="form-check-input" type="checkbox" name="about_shareholders" value="0" id="aboutShareholders" />--}}
{{--                                                    <label class="form-check-label" for="aboutShareholders">{{__('О физ. лицах (если доля в ук > 25%)')}}</label>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                            <div id="shareholders" class="" style="display:none">--}}
{{--                                                @for($i=0; $i<3; $i++)--}}
{{--                                                    <div class="shareholder">--}}
{{--                                                        <h4 class="shareholder-title">{{ __('Физ. лицо') . ' ' . ($i+1) }}</h4>--}}
{{--                                                        <div class="shareholder-form">--}}
{{--                                                            <input type="text" name="shareholders[{{$i}}][fullname]" placeholder="{{__('ФИО')}}">--}}
{{--                                                            <input type="text" name="shareholders[{{$i}}][bday]" placeholder="{{__('Дата рождения')}}" class="bday" autocomplete="off">--}}
{{--                                                            <input type="text" name="shareholders[{{$i}}][bloc]" placeholder="{{__('Место рождения')}}">--}}
{{--                                                            <input type="text" name="shareholders[{{$i}}][citizenship]" placeholder="{{__('Гражданство')}}">--}}
{{--                                                            <input type="text" name="shareholders[{{$i}}][regloc]" placeholder="{{__('Место жительства')}}">--}}
{{--                                                            <input type="text" name="shareholders[{{$i}}][residenceloc]" placeholder="{{__('Место пребывания')}}">--}}
{{--                                                            <input type="text" name="shareholders[{{$i}}][passportseries]" placeholder="{{__('Серия паспорта')}}">--}}
{{--                                                            <input type="text" name="shareholders[{{$i}}][passportnumber]" placeholder="{{__('Номер паспорта')}}">--}}
{{--                                                            <input type="text" name="shareholders[{{$i}}][passportdate]" placeholder="{{__('Дата выдачи')}}">--}}
{{--                                                            <input type="text" name="shareholders[{{$i}}][issuername]" placeholder="{{__('Наименование органа')}}">--}}
{{--                                                            <input type="text" name="shareholders[{{$i}}][issuerbranch]" placeholder="{{__('Код подразделения')}}">--}}
{{--                                                        </div>--}}
{{--                                                    </div>--}}
{{--                                                @endfor--}}
{{--                                            </div>--}}
                                            <p class="password-control">
                                                <input type="hidden" name="mkad" class="form-control" value="0" >
                                                <input type="password" name="password" class="form-control password-control-input" placeholder="{{ __('Password') }}" >
                                                <span class="password-control-eye" role="button"></span>
                                            </p>
                                            <span id="password_reg_vendor"></span>
                                            <p class="password-control">
                                                <input type="password" name="password_confirmation" class="form-control password-control-input" placeholder="{{ __('Confirm Password') }}" >
                                                <span class="password-control-eye" role="button"></span>
                                            </p>
                                            <span id="password_confirmation_reg_vendor"></span>
                                            <p>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="agre" value="1" id="flexCheckChecked" />
                                                    <label class="form-check-label" for="flexCheckChecked">{{__('I agree to the processing of personal data')}}</label>
                                                </div>
                                            </p>
                                            <span id="agre_reg_vendor"></span>
                                            @if($gs->is_capcha == 1)
                                            <div class="form-input mb-3">
                                                 {!! NoCaptcha::display() !!}
                                                 {!! NoCaptcha::renderJs() !!}
                                                 @error('g-recaptcha-response')
                                                 <p class="my-2">{{$message}}</p>
                                                 @enderror
                                             </div>
                                             @endif
                                             <input type="hidden" name="vendor"  value="1">
                                            <input id="processdata" type="hidden" value="{{ __('Processing...') }}">
                                                <button type="submit" class="submit-btn" name="register" value="Register">{{ __('Register') }}</button>
                                            </p>
                                        </form>
                                        <p class="do-you-have-acc">{{ __("Do have any account?") }}<a href="{{ route('vendor.login') }}"  class="text-secondary"> {{__('Login')}}</a></p>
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
    <script src="https://rawgit.com/jquery/jquery-ui/master/ui/i18n/datepicker-ru.js"></script>

    <script type="text/javascript">
    // $(function(){
    //     $("#localizatedata1").datepicker({
    //         monthNames : ['Январь','Февраль','Март','Апрель','Май','Июнь','Июль','Август','Сентябрь','Октябрь','Ноябрь','Декабрь'],
    //         dayNamesMin : ['Вс','Пн','Вт','Ср','Чт','Пт','Сб'],
    //         changeYear: true,
    //         maxDate: '+0D',
    //         keydown: false
    //     });
    // })
    //
    // var maxDate = "2023-03-10";
    // document.getElementById("localizatedata1")?.setAttribute("max", maxDate);
    //
    // $(document).on('click','#localizatedata1',function () {
    //   $('.ui-datepicker .ui-datepicker-title').css('color','#fff');
    //   $('#ui-datepicker-div .ui-widget .ui-widget-content').css('border', '1px solid black !important');
    //   $('#ui-datepicker-div .ui-widget .ui-widget-content').css('background', '#fff !important');
    // })
    //
    // let inputDate = document.getElementById('localizatedata1').value;
    // if (inputDate !== '' && !/^\d{2}\.\d{2}\.\d{4}$/.test(inputDate)) {
    //     // Input value is not in the format y.m.d and is not empty
    //     inputDate.value = ''
    //     console.log('Input value is not in the format y.m.d and is not empty');
    // } else {
    //     // Input value is in the format y.m.d or is empty
    //     console.log('Input value is in the format y.m.d or is empty');
    // }
    //
    // $('.bday').datepicker({
    //     // changeMonth: true,
    //     changeYear: true,
    // });

        $('#vendorCodeSuccessModal .reason-close-button').click(function() {
            $('#vendorCodeSuccessModal').modal('hide');
            window.location.href = '/';
        });

        $('#vendor_type').on('change', function () {
            let selectedValue = $(this).val();
            if (selectedValue === 'legal_entity') {
                $('#kpp_field').show();
                $('#kpp_input').attr('name', 'kpp');
            } else {
                $('#kpp_field').hide();
                $('#kpp_input').removeAttr('name');
            }

            // change colors
            if (selectedValue === "") {
                $(this).removeClass('colorful')
            } else {
                $(this).addClass('colorful')
            }
        });
    </script>

@endsection
