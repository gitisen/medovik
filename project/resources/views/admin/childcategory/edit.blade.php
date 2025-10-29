@extends('layouts.load')

@section('content')

            <div class="content-area">

              <div class="add-product-content1">
                <div class="">
                  <div class="col-lg-12">
                    <div class="product-description">
                      <div class="body-area">
                        @include('alerts.admin.form-error')
                      <form id="geniusformdata" action="{{route('admin-childcat-update',$data->id)}}" method="POST" enctype="multipart/form-data">
                        {{csrf_field()}}

                        <div class="row">
                          <div class="category-part category-edit-modal">
                            <div class="left-area">
                                <h4 class="heading text-left">{{ __('Category') }}*</h4>
                            </div>
                          </div>
                          <div class="select-part">
                              <select id="cat" >
                                  <option value="">{{ __('Select Category') }}</option>
                                    @foreach($cats as $cat)
                                      <option data-href="{{ route('admin-subcat-load',$cat->id) }}" value="{{ $cat->id }}" {{ $cat->id == $data->subcategory->category->id ? "selected":"" }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                          </div>
                        </div>

                        <div class="row">
                          <div class="sub-category-part category-edit-modal">
                            <div class="left-area">
                                <h4 class="heading text-left">{{ __('Sub Category') }} *</h4>
                            </div>
                          </div>
                          <div class="select-part">
                              <select id="subcat"  name="subcategory_id" >
                                <option value="">{{ __('Select Sub Category') }}</option>
                                @foreach($data->subcategory->category->subs as $sub)
                                  <option value="{{$sub->id}}" {{$sub->id == $data->subcategory->id ? "selected":""}}>{{__($sub->name)}}</option>
                                @endforeach
                              </select>
                          </div>
                        </div>

                        <div class="row">
                          <div class="name-part">
                            <div class="left-area">
                                <h4 class="heading text-left">{{ __('Name') }} *</h4>
                                <p class="sub-heading">{{ __('(In Any Language)') }}</p>
                            </div>
                          </div>
                          <div class="name-input-part">
                            <input type="text" class="input-field" name="name" placeholder="{{ __('Enter Name') }}"  value="{{$data->name}}">
                          </div>
                        </div>

                        <div class="row">
                          <div class="slug-part">
                            <div class="left-area">
                                <h4 class="heading text-left">{{ __('Slug') }} *</h4>
                                <p class="sub-heading">{{ __('(In English)') }}</p>
                            </div>
                          </div>
                          <div class="slug-input-part">
                            <input type="text" class="input-field" name="slug" placeholder="{{ __('Enter Slug') }}"  value="{{$data->slug}}">
                          </div>
                        </div>

                        <br>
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
