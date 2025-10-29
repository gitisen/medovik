@extends('layouts.load')
@section('content')

						<div class="content-area">
							<div class="add-product-content1">
								<div class="">
									<div class="col-lg-12">
										<div class="product-description">
											<div class="body-area">
                        					@include('alerts.admin.form-error')
											<form id="geniusformdata" action="{{ route('admin-user-store') }}" method="POST" enctype="multipart/form-data">
												{{csrf_field()}}



												<div class="row">
													<div class="name-wrapper">
														<div class="left-area">
																<h4 class="heading">{{ __("Name") }} *</h4>
														</div>
													</div>
													<div class="input-wrapper">
														<input type="text" class="input-field" name="name" placeholder="{{ __("User Name") }}"  value="">
													</div>
												</div>
												<span id="name_add"></span>

												<div class="row">
													<div class="name-wrapper">
														<div class="left-area">
																<h4 class="heading">{{ __("Email") }} *</h4>
														</div>
													</div>
													<div class="input-wrapper">
														<input type="email" class="input-field" name="email" placeholder="{{ __("Email Address") }}" value="">
													</div>
												</div>
												<span id="email_add"></span>

												<div class="row">
													<div class="name-wrapper">
														<div class="left-area">
																<h4 class="heading">{{ __("Phone") }} *</h4>
														</div>
													</div>
													<div class="input-wrapper">
														<div class="d-flex phone-input-container">
															<div style="display: flex;align-items: center;margin-left:20px;">
																<img src="https://img5.goodfon.ru/wallpaper/nbig/6/5f/russian-flag-russian-flag-russia-flag-of-russia.jpg" alt="" style="width:24px;height:17px;">
															</div>
															<p style="margin:0;display:flex;align-items: center; margin-left:8px;" class="contry_code">{{ __("+7") }}</p>
															<input style="border:0px;padding-left: 8px;padding-top: 10px;" type="tel" name="phone"  minlength="10" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');" class="" placeholder="{{ __("Phone Number") }}"  value="">
														</div>
													</div>
												</div>

												<span id="phone_add"></span>

												<div class="row">
													<div class="name-wrapper">
														<div class="left-area">
																<h4 class="heading">{{ __("Date") }} *</h4>
														</div>
													</div>
													<div class="input-wrapper">
                                                        <input id="localizatedata7" class="input-field date-input"  type="text" value="" name="date" placeholder="{{ __("Date") }}" ></input>

{{--                                                        <input type="date" max="{{$carb}}" class="input-field date-input" name="date" placeholder="{{ __("Date") }}"  value="">--}}
													</div>
                                                </div>
												<span id="date_add"></span>

												<div class="row">
													<div class="name-wrapper">
														<div class="left-area">
																<h4 class="heading">{{ __("Address") }} *</h4>
														</div>
													</div>
													<div class="input-wrapper">
														<input type="text" class="input-field" name="address" placeholder="{{ __("Address") }}"  value="">
													</div>
                                                </div>
												<span id="address_add"></span>

												<div class="row d-none">
													<div class="col-lg-4">
														<div class="left-area">
																<h4 class="heading">{{ __("City *") }} </h4>
														</div>
													</div>
													<div class="col-lg-7">
														<input type="text" class="input-field" name="city" placeholder="{{ __("City") }}" value="">
													</div>
												</div>
												<span id="city_add" class="d-none"></span>

												<div class="row">
													<div class="name-wrapper">
														<div class="left-area">
																<h4 class="heading">{{ __("Mkad *") }} </h4>
														</div>
													</div>
													<div class="input-wrapper">
														<select class="input-field" name="mkad"   placeholder="{{ __("Mkad") }}">
                                                            <option value="0">{{ __('Mkad') }}</option>
                                                            <option value="1">no Mkad</option>
                                                        </select>
													</div>
												</div>
												<span id="mkad_add"></span>


												<div class="row">
													<div class="name-wrapper">
														<div class="left-area">
																<h4 class="heading">{{__('Password')}} *</h4>
														</div>
													</div>
													<div class="input-wrapper">
														<input type="password" class="input-field" name="password" placeholder="{{__('Enter Password')}}" value="" >
													</div>
												</div>
												<span id="password_add"></span>

						                        <div class="row justify-content-center">
						                          <div class="">
						                            <div class="left-area">

						                            </div>
						                          </div>
						                          <div class="">
						                            <button class="addProductSubmit-btn" type="submit">{{ __("Create Customer") }}</button>
						                          </div>
						                        </div>

											</form>


											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
                        <script src="https://code.jquery.com/ui/1.11.3/jquery-ui.js"></script>
                        <script src="https://rawgit.com/jquery/jquery-ui/master/ui/i18n/datepicker-ru.js"></script>
                        <script>
                            $(function(){
                                $("#localizatedata7").datepicker({
                                    format : 'Y/m/d',
                                    monthNames : ['Январь','Февраль','Март','Апрель','Май','Июнь','Июль','Август','Сентябрь','Октябрь','Ноябрь','Декабрь'],
                                    dayNamesMin : ['Вс','Пн','Вт','Ср','Чт','Пт','Сб'],
                                    changeYear: true,
                                    // maxDate: '+0D',
                                    // minDate: new Date(Number(minDate[0]), Number(minDate[1]-1), Number(minDate[2]) ),
                                    keydown: false
                                });

                            });
                        </script>

@endsection
