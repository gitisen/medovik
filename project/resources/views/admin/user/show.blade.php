@extends('layouts.admin')

@section('styles')

<style type="text/css">
    .table-responsive {
    overflow-x: hidden;
}
table#example2 {
    margin-left: 10px;
}

</style>

@endsection

@section('content')

                    <div class="content-area customer-details">
                        <div class="mr-breadcrumb">
                            <div class="row">
                                <div class="col-lg-12">
                                        <h4 class="heading">{{ __("Customer Details") }} <a class="add-btn" href="javascript:history.back()"><i class="fas fa-arrow-left"></i> {{ __("Back") }}</a></h4>
                                        <ul class="links">
                                            <li>
                                                <a href="{{ route('admin.dashboard') }}">{{ __("Dashboard") }} </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('admin-user-index') }}">{{ __("Customers") }}</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('admin-user-show',$data->id) }}">{{ __("Details") }}</a>
                                            </li>
                                        </ul>
                                </div>
                            </div>
                        </div>
                            <div class="add-product-content1 customar-details-area add-product-content2">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="product-description">
                                            <div class="body-area">
                                            <div class="row">
                                                    <div class="details-firs-table-block">
                                                    <div class="table-responsive show-table">
                                                        <table class="table custom-table">
                                                            @if (!is_null($data->id))
                                                                <tr>
                                                                    <th>{{ __("ID") }}</th>
                                                                    <td>{{$data->id}}</td>
                                                                </tr>
                                                            @endif
                                                            @if (!is_null($data->name))
                                                                <tr>
                                                                    <th>{{ __("Name") }}</th>
                                                                    <td>{{$data->name}}</td>
                                                                </tr>
                                                            @endif
                                                            @if (!is_null($data->date))
                                                                <tr>
                                                                    <th>{{ __("Date of Birth") }}</th>
                                                                    <td>{{$data->date}}</td>
                                                                </tr>
                                                            @endif
                                                            @if (!is_null($data->email))
                                                                <tr>
                                                                    <th>{{ __("Email") }}</th>
                                                                    <td>{{$data->email}}</td>
                                                                </tr>
                                                            @endif
                                                            @if (!is_null($data->phone))
                                                                <tr>
                                                                    <th>{{ __("Phone") }}</th>
                                                                    <td>{{$data->phone}}</td>
                                                                </tr>
                                                            @endif

                                                        </table>
                                                        </div>
                                                    </div>
                                                    <div class="details-second-table-block">
                                                    <div class="table-responsive show-table">
                                                    <table class="table custom-table">
                                                            @if (!is_null($data->address))
                                                                <tr>
                                                                    <th>{{ __("Address") }}</th>
                                                                    <td>{{$data->address}}</td>
                                                                </tr>
                                                            @endif
                                                            <tr>
                                                                <th>{{ __("Joined") }}</th>
                                                                @php
                                                                    Carbon\Carbon::setLocale('ru')
                                                                @endphp
                                                                <td>{{$data->created_at->diffForHumans()}}</td>

                                                            </tr>
                                                        </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="order-table-wrap">
                                                <div class="order-details-table">
                                                    <div class="mr-table">
                                                        <h4 class="title">{{ __("Products Ordered") }}</h4>
                                                        <div class="table-responsive">
                                                                <table id="example2" class="table table-hover dt-responsive products-ordered" cellspacing="0" width="1504px">
                                                                    <thead>
                                                                        <tr>
                                                                            <th width="20%">{{ __("# Order ID") }}</th>
                                                                            <th width="20%">{{ __("Purchase Date") }}</th>
                                                                            <th width="20%">{{ __("Amount") }}</th>
                                                                            <th width="20%">{{ __("Status") }}</th>
                                                                            <th width="20%">{{ __("Actions") }}</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach($data->orders as $order)
                                                                        <tr>
                                                                            <td><a href="{{ route('admin-order-invoice',$order->id) }}">{{sprintf("%'.08d", $order->id)}}</a></td>
                                                                            <td>{{ date('Y-m-d h:i:s a',strtotime($order->created_at)) }}</td>
                                                                            <td>{{ \PriceHelper::showOrderCurrencyPrice(($order->pay_amount * $order->currency_value),$order->currency_sign) }}</td>
                                                                            <td>{{ __(ucwords(str_replace('_', ' ', $order->status))) }}</td>
                                                                            <td>
                                                                                <a href=" {{ route('admin-order-show',$order->id) }}" class="view-details">
                                                                                    <i class="fas fa-check"></i>{{ __("Details") }}
                                                                                </a>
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

{{-- MESSAGE MODAL --}}
<div class="sub-categori">
    <div class="modal" id="vendorform" tabindex="-1" role="dialog" aria-labelledby="vendorformLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="vendorformLabel">{{ __("Send Message") }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                </div>
            <div class="modal-body">
                <div class="container-fluid p-0">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="contact-form">
                                <form id="emailreply1">
                                    {{csrf_field()}}
                                    <ul>
                                        <li>
                                            <input type="email" class="input-field eml-val" id="eml1" name="to" placeholder="{{ __("Email") }} *" value="" required="">
                                        </li>
                                        <li>
                                            <input type="text" class="input-field" id="subj1" name="subject" placeholder="{{ __("Subject") }} *" required="">
                                        </li>
                                        <li>
                                            <textarea class="input-field textarea" name="message" id="msg1" placeholder="{{ __("Your Message") }} *" required=""></textarea>
                                        </li>
                                    </ul>
                                    <button class="submit-btn" id="emlsub1" type="submit">{{ __("Send Message") }}</button>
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
    'paging'      : false,
    'lengthChange': false,
    'searching'   : false,
    'ordering'    : false,
    'info'        : false,
    'autoWidth'   : false,
    'responsive'  : false,
    language: {
        'emptyTable': '{{__('No data available in table')}}',
    }
} );

})(jQuery);

</script>


@endsection
