@extends('layouts.admin')

@section('content')
					<input type="hidden" id="headerdata" value="{{ __("VERIFICATION") }}">
					<div class="content-area vendor-verifications">
						<div class="mr-breadcrumb">
							<div class="row">
								<div class="col-lg-12">
									<h4 class="heading">{{ __("Vendor Verifications") }}</h4>
								</div>
							</div>
						</div>
                        <div class="mr-breadcrumb">
                            <div class="row">
                                <div class="col-lg-12">
                                    <ul class="links">
                                        <li>
                                            <a href="{{ route('admin.dashboard') }}">{{ __("Dashboard") }} </a>
                                        </li>
                                        <li><a href="javascript:;">{{ __('Vendor Verifications') }}</a></li>
                                        <li>
                                            <a href="{{ route('admin-vr-index','all') }}">{{ __("All Verifications") }}</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
						<div class="product-area">
							<div class="row">
								<div class="col-lg-12">
									<div class="heading-area">
									</div>
									<div class="mr-table allproduct">
										@include('alerts.admin.form-success')
										<div class="table-responsive">
												<table id="geniustable" class="table table-hover dt-responsive" cellspacing="0" width="100%">
													<thead>
														<tr>
		                                                  <th width="24%">{{ __("Vendor Name") }}</th>
		                                                  <th width="22%">{{ __("Vendor Email") }}</th>
		                                                  <th width="22%">{{ __("Descriptions") }}</th>
		                                                  <th width="22%">{{ __("Status") }}</th>
		                                                  <th width="10%">{{ __("Options") }}</th>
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
											<button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __("Close") }}</button>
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
		<h4 class="modal-title d-inline-block">{{ __("Confirm Delete") }}</h4>
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
			</button>
	</div>

      <!-- Modal body -->
      <div class="modal-body">
            <p class="text-center">{{__("You are about to delete this Verification.")}}</p>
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


{{-- GALLERY MODAL --}}

<div class="modal fade" id="setgallery" tabindex="-1" role="dialog" aria-labelledby="setgallery" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content attachments">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalCenterTitle">{{ __('Attachments') }}</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
				</button>
			</div>
			<div class="modal-body">

					<div class="top-area">
							<div class="row">
								<div class="col-sm-12 d-inline-block">

										<h5> {{__('Details')}}: <small id="detail"></small></h5>
								</div>

							</div>
						</div>

				<div class="gallery-images">
					<div class="selected-image">
						<div class="row">


						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">


								<div class="left-button">
									<a id="verify-btn"  href="javascript:;"  class="btn btn-success f-btn" > <i class="fas fa-check"></i> {{ __("Verify") }}</a>
								</div>
								<div class="right-button">
									<a id="decline-btn" href="javascript:;"  class="btn btn-danger f-btn" > <i class="fas fa-times"></i> {{ __("Decline") }}</a>
								</div>


			</div>

			</div>
		</div>
	</div>


{{-- GALLERY MODAL ENDS --}}


@endsection

@section('scripts')

{{-- DATA TABLE --}}

    <script type="text/javascript">

	jQuery(document).ready(function($){
		"use strict";

		var table = $('#geniustable').DataTable({
			   ordering: false,
               processing: true,
            stateSave: true,

            serverSide: true,
               ajax: '{{ route('admin-vr-datatables','all') }}',
               columns: [
                        { data: 'name', name: 'name' },
                        { data: 'email', name: 'email' },
                        { data: 'text', name: 'text' },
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

			$('.new-select').niceSelect();

			$('select[name="geniustable_length"]').niceSelect();
			$('.nice-select.custom-select-sm.form-control.form-control-sm').click(function () {

				$(this).attr('id', function(_, id) {
					return id === 'open' ? '' : 'open';
				});

			});

			$(document).on("mousedown", function(event) {
				if( !$(event.target).is(".nice-select.custom-select-sm.form-control.form-control-sm#open") && !$(event.target).is(".nice-select.custom-select-sm.form-control.form-control-sm#open span.current") && !$(event.target).is(".nice-select.custom-select-sm.form-control.form-control-sm#open ul.list") && !$(event.target).is(".nice-select.custom-select-sm.form-control.form-control-sm#open ul.list li")) {
					$('.nice-select.custom-select-sm.form-control.form-control-sm#open').click()
				}
			});


			  // Droplinks Start
			  $(document).on('change','.new-select',function () {

					var link = $(this).val();
					var data = $(this).find(':selected').attr('data-val');
					if(data == 0)
					{
					$(this).next(".nice-select.process.new-select").removeClass("drop-success").addClass("drop-danger");
					}
					else{
					$(this).next(".nice-select.process.new-select").removeClass("drop-danger").addClass("drop-success");
					}
					$.get(link);
					$.notify("Status Updated Successfully.","success");
				});

});

    </script>

{{-- DATA TABLE --}}


<script type="text/javascript">

	// Gallery Section Update


	jQuery(document).ready(function($){
		$(".vendor-verifications .table-responsive .btn-area").find(".col-sm-4").removeClass("col-sm-4");
		"use strict";

		$(document).on("click", ".set-gallery" , function(){
		console.log(456);

			var pid = $(this).find('input[type=hidden]').val();
			$('#pid').val(pid);
			$('.selected-image .row').html('');
				$.ajax({
						type: "GET",
						url:"{{ route('admin-vr-show') }}",
						data:{id:pid},
						success:function(data){
							$('#detail').html(data[2]);
							$('#verify-btn').attr('href',data[3]);
							$('#decline-btn').attr('href',data[4]);
							if(data[0] == 0)
							{
								$('.selected-image .row').addClass('justify-content-center');

							}
						  	else {
								$('.selected-image .row').removeClass('justify-content-center');
								$('.selected-image .row h3').remove();
								var arr = $.map(data[1], function(el) { return el });
								setTimeout(() => {

									for(var k in arr)
									{
										let find_file=$(arr[k]).slice(1).prevObject.selector.split('.')[$(arr[k]).slice(1).prevObject.selector.split('.').length - 1];

										if (find_file == "jpeg" || find_file == "jpg" || find_file == "png" || find_file == "svg") {
											$('.selected-image .row').append('<div class="col-sm-6">'+
                                                '<a class="img-popup" download href="'+'{{asset('assets/images/attachments').'/'}}'+arr[k]+'">'+
                                                '<div class="img gallery-img">'+

                                                '<img  src="'+'{{asset('assets/images/attachments').'/'}}'+arr[k]+'" alt="gallery image">'+

                                                '</div>'+
                                                '<p class="attachments-file-name">'+arr[k]+'</p>'+
                                                '</a>'+
                                                '</div>'
											);
											// $('.img-popup').magnificPopup({
											// 	type: 'image'
											// });
										}else{
											$('.selected-image .row').append('<div class="col-sm-6">'+
											        '<a style="height: 35px; class="" download href="'+'{{asset('assets/files/verifi_file').'/'}}'+arr[k]+'">'+
											        '<div class="img gallery-img file-icon-wrapper">' +
													   '<img src="/assets/images/verification/file_download_icon.svg" alt="File icon" class="file-icon">'+
													'</div>' +
														'<p class="attachments-file-name" >'+arr[k]+'</p>'+
													'</a>'+

												'</div>'
											);
										}
									}
								}, "1000")
						   	}
						 	$(document).off('focusin');
						}


				});
		});


	$('.f-btn').on('click',function(e){
		e.preventDefault();
		$.ajax({
		   type:"GET",
		   url:$(this).attr('href'),
		   success:function(data)
		   {

			if(admin_loader == 1)
			  {
				$('.submit-loader').hide();
			  }

				$('#setgallery').modal('toggle');
				$('.alert-danger').hide();
				$('.alert-success').show();
				$('.alert-success p').html(data[0]);
				$('#geniustable').DataTable().ajax.reload();
		   }
		  });
	});

	// Gallery Section Update Ends

});

	</script>

@endsection
