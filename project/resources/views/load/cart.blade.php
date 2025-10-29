<div class="cart-popup ctm-cart-popup">
    <div class="ctm-cart-popup-inner">
        <div>
            <div class="mini-cart-header">
                <h3>Корзина</h3>
                <svg id="close_min-cart-modal" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M20 20L4 4" stroke="#752914" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M20 4L4 20" stroke="#752914" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            @if (Session::has('cart'))
                <ul class="cart_list product_list_widget mini-cart-inner">
                    @foreach(Session::get('cart')->items as $product)
                        <li class="mini-cart-item">
                            <a href="{{ route('front.product', $product['item']['slug']) }}" class="product-image"><img
                                    src="{{ $product['item']['photo'] ? filter_var($product['item']['photo'], FILTER_VALIDATE_URL) ?$product['item']['photo']:asset('assets/images/products/'.$product['item']['photo']):asset('assets/images/noimage.png') }}"
                                    class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail" alt="Cart product"></a>

                            <div class="product-list-right-holder">
                                <a href="{{ route('front.product',$product['item']['slug']) }}"
                                   class="product-name">{{ mb_strlen($product['item']['name'],'UTF-8') > 29 ? mb_substr($product['item']['name'],0,29,'UTF-8').'...' : $product['item']['name'] }}</a>


                                <div class="cart-item-quantity">
                <span class="cart-product-qty"
                      @if($product['item']['measure'] == "100 Gram")
                          id="cqt{{$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])}}">{{$product['qty']*100}}</span><span> {{ __('Gram') }}</span>

                                    @else
                                        id="cqt{{$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])}}">{{$product['qty']}}</span><span> {{ __('Piece') }}</span>

                                    @endif
                                    x <span
                                        id="prct{{$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])}}"> {{$product['item_price'] . ' '. \App\Helpers\PriceHelper::curency() }}   {{ $product['discount'] == 0 ? '' : '('.$product['discount'].'% '.__('Off').')' }}
                                 </span>
                                </div>
                            </div>
                            <div class="cart-remove remove"
                                 data-bs-toggle="modal" data-bs-target="#removeItemModal"
                                 data-class="cremove{{ $product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values']) }}"
                                 data-href="{{ route('product.cart.remove',$product['item']['id'].$product['size'].$product['color'].str_replace(str_split(' ,'),'',$product['values'])) }}"
                                 title="Удалить этот товар">
                                <i class="ico bold-close"></i></div>
                        </li>
                    @endforeach
                </ul>
            @else
                <ul class="empty-list">
                    <li>
                        <h4 class="text-center">{{ __('Корзина пуста.') }}</h4>
                    </li>
                </ul>
            @endif
        </div>
        <div class="cart-footer ctm-cart-footer">

            {{--        <a href="{{ route('front.checkout') }}" class="btn btn-secondary rounded-0 checkout">{{ __('Check out') }}</a>--}}
            {{--           &&--}}
            {{--           (\App\Models\User::find(reset(Session::get('cart')->items)['item']->user->id)->active_passive_satatus != 1--}}
            {{--           || \App\Models\User::find(reset(Session::get('cart')->items)['item']->user->id)->is_vendor != 2)--}}
            @if((Session::has('cart')) && !empty(Session::get('cart')->items) )

                <div class="total-cart">
                    <span class="title">{{__('Total:')}}</span>
                    <span class="cart-total">{{ Session::has('cart') ? Session::get('cart')->totalPrice . ' '. \App\Helpers\PriceHelper::curency() : '0.00' }}</span>
                </div>

{{--                <a href="{{ route('front.checkout') }}" class="btn-var--1 ">{{ __('Купить сейчас') }}</a>--}}
                <a href="{{ route('front.cart') }}" class="btn-var--1  ">{{ __('Перейти в Корзину') }}</a>
                {{--<a style="background-color: red!important;" disabled="disabled" class="btn btn-secondary rounded-0 checkout">{{ __('Vendor is disabled') }}</a>--}}
            @else
{{--                <a class="btn-var--1 empty-state">{{ __('Купить сейчас') }}</a>--}}
                <a href="{{ route('front.cart') }}" class="btn-var--1  ">{{ __('Перейти в Корзину') }}</a>
            @endif

        </div>
    </div>
</div>
