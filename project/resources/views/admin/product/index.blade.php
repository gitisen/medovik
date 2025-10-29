@extends('layouts.admin')

@section('content')
					<input type="hidden" id="headerdata" value="{{ __("PRODUCT") }}">
					<div class="content-area all-products">
						<div class="mr-breadcrumb">
							<div class="row">
								<div class="col-lg-12">
										<h4 class="heading">{{ __("Products") }}</h4>
										<ul class="links">
											<li>
												<a href="{{ route('admin.dashboard') }}">{{ __("Dashboard") }} </a>
											</li>
											<li>
												<a href="javascript:;">{{ __("Products") }} </a>
											</li>
											<li>
												<a href="{{ route('admin-prod-index') }}">{{ __("All Products") }}</a>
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
									                        <th width="25%">{{ __("Product Name") }}</th>
									                        <th width="25%">{{ __("Price") }}</th>
									                        <th width="25%">{{ __("Status") }}</th>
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



{{-- HIGHLIGHT MODAL --}}

										<div class="modal fade" id="modal2" tabindex="-1" role="dialog" aria-labelledby="modal2" aria-hidden="true">


										<div class="modal-dialog highlight" role="document">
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
											<div class="modal-footer d-none">
											<button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __("Close") }}</button>
											</div>
										</div>
										</div>
</div>

{{-- HIGHLIGHT ENDS --}}

{{-- CATALOG MODAL --}}

<div class="modal fade" id="catalog-modal" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

	<div class="modal-header d-block text-center">
		<h4 class="modal-title d-inline-block">{{ __("Update Status") }}</h4>
			<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">&times;</span>
			</button>
	</div>

      <!-- Modal body -->
      <div class="modal-body">
            <p class="text-center">{{ __("You are about to change the status of this Product.") }}</p>
            <p class="text-center">{{ __("Do you want to proceed?") }}</p>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer justify-content-center">
            <button type="button" class="btn btn-default" data-dismiss="modal">{{ __("Cancel") }}</button>
            <a class="btn btn-success btn-ok">{{ __("Proceed") }}</a>
      </div>

    </div>
  </div>
</div>

{{-- CATALOG MODAL ENDS --}}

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
            <p class="text-center">{{ __("You are about to delete this Product.") }}</p>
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

{{-- GALLERY MODAL --}}

		<div class="modal fade" id="setgallery" tabindex="-1" role="dialog" aria-labelledby="setgallery" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
				<div class="modal-content set-gallery-part">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalCenterTitle">{{ __("Image Gallery") }}</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
					</button>
				</div>
				<div class="modal-body">
					<div class="top-area">
						<div class="row justify-content-center gallery-buttons-wrapper">
							<div class="">
								<div class="upload-img-btn">
									<form  method="POST" enctype="multipart/form-data" id="form-gallery">
										@csrf
									<input type="hidden" id="pid" name="product_id" value="">
									<input type="file" name="gallery[]" class="hidden" id="uploadgallery" accept="image/*" multiple>
											<label for="image-upload" id="prod_gallery"><img src="/assets/images/orders/plus_sign.svg" alt="Plus icon" class="plus-sign-icon">{{ __("Upload File") }}</label>
									</form>
								</div>
							</div>
							<div class="">
								<a href="javascript:;" class="upload-done" data-dismiss="modal"> <i class="fas fa-check"></i> {{ __("Done") }}</a>
							</div>
							<div class="col-sm-12 text-center">( <small>{{ __("You can upload multiple Images.") }}</small> )</div>
						</div>
					</div>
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

{{-- DATA TABLE --}}

    <script type="text/javascript">

(function($) {
		"use strict";

		var table = $('#geniustable').DataTable({
			   ordering: false,
               processing: true,
               serverSide: true,
            stateSave: true,

            ajax: '{{ route('admin-prod-datatables') }}?type=all',
               columns: [
                        { data: 'name', name: 'name' },
                        { data: 'price', name: 'price' },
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

    //   	$(function() {
    //     $(".btn-area").append('<div class="table-contents">'+
    //     	'<a class="add-btn" href="{{route('admin-prod-create')}}" id="add-data">'+
    //       '<img src="/assets/images/orders/plus_sign.svg" alt="Plus icon" class="plus-sign-icon"> <span class="remove-mobile">{{ __("Add Product") }}<span>'+
    //       '</a>'+
    //       '</div>');
    //   });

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
})

// $(document).on('change','.select_change_all_product',function(){
//  var option_text =$($(this).children()).filter(':selected').text();
//  if (option_text === 'Activated') {
//   if ($($(this)[0]).hasClass('drop-danger')) {
//    $($(this)[0]).removeClass('drop-danger');
//    $($(this)[0]).addClass('drop-success');
//   }else{
//    $($(this)[0]).removeClass('drop-success');
//    $($(this)[0]).addClass('drop-danger');
//   }
// } else {
//   if ($($(this)[0]).hasClass('drop-danger')) {
//     $($(this)[0]).removeClass('drop-danger');
//     $($(this)[0]).addClass('drop-success');
//   }else{
//     $($(this)[0]).removeClass('drop-success');
//     $($(this)[0]).addClass('drop-danger');
//   }
//  }
// });

$(document).on('click','.open_action_cont', function () {
	$(this).siblings(".action_cont").toggleClass("toggled");
	// $(this).siblings(".action_cont").slideToggle(1000);
 if ($(this).siblings('.action_cont').hasClass('d-none')) {
   $(this).siblings('.action_cont').removeClass('d-none');
 }else{
 $(this).siblings('.action_cont').addClass('d-none');
 }
});

$(document).on("mousedown", function(event) {

	if($(".action_cont").hasClass("toggled") && !$(event.target).is($(".action_cont.toggled").siblings(".open_action_cont")) && !$(event.target).is($(".action_cont.toggled")) && !$(event.target).is($(".action_cont.toggled a")) && !$(event.target).is($(".action_cont.toggled a i"))) {
		$(".action_cont.toggled").siblings(".open_action_cont").click();
	}
})

</script>

{{-- DATA TABLE ENDS--}}

{{-- Gallery Section Update--}}

<script type="text/javascript">

	jQuery(document).ready(function($){
		"use strict";

    $(document).on("click", ".set-gallery" , function(){
        var pid = $(this).find('input[type=hidden]').val();
        $('#pid').val(pid);
        $('.selected-image .row').html('');
            $.ajax({
                    type: "GET",
                    url:"{{ route('admin-gallery-show') }}",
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
        				$('.selected-image .row').append('<div class="col-12 col-lg-6 col-md-6">'+
                                        '<div class="img gallery-img">'+
                                            '<span class="remove-img"><i class="fas fa-times"></i>'+
                                            '<input type="hidden" value="'+arr[k]['id']+'">'+
                                            '</span>'+
                                            '<a class="img-popup" href="'+'{{asset('assets/images/galleries').'/'}}'+arr[k]['photo']+'" target="_blank">'+
                                            '<img src="'+'{{asset('assets/images/galleries').'/'}}'+arr[k]['photo']+'" alt="gallery image">'+
                                            '</a>'+
                                        '</div>'+
                                  	'</div>');
									  $('.img-popup').magnificPopup({
												type: 'image'
											});
                          }
                       }

                    }
                  });
      });


  $(document).on('click', '.remove-img' ,function() {
    var id = $(this).find('input[type=hidden]').val();
    $(this).parent().parent().remove();
	    $.ajax({
	        type: "GET",
	        url:"{{ route('admin-gallery-delete') }}",
	        data:{id:id}
	    });
  });

  $(document).on('click', '#prod_gallery' ,function() {
    $('#uploadgallery').click();
  });


  $("#uploadgallery").change(function(){
    $("#form-gallery").submit();
  });

  $(document).on('submit', '#form-gallery' ,function() {
		  $.ajax({
		   url:"{{ route('admin-gallery-store') }}",
		   method:"POST",
		   data:new FormData(this),
		   dataType:'JSON',
		   contentType: false,
		   cache: false,
		   processData: false,
		   success:function(data)
		   {
		    if(data != 0)
		    {
	                    $('.selected-image .row').removeClass('justify-content-center');
	      				$('.selected-image .row h3').remove();
		        var arr = $.map(data, function(el) {
		        return el });
		        for(var k in arr)
		           {
        				$('.selected-image .row').append('<div class="col-sm-6">'+
                                        '<div class="img gallery-img">'+
                                            '<span class="remove-img"><i class="fas fa-times"></i>'+
                                            '<input type="hidden" value="'+arr[k]['id']+'">'+
                                            '</span>'+
                                            '<a href="'+'{{asset('assets/images/galleries').'/'}}'+arr[k]['photo']+'" target="_blank">'+
                                            '<img src="'+'{{asset('assets/images/galleries').'/'}}'+arr[k]['photo']+'" alt="gallery image">'+
                                            '</a>'+
                                        '</div>'+
                                  	'</div>');
		            }
		    }

		    }

		  });
		  return false;

});

 });

</script>

{{-- Gallery Section Update Ends--}}


@endsection
