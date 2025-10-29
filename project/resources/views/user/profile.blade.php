@extends('layouts.front')
@section('content')
@include('partials.global.common-header')
<style>

   .dis_block{
      display: block !important;
   }
   .dis_none{
      display: none !important;
   }
</style>
<!-- breadcrumb -->
<div class="full-row customer-dashboard-reset-form-parent">
   <div class="container">
      <div class="row text-center text-white">
         <div class="col-12">
            <h3 class="mb-2 text-white">{{ __('Edit Profile') }}</h3>
         </div>
         <div class="col-12">
            <nav aria-label="breadcrumb">
               <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
                  <li class="breadcrumb-item"><a href="{{ route('user-dashboard') }}">{{ __('Dashboard') }}</a></li>
                  <li class="breadcrumb-item active" aria-current="page">{{ __('Edit Profile') }}</li>
               </ol>
            </nav>
         </div>
      </div>
   </div>
</div>
<!-- breadcrumb -->
<!--==================== Blog Section Start ====================-->
<div class="full-row dashboard-edit-profile">
   <div class="container">
       <h1 class="customer-dashboard-title">Редактировать профиль</h1>
        <div class="mb-4 d-xl-none">
            <button class="dashboard-sidebar-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="16" viewBox="0 0 24 16" fill="none">
                    <g clip-path="url(#clip0_4793_105543)">
                        <path d="M1.125 8.832C0.8 8.832 0.53125 8.7232 0.31875 8.5056C0.10625 8.288 0 8.0128 0 7.68C0 7.3472 0.10625 7.072 0.31875 6.8544C0.53125 6.6368 0.8 6.528 1.125 6.528H22.875C23.2 6.528 23.4688 6.6368 23.6813 6.8544C23.8938 7.072 24 7.3472 24 7.68C24 8.0128 23.8938 8.288 23.6813 8.5056C23.4688 8.7232 23.2 8.832 22.875 8.832H1.125ZM1.125 15.36C0.8 15.36 0.53125 15.2512 0.31875 15.0336C0.10625 14.816 0 14.5408 0 14.208C0 13.8752 0.10625 13.6 0.31875 13.3824C0.53125 13.1648 0.8 13.056 1.125 13.056H22.875C23.2 13.056 23.4688 13.1648 23.6813 13.3824C23.8938 13.6 24 13.8752 24 14.208C24 14.5408 23.8938 14.816 23.6813 15.0336C23.4688 15.2512 23.2 15.36 22.875 15.36H1.125Z" fill="#2C0902"></path>
                        <path d="M0.31875 1.9776C0.53125 2.1952 0.8 2.304 1.125 2.304H22.875C23.2 2.304 23.4688 2.1952 23.6813 1.9776C23.8938 1.76 24 1.4848 24 1.152C24 0.8192 23.8938 0.543999 23.6813 0.326399C23.4688 0.108799 23.2 0 22.875 0H1.125C0.8 0 0.53125 0.108799 0.31875 0.326399C0.10625 0.543999 0 0.8192 0 1.152C0 1.4848 0.10625 1.76 0.31875 1.9776Z" fill="#2C0902"></path>
                    </g>
                    <defs>
                        <clipPath id="clip0_4793_105543">
                            <rect width="24" height="15.36" fill="white"></rect>
                        </clipPath>
                    </defs>
                </svg>
            </button>
        </div>
      <div class="row">
         <div class="col-xl-3">
            @include('partials.user.dashboard-sidebar')
         </div>
         <div class="col-xl-9 ">
            <div class="row">
               <div class="col-lg-12 position-relative">
                  <div class="widget border-0  widget_categories account-info p-0 ">
                     <h4 class="widget-title down-line when-edit-process">
                         {{ __('Edit Profile') }}
                         <button id="form_block_btn" class="when-edit-process-btn">
                             <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                 <rect width="32" height="32" rx="8" fill="white"/>
                                 <path d="M10.8043 23.9966C10.4431 23.8626 10.089 23.7211 9.7964 23.4493C9.27978 22.9653 9.00161 22.3697 9.00161 21.6474C9.00161 17.9542 8.99799 14.2647 9.00161 10.5715C9.00161 9.23865 10.0132 8.18131 11.3065 8.17387C13.3441 8.1627 15.3816 8.17014 17.4192 8.17387C17.896 8.17387 18.2356 8.52011 18.232 8.97804C18.2284 9.42852 17.8852 9.75987 17.4192 9.76359C15.425 9.76359 13.4308 9.76359 11.4329 9.76359C10.8369 9.76359 10.5442 10.0614 10.5442 10.6683C10.5442 14.2908 10.5442 17.917 10.5442 21.5394C10.5442 22.1426 10.8332 22.4441 11.4149 22.4441C14.9373 22.4441 18.456 22.4441 21.9784 22.4441C22.5528 22.4441 22.849 22.1314 22.849 21.5357C22.849 19.4732 22.849 17.4106 22.849 15.3481C22.849 14.7673 23.3512 14.3838 23.8678 14.5625C24.193 14.6742 24.388 14.9721 24.3917 15.3704C24.3953 16.0629 24.3917 16.7591 24.3917 17.4516C24.3917 18.7881 24.3917 20.1284 24.3917 21.465C24.3917 22.768 23.8028 23.5908 22.5925 23.978C22.5817 23.9817 22.5745 23.9929 22.5636 24.0003C18.6403 23.9966 14.7205 23.9966 10.8043 23.9966Z" fill="#732814"/>
                                 <path d="M27.4584 7.23541C27.3608 7.86832 26.9923 8.32998 26.548 8.74695C26.3059 8.97778 26.0819 9.22722 25.8652 9.4506C24.9584 8.51613 24.0588 7.5891 23.1484 6.64718C23.1665 6.62484 23.2135 6.57272 23.264 6.52432C23.5567 6.22276 23.8493 5.91747 24.1419 5.61963C24.6947 5.06118 25.3522 4.86386 26.0928 5.09469C26.8298 5.32924 27.2741 5.86535 27.4259 6.6509C27.4295 6.67324 27.4475 6.69186 27.4548 6.71419C27.4584 6.88918 27.4584 7.06043 27.4584 7.23541Z" fill="#732814"/>
                                 <path d="M22.2908 7.54102C23.2012 8.47921 24.0972 9.40252 25.0003 10.337C24.9678 10.3705 24.9317 10.4189 24.892 10.4598C22.9375 12.474 20.9867 14.4919 19.025 16.4986C18.913 16.614 18.7468 16.6996 18.5951 16.7331C17.7605 16.9192 16.926 17.0831 16.0878 17.2543C15.7302 17.3288 15.5062 17.1054 15.5748 16.7405C15.7483 15.8433 15.9217 14.9461 16.1059 14.0488C16.1276 13.9446 16.1818 13.8366 16.254 13.7621C18.2482 11.6996 20.2461 9.64079 22.2439 7.58569C22.2583 7.56708 22.2764 7.55591 22.2908 7.54102Z" fill="#732814"/>
                             </svg>
                         </button>
                     </h4>
                     <div class="edit-info-area">
                        <div class="body">


                           <div class="edit-info-area-form" id="form_block" >
                              <div class="gocover"
                                 style="background: url({{ asset('assets/images/'.$gs->loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);">
                              </div>
                              <div class="registered-info">
                                   <div>
                                       <p><span>{{ __('Name') }}</span> - {{$user->name}}</p>
                                       <p><span>{{ __('City') }}</span> - {{__('Moscow')}}</p>
                                       <p><span>{{ __('Address') }}</span> - {{$user->address}}</p>
                                       <p><span>{{ __('Index') }}</span> - {{$user->postal_code}}</p>
                                       <p><span>{{ __('Date') }}</span>- {{$user->date}}</p>
                                       <p>{{__('Mkad')}} : {{$user->mkad==0 ? __('Mkad') : __('No Mkad')}}</p>
                                   </div>
                                  <div>
                                      <p>
                                          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="21" viewBox="0 0 20 21" fill="none">
                                              <path d="M0 1.49726C0 0.810034 0.559644 0.25293 1.25 0.25293H3.94109C4.55214 0.25293 5.07363 0.692691 5.17408 1.29269L6.09822 6.81237C6.18844 7.3512 5.91507 7.8856 5.42425 8.12989L3.48907 9.09309C4.88445 12.5448 7.6521 15.2999 11.1195 16.6889L12.0871 14.7625C12.3325 14.2739 12.8694 14.0018 13.4107 14.0916L18.9555 15.0116C19.5582 15.1116 20 15.6307 20 16.239V18.9178C20 19.6051 19.4404 20.1622 18.75 20.1622H16.25C7.27537 20.1622 0 12.9198 0 3.98591V1.49726Z" fill="#8E8E93"/>
                                          </svg>
                                          {{$user->phone}}
                                      </p>
                                      <p>
                                          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="16" viewBox="0 0 20 16" fill="none">
                                              <path d="M18 0H2C0.9 0 0.00999999 0.9 0.00999999 2L0 14C0 15.1 0.9 16 2 16H18C19.1 16 20 15.1 20 14V2C20 0.9 19.1 0 18 0ZM18 4L10 9L2 4V2L10 7L18 2V4Z" fill="#8E8E93"/>
                                          </svg>
                                          {{$user->email}}
                                      </p>
                                  </div>

                              </div>
                           </div>
                           <br>
                           <div class="edit-info-area-form" id="form_block_form" style="display:none;">
                              <div class="gocover"
                                 style="background: url({{ asset('assets/images/'.$gs->loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);">
                              </div>
                              <form id="userform" action="{{route('user-profile-update')}}" method="POST">
                                 @csrf
                                 <input type="hidden" name="main_form" value="12">
                                 <div class="row mb-4">
                                    <div class="col-lg-6 mb-16">
                                       <input name="name" type="text" class="input-field form-control border"
                                          placeholder="{{ __('User Name') }}"
                                          value="{{ $user->name }}">
                                        <span id="edit_profile_name" ></span>
                                    </div>
                                    <div class="col-lg-6 mb-16">
                                       <input name="email" type="email" class="input-field form-control border"
                                          placeholder="{{ __('Email Address') }}"
                                          value="{{ $user->email }}">
                                        <span id="edit_profile_email" ></span>
                                    </div>
                                 </div>
                                 <div class="row mb-4">
                                    <div class="col-lg-6 mb-16 position-relative">
                                        <span class="countryCode">+7</span>
                                       <input name="phone" type="number" maxlength="10" class="input-field form-control border edit-form-phone-field"
                                          placeholder="{{ __('Phone Number') }}"
                                          value="{{ str_replace('+7', '', $user->phone) }}" disabled>
                                        <span id="edit_profile_phone"></span>
                                    </div>
                                    <div class="col-lg-6 mb-16">
{{--                                        <input onpaste="return false"onkeydown="return false"--}}
{{--                                               id="localizatedata2"--}}
{{--                                               type="text"--}}
{{--                                               name="date_of_state_registration"--}}
{{--                                               class="date product-delivery-date"--}}
{{--                                               placeholder="{{ __('Date Of State Registration') }}"--}}
{{--                                               value="{{\Carbon\Carbon::now(config('app.timezone_now'))->addDays(\App\Helpers\OrderHelper::add_day_for_order_item($productt->ship))->format('Y-m-d')}}"--}}
{{--                                               minDate="{{\Carbon\Carbon::now()->addDays(\App\Helpers\OrderHelper::add_day_for_order_item($productt->ship))->toDateString()}}"--}}
{{--                                        >--}}
{{--@dump($user->date)--}}
                                       <input id="localizatedata3" name="date" placeholder="{{__('Date of Birth')}}" type="text" class="input-field form-control border" value="@if($user->date){{\Carbon\Carbon::parse( $user->date)->format('m/d/Y')}}@endif">
{{--                                       <input  name="date" type="date" class="input-field form-control border" value="{{$user->date}}">--}}
                                    </div>
                                    <span id="edit_profile_date" ></span>
                                 </div>
                                 <div class="row mb-4">
                                    <div class="col-lg-6 mb-16">
                                       <input name="city" type="text" class="input-field form-control border"
                                          placeholder="{{ __('City') }}" value="{{__('Moscow')}}" disabled>
                                    </div>
                                    <div class="col-lg-6 mb-16">
                                       <input name="address" type="text" class="input-field form-control border"
                                          placeholder="{{ __('Street / Number of the house, apartment, office') }}" value="{{ $user->address }}">
                                    </div>
                                    <span id="edit_profile_address"></span>
                                 </div>
                                 <div class="row mb-4">
                                    <div class="col-lg-6 mb-16">
                                       <input name="postal_code" type="text" class="input-field form-control border"
                                          placeholder="{{ __('Index') }}" value="{{ $user->postal_code }}">
                                        <span id="edit_profile_index" ></span>
                                    </div>
                                    <div class="col-lg-6 mb-16">
                                       <select class="input-field" name="mkad" placeholder="{{ __("Mkad") }}">
                                          <option {{$user->mkad==0?'selected':''}} value="0">{{ __('Mkad') }}</option>
                                          <option {{$user->mkad==1?'selected':''}} value="1">{{ __('No Mkad') }}</option>
                                      </select>
                                    </div>
                                   <div class="form-links current">
                                       <button class="btn edit-current-form-btn">{{ __('Submit') }}</button>
                                   </div>
                                 </div>
                              </form>
                           </div>
                        </div>
                     </div>
                  </div>
                  <br>
{{--                   @dd($all_address)--}}
                  @if (isset($all_address))

                    @foreach ($all_address as $key => $item)
                     <div class="widget border-0 widget_categories account-info adresses" style="padding-top: 0; padding-bottom: 0;">
                        <h4 class="widget-title down-line mb-30 {{$item->address_status==1 ? 'active-h4' : '' }}">
                           <div class="d-flex align-items-center">
                               <div class="form-check">
                                   @if ($item->address_status==1)
                                       <label class="label-container">
                                           <input tem-id="{{$item->id}}" type="radio" style="display:block!important;" checked class="check_address" name="scales">
                                           <span class="checkmark" style=""></span>
                                           <svg xmlns="http://www.w3.org/2000/svg" width="9" height="6" viewBox="0 0 9 6" fill="none">
                                               <path d="M3.27143 6C3.06309 6 2.85475 5.9215 2.6957 5.76357L0.488571 3.57192C0.170476 3.25606 0.170476 2.7444 0.488571 2.42946C0.806666 2.1136 1.32101 2.11268 1.63911 2.42854L3.27143 4.04941L7.11089 0.236897C7.42899 -0.0789656 7.94333 -0.0789656 8.26143 0.236897C8.57952 0.552759 8.57952 1.06442 8.26143 1.38028L3.84717 5.76357C3.68812 5.9215 3.47978 6 3.27143 6Z" fill="#FF9332"/>
                                           </svg>
                                       </label>

                                   @else
                                       <label class="label-container">
                                           <input item-id="{{$item->id}}" type="radio" class="check_address" name="scales">
                                           <span class="checkmark" style=""></span>
                                           <svg xmlns="http://www.w3.org/2000/svg" width="9" height="6" viewBox="0 0 9 6" fill="none">
                                               <path d="M3.27143 6C3.06309 6 2.85475 5.9215 2.6957 5.76357L0.488571 3.57192C0.170476 3.25606 0.170476 2.7444 0.488571 2.42946C0.806666 2.1136 1.32101 2.11268 1.63911 2.42854L3.27143 4.04941L7.11089 0.236897C7.42899 -0.0789656 7.94333 -0.0789656 8.26143 0.236897C8.57952 0.552759 8.57952 1.06442 8.26143 1.38028L3.84717 5.76357C3.68812 5.9215 3.47978 6 3.27143 6Z" fill="#FF9332"/>
                                           </svg>
                                       </label>

                                   @endif
                               </div>
                               {{ __('Address') }} {{$key+1}}
                           </div>
                           <div class="d-flex align-items-center" style="gap: 28px; margin-right: 24px;">
                               <button data-id="{{$item->id}}" class=" btn_conf_delete p-0" data-toggle="modal" data-target="#confirm_delete">
                                   <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                       <rect width="32" height="32" rx="8" fill="white"/>
                                       <path fill-rule="evenodd" clip-rule="evenodd" d="M24.2871 9.24297C24.6761 9.24297 25 9.56596 25 9.97696V10.357C25 10.758 24.6761 11.0909 24.2871 11.0909H7.71385C7.32386 11.0909 7 10.758 7 10.357V9.97696C7 9.56596 7.32386 9.24297 7.71385 9.24297H10.6296C11.2218 9.24297 11.7373 8.82197 11.8705 8.22798L12.0232 7.54598C12.2605 6.61699 13.0415 6 13.9353 6H18.0647C18.9488 6 19.7385 6.61699 19.967 7.49699L20.1304 8.22698C20.2627 8.82197 20.7781 9.24297 21.3714 9.24297H24.2871ZM22.8058 23.134C23.1102 20.2971 23.6432 13.5571 23.6432 13.4891C23.6626 13.2831 23.5955 13.0881 23.4623 12.9311C23.3193 12.7841 23.1384 12.6971 22.9391 12.6971H9.06852C8.86818 12.6971 8.67756 12.7841 8.54529 12.9311C8.41108 13.0881 8.34494 13.2831 8.35467 13.4891C8.35646 13.5016 8.37558 13.739 8.40755 14.1359C8.54958 15.8992 8.94517 20.8102 9.20079 23.134C9.38168 24.846 10.505 25.922 12.1321 25.961C13.3876 25.99 14.6811 26 16.0038 26C17.2496 26 18.5149 25.99 19.8094 25.961C21.4929 25.932 22.6152 24.875 22.8058 23.134Z" fill="#F3CC87"/>
                                   </svg>
                               </button>
                               <button id="form_block_btn1"  class="edit_btn_click p-0" data-attr-id="{{$item->id}}">
                                   <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                       <rect width="32" height="32" rx="8" fill="white"/>
                                       <path d="M9.95395 23.9966C9.56272 23.8626 9.17932 23.7211 8.86243 23.4493C8.30298 22.9653 8.00174 22.3697 8.00174 21.6474C8.00174 17.9542 7.99783 14.2647 8.00174 10.5715C8.00174 9.23865 9.09717 8.18131 10.4977 8.17387C12.7043 8.1627 14.9108 8.17014 17.1173 8.17387C17.6337 8.17387 18.0014 8.52011 17.9975 8.97804C17.9936 9.42852 17.6219 9.75987 17.1173 9.76359C14.9577 9.76359 12.7981 9.76359 10.6347 9.76359C9.98916 9.76359 9.67227 10.0614 9.67227 10.6683C9.67227 14.2908 9.67227 17.917 9.67227 21.5394C9.67227 22.1426 9.98525 22.4441 10.6151 22.4441C14.4296 22.4441 18.2401 22.4441 22.0545 22.4441C22.6766 22.4441 22.9974 22.1314 22.9974 21.5357C22.9974 19.4732 22.9974 17.4106 22.9974 15.3481C22.9974 14.7673 23.5412 14.3838 24.1006 14.5625C24.4527 14.6742 24.664 14.9721 24.6679 15.3704C24.6718 16.0629 24.6679 16.7591 24.6679 17.4516C24.6679 18.7881 24.6679 20.1284 24.6679 21.465C24.6679 22.768 24.0302 23.5908 22.7196 23.978C22.7079 23.9817 22.7 23.9929 22.6883 24.0003C18.4396 23.9966 14.1948 23.9966 9.95395 23.9966Z" fill="#F4CD88"/>
                                       <path d="M27.9876 7.23541C27.882 7.86832 27.4829 8.32998 27.0017 8.74695C26.7396 8.97778 26.4971 9.22722 26.2623 9.4506C25.2803 8.51613 24.3062 7.5891 23.3203 6.64718C23.3399 6.62484 23.3907 6.57272 23.4455 6.52432C23.7624 6.22276 24.0793 5.91747 24.3962 5.61963C24.9948 5.06118 25.7068 4.86386 26.5088 5.09469C27.3069 5.32924 27.7881 5.86535 27.9524 6.6509C27.9563 6.67324 27.9759 6.69186 27.9837 6.71419C27.9876 6.88918 27.9876 7.06043 27.9876 7.23541Z" fill="#F4CD88"/>
                                       <path d="M22.3956 7.54102C23.3815 8.47921 24.3517 9.40252 25.3298 10.337C25.2946 10.3705 25.2554 10.4189 25.2124 10.4598C23.0959 12.474 20.9833 14.4919 18.8589 16.4986C18.7377 16.614 18.5577 16.6996 18.3934 16.7331C17.4897 16.9192 16.5859 17.0831 15.6783 17.2543C15.291 17.3288 15.0484 17.1054 15.1227 16.7405C15.3105 15.8433 15.4983 14.9461 15.6978 14.0488C15.7213 13.9446 15.78 13.8366 15.8582 13.7621C18.0178 11.6996 20.1813 9.64079 22.3447 7.58569C22.3604 7.56708 22.38 7.55591 22.3956 7.54102Z" fill="#F4CD88"/>
                                   </svg>
                               </button>
                           </div>
                        </h4>
                        <div class="edit-info-area">
                           <div class="body">

                              <div class="edit-info-area-form adresses-content">
                                 <div class="gocover"
                                    style="background: url({{ asset('assets/images/'.$gs->loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);">
                                 </div>
                                 <div class="info_block_parent" data-attr-show="{{$item->id}}">
                                    <div class="info_block" data-attr-show="{{$item->id}}" id="form_block_info" style="display:block;">
                                        <p> <span>{{__('Name')}}</span>    -   {{$item->name}}</p>
                                        <p> <span>{{__('Index')}}</span>   -   {{$item->index}}</p>
                                        <p> <span>{{__('City')}}</span>   -    {{__('Moscow')}}</p>
                                        <p> <span>{{__('Address')}}</span>  -  {{$item->address}}</p>
                                        @if($item->kodhouse != null)
                                        <p> <span>{{__('House Kod')}}</span> - {{$item->kodhouse}}</p>
                                        @endif
                                    {{-- <form action="{{route('user-profile-update')}}" method="POST">
                                       @csrf--}}

                                       <input class="inputs_del_get" type="hidden" value="666">
                                       <input class="inputs_del_get1" type="hidden" value="{{$item->id}}">


                                    {{-- </form> --}}
                                    <p class="peteg" check-attr-id="{{$item->id}}"></p>

                                    </div>
                                     <button style="display: none" id="form_block_btn1" class="edit_btn p-0" data-attr-id="{{$item->id}}">
                                         <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                             <rect width="32" height="32" rx="8" fill="white"/>
                                             <path d="M9.95395 23.9966C9.56272 23.8626 9.17932 23.7211 8.86243 23.4493C8.30298 22.9653 8.00174 22.3697 8.00174 21.6474C8.00174 17.9542 7.99783 14.2647 8.00174 10.5715C8.00174 9.23865 9.09717 8.18131 10.4977 8.17387C12.7043 8.1627 14.9108 8.17014 17.1173 8.17387C17.6337 8.17387 18.0014 8.52011 17.9975 8.97804C17.9936 9.42852 17.6219 9.75987 17.1173 9.76359C14.9577 9.76359 12.7981 9.76359 10.6347 9.76359C9.98916 9.76359 9.67227 10.0614 9.67227 10.6683C9.67227 14.2908 9.67227 17.917 9.67227 21.5394C9.67227 22.1426 9.98525 22.4441 10.6151 22.4441C14.4296 22.4441 18.2401 22.4441 22.0545 22.4441C22.6766 22.4441 22.9974 22.1314 22.9974 21.5357C22.9974 19.4732 22.9974 17.4106 22.9974 15.3481C22.9974 14.7673 23.5412 14.3838 24.1006 14.5625C24.4527 14.6742 24.664 14.9721 24.6679 15.3704C24.6718 16.0629 24.6679 16.7591 24.6679 17.4516C24.6679 18.7881 24.6679 20.1284 24.6679 21.465C24.6679 22.768 24.0302 23.5908 22.7196 23.978C22.7079 23.9817 22.7 23.9929 22.6883 24.0003C18.4396 23.9966 14.1948 23.9966 9.95395 23.9966Z" fill="#F4CD88"/>
                                             <path d="M27.9876 7.23541C27.882 7.86832 27.4829 8.32998 27.0017 8.74695C26.7396 8.97778 26.4971 9.22722 26.2623 9.4506C25.2803 8.51613 24.3062 7.5891 23.3203 6.64718C23.3399 6.62484 23.3907 6.57272 23.4455 6.52432C23.7624 6.22276 24.0793 5.91747 24.3962 5.61963C24.9948 5.06118 25.7068 4.86386 26.5088 5.09469C27.3069 5.32924 27.7881 5.86535 27.9524 6.6509C27.9563 6.67324 27.9759 6.69186 27.9837 6.71419C27.9876 6.88918 27.9876 7.06043 27.9876 7.23541Z" fill="#F4CD88"/>
                                             <path d="M22.3956 7.54102C23.3815 8.47921 24.3517 9.40252 25.3298 10.337C25.2946 10.3705 25.2554 10.4189 25.2124 10.4598C23.0959 12.474 20.9833 14.4919 18.8589 16.4986C18.7377 16.614 18.5577 16.6996 18.3934 16.7331C17.4897 16.9192 16.5859 17.0831 15.6783 17.2543C15.291 17.3288 15.0484 17.1054 15.1227 16.7405C15.3105 15.8433 15.4983 14.9461 15.6978 14.0488C15.7213 13.9446 15.78 13.8366 15.8582 13.7621C18.0178 11.6996 20.1813 9.64079 22.3447 7.58569C22.3604 7.56708 22.38 7.55591 22.3956 7.54102Z" fill="#F4CD88"/>
                                         </svg>
                                     </button>
{{--                                     սենց կլասով դիվը էս id="form_block_btn1" բաթնից պիտի լինի ներքև class="inp222" --}}
                                 </div>
                                 <br>
                                 <div class="inp222" style="display:none;" id="{{$item->id}}">

                                    <form id="userform1" action="{{route('user-profile-update')}}" method="POST">
                                       @csrf
                                       <input type="hidden" name="new_address" value="five_num">
                                       <input type="hidden" name="user_id" value="{{$item->user_id}}">
                                       <input type="hidden" class="inp111" name="id" value="{{$item->id}}">
                                          <div class="edit-info-area-form edit_profil-edit-form" style="background-color:#F8F8F8">
                                             <div class="edit_profil-edit-form_item">
                                                <div class="w-100">
                                                   <input name="name" type="text" class="input-field form-control border "placeholder="{{ __('User Name') }}" value="{{$item->name}}">
                                                    <span id="edit_profile_name1" ></span>
                                                </div>

                                                <div class="w-100">
                                                   <input name="kodhouse" type="text" class="input-field form-control border "placeholder="{{ __('Kod House') }}" value="{{$item->kodhouse}}">
                                                </div>
                                             </div>
                                             <div class="edit_profil-edit-form_item">
                                                <div class="w-100">
                                                   <input name="city" type="text" class="input-field form-control border" placeholder="{{ __('City') }}" value="{{__('Moscow')}}" disabled>
                                                </div>
                                                 <div class="w-100">
                                                   <input name="address" type="text" class="input-field form-control border"  placeholder="{{ __('Street / Number of the house, apartment, office') }}" value=" {{$item->address}}">
                                                </div>
                                             </div>
                                             <div class="edit_profil-edit-form_item">
                                                <div class="w-100">
                                                   <input name="index" type="text" class="input-field form-control border" placeholder="{{ __('Index')}}" value=" {{$item->index}}" >
                                                </div>
                                                <div class="w-100">
                                                   <select class="input-field" name="mkad" placeholder="{{ __("Mkad") }}">
                                                         <option {{$item->mkad==0?'selected':''}} value="0">{{ __('Mkad') }}</option>
                                                         <option {{$item->mkad==1?'selected':''}} value="1">{{ __('No Mkad') }}</option>
                                                      </select>
                                                   </div>
                                                </div>
                                             </div>
                                          <div class="form-links">
                                             <button id="save_info"  class="submit-btn " type="submit">{{ __('Save') }}</button>
                                          </div>

                                    </form>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <br>
                    @endforeach
                  @endif



                     <form id="userform2" action="{{route('user-profile-update')}}" method="POST">
                        @csrf
                        <input type="hidden" name="new_address" value="for_num">
                        <div id="append_directory">
                        </div>
                     </form>
                  <br>
                  <div class="col-lg-12">
                   <div class="profile-edit-footer">
                       <button id="add_new_addres_directory" type="button" class="add-new-address">
                           <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                               <path d="M24 12C24 18.6274 18.6274 24 12 24C5.37258 24 0 18.6274 0 12C0 5.37258 5.37258 0 12 0C18.6274 0 24 5.37258 24 12Z" fill="white"/>
                               <path d="M17.6 13.4H13.4V17.6C13.4 18.37 12.77 19 12 19C11.23 19 10.6 18.37 10.6 17.6V13.4H6.4C5.63 13.4 5 12.77 5 12C5 11.23 5.63 10.6 6.4 10.6H10.6V6.4C10.6 5.63 11.23 5 12 5C12.77 5 13.4 5.63 13.4 6.4V10.6H17.6C18.37 10.6 19 11.23 19 12C19 12.77 18.37 13.4 17.6 13.4Z" fill="#FFAB35"/>
                           </svg>
                           {{ __('add new address') }}
                       </button>
{{--                       <div class="form-links qqqqqqqqqqqqqqqqqqq">--}}
{{--                           <button id="save_info"  class="submit-btn save-info" type="submit">{{ __('Save') }}</button>--}}
{{--                       </div>--}}
                   </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
<!--==================== Blog Section End ====================-->
{{-- Modal --}}
<div class="modal show modal_del_conf" id="confirm_delete" style="display:none;" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">

         <div class="modal-body">
            <p class="text-center">{{ __('Are you sure you want to delete?') }} <span id="key"></span></p>
         </div>
         <div class="modal-footer justify-content-center">
               <button type="button" class="btn btn-danger close_del_conf">{{ __('Close') }}</button>
               <form action="{{route('user-profile-update')}}" method="POST">
                  @csrf
                  <input class="inputs_del_get" type="hidden" name="delete_fild" value="">
                  <input id="inputs_del_get111" class="inputs_del_get1" type="hidden" name="item_id" value="">
                  <button type="submit" class="btn btn-success" data-dismiss="modal">{{ __('Confirm') }}</button>
               </form>
         </div>
      </div>
   </div>
</div>

@includeIf('partials.global.common-footer')

@endsection
@section('script')
    @php
    $del = Session::get('del');
    @endphp
    @if($del)
              <script>
                       toastr.success('{{$del}}')
              </script>
    @endif
<script>

    $(document).on('click', '.edit_btn_click', function () {
        let asd = $(this).attr('data-attr-id')
        console.log(asd)
        console.log(123)
        $(".edit_btn[data-attr-id="+asd+"]").click()
        if($(".info_block_parent[data-attr-show="+asd+"]").css('display') == 'none')
        {
            $(".info_block_parent[data-attr-show="+asd+"]").css('display', 'block')

        }else {
            $(".info_block_parent[data-attr-show="+asd+"]").css('display', 'none')
        }
    })

   $(document).on("click", ".btn_conf_delete", function (e) {
      $('.modal_del_conf').css("display","block");

      $('#inputs_del_get111').val($(this).attr('data-id'))
      // letaaa=$(this).parent().parent().children();
      //  console.log(letaaa)
      // console.log();
      // for (let i = 0; i < letaaa.length; i++) {
      //    if ($(letaaa[i]).hasClass('inputs_del_get')) {
      //
      //       $('.inputs_del_get').val( $(letaaa[i]).val())
      //    }
      //    if ($(letaaa[i]).hasClass('inputs_del_get1')) {
      //       $('.inputs_del_get1').val( $(letaaa[i]).val())
      //    }
      //
      // }
   });
   $(document).on("click", ".close_del_conf", function (e) {
      $('.modal_del_conf').css("display","none");
   });
   $(document).on("click", "#form_block_btn", function (e) {
      $('#form_block_form').css("display","block");
      $('#form_block').css("display","none");
   });
   $(document).on("click", "#save_info", function (e) {
      $('#form_block_form').css("display","none");
      $('#form_block').css("display","block");
   });
   $(document).on("click", "#close_new_addres_directory", function (e) {
      $('#append_directory').css("display","none");
      $('#add_new_addres_directory').css("display","block");
   });
   $(document).on("click", "#add_new_addres_directory", function (e) {
      $('#add_new_addres_directory').css("display","none");
      $('#append_directory').css("display","block");
       $('#append_directory').addClass('padding-52')
      $('#append_directory').html(
      '<div class="edit-info-area">'+
         '<div class="body">'+
            '<button id="close_new_addres_directory" type="button" class="close_new_addres_directory"><img src="/assets/images/delete-adress.svg"></button>'+
            '<div class="edit-info-area-form">'+
               '<div class="row input-row">'+
                  '<div class="col-lg-6">'+
                     '<input name="name" type="text" class="input-field form-control border "placeholder="{{ __('User Name') }}" value="">'+
                  '</div>'+
                  '<div class="col-lg-6">'+
                     '<input name="kodhouse" type="text" class="input-field form-control border "placeholder="{{ __('kodhouse') }}" value="">'+
                  '</div>'+
               '</div>'+
                  '<div class="row input-row">'+
                     '<div class="col-lg-6">'+
                        '<input name="city" type="text" class="input-field form-control border" placeholder="{{ __('City') }}" value="{{__('Moscow')}}" disabled>'+
                     '</div>'+
                        '<div class="col-lg-6">'+
                           '<input name="address" type="text" class="input-field form-control border" value="" placeholder="{{__('Street / Number of the house, apartment, office')}}">'+
                        '</div>'+
                     '</div>'+
                        '<div class="row input-row">'+
                           '<div class="col-lg-6">'+
                              '<input name="index" type="text" class="input-field form-control border" placeholder="{{ __('Index') }}" value="">'+
                           '</div>'+
                           '<div class="col-lg-6">'+
                              '<select class="input-field" name="mkad" placeholder="{{ __("Mkad") }}">'+

                                 '<option value="0">{{ __("Mkad") }}</option>'+
                                 '<option value="1">No {{ __("Mkad") }}</option>'+
                              '</select>'+
                           '</div>'+
                        '</div>'+
                  '</div>'+
            '</div>'+
            '<div class="form-links">'+
               '<button id="save_info1"  class="submit-btn save-new-address" type="submit">{{ __('Save') }}</button>'+
            '</div>'+
         '</div>'+
      '</div>');



   });
   $(document).on("click", ".edit_btn", function (e) {
      // console.log(this);
      let edit_parent_parent_child=$(this).parent().parent().children();
      let edit_parent_child=$(this).parent().children();
      for (let k = 0; k < edit_parent_child.length; k++) {
         if ($(edit_parent_child[k]).hasClass('info_block')) {
            $(edit_parent_child[k]).toggleClass('dis_none')
            var edit_btn='edit'
            if ($(this).html()==edit_btn) {
               $(this).html('');
               $(this).html("X");
               $(this).removeClass('btn-danger')
            }
            else {
               $(this).html('');
               $(this).html("edit");
               $(this).addClass('btn-danger')
            }
         }
      }

      for (let i = 0; i < edit_parent_parent_child.length; i++) {
         if ($(edit_parent_parent_child[i]).hasClass('inp222')) {
            $(edit_parent_parent_child[i]).toggleClass('dis_block')
         }
      }
   });
   {{--$('.check_address').change(function () {--}}
   {{--   let edit_parent_parent_child=$(this).parent().parent().children();--}}
   {{--   for (let i = 0; i < edit_parent_parent_child.length; i++) {--}}
   {{--      if ($(edit_parent_parent_child[i]).hasClass('peteg')) {--}}
   {{--        var attr_id=$(edit_parent_parent_child[i]).attr('check-attr-id');--}}
   {{--        var boxes = $(this);--}}
   {{--        var ischeck=boxes[0].checked;--}}
   {{--        var singlebox='checkboxes';--}}
   {{--        csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');--}}
   {{--         $.ajax({--}}
   {{--            type: "POST",--}}
   {{--            url: "{{ route('user-profile-update') }}",--}}
   {{--            headers: {--}}
   {{--            'X-CSRF-TOKEN':csrf },--}}
   {{--            data: {"id":attr_id , "ischeck":ischeck , 'singlebox':singlebox},--}}
   {{--            success:function(data){--}}
   {{--               if (data == 1) {--}}
   {{--                  location.reload();--}}
   {{--               }--}}
   {{--            }--}}
   {{--         });--}}
   {{--      }--}}
   {{--   }--}}

   {{--});--}}

    $('.check_address').change(function () {
        // let edit_parent_parent_child=$(this).parent().parent().children();
        // for (let i = 0; i < edit_parent_parent_child.length; i++) {
        //     if ($(edit_parent_parent_child[i]).hasClass('peteg')) {
        //         var attr_id=$(edit_parent_parent_child[i]).attr('check-attr-id');
        //         var boxes = $(this);
                var item_id = $(this).attr('item-id')
                // var ischeck=boxes[0].checked;
                // var singlebox='checkboxes';
                csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                $.ajax({
                    type: "POST",
                    url: "{{ route('user-profile-update-item') }}",
                    headers: {
                        'X-CSRF-TOKEN':csrf },
                    data: {"item_id":item_id },
                    success:function(data){
                        if (data == 1) {
                            location.reload();
                        }
                    }
                });
            // }
        // }

    });

    $(function(){
        $("#localizatedata3").datepicker({
            monthNames : ['Январь','Февраль','Март','Апрель','Май','Июнь','Июль','Август','Сентябрь','Октябрь','Ноябрь','Декабрь'],
            dayNamesMin : ['Вс','Пн','Вт','Ср','Чт','Пт','Сб'],
            format : 'Y/m/d',
            changeYear: true,
            // maxDate: '+0D',
            // minDate: new Date(Number(minDate[0]), Number(minDate[1]-1), Number(minDate[2]) ),
            keydown: false
        });

    });

</script>


@endsection
