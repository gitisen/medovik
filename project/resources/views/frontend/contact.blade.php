@extends('layouts.front')
@section('content')
@include('partials.global.common-header')


<!-- breadcrumb -->
<div class="container breadcrumb-holder margin-t-120">
   <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
         <li class="breadcrumb-item"><a href="{{ route('front.index') }}">{{ __('Home') }}</a></li>
         <li class="breadcrumb-item active" aria-current="page">{{ __('Contact') }}</li>
      </ol>
   </nav>
</div>
<!-- breadcrumb -->


<section class="static-page container contact">

<!-- title -->
      <h2 class="container text-align-center text-align-left--mob section-title-big mb--80 mt--38 mt--18-mob mb--40-mob" >
         {{ __('Contact') }}
      </h2>
<!-- title -->

{{-- contact holder START --}}
      <div class="contact-holder">

{{-- contact 1st column START --}}
         <div class="contact-col-1">
            <h3 class="mb-5 color-4 font-size--28">{{ __('Send Message') }}</h3>
            <form class="contactform"  id="contact-form" action="#" method="POST">
               @csrf
               <div class="row">
                  <div class="col-md-4">
                     <div class="mb-3">
                        {{-- <label>{{ __('Full Name') }}:</label> --}}
                        <input type="text" class="form-control " name="name" placeholder="{{ __('Name *') }}"  />
                        <span class="validation">Введите {{ __('Name *') }}.</span>
                     </div>
                  </div>
                  <div class="col-md-4">
                     <div class="mb-3">
                        {{-- <label>{{ __('Your Email') }}:</label> --}}
                        <input type="text" class="form-control " name="email" placeholder="{{ __('Email Address *') }}"  />
                        <span class="validation">Введите {{ __('Email Address *')}}</span>
                     </div>
                  </div>
                  <div class="col-md-4">
                     <div class="mb-3">
                        {{-- <label>{{ __('Phone Number') }}:</label> --}}
                        <input type="number" class="form-control contact-phone-field" name="phone" placeholder="{{ __('Phone Number *, exp- +71234567890') }}" />
                        <span class="validation">Введите номер телефона</span>
                     </div>
                  </div>
                  <div class="col-md-12">
                     <div class="mb-3">
                        {{-- <label>{{ __('Message') }}:</label> --}}
                        <textarea class="form-control " name="text" rows="8" placeholder="{{ __('Your Message *') }}" ></textarea>
                        <span class="validation">Введите {{ __('Your Message *') }}</span>
                     </div>
                  </div>

                  @if($gs->is_capcha == 1)
                  <div class="form-input">
                     {!! NoCaptcha::display() !!}
                     {!! NoCaptcha::renderJs() !!}
                     @error('g-recaptcha-response')
                     <p class="my-2">{{$message}}</p>
                     @enderror
                  </div>
                  @endif
                  <input type="hidden" name="to" value="{{ $ps->contact_email }}">
                  <div class="col-md-12 botton-holder">
                     <button class="btn-var--1" name="submit" type="submit"  >{{ __('Send Message') }}</button>
                  </div>
               </div>
            </form>
         </div>
{{-- contact 1st column END --}}

{{-- contact 2st column START --}}
         <div class="contact-col-2">

            <h3 class="down-line-gen color-4 font-size--20">{{ __('Get In Touch') }}</h3>
            <ul>
               @if($ps->street != null)
               <!-- <li class="mb-3">
                  <strong>{{ __('Office Address') }} :</strong><br> {{ $ps->street }}
               </li> -->
               @endif
               @if($ps->phone != null )
               <li class="mb-3">
                  <strong>{{__('Contact Number')}} :</strong><br> {{ $ps->phone }}
               </li>
               @endif
{{--               @if($ps->fax != null )--}}
{{--               <li class="mb-3">--}}
{{--                  <strong>{{ __('Fax') }} :</strong><br> {{ $ps->fax }}--}}
{{--               </li>--}}
{{--               @endif--}}
               @if($ps->email != null)
               <li >
                  <strong>{{ __('Email Address') }} :</strong><br>
                  <p class="email">{{ $ps->email }}</p>
               </li>
               @endif
            </ul>
         </div>
{{-- contact 2st column END --}}

      </div>
{{-- contact holder END --}}
</section>






@include('partials.global.common-footer')
@endsection
@section('script')
@endsection
