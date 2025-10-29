@extends('layouts.load')

@section('content')

            <div class="content-area">

              <div class="add-product-content1">
                <div class="">
                  <div class="col-lg-12">
                    <div class="product-description">
                      <div class="body-area">
                        @include('alerts.admin.form-error')
                      <form id="geniusformdata" action="{{route('admin-subcat-update',$data->id)}}" method="POST" enctype="multipart/form-data">
                        {{csrf_field()}}

                        <div class="row">
                          <div class="category-part category-edit-modal">
                            <div class="left-area">
                                <h4 class="heading text-left">{{ __("Category") }}*</h4>
                            </div>
                          </div>
                          <div class="select-part">
                              <select name="category_id"  class="popup-nice-select">
                                  <option value="">{{ __("Select Category") }}</option>
                                    @foreach($cats as $cat)
                                      <option value="{{ $cat->id }}" {{ $data->category_id == $cat->id ? 'selected' :'' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                          </div>
                        </div>

                        <script>
                          // $(document).ready(function () {

                          //   $('.popup-nice-select').select2();
                          //   $('.popup-nice-select').niceSelect();
                          // })

                        </script>

                        <div class="row">
                          <div class="name-part">
                            <div class="left-area">
                                <h4 class="heading text-left">{{ __("Name") }} *</h4>
                                <p class="sub-heading">{{__('(In Any Language)')}}</p>
                            </div>
                          </div>
                          <div class="name-input-part">
                            <input type="text" class="input-field" name="name" placeholder="{{ __("Enter Name") }}"  value="{{$data->name}}">
                          </div>
                        </div>

                        <div class="row">
                          <div class="slug-part">
                            <div class="left-area">
                                <h4 class="heading text-left">{{ __("Slug") }} *</h4>
                                <p class="sub-heading">{{__('(In Any Language)')}}</p>
                            </div>
                          </div>
                          <div class="slug-input-part">
                            <input type="text" class="input-field" name="slug" placeholder="{{ __("Enter Slug") }}"  value="{{$data->slug}}">
                          </div>
                        </div>

                        <br>
                        <div class="row justify-content-center">
                          <div class="">
                            <div class="left-area">
                            </div>
                          </div>
                          <div class="">
                            <button class="addProductSubmit-btn" type="submit">{{ __("Save") }}</button>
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
