@extends('layouts.vendor')

@section('content')
    <div class="content-area vendor all-documents">
        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-12">
                    <div class="all-documents-heading">
                        <div class="">
                            <h4 class="heading">{{ __('Documents') }}</h4>
                            <ul class="links">
                                <li>
                                    <a href="{{ route('vendor.dashboard') }}">{{ __('Dashboard') }} </a>
                                </li>
                                <li>
                                    <a href="{{ route('vendor.doc.index') }}">{{ __('Documents') }}</a>
                                </li>
                            </ul>
                        </div>
                        <div class="upload-document-parents" style="display:flex; gap: 30px">
                            <a id="download-doc" class="upload-document" href="/assets/files/vendor_agreement.pdf" target="_blank">
                                    <!-- <svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7.49118 29.2941C6.72366 29.2941 6.06418 29.016 5.51274 28.4598C4.96128 27.9037 4.68555 27.2385 4.68555 26.4644V20.503H7.49118V26.4684H26.4884V20.503H29.2941V26.459C29.2941 27.2321 29.0148 27.8979 28.4564 28.4564C27.8979 29.0148 27.2419 29.2941 26.4884 29.2941H7.49118ZM15.597 22.494V9.65473L11.4671 13.8046L9.44371 11.8012L16.9998 4.24512L24.5559 11.8012L22.5325 13.8046L18.4026 9.65473V22.494H15.597Z" fill="white"/>
                                    </svg> -->
                                    <span>{{ __("downloadcontract") }}</span>
                                    <svg class="mobile-add_doc" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M24 12C24 18.6274 18.6274 24 12 24C5.37258 24 0 18.6274 0 12C0 5.37258 5.37258 0 12 0C18.6274 0 24 5.37258 24 12Z" fill="white"/>
                                        <path d="M16 13H13V16C13 16.55 12.55 17 12 17C11.45 17 11 16.55 11 16V13H8C7.45 13 7 12.55 7 12C7 11.45 7.45 11 8 11H11V8C11 7.45 11.45 7 12 7C12.55 7 13 7.45 13 8V11H16C16.55 11 17 11.45 17 12C17 12.55 16.55 13 16 13Z" fill="#FFAB35"/>
                                    </svg>
                            </a>
                            <button id="upload-doc" class="upload-document" type="button">
                                <svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7.49118 29.2941C6.72366 29.2941 6.06418 29.016 5.51274 28.4598C4.96128 27.9037 4.68555 27.2385 4.68555 26.4644V20.503H7.49118V26.4684H26.4884V20.503H29.2941V26.459C29.2941 27.2321 29.0148 27.8979 28.4564 28.4564C27.8979 29.0148 27.2419 29.2941 26.4884 29.2941H7.49118ZM15.597 22.494V9.65473L11.4671 13.8046L9.44371 11.8012L16.9998 4.24512L24.5559 11.8012L22.5325 13.8046L18.4026 9.65473V22.494H15.597Z" fill="white"/>
                                </svg>
                                <span>{{ __("Upload document") }}</span>
                                <svg class="mobile-add_doc" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M24 12C24 18.6274 18.6274 24 12 24C5.37258 24 0 18.6274 0 12C0 5.37258 5.37258 0 12 0C18.6274 0 24 5.37258 24 12Z" fill="white"/>
                                    <path d="M16 13H13V16C13 16.55 12.55 17 12 17C11.45 17 11 16.55 11 16V13H8C7.45 13 7 12.55 7 12C7 11.45 7.45 11 8 11H11V8C11 7.45 11.45 7 12 7C12.55 7 13 7.45 13 8V11H16C16.55 11 17 11.45 17 12C17 12.55 16.55 13 16 13Z" fill="#FFAB35"/>
                                </svg>
                            </button>
                            <form id="vendor-upload-doc-form" action="{{route('vendor.doc.upload')}}" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="file" name="vendor_doc" id="doc-input" class="d-none">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="product-area document-parent">
            @if (session('success'))
                <!-- <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div> -->
            @endif


            @forelse ($documents as $document)
                <div class="documents">

                    <div class="document">
                    <div class="document-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30" fill="none">
                            <path d="M10.4488 16.313H11.6821V13.5463H13.2821C13.6316 13.5463 13.9245 13.4281 14.1609 13.1917C14.3973 12.9554 14.5155 12.6625 14.5155 12.313V10.713C14.5155 10.3636 14.3973 10.0706 14.1609 9.83425C13.9245 9.59787 13.6316 9.47968 13.2821 9.47968H10.4488V16.313ZM11.6821 12.313V10.713H13.2821V12.313H11.6821ZM15.8503 16.313H18.6503C18.9836 16.313 19.2725 16.1948 19.5169 15.9584C19.7614 15.722 19.8836 15.4291 19.8836 15.0797V10.713C19.8836 10.3636 19.7614 10.0706 19.5169 9.83425C19.2725 9.59787 18.9836 9.47968 18.6503 9.47968H15.8503V16.313ZM17.0836 15.0797V10.713H18.6503V15.0797H17.0836ZM21.4416 16.313H22.6749V13.5463H24.3416V12.313H22.6749V10.713H24.3416V9.47968H21.4416V16.313ZM8.15749 24.484C7.43511 24.484 6.81442 24.2245 6.29542 23.7055C5.7764 23.1865 5.51689 22.5658 5.51689 21.8434V3.51591C5.51689 2.78836 5.7764 2.16322 6.29542 1.64051C6.81442 1.1178 7.43511 0.856445 8.15749 0.856445H26.485C27.2126 0.856445 27.8377 1.1178 28.3604 1.64051C28.8831 2.16322 29.1445 2.78836 29.1445 3.51591V21.8434C29.1445 22.5658 28.8831 23.1865 28.3604 23.7055C27.8377 24.2245 27.2126 24.484 26.485 24.484H8.15749ZM3.51689 29.1436C2.78933 29.1436 2.1642 28.8822 1.64149 28.3594C1.11878 27.8367 0.857422 27.2116 0.857422 26.484V5.51591H3.51689V26.484H24.485V29.1436H3.51689Z" fill="#FF9D00"/>
                        </svg>
                        <span class="doc-name">{{ $document->name }}</span>
                    </div>
                    <a href="{{ $document->url }}" class="doc-link" target="_blank">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                                <path d="M7.05076 27.5711C6.32838 27.5711 5.70769 27.3094 5.18869 26.7859C4.66967 26.2625 4.41016 25.6365 4.41016 24.9079V19.2971H7.05076V24.9116H24.9305V19.2971H27.5711V24.9028C27.5711 25.6304 27.3083 26.2571 26.7827 26.7827C26.2571 27.3083 25.6397 27.5711 24.9305 27.5711H7.05076ZM16.0001 21.171L8.88842 14.0782L10.7928 12.1927L14.6798 16.0985V3.99561H17.3204V16.0985L21.2073 12.1927L23.1117 14.0782L16.0001 21.171Z" fill="#333333"/>
                            </svg>
                    </a>
                    </div>

                </div>
            @empty
                <!-- <div>{{ __('Документов не найдено') }}</div> -->
                <div class="first-login">
                    @php
                        $lines = explode("\n", e(__('success text')));
                    @endphp

                    @foreach ($lines as $line)
                        {{ $line }} <br>
                        <!-- @if (trim($line) !== '')
                        @else
                            <br>
                        @endif -->
                    @endforeach
                </div>
            @endforelse
        </div>
    </div>
@endsection
