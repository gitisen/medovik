@extends('layouts.admin')

@section('content')

            <div class="content-area edit-page edit-click ">


              <div class="mr-breadcrumb">
                <div class="row">
                  <div class="col-lg-12">
                      <h4 class="heading">{{ __('Edit Page') }} <a class="add-btn" href="javascript:history.back()"><i class="fas fa-arrow-left"></i> {{ __("Back") }}</a></h4>
                      <ul class="links">
                        <li>
                          <a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }} </a>
                        </li>
                        <li>
                          <a href="javascript:;">{{ __('Menu Page Settings') }} </a>
                        </li>
                        <li>
                          <a href="{{ route('admin-page-index') }}">{{ __('Pages') }}</a>
                        </li>
                        <li>
                          <a href="{{ route('admin-page-edit',$data->id) }}">{{ __('Edit') }}</a>
                        </li>
                      </ul>
                  </div>
                </div>
              </div>

              <div class="product-area add-product-content1 add-product-content2">
                <div class="row">
                  <div class="col-lg-12">
                    <div class="product-description">
                      <div class="body-area">

                      <div class="gocover" style="background: url({{asset('assets/images/'.$gs->admin_loader)}}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>

                      @include('alerts.admin.form-both')


                      <form id="geniusform" action="{{route('admin-page-update',$data->id)}}" method="POST" enctype="multipart/form-data">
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
                                  @if($ldata->language == 'Русский')
                                    <option value="{{ $ldata->id }}" {{ $ldata->id == $data->language_id ? 'selected' : '' }}>{{ $ldata->language }}</option>
                                  @endif
                                @endforeach
                              </select>
                          </div>
                        </div>--}}


                        <div class="row">
                          <div class="edit-label">
                            <div class="left-area">
                                <h4 class="heading">{{ __('Title') }} *</h4>
                                {{--<p class="sub-heading">{{ __('(In Any Language)') }}</p>--}}
                            </div>
                          </div>
                          <div class="edit-input">
                            <input type="text" class="input-field" name="title" placeholder="{{ __('Title') }}" value="{{$data->title}}" required="">
                          </div>
                        </div>



                        <div class="row">
                          <div class="edit-label">
                            <div class="left-area">
                                <h4 class="heading">{{ __('Slug') }} *</h4>
                                {{--<p class="sub-heading">{{ __('(In Any Language)') }}</p>--}}
                            </div>
                          </div>
                          <div class="edit-input">
                            <input type="text" class="input-field" name="slug" placeholder="{{ __('Slug') }}" value="{{$data->slug}}" required="">
                          </div>
                        </div>

                        <div class="row">
                            <div class="edit-label featue-img">
                              <div class="left-area">
                                  <h4 class="heading">{{ __('Current Featured Image') }} *</h4>
                              </div>
                            </div>
                            <div class="edit-input upload-file-part">


                              <div class="img-upload edit-page-upload-wrapper">
                                  <div id="image-preview" class="img-preview" style="background: url({{ $data->photo ? asset('assets/images/pages/'.$data->photo):asset('assets/images/noimage.png') }});">
                                  <img src="/assets/images/products/product_icons/product_upload_icon.svg" alt="Upload icon" class="upload-icon">
                                      <input type="file" name="photo" class="img-upload edit-page-upload-input" id="image-upload">
                                  </div>
                                  <label for="image-upload" class="img-label" id="image-label"><i class="icofont-upload-alt"></i>{{ __('Upload Image') }}</label>
                              </div>
                            </div>
                        </div>
                        <div class="row edit-page-margin-bottom">
                          <div class="edit-label">
                            <div class="left-area">
                              <h4 class="heading">
                                   {{ __('Description') }} *
                              </h4>
                            </div>
                          </div>
                          <div class="edit-input editor">
                              <textarea class="nic-edit-p" name="details" placeholder="{{ __('Description') }}">{{ $data->details }}</textarea>
                              <div class="checkbox-wrapper custom-control custom-checkbox edit">
                                  <input type="checkbox" name="secheck" class="checkclick custom-control-input" id="allowProductSEO" {{ ($data->meta_tag != null || strip_tags($data->meta_description) != null) ? 'checked':'' }}>
                                  <label for="allowProductSEO" class="custom-control-label">{{ __('Allow Page SEO') }}</label>
                                </div>
                          </div>
                        </div>

                        <div class="{{ ($data->meta_tag == null && strip_tags($data->meta_description) == null) ? "":"showbox" }} meta-tage-block">
                          <div class="row metatags">
                            <div class="edit-label">
                              <div class="left-area">
                                  <h4 class="heading">{{ __('Meta Tags') }} *</h4>
                              </div>
                            </div>
                            <div class="edit-input">
                              <ul id="metatags" class="myTags">
                                @foreach (explode(',',$data->meta_tag) as $element)
                                  <li>{{  $element }}</li>
                                @endforeach
                              </ul>
                            </div>
                          </div>

                          <div class="row">
                            <div class="edit-label">
                              <div class="left-area">
                                <h4 class="heading">
                                    {{ __('Meta Description') }} *
                                </h4>
                              </div>
                            </div>
                            <div class="edit-input">
                              <div class="text-editor">
                                <textarea name="meta_description" class="input-field" placeholder="{{ __('Meta Description') }}">{{ $data->meta_description }}</textarea>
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

@section('scripts')
<script type="text/javascript">

(function($) {
		"use strict";

          $("#metatags").tagit({
          fieldName: "meta_tag[]",
          allowSpaces: true
          });

})(jQuery);

</script>
@endsection
