@extends('layouts.admin')

@section('content')
					<input type="hidden" id="headerdata" value="{{ __("CUSTOMER") }}">
					<div class="content-area customers">
						<div class="mr-breadcrumb">
							<div class="row">
								<div class="col-lg-12">
										<h4 class="heading">{{ __("Customers") }}</h4>
										<ul class="links">
											<li>
												<a href="{{ route('admin.dashboard') }}">{{ __("Dashboard") }} </a>
											</li>
											<li>
												<a href="{{ route('admin-user-index') }}">{{ __("Customers") }}</a>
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
									                        <th style="width:22%">{{ __("Name") }}</th>
									                        <th style="width:22%">{{ __("Email") }}</th>
									                        <th style="width:66%">{{ __("Options") }}</th>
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
						<div class="modal-content user_add_edit make-vendor-popup">
                            <div class="submit-loader">
                                <img  src="{{asset('assets/images/'.$gs->admin_loader)}}" alt="">
                            </div>
                            <div class="modal-header">
                                <h5 class="modal-title">{{__('Add New CLient')}}</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <svg class="close-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M20 20L4 4" stroke="#752914" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M20 4L4 20" stroke="#752914" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="modal-body">

                            </div>
                            {{-- <div class="modal-footer">
								<button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __("Close") }}</button>
						    </div> --}}
						</div>
					</div>

				</div>

{{-- ADD / EDIT MODAL ENDS --}}

{{-- TRANSACTION MODAL --}}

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
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __("Close") }}</button>
            </div>
		</div>
	</div>

</div>

{{-- TRANSACTION MODAL ENDS --}}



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
            <p class="text-center">{{ __("You are about to delete this Customer.") }}</p>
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

{{-- MESSAGE MODAL --}}
<div class="sub-categori">
	<div class="modal" id="vendorform" tabindex="-1" role="dialog" aria-labelledby="vendorformLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="vendorformLabel">{{ __("Send Message") }}</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
				</div>
			<div class="modal-body">
				<div class="container-fluid p-0">
					<div class="row">
						<div class="col-md-12">
							<div class="contact-form">
								<form id="emailreply1">
									{{csrf_field()}}
									<ul>
										<li>
											<input type="email" class="input-field eml-val" id="eml1" name="to" placeholder="{{ __("Email") }} *" value="" required="">
										</li>
										<li>
											<input type="text" class="input-field" id="subj1" name="subject" placeholder="{{ __("Subject") }} *" required="">
										</li>
										<li>
											<textarea class="input-field textarea" name="message" id="msg1" placeholder="{{ __("Your Message") }} *" required=""></textarea>
										</li>
									</ul>
									<button class="submit-btn" id="emlsub1" type="submit">{{ __("Send Message") }}</button>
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
@endsection

@section('scripts')

{{-- DATA TABLE --}}

    <script type="text/javascript">

(function($) {
		"use strict";

		var table = $('#geniustable').DataTable({
			   ordering: false,
			   responsive: true,
               processing: true,
               serverSide: true,
            stateSave: true,

            ajax: '{{ route('admin-user-datatables') }}',
               columns: [
                        { data: 'name', name: 'name' },
                        { data: 'email', name: 'email' },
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

			$(document).on('change','.select_change',function(){
	var option_text =$($(this).children()).filter(':selected').text();
    // console.log(option_text);
	if (option_text === __('Разблокировать') || option_text === __('Unblock')) {
		if ($($(this)[0]).hasClass('drop-danger')) {
			$($(this)[0]).removeClass('drop-danger');
			$($(this)[0]).addClass('drop-success');
		}

    } else if(option_text === __('Блокировать') || option_text === __('Block')){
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
})


	// DEPOSIT OPERATION

		// $(document).on('click','.deposit',function(){
		// if(admin_loader == 1)
		// {
		// $('.submit-loader').show();
		// }
		// $('#modal1').find('.modal-title').html('Manage Deposit');
		// $('#modal1 .modal-content .modal-body').html('').load($(this).attr('data-href'),function(response, status, xhr){
		// 	if(status == "success")
		// 	{
		// 		if(admin_loader == 1)
		// 		{
		// 			$('.submit-loader').hide();
		// 		}
		// 	}
		// 	});
		// });


	// DEPOSIT OPERATION END


	// VENDOR OPERATION

	$(document).on('click','.make-vendor',function(){
		if(admin_loader == 1)
		{
		$('.submit-loader').show();
		}
		$('#modal1').find('.modal-title').html("{{ __('Make Vendor') }}");
		$('#modal1 .modal-content .modal-body').html('').load($(this).attr('data-href'),function(response, status, xhr){
			if(status == "success")
			{
				if(admin_loader == 1)
				{
					$('.submit-loader').hide();
				}
			}
			});
		});


	// VENDOR OPERATION END


	$(function() {
        $(".btn-area").append('<div class="table-contents">'+
        	'<a class="add-btn" data-href="{{route('admin-user-create')}}" id="add-data" data-toggle="modal" data-target="#modal1">'+
          '<img src="/assets/images/orders/plus_sign.svg" alt="Plus icon" class="plus-sign-icon"> <span class="remove-mobile">{{ __('Add Customer') }}<span> '+
          '</a>'+
          '</div>');
      });


})(jQuery);


    </script>

{{-- DATA TABLE --}}





@endsection
