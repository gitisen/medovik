@extends('layouts.admin')

@section('content')
					<input type="hidden" id="headerdata" value="{{ __("SUB CATEGORY") }}">
<input type="hidden" id="attribute_data" value="{{ __('ADD NEW ATTRIBUTE') }}">
					<div class="content-area sub-categories categories">
						<div class="mr-breadcrumb">
							<div class="row">
								<div class="col-lg-12">
										<h4 class="heading">{{ __("Sub Categories") }}</h4>
										<ul class="links">
											<li>
												<a href="{{ route('admin.dashboard') }}">{{ __("Dashboard") }} </a>
											</li>
											<li><a href="javascript:;">{{ __("Manage Categories") }}</a></li>
											<li>
												<a href="{{ route('admin-subcat-index') }}">{{ __("Sub Categories") }}</a>
											</li>
										</ul>
								</div>
							</div>
						</div>
						<div class="product-area">
							<div class="row">
								<div class="col-lg-12">
									<div class="mr-table allproduct">

                        @include('alerts.admin.form-success')

										<div class="table-responsive">
												<table id="geniustable" class="table table-hover dt-responsive" cellspacing="0" width="100%">
													<thead>
														<tr>
															<th width="25%">{{ __("Category") }}</th>
															<th width="25%">{{ __("Name") }}</th>
															<th width="25%">{{ __("Slug") }}</th>
															<th width="25%">{{ __("Status") }}</th>
															<th class="fourth-th">{{ __("Options") }}</th>
														</tr>
													</thead>
												</table>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

{{-- ADD / EDIT MODAL --}}

										<div class="modal fade" id="modal1" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">

										<div class="modal-dialog modal-dialog-centered" role="document">
										<div class="modal-content">
												<div class="submit-loader">
														<img  src="{{asset('assets/images/'.$gs->admin_loader)}}" alt="">
												</div>
											<div class="modal-header">
											<h5 class="modal-title"></h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
											</button>
											</div>
											<div class="modal-body">

											</div>
										</div>
										</div>
</div>

{{-- ADD / EDIT MODAL ENDS --}}

{{-- ATTRIBUTE MODAL --}}

										<div class="modal fade" id="attribute" tabindex="-1" role="dialog" aria-labelledby="attribute" aria-hidden="true">

										<div class="modal-dialog modal-dialog-centered" role="document">
										<div class="modal-content">
												<div class="submit-loader">
														<img  src="{{asset('assets/images/'.$gs->admin_loader)}}" alt="">
												</div>
											<div class="modal-header">
											<h5 class="modal-title"></h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true">&times;</span>
											</button>
											</div>
											<div class="modal-body">

											</div>
											<div class="modal-footer">
											<button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Close') }}</button>
											</div>
										</div>
										</div>
</div>

{{-- ATTRIBUTE MODAL ENDS --}}


{{-- DELETE MODAL --}}

<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

	<div class="modal-header d-block text-center">
		<h4 class="modal-title d-inline-block">{{ __("Confirm Delete") }}</h4>
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
			</button>
	</div>

      <!-- Modal body -->
      <div class="modal-body">
            <p class="text-center">{{ __("You are about to delete this Category. Everything under this category will be deleted.") }}</p>
            <p class="text-center">{{ __("Do you want to proceed?") }}</p>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer justify-content-center">
            <button type="button" class="btn btn-default" data-dismiss="modal">{{ __("Cancel") }}</button>
            			<form action="" class="d-inline delete-form" method="POST">
				<input type="hidden" name="_method" value="delete" />
				<input type="hidden" name="_token" value="{{ csrf_token() }}">
				<button type="submit" class="btn btn-danger">{{ __('Delete') }}</button>
			</form>
      </div>

    </div>
  </div>
</div>

{{-- DELETE MODAL ENDS --}}

@endsection


@section('scripts')

{{-- DATA TABLE --}}

    <script type="text/javascript">

(function($) {
		"use strict";

		var table = $('#geniustable').DataTable({
			   ordering: false,
               processing: true,
               serverSide: true,
            stateSave: true,

            ajax: '{{ route('admin-subcat-datatables') }}',
               columns: [
               			{ data: 'category', searchable: false, orderable: false},
                        { data: 'name', name: 'name' },
                        { data: 'slug', name: 'slug' },
                        { data: 'status', searchable: false, orderable: false},
            			{ data: 'action', searchable: false, orderable: false }

                     ],
                language : {
                	processing: '<img src="{{asset('assets/images/'.$gs->admin_loader)}}">',
					"paginate": {
                    "previous": '<i class="previus-icon"></i>',
                    "next": '<i class="next-icon"></i>'
					},
					'sSearch': '{{__('Search')}}',
					'lengthMenu': '{{__('Show :menu entries', ['menu' => '_MENU_'])}}',
					'info': '{{__('Showing :start to :end of :total', ['start' => '_START_', 'end' => '_END_', 'total' => '_TOTAL_'])}}',
					'infoEmpty': '{{__('Showing 0 to 0 of 0 entries')}}',
					'infoFiltered': '({{__('filtered from :max total entries', ['max' => '_MAX_'])}})',
					'emptyTable': '{{__('No data available in table')}}',
					'zeroRecords': '{{__('No matching records found')}}'
                },
				drawCallback : function( settings ) {
	    				$('.select').niceSelect();
				}
            });
      	$(function() {
        $(".btn-area").append('<div class="table-contents">'+
        	'<a class="add-btn" data-href="{{route('admin-subcat-create')}}" id="add-data" data-toggle="modal" data-target="#modal1">'+
          '<i class="fas fa-plus"></i> <span class="remove-mobile">{{ __("Add New") }}<span>'+
          '</a>'+
          '</div>');
      });

{{-- DATA TABLE ENDS--}}

})(jQuery);

$(document).on('change','.select_change',function(){
	var option_text =$($(this).children()).filter(':selected').text();
    // console.log(option_text);
	if (option_text === __('Активировано') || option_text === __('Activated')) {
		if ($($(this)[0]).hasClass('drop-danger')) {
			$($(this)[0]).removeClass('drop-danger');
			$($(this)[0]).addClass('drop-success');
		}

    } else if(option_text === __('Деактивировано') || option_text === __('Deactivated')){
		if ($($(this)[0]).hasClass('drop-success')) {
				$($(this)[0]).removeClass('drop-success');
				$($(this)[0]).addClass('drop-danger');
		}

	}

if ($(this).hasClass('drop-success') && $(this).siblings(".nice-select").hasClass('drop-danger')) {
	    $(this).siblings(".nice-select").removeClass('drop-danger');
		$(this).siblings(".nice-select").addClass('drop-success');
	}else if ($(this).hasClass('drop-danger') && $(this).siblings(".nice-select").hasClass('drop-success')) {
		$(this).siblings(".nice-select").removeClass('drop-success');
        $(this).siblings(".select-mobile").addClass('drop-danger');
	}
});

</script>

@endsection
