@extends('layouts.front')
@section('content')
@include('partials.global.common-header')
<!-- breadcrumb -->
<div class="full-row customer-dashboard-reset-form-parent">
   <div class="container">
      <div class="row text-center text-white">
         <div class="col-12">
            <h3 class="mb-2 text-white">{{ __('Reset Password') }}</h3>
         </div>
         <div class="col-12">
            <nav aria-label="breadcrumb">
               <ol class="breadcrumb mb-0 d-inline-flex bg-transparent p-0">
                  <li class="breadcrumb-item"><a href="{{ route('user-dashboard') }}">{{ __('Dashboard') }}</a></li>
                  <li class="breadcrumb-item active" aria-current="page">{{ __('Reset Password') }}</li>
               </ol>
            </nav>
         </div>
      </div>
   </div>
</div>
<!-- breadcrumb -->
<!--==================== Blog Section Start ====================-->
<div class="full-row customer-dashboard-reset-form">
   <div class="container">
       <h1 class="customer-dashboard-title">Сброс пароля</h1>
        <div class="mb-4 d-xl-none ">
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
         <div class="col-xl-9"  style="padding-left: 20px;">
            <div class="row">
               <div class="col-lg-12">
                  <div class="widget border-0 widget_categories account-info">
                     <h4 class="widget-title down-line">{{ __('Reset Password') }}</h4>
                     <div class="body">
                        <div class="edit-info-area-form">
                           <div class="gocover" style="background: url({{ asset('assets/images/'.$gs->loader) }}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>
                           <form id="userform" action="{{route('user-reset-submit')}}" method="POST" enctype="multipart/form-data">
                              @csrf
                              @include('alerts.admin.form-both')
                               @if(!Session::has('code'))
                              <div class="row">
                                 <div class="col-lg-12">
                                     <div class="inputField password-control">
                                         <input type="password" name="cpass"  class="form-control password-control-input" placeholder="{{ __('Current Password') }}" value="" >
                                         <span class="password-control-eye" role="button"></span>
                                     </div>
                                 </div>
                              </div>
                               @endif
                              <span id="new_carent_cpass"></span>
                              <div class="row">
                                 <div class="col-lg-12">
                                     <div class="inputField password-control">
                                         <input type="password" name="newpass"  class="input-field form-control password-control-input" placeholder="{{ __('New Password') }}" value="" >
                                         <span class="password-control-eye" role="button"></span>
                                     </div>
                                 </div>
                              </div>
                              <span id="new_pass"></span>
                              <div class="row">
                                 <div class="col-lg-12">
                                     <div class="inputField password-control">
                                         <input type="password" name="renewpass"  class="input-field form-control password-control-input" placeholder="{{ __('Re-Type New Password') }}" value="" >
                                         <span class="password-control-eye" role="button"></span>
                                     </div>
                                 </div>
                              </div>
                              <span id="conf_new_pass"></span>
                              <div class="form-links">
                                 <button class="submit-btn reset-submit" type="submit">{{ __('Submit') }}</button>
                              </div>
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
</div>
<!--==================== Blog Section End ====================-->
{{-- Modal --}}
<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header d-block text-center">
            <h4 class="modal-title d-inline-block">{{ __('License Key') }}</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <p class="text-center">{{ __('The Licenes Key is :') }} <span id="key"></span></p>
         </div>
         <div class="modal-footer justify-content-center">
            <button type="button" class="btn btn-danger" data-dismiss="modal">{{ __('Close') }}</button>
         </div>
      </div>
   </div>
</div>
@includeIf('partials.global.common-footer')
@endsection
@section('script')
@endsection
