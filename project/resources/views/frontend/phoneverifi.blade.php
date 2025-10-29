@extends('layouts.front')
@section('content')
@include('partials.global.common-header')
<!-- breadcrumb -->
<div class="full-row verify-code-parent">
   <div class="container">
      <div class="row text-center text-white">
         <div class="col-12">
            <h3 class="mb-2 text-white">{{ __('Проверка телефона') }}</h3>
         </div>
         <div class="col-12 d-none">
            <nav aria-label="breadcrumb">
               <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
                  <li class="breadcrumb-item"><a href="{{ route('front.index') }}">{{ __('Home') }}</a></li>
                  <li class="breadcrumb-item active" aria-current="page">{{ __('Проверка телефона') }}</li>
               </ol>
            </nav>
         </div>
      </div>
   </div>
</div>
<!-- breadcrumb -->
<!--==================== Registration Form Start ====================-->
<div class="full-row verify-code">
   <div class="container">
      <div class="row">
         <div class="col">
            <div class="woocommerce">
               <div class="row">
                  <div class="form-container">
                     <div class="registration-form ctm-verify-reg">
                        @include('includes.admin.form-login')
                        <h3>{{ __('Проверка телефона') }}</h3>
                        <form id="Verifiform" action="{{route('user.phoneverify.submit')}}" method="POST">
                           {{ csrf_field() }}
                           <div class="code-fields">
{{--                              <label for="reg_email">{{ __('код') }}<span class="required">*</span></label>--}}
                              <input type="hidden" name="phone_code" class="form-control border code_fill" placeholder="{{ __('присланный код') }}">
                              <div class="input_groups_verify">
                                  <input name="1" type="text" maxlength="1" autocomplete="off" placeholder="-">
                                  <input name="2" type="text" maxlength="1" autocomplete="off" placeholder="-">
                                  <input name="3" type="text" maxlength="1" autocomplete="off" placeholder="-">
                                  <input name="4" type="text" maxlength="1" autocomplete="off" placeholder="-">
                              </div>
                           </div>
{{--                        <p class="text-center" style="color: #333333">{{ __('напишите код который отправлен вам') }}</p>--}}
{{--                            <button type="button" class="btn btn-primary rounded-0  ">{{ __('new code') }}</button>--}}
                           <div class="d-flex justify-content-center">
                               <span class="submit-btn for_ajax_check text-center" style="cursor: pointer">{{ __('new code') }}</span>
                           </div>
                           <div class="verify-phone-footer">
                              <input class="authdata" type="hidden" value="{{ __('Ошибка проверки...')}}">
                              <input type="hidden" id="count_sub" name="count_sub" value="{{Session::get('count_cl_sub')}}">
                              <button type="submit" class=" submit-btn fill_submit_code" name="register" value="Register">{{ __('Submit') }}</button>
                              <a  href="javascript:history.back()" class="register_back ">{{ __('Back') }}</a>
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
            window.location = '/user/register';
         }
         if (data==11) {
            toastr.error("Something wrong please try again later.");
         }
      }
    });
})
$(document).ready(function() {
   // Get references to the input fields and the concat field
   var input1 = $("input[name='1']");
   var input2 = $("input[name='2']");
   var input3 = $("input[name='3']");
   var input4 = $("input[name='4']");
   var concat = $("input[name='phone_code']");

   // Add an input event listener to each input field
   input1.on("input", updateConcat);
   input2.on("input", updateConcat);
   input3.on("input", updateConcat);
   input4.on("input", updateConcat);

   function updateConcat() {
      // Concatenate the values of the input fields and set the value of the concat field
      concat.val(input1.val() + input2.val() + input3.val() + input4.val());
   }

   $('#vendorCodeSuccessModal .reason-close-button').click(function() {
      $('#vendorCodeSuccessModal').modal('hide');
      window.location.href = '/';
   });
});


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
