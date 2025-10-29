<div class="row">
    <div id="review_form_wrapper">
        @if(Auth::check())
            <div class="review-area">
                {{--                <h4 class="title">{{ __('Reviews') }}</h4>--}}
                <div class="star-area">
                    <ul class="star-list">
                        <li class="stars" data-val="1">
                            <i class="fas fa-star"></i>
                        </li>
                        <li class="stars" data-val="2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </li>
                        <li class="stars" data-val="3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </li>
                        <li class="stars" data-val="4">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </li>
                        <li class="stars active" data-val="5">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="write-comment-area">
                <div class="gocover"
                     style="background: url({{ asset('assets/images/'.$gs->loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);">
                </div>
                <form id="reviewform" action="{{ route('front.review.submit') }}" data-href="{{ route('front.reviews',$productt->id) }}" data-side-href="{{ route('front.side.reviews',$productt->id) }}" method="POST">
                    @csrf
                    <input type="hidden" id="rating" name="rating" value="5">
                    <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
                    <input type="hidden" name="product_id" value="{{ $productt->id }}">
                    <div class="row">
                        <div class="col-lg-12">
                            <textarea class="write-coment-field" name="review" maxlength='500' placeholder="{{ __('Write Your Review') }}" ></textarea>
                            <div id="charNum"></div>

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <button class="mybtn1 send-coment-btn" type="submit">{{ __('Submit') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        @else
            <div class="row">
                <div class="col-lg-6">
                    <div class="text-center when-no-reviews">
                        @if(count($productt->ratings) == 0)
                        <p class="no-reviews">{{__('На этот товар пока нет отзывов. Будьте первыми!')}}</p>
                        @endif
{{--                        <a href="{{ route('user.login') }}" class="btn login-btn mr-1">--}}
{{--                            {{ __('Login') }}--}}
{{--                        </a>--}}
{{--                        {{ __('To Review') }}--}}
                    </div>
                    <br>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-12 border-top-comment">
        <div id="comments">
            @if(count($productt->ratings) > 0)
{{--            <h2 class="woocommerce-Reviews-title my-3 rating-and-reviews"> {{ __('Ratings & Reviews') }}</h2>--}}

{{--            <div class="reating-area">--}}
{{--                <div class="stars"><span id="star-rating">{{ App\Models\Rating::normalRating($productt->id) }}</span> <i class="fas fa-star" style="color: #E7E7E7"></i></div>--}}
{{--            </div>--}}

            <ul class="all-comments">
                @foreach($productt->ratings as $review)
{{--                    @dd($review)--}}
                <li>
                  <div class="single-comment">
                    <div class="left-area">
{{--                      <img class="lazy" data-src="{{ $review->user->photo ? asset('assets/images/users/'.$review->user->photo):asset('assets/images/'.$gs->user_image) }}" alt="">--}}
                      <h5 class="name">{{ $review->user->name }}</h5>
                        @php
                            Carbon\Carbon::setLocale('ru')
                        @endphp
                      <p class="date">{{ Carbon\Carbon::createFromFormat('Y-m-d H:i:s',$review->review_date)->diffForHumans() }}</p>
                      <div class="rating-wrap">
                            @php $rating= $review->rating;
                            @endphp
                            {{--                          @if (isset($data->review) && !is_null($data->review))--}}
                            @for ($i = 0; $i < 5; $i++)
                                @if ($i <= $rating-0.5)
                                    <i class="fas fa-star" style="color:#FFAF36;"></i>
                                @else
                                    <i class="fas fa-star" style="color:#E7E7E7;"></i>
                                @endif
                            @endfor
                            {{$rating}}
                            {{--                          @endif--}}
                        </div>
                    </div>
                    <div class="right-area">
                      <div class="header-area">
                        <div class="stars-area">
                          <ul class="stars">
                            <div class="ratings">
                              <div class="empty-stars"></div>
                              <div class="full-stars" style="width:{{$review->rating*20}}%"></div>
                            </div>
                          </ul>
                        </div>
                      </div>
                      <div class="comment-body">
                        <p>{{ $review->review }}</p>
                      </div>
                    </div>
                  </div>
                </li>
                @endforeach
              </ul>
        </div>
        @else
{{--        <p>{{ __('No Review Found') }}.</p>--}}
        @endif


</div>
</div>


<script>

</script>
