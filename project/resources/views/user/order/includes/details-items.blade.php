<div class="table-responsive ctm-order-details-table">

    <h5>{{ __('Ordered Products:') }}  {{explode( ' ', $date)[0]}} с {{explode('-',explode( ' ', $date)[1])[0]}} до {{explode('-',explode( ' ', $date)[1])[1]}}</h5>
    <table class="table veiw-details-table">
        <thead>
        <tr>
            <th>{{ __('Sku') }}</th>
            <th>{{ __('Name') }}</th>
            <th>{{ __('Details') }}</th>
            <th>{{ __('Price') }}</th>
            <th>{{ __('Total') }}</th>
            <th>{{ __('Status') }}</th>
        </tr>
        </thead>
        <tbody>
        @foreach($groups as $key1 => $product)
            <tr>
                <td data-label="{{ __('SKU') }}">
                    <div>
                        {{ $product['item']['sku'] }}
                    </div>
                </td>
                <td data-label="{{ __('Name') }}">
                    <div>

                        <input type="hidden" value="{{ $product['license'] }}">

                        @if($product['item']['user_id'] != 0)
                            @php
                                $user = App\Models\User::find($product['item']['user_id']);
                            @endphp
                            @if(isset($user))
                                <a target="_blank"
                                   href="{{ route('front.product', $product['item']['slug']) }}">{{mb_strlen($product['item']['name'],'UTF-8') > 50 ? mb_substr($product['item']['name'],0,50,'UTF-8').'...' : $product['item']['name']}}</a>
                            @else
                                <a target="_blank"
                                   href="{{ route('front.product', $product['item']['slug']) }}">
                                    {{mb_strlen($product['item']['name'],'UTF-8') > 29 ? mb_substr($product['item']['name'],0,29,'UTF-8').'...' : $product['item']['name']}}
                                </a>
                            @endif
                        @else

                            <a target="_blank"
                               href="{{ route('front.product', $product['item']['slug']) }}">
                                {{mb_strlen($product['item']['name'],'UTF-8') > 29 ? mb_substr($product['item']['name'],0,29,'UTF-8').'...' : $product['item']['name']}}
                            </a>

                        @endif
                        @if($product['item']['type'] != 'Physical')
                            @if($order->payment_status == 'Completed')
                                @if($product['item']['file'] != null)
                                    <a href="{{ route('user-order-download',['slug' => $order->order_number , 'id' => $product['item']['id']]) }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="fa fa-download"></i> {{ __('Download') }}
                                    </a>
                                @else
                                    <a target="_blank" href="{{ $product['item']['link'] }}"
                                       class="btn btn-sm btn-primary">
                                        <i class="fa fa-download"></i> {{ __('Download') }}
                                    </a>
                                @endif
                                @if($product['license'] != '')
                                    <a href="javascript:;" data-toggle="modal" data-target="#confirm-delete"
                                       class="btn btn-sm btn-info product-btn" id="license"><i
                                            class="fa fa-eye"></i> {{ __('View License') }}</a>
                                @endif
                            @endif
                        @endif
                    </div>
                </td>
                <td data-label="{{ __('Details') }}">
                    <div>
                        <b>{{ __('Quantity') }}</b>: {{$product['qty'] * ($product['item']['measure'] == "100 Gram" ? 100 : 1)}} {{($product['item']['measure'] == "100 Gram" ? __("Gram") : __("Piece"))}} <br>
{{--                                                                                @if(!empty($product['size']))--}}
{{--                                                                                <b>{{ __('Size') }}</b>: {{ $product['item']['measure'] }}{{str_replace('-',' ',$product['size'])}} <br>--}}
{{--                                                                                @endif--}}
{{--                                                                                @if(!empty($product['color']))--}}
{{--                                                                                <div class="d-flex mt-2">--}}
{{--                                                                                <b>{{ __('Color') }}</b>:  <span id="color-bar" style="width: 20px; height: 20px; display: inline-block; vertical-align: middle; border-radius: 50%; background: #{{$product['color']}};"></span>--}}
{{--                                                                                </div>--}}
{{--                                                                                @endif--}}

                        @if(!empty($product['keys']))

                            @foreach( array_combine(explode(',', $product['keys']), explode(',', $product['values']))  as $key => $value)

                                <b>{{ ucwords(str_replace('_', ' ', $key))  }} : </b> {{ $value }} <br>
                            @endforeach

                        @endif
                    </div>

                </td>
                <td data-label="{{ __('Price') }}">
                    <div>
                        {{ \PriceHelper::showCurrencyPrice(($product['item_price'] ) * $order->currency_value) }}
                    </div>
                </td>
                <td data-label="{{ __('Total') }}">
                    <div>
                        {{ \PriceHelper::showCurrencyPrice(($product['price'] ) * $order->currency_value) }} <small>{{ $product['discount'] == 0 ? '' : '('.$product['discount'].'% '.__('Off').')' }}</small></small>
                    </div>
                </td>
                <td data-label="{{ __('Status') }}">
                    @if($product['status'] == 'on delivery' && $order->shipping == 'pickup')
                        <div class="order-status {{ $product['status'] }}">
                            {{__('Ready for pick up')}}
                        </div>


                     @elseif(!(in_array($product['status'],['declined', 'user_declined'])))
                        <div class="order-status  {{ $product['status'] }}">
                            {{__(ucwords(str_replace('_', ' ', $product['status'])))}}
                        </div>
                    @else
                        <div style="background-color: red!important;" class=" order-status">
                            {{__(ucwords(str_replace('_', ' ', $product['status'])))}}
                        </div>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
