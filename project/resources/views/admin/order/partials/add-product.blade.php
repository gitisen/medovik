<div class="modal fade" id="add-product" tabindex="-1" role="dialog" aria-labelledby="billing-details-edit" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered order-details-add-praduct-wrapper" role="document">
        <div class="modal-content order-details-add-praduct">
            <div class="submit-loader">
                <img  src="{{asset('assets/images/'.$gs->admin_loader)}}" alt="">
            </div>
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Add Product') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
                </button>
            </div>
            <div class="modal-body">

                <div class="content-area order-details-add-product-popup">

                    <div class="add-product-content1">
                        <div class="">
                            <div class="col-lg-12">
                                <div class="product-description">
                                    <div class="body-area">
                                    <form id="show-product"  action="{{ route('admin-order-product-submit') }}" method="POST" enctype="multipart/form-data">
                                        {{csrf_field()}}

                                        <div class="row">
                                            <div class="product-label">
                                                <div class="left-area">
                                                    <h4 class="heading">{{ __('SKU') }} *</h4>
                                                </div>
                                            </div>
                                            <div class="product-input">
                                                <input id="sku-hide" type="text" class="input-field" name="sku" placeholder="{{ __('Enter Product Sku') }}"  value="">
                                            </div>
                                        </div>

                                        <input type="hidden" name="order_id" id="order_id" value="{{ $order->id }}">
                                        <input type="hidden" name="date_input" id="date_input" value="">

                                        <div class="d-flex justify-content-center">
                                            <div class="">
                                                <div class="left-area">

                                                </div>
                                            </div>
                                            <div class="order-details-submit-wrapper" >
                                                <button class="addProductSubmit-btn mt-0" type="submit">{{ __('Submit') }}</button>
                                            </div>
                                        </div>
                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row d-block text-center order-detail-product-show" id="product-show">

                        </div>


                    </div>
                </div>

            </div>
            {{-- <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button>
            </div> --}}
        </div>
    </div>

</div>
