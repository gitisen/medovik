@extends('layouts.admin')

@section('content')
<div class="content-area dashboard">
    @include('alerts.form-success')

    @if($activation_notify != "")
    <div class="alert validation">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                aria-hidden="true">×</span></button>
        <h3 class="text-center dashboard-verifi-message-content">{!! clean($activation_notify, array('Attr.EnableID' => true)) !!}</h3>

    </div>
    @endif

    @if(Session::has('cache'))

    <div class="alert alert-success validation">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                aria-hidden="true">×</span></button>
        <h3 class="text-center">{{ Session::get("cache") }}</h3>
    </div>

    @endif

    <div class="row row-cards-one cards-part">
        <div class="col-sm-12 col-md-6 col-lg-4 col-xl-4">
            <div class="mycard bg1">
                <div class="left">
                    <h5 class="title">{{ __('Orders Pending!') }} </h5>
                    <span class="number">{{count($pending)}}</span>
                    <a href="{{ route('admin-orders-all') }}?status=pending" class="link">{{ __('View All') }}</a>
                </div>
                <div class="right d-flex align-self-center">
                    <div class="icon">
                        <img src="{{ asset('assets/images/dashboard/dollar.svg') }}" alt="Dollar icon" class="icofont-dollar">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-4 col-xl-4">
            <div class="mycard bg2">
                <div class="left">
                    <h5 class="title">{{ __('Orders Procsessing!') }}</h5>
                    <span class="number">{{count($processing)}}</span>
                    <a href="{{ route('admin-orders-all') }}?status=processing" class="link">{{ __('View All') }}</a>
                </div>
                <div class="right d-flex align-self-center">
                    <div class="icon">
                        <img src="{{ asset('assets/images/dashboard/auto.svg') }}" alt="Procsessing icon" class="icofont-truck-alt">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-4 col-xl-4">
            <div class="mycard bg3">
                <div class="left">
                    <h5 class="title">{{ __('Orders Completed!') }}</h5>
                    <span class="number">{{count($completed)}}</span>
                    <a href="{{ route('admin-orders-all') }}?status=completed" class="link">{{ __('View All') }}</a>
                </div>
                <div class="right d-flex align-self-center">
                    <div class="icon">
                        <i class="icofont-check-circled"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-4 col-xl-4">
            <div class="mycard bg4">
                <div class="left">
                    <h5 class="title">{{ __('Total Products!') }}</h5>
                    <span class="number">{{count($products)}}</span>
                    <a href="{{route('admin-prod-index')}}" class="link">{{ __('View All') }}</a>
                </div>
                <div class="right d-flex align-self-center">
                    <div class="icon">
                        <img src="{{ asset('/assets/images/dashboard/shopping-cart.svg') }}" alt="Shopping cart icon" class="icofont-cart-alt">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-md-6 col-lg-4 col-xl-4">
            <div class="mycard bg5">
                <div class="left">
                    <h5 class="title">{{ __('Total Customers!') }}</h5>
                    <span class="number">{{count($users)}}</span>
                    <a href="{{route('admin-user-index')}}" class="link">{{ __('View All') }}</a>
                </div>
                <div class="right d-flex align-self-center">
                    <div class="icon">
                        <img src="{{ asset('assets/images/dashboard/total-customers.svg') }}" alt="Total customers icon" class="icofont-users-alt-5">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row row-cards-one circles-block">
        <div class="col-xs-12 col-sm-6 col-md-3 col-xl-3 circles-block-item1">
            <div class="card c-info-box-area">
                <div class="c-info-box box1">
                    <p>{{ App\Models\User::where( 'created_at', '>', Carbon\Carbon::now(config('app.timezone_now'))->subDays(30))->get()->count()  }}</p>
                </div>
                <div class="c-info-box-content">
                    <h6 class="title">{{ __('New Customers') }}</h6>
                    <p class="text">{{ __('Last 30 Days') }}</p>
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-sm-6 col-md-3 col-xl-3 circles-block-item2">
            <div class="card c-info-box-area">
                <div class="c-info-box box2">
                    <p>{{ App\Models\User::count() }}</p>
                </div>
                <div class="c-info-box-content">
                    <h6 class="title">{{ __('Total Customers') }}</h6>
                    <p class="text">{{ __('All Time') }}</p>
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-sm-6 col-md-3 col-xl-3 circles-block-item3">
            <div class="card c-info-box-area">
                <div class="c-info-box box3">
                    <p>{{ App\Models\Order::where('status','=','completed')->where( 'created_at', '>', Carbon\Carbon::now(config('app.timezone_now'))->subDays(30))->get()->count()  }}</p>
                </div>
                <div class="c-info-box-content">
                    <h6 class="title">{{ __('Total Sales') }}</h6>
                    <p class="text">За Последние 30 Дней</p>
                </div>
            </div>
        </div>
        <div class="col-xs-12 col-sm-6 col-md-3 col-xl-3 circles-block-item4">
            <div class="card c-info-box-area">
                <div class="c-info-box box4">
                    <p>{{ count($completed) }}</p>
                </div>
                <div class="c-info-box-content">
                    <h6 class="title">{{ __('Total Sales') }}</h6>
                    <p class="text">{{ __('All Time') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row row-cards-one order-customer-tables-part">

        <div class="recent-order-table">
            <div class="card">
                <h5 class="card-header">{{ __('Recent Order(s)') }}</h5>
                <div class="card-body">

                <div class="table-responsive  dashboard-home-table">
                       <!-- <div class="hidden-border"></div> -->
                        <table id="poproducts" class="table-hover dt-responsive" cellspacing="0">
                            <thead>
                                <tr>

                                    <th width="40%">{{ __('Order Number') }}</th>
                                    <th width="40%">{{ __('Order Date') }}</th>
                                    <th width="0%"></th>
                                </tr>
                            </thead>
                            <tbody>
                               @foreach($rorders as $data)
                                <tr>
                                    <td>{{ $data->order_number }}</td>
                                    <td>
                                        <div class="dashboard-last-order-date">
                                            {{ date('Y-m-d',strtotime($data->created_at)) }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="action-list"><a href="{{ route('admin-order-show',$data->id) }}"><i
                                                    class="fas fa-eye"></i> {{ __('Details') }}</a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>

        <div class="recent-customer-table">
                <div class="card">
                        <h5 class="card-header">{{ __('Recent Customer(s)') }}</h5>
                        <div class="card-body">

                             <div class="table-responsive  dashboard-home-table">
                                <!-- <div class="hidden-border"></div>    -->
                                <table id="poproducts" class="table-hover dt-responsive dataTable" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Customer Email') }}</th>
                                            <th colspan="2">{{ __('Joined') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       @foreach($rusers as $data)
                                        <tr>
                                            <td>{{ $data->email }}</td>
                                            <td>
                                                <div class="dashboard-resent-customer-date">
                                                   {{ $data->created_at }}</td>
                                                </div>
                                            <td>
                                                <div class="action-list"><a href="{{ route('admin-user-show',$data->id) }}"><i
                                                            class="fas fa-eye"></i> {{ __('Details') }}</a>
                                                </div>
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

    <div class="row row-cards-one popular-products">

            <div class="col-md-12 col-lg-12 col-sm-12 col-xl-12">
                    <div class="card">
                            <h5 class="card-header">{{ __('Popular Product(s)') }}</h5>
                            <div class="card-body">

                                <div class="table-responsive  dashboard-home-table popular-praducts-positioning">
                                    <!-- <div class="popular-praducts-hidden-border"></div> -->
                                    <table id="poproducts" class="table table-hover dt-responsive" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th class="pop-prod-td-image"><span class="featured-image">{{ __('Featured Image') }}</span></th>
                                                <th class="pop-prod-th-name">{{ __('Name') }}</th>
                                                <th class="pop-prod-th-category">{{ __('Category') }}</th>
                                                <th class="pop-prod-th-price">{{ __('Price') }}</th>
                                                <th class="pop-prod-th-empty"></th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($poproducts as $data)
                                            <tr>
                                            <td class="popular-product-td-image"><div class="pop-prod-part-img"><img src="{{filter_var($data->photo, FILTER_VALIDATE_URL) ? $data->photo:asset('assets/images/products/'.$data->photo)}}" alt="Product image"></div></td>
                                            <td><div class="pop-prod-part-name">{{  mb_strlen(strip_tags($data->name),'UTF-8') > 29 ? mb_substr(strip_tags($data->name),0,29,'UTF-8').'...' : strip_tags($data->name) }}</div></td>
                                            <td>
                                                <div class="d-flex flex-column pop-prod-part-category">
                                                    <span>
                                                        {{ $data->category->name }}
                                                    </span>
                                                         @if(isset($data->subcategory))
                                                          {{ $data->subcategory->name }}
                                                         @endif
                                                    <span>
                                                        @if(isset($data->childcategory))
                                                          {{ $data->childcategory->name }}
                                                        @endif
                                                    </span>
                                                </div>
                                            </td>

                                                <td><div class="pop-prod-part-category"> {{ $data->showPrice() }}</div> </td>

                                                <td class="popular-product-detales">
                                                    <div class="action-list"><a href="{{ route('admin-prod-edit',$data->id) }}"><i
                                                                class="fas fa-eye"></i> {{ __('Details') }}</a>
                                                    </div>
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

    <div class="row row-cards-one recent-products">

            <div class="col-md-12 col-lg-12 col-sm-12 col-xl-12">
                    <div class="card">
                            <h5 class="card-header">{{ __('Recent Product(s)') }}</h5>
                            <div class="card-body">

                                <div class="table-responsive dashboard-home-table recent-praducts-positioning">
                                    <!-- <div class="recent-praducts-hidden-border"></div> -->
                                    <table id="pproducts" class="table table-hover dt-responsive" cellspacing="0" width="100%">
                                            <thead>
                                                    <tr>
                                                        <th class="recent-prod-td-image"><span class="featured-image">{{ __('Featured Image') }}</span></th>
                                                        <th class="recent-prod-th-name">{{ __('Name') }}</th>
                                                        <th class="recent-prod-th-category">{{ __('Category') }}</th>
                                                        <th class="recent-prod-th-price">{{ __('Price') }}</th>
                                                        <th class="recent-prod-th-empty"></th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($pproducts as $data)
                                                    <tr>
                                                    <td><img src="{{filter_var($data->photo, FILTER_VALIDATE_URL) ?$data->photo:asset('assets/images/products/'.$data->photo)}}" alt="Product image"></td>
                                                    <td>{{  mb_strlen(strip_tags($data->name),'UTF-8') > 29 ? mb_substr(strip_tags($data->name),0,29,'UTF-8').'...' : strip_tags($data->name) }}</td>
                                                    <td>
                                                        <div class="d-flex flex-column">
                                                            <span>
                                                                {{ $data->category->name }}
                                                                @if(isset($data->subcategory))
                                                            </span>
                                                                {{ $data->subcategory->name }}
                                                                @endif
                                                                @if(isset($data->childcategory))
                                                            <span>
                                                                {{ $data->childcategory->name }}
                                                                @endif
                                                            </span>
                                                        </div>
                                                    </td>
                                                        <td> {{ $data->showPrice() }} </td>
                                                        <td class="recent-product-detales">
                                                            <div class="action-list"><a href="{{ route('admin-prod-edit',$data->id) }}"><i
                                                                        class="fas fa-eye"></i> {{ __('Details') }}</a>
                                                            </div>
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

    <div class="row row-cards-one statistic-part">

        <div class="col-md-12 col-lg-12 col-sm-12 col-xl-12">
            <div class="card admin-dashboard-convas-parent-wrapper">
                <h5 class="card-header">{{ __('Total Sales in Last 30 Days') }}</h5>
                <div class="card-body admin-dashboard-convas-parent">

                    <canvas id="lineChart"></canvas>

                </div>
            </div>

        </div>

    </div>



</div>

@endsection

@section('scripts')

<script type="text/javascript">

    (function($) {
		"use strict";

    displayLineChart();

    function displayLineChart() {
        var data = {
            labels: [
            {!!$days!!}
            ],
            datasets: [{
                label: "Prime and Fibonacci",
                fillColor: "#FFB74A",
                strokeColor: "transparent",
                pointColor: "#F4CD88",
                pointStrokeColor: "#fff",
                pointHighlightFill: "#fff",
                pointHighlightStroke: "#F4CD88",
                data: [
                {!!$sales!!}
                ]
            }]
        };
        var ctx = document.getElementById("lineChart").getContext("2d");
        var options = {
            responsive: true
        };
        var lineChart = new Chart(ctx).Line(data, options);
    }

    $('.dashboard #poproducts').dataTable( {
      "ordering": false,
          'lengthChange': false,
          'searching'   : false,
          'ordering'    : false,
          'info'        : false,
          'autoWidth'   : false,
          'responsive'  : false,
          'paging'  : false
    } );

    $('.dashboard #pproducts').dataTable( {
      "ordering": false,
      'lengthChange': false,
          'searching'   : false,
          'ordering'    : false,
          'info'        : false,
          'autoWidth'   : false,
          'responsive'  : false,
          'paging'  : false
    } );

    })(jQuery);

</script>

@endsection
