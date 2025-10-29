@extends('layouts.admin')

@section('styles')

<style type="text/css">
    .order-table-wrap table#example2 {
    width: 1504px;
    margin:0 12px;

}



</style>

@endsection


@section('content')
    <div class="content-area order-details admin">
                        <div class="mr-breadcrumb">
                            <div class="row">
                                <div class="col-lg-12">
                                        <h4 class="heading">{{ __('Order Details') }} <a class="add-btn" href="javascript:history.back();"><img src="{{ asset('assets/images/orders/details_back_icon.svg') }}" alt="Back icon" class="detail-back-icon"> {{ __('Back') }}</a></h4>
                                        <ul class="links">
                                            <li>
                                                <a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }} </a>
                                            </li>
                                            <li>
                                                <a href="javascript:;">{{ __('Orders') }}</a>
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
                            @include('alerts.form-success')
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
                                                    <td width="10%"><img src="{{ asset('assets/images/orders/details_vertical_dots.svg') }}" alt="Dots icon" class="details-vertical-dots"></td>
                                                    <td class="45%" width="45%">{{$order->order_number}}</td>
                                                </tr>
                                                <tr>
                                                    <th width="45%">{{ __('Total Product') }}</th>
                                                    <td width="10%"><img src="{{ asset('assets/images/orders/details_vertical_dots.svg') }}" alt="Dots icon" class="details-vertical-dots"></td>
                                                    <td width="45%">{{count(json_decode($order->cart, true)['items'])}}</td>
                                                </tr>
                                                {{-- @if($order->shipping_title != null)
                                                    <tr>
                                                        <th width="45%">{{ __('Shipping Method') }}</th>
                                                        <td width="10%"><img src="{{ asset('assets/images/orders/details_vertical_dots.svg') }}" alt="Dots icon" class="details-vertical-dots"></td>
                                                        <td width="45%">{{ $order->shipping_title }}</td>
                                                    </tr>
                                                @endif --}}

                                                @php
                                                    $ord_c = json_decode($order['cart'], true);
                                                        if ($order['shipping'] == 'shipto'){

                                                        if (isset($ord_c) ) {
                                                            foreach ($ord_c as $key => $item) {
                                                                if (isset($item['date']))
                                                                    $cart_items_group_by_date[$item['date']][$key] = $item;
                                                            }
                                                            ksort($cart_items_group_by_date, SORT_NUMERIC);
                                                        }
                                                        $delivery = count($cart_items_group_by_date)* ($ord_c['check_mkad'] == 0?700:1500);


                                                    }else{
                                                        $delivery = 0;
                                                    }
                                                @endphp

                                                @if($order->shipping_cost != 0)

                                                <tr>
                                                    <th width="45%">{{ __('Shipping Cost') }}</th>
                                                    <td width="10%"><img src="{{ asset('assets/images/orders/details_vertical_dots.svg') }}" alt="Dots icon" class="details-vertical-dots"></td>
{{--                                                    <td width="45%">{{ \PriceHelper::showOrderCurrencyPrice($order->shipping_cost,$order->currency_sign) }}</td>--}}
                                                    <td width="45%">{{ \PriceHelper::showOrderCurrencyPrice(($ord_c['totalPrice']+$delivery),$order->currency_sign) }}</td>
                                                </tr>
                                                @endif

                                                {{-- @if($order->tax != 0)
                                                <tr>
                                                    <th width="45%">{{ __('Tax :') }}</th>
                                                    <td width="10%"><img src="{{ asset('assets/images/orders/details_vertical_dots.svg') }}" alt="Dots icon" class="details-vertical-dots"></td>
                                                    <td width="45%"> {{ \PriceHelper::showOrderCurrencyPrice((($order->tax) / $order->currency_value),$order->currency_sign) }}</td>
                                                </tr>
                                                @endif --}}

                                                {{-- @if($order->packing_title != null)
                                                    <tr>
                                                        <th width="45%">{{ __('Packaging Method') }}</th>
                                                        <td width="10%"><img src="{{ asset('assets/images/orders/details_vertical_dots.svg') }}" alt="Dots icon" class="details-vertical-dots"></td>
                                                        <td width="45%">{{ $order->packing_title }}</td>
                                                    </tr>
                                                @endif --}}

                                                @if($order->packing_cost != 0)

                                                <tr>
                                                    <th width="45%">{{ __('Packaging Cost') }}</th>
                                                    <td width="10%"><img src="{{ asset('assets/images/orders/details_vertical_dots.svg') }}" alt="Dots icon" class="details-vertical-dots"></td>
                                                    <td width="45%">{{ \PriceHelper::showOrderCurrencyPrice($order->packing_cost,$order->currency_sign) }}</td>
                                                </tr>

                                                @endif


                                                @if($order->wallet_price != 0)
                                                <tr>
                                                    <th width="45%">{{ __('Paid From Wallet') }}</th>
                                                    <td width="10%"><img src="{{ asset('assets/images/orders/details_vertical_dots.svg') }}" alt="Dots icon" class="details-vertical-dots"></td>
                                                    <td width="45%">{{ \PriceHelper::showOrderCurrencyPrice(($order->wallet_price  * $order->currency_value),$order->currency_sign) }}</td>
                                                </tr>

                                                    @if($order->method != "Wallet")
                                                    <tr>
                                                        <th width="45%">{{$order->method}}</th>
                                                        <td width="10%"><img src="{{ asset('assets/images/orders/details_vertical_dots.svg') }}" alt="Dots icon" class="details-vertical-dots"></td>
                                                        <td width="45%">{{ \PriceHelper::showOrderCurrencyPrice(($order->pay_amount  * $order->currency_value),$order->currency_sign) }}</td>
                                                    </tr>
                                                    @endif

                                                @endif

                                                <tr>
                                                    <th width="45%">{{ __('Total Cost') }}</th>
                                                    <td width="10%"><img src="{{ asset('assets/images/orders/details_vertical_dots.svg') }}" alt="Dots icon" class="details-vertical-dots"></td>
{{--                                                    <td width="45%">{{ \PriceHelper::showOrderCurrencyPrice(((($order->pay_amount + $order->wallet_price)  * $order->currency_value)),$order->currency_sign) }}</td>--}}
                                                    <td class="ttt" width="45%">{{ \PriceHelper::showOrderCurrencyPrice((json_decode($order->cart, true)['totalPrice']),$order->currency_sign) }}</td>
                                                </tr>
                                                <tr>
                                                    <th width="45%">{{ __('Ordered Date') }}</th>
                                                    <td width="10%"><img src="{{ asset('assets/images/orders/details_vertical_dots.svg') }}" alt="Dots icon" class="details-vertical-dots"></td>
                                                    <td width="45%">{{date('d-M-Y H:i:s a',strtotime($order->created_at))}}</td>
                                                </tr>
                                                <tr>
                                                    <th width="45%">{{ __('Payment Method') }}</th>
                                                    <td width="10%"><img src="{{ asset('assets/images/orders/details_vertical_dots.svg') }}" alt="Dots icon" class="details-vertical-dots"></td>
                                                    <td width="45%">{{$order->method}}</td>
                                                </tr>

                                                @if($order->method != "Cash On Delivery" && $order->method != "Wallet")
                                                {{-- @if($order->method=="Stripe")
                                                <tr>
                                                    <th width="45%">{{$order->method}} {{ __('Charge ID') }}</th>
                                                    <td width="10%"><img src="{{ asset('assets/images/orders/details_vertical_dots.svg') }}" alt="Dots icon" class="details-vertical-dots"></td>
                                                    <td width="45%">{{$order->charge_id}}</td>
                                                </tr>
                                                @endif --}}
                                                @endif
                                                    {{-- @if($order->payment_status == 'Pending')
                                                        <span class='badge badge-danger'>{{__('Unpaid')}}</span>
                                                    @else
                                                        <span class='badge badge-success'>{{__('Paid')}}</span>
                                                    @endif --}}
                                                    @if($order->payment_status == 'Completed')
                                                    <tr>
                                                        <th width="45%">{{ __('Payment Status') }}</th>
                                                        <td width="10%"><img src="{{ asset('assets/images/orders/details_vertical_dots.svg') }}" alt="Dots icon" class="details-vertical-dots"></td>
                                                        <td width="45%"> <span class='badge badge-success'>{{__($order->payment_status)}}</span></td>
                                                    </tr>
                                                    @endif
                                                    @if($order->payment_status == 'Pending')
                                                    <tr>
                                                        <th width="45%">{{ __('Payment Status') }}</th>
                                                        <td width="10%"><img src="{{ asset('assets/images/orders/details_vertical_dots.svg') }}" alt="Dots icon" class="details-vertical-dots"></td>
                                                        <td width="45%"> <span class='badge badge-danger'>{{__($order->payment_status)}}</span></td>
                                                    </tr>
                                                    @endif

                                                @if($order->shipping == "shipto")
                                                    <tr>
                                                        <th width="45%">{{ __('Name') }}</th>
                                                        <th width="10%"><img src="/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></th>
{{--                                                        <td width="45%">{{$order->customer_name}}</td>--}}
                                                        <td width="45%">{{\App\Models\User::find($order->user_id)->name}}</td>
                                                    </tr>
                                                    <tr>
                                                        <th width="45%">{{ __('Email') }}</th>
                                                        <th width="10%"><img src="/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></th>
                                                        <td width="45%">{{$order->customer_email}}</td>
                                                    </tr>
                                                    <tr>
                                                        <th width="45%">{{ __('Type') }}</th>
                                                        <th width="10%"><img src="/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></th>
                                                        <td width="45%">{{__('Shipping')}}</td>
                                                    </tr>
                                                @else
                                                    <tr>
                                                        <th width="45%">{{ __('Type') }}</th>
                                                        <th width="10%"><img src="/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></th>
                                                        <td width="45%">{{__('Pickup')}}</td>
                                                    </tr>
                                                    <tr>
                                                        <th width="45%">{{ __('Name_pickup') }}</th>
                                                        <th width="10%"><img src="/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></th>
                                                        <td width="45%">{{$order->shipping_name}}</td>
                                                    </tr>
                                                    <tr>
                                                        <th width="45%">{{ __('Phone_pickup') }}</th>
                                                        <th width="10%"><img src="/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></th>
                                                        <td width="45%">{{$order->shipping_phone}}</td>
                                                    </tr>
                                                @endif



                                                {{-- @if(!empty($order->order_note))
                                                    <th width="45%">{{ __('Order Note') }}</th>
                                                    <th width="10%"><img src="/assets/images/orders/details_vertical_dots.svg" alt="Dots icon" class="details-vertical-dots"></th>
                                                    <td width="45%">{{$order->order_note}}</td>
                                                @endif --}}


                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="footer-area">
                                            <a href="{{ route('admin-order-invoice',$order->id) }}" class="mybtn1"><i class="fas fa-eye"></i> {{ __('View Invoice') }}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 order-details-shipping">
                                    <div class="special-box">

                                        @if($order->shipping == "shipto")
                                          {{-- @include('admin.order.includes.shipping_address') --}}
                                        <div class="heading-area">
                                            <h4 class="title">
                                                {{ __('Shipping Details') }}
                                                <a class="f15" href="javascript:;" data-toggle="modal" data-target="#shipping-details-edit"><img src="{{ asset('assets/images/orders/edit_sign.svg') }}" alt="Edit icon" class="edit-sign-icon"></a>
                                            </h4>
                                        </div>
                                        <div class="table-responsive-sm">
                                            <div class="table shipping-details">
                                                <div>
                                                    <div>
                                                        <span>{{ __('Name') }} :</span>
                                                        <span>{{$order->shipping_name?$order->shipping_name:$order->customer_name}}</span>
                                                    </div>
                                                    <div>
                                                        <span>{{ __('Email') }} :</span>
                                                        <span>{{$order->shipping_email}}</span>
                                                    </div>
                                                    <div>
                                                        <span>{{ __('Phone') }} :</span>
                                                        <span>{{$order->shipping_phone}}</span>
                                                    </div>
                                                    <div>
                                                        <span>{{ __('Address') }} :</span>
                                                        <span>{{$order->shipping_address?$order->shipping_address:$order->customer_address}}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @else
                                            @include('admin.order.includes.about_client')
                                        @endif
                                    </div>
                                    <div class="special-box comments">
{{--                                        <div class="table-responsive-sm">--}}
{{--                                            <table class="table">--}}
{{--                                                <tbody>--}}
{{--                                                        @if(!empty($order->order_note))--}}
{{--                                                            <tr>--}}
{{--                                                                <th width="45%">{{ __('Order Note') }}</th>--}}
{{--                                                                <th width="10%">:</th>--}}
{{--                                                                <td width="45%">{{$order->order_note}}</td>--}}
{{--                                                            </tr>--}}
{{--                                                        @endif--}}
{{--                                                </tbody>--}}
{{--                                            </table>--}}
{{--                                        </div>--}}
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

{{--                                @if($order->dp == 0)--}}
{{--                                <div class="col-lg-6">--}}
{{--                                    <div class="special-box">--}}
{{--                                        <div class="heading-area">--}}
{{--                                            <h4 class="title">--}}
{{--                                            {{ __('Shipping Details') }}--}}
{{--                                            <a class="f15" href="javascript:;" data-toggle="modal" data-target="#shipping-details-edit"><i class="fas fa-edit"></i>{{ __("Edit") }}</a>--}}
{{--                                            </h4>--}}
{{--                                        </div>--}}
{{--                                        <div class="table-responsive-sm">--}}
{{--                                            <table class="table">--}}
{{--                                                <tbody>--}}
{{--                            @if($order->shipping == "pickup")--}}
{{--                        <tr>--}}
{{--                                    <th width="45%"><strong>{{ __('Pickup Location') }}:</strong></th>--}}
{{--                                    <th width="10%">:</th>--}}
{{--                                    <td width="45%">{{$order->pickup_location}}</td>--}}
{{--                                </tr>--}}
{{--                            @else--}}
{{--                                <tr>--}}
{{--                                    <th width="45%"><strong>{{ __('Name') }}:</strong></th>--}}
{{--                                    <th width="10%">:</th>--}}
{{--                <td>{{$order->shipping_name == null ? $order->customer_name : $order->shipping_name}}</td>--}}
{{--                                </tr>--}}
{{--                                <tr>--}}
{{--                                    <th width="45%"><strong>{{ __('Email') }}:</strong></th>--}}
{{--                                    <th width="10%">:</th>--}}
{{--                <td width="45%">{{$order->shipping_email == null ? $order->customer_email : $order->shipping_email}}</td>--}}
{{--                                </tr>--}}
{{--                                <tr>--}}
{{--                                    <th width="45%"><strong>{{ __('Phone') }}:</strong></th>--}}
{{--                                    <th width="10%">:</th>--}}
{{--                <td width="45%">{{$order->shipping_phone == null ? $order->customer_phone : $order->shipping_phone}}</td>--}}
{{--                                </tr>--}}
{{--                                <tr>--}}
{{--                                    <th width="45%"><strong>{{ __('Address') }}:</strong></th>--}}
{{--                                    <th width="10%">:</th>--}}
{{--                <td width="45%">{{$order->shipping_address == null ? $order->customer_address : $order->shipping_address}}</td>--}}
{{--                                </tr>--}}
{{--                                <tr>--}}
{{--                                    <th width="45%"><strong>{{ __('Country') }}:</strong></th>--}}
{{--                                    <th width="10%">:</th>--}}
{{--                <td width="45%">{{$order->shipping_country == null ? $order->customer_country : $order->shipping_country}}</td>--}}
{{--                                </tr>--}}


{{--                                <tr>--}}
{{--                                    <th width="45%">{{ __('State') }}</th>--}}
{{--                                    <th width="10%">:</th>--}}
{{--                                    <td width="45%">{{$order->shipping_state == null ?  $order->customer_state: $order->shipping_state }}</td>--}}
{{--                                </tr>--}}



{{--                                <tr>--}}
{{--                                    <th width="45%"><strong>{{ __('City') }}:</strong></th>--}}
{{--                                    <th width="10%">:</th>--}}
{{--                <td width="45%">{{$order->shipping_city == null ? $order->customer_city : $order->shipping_city}}</td>--}}
{{--                                </tr>--}}
{{--                                <tr>--}}
{{--                                    <th width="45%"><strong>{{ __('Postal Code') }}:</strong></th>--}}
{{--                                    <th width="10%">:</th>--}}
{{--                <td width="45%">{{$order->shipping_zip == null ? $order->customer_zip : $order->shipping_zip}}</td>--}}
{{--                                </tr>--}}


{{--                                @endif--}}
{{--                                                </tbody>--}}
{{--                                            </table>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                @endif--}}
                            </div>



                            <div class="row">
                                @foreach($cart_items_group_by_date as $date => $groups )
                                    @php
                                        $sum = 0;
                                    @endphp
                                    <div class="col-lg-12 order-details-table">
                                        <div class="mr-table products-ordered">
                                            <h4 class="title">
                                                {{ __('Products Ordered') }} {{explode( ' ', $date)[0]}} {{ __('From') }} {{explode('-',explode( ' ', $date)[1])[0]}} {{ __('To') }} {{explode('-',explode( ' ', $date)[1])[1]}}

                                                @if(!in_array($order->status, ['declined', 'user_declined', 'completed']) )
                                                <a class="f15" href="javascript:;" data-date="{{$date}}" data-toggle="modal" class="add-btn-small pl-2" data-target="#add-product">
                                                    <img src="{{ asset('assets/images/orders/plus_sign.svg') }}" alt="Plus icon" class="plus-sign-icon">{{ __("Add Product") }}
                                                </a>
                                                @endif

                                            </h4>
                                            <div class="table-responsive">
                                                <table class="products-ordered table table-hover dt-responsive dataTable no-footer dtr-inline details-thead-table" width="100%">
                                                    <thead>
                                                        <tr>
                                                            <th width="15%" class="product-id">{{ __('Product ID') }}</th>
                                                            <th width="15%" class="shop-name">{{ __('Shop Name') }}</th>
                                                            <th class="vendor-status">{{ __('Vendor Status') }}</th>
                                                            <th width="15%" class="product-title">{{ __('Product Title') }}</th>
                                                            <th width="15%" class="details">{{ __('Details') }}</th>
                                                            <th class="total-price">{{ __('Total Price') }}</th>
                                                            <th class="action"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($groups as $key1 => $product)
                                                        <tr>

                                                            <td class="product-id"><input type="hidden" value="{{$key1}}">{{$product['item']['sku']}}</td>

                                                            <td class="shop-name">
                                                                @if($product['item']['user_id'] != 0)
                                                                    @php
                                                                        $user = App\Models\User::find($product['item']['user_id']);
                                                                    @endphp
                                                                    @if(isset($user))
                                                                        <a target="_blank" href="{{route('admin-vendor-show',$user->id)}}">{{$user->shop_name}}</a>
                                                                    @else
                                                                        {{ __('Vendor Removed') }}
                                                                    @endif
                                                                @else
                                                                    <a  href="javascript:;">{{ App\Models\Admin::find(1)->shop_name }}</a>
                                                                @endif

                                                            </td>
                                                            <td class="vendor-status">
                                                                @if($product['item']['user_id'] != 0)
                                                                    @php
                                                                        $user = App\Models\VendorOrder::where('order_id','=',$order->id)->where('user_id','=',$product['item']['user_id'])->first();
                                                                        $statuses = ['pending', 'processing', 'on delivery', 'completed', 'declined'];


                                                                    @endphp

                                                        {{--                                                                    @if( $product['status'] == 'completed')--}}
                                                        {{--                                                                        <span  class="badge badge-success">{{ __('Completed') }}</span>--}}
                                                        {{--                                                                    @else--}}

                                                                        <select @if(  $order['status'] == 'pending' ) disabled @endif data-order-id="{{$order->id}}" data-order-item-id="{{$key1}}" class="order-item-status" name="order-item-status" id="order-item-status">
                                                                            <option value="pending"  {{ $product['status'] == "pending" ? "selected":"" }}>{{ __('Pending') }}</option>
                                                                            <option value="processing" {{ $product['status'] == "processing" ? "selected":"" }}>{{ __('Processing') }}</option>
                                                                            <option value="on delivery" {{ $product['status'] == "on delivery" ? "selected":"" }}>@if($order->shipping == 'pickup') Ready for pick up @else {{ __('On Delivery') }} @endif</option>
                                                                            <option value="completed" {{ $product['status'] == "completed" ? "selected":"" }}>{{ __('Completed') }}</option>
                                                                            <option value="declined" {{ $product['status'] == "declined" ? "selected":"" }}>{{ __('Declined') }}</option>
                                                                            <option value="user_declined" {{ $product['status'] == "user_declined" ? "selected":"" }}>{{ __('User Declined') }}</option>




{{--                                                                            @foreach($statuses as $val)--}}
{{--                                                                                <option @if($product['status'] == $val) selected @endif value="{{$val}}">{{ucwords($val)}}</option>--}}
{{--                                                                            @endforeach--}}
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
                                                            <td class="product-title" >
                                                                <input type="hidden" value="{{ $product['license'] }}">

                                                                @if($product['item']['user_id'] != 0)
                                                                    @php
                                                                        $user = App\Models\User::find($product['item']['user_id']);
                                                                    @endphp
                                                                    @if(isset($user))
                                                                        <a class="text-dots" target="_blank" href="{{ route('front.product', $product['item']['slug']) }}">{{mb_strlen($product['item']['name'],'utf-8') > 29 ? mb_substr($product['item']['name'],0,29,'utf-8').'...' : $product['item']['name']}}</a>
                                                                    @else
                                                                        <a class="text-dots" target="_blank" href="{{ route('front.product', $product['item']['slug']) }}">{{mb_strlen($product['item']['name'],'utf-8') > 29 ? mb_substr($product['item']['name'],0,29,'utf-8').'...' : $product['item']['name']}}</a>
                                                                    @endif
                                                                @else

                                                                    <a class="text-dots" target="_blank" href="{{ route('front.product', $product['item']['slug']) }}">{{mb_strlen($product['item']['name'],'utf-8') > 29 ? mb_substr($product['item']['name'],0,29,'utf-8').'...' : $product['item']['name']}}</a>

                                                                @endif


                                                                @if($product['license'] != '')
                                                                    <a href="javascript:;" data-toggle="modal" data-target="#confirm-delete" class="btn btn-info product-btn license" style="padding: 5px 12px;"><i class="fa fa-eye"></i> {{ __('View License') }}</a>
                                                                @endif

                                                                @if($product['affilate_user'] != 0)
                                                                    <p>
                                                                        <strong>{{ __('Referral User') }} :</strong> {{ \App\Models\User::find($product['affilate_user'])->name }}
                                                                    </p>
                                                                @endif

                                                            </td>
                                                            <td class="details">
                                                                @if($product['size'])
                                                                    <p>
                                                                        <strong>{{ __('Size') }} :</strong> {{str_replace('-',' ',$product['size'])}}
                                                                    </p>
                                                                @endif
                                                                @if($product['color'])
                                                                    <p>
                                                                        <strong>{{ __('color') }} :</strong> <span
                                                                            style="width: 20px; height: 20px; display: inline-block; vertical-align: middle; border-radius: 50%; background: #{{$product['color']}};"></span>
                                                                    </p>
                                                                @endif
                                                                <!-- <p>
                                                                    <strong>{{ __('Price') }} :</strong> {{ \PriceHelper::showCurrencyPrice(($product['item_price'] ) * $order->currency_value) }}
                                                                </p> -->
                                                                <p>
                                                                    <strong>{{ __('Qty') }} :</strong>  @if($product['item']['measure'] == "100 Gram") {{100*($product['qty']) }} Gram @else {{($product['qty']) }}  {{__('Piece')}}  @endif
                                                                </p>
                                                                @if(!empty($product['keys']))

                                                                    @foreach( array_combine(explode(',', $product['keys']), explode(',', $product['values']))  as $key => $value)
                                                                        <p>

                                                                            <b>{{ ucwords(str_replace('_', ' ', $key))  }} : </b> {{ $value }}

                                                                        </p>
                                                                    @endforeach

                                                                @endif

                                                            </td>
                                                            <td class="total-price"> {{ \PriceHelper::showCurrencyPrice($product['price'] * $order->currency_value)  }} <small>{{ $product['discount'] == 0 ? '' : '('.$product['discount'].'% '.__('Off').')' }}</small></td>
                                                            <td class="action">
                                                                <div class="action-list">
{{--                                                                    @if($order->created_at < Carbon\Carbon::now(config('app.timezone_now'))->addMinutes(-30) )--}}
                                                                    @if(!in_array($product['status'], ['declined', 'user_declined', 'completed']) )
                                                                    <a class="add-btn edit-product" data-href="{{ route('admin-order-product-edit',[$key1, $product['item']['id'],$order->id]) }}" data-toggle="modal" data-target="#edit-product-modal">
                                                                    <img src="{{ asset('assets/images/orders/edit_white_sign.svg') }}" alt="Edit icon" class="edit-sign-icon"> {{ __("Edit") }}
                                                                    </a>
                                                                    @endif

                                                                    <a class="add-btn delete-product" data-href="{{ route('admin-order-product-delete',[$key1,$order->id]) }}" data-toggle="modal" data-target="#delete-product-modal">
                                                                        <i class="fas fa-trash"></i>
                                                                    </a>

                                                                </div>

                                                            </td>

                                                        </tr>
                                                        @php
                                                            $sum+= $product['price'] * $order->currency_value
                                                        @endphp
                                                        @endforeach
                                                        </tbody>
                                                </table>
                                                <div class="product-ordered-total">
                                                    <div class="d-flex price-part"> <span class="text-item"> цена </span> <span class="value-item"> {{ \PriceHelper::showCurrencyPrice($sum)  }} </span> </div>

                                                    @if($order->shipping == "shipto")
                                                    <div class="shipping-part"> <span class="text-item">Доставка</span><span class="value-item"> {{ \PriceHelper::showCurrencyPrice((json_decode($order['cart'], true)['check_mkad'] == 0?700:1500))  }}</span> </div>

                                                    <div class="d-flex total-part"> <span class="total-text-item"> {{ __('total') }} </span> <span class="total-value">{{ \PriceHelper::showCurrencyPrice($sum + (json_decode($order['cart'], true)['check_mkad'] == 0?700:1500))  }} </span> </div>
                                                    @else
                                                    <div class="d-flex total-part"> <span class="total-text-item">{{ __('total') }} : </span> <span class="total-value"> {{ \PriceHelper::showCurrencyPrice($sum)  }} </span> </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                @endforeach
{{--                                    <div class="col-lg-12 text-center mt-2">--}}
{{--                                        <a class="btn sendEmail send" href="javascript:;" class="send" data-email="{{ $order->customer_email }}" data-toggle="modal" data-target="#vendorform">--}}
{{--                                                <i class="fa fa-send"></i> {{ __('Send Email') }}--}}
{{--                                        </a>--}}
{{--                                    </div>--}}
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
                    <form method="POST" action="{{route('admin-order-license',$order->id)}}" id="edit-license" style="display: none;">
                        {{csrf_field()}}
                        <input type="hidden" name="license_key" id="license-key" value="">
                        <div class="form-group text-center">
                    <input type="text" name="license" placeholder="{{ __('Enter New License Key') }}" style="width: 40%; border: none;" required=""><input type="submit" name="submit" class="btn btn-primary" style="border-radius: 0; padding: 2px; margin-bottom: 2px;">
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

{{-- BILLING DETAILS EDIT MODAL --}}

@include('admin.order.partials.billing-details')

{{-- BILLING DETAILS MODAL ENDS --}}

{{-- SHIPPING DETAILS EDIT MODAL --}}

@include('admin.order.partials.shipping-details')

{{-- SHIPPING DETAILS MODAL ENDS --}}

{{-- ADD PRODUCT MODAL --}}

@include('admin.order.partials.add-product')

{{-- ADD PRODUCT MODAL ENDS --}}


{{--  EDIT PRODUCT MODAL --}}

<div class="modal fade detail-product-edit" id="edit-product-modal" tabindex="-1" role="dialog" aria-labelledby="edit-product-modal" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="submit-loader">
                <img  src="{{asset('assets/images/'.$gs->admin_loader)}}" alt="">
            </div>
            <div class="modal-header">
                <h5 class="modal-title">
                    {{ __('Edit Item') }}
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span onclick="location.reload()" aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
                </button>
            </div>
            <div class="modal-body">

            </div>
            <div class="modal-footer">
                {{-- <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    {{ __('Close') }}
                </button> --}}
            </div>
        </div>
    </div>

</div>

{{--  EDIT PRODUCT MODAL ENDS --}}

{{-- DELETE PRODUCT MODAL --}}

<div class="modal fade" id="delete-product-modal" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">

      <div class="modal-header d-block text-center">
          <h4 class="modal-title d-inline-block">{{ __('Confirm Delete') }}</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
              </button>
      </div>

        <!-- Modal body -->
        <div class="modal-body">
              <p class="text-center">{{ __('You are about to delete this item from this cart.') }}</p>
              <p class="text-center">{{ __('Do you want to proceed?') }}</p>
        </div>

        <!-- Modal footer -->
        <div class="modal-footer justify-content-center">
              <button type="button" class="btn btn-default" data-dismiss="modal">{{ __('Cancel') }}</button>
              <a class="btn btn-danger btn-ok">{{ __('Delete') }}</a>

        </div>

      </div>
    </div>
  </div>

  {{-- DELETE PRODUCT MODAL ENDS --}}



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

{{-- ORDER MODAL --}}

<div class="modal fade" id="confirm-delete2" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
        <div class="submit-loader">
            <img  src="{{asset('assets/images/'.$gs->admin_loader)}}" alt="">
        </div>
    <div class="modal-header d-block text-center">
        <h4 class="modal-title d-inline-block">{{ __('Update Status') }}</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
    </div>

      <!-- Modal body -->
      <div class="modal-body">
        <p class="text-center">{{ __("You are about to update the order's status.") }}</p>
        <p class="text-center">{{ __('Do you want to proceed?') }}</p>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer justify-content-center">
            <button type="button" class="btn btn-default" data-dismiss="modal">{{ __('Cancel') }}</button>
            <a class="btn btn-success btn-ok order-btn">{{ __('Proceed') }}</a>
      </div>

    </div>
  </div>
</div>

{{-- ORDER MODAL ENDS --}}


@endsection


@section('scripts')

<script type="text/javascript">

(function($) {
		"use strict";

  function disablekey()
  {
    document.onkeydown = function (e)
    {
        return false;
    }
  }

  function enablekey()
  {
    document.onkeydown = function (e)
    {
        return true;
    }
  }

$('#example2').dataTable( {
      'lengthChange': false,
      'searching'   : false,
      'ordering'    : false,
      'info'        : false,
      'autoWidth'   : false,
      'responsive'  : true
} );

     $(document).on('click','.license' , function(e){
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

// ADD OPERATION

    $(document).on('click','.edit-product',function(){

        if(admin_loader == 1)
        {
            $('.submit-loader').show();
        }
        $('#edit-product-modal .modal-content .modal-body').html('').load($(this).data('href'),function(response, status, xhr){
            if(status == "success")
            {
                if(admin_loader == 1)
                {
                    $('.submit-loader').hide();
                }
            }
        });
    });

// ADD OPERATION END

// SHOW PRODUCT FORM SUBMIT

$(document).on('submit','#show-product',function(e){
  e.preventDefault();
  if(admin_loader == 1)
  {
    $('.submit-loader').show();
  }
    $('button.addProductSubmit-btn').prop('disabled',true);
    disablekey();
      $.ajax({
       method:"POST",
       url:$(this).prop('action'),
       data:new FormData(this),
       dataType:'JSON',
       contentType: false,
       cache: false,
       processData: false,
       success:function(data)
       {
           if (data.errors) {
               for (var error in data.errors) {
                   toastr.error(data.errors[error]);
               }
                $('.submit-loader').hide()
               $('button.addProductSubmit-btn').prop('disabled',false);
           }



        else{
            if(data[0]){
                $('#product-show').html('').load(mainurl+"/admin/order/product-show/"+data[1],function(response, status, xhr){
                    if(status == "success")
                    {
                        if(admin_loader == 1)
                        {
                            $('.submit-loader').hide();
                        }
                    }
                });
            }
            else{
                if(admin_loader == 1)
                {
                    $('.submit-loader').hide();
                }
                $('#product-show').html('<div class="col-lg-12 text-center"><h4>'+data[1]+'</h4></div>')
            }

            $('button.addProductSubmit-btn').prop('disabled',false);
            // $('#sku-hide').prop('disabled',true);
        }
        enablekey();



       }

      });

});

// SHOW PRODUCT FORM SUBMIT ENDS


$('#delete-product-modal').on('show.bs.modal', function(e) {
    $(this).find('.btn-ok').attr('href', $(e.relatedTarget).data('href'));
  });

})(jQuery);

//CHANGE ORDER ITEMS  STATUSES
$(document).on('change', '.order-item-status' ,function() {
    console.log($(this).val())
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        url:"{{ route('order-items-status-update') }}",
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

$(document).on('click', '.f15', function () {
    console.log($(this).attr('data-date'))
    $('#date_input').val($(this).attr('data-date'))
})

$('.ttt').html('')
$('.ttt').html($('.total-value').html())

    </script>

@endsection




