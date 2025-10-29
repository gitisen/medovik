<div class="heading-area">
    <h4 class="title">
        {{ __('Shipping Details') }}
        <a class="f15" href="javascript:;" data-toggle="modal" data-target="#shipping-details-edit"><img src="{{ asset('assets/images/orders/edit_sign.svg') }}" alt="Edit icon" class="edit-sign-icon"></a>
    </h4>
</div>
<div class="table-responsive-sm">
    <table class="table shipping-details">
        <tbody>
        <tr>
            <th width="0%">{{ __('Name') }}</th>
            <th width="1%">:</th>
            <td width="99%">{{$order->shipping_name?$order->shipping_name:$order->customer_name}}</td>
        </tr>
        <tr>
            <th width="0%">{{ __('Email') }}</th>
            <th width="1%">:</th>
            <td width="99%">{{$order->shipping_email}}</td>
        </tr>
        <tr>
            <th width="0%">{{ __('Phone') }}</th>
            <th width="1%">:</th>
            <td width="99%">{{$order->shipping_phone}}</td>
        </tr>
        <tr>
            <th width="0%">{{ __('Address') }}</th>
            <th width="1%">:</th>
            <td width="99%">{{$order->shipping_address?$order->shipping_address:$order->customer_address}}</td>
        </tr>
        {{--                                                        <tr>--}}
        {{--                                                            <th width="45%">{{ __('Country') }}</th>--}}
        {{--                                                            <th width="10%">:</th>--}}
        {{--                                                            <td width="45%">{{$order->shipping_address}}</td>--}}
        {{--                                                        </tr>--}}
        {{--                                                        <tr>--}}
        {{--                                                            <th width="45%">{{ __('City') }}</th>--}}
        {{--                                                            <th width="10%">:</th>--}}
        {{--                                                            <td width="45%">{{$order->customer_city}}</td>--}}
        {{--                                                        </tr>--}}
        {{-- <tr>
            <th width="45%">{{ __('Country') }}</th>
            <th width="10%">:</th>
            <td width="45%">{{$order->shipping_country}}</td>
        </tr>
        @if($order->shipping_state != null)
        <tr>
            <th width="45%">{{ __('State') }}</th>
            <th width="10%">:</th>
            <td width="45%">{{$order->shipping_state}}</td>
        </tr>
        @endif --}}
        {{-- <tr>
            <th width="45%">{{ __('City') }}</th>
            <th width="10%">:</th>
            <td width="45%">{{$order->shipping_city}}</td>
        </tr>
        <tr>
            <th width="45%">{{ __('Postal Code') }}</th>
            <th width="10%">:</th>
            <td width="45%">{{$order->shipping_zip}}</td>
        </tr>
        @if($order->coupon_code != null)
        <tr>
            <th width="45%">{{ __('Coupon Code') }}</th>
            <th width="10%">:</th>
            <td width="45%">{{$order->coupon_code}}</td>
        </tr>
        @endif --}}
        {{-- @if($order->coupon_discount != null)
        <tr>
            <th width="45%">{{ __('Coupon Discount') }}</th>
            <th width="10%">:</th>
            @if($gs->currency_format == 0)
            <td width="45%">{{ $order->currency_sign }}{{ $order->coupon_discount }}</td>
            @else
            <td width="45%">{{ $order->coupon_discount }}{{ $order->currency_sign }}</td>
            @endif
        </tr>
        @endif --}}
        {{-- @if($order->affilate_user != null)
        <tr>
            <th width="45%">{{ __('Affilate User') }}</th>
            <th width="10%">:</th>
            <td width="45%">
                @if( App\Models\User::where('id', $order->affilate_user)->exists() )
                {{  App\Models\User::where('id', $order->affilate_user)->first()->name  }}
                @else
                {{ __('Deleted') }}
                @endif
            </td>
        </tr>
        @endif --}}
        {{-- @if($order->affilate_charge != null)
        <tr>
            <th width="45%">{{ __('Affilate Charge') }}</th>
            <th width="10%">:</th>
            <td width="45%">
                {{ \PriceHelper::showOrderCurrencyPrice(($order->affilate_charge * $order->currency_value),$order->currency_sign) }}
            </td>

        </tr>
        @endif --}}
        </tbody>
    </table>
</div>
