@extends('layouts.admin')
@section('content')

            <div class="content-area breadcrumb-banner">
              <div class="mr-breadcrumb">
                <div class="row">
                  <div class="col-lg-12">
                      <h4 class="heading">{{ __('Breadcrumb Banner') }} </h4>
                      <ul class="links">
                        <li>
                          <a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }} </a>
                        </li>
                        <li>
                          <a href="javascript:;">{{ __('General Settings') }} </a>
                        </li>
                        <li>
                          <a href="javascript:;">{{ __('Breadcrumb Banner') }} </a>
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
                      <form id="geniusform" action="{{ route('admin-gs-update') }}" method="POST" enctype="multipart/form-data">
                        {{csrf_field()}}

                        @include('alerts.admin.form-both')

                                    <div class="d-flex breadcramb-bannner-wrapper first">
                                      <div class="breadcramb-banner-label-part">
                                        <div class="left-area">
                                            <h4 class="heading breadcramb-banner-image-headeang"> {{ __('Banner Image') }} *</h4>
                                            <span class="breadcramb-banner-image-text">{{ __('Preferred Size: 600 X 600 Pixel') }}</span>
                                        </div>
                                      </div>
                                      <div class="breadcramb-banner-image-part">
                                        <div class="img-upload">
                                            <div id="image-preview" class="img-preview" style="background: url({{ $gs->breadcrumb_banner ? asset('assets/images/'.$gs->breadcrumb_banner):asset('assets/images/noimage.png') }});">
                                                <div class="breadcramp-image-upload-button-wrapper">
                                                  <img src="/assets/images/products/product_icons/product_upload_icon.svg" alt="Upload icon" class="upload-icon">
                                                  <label for="image-upload" class="img-label" id="image-label"><img src="/assets/images/orders/plus_sign.svg" alt="Plus icon" class="plus-sign-icon">{{ __('Upload Image') }}</label>
                                                  <input type="file" name="breadcrumb_banner" class="img-upload" id="image-upload">
                                                </div>
                                              </div>

                                        </div>
                                      </div>
                                    </div>
                                    <div class="d-flex breadcramb-bannner-wrapper second">
                                        <div class="breadcramb-banner-label-part">
                                            <div class="left-area">
                                                <h4 class="heading breadcramb-banner-image-headeang"> {{ __('Banner Image') }} 2 *</h4>
                                                <span class="breadcramb-banner-image-text">{{ __('Preferred Size: 600 X 600 Pixel') }}</span>
                                            </div>
                                        </div>
                                        <div class="breadcramb-banner-image-part">
                                            <div class="img-upload">
                                                <div id="image-preview" class="img-preview" style="background: url({{ $gs->vendors_feed_banner ? asset('assets/images/'.$gs->vendors_feed_banner):asset('assets/images/noimage.png') }});">
                                                    <div class="breadcramp-image-upload-button-wrapper">
                                                      <img src="/assets/images/products/product_icons/product_upload_icon.svg" alt="Upload icon" class="upload-icon">
                                                      <label for="image-upload" class="img-label" id="image-label"><img src="/assets/images/orders/plus_sign.svg" alt="Plus icon" class="plus-sign-icon">{{ __('Upload Image') }}</label>
                                                      <input type="file" name="vendors_feed_banner" class="img-upload" id="image-upload">
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>





                                    <div class="row justify-content-center">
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
