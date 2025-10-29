@extends('layouts.admin')
@section('styles')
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
                    <h4 class="heading">{{ __('Add New Products') }} <a class="add-btn"
                                                                       href="{{ route('admin-prod-index') }}"><i
                                class="fas fa-arrow-left"></i> {{ __('Back') }}</a></h4>
                    <ul class="links">
                        <li>
                            <a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }} </a>
                        </li>
                        <li>
                            <a href="{{ route('admin-prod-index') }}">{{ __('Products') }}</a>
                        </li>
                        <li>
                            <a href="{{ route('admin-prod-create') }}">{{ __('Add Product') }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="form_for_alets">
            @include('alerts.admin.form-both')
        </div>

        <form id="geniusform" action="{{route('admin-prod-store')}}" method="POST" enctype="multipart/form-data">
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
                                                    <h4 class="heading">{{ __('Product Sku') }}
                                                        * </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="text"
                                                       class="input-field"
                                                       placeholder="{{ __('Enter Product Sku') }}"
                                                       name="sku"
                                                       maxlength="15"
                                                       value="{{ Str::random(3).substr(time(), 6,8).Str::random(3) }}">
                                            </div>
                                        </div>


                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Category') }}
                                                        *</h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <select id="cat" name="category_id">
                                                    <option
                                                        value="">{{ __('Select Category') }}</option>
                                                    @foreach($categories as $cat)
                                                        <option
                                                            data-href="{{ route('admin-subcat-load',$cat->id) }}"
                                                            value="{{ $cat->id }}">{{$cat->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Sub Category') }}
                                                        </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <select id="subcat"
                                                        name="subcategory_id"
                                                        disabled="">
                                                    <option
                                                        value="">{{ __('Select Sub Category') }}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Child Category') }}
                                                        </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <select id="childcat"
                                                        name="childcategory_id"
                                                        disabled="">
                                                    <option
                                                        value="">{{ __('Select Child Category') }}</option>
                                                </select>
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
                                                        <input class="checkclick1"
                                                               name="measure_check"
                                                               type="checkbox"
                                                               id="measure_check"
                                                               value="1">
                                                        <label
                                                            for="measure_check" class="pointer-event-none">{{ __('Allow Product Measurement') }}
                                                            *</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="showbox">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="left-area">
                                                        <h4 class="heading d-none">{{ __('Product Measurement') }}
                                                        </h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <select id="product_measure"
                                                            name="product_measure">
                                                        <option
                                                            value="Piece">{{ __('Piece') }} </option>
                                                        <option
                                                            value="Gram">{{ __('Gram') }}   </option>
                                                    </select>
                                                    <input class="input-field measure_value" id="measure_value"
                                                           name="measure_value" type="number"
                                                           placeholder="{{ __('Input Measure Value') }}" value="" hidden
                                                           disabled>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- ATTRIBUTE MODAL --}}

                                        <div class="modal fade" id="attribute"
                                             tabindex="-1" role="dialog"
                                             aria-labelledby="attribute"
                                             aria-hidden="true">

                                            <div
                                                class="modal-dialog modal-dialog-centered"
                                                role="document">
                                                <div class="modal-content admin-ingredient-create">
                                                    <div class="submit-loader">
                                                        <img
                                                            src="{{asset('assets/images/'.$gs->admin_loader)}}"
                                                            alt="">
                                                    </div>
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">{{__('Add ingredients group')}}</h5>
                                                        <button type="button"
                                                                class="close"
                                                                data-dismiss="modal"
                                                                aria-label="Close" id="close_attr_modal">
                                                                                                <span
                                                                                                    aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body admin-ingredient">

                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- ATTRIBUTE MODAL ENDS --}}


                                        {{-- ATTRIBUTE EDIT MODAL --}}

                                        <div class="modal fade" id="attribute_edit"
                                             tabindex="-1" role="dialog"
                                             aria-labelledby="attribute"
                                             aria-hidden="true">

                                            <div
                                                class="modal-dialog modal-dialog-centered"
                                                role="document">
                                                <div class="modal-content">
                                                    <div class="submit-loader">
                                                        <img
                                                            src="{{asset('assets/images/'.$gs->admin_loader)}}"
                                                            alt="">
                                                    </div>
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">{{__('Edit ingredients group')}}</h5>
                                                        <button type="button"
                                                                class="close"
                                                                data-dismiss="modal"
                                                                aria-label="Close" id="close_attr_modal_edit">
                                                                                                <span
                                                                                                    aria-hidden="true">&times;</span>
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
                                                        <input class="checkclick1"
                                                               name="minimum_qty_check"
                                                               type="checkbox"
                                                               id="check111"
                                                               value="1">
                                                        <label
                                                            for="check111" class="pointer-event-none">{{ __('Allow Minimum Order Qty') }}*</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="showbox">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading d-none">{{ __('Product Minimum Order Qty') }}
                                                        </h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 cr-prd-num">
                                                    <input type="number" min="0"

                                                           class="input-field min_clear minimum-qty-order"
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
                                                        <input class="checkclick1 "
                                                               name="maximum_qty_check"
                                                               type="checkbox"
                                                               id="check_max_qty"
                                                               value="1">
                                                        <label
                                                            for="check_max_qty" class="pointer-event-none">{{ __('Allow Maximum Order Qty') }}*</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="showbox">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading d-none">{{ __('Product Maximum Order Qty') }}
                                                        </h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 cr-prd-num">
                                                    <input type="number"
                                                           class="input-field max_clear maximum-qty-order"
                                                           placeholder="{{ __('Maximum Order Qty') }}"
                                                           name="maximum_qty" title=''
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
                                                        <input class="checkclick1 "
                                                               name="shipping_time_check"
                                                               type="checkbox"
                                                               id="check1"
                                                               value="1">
                                                        <label
                                                            for="check1"  class="pointer-event-none">{{ __('Allow Estimated Preparing Time') }}</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>


                                        <div class="showbox">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading d-none">{{ __('Product Estimated Preparing Time') }}
                                                        </h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <input type="number"
                                                           class="input-field"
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
                                                        <input class="checkclick1"
                                                               name="shelf_life_check"
                                                               type="checkbox"
                                                               id="shelf_life_check"
                                                               value="1">
                                                        <label
                                                            for="shelf_life_check">{{ __('Shelf Life Check') }}</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>


                                        <div class="showbox">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading d-none">{{ __('Shelf Life in days') }}
                                                        </h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <input type="number"
                                                           class="input-field"
                                                           placeholder="{{__('Enter time in days')}}"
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
                                                        <input class="checkclicks"
                                                               name="attributes_check"
                                                               type="checkbox"
                                                               id="attr_check"
                                                               value="1">
                                                        <label
                                                            for="attr_check">{{ __('Allow Replacement Ingredients') }}</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="allow-ingredients-content button-add showbox">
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

                                                    <a data-href="{{route('admin-attr-CreateForProduct')}}"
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
                                                        <input class="checkclick1"
                                                               name="nutr_value_check"
                                                               type="checkbox"
                                                               id="check_nutr_value"
                                                               value="1">
                                                        <label
                                                            for="check_nutr_value">{{ __('Add Nutritional Values') }}</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>


                                        <div class="showbox product-100-gram-wrapper">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <ul class="list">
                                                        <li>
                                                            <input
                                                                class="checkclick1"
                                                                name="nutr_value_check_per100grams"
                                                                type="checkbox"
                                                                id="check_nutr_value_per_100grams"
                                                                value="1">
                                                            <label
                                                                for="check_nutr_value_per_100grams">{{ __('100 gr of Product') }}
                                                            </label>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="showbox">
                                                <div class="col-lg-12 label-input-change">
                                                    <label
                                                        for="nutr_value_proteins">{{ __('Proteins') }}</label>
                                                    <input type="number"
                                                        class="input-field natural_values"
                                                        placeholder="{{ __('0') }}"
                                                           id="nutr_value_proteins"
                                                           value=""
                                                           name="nutr_value_proteins" min="0">
                                                </div>
                                                <div class="col-lg-12 label-input-change">
                                                    <label
                                                        for="nutr_value_kkal">{{ __('KCal') }}</label>
                                                    <input type="number"
                                                        class="input-field natural_values"
                                                        placeholder="{{ __('0') }}"
                                                           id="nutr_value_kkal"
                                                           value=""
                                                           name="nutr_value_kkal" min="0">
                                                </div>
                                                <div class="col-lg-12 label-input-change">
                                                    <label
                                                        for="nutr_value_fats">{{ __('Fats') }}</label>
                                                    <input type="number"
                                                        class="input-field natural_values"
                                                        placeholder="{{ __('0') }}"
                                                           value=""
                                                           id="nutr_value_fats"
                                                           name="nutr_value_fats" min="0">
                                                </div>
                                                <div class="col-lg-12 label-input-change">
                                                    <label
                                                        for="nutr_value_carbohydrates">{{ __('Carbohydrates') }}</label>
                                                    <input type="number"
                                                        class="input-field natural_values"
                                                        placeholder="{{ __('0') }}"
                                                           value=""
                                                           id="nutr_value_carbohydrates"
                                                           name="nutr_value_carbohydrates" min="0">
                                                </div>
                                            </div>

                                            <div class="row" id="finished_product">
                                                <div class="col-lg-12 label-input-change">
                                                    <ul class="list">
                                                        <li>
                                                            <input
                                                                class="checkclick1"
                                                                name="nutr_value_check_per_product"
                                                                type="checkbox"
                                                                id="check_nutr_value_per_product"
                                                                value="1">
                                                            <label
                                                                for="check_nutr_value_per_product">{{ __('Finished Product') }}
                                                            </label>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="showbox"
                                                 id="finished_product_values">
                                                <div class="col-lg-12 label-input-change">
                                                    <label
                                                        for="nutr_value_proteins_per_product">{{ __('Proteins') }}</label>
                                                    <input type="number"
                                                        class="input-field natural_values"
                                                        placeholder="{{ __('0') }}"
                                                           value=""
                                                           id="nutr_value_proteins_per_product"
                                                           name="nutr_value_proteins_per_product" min="0">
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
                                                    <input type="number"
                                                        class="input-field natural_values"
                                                        placeholder="{{ __('0') }}"
                                                           value=""
                                                           id="nutr_value_fats_per_product"
                                                           name="nutr_value_fats_per_product" min="0">
                                                </div>
                                                <div class="col-lg-12 label-input-change">
                                                    <label
                                                        for="nutr_value_carbohydrates_per_product">{{ __('Carbohydrates') }}</label>
                                                    <input type="number"
                                                        class="input-field natural_values"
                                                        placeholder="{{ __('0') }}"
                                                           value=""
                                                           id="nutr_value_carbohydrates_per_product"
                                                           name="nutr_value_carbohydrates_per_product" min="0">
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
                                                        <input class="checkclick1"
                                                               name="allergen_check"
                                                               type="checkbox"
                                                               id="allergen_check"
                                                               value="1">
                                                        <label
                                                            for="allergen_check">{{ __('Add Allergens') }}</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="showbox">
                                            <div class="row allergen-dropdown-part">
                                                <div class="col-lg-12">
                                                    <label
                                                        for="allergen_gluten">{{ __('Gluten') }}</label>
                                                    <select id="allergen_gluten"
                                                            name="allergen_gluten">
                                                        <option
                                                            value="Yes">{{ __('Yes') }}</option>
                                                        <option value="No"
                                                                selected>{{ __('No') }}</option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-12">
                                                    <label
                                                        for="allergen_lactose">{{ __('Lactose') }}</label>
                                                    <select id="allergen_lactose"
                                                            name="allergen_lactose">
                                                        <option
                                                            value="Yes">{{ __('Yes') }}</option>
                                                        <option value="No"
                                                                selected>{{ __('No') }}</option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-12">
                                                    <label
                                                        for="allergen_nuts">{{ __('Nuts') }}</label>
                                                    <select id="allergen_nuts"
                                                            name="allergen_nuts">
                                                        <option
                                                            value="Yes">{{ __('Yes') }}</option>
                                                        <option value="No"
                                                                selected>{{ __('No') }}</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <input type="hidden" id="allergens"
                                               name="allergens" value="">
                                        <div class="editor">


                                        <div class="row first-redactor-part">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Product Description') }}
                                                        *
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
                                                        {{ __('Product Buy/Return Policy') }}
                                                        *
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="text-editor">
                                                    <textarea class="nic-edit-p" name="policy"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        </div>

                                        <div class="row last-checkbox-item">
                                            <div class="col-lg-12">
                                                <div class="checkbox-wrapper">
                                                    <input type="checkbox"
                                                           name="seo_check"
                                                           value="1"
                                                           class="checkclick"
                                                           id="allowProductSEO">
                                                    <label
                                                        for="allowProductSEO">{{ __('Allow Product SEO') }}</label>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="showbox last-checkbox-item-dropdown-part">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading">{{ __('Meta Tags') }}
                                                            *</h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <ul id="metatags"
                                                        class="myTags">
                                                    </ul>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading">
                                                            {{ __('Meta Description') }}
                                                            *
                                                        </h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="text-editor">
                                                        <textarea name="meta_description" class="input-field"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <input type="hidden" name="type"
                                               value="Physical">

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
                                                    <h4 class="heading">{{ __('Feature Image') }}
                                                        *</h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="panel panel-body">
                                                    <div
                                                        class="span4 cropme text-center product-galery-image-size"
                                                        id="landscape">
                                                        <img src="/assets/images/products/product_icons/product_upload_icon.svg" alt="Upload icon" class="upload-icon">
                                                        <a href="javascript:;"
                                                           id="crop-image"
                                                           class=" mybtn1" style="">
                                                           <img src="/assets/images/orders/plus_sign.svg" alt="Plus icon" class="plus-sign-icon"> {{ __('Upload Image Here') }}
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <input type="hidden" id="feature_photo"
                                               name="photo" value="">
                                        <input type="file" name="gallery[]"
                                               class="hidden" id="uploadgallery"
                                               accept="image/*"
                                               multiple>
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Product Gallery Images') }}
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <a href="#" class="set-gallery"
                                                   data-toggle="modal"
                                                   data-target="#setgallery">
                                                   <img src="/assets/images/orders/plus_sign.svg" alt="Plus icon" class="plus-sign-icon"> {{ __('Set Gallery') }}
                                                </a>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Product Current Price') }}
                                                        *
                                                    </h4>
                                                    <p class="sub-heading">
                                                        ({{ __('In') }} {{$sign->name}}
                                                        )
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-lg-12 cr-prd-num">
                                                <input name="price" type="number"
                                                       class="input-field"
                                                       placeholder="{{ __('e.g 20') }}"
                                                       min="0"
                                                >
                                            </div>
                                        </div>
                                        {{-- <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Price per') }} *
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12"> --}}
                                                <input name="pricePer" id="pricePer"
                                                       type="hidden"
                                                       class="input-field"
                                                       value="{{__('1 Piece')}}" disabled>
                                            {{-- </div>
                                        </div> --}}

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Product Discount Price') }}
                                                    </h4>
                                                    <p class="sub-heading">{{ __('(Optional)') }}</p>
                                                </div>
                                            </div>
                                            <div class="col-lg-12 cr-prd-num">
                                                <input name="previous_price"
                                                       type="number"
                                                       class="input-field"
                                                       placeholder="{{ __('e.g 20') }}"
                                                       min="0"
                                                >
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Tags') }} *
                                                    </h4>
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

    <div class="modal fade" id="setgallery" tabindex="-1" role="dialog"
         aria-labelledby="setgallery" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered  modal-lg" role="document">
            <div class="modal-content set-gallery-part">
                <div class="modal-header">
                    <h5 class="modal-title"
                        id="exampleModalCenterTitle">{{ __('Image Gallery') }}</h5>
                    <button type="button" class="close" data-dismiss="modal"
                            aria-label="Close">
                        <span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="top-area">
                        <div class="row justify-content-center gallery-buttons-wrapper">
                            <div class="">
                                <div class="upload-img-btn">
                                    <label for="image-upload" id="prod_gallery"><img src="/assets/images/orders/plus_sign.svg" alt="Plus icon" class="plus-sign-icon">{{ __('Upload File') }}
                                    </label>
                                </div>
                            </div>
                            <div class="">
                                <a href="javascript:;" class="upload-done"
                                   data-dismiss="modal"> {{ __('Done') }}
                                </a>
                            </div>
                            <div class="col-sm-12 text-center multiple-image-text-wrapper">(
                                <small>{{ __('You can upload multiple Images.') }}</small>
                                )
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
            $(document).on('click','.nicEdit-main',function () {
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
            $('#product_measure').on('change', function () {
                if (this.value == 'Piece') {
                    $('.measure_value').val(1);
                    $('#finished_product').show();
                    $('#check_nutr_value_per_product').on('change', function () {
                        if (document.getElementById('check_nutr_value_per_product').checked) {
                            $('#finished_product_values').show();
                        } else {
                            $('#finished_product_values').hide();
                        }
                    })
                    $("#pricePer").val($('.measure_value').val() + ' ' + $('#product_measure').val());
                } else if (this.value == 'Gram') {
                    $('.measure_value').val(100);
                    $('#finished_product').hide();
                    $('#check_nutr_value_per_product').prop('checked', false);
                    $('#finished_product_values').hide();
                    $("#pricePer").val($('.measure_value').val() + ' ' + $('#product_measure').val());
                } else {
                    $("#pricePer").val('');
                }
            });

        });

        (function ($) {
            "use strict";

// Gallery Section Insert

            // $(document).on('click', '#prod_gallery', function () {
            //     $('#uploadgallery').click();
            //     $('.selected-image .row').html('');
            //     $('#geniusform').find('.removegal').val(0);
            // });


            // $("#uploadgallery").change(function () {
            //     var total_file = document.getElementById("uploadgallery").files.length;
            //     for (var i = 0; i < total_file; i++) {
            //         $('.selected-image .row').append('<div class="col-sm-12 col-lg-6">' +
            //             '<div class="img gallery-img">' +
            //             '<span class="remove-img"><i class="fas fa-times"></i>' +
            //             '<input type="hidden" value="' + i + '">' +
            //             '</span>' +
            //             '<a href="' + URL.createObjectURL(event.target.files[i]) + '" target="_blank">' +
            //             '<img src="' + URL.createObjectURL(event.target.files[i]) + '" alt="gallery image">' +
            //             '</a>' +
            //             '</div>' +
            //             '</div> '
            //         );
            //         $('#geniusform').append('<input type="hidden" name="galval[]" id="galval' + i + '" class="removegal" value="' + i + '">')
            //     }

            // });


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
                let url = URL.createObjectURL(file);

                $('.selected-image .row').append('<div class="col-sm-12 col-lg-6">' +
                    '<div class="img gallery-img">' +
                    '<span class="remove-img"><i class="fas fa-times"></i>' +
                    '<input type="hidden" value="' + file.name + '">' +
                    '</span>' +
                    '<a href="' + url + '" target="_blank">' +
                    '<img src="' + url + '" alt="gallery image">' +
                    '</a>' +
                    '</div>' +
                    '</div> ');

            }
        });

        // Click the input element to open the file selection dialog
        input.click();
    });

    $(document).on('click', '.remove-img', function () {
        let updatedGalleryFiles = new DataTransfer();
        let inputFiles = $('#uploadgallery')[0].files;
        for (let i = 0; i < inputFiles.length; i++) {
            console.log(inputFiles[i].name, $(this).children('input').val())
            if (inputFiles[i].name != $(this).children('input').val()) {
                updatedGalleryFiles.items.add(inputFiles[i]);
            }
        }
        console.log(updatedGalleryFiles);
        document.getElementById('uploadgallery').files = updatedGalleryFiles.files;
        // var id = $(this).find('input[type=hidden]').val();
        // $('#galval' + id).remove();
        $(this).parent().parent().remove();
        console.log(document.getElementById('uploadgallery').files)
    });
});









// Gallery Section Insert Ends

        })(jQuery);

    </script>
    <script type="text/javascript">

        (function ($) {
            "use strict";

            $('.cropme').simpleCropper();

        })(jQuery);

        /*$(document).on('click', '#size-check', function () {
            if ($(this).is(':checked')) {
                $('#default_stock').addClass('d-none')
            } else {
                $('#default_stock').removeClass('d-none');
            }
        })*/
        $(document).ready(function (){
            $('.minimum-qty-order').keypress(function (e) {
                if (this.value.length < 1 && e.which == 48 ){
                    return false;
                }
            })
            $('.maximum-qty-order').keypress(function (e) {
                if (this.value.length < 1 && e.which == 48 ){
                    return false;
                }
            })
        })
    </script>

    <script>
        $(document).on('input', '.price-input',  function () {
            let attrid = $(this).parents('.attribute-row').attr('id')
            let optionname = $(this).parents('.option-row').find('.attr-checkbox').attr('data-option-name')
            let optionval = $(this).val()
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            console.log({
                attr_id:attrid,
                option_name:optionname,
                option_val:optionval,
            })
            $.ajax({
                type: "POST",
                url: "{{route('admin-attrPriceUpdate')}}",
                // url: '/vendor/attr-price/update',
                data : {
                    attr_id:attrid,
                    option_name:optionname,
                    option_val:optionval,
                },
                // contentType : "application/json",
                success: function (data) {
                    if ((data.errors)) {

                    } else {

                    }
                }

            });
        });
    </script>


    @include('partials.admin.product.product-scripts')
@endsection
