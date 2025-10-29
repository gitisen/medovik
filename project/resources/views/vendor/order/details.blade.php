@extends('layouts.vendor')

@section('styles')


@endsection


@section('content')
    <div class="content-area order-details vendors">
                        <div class="mr-breadcrumb">
                            <div class="row">
                                <div class="col-lg-12">
                                        <h4 class="heading">{{ __('Order Details') }} <a class="add-btn" href="{{ route('vendor-order-index') }}"><i class="fas fa-arrow-left"></i> {{ __('Back') }}</a></h4>
                                        <ul class="links">
                                            <li>
                                                <a href="{{ route('vendor.dashboard') }}">{{ __('Dashboard') }} </a>
                                            </li>
                                            <li>
                                               <a href="{{ route('vendor-order-index') }}">{{ __('All Orders') }}</a>
                                            </li>
                                            <li>
                                                <a href="javascript:;">{{ __('Order Details') }}</a>
                                            </li>
                                        </ul>
                                </div>
                            </div>
                        </div>

                        <div class="order-table-wrap">
                            @include('alerts.admin.form-both')
                            <div class="row">

                                <div class="col-lg-6">
                                    <div class="special-box">
                                        <div class="heading-area">
                                            <h4 class="title">
                                                {{ __('Order Details') }}
                                            </h4>
                                        </div>
                                        <div class="table-responsive-sm">
                                            <table class="table order-first-table">
                                                <tbody>
                                                <tr>
                                                    <th class="45%" width="45%">{{ __('Order ID') }}</th>
                                                    <td width="10%"><img src="http://medovik.production.am/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></td>
                                                    <td class="45%" width="45%">{{$order->order_number}}</td>
                                                </tr>
                                                <tr>
                                                    <th width="45%">{{ __('Total Product') }}</th>
                                                    <td width="10%"><img src="http://medovik.production.am/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></td>
{{--                                                    <td width="45%">{{$order->vendororders()->where('user_id','=',$user->id)->sum('qty')}}</td>--}}
                                                    <td width="45%">{{count(json_decode($order->cart, true)['items'])}}</td>
                                                </tr>
                                                <tr>
                                                    <th width="45%">{{ __('Total Cost') }}</th>
                                                    <td width="10%"><img src="http://medovik.production.am/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></td>

{{--                                                        @php--}}

{{--                                                        $price = $order->vendororders()->where('user_id','=',$user->id)->sum('price');--}}

{{--                                                        if($user->shipping_cost != 0){--}}
{{--                                                            $price = $price  + round($user->shipping_cost * $order->currency_value , 2);--}}
{{--                                                            }--}}

{{--                                                        if($order->tax != 0){--}}
{{--                                                            $tax = ($price / 100) * $order->tax;--}}
{{--                                                            $price  += $tax;--}}
{{--                                                            }--}}

{{--                                                        @endphp--}}

{{--                                                    <td width="45%">--}}
{{--                                                        {{ \PriceHelper::showOrderCurrencyPrice(($price * $order->currency_value),$order->currency_sign) }}--}}
{{--                                                    </td>--}}
                                                    <td width="45%">{{ \PriceHelper::showOrderCurrencyPrice(((($order->pay_amount + $order->wallet_price)  * $order->currency_value)),$order->currency_sign) }}</td>
{{--                                                    <td width="45%">{{ \PriceHelper::showOrderCurrencyPrice(((($order->pay_amount + $order->wallet_price)  * $order->currency_value) + sizeof($cart_items_group_by_date)*700),$order->currency_sign) }}</td>--}}

                                                </tr>
                                                <tr>
                                                    <th width="45%">{{ __('Ordered Date') }}</th>
                                                    <td width="10%"><img src="http://medovik.production.am/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></td>
                                                    <td width="45%">{{date('d-M-Y H:i:s a',strtotime($order->created_at))}}</td>
                                                </tr>


                                                <tr>
                                                    <th width="45%">{{ __('Payment Method') }}</th>
                                                    <td width="10%"><img src="http://medovik.production.am/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></td>
                                                    <td width="45%">{{__('Bank card')}}</td>
                                                </tr>

                                                @if($order->method != "Cash On Delivery")
                                                    <tr>
                                                        <th width="45%">{{ __('Transaction ID') }}</th>
                                                        <td width="10%"><img src="http://medovik.production.am/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></td>
                                                        <td width="45%">{{$order->pay_id}}</td>
                                                    </tr>
                                                @endif


                                                <th width="45%">{{ __('Payment Status') }}</th>
                                                <th width="10%"><img src="http://medovik.production.am/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></th>
                                                <td width="45%">
                                                    <span class='badge {{ in_array($order->payment_status, ['Pending, Canceled, Failed']) ? 'badge-danger' : 'badge-success' }}'>{{ __($order->payment_status) }}</span>
                                                @if($order->shipping == "shipto")
                                                </td>
                                                    <tr>
                                                        <th width="45%">{{ __('Name') }}</th>
                                                        <th width="10%"><img src="http://medovik.production.am/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></th>
{{--                                                        <td width="45%">{{$order->customer_name}}</td>--}}
                                                        <td width="45%">{{\App\Models\User::find($order->user_id)->name}}</td>
                                                    </tr>
                                                    <tr>
                                                        <th width="45%">{{ __('Email') }}</th>
                                                        <th width="10%"><img src="http://medovik.production.am/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></th>
{{--                                                        <td width="45%">{{$order->customer_email}}</td>--}}
                                                        <td width="45%">{{\App\Models\User::find($order->user_id)->email}}</td>
                                                    </tr>
                                                    <tr>
                                                        <th width="45%">{{ __('Type') }}</th>
                                                        <th width="10%"><img src="http://medovik.production.am/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></th>
                                                        <td width="45%">{{__('Shipping')}}</td>
                                                    </tr>
                                                @else
                                                    <tr>
                                                        <th width="45%">{{ __('Type') }}</th>
                                                        <th width="10%"><img src="http://medovik.production.am/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></th>
                                                        <td width="45%">{{__('Pickup')}}</td>
                                                    </tr>
                                                    <tr>
                                                        <th width="45%">{{ __('Name pickup') }}</th>
                                                        <th width="10%"><img src="/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></th>
                                                        <td width="45%">{{$order->shipping_name}}</td>
                                                    </tr>
                                                    <tr>
                                                        <th width="45%">{{ __('Phone pickup') }}</th>
                                                        <th width="10%"><img src="/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></th>
                                                        <td width="45%">{{$order->shipping_phone}}</td>
                                                    </tr>
                                                @endif


{{--                                            @if(!empty($order->order_note))--}}
{{--                                                <th width="45%">{{ __('Order Note') }}</th>--}}
{{--                                                <th width="10%">:</th>--}}
{{--                                                <td width="45%">{{$order->order_note}}</td>--}}
{{--                                            @endif--}}

                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="footer-area">
                                            <a href="{{ route('vendor-order-invoice',$order->order_number) }}" class="mybtn1"><i class="fas fa-eye"></i> {{ __('View Invoice') }}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 order-details-shipping">
                                    <div class="special-box">
                                        @if($order->shipping == "shipto")
                                           {{-- @include('vendor.order.includes.shipping_address') --}}
                                           <div class="heading-area">
                                                <h4 class="title">
                                                    {{ __('Shipping Details') }}
                                                </h4>
                                            </div>
                                            <div class="table-responsive-sm">
                                                <div class="table shipping-details">
                                                    <div>
                                                        <div>
                                                            <span>{{ __('Name') }} : </span>
                                                            <span>{{$order->shipping_name}}</span>
                                                        </div>
                                                        <div>
                                                            <span>{{ __('Email') }} : </span>
                                                            <span>{{$order->shipping_email}}</span>
                                                        </div>
                                                        <div>
                                                            <span>{{ __('Phone') }} : </span>
                                                            <span>{{$order->shipping_phone}}</span>
                                                        </div>
                                                        <div>
                                                            <span>{{ __('Address') }} : </span>
                                                            <td>{{$order->shipping_address}}</span>
                                                        </div>
                                                        <div>
                                                            <span>{{ __('City') }} : </span>
                                                            <span>{{__($order->shipping_city)}}</span>
                                                        </div>
                                                        @if($order->shipping_state != null)
                                                            <div>
                                                                <span>{{ __('State') }} : </span>
                                                                <span>{{$order->shipping_state}}</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                          </div>
                                        @else
                                           @include('vendor.order.includes.about_client')
                                        @endif
{{--                                        <div class="heading-area">--}}
{{--                                            <h4 class="title">--}}
{{--                                                {{ __('Shipping Details') }}--}}

{{--                                            </h4>--}}
{{--                                        </div>--}}
{{--                                        <div class="table-responsive-sm">--}}
{{--                                            <table class="table">--}}
{{--                                                <tbody>--}}
{{--                                                <tr>--}}
{{--                                                    <th width="45%">{{ __('Name') }}</th>--}}
{{--                                                    <th width="10%">:</th>--}}
{{--                                                    <td width="45%">{{$order->shipping_name}}</td>--}}
{{--                                                </tr>--}}
{{--                                                <tr>--}}
{{--                                                    <th width="45%">{{ __('Email') }}</th>--}}
{{--                                                    <th width="10%">:</th>--}}
{{--                                                    <td width="45%">{{$order->shipping_email}}</td>--}}
{{--                                                </tr>--}}
{{--                                                <tr>--}}
{{--                                                    <th width="45%">{{ __('Phone') }}</th>--}}
{{--                                                    <th width="10%">:</th>--}}
{{--                                                    <td width="45%">{{$order->shipping_phone}}</td>--}}
{{--                                                </tr>--}}
{{--                                                <tr>--}}
{{--                                                    <th width="45%">{{ __('Country') }}</th>--}}
{{--                                                    <th width="10%">:</th>--}}
{{--                                                    <td width="45%">{{$order->shipping_address}}</td>--}}
{{--                                                </tr>--}}
{{--                                                <tr>--}}
{{--                                                    <th width="45%">{{ __('City') }}</th>--}}
{{--                                                    <th width="10%">:</th>--}}
{{--                                                    <td width="45%">{{$order->customer_city}}</td>--}}
{{--                                                </tr>--}}
{{--                                                --}}{{-- <tr>--}}
{{--                                                    <th width="45%">{{ __('Country') }}</th>--}}
{{--                                                    <th width="10%">:</th>--}}
{{--                                                    <td width="45%">{{$order->shipping_country}}</td>--}}
{{--                                                </tr>--}}
{{--                                                @if($order->shipping_state != null)--}}
{{--                                                <tr>--}}
{{--                                                    <th width="45%">{{ __('State') }}</th>--}}
{{--                                                    <th width="10%">:</th>--}}
{{--                                                    <td width="45%">{{$order->shipping_state}}</td>--}}
{{--                                                </tr>--}}
{{--                                                @endif --}}
{{--                                                --}}{{-- <tr>--}}
{{--                                                    <th width="45%">{{ __('City') }}</th>--}}
{{--                                                    <th width="10%">:</th>--}}
{{--                                                    <td width="45%">{{$order->shipping_city}}</td>--}}
{{--                                                </tr>--}}
{{--                                                <tr>--}}
{{--                                                    <th width="45%">{{ __('Postal Code') }}</th>--}}
{{--                                                    <th width="10%">:</th>--}}
{{--                                                    <td width="45%">{{$order->shipping_zip}}</td>--}}
{{--                                                </tr>--}}
{{--                                                @if($order->coupon_code != null)--}}
{{--                                                <tr>--}}
{{--                                                    <th width="45%">{{ __('Coupon Code') }}</th>--}}
{{--                                                    <th width="10%">:</th>--}}
{{--                                                    <td width="45%">{{$order->coupon_code}}</td>--}}
{{--                                                </tr>--}}
{{--                                                @endif --}}
{{--                                                --}}{{-- @if($order->coupon_discount != null)--}}
{{--                                                <tr>--}}
{{--                                                    <th width="45%">{{ __('Coupon Discount') }}</th>--}}
{{--                                                    <th width="10%">:</th>--}}
{{--                                                    @if($gs->currency_format == 0)--}}
{{--                                                    <td width="45%">{{ $order->currency_sign }}{{ $order->coupon_discount }}</td>--}}
{{--                                                    @else--}}
{{--                                                    <td width="45%">{{ $order->coupon_discount }}{{ $order->currency_sign }}</td>--}}
{{--                                                    @endif--}}
{{--                                                </tr>--}}
{{--                                                @endif --}}
{{--                                                --}}{{-- @if($order->affilate_user != null)--}}
{{--                                                <tr>--}}
{{--                                                    <th width="45%">{{ __('Affilate User') }}</th>--}}
{{--                                                    <th width="10%">:</th>--}}
{{--                                                    <td width="45%">--}}
{{--                                                        @if( App\Models\User::where('id', $order->affilate_user)->exists() )--}}
{{--                                                        {{  App\Models\User::where('id', $order->affilate_user)->first()->name  }}--}}
{{--                                                        @else--}}
{{--                                                        {{ __('Deleted') }}--}}
{{--                                                        @endif--}}
{{--                                                    </td>--}}
{{--                                                </tr>--}}
{{--                                                @endif --}}
{{--                                                --}}{{-- @if($order->affilate_charge != null)--}}
{{--                                                <tr>--}}
{{--                                                    <th width="45%">{{ __('Affilate Charge') }}</th>--}}
{{--                                                    <th width="10%">:</th>--}}
{{--                                                    <td width="45%">--}}
{{--                                                        {{ \PriceHelper::showOrderCurrencyPrice(($order->affilate_charge * $order->currency_value),$order->currency_sign) }}--}}
{{--                                                    </td>--}}

{{--                                                </tr>--}}
{{--                                                @endif --}}
{{--                                                </tbody>--}}
{{--                                            </table>--}}
{{--                                        </div>--}}
                                    </div>
                                    <div class="special-box comments">
                                        <div class="heading-area">
                                            <h4 class="title">
                                                {{ __('Comments') }}
                                            </h4>
                                        </div>
                                        <div class="table-responsive-sm">
                                            <p>
                                                {{$order->order_note}}
                                            </p>
                                        </div>
                                    </div>
                                    @if(in_array($order['status'], ['declined', 'user_declined']))
                                        <div class="special-box comments">
                                            <div class="heading-area">
                                                <h4 class="title">
                                                    {{ __('Decline Message') }}
                                                </h4>
                                            </div>
                                            <div class="table-responsive-sm">
                                                <p>
                                                    {{$order->declined_message}}
                                                </p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>



                            <div class="row">

                                @foreach($cart_items_group_by_date as $date => $groups )

                                    @php
                                    $sum = 0;
                                    @endphp
                                    <div class="col-lg-12 order-details-table">
                                        <div class="mr-table products-ordered">
                                            <h4 class="title">
                                                {{ __('Products Ordered') }} {{explode( ' ', $date)[0]}} с {{explode('-',explode( ' ', $date)[1])[0]}} {{ __('To') }} {{explode('-',explode( ' ', $date)[1])[1]}}

{{--                                                <a class="f15" href="javascript:;" data-toggle="modal" class="add-btn-small pl-2" data-target="#add-product"><i class="fas fa-plus"></i>{{ __("Add Product") }}</a>--}}
                                            </h4>
                                            <div class="table-responsive">
                                                <table id="" class="table table-hover dt-responsive vendor-product-ordered" cellspacing="0">
{{--                                                <table id="example2" class="table table-hover dt-responsive" cellspacing="0" width="100%">--}}
                                                    <thead>
                                                    <tr>
                                                    <tr>
                                                        <th width="20%">{{ __('Product ID#') }}</th>
{{--                                                        <th>{{ __('Shop Name') }}</th>--}}
                                                        <th>{{ __('Vendor Status') }}</th>
                                                        <th width="20%">{{ __('Product Title') }}</th>
                                                        <th width="20%">{{ __('Details') }}</th>
                                                        <th>{{ __('Total Price') }}</th>
                                                    </tr>
                                                    </tr>
                                                    </thead>
                                                    <tbody>


                                                    @foreach($groups as $key1 => $product)
                                                        <tr>

                                                            <td><input type="hidden" value="{{$key1}}">{{\App\Models\Product::find($product['item']['id'])->sku}}</td>

{{--                                                            <td>--}}
{{--                                                                @if($product['item']['user_id'] != 0)--}}
{{--                                                                    @php--}}
{{--                                                                        $user = App\Models\User::find($product['item']['user_id']);--}}
{{--                                                                    @endphp--}}
{{--                                                                    @if(isset($user))--}}
{{--                                                                        <a target="_blank" href="{{route('admin-vendor-show',$user->id)}}">{{$user->shop_name}}</a>--}}
{{--                                                                    @else--}}
{{--                                                                        {{ __('Vendor Removed') }}--}}
{{--                                                                    @endif--}}
{{--                                                                @else--}}
{{--                                                                    <a  href="javascript:;">{{ App\Models\Admin::find(1)->shop_name }}</a>--}}
{{--                                                                @endif--}}

{{--                                                            </td>--}}
                                                            <td style="overflow: initial">
                                                                @if($product['item']['user_id'] != 0)
                                                                    @php
                                                                        $user = App\Models\VendorOrder::where('order_id','=',$order->id)->where('user_id','=',$product['item']['user_id'])->first();
                                                                        $statuses = ['pending', 'processing', 'on delivery', 'completed', 'declined'];


                                                                    @endphp

                                                                    {{--                                                                    @if( $product['status'] == 'completed')--}}
                                                                    {{--                                                                        <span  class="badge badge-success">{{ __('Completed') }}</span>--}}
                                                                    {{--                                                                    @else--}}
{{--@dd($order->created_at > \Carbon\Carbon::now(config('app.timezone_now'))->addMinutes(-30))--}}
                                                                    <select @if(  in_array($product['status'], ['completed', 'user_declined', 'declined'])
                                                                    || ($order->created_at > \Carbon\Carbon::now(config('app.timezone_now'))->addMinutes(-30))
                                                                    || ($product['status'] == 'pending'))  @endif data-order-id="{{$order->id}}" data-order-item-id="{{$key1}}" class="mt-3 vendor-order-item-status order-item-status" name="vendor-order-item-status" id="vendor-order-item-status">
{{--                                                                        @foreach($statuses as $val)--}}
{{--                                                                            <option @if($product['status'] == $val) selected @endif value="{{$val}}">{{ucwords($val)}}</option>--}}
{{--                                                                        @endforeach--}}

                                                                            <option disabled value="pending" {{ $product['status'] == "pending" ? "selected":"" }}>{{ __('Pending') }}</option>
                                                                            <option {{in_array($product['status'], ['completed', 'user_declined', 'declined']) ? 'disabled' : ''}} value="processing" {{ $product['status'] == "processing" ? "selected":"" }}>{{ __('Processing') }}</option>
                                                                            <option {{in_array($product['status'], ['completed', 'user_declined', 'declined']) ? 'disabled' : ''}} value="on delivery" {{ $product['status'] == "on delivery" ? "selected":"" }}>@if($order->shipping == 'pickup') {{__('Ready for pick up')}} @else {{ __('On Delivery') }} @endif</option>
                                                                            <option {{in_array($product['status'], ['completed', 'user_declined', 'declined']) ? 'disabled' : ''}} value="completed" {{ $product['status'] == "completed" ? "selected":"" }}>{{ __('Completed') }}</option>
                                                                            <option disabled value="declined" {{ $product['status'] == "declined" ? "selected":"" }}>{{ __('Declined') }}</option>
                                                                            <option disabled value="user_declined" {{ $product['status'] == "user_declined" ? "selected":"" }}>{{ __('User Declined') }}</option>
                                                                    </select>

                                                                    {{--                                                                        @if($user->status == 'pending')--}}
                                                                    {{--                                                                            <span class="badge badge-warning">{{ucwords($user->status)}}</span>--}}
                                                                    {{--                                                                        @elseif($user->status == 'processing')--}}
                                                                    {{--                                                                            <span class="badge badge-info">{{ucwords($user->status)}}</span>--}}
                                                                    {{--                                                                        @elseif($user->status == 'on delivery')--}}
                                                                    {{--                                                                            <span class="badge badge-primary">{{ucwords($user->status)}}</span>--}}
                                                                    {{--                                                                        @elseif($user->status == 'completed')--}}
                                                                    {{--                                                                            <span class="badge badge-success">{{ucwords($user->status)}}</span>--}}
                                                                    {{--                                                                        @elseif($user->status == 'declined')--}}
                                                                    {{--                                                                            <span class="badge badge-danger">{{ucwords($user->status)}}</span>--}}
                                                                    {{--                                                                        @endif--}}
                                                                    {{--                                                                    @endif--}}

                                                                @endif
                                                            </td>


                                                            <td>
                                                                <input type="hidden" value="{{ $product['license'] }}">

                                                                @if($product['item']['user_id'] != 0)
                                                                    @php
                                                                        $user = App\Models\User::find($product['item']['user_id']);
                                                                    @endphp
                                                                    @if(isset($user))
                                                                        <a class="text-dots" target="_blank" href="{{ route('front.product', $product['item']['slug']) }}">{{mb_strlen($product['item']['name'],'utf-8') > 30 ? mb_substr($product['item']['name'],0,30,'utf-8').'...' : $product['item']['name']}}</a>
                                                                    @else
                                                                        <a class="text-dots" target="_blank" href="{{ route('front.product', $product['item']['slug']) }}">{{mb_strlen($product['item']['name'],'utf-8') > 30 ? mb_substr($product['item']['name'],0,30,'utf-8').'...' : $product['item']['name']}}</a>
                                                                    @endif
                                                                @else

                                                                    <a class="text-dots" target="_blank" href="{{ route('front.product', $product['item']['slug']) }}">{{mb_strlen($product['item']['name'],'utf-8') > 30 ? mb_substr($product['item']['name'],0,30,'utf-8').'...' : $product['item']['name']}}</a>

                                                                @endif


                                                                @if($product['license'] != '')
                                                                    <a href="javascript:;" data-toggle="modal" data-target="#confirm-delete" class="btn btn-info product-btn license" style="padding: 5px 12px;"><i class="fa fa-eye"></i> {{ __('View License') }}</a>
                                                                @endif

                                                                @if($product['affilate_user'] != 0)
                                                                    <p>
                                                                        {{ __('Referral User') }} : {{ \App\Models\User::find($product['affilate_user'])->name }}
                                                                    </p>
                                                                @endif

                                                            </td>
                                                            <td>
                                                                @if($product['size'])
                                                                    <p>{{ __('Size') }} : {{str_replace('-',' ',$product['size'])}}</p>
                                                                @endif
                                                                    {{ __('Price') }} : {{ \PriceHelper::showCurrencyPrice(($product['item_price'] ) * $order->currency_value) }}
                                                                </p>
                                                                <p>{{ __('Qty') }} :  @if($product['item']['measure'] == "100 Gram") {{100*($product['qty']) }} {{__('Gram')}} @else {{($product['qty']) }}  {{__('Piece')}}  @endif</p>
                                                                @if(!empty($product['keys']))

                                                                    @foreach( array_combine(explode(',', $product['keys']), explode(',', $product['values']))  as $key => $value)
                                                                        <p>

                                                                            {{ ucwords(str_replace('_', ' ', $key))  }} : {{ $value }}

                                                                        </p>
                                                                    @endforeach

                                                                @endif

                                                            </td>

                                                            <td> {{ \PriceHelper::showCurrencyPrice($product['price'] * $order->currency_value)  }} <small>{{ $product['discount'] == 0 ? '' : '('.$product['discount'].'% '.__('Off').')' }}</small></td>

                                                            @php
                                                            $sum+= $product['price'] * $order->currency_value
                                                            @endphp


                                                        </tr>


                                                    @endforeach

                                                    </tbody>

                                                </table>
                                                <div class="product-ordered-total">

                                                <div class="d-flex price-part">
                                                <span class="text-item">{{ __("price") }}</span>
                                                 <span class="value-item">{{ \PriceHelper::showCurrencyPrice($sum)  }}</span>
                                                </div>
                                                    @if($order->shipping == "shipto")
                                                    <div class="shipping-part"> <span class="text-item">{{ __("shipping") }}</span><span class="value-item">{{ \PriceHelper::showCurrencyPrice((json_decode($order['cart'], true)['check_mkad'] == 0?1000:1500))  }}</span> </div>
                                                    <div class="d-flex total-part"> <span class="total-text-item"> {{ __('total') }} </span> <span class="total-value">{{ \PriceHelper::showCurrencyPrice($sum + (json_decode($order['cart'], true)['check_mkad'] == 0?1000:1500))  }} </span> </div>
                                                    @else
                                                    <div class="d-flex total-part"> <span class="total-text-item"> {{ __('total') }} </span> <span class="total-value">{{ \PriceHelper::showCurrencyPrice($sum) }}</span> </div>
                                                    @endif
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                @endforeach
{{--                                <div class="col-lg-12 text-center mt-2">--}}
{{--                                    <a class="btn sendEmail send" href="javascript:;" class="send" data-email="{{ $order->customer_email }}" data-toggle="modal" data-target="#vendorform">--}}
{{--                                        <i class="fa fa-send"></i> {{ __('Send Email') }}--}}
{{--                                    </a>--}}
{{--                                </div>--}}
                            </div>
                        </div>
                    </div>
                    <!-- Main Content Area End -->
                </div>
            </div>


    </div>

{{-- LICENSE MODAL --}}

        <div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header d-block text-center">
                    <h4 class="modal-title d-inline-block">{{ __('License Key') }}</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                </div>

                <div class="modal-body">
                    <p class="text-center">{{ __('The Licenes Key is') }} :  <span id="key"></span> <a href="javascript:;" id="license-edit">{{ __('Edit License') }}</a><a href="javascript:;" id="license-cancel" class="showbox">{{ __('Cancel') }}</a></p>
                    <form method="POST" action="{{route('vendor-order-license',$order->order_number)}}" id="edit-license" style="display: none;">
                        {{csrf_field()}}
                        <input type="hidden" name="license_key" id="license-key" value="">
                        <div class="form-group text-center">
                    <input type="text" name="license" placeholder="{{ __('Enter New License Key') }}" style="width: 40%; border: none;" required="">
                    <input type="submit" name="submit" value="{{ __('Save License') }}" class="btn btn-primary" style="border-radius: 0; padding: 2px; margin-bottom: 2px;">
                        </div>
                    </form>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">{{ __('Close') }}</button>
                </div>
            </div>
        </div>
    </div>


{{-- LICENSE MODAL ENDS --}}

{{-- MESSAGE MODAL --}}
<div class="sub-categori">
    <div class="modal" id="vendorform" tabindex="-1" role="dialog" aria-labelledby="vendorformLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="vendorformLabel">{{ __('Send Email') }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                </div>
            <div class="modal-body">
                <div class="container-fluid p-0">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="contact-form">
                                <form id="emailreply">
                                    {{csrf_field()}}
                                    <ul>
                                        <li>
                                            <input type="email" class="input-field eml-val" id="eml" name="to" placeholder="{{ __('Email') }} *" value="" required="">
                                        </li>
                                        <li>
                                            <input type="text" class="input-field" id="subj" name="subject" placeholder="{{ __('Subject') }} *" required="">
                                        </li>
                                        <li>
                                            <textarea class="input-field textarea" name="message" id="msg" placeholder="{{ __('Your Message') }} *" required=""></textarea>
                                        </li>
                                    </ul>
                                    <button class="submit-btn" id="emlsub" type="submit">{{ __('Send Email') }}</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
</div>

{{-- MESSAGE MODAL ENDS --}}




@endsection


@section('scripts')

<script type="text/javascript">

(function($) {
		"use strict";

$('#example2').dataTable( {
  "ordering": false,
      'lengthChange': false,
      'searching'   : false,
      'ordering'    : false,
      'info'        : false,
      'autoWidth'   : false,
      'responsive'  : true
} );

})(jQuery);

</script>

    <script type="text/javascript">

(function($) {
		"use strict";

        $(document).on('click','#license' , function(e){
            var id = $(this).parent().find('input[type=hidden]').val();
            var key = $(this).parent().parent().find('input[type=hidden]').val();
            $('#key').html(id);
            $('#license-key').val(key);
    });
        $(document).on('click','#license-edit' , function(e){
            $(this).hide();
            $('#edit-license').show();
            $('#license-cancel').show();
        });
        $(document).on('click','#license-cancel' , function(e){
            $(this).hide();
            $('#edit-license').hide();
            $('#license-edit').show();
        });

        @if(Session::has('license'))

        $.notify('{{  Session::get('license')  }}','success');

        @endif

})(jQuery);


$(document).on('change', '.vendor-order-item-status' ,function() {
    // console.log( $(this).attr("data-vendor-order"))
    console.log($(this).attr("data-order-id"), $(this).attr("data-order-item-id"))

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        url:"{{ route('vendor-order-items-status-update') }}",
        method:"POST",
        data:{
            order_id: $(this).attr("data-order-id"),
            item_id: $(this).attr("data-order-item-id"),
            status : this.value

        },

        success:function(data)
        {
            location.reload();


        }

    });
});

    </script>

@endsection
