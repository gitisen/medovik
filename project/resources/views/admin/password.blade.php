@extends('layouts.admin')
@section('content')

						<div class="content-area change-password">
							<div class="mr-breadcrumb">
								<div class="row">
									<div class="col-lg-12">
											<h4 class="heading">{{ __('Change Password') }}</h4>
											<ul class="links">
												<li>
													<a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }} </a>
												</li>
												<li>
													<a href="{{ route('admin.password') }}">{{ __('Change Password') }} </a>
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
											<form id="geniusform" action="{{ route('admin.password.update') }}" method="POST" enctype="multipart/form-data">
												{{csrf_field()}}

                        @include('alerts.admin.form-both')  

												<div class="d-flex change-password-part">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __('Current Password') }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="password" class="input-field" name="cpass" placeholder="{{__('Enter Current Password')}}" required="" value="">
													</div>
												</div>


												<div class="d-flex change-password-part">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __('New Password') }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="password" class="input-field" name="newpass" placeholder="{{__('Enter New Password')}}" required="" value="">
													</div>
												</div>

												<div class="d-flex change-password-part">
													<div class="label-part">
														<div class="left-area">
																<h4 class="heading">{{ __('Re-Type New Password') }} *</h4>
														</div>
													</div>
													<div class="input-part">
														<input type="password" class="input-field" name="renewpass" placeholder="{{ __('Re-Type New Password') }}" required="" value="">
													</div>
												</div>

						                        <div class="row justify-content-center change-password-button">
						                          <div class="">
						                            <div class="left-area">
						                              
						                            </div>
						                          </div>
						                          <div class="">
						                            <button class="addProductSubmit-btn" type="submit">{{ __('Save') }}</button>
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