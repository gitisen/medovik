 <!--==================== Cart Section Start ====================-->
 <div class="full-row cartpage">
    <div class="container">
        <h1 class="page-title">{{ __('Cart') }}</h1>
        <div class="cart-wrapper">
            @if(Session::has('cart'))
            <div class="cart-left">
                <div class="cart-table">
                    <div class="gocover" style="position: absolute; background: url({{ asset('assets/images/xloading.gif') }}) center center no-repeat scroll rgba(255, 255, 255, 0.5); display: none;"></div>
                    <table class="shop_table cart">
                        <tr>
{{--                            <th class="product-thumbnail">&nbsp;</th>--}}
                            <th class="product-name">{{ __('Product') }}</th>
                            <th class="product-price">{{ __('Price') }}</th>
                            <th class="product-quantity text-center">{{ __('Quantity') }}</th>
                            <th class="product-subtotal">{{ __('Subtotal') }}</th>
                            <th class="product-subtotal">{{ __('Date') }}</th>
{{--                            <th class="product-remove">&nbsp;</th>--}}
                        </tr>
@php
$counter = 0;

@endphp
                    @foreach ($products as $id => $product)
                        <tr class="woocommerce-cart-form__cart-item cart_item position-relative">
                            <td class="product-thumbnail">
                                <a href="{{ route('front.product', $product['item']['slug']) }}">
{{--                                    <span class="mobile-td">товар</span>--}}
                                    <img src="{{ $product['item']['photo'] ? asset('assets/images/products/'.$product['item']['photo']) : asset('assets/images/noimage.png') }}" alt="Product image">
                                </a>
                                <a class="cart-text-3-line" href="{{ route('front.product', $product['item']['slug']) }}">{{ mb_strlen($product['item']['name'],'UTF-8') > 35 ? mb_substr($product['item']['name'],0,35,'UTF-8').'...' : $product['item']['name']}}</a>
                                @if(!empty($product['color']))
                                    <div class="d-flex mt-2 ml-1">
                                        <b>{{ __('Colour') }}</b>:  <span id="color-bar" style="border: 10px solid #{{$product['color'] == "" ? "white" : $product['color']}};"></span>
                                    </div>
                                @endif
                            </td>
{{--                            <td class="product-name">--}}
{{--                              --}}
{{--                            </td>--}}
                            <td class="product-price">
                                <span class="mobile-td">цена</span>
                                <span>{{ App\Models\Product::convertPrice($product['item_price']) }}</span>
                            </td>
                            @if($product['item']['type'] == 'Physical' && $product['item']['type'] != 'affiliate')
                            <td class="product-quantity">
                                <span class="mobile-td">количество</span>
{{--                                <input type="hidden" class="prodid" value="{{$product['item']['id']}}">--}}
{{--                                <input type="hidden" class="itemid"--}}
{{--                                    value="{{$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])}}">--}}
{{--                                <input type="hidden" class="size_qty" value="{{$product['size_qty']}}">--}}
{{--                                <input type="hidden" class="size_price" value="{{$product['size_price']}}">--}}
{{--                                <input type="hidden" class="minimum_qty" value="{{ $product['item']['minimum_qty'] == null ? '0' : $product['item']['minimum_qty'] }}">--}}
{{--                                <div class="quantity">--}}
{{--                                    <input id="qty{{$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])}}" class="qttotal1" type="number" name="quantity"  value="{{ $product['qty'] }}">--}}
{{--                                </div>--}}

                                @php

                                    if (($product['item']['measure'] == "100 Gram")){
                                        $gram_or_piece = __('Gram') ;

                                        if (!isset($product['item'][ 'minimum_qty'])){
                                            $min = 1;
                                        }else{
                                            $min = $product['item'][ 'minimum_qty'];
                                        }
                                        $step = $min;
                                    }else{
                                        $gram_or_piece = __('Piece') ;
                                        if (!isset($product['item'][ 'minimum_qty'])){
                                            $min = 100;
                                        }else{
                                            $min = $product['item'][ 'minimum_qty'];
                                        }
                                        $step = 1;
                                    }

                                    if (isset($product->maximum_qty)){
                                         $max = $product->maximum_qty;
                                    }

                                    else{
                                        $max = '';
                                    }

                                @endphp

                                <ul class="cart-page-qty">
                                    <li class="minimalGram">
                                        <span>{{ __('Min') }}</span>
                                        <p>{{ $product['item'][ 'minimum_qty'] }} {{$gram_or_piece}}</p>
                                    </li>
                                    <div class="cart-page-qty__plus-minus">
                                        <li>

                                            {{--@dd($product, 1231321)--}}
                                            {{--                                         <span class="qtminus">--}}

                                            <span
                                                data-prod-id="{{$product['item']['id']}}"
                                                data-price="{{$product['item_price']}}"
                                                data-id="{{$id}}" data-max="{{$max}}"
                                                data-step="{{$step}}"
                                                data-min="{{$min}}"
                                                data-size-qty="{{$product['size_qty']}}"
                                                data-size-price="{{$product['item_price']}}"
                                                class="minus" style="border: 1px solid black">
                                               <i class="icofont-minus"></i>
                                            </span>
                                        </li>
                                        <li class="qty_total">

                                            {{--<input class="" type="text" id="order-qty" value="{{$min}}">--}}
                                            {{--axper es nerqevi inputum chi bazmataptkum jisht tvov u tenc el tpuma cart totalum bayc henc + es anum arden jisht a ashxataum mekel ete zerq ches talis tencel sxal tvov galisa checkout--}}

                                            <input  readonly class="qttotal1" type="text" id="{{$id}}" value="{{$product['qty']*($product['item']['measure'] == "100 Gram" ? 100 : 1)}}" name="quantity">
                                            {{--                                        <input id="qty{{$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])}}" class="qttotal1" type="number" name="quantity"  value="{{ $product['qty'] }}">--}}


                                            {{--                                        <input type="hidden" id="affilate_user" value="{{ $product['item']['affilate_user'] }}">--}}
                                            <input type="hidden" id="product_minimum_qty" value="{{ $product['item']['minimum_qty'] == null ? '0' : $product['item']['minimum_qty'] }}">
                                        </li>
                                        <li>
                                            {{--                                        @dd($product)--}}
                                            {{--                                              <span class="qtplus">--}}
                                            <span
                                                data-prod-id="{{$product['item']['id']}}"
                                                data-price="{{$product['item_price']}}"
                                                data-id="{{$id}}" data-max="{{$max}}"
                                                data-step="{{$step}}"
                                                data-min="{{$min}}"
                                                data-size-qty="{{$product['size_qty']}}"
                                                data-size-price="{{$product['item_price']}}"
                                                class="plus" style="border: 1px solid black">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 10 10" fill="none">
                                                    <path d="M0.998698 4.66324H8.33203" stroke="#752914" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M4.66443 1V8.32636" stroke="#752914" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                              </span>
                                        </li>
                                    </div>
                                   <span class="unit-measurement"> {{$gram_or_piece}}</span>
                                    <li class="maximalGram">
                                        <span>{{ __('Max') }}</span>
                                        <p>{{ $product['item']['maximum_qty'] }} {{$gram_or_piece}}</p>
                                    </li>

                                </ul>


                            </td>
                            @else
                            <td class="product-quantity">
                                1
                            </td>
                            @endif
                            @if($product['size_qty'])
                            <input type="hidden"
                                id="stock{{$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])}}"
                                value="{{$product['size_qty']}}">
                            @elseif($product['item']['type'] != 'Physical')
                            <input type="hidden"
                                id="stock{{$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])}}"
                                value="1">
                            @else
                            <input type="hidden"
                                id="stock{{$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])}}"
                                value="{{$product['stock']}}">
                            @endif
                            <td class="product-subtotal">
                                <span class="mobile-td">Промежуточный итог</span>
                                <p class="d-inline-block"
{{--                                id="prc{{$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])}}">--}}
                                    id="sub_{{$id}}">
                                    {{ App\Models\Product::convertPrice($product['price']) }}
                                </p>
                                @if ($product['discount'] != 0)
                                <strong>{{$product['discount']}} %{{__('off')}}</strong>
                                @endif
                            </td>
{{--                            @dd($product)--}}
                            <td >
{{--                                <input  type="date" value="{{$product['date']??''}}" min="{{\Carbon\Carbon::now()->addDays($product['item']['ship']??1)->toDateString()}}">--}}
@php
    if ($product['date'] == \Carbon\Carbon::now(config('app.timezone_now'))->toDateString()){

                $product['date'] = \Carbon\Carbon::now(config('app.timezone_now'))->addDays(\App\Helpers\OrderHelper::add_day_for_order_item($product['item']['ship']))->toDateString();

            }
@endphp
{{--              @dd($product['date'])--}}
                              <div class="d-flex items-center cart-mobile-pb-line">

                                  <div class="find_allprod_infos prod-single-calendar">
                                      <span class="mobile-td">День заказа </span>
                                      {{--                                    <input--}}
                                      {{--                                        type="date"--}}
                                      {{--                                        class="key1"--}}
                                      {{--                                        value="{{\Carbon\Carbon::parse($product['date'])->toDateString()??\Carbon\Carbon::now()->addDays($product['item']['ship']??1)->toDateString()}}"--}}
                                      {{--                                        value="{{\Carbon\Carbon::parse(explode(" ", $product['date'])[0])->toDateString()??\Carbon\Carbon::now(config('app.timezone_now'))->addDays($product['item']['ship']??1)->toDateString()}}"--}}
                                      {{--                                        min="{{\Carbon\Carbon::now(config('app.timezone_now'))->addDays(\App\Helpers\OrderHelper::add_day_for_order_item($product['item']['ship']))->toDateString()}}"--}}
                                      {{--                                        attr-one="{{ $id }}"--}}
                                      {{--                                        attr-sec="{{ substr($vendor_info->end_time,0,-3) }}"--}}
                                      {{--                                        attr-thre="{{ $prod_exp[0] }}"--}}
                                      {{--                                        locale="ru"--}}
                                      {{--                                    >--}}


                                      {{--@dd(\Carbon\Carbon::parse(explode(" ", $product['date'])[0])->toDateString()??\Carbon\Carbon::now(config('app.timezone_now'))->addDays($product['item']['ship']??1)->toDateString())--}}
                                   <div class="position-relative datepicker">
                                       <input onpaste="return false"onkeydown="return false"
                                              id="localizatedata-{{$counter++}}"
                                              type="text"
                                              class="localizatedata2 date key1 product-delivery-date"
                                              value="{{\Carbon\Carbon::parse(explode(" ", $product['date'])[0])->format('d.m.Y')??\Carbon\Carbon::now(config('app.timezone_now'))->addDays($product['item']['ship']??1)->format('d.m.Y')}}"
                                              minDate="{{\Carbon\Carbon::now(config('app.timezone_now'))->addDays(\App\Helpers\OrderHelper::add_day_for_order_item($product['item']['ship']))->toDateString()}}"
                                              attr-one="{{ $id }}"

                                           {{--minDate="{{\Carbon\Carbon::now()->addDays(\App\Helpers\OrderHelper::add_day_for_order_item($productt->ship))->toDateString()}}"--}}
                                       >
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

                                      {{--<input class="date" value="{{\Carbon\Carbon::now()->addDays(\App\Helpers\OrderHelper::add_day_for_order_item($productt->ship))->toDateString()}}" min="{{\Carbon\Carbon::now()->addDays(\App\Helpers\OrderHelper::add_day_for_order_item($productt->ship))->toDateString()}}" type="date">--}}
                                  </div>
                                  <a href="#" class="remove cart-remove" 
                                 data-bs-toggle="modal" data-bs-target="#removeItemModal" style="margin-left: 18px;" data-class="cremove{{ $product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values']) }}" data-href="{{ route('product.cart.remove',$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])) }}">
                                      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 18 18" fill="none">
                                          <path d="M9 10.2874L2.56322 16.7241C2.37931 16.908 2.16475 17 1.91954 17C1.67433 17 1.45977 16.908 1.27586 16.7241C1.09195 16.5402 1 16.3257 1 16.0805C1 15.8352 1.09195 15.6207 1.27586 15.4368L7.71264 9L1.27586 2.56322C1.09195 2.37931 1 2.16475 1 1.91954C1 1.67433 1.09195 1.45977 1.27586 1.27586C1.45977 1.09195 1.67433 1 1.91954 1C2.16475 1 2.37931 1.09195 2.56322 1.27586L9 7.71264L15.4368 1.27586C15.6207 1.09195 15.8352 1 16.0805 1C16.3257 1 16.5402 1.09195 16.7241 1.27586C16.908 1.45977 17 1.67433 17 1.91954C17 2.16475 16.908 2.37931 16.7241 2.56322L10.2874 9L16.7241 15.4368C16.908 15.6207 17 15.8352 17 16.0805C17 16.3257 16.908 16.5402 16.7241 16.7241C16.5402 16.908 16.3257 17 16.0805 17C15.8352 17 15.6207 16.908 15.4368 16.7241L9 10.2874Z" fill="#752914" stroke="#752914"/>
                                      </svg>
                                  </a>
                              </div>
                            </td>
{{--                            <td class="product-remove">--}}

{{--                            </td>--}}
                        </tr>

{{--                        @dd(\Carbon\Carbon::parse(explode(" ", $product['date'])[0])->format('Y.m.d'))--}}
                       @endforeach
                    </table>

                    <!-- Modal -->
                    <div class="modal show remove-all-popup" id="confirm-empty" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">{{ __('Do you want to proceed?') }}</h5>
                                    <svg class="close_modal" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                        <path d="M9 10.2874L2.56322 16.7241C2.37931 16.908 2.16475 17 1.91954 17C1.67433 17 1.45977 16.908 1.27586 16.7241C1.09195 16.5402 1 16.3257 1 16.0805C1 15.8352 1.09195 15.6207 1.27586 15.4368L7.71264 9L1.27586 2.56322C1.09195 2.37931 1 2.16475 1 1.91954C1 1.67433 1.09195 1.45977 1.27586 1.27586C1.45977 1.09195 1.67433 1 1.91954 1C2.16475 1 2.37931 1.09195 2.56322 1.27586L9 7.71264L15.4368 1.27586C15.6207 1.09195 15.8352 1 16.0805 1C16.3257 1 16.5402 1.09195 16.7241 1.27586C16.908 1.45977 17 1.67433 17 1.91954C17 2.16475 16.908 2.37931 16.7241 2.56322L10.2874 9L16.7241 15.4368C16.908 15.6207 17 15.8352 17 16.0805C17 16.3257 16.908 16.5402 16.7241 16.7241C16.5402 16.908 16.3257 17 16.0805 17C15.8352 17 15.6207 16.908 15.4368 16.7241L9 10.2874Z" fill="#752914" stroke="#752914"/>
                                    </svg>
                                </div>

                                <div class="modal-footer">
                                  <div>
                                      <a href="{{route('product.cart.empty')}}" type="button" class="btn btn-primary">{{__('Remove All')}}</a>
                                  </div>
                                    <button type="button" class=" close_modal btn btn-secondary">  {{__('Close')}}</button>
                                </div>
                            </div>
                        </div>
                    </div>







                </div>
                <button class="cart-empty ctm-cart-page-cart-empty-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <g clip-path="url(#clip0_6840_13339)">
                            <path d="M6.05556 20.8889C6.05556 22.05 7.00556 23 8.16667 23H16.6111C17.7722 23 18.7222 22.05 18.7222 20.8889V10.3333C18.7222 9.17222 17.7722 8.22222 16.6111 8.22222H8.16667C7.00556 8.22222 6.05556 9.17222 6.05556 10.3333V20.8889ZM9.22222 10.3333H15.5556C16.1361 10.3333 16.6111 10.8083 16.6111 11.3889V19.8333C16.6111 20.4139 16.1361 20.8889 15.5556 20.8889H9.22222C8.64167 20.8889 8.16667 20.4139 8.16667 19.8333V11.3889C8.16667 10.8083 8.64167 10.3333 9.22222 10.3333ZM16.0833 5.05556L15.3339 4.30611C15.1439 4.11611 14.8694 4 14.595 4H10.1828C9.90833 4 9.63389 4.11611 9.44389 4.30611L8.69444 5.05556H6.05556C5.475 5.05556 5 5.53056 5 6.11111C5 6.69167 5.475 7.16667 6.05556 7.16667H18.7222C19.3028 7.16667 19.7778 6.69167 19.7778 6.11111C19.7778 5.53056 19.3028 5.05556 18.7222 5.05556H16.0833Z" fill="#2C0902"/>
                        </g>
                        <defs>
                            <clipPath id="clip0_6840_13339">
                                <rect width="24" height="24" fill="white"/>
                            </clipPath>
                        </defs>
                    </svg>
                    <span class=""> {{ __('Remove All') }}</span>
                </button>
            </div>

            <div class=" cart-right">
                <div class="cart-collaterals">
                    <div class="cart_totals">
                        <h2>{{ __('Cart totals') }}</h2>
                        <ul>
                           {{-- <li>
                               <p>{{ __('Subtotal') }}</p>
                               <span>{{ Session::has('cart') ? App\Models\Product::convertPrice($totalPrice) : '0.00' }}</span>
                           </li> --}}
{{--                            <li>--}}
{{--                                <p>{{ __('Discount') }}</p>--}}
{{--                                <span>--}}
{{--                                    <b class="discount">{{ App\Models\Product::convertPrice(0)}}</b>--}}
{{--                                    <input type="hidden" id="d-val" value="{{ App\Models\Product::convertPrice(0)}}">--}}
{{--                                </span>--}}
{{--                            </li>--}}
                            <div class="cart-itog">
                                <p>{{ __('Total') }}</p>
                                <span>{{ Session::has('cart') ? App\Models\Product::convertPrice($mainTotal) : '0.00' }}</span>
                            </div>
                        </ul>
{{--                        <table>--}}
{{--                            <tr>--}}
{{--                                <th>{{ __('Subtotal') }}</th>--}}
{{--                                <td>--}}
{{--                                    <span>--}}
{{--                                        <b class="cart-total">{{ Session::has('cart') ? App\Models\Product::convertPrice($totalPrice) : '0.00' }}</b>--}}
{{--                                    </span>--}}
{{--                                </td>--}}
{{--                            </tr>--}}

{{--                            <tr>--}}
{{--                                <th>{{ __('Discount') }}</th>--}}
{{--                                <td>--}}
{{--                                    <span>--}}
{{--                                        <b class="discount">{{ App\Models\Product::convertPrice(0)}}</b>--}}
{{--                                        <input type="hidden" id="d-val" value="{{ App\Models\Product::convertPrice(0)}}">--}}
{{--                                    </span>--}}
{{--                                </td>--}}
{{--                            </tr>--}}

{{--                            <tr class="order-total">--}}
{{--                                <th>Total</th>--}}
{{--                                <td><strong><span class="woocommerce-Price-amount amount main-total">{{ Session::has('cart') ? App\Models\Product::convertPrice($mainTotal) : '0.00' }}</span></strong> </td>--}}
{{--                            </tr>--}}
{{--                        </table>--}}

                        @if(!empty($products) && \App\Models\User::find(reset($products)['item']->user->id)->active_passive_satatus == 1
                                && \App\Models\User::find(reset($products)['item']->user->id)->is_vendor == 2)
                        <div class="wc-proceed-to-checkout">
                            <a href="{{ route('front.checkout') }}" class=" checkout-button">{{ __('Proceed to checkout') }}</a>
                        </div>
                        @else
                            <div  class="wc-proceed-to-checkout">
                                <a style="background-color: #F4CD88!important; opacity:0.5" class=" checkout-button">{{ __('Proceed to checkout') }}</a>
                            </div>

{{--                            <div class="wc-proceed-to-checkout">--}}

{{--                                <a style="background-color: red!important;" disabled="disabled" class="checkout-button">{{ __('Vendor is disabled') }}</a>--}}
{{--                            </div>--}}

                        @endif
                    </div>
                    @if(!empty($products) && !(\App\Models\User::find(reset($products)['item']->user->id)->active_passive_satatus == 1
                                && \App\Models\User::find(reset($products)['item']->user->id)->is_vendor == 2))
                        <div class="vendor-closed-mode">
                            <p>кондитерская временно недоступна для заказа в связи с загруженностью. Заказы будут восстановлены завтра.</p>
                        </div>
                    @endif
                </div>
            </div>


            @else
            <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="text-center">{{ __('Корзина пуста.') }}</h4>
                    </div>
                </div>
            </div>



            @endif
        </div>

    </div>
</div>

 @php
    $keys = isset($products)?range(0,count($products) - 1):null;
    $keysJson = json_encode($keys);

     if (Session::has('cart_changed')){
         $carttttt = 0;
             Session::forget('cart_changed');
         }else{
                     $carttttt = 1;
         }

 @endphp
{{-- <script src="{{ asset('assets/front/js/custom.js') }}"></script>--}}
 @push('scripts')

     <script src="https://code.jquery.com/ui/1.11.3/jquery-ui.js"></script>
     <script src="https://rawgit.com/jquery/jquery-ui/master/ui/i18n/datepicker-ru.js"></script>
     <script>
         $( document ).ready(function() {
             console.log( "ready!" );


            {{--if({{$carttttt}}?{{$carttttt}}:12 == 0){--}}
            {{--    toastr.error('sdfsdfsdfsdfsdfsdfsdf');--}}
            {{--}--}}
            let arr = {{$keysJson}};
            console.log(arr)
            $(function(){
              arr.map(function (val) {
                  let minD = $('#localizatedata-'+val).attr('minDate');
                  let minDate = (minD.split('-'))

                  $("#localizatedata-"+val).datepicker({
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
         });
         orderInfo()




         function checkPositionCart() {
             if (window.matchMedia('(max-width: 767px)').matches) {
               $('.cart-table').addClass("sukaaa")
             }
         }


         $(document).on('click', '.plus', function () {
             let prod_id = $(this).attr('data-prod-id')
             // console.log(size_price)
             let id = $(this).attr('data-id')
             let price = parseInt($(this).attr('data-price'))
             let input  = '#'+id;
             let size_qty = $(this).attr('data-size-qty')
             let size_price = $(input).val()
             let sub  = '#sub_'+id;
             let min = parseInt($(this).attr('data-min'))
             let max = parseInt($(this).attr('data-max'))
             let step = parseInt($(this).attr('data-step'))
             let currentVal = parseInt($('#'+$(this).attr('data-id')).val())
             let val  = currentVal + step
             $.ajax({
                 type: "GET",
                 url: mainurl + "/addbyone",
                 data: {
                     id: prod_id ,
                     itemid: id,
                     size_qty: size_qty,
                     size_price: size_price,
                 },
                 success: function (data) {
                     $(".gocover").hide();
                     if (data == 0) {
                         toastr.error(lang.cart_out);
                     } else {
                         $.get(mainurl + "/carts", function (response) {
                             $(".load_cart").html(response);

                             let arr = {{$keysJson}};
                             $(function(){
                                 arr.map(function (val) {
                                     let minD = $('#localizatedata-'+val).attr('minDate');
                                     let minDate = (minD.split('-'))

                                     $("#localizatedata-"+val).datepicker({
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
                         });
                     }
                     setTimeout(function () {
                     function checkPositionCart() {
                         if (window.matchMedia('(max-width: 490px)').matches) {
                             $('.shop_table').scrollLeft(200)
                         }
                     }
                     checkPositionCart();
                     },200)
                 },

             });
         })

         $(document).on('click', '.minus', function (e) {
             e.stopPropagation();
             let prod_id = $(this).attr('data-prod-id')
             let size_qty = $(this).attr('data-size-qty')
             let id = $(this).attr('data-id')
             let price = parseInt($(this).attr('data-price'))
             let input  = '#'+id;
             let size_price = $(input).val()
             let sub  = '#sub_'+id;
             let min = parseInt($(this).attr('data-min'))
             let max = parseInt($(this).attr('data-max'))
             let step = parseInt($(this).attr('data-step'))
             let currentVal = parseInt($('#'+$(this).attr('data-id')).val())

             let val  = currentVal + step
             $.ajax({
                 type: "GET",
                 url: mainurl + "/reducebyone",
                 data: {
                     id: prod_id ,
                     itemid: id,
                     size_qty: size_qty,
                     size_price: size_price,
                 },
                 success: function (data) {
                     $(".gocover").hide();
                     if (data == 0) {
                         toastr.error(lang.cart_out);
                     } else {
                         $.get(mainurl + "/carts", function (response) {
                             $(".load_cart").html(response);
                             let arr = {{$keysJson}};
                             console.log(arr)
                             $(function(){
                                 arr.map(function (val) {
                                     let minD = $('#localizatedata-'+val).attr('minDate');
                                     console.log(minD, 'minD')
                                     let minDate = (minD.split('-'))

                                     $("#localizatedata-"+val).datepicker({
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
                         });
                     }
                     setTimeout(function () {
                         function checkPositionCart() {
                             if (window.matchMedia('(max-width: 490px)').matches) {
                                 $('.shop_table').scrollLeft(200)
                             }
                         }
                         checkPositionCart();
                     },200)
                 },
             });
         })

         // $(document).on('click', '.minus', function () {
         //     let price = parseInt($(this).attr('data-price'))
         //     let input  = '#'+$(this).attr('data-id');
         //     let sub  = '#sub_'+$(this).attr('data-id');
         //     let min = parseInt($(this).attr('data-step'))
         //     let max = parseInt($(this).attr('data-max'))
         //     let step = parseInt($(this).attr('data-step'))
         //     let currentVal = parseInt($('#'+$(this).attr('data-id')).val())
         //     let val  = currentVal - step
         //
         //     if(val >= max && max != 1)
         //     {
         //         $(input).val(max)
         //     }else if (val <= min){
         //         $(input).val(min)
         //     }else {
         //         $(input).val(val)
         //     }
         //
         //     $(sub).html(price * parseInt($(input).val()) )
         //     // orderInfo()
         //
         // })


         $(document).on('click', '.product-attr', function () {
             orderInfo()
         })

         function orderInfo() {
             //
             {{--let sum = 0;--}}
             {{--$(".product-attr").each(function(){--}}
             {{--    if($(this).is(':checked')){--}}
             {{--        sum += parseInt($(this).val())--}}
             {{--    }--}}
             {{--});--}}
             {{--// console.log(sum, $('#order-qty').val(), parseInt($(this).attr('data-step')))--}}
             {{--let count = parseInt($('#order-qty').val())/parseInt({{$step}})--}}

             {{--$('#base-price').html({{$product['item']['price']}}* count)--}}
             {{--$('#changed-ingredients').html(count * sum)--}}
             {{--$('#total-price').html( ({{$product['item']['price']}} + sum)*count)--}}
         }

         $(document).on('click', '.close_modal', function () {
             console.log(132)
             $("#confirm-empty").css("display", "none");

         })

         $(document).on('click', '.cart-empty', function () {
             $("#confirm-empty").css("display", "block");

         })

         $(document).on('change', '.key1' , function () {
             let dateArray= ($(this).val()).split('.');
             var array = dateArray[2]+'-'+ dateArray[1]+'-'+dateArray[0];

             console.log(array)
             var key =$(this).attr('attr-one');
             // console.log(key);
             $.ajax({
                 type: "GET",
                 url: "cart_date_change",
                 data:{ array:array,key:key},
                 success:function(data){

                     if(data.change == 'no'){
                         $(this).val(data.date)
                         location.reload();
                     }
                 }
             });
         })
     </script>
 @endpush

