@extends('layouts.load')
@section('content')
                        <div class="content-area no-padding">
                            <div class="add-product-content1">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="product-description">
                                            <div class="body-area">
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <div class="table-responsive show-table">
                                                            <table class="table">
                                                                <tr>
                                                                    <th>{{ __('Reviewer') }}:</th>
                                                                    <td>{{$data->user->name}}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>{{ __('Email') }}:</th>
                                                                    <td>{{$data->user->email}}</td>
                                                                </tr>
                                                                @if($data->user->phone != "")
                                                                <tr>
                                                                    <th>{{ __('Phone') }}:</th>
                                                                    <td>{{$data->user->phone}}</td>
                                                                </tr>
                                                                @endif
                                                                <tr>
                                                                    <th>{{ __('Rating') }}:</th>
                                                                    <td>
                                                                        <div class="ratings">

                                                                            <div class="rating-wrap">
                                                                                @php $rating=App\Models\Rating::where('review',$data->review)->first(); @endphp
                                                                                @if (isset($data->review) && !is_null($data->review))
                                                                                    @for ($i = 0; $i < 5; $i++)
                                                                                        @if ($i < $rating->rating)
                                                                                            <!-- <i class="fas fa-star star-linear-gradient"></i> -->
                                                                                            <img src="\assets\images\reviews\review_star.svg" alt="" class="star-linear-gradient">
                                                                                        @else
                                                                                            <img src="\assets\images\reviews\review_empty_star.svg" alt="" class="star-linear-gradient">
                                                                                        @endif
                                                                                    @endfor
                                                                                @endif
                                                                             </div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <th>{{ __('Reviewed at') }}:</th>
                                                                    <td>{{ date('d-M-Y h:i:s',strtotime($data->review_date))}}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>{{ __('Review') }}:</th>
                                                                    <td> {{$data->review}}</td>
                                                                </tr>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

@endsection
