<div class="table-responsive">
    <h5>{{ __('Ordered Products:') }}  {{explode( ' ', $date)[0]}} {{ __('from') }} {{explode('-',explode( ' ', $date)[1])[0]}} {{ __('to') }} {{explode('-',explode( ' ', $date)[1])[1]}}</h5>
    <table class="table veiw-details-table">
        <thead>
        <tr>
            <th>{{ __('SKU') }}</th>
            <th>{{ __('Name') }}</th>
            <th class="text-center">{{ __('Details') }}</th>
            <th>{{ __('Price') }}</th>
            <th>{{ __('Total') }}</th>
            <th class="product-remove">&nbsp;</th>
        </tr>
        </thead>
        <tbody>
        @foreach($groups as $key1 => $product)
            <tr>
                <td data-label="{{ __('ID#') }}">
                    <div>
                        {{ $product['item']['sku'] }}
                    </div>
                </td>
                <td class="product-name">
                    <a href="{{ route('front.product', $product['item']['slug']) }}">{{ mb_strlen($product['item']['name'],'UTF-8') > 35 ? mb_substr($product['item']['name'],0,35,'UTF-8').'...' : $product['item']['name']}}</a>
                </td>

                @php

                    //dd($productt->minimum_qty?1:0,$productt->maximum_qty?1:0 );
                                                            if (!($product['item']['measure'] == "100 Gram")){
                                                                  $measure = 1;
                                                                  $step = 1;
                                                                  $min = 1;
                                                                  if ($product['item']['minimum_qty']){
                                                                      $min = $product['item']['minimum_qty'];
                                                                  }
                                                              }else{
                                                                    $measure = 100;

                                                                  if ($product['item']['minimum_qty']){
                                                                            $min = $product['item']['minimum_qty'];
                                                                      $step = $product['item']['minimum_qty'];
                                                                  }else{
                                                                      $step = 100;
                                                                      $min = 100;
                                                                  }

                                                              }

                                                              if ($product['item']['maximum_qty']){
                                                                   $max = $product['item']['maximum_qty'];
                                                              }

                                                              else{
                                                                  $max = 1;
                                                              }
                @endphp


{{--@dd($product['item'])--}}
                <td class="product-quantity">
                   <div class="product-quantity_qty-item">
                       <div class="minmax">
                           @if($product['item']['measure'] == "100 Gram")
                               <div class="itm">
                                   <span>{{__('Min')}}</span>
                                   <span>{{$min}} {{__('Gram')}}</span>
                               </div>
                           @else
                               <div class="itm">
                                   <span>{{__('Min')}}</span>
                                   <span>{{$min}} {{__('Piece')}}</span>
                               </div>
                           @endif
                       </div>
                       <input type="hidden" class="prodid" value="{{$product['item']['id']}}">
                       <input type="hidden" class="itemid" value="{{$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])}}">
                       <input type="hidden" class="size_qty" value="{{$product['size_qty']}}">
                       <input type="hidden" class="size_price" value="{{$product['size_price']}}">
                       <input type="hidden" class="minimum_qty" value="{{ $product['item']['minimum_qty'] == null ? '0' : $product['item']['minimum_qty'] }}">
                       <div class="d-flex align-items-center middle-quantity-side">
                            <span @if($product['status'] != "user_declined") onclick="plus({{$min}}, {{$max}}, {{-$step}}, '{{$key1}}', {{$measure}} )" @endif  data-max="{{$max}}" data-step="{{$step}}" data-min="{{$min}}" class="p-2 minus" style="border: 1px solid black">
                                <i class="icofont-minus"></i>
                            </span>
                           {{--<input data-min="{{$product['item']['minimum_qty']}}" data-max="{{$product['item']['maximum_qty']}}" data-price="{{$product['item_price']}}" data-id="{{$key1}}" id="qty{{$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])}}" class="qttotal1" type="number" name="quantity[{{$key1}}]"  value="{{ $product['qty'] }}">--}}
                           <input disabled data-min="{{$product['item']['minimum_qty']}}" data-max="{{$product['item']['maximum_qty']}}" data-price="{{$product['item_price']}}" data-id="{{$key1}}" id="qty{{$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])}}" class="qttotal1 {{$key1}}" type="number"  value="@if($product['item']['measure'] == "100 Gram"){{($product['qty'])*100}}@else{{($product['qty'])}}@endif">

                           <input hidden id="{{$key1}}"  name="quantity[{{$key1}}]"  value="{{$product['qty']}}">
                           <span @if($product['status'] != "user_declined") onclick="plus({{$min}}, {{$max}}, {{$step}}, '{{$key1}}', {{$measure}})" @endif  data-id="{{$key1}}" data-max="{{$max}}" data-step="{{$step}}" data-min="{{$min}}" class="p-2 plus" style="border: 1px solid black" >
                               <i class="icofont-plus"></i>
                           </span>
                       </div>
                     {{-- <span class="gram-or-piece">@if($product['item']['measure'] == "100 Gram") Gram @else Piece @endif</span> --}}
                       <div class="minmax">
                           @if($product['item']['measure'] == "100 Gram")
                               <div class="itm">
                                   <span>{{__('Max')}}</span>
                                   <span>{{($product['item']['maximum_qty'])}} {{__('Gram')}}</span>
                               </div>
                           @else
                               <div class="itm">
                                   <span>{{__('Max')}}</span>
                                   <span>{{($product['item']['maximum_qty'])}} {{__('Piece')}}</span>
                               </div>
                           @endif
                       </div>
                       {{--<p>--}}
                       {{--@if($product['item']['measure'] == "100 Gram") Max {{($product['item']['maximum_qty'])}} Gram @else Max {{($product['item']['maximum_qty'])}} Piece @endif--}}
                       {{--</p>--}}
                   </div>
                </td>

{{--@dd($min, $max, $step, $key1, $measure )--}}
{{--                @if($product['item']['type'] == 'Physical' && $product['item']['type'] != 'affiliate')--}}
{{--                    <td class="product-quantity "> <p> Min {{$product['item']['minimum_qty']}} {{$product['item']['measure']}}</p>--}}
{{--                        <input type="hidden" class="prodid" value="{{$product['item']['id']}}">--}}
{{--                        <input type="hidden" class="itemid"--}}
{{--                               value="{{$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])}}">--}}
{{--                        <input type="hidden" class="size_qty" value="{{$product['size_qty']}}">--}}
{{--                        <input type="hidden" class="size_price" value="{{$product['size_price']}}">--}}
{{--                        <input type="hidden" class="minimum_qty" value="{{ $product['item']['minimum_qty'] == null ? '0' : $product['item']['minimum_qty'] }}">--}}
{{--                        <div class="quantity">--}}

{{--                            <input data-min="{{$product['item']['minimum_qty']}}" data-max="{{$product['item']['maximum_qty']}}" data-price="{{$product['item_price']}}" data-id="{{$key1}}" id="qty{{$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])}}" class="qttotal1" type="number" name="quantity[{{$key1}}]"  value="{{ $product['qty'] }}">--}}

{{--                        </div><p>Max {{$product['item']['maximum_qty']}} {{$product['item']['measure']}}</p>--}}
{{--                    </td>--}}
{{--                @else--}}
{{--                    <td class="product-quantity">--}}
{{--                        1--}}
{{--                    </td>--}}
{{--                @endif--}}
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
                <td class="product-price">
                    <span id="uprc{{$key1}}">{{ App\Models\Product::convertPrice($product['item_price']) }}</span>
                </td>
                <td class="product-subtotal">
                    <p class="{{$key1}} d-inline-block"
                       id="prc{{$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])}}">
{{--                        @dd($product['price'])--}}
                        {{ App\Models\Product::convertPrice($product['price']) }}
                    </p>
                    @if ($product['discount'] != 0)
                        <strong>{{$product['discount']}} %{{__('off')}}</strong>
                    @endif

                </td>
                @if($product['status'] == "user_declined")
                    <td class="">
                        <span class="order-status">{{ucwords($product['status'])}}</span>
                    </td>
                @else
                <td class="product-remove">
                    @if(count(array_filter(json_decode($order->cart, true)['items'], function($item) {
                        return $item['status'] === 'pending';
                    })) != 1)

                    <a href="{{ route('user-delete-order-item', ['id'=> $order->id, 'item' => $key1])}}" class="item-remove" >{{__('Cancel')}}</a>
                    @else
                        <button id="messageModalButton" type="button" data-toggle="modal" data-target="#messageModal"  class="back-btn theme-bg open_some">{{__('Cancel')}}</button>
                    @endif
                </td>
                @endif

            </tr>
        @endforeach
        </tbody>
    </table>
</div>
{{--<script src="{{ asset('assets/front/js/custom.js') }}"></script>--}}
{{--<script src="{{ asset('assets/front/js/main.js') }}"></script>--}}


@push('scripts')
    <script>
        // orderInfo()

        function plus(min, max, step, id, measure) {
            // console.log(min, max, step, id, measure)
            // let min = parseInt($(this).attr('data-step'))
            // let max = parseInt($(this).attr('data-max'))
            // let step = parseInt($(this).attr('data-step'))
            // let id = parseInt($(this).attr('data-id'))
            let currentVal = parseInt($('.'+id).val())
            let val  = currentVal + step
            // console.log(max, '1231312')
            // console.log($('.'+id).val(val))
            if(val >= max )
            {
                $('#'+id).val(max/measure)
                $('.'+id).val(max)
            }else if (val <= min){
                $('#'+id).val(min/measure)
                $('.'+id).val(min)
            }else {
                $('#'+id).val(val/measure)
                $('.'+id).val(val)
            }
            let price = $('#uprc'+id).text();
            let priceArr = price.split(' ');
            $('#prc'+id).text((parseInt($('#'+id).val()) * parseInt(priceArr[0].replace(',',''))).toLocaleString() + ' ' + priceArr[1]);
            // to add ',' as thousands separator: toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",")

            // orderInfo()
        }

        // $(document).on('click', '.plus', function () {
        //     console.log('plus')
        // })

        // $(document).on('click', '.minus', function () {

        //     console.log('minus')
        //     // let min = parseInt($(this).attr('data-min'))
        //     // let max = parseInt($(this).attr('data-max'))
        //     // let step = parseInt($(this).attr('data-step'))
        //     // let currentVal = parseInt($('#order-qty').val())
        //     // let val  = currentVal - step
        //     // console.log(min, max, step)
        //     //
        //     // if(val >= max && max != 1)
        //     // {
        //     //     $('#order-qty').val(max)
        //     // }else if (val <= min){
        //     //     console.log(val, min)
        //     //     $('#order-qty').val(min)
        //     // }else {
        //     //     $('#order-qty').val(val)
        //     // }
        //     // orderInfo()
        // })


        // $(document).on('click', '.product-attr', function () {
        //     orderInfo()
        // })

        {{--function orderInfo() {--}}
        {{--    let sum = 0;--}}
        {{--    $(".product-attr").each(function(){--}}
        {{--        if($(this).is(':checked')){--}}
        {{--            sum += parseInt($(this).val())--}}
        {{--        }--}}
        {{--    });--}}
        {{--    // console.log(sum, $('#order-qty').val(), parseInt($(this).attr('data-step')))--}}
        {{--    let count = parseInt($('#order-qty').val())/parseInt({{$productt->measure == "100 Gram"?100:1}})--}}
        {{--    console.log(    parseInt($('#order-qty').val()), parseInt({{$productt->measure == "100 Gram"?100:1}}))--}}
        {{--    $('#base-price').html({{$productt->price}}* count)--}}
        {{--    $('#changed-ingredients').html(count * sum)--}}
        {{--    $('#total-price').html( ({{$productt->price}} + sum)*count)--}}
        {{--}--}}




    </script>
@endpush

