@extends('layouts.admin')

@section('styles')

<style type="text/css">
.table-responsive {
    overflow-x: hidden;
    overflow-y: hidden;
}
table#example2 {
    margin-left: 10px;
}
/* .vender-details-table tr {
    display: block;
} */

</style>

@endsection

@section('content')

                    <div class="content-area vendor-details">
                        <div class="mr-breadcrumb">
                            <div class="row">
                                <div class="col-lg-12">
                                        <h4 class="heading">{{ __("Vendor Details") }} <a class="add-btn" href="javascript:history.back()"><i class="fas fa-arrow-left"></i> {{ __("Back") }}</a></h4>
                                        <ul class="links">
                                            <li>
                                                <a href="{{ route('admin.dashboard') }}">{{ __("Dashboard") }} </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('admin-vendor-index') }}">{{ __("Vendors") }}</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('admin-vendor-show',$data->id) }}">{{ __("Details") }}</a>
                                            </li>
                                        </ul>
                                </div>
                            </div>
                        </div>
                            <div class="add-product-content1 customar-details-area">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="product-description">
                                            <div class="body-area">
                                            <div class="row vender-details-table-parent-wrapper">
                                                     <div class="banner-part">

                                                        <div class="user-image">
                                                        <img style="width:256px;height:256px" src="{{filter_var($data->photo, FILTER_VALIDATE_URL) ? $data->photo:asset('assets/images/vendor/'.$data->photo)}}">
                                                            @if ($data->photo)

                                                            @endif
                                                            {{-- @if($data->is_provider == 1)
                                                            <img src="{{ $data->photo ? asset($data->photo):asset('assets/images/'.$gs->user_image)}}" alt="No Image">
                                                            @else
                                                            <img src="{{ $data->photo ? asset('assets/images/users/'.$data->photo):asset('assets/images/'.$gs->user_image)}}" alt="No Image">
                                                            @endif --}}
                                                            <a href="javascript:;" class="mybtn1 send" data-toggle="modal" data-target="#vendorform"><img style="width:24px;height:24px" src="/assets/images/vendors/vendor_banner_icon.svg">{{ __("Banners") }}</a>
                                                        </div>
                                                    </div>
                                                    <div class="vender-details-table-parent">
                                                    <div class="table-responsive show-table">
                                                        <table class="table vender-details-table">
                                                        @if (!is_null($data->id))
                                                            <tr>
                                                                <th>{{ __("Vendor ID#") }}</th>
                                                                <td>{{$data->id}}</td>
                                                            </tr>
                                                        @endif
                                                        @if (!is_null($data->shop_name))
                                                            <tr>
                                                                <th>{{ __("Store Name") }}</th>
                                                                <td>{{ $data->shop_name }}</td>
                                                            </tr>
                                                        @endif
                                                        @if (!is_null($data->auth_person_fullname))
                                                            <tr>
                                                                <th>{{ __("ФИО лица уполномоченного представлять компанию") }}</th>
                                                                <td>{{ $data->auth_person_fullname }}</td>
                                                            </tr>
                                                        @endif
                                                        @if (!is_null($data->ogrn))
                                                            <tr>
                                                                <th>{{ __("Ogrn") }}</th>
                                                                <td>{{ $data->ogrn }}</td>
                                                            </tr>
                                                        @endif
                                                        @if (!is_null($data->inn))
                                                            <tr>
                                                                <th>{{ __("Inn") }}</th>
                                                                <td>{{ $data->inn }}</td>
                                                            </tr>
                                                        @endif
                                                        @if (!is_null($data->kpp))
                                                            <tr>
                                                                <th>{{ __("Kpp") }}</th>
                                                                <td>{{ $data->kpp }}</td>
                                                            </tr>
                                                        @endif
                                                        @if (!is_null($data->legal_address))
                                                            <tr>
                                                                <th>{{ __("Legal Address") }}</th>
                                                                <td>{{ $data->legal_address }}</td>
                                                            </tr>
                                                        @endif
                                                        @if (!is_null($data->actual_address))
                                                            <tr>
                                                                <th>{{ __("Actual Address") }}</th>
                                                                <td>{{ $data->actual_address }}</td>
                                                            </tr>
                                                        @endif
                                                        @if (!is_null($data->phone))
                                                        <tr>
                                                            <th>{{ __("Phone") }}</th>
                                                            <td>{{ $data->phone }}</td>
                                                        </tr>
                                                        @endif
                                                        </table>
                                                        </div>
                                                    </div>
                                                    <div class="vender-details-table-parent">
                                                    <div class="table-responsive show-table">
                                                    <table class="table vender-details-table">
                                                        @if (!is_null($data->email))
                                                            <tr>
                                                                <th>{{ __("Email") }}</th>
                                                                <td>{{ $data->email }}</td>
                                                            </tr>
                                                        @endif
                                                        @if (!is_null($data->authorized_capital))
                                                            <tr>
                                                                <th>{{ __("Authorized Capital") }}</th>
                                                                <td>{{ $data->authorized_capital }}</td>
                                                            </tr>
                                                        @endif

{{--                                                        @if (!is_null($data->shareholders))--}}
{{--                                                                <td>--}}
{{--                                                                    <p class="about-individual">{{ __("О физ. лицах (если доля в ук > 25%)") }}</p>--}}
{{--                                                                    <div class="other-peoples-info">--}}
{{--                                                                        <table>--}}

{{--                                                                            <thead>--}}
{{--                                                                            <tr>--}}
{{--                                                                                @for ($i = 0; $i < count($data->shareholders); $i++)--}}
{{--                                                                                    <th>{{__('Физ. лицо') . ' ' . ($i + 1)}}</th>--}}
{{--                                                                                @endfor--}}
{{--                                                                            </tr>--}}
{{--                                                                            </thead>--}}
{{--                                                                            <tbody>--}}
{{--                                                                            @foreach(array_keys($data->shareholders[0]) as $key)--}}
{{--                                                                                <tr>--}}
{{--                                                                                    @for ($i = 0; $i < count($data->shareholders); $i++)--}}
{{--                                                                                        <td>{{$data->shareholders[$i][$key]}}</td>--}}
{{--                                                                                    @endfor--}}
{{--                                                                                </tr>--}}
{{--                                                                            @endforeach--}}
{{--                                                                            </tbody>--}}
{{--                                                                        </table>--}}
{{--                                                                    </div>--}}
{{--                                                                    --}}{{-- <div class="row">--}}
{{--                                                                        @foreach ($data->shareholders as $index => $shareholder)--}}
{{--                                                                            <div class="sahreholder col-lg-4 col-12">--}}
{{--                                                                                <h5>{{__('Физ. лицо') . ' ' . ($index + 1)}}</h5>--}}
{{--                                                                                <div>{{ $shareholder['fullname'] ?? '' }}</div>--}}
{{--                                                                                <div>{{ $shareholder['bday'] ?? '' }}</div>--}}
{{--                                                                                <div>{{ $shareholder['bloc'] ?? '' }}</div>--}}
{{--                                                                                <div>{{ $shareholder['citizenship'] ?? '' }}</div>--}}
{{--                                                                                <div>{{ $shareholder['regloc'] ?? '' }}</div>--}}
{{--                                                                                <div>{{ $shareholder['residenceloc'] ?? '' }}</div>--}}
{{--                                                                                <div>{{ $shareholder['passportseries'] ?? '' }}</div>--}}
{{--                                                                                <div>{{ $shareholder['passportnumber'] ?? '' }}</div>--}}
{{--                                                                                <div>{{ $shareholder['passportdate'] ?? '' }}</div>--}}
{{--                                                                                <div>{{ $shareholder['issuername'] ?? '' }}</div>--}}
{{--                                                                                <div>{{ $shareholder['issuerbranch'] ?? '' }}</div>--}}
{{--                                                                            </div>--}}
{{--                                                                        @endforeach--}}
{{--                                                                    </div> --}}
{{--                                                                </td>--}}
{{--                                                        @endif--}}
{{--                                                        @if (!is_null($data->reg_number))--}}
{{--                                                            <tr>--}}
{{--                                                                <th>{{ __("Registration Number") }}</th>--}}
{{--                                                                <td>{{ $data->reg_number }}</td>--}}
{{--                                                            </tr>--}}
{{--                                                        @endif--}}
{{--                                                        @if (!is_null($data->shop_number))--}}
{{--                                                            <tr>--}}
{{--                                                                <th>{{ __("Shop Number") }}</th>--}}
{{--                                                                <td>{{ $data->shop_number }}</td>--}}
{{--                                                            </tr>--}}
{{--                                                        @endif--}}
{{--                                                        @if (!is_null($data->shop_message))--}}
{{--                                                        <tr>--}}
{{--                                                            <th>{{ __("Shop Message") }}</th>--}}
{{--                                                            <td>{{ $data->shop_message }}</td>--}}
{{--                                                        </tr>--}}
{{--                                                        @endif--}}
{{--                                                        @if (!is_null($data->shop_phone))--}}
{{--                                                        <tr>--}}
{{--                                                            <th>{{ __("Shop Phone") }}</th>--}}
{{--                                                            <td>{{ $data->shop_phone }}</td>--}}
{{--                                                        </tr>--}}
{{--                                                        @endif--}}
{{--                                                        @if (!is_null($data->shop_address))--}}
{{--                                                            <tr>--}}
{{--                                                                <th>{{ __("Shop Address") }}</th>--}}
{{--                                                                <td>{{ $data->shop_address }}</td>--}}
{{--                                                            </tr>--}}
{{--                                                        @endif--}}
{{--                                                        @if (!is_null($data->work_deys))--}}
{{--                                                        <tr>--}}
{{--                                                            <th>{{ __("Work Deys") }}</th>--}}
{{--                                                            <td>{{ $data->work_deys }}</td>--}}
{{--                                                        </tr>--}}
{{--                                                        @endif--}}
{{--                                                        @if (!is_null($data->work_deys))--}}
{{--                                                        <tr>--}}
{{--                                                            <th>{{ __("Work Times") }}</th>--}}
{{--                                                            <td><span>{{ $data->start_time }}</span> - <span>{{ $data->end_time }}</span></td>--}}
{{--                                                        </tr>--}}
{{--                                                        @endif--}}
                                                        <tr class="d-block">
                                                            <th>{{ __("Total Product(s)") }}</th>
                                                            <td>{{ $data->products()->count() }}</td>
                                                        </tr>
                                                        <tr class="d-block">
                                                            <th>{{ __("Status") }}</th>
                                                            <td>
                                                                @if($data->checkStatus())
                                                                    {{-- <a class="badge badge-success verify-link" href="javascript:;">Verified</a>
                                                                    <a class="set-gallery1" href="javascript:;" data-toggle="modal" data-target="#setgallery"><input type="hidden" value="{{ $data->verifies()->where('status','=','Verified')->first()->id }}">(View)</a> --}}
                                                                    {{__('Verified')}}
                                                                @else
                                                                    {{-- <a class="badge badge-danger verify-link" href="javascript:;">Unverified</a> --}}
                                                                    {{__('Unverified')}}
                                                                @endif
                                                            </td>

                                                        </tr>
                                                        @if (!is_null($data->owner_name))
                                                            <tr>
                                                                <th>{{ __("Owner Name") }}</th>
                                                                <td>{{ $data->owner_name }}</td>
                                                            </tr>
                                                        @endif
                                                        </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="order-table-wrap">
                                                <div class="order-details-table">
                                                    <div class="mr-table">
                                                        <h4 class="title">{{ __("Products Added") }}</h4>
                                                        <div class="table-responsive">
                                                                <table id="example2" class="table table-hover dt-responsive" cellspacing="0" width="100%">
                                                                    <thead>
                                                                        <tr>
                                                                            <th width="25%">{{ __("Product ID") }}</th>
                                                                            <th width="25%">{{ __("Date") }}</th>

                                                                            <th width="25%">{{ __("Price") }}</th>
                                                                            <th width="20%">{{ __("Status") }}</th>
                                                                            <th width="5%"></th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach($data->products as $dt)
                                                                            <tr>
                                                                            <td><a href="{{ route('front.product', $dt->slug) }}" target="_blank">{{$dt->id }}</a></td>
                                                                                <td>{{ $dt->created_at }}</td>
                                                                                @php
                                                                                $stck = (string)$dt->stock;
                                                                                if($stck == "0")
                                                                                $stck = "Out Of Stock";
                                                                                elseif($stck == null)
                                                                                $stck = "Unlimited";
                                                                                @endphp

                                                                                <td>{{ \App\Models\Product::convertPrice($dt->price) }}</td>
                                                                                <td>
                                                                                    <div class="action-list">
                                                                                    <select class="process select droplinks {{ $dt->status == 1 ? 'drop-success' : 'drop-danger' }}">
                                                                                        <option data-val="1" value="{{ route('admin-prod-status',['id1' => $data->id, 'id2' => 1]) }}" {{ $dt->status == 1 ? 'selected' : '' }}>{{ __("Activated") }}</option>
                                                                                        <<option data-val="0" value="{{ route('admin-prod-status',['id1' => $data->id, 'id2' => 0]) }}" {{ $dt->status == 0 ? 'selected' : '' }}>{{ __("Deactivated") }}</option>
                                                                                    </select>
                                                                                    </div>
                                                                                </td>
                                                                                <td>
                                                                                    <a href=" {{ route('admin-prod-edit',$dt->id) }}" class="view-details">
                                                                                        <i class="fas fa-eye"></i>{{ __("Details") }}
                                                                                    </a>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                        @php $all_prods = count($data->products); @endphp
                                                                    </tbody>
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

{{-- BANNER MODAL --}}
<div class="sub-categori">
    <div class="modal" id="vendorform" tabindex="-1" role="dialog" aria-labelledby="vendorformLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">{{__('Banner Photos')}}</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
                        </button>
                </div>
            <div class="modal-body">
                <div class="container-fluid p-0">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="contact-form-wrapper vendor-details-pop">
                                @if($data->shop_image)
                                @foreach (json_decode($data->shop_image) as $item)
                                <div class="contact-form">
                                  <img src="{{filter_var($item, FILTER_VALIDATE_URL) ? $ditem : asset('assets/images/vendor/'.$item)}}" class="vendor-details-contact-form-item">
                                </div>
                                @endforeach
                                @else
                                <div class="contact-form"> </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
</div>

{{-- BANNER MODAL ENDS --}}


{{-- GALLERY MODAL --}}

<div class="modal fade" id="setgallery" tabindex="-1" role="dialog" aria-labelledby="setgallery" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalCenterTitle">{{ __('Attachments') }}</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body">



				<div class="gallery-images">
					<div class="selected-image">
						<div class="row">


						</div>
					</div>
				</div>
			</div>


			</div>
		</div>
	</div>


{{-- GALLERY MODAL ENDS --}}


@endsection

@section('scripts')

<script type="text/javascript">

(function($) {
		"use strict";

$('#example2').dataTable( {
  "ordering": false,
      'lengthChange': false,
      'searching'   : false,
      'ordering'    : false,
      'info'        : false,
      'autoWidth'   : false,
      'responsive'  : false,
language : {
    processing: '<img src="{{asset('assets/images/'.$gs->admin_loader)}}">',
    "paginate": {
        "previous": '<i class="previus-icon"></i>',
        "next": '<i class="next-icon"></i>'
    },
    'emptyTable': '{{__('No data available in table')}}',
},
drawCallback : function( settings ) {
        $('.vendor-details .select').niceSelect();
}
} );

})(jQuery);

</script>

<script type="text/javascript">

    var al_prods="{{$all_prods}}";
    if (al_prods == 0) {
        $($('.previus-icon').parent().parent().parent().parent().parent().parent()).empty()
    }
	// Gallery Section Update


    (function($) {
		"use strict";

		$(document).on("click", ".set-gallery1" , function(){
			var pid = $(this).find('input[type=hidden]').val();
			$('#pid').val(pid);
			$('.selected-image .row').html('');
				$.ajax({
						type: "GET",
						url:"{{ route('admin-vr-show') }}",
						data:{id:pid},
						success:function(data){

						  if(data[0] == 0)
						  {
							$('.selected-image .row').addClass('justify-content-center');

						   }
						  else {
							$('.selected-image .row').removeClass('justify-content-center');
							  $('.selected-image .row h3').remove();
							  var arr = $.map(data[1], function(el) {
							  return el });

							  for(var k in arr)
							  {
							$('.selected-image .row').append('<div class="col-sm-6">'+
											'<div class="img gallery-img">'+
												'<a class="img-popup" href="'+'{{asset('assets/images/attachments').'/'}}'+arr[k]+'">'+
												'<img  src="'+'{{asset('assets/images/attachments').'/'}}'+arr[k]+'" alt="gallery image">'+
												'</a>'+
											'</div>'+
										  '</div>');
							  }
						   }

							$('.img-popup').magnificPopup({
							type: 'image'
						  });

						 $(document).off('focusin');

						}


					  });
		  });

	// Gallery Section Update Ends

          })(jQuery);

	</script>

@endsection
