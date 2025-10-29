@if (Session::has('view'))
@if (Session::get('view')=='list-view')
<div class="row row-cols-xxl-2 row-cols-md-2 row-cols-1 g-3 product-style-1 shop-list product-list e-bg-light e-title-hover-primary e-hover-image-zoom">
   @foreach($prods as $product)
   <div class="col" >
      <div class="product type-product">
         <div class="product-wrapper">
            <div class="product-image">
               <a href="{{ route('front.product', $product->slug) }}" class="woocommerce-LoopProduct-link"><img class="lazy" data-src="{{ $product->photo ? asset('assets/images/products/'.$product->photo):asset('assets/images/noimage.png') }}" alt="Product Image"></a>
               {{--@if (round($product->offPercentage() )>0)
                    <div class="on-sale">- {{ round($product->offPercentage() )}}%</div>
               @endif--}}
               <div class="hover-area">

               </div>
            </div>
            <div class="product-info">
               <h3 class="product-title"><a href="{{ route('front.product', $product->slug) }}">{{ $product->showName() }}</a></h3>
               <div class="shipping-feed-back">
                  <div class="star-rating">
                     <div class="rating-wrap">
                        @php $rating= App\Models\Rating::normalRating($product->id);
                        @endphp
                        @for ($i = 0; $i < 5; $i++)
                        @if ($i < $rating - 0.5)
                            <i class="fas fa-star" style="color:gold"></i>
                        @else
                                 <i class="fas fa-star" style="color:grey"></i>
                             @endif
                         @endfor
                         {{$rating}}
                     </div>
                  </div>
               </div>
                <br>
                <div class="product-price">
                    <div class="price">
                        <del>{{ $product->showPreviousPrice() }}</del>&ensp;
                        <ins>{{ $product->price  }} {{$product->getCarrencyRub()}}</ins>
                        @if( $product->measure == '100 Gram')
                           <ins>(100 {{__('Gram') }})</ins>
                        @else
                           <ins>(1 {{__('Piece') }})</ins>
                        @endif
                    </div>
                </div>

                @if (isset($product->user->shop_name))
                    <a href="{{  route('front.vendor',$product->user->shop_name) }}"
                       class="woocommerce-LoopProduct-link">
                        <div class="d-flex"
                             style="justify-content: space-around; background: #FFEFD7; align-items:center">
                            <br>
                            <img style="width:60px;height: 60px;border-radius: 50%;" class="lazy"
                                 data-src="{{ $product->user->photo ? asset('assets/images/vendor/'.$product->user->photo):asset('assets/images/noimage.png') }}"
                                 alt="Product Image">
                            &ensp;
                            <p>{{$product->user->shop_name ?? 'Shop name doesn`t exist'}}</p>
                  </div>
               </a>
               @endif

            </div>
         </div>
      </div>
   </div>
   @endforeach
</div>
@else
<div class="row row-cols-xl-4  row-cols-sm-2 row-cols-1 product-style-1 e-title-hover-primary e-image-bg-light e-hover-image-zoom e-info-center">
   @foreach($prods as $product)
   <div class="col" >
      <div class="product type-product">
         <div class="product-wrapper" style="border: 2px solid black;">
            <div class="product-image">
               <a href="{{ route('front.product', $product->slug) }}" class="woocommerce-LoopProduct-link"><img class="lazy" data-src="{{ $product->photo ? asset('assets/images/products/'.$product->photo):asset('assets/images/noimage.png') }}" alt="Product Image"></a>
                {{--@if (round($product->offPercentage() )>0)
                <div class="on-sale">- {{ round($product->offPercentage() )}}%</div>
                @endif--}}
               <div class="hover-area">

               </div>
            </div>
            <div class="product-info">
               <h3 class="product-title"><a href="{{ route('front.product', $product->slug) }}">{{ $product->showName() }}</a></h3>
               <div class="shipping-feed-back">
                  <div class="star-rating">
                     <div class="rating-wrap">
                        @php $rating= App\Models\Rating::normalRating($product->id);
                        @endphp
                        @for ($i = 0; $i < 5; $i++)
                        @if ($i <= $rating-0.5)
                            <i class="fas fa-star" style="color:gold"></i>
                        @else
                                 <i class="fas fa-star" style="color:grey"></i>
                             @endif
                         @endfor
                         {{$rating}}
                     </div>
                  </div>
               </div>
                <br>
                <div class="product-price">
                    <div class="price">
                        <del>{{ $product->showPreviousPrice() }}</del>&ensp;
                        <ins>{{ $product->price  }} {{$product->getCarrencyRub()}}</ins>&ensp;
                        @if( $product->measure == '100 Gram')
                           <ins>(100 {{__('Gram') }})</ins>
                        @else
                           <ins>(1 {{__('Piece') }})</ins>
                        @endif
                    </div>
                </div>
                @if (isset($product->user->shop_name))
                    <a href="{{  route('front.vendor',$product->user->shop_name) }}"
                       class="woocommerce-LoopProduct-link">
                        <div class="d-flex"
                             style="justify-content: space-around; background: #FFEFD7; align-items:center">
                            <br>
                            <img style="width:60px;height: 60px;border-radius: 50%;" class="lazy"
                                 data-src="{{ $product->user->photo ? asset('assets/images/vendor/'.$product->user->photo):asset('assets/images/noimage.png') }}"
                                 alt="Product Image">
                            &ensp;
                     <p>{{$product->user->shop_name ?? 'Shop name doesn`t exist'}}</p>
                  </div>
               </a>
               @endif
            </div>
         </div>
      </div>
   </div>
   @endforeach
</div>

@endif
@else
<div class="product-item-wrapper  product-style-1 e-title-hover-primary e-image-bg-light e-hover-image-zoom e-info-center">
   @foreach($prods as $product)
   <div class="product-item-wrapper_item">
      <div class="product type-product">
          <div class="product-wrapper product-item">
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
                  <div class="product-item__inner--info flex-grow-1">
                      <h3 class="product-title padding-lr-16 text-dots flex-grow-1">
                          <a href="{{ route('front.product', $product->slug) }}">{{ $product->showName() }}</a></h3>
                      <div class="star-rating padding-lr-16 flex-grow-1">
                          <div class="rating-wrap">
                              @php $rating= App\Models\Rating::normalRating($product->id);
                              @endphp
                              @for ($i = 0; $i < 5; $i++)
                                  @if ($i <= $rating-0.5)
                                      <i class="gold-star ico"></i>
                                  @else
                                      <i class="fas fa-star star_rate-grey" style="color: #E7E7E7"></i>
                                  @endif
                              @endfor
                              <span class="rate-text">{{$rating}}</span>

                          </div>
                      </div>
                      <div class="product-price padding-lr-16 flex-grow-1">
                          <del class="fw--900 sale-price">{{ $product->showPreviousPrice() }}</del>
                          <ins class="fw--900">{{ $product->price  }} {{$product->getCarrencyRub()}}</ins>

                          @if( $product->measure == '100 Gram')
                            <ins>(100 {{__('Gram') }})</ins>
                          @else
                            <ins>(1 {{__('Piece') }})</ins>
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
                        @if (false)
                            <div class="product-price">
                                <div class="price">
                                    {{__('Minute')}} -  {{$product->user->cancel_time}}
                                </div>
                            </div>
                        @endif
                      @if (isset($product->user->shop_name))
                          <div class="flex-shrink-0">
                              <a href="{{  route('front.vendor',$product->user->shop_name) }}" class="product-item--footer">
                                  <img class="lazy" data-src="{{ $product->user->photo ? asset('assets/images/vendor/'.$product->user->photo):asset('assets/images/vendor/vendor-avatar.png') }}" alt="Product Image">
                                  <p class="text-dots">{{$product->user->shop_name ? Str::limit($product->user->shop_name, 50, '...') : 'Shop name doesn`t exist'}}</p>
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
      </div>
   </div>
   @endforeach
</div>
@endif


