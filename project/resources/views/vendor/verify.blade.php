@extends('layouts.vendor')

@section('content')
@section('script')
<script>
    $(document).on('click', '#vendor-verificaion-choose-file-button', function () {
	       $(this).siblings('input').trigger('click');
	   });
</script>
@endsection

<div class="content-area vendor-verification">
  <div class="mr-breadcrumb">
    <div class="row">
      <div class="col-lg-12">
        <h4 class="heading">{{ __('Vendor Verification') }}</h4>
        <ul class="links">
          <li>
            <a href="{{ route('vendor.dashboard') }}">{{ __('Dashboard') }}</a>
          </li>
          <li>
            <a href="{{ route('vendor-verify') }}">{{ __('Vendor Verification') }}</a>
          </li>
        </ul>
      </div>
    </div>
  </div>
  <div class="add-product-content1">
    <div class="">
      <div class="col-lg-12">
        <div class="product-description">
          <div class="body-area">

            @if($data->checkVerification())


            <div class="alert alert-success validation" style="">
              <p class="text-left">
                <div class="text-center"><i class="fas fa-check-circle fa-4x"></i><br>
                  <h3>{{ __('Your Documents Submitted Successfully.') }}</h3>
                </div>
              </p>
            </div>


            @else

            @include('alerts.admin.form-both')

            <div class="gocover"
              style="background: url({{asset('assets/images/'.$gs->admin_loader)}}) no-repeat scroll center center rgba(45, 45, 45, 0.5);">
            </div>
            <form id="verifyform" class="verifyform" action="{{route('vendor-verify-submit')}}" method="POST"
              enctype="multipart/form-data">
              {{csrf_field()}}

              <div class="row">
                <div class="name-label">
                  <div class="left-area">
                    <h4 class="heading">
                      {{ __('Description') }} *
                    </h4>
                  </div>
                </div>
                <div class="input-label">
                  <textarea class="input-field" name="text"
                    placeholder="{{ __('Enter Details') }}"></textarea>
                </div>
              </div>

              <div class="row">
                <div class="name-label">
                  <div class="left-area">
                    <h4 class="heading">
                      {{ __('Attachment') }} *
                    </h4>
                    <p class="sub-heading">{{__('(Maximum Size is 10 MB)')}}</p>
                  </div>
                </div>
                <div class="input-label">
                  <div class="attachments" id="attachment-section">
                    <div class="attachment-area">
                    <div class="attachment-btn-wrapper">

                      <span class="remove attachment-remove"><i class="fas fa-times"></i></span>
                      <input type="file" name="attachments[]"  class='file-input-type'>
{{--                      <button type="button" class="vendor-verificaion-choose-file-button" id="vendor-verificaion-choose-file-button">{{ __("Choose a file") }}</button>--}}
                      <!-- <span>{!! __("(maximum "."<br/>"."size 10MB)") !!}</span> -->
                      </div>
                    </div>
                  </div>
                </div>
                <a href="javascript:;" id="attachment-btn" class="add-more"><img src="/assets/images/orders/plus_sign.svg" alt="Plus icon" class="plus-sign-icon">{{ __('Add More Attachment') }} </a>
              </div>

              <input type="hidden" name="warning" value="{{ isset($verify) ? $verify->admin_warning : '0' }}" />
              <input type="hidden" name="verify_id" value="{{ isset($verify) ? $verify->id : '0' }}" />

              <div class="row vendor-verificetion-last-button">
                <div class="">
                  <div class="left-area">

                  </div>
                </div>
                <div class="">
                  <button class="addProductSubmit-btn" type="submit">{{ __('Submit') }}</button>
                </div>
              </div>
            </form>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>



@endsection

@section('scripts')


<script type="text/javascript">

(function($) {
		"use strict";

  function isEmpty(el) {
    return !$.trim(el.html())
  }

  // Color Section

  $(document).on('click', '.vendor-verificaion-choose-file-button-click', function () {
	       $(this).siblings('input').trigger('click');
        //  $(".file-input-type").change(function() {
        //   if (this.files && this.files.length > 0) {
        //     $(this).siblings('.content-area.vendor-verification .attachment-remove').removeClass('d-none');
        //   }
        //   else {
        //     $(this).siblings('.content-area.vendor-verification .attachment-remove').addClass('d-none');
        //   }
        //   });
	   });


  $("#attachment-btn").on('click', function () {

    $("#attachment-section").append('' +
      '<div class="attachment-area">' +
      '<div class="attachment-btn-wrapper">' +
      '<span class="remove attachment-remove"><i class="fas fa-times"></i></span>' +
      '<input type="file" name="attachments[]"  class="file-input-type">' +
      '<button type="button" class="vendor-verificaion-choose-file-button vendor-verificaion-choose-file-button-click">{{ __("Choose a file") }}</button>' +
      '</div>' +
      '</div>' +

      '');



     $(".attachment-btn-wrapper").change(function () {
      if($(this).height() > 60){
        $(this).css("margin-bottom","unset");
      }else{
        $(this).css("margin-bottom", 18);
      }
      });

  });
    $('.upload_file input').on('change',function(){
        if(($(this).val() !== '')){
            $('.upload_file').removeClass("hide-delete-icon");
        }else if(($(this).val() === '')) {
            $('.upload_file').addClass("hide-delete-icon");
        }
    });

  // $('.upload_file svg').click(function (){
  //     $('.upload_file').addClass("hide-delete-icon");
  //     $(".upload_file input").val('');

  // })

  $(document).on('click', '.attachment-remove', function () {
    $(this.parentNode.parentNode).remove();
    // if (isEmpty($('#attachment-section'))) {

    //   $("#attachment-section").append('' +
    //     '<div class="attachment-area  mt-2">' +
    //     '<input type="file" name="attachments[]" required>' +
    //     '</div>' +
    //     '');

    // }

  });

  // Color Section Ends

})(jQuery);


</script>

@endsection
