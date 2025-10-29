@extends('layouts.load')

@section('content')
            <div class="content-area">

              <div class="add-product-content1">
                <div class="">
                  <div class="col-lg-12">
                    <div class="product-description">
                      <div class="body-area">
                        @include('alerts.admin.form-error')
                      <form id="geniusformdata" action="{{route('admin-subcat-create')}}" method="POST" enctype="multipart/form-data">
                        {{csrf_field()}}

                        <div class="row">
                          <div class="category-part">
                            <div class="left-area">
                                <h4 class="heading text-left">{{ __("Category") }}*</h4>
                            </div>
                          </div>
                          <div class="select-part">
                              <select  name="category_id"  class="popup-nice-select">
                                  <option value="">{{ __("Select Category") }}</option>
                                    @foreach($cats as $cat)
                                      <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                <script>
                                  // $(document).ready(function () {
                                  //   $('.popup-nice-select').niceSelect('update');
                                  //   $('.popup-nice-select').niceSelect('destroy');
                                  //   $('.popup-nice-select').niceSelect();
                                  // });
                                  $(document).ready(function() {
                                    $('.popup-nice-select').on('shown.bs.modal', function () {
                                      $('#color-select-modal').niceSelect(); // Initialize Nice Select plugin
                                    });
                                  });

                                </script>
                          </div>
                        </div>


                        <div class="row">
                          <div class="name-part">
                            <div class="left-area">
                                <h4 class="heading text-left">{{ __("Name") }} *</h4>
                                <p class="sub-heading">{{ __("(In Any Language)") }}</p>
                            </div>
                          </div>
                          <div class="name-input-part">
                            <input type="text" class="input-field" name="name" placeholder="{{ __("Enter Name") }}"  value="">
                          </div>
                        </div>

                        <div class="row">
                          <div class="slug-part">
                            <div class="left-area">
                                <h4 class="heading text-left">{{ __("Slug") }} *</h4>
                                <p class="sub-heading">{{ __("(In Any Language)") }}</p>
                            </div>
                          </div>
                          <div class="slug-input-part">
                            <input type="text" class="input-field" name="slug" placeholder="{{ __("Enter Slug") }}"  value="">
                          </div>
                        </div>

                        <br>
                        <div class="row justify-content-center">
                          <div class="">
                            <div class="left-area">

                            </div>
                          </div>
                          <div class="">
                            <button class="addProductSubmit-btn" type="submit">{{ __("Create") }}</button>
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
