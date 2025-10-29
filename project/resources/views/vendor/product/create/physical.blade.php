@extends('layouts.vendor')
@section('styles')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<style>
    .mytooltip {
  radius: 4px !important;
  background-color:  #ff9332;
  color: #fff;
  font-weight: 700;
  font-size: 15px;
  border-radius: 20px;
  width: 200px;
  text-align: center;
  font: bold 14px ;
  font-stretch: condensed;
  text-decoration: none;
  box-shadow: 0 0 10px#ADADAD;
}
</style>
    <link href="{{asset('assets/admin/css/product.css')}}" rel="stylesheet"/>
    <link href="{{asset('assets/admin/css/jquery.Jcrop.css')}}" rel="stylesheet"/>
    <link href="{{asset('assets/admin/css/Jcrop-style.css')}}" rel="stylesheet"/>

@endsection
@section('content')

    <div class="content-area add-products products add-products-click">
        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading">{{ __('Add New Product') }} <a class="add-btn"
                                                                       href="{{ route('vendor-prod-index') }}"><i
                                class="fas fa-arrow-left"></i> {{ __('Back') }}</a></h4>
                    <ul class="links">
                        <li>
                            <a href="{{ route('vendor.dashboard') }}">{{ __('Dashboard') }} </a>
                        </li>
                        <li>
                            <a href="{{ route('vendor-prod-index') }}">{{ __('Products') }}</a>
                        </li>
                        <li>
                            <a href="{{ route('vendor-prod-create') }}">{{ __('Add Product') }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="form_for_alets">
            @include('alerts.admin.form-both')
        </div>
        <form id="geniusform" action="{{route('vendor-prod-store')}}" method="POST" enctype="multipart/form-data">
            {{csrf_field()}}

            <div class="row product-name-features-image-part-total-wrapper">
                <div class="product-name-part">
                    <div class="add-product-content">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="product-description">
                                    <div class="body-area">
                                        <div class="gocover"
                                             style="background: url({{asset('assets/images/'.$gs->admin_loader)}}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>
                                        {{--<div class="row">
                                            <div class="col-lg-12">
                                            <div class="left-area">
                                                <h4 class="heading">{{ __('Select Language') }}*</h4>
                                            </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <select name="language_id" required="">
                                                    @foreach(DB::table('languages')->get() as $ldata)
                                                        @if($ldata->language == 'Русский')
                                                            <option value="{{ $ldata->id }}">{{ $ldata->language }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>--}}

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Product Name') }} * </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="text" class="input-field"
                                                       placeholder="{{ __('Enter Product Name') }}" name="name" maxlength="140">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Product Sku') }} * </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="text" class="input-field"
                                                       placeholder="{{ __('Enter Product Sku') }}" name="sku"
                                                       maxlength="15"
                                                       value="{{ Str::random(3).substr(time(), 6,8).Str::random(3) }}">
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Category') }} *</h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <select id="cat" name="category_id">
                                                    <option value="">{{ __('Select Category') }}</option>
                                                    @foreach($cats as $cat)
                                                        <option data-href="{{ route('vendor-subcat-load',$cat->id) }}"
                                                                value="{{ $cat->id }}">{{$cat->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Sub Category') }}</h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <select id="subcat" name="subcategory_id" disabled="">
                                                    <option value="">{{ __('Select Sub Category') }}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Child Category') }}</h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <select id="childcat" name="childcategory_id" disabled="">
                                                    <option value="">{{ __('Select Child Category') }}</option>
                                                </select>
                                            </div>
                                        </div>


                                        {{-- ATTRIBUTE MODAL --}}

                                        <div class="modal fade" id="attribute" tabindex="-1" role="dialog"
                                             aria-labelledby="attribute" aria-hidden="true">

                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content vendor-ingredients phisical">
                                                    <div class="submit-loader">
                                                        <img src="{{asset('assets/images/'.$gs->admin_loader)}}" alt="">
                                                    </div>
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">{{__('Add ingredients group')}}</h5>
                                                        <button type="button" class="close" id="close_attr_modal"
                                                                data-dismiss="modal"
                                                                aria-label="Close">
                                                            <span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">

                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- ATTRIBUTE MODAL ENDS --}}


                                        {{-- ATTRIBUTE EDIT MODAL --}}

                                        <div class="modal fade" id="attribute_edit" tabindex="-1" role="dialog"
                                             aria-labelledby="attribute" aria-hidden="true">

                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="submit-loader">
                                                        <img src="{{asset('assets/images/'.$gs->admin_loader)}}" alt="">
                                                    </div>
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">{{__('Edit ingredients group')}}</h5>
                                                        <button type="button" class="close" id="close_attr_modal_edit"
                                                                data-dismiss="modal"
                                                                aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">

                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- ATTRIBUTE MODAL ENDS --}}

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">

                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <ul class="list">
                                                    <li>
                                                        <input class="checkclick" name="measure_check" type="checkbox"
                                                               id="measure_check" value="1">
                                                        <label
                                                            for="measure_check" class="pointer-event-none">{{ __('Allow Product Measurement') }}
                                                            *</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>


                                        <div class="">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="left-area">
                                                        <h4 class="heading d-none">{{ __('Product Measurement') }}</h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <select id="product_measure" name="product_measure">
                                                        <option value="Piece">{{ __('Piece') }}</option>
                                                        <option value="Gram">{{ __('Gram') }}</option>
                                                    </select>
                                                    <input class="input-field measure_value" id="measure_value"
                                                           name="measure_value" type="number"
                                                           placeholder="{{ __('Input Measure Value') }}" value="" hidden
                                                           disabled>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">

                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <ul class="list">
                                                    <li>
                                                        <input class="checkclick" name="minimum_qty_check"
                                                               type="checkbox" id="check111" value="1">
                                                        <label
                                                            for="check111" class="pointer-event-none">{{ __('Allow Minimum Order Qty') }}*</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>


                                        <div class="">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading d-none">{{ __('Product Minimum Order Qty') }} </h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 cr-prd-num">
                                                    <input min="0" type="number" class="input-field min_clear"
                                                           placeholder="{{ __('Minimum Order Qty') }}"
                                                           name="minimum_qty">
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">

                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <ul class="list">
                                                    <li>
                                                        <input class="checkclick" name="maximum_qty_check"
                                                               type="checkbox" id="check_max_qty" value="1">
                                                        <label
                                                            for="check_max_qty" class="pointer-event-none">{{ __('Allow Maximum Order Qty') }}*</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading d-none">{{ __('Product Maximum Order Qty') }} </h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 cr-prd-num">
                                                    <input type="number" class="input-field max_clear"
                                                           placeholder="{{ __('Maximum Order Qty') }}"
                                                           name="maximum_qty"
                                                           min="0">
                                                </div>
                                            </div>

                                        </div>


                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">

                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <ul class="list">
                                                    <li>
                                                        <input class="checkclick" name="shipping_time_check"
                                                               type="checkbox" id="check1" value="1">
                                                        <label
                                                            class="pointer-event-none"  for="check1">{{ __('Allow Estimated Preparing Time') }}</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>


                                        <div class="">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading d-none">{{ __('Product Estimated Preparing Time') }} </h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 11111111">
                                                    <input type="number" class="input-field"
                                                           placeholder="{{__('Enter time in days')}}"
                                                           onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                                           name="ship"
                                                           min="0">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">

                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <ul class="list">
                                                    <li>
                                                        <input class="checkclick" name="shelf_life_check"
                                                               type="checkbox" id="shelf_life_check" value="1">
                                                        <label
                                                            for="shelf_life_check" class="pointer-event-none">{{ __('Shelf Life Check') }}</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>


                                        <div class="">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading d-none">{{ __('Shelf Life in days') }}
                                                        </h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <input type="number" class="input-field"
                                                           placeholder="{{__('Enter shelf life in days')}}"
                                                           onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                                           name="shelf_life"
                                                           min="0">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">

                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <ul class="list">
                                                    <li>
                                                        <input class="checkclicks" name="attributes_check"
                                                               type="checkbox"
                                                               id="attr_check" value="1">
                                                        <label
                                                            for="attr_check" class="pointer-event-none">{{ __('Allow Replacement Ingredients') }}</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="allow-ingredients-content button-add">
                                            {{--<div class="row">
                                                <div class="col-lg-4">
                                                    <div class="left-area">
                                                        <h4 class="heading">
                                                            {{ __('Add replacement ingredients') }}
                                                            *
                                                        </h4>
                                                    </div>
                                                </div>
                                            </div>--}}
                                            <div id="productAttributes"></div>
                                            <div class="col-lg-12">
                                                    <a data-href="{{route('vendor-attr-CreateForProduct')}}"
                                                       class="attribute ingredient-link"
                                                       data-toggle="modal"
                                                       data-target="#attribute">
                                                       <img src="/assets/images/orders/plus_sign.svg" alt="Plus icon" class="plus-sign-icon">{{ __('Add Group of Ingredients') }}
                                                    </a>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <ul class="list">
                                                    <li>
                                                        <input class="checkclick" name="nutr_value_check"
                                                               type="checkbox" id="check_nutr_value" value="1">
                                                        <label
                                                            for="check_nutr_value" class="pointer-event-none">{{ __('Add Nutritional Values') }}</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>


                                        <div class="product-100-gram-wrapper">
                                            <div class="row" id="product-100-gram">
                                                <div class="col-lg-12">
                                                    <ul class="list">
                                                        <li>
                                                            <input class="checkclick"
                                                                   name="nutr_value_check_per100grams"
                                                                   type="checkbox"
                                                                   id="check_nutr_value_per_100grams"
                                                                   value="1">
                                                            <label
                                                                for="check_nutr_value_per_100grams" class="pointer-event-none">{{ __('100 gr of Product') }} </label>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="" id="product-100-gram-values">
                                                <div class="col-lg-12 label-input-change">
                                                    <label for="nutr_value_proteins">{{ __('Proteins') }}</label>
                                                    <input type="number" class="input-field natural_values"
                                                           placeholder="{{ __('0') }}" id="nutr_value_proteins"
                                                           name="nutr_value_proteins"
                                                           value="" min="0">
                                                </div>
                                                <div class="col-lg-12 label-input-change">
                                                    <label
                                                        for="nutr_value_kkal">{{ __('KCal') }}</label>
                                                    <input type="number"
                                                        class="input-field natural_values"
                                                        placeholder="{{ __('0') }}"
                                                           id="nutr_value_kkal"
                                                           value=""
                                                           name="nutr_value_kkal"
                                                           min="0">
                                                </div>
                                                <div class="col-lg-12 label-input-change">
                                                    <label for="nutr_value_fats">{{ __('Fats') }}</label>
                                                    <input type="number" class="input-field natural_values"
                                                           placeholder="{{ __('0') }}" id="nutr_value_fats"
                                                           name="nutr_value_fats"
                                                           value=""
                                                           min="0">
                                                </div>
                                                <div class="col-lg-12 label-input-change">
                                                    <label
                                                        for="nutr_value_carbohydrates">{{ __('Carbohydrates') }}</label>
                                                    <input type="number" class="input-field natural_values"
                                                           placeholder="{{ __('0') }}"
                                                           id="nutr_value_carbohydrates"
                                                           name="nutr_value_carbohydrates"
                                                           value="" min="0">
                                                </div>
                                            </div>

                                            <div class="row" id="finished_product">
                                                <div class="col-lg-12">
                                                    <ul class="list">
                                                        <li>
                                                            <input class="checkclick"
                                                                   name="nutr_value_check_per_product"
                                                                   type="checkbox" id="check_nutr_value_per_product"
                                                                   value="1">
                                                            <label
                                                                for="check_nutr_value_per_product" class="pointer-event-none">{{ __('Finished Product') }} </label>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="" id="finished_product_values">
                                                <div class="col-lg-12 label-input-change">
                                                    <label
                                                        for="nutr_value_proteins_per_product">{{ __('Proteins') }}</label>
                                                    <input type="number" class="input-field natural_values"
                                                           placeholder="{{ __('0') }}"
                                                           id="nutr_value_proteins_per_product"
                                                           name="nutr_value_proteins_per_product"
                                                           value="" min="0">
                                                </div>
                                                <div class="col-lg-12 label-input-change">
                                                    <label
                                                        for="nutr_value_fats_kkal">{{ __('KCal') }}</label>
                                                    <input type="number"
                                                        class="input-field natural_values"
                                                        placeholder="{{ __('0') }}"
                                                           id="nutr_value_fats_kkal"
                                                           value=""
                                                           name="nutr_value_fats_kkal" min="0">
                                                </div>
                                                <div class="col-lg-12 label-input-change">
                                                    <label
                                                        for="nutr_value_fats_per_product">{{ __('Fats') }}</label>
                                                    <input type="number" class="input-field natural_values"
                                                           placeholder="{{ __('0') }}"
                                                           id="nutr_value_fats_per_product"
                                                           name="nutr_value_fats_per_product"
                                                           value="" min="0">
                                                </div>
                                                <div class="col-lg-12 label-input-change">
                                                    <label
                                                        for="nutr_value_carbohydrates_per_product">{{ __('Carbohydrates') }}</label>
                                                    <input type="number" class="input-field natural_values"
                                                           placeholder="{{ __('0') }}"
                                                           id="nutr_value_carbohydrates_per_product"
                                                           name="nutr_value_carbohydrates_per_product"
                                                           value="" min="0">
                                                </div>
                                            </div>
                                        </div>


                                        <div class="row last-checkbox-part">
                                            <div class="col-lg-12">
                                                <div class="left-area">

                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <ul class="list">
                                                    <li>
                                                        <input class="checkclick" name="allergen_check" type="checkbox"
                                                               id="allergen_check" value="1">
                                                        <label for="allergen_check" class="pointer-event-none">{{ __('Add Allergens') }}</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="">
                                            <div class="row allergen-dropdown-part">
                                                <div class="col-lg-12">
                                                    <label for="allergen_gluten">{{ __('Gluten') }}</label>
                                                    <select id="allergen_gluten" name="allergen_gluten">
                                                        <option value="Yes">{{ __('Yes') }}</option>
                                                        <option value="No" selected>{{ __('No') }}</option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-12">
                                                    <label for="allergen_lactose">{{ __('Lactose') }}</label>
                                                    <select id="allergen_lactose" name="allergen_lactose">
                                                        <option value="Yes">{{ __('Yes') }}</option>
                                                        <option value="No" selected>{{ __('No') }}</option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-12">
                                                    <label for="allergen_nuts">{{ __('Nuts') }}</label>
                                                    <select id="allergen_nuts" name="allergen_nuts">
                                                        <option value="Yes">{{ __('Yes') }}</option>
                                                        <option value="No" selected>{{ __('No') }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <input type="hidden" id="allergens" name="allergens" value="">


                                        <div class="row first-redactor-part">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Product Description') }}*
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="text-editor">
                                                    <textarea class="nic-edit-p" name="details"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row second-redactor-part">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Product Buy/Return Policy') }}*
                                                        <a class="help_btn" href="https://medovikoff.store/return_policy" target="_blank">
                                                         
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                            <path d="M10 0C4.48 0 0 4.481 0 10C0 15.521 4.48 20 10 20C15.53 20 20 15.521 20 10C20 4.481 15.53 0 10 0Z" fill="#FFAF36"/>
                                                            <path d="M10.005 7.08008C9.515 7.08008 9.125 6.68008 9.125 6.20008C9.125 5.72008 9.515 5.33008 9.995 5.33008C10.485 5.33008 10.875 5.72008 10.875 6.20008C10.875 6.68008 10.485 7.08008 10.005 7.08008Z" fill="white"/>
                                                            <path d="M9.125 8.96008C9.125 8.48108 9.525 8.08008 10.005 8.08008C10.485 8.08008 10.875 8.48108 10.875 8.96008V13.3801C10.875 13.8611 10.485 14.2501 10.005 14.2501C9.525 14.2501 9.125 13.8611 9.125 13.3801V8.96008Z" fill="white"/>
                                                            </svg>
                                                            <!-- {{ __('primer') }} -->
                                                        </a>
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="text-editor">
                                                    <textarea class="nic-edit-p" name="policy"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row last-checkbox-item" style='margin-bottom: 0'>
                                            <div class="col-lg-12">
                                                <div class="checkbox-wrapper">
                                                    <input type="checkbox" name="seo_check" value="1" class="checkclick"
                                                           id="allowProductSEO" value="1">
                                                           <h5 class="pointer-event-none" style="margin-top:20px; font-weight:600" for="allowProductSEO">{{ __('Allow Product SEO') }}</h5>
                                                           </div>
                                               

                                            </div>
                                        </div>


                                        <div class="last-checkbox-item-dropdown-part">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading" style='font-weight:700'>{{ __('Meta Tags') }}</h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <ul id="metatags" class="myTags">
                                                    </ul>
                                                </div>
                                            </div>
                                            <p>* {{ __('seo desc') }}</p>

                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                    <h4 class="heading" style="margin-top:20px; font-weight:700">
                                                    {{ __('Meta Description') }}
                                                        </h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="text-editor">
                                                        <textarea name="meta_description" class="input-field"></textarea>
                                                    </div>
                                                    <p>* {{ __('seo desc 2') }}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <input type="hidden" name="type" value="Physical">

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="features-image-part">
                    <div class="add-product-content">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="product-description">
                                    <div class="body-area">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Feature Image') }} *</h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="panel panel-body ">
                                                    <div class="span4 cropme text-center" id="landscape" style="overflow:hidden"
                                                         style="width: 100%; height: 285px;">
                                                         <img src="/assets/images/products/product_icons/product_upload_icon.svg" alt="Upload icon" class="upload-icon">
                                                        <a href="javascript:;" id="crop-image" class=" mybtn1" style="">
                                                        <img src="/assets/images/orders/plus_sign.svg" alt="Plus icon" class="plus-sign-icon"> {{ __('Upload Image Here') }}
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <input accept=".jpg,.jpeg,.png,.gif,.bmp" type="hidden" id="feature_photo" name="photo" value="">
                                        <input type="file" name="gallery[]" class="hidden" id="uploadgallery"
                                               accept="image/*"
                                               multiple>
                                        <div class="row mb-4">
                                            <div class="col-lg-12 mb-2">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Product Gallery Images') }}
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <a href="#" class="set-gallery" data-toggle="modal"
                                                   data-target="#setgallery">
                                                    <!-- <i class="icofont-plus"></i>  -->
                                                    {{ __('Set Gallery') }}
                                                </a>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Product Current Price') }}*
                                                    </h4>
                                                    <p class="sub-heading">
                                                        ({{ __('In') }} {{$sign->name}})
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-lg-12 cr-prd-num">
                                                <input name="price" type="number" class="input-field"
                                                       placeholder="{{ __('e.g 800') }}" min="0">
                                            </div>
                                        </div>

                                        {{-- <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Price per') }}
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12"> --}}
                                                <input name="pricePer" id="pricePer" type="hidden" class="input-field" value="{{__('1 Piece')}}" disabled>
                                            {{-- </div>
                                        </div> --}}

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Product Discount Price') }}</h4>
                                                    <p class="sub-heading">{{ __('(Optional)') }}</p>
                                                </div>
                                            </div>
                                            <div class="col-lg-12 cr-prd-num">
                                                <input name="previous_price" step="0.1" type="number"
                                                       class="input-field" placeholder="{{ __('e.g 1000') }}" min="0">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Tags') }} </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <ul id="tags" class="myTags">
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="row text-center">
                                            <div class="products-creat-wrapper">
                                                <button class="addProductSubmit-btn"
                                                        type="submit">{{ __('Create Product') }}</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="modal fade" id="setgallery" tabindex="-1" role="dialog" aria-labelledby="setgallery" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered  modal-lg" role="document">
            <div class="modal-content set-gallery-part">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">{{ __('Image Gallery') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="top-area">
                        <div class="row justify-content-center gallery-buttons-wrapper">
                            <div class="">
                                <div class="upload-img-btn">
                                    <label for="image-upload" id="prod_gallery"><img src="/assets/images/orders/plus_sign.svg" alt="Plus icon" class="plus-sign-icon">{{ __('Upload File') }}</label>
                                </div>
                            </div>
                            <div class="">
                                <a href="javascript:;" class="upload-done" data-dismiss="modal"> {{ __('Done') }}</a>
                            </div>
                            <div class="col-sm-12 text-center gallery-edit-popup-multiple-image-upload-text">(
                                <small>{{ __('You can upload multiple Images.') }}</small> )
                            </div>
                        </div>
                    </div>
                    <div class="gallery-images">
                        <div class="selected-image">
                            <div class="row">


                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')

    <script src="{{asset('assets/admin/js/jquery.Jcrop.js')}}"></script>
    <script src="{{asset('assets/admin/js/jquery.SimpleCropper.js')}}"></script>

    <script type="text/javascript">

            $(document).on('click','.body-area :input',function () {
                if (this.type == 'submit') {
                    $('.form_for_alets').removeClass('d-none');
                }else{
                    $('.form_for_alets').addClass('d-none');
                }
            })
            $(document).on('click','.nic-edit-p',function () {
                if (this.type == 'submit') {
                    $('.form_for_alets').removeClass('d-none');
                }else{
                    $('.form_for_alets').addClass('d-none');
                }
            })
            $(document).on('click','.body-area a',function () {
                if (this.type == 'submit') {
                    $('.form_for_alets').removeClass('d-none');
                }else{
                    $('.form_for_alets').addClass('d-none');
                }
            })
            // $(".max_clear").attr('title', 'The maximum quantity field cannot be less than the minimum');
            $('.max_clear').tooltip({
                    tooltipClass: "mytooltip",
            });
            // $(".natural_values").attr('title', 'Example 1 gram or 1 kkal ...');
            $('.natural_values').tooltip({
                    tooltipClass: "mytooltip",
            });
        $(document).ready(function () {
            $('#measure_check').trigger('click');
            $('#check111').trigger('click');
            $('#check_max_qty').trigger('click');
            $('#check1').trigger('click');

            // #product-100-gram
            function changeMeasure() {
                let measureSelect = $('#product_measure');
                
                if (measureSelect.val() == 'Piece') {
                    $('.measure_value').val(1);
                    $('#finished_product').show();
                    $('#finished_product_values').show();
                    $('#product-100-gram').hide();
                    $('#product-100-gram-values').hide();
                    // $('#check_nutr_value_per_product').on('change', function () {
                    //     if (document.getElementById('check_nutr_value_per_product').checked) {
                    //         $('#finished_product_values').show();
                    //     } else {
                    //         $('#finished_product_values').hide();
                    //     }
                    // })
                    $("#pricePer").val($('.measure_value').val() + ' ' + $('#product_measure').val());
                } else if (measureSelect.val() == 'Gram') {
                    $('.measure_value').val(100);
                    $('#finished_product').hide();
                    $('#finished_product_values').hide();
                    $('#product-100-gram').show();
                    $('#product-100-gram-values').show();
                    // $('#check_nutr_value_per_product').prop('checked', false);
                    $("#pricePer").val($('.measure_value').val() + ' ' + $('#product_measure').val());
                } else {
                    $("#pricePer").val('');
                }
            }

            changeMeasure();

            $('#product_measure').on('change', changeMeasure);
        });

        (function ($) {
            "use strict";

// Gallery Section Insert

            $(document).on('click', '.remove-img', function () {
                var id = $(this).find('input[type=hidden]').val();
                $('#galval' + id).remove();
                $(this).parent().parent().remove();
            });

$(document).ready(function() {
    let galleryFiles = new DataTransfer();
  $('#prod_gallery').click(function() {
    // Create a file input element
    var input = $('<input type="file" accept="image/*" multiple>');

    // Add change event listener to the input element
    input.change(function() {
      var files = input[0].files;

      for (let i = 0; i < files.length; i++) {
        galleryFiles.items.add(files[i])
      }
      document.getElementById('uploadgallery').files = galleryFiles.files

      // Iterate over each file
      for (var i = 0; i < files.length; i++) {
        var file = files[i];

        // Create a new file reader
        var reader = new FileReader();

        // Set the file reader's onload event listener
        reader.onload = (function(f) {
          return function(e) {
            // Create a new image element and set its source to the file reader's result
            const base64DataUri = e.target.result;

            // Create a Blob object from the Base64 data
            const binaryData = atob(base64DataUri.split(',')[1]);
            const uint8Array = new Uint8Array(binaryData.length);
            for (let i = 0; i < binaryData.length; i++) {
              uint8Array[i] = binaryData.charCodeAt(i);
            }
            const blob = new Blob([uint8Array], { type: 'image/png' });

            // Create a URL for the Blob
            const url = URL.createObjectURL(blob);

            $('.selected-image .row').append('<div class="col-sm-12 col-lg-6">' +
              '<div class="img gallery-img">' +
              '<span class="remove-img"><i class="fas fa-times"></i>' +
              '<input type="hidden">' +
              '</span>' +
              '<a href="' + url + '" target="_blank">' +
              '<img src="' + e.target.result + '" alt="gallery image">' +
              '</a>' +
              '</div>' +
              '</div> ');
          };
        })(file);

        // Read the selected file
        reader.readAsDataURL(file);
      }
    });

    // Click the input element to open the file selection dialog
    input.click();
  });
})

// Gallery Section Insert Ends

        })(jQuery);

    </script>

    <script type="text/javascript">

        (function ($) {
            "use strict";

            $('.cropme').simpleCropper();

        })(jQuery);


        $(document).on('click', '#size-check', function () {
            if ($(this).is(':checked')) {
                $('#default_stock').addClass('d-none')
            } else {
                $('#default_stock').removeClass('d-none');
            }
        })

    </script>


    @include('partials.admin.product.product-scripts')
@endsection
