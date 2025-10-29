

        <div class="product-wrapper product-item product-item-wrapper_item">
            <div class="product-item__inner has-tag">
                @if($product->featured == 1)
                    <p class="tag">хит</p>
                @endif
                <div class="product-image product-item__inner--image">
                    <a href="{{ route('front.product', $product->slug) }}" class="woocommerce-LoopProduct-link"><img
                            class="lazy"
                            data-src="{{ $product->photo ? asset('assets/images/products/'.$product->photo):asset('assets/images/noimage.png') }}"
                            alt="Product Image"></a>
                    {{--@if (round((float)$product->offPercentage() )>0)
                        <div class="on-sale">- {{ round($product->offPercentage() )}}%</div>
                    @endif--}}
{{--                    <div class="hover-area">--}}

{{--                    </div>--}}
                </div>
                <div class="product-item__inner--info">
                    <h3 class="product-title padding-lr-16 text-dots flex-grow-1">
                        <a href="{{ route('front.product', $product->slug) }}">{{ $product->showName() }}</a></h3>
                    <div class="star-rating padding-lr-16 flex-grow-1">
                        <div class="rating-wrap">
                            @php $rating= App\Models\Rating::normalRating($product->id);
                            @endphp
                            @for ($i = 0; $i < 5; $i++)
                            @if ($i <= $rating-0.5)
                            <i class="gold-star ico" ></i>
                        @else
                                    <i class="fas fa-star star_rate-grey" style="color: #E7E7E7"></i>
{{--                            <i class="gray-star ico"></i>--}}
                        @endif
                            @endfor
                            <span class="rate-text">{{$rating}}</span>

                        </div>
                    </div>
                    <div class="product-price padding-lr-16 flex-grow-1">

                            <del class="fw--900">{{ $product->showPreviousPrice() }}</del>&ensp;
                            <ins class="fw--900">{{ $product->price  }} {{$product->getCarrencyRub()}}</ins>&ensp;

                            @if( $product->measure == '100 Gram')
                           <ins class="fw--400">(100 {{__('Gram') }})</ins>
                            @else
                            <ins class="fw--400">(1 {{__('Piece') }})</ins>
                            @endif

                    </div>
                    <div class="product-price padding-lr-16 flex-grow-1">
                            <div class="preorder_block">
                                @if($product->ship != 0)
                                    {{__('Ship')}} {{$product->ship}} {{__('days2')}}
                                @else 
                                    {{__('vnalichii')}} 
                                @endif
                            </div>
                    </div>
                    @if (isset($product->user->shop_name))
                       <div class="flex-shrink-0">
                           <a href="{{  route('front.vendor',$product->user->shop_name) }}"
                              class="product-item--footer">
                               <img class="lazy" data-src="{{ $product->user->photo ? asset('assets/images/vendor/'.$product->user->photo):asset('assets/images/noimage.png') }}" alt="Product Image">
                               <p class="text-dots">{{$product->user->shop_name ? \App\Models\Product::showNameShort($product->user->shop_name): 'Shop name doesn`t exist'}}</p>
                           </a>
                       </div>
                    @else
                        <div class="flex-shrink-0">
                            <a href="" class="product-item--footer">
                                <img class="lazy" src="/assets/images/vendor/vendor-avatar.png" alt="Product Image">
                                <p class="text-dots">{{__('Medovik')}}</p>
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        </div>

