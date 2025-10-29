@extends('layouts.load')
@section('content')

						<div class="content-area">
							<div class="add-product-content1">
								<div class="">
									<div class="col-lg-12">
										<div class="product-description">
											<div class="body-area">
											@include('alerts.admin.form-error') 
											<form id="geniusformdata" action="{{route('admin-vendor-verify-submit',$data->id)}}" method="POST" enctype="multipart/form-data">
												{{csrf_field()}}
												<div class="row">
													<div class="details-part">
														<div class="left-area">
																<h4 class="heading">{{ __('Details') }} *</h4>
																<p class="sub-heading">{{ __('(In Any Language)') }}</p>
														</div>
													</div>
                                                    <div class="details-textarea-part">
                                                        <textarea class="input-field" name="details"  placeholder="{{ __('Enter Verification Details') }}" ></textarea> 
                                                    </div>
												</div>
                                                <input type="hidden" name="user_id" value="{{ $data->id }}">

												<div class="row justify-content-center mb-0">
													<div class="">
														<div class="left-area">
															
														</div>
													</div>
													<div class="">
														<button class="addProductSubmit-btn" type="submit">{{ __('Send') }}</button>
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