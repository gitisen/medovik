@extends('layouts.load')
@section('content')

						<div class="content-area vendor-pop">
							<div class="add-product-content1">
								<div class="">
									<div class="col-lg-12">
										<div class="product-description">
											<div class="body-area">
                        					@include('alerts.admin.form-error')
											<form id="geniusformdata" action="{{ route('admin-vendor-edit',$data->id) }}" method="POST" enctype="multipart/form-data">
												{{csrf_field()}}

												<div class="row edit-vendor-logo-wrapper">

													<div class="edit-vendor-label-part-absolute">
														<div class="left-area">
																<h4 class="heading">{{ __("Logo") }} * </h4>
														</div>
													</div>
													<div class="input-part edit-vendor-logo upload">
													    <div class="left-area vendor-edit-mobile-logo mb-2">
																<h4 class="heading">{{ __("Logo") }} * </h4>
														</div>
														<div class="vendor-edit-logo-wrapper">
															<label for="vendor-edit-logo-upload" class="vendor-edit-logo-upload-label upload-anything">
															 <span class="edit-vendor-logo-icon-wrapper">
																<span>
																	<svg xmlns="http://www.w3.org/2000/svg" width="75" height="75" viewBox="0 0 75 75" fill="none">
																		<path d="M46.875 53.873H58.0078C66.0645 53.873 72.6562 49.5942 72.6562 41.6269C72.6562 33.6597 64.8926 29.6929 58.5938 29.3809C57.2915 16.9209 48.1934 9.3418 37.5 9.3418C27.3926 9.3418 20.8828 16.0493 18.75 22.7012C9.96094 23.5361 2.34375 29.1289 2.34375 38.2871C2.34375 47.4453 10.2539 53.873 19.9219 53.873H28.125" stroke="#666666" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
																		<path d="M46.875 37.4785L37.5 28.1035L28.125 37.4785M37.5 65.665V30.4473" stroke="#666666" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
																	</svg>
																</span>
																<span class="edit-vendor-upload-logo-text">
																    {{ __("Upload logo") }}
																</span>
															 </span>
																@if(isset($data->photo))
																	<img src="{{filter_var($data->photo, FILTER_VALIDATE_URL) ? $data->photo:asset('assets/images/vendor/'.$data->photo)}}">
																@endif
															</label>
															<input type="file" name="photo" class="vendor-edit-logo-upload" id="vendor-edit-logo-upload">
															<button class="edit-vendor-upload-button" type="button">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                                <path d="M24 12C24 18.6274 18.6274 24 12 24C5.37258 24 0 18.6274 0 12C0 5.37258 5.37258 0 12 0C18.6274 0 24 5.37258 24 12Z" fill="white"></path>
                                                                <path d="M17.6 13.4H13.4V17.6C13.4 18.37 12.77 19 12 19C11.23 19 10.6 18.37 10.6 17.6V13.4H6.4C5.63 13.4 5 12.77 5 12C5 11.23 5.63 10.6 6.4 10.6H10.6V6.4C10.6 5.63 11.23 5 12 5C12.77 5 13.4 5.63 13.4 6.4V10.6H17.6C18.37 10.6 19 11.23 19 12C19 12.77 18.37 13.4 17.6 13.4Z" fill="#FFAB35"></path>
                                                            </svg>
                                                            <span>
																{{ __("Upload logo") }}
															</span>
                                                           </button>
														</div>

													</div>
												</div>

												<div class="row">
													<div class="edit-vendor-banner-wrapper-parent">
														<div class="edit-vendor-banner-wrapper input-part upload">
															<div class="col-lg-4 d-none">
																<div class="left-area">
																		<h4 class="heading">{{ __("banner") }} </h4>
																</div>
															</div>

				                                                 <!-- <div class="" id="specific-container"></div> -->
															   <div class="img gallery-img vendor-edit-multiple-image-container" id="vendor_edit_multiple_image_container">
																@if(isset($data->shop_image) || !is_null($data->shop_image))
																	@foreach (json_decode($data->shop_image) as $key => $item)


																				<span class="remove-img d-none"><i class="fas fa-times"></i>
																				<input type="hidden" value="{{$item}}">
																				<input type="hidden" name="user_ph" value="{{$data->id}}" id="user_ph">
																				</span>
																				<!-- <label for="vendor-edit-banner-upload" class="vendor-edit-banner-upload-label"> -->
																					<div class="vendor-edit-banner-image-wrapper"><img src="/assets/images/vendors/orange_circle_close_icon.svg" alt="Close icon" class="edit-vendor-orange-close-icon">
																				      <img src="{{filter_var($item, FILTER_VALIDATE_URL) ? $ditem : asset('assets/images/vendor/'.$item)}}" class="vendor-edit-multiple-image">
																					</div>
																				<!-- </label> -->


																	@endforeach
																@endif
																</div>
																<div class="edit-vendor-multiple-upload-input-wrapper">
																	<input type="file" name="shop_image[]" multiple="multiple" class="edit-vendor-multiple-upload-input" id="vendor-edit-banner-upload">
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
												<div class="row">
													<div class="label-part">
														<div class="left-area">
															<h4 class="heading">{{ __("Shop Name") }} * </h4>
														</div>
													</div>
													<div class="input-part">
														<input type="text" class="input-field" name="shop_name" placeholder="{{ __("Shop Name Placeholder") }}"  value="{{ $data->shop_name }}" maxlength="140" disabled>
													</div>
												</div>
												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Описание") }} * </h4>
														</div>
													</div>
													<div class="input-part">
														<textarea class="input-field" name="shop_details" placeholder="{{ __("Описание") }}" maxlength="280">{{ $data->shop_details }}</textarea>
													</div>
												</div>
												<div class="row">
													<div class="label-part">
														<div class="left-area">
															<h4 class="heading">{{ __("Прикрепленные файлы") }} * </h4>
														</div>
													</div>
													<div class="input-part">
														@if ($data->documents)
															@foreach ($data->documents as $document)
																<div class="doc-row" data-docid="{{ $document->id }}">
																	<div class="docname">{{ $document->name }}</div>
                                                                    <a href="{{ asset($document->url) }}" class="mybtn1" target="_blank" rel="noopener">
                                                                        <i class="fas fa-eye"></i> {{ __('Посмотреть') }}
                                                                    </a>
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="29" viewBox="0 0 25 29" fill="none">
                                                                        <path d="M6.90015 22.5254H18.1154V20.1386H6.90015V22.5254ZM6.90015 16.6264H18.1348V14.259H6.90015V16.6264ZM3.70777 28.8967C2.95817 28.8967 2.29424 28.6108 1.71598 28.0391C1.13775 27.4673 0.848633 26.8002 0.848633 26.0376V2.96154C0.848633 2.19365 1.13775 1.52191 1.71598 0.946336C2.29424 0.370784 2.95817 0.0830078 3.70777 0.0830078H16.1156L24.1713 8.08489V26.0376C24.1713 26.8002 23.8803 27.4673 23.2983 28.0391C22.7162 28.6108 22.0477 28.8967 21.2928 28.8967H3.70777ZM14.645 9.48681H21.2928L14.645 2.96154V9.48681Z" fill="#FFA234"/>
                                                                    </svg>
																	<img class="rm-doc" src="../assets/images/input-doc-row-del-icon.png" alt="">
																</div>
															@endforeach
															<input type="hidden" name="removed_docs" id="removed_docs">
														@endif
														<div id="doc-inputs">

														</div>
														<button class="edit-vendor-upload-document-button" type="button" id="edit-vendor-upload-document-button">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="16" viewBox="0 0 28 16" fill="none">
                                                                <path d="M7.63 15.5556C5.50667 15.5556 3.70417 14.7955 2.2225 13.2753C0.740834 11.7551 0 9.92256 0 7.77778C0 5.633 0.729167 3.80051 2.1875 2.2803C3.64583 0.760101 5.43667 0 7.56 0H22.61C24.1033 0 25.375 0.536195 26.425 1.60859C27.475 2.68098 28 3.97138 28 5.4798C28 6.98822 27.475 8.27862 26.425 9.35101C25.375 10.4234 24.1033 10.9596 22.61 10.9596H8.785C7.89833 10.9596 7.14583 10.6532 6.5275 10.0404C5.90917 9.42761 5.6 8.6734 5.6 7.77778C5.6 6.88215 5.92083 6.12795 6.5625 5.51515C7.20417 4.90236 7.96833 4.59596 8.855 4.59596H22.61V6.0101H8.82C8.33 6.0101 7.90417 6.18098 7.5425 6.52273C7.18083 6.86448 7 7.28283 7 7.77778C7 8.27273 7.175 8.69108 7.525 9.03283C7.875 9.37458 8.295 9.54545 8.785 9.54545H22.61C23.73 9.54545 24.675 9.15067 25.445 8.36111C26.215 7.57155 26.6 6.61111 26.6 5.4798C26.6 4.34848 26.215 3.38805 25.445 2.59848C24.675 1.80892 23.73 1.41414 22.61 1.41414H7.49C5.78667 1.41414 4.34583 2.03872 3.1675 3.28788C1.98917 4.53704 1.4 6.03367 1.4 7.77778C1.4 9.54545 2.00083 11.048 3.2025 12.2854C4.40417 13.5227 5.86833 14.1414 7.595 14.1414H22.61V15.5556H7.63Z" fill="white"/>
                                                            </svg>
															<span>
																{{ __("Добавить файл") }}
															</span>
														</button>
													</div>
												</div>
{{--												<div class="row">--}}
{{--													<div class="label-part">--}}
{{--														<div class="left-area">--}}
{{--															<h4 class="heading">{{ __("ФИО лица уполномоченного представлять компанию") }} * </h4>--}}
{{--														</div>--}}
{{--													</div>--}}
{{--													<div class="input-part">--}}
{{--														<input type="text" class="input-field" name="auth_person_fullname" placeholder="{{ __("ФИО лица уполномоченного представлять компанию") }}"  value="{{ $data->auth_person_fullname }}" maxlength="140" disabled>--}}
{{--													</div>--}}
{{--												</div>--}}
{{--												<div class="row">--}}
{{--													<div class="label-part">--}}
{{--														<div class="left-area">--}}
{{--															<h4 class="heading">{{ __("ФИО лица уполномоченного представлять компанию в родительском падеже") }} * </h4>--}}
{{--														</div>--}}
{{--													</div>--}}
{{--													<div class="input-part">--}}
{{--														<input type="text" class="input-field" name="auth_person_fullname_rod" placeholder="{{ __("ФИО лица уполномоченного представлять компанию в родительском падеже") }}"  value="{{ $data->auth_person_fullname_rod }}" maxlength="140" disabled>--}}
{{--													</div>--}}
{{--												</div>--}}
{{--												<div class="row">--}}
{{--													<div class="label-part">--}}
{{--														<div class="left-area">--}}
{{--															<h4 class="heading">{{ __("Наименование документа, на основании которого действует уполномоченное лицо") }} * </h4>--}}
{{--														</div>--}}
{{--													</div>--}}
{{--													<div class="input-part">--}}
{{--														<input type="text" class="input-field" name="auth_person_doc" placeholder="{{ __("Наименование документа, на основании которого действует уполномоченное лицо") }}"  value="{{ $data->auth_person_doc }}" maxlength="140" disabled>--}}
{{--													</div>--}}
{{--												</div>--}}
{{--												<div class="row">--}}
{{--													<div class="label-part">--}}
{{--														<div class="left-area">--}}
{{--															<h4 class="heading">{{ __("Наименование документа, на основании которого действует уполномоченное лицо в родительском падеже") }} * </h4>--}}
{{--														</div>--}}
{{--													</div>--}}
{{--													<div class="input-part">--}}
{{--														<input type="text" class="input-field" name="auth_person_doc_rod" placeholder="{{ __("Наименование документа, на основании которого действует уполномоченное лицо в родительском падеже") }}"  value="{{ $data->auth_person_doc_rod }}" maxlength="140" disabled>--}}
{{--													</div>--}}
{{--												</div>--}}
												{{-- <div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Work Deys") }} </h4>
														</div>
													</div>
													<div class="input-part">
														<input type="text" class="input-field" name="work_deys"  placeholder="{{ __("Work Deys") }}"  value="{{ $data->work_deys }}">
													</div>
												</div> --}}

												{{-- <div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Start Time") }} * </h4>
														</div>
													</div>
													<div class="input-part">
														<input type="time" class="input-field" name="start_time"  placeholder="{{ __("start_time") }}"  value="{{ $data->start_time }}" required>
													</div>
												</div> --}}

												{{-- <div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("End Time") }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="time" class="input-field" name="end_time"  placeholder="{{ __("End Time") }}"  value="{{ $data->end_time }}" required>
													</div>
												</div> --}}

												{{-- <div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Owner Name") }} * </h4>
														</div>
													</div>
													<div class="input-part">
														<input type="text" class="input-field" name="owner_name" placeholder="{{ __("Owner Name") }}"  value="{{ $data->owner_name }}">
													</div>
												</div> --}}

												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Confectionery Name Full") }} * </h4>
														</div>
													</div>
													<div class="input-part">
														<input type="text" class="input-field" name="confectionery_name_full" value="{{$data->confectionery_name_full}}" placeholder="{{ __("Confectionery Name Full") }}" disabled>
													</div>
												</div>

{{--												<div class="row">--}}
{{--													<div class="label-part">--}}
{{--														<div class="left-area">--}}
{{--																<h4 class="heading">{{ __("Confectionery Name Abbreviated") }} * </h4>--}}
{{--														</div>--}}
{{--													</div>--}}
{{--													<div class="input-part">--}}
{{--														<input id="" type="text" class="input-field" name="confectionery_name_abbreviated" value="{{$data->confectionery_name_abbreviated}}" placeholder="{{ __("Confectionery Name Abbreviated") }}" disabled>--}}
{{--													</div>--}}
{{--												</div>--}}
                                                <div class="row">
                                                    <div class="label-part">
                                                        <div class="left-area">
                                                            <h4 class="heading">{{ __("Ogrn") }} *</h4>
                                                        </div>
                                                    </div>
                                                    <div class="input-part">
                                                        <input type="text" class="input-field" name="Ogrn"  value="{{$data->ogrn}}" placeholder="{{ __("Ogrn") }}" disabled>

                                                    </div>
                                                </div>
												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Inn") }} * </h4>
														</div>
													</div>
													<div class="input-part">
														<input class="input-field" name="Inn" value="{{$data->inn}}" placeholder="{{ __("Inn") }}" disabled>
													</div>
												</div>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __("Kpp") }} * </h4>
														</div>
													</div>
													<div class="input-part">
														<input class="input-field" name="Kpp" value="{{$data->kpp}}" placeholder="{{ __("Kpp") }}" disabled>
													</div>
												</div>

{{--												<div class="row">--}}
{{--													<div class="label-part">--}}
{{--														<div class="left-area">--}}
{{--															<h4 class="heading">{{ __("Okved") }} * </h4>--}}
{{--														</div>--}}
{{--													</div>--}}
{{--													<div class="input-part">--}}
{{--														<input class="input-field" name="Okved" value="{{$data->okved}}" placeholder="{{ __("Okved") }}" disabled>--}}
{{--													</div>--}}
{{--												</div>--}}

{{--												<div class="row">--}}
{{--													<div class="label-part">--}}
{{--														<div class="left-area">--}}
{{--																<h4 class="heading">{{ __("Date Of State Registration") }} *</h4>--}}
{{--														</div>--}}
{{--													</div>--}}
{{--													<div class="input-part">--}}
{{--														<input id="localizatedata9" class="input-field" max="{{$carb}}" type="text" value="@if($data->date_of_state_registration){{\Carbon\Carbon::parse( $data->date_of_state_registration)->format('m/d/Y')}}@endif" name="date_of_state_registration" placeholder="{{ __("Date Of State Registration") }}" disabled>--}}
{{--													</div>--}}
{{--												</div>--}}

												<div class="row">
													<div class="label-part">
														<div class="left-area">
															<h4 class="heading">{{ __("Legal Address") }} * </h4>
														</div>
													</div>
													<div class="input-part">
														<input class="input-field" name="legal_address" value="{{$data->legal_address}}" placeholder="{{ __("Legal Address") }}" disabled>
													</div>
												</div>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
															<h4 class="heading">{{ __("Actual Address") }} * </h4>
														</div>
													</div>
													<div class="input-part">
														<input class="input-field" name="actual_address" value="{{$data->actual_address}}" placeholder="{{ __("Actual Address") }}" disabled>
													</div>
												</div>

{{--												<div class="row d-none">--}}
{{--													<div class="col-lg-4">--}}
{{--														<div class="left-area">--}}
{{--															<h4 class="heading">{{ __("Shop Number") }} * </h4>--}}
{{--														</div>--}}
{{--													</div>--}}
{{--													<div class="col-lg-7">--}}
{{--														<input type="text" class="input-field" name="shop_number" value="{{$data->shop_number}}" placeholder="{{ __("Shop Number") }}" value="" disabled>--}}
{{--													</div>--}}
{{--												</div>--}}

												<div class="row">
													<div class="label-part">
														<div class="left-area">
															<h4 class="heading">{{ __("Phone") }} * </h4>
														</div>
													</div>
													<br>
													<div class="input-part">
														<input type="tel" class="input-field" name="shop_phone" value="{{$data->phone}}" placeholder="{{ __("Example`+70123456789") }}" value="" disabled>
													</div>

												</div>

												<div class="row">
													<div class="label-part">
														<div class="left-area">
															<h4 class="heading">{{ __("Email") }} * </h4>
														</div>
													</div>
													<div class="input-part">
														<input type="email" class="input-field" name="email" placeholder="{{ __("Email Address") }}" value="{{ $data->email }}" disabled>
													</div>
												</div>

{{--												<div class="row">--}}
{{--													<div class="label-part">--}}
{{--														<div class="left-area">--}}
{{--															<h4 class="heading">{{ __("authorized_capital") }} * </h4>--}}
{{--														</div>--}}
{{--													</div>--}}
{{--													<div class="input-part">--}}
{{--														<input type="text" class="input-field" value="{{ $data->authorized_capital }}" name="authorized_capital" placeholder="{{ __("authorized_capital") }}" value="" disabled>--}}
{{--													</div>--}}
{{--												</div>--}}

{{--												<div class="row">--}}
{{--													<div class="label-part">--}}
{{--														<div class="left-area">--}}
{{--															<h4 class="heading">{{ __("Founders") }} * </h4>--}}
{{--														</div>--}}
{{--													</div>--}}
{{--													<div class="input-part">--}}
{{--														<input type="text" class="input-field" value="{{ $data->founders }}" name="founders" placeholder="{{ __("Founders") }}" value="" disabled>--}}
{{--													</div>--}}
{{--												</div>--}}

{{--												<div class="row">--}}
{{--													<div class="label-part">--}}
{{--														<div class="left-area">--}}
{{--															<h4 class="heading">{{ __("Date Of Filling Employees Count") }} * </h4>--}}
{{--														</div>--}}
{{--													</div>--}}
{{--													<div class="input-part">--}}
{{--														<input type="text" class="input-field" value="{{ $data->date_of_filling_employees_count }}" name="date_of_filling_employees_count" placeholder="{{ __("Date Of Filling Employees Count") }}" disabled>--}}
{{--													</div>--}}
{{--												</div>--}}

{{--												<div class="row">--}}
{{--													<div class="label-part">--}}
{{--														<div class="left-area">--}}
{{--															<h4 class="heading">{{ __("Confectionery Specialization") }} * </h4>--}}
{{--														</div>--}}
{{--													</div>--}}
{{--													<div class="input-part">--}}
{{--														<input type="text" class="input-field" value="{{ $data->confectionery_specialization }}" name="confectionery_specialization" placeholder="{{ __("Confectionery Specialization") }}" disabled>--}}
{{--													</div>--}}
{{--												</div>--}}

{{--												<div class="row">--}}
{{--													<div class="label-part">--}}
{{--														<div class="left-area">--}}
{{--															<h4 class="heading">{{ __("Полное наименование банка") }} * </h4>--}}
{{--														</div>--}}
{{--													</div>--}}
{{--													<div class="input-part">--}}
{{--														<input type="text" class="input-field" value="{{ $data->bank_name }}" name="bank_name" placeholder="{{ __("Полное наименование банка") }}" disabled>--}}
{{--													</div>--}}
{{--												</div>--}}

{{--												<div class="row">--}}
{{--													<div class="label-part">--}}
{{--														<div class="left-area">--}}
{{--															<h4 class="heading">{{ __("Номер расчетного счета") }} * </h4>--}}
{{--														</div>--}}
{{--													</div>--}}
{{--													<div class="input-part">--}}
{{--														<input type="text" class="input-field" value="{{ $data->bank_account }}" name="bank_account" placeholder="{{ __("Номер расчетного счета") }}" disabled>--}}
{{--													</div>--}}
{{--												</div>--}}

{{--												<div class="row">--}}
{{--													<div class="label-part">--}}
{{--														<div class="left-area">--}}
{{--															<h4 class="heading">{{ __("Номер корреспондентского счета") }} * </h4>--}}
{{--														</div>--}}
{{--													</div>--}}
{{--													<div class="input-part">--}}
{{--														<input type="text" class="input-field" value="{{ $data->correspondent_account }}" name="correspondent_account" placeholder="{{ __("Номер корреспондентского счета") }}" disabled>--}}
{{--													</div>--}}
{{--												</div>--}}

{{--												<div class="row">--}}
{{--													<div class="label-part">--}}
{{--														<div class="left-area">--}}
{{--															<h4 class="heading">{{ __("БИК банка") }} * </h4>--}}
{{--														</div>--}}
{{--													</div>--}}
{{--													<div class="input-part">--}}
{{--														<input type="text" class="input-field" value="{{ $data->bank_bik }}" name="bank_bik" placeholder="{{ __("БИК банка") }}" disabled>--}}
{{--													</div>--}}
{{--												</div>--}}

{{--												<div class="row">--}}
{{--													<div class="label-part">--}}
{{--														<div class="left-area">--}}
{{--															<h4 class="heading">{{ __("О физ. лицах (если доля в ук > 25%)") }} * </h4>--}}
{{--														</div>--}}
{{--													</div>--}}
{{--													<div class="input-part from-admin-shareholders">--}}
{{--														<div id="shareholders">--}}

{{--															@if ($data->shareholders)--}}
{{--																@forelse ($data->shareholders as $index => $shareholder)--}}
{{--																	<div class="shareholder">--}}
{{--																		<h4 class="shareholder-title">{{ __('Физ. лицо') . ' ' . ($index+1) }}</h4>--}}
{{--																		<input type="text" class="input-field" name="shareholders[{{$index}}][fullname]" placeholder="{{ __("ФИО") }}" value="{{ $shareholder['fullname'] ?? '' }}" disabled>--}}
{{--																		<input type="text" class="input-field datepicker" name="shareholders[{{$index}}][bday]" placeholder="{{__('Дата рождения')}}" value="{{ $shareholder['bday'] ?? '' }}" disabled>--}}
{{--																		<input type="text" class="input-field" name="shareholders[{{$index}}][bloc]" placeholder="{{__('Место рождения')}}" value="{{ $shareholder['bloc'] ?? '' }}" disabled>--}}
{{--																		<input type="text" class="input-field" name="shareholders[{{$index}}][citizenship]" placeholder="{{__('Гражданство')}}" value="{{ $shareholder['citizenship'] ?? '' }}" disabled>--}}
{{--																		<input type="text" class="input-field" name="shareholders[{{$index}}][regloc]" placeholder="{{__('Место жительства')}}" value="{{ $shareholder['regloc'] ?? '' }}" disabled>--}}
{{--																		<input type="text" class="input-field" name="shareholders[{{$index}}][residenceloc]" placeholder="{{__('Место пребывания')}}" value="{{ $shareholder['residenceloc'] ?? '' }}" disabled>--}}
{{--																		<input type="text" class="input-field" name="shareholders[{{$index}}][passportseries]" placeholder="{{__('Серия паспорта')}}" value="{{ $shareholder['passportseries'] ?? '' }}" disabled>--}}
{{--																		<input type="text" class="input-field" name="shareholders[{{$index}}][passportnumber]" placeholder="{{__('Номер паспорта')}}" value="{{ $shareholder['passportnumber'] ?? '' }}" disabled>--}}
{{--																		<input type="text" class="input-field datepicker" name="shareholders[{{$index}}][passportdate]" placeholder="{{__('Дата выдачи')}}" value="{{ $shareholder['passportdate'] ?? '' }}" disabled>--}}
{{--																		<input type="text" class="input-field" name="shareholders[{{$index}}][issuername]" placeholder="{{__('Наименование органа')}}" value="{{ $shareholder['issuername'] ?? '' }}" disabled>--}}
{{--																		<input type="text" class="input-field" name="shareholders[{{$index}}][issuerbranch]" placeholder="{{__('Код подразделения')}}" value="{{ $shareholder['issuerbranch'] ?? '' }}" disabled>--}}
{{--																	</div>--}}
{{--																@empty--}}
{{--																@endforelse--}}
{{--															@endif--}}
{{--														</div>--}}
{{--													</div>--}}
{{--												</div>--}}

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

											</form>


											</div>
										</div>
									</div>
								</div>
							</div>
						</div>

<script>
	$(document).on('click','.remove-img',function () {
		var id = $(this).find('input[type=hidden]').val();
		var us_ph =$('#user_ph').val();
		var parent=$(this).parent().parent().remove();

		$.ajax({
	        type: "GET",
	        url:"{{ route('admin-gallery-deletee') }}",
	        data:{id:id,us_ph:us_ph}
	    });
	});


	$(document).ready(function () {
	$(".edit-vendor-upload-button").click(function () {
		$(this).siblings(".vendor-edit-logo-upload-label").click();
	})
    });

	$(document).ready(function() {
	$('#vendor-edit-logo-upload').change(function() {
		var file = this.files[0];
		var reader = new FileReader();
		reader.onload = function(e) {
		$('.vendor-edit-logo-upload-label').html('<img src="' + e.target.result + '">');
		}
		reader.readAsDataURL(file);
	});

});

// ____________________________________

$(document).ready(function() {
	let bannerFiles = new DataTransfer();
	$('#edit-vendor-upload-banner-button').click(function() {
		// Create a file input element
		var input = $('<input type="file" accept="image/*">');

		// Add change event listener to the input element

		input.change(function() {
			var file = input[0].files[0];

			bannerFiles.items.add(file)
			document.getElementById('vendor-edit-banner-upload').files = bannerFiles.files

			// Create a new file reader
			var reader = new FileReader();

			// Set the file reader's onload event listener
			reader.onload = function() {
			// Create a new image element and set its source to the file reader's result
			// var img = $('<img class="vendor-edit-multiple-image">');

			// img.attr('src', reader.result);

			$('#vendor_edit_multiple_image_container').append('<div class="edit-appended-image-wrapper"><img src="/assets/images/vendors/orange_circle_close_icon.svg" alt="Close icon" class="edit-vendor-orange-close-icon"><img class="vendor-edit-multiple-image" src="' + reader.result + '"></div>');

			$(".edit-vendor-orange-close-icon").click(function () {
				$(this).parent().remove();
				});

			}

			// Read the selected file
			reader.readAsDataURL(file);
		});

		// Click the input element to open the file selection dialog
		input.click();

	});

	$('#edit-vendor-upload-document-button').click(function() {
		$('#doc-inputs').append('<div class="doc-input-row">' +
            '<input hidden id="add_file" type="file" name="documents[]">' +
            '<div class="add_file-parent"><label for="add_file" class="add_file_edit-vendor">выбрать файл</label> <span></span></div>' +
            '<img class="delete-input-file" src="../assets/images/input-doc-row-del-icon.png" alt="">' +
            '</div>');
        $('#add_file').on('change',function (e){
            let file_name =  e.target.files[0].name;
            $('.add_file-parent span').text(file_name)
        })
        $('.delete-input-file').click(function (){
            $(this).closest('.doc-input-row').remove();
        })
	});



	$('#doc-inputs').on('click', '.doc-input-row rm-new-doc', function(e) {
		$(e.target).parent().remove();
	});

	$('.rm-doc').click(function(e) {
		let docId = $(e.target).parent().attr('data-docid');
		let removedInput = $('#removed_docs');
		let removedIds = removedInput.val();
		console.log(removedIds);
		if (removedIds) {
			removedInput.val(removedIds + ',' + docId);
		} else {
			removedInput.val(docId);
		}
		$(this).parent().remove();
	});
});

$(document).ready(function () {
	$(".edit-vendor-orange-close-icon").click(function () {
	  $(this).parent().remove();
	});

	$('.datepicker').datepicker({
		// changeMonth: true,
		changeYear: true,
	});
});


</script>

                        <script src="https://code.jquery.com/ui/1.11.3/jquery-ui.js"></script>
                        <script src="https://rawgit.com/jquery/jquery-ui/master/ui/i18n/datepicker-ru.js"></script>
                        <script>
                            $(function(){


                                $("#localizatedata9").datepicker({
                                    format : 'Y/m/d',
                                    changeYear: true,
                                    // maxDate: '+0D',
                                    // minDate: new Date(Number(minDate[0]), Number(minDate[1]-1), Number(minDate[2]) ),
                                    keydown: false,
                                    monthNames : ['Январь','Февраль','Март','Апрель','Май','Июнь','Июль','Август','Сентябрь','Октябрь','Ноябрь','Декабрь'],
                                    dayNamesMin : ['Вс','Пн','Вт','Ср','Чт','Пт','Сб'],

                                });
                            });
                        </script>

@endsection
