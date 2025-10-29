@extends('layouts.admin')

@section('content')
					<input type="hidden" id="headerdata" value="{{ __("VENDOR") }}">
					<div class="content-area vendors">
						<div class="mr-breadcrumb">
							<div class="row">
								<div class="col-lg-12">
										<h4 class="heading">{{ __("Vendors") }}</h4>
										<ul class="links">
											<li>
												<a href="{{ route('admin.dashboard') }}">{{ __("Dashboard") }} </a>
											</li>
											<li>
												<a href="javascript:;">{{ __("Vendors") }}</a>
											</li>
											<li>
												<a href="{{ route('admin-vendor-index') }}">{{ __("Vendors List") }}</a>
											</li>
										</ul>
								</div>
							</div>
						</div>
						<div class="input-part">
							<button id="upload-doc-agreement" class="upload-document" type="button">
                                <svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M7.49118 29.2941C6.72366 29.2941 6.06418 29.016 5.51274 28.4598C4.96128 27.9037 4.68555 27.2385 4.68555 26.4644V20.503H7.49118V26.4684H26.4884V20.503H29.2941V26.459C29.2941 27.2321 29.0148 27.8979 28.4564 28.4564C27.8979 29.0148 27.2419 29.2941 26.4884 29.2941H7.49118ZM15.597 22.494V9.65473L11.4671 13.8046L9.44371 11.8012L16.9998 4.24512L24.5559 11.8012L22.5325 13.8046L18.4026 9.65473V22.494H15.597Z" fill="white"/>
                                </svg>
                                <span>{{ __("Upload document") }}</span>
                                <svg class="mobile-add_doc" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M24 12C24 18.6274 18.6274 24 12 24C5.37258 24 0 18.6274 0 12C0 5.37258 5.37258 0 12 0C18.6274 0 24 5.37258 24 12Z" fill="white"/>
                                    <path d="M16 13H13V16C13 16.55 12.55 17 12 17C11.45 17 11 16.55 11 16V13H8C7.45 13 7 12.55 7 12C7 11.45 7.45 11 8 11H11V8C11 7.45 11.45 7 12 7C12.55 7 13 7.45 13 8V11H16C16.55 11 17 11.45 17 12C17 12.55 16.55 13 16 13Z" fill="#FFAB35"/>
                                </svg>
                            </button>
							<form id="vendor-upload-doc-agreement-form" action="{{route('agreement.for.vendor')}}" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="file" name="vendor_doc" id="doc-input-agreement" class="d-none">
                            </form>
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
														<th width="20%">{{ __("Store Name") }}</th>
														<th width="20%">{{ __("Vendor Email") }}</th>
														<th width="20%">{{ __("Shop Number") }}</th>
														<th width="20%">{{ __("Status") }}</th>
														<th width="0.1%">{{ __("Options") }}</th>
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
						<div class="modal-content user_add_edit edit-popup">
												<div class="submit-loader">
														<img  src="{{asset('assets/images/'.$gs->admin_loader)}}" alt="">
												</div>
											<div class="modal-header">
											<h5 class="modal-title">ghgfhgfh</h5>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
												<span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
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


{{-- VERIFICATION MODAL --}}

<div class="modal fade" id="verify-modal" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">

		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="submit-loader">
					<img  src="{{asset('assets/images/'.$gs->admin_loader)}}" alt="">
				</div>
				<div class="modal-header">
					<h5 class="modal-title">{{ __('ASK FOR VERIFICATION') }}</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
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

{{-- VERIFICATION MODAL ENDS --}}

{{-- SUBSCRIPTION MODAL --}}

<div class="modal fade" id="ad-subscription-modal" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">

	<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
		<div class="modal-content">
			<div class="submit-loader">
				<img  src="{{asset('assets/images/'.$gs->admin_loader)}}" alt="">
			</div>
			<div class="modal-header">
				<h5 class="modal-title">{{ __('ADD SUBSCRIPTION PLAN') }}</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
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

{{-- SUBSCRIPTION MODAL ENDS --}}



{{-- DELETE MODAL --}}

<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

	<div class="modal-header d-block">
		<h4 class="modal-title d-inline-block">{{ __("Confirm Delete") }}</h4>
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
			</button>
	</div>

      <!-- Modal body -->
      <div class="modal-body">
            <p class="text-center">{{__("You are about to delete this Vendor. Every informtation under this vendor will be deleted.")}}</p>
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


{{-- STATUS MODAL --}}

<div class="modal fade" id="status-modal" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

    <div class="modal-header d-block">
        <h4 class="modal-title d-inline-block">{{ __("Update Status") }}</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
            </button>
    </div>

      <!-- Modal body -->
      <div class="modal-body">
            <p class="text-center">{{ __("You are about to change the status.") }}</p>
            <p class="text-center">{{ __("Do you want to proceed?") }}</p>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer justify-content-center">
            <button type="button" class="btn btn-default" data-dismiss="modal">{{ __("Cancel") }}</button>
            <a class="btn btn-success btn-ok">{{ __("Update") }}</a>
      </div>

    </div>
  </div>
</div>

{{-- STATUS MODAL ENDS --}}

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
               processing: true,
               serverSide: true,
            stateSave: true,

            ajax: '{{ route('admin-vendor-datatables') }}',
               columns: [
                        { data: 'shop_name', name: 'shop_name' },
                        { data: 'email', name: 'email' },
                        { data: 'shop_number', name: 'shop_number' },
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

	    				$('.select1').niceSelect();


	})(jQuery);


	$(document).on('click','.go-dropdown-toggle', function () {
		console.log()
        $(this).siblings(".action-list").toggleClass("toggled");
        // $(this).siblings(".action_cont").slideToggle(1000);
     if ($(this).siblings('.action-list').hasClass('d-none')) {
		console.log(1);
       $(this).siblings('.action-list').removeClass('d-none');
     }else{
		console.log(2);
     $(this).siblings('.action-list').addClass('d-none');
     }
    });


	$(document).on("mousedown", function(event) {

			if($(".action-list").hasClass("toggled") && !$(event.target).is($(".action-list.toggled").siblings(".go-dropdown-toggle")) && !$(event.target).is($(".action-list.toggled")) && !$(event.target).is($(".action-list.toggled a")) && !$(event.target).is($(".action-list.toggled a i"))) {
				$(".action-list.toggled").siblings(".go-dropdown-toggle").click();
			}
		});
    </script>


<script type="text/javascript">

(function($) {
		"use strict";

$(document).on('click','.verify',function(){
if(admin_loader == 1)
  {
  $('.submit-loader').show();
}
  $('#verify-modal .modal-content .modal-body').html('').load($(this).attr('data-href'),function(response, status, xhr){
      if(status == "success")
      {
        if(admin_loader == 1)
          {
            $('.submit-loader').hide();
          }
      }
    });
});


})(jQuery);

</script>


<script type="text/javascript">


(function($) {
		"use strict";

	$(document).on('click','.add-subs',function(){
	if(admin_loader == 1)
	  {
	  $('.submit-loader').show();
	}
	  $('#ad-subscription-modal .modal-content .modal-body').html('').load($(this).attr('data-href'),function(response, status, xhr){
		  if(status == "success")
		  {
			if(admin_loader == 1)
			  {
				$('.submit-loader').hide();
			  }
		  }
		});
	});


})(jQuery);

	</script>


{{-- DATA TABLE --}}

@endsection
