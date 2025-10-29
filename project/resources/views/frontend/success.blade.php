@extends('layouts.front')

@section('content')
@include('partials.global.common-header')

 <!-- breadcrumb -->
 <div class="full-row thank-you-parent">
    <div class="container">
        <div class="row text-center text-white">
{{--            <div class="col-12">--}}
{{--                <h3 class="mb-2 text-white">{{ __('Success') }}</h3>--}}
{{--            </div>--}}
            <div class="col-12">
{{--                <nav aria-label="breadcrumb">--}}
{{--                    <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">--}}
{{--                        <li class="breadcrumb-item"><a href="{{ route('front.index') }}">{{ __('Home') }}</a></li>--}}

{{--                        <li class="breadcrumb-item active" aria-current="page">{{ __('Success') }}</li>--}}
{{--                    </ol>--}}
{{--                </nav>--}}
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb -->
<section class="tempcart thank-you-page">

    @if(!empty($tempcart))

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Starting of Dashboard data-table area -->
                <div class="content-box section-padding add-product-1">
                    <div class="top-area thank-you-heading">
                        <div class="content order-de">
                            <h4 class="heading">
                                {{ __('THANK YOU FOR YOUR PURCHASE.') }}
                            </h4>
                            <p class="text">
                                {{ __("We'll email you an order confirmation with details and tracking info.") }}
                            </p>
                            <a href="{{ route('front.index') }}" class="link">{{ __('Get Back To Our Homepage') }}</a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="thank-you-wrapper">

                            <div class="product__header">
                                <div class="row reorder-xs">
                                    @include('alerts.form-success')
                                    <div class="col-md-12" id="tempview">
                                        <div class="dashboard-content">
                                            <div class="view-order-page" id="print">

                                                @if($order->dp == 1)

                                                <div class="billing-add-area">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="thank-you-block-item">
                                                                <h5>{{ __('Shipping Address') }}</h5>
                                                                <address>
                                                                    {{ __('Name:') }} {{$order->customer_name}}<br>
                                                                    {{ __('Email:') }} {{$order->customer_email}}<br>
                                                                    {{ __('Phone:') }} {{$order->customer_phone}}<br>
                                                                    {{ __('Address:') }} {{$order->customer_address}}<br>
                                                                    {{$order->customer_city}}-{{$order->customer_zip}}
                                                                </address>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">

                                                            <h5>{{ __('Shipping Method') }}</h5>

                                                            <p>{{ __('Payment Status') }}
                                                                @if($order->payment_status == 'Pending')
                                                                    <span class='badge badge-danger'>{{ __('Unpaid') }}</span>
                                                                @elseif($order->payment_status == 'Awaiting')
                                                                    <span class='badge badge-danger'>{{ __('Awaiting') }}</span>
                                                                @else
                                                                    <span class='badge badge-success'>{{ __('Paid') }}</span>
                                                                @endif
                                                            </p>

                                                            <p>{{ __('Tax :') }}
                                                                {{ \PriceHelper::showOrderCurrencyPrice((($order->tax) / $order->currency_value),$order->currency_sign) }}
                                                            </p>

                                                            <p>{{ __('Paid Amount:') }}
                                                                {{ \PriceHelper::showOrderCurrencyPrice((($order->pay_amount + $order->wallet_price) * $order->currency_value),$order->currency_sign) }}
                                                            </p>
                                                            <p>{{ __('Payment Method') }} {{$order->method}}</p>

                                                            @if($order->method != "Cash On Delivery")
                                                            @if($order->method=="Stripe")
                                                            {{ $order->method }} {{ __('Charge ID:') }} <p>{{$order->charge_id}}</p>
                                                            @endif
                                                            {{ $order->method }} {{ __('Transaction ID:') }} <p id="ttn">{{ $order->txnid }}</p>

                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                @else
                                                <div class="shipping-add-area">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="thank-you-block-item">
                                                                @if($order->shipping == "shipto")
                                                                    <div class="product-header-title">
                                                                        <h4>{{ __('Order#') }} {{$order->order_number}}</h4>
                                                                    </div>
                                                                    <p class="order-date">{{ __('Order Date') }}
                                                                        {{date('d-M-Y',strtotime($order->created_at))}}</p>
                                                                    <h5>{{ __('Shipping Address') }}</h5>
                                                                    <address>
                                                                        {{__('Name')}}:
                                                                        {{$order->shipping_name == null ? $order->customer_name : $order->shipping_name}}<br>
                                                                        {{__('Email')}}:
                                                                        {{$order->shipping_email == null ? $order->customer_email : $order->shipping_email}}<br>
                                                                        {{__('Phone')}}:
                                                                        {{$order->shipping_phone == null ? $order->customer_phone : $order->shipping_phone}}<br>
                                                                        {{__('Address')}}:
                                                                        {{$order->shipping_address == null ? $order->customer_address : $order->shipping_address}}<br>
                                                                        {{$order->shipping_city == null ? __($order->customer_city) : __($order->shipping_city)}}-{{$order->shipping_zip == null ? $order->customer_zip : $order->shipping_zip}}
                                                                    </address>
                                                                @else
{{--                                                                    <h5>{{ __('Pick-up point opening hours') }}</h5>--}}
{{--                                                                    <p>{{$vendor_info->work_deys}} , {{substr($vendor_info->start_time,0,-3)}} - {{substr($vendor_info->end_time,0,-3)}}</p>--}}
                                                                    <h5>{{ __('Order#') }} {{$order->order_number}}</h5>
                                                                    <p>{{ __('Order Date') }} {{date('d-M-Y',strtotime($order->created_at))}}</p>
                                                                    <address>
                                                                        {{ __('Phone_pickup') }} {{$order->shipping_phone}}<br>
                                                                        {{ __('Name_pickup') }} {{$order->shipping_name}}<br>
                                                                        {{ __('Pickup point address') }} {{$order->vendor->actual_address}}<br>
                                                                        {{ __('Pick-up point opening hours') }} {{$order->vendor->work_deys}} , {{substr($order->vendor->start_time,0,-3)}} - {{substr($order->vendor->end_time,0,-3)}}
                                                                    </address>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                           <div class="thank-you-block-item">
                                                               <h5>{{ __('Shipping Method') }}</h5>
                                                               @if($order->shipping == "shipto")
                                                                   <p>{{ __('Ship To Address') }}</p>
                                                               @else
                                                                   <p>{{ __('Pick Up') }}</p>
                                                               @endif
                                                               <h5>{{ __('Payment Information') }}</h5>
                                                               @if($order->shipping_cost != 0)
                                                                   <p>{{ $order->shipping_title }}:
                                                                       {{ \PriceHelper::showOrderCurrencyPrice($order->shipping_cost,$order->currency_sign) }}
                                                                   </p>
                                                               @endif

                                                               @if($order->packing_cost != 0)
                                                                   <p>{{ $order->packing_title }}:
                                                                       {{ \PriceHelper::showOrderCurrencyPrice($order->packing_cost,$order->currency_sign) }}
                                                                   </p>
                                                               @endif

                                                               @if($order->wallet_price != 0)
                                                                   <p>{{ __('Paid From Wallet') }}:
                                                                       {{ \PriceHelper::showOrderCurrencyPrice(($order->wallet_price  * $order->currency_value),$order->currency_sign) }}
                                                                   </p>

                                                                   @if($order->method != "Wallet")

                                                                       <p>{{$order->method}}:
                                                                           {{ \PriceHelper::showOrderCurrencyPrice(($order->pay_amount  * $order->currency_value),$order->currency_sign) }}
                                                                       </p>

                                                                   @endif

                                                               @endif

                                                               {{-- <p>{{ __('Tax :') }}
                                                                   {{ \PriceHelper::showOrderCurrencyPrice((($order->tax) / $order->currency_value),$order->currency_sign) }}
                                                               </p> --}}

                                                               <p>{{ __('Paid Amount:') }}

                                                                   @if($order->method != "Wallet")
                                                                       {{ \PriceHelper::showOrderCurrencyPrice((($order->pay_amount+$order->wallet_price) * $order->currency_value),$order->currency_sign) }}

                                                                   @else
                                                                       {{ \PriceHelper::showOrderCurrencyPrice(($order->wallet_price * $order->currency_value),$order->currency_sign) }}
                                                                   @endif



                                                               </p>
                                                               <p>{{ __('Payment Method') }}: {{__('Bank card')}}</p>

                                                               @if($order->method != "Cash On Delivery" && $order->method != "Wallet")
                                                                    {{ __('Transaction ID') }}: <p id="ttn">{{$order->pay_id}}</p>
                                                               @endif
                                                           </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="billing-add-area">
                                                    <div class="row">
                                                        <div class="col-md-6 ">
                                                            <div class="thank-you-block-item">
                                                                <h5>{{ __('Billing Address') }}</h5>
                                                                <address>
                                                                    {{__('Name')}}: {{$order->customer_name}}<br>
                                                                    {{__('Email')}}:  {{$order->customer_email}}<br>
                                                                    {{__('Phone')}}: {{$order->customer_phone}}<br>
                                                                    {{__('Address')}}: {{$order->customer_address}}<br>
                                                                    {{__($order->customer_city)}}-{{$order->customer_zip}}
                                                                </address>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">


                                                        </div>
                                                    </div>
                                                </div>
                                                @endif
                                                <br>
                                                <div class="table-responsive">
                                                    <table class="table">
                                                        <h4 class="thank-you-table-title">{{ __('Ordered Products:') }}</h4>
                                                        <thead>
                                                            <tr>
                                                                <th width="35%">{{ __('Name') }}</th>
                                                                <th width="20%">{{ __('Details') }}</th>
                                                                <th>{{ __('Price') }}</th>
                                                                <th>{{ __('Total') }}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            @foreach($tempcart['items'] as $product)
                                                            <tr>

                                                                <td>{{ $product['item']['name'] }}</td>
                                                                <td>
                                                                    <b>{{ __('Quantity') }}</b>: {{$product['qty']}}
                                                                    <br>
                                                                    @if(!empty($product['size']))
                                                                    <b>{{ __('Size') }}</b>:
                                                                    {{ $product['item']['measure'] }}{{str_replace('-',' ',$product['size'])}}
                                                                    <br>
                                                                    @endif
                                                                    @if(!empty($product['color']))
                                                                    <div class="d-flex mt-2">
                                                                        <b>{{ __('Color') }}</b>: <span
                                                                            id="color-bar"
                                                                            style="border: 10px solid #{{$product['color'] == "" ? "white" : $product['color']}};"></span>
                                                                    </div>
                                                                    @endif

                                                                    @if(!empty($product['keys']))

                                                                    @foreach( array_combine(explode(',',
                                                                    $product['keys']), explode(',', $product['values']))
                                                                    as $key => $value)

                                                                    <b>{{ ucwords(str_replace('_', ' ', $key))  }} :
                                                                    </b> {{ $value }} <br>
                                                                    @endforeach

                                                                    @endif

                                                                </td>

                                                                <td>{{ \PriceHelper::showCurrencyPrice(($product['item_price'] ) * $order->currency_value) }}
                                                                </td>

                                                                <td>{{ \PriceHelper::showCurrencyPrice($product['price'] * $order->currency_value)  }} <small>{{ $product['discount'] == 0 ? '' : '('.$product['discount'].'% '.__('Off').')' }}</small>
                                                                </td>

                                                            </tr>
                                                            @endforeach

                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- Ending of Dashboard data-table area -->
            </div>

            @endif

</section>





@include('partials.global.common-footer')
@endsection

@section('script')


@endsection
