@extends('layouts.vendor')

@section('content')

                    <div class="content-area mini-dashboard">
                        
                            {{-- @if($user->checkWarning())
                                <div class="alert validation text-center mini-dashboard-verification-message">
                                    <h3 class="dashboard-verifi-message-content">{{ $user->displayWarning() }} </h3> <a href="{{ route('vendor-warning',$user->verifies()->where('admin_warning','=','1')->latest('id')->first()->id) }}" class="dashboard-btn-active-now"> {{ __('Verify Now') }} </a>
                                </div>
                            @endif --}}
                        @include('alerts.form-success')
                        <div class="row row-cards-one mini-cards-top">
                                <div class="order-card-item">
                                    <div class="mycard bg1">
                                        <div class="left">
                                            <h5 class="title">{{ __('Orders Pending!') }} </h5>
                                            <span class="number">{{ count($pending) }}</span>
                                            {{-- <a href="{{route('vendor-order-index')}}" class="link">{{ __('View All') }}</a> --}}
                                        </div>
                                        <div class="right d-flex align-self-center">
                                            <div class="icon">
                                            <img src="/assets/images/dashboard/dollar.svg" alt="Currensy icon" class="icofont-dollar">
                                            </div>
                                        </div>
                                    </div>
                                </div>



                                <div class="order-card-item">
                                    <div class="mycard bg2">
                                        <div class="left">
                                            <h5 class="title">{{ __('Orders Processing!') }}</h5>
                                            <span class="number">{{ count($processing) }}</span>
                                            {{-- <a href="{{route('vendor-order-index')}}" class="link">{{ __('View All') }}</a> --}}
                                        </div>
                                        <div class="right d-flex align-self-center">
                                            <div class="icon">
                                                <i class="icofont-truck-alt"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="order-card-item">
                                    <div class="mycard bg3">
                                        <div class="left">
                                            <h5 class="title">{{ __('Orders Completed!') }}</h5>
                                            <span class="number">{{ count($completed) }}</span>
                                            {{-- <a href="{{route('vendor-order-index')}}" class="link">{{ __('View All') }}</a> --}}
                                        </div>
                                        <div class="right d-flex align-self-center">
                                            <div class="icon">
                                                <i class="icofont-check-circled"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="order-card-item">
                                    <div class="mycard bg4">
                                        <div class="left">
                                            <h5 class="title">{{ __('Total Products!') }}</h5>
                                            <span class="number">{{ count($user->products) }}</span>
                                            <a href="{{route('vendor-prod-index')}}" class="link">{{ __('View All') }}</a>
                                        </div>
                                        <div class="right d-flex align-self-center">
                                            <div class="icon">
                                                <i class="icofont-cart-alt"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="order-card-item">
                                    <div class="mycard bg5">
                                        <div class="left">
                                            <h5 class="title">{{ __('Total Item Sold!') }}</h5>
                                            <span class="number">{{ App\Models\VendorOrder::where('user_id','=',$user->id)->where('status','=','completed')->sum('qty') }}</span>
                                        </div>
                                        <div class="right d-flex align-self-center">
                                            <div class="icon">
                                                <i class="icofont-shopify"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="order-card-item">
                                    <div class="mycard bg6">
                                        <div class="left">
                                            <h5 class="title">{{ __('Total Earnings!') }}</h5>
                                            <div class="number mini-dashboard-number-currensy">
                                                <span>{{ App\Models\Product::vendorConvertPrice( App\Models\VendorOrder::where('user_id','=',$user->id)->where('status','=','completed')->sum('price') ) }}</span>
                                                <!-- <img src="/assets/images/dashboard/dollar.svg" alt="Currensy icon" class="icofont-dollar-currensy"> -->
                                            </div>
                                        </div>
                                        <div class="right d-flex align-self-center">
                                            <div class="icon">
                                               <!-- <img src="/assets/images/dashboard/dollar.svg" alt="Currensy icon" class="icofont-dollar"> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
        
                            <div class="form-check">
                                @php $check_user_status=App\Models\User::where('id',Auth::id())->first(); @endphp
                                @if ($check_user_status->active_passive_satatus==1)
                                    <form action="{{ route('vendor-passive-edit') }}" method="get">
                                        @csrf
                                        <input type="hidden" name="start" value='0'>
                                        <button type="submit" class="btn btn-danger mini-dashbourd-btn">{{ __('Close') }}</button>
                                    </form>
                                    <span>{{__('You are open to new orders, if you would like to be closed to new orders, please click on the "Close" button.')}}</span>
                                @endif
                                @if ($check_user_status->active_passive_satatus==0 || $check_user_status->active_passive_satatus==2)
                                    <form action="{{ route('vendor-active-edit') }}" method="get">
                                        @csrf
                                        <input type="hidden" name="stop" value='1'>
                                        <button type="submit" class="btn btn-success mini-dashbourd-btn">{{ __('Start') }}</button>
                                    </form>
                                    <span>{{ __('You are closed for new orders, to open a new order, please click on the `Start` button.')}}</span>
                                @endif



                            </div>
                        <div class="row row-cards-one mini-dashboard-recent-products-part">
                            <div class="mini-dashboard-recent-products">
                                <div class="card">
                                    <h5 class="card-header">{{ __('Recent Product(s)') }}</h5>
                                    <div class="card-body over" style="overflow-x: hidden;">

                                        <div class="table-responsiv dashboard-home-table">
                                            <table id="pproducts" class="table table-hover dt-responsive" cellspacing="0">
                                                <thead>
                                                    <tr>
                                                        <th width="20%">{{ __('Featured Image') }}</th>
                                                        <th width="20%">{{ __('Name') }}</th>
                                                        <th width="20%">{{ __('Category') }}</th>
                                                        <th width="20%">{{ __('Price') }}</th>
                                                        <th width="0.1"></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    {{-- @dd($pproducts) --}}
                                                    @foreach($pproducts as $data)
                                                    <tr>
                                                    <td><img src="{{filter_var($data->photo, FILTER_VALIDATE_URL) ?$data->photo:asset('assets/images/products/'.$data->photo)}}"></td>
                                                    <td>
                                                        <div class="mini-dashboard-pproducts-make-shorter">
                                                            {{  mb_strlen(strip_tags($data->name),'UTF-8') > 29 ? mb_substr(strip_tags($data->name),0,29,'UTF-8').'...' : strip_tags($data->name) }}</td>
                                                        </div>
                                                    <td>
                                                        <div class="d-flex flex-column">
                                                            <span class="mini-dashboard-pproducts-make-shorter">
                                                                {{ $data->category->name }}
                                                            </span>
                                                            <span class="mini-dashboard-pproducts-make-shorter">
                                                                @if(isset($data->subcategory))
                                                                {{ $data->subcategory->name }}
                                                                @endif
                                                            </span>
                                                            <span class="mini-dashboard-pproducts-make-shorter">
                                                                @if(isset($data->childcategory))
                                                                {{ $data->childcategory->name }}
                                                                @endif
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="mini-dashboard-pproducts-make-shorter webkit-box">
                                                                {{ $data->showPrice() }}
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="action-list"><a href="{{ route('vendor-prod-edit',$data->id) }}"><i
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
                            <div class="mini-dashboard-recent-orders">
                                <div class="card">
                                    <h5 class="card-header">{{ __('Recent Order(s)') }}</h5>
                                    <div class="card-body over">

                                        <div class="my-table-responsiv">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <table id="mini-dashboard-recent-order" class="table table-hover dt-responsive" cellspacing="0" >
                                                        <thead>
                                                            <tr>

                                                                <th width="40%">{{ __('Order Number') }}</th>
                                                                <th width="40%">{{ __('Order Date') }}</th>
                                                                <th width="0.1%" style="visibility:hidden">action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
        {{--                                                    @dd($rorders)--}}
                                                            @foreach($rorders as $data)
                                                            <tr>
                                                                <td class="mini-dashboard-pproducts-make-shorter">{{ $data->order_number }}</td>
                                                                <td>
                                                                    <div class="mini-dashboard-pproducts-make-shorter webkit-box">
                                                                    {{ date('Y-m-d',strtotime($data->created_at)) }}
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div class="action-list"><a href="{{ route('vendor-order-show',$data->order_number) }}"><i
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
                            </div>
                        </div>

                        <div class="row row-cards-one mini-dashboard-last-part">

                            <div class="col-md-12 col-lg-12 col-xl-12">
                                <div class="card vendor-dashboard-convas-parent-wrapper">
                                    <h5 class="card-header convas-header">{{ __('Total Sales in Last 30 Days') }}</h5>
                                    <div class="card-body vendor-dashboard-convas-parent">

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

    $('#poproducts').dataTable( {
      "ordering": false,
          'lengthChange': false,
          'searching'   : false,
          'ordering'    : false,
          'info'        : false,
          'autoWidth'   : false,
          'responsive'  : true,
          'paging'  : false
    } );

    $('#pproducts').dataTable( {
        "ordering": false,
        'lengthChange': false,
        'searching'   : false,
        'ordering'    : false,
        'info'        : false,
        'autoWidth'   : false,
        'responsive'  : false,
        'paging'  : false,
        'language': {
            'emptyTable': '{{__('No data available in table')}}'
        }
    } );

    $('#mini-dashboard-recent-order').dataTable({
        "ordering": false,
        'lengthChange': false,
        'searching'   : false,
        'ordering'    : false,
        'info'        : false,
        'autoWidth'   : false,
        'responsive'  : false,
        'paging'  : false,
        'language': {
            'emptyTable': '{{__('No data available in table')}}'
        }
    })

    })(jQuery);

</script>

@endsection
