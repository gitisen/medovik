@extends('layouts.front')
@section('css')
    <link rel="stylesheet" href="{{asset('assets/front/css/datatables.css')}}">
@endsection
@section('content')
@include('partials.global.common-header')
<!-- breadcrumb -->
<div class="full-row ctm-customer-dashboard_parent">
   <div class="container">
      <div class="row text-center text-white">
         <div class="col-12">
            <h3 class="mb-2 text-white">{{ __('Dashboard') }}</h3>
         </div>
      </div>
   </div>
</div>
<!-- breadcrumb -->
<!--==================== Blog Section Start ====================-->
<div class="full-row ctm-customer-dashboard">
   <div class="container p--16px">

       <h1 class="text-center customer-dashboard-title">{{__('Dashboard')}}</h1>
           <button class="dashboard-sidebar-btn p-a-btn">
               <svg style="width: 24px;height: 16px" xmlns="http://www.w3.org/2000/svg"  viewBox="0 0 24 16" fill="none">
                   <g clip-path="url(#clip0_4793_105543)">
                       <path style="fill: #2C0902" d="M1.125 8.832C0.8 8.832 0.53125 8.7232 0.31875 8.5056C0.10625 8.288 0 8.0128 0 7.68C0 7.3472 0.10625 7.072 0.31875 6.8544C0.53125 6.6368 0.8 6.528 1.125 6.528H22.875C23.2 6.528 23.4688 6.6368 23.6813 6.8544C23.8938 7.072 24 7.3472 24 7.68C24 8.0128 23.8938 8.288 23.6813 8.5056C23.4688 8.7232 23.2 8.832 22.875 8.832H1.125ZM1.125 15.36C0.8 15.36 0.53125 15.2512 0.31875 15.0336C0.10625 14.816 0 14.5408 0 14.208C0 13.8752 0.10625 13.6 0.31875 13.3824C0.53125 13.1648 0.8 13.056 1.125 13.056H22.875C23.2 13.056 23.4688 13.1648 23.6813 13.3824C23.8938 13.6 24 13.8752 24 14.208C24 14.5408 23.8938 14.816 23.6813 15.0336C23.4688 15.2512 23.2 15.36 22.875 15.36H1.125Z" fill="#2C0902"/>
                       <path style="fill: #2C0902" d="M0.31875 1.9776C0.53125 2.1952 0.8 2.304 1.125 2.304H22.875C23.2 2.304 23.4688 2.1952 23.6813 1.9776C23.8938 1.76 24 1.4848 24 1.152C24 0.8192 23.8938 0.543999 23.6813 0.326399C23.4688 0.108799 23.2 0 22.875 0H1.125C0.8 0 0.53125 0.108799 0.31875 0.326399C0.10625 0.543999 0 0.8192 0 1.152C0 1.4848 0.10625 1.76 0.31875 1.9776Z" fill="#2C0902"/>
                   </g>
                   <defs>
                       <clipPath id="clip0_4793_105543">
                           <rect width="24" height="15.36" fill="white"/>
                       </clipPath>
                   </defs>
               </svg>
           </button>
      <div class="row">
         <div class="col-xl-3">
            @include('partials.user.dashboard-sidebar')
         </div>
         <div class="col-xl-9 analytics">
            @if (Session::has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
               {{-- <strong>{{__('Success')}}</strong>  --}}
               {{-- {{Session::get('success')}} --}}
               {{__('Email Verified Successfully')}}
               {{-- <button type="button" class="close" data-dismiss="alert" aria-label="Close"> --}}
               {{-- <span aria-hidden="true">&times;</span> --}}
               {{-- </button> --}}
            </div>
            @endif
            <div class="row">
               <div class="col-lg-6">
                  <div class="widget border-0  widget_categories account-info first-acc-info">
                     <h4 class="widget-title down-line mb-30">{{ __('Account Information') }}</h4>
                     <div class="user-info">
                        <h5 class="title">{{ $user->name }}</h5>
                        <p><span class="user-title">{{ __('Email') }}:</span> {{ $user->email }}</p>
                        @if($user->phone != null)
                        <p><span class="user-title">{{ __('Phone') }}:</span> {{ $user->phone }}</p>
                        @endif
{{--                        @if($user->fax != null)--}}
{{--                        <p><span class="user-title">{{ __('Fax') }}:</span> {{ $user->fax }}</p>--}}
{{--                        @endif--}}
{{--                        @if($user->city != null)--}}
{{--                        <p><span class="user-title">{{ __('City') }}:</span> {{ $user->city }}</p>--}}
{{--                        @endif--}}
{{--                        @if($user->zip != null)--}}
{{--                        <p><span class="user-title">{{ __('Zip') }}:</span> {{ $user->zip }}</p>--}}
{{--                        @endif--}}
                        @if($user->address != null)
                        <p><span class="user-title">{{ __('Address') }}:</span> {{ $user->address }}</p>
                        @endif
                     </div>
                  </div>
               </div>

            </div>
            {{-- Statistic section --}}
            <div class="row">
               <div class="col-lg-6">
                  <div class="widget border-0  widget_categories account-info card c-info-box-area">
                     <div class="c-info-box box2">
                        <p>{{ Auth::user()->orders()->count() }}</p>
                     </div>
                     <div class="c-info-box-content">
                        <h6 class="title">{{ __('Total Orders') }}</h6>
                        <p class="text">{{ __('All Time') }}</p>
                     </div>
                  </div>
               </div>
               <div class="col-lg-6">
                  <div class="widget border-0  widget_categories account-info card c-info-box-area">
                     <div class="c-info-box box1">
                        <p>{{ Auth::user()->orders()->where('status','pending')->count() }}</p>
                     </div>
                     <div class="c-info-box-content">
                        <h6 class="title">{{ __('Pending Orders') }}</h6>
                        <p class="text">{{ __('All Time') }}</p>
                     </div>
                  </div>
               </div>
            </div>
            {{-- Statistic section End--}}
            <div class="row table-responsive-lg ctm-dash-table">
               <div class="col-lg-12">
                  <div class="widget border-0  widget_categories account-info analytics-table">
                     <h4 class="widget-title down-line mb-30">{{ __('Recent Orders') }}</h4>
                     <div class="table-responsive">
                        <table class="table order-table" cellspacing="0" width="100%" id="example">

                           <thead>
                              <tr class="cust-dash-table">
                                 <th>{{ __('#Order') }}</th>
                                 <th>{{ __('Date') }}</th>
                                 <th class="text-center">{{ __('Order Total') }}</th>
                                 <th class="text-center">{{ __('Order Status') }}</th>
                                 <th class="text-center">{{ __('View order') }}</th>
                              </tr>
                           </thead>
                           <tbody>
                           @foreach(Auth::user()->orders()->orderBy('id','desc')->get() as $order)
                              <tr>
                                 <td data-label="{{ __('#Order') }}">
                                    <div>
                                       {{$order->order_number}}
                                    </div>
                                 </td>
                                 <td data-label="{{ __('Date') }}">
                                    <div>
                                       @php
                                          \Carbon\Carbon::setLocale('ru');
                                          setlocale(LC_ALL, 'ru_RU.CP1251', 'rus_RUS.CP1251', 'Russian_Russia.1251');
                                       @endphp
                                       {{\Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $order->created_at)->format('d M Y')}}
                                    </div>
                                 </td>
                                 <td data-label="{{ __('Order Total') }}">
                                    <div>
                                       {{ \PriceHelper::showAdminCurrencyPrice(($order->pay_amount  * $order->currency_value),$order->currency_sign) }}
                                    </div>
                                 </td>
                                 <td data-label="{{ __('Order Status') }}">
                                     @if($order->status == 'on delivery' && $order->shipping == 'pickup')
                                         <div class="order-status {{ $order->status }}">
                                            {{__('Ready for pick up')}}
                                         </div>

                                     @elseif( $order->status == 'declined')
                                         <div class="order-status {{ $order->status }}">
                                             {{__(ucwords($order->status))}}
                                         </div>
                                     @elseif($order->status == 'user_declined')
                                         <div style="background-color: red!important;" class=" order-status">
                                             {{__(ucwords('user declined'))}}
                                         </div>
                                     @elseif($order->status == 'declined')
                                         <div style="background-color: red" class=" order-status">
                                             {{__(ucwords('Declined'))}}
                                         </div>
                                     @else
                                             <div class="order-status {{ $order->status }}">
                                                 {{__(ucwords($order->status))}}
                                             </div>
                                     @endif
                                 </td>
                                 <td class="view_order" data-label="{{ __('View') }}">
                                    <div>
                                       <a class="mybtn1 sm1" href="{{route('user-order',$order->id)}}">
                                          {{ __('View Order') }}
                                       </a>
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
</div>

<!--==================== Blog Section End ====================-->
@includeIf('partials.global.common-footer')
@endsection
@section('script')
    <script src = "{{ asset('assets/front/js/dataTables.min.js') }}" defer ></script>
    <script src = "{{ asset('assets/front/js/user.js') }}" defer ></script>

@endsection

