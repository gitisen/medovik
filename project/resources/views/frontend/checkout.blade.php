@extends('layouts.front')
@section('content')
@include('partials.global.common-header')

{{-- <!-- breadcrumb -->
<div class="full-row bg-light overlay-dark py-5" style="background-image: url({{ $gs->breadcrumb_banner ? asset('assets/images/'.$gs->breadcrumb_banner):asset('assets/images/noimage.png') }}); background-position: center center; background-size: cover;">
   <div class="container">
      <div class="row text-center text-white">
         <div class="col-12">
            <h3 class="mb-2 text-white">{{ __('Checkout') }}</h3>
         </div>
         <div class="col-12">
            <nav aria-label="breadcrumb">
               <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
                  <li class="breadcrumb-item"><a href="{{ route('front.index') }}">{{ __('Home') }}</a></li>
                  <li class="breadcrumb-item active" aria-current="page">{{ __('Checkout') }}</li>
               </ol>
            </nav>
         </div>
      </div>
   </div>
</div>
<!-- breadcrumb --> --}}
<!-- Купить сейчас Area Start -->
@php
   $ic=$rubicon;
   $global_time=explode('-', ($global_hours ?? '10:00-17:00'));
@endphp
<section class="checkout ctm-checkout-page">
   <div class="container">
       <div class="col-lg-12">
           <div class="checkout-area mb-0 pb-0">
               <div class="checkout-process">
                   <ul class="nav"  role="tablist">
                       <li class="nav-item">
                           <a class="nav-link active" id="pills-step1-tab" data-toggle="pill"  role="tab" aria-controls="pills-step1" aria-selected="true">
                               <span>{{ __('Address') }}</span>
                           </a>
                       </li>
                       <li class="nav-item">
                           <a class="nav-link disabled" id="pills-step2-tab" data-toggle="pill"  role="tab" aria-controls="pills-step2" aria-selected="false" >
                               <span>{{ __('Orders') }}</span>
                           </a>
                       </li>
                       <li class="nav-item">
                           <a class="nav-link disabled" id="pills-step3-tab" data-toggle="pill" role="tab" aria-controls="pills-step3" aria-selected="false">
                               <span>{{ __('Payment') }}</span>
                           </a>
                       </li>
                   </ul>
               </div>
           </div>
       </div>
      <div class=" checkout-wrappper ctm-checkout-wrapper">

         <div class=" checkout-left-side">
             <form id="checkpay" action="{{route('front.yookassa.submit')}}" method="POST" class="checkoutform">
               @include('includes.form-success')
               @include('includes.form-error')
               {{ csrf_field() }}
               <div class="checkout-area">
                  <div class="tab-content" id="pills-tabContent">
                     <div class="tab-pane fade show active" id="pills-step1" role="tabpanel"
                        aria-labelledby="pills-step1-tab">
                        <div class="content-box">
                           <div class="content">
                              <div class="submit-loader" style="display: none;">
                                 <img src="//geniusocean.com/demo/geniuscart/default/assets/images/loading_large.gif" alt="">
                              </div>
                              <div class="personal-info">
                                 <h5 class="title">
                                    {{ __('Personal Information') }}
                                 </h5>

                                 <div class="personal-info-wrapper">
                                    <div class="personal-info-wrapper-item">
                                       <input type="text" id="personal-name" class="form-control "
                                       name="personal_name" placeholder="{{ __('Enter Your Name')}}"
                                       value="{{ Auth::check() ? (Auth::user()->is_vendor ? Auth::user()->shop_name : Auth::user()->name) : '' }}" >
                                    </div>
                                    <div class="personal-info-wrapper-item">
                                       <input type="email" id="personal-email" class="form-control"
                                       name="personal_email" placeholder="{{ __('Enter Your Email') }}"
                                       value="{{ Auth::check() ? Auth::user()->email : '' }}" {{
                                       Auth::check() ? 'readonly' : '' }}>
                                    </div>
                                 </div>
                                 @if(!Auth::check())
                                 <div class="row">
                                    <div class="col-lg-12 mt-3">
                                        <a href="user/login"> <label for="open-pass">{{ __('Create an account ?') }}</label></a>
                                    </div>
                                 </div>
                                 @endif
                              </div>
                              <div class="billing-address">
                                 {{-- <h5 class="title">{{ __('Billing Details') }}</h5> --}}
                                 <div class="top_address">
                                    <div class="top_address_vendor" >
                                       @if (isset($vendor_info->actual_address))
                                          <input type="text" style="display: none" value="{{$vendor_info->actual_address}}">
                                      @endif
                                    </div>
                                    <div class="top_shop_phone_vendor" >
                                      @if (isset($vendor_info->phone))
                                           <input type="text" style="display: none" value="{{$vendor_info->phone}}">
                                      @endif
                                    </div>
                                   <div class="adresses-wrapper">
                                       <div class="top-adress-item kind-adress {{ $digital == 1 ? 'd-none' : '' }}">
                                           <select class="form-control " id="shipop" name="shipping">
                                               <option value="shipto">{{ __('Delivery') }}</option>
                                               <option value="pickup">{{ __('Pick Up') }}</option>
                                           </select>

                                       </div>
                                       <div class="top-adress-item find_email">
                                           <input class="form-control" type="text" id="shipop_email" name="customer_email"
                                                  placeholder="{{ __('Email') }}"
                                                  value="{{ Auth::check() ? Auth::user()->email : '' }}">
                                           <div class="col-lg-12 d-none find_date_time" id="shipop_vendor_info">
                                               <input type="hidden" value="{{$vendor_info->work_deys}}">
                                               <input type="hidden" value="{{implode('-', $global_time)}}">
                                               <h5>{{ __('Pickup point address') }}</h5>
                                               <p>{{$vendor_info->actual_address}}</p>
                                               <h5>{{ __('Pick-up point opening hours') }}</h5>
                                               <p>{{$vendor_info->work_deys}} {{implode('-', $global_time)}}</p>

                                           </div>
                                       </div>
                                       <div class="top-adress-item find_name">
                                           <input id="find_name" class="form-control" type="text" name="customer_name"
                                                  placeholder="{{ __('Full Name') }}"
                                                  value="{{ Auth::check() ? Auth::user()->name : '' }}">
                                       </div>
                                       <div class="top-adress-item find_address">
                                           <input class="form-control" type="text" id="shipop_address" name="customer_address"
                                                  placeholder="{{ __('Address') }}"
                                                  value="{{ Auth::check() ? Auth::user()->address : '' }}">
                                       </div>
                                       <div class="top-adress-item find_phone">
                                           <input id="find_phone" class="form-control" type="text" name="customer_phone"
                                                  placeholder="{{ __('Phone Number') }}"
                                                  value="{{ Auth::check() ? Auth::user()->phone : '' }}">
                                       </div>
                                       <div class="top-adress-item find_city">
                                           <input class="form-control" id="shipop_sity" type="text" name="customer_city"
                                                  placeholder="{{ $vendor_info->city }}" disabled
                                                  value="{{ __('Moscow') }}">
                                       </div>
                                       <div class="top-adress-item find_index">
                                           <input class="form-control" type="text" id="shipop_postal_code" name="postal_code" placeholder="{{ __('Postal Code') }}" value="{{ Auth::check() ? Auth::user()->postal_code : '' }}">
                                           <select class="input-field form-control shipop_mkad" id="shipop_mkad" name="mkad" placeholder="{{ __('Mkad') }}">
                                               {{-- @if (Auth::check()) --}}

                                               <option value="0">{{ __('Mkad') }}</option>
                                               <option value="1">{{ __('No Mkad') }}</option>
                                               {{-- @endif --}}
                                           </select>
                                       </div>
                                       <div class="top-adress-item">
                                           <p class="delevery_price_own"></p>
                                       </div>
                                   </div>

                                   {{-- @dd($errors) --}}



                                     <div  @if (!isset($user_all_address[0])) class="d-none"  @endif id="shipop_different_adrress">
                                         <div class=" {{ $digital == 1 ? 'd-none' : '' }}">
                                             <div class="">
                                                 <input class="styled-checkbox" id="ship-diff-address" type="checkbox" value="value1">
                                                 <label for="ship-diff-address">{{ __('Ship to a Different Address?') }}</label>
                                             </div>
                                         </div>
                                     </div>
                                     <div class="ship-diff-addres-area d-none">
                                         {{--                                    <h5 class="title">--}}
                                         {{--                                       {{ __('Shipping Details') }}--}}
                                         {{--                                    </h5>--}}



{{--                                         @if (!isset($user_all_address[0]))--}}
{{--                                             <div class="edit-info-area">--}}
{{--                                                 <div class="body">--}}
{{--                                                     <div class="edit-info-area-form">--}}
{{--                                                         <div class="row">--}}
{{--                                                             <div class="col-lg-6">--}}
{{--                                                                 <input type="hidden" name="isset_deferent" id="deferent_addres" value="">--}}
{{--                                                                 <input name="name" type="text" id="new_addres_user" class="input-field form-control border append_user"placeholder="{{ __('Username') }}" value="">--}}
{{--                                                             </div>--}}
{{--                                                             <div class="col-lg-6">--}}
{{--                                                                 <input name="kodhouse" type="text" id="new_addres_user1" class="input-field form-control border append_kodhouse" placeholder="{{ __('Postal Code') }}" value="">--}}
{{--                                                             </div>--}}
{{--                                                         </div>--}}
{{--                                                         <div class="row">--}}
{{--                                                             <div class="col-lg-6">--}}
{{--                                                                 <input name="city" type="text" id="new_addres_user2" class="input-field form-control border" placeholder="{{__('City') }}" value="{{ __('Moscow') }}" disabled>--}}
{{--                                                             </div>--}}
{{--                                                             <div class="col-lg-6">--}}
{{--                                                                 <input name="address" type="text" id="new_addres_user3" class="input-field form-control border append_address"  placeholder="{{ __('Street / Number of the house, apartment, office') }}" value="">--}}
{{--                                                             </div>--}}
{{--                                                         </div>--}}
{{--                                                         <div class="row">--}}
{{--                                                             <div class="col-lg-6">--}}
{{--                                                                 <input name="index" type="text" id="new_addres_user4" class="input-field form-control border append_index" placeholder="{{ __('Index') }}" value="">--}}
{{--                                                             </div>--}}
{{--                                                             <div class="append_mkad">--}}

{{--                                                             </div>--}}
{{--                                                             <div class="col-lg-6">--}}
{{--                                                                 <select class="input-field new_mkad form-control" id="new_addres_user5" name="mkad_sec" placeholder="{{ __('Mkad') }}">--}}

{{--                                                                     <option value="0">{{ __('Mkad') }}</option>--}}
{{--                                                                     <option value="1">{{ __('No Mkad') }}</option>--}}
{{--                                                                 </select>--}}
{{--                                                             </div>--}}
{{--                                                         </div>--}}
{{--                                                     </div>--}}
{{--                                                 </div>--}}
{{--                                             </div>--}}
{{--                                         @else--}}



                                             @if(true)
                                             @foreach ($user_all_address as $key => $item)
                                                 <div class="all_address d-none">
                                                     <div class="info_block" id="form_block_info" style="display:block;">
                                                         <div class="form-check position-relative">
                                                             <input name="name_user" style="display:none!important;" type="text" id="vsfdsd" class="input-field form-control border append_user" placeholder="{{ __('Name') }}" value="">
                                                             <input name="kodhouse" style="display:none!important;" type="text" class="d-none input-field form-control border append_kodhouse"     placeholder="{{ __('Damafon') }}" value="">
                                                             <input name="address" type="text" style="display:none!important;" class="input-field form-control border append_address"       placeholder="{{ __('Street / Number of the house, apartment, office') }}" value="">
                                                             <input name="index" type="text" style="display:none!important;" class="input-field form-control border append_index"           placeholder="{{ __('Index') }}" value="">
                                                             <input type="checkbox"  style="display:block!important;" class="check_address_checkout" name="scales">
                                                             <span class="diff-addr-checkmark"></span>
                                                             <h5 class="widget-title down-line">{{ __('Address') }} {{$key+1}}</h5>
                                                         </div>
                                                         <div class="d-flex flex-wrap addres_information">
                                                             <div class="addres_information-item">
                                                                 <span>{{ __('Name') }}</span> -
                                                                 <p class="p_name">{{$item->name}}</p>
                                                             </div>
                                                             <div class="addres_information-item">
                                                                 <span>{{ __('Address') }}</span> -
                                                                 <p class="p_address">{{$item->address}}</p>
                                                             </div>
                                                             <div class="addres_information-item">
                                                                 <span>{{ __('Index') }} </span> -
                                                                 <p class="p_index">{{$item->index}}</p>
                                                             </div>
                                                         </div>
                                                         <div class="d-flex flex-wrap addres_information">
                                                             <div class="addres_information-item">
                                                                 <span>{{ __('City') }}</span> -
                                                                 <p class="p_city">{{$item->city}}</p>
                                                             </div>
                                                             @if($item->kodhouse != null)
                                                             <div class="addres_information-item">
                                                                 <span>{{ __('Damafon') }}</span> -
                                                                 <p class="p_kodhouse">{{$item->kodhouse}}</p>
                                                             </div>
                                                             @endif

                                                             <div class="addres_information-item">
                                                                 <span>{{ __('Mkad') }} -</span>
                                                                  <p class="p_mkad_check">{{$item->mkad==0 ? __('Mkad') : __('No Mkad')}}</p>
                                                             </div>
                                                         </div>
                                                         <input type="hidden" class="p_mkad_inp" value="{{$item->mkad==0 ? 0 : 1}}">
                                                     </div>
                                                 </div>
                                             @endforeach
                                         @endif

                                     </div>
                                    <div class="order-note find_order">
                                       <div class="">
                                          <div class="">
{{--                                             <input type="text" id="Order_Note" class="form-control Order_Note" name="order_notes" value="" placeholder="{{ __('Order Note') }}" value="{{ old('order_notes')}}">--}}
                                              <textarea class="form-control Order_Note" name="order_notes" value="" id="Order_Note" cols="30" rows="10" placeholder="{{ __('Order Note') }}" value="{{ old('order_notes')}}"></textarea>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>


                              <div class="row">
                                 <div class="col-lg-12">
                                    <div class="bottom-area paystack-area-btn">
                                       <button type="submit" class="mybtn1 mybtn1_visible checkout-form-step-btn">{{ __('Continue') }}</button>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="tab-pane fade show" id="pills-step2" role="tabpanel"
                        aria-labelledby="pills-step2-tab">
                        <div class="content-box">
                           <div class="content">
                              <div class="order-area">
                                  <div class="form-check form-check1">
                                      <p>Доставка</p>
                                  </div>
                                <div class="append_case-parent">
                                    <div class="append_case">

                                    </div>
                                </div>
                                <div class="uper_section" style="width:100%; justify-content: space-between;">
                                    <div class="form-check details-order">
                                        <p>Детали заказа</p>
                                    </div>
                                     <div class="details-order-titles">
                                         <p>{{__('Product')}}</p>
                                         <p>{{__('Price')}}</p>
                                         <p>{{__('Quantity')}}</p>
                                         <p>{{__('Subtotal')}}</p>
                                         <p>{{__('Date of Order')}}</p>
                                     </div>
                                </div>
                                <div class="d-flex uper_section_mob">
                                 @foreach($products as $key => $product)
                                 @php $num=0;$num++;@endphp
                                 <p>{{$num}}) товар : {{ $product['item']['name'] }}</p>
                                 @endforeach
                                 <p>цена : {{ App\Models\Product::convertPrice($product['item_price']) }}</p>
                                 <p>количество :

                                 @foreach (Session::get('cart')->items as $keypr => $cart_qty)
                                                @if ($key == $keypr)
                                                    <span class="mobile-td">количество</span>
                                                <span class="qttotal">
                                                   @php
                                                         $qty_prod= $cart_qty['qty'];
                                                         $test=explode(' ',$product['item']['measure']);
                                                         if ($test[1] == 'Gram' || $test[1] == 'Грамм') {
                                                            $prod_measure=$test[0];
                                                            $answer=$qty_prod * $prod_measure;
                                                            echo $answer.' '.$test[1];
                                                         }
                                                         if ($test[1] == 'Piece' || $test[1] == 'Штука') {
                                                            $prod_measure=$test[0];
                                                            $answer=$qty_prod * $prod_measure;
                                                            echo $answer.' '.$test[1];
                                                         }
                                                   @endphp
                                                </span>
                                                @endif
                                             @endforeach
                                 </p>
                                 <p>Промежуточный итог : {{ App\Models\Product::convertPrice($product['price']) }}</p>

                                </div>
                                  @php
                                    $keys = isset($products)?range(0,count($products)-1):null;
                                    $keysJson = json_encode($keys);
                                    $stepp = 0;
                                  @endphp
                                 @foreach($products as $key => $product)

                                    <div class="order-item checkout_blok" data-prod-item="{{$key}}" style="align-items: center;">
                                       <div class="product-img">
                                          <div class="d-flex">
                                              <a target="_blank" href="{{ route('front.product', $product['item']['slug']) }}">
                                             <img src=" {{ asset('assets/images/products/'.$product['item']['photo']) }}"
                                                height="80" width="80" class="p-1"></a>
                                          </div>
                                          <p class="name text-dots">{{ $product['item']['name'] }}</p>
                                       </div>
                                       <div class="product-content d-flex" style="justify-content:space-around;">
                                           <span class="mobile-td">цена</span>
                                          <p class="product-content-price">{{ App\Models\Product::convertPrice($product['item_price']) }}</p>
                                          <div class="quantity d-flex">
                                             @foreach (Session::get('cart')->items as $keypr => $cart_qty)
                                                @if ($key == $keypr)
                                                      <span class="mobile-td">количество</span>
                                                <span class="qttotal">
                                                   @php
                                                         $qty_prod= $cart_qty['qty'];
                                                         $test=explode(' ',$product['item']['measure']);
                                                         if ($test[1] == 'Gram' || $test[1] == 'Грамм') {
                                                            $prod_measure=$test[0];
                                                            $answer=$qty_prod * $prod_measure;
                                                            echo $answer.' '.__('Gram');
                                                         }
                                                         if ($test[1] == 'Piece' || $test[1] == 'Штука') {
                                                            $prod_measure=$test[0];
                                                            $answer=$qty_prod * $prod_measure;
                                                            echo $answer.' '.__('Piece');
                                                         }
                                                   @endphp
                                                </span>
                                                @endif
                                             @endforeach
                                          </div>
                                          <div class="total-price d-flex">
                                              <span class="mobile-td">Промежуточный итог</span>
                                             <p>
                                                {{ App\Models\Product::convertPrice($product['price']) }}
                                                <small>{{ $product['discount'] == 0 ? '' : '('.$product['discount'].'% '.('Off').')' }}</small>
                                             </p>
                                          </div>
                                       </div>
                                       @php
                                          $prod_exp= explode(' ',$product['date']);
                                          if (isset($prod_exp[1])) {
                                             $min_time = $global_time[0] ?? substr($vendor_info->start_time,0,-3);
                                             $max_time = $global_time[1] ?? substr($vendor_info->end_time,0,-3);
                                             $min_hour = explode(':', $min_time)[0] ?? 0;
                                             $min_minute = explode(':', $min_time)[1] ?? 0;
                                             $max_hour = explode(':', $max_time)[0] ?? 0;
                                             $max_minute = explode(':', $max_time)[1] ?? 0;
                                          }

                                       @endphp
                                       <div class="find_allprod_infos">
                                             <input
                                             type="hidden"
                                             class="key"
                                             value="{{$key}}"
                                             attr-one="{{ $min_time }}"
                                             attr-sec="{{ $max_time }}"
                                             attr-thre="{{ $prod_exp[0] }}">
                                       </div>

                                       <div class="d-flex flex-column disable_d_y_h_sec time-input-container">
                                           <span class="mobile-td">День заказа</span>
                                          <input type="hidden" class="individum_key" value="{{$key}}">
                                          <input class="min_val" type="hidden" value="{{ substr($vendor_info->start_time,0,-3) }}">
                                          <input class="max_val" type="hidden" value="{{ substr($vendor_info->end_time,0,-3)   }}">
                                          <p class="start_s d-none" style="margin-top: 8px;margin-left: -13px;margin-right: 10px;">{{__('C')}}</p>
                                         <div class="ctm-times position-relative">
                                             <div name="" class="check-time d-flex">
                                                 <div class="time-parent">
                                                     <div class="time-from time-child">
                                                         <img src="/assets/images/TimeCircle.png" alt="">
                                                         <span class="time-from-text">
                                                            {{$min_time}}
                                                         </span>

                                                     </div>
                                                     <div class="time-to time-child">
                                                         <img src="/assets/images/TimeCircle.png" alt="">
                                                         <span class="time-to-text">
                                                            {{$max_time}}
                                                         </span>
                                                     </div>
                                                 </div>
                                             </div>
                                             <div class="time-items from-time">
                                                <ul class="time-items-hours">
                                                   @for($i=0; $i<24; $i++)
                                                      @if($i >= $min_hour && $i <= $max_hour)
                                                         <li class="hour from-hour position-relative{{$i == $min_hour ? ' active' : ''}}">{{$i<10 ? '0'.$i : $i}}</li>
                                                      @endif
                                                   @endfor
                                                </ul>

                                                <ul class="time-items-minutes">
                                                   @for($i=0; $i<60; $i++)
                                                        <li class="minute from-minute position-relative{{$i == $min_minute ? ' active' : ''}}">{{$i<10 ? '0'.$i : $i}}</li>
                                                   @endfor
                                                </ul>
                                             </div>
                                             <div class="time-items to-time">
                                                <ul class="time-items-hours">
                                                   @for($i=0; $i<24; $i++)
                                                      @if($i >= $min_hour && $i <= $max_hour)
                                                         <li class="hour to-hour position-relative{{$i == $max_hour ? ' active' : ''}}">{{$i<10 ? '0'.$i : $i}}</li>
                                                      @endif
                                                   @endfor
                                                </ul>

                                                <ul class="time-items-minutes">
                                                   @for($i=0; $i<60; $i++)
                                                      <li class="minute to-minute position-relative{{$i == $max_minute ? ' active' : ''}}">{{$i<10 ? '0'.$i : $i}}</li>
                                                   @endfor
                                                </ul>
                                             </div>
                                             <input id="from_time" required onpaste="return false"onkeydown="return false"  type="time" min="{{ $min_time }}" max="{{ $max_time }}" value="{{ $min_time }}" data-attr-date-t="{{ $prod_exp[0] }}"  attr-key="{{$key}}" attr-keydate="{{$product['date']}}" class="time_min form-control date_del_or_pickup_min d-none">
                                                <p class="start_s d-none"style="margin-top: 7px;margin-left: -21px;margin-right: 10px;">{{__('До')}}</p>
                                             <input id="to_time" required onpaste="return false"onkeydown="return false" type="time" min="{{ $min_time }}" max="{{ $max_time }}" value="{{ $max_time }}" data-attr-date-t="{{ $prod_exp[0] }}" data-attr-min="{{ $global_time[0] ?? substr($vendor_info->start_time,0,-3) }}" attr-key="{{$key}}" class="time_max form-control date_del_or_pickup_max d-none">
                                         </div>

                                         <div class="ctm-inputDate datepicker">
                                             <input required onpaste="return false"onkeydown="return false" attr-one="{{$key}}" id="localizatedata{{$stepp++}}" class="key1 date_del_or_pickup form-control"   attr-key-date="{{$key}}"
                                                    {{--minDate="{{ $prod_exp[0] }}"--}}
                                                    minDate="{{\Carbon\Carbon::now(config('app.timezone_now'))->addDays(\App\Helpers\OrderHelper::add_day_for_order_item($product['item']['ship']))->toDateString()}}"
                                                    value="{{ date("d.m.Y", strtotime($prod_exp[0])) }}"
                                                    attr-date-full="{{$product['date']}}">
                                             <svg xmlns="http://www.w3.org/2000/svg" width="20" height="22" viewBox="0 0 20 22" fill="none">
                                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M0.34375 8.4043C0.34375 7.99008 0.679536 7.6543 1.09375 7.6543H18.9177C19.3319 7.6543 19.6677 7.99008 19.6677 8.4043C19.6677 8.81851 19.3319 9.1543 18.9177 9.1543H1.09375C0.679536 9.1543 0.34375 8.81851 0.34375 8.4043Z" fill="#2C0902"/>
                                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M13.6914 12.3096C13.6914 11.8954 14.0272 11.5596 14.4414 11.5596H14.4507C14.8649 11.5596 15.2007 11.8954 15.2007 12.3096C15.2007 12.7238 14.8649 13.0596 14.4507 13.0596H14.4414C14.0272 13.0596 13.6914 12.7238 13.6914 12.3096Z" fill="#2C0902"/>
                                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M9.25391 12.3096C9.25391 11.8954 9.58969 11.5596 10.0039 11.5596H10.0132C10.4274 11.5596 10.7632 11.8954 10.7632 12.3096C10.7632 12.7238 10.4274 13.0596 10.0132 13.0596H10.0039C9.58969 13.0596 9.25391 12.7238 9.25391 12.3096Z" fill="#2C0902"/>
                                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M4.80469 12.3096C4.80469 11.8954 5.14047 11.5596 5.55469 11.5596H5.56395C5.97817 11.5596 6.31395 11.8954 6.31395 12.3096C6.31395 12.7238 5.97817 13.0596 5.56395 13.0596H5.55469C5.14047 13.0596 4.80469 12.7238 4.80469 12.3096Z" fill="#2C0902"/>
                                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M13.6914 16.1963C13.6914 15.7821 14.0272 15.4463 14.4414 15.4463H14.4507C14.8649 15.4463 15.2007 15.7821 15.2007 16.1963C15.2007 16.6105 14.8649 16.9463 14.4507 16.9463H14.4414C14.0272 16.9463 13.6914 16.6105 13.6914 16.1963Z" fill="#2C0902"/>
                                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M9.25391 16.1963C9.25391 15.7821 9.58969 15.4463 10.0039 15.4463H10.0132C10.4274 15.4463 10.7632 15.7821 10.7632 16.1963C10.7632 16.6105 10.4274 16.9463 10.0132 16.9463H10.0039C9.58969 16.9463 9.25391 16.6105 9.25391 16.1963Z" fill="#2C0902"/>
                                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M4.80469 16.1963C4.80469 15.7821 5.14047 15.4463 5.55469 15.4463H5.56395C5.97817 15.4463 6.31395 15.7821 6.31395 16.1963C6.31395 16.6105 5.97817 16.9463 5.56395 16.9463H5.55469C5.14047 16.9463 4.80469 16.6105 4.80469 16.1963Z" fill="#2C0902"/>
                                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M14.0469 0.25C14.4611 0.25 14.7969 0.585786 14.7969 1V4.29078C14.7969 4.70499 14.4611 5.04078 14.0469 5.04078C13.6327 5.04078 13.2969 4.70499 13.2969 4.29078V1C13.2969 0.585786 13.6327 0.25 14.0469 0.25Z" fill="#2C0902"/>
                                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M5.96875 0.25C6.38296 0.25 6.71875 0.585786 6.71875 1V4.29078C6.71875 4.70499 6.38296 5.04078 5.96875 5.04078C5.55454 5.04078 5.21875 4.70499 5.21875 4.29078V1C5.21875 0.585786 5.55454 0.25 5.96875 0.25Z" fill="#2C0902"/>
                                                 <path fill-rule="evenodd" clip-rule="evenodd" d="M1.76749 3.22937C2.76914 2.2772 4.16751 1.8291 5.77096 1.8291H14.2383C15.8457 1.8291 17.2449 2.27686 18.2448 3.23009C19.2504 4.18867 19.7548 5.56549 19.75 7.22317V16.3474C19.75 18.0051 19.243 19.3834 18.2371 20.3438C17.2366 21.2991 15.8377 21.7499 14.229 21.7499H5.77096C4.16301 21.7499 2.76302 21.2898 1.76225 20.3198C0.757741 19.3462 0.25 17.9507 0.25 16.2718V7.22213C0.25 5.5633 0.760038 4.18705 1.76749 3.22937ZM2.80096 4.31654C2.1571 4.9286 1.75 5.87387 1.75 7.22213V16.2718C1.75 17.6472 2.1594 18.6158 2.8062 19.2427C3.45673 19.8732 4.44222 20.2499 5.77096 20.2499H14.229C15.5663 20.2499 16.5528 19.878 17.2013 19.2589C17.8444 18.6448 18.25 17.6968 18.25 16.3474V7.22213L18.25 7.21982C18.2541 5.87097 17.8507 4.92673 17.2098 4.31582C16.5631 3.69931 15.5768 3.3291 14.2383 3.3291H5.77096C4.43772 3.3291 3.45061 3.69897 2.80096 4.31654Z" fill="#2C0902"/>
                                             </svg>
                                         </div>
                                       </div>

                                       <button class='delete_prod_in_checkout' data-key-attr="{{$key}}">
                                           <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                               <path fill-rule="evenodd" clip-rule="evenodd" d="M17.5605 0.44407C18.1466 1.03023 18.1465 1.98049 17.5603 2.56653L2.56216 17.5605C1.97596 18.1466 1.02561 18.1465 0.439515 17.5603C-0.146583 16.9742 -0.146494 16.0239 0.439714 15.4379L15.4378 0.443871C16.024 -0.142175 16.9744 -0.142086 17.5605 0.44407Z" fill="#2C0902"/>
                                               <path fill-rule="evenodd" clip-rule="evenodd" d="M0.43934 0.439233C1.02513 -0.146411 1.97487 -0.146411 2.56066 0.439233L17.5607 15.4356C18.1464 16.0212 18.1464 16.9707 17.5607 17.5564C16.9749 18.142 16.0251 18.142 15.4393 17.5564L0.43934 2.56004C-0.146447 1.97439 -0.146447 1.02488 0.43934 0.439233Z" fill="#2C0902"/>
                                           </svg>
                                       </button>
                                       <input type="hidden"  class="delete_prod_in_checkout_inp" value="{{$key}}">


                                    </div>
                                 @endforeach

                                 @php
                                    $total=Session::has('cart') ? App\Models\Product::convertPrice(Session::get('cart')->totalPrice) : '0.00' ;

                                 @endphp
                                    <input class="total_price_inp" type="hidden" name="real_price" value="{{Session::get('cart')->totalPrice}}">
                                   <div class="checkout-step2-total">
                                       <div class="">
                                           <p>{{ __('Price') }}</p>
                                           <span class="total_price_inp_show">{{Session::get('cart')->totalPrice}} {{$ic}}</span> </div>
                                       <div class="prod_date">
                                           @php $arr=[];  @endphp
                                           @foreach ($products as $key => $product)
                                               @php
                                                   if (in_array($product['date'],$arr,TRUE)) {
                                                     continue;
                                                   }else{
                                                      array_push($arr,$product['date']);
                                                   }
                                               @endphp
                                               <div class="prod_date__" data-key-d="{{$key}}">
                                                 <div>
                                                     {{ __('Order') }} :
                                                     ({{$product['date']}})
                                                 </div>
                                                   <span class="order_del_pr"></span>
                                               </div>
                                           @endforeach


                                       </div>
                                       <div class="itog">
                                           <p>{{ __('Total') }}</p>
                                           <span id="total-cost" class="total-cost-price"></span>
                                       </div>

                                   </div>

                              </div>
{{--                              <div class="row">--}}
{{--                                 <div class="col-lg-12 mt-3">--}}
{{--                                    <div class="bottom-area">--}}
{{--                                       --}}{{-- <a href="javascript:;" id="step1-btn"--}}
{{--                                          class="mybtn1 mr-3">{{ __('Back') }}</a> --}}
{{--                                       <a href="javascript:;" id="step3-btn"--}}
{{--                                          class="mybtn1">{{ __('Continue') }}</a>--}}
{{--                                    </div>--}}

{{--                              </div>--}}
{{--                               <div class="bottom-area">--}}
{{--                                   --}}{{-- <a href="javascript:;" id="step1-btn"--}}
{{--                                      class="mybtn1 mr-3">{{ __('Back') }}</a> --}}
{{--                                   <a href="javascript:;" id="step3-btn"--}}
{{--                                      class="mybtn1 checkout-steps-btn">{{ __('Continue') }}</a>--}}
{{--                               </div>--}}
{{--                           </div>--}}
                        </div>
                     </div>
                     <div class="tab-pane fade show" id="pills-step3" role="tabpanel"
                        aria-labelledby="pills-step3-tab">
                        <div class="content-box">
                           <div class="content">
                              {{-- <div class="billing-info-area {{ $digital == 1 ? 'd-none' : '' }}">
                                 <h4 class="title">
                                    {{ __('Shipping Info') }}
                                 </h4>
                                 <ul class="info-list">
                                    <li>
                                       <p id="shipping_user"></p>
                                    </li>
                                    <li>
                                       <p id="shipping_location"></p>
                                    </li>
                                    <li>
                                       <p id="shipping_phone"></p>
                                    </li>
                                    <li>
                                       <p id="shipping_email"></p>
                                    </li>
                                 </ul>
                              </div> --}}
{{--                              <div class="payment-information">--}}
{{--                                 <h4 class="title">--}}
{{--                                    {{ __('Payment Info') }}--}}
{{--                                 </h4>--}}
{{--                                 <div class="row">--}}
{{--                                    <div class="col-lg-12">--}}
{{--                                       <div class="nav flex-column" role="tablist"--}}
{{--                                          aria-orientation="vertical">--}}
{{--                                          @foreach($gateways as $gt)--}}
{{--                                             @if($gt->type == 'manual' && $gt->id != 2)--}}
{{--                                                @if($digital == 0 )--}}
{{--                                                   @if ($gt->title =='Stripe')--}}
{{--                                                   <a class="nav-link payment" data-val="" data-show="{{$gt->showForm()}}"--}}
{{--                                                      data-form="{{ $gt->showCheckoutLink() }}"--}}
{{--                                                      data-href="{{ route('front.load.payment',['slug1' => $gt->showKeyword(),'slug2' => $gt->id]) }}"--}}
{{--                                                      id="v-pills-tab{{ $gt->id }}-tab" data-toggle="pill"--}}
{{--                                                      href="#v-pills-tab{{ $gt->id }}" role="tab"--}}
{{--                                                      aria-controls="v-pills-tab{{ $gt->id }}"--}}
{{--                                                      aria-selected="false">--}}
{{--                                                      <div class="icon">--}}
{{--                                                         <span class="radio"></span>--}}
{{--                                                      </div>--}}
{{--                                                      <p>--}}
{{--                                                         {{ $gt->title }}--}}
{{--                                                         @if($gt->subtitle != null)--}}
{{--                                                         <small>--}}
{{--                                                         {{ $gt->subtitle }}--}}
{{--                                                         </small>--}}
{{--                                                         @endif--}}
{{--                                                      </p>--}}
{{--                                                   </a>--}}
{{--                                                   @endif--}}
{{--                                                @endif--}}
{{--                                             @else--}}
{{--                                                @if($gt->id != 2)--}}
{{--                                                   @if ($gt->name =='Stripe')--}}
{{--                                                   <a class="nav-link payment" data-val="{{ $gt->keyword }}" data-show="{{$gt->showForm()}}"--}}
{{--                                                      data-form="{{ $gt->showCheckoutLink() }}"--}}
{{--                                                      data-href="{{ route('front.load.payment',['slug1' => $gt->showKeyword(),'slug2' => $gt->id]) }}"--}}
{{--                                                      id="v-pills-tab{{ $gt->id }}-tab" data-toggle="pill"--}}
{{--                                                      href="#v-pills-tab{{ $gt->id }}" role="tab"--}}
{{--                                                      aria-controls="v-pills-tab{{ $gt->id }}"--}}
{{--                                                      aria-selected="false">--}}
{{--                                                      <div class="icon">--}}
{{--                                                         <span class="radio"></span>--}}
{{--                                                      </div>--}}
{{--                                                      <p>--}}
{{--                                                         {{ $gt->name }}--}}
{{--                                                         @if($gt->information != null)--}}
{{--                                                         <small>--}}
{{--                                                         {{ $gt->getAutoDataText() }}--}}
{{--                                                         </small>--}}
{{--                                                         @endif--}}
{{--                                                      </p>--}}
{{--                                                   </a>--}}
{{--                                                   @endif--}}
{{--                                                @endif--}}
{{--                                             @endif--}}
{{--                                          @endforeach--}}
{{--                                       </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="col-lg-12">--}}
{{--                                       <div class="pay-area d-none">--}}
{{--                                          <div class="tab-content" id="v-pills-tabContent">--}}
{{--                                             @foreach($gateways as $gt)--}}
{{--                                             @if($gt->type == 'manual')--}}
{{--                                             @if($digital == 0)--}}
{{--                                             <div class="tab-pane fade" id="v-pills-tab{{ $gt->id }}"--}}
{{--                                                role="tabpanel"--}}
{{--                                                aria-labelledby="v-pills-tab{{ $gt->id }}-tab">--}}
{{--                                             </div>--}}
{{--                                             @endif--}}
{{--                                             @else--}}
{{--                                             <div class="tab-pane fade" id="v-pills-tab{{ $gt->id }}"--}}
{{--                                                role="tabpanel"--}}
{{--                                                aria-labelledby="v-pills-tab{{ $gt->id }}-tab">--}}
{{--                                             </div>--}}
{{--                                             @endif--}}
{{--                                             @endforeach--}}
{{--                                          </div>--}}
{{--                                       </div>--}}
{{--                                    </div>--}}
{{--                                 </div>--}}
{{--                              </div>--}}
                              <div class="row">
                                 <div class="col-lg-12 mt-3">
                                    <div class="bottom-area">
                                       {{-- <a href="javascript:;" id="step2-btn"
                                          class="mybtn1 mr-3">{{ __('Back') }}</a> --}}
                                       <button type="submit" id="final-btn"
                                          class="mybtn1">{{ __('Continue') }}</button>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               {{-- @dd(Session::get('cart')) --}}
               <input type="hidden" id="shipop_addresss" value="{{ Auth::check() ? Auth::user()->address : '' }}">
               <input type="hidden" id="prod_count" value="{{count($arr)}}">
               <input type="hidden" id="vendor_act_adddres" value="{{$vendor_info->actual_address}}">
               <input type="hidden" name="diff_address" class="diff_address">
               <input type="hidden" id="mkad_price_up" class="mkad_price_down" name="check_mkad" value="">
               <input type="hidden" id="shipping-cost" name="shipping_cost" value="0">
               <input type="hidden" id="packing-cost" name="packing_cost" value="0">
               <input type="hidden" id="shipping-title" name="shipping_title" value="0">
               <input type="hidden" id="packing-title" name="packing_title" value="0">
               <input type="hidden" name="dp" value="{{$digital}}">
               <input type="hidden" id="input_tax" name="tax" value="">
               <input type="hidden" id="input_tax_type" name="tax_type" value="">
               <input type="hidden" name="totalQty" value="{{$totalQty}}">
               <input type="hidden" name="vendor_shipping_id" value="{{ $vendor_shipping_id }}">
               <input type="hidden" name="vendor_packing_id" value="{{ $vendor_packing_id }}">
               <input type="hidden" name="currency_sign" value="{{ $curr->sign }}">
               <input type="hidden" name="currency_name" value="{{ $curr->name }}">
               <input type="hidden" name="currency_value" value="{{ $curr->value }}">
               <input type="hidden" name="total" id="grandtotal" value="{{round($totalPrice * $curr->value,2)}}">
               <input type="hidden" class="append_price_stock" value="{{round($totalPrice * $curr->value,2)}}">
               <input type="hidden" name="style_pay" class="style_pay" value="">
               <input type="hidden" id="tgrandtotal" value="{{round($totalPrice * $curr->value,2)}}">
               <input type="hidden" id="original_tax" value="0">
               <input type="hidden" id="wallet-price" name="wallet_price" value="0">
               <input type="hidden" id="ttotal" value="{{ Session::has('cart') ? App\Models\Product::convertPrice(Session::get('cart')->totalPrice) : '0' }}">
               <input type="hidden" name="coupon_code" id="coupon_code" value="{{ Session::has('coupon_code') ? Session::get('coupon_code') : '' }}">
               <input type="hidden" name="coupon_discount" id="coupon_discount" value="{{ Session::has('coupon') ? Session::get('coupon') : '' }}">
               <input type="hidden" name="coupon_id" id="coupon_id" value="{{ Session::has('coupon') ? Session::get('coupon_id') : '' }}">
               <input type="hidden" name="user_id" id="user_id" value="{{ Auth::guard('web')->check() ? Auth::guard('web')->user()->id : '' }}">
               <input type="hidden" name="user_idv" id="user_idv" value="{{$vendor_info->id}}">
               {{-- @dd(Auth::id()); --}}

            </form>
        </div>
      </div>
          @if(Session::has('cart'))
              <div class=" details_block checkout-right-side">
                  <div class="right-area">
                      <div class="order-box">
                          <h4 class="title">{{ __('Price details') }}</h4>
                          <ul class="order-list">
                              <li>
                                  <p>
                                      {{ __('Sum') }}
                                  </p>
                                  <P>
                                      <b class="cart-total">{{Session::get('cart')->totalPrice}} {{$ic}}</b>
                                      <input type="hidden" class="total_mrp" value="{{Session::get('cart')->totalPrice}}">
                                  </P>
                              </li>
                              <li class="deleveri_price_li">
                                  <p>
                                      {{ __('Delevery Price') }}
                                  </p>
                                  <P>
                                      <span class="total-delev-price"></span>
                                  </P>
                              </li>
                              <li class="tax_show  d-none">
                                  <p>
                                      {{ __('Tax')}}
                                  </p>
                                  <P>
                                      <b> <span class="original_tax">0</span> % </b>
                                  </P>
                              </li>
                              @if(Session::has('coupon'))
                                  <li class="discount-bar">
                                      <p>
                                          {{ __('Discount') }} <span class="dpercent">{{ Session::get('coupon_percentage') == 0 ? '' : '('.Session::get('coupon_percentage').')' }}</span>
                                      </p>
                                      <P>
                                          @if($gs->currency_format == 0)
                                              <b id="discount">{{ $curr->sign }}{{ Session::get('coupon') }}</b>
                                          @else
                                              <b id="discount">{{ Session::get('coupon') }}{{ $curr->sign }}</b>
                                          @endif
                                      </P>
                                  </li>
                              @else
                                  <li class="discount-bar d-none">
                                      <p>
                                          {{ __('Discount') }} <span class="dpercent"></span>
                                      </p>
                                      <P>
                                          <b id="discount">{{ $curr->sign }}{{ Session::get('coupon') }}</b>
                                      </P>
                                  </li>
                              @endif
                          </ul>
                          <div class="total-price">
                              <p>
                                  {{ __('Total') }}
                              </p>
                              <p class="total-cost-dum">
                                  {{-- @if(Session::has('coupon_total'))
                                     @if($gs->currency_format == 0)
                                     <span id="total-cost" class="total-cost-price">{{ $curr->sign }}{{ $totalPrice }}</span>
                                     @else
                                     <span id="total-cost"  class="total-cost-price">{{ $totalPrice }}{{ $curr->sign }}</span>
                                     @endif
                                     @elseif(Session::has('coupon_total1'))
                                     <span id="total-cost"  class="total-cost-price"> {{ Session::get('coupon_total1') }}</span>
                                     @else --}}
                                  <span id="total-cost" class="total-cost-price">{{ App\Models\Product::convertPrice($totalPrice) }}</span>
                                  {{-- @endif --}}
                              </p>
                          </div>

                      </div>
                  </div>
              </div>
          @endif
   </div>
</section>
<!-- Купить сейчас Area End-->
@if(isset($checked))
<!-- LOGIN MODAL -->
<div class="modal fade" id="comment-log-reg1" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="comment-log-reg-Title" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <button type="button" class="close" aria-label="Close">
            <a href="javascript:history.back()"><span aria-hidden="true">&times;</span></a>
            </button>
         </div>
         <div class="modal-body">
            <nav class="comment-log-reg-tabmenu">
               <div class="nav nav-tabs" id="nav-tab" role="tablist">
                  <a class="nav-item nav-link login active" id="nav-log-tab" data-toggle="tab" href="#nav-log" role="tab" aria-controls="nav-log" aria-selected="true">
                  {{ __('Login') }}
                  </a>
                  <a class="nav-item nav-link" id="nav-reg-tab" data-toggle="tab" href="#nav-reg" role="tab" aria-controls="nav-reg" aria-selected="false">
                  {{ __('Register') }}
                  </a>
               </div>
            </nav>
            <div class="tab-content" id="nav-tabContent">
               <div class="tab-pane fade show active" id="nav-log" role="tabpanel" aria-labelledby="nav-log-tab">
                  <div class="login-area">
                     <div class="header-area">
                        <h4 class="title">{{ __('LOGIN NOW') }}</h4>
                     </div>
                     <div class="login-form signin-form">
                        @include('includes.admin.form-login')
                        <form class="mloginform" action="{{ route('user.login.submit') }}" method="POST">
                           {{ csrf_field() }}
                           <div class="form-input">
                              <input type="email" name="email" placeholder="{{ __('Type Email Address') }}" >
                              <i class="icofont-user-alt-5"></i>
                           </div>
                           <div class="form-input">
                              <input type="password" class="Password" name="password" placeholder="{{ __('Type Password') }}" >
                              <i class="icofont-ui-password"></i>
                           </div>
                           <div class="form-forgot-pass">
                              <div class="left">
                                 <input type="hidden" name="modal" value="1">
                                 <input type="checkbox" name="remember"  id="mrp" {{ old('remember') ? 'checked' : '' }}>
                                 <label for="mrp">{{ __('Remember Password') }}</label>
                              </div>
                              <div class="right">
                                 <a id="show-forgot">
                                 {{ __('Forgot Password?') }}
                                 </a>
                              </div>
                           </div>
                           <input id="authdata" type="hidden"  value="{{ __('Authenticating...') }}">
                           <button type="submit" class="submit-btn">{{ __('Login') }}</button>
                           @if(App\Models\Socialsetting::find(1)->f_check == 1 || App\Models\Socialsetting::find(1)->g_check == 1)
                           <div class="social-area">
                              <h3 class="title">{{ __('Or')}}</h3>
                              <p class="text">{{__('Sign In with social media')}}</p>
                              <ul class="social-links">
                                 @if(App\Models\Socialsetting::find(1)->f_check == 1)
                                 <li>
                                    <a href="{{ route('social-provider','facebook') }}">
                                    <i class="fab fa-facebook-f"></i>
                                    </a>
                                 </li>
                                 @endif
                                 @if(App\Models\Socialsetting::find(1)->g_check == 1)
                                 <li>
                                    <a href="{{ route('social-provider','google') }}">
                                    <i class="fab fa-google-plus-g"></i>
                                    </a>
                                 </li>
                                 @endif
                              </ul>
                           </div>
                           @endif
                        </form>
                     </div>
                  </div>
               </div>
               <div class="tab-pane fade" id="nav-reg" role="tabpanel" aria-labelledby="nav-reg-tab">
                  <div class="login-area signup-area">
                     <div class="header-area">
                        <h4 class="title">{{ __('Signup Now') }}</h4>
                     </div>
                     <div class="login-form signup-form">
                        @include('includes.admin.form-login')
                        <form class="mregisterform" action="{{route('user-register-submit')}}" method="POST">
                           @csrf
                           <div class="form-input">
                              <input type="text" class="User Name" name="name" placeholder="{{ __('Full Name') }}">
                              <i class="icofont-user-alt-5"></i>
                           </div>
                           <div class="form-input">
                              <input type="email" class="User Name" name="email" placeholder="{{ __('Email Address') }}">
                              <i class="icofont-email"></i>
                           </div>
                           <div class="form-input">
                              <input type="text" class="User Name" name="phone" placeholder="{{ __('Phone Number') }}">
                              <i class="icofont-phone"></i>
                           </div>
                           <div class="form-input">
                              <input type="text" class="User Name" name="address" placeholder="{{ __('Address') }}">
                              <i class="icofont-location-pin"></i>
                           </div>
                           <div class="form-input">
                              <input type="password" class="Password" name="password" placeholder="{{ __('Password') }}" >
                              <i class="icofont-ui-password"></i>
                           </div>
                           <div class="form-input">
                              <input type="password" class="Password" name="password_confirmation"
                                 placeholder="{{ __('Confirm Password') }}">
                              <i class="icofont-ui-password"></i>
                           </div>
                           <ul class="captcha-area">
                              <li>
                                 <p>
                                    <img class="codeimg1" src="{{asset("assets/images/capcha_code.png")}}" alt="">
                                    <i class="fas fa-sync-alt pointer refresh_code"></i>
                                 </p>
                              </li>
                           </ul>
                           <div class="form-input">
                              <input type="text" class="Password" name="codes" placeholder="{{ __('Enter Code') }}">
                              <i class="icofont-refresh"></i>
                           </div>
                           <input class="mprocessdata" type="hidden" value="{{ __('Processing...') }}">
                           <button type="submit" class="submit-btn">{{ __('Register') }}</button>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- LOGIN MODAL ENDS -->
@endif

@include('partials.global.common-footer')






@endsection

@section('script')
   <script src="https://js.paystack.co/v1/inline.js"></script>
   <script src="https://secure.mlstatic.com/sdk/javascript/v1/mercadopago.js"></script>
   <script src="https://www.2checkout.com/checkout/api/2co.min.js"></script>
   <script src="https://code.jquery.com/ui/1.11.3/jquery-ui.js"></script>
   <script src="https://rawgit.com/jquery/jquery-ui/master/ui/i18n/datepicker-ru.js"></script>
   <script type="text/javascript">


    // $(document).ready(function() {
    //     var $timeContainers = $('.time-input-container');
    //     $timeContainers.each(function() {
    //         var $timeMin = $(this).find('.time_min');
    //         var $timeMax = $(this).find('.time_max');
    //
    //         $timeMin.on('change', function() {
    //
    //             if ($timeMin.val() >= $timeMax.val()) {
    //                 $timeMax.val($timeMin.val());
    //                 $timeMax.trigger('change')
    //             }
    //         });
    //         $timeMax.on('change', function() {
    //
    //             if ($timeMin.val() >= $timeMax.val()) {
    //                 $timeMax.val($timeMin.val());
    //                 $timeMax.trigger('change')
    //             }
    //         });
    //
    //     });
    // });
   
   let minHour = '{{$min_hour}}'
   let minMinute = '{{$min_minute}}'
   let maxHour = '{{$max_hour}}'
   let maxMinute = '{{$max_minute}}'

   $('.time-from').click(function () {
      $(this).toggleClass('border-bottom-left-radius-0')
      $(this).parents('.check-time').siblings('.from-time').toggleClass('d-flex')
   })
   $('.time-to').click(function () {
      $(this).toggleClass('border-bottom-right-radius-0')
      $(this).parents('.check-time').siblings('.to-time').toggleClass('d-flex')
   })

   $(document).ready(function () {
      $(document).on('click','body',function (e){
         if(
            (!$(e.target).hasClass('time-from') &&  $(e.target).parents('.time-from').length < 1)
            && (!$(e.target).hasClass('time-to')
            && $(e.target).parents('.time-to').length < 1)
            && !$($(e.target)).hasClass('hour')
            && !$($(e.target)).hasClass('minute')
            ) {
               $('.time-items').removeClass('d-flex')
               $('.time-from').removeClass('border-bottom-left-radius-0')
               $('.time-to').removeClass('border-bottom-right-radius-0')
         }
      });

      $('.hour, .minute').on('click', function() {
         $(this).parent().children('.active').removeClass('active');
         $(this).addClass('active');
         let grandParent = $(this).parents('.time-items');
         if ($(this).hasClass('from-hour') || $(this).hasClass('from-minute')) {
            let fromHour = grandParent.children('.time-items-hours').children('.active').text();
            let fromMinute = grandParent.children('.time-items-minutes').children('.active').text();
            grandParent.siblings('#from_time').val(fromHour + ':' + fromMinute ?? '00');
            grandParent.siblings('#from_time').attr('value', fromHour + ':' + fromMinute ?? '00');
            grandParent.siblings('#from_time').trigger('change');
            grandParent.siblings('.check-time').find('.time-from-text').text(fromHour + ':' + fromMinute ?? '00');
         }
         if ($(this).hasClass('to-hour') || $(this).hasClass('to-minute')) {
            let toHour = grandParent.children('.time-items-hours').children('.active').text();
            let toMinute = grandParent.children('.time-items-minutes').children('.active').text();
            grandParent.siblings('#to_time').val(toHour + ':' + toMinute ?? '00');
            grandParent.siblings('#to_time').attr('value', toHour + ':' + toMinute ?? '00');
            grandParent.siblings('#to_time').trigger('change');
            grandParent.siblings('.check-time').find('.time-to-text').text(toHour + ':' + toMinute ?? '00');
         }
      })
   })




   // $('a.payment:first').addClass('active');

   // $('.checkoutform').attr('action',$('a.payment:first').attr('data-form'));
   // $($('a.payment:first').attr('href')).load($('a.payment:first').data('href'));


   // var show = $('a.payment:first').data('show');
   // if(show != 'no') {
   //    $('.pay-area').removeClass('d-none');
   // }
   // else {
   //    $('.pay-area').addClass('d-none');
   // }
   // $($('a.payment:first').attr('href')).addClass('active').addClass('show');
</script>
<script type="text/javascript">


    let arr = {{$keysJson}};
    $(function(){
        arr.map(function (val) {
            let minD = $('#localizatedata'+val).attr('minDate');
            let minDate = (minD.split('-'))

            $("#localizatedata"+val).datepicker({
                monthNames : ['Январь','Февраль','Март','Апрель','Май','Июнь','Июль','Август','Сентябрь','Октябрь','Ноябрь','Декабрь'],
                dayNamesMin : ['Вс','Пн','Вт','Ср','Чт','Пт','Сб'],
                format : 'Y-m-d',
                changeYear: true,
                // maxDate: '+0D',
                minDate: new Date(Number(minDate[0]), Number(minDate[1]-1), Number(minDate[2]) ),
                keydown: false
            });
        })



    });








   // $(function(){
   //            $("#localizatedata").datepicker();
   // })
   //
   // $(document).on('click','#localizatedata',function () {
   //    $('.ui-datepicker .ui-datepicker-title').css('color','#fff');
   //    $('#ui-datepicker-div .ui-widget .ui-widget-content').css('border', '1px solid black !important');
   //    $('#ui-datepicker-div .ui-widget .ui-widget-content').css('background', '#fff !important');
   //    $('#ui-datepicker-div .ui-widget .ui-widget-content').css('background', '#fff !important');
   //
   // })
  let iconrub="{{$ic}}";
      if($('.shipop_mkad').val() == 0)
      {
         order_price_=1000;
      }else{
         order_price_=1500;
      }

      $('.delevery_price_own').html('');
      $('.delevery_price_own').html('{{ __('Delevery') }} : '+order_price_+' '+iconrub);



   $(document).on('change','.new_mkad',function(){

      if($('.new_mkad').val() == 0){
         order_price_=1000;
         $('.mkad_price_down').val('');
         $('.mkad_price_down').val(0);
      }else{
         $('.mkad_price_down').val('');
         $('.mkad_price_down').val(1);
         order_price_=1500;
      }
      $('.delevery_price_own').html('');
      $('.delevery_price_own').html('{{ __('Delevery') }} : '+order_price_+' '+iconrub);
      var ord_pr1=$('.order_del_pr');
      var lll=parseFloat(total_price_);
      var total_order_price_ord =  a * order_price_;
      var total_order_price =  lll + total_order_price_ord;

      for (let i = 0; i < ord_pr1.length; i++) {

         $(ord_pr1[i]).html('');
         $(ord_pr1[i]).html(order_price_+' '+iconrub);
      }
      $('.total-delev-price').html('');
      $('.total-delev-price').html(total_order_price_ord+' '+iconrub);
      $('.total-cost-price').html('');
      $('.total-cost-price').html(total_order_price+' '+iconrub);
      $('.total_price').html('');
      $('.total_price').html(total_order_price);
      $('#grandtotal').val('');
      $('#grandtotal').val(total_order_price);
   })


   $(document).on('click',function() {
      $('.validation__').html('');
   })
  var all_info=$('.find_allprod_infos .key');
  var array={};
  if (all_info.length > 0) {
      for (let i = 0; i < all_info.length; i++) {
         array[$(all_info[i]).val()] ={};
         array[$(all_info[i]).val()]['min'] = $(all_info[i]).attr('attr-one');
         array[$(all_info[i]).val()]['max'] = $(all_info[i]).attr('attr-sec');
         array[$(all_info[i]).val()]['date_prod'] = $(all_info[i]).attr('attr-thre');
      }
   }

   var def=1;
   $.ajax({
      type: "GET",
      url: "change_time_and_date",
      data:{ array:array,def:def},
      success:function(data){
      }
   });

   var prod_item=$('.order-item');
   //delet prod
   $('.delete_prod_in_checkout').on('click', function() {
      var prod_key_val=$(this).siblings('.delete_prod_in_checkout_inp').val();
      var prod_item=$(this).parent();
      $.ajax({
         type: "GET",
         url: "delete_prod_cart",
         data:{ prod_key_val:prod_key_val},
         success:function(data){
            if (data.key==1) {
               prod_item.remove();
               const obj = data.products;
               let array=[];
               let array_obj=[];
               var summ = 0;
               for (const key in obj) {
                  summ+= obj[key]['price']
                  array_obj.push(obj[key]['date']);
                  // if (keyofprod == obj[key]['item']['id']) {
                  //     full_date.attr('attr-date-full',obj[key]['date']);
                  //     var date_obj=obj[key]['date'];
                  //     var date_obj_id=obj[key]['item']['id'];
                  // }
               }
                $('.prod_date__').css('display','none');//
                $('.prod_date').html('');//
                if($('#shipop').val() == 'shipto'){
                  if ($("#ship-diff-address").prop('checked')){

                     let pri__ =  $('.check_address_checkout:checked').parents('.info_block').find('.p_mkad_inp')[0];
                     var order_price__
                     if($(pri__).val() == 1){
                           order_price__=1500;
                           $('.mkad_price_down').val('');
                           $('.mkad_price_down').val(1);
                     }else{
                           $('.mkad_price_down').val('');
                           $('.mkad_price_down').val(0);
                           order_price__=1000;
                     }

                  }else {
                     var order_price__
                     if($('.shipop_mkad').val() == 1){
                           order_price__=1500;
                           $('.mkad_price_down').val('');
                           $('.mkad_price_down').val(1);
                     }else{
                           $('.mkad_price_down').val('');
                           $('.mkad_price_down').val(0);
                           order_price__=1000;
                     }
                  }
               }else {
                  order_price__ = 0;
               }
               for (let i = 0; i < array_obj.length; i++) {
                  if (array.indexOf(array_obj[i]) != -1) {
                     continue
                  }else{
                     array.push(array_obj[i]);
                  }
                  $('.prod_date').append('<p class="prod_date__">{{ __('Order') }} : ('+ array_obj[i] +') <span class="order_del_pr">'+ order_price__ + ' '+iconrub+'</span></p>');
               }
               var mrp=$('.total_mrp').val();
               var tatal_mrp=parseFloat(mrp);
               var del_pr = array.length *order_price__;
               var itog_pr = summ + del_pr;
               $('.total_price_inp').val('');
               $('.total_price_inp').val(summ);////////////////////
               $('.total_price_inp_show').html(summ +' '+iconrub);////////////////////
               $('.total_price').html('');
               $('.total_price').html(itog_pr);
               $('.total-cost-price').html('');
               $('.total-cost-price').html(itog_pr +' '+iconrub);//////////////
               $('#grandtotal').val('');
               $('#grandtotal').val(itog_pr);
               $('.total-delev-price').html('');
               $('.total-delev-price').html(del_pr+' '+iconrub);
            }else{
               location.reload();
            }
         }
      });
   });

   var ord_pr1=$('.order_del_pr');
   var order_price_1;
         if($('.shipop_mkad').val() == 0){
            order_price_1=1000;
            $('.mkad_price_down').val('');
            $('.mkad_price_down').val(0);
         }else{
            $('.mkad_price_down').val('');
            $('.mkad_price_down').val(1);
            order_price_1=1500;
         }
   for (let i = 0; i < ord_pr1.length; i++) {
      $(ord_pr1[i]).html('');
      $(ord_pr1[i]).html(order_price_1+' '+iconrub);
   }

   var total_price_=$('.total_price_inp').val()
   $(document).on('change','#shipop_mkad',function(){

       change_order_groups()
       //TODO
   });

   function change_order_groups() {
      var a=$('#prod_count').val();
      var ord_pr=$('.order_del_pr');
      var order_price_;
      if($('.shipop_mkad').val() == 0){
         order_price_=1000;
         $('.mkad_price_down').val('');
         $('.mkad_price_down').val(0);
      }else{
         $('.mkad_price_down').val('');
         $('.mkad_price_down').val(1);
         order_price_=1500;
      }
      $('.delevery_price_own').html('');
      $('.delevery_price_own').html('{{ __('Delevery') }} : '+order_price_+' '+iconrub);

      var lll=parseFloat(total_price_);
      var total_order_price_ord =  a * order_price_;
      var total_order_price =  lll + total_order_price_ord;

      for (let i = 0; i < ord_pr.length; i++) {
         $(ord_pr[i]).html('');
         $(ord_pr[i]).html(order_price_+' '+iconrub);
      }

      $('.total-delev-price').html('');
      $('.total-delev-price').html(total_order_price_ord+' '+iconrub);
      $('.total-cost-price').html('');
      $('.total-cost-price').html(total_order_price+' '+iconrub);
      $('.total_price').html('');
      $('.total_price').html(total_order_price);
      $('#grandtotal').val('');
      $('#grandtotal').val(total_order_price);
      for (let i = 1; i < a.length; i++) {

         $('.total_price_inp').val('')
         $('.total_price_inp').val(total_order_price)
         $('.total_price').html('')
         $('.total_price').html(total_order_price)
         $('.total-cost-price').html('')
         $('.total-cost-price').html(total_order_price+' '+iconrub)
         $('#grandtotal').val('')
         $('#grandtotal').val(total_order_price)
         $('.total-delev-price').html('');
         $('.total-delev-price').html(total_order_price_ord+' '+iconrub);
      }
   }
   $('.date_del_or_pickup').on('change',function() {
      var maxtime=$(this).parent().parent().find('.time_max').val();
      var mintime=$(this).parent().parent().find('.time_min').val();
      // var keyofproddate=$(this).val();
      var keyofprod=$(this).attr('attr-key-date');
      var full_date=$(this);
      let dateArray= ($(this).val()).split('.');
      var keyofproddate = dateArray[2]+'-'+ dateArray[1]+'-'+dateArray[0];
      $.ajax({
         type: "GET",
         url: "change_time_and_date",
         data:{ mintime:mintime,maxtime:maxtime,keyofprod:keyofprod,keyofproddate:keyofproddate },
         success:function(data){
            const obj = data.products;
            let array=[];
            let array_obj=[];
            var sum11 = 0;
            for (const key in obj) {
               sum11+= obj[key]['price']
               array_obj.push(obj[key]['date']);
               if (keyofprod == obj[key]['item']['id']) {
                  full_date.attr('attr-date-full',obj[key]['date']);
                  var date_obj=obj[key]['date'];
                  var date_obj_id=obj[key]['item']['id'];
               }
            }
            $('.prod_date__').css('display','none');
            $('.prod_date').html('');
            if($('#shipop').val() == 'shipto'){
               if ($("#ship-diff-address").prop('checked')){

                  let pri__ =  $('.check_address_checkout:checked').parents('.info_block').find('.p_mkad_inp')[0];
                  var order_price__
                  if($(pri__).val() == 1){
                        order_price__=1500;
                        $('.mkad_price_down').val('');
                        $('.mkad_price_down').val(1);
                  }else{
                        $('.mkad_price_down').val('');
                        $('.mkad_price_down').val(0);
                        order_price__=1000;
                  }

               }else {
                  var order_price__
                  if($('.shipop_mkad').val() == 1){
                        order_price__=1500;
                        $('.mkad_price_down').val('');
                        $('.mkad_price_down').val(1);
                  }else{
                        $('.mkad_price_down').val('');
                        $('.mkad_price_down').val(0);
                        order_price__=1000;
                  }
               }
            }else {
               order_price__ = 0;
            }
            for (let i = 0; i < array_obj.length; i++) {
               if (array.indexOf(array_obj[i]) != -1) {
                  continue
               }else{
                  array.push(array_obj[i]);
               }
               $('.prod_date').append('<p class="prod_date__">{{ __('Order') }} : ('+ array_obj[i] +') <span class="order_del_pr">'+ order_price__ + ' ' +iconrub+'</span></p>');
            }
            var mrp=$('.total_mrp').val();
            var tatal_mrp=parseFloat(mrp);
            var del_pr = array.length *order_price__;
            var itog_pr = sum11 + del_pr;
            $('.total_price_inp').val('');
            $('.total_price_inp').val(itog_pr);
            $('.total_price').html('');
            $('.total_price').html(itog_pr);
            $('.total-cost-price').html('');
            $('.total-cost-price').html(itog_pr+' '+iconrub);
            $('#grandtotal').val('');
            $('#grandtotal').val(itog_pr);
            $('.total-delev-price').html('');
            $('.total-delev-price').html(del_pr+' '+iconrub);
         }
      });
   })
$('.date_del_or_pickup_min').on('change',function(){

   var maxtime=$(this).siblings('.time_max').val();
   var mintime=$(this).val();
   // var keyofproddate=$(this).siblings('.date_del_or_pickup').val();
   // var keyofprod=$(this).siblings('.date_del_or_pickup').attr('attr-key');
   var keyofprod=$(this).attr('attr-key');
   var full_date=$(this).siblings('.date_del_or_pickup');

   var min;
   // var min_time;
   if (mintime != "") {
      if (mintime < this.min) {
         $(this).val(this.min);
         mintime=this.min
      }
      if (mintime > this.max) {
         $(this).val(this.max);
      }
   }

   if (min == 'undefined') {
      mintime=mintime;
   }else{
      mintime=$(this).val();
   }

   $.ajax({
      type: "GET",
      url: "change_time_and_date",
      // data:{ mintime:mintime,maxtime:maxtime,keyofprod:keyofprod,keyofproddate:keyofproddate},
      data:{ mintime:mintime,maxtime:maxtime,keyofprod:keyofprod},
      success:function(data){

         if($('#shipop').val() == 'shipto'){
         const obj = data.products;
         let array=[];
         let array_obj=[];
         var summ = 0;
         for (const key in obj) {
            summ+= obj[key]['price']
            array_obj.push(obj[key]['date']);
            // if (keyofprod == obj[key]['item']['id']) {
            //     full_date.attr('attr-date-full',obj[key]['date']);
            //     var date_obj=obj[key]['date'];
            //     var date_obj_id=obj[key]['item']['id'];
            // }
         }
         $('.prod_date__').css('display','none');
         $('.prod_date').html('');
         var order_price__

         if($('#shipop').val() == 'shipto'){
            if ($("#ship-diff-address").prop('checked')){

                  let pri__ =  $('.check_address_checkout:checked').parents('.info_block').find('.p_mkad_inp')[0];
                  var order_price__
                  if($(pri__).val() == 1){
                     order_price__=1500;
                     $('.mkad_price_down').val('');
                     $('.mkad_price_down').val(1);
                  }else{
                     $('.mkad_price_down').val('');
                     $('.mkad_price_down').val(0);
                     order_price__=1000;
                  }

            }else {
                  var order_price__
                  if($('.shipop_mkad').val() == 1){
                     order_price__=1500;
                     $('.mkad_price_down').val('');
                     $('.mkad_price_down').val(1);
                  }else{
                     $('.mkad_price_down').val('');
                     $('.mkad_price_down').val(0);
                     order_price__=1000;
                  }
            }
         }else {
            order_price__ = 0;
         }

         for (let i = 0; i < array_obj.length; i++) {
            if (array.indexOf(array_obj[i]) != -1) {
               continue
            }else{
               array.push(array_obj[i]);
            }
            $('.prod_date').append('<p class="prod_date__">{{ __('Order') }} : ('+ array_obj[i] +') <span class="order_del_pr">'+ order_price__  + ' '+ iconrub+'</span></p>');
         }

          var mrp=$('.total_mrp').val();
          var tatal_mrp=parseFloat(mrp);
          var del_pr = array.length *order_price__;
          var itog_pr = summ + del_pr;
          $('.total_price_inp').val('');
          $('.total_price_inp').val(summ );////////////////////
          $('.total_price_inp_show').html(summ +' '+iconrub);////////////////////
          $('.total_price').html('');
          $('.total_price').html(itog_pr);
          $('.total-cost-price').html('');
          $('.total-cost-price').html(itog_pr+' '+iconrub);//////////////
          $('#grandtotal').val('');
          $('#grandtotal').val(itog_pr);
          $('.total-delev-price').html('');
          $('.total-delev-price').html(del_pr+' '+iconrub);
          }
      }
   });
})
$('.date_del_or_pickup_max').on('change',function(){
    if ($(this).val() < $(this).siblings('.time_min').val()) {
        // $(this).siblings('.time_min').val($(this).val())

        $(this).val($(this).siblings('.time_min').val())
        // return $(this).siblings('.time_min').val()
    }
   var maxtime;
   maxtime=$(this).val();
   var mintime=$(this).siblings('.time_min').val();
   // var keyofproddate=$(this).parent().siblings('.ctm-inputDate').children('.date_del_or_pickup').val();
   // var keyofprod=$(this).siblings('.date_del_or_pickup').attr('attr-key-date');
    var keyofprod=$(this).attr('attr-key');
   var full_date=$(this).siblings('.date_del_or_pickup');
   var max;
   if (maxtime != "") {
      if (maxtime < this.min) {
         $(this).val(this.min);
      }
      if (maxtime > this.max) {
         $(this).val(this.max);
         maxtime=this.max
      }
   }

   if (max == 'undefined') {
      maxtime=maxtime;
   }else{
      maxtime=$(this).val();
   }
   $.ajax({
      type: "GET",
      url: "change_time_and_date",
      // data:{ mintime:mintime,maxtime:maxtime,keyofprod:keyofprod,keyofproddate:keyofproddate },
      data:{ mintime:mintime,maxtime:maxtime,keyofprod:keyofprod},
      success:function(data) {
          if ($('#shipop').val() != 'pickup'){

          const obj = data.products;
          let array = [];
          let array_obj = [];
          for (const key in obj) {
              array_obj.push(obj[key]['date']);
              if (keyofprod == obj[key]['item']['id']) {
                  full_date.attr('attr-date-full', obj[key]['date']);
                  var date_obj = obj[key]['date'];
                  var date_obj_id = obj[key]['item']['id'];
              }
          }
          $('.prod_date__').css('display', 'none');
          $('.prod_date').html('');
              if($('#shipop').val() == 'shipto'){
                  if ($("#ship-diff-address").prop('checked')){

                      let pri__ =  $('.check_address_checkout:checked').parents('.info_block').find('.p_mkad_inp')[0];
                      var order_price__
                      if($(pri__).val() == 1){
                          order_price__=1500;
                          $('.mkad_price_down').val('');
                          $('.mkad_price_down').val(1);
                      }else{
                          $('.mkad_price_down').val('');
                          $('.mkad_price_down').val(0);
                          order_price__=1000;
                      }

                  }else {
                      var order_price__
                      if($('.shipop_mkad').val() == 1){
                          order_price__=1500;
                          $('.mkad_price_down').val('');
                          $('.mkad_price_down').val(1);
                      }else{
                          $('.mkad_price_down').val('');
                          $('.mkad_price_down').val(0);
                          order_price__=1000;
                      }
                  }
              }else {
                  order_price__ = 0;
              }
          for (let i = 0; i < array_obj.length; i++) {
              if (array.indexOf(array_obj[i]) != -1) {
                  continue
              } else {
                  array.push(array_obj[i]);
              }
              $('.prod_date').append('<p class="prod_date__">{{ __('Order') }} : (' + array_obj[i] + ') <span class="order_del_pr">' + order_price__  + ' ' +  iconrub +'</span> </p>');
          }
          var mrp = $('.total_mrp').val();
          var tatal_mrp = parseFloat(mrp);
          var del_pr = array.length * order_price__;
          var itog_pr = tatal_mrp + del_pr;
          $('.total_price_inp').val('');
          $('.total_price_inp').val(itog_pr);
          $('.total_price').html('');
          $('.total_price').html(itog_pr);
          $('.total-cost-price').html('');
          $('.total-cost-price').html(itog_pr + ' ' + iconrub);
          $('#grandtotal').val('');
          $('#grandtotal').val(itog_pr);
          $('.total-delev-price').html('');
          $('.total-delev-price').html(del_pr + ' ' + iconrub);
      }
      }
   });
})

// $('.time_min').on('input', function() {
//    if ($(this).siblings('.min_val').val() > $(this).val()) {
//       $(this).attr({
//        "min" : $(this).val($(this).siblings('.min_val').val(), ),
//     });
//    }
//    if ($(this).val() > $(this).siblings('.time_max').val()) {
//       $(this).val($(this).siblings('.min_val').val())
//    }
//    var mintime=$(this).val();
//    var maxtime=$(this).siblings('.time_max').val();
//    var keyofprod=$(this).attr('attr-key');
//    var keyofproddate=$(this).attr('data-attr-date-t');


//    $.ajax({
//       type: "GET",
//       url: "change_time_and_date",
//       data:{ mintime:mintime,maxtime:maxtime,keyofprod:keyofprod,keyofproddate:keyofproddate },
//       success:function(data){

//       }
//    });
// });

// $('.time_max').on('input', function() {
//    if ($(this).siblings('.max_val').val() < $(this).val()) {
//       $(this).attr({
//          "max" : $(this).val($(this).siblings('.max_val').val() ),
//       });
//    }

//    if ($(this).val() < $(this).siblings('.time_min').val()) {
//       $(this).val($(this).siblings('.max_val').val())
//    }
//    var mintime=$(this).siblings('.time_min').val();
//    var maxtime=$(this).val();
//    var keyofprod=$(this).attr('attr-key');
//    var keyofproddate=$(this).attr('data-attr-date-t');

//    $.ajax({
//       type: "GET",
//       url: "change_time_and_date",
//       data:{ mintime:mintime,maxtime:maxtime,keyofprod:keyofprod,keyofproddate:keyofproddate },
//       success:function(data){

//       }
//    });
// });



   let top_address_= $('.top_address').children();

   for (let i = 0; i < top_address_.length; i++) {
         // if ($(top_address_[i]).hasClass('find_email')) {
         //    $('.append_case').append(
         //       '<div>'+
         //          ' <p>Email : '+ $($(top_address_[i]).children()[0]).val() +'</p>'+
         //       '</div>'
         //    );
         // }

         if ($(top_address_[i]).hasClass('find_name')) {
            $('.append_case').append(
               '<div class="append_case-item">'+
                // '<img src="/assets/images/location.svg">' +
                    '<p>{{ __('Name') }}</p> : '+ $($(top_address_[i]).children()[0]).val() +
               '</div>'
            );
         }
         if ($(top_address_[i]).hasClass('find_address')) {
            $('.append_case').append(
               '<div class="append_case-item">'+
                // '<img src="/assets/images/schedule.svg">' +
                  '<p>{{ __('Address') }} : '+ $($(top_address_[i]).children()[0]).val() +'</p>'+
               '</div>'
            );
         }

         if ($(top_address_[i]).hasClass('find_phone')) {
            $('.append_case').append(
               '<div class="append_case-item">'+
                  // '<img src="/assets/images/icon.svg">' +
                  '<p>{{ __('Phone') }} : '+ $($(top_address_[i]).children()[0]).val() +'</p>'+
               '</div>'
            );
         }

         if ($(top_address_[i]).hasClass('find_index')) {
            $('.append_case').append(
               '<div class="append_case-item">'+
                // '<img src="/assets/images/postal.svg">' +
                  '<p>{{ __('Postal Code') }} : '+$($(top_address_[i]).children()[0]).val() +'</p>'+
               '</div>'
            );
         }

         if ($(top_address_[i]).hasClass('find_city')) {

            $('.append_case').append(
               '<div class="append_case-item">'+
                // '<img src="/assets/images/location.svg">' +
                  '<p>{{ __('City') }} : '+$($(top_address_[i]).children()[0]).val() +'</p>'+
               '</div>'
            );
         }
   }
   $(".Order_Note").keyup(function() {
      var dInput = this.value;
      $('.p_order').html('');
      $('.append_case-parent').append(
         '<div class="case-message">'+
            '<p class="p_order"><span>Комментарий</span> <span>'+ dInput +'</span></p>'+
         '</div>'
      );
   });

   // $('.append_case').append(
   //    '<div>'+
   //       '<p>Order Note :'+ note_ord +'</p>'+
   //    '</div>'
   // );

   $('.ship-diff-addres-area .check_address_checkout').on('click', function() {

      var $box = $(this);
      var a= $('.ship-diff-addres-area :input')
      for (let i = 0; i < a.length; i++) {
        if ($(a[i]).hasClass('check_address_checkout')) {
            $(a[i]).prop("disabled", false);
        }
      }
      let inputs;
      if ($box.is(":checked")) {
         var group = "input:checkbox[name='" + $box.attr("name") + "']";
         $(group).prop("checked", false);
         $box.prop("checked", true);
         $box.prop("disabled", true);
         inputs=$box.parent().parent().children();
console.log({inputs});
      } else {
         $box.prop("disabled", false);
         $box.prop("checked", false);
      }
      $('.append_case').html('');
      // $('.append_case').append(
      //    '<div>'+
      //       '<p>Доставка</p>'+
      //    '</div>'
      // );
       $('.diff_address').val('different_address')
      var mrp=$('.total_mrp').val();
      var a=$('#prod_count').val();
      var tatal_mrp=parseFloat(mrp);
      var total_order_price_ord;
      var total_order_price;
      var order_price_;
      //  $('.append_case').html('');
      for (let i = 0; i < inputs.length; i++) {
            // if ($(inputs[i]).hasClass('p_mkad')) {
            if ($(inputs[i]).hasClass('p_mkad_inp')) {

               if($(inputs[i]).val() == 1){
                  order_price_=1500;
                  $('.mkad_price_down').val('');
                  $('.mkad_price_down').val(1);
               }else{
                  $('.mkad_price_down').val('');
                  $('.mkad_price_down').val(0);
                  order_price_=1000;
               }
               total_order_price_ord =  a * order_price_;
               total_order_price =  tatal_mrp + total_order_price_ord;


               $('.total_price_inp').val('')
               $('.total_price_inp').val(total_order_price)
               $('.total_price').html('')
               $('.total_price').html(total_order_price)
               $('.total-cost-price').html('')
               $('.total-cost-price').html(total_order_price+' '+iconrub)
               $('.order_del_pr').html('')
               $('.order_del_pr').html(order_price_+' '+iconrub)
               $('#grandtotal').val('')
               $('#grandtotal').val(total_order_price)
               $('.total-delev-price').html('');
               $('.total-delev-price').html(order_price_+' '+iconrub);
               // $('.append_user').val('');
               // $('.append_user').val($(inputs[i]).siblings('.p_name').html());

                  // $(inputs[i]).html();
                // $('.append_case').html('')
                {{--  $('.append_case').append(--}}
                {{--  '<div >'+--}}
                {{--     '<p>{{ __('Mkad') }} : '+ $(inputs[i]).find('.p_mkad_check').html() +'</p>'+--}}
                {{--  '</div>'--}}
                {{--  );--}}


            }
            if ($(inputs[i]).find('.p_name').length > 0) {
                $('.append_user').val('p_name', $(inputs[i]).find('.p_name').html());
               $('.append_user').val($(inputs[i]).find('.p_name').html());
               $('.append_case').append(
               '<div class="other-adress-items">'+
                  '<p><span>{{ __('Name') }} </span> - '+ $(inputs[i]).find('.p_name').html() +'</p>'+
               '</div>'
               );
            }
            if ($(inputs[i]).find('.p_kodhouse').length > 0) {
               $('.append_kodhouse').val('');
               $('.append_kodhouse').val($(inputs[i]).find('.p_kodhouse').html());
               $('.append_case').append(
               '<div class="other-adress-items">'+
                  '<p><span>{{ __('Damafon') }}</span> - '+ $(inputs[i]).find('.p_kodhouse').html() +'</p>'+
               '</div>'
               );
            }
            if ($(inputs[i]).find('.p_index').length > 0) {
                $('.append_index').val('');
                $('.append_index').val($(inputs[i]).find('.p_index').html());
                $('.append_case').append(
                    '<div class="other-adress-items">'+
                    '<p><span>{{ __('Postal Code') }}</span> -  '+ $(inputs[i]).find('.p_index').html() +'</p>'+
                    '</div>'
                );
            }
            if ($(inputs[i]).find('.p_address').length > 0) {
              $('.append_address').val('');
              $('.append_address').val($(inputs[i]).find('.p_address').html());
              $('.append_case').append(
                  '<div class="other-adress-items">'+
                  '<p><span>{{ __('Address') }}</span> - '+ $(inputs[i]).find('.p_address').html() +'</p>'+
                  '</div>'
              );
          }
            if ($(inputs[i]).find('.p_city').length > 0) {
              $('.append_city').val('');
              $('.append_city').val($(inputs[i]).find('.p_city').html());
              $('.append_case').append(
                  '<div class="other-adress-items">'+
                  '<p><span>{{ __('City') }}</span> - '+ $(inputs[i]).find('.p_city').html() +'</p>'+
                  '</div>'
              );
          }




      }
       $('.append_case').append(
           '<div class="other-adress-items">'+
                '<p><span>{{ __('Phone') }}</span> - '+ $("[name='customer_phone']").val()  +'</p>'+
           '</div>'
       );
      $('.delevery_price_own').html('');
      $('.delevery_price_own').html('{{ __('Delevery') }} : '+order_price_+' '+iconrub);

   });




   var coup = 0;
   var pos = {{ $gs->currency_format }};

   @if(isset($checked))

   	$('#comment-log-reg1').modal('show');

   @endif

   var mship = $('.shipping').length > 0 ? $('.shipping').first().val() : 0;
   var mpack = $('.packing').length > 0 ? $('.packing').first().val() : 0;


   var ship_title = $('.shipping').length > 0 ? $('.shipping').first().attr('data-form') : '';
   var pack_title = $('.packing').length > 0 ? $('.packing').first().attr('data-form') : '';


   mship = parseFloat(mship);
   mpack = parseFloat(mpack);

   $('#shipping-cost').val(mship);
   $('#packing-cost').val(mpack);
   $('#shipping-title').val(ship_title);
   $('#packing-title').val(pack_title);

   var ftotal = parseFloat($('#grandtotal').val()) + mship + mpack;
   ftotal = parseFloat(ftotal).toFixed(parseFloat);

   		if(pos == 0){
   			$('#final-cost').html('{{ $curr->sign }}'+ftotal)
   		}
   		else{
   			$('#final-cost').html(ftotal+'{{ $curr->sign }}')
   		}
   		$('#grandtotal').val(ftotal);


   let original_tax = 0;

   	$(document).on('change','#select_country',function(){

   		$(this).attr('data-href');
   		let state_id = 0;
   		let country_id = $('#select_country option:selected').attr('data');
   		let is_state = $('option:selected', this).attr('rel');
   		let is_auth = $('option:selected', this).attr('rel1');
   		let is_user = $('option:selected', this).attr('rel5');
   		let state_url = $('option:selected', this).attr('data-href');
   		if(is_auth == 1 || is_state == 1) {
   			if(is_state == 1){
   				$('.select_state').removeClass('d-none');
   				$.get(state_url,function(response){
   					$('#show_state').html(response.data);
   					if(is_user==1){
   						tax_submit(country_id,response.state);
   					}else{
   						tax_submit(country_id,state_id);
   					}

   				});

   			}else{
   				tax_submit(country_id,state_id);
   				hide_state();
   			}

   		}else{

   			tax_submit(country_id,state_id);
   			hide_state();
   		}

   	});
   	$(document).on('change','#show_state',function(){
   		let state_id = $(this).val();
   		let country_id = $('#select_country option:selected').attr('data');
   		tax_submit(country_id,state_id);
   	});


   	function hide_state(){
   		$('.select_state').addClass('d-none');
   	}


   	$(document).on('ready',function(){

   		let country_id = $('#select_country option:selected').attr('data');
   		let state_id = $('#select_country option:selected').attr('rel2');
   		let is_state = $('#select_country option:selected', this).attr('rel');
   		let is_auth = $('#select_country option:selected', this).attr('rel1');
   		let state_url = $('#select_country option:selected', this).attr('data-href');

   		if(is_auth == 1 && is_state ==1) {
   			if(is_state == 1){
   				$('.select_state').removeClass('d-none');
   				$.get(state_url,function(response){
   					$('#show_state').html(response.data);
   					tax_submit(country_id,response.state);
   				});

   			}else{
   				tax_submit(country_id,state_id);
   				hide_state();
   			}
   		}else{
   			tax_submit(country_id,state_id);
   			hide_state();
   		}
   	});




   	function tax_submit(country_id,state_id){

   		$('.gocover').show();
   		var total = $("#ttotal").val();
   		var ship = 0;
   		$.ajax({
                       type: "GET",
                       url:mainurl+"/country/tax/check",
                       data:{state_id:state_id,country_id:country_id,total:total,shipping_cost:ship},
                       success:function(data){

   							$('#grandtotal').val(data[0]);
   							$('#tgrandtotal').val(data[0]);
   							$('#original_tax').val(data[1]);
   							$('.tax_show').removeClass('d-none');
   							$('#input_tax').val(data[11]);
   							$('#input_tax_type').val(data[12]);
   							$('.original_tax').html(parseFloat(data[1]).toFixed(2));
                               var ttotal = parseFloat($('#grandtotal').val());
                               var tttotal = parseFloat($('#grandtotal').val()) + (parseFloat(mship) + parseFloat(mpack));
                               ttotal = parseFloat(ttotal).toFixed(2);
                               tttotal = parseFloat(tttotal).toFixed(2);
                               $('#grandtotal').val(data[0]+parseFloat(mship) + parseFloat(mpack));
                               if(pos == 0){

   							$('#final-cost').html('{{ $curr->sign }}'+tttotal);
   							$('.total-cost-dum #total-cost').html('{{ $curr->sign }}'+ttotal);
   							}
                               else{

                                   $('#total-cost').html('');
                               $('#final-cost').html(tttotal+'{{ $curr->sign }}');
                               $('.total-cost-dum #total-cost').html(ttotal+'{{ $curr->sign }}');
                               }
   							$('.gocover').hide();
                         }
                 });
   	}




   // Wallet Area Starts

   $('#wallet').on('change',function(){
   	if(this.checked){
   		$('.wallet-box').removeClass('d-none')
   	}else{
   		$('.wallet-box').addClass('d-none')
   	}
   });


   $("#wallet-form").on('submit', function (e) {
   	e.preventDefault();
   		var prev_wallet_price = parseFloat($("#wallet-price").val());
           var val = parseFloat($("#wallet-amount").val());
           var total = $("#grandtotal").val();

               $.ajax({
                       type: "GET",
                       url:mainurl+"/checkout/payment/wallet-check",
                       data:{code:val, total:total, prev_price:prev_wallet_price},
                       success:function(data){
                           if(data == 0){
                           	toastr.error('Insufficient Amount!');
                           }
                           else if(data == 1){
                              toastr.error('Balance Exceeds From Wallet!');
                           }
                           else{
                              $("#wallet-amount").val('');
                              $('#wallet').click();
                              $("#grandtotal").val(data[0].toFixed(2));
                              $("#tgrandtotal").val(data[0].toFixed(2));
                              var wallet_price = parseFloat($("#wallet-price").val());
                              if(wallet_price != 0){
                                 var wprice = data[1] + wallet_price;
                                 $("#wallet-price").val(wprice);
                              }else{
                                 $("#wallet-price").val(data[1]);
                              }
                              $('.wallet-price').removeClass('d-none');
                              if(pos == 0){
                                 $('#wallet-cost').html('{{ $curr->sign }}'+(data[1]+wallet_price));
                                 $('#final-cost').html('{{ $curr->sign }}'+data[0].toFixed(2));
                              }
                              else{
                                 $('#wallet-cost').html((data[1]+wallet_price)+'{{ $curr->sign }}');
                                 $('#final-cost').html(data[0].toFixed(2)+'{{ $curr->sign }}');
                              }
                              $('.shipping').attr('disabled',true);
                              $('.packing').attr('disabled',true);
                              $('#check-coupon-form button').attr('disabled',true);
                              if(data[0] == 0){
                                 $('.checkoutform').attr('action','{{ route('front.wallet.submit') }}');
                                 $('.payment-information').addClass('d-none');
                              }
                                    toastr.success('Successfully Paid From Your Wallet.');
                           }
                         }
                 });

       });

   // Wallet Area Ends
   $('.style_pay').val('');
   $('.style_pay').val(0);
   let boll=false;
   $('#shipop').on('change',function(){

   var val = $(this).val();

   if(val == 'pickup'){
      $('.delevery_price_own').html('');

      var v_act_add=$('#vendor_act_adddres').val();
      $('#shipop_address').val('');
      $('#shipop_address').val(v_act_add);
      $('.form-check1').html('Самовывоз')

      let top_address_= $('.top_address').children();

      $('.append_case').html('');
      $('.append_case').append(
          '<div class="append_case-item">'+
          '<img src="/assets/images/location.svg">'+
          '<p class="">{{$vendor_info->actual_address}}</p>'+
          '</div>',

         '<div class="append_case-item">'+
            {{--'<p>{{__('address')}}</p>'+ --}}
              '<img src="assets/images/TimeCircle.png ">'+
              '<p class="">{{$vendor_info->work_deys}}  {{implode('-', $global_time)}}</p>'+
          '</div>'
         // '<div class="append_case-item">'+
         //    '<p>'+ $($(top_address_[0]).children()[0]).val() +'</p>'+
         // '</div>' +

      );
      $('.deleveri_price_li').addClass('d-none')
      $('.prod_date').addClass('d-none');
      for (let i = 0; i < top_address_.length; i++) {

            if ($(top_address_[i]).hasClass('top_shop_phone_vendor')) {

               $('.append_case').append(
                  '<div class="append_case-item">'+
                     '<img src="/assets/images/case-phone.png">'+
                     '<p class="">'+ $($(top_address_[i]).children()[0]).val() +'</p>'+
                  '</div>'
               );
            }
            if ($(top_address_[i]).hasClass('find_date_time')) {

               $('.append_case').append(
                  '<div class="append_case-item">'+
                     '<p>'+ $($(top_address_[i]).children()[0]).val() +','+ $($(top_address_[i]).children()[1]).val() +'</p>'+
                  '</div>'
               );
            }
      }

       $('.all_ord').addClass('d-none');
       $('#shipop_different_adrress').addClass('d-none');
       $('#shipop_vendor_info').removeClass('d-none');
       $('#shipop_email').addClass('d-none');
       $('#shipop_address').addClass('d-none');
       $('#shipop_sity').addClass('d-none');
       $('#shipop_postal_code').addClass('d-none');
       $('#shipop_mkad').addClass('d-none');
       $('.ship-diff-addres-area').addClass('d-none');
       $('.ship-diff-addres-area input, .ship-diff-addres-area select');
       $('.style_pay').val('');
       $('.style_pay').val(1);
       $('#grandtotal').val('')
       $('#grandtotal').val($('.append_price_stock').val());
       $('.total-cost-price').html();
       $('.total-cost-price').html($('.append_price_stock').val()+' '+iconrub);

   }
   else
   {
      var act_add=$('#shipop_addresss').val();
      $('#shipop_address').val('');
      $('#shipop_address').val(act_add);

      var total_price_=$('#tgrandtotal').val()
      var order_price_;
      if($('.shipop_mkad').val() == 1){
         order_price_=1500;
            $('.mkad_price_down').val('');
            $('.mkad_price_down').val(1);
         }else{
            $('.mkad_price_down').val('');
            $('.mkad_price_down').val(0);
         order_price_=1000;
      }
      $('.delevery_price_own').html('{{ __ ('Delevery') }} : '+order_price_+' '+iconrub);

      var num=0;
      var arr=[];
      var datecheck=$('.date_del_or_pickup');

      for (let i = 0; i < datecheck.length; i++) {
         if ($(datecheck[i]).attr('attr-date-full') != $(datecheck[i-1]).attr('attr-date-full') ) {
         num+=1;
         arr.push(num)
         let count___ = $('#prod_count').val();
            for (let j = 0; j < arr.length; j++) {
               var llll=parseFloat(total_price_);
               var total_order_price =  llll += order_price_ * count___;
               $('.total_price_inp').val('')
               $('.total_price_inp').val(total_order_price)
               $('.total_price').html('')
               $('.total_price').html(total_order_price)
               $('.total-cost-price').html('')
               $('.total-cost-price').html(total_order_price+' '+iconrub)
               $('#grandtotal').val('')
               $('#grandtotal').val(total_order_price)
               $('.deleveri_price_li').removeClass('d-none')
               $('.total-delev-price').html('');
               $('.total-delev-price').html(order_price_*count___ +' '+iconrub);
            }
         }
         else
         {
         }
      }

      let top_address_= $('.top_address').children();

      $('.append_case').html('');
      $('.append_case').append(
         '<div>'+
            '<p>Доставка</p>'+
         '</div>'
      );

      for (let i = 0; i < top_address_.length; i++) {
            if ($(top_address_[i]).hasClass('find_email')) {
               $('.append_case').append(
                  '<div>'+
                     '<p>'+ $($(top_address_[i]).children()[0]).val() +'</p>'+
                  '</div>'
               );
            }
            if ($(top_address_[i]).hasClass('find_name')) {
               $('.append_case').append(
                  '<div>'+
                     '<p>'+ $($(top_address_[i]).children()[0]).val() +'</p>'+
                  '</div>'
               );
            }
            if ($(top_address_[i]).hasClass('find_address')) {
               $('.append_case').append(
                  '<div>'+
                     '<p>'+ $($(top_address_[i]).children()[0]).val() +'</p>'+
                  '</div>'
               );
            }
            if ($(top_address_[i]).hasClass('find_phone')) {
               $('.append_case').append(
                  '<div>'+
                     '<p>'+ $($(top_address_[i]).children()[0]).val() +'</p>'+
                  '</div>'
               );
            }
            if ($(top_address_[i]).hasClass('find_index')) {
               $('.append_case').append(
                  '<div>'+
                     '<p>'+ $($(top_address_[i]).children()[0]).val() +'</p>'+
                  '</div>'
               );
            }
      }
      $('.prod_date').removeClass('d-none');
      $('.style_pay').val('');
      $('.style_pay').val(0);
      $('.all_ord').removeClass('d-none');
      $('#shipop_different_adrress').removeClass('d-none');
      $('#shipop_vendor_info').addClass('d-none');
      $('#shipop_email').removeClass('d-none');
      $('#shipop_address').removeClass('d-none');
      $('#shipop_sity').removeClass('d-none');
      $('#shipop_postal_code').removeClass('d-none');
      if (boll==true) {

         $('.ship-diff-addres-area').removeClass('d-none');
         $('.ship-diff-addres-area input, .ship-diff-addres-area select');
      }

      $('#shipop_mkad').removeClass('d-none');

   }

   });
   $('.shipping').on('click',function(){
   	mship = $(this).val();

   $('#shipping-cost').val(mship);
   var ttotal = parseFloat($('#tgrandtotal').val()) + parseFloat(mship) + parseFloat(mpack);
   ttotal = parseFloat(ttotal).toFixed(2);
   	if(pos == 0){
   			$('#final-cost').html('{{ $curr->sign }}'+ttotal);
   		}
   		else{
   			$('#final-cost').html(ttotal+'{{ $curr->sign }}');
   		}

   $('#shipping-title').val($(this).attr('data-form'));


   $('#grandtotal').val(ttotal);

   })

   $('.packing').on('click',function(){
   	mpack = $(this).val();
   $('#packing-cost').val(mpack);
   var ttotal = parseFloat($('#tgrandtotal').val()) + parseFloat(mship) + parseFloat(mpack);
   ttotal = parseFloat(ttotal).toFixed(2);;


   if(pos == 0){
   	$('#final-cost').html('{{ $curr->sign }}'+ttotal);
   }
   else{
   	$('#final-cost').html(ttotal+'{{ $curr->sign }}');
   }

   $('#packing-title').val($(this).attr('data-form'));

   $('#grandtotal').val(ttotal);

   })

       $("#check-coupon-form").on('submit', function () {
           var val = $("#code").val();
           var total = $("#ttotal").val();
           var ship = 0;
               $.ajax({
                       type: "GET",
                       url:mainurl+"/carts/coupon/check",
                       data:{code:val, total:total, shipping_cost:ship},
                       success:function(data){
                           if(data == 0)
                           {
                           	toastr.error('{{__('Coupon not found')}}');
                               $("#code").val("");
                           }
                           else if(data == 2)
                           {
                           	toastr.error('{{__('Coupon already have been taken')}}');
                               $("#code").val("");
                           }
                           else
                           {
                               $("#check-coupon-form").toggle();
                               $(".discount-bar").removeClass('d-none');

   							if(pos == 0){
   								$('.total-cost-dum #total-cost').html('{{ $curr->sign }}'+data[0]);
   								$('#discount').html('{{ $curr->sign }}'+data[2]);
   							}
   							else{
   								$('.total-cost-dum #total-cost').html(data[0]+'{{ $curr->sign }}');
   								$('#discount').html(data[2]+'{{ $curr->sign }}');
   							}
   								$('#grandtotal').val(data[0]);
   								$('#tgrandtotal').val(data[0]);
   								$('#coupon_code').val(data[1]);
   								$('#coupon_discount').val(data[2]);
   								if(data[4] != 0){
   								$('.dpercent').html('('+data[4]+')');
   								}
   								else{
   								$('.dpercent').html('');
   								}


   							var ttotal = data[6] + parseFloat(mship) + parseFloat(mpack);
   							ttotal = parseFloat(ttotal);
   								if(ttotal % 1 != 0)
   								{
   									ttotal = ttotal.toFixed(2);
   								}

   									if(pos == 0){
   										$('#final-cost').html('{{ $curr->sign }}'+ttotal)
   									}
   									else{
   										$('#final-cost').html(ttotal+'{{ $curr->sign }}')
   									}
   											toastr.success(langg.coupon_found);
   											$("#code").val("");
   											}
   										}
   									});
                 return false;
       });

   // Password Checking

           $("#open-pass").on( "change", function() {
               if(this.checked){
                $('.set-account-pass').removeClass('d-none');
                $('.set-account-pass input');
                $('#personal-email');
                $('#personal-name');
               }
               else{
                $('.set-account-pass').addClass('d-none');
                $('.set-account-pass input');
                $('#personal-email');
                $('#personal-name');

               }
           });

   // Password Checking Ends


   // Shipping Address Checking


            $("#ship-diff-address").on( "change", function() {
               $("#ship-diff-address").toggleClass('chck');
               if ($('.diff_address').val()=='') {
                  $('.diff_address').val('different_address');
               }else{
               }
                if ($(this).is(':checked')) {
                    $('.diff_address').val('different_address');
                    // Perform some action when the checkbox is checked
                } else {
                    $('.diff_address').val('');
                    // Perform some action when the checkbox is unchecked
                }


               if(this.checked)
               {
                  boll=true

                  var dif_add=$('.check_address_checkout');

                  $(dif_add[0]).click();


                  $('.shipop_mkad').attr('disabled','disabled');
                  $('#shipop').attr('disabled','disabled');
                  $('#find_phone').attr('disabled','disabled');
                  $('#shipop_postal_code').attr('disabled','disabled');
                  $('#find_name').attr('disabled','disabled');
                  $('#shipop_email').attr('disabled','disabled');
                  $('#shipop_address').attr('disabled','disabled');
                  $('#deferent_addres').val(11);
                  $('.all_address').removeClass('d-none');

                  $('.ship-diff-addres-area').removeClass('d-none');
                  $('.ship-diff-addres-area input, .ship-diff-addres-area select');
               }
               else
               {
                  var val = $(this).val();
                  if(val == 'pickup'){
                     $('.delevery_price_own').html('');

                     var v_act_add=$('#vendor_act_adddres').val();
                     $('#shipop_address').val('');
                     $('#shipop_address').val(v_act_add);

                     let top_address_= $('.top_address').children();
                     $('.append_case').html('');
                     $('.append_case').append(
                        '<div>'+
                           '<p>Самовывоз</p>'+
                        '</div>'+
                        '<div>'+
                           '<p>'+ $($(top_address_[0]).children()[0]).val() +'</p>'+
                        '</div>'
                     );
                     $('.deleveri_price_li').addClass('d-none')
                     $('.prod_date').addClass('d-none');
                     for (let i = 0; i < top_address_.length; i++) {

                           if ($(top_address_[i]).hasClass('top_shop_phone_vendor')) {
                              $('.append_case').append(
                                 '<div>'+
                                    '<p>'+ $($(top_address_[i]).children()[0]).val() +'</p>'+
                                 '</div>'
                              );
                           }
                           if ($(top_address_[i]).hasClass('find_date_time')) {
                              $('.append_case').append(
                                 '<div>'+
                                    '<p>'+ $($(top_address_[i]).children()[0]).val() +','+ $($(top_address_[i]).children()[1]).val() +'</p>'+
                                 '</div>'
                              );
                           }
                     }

                     $('.all_ord').addClass('d-none');
                     $('#shipop_different_adrress').addClass('d-none');
                     $('#shipop_vendor_info').removeClass('d-none');
                     $('#shipop_email').addClass('d-none');
                     $('#shipop_address').addClass('d-none');
                     $('#shipop_sity').addClass('d-none');
                     $('#shipop_postal_code').addClass('d-none');
                     $('#shipop_mkad').addClass('d-none');
                     $('#shipop').addClass('d-none');
                     $('.ship-diff-addres-area').addClass('d-none');
                     $('.ship-diff-addres-area input, .ship-diff-addres-area select');
                     $('.style_pay').val('');
                     $('.style_pay').val(1);
                     $('#grandtotal').val('')
                     $('#grandtotal').val($('.append_price_stock').val());
                     $('.total-cost-price').html();
                     $('.total-cost-price').html($('.append_price_stock').val()+' '+iconrub);

                  }
                  else
                  {

                     var act_add=$('#shipop_addresss').val();
                     $('#shipop_address').val('');
                     $('#shipop_address').val(act_add);

                     var total_price_=$('#tgrandtotal').val()
                     var order_price_;
                     if($('.shipop_mkad').val() == 1){

                        order_price_=1500;
                           $('.mkad_price_down').val('');
                           $('.mkad_price_down').val(1);
                        }else{
                           $('.mkad_price_down').val('');
                           $('.mkad_price_down').val(0);
                        order_price_=1000;
                     }
                     $('.delevery_price_own').html('{{ __ ('Delevery') }} : '+order_price_+' '+iconrub);

                     var num=0;
                     var arr=[];
                     var datecheck=$('.date_del_or_pickup');

                     for (let i = 0; i < datecheck.length; i++) {
                        if ($(datecheck[i]).attr('attr-date-full') != $(datecheck[i-1]).attr('attr-date-full') ) {
                        num+=1;
                        arr.push(num)

                           for (let j = 0; j < arr.length; j++) {
                              var llll=parseFloat(total_price_);
                              var total_order_price =  llll += order_price_;
                              $('.total_price_inp').val('')
                              $('.total_price_inp').val(total_order_price)
                              $('.total_price').html('')
                              $('.total_price').html(total_order_price)
                              $('.total-cost-price').html('')
                              $('.total-cost-price').html(total_order_price+' '+iconrub)
                              $('#grandtotal').val('')
                              $('#grandtotal').val(total_order_price)
                              $('.deleveri_price_li').removeClass('d-none')
                              $('.total-delev-price').html('');
                              $('.total-delev-price').html(order_price_+' '+iconrub);
                           }
                        }
                        else
                        {
                        }
                     }

                     let top_address_= $('.top_address').children();
                     $('.append_case').html('');
                     $('.append_case').append(
                        '<div>'+
                           '<p>Доставка</p>'+
                        '</div>'
                     );

                     for (let i = 0; i < top_address_.length; i++) {
                           if ($(top_address_[i]).hasClass('find_address')) {

                              $('.append_case').append(
                                 '<div>'+
                                    '<p>{{ __('Address') }} : '+ $($(top_address_[i]).children()[0]).val() +'</p>'+
                                 '</div>'
                              );
                           }
                           if ($(top_address_[i]).hasClass('find_name')) {
                              $('.append_case').append(
                                 '<div>'+
                                    '<p>{{ __('Address Name') }} : '+ $($(top_address_[i]).children()[0]).val() +'</p>'+
                                 '</div>'
                              );
                           }
                           if ($(top_address_[i]).hasClass('find_phone')) {
                              $('.append_case').append(
                                 '<div>'+
                                    '<p>{{ __('Phone') }} : '+ $($(top_address_[i]).children()[0]).val() +'</p>'+
                                 '</div>'
                              );
                           }
                           if ($(top_address_[i]).hasClass('find_city')) {
                              $('.append_case').append(
                                 '<div>'+
                                    '<p>{{ __('City') }} : {{ __('Moscow')}}</p>'+
                                 '</div>'
                              );
                           }
                           if ($(top_address_[i]).hasClass('find_index')) {
                              $('.append_case').append(
                                 '<div>'+
                                    '<p>{{ __('Postal Code') }} : '+ $($(top_address_[i]).children()[0]).val() +'</p>'+
                                 '</div>'
                              );


                           }
                     }
                     var dInput=$('.Order_Note').val();
                     $('.p_order').html('');
                     $('.append_case').append(
                        '<div>'+
                           '<p class="p_order">{{ __('Order Note') }} : '+ dInput +'</p>'+
                        '</div>'
                     );
                     $('.prod_date').removeClass('d-none');
                     $('.style_pay').val('');
                     $('.style_pay').val(0);
                     $('.all_ord').removeClass('d-none');
                     $('#shipop_different_adrress').removeClass('d-none');
                     $('#shipop_vendor_info').addClass('d-none');
                     $('#shipop_email').removeClass('d-none');
                     $('#shipop_address').removeClass('d-none');
                     $('#shipop_sity').removeClass('d-none');
                     $('#shipop_postal_code').removeClass('d-none');
                     if (boll==true) {

                        $('.ship-diff-addres-area').removeClass('d-none');
                        $('.ship-diff-addres-area input, .ship-diff-addres-area select');
                     }

                     $('#shipop_mkad').removeClass('d-none');

                  }
                  boll=false
                  $('#deferent_addres').val(12);
                  $('.shipop_mkad').removeAttr('disabled');
                   $('#shipop').removeAttr('disabled');
                   $('#find_phone').removeAttr('disabled');
                   $('#shipop_postal_code').removeAttr('disabled');
                   $('#find_name').removeAttr('disabled');
                   $('#shipop_email').removeAttr('disabled');
                   $('#shipop_address').removeAttr('disabled');
                  $('.all_address').addClass('d-none');
                  $('.ship-diff-addres-area').addClass('d-none');
                  $('.ship-diff-addres-area input, .ship-diff-addres-area select');
               }
            });


   // Shipping Address Checking Ends


</script>
<script type="text/javascript">
   var ck = 0;

   	$('.checkoutform').on('submit',function(e){

         if($("#ship-diff-address").prop('checked') && $('.all_address').hasClass('d-none'))
         {
            var new_user_name = $('#new_addres_user').val();
            var new_user_postal = $('#new_addres_user1').val();
            var new_user_city = $('#new_addres_user2').val();
            var new_user_addres = $('#new_addres_user3').val();
            var new_user_index = $('#new_addres_user4').val();
            var new_user_mk_nomk = $('#new_addres_user5').val();
            var mkad_new;
            if (new_user_mk_nomk == 0) {
               mkad_new="{{ __('Mkad') }}";
            }else{
               mkad_new="{{ __('No Mkad') }}";
            }
               $('.append_case').html('');
               $('.append_case').append(
                  '<div>'+
                     "<p>{{ __('Name') }} : "+ new_user_name +'</p>'+
                  '</div>'
               );
               $('.append_case').append(
                  '<div>'+
                     "<p>{{ __('Address') }} : "+ new_user_addres +'</p>'+
                  '</div>'
               );
               $('.append_case').append(
                  '<div>'+
                     "<p>{{ __('Index') }} : "+ new_user_index +'</p>'+
                  '</div>'
               );
               $('.append_case').append(
                  '<div>'+
                     "<p>{{ __('Postal Code') }} : "+ new_user_postal +'</p>'+
                  '</div>'
               );
               $('.append_case').append(
                  '<div>'+
                     "<p>{{ __('City') }} : "+ new_user_city +'</p>'+
                  '</div>'
               );
               $('.append_case').append(
                  '<div>'+
                     "<p>{{ __('Mkad') }} : "+ mkad_new +'</p>'+
                  '</div>'
               );

         } else {

            if($('#shipop').val() == 'shipto'){
               if(!$("#ship-diff-address").prop('checked')){

                  change_order_groups()

                  var valid1=$('#shipop').val()
                  if (valid1 == 'shipto') {
                        if ($("[name='mkad']").val() == 0) {
                           mkad_new="{{ __('Mkad') }}";
                        }else{
                           mkad_new="{{ __('No Mkad') }}";
                        }
                        $('.append_case').html('');
                        $('.append_case').append(
                           '<div class="append-case-else">'+
                           "<p><span>{{ __('Name') }} </span> - "+ $("[name='customer_name']").val() +'</p>'+
                           '</div>'
                        );
                        $('.append_case').append(
                           '<div class="append-case-else">'+
                           "<p><span>{{ __('Address') }}</span> - "+ $("[name='customer_address']").val() +'</p>'+
                           '</div>'
                        );
                        $('.append_case').append(
                           '<div class="append-case-else">'+
                           "<p><span>{{ __('Postal Code') }}</span> - "+ $("[name='postal_code']").val() +'</p>'+
                           '</div>'
                        );
                        $('.append_case').append(
                           '<div class="append-case-else">'+
                           "<p><span>{{ __('City') }}</span> - "+ $("[name='customer_city']").val() +'</p>'+
                           '</div>'
                        );
                        $('.append_case').append(
                           '<div class="append-case-else">'+
                           "<p><span>{{ __('Mkad') }}</span> - "+ mkad_new +'</p>'+
                           '</div>'
                        );
                  }
               }
            }


             // let top_address_= $('.top_address').children();
             //
             // $('.append_case').html('');
             // $('.append_case').append(
             //     '<div>'+
             //     '<p>Доставка</p>'+
             //     '</div>'
             // );
             //
             // for (let i = 0; i < top_address_.length; i++) {
             //     if ($(top_address_[i]).hasClass('find_email')) {
             //         $('.append_case').append(
             //             '<div>'+
             //             '<p>'+ $($(top_address_[i]).children()[0]).val() +'</p>'+
             //             '</div>'
             //         );
             //     }
             //     if ($(top_address_[i]).hasClass('find_name')) {
             //         $('.append_case').append(
             //             '<div>'+
             //             '<p>'+ $($(top_address_[i]).children()[0]).val() +'</p>'+
             //             '</div>'
             //         );
             //     }
             //     if ($(top_address_[i]).hasClass('find_address')) {
             //         $('.append_case').append(
             //             '<div>'+
             //             '<p>'+ $($(top_address_[i]).children()[0]).val() +'</p>'+
             //             '</div>'
             //         );
             //     }
             //     if ($(top_address_[i]).hasClass('find_phone')) {
             //         $('.append_case').append(
             //             '<div>'+
             //             '<p>'+ $($(top_address_[i]).children()[0]).val() +'</p>'+
             //             '</div>'
             //         );
             //     }
             //     if ($(top_address_[i]).hasClass('find_index')) {
             //         $('.append_case').append(
             //             '<div>'+
             //             '<p>'+ $($(top_address_[i]).children()[0]).val() +'</p>'+
             //             '</div>'
             //         );
             //     }
             // }
         }




   	if(ck == 0) {

   		e.preventDefault();
         $('.details_block').addClass('d-none');
         $('.checkout-left-side').addClass('full-width-container');
   		$('#pills-step1').removeClass('active');
   		$('#pills-step2-tab').click();

   	}else {
   		$('#preloader').show();
   	}


      $('#pills-step1-tab').css('opacity', '50%')
      $('#pills-step2-tab').addClass('active');
   	$('#pills-step2').addClass('active');
   	});



   // Step 2 btn DONE

      $('#step1-btn').on('click',function(){
   		$('#pills-step2').removeClass('active');
   		$('#pills-step1').addClass('active');
   		$('#pills-step1-tab').click();
   	});

      $('#step2-btn').on('click',function(){

   		$('#pills-step3').removeClass('active');
   		$('#pills-step2').addClass('active');
   		$('#pills-step2-tab').removeClass('active');
   		$('#pills-step3-tab').addClass('disabled');
   		$('#pills-step2-tab').click();
   	});



   	$('#step3-btn').on('click',function(){
   	 	if($('a.payment:first').data('val') == 'paystack'){
   			$('.checkoutform').attr('id','step1-form');
   		}
         $('#pills-step2-tab').css('opacity', '50%');
         $('#pills-step3-tab').addClass('active');
   		$('.time_min').css({'background-color':'white','border':'0'});
         $('.time_min').attr('disabled', 'disabled');
   		$('.time_max').css({'background-color':'white','border':'0'});
         $('.time_max').attr('disabled', 'disabled');
         $('.date_del_or_pickup').css({'background-color':'white','border':'0'});
         $('.date_del_or_pickup').attr('disabled', 'disabled');
         $('.start_s').removeClass('d-none');
   		$('.disable_d_y_h').removeClass('d-none');
         $('#step3-btn').addClass('d-none');
   		$('#pills-step3-tab').click();

   		var shipping_user  = !$('input[name="shipping_name"]').val() ? $('input[name="name"]').val() : $('input[name="shipping_name"]').val();
   		var shipping_location  = !$('input[name="shipping_address"]').val() ? $('input[name="address"]').val() : $('input[name="shipping_address"]').val();
   		var shipping_phone = !$('input[name="shipping_phone"]').val() ? $('input[name="phone"]').val() : $('input[name="shipping_phone"]').val();
   		var shipping_email= !$('input[name="shipping_email"]').val() ? $('input[name="email"]').val() : $('input[name="shipping_email"]').val();

   		$('#shipping_user').html('<i class="fas fa-user"></i>'+shipping_user);
   		$('#shipping_location').html('<i class="fas fas fa-map-marker-alt"></i>'+shipping_location);
   		$('#shipping_phone').html('<i class="fas fa-phone"></i>'+shipping_phone);
   		$('#shipping_email').html('<i class="fas fa-envelope"></i>'+shipping_email);

   		$('#pills-step1-tab').addClass('active');
   		$('#pills-step2-tab').addClass('active');
           $('#pills-step3').addClass('active');

   	});

   	$('#final-btn').on('click',function(){
   		ck = 1;
   	})



   	$('.payment').on('click',function(){

   		if($(this).data('val') == 'paystack'){
   			$('.checkoutform').attr('id','step1-form');
   		}

   		else if($(this).data('val') == 'mercadopago'){
   			$('.checkoutform').attr('id','mercadopago');
   			checkONE= 1;
   		}
   		else {
   			$('.checkoutform').attr('id','');
   		}
   		$('.checkoutform').attr('action',$(this).attr('data-form'));
           $('.payment').removeClass('active');
           $(this).addClass('active');
   		$('.pay-area #v-pills-tabContent .tab-pane.fade').not($(this).attr('href')).html('');
   		var show = $(this).attr('data-show');
   		if(show != 'no') {
   			$('.pay-area').removeClass('d-none');
   		}
   		else {
   			$('.pay-area').addClass('d-none');
   		}
   		$($('#v-pills-tabContent .tap-pane').removeClass('active show'));
   		$($('#v-pills-tabContent #'+$(this).attr('aria-controls'))).addClass('active show').load($(this).attr('data-href'));
   	})

           $(document).on('submit','#step1-form',function(){
           	$('#preloader').hide();
               var val = $('#sub').val();
               var total = $('#grandtotal').val();
   			total = Math.round(total);
                   if(val == 0)
                   {
                   var handler = PaystackPop.setup({
                     key: '{{$paystack['key']}}',
                     email: $('input[name=customer_email]').val(),
                     amount: total * 100,
                     currency: "{{$curr->name}}",
                     ref: ''+Math.floor((Math.random() * 1000000000) + 1),
                     callback: function(response){
                       $('#ref_id').val(response.reference);
                       $('#sub').val('1');
                       $('#final-btn').click();
                     },
                     onClose: function(){
                     	window.location.reload();
                     }
                   });
                   handler.openIframe();
                       return false;
                   }
                   else {
                   	$('#preloader').show();
                       return true;
                   }
           });


      // Step 2 btn DONE
      var valid=$('#shipop').val()
     if (valid == 'shipto') {
         var a=$('#prod_count').val();
         var total_price_=$('.total_price_inp').val()
         var datecheck=$('.date_del_or_pickup');
         var order_price_;
         if($('.shipop_mkad').val() == 0){
             order_price_=1000;
            $('.mkad_price_down').val('');
            $('.mkad_price_down').val(0);
         }else{
            $('.mkad_price_down').val('');
            $('.mkad_price_down').val(1);
             order_price_=1500;
         }
         var lll=parseFloat(total_price_);
         var total_order_price_ord = a * order_price_;
         var total_order_price = lll + total_order_price_ord;

         $('.total-delev-price').html('');
         $('.total-delev-price').html(total_order_price_ord+' '+iconrub);

         $('.total_price').html('');
         $('.total_price').html(total_order_price);
         $('.total-cost-price').html('');
         $('.total-cost-price').html(total_order_price+' '+iconrub);
         $('#grandtotal').val('');
         $('#grandtotal').val(total_order_price);

         for (let i = 1; i < a.length; i++) {


            $('.total_price_inp').val('');
            $('.total_price_inp').val(total_order_price);
            $('.total_price').html('');
            $('.total_price').html(total_order_price);
            $('.total-cost-price').html('');
            $('.total-cost-price').html(total_order_price+' '+iconrub);
            $('#grandtotal').val('');
            $('#grandtotal').val(total_order_price);
            $('.total-delev-price').html('');
            $('.total-delev-price').html(total_order_price_ord+' '+iconrub);
         }
      }

   	$('#step3-btn').on('click',function(){
   	 	if($('a.payment:first').data('val') == 'paystack'){
   			$('.checkoutform').attr('id','step1-form');
   		}
   		else if($('a.payment:first').data('val') == 'voguepay'){
   			$('.checkoutform').attr('id','voguepay');
   		}
   		else {
   			$('.checkoutform').attr('id','twocheckout');
   		}
   		$('#pills-step3-tab').removeClass('disabled');
   		$('#pills-step3-tab').click();

   		var shipping_user  = !$('input[name="shipping_name"]').val() ? $('input[name="customer_name"]').val() : $('input[name="shipping_name"]').val();
   		var shipping_location  = !$('input[name="shipping_address"]').val() ? $('input[name="customer_address"]').val() : $('input[name="shipping_address"]').val();
   		var shipping_phone = !$('input[name="shipping_phone"]').val() ? $('input[name="customer_phone"]').val() : $('input[name="shipping_phone"]').val();
   		var shipping_email= !$('input[name="shipping_email"]').val() ? $('input[name="customer_email"]').val() : $('input[name="shipping_email"]').val();

   		$('#shipping_user').html('<i class="fas fa-user"></i>'+shipping_user);
   		$('#shipping_location').html('<i class="fas fas fa-map-marker-alt"></i>'+shipping_location);
   		$('#shipping_phone').html('<i class="fas fa-phone"></i>'+shipping_phone);
   		$('#shipping_email').html('<i class="fas fa-envelope"></i>'+shipping_email);

   		$('#pills-step1-tab').addClass('active');
   		$('#pills-step2-tab').addClass('active');
   	});

   $(document).on('change', '.key1111' , function () {
       let dateArray= ($(this).val()).split('.');
       var array = dateArray[2]+'-'+ dateArray[1]+'-'+dateArray[0];
       var key =$(this).attr('attr-one');

       $.ajax({
           type: "GET",
           url: "cart_date_change",
           data:{ array:array,key:key},
           success:function(data){

               if(data.change == 'no'){
                   $(this).val(data.date)
                   // location.reload();
               }
               const obj = data.products;
               let array=[];
               let array_obj=[];
               var summ = 0;
               for (const key in obj) {
                   summ+= obj[key]['price']
                   array_obj.push(obj[key]['date']);
                   // if (keyofprod == obj[key]['item']['id']) {
                   //     full_date.attr('attr-date-full',obj[key]['date']);
                   //     var date_obj=obj[key]['date'];
                   //     var date_obj_id=obj[key]['item']['id'];
                   // }
               }
               $('.prod_date__').css('display','none');
               $('.prod_date').html('');


               if($('#shipop').val() == 'shipto'){
                   var order_price__
                   if($('.shipop_mkad').val() == 1){
                       order_price__=1500;
                       $('.mkad_price_down').val('');
                       $('.mkad_price_down').val(1);
                   }else{
                       $('.mkad_price_down').val('');
                       $('.mkad_price_down').val(0);
                       order_price__=1000;
                   }
               }else {
                   order_price__ =0;
               }

               for (let i = 0; i < array_obj.length; i++) {
                   if (array.indexOf(array_obj[i]) != -1) {
                       continue
                   }else{
                       array.push(array_obj[i]);
                   }
                   $('.prod_date').append('<p class="prod_date__">{{ __('Order') }} : ('+ array_obj[i] +') <span class="order_del_pr">'+ order_price__ +'</span> '+iconrub+'</p>');
               }
               var mrp=$('.total_mrp').val();
               var tatal_mrp=parseFloat(mrp);
               var del_pr = array.length *order_price__;
               var itog_pr = summ + del_pr;
               $('.total_price_inp').val('');
               $('.total_price_inp').val(summ);////////////////////
               $('.total_price_inp_show').html(summ +' '+iconrub);////////////////////
               $('.total_price').html('');
               $('.total_price').html(itog_pr);
               $('.total-cost-price').html('');
               $('.total-cost-price').html(itog_pr+' '+iconrub);//////////////
               $('#grandtotal').val('');
               $('#grandtotal').val(itog_pr);
               $('.total-delev-price').html('');
               $('.total-delev-price').html(del_pr+' '+iconrub);
               // location.reload()
           }
       });
   })



</script>
@if($errors)
    @foreach($errors as $group)
        @foreach($group as $error)
            @dump($error)

            <script>
                toastr.error('{{__("$error")}}')
             </script>

        @endforeach
    @endforeach

@endif
@endsection
