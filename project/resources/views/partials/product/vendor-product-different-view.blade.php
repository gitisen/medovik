



@if (Session::has('view'))
@if (Session::get('view')=='list-view')
<div class="row row-cols-xxl-2 row-cols-md-2 row-cols-1 g-3 product-style-1 shop-list product-list e-bg-light e-title-hover-primary e-hover-image-zoom">
    @foreach($vprods as $product)
    <div class="col">
        <div class="product type-product">
            <div class="product-wrapper">
                <div class="product-image">
                    <a href="{{ route('front.product',$product->slug) }}" class="woocommerce-LoopProduct-link"><img class="lazy" style="border-top-left-radius: 12px;border-top-right-radius: 12px;" data-src="{{ $product->thumbnail ? asset('assets/images/thumbnails/'.$product->thumbnail):asset('assets/images/noimage.png') }}" alt="Product Image"></a>
                    <div class="hover-area">
                        @if($product->product_type == "affiliate")
                        <div class="cart-button">
                            <a href="javascript:;" data-href="{{ $product->affiliate_link }}" class="button add_to_cart_button affilate-btn" data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="{{ __('Add To Cart') }}" aria-label="{{ __('Add To Cart') }}"></a>
                        </div>
                        @else
                            @if($product->emptyStock())
                                <div class="cart-button">
                                    <a class="cart-out-of-stock button add_to_cart_button" href="#" title="{{ __('Out Of Stock') }}" ><i class="flaticon-cancel flat-mini mx-auto"></i></a>
                                </div>
                            @else
                                <div class="cart-button">
                                    <a @if($vendor->active_passive_satatus == 1)  href="javascript:;" data-href="{{ route('product.cart.add',$product->id) }}" class="add-cart button add_to_cart_button" @endif data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="{{ __('Add To Cart') }}" aria-label="{{ __('Add To Cart') }}"></a>
                                </div>
                            @endif
                        @endif
                     </div>
                </div>
                <div class="product-info">
                    <h3 class="product-title"><a href="{{ route('front.product', $product->slug) }}">{{ $product->showName() }}</a></h3>

                    <div class="shipping-feed-back">
                        <div class="star-rating">
                            <div class="rating-wrap">
                                <div class="rating-wrap">
                                    @php
                                        $rating=App\Models\Rating::ratings($product->id);
                                        $rating_count=App\Models\Rating::ratingCount($product->id);
                                    @endphp
                                        @for ($i =0 ;$i < 5; $i++)
                                            @if ($i <= $rating-0.5)
                                                <i class="fas fa-star " style="color:gold"></i>
                                            @else
                                                <i class="fas fa-star" style="color:grey"></i>
                                            @endif
                                        @endfor
                                        {{$rating_count}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="product-price">
                        <div class="price">
                            <del>{{ $product->showPreviousPrice() }}</del>
                            &nbsp;
                            <ins>{{ $product->price }}{{$product->getCarrencyRub()}}</ins>&ensp;
                            <ins>
                                @if ($product->measure == "100 Gram")
                                    <ins>(100 {{__('Gram') }})</ins>
                                @else
                                    <ins>(1 {{__('Piece') }})</ins>
                                @endif
                            </ins>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>


@else
<div class="product-item-wrapper row row-cols-xl-4 row-cols-md-3 row-cols-sm-2 row-cols-1 product-style-1 e-title-hover-primary e-image-bg-light e-hover-image-zoom e-info-center">
    @foreach($vprods as $product)
    <div class="col">
        <div class="product type-product" style="">
            <div class="product-wrapper">
                <div class="product-image">
                    <a href="{{ route('front.product',$product->slug) }}" class="woocommerce-LoopProduct-link"><img class="lazy" style="border-top-left-radius: 12px;border-top-right-radius: 12px;" data-src="{{ $product->thumbnail ? asset('assets/images/thumbnails/'.$product->thumbnail):asset('assets/images/noimage.png') }}" alt="Product Image"></a>
                    <div class="hover-area">
                        @if($product->product_type == "affiliate")
                            <div class="cart-button">
                                <a href="javascript:;" data-href="{{ $product->affiliate_link }}" class="button add_to_cart_button affilate-btn" data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="{{ __('Add To Cart') }}" aria-label="{{ __('Add To Cart') }}"></a>
                            </div>
                        @else
                            @if($product->emptyStock())
                                <div class="cart-button">
                                    <a class="cart-out-of-stock button add_to_cart_button" href="#" title="{{ __('Out Of Stock') }}" ><i class="flaticon-cancel flat-mini mx-auto"></i></a>
                                </div>
                            @else
                                <div class="cart-button">
                                    <a @if($vendor->active_passive_satatus == 1)  href="javascript:;" data-href="{{ route('product.cart.add',$product->id) }}" @endif class="add-cart button add_to_cart_button" data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="{{ __('Add To Cart') }}" aria-label="{{ __('Add To Cart') }}"></a>
                                </div>
                            @endif
                        @endif
                     </div>
                </div>
                <div class="product-info">
                    <h3 class="product-title"><a href="{{ route('front.product', $product->slug) }}">{{ $product->showName() }}</a></h3>

                    <div class="shipping-feed-back">
                        <div class="star-rating">
                            <div class="rating-wrap">
                                <div class="rating-wrap">
                                    @php
                                        $rating=App\Models\Rating::ratings($product->id);
                                        $rating_count=App\Models\Rating::ratingCount($product->id);
                                    @endphp
                                        @for ($i =0 ;$i < 5; $i++)
                                            @if ($i <= $rating-0.5)
                                                <i class="fas fa-star" style="color:gold"></i>
                                            @else
                                                <i class="fas fa-star" style="color:grey"></i>
                                            @endif
                                        @endfor
                                        {{$rating_count}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="product-price">
                        <div class="price">

                            <del>{{ $product->showPreviousPrice() }}</del>
                            &nbsp;
                            <ins>{{ $product->price }}{{$product->getCarrencyRub()}}</ins>&ensp;
                            <ins>
                                @if ($product->measure == "100 Gram")
                                    <ins>(100 {{__('Gram') }})</ins>
                                @else
                                    <ins>(1 {{__('Piece') }})</ins>
                                @endif
                            </ins>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@endif

@else
<div class="product-item-wrapper product-style-1 e-title-hover-primary e-image-bg-light e-hover-image-zoom e-info-center vendor-prods">
    @foreach($vprods as $product)
    <div class="vendor-prod-item" style="border: 1px solid #FFDFAF;border-radius: 12px;">
        <div class="product type-product">
            <div class="product-wrapper ">
                <div class="product-image prod-img-parent">
                    <a href="{{ route('front.product',$product->slug) }}" class="woocommerce-LoopProduct-link">
                        <img class="lazy" style="border-top-left-radius: 12px;border-top-right-radius: 12px;" data-src="{{ $product->thumbnail ? asset('assets/images/thumbnails/'.$product->thumbnail):asset('assets/images/noimage.png') }}" alt="Product Image">
                    </a>
                    <div class="hover-area">
                        @if($product->product_type == "affiliate")
                            <div class="cart-button">
                                <a href="javascript:;" data-href="{{ $product->affiliate_link }}" class="button add_to_cart_button affilate-btn xxxx" data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="{{ __('Add To Cart') }}" aria-label="{{ __('Add To Cart') }}"></a>
                            </div>
                        @else
                            @if($product->emptyStock())
                                <div class="cart-button">
                                    <a class="cart-out-of-stock button add_to_cart_button when-disabled yyyy" href="#" title="{{ __('Out Of Stock') }}" ><i class="flaticon-cancel flat-mini mx-auto"></i></a>
                                </div>
                            @else
                                <div class="cart-button">
                                    <a @if($vendor->active_passive_satatus == 1)  href="javascript:;"  data-href="{{ route('product.cart.add',$product->id) }}" @else class="passive-btn" @endif class="add-cart button add_to_cart_button " data-bs-toggle="tooltip" data-bs-placement="right" title="" data-bs-original-title="{{ __('Add To Cart') }}" aria-label="{{ __('Add To Cart') }}"></a>
                                </div>
                            @endif
                        @endif
                     </div>
                </div>
                <div class="preorder_block">
                            @if($product->ship != 0)
                                {{__('Ship')}} {{$product->ship}} {{__('days2')}}
                            @else 
                                {{__('vnalichii')}} 
                            @endif
                        </div>
                <div class="product-info prod-desc">
                    <h3 class="product-title text-dots">
                        <a href="{{ route('front.product', $product->slug) }}">{{ $product->showName() }}</a>
                    </h3>

                    <div class="shipping-feed-back">
                        <div class="star-rating">
                            <div class="rating-wrap">
                                <div class="rating-wrap">
                                @php $rating= App\Models\Rating::normalRating($product->id);
                        @endphp
                        @for ($i = 0; $i < 5; $i++)
                        @if ($i <= $rating-0.5)
                            <i class="gold-star ico"></i>
                        @else
                            <i class="fas fa-star" style="color:#E7E7E7"></i>
                             @endif
                         @endfor
                         {{$rating}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="product-price">
                        <div class="price">

                            <del>{{ $product->showPreviousPrice() }}</del>
                            &nbsp;
                            <ins>{{ $product->price}} {{$product->getCarrencyRub()}}</ins>&ensp;
                            <ins>
                                @if ($product->measure == "100 Gram")
                                    <ins>(100 {{__('Gram') }})</ins>
                                @else
                                    <ins>(1 {{__('Piece') }})</ins>
                                @endif
                            </ins>
                        </div>
                    </div>
                    <div class="product-price flex-grow-1">
                      
                        </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@endif










            {{-- Product Grid View --}}





