@extends('layouts.front')

@section('content')
    @include('partials.global.common-header')

    <!-- breadcrumb -->
    <div class="full-row ctm-edit-order" >
        <div class="container">
            <div class="row text-center text-white">
                <div class="col-12">
                    <h3 class="mb-2 text-white">{{ __('Purchased Items') }}</h3>
                </div>
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
                            <li class="breadcrumb-item"><a href="{{ ('user-dashboard') }}">{{ __('Dashboard') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('Purchased Items') }}</li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('Edit Order') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->



    <!--==================== Blog Section Start ====================-->
    <div class="full-row ctm-edit-order-child">
        <div class="container">
            <h1 class="text-center customer-dashboard-title">ИЗМЕНИТЬ ЗАКАЗ</h1>
            <div class="mb-4 d-xl-none">
                <button class="dashboard-sidebar-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="16" viewBox="0 0 20 16" fill="none">
                        <g clip-path="url(#clip0_4793_111508)">
                            <path d="M0.9375 9.2C0.666667 9.2 0.442708 9.08667 0.265625 8.86C0.0885418 8.63334 0 8.34667 0 8C0 7.65333 0.0885418 7.36667 0.265625 7.14C0.442708 6.91333 0.666667 6.8 0.9375 6.8H19.0625C19.3333 6.8 19.5573 6.91333 19.7344 7.14C19.9115 7.36667 20 7.65333 20 8C20 8.34667 19.9115 8.63334 19.7344 8.86C19.5573 9.08667 19.3333 9.2 19.0625 9.2H0.9375ZM0.9375 16C0.666667 16 0.442708 15.8867 0.265625 15.66C0.0885418 15.4333 0 15.1467 0 14.8C0 14.4533 0.0885418 14.1667 0.265625 13.94C0.442708 13.7133 0.666667 13.6 0.9375 13.6H19.0625C19.3333 13.6 19.5573 13.7133 19.7344 13.94C19.9115 14.1667 20 14.4533 20 14.8C20 15.1467 19.9115 15.4333 19.7344 15.66C19.5573 15.8867 19.3333 16 19.0625 16H0.9375Z" fill="#2C0902"/>
                            <path d="M0.265625 2.06C0.442708 2.28667 0.666667 2.4 0.9375 2.4H19.0625C19.3333 2.4 19.5573 2.28667 19.7344 2.06C19.9115 1.83333 20 1.54667 20 1.2C20 0.853333 19.9115 0.566666 19.7344 0.339999C19.5573 0.113333 19.3333 0 19.0625 0H0.9375C0.666667 0 0.442708 0.113333 0.265625 0.339999C0.0885418 0.566666 0 0.853333 0 1.2C0 1.54667 0.0885418 1.83333 0.265625 2.06Z" fill="#2C0902"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_4793_111508">
                                <rect width="20" height="16" fill="white"/>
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
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="widget border-0  widget_categories  account-info cmt-edit-order-acc-info">
                                {{-- <div class="process-steps-area">
                                    @include('partials.user.order-process')

                                </div> --}}

                                <h4 class="view_order">{{__('View Order')}}</h4>
{{--                                <h4>{{__('Edit Order')}}</h4>--}}
{{--                                <h4 class="widget-title down-line mb-30">{{ __('Purchased Items') }}</h4>--}}
                                <div class="view-order-page">


                                    @if($order->dp == 1)
                                        <div class="billing-add-area">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h3 class="order-code">{{ __('Order#') }} {{$order->order_number}}
                                                        @if($order->status == 'on delivery' && $order->shipping == 'pickup')
                                                            <div class="order-status {{ $order->status }}">
                                                               {{__('Ready for pick up')}}
                                                            </div>
                                                        @endif
                                                        @if(!(in_array($order->status,['declined', 'user_declined'])))
                                                            <div class="order-status {{ $order->status }}">
                                                                {{__(ucwords($order->status))}}
                                                            </div>
                                                        @else
                                                            <div style="background-color: red!important;" class=" order-status">
                                                                {{__(ucwords($order->status))}}
                                                            </div>
                                                        @endif
                                                    </h3>
                                                    {{--                                    <div class="print-order text-right">--}}
                                                    {{--                                        <a href="{{route('user-order-print',$order->id)}}" target="_blank"--}}
                                                    {{--                                           class="print-order-btn">--}}
                                                    {{--                                            <i class="fa fa-print"></i> {{ __('Print Order') }}--}}
                                                    {{--                                        </a>--}}
                                                    {{--                                    </div>--}}
                                                    <p class="order-date">{{ __('Order Date') }} {{date('d-M-Y',strtotime($order->created_at))}}</p>
                                                    <h5>{{ __('Shipping Address') }}</h5>
                                                    <address>
                                                        {{ __('Name:') }} {{$order->customer_name}}<br>
                                                        {{ __('Email:') }} {{$order->customer_email}}<br>
                                                        {{ __('Phone:') }} {{$order->customer_phone}}<br>
                                                        {{ __('Address:') }} {{$order->customer_address}}<br>
                                                        {{$order->customer_city}}-{{$order->customer_zip}}
                                                    </address>
                                                </div>
                                                <div class="col-md-6">
                                                    <h5>{{ __('Shipping Method') }}</h5>
                                                    <p>{{ __('Payment Status:') }}
                                                        @if($order->payment_status == 'Pending')
                                                            <p>{{ __('Unpaid') }}</p>
                                                        @else
                                                            <p>{{ __('Paid') }}</p>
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
                                                    <h3 class="order-code">{{ __('Order#') }} {{$order->order_number}}
                                                        @if($order->status == 'on delivery' && $order->shipping == 'pickup')
                                                            <div class="order-status {{ $order->status }}">Ready for pick up</div>
                                                        @elseif(!(in_array($order->status,['declined', 'user_declined'])))
                                                            <div class="order-status {{ $order->status }}">
                                                                {{__(ucwords($order->status))}}
                                                            </div>
                                                        @else
                                                            <div style="background-color: red!important;" class=" order-status">
                                                                {{__(ucwords($order->status))}}
                                                            </div>
                                                        @endif
                                                    </h3>
                                                    <p class="order-date">{{ __('Order Date') }} <span>{{date('d-M-Y',strtotime($order->created_at))}}</span></p>
                                                    @if($order->shipping != "shipto")
                                                        <p class="order-date">{{ __('Name_pickup') }} <span>{{$order->shipping_name}}</span></p>
                                                        <p class="order-date">{{ __('Phone_pickup') }} <span>{{$order->shipping_name}}</span></p>

                                                    @endif



                                                    @if($order->shipping == "shipto")
                                                        <h5>{{ __('Shipping Address') }}</h5>
                                                        <address>
                                                            {{ __('Name:') }}
                                                            {{$order->shipping_name == null ? $order->customer_name : $order->shipping_name}}<br>
                                                            {{ __('Email:') }}
                                                            {{$order->shipping_email == null ? $order->customer_email : $order->shipping_email}}<br>
                                                            {{ __('Phone:') }}
                                                            {{$order->shipping_phone == null ? $order->customer_phone : $order->shipping_phone}}<br>
                                                            {{ __('Address:') }}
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
                                                                    <p>{{ __('Delivery') }}:   {{ \PriceHelper::showOrderCurrencyPrice($total_del_price,$order->currency_sign) }} </p>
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
                                                                <p>{{ __('Payment Method:') }} {{$order->method == 'Yookassa' ? __('Bank card') : $order->method}}</p>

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
                                        <div class="billing-add-area">
                                            <div class="row">
                                                <div class="col-md-6"></div>
{{--                                                <div class="col-md-6">--}}
{{--                                                    <h5>{{ __('Billing Address') }}</h5>--}}
{{--                                                    <address>--}}
{{--                                                        {{ __('Name:') }} {{$order->customer_name}}<br>--}}
{{--                                                        {{ __('Email:') }} {{$order->customer_email}}<br>--}}
{{--                                                        {{ __('Phone:') }} {{$order->customer_phone}}<br>--}}
{{--                                                        {{ __('Address:') }} {{$order->customer_address}}<br>--}}
{{--                                                        {{$order->customer_city}}-{{$order->customer_zip}}--}}
{{--                                                    </address>--}}
{{--                                                </div>--}}
{{--                                                <div class="col-md-6">--}}
{{--                                             --}}

{{--                                                </div>--}}
                                            </div>
                                        </div>
                                    @endif



                                    <form class="edit-order-form" action="{{route('update-order')}}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id" value="{{$order->id}}">
                                    @foreach($cart_items_group_by_date as $date => $groups)
                                        @include('user.order.includes.edit-items')
                                    @endforeach

                                    @if(isset($groups))
                                        <div class="text-center table-next-step-btns">
                                            <button id="messageModalButton" type="button" data-toggle="modal" data-target="#messageModal"  class="back-btn theme-bg open_some">{{ __('Cancel Order') }}</button>
                                            <button type="submit" class="back-btn theme-bg" > {{ __('Save Changed Order') }}</button>
                                        </div>
                                    @else

                                        <p id="open_modal"></p>

                                    @endif
                                    </form>

                                </div>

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
                                                                    <textarea class="form-control" name="message" id="" cols="30" rows="10" placeholder="ваши комментарии"></textarea>
{{--                                                                    <input name="message" class="form-control" type="text" style="border: 1px solid black">--}}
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
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!--==================== Blog Section End ====================-->

    {{-- Modal --}}
    <div class="modal fade show_some_mod" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header d-block text-center">
                    <h4 class="modal-title d-inline-block">{{ __('License Key') }}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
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

    @includeIf('partials.global.common-footer')

@endsection

@section('script')
<script>
    $(document).on('click', '#messageModalButton' ,function() {
        $('#messageModal').show();
    });

    $(document).on('click', '#close-modal' ,function() {
        $('#messageModal').hide();
    });
    var isset_modal=$('#open_modal');
    if (isset_modal.length >= 1) {
        $('#messageModal').show();
    }
</script>
@endsection

{{--@push('scripts')--}}
{{--    <script>--}}


{{--        $(document).on('change', '.qttotal1', function () {--}}
{{--            if(parseInt($(this).val())> parseInt($(this).attr("data-max")))--}}
{{--            {--}}
{{--                $(this).val($(this).attr("data-max"))--}}
{{--            }else if ($(this).val()< $(this).attr("data-min")){--}}
{{--                 $(this).val($(this).attr("data-min"))--}}
{{--            }--}}

{{--            {--}}
{{--                let total = $(this).attr("data-id")--}}

{{--                $.ajaxSetup({--}}
{{--                    headers: {--}}
{{--                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')--}}
{{--                    }--}}
{{--                });--}}

{{--                $.ajax({--}}
{{--                    url:"{{ route('convert-price') }}",--}}
{{--                    method:"POST",--}}
{{--                    data:{--}}
{{--                        "_token": "{{ csrf_token() }}",--}}
{{--                        price: $(this).attr("data-price")* $(this).val(),--}}
{{--                    },--}}

{{--                    success:function(data)--}}
{{--                    {--}}
{{--                        $("."+total).html(data.price)--}}
{{--                    }--}}

{{--                });--}}
{{--            }--}}





{{--        })--}}





{{--        // $(document).on("click", ".quantity-down", function () {--}}
{{--        //     var pid = $(this).parent().parent().parent().find(".prodid").val();--}}
{{--        //--}}
{{--        //     var itemid = $(this).parent().parent().parent().find(".itemid").val();--}}
{{--        //     var size_qty = $(this)--}}
{{--        //         .parent()--}}
{{--        //         .parent()--}}
{{--        //         .parent()--}}
{{--        //         .find(".size_qty")--}}
{{--        //         .val();--}}
{{--        //--}}
{{--        //     var size_price = $(this)--}}
{{--        //         .parent()--}}
{{--        //         .parent()--}}
{{--        //         .parent()--}}
{{--        //         .find(".size_price")--}}
{{--        //         .val();--}}
{{--        //--}}
{{--        //     var qty = parseInt($("#qty" + itemid).val());--}}
{{--        //--}}
{{--        //     var minimum_qty = $(this)--}}
{{--        //         .parent()--}}
{{--        //         .parent()--}}
{{--        //         .parent()--}}
{{--        //         .find(".minimum_qty")--}}
{{--        //         .val();--}}
{{--        //     $(".gocover").show();--}}
{{--        //     if (qty < 1) {--}}
{{--        //         $("#qty" + itemid).val("1");--}}
{{--        //         $(".gocover").hide();--}}
{{--        //         return false;--}}
{{--        //     } else if (qty < minimum_qty) {--}}
{{--        //         return false;--}}
{{--        //     } else {--}}
{{--        //         $(".gocover").show();--}}
{{--        //--}}
{{--        //         $("#qty" + itemid).val(qty);--}}
{{--        //         $.ajax({--}}
{{--        //             type: "GET",--}}
{{--        //             url: mainurl + "/reducebyone",--}}
{{--        //             data: {--}}
{{--        //                 id: pid,--}}
{{--        //                 itemid: itemid,--}}
{{--        //                 size_qty: size_qty,--}}
{{--        //                 size_price: size_price,--}}
{{--        //             },--}}
{{--        //             success: function (data) {--}}
{{--        //                 if (data.qty >= 1) {--}}
{{--        //                     $.get(mainurl + "/carts", function (response) {--}}
{{--        //                         $(".load_cart").html(response);--}}
{{--        //                     });--}}
{{--        //                 } else {--}}
{{--        //                     return false;--}}
{{--        //                 }--}}
{{--        //             },--}}
{{--        //         });--}}
{{--        //     }--}}
{{--        // });--}}
{{--        //--}}
{{--        //--}}
{{--        //--}}
{{--        //--}}
{{--        // $(document).on("click", ".quantity-up", function () {--}}
{{--        //     var pid = $(this).parent().parent().parent().find(".prodid").val();--}}
{{--        //--}}
{{--        //     var itemid = $(this).parent().parent().parent().find(".itemid").val();--}}
{{--        //     var size_qty = $(this)--}}
{{--        //         .parent()--}}
{{--        //         .parent()--}}
{{--        //         .parent()--}}
{{--        //         .find(".size_qty")--}}
{{--        //         .val();--}}
{{--        //--}}
{{--        //     var size_price = $(this)--}}
{{--        //         .parent()--}}
{{--        //         .parent()--}}
{{--        //         .parent()--}}
{{--        //         .find(".size_price")--}}
{{--        //         .val();--}}
{{--        //--}}
{{--        //     var stck = $("#stock" + itemid).val();--}}
{{--        //     var qty = parseInt($("#qty" + itemid).val());--}}
{{--        //     if (stck != "") {--}}
{{--        //         var stk = parseInt(stck);--}}
{{--        //         if (qty < stk) {--}}
{{--        //             qty++;--}}
{{--        //             $("#qty" + itemid).html(qty);--}}
{{--        //         }--}}
{{--        //     } else {--}}
{{--        //         qty++;--}}
{{--        //         $("#qty" + itemid).html(qty);--}}
{{--        //     }--}}
{{--        //     $.ajax({--}}
{{--        //         type: "GET",--}}
{{--        //         url: mainurl + "/addbyone",--}}
{{--        //         data: {--}}
{{--        //             id: pid,--}}
{{--        //             itemid: itemid,--}}
{{--        //             size_qty: size_qty,--}}
{{--        //             size_price: size_price,--}}
{{--        //         },--}}
{{--        //         success: function (data) {--}}
{{--        //             $(".gocover").hide();--}}
{{--        //             if (data == 0) {--}}
{{--        //                 toastr.error(lang.cart_out);--}}
{{--        //             } else {--}}
{{--        //                 $.get(mainurl + "/carts", function (response) {--}}
{{--        //                     $(".load_cart").html(response);--}}
{{--        //                 });--}}
{{--        //             }--}}
{{--        //         },--}}
{{--        //     });--}}
{{--        // });--}}
{{--    </script>--}}
{{--@endpush--}}
