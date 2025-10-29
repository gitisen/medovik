@extends('layouts.front')

@section('content')
@include('partials.global.common-header')

 <!-- breadcrumb -->
 <div class="full-row ctm-order-details-first">
    <div class="container">
        <div class="row text-center text-white">
            <div class="col-12">
                <h3 class="mb-2 text-white">{{ __('Purchased Items') }}</h3>
            </div>
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
                        <li class="breadcrumb-item"><a href="{{ ('user-dashboard') }}">{{ __('Dashboard') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><a href="{{ route('user-orders') }}">{{ __('Purchased Items') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('Order Details') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb -->



<!--==================== Blog Section Start ====================-->
<div class="full-row ctm-order-details">
    <div class="container">
        <h1 class="text-center customer-dashboard-title">ПОСМОТРЕТЬ ЗАКАЗ</h1>
        <div class="mb-4 d-xl-none">
            <button class="dashboard-sidebar-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="16" viewBox="0 0 24 16" fill="none">
                    <g clip-path="url(#clip0_4793_105543)">
                        <path d="M1.125 8.832C0.8 8.832 0.53125 8.7232 0.31875 8.5056C0.10625 8.288 0 8.0128 0 7.68C0 7.3472 0.10625 7.072 0.31875 6.8544C0.53125 6.6368 0.8 6.528 1.125 6.528H22.875C23.2 6.528 23.4688 6.6368 23.6813 6.8544C23.8938 7.072 24 7.3472 24 7.68C24 8.0128 23.8938 8.288 23.6813 8.5056C23.4688 8.7232 23.2 8.832 22.875 8.832H1.125ZM1.125 15.36C0.8 15.36 0.53125 15.2512 0.31875 15.0336C0.10625 14.816 0 14.5408 0 14.208C0 13.8752 0.10625 13.6 0.31875 13.3824C0.53125 13.1648 0.8 13.056 1.125 13.056H22.875C23.2 13.056 23.4688 13.1648 23.6813 13.3824C23.8938 13.6 24 13.8752 24 14.208C24 14.5408 23.8938 14.816 23.6813 15.0336C23.4688 15.2512 23.2 15.36 22.875 15.36H1.125Z" fill="#2C0902"></path>
                        <path d="M0.31875 1.9776C0.53125 2.1952 0.8 2.304 1.125 2.304H22.875C23.2 2.304 23.4688 2.1952 23.6813 1.9776C23.8938 1.76 24 1.4848 24 1.152C24 0.8192 23.8938 0.543999 23.6813 0.326399C23.4688 0.108799 23.2 0 22.875 0H1.125C0.8 0 0.53125 0.108799 0.31875 0.326399C0.10625 0.543999 0 0.8192 0 1.152C0 1.4848 0.10625 1.76 0.31875 1.9776Z" fill="#2C0902"></path>
                    </g>
                    <defs>
                        <clipPath id="clip0_4793_105543">
                            <rect width="24" height="15.36" fill="white"></rect>
                        </clipPath>
                    </defs>
                </svg>
            </button>
        </div>
        <div class="row">
            <div class="col-xl-3">
                @include('partials.user.dashboard-sidebar')
            </div>
            <div class="col-xl-9">
                <div class="row pl-24">
                    <h4 class="widget-title down-line ">{{ __('Purchased Items') }}</h4>
                    <div class="col-lg-12">
                        <div class="widget border-0 widget_categories account-info">
                             {{-- <div class="process-steps-area">
                                @include('partials.user.order-process')

                            </div> --}}


                            <div class="view-order-page">
{{--                                <div class="print-order text-right">--}}
{{--                                    <a href="{{route('user-order-print',$order->id)}}" target="_blank"--}}
{{--                                        class="print-order-btn">--}}
{{--                                        <i class="fa fa-print"></i> {{ __('Print Order') }}--}}
{{--                                    </a>--}}
{{--                                </div>--}}


                            @if($order->dp == 1)
                                <div class="billing-add-area">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h5>{{ __('Shipping Address') }}</h5>
                                            <address>
                                                {{ __('Name:') }} {{$order->customer_name}}<br>
                                                {{ __('Email:') }} {{$order->customer_email}}<br>
                                                {{ __('Phone:') }} {{$order->customer_phone}}<br>
                                                {{ __('Address:') }} {{$order->customer_address}}<br>
{{--                                                {{__('zip')}} {{$order->customer_zip}}--}}
                                            </address>
                                        </div>
                                        <div class="col-md-6 ">
                                            <h5>{{ __('Shipping Method') }}</h5>

                                            <p>{{ __('Payment Status:') }}
                                                @if($order->payment_status == 'Pending')
                                                    <span class='badge badge-danger'>{{ __('Unpaid') }}</span>
                                                @else
                                                    <span class='badge badge-success'>{{ __('Paid') }}</span>
                                                @endif
                                            </p>

                                            <p>{{ __('Tax :') }}
                                                {{ \PriceHelper::showOrderCurrencyPrice((($order->tax) / $order->currency_value),$order->currency_sign) }}
                                            </p>
                                            <p>{{ __('Paid Amount:') }}
                                                {{ \PriceHelper::showOrderCurrencyPrice(($order->pay_amount  * $order->currency_value),$order->currency_sign) }}
                                            </p>
                                            <p>{{ __('Payment Method:') }} {{$order->method}}</p>

                                            @if($order->method != "Cash On Delivery")
                                            @if($order->method=="Stripe")
                                            {{ $order->method }} {{ __('Charge ID:') }} <p>{{$order->charge_id}}</p>
                                            @endif
                                            {{ $order->method }} {{ __('Transaction ID:') }} <p id="ttn">{{ $order->txnid }}</p>
                                            <a id="tid" style="cursor: pointer;" class="mybtn2">{{ __('Edit Transaction ID')}}</a>

                                            <form id="tform">
                                                <input style="display: none; width: 100%;" type="text" id="tin" placeholder="{{ __('Enter Transaction ID & Press Enter') }}" required="" class="mb-3">
                                                <input type="hidden" id="oid" value="{{ $order->id }}">

                                                <button style="display: none; padding: 5px 15px; height: auto; width: auto; line-height: unset;" id="tbtn" type="submit" class="mybtn1">{{ __('Submit') }}</button>
                                                <a style="display: none; cursor: pointer;  padding: 5px 15px; height: auto; width: auto; line-height: unset;" id="tc"  class="mybtn1">{{ __('Cancel') }}</a>
                                                    {{-- Change 1 --}}
                                            </form>
                                            @endif


                                        </div>
                                    </div>
                                </div>

                                @else
                                <div class="shipping-add-area">
                                    <div class="shipping-add-area_wrapper">
                                        <div class="shipping-information inform-about-shiping-details">
                                            <h3 class="order-code">заказ {{$order->order_number}}
                                                @if($order->status == 'on delivery' && $order->shipping == 'pickup')
                                                    <div class="order-status {{ $order->status }}">{{__('Ready for pick up')}}</div>
                                                @elseif(!(in_array($order->status,['declined', 'user_declined'])))
                                                    <div class="order-status {{ $order->status }}">
                                                        {{__(ucwords($order->status))}}
                                                    </div>
                                                @else
                                                    <div style="background-color: red!important;" class=" order-status">
                                                        {{__(ucwords(str_replace('_', ' ', $order->status)))}}
                                                    </div>
                                                @endif
                                            </h3>
                                            <p class="order-date">{{ __('Order Date') }} <span>{{date('d-M-Y',strtotime($order->created_at))}}</span></p>
                                            @if($order->shipping != "shipto")
                                                <p class="order-date">{{ __('Name pickup') }} <span>{{$order->shipping_name}}</span></p>
                                                <p class="order-date">{{ __('Phone pickup') }} <span>{{$order->shipping_phone}}</span></p>

                                            @endif



                                            @if($order->shipping == "shipto")
                                            <h5>{{ __('Shipping Address') }}</h5>
                                            <address>
                                                Имя:
                                                {{$order->shipping_name == null ? $order->customer_name : $order->shipping_name}}<br>
                                                Эл. адрес:
                                                {{$order->shipping_email == null ? $order->customer_email : $order->shipping_email}}<br>
                                                Телефон:
                                                {{$order->shipping_phone == null ? $order->customer_phone : $order->shipping_phone}}<br>
                                                Адрес:
                                                {{$order->shipping_address == null ? $order->customer_address : $order->shipping_address}}<br>
{{--                                                {{__('zip')}} {{$order->shipping_zip == null ? $order->customer_zip : $order->shipping_zip}}--}}
                                            </address>
                                            @else
                                            <h5>{{ __('PickUp Location') }}</h5>
                                            <address>
                                                @php
                                                if (isset((json_decode($order['cart'], true))['items']) && isset(reset((json_decode($order['cart'], true))['items'])['item']['user']))
                                                $vendor = reset((json_decode($order['cart'], true))['items'])['item']['user'];
                                                else
                                                    $vendor =$order->vendor;
                                                @endphp
{{--                                                @dd($vendor)--}}
                                                {{ __('Фактический адрес:') }} {{$vendor['actual_address'] ?? ''}}<br>
                                                {{ __('Рабочие часы:') }} {{$vendor['work_deys']}}&ensp;{{substr($vendor['start_time'], 0,-3) }}-{{substr($vendor['end_time'], 0,-3) }} <br>
                                            </address>
                                            @endif

                                        </div>
                                        <div class="pymnt-info inform-about-shiping-details">
                                            <h5>{{ __('Shipping Method') }}</h5>
                                            @if($order->shipping == "shipto")
                                            <p>{{ __('Ship To Address') }}</p>
                                            @else
                                            <p>{{ __('Pick Up') }}</p>
                                            @endif
                                            <div class="billing-add-area">
                                                <div class="row">
{{--                                                    <div class="col-md-6">--}}
{{--                                                        --}}{{--                                            <h5>{{ __('Billing Address') }}</h5>--}}
{{--                                                        --}}{{--                                            <address>--}}
{{--                                                        --}}{{--                                                {{ __('Name:') }} {{$order->customer_name}}<br>--}}
{{--                                                        --}}{{--                                                {{ __('Email:') }} {{$order->customer_email}}<br>--}}
{{--                                                        --}}{{--                                                {{ __('Phone:') }} {{$order->customer_phone}}<br>--}}
{{--                                                        --}}{{--                                                {{ __('Address:') }} {{$order->customer_address}}<br>--}}
{{--                                                        --}}{{--                                                {{$order->customer_city}}-{{$order->customer_zip}}--}}
{{--                                                        --}}{{--                                            </address>--}}
{{--                                                    </div>--}}
                                                    <div class="">
                                                        <h5>{{ __('Payment Information') }}</h5>
                                                        @if($order->shipping == "shipto")
                                                            @php
                                                                $total_del_price = 0;
                                                                foreach ($cart_items_group_by_date as $item){
                                                                    $count =  collect($item)->where('status', 'pending')->count();
                                                                    if ($count != 0){
                                                                        $total_del_price += $order['check_mkad'] == 0?1000:1500;
                                                                    }
                                                                }
                                                            @endphp
                                                            <p>Доставка:    {{ \PriceHelper::showOrderCurrencyPrice($total_del_price,$order->currency_sign) }} </p>
                                                        @endif

                                                        {{--                                            <p>{{ __('Payment Status') }}--}}
                                                        {{--                                                @if($order->payment_status == 'Pending')--}}
                                                        {{--                                                    <span class='badge badge-danger'>{{ __('Unpaid') }}</span>--}}
                                                        {{--                                                @else--}}
                                                        {{--                                                    <span class='badge badge-success'>{{ __('Paid') }}</span>--}}
                                                        {{--                                                @endif--}}
                                                        {{--                                            </p>--}}

                                                        {{--                                            <p>{{ __('Tax :') }}--}}
                                                        {{--                                                {{ \PriceHelper::showOrderCurrencyPrice((($order->tax) / $order->currency_value),$order->currency_sign) }}--}}
                                                        {{--                                            </p>--}}
                                                        <p>{{ __('Paid Amount:') }}
                                                            {{ \PriceHelper::showOrderCurrencyPrice(($order->pay_amount  * $order->currency_value),$order->currency_sign) }}
                                                        </p>
                                                        <p>{{ __('Payment Method') }}: {{$order->method == 'Yookassa' ? __('Bank card') : $order->method}}</p>

                                                        {{--                                            @if($order->method != "Cash On Delivery")--}}
                                                        {{--                                            @if($order->method=="Stripe")--}}
                                                        {{--                                            {{$order->method}} {{ __('Charge ID:') }} <p>{{$order->charge_id}}</p>--}}
                                                        {{--                                            @endif--}}
                                                        {{--                                            {{$order->method}} {{ __('Transaction ID:') }} <p id="ttn"> {{$order->txnid}}</p>--}}

                                                        {{--                                            <a id="tid" style="cursor: pointer;" class="mybtn2">{{ __('Edit Transaction ID') }}</a>--}}

                                                        {{--                                            <form id="tform">--}}
                                                        {{--                                                <input style="display: none; width: 100%;" type="text" id="tin" placeholder="{{ __('Enter Transaction ID & Press Enter') }}" required="" class="mb-3">--}}
                                                        {{--                                                <input type="hidden" id="oid" value="{{$order->id}}">--}}

                                                        {{--                                                <button style="display: none; padding: 5px 15px; height: auto; width: auto; line-height: unset;" id="tbtn" type="submit" class="mybtn1">{{ __('Submit') }}</button>--}}

                                                        {{--                                                    <a style="display: none; cursor: pointer;  padding: 5px 15px; height: auto; width: auto; line-height: unset;" id="tc"  class="mybtn1">{{ __('Cancel') }}</a>--}}

                                                        {{--                                                    --}}{{-- Change 1 --}}
                                                        {{--                                            </form>--}}
                                                        {{--                                            @endif--}}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @endif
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








                                @foreach($cart_items_group_by_date as $date => $groups)
                                    @include('user.order.includes.details-items')
                                @endforeach
                            </div>
                            @if(!(in_array($order->status ,['declined', 'user_declined']) || ($order->created_at < \Carbon\Carbon::now(config('app.timezone_now'))->addMinutes(-30)) ) )
                                <div class="text-center mt-32">
                                {{-- <a class="back-btn theme-bg" href="#"> {{ __('Cancel Order') }}</a> --}}
                                    <button id="messageModalButton" style="background: linear-gradient(265.89deg, #FFAF36 0%, #FF9332 100%) !important; color: white; padding: 12px 24px; border-radius: 12px" type="button" data-toggle="modal" data-target="#messageModal"  class="back-btn theme-bg order-details-btn-enable">{{ __('Cancel Order') }}</button>
                                    <a class="back-btn theme-bg  order-details-btn-enable" style="background: linear-gradient(265.89deg, #FFAF36 0%, #FF9332 100%) !important; padding: 12px 24px; border-radius: 12px" href="{{ route('user-order-edit', ['id' => $order->id]) }}"> {{ __('Edit Order') }}</a>

                                    <div class="modal cancel-popup" id="messageModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog cancel-popup-item" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">{{__('Message for decline')}}</h4>
                                                    <button id="close-modal" type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                            <path d="M20 20L4 4" stroke="#752914" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                            <path d="M20 4L4 20" stroke="#752914" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                        </svg>
                                                    </button>
                                                </div>
                                                <form method="POST" action="{{route('user-order-status-decline')}}">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <div class="container-fluid p-0">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <div class="contact-form">
                                                                        <textarea class="form-control" name="message" id="" cols="30" rows="10"placeholder="ваши комментарии"></textarea>
                                                                    {{-- <input name="message" class="form-control" type="text" placeholder="ваши комментарии"> --}}
                                                                        <input name="id" value="{{$order->id}}" class=" " type="hidden">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary">{{__('Save changes')}}</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                
                            @else
                                <div class="text-center mt-32 dashboard-buttons">
                                    {{--                                <a class="back-btn theme-bg" href="#"> {{ __('Cancel Order') }}</a>--}}
                                    <button disabled  class="back-btn theme-bg order-details-btn">{{ __('Cancel Order') }}</button>
                                    <a disabled class=" back-btn theme-bg order-details-btn" > {{ __('Edit Order') }}</a>
                                
                            @endif
                                    @if($order->payment_status == 'Failed' && $order->payment_data)
                                        @php $payment_data = json_decode($order->payment_data, true) @endphp
                                        @if(isset($payment_data['confirmation_url']))
                                            <a href="{{ $payment_data['confirmation_url'] }}" class="back-btn theme-bg  order-details-btn-enable" style="background: linear-gradient(265.89deg, #FFAF36 0%, #FF9332 100%) !important; padding: 12px 24px; border-radius: 12px">{{ 'Pay order' }}</a>
                                        @endif
                                    @endif
                                </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<!--==================== Blog Section End ====================-->

{{-- Modal --}}
<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header d-block text-center">
                <h4 class="modal-title d-inline-block">{{ __('License Key') }}</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M20 20L4 4" stroke="#752914" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M20 4L4 20" stroke="#752914" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>

            <div class="modal-body">
                <p class="text-center">{{ __('The Licenes Key is :') }} <span id="key"></span></p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-danger" data-dismiss="modal">{{ __('Close') }}</button>
            </div>
        </div>
    </div>
</div>
@if(\Session::has('order_deleted'))
    <div class="modal show" id="messageModal123132" style="display: block" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header" style="margin-bottom: 0;">
                    <h4 class="modal-title" style="font-weight: 400 !important;">{{__('Order Deleted Successfully')}}</h4>
                    <button id="close-modal" type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M20 20L4 4" stroke="#752914" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M20 4L4 20" stroke="#752914" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif
@if(\Session::has('order_changed'))
    <div class="modal show" id="messageModal123132" style="display: block" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header" style="margin-bottom: 0;">
                    <h4 class="modal-title" style="font-weight: 400; max-width: 566px; margin: auto">{{\Session::get('order_changed')}}</h4>
                    <button id="close-modal" type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M20 20L4 4" stroke="#752914" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M20 4L4 20" stroke="#752914" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif
@includeIf('partials.global.common-footer')

@endsection
@section('script')
<script type="text/javascript">

    (function($) {
            "use strict";

        $('#example').dataTable({
            "ordering": false,
            'paging': false,
            'lengthChange': false,
            'searching': false,
            'ordering': false,
            'info': false,
            'autoWidth': false,
            'responsive': true
        });

    })(jQuery);

    </script>
    <script>

    (function($) {
            "use strict";

        $(document).on("click", "#tid", function (e) {
            $(this).hide();
            $("#tc").show();
            $("#tin").show();
            $("#tbtn").show();
        });
        $(document).on("click", "#tc", function (e) {
            $(this).hide();
            $("#tid").show();
            $("#tin").hide();
            $("#tbtn").hide();
        });
        $(document).on("submit", "#tform", function (e) {
            var oid = $("#oid").val();
            var tin = $("#tin").val();
            $.ajax({
                type: "GET",
                url: "{{URL::to('user/json/trans')}}",
                data: {
                    id: oid,
                    tin: tin
                },
                success: function (data) {
                    $("#ttn").html(data);
                    $("#tin").val("");
                    $("#tid").show();
                    $("#tin").hide();
                    $("#tbtn").hide();
                    $("#tc").hide();
                }
            });
            return false;
        });

    })(jQuery);

    </script>
    <script type="text/javascript">

    (function($) {
            "use strict";

        $(document).on('click', '#license', function (e) {
            var id = $(this).parent().find('input[type=hidden]').val();
            $('#key').html(id);
        });
        $(document).on('click', '#messageModalButton' ,function() {
            $('#messageModal').show();
        });

        $(document).on('click', '#close-modal' ,function() {
            $('#messageModal').hide();
        });

        $(document).on('click', '#messageModal123132' ,function() {
            $('#messageModal123132').hide();
        });



    })(jQuery);







</script>
@endsection

