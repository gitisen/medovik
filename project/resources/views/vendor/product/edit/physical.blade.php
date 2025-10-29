@extends('layouts.vendor')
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

    <div class="content-area add-products products edit-product">
        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading"> {{ __('Edit Product') }} <a class="add-btn" href="javascript:history.back()"><i
                                class="fas fa-arrow-left"></i> {{ __('Back') }}</a></h4>
                    <ul class="links">
                        <li>
                            <a href="{{ route('vendor.dashboard') }}">{{ __('Dashboard') }} </a>
                        </li>
                        <li>
                            <a href="{{ route('vendor-prod-index') }}">{{ __('Products') }} </a>
                        </li>
                        <li>
                            <a href="javascript:;">{{ __('Edit') }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <form id="geniusform" action="{{route('vendor-prod-update',$data->id)}}" method="POST"
              enctype="multipart/form-data">
            {{csrf_field()}}
            @include('alerts.admin.form-both')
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
                                                            <option
                                                                value="{{ $ldata->id }}" {{ $ldata->id == $data->language_id ? 'selected' : '' }}>{{ $ldata->language }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>--}}

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __("Product Name") }}* </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="text" class="input-field"
                                                       placeholder="{{ __("Enter Product Name") }}" name="name"
                                                       value="{{ $data->name }}">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Product Sku') }}* </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <input type="text" class="input-field"
                                                       placeholder="{{ __('Enter Product Sku') }}" name="sku"
                                                       value="{{ $data->sku }}">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('Category') }}*</h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <select id="cat" name="category_id">
                                                    <option>{{ __('Select Category') }}</option>
                                                    @foreach($cats as $cat)
                                                        <option data-href="{{ route('vendor-subcat-load',$cat->id) }}"
                                                                value="{{$cat->id}}" {{$cat->id == $data->category_id ? "selected":""}} >{{$cat->name}}</option>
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
                                                <select id="subcat" name="subcategory_id">
                                                    <option value="">{{ __('Select Sub Category') }}</option>
                                                    @if($data->subcategory_id == null)
                                                        @foreach($data->category->subs as $sub)
                                                            <option
                                                                data-href="{{ route('vendor-childcat-load',$sub->id) }}"
                                                                value="{{$sub->id}}">{{$sub->name}}</option>
                                                        @endforeach
                                                    @else
                                                        @foreach($data->category->subs as $sub)
                                                            <option
                                                                data-href="{{ route('vendor-childcat-load',$sub->id) }}"
                                                                value="{{$sub->id}}" {{$sub->id == $data->subcategory_id ? "selected":""}} >{{$sub->name}}</option>
                                                        @endforeach
                                                    @endif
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
                                                <select id="childcat"
                                                        name="childcategory_id" {{$data->subcategory_id == null ? "disabled":""}}>
                                                    <option value="">{{ __('Select Child Category') }}</option>
                                                    @if($data->subcategory_id != null)
                                                        @if($data->childcategory_id == null)
                                                            @foreach($data->subcategory->childs as $child)
                                                                <option value="{{$child->id}}">{{$child->name}}</option>
                                                            @endforeach
                                                        @else
                                                            @foreach($data->subcategory->childs as $child)
                                                                <option
                                                                    value="{{$child->id}} " {{$child->id == $data->childcategory_id ? "selected":""}}>{{$child->name}}</option>
                                                            @endforeach
                                                        @endif
                                                    @endif
                                                </select>
                                            </div>
                                        </div>

                                        <div class="" id="stckprod">
                                            <div class="row">

                                                <div class="col-lg-12">
                                                    <div class="checkbox-wrapper">

                                                        <input type="checkbox" name="measure_check" class="checkclick1"
                                                               id="allowProductMeasurement"
                                                               value="1" {{ $data->measure == null ? '' : 'checked' }}>
                                                        <label
                                                            for="allowProductMeasurement" class="pointer-event-none">{{ __('Allow Product Measurement') }}
                                                            *</label>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="">
                                            <div class="row">
                                                <div class="col-lg-6 d-none">
                                                    <div class="left-area">
                                                        <h4 class="heading">{{ __('Product Measurement') }}</h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <select id="product_measure" disabled style="background-color:#eeeeee; cursor: not-allowed;">

                                                        <option
                                                            value="Gram" {{($data->measure != null && stripos($data->measure, 'Gram')) ? 'selected':''}}>{{ __('Gram') }}</option>
                                                        <option
                                                            value="Piece" {{($data->measure != null && stripos($data->measure, 'Piece')) ? 'selected':''}}>{{ __('Piece') }}</option>
                                                    </select>
                                                    <input class="input-field measure_value" id="measure_value"
                                                           name="measure_value" type="number"
                                                           placeholder="{{ __('Input Measure Value') }}"
                                                           value="{{ preg_replace('/[^0-9]/','', $data->measure) }}"
                                                           hidden disabled>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- ATTRIBUTE MODAL --}}

                                        <div class="modal fade" id="attribute" tabindex="-1" role="dialog"
                                             aria-labelledby="attribute" aria-hidden="true">

                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content vendor-ingredients phisical edit">
{{--                                                    <div class="submit-loader">--}}
{{--                                                        <img src="{{asset('assets/images/'.$gs->admin_loader)}}" alt="">--}}
{{--                                                    </div>--}}
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">{{__('Add ingredients group')}}</h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close" id="close_attr_modal">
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
                                                <div class="modal-content vendor-ingredients edit">

                                                    <div class="modal-header">
                                                        <h5 class="modal-title">{{__('Edit ingredients group')}}</h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close" id="close_attr_modal_edit">
                                                            <span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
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
                                                <ul class="list edit-product-false-cheked-parent">
                                                    <li>
                                                        <input class="checkclick1" name="minimum_qty_check"
                                                               type="checkbox" id="check111"
                                                               value="1" {{$data->minimum_qty != null ? "checked":""}}>
                                                        <label
                                                            for="check111" class="pointer-event-none edit-product-false-cheked">{{ __('Allow Minimum Order Qty') }}*</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="

                                       {{-- {{ $data->minimum_qty != null ? "":"showbox" }} --}}

                                        ">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading d-none">{{ __('Product Minimum Order Qty') }} </h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12 cr-prd-num">
                                                    <input type="number" class="input-field min_clear" min="0"
                                                           placeholder="{{ __('Minimum Order Qty') }}"
                                                           name="minimum_qty"
                                                           value="{{  $data->minimum_qty == null ? '' : $data->minimum_qty  }}">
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
                                                        <input class="checkclick1" name="maximum_qty_check"
                                                               type="checkbox" id="check_max_qty"
                                                               value="1" {{$data->maximum_qty != null ? "checked":""}}>
                                                        <label
                                                            for="check_max_qty" class="pointer-event-none">{{ __('Allow Maximum Order Qty') }}*</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="

                                        {{-- {{ $data->maximum_qty != null ? "":"showbox" }} --}}

                                        ">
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
                                                           value="{{  $data->maximum_qty == null ? '' : $data->maximum_qty  }}"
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
                                                        <input class="checkclick1" name="shipping_time_check"
                                                               type="checkbox" id="check1"
                                                               value="1" {{$data->ship != null ? "checked":""}}>
                                                        <label
                                                            class="pointer-event-none"  for="check1">{{ __('Allow Estimated Preparing Time') }}</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>


                                        <div class="ship_field">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading d-none">{{ __('Product Estimated Preparing Time') }}
                                                        </h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <input type="number" class="input-field 654"
                                                           placeholder="{{__('Enter time in days')}}"
                                                           onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                                           name="ship"
                                                           value="{{ $data->ship == null ? "" : $data->ship }}"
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
                                                        <input class="checkclick1" name="shelf_life_check"
                                                               type="checkbox" id="shelf_life_check" value="1"
                                                            {{$data->shelf_life != null ? "checked":""}}>
                                                        <label
                                                            for="shelf_life_check" class="pointer-event-none">{{ __('Shelf Life Check') }}</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>


                                        <div class="shelf_life_value">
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
                                                           value="{{ $data->shelf_life == null ? "" : $data->shelf_life }}"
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
                                                               id="attr_check"
                                                               value="1" {{$data->attributes ? "checked":""}}>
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
                                                            {{ __('Add replacement ingredients') }}*
                                                        </h4>
                                                    </div>
                                                </div>
                                            </div>--}}
                                            <div id="productAttributes"></div>
                                            @foreach ($attributes as $attribute)
                                                @php($attribute_name = str_replace(' ', '_', $attribute->name))
                                                @php($attribute_id = $attribute->id)
                                                @php($attribute_price_status = $attribute->price_status)
                                                @php($attribute_details_status = $attribute->details_status)
                                                {{--@dd($attribute_name, $attribute_id, $attribute_price_status, $attribute_details_status)--}}
                                                <div class="row attribute-row {{$attribute_name}}"
                                                     id="{{$attribute->id}}">
                                                    <div class="col-lg-12 mb-2 attr-info">
                                                        <div class="left-area">
                                                            <h4 class="heading">{{$attribute->name}} *</h4>
                                                            <div class="align-content-center">
                                                                <button type="button" class="btn btn-secondary btn-sm"
                                                                        id="edit-attribute-button"
                                                                        data-attr="{{$attribute_id}}">
                                                                    <a data-href="{{route('vendor-attr-edit', $attribute_id)}}"
                                                                       class="attribute_edit" data-toggle="modal"
                                                                       data-target="#attribute_edit">
                                                                        <i class="fas fa-edit"></i>Edit</a>

                                                                </button>
                                                                <button type="button" class="btn btn-secondary btn-sm"
                                                                        id="delete-attribute-button"
                                                                        data-attr="{{$attribute_id}}">
                                                                    <a data-href="{{route('admin-attr-delete', $attribute_id)}}"
                                                                       class="delete_attribute"
                                                                       data-attr="{{$attribute_id}}"><i
                                                                            class="fas fa-trash"></i>Delete</a>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        @foreach ($attributeOptions[$attribute_id] as $option)
                                                            @php($option_name = str_replace(' ', '_', $option->name))
                                                            @php($option_id = $option->id)
                                                            @php($option_price = $option->price)

                                                            <div class="row mb-0 option-row">
                                                                <div class="col-md-6 col-sm-12">
                                                                    <div class="custom-control custom-checkbox">
                                                                        <input type="hidden"
                                                                               id="{{ $attribute_name }}{{ $option_name }}"
                                                                               name="{{ $attribute_name }}[]" value=""
                                                                               class="custom-control-input attr-checkbox"
                                                                               data-price="{{$attribute_price_status}}"
                                                                               data-details="{{$attribute_details_status}}"
                                                                               data-attr-name="{{$attribute_name}}"
                                                                               data-option-name="{{$option_name}}"
                                                                               data-attr-id="{{$attribute_id}}" {{ $option->show_status == 1 ? 'checked' : '' }}>
                                                                        <label class="custom-control-label"
                                                                               for="{{$attribute_name}}{{$option_name}}">{{$option->name}}</label>
                                                                    </div>
                                                                </div>
                                                                <div
                                                                    class="col-sm-12 col-xl-6" {{$attribute_price_status == 0 ? 'style=display:none' : ''}}>
                                                                    <div class="row justify-content-end">

                                                                        <div class="price-container-wrapper">
                                                                            <div class="price-container">
                                                                                <div class="only-plus"></div>
                                                                                <span class="price-curr disabled"></span>
                                                                                <input type="number"
                                                                                       class="input-field price-input"
                                                                                       id="{{$attribute_name}}{{$option_name}}_price"
                                                                                       data-name="{{$attribute_name}}{{$option_name}}_price[]"
                                                                                       placeholder="0.00 (Дополнительная цена)"
                                                                                       value="{{$option_price}}">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div class="col-lg-12">

                                                    <a data-href="{{route('vendor-attr-CreateForProduct', $data->id)}}"
                                                       class="attribute ingredient-link" data-toggle="modal"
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
                                            <?php
                                            $item1 = collect($nutritionalValue)->where('measure', '1 Piece')->first();
                                            $item100 = collect($nutritionalValue)->where('measure', '100 Gram')->first();
                                            ?>




                                            {{--                                            @dd($item100, $item1)--}}

                                            <div class="col-lg-12">
                                                <ul class="list">
                                                    <li>

                                                        <input class="checkclick1" name="nutr_value_check"
                                                               type="checkbox" id="check_nutr_value"
                                                               value="1" {{!empty($nutritionalValue) ? "checked":""}}>
                                                        <label
                                                            for="check_nutr_value" class="pointer-event-none">{{ __('Add Nutritional Values') }}</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="product-100-gram-wrapper">
                                            <div class="add_nutr_grams">
                                                <div id="product-100-gram" class="row">
                                                    <div class="col-lg-12">
                                                        <ul class="list">
                                                            <li>
                                                                <input class="checkclick1"
                                                                       name="nutr_value_check_per100grams"
                                                                       type="checkbox"
                                                                       id="check_nutr_value_per_100grams"
                                                                       value="1" {{!empty($item100) ? "checked":""}}>
                                                                <label
                                                                    for="check_nutr_value_per_100grams">{{ __('100 gr of Product') }}
                                                                </label>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>

                                                <div id="product-100-gram-values" class="add_nutr_grams_values">
                                                    <div class="col-lg-12 label-input-change">
                                                        <label for="nutr_value_proteins">{{ __('Proteins') }}</label>
                                                        <input type="number" class="input-field"
                                                               placeholder="{{ __('0') }}" id="nutr_value_proteins"
                                                               name="nutr_value_proteins"
                                                               value="{{$item100['proteins'] ?? 0}}" min="0">
                                                    </div>
                                                    <div class="col-lg-12 label-input-change">
                                                        <label for="nutr_value_kkal">{{ __('KCal') }}</label>
                                                        <input type="number"
                                                               class="input-field natural_values"
                                                               placeholder="{{ __('0') }}"
                                                               id="nutr_value_kkal"
                                                               value="{{$item100['kkal'] ?? 0}}"
                                                               name="nutr_value_kkal" min="0">
                                                    </div>
                                                    <div class="col-lg-12 label-input-change">
                                                        <label for="nutr_value_fats">{{ __('Fats') }}</label>
                                                        <input type="number" class="input-field"
                                                               placeholder="{{ __('0') }}" id="nutr_value_fats"
                                                               name="nutr_value_fats"
                                                               value="{{$item100['fats'] ?? 0}}" min="0">
                                                    </div>
                                                    <div class="col-lg-12 label-input-change">
                                                        <label
                                                            for="nutr_value_carbohydrates">{{ __('Carbohydrates') }}</label>
                                                        <input type="number" class="input-field"
                                                               placeholder="{{ __('0') }}"
                                                               id="nutr_value_carbohydrates"
                                                               name="nutr_value_carbohydrates"
                                                               value="{{$item100['carbohydrates'] ?? 0}}" min="0">
                                                    </div>
                                                </div>
                                                <div class="row change_nutr_pieces" id="finished_product">
                                                    <div class="col-lg-12 ">
                                                        <ul class="list">
                                                            <li>
                                                                <input class="checkclick1"
                                                                       name="nutr_value_check_per_product"
                                                                       type="checkbox" id="check_nutr_value_per_product"
                                                                       value="1" {{!empty($item1) ? 'checked':''}}>
                                                                <label
                                                                    for="check_nutr_value_per_product">{{ __('Finished Product') }}
                                                                </label>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="change_nutr_pieces_values" id="finished_product_values">
                                                    <div class="col-lg-12 label-input-change">
                                                        <label
                                                            for="nutr_value_proteins_per_product">{{ __('Proteins') }}</label>
                                                        <input type="number" class="input-field"
                                                               placeholder="{{ __('0') }}"
                                                               id="nutr_value_proteins_per_product"
                                                               name="nutr_value_proteins_per_product"
                                                               value="{{$item1['proteins'] ?? ''}}" min="0">
                                                    </div>
                                                    <div class="col-lg-12 label-input-change">
                                                        <label for="nutr_value_fats_kkal">{{ __('KCal') }}</label>
                                                        <input type="number"
                                                               class="input-field "
                                                               placeholder="{{ __('0') }}"
                                                               id="nutr_value_fats_kkal"
                                                               value="{{$item1['kkal'] ?? ''}}"
                                                               name="nutr_value_fats_kkal" min="0">
                                                    </div>
                                                    <div class="col-lg-12 label-input-change">
                                                        <label
                                                            for="nutr_value_fats_per_product">{{ __('Fats') }}</label>
                                                        <input type="number" class="input-field"
                                                               placeholder="{{ __('0') }}"
                                                               id="nutr_value_fats_per_product"
                                                               name="nutr_value_fats_per_product"
                                                               value="{{$item1['fats'] ?? ''}}" min="0">
                                                    </div>
                                                    <div class="col-lg-12 label-input-change">
                                                        <label
                                                            for="nutr_value_carbohydrates_per_product">{{ __('Carbohydrates') }}</label>
                                                        <input type="number" class="input-field"
                                                               placeholder="{{ __('0') }}"
                                                               id="nutr_value_carbohydrates_per_product"
                                                               name="nutr_value_carbohydrates_per_product"
                                                               value="{{$item1['carbohydrates'] ?? ''}}" min="0">
                                                    </div>
                                                </div>
                                            </div>


                                            <!-- <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">

                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <ul class="list">
                                                        <li>
                                                            <input class="checkclick1" name="allergen_check" type="checkbox"
                                                                id="allergen_check"
                                                                value="1" {{!empty($allergens) ? "checked":""}}>
                                                            <label for="allergen_check">{{ __('Add Allergens') }}</label>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>

                                            <div class="showbox add_allergens">
                                                <div class="row">
                                                    <div class="col-lg-12 label-input-change">
                                                        <label for="allergen_gluten">{{ __('Gluten') }}</label>
                                                        <select id="allergen_gluten" name="allergen_gluten">
                                                            <option
                                                                value="No" {{!empty($allergens['Gluten']['allergen_value']) && ($allergens['Gluten']['allergen_value'] == "No") ? "selected":""}}>{{ __('No') }}</option>
                                                            <option
                                                                value="Yes" {{!empty($allergens['Gluten']['allergen_value']) && ($allergens['Gluten']['allergen_value'] == "Yes") ? "selected":""}}>{{ __('Yes') }}</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-lg-12 label-input-change">
                                                        <label for="allergen_lactose">{{ __('Lactose') }}</label>
                                                        <select id="allergen_lactose" name="allergen_lactose">
                                                            <option
                                                                value="No" {{!empty($allergens['Lactose']['allergen_value']) && ($allergens['Lactose']['allergen_value'] == "No") ? "selected":""}}>{{ __('No') }}</option>
                                                            <option
                                                                value="Yes" {{!empty($allergens['Lactose']['allergen_value']) && ($allergens['Lactose']['allergen_value'] == "Yes") ? "selected":""}}>{{ __('Yes') }}</option>

                                                        </select>
                                                    </div>
                                                    <div class="col-lg-12 label-input-change">
                                                        <label for="allergen_nuts">{{ __('Nuts') }}</label>
                                                        <select id="allergen_nuts" name="allergen_nuts">
                                                            <option
                                                                value="No" {{!empty($allergens['Nuts']['allergen_value']) && ($allergens['Nuts']['allergen_value'] == "No") ? "selected":""}}>{{ __('No') }}</option>
                                                            <option
                                                                value="Yes" {{!empty($allergens['Nuts']['allergen_value']) && ($allergens['Nuts']['allergen_value'] == "Yes") ? "selected":""}}>{{ __('Yes') }}</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <input type="hidden" id="allergens" name="allergens" value=""> -->
                                        </div>
                                        <div>
                                        <div class="row last-checkbox-part">
                                            <div class="col-lg-12">
                                                <div class="left-area">

                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <ul class="list">
                                                    <li>
                                                        <input class="checkclick1" name="allergen_check" type="checkbox"
                                                               id="allergen_check"
                                                               value="1" {{!empty($allergens) ? "checked":""}}>
                                                        <label for="allergen_check" class="pointer-event-none">{{ __('Add Allergens') }}</label>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>


                                        <div class="add_allergens">
                                            <div class="row allergen-dropdown-part">
                                                <div class="col-lg-12 label-input-change">
                                                    <label for="allergen_gluten">{{ __('Gluten') }}</label>
                                                    <select id="allergen_gluten" name="allergen_gluten">
                                                        <option
                                                            value="No" {{!empty($allergens['Gluten']['allergen_value']) && ($allergens['Gluten']['allergen_value'] == "No") ? "selected":""}}>{{ __('No') }}</option>
                                                        <option
                                                            value="Yes" {{!empty($allergens['Gluten']['allergen_value']) && ($allergens['Gluten']['allergen_value'] == "Yes") ? "selected":""}}>{{ __('Yes') }}</option>
                                                    </select>
                                                </div>
                                                <div class="col-lg-12 label-input-change">
                                                    <label for="allergen_lactose">{{ __('Lactose') }}</label>
                                                    <select id="allergen_lactose" name="allergen_lactose">
                                                        <option
                                                            value="No" {{!empty($allergens['Lactose']['allergen_value']) && ($allergens['Lactose']['allergen_value'] == "No") ? "selected":""}}>{{ __('No') }}</option>
                                                        <option
                                                            value="Yes" {{!empty($allergens['Lactose']['allergen_value']) && ($allergens['Lactose']['allergen_value'] == "Yes") ? "selected":""}}>{{ __('Yes') }}</option>

                                                    </select>
                                                </div>
                                                <div class="col-lg-12 label-input-change">
                                                    <label for="allergen_nuts">{{ __('Nuts') }}</label>
                                                    <select id="allergen_nuts" name="allergen_nuts">
                                                        <option
                                                            value="No" {{!empty($allergens['Nuts']['allergen_value']) && ($allergens['Nuts']['allergen_value'] == "No") ? "selected":""}}>{{ __('No') }}</option>
                                                        <option
                                                            value="Yes" {{!empty($allergens['Nuts']['allergen_value']) && ($allergens['Nuts']['allergen_value'] == "Yes") ? "selected":""}}>{{ __('Yes') }}</option>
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
                                                    <textarea name="details"
                                                              class="nic-edit-p">{{$data->details}}</textarea>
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
                                                    <textarea name="policy"
                                                              class="nic-edit-p">{{$data->policy}}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row last-checkbox-item">
                                            <div class="col-lg-12">
                                                <div class="checkbox-wrapper">
                                                    <input type="checkbox" name="seo_check" value="1" class="checkclick"
                                                           id="allowProductSEO" {{ ($data->meta_tag != null || strip_tags($data->meta_description) != null) ? 'checked':'' }}>
                                                    <h5 for="allowProductSEO" style="margin-top:20px; font-weight:600"  class="pointer-event-none">{{ __('Allow Product SEO') }}</h5>
                                                </div>
                                            </div>
                                        </div>

                                        <div
                                            class="">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading">{{ __('Meta Tags') }}</h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <ul id="metatags" class="myTags">
                                                        @if(!empty($data->meta_tag))
                                                            @foreach ($data->meta_tag as $element)
                                                                <li>{{  $element }}</li>
                                                            @endforeach
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                            <p>* {{ __('seo desc') }}</p>
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="left-area">
                                                        <h4 class="heading" style="margin-top:20px">
                                                            {{ __('Meta Description') }}
                                                        </h4>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="text-editor">
                                                        <textarea name="meta_description" class="input-field"
                                                                  placeholder="">{{ $data->meta_description }}</textarea>
                                                    </div>
                                                    <p>* {{ __('seo desc 2') }}</p>
                                                </div>
                                            </div>
                                        </div>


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
                                                <div class="panel panel-body">
                                                    <div class="span4 cropme text-center" id="landscape"
                                                         style="width: 100%; height: 285px; border: 1px dashed #ddd; background: #f1f1f1;">
                                                        <a href="javascript:;" id="crop-image"
                                                           class="d-inline-block mybtn1">
                                                            <i class="icofont-upload-alt"></i> {{ __('Upload Image Here') }}
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <input type="hidden" id="feature_photo" name="photo" value="{{ $data->photo }}"
                                               accept="image/*">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area vendor-creat-prod-img-ml">
                                                    <h4 class="heading ">
                                                        {{ __('Product Gallery Images') }}
                                                    </h4>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <a href="javascript" class="set-gallery" data-toggle="modal"
                                                   data-target="#setgallery">
                                                    <input type="hidden" value="{{$data->id}}">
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
                                                       placeholder="e.g 20"
                                                       value="{{$data->price}}"
                                                       min="0">
                                            </div>
                                        </div>

                                        {{-- <div class="row">
                                            <div class="col-lg-12">
                                                <div class="left-area">
                                                    <h4 class="heading">
                                                        {{ __('Price per') }}
                                                    </h4>
                                                </div>
                                            </div> --}}
                                            {{-- <div class="col-lg-12"> --}}
                                                <input name="pricePer" id="pricePer" type="hidden" class="input-field" value="{{ $data->measure }}" disabled>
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
                                                       class="input-field" placeholder="e.g 20"
                                                       value="{{$data->previous_price}}"
                                                       min="0"
                                                >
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
                                                    @if(!empty($data->tags))
                                                        @foreach ($data->tags as $element)
                                                            <li>{{  $element }}</li>
                                                        @endforeach
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="row text-center">
                                            <div class="col-6 offset-3">
                                                <button class="addProductSubmit-btn"
                                                        type="submit">{{ __('Save Product') }}</button>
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
                                    <form method="POST" enctype="multipart/form-data" id="form-gallery">
                                        @csrf
                                        <input type="hidden" id="pid" name="product_id" value="">
                                        <input type="file" name="gallery[]" class="hidden" id="uploadgallery"
                                               accept="image/*" multiple>
                                        <label for="image-upload" id="prod_gallery"><img src="/assets/images/orders/plus_sign.svg" alt="Plus icon" class="plus-sign-icon">{{ __('Upload File') }}</label>
                                    </form>
                                </div>
                            </div>
                            <div class="">
                                <a href="javascript:;" class="upload-done" data-dismiss="modal"> <i
                                        class="fas fa-check"></i> {{ __('Done') }}</a>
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

    <script type="text/javascript">
            // $(".max_clear").attr('title', 'The maximum quantity field cannot be less than the minimum');
            $('.max_clear').tooltip({
                    tooltipClass: "mytooltip",
            });
            // $(".natural_values").attr('title', 'Example 1 gram or 1 kkal ...');
            $('.natural_values').tooltip({
                    tooltipClass: "mytooltip",
            });
        // $(function ($) {
        //     "use strict";

// Gallery Section Update
            $(document).ready(function () {
                // $('#measure_check').trigger('click');
                // $('#check111').trigger('click');
                // $('#check_max_qty').trigger('click');
            });
            $(document).on("click", ".set-gallery", function () {
                var pid = $(this).find('input[type=hidden]').val();
                $('#pid').val(pid);
                $('.selected-image .row').html('');
                $.ajax({
                    type: "GET",
                    url: "{{ route('vendor-gallery-show') }}",
                    data: {id: pid},
                    success: function (data) {
                        if (data[0] == 0) {
                            $('.selected-image .row').addClass('justify-content-center');
                        } else {
                            $('.selected-image .row').removeClass('justify-content-center');
                            $('.selected-image .row h3').remove();
                            var arr = $.map(data[1], function (el) {
                                return el
                            });

                            for (var k in arr) {
                                $('.selected-image .row').append('<div class="col-sm-12 col-lg-6">' +
                                    '<div class="img gallery-img">' +
                                    '<span class="remove-img"><i class="fas fa-times"></i>' +
                                    '<input type="hidden" value="' + arr[k]['id'] + '">' +
                                    '</span>' +
                                    '<a href="' + '{{asset('assets/images/galleries').'/'}}' + arr[k]['photo'] + '" target="_blank">' +
                                    '<img src="' + '{{asset('assets/images/galleries').'/'}}' + arr[k]['photo'] + '" alt="gallery image">' +
                                    '</a>' +
                                    '</div>' +
                                    '</div>');
                            }
                        }

                    }
                });
            });


            $(document).on('click', '.remove-img', function () {
                var id = $(this).find('input[type=hidden]').val();
                $(this).parent().parent().remove();
                $.ajax({
                    type: "GET",
                    url: "{{ route('vendor-gallery-delete') }}",
                    data: {id: id}
                });
            });

            $(document).on('click', '#prod_gallery', function () {
                $('#uploadgallery').click();
            });


            $("#uploadgallery").change(function () {
                $("#form-gallery").submit();
            });

            $(document).on('submit', '#form-gallery', function () {
                $.ajax({
                    url: "{{ route('vendor-gallery-store') }}",
                    method: "POST",
                    data: new FormData(this),
                    dataType: 'JSON',
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function (data) {
                        if (data != 0) {
                            $('.selected-image .row').removeClass('justify-content-center');
                            $('.selected-image .row h3').remove();
                            var arr = $.map(data, function (el) {
                                return el
                            });
                            for (var k in arr) {
                                $('.selected-image .row').append('<div class="col-sm-12 col-lg-6">' +
                                    '<div class="img gallery-img">' +
                                    '<span class="remove-img"><i class="fas fa-times"></i>' +
                                    '<input type="hidden" value="' + arr[k]['id'] + '">' +
                                    '</span>' +
                                    '<a href="' + '{{asset('assets/images/galleries').'/'}}' + arr[k]['photo'] + '" target="_blank">' +
                                    '<img src="' + '{{asset('assets/images/galleries').'/'}}' + arr[k]['photo'] + '" alt="gallery image">' +
                                    '</a>' +
                                    '</div>' +
                                    '</div>');
                            }
                        }

                    }

                });
                return false;
            });


// Gallery Section Update Ends

        // })(jQuery);

    </script>

    <script src="{{asset('assets/admin/js/jquery.Jcrop.js')}}"></script>

    <script src="{{asset('assets/admin/js/jquery.SimpleCropper.js')}}"></script>

    <script type="text/javascript">

        (function ($) {
            "use strict";

            $('.cropme').simpleCropper();

        })(jQuery);

    </script>


    <script type="text/javascript">
        (function ($) {
            "use strict";
            console.log(admin_loader)
            $(document).ready(function () {

                let html = `<img src="{{ empty($data->photo) ? asset('assets/images/noimage.png') : (filter_var($data->photo, FILTER_VALIDATE_URL) ? $data->photo : asset('assets/images/products/'.$data->photo)) }}" alt="">`;
                $(".span4.cropme").html(html);

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

            });

            $(document).ready(function () {
                if ($('#pricePer').val().length === 0) {
                    $('#allowProductMeasurement').trigger('click');
                }

                // if ($('#shelf_life_check').prop('checked') == true) {
                //     $('.shelf_life_value').show();
                // }
                // if ($('#attr_check').prop('checked') == true) {
                //     $('.button-add').show();

                // }
                // if ($('#allergen_check').prop('checked') == true) {
                //     $('.add_allergens').show();
                // }
                // if ($('#check_nutr_value').prop('checked') == true) {
                //     $('.add_nutr_grams').show();
                //     $('.change_nutr_pieces').show();

                //     if ($('#check_nutr_value_per_100grams').prop('checked') == true) {
                //         $('.add_nutr_grams_values').show();
                //     }
                //     if ($('#check_nutr_value_per_product').prop('checked') == true) {
                //         $('.change_nutr_pieces_values').show();
                //     }
                // }


                // if ($('#product_measure').val() == 'Gram') {
                //     $('#finished_product').hide();
                //     $('#finished_product_values').hide();
                //     // if ($('.measure_value').val() == null || $('.measure_value').val() == '') {
                //     $('.measure_value').val('100');
                //     //}
                //     $("#pricePer").val($('.measure_value').val() + ' ' + $('#product_measure').val());
                // } else if ($('#product_measure').val() == 'Piece') {
                //     $('#finished_product').show();
                //     /*$('#finished_product_values').show();*/
                //     // if ($('.measure_value').val() == null || $('.measure_value').val() == '') {
                //     $('.measure_value').val('1');
                //     // }
                //     $("#pricePer").val($('.measure_value').val() + ' ' + $('#product_measure').val());
                // }

                // $('#product_measure').on('change', function () {
                //     if (this.value == 'Piece') {
                //         $('.measure_value').val(1);
                //         $('#finished_product').show();
                //         $('#check_nutr_value_per_product').on('change', function () {
                //             if (document.getElementById('check_nutr_value_per_product').checked) {
                //                 $('#finished_product_values').show();
                //             } else {
                //                 $('#finished_product_values').hide();
                //             }
                //         })
                //         $("#pricePer").val($('.measure_value').val() + ' ' + $('#product_measure').val());
                //     } else if (this.value == 'Gram') {
                //         $('.measure_value').val(100);
                //         $('#finished_product').hide();
                //         $('#check_nutr_value_per_product').prop('checked', false);
                //         $('#finished_product_values').hide();
                //         $("#pricePer").val($('.measure_value').val() + ' ' + $('#product_measure').val());
                //     } else {
                //         $("#pricePer").val('');
                //     }
                // });

                // #product-100-gram
                function changeMeasure() {
                    let measureSelect = $('#product_measure');

                    if (measureSelect.val() == 'Piece') {
                        $('.measure_value').val(1);
                        $('#finished_product').show();
                        $('#finished_product_values').show();
                        $('#product-100-gram').hide();
                        $('#product-100-gram-values').hide();
                        $("#pricePer").val($('.measure_value').val() + ' ' + $('#product_measure').val());
                    } else if (measureSelect.val() == 'Gram') {
                        $('.measure_value').val(100);
                        $('#finished_product').hide();
                        $('#finished_product_values').hide();
                        $('#product-100-gram').show();
                        $('#product-100-gram-values').show();
                        $("#pricePer").val($('.measure_value').val() + ' ' + $('#product_measure').val());
                    } else {
                        $("#pricePer").val('');
                    }
                }

                changeMeasure();

                $('#product_measure').on('change', changeMeasure);

                // Attribute Modal

                $(document).on('click', '.attribute', function () {

                    if (admin_loader == 1) {
                        $('.submit-loader').show();
                    }
                    $('#attribute').find('.modal-title').html($('#attribute_data').val());
                    $('#attribute .modal-content .modal-body').html('').load($(this).attr('data-href'), function (response, status, xhr) {
                        if (status == "success") {
                            if (admin_loader == 1) {
                                $('.submit-loader').hide();
                            }
                        }

                    });
                });
                // Attribute Modal Ends

                // Attribute Edit Modal

                $(document).on('click', '.attribute_edit', function () {
                    if (admin_loader == 1) {
                        $('.submit-loader').show();
                    }
                    $('#attribute_edit').find('.modal-title').html($('#attribute_data').val());
                    $('#attribute_edit .modal-content .modal-body').html('').load($(this).attr('data-href'), function (response, status, xhr) {
                        if (status == "success") {
                            if (admin_loader == 1) {
                                $('.submit-loader').hide();
                            }
                        }

                    });
                });
// Attribute Edit Modal Ends
            });
        })(jQuery);


        (function ($) {
            "use strict";
            $('.ok').on('click', function () {


                setTimeout(
                    function () {


                        var img = $('#feature_photo').val();

                        $.ajax({
                            url: "{{route('vendor-prod-upload-update',$data->id)}}",
                            type: "POST",
                            data: {"image": img},
                            success: function (data) {
                                if (data.status) {
                                    $('#feature_photo').val(data.file_name);
                                }
                                if ((data.errors)) {
                                    for (var error in data.errors) {
                                        $.notify(data.errors[error], "danger");
                                    }
                                }
                            }
                        });

                    }, 1000);


            });

        })(jQuery);

    </script>

    <script type="text/javascript">

        (function ($) {
            "use strict";


            $(document).on('click', '#close_attr_modal', function () {
                location.reload()
            })


                $('#imageSource').on('change', function () {
                var file = this.value;
                if (file == "file") {
                    $('#f-file').show();
                    $('#f-link').hide();
                }
                if (file == "link") {
                    $('#f-file').hide();
                    $('#f-link').show();
                }
            });


            $(document).on('click', '#size-check', function () {
                if ($(this).is(':checked')) {
                    $('#default_stock').addClass('d-none')
                } else {
                    $('#default_stock').removeClass('d-none');
                }
            })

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
                    url: "{{route('vendor-attrPriceUpdate')}}",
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


        })(jQuery);

    </script>

    @include('partials.admin.product.product-scripts')
@endsection
