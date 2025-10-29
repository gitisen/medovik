@extends('layouts.load')




@section('content')
<script>
  $(document).ready(function () {
    $('.popup-nice-select').niceSelect();
  });
</script>

            <div class="content-area">

              <div class="add-product-content1">
                <div class="">
                  <div class="col-lg-12">
                    <div class="product-description">
                      <div class="body-area" id="modalEdit">
                        @include('alerts.admin.form-error')
                      <form id="geniusformdata" data-attr-admin="admin" action="{{route('admin-order-update',$data->id)}}" method="POST" enctype="multipart/form-data">
                        {{csrf_field()}}



                        <div class="row">
                          <div class="payment-label">
                            <div class="left-area">
                                <h4 class="heading text-left">{{ __('Payment Status') }} *</h4>
                            </div>
                          </div>
                          <div class="select-part">
                              <select name="select-part" class="popup-nice-select">
                                <option value="Pending" {{$data->payment_status == 'Pending' ? "selected":""}}>{{ __('Unpaid') }}</option>
                                <option value="Completed" {{$data->payment_status == 'Completed' ? "selected":""}}>{{ __('Paid') }}</option>
                              </select>
                          </div>
                        </div>



                        <div class="row">
                          <div class="delivery-label">
                            <div class="left-area">
                                <h4 class="heading text-left">{{ __('Delivery Status') }} *</h4>
                            </div>
                          </div>

                          <div class="select-part">
                              <select id="order-details-delivery-status" class="popup-nice-select" name="status"
                                  {{
    ($data->status == "pending"
//     || $data->status == "declined"
//     || $data->status == "user_declined"
     ) ? "disabled":"" }}
                              >
                                <option value="pending" disabled {{ $data->status == "pending" ? "selected":"" }}>{{ __('Pending') }}</option>
                                <option value="processing" {{ $data->status == "processing" ? "selected":"" }}>{{ __('Processing') }}</option>
                                <option value="on delivery" {{ $data->status == "on delivery" ? "selected":"" }}>@if($data->shipping == 'pickup') Ready for pick up @else {{ __('On Delivery') }} @endif</option>
                                <option value="completed" {{ $data->status == "completed" ? "selected":"" }}>{{ __('Completed') }}</option>
                                <option value="declined" {{ $data->status == "declined" ? "selected":"" }}>{{ __('Declined') }}</option>
                                <option value="user_declined"  {{ $data->status == "user_declined" ? "selected":"" }}>{{ __('User Declined') }}</option>
                              </select>
                          </div>
                        </div>



                        <div class="row">
                          <div class="textarea-label">
                            <div class="left-area">
                                <h4 class="heading text-left">{{ __('Track Note') }} *</h4>
                                <p class="sub-heading">{{ __('(In Any Language)') }}</p>
                            </div>
                          </div>
                          <div class="textarea-part">
                            <textarea class="input-field" name="order_note" placeholder="{{ __('Enter Track Note Here') }}">{{$data->order_note ?? ''}}</textarea>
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

@section('scripts')





@endsection

