@extends('layouts.vendor')
@section('content')
	<style>
		textarea[name='shop_details']:disabled,input[name='shop_name']:disabled {background-color: #F2F2F2;}
	</style>

	<div class="content-area edirt-profile vendor">
		<div class="mr-breadcrumb">
			<div class="row">
				<div class="col-lg-12">
						<h4 class="heading">{{ __('Edit Profile') }}</h4>
						<ul class="links">
							<li>
								<a href="{{ route('vendor.dashboard') }}">{{ __('Dashboard') }}</a>
							</li>
							<li>
								<a href="{{ route('vendor-profile') }}">{{ __('Edit Profile') }}</a>
							</li>
						</ul>
				</div>
			</div>
		</div>
		<div class="add-product-content1">
			<div class="row">
				<div class="col-lg-12">
					<div class="product-description">
						<div class="body-area">

					<div class="gocover" style="background: url({{asset('assets/images/'.$gs->admin_loader)}}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>
						<form id="geniusform" action="{{ route('vendor-profile-update') }}" method="POST" enctype="multipart/form-data">
							{{csrf_field()}}

							@include('alerts.vendor.form-both')
							<div class = "total-profil-section">

							<div class="profil-info-part">
								<div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("Shop Name") }} </h4>
										</div>
									</div>
									<div class="input-label">
										<input type="text" class="input-field" name="shop_name"  placeholder="{{ __("Shop Name Placeholder") }}"  value="{{ $data->shop_name }}">
									</div>
								</div>

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("Work Days") }} </h4>
										</div>
									</div>
									<div class="input-label">
										<input type="text" class="input-field" name="work_deys"  placeholder="{{ __("Work Deys") }}"  value="{{ $data->work_deys }}">
									</div>
								</div> --}}

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("Start Time") }} </h4>
										</div>
									</div>
									<div class="input-label">
										<input type="time" class="input-field" name="start_time"  placeholder="{{ __("start_time") }}"  value="{{ $data->start_time }}">
									</div>
								</div> --}}

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("End Time") }} </h4>
										</div>
									</div>
									<div class="input-label">
										<input type="time" class="input-field" name="end_time"  placeholder="{{ __("End Time") }}"  value="{{ $data->end_time }}">
									</div>
								</div> --}}

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("Owner Name") }} * </h4>
										</div>
									</div>
									<div class="input-label">
										<input type="text" class="input-field" name="owner_name"  placeholder="{{ __("Owner Name") }}"  value="{{ $data->owner_name }}">
									</div>
								</div> --}}

								<div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("Shop Details") }} * </h4>
										</div>
									</div>
									<div class="input-label">
										<textarea class="input-field aaa" name="shop_details" placeholder="{{ __("Details") }}">{{ $data->shop_details }}</textarea>
									</div>
                                    <div class="input-label">
                                        <label for="cancel_time">Заказы  из магазина можно отменить в течении
                                            <select name="cancel_time" id="cancel_time" class="input-field aaa">
                                                <option value="30" {{ $data->cancel_time == 30 ? 'selected' : '' }}>30 минут  </option>
                                                <option value="60" {{ $data->cancel_time == 60 ? 'selected' : '' }}>60 минут </option>
                                                <option value="120" {{ $data->cancel_time == 120 ? 'selected' : '' }}>120 минут </option>
                                            </select>
                                        </label>
                                    </div>
								</div>

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("confectionery_name_full") }} * </h4>
										</div>
									</div>
									<div class="input-label">
										<input type="text" class="input-field" name="confectionery_name_full" value="{{$data->confectionery_name_full}}" placeholder="{{ __("confectionery_name_full") }}">
									</div>
								</div> --}}

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("confectionery_name_abbreviated") }} * </h4>
										</div>
									</div>
									<div class="input-label">
										<input type="text" class="input-field" name="confectionery_name_abbreviated" value="{{$data->confectionery_name_abbreviated}}" placeholder="{{ __("confectionery_name_abbreviated") }}">
									</div>
								</div> --}}

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("ogrn") }} * </h4>
										</div>
									</div>
									<div class="input-label">
										<input type="text" class="input-field" name="ogrn"  value="{{$data->ogrn}}" placeholder="{{ __("ogrn") }}">
									</div>
								</div> --}}

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("inn") }} * </h4>
										</div>
									</div>
									<div class="input-label">
										<input class="input-field" name="inn" value="{{$data->inn}}" placeholder="{{ __("inn") }}"></input>
									</div>
								</div> --}}

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("kpp") }} * </h4>
										</div>
									</div>
									<div class="input-label">
										<input class="input-field" name="kpp" value="{{$data->kpp}}" placeholder="{{ __("kpp") }}"></input>
									</div>
								</div> --}}

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("okved") }} *</h4>
										</div>
									</div>
									<div class="input-label">
										<input class="input-field" name="okved" value="{{$data->okved}}" placeholder="{{ __("okved") }}"></input>
									</div>
								</div> --}}

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("date_of_state_registration") }} *</h4>
										</div>
									</div>
									<div class="input-label">
										<input id="localizatedata4" class="input-field" max="{{$carb}}" type="text" value="{{$data->date_of_state_registration}}" name="date_of_state_registration" placeholder="{{ __("date_of_state_registration") }}"></input>
									</div>
								</div> --}}

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("legal_address") }} *</h4>
										</div>
									</div>
									<div class="input-label">
										<input class="input-field" name="legal_address" value="{{$data->legal_address}}" placeholder="{{ __("legal_address") }}"></input>
									</div>
								</div> --}}

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("actual_address") }} *</h4>
										</div>
									</div>
									<div class="input-label">
										<input class="input-field" name="actual_address" value="{{$data->actual_address}}" placeholder="{{ __("actual_address") }}">
									</div>
								</div> --}}

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("shop_number") }} *</h4>
										</div>
									</div>
									<div class="input-label cr-prd-num">
										<input type="number" class="input-field"  name="shop_number" value="{{$data->shop_number}}" placeholder="{{ __("shop_number") }}" value="">
									</div>
								</div> --}}

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("shop_phone") }} *</h4>
										</div>
									</div>
									<br>
									<div class="input-label">
										<input type="tel" class="input-field" pattern="^([0-9]|[^,$\w])*$" name="shop_phone" value="{{$data->shop_phone}}" placeholder="{{ __("Example`+123 456 789 101,+987 654 321 123") }}" value="">
									</div>

								</div> --}}

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("Email") }} *</h4>
										</div>
									</div>
									<div class="input-label">
										<input type="email" class="input-field" name="email" placeholder="{{ __("Email Address") }}" value="{{ $data->email }}" >
									</div>
								</div> --}}

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("authorized_capital") }} *</h4>
										</div>
									</div>
									<div class="input-label">
										<input type="text" class="input-field" value="{{ $data->authorized_capital }}" name="authorized_capital" placeholder="{{ __("authorized_capital") }}" value="" >
									</div>
								</div> --}}

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("founders") }} *</h4>
										</div>
									</div>
									<div class="input-label">
										<input type="text" class="input-field" value="{{ $data->founders }}" name="founders" placeholder="{{ __("founders") }}" value="" >
									</div>
								</div> --}}

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("date_of_filling_employees_count") }} *</h4>
										</div>
									</div>
									<div class="input-label">
										<input type="text" class="input-field" value="{{ $data->date_of_filling_employees_count }}" name="date_of_filling_employees_count" placeholder="{{ __("date_of_filling_employees_count") }}" value="">
									</div>
								</div> --}}

								{{-- <div class="row">
									<div class="text-label">
										<div class="left-area">
												<h4 class="heading">{{ __("confectionery_specialization ") }} *</h4>
										</div>
									</div>
									<div class="input-label">
										<input type="text" class="input-field" value="{{ $data->confectionery_specialization }}" name="confectionery_specialization" placeholder="{{ __("confectionery_specialization") }}" value="">
									</div>
								</div> --}}

								{{-- ---------------------------------------------------------------------------------- --}}

								<div class="row justify-content-center">
								<div class="">
									<div class="left-area">

									</div>
								</div>
								<div class="">
									<button class="addProductSubmit-btn" type="submit">{{ __("Submit") }}</button>
								</div>
								</div>

							</div>
							<div class="features-image-part">
								<div class="row edit-profile-logo-total-wrapper-parent">

									<div class="logo-total-wrapper">
										<div class="left-area">
												<h4 class="heading">{{ __("logo") }} </h4>
										</div>

										<div class="profile-logo-input-wrapper">
											<label for="profile_upload_logo" class="profile-edit-logo-upload-label">
												<div class="span4 cropme text-center profile-image-wrapper" id="landscape">
												<img src="/assets/images/products/product_icons/product_upload_icon.svg" alt="Upload icon" class="upload-icon">
													@if(isset($data->photo))
														<img src="{{filter_var($data->photo, FILTER_VALIDATE_URL) ? $data->photo:asset('assets/images/vendor/'.$data->photo)}}" class="profile-logo-image">
													@endif


												</div>
											</label>
											<input type="file" name="photo" id="profile_upload_logo" class="d-none">
										</div>
										<a href="javascript:;" id="crop-image" class=" mybtn1" style="">
											<img src="/assets/images/orders/plus_sign.svg" alt="Plus icon" class="plus-sign-icon"> {{ __("Upload logo") }}
										</a>
									</div>
								</div>

								<div class="">
									<div class="col-lg-4 d-none">
										<div class="left-area">
												<h4 class="heading">{{ __("banner") }} </h4>
										</div>
									</div>
									<div id = "vendor_profile_banner_multiple_images_container">
										@if(isset($data->shop_image) || !is_null($data->shop_image))
											<input type="hidden" id="deleted_images" name="deleted_images" value="[]">
											@foreach (json_decode($data->shop_image) as $item)
											<div class="edit-appended-image-wrapper"><img src="/assets/images/vendors/orange_circle_close_icon.svg" alt="Close icon" class="edit-vendor-orange-close-icon"><img src="{{filter_var($item, FILTER_VALIDATE_URL) ? $ditem : asset('assets/images/vendor/'.$item)}}" class="vendor-edit-multiple-image"></div>

											@endforeach
										@endif

									</div>
									<div class="vendor-profile-upload-banner-button-wrapper">
										<input type="file" id="banner-input" name="shop_image[]" multiple="multiple" class="d-none">
										<button class="edit-vendor-upload-banner-button" type="button" id="edit-vendor-upload-banner-button">
												<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
													<path d="M24 12C24 18.6274 18.6274 24 12 24C5.37258 24 0 18.6274 0 12C0 5.37258 5.37258 0 12 0C18.6274 0 24 5.37258 24 12Z" fill="white"></path>
													<path d="M17.6 13.4H13.4V17.6C13.4 18.37 12.77 19 12 19C11.23 19 10.6 18.37 10.6 17.6V13.4H6.4C5.63 13.4 5 12.77 5 12C5 11.23 5.63 10.6 6.4 10.6H10.6V6.4C10.6 5.63 11.23 5 12 5C12.77 5 13.4 5.63 13.4 6.4V10.6H17.6C18.37 10.6 19 11.23 19 12C19 12.77 18.37 13.4 17.6 13.4Z" fill="#FFAB35"></path>
												</svg>
												<span>
													{{ __("Upload banner") }}
												</span>
										</button>
									</div>
								</div>
							</div>

						</div>

						</form>

						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection

@section('scripts')
    <script src="https://code.jquery.com/ui/1.11.3/jquery-ui.js"></script>
    <script src="https://rawgit.com/jquery/jquery-ui/master/ui/i18n/datepicker-ru.js"></script>
<script>
    $(function(){
        $("#localizatedata4").datepicker({
            monthNames : ['Январь','Февраль','Март','Апрель','Май','Июнь','Июль','Август','Сентябрь','Октябрь','Ноябрь','Декабрь'],
            dayNamesMin : ['Вс','Пн','Вт','Ср','Чт','Пт','Сб'],
            format : 'd.m.Y',
            changeYear: true,
            // maxDate: '+0D',
            // minDate: new Date(Number(minDate[0]), Number(minDate[1]-1), Number(minDate[2]) ),
            keydown: false
        });

    });
$(document).ready(function () {
	$(".vendor #crop-image").click(function () {
		$(this).siblings('.profile-logo-input-wrapper').children('.profile-edit-logo-upload-label').trigger('click');
	})
});

jQuery(document).ready(function() {
	$('#profile_upload_logo').change(function() {
		var file = this.files[0];
		var reader = new FileReader();
		reader.onload = function(e) {
		$('.vendor #landscape').html('<img src="' + e.target.result + '" class="profile-logo-image">');
		}
		reader.readAsDataURL(file);
	});

});

// ____________________________________

$(document).ready(function() {
	let bannerFiles = new DataTransfer();
  $('#edit-vendor-upload-banner-button').click(function() {
    // Create a file input element
    // var input = $('<input type="file" accept="image/*">');
    var input = $('#banner-input');

    // Add change event listener to the input element
    input.change(function() {
      var files = input[0].files;
	  for (let i = 0; i < files.length; i++) {
        bannerFiles.items.add(files[i])
		$('#vendor_profile_banner_multiple_images_container').append('<div class="edit-appended-image-wrapper"><img src="/assets/images/vendors/orange_circle_close_icon.svg" alt="Close icon" class="edit-vendor-orange-close-icon"><img class="vendor-edit-multiple-image" src="' + URL.createObjectURL(files[i]) + '"></div>');
      }
      document.getElementById('banner-input').files = bannerFiles.files
    });

    // Click the input element to open the file selection dialog
    input.click();

  });

	$('#vendor_profile_banner_multiple_images_container').on("click", ".edit-vendor-orange-close-icon", function () {
		console.log($('#banner-input')[0].files, bannerFiles)
		let deletedImages = JSON.parse($('#deleted_images').val());
		let delImage = $(this).siblings('.vendor-edit-multiple-image').attr('src').split('/');
		let delImageName = delImage[delImage.length - 1];
		if(deletedImages.indexOf(delImageName) == -1) {
			deletedImages.push(delImageName);
		}
		$('#deleted_images').val(JSON.stringify(deletedImages));
		$(this).parent().remove();
	});
});



</script>

@endsection
