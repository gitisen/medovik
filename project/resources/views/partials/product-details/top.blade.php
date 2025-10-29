<div class="full-row pb-0 product-single">
  <div class="container">
{{--      @if(Session::has('other-vendor'))--}}
{{--          <div id="i" onclick="this.remove()"  class="alert alert-danger validation">--}}
{{--              <button  type="button" class="close" data-dismiss="alert" aria-label="Close"><span--}}
{{--                      aria-hidden="true">×</span></button>--}}
{{--              <h3 class="">You need to close the order in one vendor, then order from another</h3>--}}
{{--          </div>--}}
{{--      @endif--}}
      <div class="entry-breadcrumbs prod-single-breadcrumb w-100">
          <nav class="breadcrumb-divider-slash" aria-label="breadcrumb">
              <ol class="breadcrumb pro-bread">
                  <li class="breadcrumb-item"><a href="{{route('front.index')}}">{{__('Home')}}</a></li>
                  <li class="breadcrumb-item"><a href="{{route('front.category',$productt->category->slug)}}">{{$productt->category->name}}</a></li>
                  @if($productt->subcategory_id != null)
                      <li class="breadcrumb-item">
                          <a href="{{ route('front.category',[$productt->category->slug, $productt->subcategory->slug]) }}">
                              {{$productt->subcategory->name}}
                          </a>
                      </li>
                  @endif
                  @if($productt->childcategory_id != null)
                      <li class="breadcrumb-item">
                          <a href="{{ route('front.category',[ $productt->category->slug,$productt->subcategory->slug,$productt->childcategory->slug]) }}">
                              {{$productt->childcategory->name}}
                          </a>
                      </li>
                  @endif
                  <li class="breadcrumb-item" style="pointer-events: none">{{ $productt->name }}</li>


              </ol>
          </nav>
      </div>
      <div class="single-product-wrapper">
          <div class=" product-single-left">
              <div class="product-images">
                  <div class="images-inner">
                      <div class="woocommerce-product-gallery woocommerce-product-gallery--with-images woocommerce-product-gallery--columns-4 images" data-columns="4" style="opacity: 1; transition: opacity 0.25s ease-in-out 0s;">
                          <figure class="woocommerce-product-gallery__wrapper">
                              <div class="slider-for">
                                  <a data-lightbox="roadtrip" href="{{asset('assets/images/products/'.$productt->photo)}}">
                                      <div class="slider-for-item">
                                          <img src="{{asset('assets/images/products/'.$productt->photo)}}" alt="Thumb Image" />
                                      </div>
                                  </a>
                                  @foreach($productt->galleries as $gal)
                                      <a data-lightbox="roadtrip" href="{{asset('assets/images/galleries/'.$gal->photo)}}">
                                          <div class="slider-for-item">
                                              <img src="{{asset('assets/images/galleries/'.$gal->photo)}}" alt="Thumb Image" />
                                          </div>
                                      </a>
                                  @endforeach
                              </div>
                              <div class="slider-nav">
                                  <div class="slider-nav-item">
                                      <img src="{{asset('assets/images/products/'.$productt->photo)}}" alt="Thumb Image" />
                                  </div>
                                  @foreach($productt->galleries as $gal)
                                      <div class="slider-nav-item">
                                          <img src="{{asset('assets/images/galleries/'.$gal->photo)}}" alt="Thumb Image" />
                                      </div>
                                  @endforeach
                              </div>
{{--                              <div class="bg-light">--}}
{{--                                  <img  id="single-image-zoom" src="{{filter_var($productt->photo, FILTER_VALIDATE_URL) ?$productt->photo:asset('assets/images/products/'.$productt->photo)}}" alt="Thumb Image" data-zoom-image="{{filter_var($productt->photo, FILTER_VALIDATE_URL) ?$productt->photo:asset('assets/images/products/'.$productt->photo)}}" />--}}
{{--                              </div>--}}

{{--                              <div id="gallery_09" class="product-slide-thumb">--}}
{{--                                  <div class="owl-carousel four-carousel dot-disable nav-arrow-middle owl-mx-5">--}}
{{--                                      <div class="item">--}}
{{--                                          <a class="active" href="{{filter_var($productt->photo, FILTER_VALIDATE_URL) ?$productt->photo:asset('assets/images/products/'.$productt->photo)}}" data-image="{{filter_var($productt->photo, FILTER_VALIDATE_URL) ?$productt->photo:asset('assets/images/products/'.$productt->photo)}}" data-zoom-image="{{filter_var($productt->photo, FILTER_VALIDATE_URL) ?$productt->photo:asset('assets/images/products/'.$productt->photo)}}">--}}
{{--                                              <img src="{{filter_var($productt->photo, FILTER_VALIDATE_URL) ?$productt->photo:asset('assets/images/products/'.$productt->photo)}}" alt="Thumb Image" />--}}
{{--                                          </a>--}}
{{--                                          <img src="{{filter_var($productt->photo, FILTER_VALIDATE_URL) ?$productt->photo:asset('assets/images/products/'.$productt->photo)}}" alt="Thumb Image" />--}}

{{--                                      </div>--}}
{{--                                  @foreach($productt->galleries as $gal)--}}
{{--                                      <div class="item">--}}
{{--                                          <a class="active" href="{{asset('assets/images/galleries/'.$gal->photo)}}" data-image="{{asset('assets/images/galleries/'.$gal->photo)}}" data-zoom-image="{{asset('assets/images/galleries/'.$gal->photo)}}">--}}
{{--                                              <img src="{{asset('assets/images/galleries/'.$gal->photo)}}" alt="Thumb Image" />--}}
{{--                                          </a>--}}
{{--                                      </div>--}}
{{--                                  @endforeach--}}
{{--                                  </div>--}}
{{--                              </div>--}}
                              @php
                                  $opacity = false;
                                  if((!is_null($productt->user->active_passive_satatus)
                                         && $productt->user->active_passive_satatus != 1)
                                         ||(!is_null($productt->user->is_vendor) && $productt->user->is_vendor != 2
                                       )
                                 ){
                                      $opacity = true;
                                 }
                              @endphp
                              @if($opacity)
                                  <div class="when-vendor-close vendor-close-mobile">
                                      <p>кондитерская временно недоступна для заказа в связи с загруженностью. Заказы будут восстановлены завтра.</p>
                                  </div>
                              @endif
                              @php
                                  $nutritionalValueGram = $productt->nutritionalValue->where('measure', "100 Gram")->first();
                                  $nutritionalValuePiece = $productt->nutritionalValue->where('measure', "1 Piece")->first();
                              @endphp

                              @if($nutritionalValueGram || $nutritionalValuePiece)
                                  <div class="nutritiona-value">
                                      <div class="nutritiona-value-inner">
                                          @if($nutritionalValueGram || $nutritionalValuePiece) <h3>{{ __('Nutritional and energy values') }}</h3> @endif
                                          @if($nutritionalValueGram)

                                              <h5>{{ __('Nutritional Values For') }} 100 {{ __('Gram') }}</h5>
                                              <hr>
                                              <table>
                                                  <tr>
                                                      <th>{{ __('KCal') }}</th>
                                                      <th>{{ __('Proteins') }}</th>
                                                      <th>{{ __('Fats') }}</th>
                                                      <th>{{ __('Carbohydrates') }}</th>
                                                  </tr>
                                                  <tr>
                                                      <td>{{$nutritionalValueGram->kkal}} {{ __('kcal') }}</td>
                                                      <td>{{$nutritionalValueGram->proteins}} {{ __('Gram') }}</td>
                                                      <td>{{$nutritionalValueGram->fats}} {{ __('Gram') }}</td>
                                                      <td>{{$nutritionalValueGram->carbohydrates}} {{ __('Gram') }}</td>
                                                  </tr>
                                              </table>
                                          @endif
                                          @if($nutritionalValuePiece)
                                              <h5>{{ __('Nutritional Values For Finished Product') }}</h5>
                                              <hr>
                                              <table>
                                                  <tr>
                                                      <th>{{ __('KCal') }}</th>
                                                      <th>{{ __('Proteins') }}</th>
                                                      <th>{{ __('Fats') }}</th>
                                                      <th>{{ __('Carbohydrates') }}</th>
                                                  </tr>
                                                  <tr>
                                                      <td>{{$nutritionalValuePiece->kkal}} {{ __('KCal') }}</td>
                                                      <td>{{$nutritionalValuePiece->proteins}} {{ __('Gram') }}</td>
                                                      <td>{{$nutritionalValuePiece->fats}} {{ __('Gram') }}</td>
                                                      <td>{{$nutritionalValuePiece->carbohydrates}} {{ __('Gram') }}</td>
                                                  </tr>
                                              </table>
                                          @endif
                                      </div>
                                  </div>
                              @endif
                              @if($productt->allergens !== null)
                              <div class="allergens">
                                  <div class="allergens-content">
                                      <h3>{{ __('Allergens') }}</h3>
                                      <div class="allergens-inner">
                                          <div class="allergens-inner-item">
                                                <span>{{__('Gluten')}}</span>
                                                <span>
                                          @if(stripos($productt->allergens, 'Gluten') !== false || stripos($productt->allergens, 'Глютен') !== false)
                                                        {{ __('Yes') }}
                                                    @else
                                                        {{ __('No') }}
                                                    @endif
                                        </span>
                                            </div>
                                          <div class="allergens-inner-item">
                                                <span>{{__('Lactose')}}</span>
                                                <span>
                                           @if(stripos($productt->allergens, 'Lactose') !== false || stripos($productt->allergens, 'Лактоза') !== false)
                                                        {{ __('Yes') }}
                                                    @else
                                                        {{ __('No') }}
                                                    @endif
                                        </span>
                                            </div>
                                          <div class="allergens-inner-item">
                                                <span>{{__('Nuts')}}</span>
                                                <span>
                                               @if(stripos($productt->allergens, 'Nuts') !== false || stripos($productt->allergens, 'Орехи') !== false)
                                                        {{ __('Yes') }}
                                                    @else
                                                        {{ __('No') }}
                                                    @endif
                                          </span>
                                            </div>
                                      </div>
                                </div>
                              </div>
                              @endif
                          </figure>
                     </div>
                 </div>
             </div>
         </div>
          <div class=" product-single-middle">
             <div class="summary entry-summary">
                 <div class="summary-inner">

                      <h1 class="product_title entry-title">{{ $productt->name }}</h1>
                      <div class="rating-wrap">
                          @php $rating= App\Models\Rating::normalRating($productt->id);
                                  @endphp
{{--                          @if (isset($data->review) && !is_null($data->review))--}}
                              @for ($i = 0; $i < 5; $i++)
                                  @if ($i <= $rating-0.5)
                                      <i class="gold-star ico"></i>
                                  @else
                                      <i class="fas fa-star" style="color:#E7E7E7"></i>
                                  @endif
                              @endfor
                          {{$rating}}
{{--                          @endif--}}
                      </div>
                     <div class="d-flex align-items-center">
                         <svg xmlns="http://www.w3.org/2000/svg" width="20" height="16" viewBox="0 0 20 16" fill="none">
                             <path d="M9.84371 16C9.71453 16 9.58508 15.9702 9.46777 15.9103C9.21785 15.7825 9.0625 15.5381 9.0625 15.2727V13.8182C9.0625 13.4172 8.71203 13.091 8.28125 13.091H7.03125C3.15422 13.091 0 10.1547 0 6.54548C0 2.9363 3.15422 0 7.03125 0H12.9688C16.8458 0 20 2.9363 20 6.54548C20 6.57556 19.9998 6.60549 19.9995 6.63534C19.9811 8.39837 19.4057 9.71968 18.1341 10.9197C16.9705 12.0178 15.2702 12.994 12.9169 14.3452C12.1244 14.8002 11.2262 15.3159 10.2631 15.8863C10.1355 15.9619 9.98973 16 9.84371 16V16ZM7.03125 1.45455C4.01578 1.45455 1.5625 3.73834 1.5625 6.54548C1.5625 9.35262 4.01578 11.6364 7.03125 11.6364H8.28125C9.57359 11.6364 10.625 12.6152 10.625 13.8182V13.9555C11.1459 13.653 11.6389 13.37 12.0967 13.1072C14.357 11.8093 15.9902 10.8716 17.0217 9.89823C18.0124 8.96335 18.4225 8.01393 18.4371 6.62123C18.4373 6.5961 18.4375 6.57083 18.4375 6.54548C18.4375 3.73834 15.9842 1.45455 12.9688 1.45455H7.03125Z" fill="#333333"/>
                             <path d="M12.9688 5.81881H7.03125C6.59977 5.81881 6.25 5.49321 6.25 5.09153C6.25 4.68986 6.59977 4.36426 7.03125 4.36426H12.9688C13.4002 4.36426 13.75 4.68986 13.75 5.09153C13.75 5.49321 13.4002 5.81881 12.9688 5.81881Z" fill="#333333"/>
                             <path d="M12.9688 8.72701H7.03125C6.59977 8.72701 6.25 8.40141 6.25 7.99974C6.25 7.59806 6.59977 7.27246 7.03125 7.27246H12.9688C13.4002 7.27246 13.75 7.59806 13.75 7.99974C13.75 8.40141 13.4002 8.72701 12.9688 8.72701Z" fill="#333333"/>
                         </svg>
{{--                         <a style="pointer-events: none" href="#reviews" class="bigbazar-rating-review-link" rel="nofollow"> <span class="rating-counts"> {{ App\Models\Rating::ratingCount($productt->id) }} {{__('Reviews')}} </span> </a>--}}
                         <a style="pointer-events: none" href="#reviews" class="bigbazar-rating-review-link" rel="nofollow"> <span class="rating-counts">{{App\Models\Rating::ratingCount($productt->id)}}  {{ trans_choice('{0} отзывов|{1} отзыв|[2,4] отзыва|[5,*] отзывов', App\Models\Rating::ratingCount($productt->id)) }}
                                 </span> </a>
                     </div>
                      <div class="d-flex prod-price product_single_prices">
                        <h3 class="current_price"> {{ $productt->showPrice() }}</h3>
                        &ensp;
                        <h3 style="color:#2C0902;font-weight: 300 !important;">
                          <del>{{ $productt->showPreviousPrice()}}</del>
                        </h3>
                      </div>


                      <p class="price-for"> {{ __('Price For') }} : @if($productt->measure == '100 Gram') 100 {{ __('Gram') }} @else 1 {{ __('Piece') }} @endif</p>
                      @if( $productt->sku != null )
                          <p class="product-offer-item product-id{{ $productt->product_type == 'affiliate' ? 'mt-4' : '' }}"><span class="h6 prod-sku">{{ __('Product SKU') }} : </span> {{ $productt->sku }}
                          </p>
                      @endif
                      @if($productt->product_type != "affiliate" && $productt->type == 'Physical')
                          <div class="multiple-item-price product-single-quantity">
                              <div class="qty">
                                  <ul class="qty-buttons">
                                      <li class="quality ctm-quality">
                                          @if($productt->minimum_qty)
                                          <div class="min gram">
                                              <p> {{ __('Min') }} </p>
                                              <span>{{ $productt->minimum_qty }} @if($productt->measure == '100 Gram')  {{ __('Gram') }} @else  {{ __('Piece') }} @endif</span>
                                          </div>
                                          @endif
                                      </li>
                                      <div class="center-side">
                                          <li>
                                              @php
                                                  //dd($productt->minimum_qty?1:0,$productt->maximum_qty?1:0 );
                                                  if (!($productt->measure == "100 Gram")){
                                                     $step = 1;
                                                     $min = 1;
                                                     if ($productt->minimum_qty){
                                                         $min = $productt->minimum_qty;
                                                     }
                                                     }else{
                                                           if ($productt->minimum_qty){
                                                               $min = $productt->minimum_qty;
                                                               $step = $productt->minimum_qty;
                                                           }else{
                                                               $step = 100;
                                                               $min = 100;
                                                           }
                                                     }
                                                     if ($productt->maximum_qty){
                                                        $max = $productt->maximum_qty;
                                                     }
                                                     else{
                                                        $max = 0;
                                                     }
                                              @endphp

                                              {{--<span class="qtminus">--}}
                                              <span data-max="{{$max}}" data-step="{{$step}}" data-min="{{$min}}" class=" minus" style="border: 1px solid black">
                                               <i class="icofont-minus"></i>
                                            </span>
                                          </li>
                                          <li>
                                              {{--                                          <input class="" type="text" id="order-qty" value="{{$min}}">--}}
                                              <input  class="qttotal" type="text" id="order-qty" value="{{$min}}">

                                              <input type="hidden" id="affilate_user" value="{{ $affilate_user }}">
                                              <input type="hidden" id="product_minimum_qty" value="{{ $productt->minimum_qty == null ? '0' : $productt->minimum_qty }}">
                                          </li>
                                          <li>
                                              {{--                                              <span class="qtplus">--}}
                                              <span data-max="{{$max}}" data-step="{{$step}}" data-min="{{$min}}" class=" plus" style="border: 1px solid black" class="">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 10 10" fill="none">
                                                    <path d="M0.998698 4.66324H8.33203" stroke="#752914" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path d="M4.66443 1V8.32636" stroke="#752914" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                              </span>
                                          </li>
                                      </div>
                                      <span style="user-select: none; font-size: 12px; color: #2C0902;font-weight: 800">@if($productt->measure == '100 Gram')  {{ __('Gram') }} @else  {{ __('Piece') }} @endif</span>
                                      <li class="quality ctm-quality">
                                          @if($productt->maximum_qty)
                                          <div class="max gram">
                                              <p style="user-select: none">{{ __('Max') }}</p>
                                              <span style="user-select: none">{{ $productt->maximum_qty }} @if($productt->measure == '100 Gram')  {{ __('Gram') }} @else  {{ __('Piece') }} @endif</span>
                                          </div>
                                          @endif

                                      </li>
                                  </ul>
                              </div>
                          </div>
                      @endif
                      <p class="day-delivery" style="user-select: none">{{ __('Date of Delivery') }}</p>
{{--                     @php--}}
{{--                     dd($add_one_day);--}}
{{--//                     $time =  now()->format('h:i');--}}
{{--////                     dd(Carbon\Carbon::now()->format('H:i') <= Carbon\Carbon::parse($delivery_time)->format('H:i'));--}}
{{--//                     if (Carbon\Carbon::now()->format('H:i') <= Carbon\Carbon::parse($delivery_time)->format('H:i')){--}}
{{--//                         $add_one_day = 0;--}}
{{--//                     }else{--}}
{{--//                         $add_one_day = 1;--}}
{{--//                     }--}}
{{--//                     dd($add_one_day);--}}
{{--                     @endphp--}}
{{--                     @dd(\App\Helpers\OrderHelper::add_day_for_order_item($productt->ship), $productt->ship)--}}
{{--                      <input class="date product-delivery-date" value="{{\Carbon\Carbon::now(config('app.timezone_now'))->addDays(\App\Helpers\OrderHelper::add_day_for_order_item($productt->ship))->toDateString()}}" min="{{\Carbon\Carbon::now()->addDays(\App\Helpers\OrderHelper::add_day_for_order_item($productt->ship))->toDateString()}}" type="date">--}}
{{--                      <input class="date" value="{{\Carbon\Carbon::now()->addDays(($productt->ship == 0 || $productt->ship == null) ?$add_one_day:$productt->ship)->toDateString()}}" min="{{\Carbon\Carbon::now()->addDays(($productt->ship == 0 || $productt->ship == null) ?$add_one_day:$productt->ship)->toDateString()}}" type="date">--}}

                     <div class="prod-single-calendar datepicker">
                         <input onpaste="return false"onkeydown="return false"
                                id="localizatedata2"
                                type="text"
                                name="date_of_state_registration"
                                class="date product-delivery-date"
                                placeholder="{{ __('Date Of State Registration') }}"
                                value="{{\Carbon\Carbon::now(config('app.timezone_now'))->addDays(\App\Helpers\OrderHelper::add_day_for_order_item($productt->ship))->format('Y-m-d')}}"
                                minDate="{{\Carbon\Carbon::now()->addDays(\App\Helpers\OrderHelper::add_day_for_order_item($productt->ship))->toDateString()}}"
                         >
                         <svg xmlns="http://www.w3.org/2000/svg" width="20" height="22" viewBox="0 0 20 22" fill="none">
                             <path fill-rule="evenodd" clip-rule="evenodd" d="M0.34375 8.4043C0.34375 7.99008 0.679536 7.6543 1.09375 7.6543H18.9177C19.3319 7.6543 19.6677 7.99008 19.6677 8.4043C19.6677 8.81851 19.3319 9.1543 18.9177 9.1543H1.09375C0.679536 9.1543 0.34375 8.81851 0.34375 8.4043Z" fill="#202630"/>
                             <path fill-rule="evenodd" clip-rule="evenodd" d="M13.6953 12.3096C13.6953 11.8954 14.0311 11.5596 14.4453 11.5596H14.4546C14.8688 11.5596 15.2046 11.8954 15.2046 12.3096C15.2046 12.7238 14.8688 13.0596 14.4546 13.0596H14.4453C14.0311 13.0596 13.6953 12.7238 13.6953 12.3096Z" fill="#202630"/>
                             <path fill-rule="evenodd" clip-rule="evenodd" d="M9.25781 12.3096C9.25781 11.8954 9.5936 11.5596 10.0078 11.5596H10.0171C10.4313 11.5596 10.7671 11.8954 10.7671 12.3096C10.7671 12.7238 10.4313 13.0596 10.0171 13.0596H10.0078C9.5936 13.0596 9.25781 12.7238 9.25781 12.3096Z" fill="#202630"/>
                             <path fill-rule="evenodd" clip-rule="evenodd" d="M4.80469 12.3096C4.80469 11.8954 5.14047 11.5596 5.55469 11.5596H5.56395C5.97817 11.5596 6.31395 11.8954 6.31395 12.3096C6.31395 12.7238 5.97817 13.0596 5.56395 13.0596H5.55469C5.14047 13.0596 4.80469 12.7238 4.80469 12.3096Z" fill="#202630"/>
                             <path fill-rule="evenodd" clip-rule="evenodd" d="M13.6953 16.1963C13.6953 15.7821 14.0311 15.4463 14.4453 15.4463H14.4546C14.8688 15.4463 15.2046 15.7821 15.2046 16.1963C15.2046 16.6105 14.8688 16.9463 14.4546 16.9463H14.4453C14.0311 16.9463 13.6953 16.6105 13.6953 16.1963Z" fill="#202630"/>
                             <path fill-rule="evenodd" clip-rule="evenodd" d="M9.25781 16.1963C9.25781 15.7821 9.5936 15.4463 10.0078 15.4463H10.0171C10.4313 15.4463 10.7671 15.7821 10.7671 16.1963C10.7671 16.6105 10.4313 16.9463 10.0171 16.9463H10.0078C9.5936 16.9463 9.25781 16.6105 9.25781 16.1963Z" fill="#202630"/>
                             <path fill-rule="evenodd" clip-rule="evenodd" d="M4.80469 16.1963C4.80469 15.7821 5.14047 15.4463 5.55469 15.4463H5.56395C5.97817 15.4463 6.31395 15.7821 6.31395 16.1963C6.31395 16.6105 5.97817 16.9463 5.56395 16.9463H5.55469C5.14047 16.9463 4.80469 16.6105 4.80469 16.1963Z" fill="#202630"/>
                             <path fill-rule="evenodd" clip-rule="evenodd" d="M14.0469 0.25C14.4611 0.25 14.7969 0.585786 14.7969 1V4.29078C14.7969 4.70499 14.4611 5.04078 14.0469 5.04078C13.6327 5.04078 13.2969 4.70499 13.2969 4.29078V1C13.2969 0.585786 13.6327 0.25 14.0469 0.25Z" fill="#202630"/>
                             <path fill-rule="evenodd" clip-rule="evenodd" d="M5.96875 0.25C6.38296 0.25 6.71875 0.585786 6.71875 1V4.29078C6.71875 4.70499 6.38296 5.04078 5.96875 5.04078C5.55454 5.04078 5.21875 4.70499 5.21875 4.29078V1C5.21875 0.585786 5.55454 0.25 5.96875 0.25Z" fill="#202630"/>
                             <path fill-rule="evenodd" clip-rule="evenodd" d="M1.76749 3.22937C2.76914 2.2772 4.16751 1.8291 5.77096 1.8291H14.2383C15.8457 1.8291 17.2449 2.27686 18.2448 3.23009C19.2504 4.18867 19.7548 5.56549 19.75 7.22317V16.3474C19.75 18.0051 19.243 19.3834 18.2371 20.3438C17.2366 21.2991 15.8377 21.7499 14.229 21.7499H5.77096C4.16301 21.7499 2.76302 21.2898 1.76225 20.3198C0.757741 19.3462 0.25 17.9507 0.25 16.2718V7.22213C0.25 5.5633 0.760038 4.18705 1.76749 3.22937ZM2.80096 4.31654C2.1571 4.9286 1.75 5.87387 1.75 7.22213V16.2718C1.75 17.6472 2.1594 18.6158 2.8062 19.2427C3.45673 19.8732 4.44222 20.2499 5.77096 20.2499H14.229C15.5663 20.2499 16.5528 19.878 17.2013 19.2589C17.8444 18.6448 18.25 17.6968 18.25 16.3474V7.22213L18.25 7.21982C18.2541 5.87097 17.8507 4.92673 17.2098 4.31582C16.5631 3.69931 15.5768 3.3291 14.2383 3.3291H5.77096C4.43772 3.3291 3.45061 3.69897 2.80096 4.31654Z" fill="#202630"/>
                         </svg>
                     </div>

                     <div class="product-price">
                         <!-- <div class="price"> -->
                                @if($productt->ship != 0)
                                    {{__('Ship')}} {{$productt->ship}} {{__('days2')}}
                                @else 
                                    {{__('vnalichii')}} 
                                @endif
                         <!-- </div> -->
                     </div>
                     <div class="product-price">
                         <div class="price">
                             {{__('Minute')}} {{$productt->user->cancel_time}} {{__('min2')}}
                         </div>
                     </div>

                      <div class="pro-details">



                         <div class="pro-info">
                             @if($productt->shelf_life != null)
                             <p>{{ __('Shelf life in days') }}  {{$productt->shelf_life}} {{trans_choice('auth.days',(int)$productt->shelf_life)}} </p>
                             @endif
{{--

                              <p class="price">
                                  <span class="woocommerce-Price-amount amount mr-4">
                                      <bdi><span class="woocommerce-Price-currencySymbol" id="sizeprice">{{ $productt->showPrice() }}</bdi>
                                  </span>
                                  <del class="ml-3"><small>{{ $productt->showPreviousPrice() }}</small></del>
                                 <span class="on-sale"><span>{{ round((float)$productt->offPercentage() )}}</span>% Off</span>

                              </p>

                            @if($productt->type == 'Physical')
                               @if($productt->emptyStock())
                                     <div class="stock-availability out-stock">{{ ('Out Of Stock') }}</div>
                                     @else
                                     <div class="stock-availability in-stock text-bold">{{ $gs->show_stock == 0 ? '' : $productt->stock }} {{ ('In Stock') }}</div>
                               @endif
                            @endif



                         {{-- PRODUCT OTHER DETAILS SECTION --}}
                         <div class="product-offers">
                            <ul class="product-offers-list">
{{--                               @if($productt->ship != null)--}}
{{--                               <li class="product-offer-item"><span class="h6">{{ __('Estimated Shipping Time:') }}</span> {{ $productt->ship }}--}}
{{--                               </li>--}}
{{--                               @endif--}}
{{--                               @if( $productt->sku != null )--}}
{{--                               <li class="product-offer-item product-id{{ $productt->product_type == 'affiliate' ? 'mt-4' : '' }}"><span class="h6">{{ __('Product SKU') }} : </span> {{ $productt->sku }}--}}
{{--                               </li>--}}
{{--                               @endif--}}
                                  {{-- PRODUCT LICENSE SECTION --}}
                                  @if($productt->type == 'License')
                                  @if($productt->platform != null)
                                  <li class="product-offer-item license-id"><span class="h6">{{ __('Platform:') }}</span> {{ $productt->platform }}
                                  </li>
                                  @endif
                                  @if($productt->region != null)
                                  <li class="product-offer-item license-id"><span class="h6">{{ __('Region:') }}</span> {{ $productt->region }}
                                  </li>
                                  @endif
                                  @if($productt->licence_type != null)
                                  <li class="product-offer-item license-id"><span class="h6"> {{ __('License Type:') }}</span> {{ $productt->licence_type }}
                                  </li>
                                  @endif
                               @endif
                               {{-- PRODUCT LICENSE SECTION ENDS--}}
                            </ul>
                         </div>
                         </div>
                         {{-- PRODUCT OTHER DETAILS SECTION ENDS --}}
                          </div>
                         @if ($productt->stock_check == 1)
                              @if(!empty($productt->size))
                              <div class="product-size">
                                  <p class="title">{{ __('Size :') }}</p>
                                  <ul class="siz-list">
                                    @foreach(array_unique($productt->size) as $key => $data1)
                                  <li class="{{ $loop->first ? 'active' : '' }}" data-key="{{ str_replace(' ','',$data1) }}">
                                        <span class="box">
                                          {{ $data1 }}
                                        </span>
                                      </li>
                                    @endforeach
                                  </ul>
                                </div>
                         @endif
                         {{-- PRODUCT COLOR SECTION  --}}

    @if(!empty($productt->color))

      <div class="product-color">
          <div class="title">{{ __('Color :') }}</div>
          <ul class="color-list">
            @foreach($productt->color as $key => $data1)
              <li class="{{ $loop->first ? 'active' : '' }} {{ $productt->IsSizeColor($productt->size[$key]) ? str_replace(' ','',$productt->size[$key]) : ''  }} {{ $productt->size[$key] == $productt->size[0] ? 'show-colors' : '' }}">
                <span class="box" data-color="{{ $productt->color[$key] }}" style="background-color: {{ $productt->color[$key] }}">

                  <input type="hidden" class="size" value="{{ $productt->size[$key] }}">
                  <input type="hidden" class="size_qty" value="{{ $productt->size_qty[$key] }}">
                  <input type="hidden" class="size_key" value="{{$key}}">
                  <input type="hidden" class="size_price" value="{{ round($productt->size_price[$key] * $curr->value,2) }}">

                </span>
              </li>
            @endforeach
          </ul>
       </div>

    @endif

      {{-- PRODUCT COLOR SECTION ENDS  --}}
      @else
      @if(!empty($productt->size_all))
      <div class="product-size" data-key="false">
       <p class="title">{{ __('Size :') }}</p>
       <ul class="siz-list">
             @foreach(array_unique(explode(',',$productt->size_all)) as $key => $data1)
             <li class="{{ $loop->first ? 'active' : '' }}" data-key="{{ str_replace(' ','',$data1) }}">
                <span class="box">
                {{ $data1 }}
                <input type="hidden" class="size" value="{{$data1}}">
                <input type="hidden" class="size_key" value="{{$key}}">
                </span>
             </li>
             @endforeach
       </ul>
      </div>
      @endif
      @if(!empty($productt->color_all))
       <div class="product-color" data-key="false">
       <div class="title">{{ __('Color :') }}</div>
          <ul class="color-list">

                @foreach(explode(',',$productt->color_all) as $key => $color1)

                <li class="{{ $loop->first ? 'active' : '' }} show-colors">
                   <span class="box" data-color="{{ $color1 }}" style="background-color: {{ $color1 }}">
                   <input type="hidden" class="size_price" value="0">
                   </span>
                </li>
                @endforeach
          </ul>
       </div>
       @endif
  @endif
              <input type="hidden" id="product_price" value="{{ round($productt->vendorPrice() * $curr->value,2) }}">
              <input type="hidden" id="product_id" value="{{ $productt->id }}">
              <input type="hidden" id="curr_pos" value="{{ $gs->currency_format }}">
              <input type="hidden" id="curr_sign" value="{{ $curr->sign }}">
                  {{-- PRODUCT STOCK CONDITION SECTION  --}}

      @if(!empty($productt->size))
      <input type="hidden" id="stock" value="{{ $productt->size_qty[0] }}">
      @else
      @if(!$productt->emptyStock())
        <input type="hidden" id="stock" value="{{ $productt->stock }}">
      @elseif($productt->type != 'Physical')
        <input type="hidden" id="stock" value="0">
      @else
        <input type="hidden" id="stock" value="">
      @endif
    @endif
    @if($ps->deal_of_the_day==1)
    @if($productt->is_discount==1 && $productt->discount_date >= date('Y-m-d') && $productt->user->is_vendor==2)
    <div class="time-count time-box text-center my-30 flex-between w-75" data-countdown="{{ $productt['discount_date']}}"></div>
    @endif
    @endif

    {{-- PRODUCT STOCK CONDITION SECTION ENDS --}}

{{--                      <div class="yith-wcwl-add-to-wishlist wishlist-fragment mt-3">--}}
{{--                          @if(Auth::check())--}}
{{--                          <div class="wishlist-button">--}}
{{--                              <a class="add_to_wishlist new" id="add-to-wish" href="javascript:;" data-href="{{ route('user-wishlist-add',$productt->id) }}"data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Add to Wishlist" aria-label="Add to Wishlist">{{ __('Wishlist') }}</a>--}}
{{--                          </div>--}}
{{--                          @else--}}
{{--                          <div class="wishlist-button">--}}
{{--                              <a class="add_to_wishlist" href="{{ route('user.login') }}" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Add to Wishlist" aria-label="Add to Wishlist">{{ __('Wishlist') }}</a>--}}
{{--                          </div>--}}
{{--                          @endif--}}
{{--                          <div class="compare-button">--}}
{{--                              <a class="compare button" data-href="{{ route('product.compare.add',$productt->id) }}" href="javascrit:;" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Compare" aria-label="Compare">{{ __('Compare') }}</a>--}}
{{--                          </div>--}}

{{--                      </div>--}}


{{--                       @if($gs->is_report)--}}

    {{-- PRODUCT REPORT SECTION --}}

{{--                  @if(Auth::guard('web')->check())--}}

{{--                  <div class="report-area">--}}
{{--                      <a class="report-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#report-modal"><i class="fas fa-flag"></i> {{__('Report This Item')}}</a>--}}
{{--                  </div>--}}
{{--                  @else--}}
{{--                  <div class="report-area">--}}
{{--                      <a class="report-item" href="{{route('user.login')}}"><i class="fas fa-flag"></i> {{__('Report This Item')}} </a>--}}
{{--                  </div>--}}
{{--                  @endif--}}

    {{-- PRODUCT REPORT SECTION ENDS --}}

{{--    @endif--}}

{{--                          <div class="my-4 social-linkss social-sharing a2a_kit a2a_kit_size_32">--}}
{{--                              <h5 class="mb-2">{{ __('Share Now') }}</h5>--}}
{{--                              <ul class="social-icons py-1 share-product social-linkss py-md-0">--}}
{{--                                  <li>--}}
{{--                                  <a class="facebook a2a_button_facebook" href="">--}}
{{--                                      <i class="fab fa-facebook-f"></i>--}}
{{--                                  </a>--}}
{{--                                  </li>--}}
{{--                                  <li>--}}
{{--                                  <a class="twitter a2a_button_twitter" href="">--}}
{{--                                      <i class="fab fa-twitter"></i>--}}
{{--                                  </a>--}}
{{--                                  </li>--}}
{{--                                  <li>--}}
{{--                                  <a class="linkedin a2a_button_linkedin" href="">--}}
{{--                                      <i class="fab fa-linkedin-in"></i>--}}
{{--                                  </a>--}}
{{--                                  </li>--}}
{{--                                  <li>--}}
{{--                                  <a class="pinterest a2a_button_pinterest" href="">--}}
{{--                                      <i class="fab fa-pinterest-p"></i>--}}
{{--                                  </a>--}}
{{--                                  </li>--}}
{{--                                  <li>--}}
{{--                                      <a class="instagram a2a_button_whatsapp" href="">--}}
{{--                                      <i class="fab fa-whatsapp"></i>--}}
{{--                                      </a>--}}
{{--                                  </li>--}}
{{--                              </ul>--}}

{{--                          </div>--}}
                          <script async src="https://static.addtoany.com/menu/page.js"></script>

                          @if (!empty($productt->attributes))

                      @php
                        $attrArr = json_decode($productt->attributes, true);
                        $empty = false;


                        foreach ($attrArr as $item) {
                            foreach ($item['options'] as $option) {
                                if (isset($option['option_show_check']) && $option['option_show_check'] == '1') {
                                    $empty = true;
                                    break;
                                }
                            }
                        }




                      @endphp
                    @endif
                    {{-- @if (!empty($attrArr) && $empty ) --}}
                    @if (!empty($attrArr)) 
                         <style>
                             [data-bs-toggle="collapse"] .fa:before {
                                 content: "\f139";
                             }

                             [data-bs-toggle="collapse"].collapsed .fa:before {
                                 content: "\f13a";
                             }
                         </style>
                         <div class="all-ingredients" type="button">
                              <div class="d-flex justify-content-between">
                                  <div class="d-flex justify-content-between align-items-center w-100 toggle-accordion">
                                      <h2 class="Ingredients-text" data-toggle="collapse">{{__('Ingridients')}}</h2>
                                      <svg class="toggle-arrow" xmlns="http://www.w3.org/2000/svg" width="15" height="8" viewBox="0 0 15 8" fill="none">
                                          <path fill-rule="evenodd" clip-rule="evenodd" d="M14.0516 7.79325C13.787 8.06892 13.3581 8.06892 13.0936 7.79325L7.25 1.70415L1.40643 7.79325C1.14188 8.06892 0.712961 8.06892 0.448413 7.79325C0.183865 7.51759 0.183865 7.07065 0.448413 6.79498L6.77099 0.206748C7.03554 -0.0689157 7.46446 -0.0689157 7.72901 0.206748L14.0516 6.79498C14.3161 7.07065 14.3161 7.51759 14.0516 7.79325Z" fill="#130F26"/>
                                      </svg>
                                  </div>
                                  <div class="d-flex align-items-center justify-content-between Ingredients" style="width: auto;padding-left: 24px;">
                                      <button class="help_btn"  type="button" data-bs-toggle="collapse" data-bs-target="#asdf" aria-expanded="false" aria-controls="collapseExample">
                                          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                              <path d="M10 0C4.48 0 0 4.481 0 10C0 15.521 4.48 20 10 20C15.53 20 20 15.521 20 10C20 4.481 15.53 0 10 0Z" fill="#FFAF36"/>
                                              <path d="M10.005 7.08008C9.515 7.08008 9.125 6.68008 9.125 6.20008C9.125 5.72008 9.515 5.33008 9.995 5.33008C10.485 5.33008 10.875 5.72008 10.875 6.20008C10.875 6.68008 10.485 7.08008 10.005 7.08008Z" fill="white"/>
                                              <path d="M9.125 8.96008C9.125 8.48108 9.525 8.08008 10.005 8.08008C10.485 8.08008 10.875 8.48108 10.875 8.96008V13.3801C10.875 13.8611 10.485 14.2501 10.005 14.2501C9.525 14.2501 9.125 13.8611 9.125 13.3801V8.96008Z" fill="white"/>
                                          </svg>
                                      </button>
                                  </div>
                              </div>
                             <div class="Ingredients-desc">
                                 <p class="">Вы можете заменить ниже приведенные ингредиенты исходя из личных предпочтений.</p>
                             </div>
                         </div>
                       <div class="position-relative">
                           <div class="help-body collapse show" id="asdf">
                               <div class="help_body_desc">
                                   {{__('Внимание, после замены продуктов в составе изделия, вкус может отличаться от оригинального и привычного.
                                   А также может измениться итоговая цена продукта.')}}
                               </div>
                           </div>
                       </div>

                          <div class="product-attributes my-4">
                        <div class="row gy-4">

                        @foreach ($attrArr as $attrKey => $attrVal)
                            @if(in_array('1', array_column($attrVal['options'], 'option_show_check')))
{{--                                @if($optionVal['option_show_check'] == 1)--}}

                                {{--                          @if (array_key_exists("details_status",$attrVal) && $attrVal['details_status'] == 1)--}}

                                <div class="col-lg-6">
                                    <div class="form-group">
                                      <strong class="text-capitalize mb-2 d-block  subtitles-for-inputs">{{ str_replace("_", " ", $attrKey) }}</strong>
                                      <div class="recipes-item-parent">
                                          @php $selected = 0 @endphp
                                      @foreach ($attrVal['options'] as $optionKey => $optionVal)
                                              @if($optionVal['option_show_check'] == 1)
                                                  @php $selected +=1 @endphp
{{--                                              {{$optionVal['option_show_check'] == 1 ? 'checked' : '' }}--}}
{{--                                          @dd($optionVal)--}}
                                        <div class="custom-control custom-radio form-check recipes-item">
                                              <input type="hidden" class="keys" value="">
                                              <input type="hidden" class="values" value="">
                                                <div>
                                                    <input data-step="{{$step}}" type="radio" id="{{$attrKey}}{{ $optionKey }}" name="{{ $attrKey }}" class="form-check-input custom-control-input product-attr"  data-key="{{ $attrKey }}" data-price = "{{$optionVal['price']}}" value="{{ $optionVal['option_name'] }}" {{$selected ==1 ? 'checked' : '' }}>

                                                </div>
                                          <label class="form-check-label" for="{{$attrKey}}{{ $optionKey }}">{{ str_replace( '_', ' ', $optionKey) }}

                                          @if (isset($optionVal['price']))
                                              @if($optionVal['price']>=0)
                                                      +
                                                  @endif

                                                  {{\App\Helpers\PriceHelper::showCurrencyPrice($optionVal['price'])}}
                                          @endif
                                          </label>
                                        </div>
                                              @endif
                                      @endforeach
                                      </div>
                                    </div>
                                </div>
                                @endif
{{--                                @endif--}}

                                {{--                          @endif--}}
                        @endforeach
                        </div>
                          </div>
                     @endif

                     <div class="d-flex prod-single-buttons-parent">
                         {{--                            @if($productt->product_type != "affiliate" && $productt->type == 'Physical')--}}
                         {{--                               <div class="multiple-item-price m-1 me-3">--}}
                         {{--                                  <div class="qty">--}}
                         {{--                                     <ul class=" qty-buttons">--}}
                         {{--                                         <li>--}}
                         {{--                                             {{ $productt->minimum_qty }}--}}
                         {{--                                         </li>--}}
                         {{--                                         <li>--}}
                         {{--                                            <span class="qtminus">--}}
                         {{--                                               <i class="icofont-minus"></i>--}}
                         {{--                                            </span>--}}
                         {{--                                         </li>--}}
                         {{--                                         <li>--}}
                         {{--                                          <input class="qttotal" type="text" id="order-qty" value="{{ $productt->minimum_qty == null ? '1' : (int)$productt->minimum_qty }}">--}}
                         {{--                                          <input type="hidden" id="affilate_user" value="{{ $affilate_user }}">--}}
                         {{--                                          <input type="hidden" id="product_minimum_qty" value="{{ $productt->minimum_qty == null ? '0' : $productt->minimum_qty }}">--}}
                         {{--                                          </li>--}}
                         {{--                                          <li>--}}
                         {{--                                              <span class="qtplus">--}}
                         {{--                                                  <i class="icofont-plus"></i>--}}
                         {{--                                              </span>--}}
                         {{--                                          </li>--}}
                         {{--                                          <li>--}}
                         {{--                                              {{ $productt->maximum_qty }}--}}
                         {{--                                          </li>--}}

                         {{--                                     </ul>--}}
                         {{--                                  </div>--}}
                         {{--                               </div>--}}
                         {{--                          @endif--}}

                         {{-- PRODUCT QUANTITY SECTION ENDS --}}



                         @if($productt->product_type == "affiliate")

                             <ul>
                                 <li class="addtocart prod-single-buttons">
                                     @if (is_null($productt->user->active_passive_satatus))
                                         <a  href="javascript:;" class="affilate-btn"  data-href="{{ $productt->affiliate_link }}" target="_blank" > {{ __('Buy Now') }}</a>
                                     @else
                                         <a @if($productt->user->active_passive_satatus == 1) href="javascript:;" class="affilate-btn"  data-href="{{ $productt->affiliate_link }}" target="_blank" @endif> {{ __('Buy Now') }}</a>

                                     @endif
                                 </li>
                                 @else
                                     @if($productt->emptyStock())
                                         <li class="addtocart">
                                             <a href="javascript:;" class="cart-out-of-stock">{{ __('Out Of Stock') }}</a>
                                         </li>
                                     @else
                                         <li class="addtocart prod-single-buttons">
                                             @if (is_null($productt->user->active_passive_satatus))
                                                 <a  class="d-flex align-items-center" href="javascript:;" id="addcrt">
                                                     <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                         <g clip-path="url(#clip0_7219_13109)">
                                                             <path d="M7 24C8.10457 24 9 23.1046 9 22C9 20.8954 8.10457 20 7 20C5.89543 20 5 20.8954 5 22C5 23.1046 5.89543 24 7 24Z" fill="white"/>
                                                             <path d="M17 24C18.1046 24 19 23.1046 19 22C19 20.8954 18.1046 20 17 20C15.8954 20 15 20.8954 15 22C15 23.1046 15.8954 24 17 24Z" fill="white"/>
                                                             <path d="M23 3H21V1C21 0.734784 20.8946 0.48043 20.7071 0.292893C20.5196 0.105357 20.2652 0 20 0C19.7348 0 19.4804 0.105357 19.2929 0.292893C19.1054 0.48043 19 0.734784 19 1V3H17C16.7348 3 16.4804 3.10536 16.2929 3.29289C16.1054 3.48043 16 3.73478 16 4C16 4.26522 16.1054 4.51957 16.2929 4.70711C16.4804 4.89464 16.7348 5 17 5H19V7C19 7.26522 19.1054 7.51957 19.2929 7.70711C19.4804 7.89464 19.7348 8 20 8C20.2652 8 20.5196 7.89464 20.7071 7.70711C20.8946 7.51957 21 7.26522 21 7V5H23C23.2652 5 23.5196 4.89464 23.7071 4.70711C23.8946 4.51957 24 4.26522 24 4C24 3.73478 23.8946 3.48043 23.7071 3.29289C23.5196 3.10536 23.2652 3 23 3Z" fill="white"/>
                                                             <path d="M21.771 9.726C21.6417 9.70181 21.5089 9.70352 21.3803 9.73103C21.2516 9.75854 21.1297 9.81132 21.0216 9.88629C20.9136 9.96126 20.8214 10.0569 20.7506 10.1678C20.6798 10.2786 20.6316 10.4024 20.609 10.532C20.4843 11.2242 20.1203 11.8505 19.5808 12.3016C19.0412 12.7527 18.3603 12.9999 17.657 13H5.418L4.478 5H13C13.2652 5 13.5196 4.89464 13.7071 4.70711C13.8946 4.51957 14 4.26522 14 4C14 3.73478 13.8946 3.48043 13.7071 3.29289C13.5196 3.10536 13.2652 3 13 3H4.242L4.2 2.648C4.11382 1.9186 3.76306 1.24615 3.21419 0.758104C2.66532 0.270054 1.95647 0.000312836 1.222 0L1 0C0.734784 0 0.48043 0.105357 0.292893 0.292893C0.105357 0.48043 0 0.734784 0 1C0 1.26522 0.105357 1.51957 0.292893 1.70711C0.48043 1.89464 0.734784 2 1 2H1.222C1.46693 2.00003 1.70334 2.08996 1.88637 2.25272C2.06941 2.41547 2.18634 2.63975 2.215 2.883L3.591 14.583C3.73385 15.7998 4.31848 16.9218 5.23391 17.736C6.14934 18.5502 7.33185 19 8.557 19H19C19.2652 19 19.5196 18.8946 19.7071 18.7071C19.8946 18.5196 20 18.2652 20 18C20 17.7348 19.8946 17.4804 19.7071 17.2929C19.5196 17.1054 19.2652 17 19 17H8.557C7.93652 17.0001 7.33127 16.8078 6.82461 16.4497C6.31796 16.0915 5.93483 15.585 5.728 15H17.657C18.8291 15.0001 19.9641 14.5884 20.8635 13.8368C21.763 13.0852 22.3698 12.0415 22.578 10.888C22.6014 10.7587 22.599 10.6261 22.5711 10.4977C22.5432 10.3693 22.4902 10.2477 22.4153 10.1398C22.3403 10.0319 22.2449 9.93978 22.1343 9.86878C22.0238 9.79778 21.9003 9.74926 21.771 9.726Z" fill="white"/>
                                                         </g>
                                                         <defs>
                                                             <clipPath id="clip0_7219_13109">
                                                                 <rect width="24" height="24" fill="white"/>
                                                             </clipPath>
                                                         </defs>
                                                     </svg>
                                                     {{ __('Add to Cart')}}
                                                 </a>
                                             @else
                                                 <a @if($opacity) style="background: #F4CD88 !important;" @endif @if( $productt->user->active_passive_satatus == 1) href="javascript:;" id="addcrt" @endif>
                                                     <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                         <g clip-path="url(#clip0_6647_12771)">
                                                             <path d="M7 24C8.10457 24 9 23.1046 9 22C9 20.8954 8.10457 20 7 20C5.89543 20 5 20.8954 5 22C5 23.1046 5.89543 24 7 24Z" fill="white"/>
                                                             <path d="M17 24C18.1046 24 19 23.1046 19 22C19 20.8954 18.1046 20 17 20C15.8954 20 15 20.8954 15 22C15 23.1046 15.8954 24 17 24Z" fill="white"/>
                                                             <path d="M23 3H21V1C21 0.734784 20.8946 0.48043 20.7071 0.292893C20.5196 0.105357 20.2652 0 20 0C19.7348 0 19.4804 0.105357 19.2929 0.292893C19.1054 0.48043 19 0.734784 19 1V3H17C16.7348 3 16.4804 3.10536 16.2929 3.29289C16.1054 3.48043 16 3.73478 16 4C16 4.26522 16.1054 4.51957 16.2929 4.70711C16.4804 4.89464 16.7348 5 17 5H19V7C19 7.26522 19.1054 7.51957 19.2929 7.70711C19.4804 7.89464 19.7348 8 20 8C20.2652 8 20.5196 7.89464 20.7071 7.70711C20.8946 7.51957 21 7.26522 21 7V5H23C23.2652 5 23.5196 4.89464 23.7071 4.70711C23.8946 4.51957 24 4.26522 24 4C24 3.73478 23.8946 3.48043 23.7071 3.29289C23.5196 3.10536 23.2652 3 23 3Z" fill="white"/>
                                                             <path d="M21.771 9.726C21.6417 9.70181 21.5089 9.70352 21.3803 9.73103C21.2516 9.75854 21.1297 9.81132 21.0216 9.88629C20.9136 9.96126 20.8214 10.0569 20.7506 10.1678C20.6798 10.2786 20.6316 10.4024 20.609 10.532C20.4843 11.2242 20.1203 11.8505 19.5808 12.3016C19.0412 12.7527 18.3603 12.9999 17.657 13H5.418L4.478 5H13C13.2652 5 13.5196 4.89464 13.7071 4.70711C13.8946 4.51957 14 4.26522 14 4C14 3.73478 13.8946 3.48043 13.7071 3.29289C13.5196 3.10536 13.2652 3 13 3H4.242L4.2 2.648C4.11382 1.9186 3.76306 1.24615 3.21419 0.758104C2.66532 0.270054 1.95647 0.000312836 1.222 0L1 0C0.734784 0 0.48043 0.105357 0.292893 0.292893C0.105357 0.48043 0 0.734784 0 1C0 1.26522 0.105357 1.51957 0.292893 1.70711C0.48043 1.89464 0.734784 2 1 2H1.222C1.46693 2.00003 1.70334 2.08996 1.88637 2.25272C2.06941 2.41547 2.18634 2.63975 2.215 2.883L3.591 14.583C3.73385 15.7998 4.31848 16.9218 5.23391 17.736C6.14934 18.5502 7.33185 19 8.557 19H19C19.2652 19 19.5196 18.8946 19.7071 18.7071C19.8946 18.5196 20 18.2652 20 18C20 17.7348 19.8946 17.4804 19.7071 17.2929C19.5196 17.1054 19.2652 17 19 17H8.557C7.93652 17.0001 7.33127 16.8078 6.82461 16.4497C6.31796 16.0915 5.93483 15.585 5.728 15H17.657C18.8291 15.0001 19.9641 14.5884 20.8635 13.8368C21.763 13.0852 22.3698 12.0415 22.578 10.888C22.6014 10.7587 22.599 10.6261 22.5711 10.4977C22.5432 10.3693 22.4902 10.2477 22.4153 10.1398C22.3403 10.0319 22.2449 9.93978 22.1343 9.86878C22.0238 9.79778 21.9003 9.74926 21.771 9.726Z" fill="white"/>
                                                         </g>
                                                         <defs>
                                                             <clipPath id="clip0_6647_12771">
                                                                 <rect width="24" height="24" fill="white"/>
                                                             </clipPath>
                                                         </defs>
                                                     </svg>
                                                     {{ __('Add to Cart')}}
                                                 </a>
                                             @endif
                                         </li>
                                         <li class="addtocart prod-single-buttons">
                                             @if (is_null($productt->user->active_passive_satatus))
                                                 <a id="qaddcrt" href="javascript:;">{{ __('Buy Now') }}</a>
                                             @else
                                                 <a @if($opacity) style="background: #F4CD88 !important;" @endif  @if($productt->user->active_passive_satatus == 1) id="qaddcrt" href="javascript:;" @endif>{{ __('Buy Now') }}</a>
                                             @endif

                                         </li>
                                     @endif
                             </ul>
                         @endif
                     </div>

                 </div>
             </div>
         </div>
          <div class="product-single-right">
              <div class="pro-details-sidebar-item">
                  @if($productt->user->shop_name)
                      <a href="{{ $productt->user->shop_name ? route('front.vendor', $productt->user->shop_name ) : ''}}">
                          @endif
                          @if( $productt->user_id  != 0)
                              <a href="{{$productt->user->shop_name ? route('front.vendor', $productt->user->shop_name ) : ''}}">

                                  @if(isset($productt->user))
                                      {{--                      @dd($productt->user->shop_image)--}}
                                      {{--                      @dd($productt->user)--}}
                                      <div class="d-flex  pro-details-sidebar-item__inner">
                                          <img width="48px" height="48px" src="{{ $productt->user->photo ?  asset('assets/images/vendor/'. $productt->user->photo) : asset('assets/images/vendor/vendor-avatar.png')}}" alt="">
                                         <div class="pro-details-sidebar-item__inner__desc">
                                             <a href="{{$productt->user->shop_name ? route('front.vendor', $productt->user->shop_name ) : ''}}">{{ $productt->user->shop_name }}</a>
                                             <div class="rating-wrap">
                                                 @php $rating= App\Models\Rating::vendorRatings($productt->user_id);
                                                 @endphp
                                                 {{--                          @if (isset($data->review) && !is_null($data->review))--}}
                                                 @for ($i = 0; $i < 5; $i++)
                                                     @if ($i <= $rating-0.5)
                                                         <i class="gold-star ico"></i>
                                                     @else
                                                         <i class="fas fa-star" style="color:#D6D6D6"></i>
                                                     @endif
                                                 @endfor
                                                 {{$rating}}
                                                 {{--                          @endif--}}
                                             </div>
                                         </div>
                                      </div>

                         @endif
                         </a>


                         {{--                  @if($productt->user->checkStatus())--}}
{{--                  <br>--}}
{{--                  <a class="verify-link" href="javascript:;" data-toggle="tooltip" data-placement="top" title=""--}}
{{--                    data-original-title="{{ __('Verified') }}">--}}
{{--                    <i class="fas fa-check-circle"></i>--}}
{{--                  </a>--}}
{{--                  @endif--}}
                @else
                     <h5>{{ App\Models\Admin::find(1)->shop_name }}</h5>
                @endif
{{--                @if( $productt->user_id  != 0)--}}
{{--                <h3>{{ App\Models\Product::where('user_id','=',$productt->user_id)->get()->count() }}</h3>--}}
{{--                @else--}}
{{--                <h3>{{ App\Models\Product::where('user_id','=',0)->get()->count() }}</h3>--}}
{{--                @endif--}}
{{--                <h6>{{ __('Total Items') }}</h6>--}}

{{--                @if( $productt->user_id  != 0)--}}
{{--              <li class="{{ $gs->is_contact_seller == 0 ? 'contact_seller' : '' }} cnt-sell">--}}
{{--                <a href="{{ route('front.vendor',str_replace(' ', '-', $productt->user->shop_name)) }}" class="view-stor btn--base">--}}
{{--                  <i class="icofont-ui-travel"></i>--}}
{{--                  {{ __('Visit Store') }}--}}
{{--                </a>--}}
{{--            </li>--}}
{{--            @endif--}}

            {{-- Visit Store Ends--}}

{{--            @if($gs->is_contact_seller == 1)--}}

{{--              --}}{{-- Contact Seller --}}

{{--              @if(Auth::check())--}}

{{--                @if($productt->user_id != 0)--}}


{{--                  <a class="view-stor btn--base" href="javascript:;" data-bs-toggle="modal" data-bs-target="#vendorform">--}}
{{--                    <i class="icofont-ui-chat"></i>--}}
{{--                    {{ __('Contact Seller') }}--}}
{{--                  </a>--}}


{{--                @else--}}


{{--                  <a class="view-stor btn--base" href="javascript:;" data-bs-toggle="modal" data-bs-target="#sendMessage">--}}
{{--                    <i class="icofont-ui-chat"></i>--}}
{{--                    {{ __('Contact Seller') }}--}}
{{--                  </a>--}}


{{--                @endif--}}

{{--              @else--}}


{{--              <a class="view-stor btn--base" href="{{ route('user.login') }}" >--}}
{{--                  <i class="icofont-ui-chat"></i>--}}
{{--                  {{ __('Contact Seller') }}--}}
{{--                </a>--}}


{{--              @endif--}}

{{--              --}}{{-- Contact Seller Ends --}}

{{--            @endif--}}

<br>
{{--            @if($productt->user_id != 0)--}}
{{--              @if(Auth::check())--}}
{{--                  @if(Auth::user()->favorites()->where('vendor_id','=',$productt->user_id)->get()->count() > 0)--}}

{{--                  <a class="fvrt btn--base" href="javascript:;">--}}
{{--                      <i class="icofont-check"></i>--}}
{{--                      {{ __('Favorite') }}--}}
{{--                  </a>--}}
{{--                  @else--}}
{{--                  <a class="view-stor favorite-prod btn--base" href="javascript:;" data-href="{{ route('user-favorite',[Auth::user()->id,$productt->user_id]) }}">--}}
{{--                      <i class="icofont-plus"></i>--}}
{{--                      {{ __('Add To Favorite Seller') }}--}}
{{--                  </a>--}}
{{--                  @endif--}}

{{--              @else--}}

{{--              <a class="view-stor btn--base" href="{{ route('user.login') }}" >--}}
{{--                <i class="icofont-plus"></i>--}}
{{--                {{ __('Add To Favorite Seller') }}--}}
{{--              </a>--}}

{{--              @endif--}}
{{--            @endif--}}

            {{-- Favorite Seller Ends--}}
             </div>
{{--             @if(!empty($productt->whole_sell_qty))--}}
{{--             <div class="pro-summary mb-4">--}}
{{--                <div class="price-summary">--}}
{{--                   <div class="price-summary-content">--}}
{{--                      <h5 class="text-center">{{ __('Wholesell') }}</h5>--}}
{{--                      <ul class="price-summary-list">--}}
{{--                            <li class="regular-price"> <h6>{{ __('Quantity') }}</h6>--}}
{{--                               <span>--}}
{{--                                  <span class="woocommerce-Price-amount amount"><h6>{{ __('Discount') }}</h6>--}}
{{--                               </span>--}}
{{--                               </span>--}}
{{--                            </li>--}}
{{--                            @foreach($productt->whole_sell_qty as $key => $data1)--}}
{{--                            <li class="selling-price"> <label>{{ $productt->whole_sell_qty[$key] }}+</label> <span><span class="woocommerce-Price-amount amount">{{ $productt->whole_sell_discount[$key] }}% {{ __('Off') }}--}}
{{--                               </span>--}}
{{--                               </span>--}}
{{--                            </li>--}}
{{--                            @endforeach--}}
{{--                      </ul>--}}
{{--                   </div>--}}
{{--                </div>--}}
{{--             </div>--}}
{{--             @endif--}}
              <div class="pro-details-sidebar-item d-block mb-4 product-single-order-info">
                  <h3>{{ __('Order info') }}</h3>
                 <div class="product-single-order-info-inner">
                     <h5>{{ __('Price') }}
                         <div>
                             <span id="base-price">1000 rub </span>
                             <span>{{\App\Helpers\PriceHelper::curency()}}</span>
                         </div>
                     </h5>
                     <h5 style="display: none" id="changed-ingredients-h5">
                         {{ __('Added ingredients') }}
                         <div>
                             <span id="changed-ingredients">1000 rub</span>
                             <span>{{\App\Helpers\PriceHelper::curency()}}</span>
                         </div>
                     </h5>

                 </div>
                  <h5 class="total_price">
                      <span>{{__('Total Price')}}</span>
                      <div class="total_price_inner">
                          <span id="total-price">1000 rub </span>
                          <span>{{\App\Helpers\PriceHelper::curency()}}</span>
                      </div>
                  </h5>
              </div>
       
              @if($opacity)
                  <div class="when-vendor-close for-web">
                      <p>кондитерская временно недоступна для заказа в связи с загруженностью. Заказы будут восстановлены завтра.</p>
                  </div>
                  
              @endif
          </div>
      </div>
  </div>
</div>


{{-- MESSAGE MODAL --}}
{{-- MESSAGE MODAL --}}
<div class="message-modal">
  <div class="modal" id="vendorform" tabindex="-1" role="dialog" aria-labelledby="vendorformLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="vendorformLabel">{{ __('Send Message') }}</h5>
            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
        </div>
      <div class="modal-body">
        <div class="container-fluid p-0">
          <div class="row">
            <div class="col-md-12">
              <div class="contact-form">
                <form id="emailreply">
                  {{csrf_field()}}
                  <ul>

                    <li>
                      <input type="email" class="form-control border mb-1" id="eml" name="email" placeholder="{{ __('Email *') }}" required="">
                    </li>


                    <li>
                      <input type="text" class="form-control border mb-1" id="subj" name="subject" placeholder="{{ __('Subject *') }}" required="">
                    </li>

                    <li>
                      <textarea class="form-control textarea border mb-1" name="message" id="msg" placeholder="{{ __('Your Message *') }}" required=""></textarea>
                    </li>

                    <input type="hidden" name="name" value="{{ Auth::user() ? Auth::user()->name:'' }}">
                    <input type="hidden" name="user_id" value="{{ Auth::user() ? Auth::user()->id:'' }}">

                  </ul>
                  <button class="submit-btn" id="emlsub" type="submit">{{ __('Send Message') }}</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
      </div>
    </div>
  </div>
</div>

{{-- MESSAGE MODAL ENDS --}}

{{-- MESSAGE MODAL ENDS --}}

<div class="message-modal">
  <div class="modal show" id="sendMessage" tabindex="-1" role="dialog" aria-labelledby="sendMessageLabel" aria-modal="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="sendMessageLabel">{{ __('Send Message') }}</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="container-fluid p-0">
            <div class="row">
              <div class="col-md-12">
                <div class="contact-form">
                <form action="{{ route('user-send-message') }}" class="emailreply">
                    @csrf
                    <ul>
                      <li>
                        <input type="text" class="input-field" name="subject" placeholder="{{ __('Subject *') }}" required="">
                      </li>
                      <li>
                        <textarea class="input-field textarea" name="message" placeholder="{{ __('Your Message') }}" required=""></textarea>
                      </li>
                      <input type="hidden" name="type" value="Ticket">
                    </ul>
                    <button class="submit-btn" type="submit">{{ __('Send Message') }}</button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<input id="sess" type="hidden" value="{{Session::has('other-vendor')}}">
{{--@dd(  explode(',', \Carbon\Carbon::now()->addDays(\App\Helpers\OrderHelper::add_day_for_order_item($productt->ship))->format('Y,m,d') ))--}}
@push('scripts')
    <script src="https://code.jquery.com/ui/1.11.3/jquery-ui.js"></script>
    <script src="https://rawgit.com/jquery/jquery-ui/master/ui/i18n/datepicker-ru.js"></script>





<script>
    $('.slider-for').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        fade: true,
        asNavFor: '.slider-nav'
    });
    $('.slider-nav').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        asNavFor: '.slider-for',
        dots: false,
        arrows:true,
        focusOnSelect: true,
        prevArrow:"<button type='button' class='slick-prev pull-left'><img src='/assets/images/single-slider-arrow-left.png' alt=''></button>",
        nextArrow:"<button type='button' class='slick-next pull-right'><img src='/assets/images/single-slider-arrow-right.png' alt=''></button>",
        responsive: [
            {
                breakpoint: 1100,
                settings: {
                    slidesToShow: 8,
                    slidesToScroll: 3,
                    infinite: true,
                    dots: true
                }
            },
            {
                breakpoint: 1025,
                settings: {
                    slidesToShow: 4,
                    slidesToScroll: 1,
                    infinite: true,
                    dots: true
                }
            },
            {
                breakpoint: 600,
                settings: {
                    slidesToShow: 4,
                    slidesToScroll: 2
                }
            },
            {
                breakpoint: 480,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 1
                }
            }
        ]
    });

    $(document).ready(function() {
        lightbox.option({
            'disableScrolling': true
        })
    });













    function showSecond(){
        $('.help-body').addClass('show-help-body');
        setTimeout(function() {
            $('.help-body').removeClass('show-help-body');
        }, 2000);
    }


    $(document).ready(function () {
        $('.toggle-accordion').click(function () {
            $('.toggle-arrow').toggleClass('toggle-rotate');
            $('.product-attributes').toggleClass('show');
            if($('.product-attributes').hasClass('show')) {
                showSecond()
            }
        })
    })


    let minD = $('#localizatedata2').attr('minDate');
    let minDate = (minD.split('-'))
    $(function(){
        $("#localizatedata2").datepicker({
            monthNames : ['Январь','Февраль','Март','Апрель','Май','Июнь','Июль','Август','Сентябрь','Октябрь','Ноябрь','Декабрь'],
            dayNamesMin : ['Вс','Пн','Вт','Ср','Чт','Пт','Сб'],
            format : 'Y-m-d',
            changeYear: true,
            // maxDate: '+0D',
            minDate: new Date(Number(minDate[0]), Number(minDate[1]-1), Number(minDate[2]) ),
            keydown: false
        });

    });

    let asd = $('#sess').val();
    if(asd){
        toastr.error("{{ __('You need to close the order in one vendor, then order from another') }}");
    }

    orderInfo()
    $(document).on('click', '.plus', function () {

        let min = parseInt($(this).attr('data-step'))
        let max = parseInt($(this).attr('data-max'))
        let step = parseInt($(this).attr('data-step'))
        let currentVal = parseInt($('#order-qty').val())
        let val  = currentVal + step

        if(val >= max && max != 0)
        {
            $('#order-qty').val(max)
        }else if (val <= min){
            $('#order-qty').val(min)
        }else {
            $('#order-qty').val(val)
        }

        orderInfo()

    })

    $(document).on('click', '.minus', function () {
        let min = parseInt($(this).attr('data-min'))
        let max = parseInt($(this).attr('data-max'))
        let step = parseInt($(this).attr('data-step'))
        let currentVal = parseInt($('#order-qty').val())
        let val  = currentVal - step
        console.log(min, max, step)

        if(val >= max && max != 0)
        {
            $('#order-qty').val(max)
        }else if (val <= min){
            console.log(val, min)
            $('#order-qty').val(min)
        }else {
            $('#order-qty').val(val)
        }
        orderInfo()
    })


    $(document).on('click', '.product-attr', function () {
        orderInfo()
    })

    function orderInfo() {
        let sum = 0;
        $(".product-attr").each(function(){
            if($(this).is(':checked')){
                sum += parseInt($(this).attr('data-price'))
            }
        });
        // console.log(sum, $('#order-qty').val(), parseInt($(this).attr('data-step')))
        let count = parseInt($('#order-qty').val())/parseInt({{$productt->measure == "100 Gram"?100:1}})
        console.log(    parseInt($('#order-qty').val()), parseInt({{$productt->measure == "100 Gram"?100:1}}))
        $('#base-price').html(({{$productt->price}}* count).toFixed(2))
        if(count * sum == 0){
            $('#changed-ingredients-h5').css("display","none")
        }else {
            $('#changed-ingredients-h5').css("display","block")
        }

        $('#changed-ingredients').html((count * sum).toFixed(2))
        $('#total-price').html( (({{$productt->price}} + sum)*count).toFixed(2))
    }

    $('body').click(function (){
        if($('.help-body').hasClass('show')){
            $('.help-body').removeClass("show")
        }else {

        }
    })


</script>
    @if(\Illuminate\Support\Facades\Session::has('unsuccess'))
        <script>
            toastr.error('{{__('This vendor online sales are stopped.')}}');
        </script>
    @endif
@endpush
