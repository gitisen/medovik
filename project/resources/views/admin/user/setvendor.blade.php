@extends('layouts.load')
@section('content')
						<div class="content-area vendor-pop">
							<div class="add-product-content1">
								<div class="">
									<div class="col-lg-12">
										<div class="product-description">
											<div class="body-area">

                                            @include('alerts.admin.form-error')
											{{-- assets\admin\js\myscript.js errors logic --}}

                                            <form id="geniusformdata" action="{{route('admin-user-vendor-update',$data->id)}}" method="POST" enctype="multipart/form-data">

                                                {{csrf_field()}}

												<div class="row make-vendor-logo-section">
													<div class="label-part make-vendor-label-part">
														<div class="left-area">
                                                            <h4 class="heading">{{ __("Logo") }} *</h4>
														</div>
													</div>
													<div class="input-part upload make-vendor-input-part">
														<input id="upl" type="file" name="photo" accept="image/*" onchange="loadFile(event)">
                                                        <label for="upl" class="upload-anything">
                                                            <img id="output" width="100%" height="100%"class="d-none">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="75" height="75" viewBox="0 0 75 75" fill="none">
                                                                <path d="M46.875 53.873H58.0078C66.0645 53.873 72.6562 49.5942 72.6562 41.6269C72.6562 33.6597 64.8926 29.6929 58.5938 29.3809C57.2915 16.9209 48.1934 9.3418 37.5 9.3418C27.3926 9.3418 20.8828 16.0493 18.75 22.7012C9.96094 23.5361 2.34375 29.1289 2.34375 38.2871C2.34375 47.4453 10.2539 53.873 19.9219 53.873H28.125" stroke="#666666" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                                <path d="M46.875 37.4785L37.5 28.1035L28.125 37.4785M37.5 65.665V30.4473" stroke="#666666" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                            </svg>
                                                            <span>загрузить логотип</span>
                                                        </label>
                                                        <div class="brows_button btn_upl">
                                                            <input id="browse" type="file" class="none">
                                                            <label for="upl" class="make-vendor-upload-image-label">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                                    <path d="M24 12C24 18.6274 18.6274 24 12 24C5.37258 24 0 18.6274 0 12C0 5.37258 5.37258 0 12 0C18.6274 0 24 5.37258 24 12Z" fill="white"/>
                                                                    <path d="M17.6 13.4H13.4V17.6C13.4 18.37 12.77 19 12 19C11.23 19 10.6 18.37 10.6 17.6V13.4H6.4C5.63 13.4 5 12.77 5 12C5 11.23 5.63 10.6 6.4 10.6H10.6V6.4C10.6 5.63 11.23 5 12 5C12.77 5 13.4 5.63 13.4 6.4V10.6H17.6C18.37 10.6 19 11.23 19 12C19 12.77 18.37 13.4 17.6 13.4Z" fill="#FFAB35"/>
                                                                </svg>
                                                               <span>загрузить логотип</span>
                                                            </label>
                                                        </div>

{{--                                                       <div class="add_button btn_upl">--}}
{{--                                                           <input id="add" type="file" class="upl_banner">--}}
{{--                                                           <label for="add">--}}

{{--                                                           </label>--}}
{{--                                                       </div>--}}
													</div>
												</div>
												<div class="row make-vendor-banner-section">
													<div class="col-12 make-vendor-upload-box-wrapper">
													    <div class="upload__box">
                                                            <div class="upload__img-wrap"></div>
                                                            <div class="upload__btn-box add_button btn_upl">
                                                                <label class="upload__btn make-vendor-upload_btn">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                                        <path d="M24 12C24 18.6274 18.6274 24 12 24C5.37258 24 0 18.6274 0 12C0 5.37258 5.37258 0 12 0C18.6274 0 24 5.37258 24 12Z" fill="white"/>
                                                                        <path d="M17.6 13.4H13.4V17.6C13.4 18.37 12.77 19 12 19C11.23 19 10.6 18.37 10.6 17.6V13.4H6.4C5.63 13.4 5 12.77 5 12C5 11.23 5.63 10.6 6.4 10.6H10.6V6.4C10.6 5.63 11.23 5 12 5C12.77 5 13.4 5.63 13.4 6.4V10.6H17.6C18.37 10.6 19 11.23 19 12C19 12.77 18.37 13.4 17.6 13.4Z" fill="#FFAB35"/>
                                                                    </svg>
                                                                    <span>Добавить баннеры</span>
                                                                    <input type="file" multiple="" data-max_length="20" class="upload__inputfile">
                                                                </label>
                                                            </div>

                                                        </div>   
													</div>
												</div>
												<span id="photo"></span>

{{--												<div class="row">--}}
{{--													<div class="label-part">--}}
{{--														<div class="left-area">--}}
{{--																<h4 class="heading">{{ __("Set Banner") }} *</h4>--}}
{{--														</div>--}}
{{--													</div>--}}
{{--													<div class="input-part">--}}

{{--														<input type="file" name="shop_image[]" multiple="multiple">--}}
{{--													</div>--}}
{{--												</div>--}}
												<span id="shop_image"></span>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
                                                            <h4 class="heading">{{ __("Shop Name") }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="text" class="input-field" name="shop_name" placeholder="{{ __('Shop Name') }}" value="{{$data->shop_name}}">
													</div>
												</div>
												<span id="shop_name"></span>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
                                                            <h4 class="heading">{{ __("Owner Name") }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="text" class="input-field" name="owner_name" placeholder="{{ __('Owner Name') }}" value="{{$data->owner_name}}">
													</div>
												</div>
												<span id="owner_name"></span>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Shop Details") }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<textarea class="input-field" name="shop_details" placeholder="{{ __('Shop Details') }}">{{$data->shop_details}}</textarea>
													</div>
												</div>
												<span id="shop_details"></span>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Confectionery name full") }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="text" class="input-field" name="confectionery_name_full" value="{{$data->confectionery_name_full}}" placeholder="{{ __('Confectionery name full') }}">
													</div>
												</div>
												<span id="confectionery_name_full"></span>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Confectionery name abbreviated") }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="text" class="input-field" name="confectionery_name_abbreviated" value="{{$data->confectionery_name_abbreviated}}" placeholder="{{ __('Confectionery name abbreviated') }}">
													</div>
												</div>
												<span id="confectionery_name_abbreviated"></span>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Ogrn") }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="text" class="input-field" name="ogrn"  value="{{$data->ogrn}}" placeholder="{{ __('Ogrn') }}">
													</div>
												</div>
												<span id="ogrn"></span>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Inn") }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="text" class="input-field" name="inn" value="{{$data->inn}}" placeholder="{{ __('Inn') }}">
													</div>
												</div>
												<span id="inn"></span>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Kpp") }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="text" class="input-field" name="kpp" value="{{$data->kpp}}" placeholder="{{ __('Kpp') }}">
													</div>
												</div>
												<span id="kpp"></span>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Okved") }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="text" class="input-field" name="okved" value="{{$data->okved}}" placeholder="{{ __('Okved') }}">
													</div>
												</div>
												<span id="okved"></span>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Date Of State Registration") }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input class="input-field" autocomplete="off" type="date" value="{{$data->date_of_state_registration}}" name="date_of_state_registration" placeholder="{{ __('Date Of State Registration') }}">
													</div>
												</div>
												<span id="date_of_state_registration"></span>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Legal Address") }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="text" class="input-field" name="legal_address" value="{{$data->legal_address}}" placeholder="{{ __('Legal Address') }}">
													</div>
												</div>
												<span id="legal_address"></span>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Actual Address") }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="text" class="input-field" name="actual_address" value="{{$data->actual_address}}" placeholder="{{ __('Actual Address') }}">
													</div>
												</div>
												<span id="actual_address"></span>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Shop Number") }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="text" class="input-field" name="shop_number" value="{{$data->shop_number}}" placeholder="{{ __('Shop Number') }}">
													</div>
												</div>
												<span id="shop_number"></span>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Phone of Shop") }} *</h4>
														</div>
													</div>
													<br>
													<div class="input-part">
														<input type="tel" class="input-field" name="shop_phone" value="{{$data->shop_phone}}" placeholder="{{ __('Example') }} `+123 456 789 101, +987 654 321 123">
													</div>

												</div>
												<span id="shop_phone"></span>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Email Address") }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="email" class="input-field" name="email" placeholder="{{ __('Email Address') }}" value="{{$data->email}}" >
													</div>
												</div>
												<span id="email"></span>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Authorized Capital") }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="text" class="input-field" value="{{$data->authorized_capital}}" name="authorized_capital" placeholder="{{ __('Authorized Capital') }}">
													</div>
												</div>
												<span id="authorized_capital"></span>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Founders") }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="text" class="input-field" value="{{$data->founders}}" name="founders" placeholder="{{ __('Founders') }}">
													</div>
												</div>
												<span id="founders"></span>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Date of filling employees count") }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="text" class="input-field" value="{{$data->date_of_filling_employees_count}}" name="date_of_filling_employees_count" placeholder="{{ __('Date of filling employees count') }}">
													</div>
												</div>
												<span id="date_of_filling_employees_count"></span>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Confectionery specialization") }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="text" class="input-field" value="{{$data->confectionery_specialization}}" name="confectionery_specialization" placeholder="{{ __('Confectionery specialization') }}">
													</div>
												</div>
												<span id="confectionery_specialization"></span>



												<div class="row justify-content-center">
													<div class="">
														<div class="left-area">

														</div>
													</div>
													<div class="">
														<button class="addProductSubmit-btn" type="submit">{{ __('Submit') }}</button>
													</div>
												</div>
											</form>

											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
                        <script>
                            var loadFile = function(event) {
                                var output = document.getElementById('output');
                                output.src = URL.createObjectURL(event.target.files[0]);
                                output.onload = function() {
                                    URL.revokeObjectURL(output.src) // free memory
                                    output.classList.add('d-block')
                                }
                            };
                        </script>
                        <script>
                            jQuery(document).ready(function () {
                                ImgUpload();
                            });

                            function ImgUpload() {
                                var imgWrap = "";
                                var imgArray = [];

                                $('.upload__inputfile').each(function () {
                                    $(this).on('change', function (e) {
										$('.upload__img-wrap').addClass("upload__img-wrap-vertical-space");
                                        imgWrap = $(this).closest('.upload__box').find('.upload__img-wrap');
                                        var maxLength = $(this).attr('data-max_length');

                                        var files = e.target.files;
                                        var filesArr = Array.prototype.slice.call(files);
                                        var iterator = 0;
                                        filesArr.forEach(function (f, index) {

                                            if (!f.type.match('image.*')) {
                                                return;
                                            }

                                            if (imgArray.length > maxLength) {
                                                return false
                                            } else {
                                                var len = 0;
                                                for (var i = 0; i < imgArray.length; i++) {
                                                    if (imgArray[i] !== undefined) {
                                                        len++;
                                                    }
                                                }
                                                if (len > maxLength) {
                                                    return false;
                                                } else {
                                                    imgArray.push(f);
                                                    console.log();
                                                    var reader = new FileReader();
                                                    reader.onload = function (e) {
                                                        var html = "<div class='upload__img-box make-vendor-upload-image-box'><div style='background-image: url(" + e.target.result + ")' data-number='" + $(".upload__img-close").length + "' data-file='" + f.name + "' class='img-bg'><div class='upload__img-close'></div></div></div>";
                                                        imgWrap.append(html);
                                                        iterator++;
                                                    }
                                                    reader.readAsDataURL(f);
                                                }
                                            }
                                        });
                                    });
                                });

                                $('body').on('click', ".upload__img-close", function (e) {
                                    var file = $(this).parent().data("file");
                                    for (var i = 0; i < imgArray.length; i++) {
                                        if (imgArray[i].name === file) {
                                            console.log(imgArray)
                                            imgArray.splice(i, 1);

                                            break;
                                        }
                                    }
                                    $(this).parent().parent().remove();
                                });
                            }
                        </script>

@endsection
