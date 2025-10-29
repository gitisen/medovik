@extends('layouts.admin')
@section('content')

            <div class="content-area edit-faq add-faq">

              <div class="mr-breadcrumb">
                <div class="row">
                  <div class="col-lg-12">
                      <h4 class="heading">{{ __('Add New Faq') }} <a class="add-btn" href="javascript:history.back()"><i class="fas fa-arrow-left"></i> {{ __("Back") }}</a></h4>
                      <ul class="links">
                        <li>
                          <a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }} </a>
                        </li>
                        <li>
                          <a href="javascript:;">{{ __('Menu Page Settings') }} </a>
                        </li>
                        <li>
                          <a href="{{ route('admin-faq-index') }}">{{ __('Faq') }}</a>
                        </li>
                        <li>
                          <a href="{{ route('admin-faq-create') }}">{{ __('Add') }}</a>
                        </li>
                      </ul>
                  </div>
                </div>
              </div>

              <div class="add-product-content1 add-product-content2">
                <div class="row">
                  <div class="col-lg-12">
                    <div class="product-description">
                      <div class="body-area">

                        <div class="gocover" style="background: url({{asset('assets/images/'.$gs->admin_loader)}}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

                        @include('alerts.admin.form-both')
                      <form id="geniusform" action="{{route('admin-faq-create')}}" method="POST" enctype="multipart/form-data">
                        {{csrf_field()}}
                          <select name="language_id" hidden>
                                  <option value="{{ (new \App\Http\Controllers\Admin\LanguageController)->getDefaultLanguageId() }}"></option>
                          </select>

												{{--<div class="row">
													<div class="col-lg-4">
													<div class="left-area">
														<h4 class="heading">{{ __('Select Language') }}*</h4>
													</div>
													</div>
													<div class="col-lg-7">
														<select name="language_id" required="">
															@foreach(DB::table('languages')->get() as $ldata)
																<option value="{{ $ldata->id }}">{{ $ldata->language }}</option>
															@endforeach
														</select>
													</div>
												</div>--}}


                          <div class="row">
                              <div class="label-part">
                                  <div class="left-area">
                                      {{--<h4 class="heading">{{ __('Title') }} *</h4>--}} {{--This line may effect localization!!!--}}
                                      <h4 class="heading">{{ __('Question') }}*</h4>
                                      {{--<p class="sub-heading">{{ __('(In Any Language)') }}</p>--}}
                                  </div>
                              </div>
                              <div class="input-part">
                                  <input type="text" class="input-field" name="title" placeholder="{{ __('Question') }}"
                                         value="{{ Request::old('title') }}">
                              </div>
                          </div>

                          <div class="row">
                              <div class="label-part">
                                  <div class="left-area">
                                      <h4 class="heading">
                                          {{--{{ __('Description') }} *--}}
                                          {{ __('Answer') }}*
                                      </h4>
                            </div>
                          </div>
                          <div class="input-part editor">
                              <textarea  class="nic-edit" name="details" placeholder="{{ __('Answer') }}">{{ Request::old('details') }}</textarea>
                          </div>
                        </div>

                        <div class="row justify-content-center">
                          <div class="">
                            <div class="left-area">

                            </div>
                          </div>
                          <div class="">
                            <button class="addProductSubmit-btn" type="submit">{{ __('Create FAQ') }}</button>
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
