@extends('layouts.admin')

@section('content')
					<input type="hidden" id="headerdata" value="{{ __('PAGE') }}">
					<div class="content-area other-pages">
						<div class="mr-breadcrumb">
							<div class="row">
								<div class="col-lg-12">
										<h4 class="heading">{{ __('Other Pages') }}</h4>
										<ul class="links">
											<li>
												<a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }} </a>
											</li>
											<li>
												<a href="javascript:;">{{ __('Menu Page Settings') }} </a>
											</li>
											<li>
												<a href="{{ route('admin-page-index') }}">{{ __('Pages') }}</a>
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
									                        <th width="30%">{{ __('Page Title') }}</th>
									                        <th width="28%">{{ __('Header') }}</th>
									                        <th width="26%">{{ __('Footer') }}</th>
									                        <th width="16%" class="last-th">{{ __('Options') }}</th>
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

{{-- ADD / EDIT MODAL ENDS --}}


{{-- DELETE MODAL --}}

<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

	<div class="modal-header d-block text-center">
		<h4 class="modal-title d-inline-block">{{ __('Confirm Delete') }}</h4>
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
			</button>
	</div>

      <!-- Modal body -->
      <div class="modal-body">
            <p class="text-center">{{ __('You are about to delete this Page.') }}</p>
            <p class="text-center">{{ __('Do you want to proceed?') }}</p>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer justify-content-center">
            <button type="button" class="btn btn-default" data-dismiss="modal">{{ __('Cancel') }}</button>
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


    <script type="text/javascript">

(function($) {
		"use strict";
		var table = $('#geniustable').DataTable({
			   ordering: false,
			   responsive: true,
               processing: true,
            stateSave: true,

            serverSide: true,
               ajax: '{{ route('admin-page-datatables') }}',
               columns: [
                        { data: 'title', name: 'title' },
            			{ data: 'header', searchable: false, orderable: false },
            			{ data: 'footer', searchable: false, orderable: false },
            			{ data: 'action', searchable: false, orderable: false }

                     ],
               language: {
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
	    				$('.header-select.select').niceSelect();
						$('.footer-select.select').niceSelect();
				},

            });

			// initComplete: function () {

			// }

      	$(function() {
        $(".btn-area").append('<div class="table-contents">'+
        	'<a class="add-btn" href="{{route('admin-page-create')}}">'+
          '<i class="fas fa-plus"></i><span class="remove-mobile"> {{ __('Add New Page') }}</span>'+
          '</a>'+
          '</div>');
      });



})(jQuery);

$(document).on('change','.select_change',function(){
	var option_text =$($(this).children()).filter(':selected').text();
    // console.log(option_text);
	if (option_text === __('Показано') || option_text === __('Showed')) {
		if ($($(this)[0]).hasClass('drop-danger')) {
			$($(this)[0]).removeClass('drop-danger');
			$($(this)[0]).addClass('drop-success');
		}

    } else if(option_text === __('Не показано') || option_text === __('Not showed')){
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
