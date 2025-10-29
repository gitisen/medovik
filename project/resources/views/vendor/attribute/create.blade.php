@extends('layouts.load')

@section('content')
    <div class="content-area" id="app">

        <div class="add-product-content1">
            <div class="row">
                <div class="col-lg-12">
                    <div class="product-description">
                        <div class="body-area">
                            @include('alerts.admin.form-error')
                            <form id="geniusformdata_attr" action="{{route('vendor-attr-store')}}" method="POST"
                                  enctype="multipart/form-data">
                                {{csrf_field()}}

                                <input type="hidden" name="type" value="{{ $type }}">
                                <input type="hidden" name="id" value="{{ $id }}">
                                {{--<input type="hidden" name="category_id" value="{{ $data->id }}">--}}

                                <div class="d-flex margbot-20">
                                    <div class="name-part">
                                        <div class="left-area">
                                            <h4 class="heading">{{ __('Name') }} *</h4>
                                        </div>
                                    </div>
                                    <div class="name-input-part">
                                        <input type="text" class="input-field" id="name" name="name"
                                               placeholder="{{ __('Enter Name') }}"
                                               onkeyup="this.value=this.value.replace(/[^a-zA-Za-åa-ö-w-ё-я 0-9]/g, '')">
                                    </div>
                                </div>



                                <div class="" v-if="counter > 0" id="optionarea">
                                    <!-- <div class="col-md-12">
                                        <div class="form-group"> -->
                                            <div class="row mb-2 counterrow" v-for="n in counter" :id="'counterrow'+n">
                                                <div class="option-part ingredient">
                                                    <div class="left-area">
                                                        <h4 class="heading d-block">{{ __('Ingredient') }} </h4>
                                                    </div>
                                                </div>
                                                <div class="option-input-part">
                                                    <input :id="'optionfield'+n" type="text" class="input-field"
                                                           name="options[]" value="" placeholder="{{__('Option label')}}"
                                                           onkeyup="this.value=this.value.replace(/[^a-zA-Za-åa-ö-w-ё-я 0-9]/g, '')">
                                                </div>
                                                <div class="close-part">
                                                    <button type="button" class="close-icon-wrapper"
                                                            @click="removeOption(n)"><img src="/assets/images/products/product_icons/product_close_icon.svg" alt="Close icon" class="close-icon">
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="row mobile-margin">
                                                <div class="add-button-wrapper">
                                                    <button type="button" class="add-button"
                                                            @click="addOption()"><img src="/assets/images/orders/plus_sign.svg" alt="Plus icon" class="plus-sign-icon"> {{__('Add New')}}
                                                    </button>
                                                </div>
                                            </div>

                                        <!-- </div>
                                    </div> -->
                                </div>


                                <div style="display: none">
                                    <div class="row">
                                        <div class="col-lg-7 offset-lg-4">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" id="priceStatus1" name="price_status"
                                                       class="custom-control-input" checked value="1" hidden>
                                                <label class="custom-control-label" for="priceStatus1">Allow Price
                                                    Field</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-7 offset-lg-4">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" id="detailsStatus1" name="details_status"
                                                       class="custom-control-input" checked value="1" hidden>
                                                <label class="custom-control-label" for="detailsStatus1">Show on Details
                                                    Page</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="row margin-change">
                                    <div class="">
                                        <div class="left-area">

                                        </div>
                                    </div>
                                    <div class="">
                                        <button class="addAttributeSubmit-btn" id="attribute_submit"
                                                type="submit">{{ __('Save') }}</button>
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
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                counter: 1
            },
            methods: {
                addOption() {
                    $("#optionarea").addClass('d-block');
                    this.counter++;
                },
                removeOption(n) {
                    $("#counterrow" + n).remove();
                    if ($(".counterrow").length == 0) {
                        this.counter = 1;
                    }
                }
            }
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
    </script>
@endsection
