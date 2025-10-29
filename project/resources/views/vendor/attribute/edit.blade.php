@extends('layouts.load')

@php
    $attr = $data['attr'];
@endphp
@section('content')
    <div class="content-area">
        {{--<div class="mr-breadcrumb">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <h4 class="heading d-inline-block">
                        <span class="text-capitalize"></span> {{__('Manage Attribute')}}
                        <a href="javascript:history.back()" class="add-btn"><i class="fas fa-angle-left"></i> {{__('Back')}}</a>
                    </h4>
                    <ul class="links d-inline-block">
                        <li>
                            <a href="{{ route('admin.dashboard') }}">{{__('Dashboard')}} </a>
                        </li>
                        <li><a href="javascript:;">{{__('Manage Attribute')}}</a></li>
                        <li>
                            <a href="#"><span class="text-capitalize"></span> {{__('Attribute')}}</a>
                        </li>
                        <li><a href="javascript:;">{{__('Edit')}}</a></li>
                    </ul>

                </div>
            </div>
        </div>--}}
        <div class="product-area">
            <div class="row">
                <div class="col-lg-12">
                    <div class="" id="app">

                        <div class="add-product-content1">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="gocover"
                                         style="background: url({{asset('assets/images/'.$gs->admin_loader)}}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>
                                    <form id="geniusformdata_attr_edit"
                                          action="{{route('vendor-attr-update', $attr->id)}}" method="post"
                                          enctype="multipart/form-data">
                                        {{csrf_field()}}

                                        <input id="id_attr" name="id_attr" value="{{$attr->id}}" hidden>
                                        @include('alerts.admin.form-both')

                                        <div class="row mb-0">
                                            <div class="col-md-12">
                                                <div class="form-group d-flex margbot-20 edit-name-part-wrapper-mobile">
                                                    <label for="" class="name-part"><strong>{{__('Name')}}</strong></label>
                                                    <div class="name-input-part">
                                                        <input type="text" class="input-field" name="name"
                                                               value="{{$attr->name}}"
                                                               placeholder="{{__('Enter Name')}}" required
                                                               onkeyup="this.value=this.value.replace(/[^a-zA-Za-åa-ö-w-ё-я 0-9]/g, '')">
                                                    </div>
                                                    @if ($errors->has('name'))
                                                        <p class="text-danger mb-0">{{$errors->first('name')}}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="edit-optionarea" id="optionarea">
                                            <div class="d-flex option-part-wrapper mobile-flex">
                                            <label for="" class="option-part ingredient edit">{{__('Options')}}</label>
                                                <div class="form-group option-input-part" id="added-ingredient_edit-wrapper">
                                                    <div class="d-flex mb-2 counterrow" v-for="option in options"
                                                         :key="option.id">
                                                        <div class="option-input-part" id="added-ingredient_edit">
                                                            <input class="input-field optionin" type="text"
                                                                   name="options[]" :value="option.name"
                                                                   placeholder="{{__('Option label')}}" required
                                                                   onkeyup="this.value=this.value.replace(/[^a-zA-Za-åa-ö-w-ё-я 0-9]/g, '')">
                                                            <input class="input-field optionin" type="hidden"
                                                                    name="optionsprice[]" :value="option.price"
                                                                    placeholder="{{__('Option label')}}" required
                                                                    onkeyup="this.value=this.value.replace(/[^a-zA-Za-åa-ö-w-ё-я 0-9]/g, '')">
                                                            <input class="input-field optionin" type="hidden"
                                                                    name="optionsstatus[]" :value="option.show_status"
                                                                    placeholder="{{__('Option label')}}" required
                                                                    onkeyup="this.value=this.value.replace(/[^a-zA-Za-åa-ö-w-ё-я 0-9]/g, '')">
                                                        </div>

                                                        <div class="close-part">
                                                            <button type="button" class="close-icon-wrapper"
                                                                    @click="removeExistingOption(option.id)"><img src="/assets/images/products/product_icons/product_close_icon.svg" alt="Close icon" class="close-icon"></button>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex mb-2 counterrow" v-for="n in counter"
                                                         :id="'newOption'+n">
                                                        <div class="option-input-part new-option">
                                                            <input class="input-field optionin" type="text"
                                                                   name="options[]" value=""
                                                                   placeholder="{{__('Option label')}}" required>
                                                        </div>

                                                        <div class="close-part">
                                                            <button type="button" class="close-icon-wrapper"
                                                                    @click="removeOption(n)"><img src="/assets/images/products/product_icons/product_close_icon.svg" alt="Close icon" class="close-icon">
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="edit-ingredient-add-button-wrapper">
                                                        <button type="button" class="ingredient-edit-add-option add-button"
                                                                @click="addOption()"><img src="/assets/images/orders/plus_sign.svg" alt="Plus icon" class="plus-sign-icon"> {{__('Add Option')}}</button>
                                                        @if ($errors->has('options.*') || $errors->has('options'))
                                                            <p class="text-danger mb-0">{{$errors->first('options.*')}}</p>
                                                            <p class="text-danger mb-0">{{$errors->first('options')}}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div style="display: none">
                                            <div class="row mt-1">
                                                <div class="col-lg-12">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" id="priceStatus1" name="price_status"
                                                               class="custom-control-input"
                                                               checked value="1" hidden>
                                                        <label class="custom-control-label" for="priceStatus1">Allow
                                                            Price
                                                            Field</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row mb-4">
                                                <div class="col-lg-12">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" id="detailsStatus1" name="details_status"
                                                               class="custom-control-input"
                                                               checked value="1" hidden>
                                                        <label class="custom-control-label" for="detailsStatus1">Show on
                                                            Details Page</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="edit-ingradient-update-button">
                                            <button type="submit" class="addAttributeSubmit-btn"
                                                    id="attribute_submit_edit">обновить поле</button>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                options: [],
                counter: 0
            },
            created() {
                $.get("{{route('vendor-attr-options', $attr->id)}}", (data) => {
                    for (var i = 0; i < data.length; i++) {
                        this.options.push(data[i]);
                        console.log(data[i]);
                    }
                });
            },
            methods: {
                addOption() {
                    this.counter++;
                },
                removeExistingOption(optionid) {
                    for (var i = 0; i < this.options.length; i++) {
                        if (this.options[i].id == optionid) {
                            this.options.splice(i, 1);
                        }
                    }
                },
                removeOption(n) {
                    $("#newOption" + n).remove();
                }
            }
        })
    </script>
@endsection
