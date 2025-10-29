@extends('layouts.admin') 

@section('content')  

					<div class="content-area subscribers">
						<div class="mr-breadcrumb">
							<div class="row">
								<div class="col-lg-12">
										<h4 class="heading">{{ __("Subscribers") }}</h4>
										<ul class="links">
											<li>
												<a href="{{ route('admin.dashboard') }}">{{ __("Dashboard") }} </a>
											</li>
											<li>
												<a href="{{ route('admin-subs-index') }}">{{ __("Subscribers") }}</a>
											</li>
										</ul>
								</div>
							</div>
						</div>
						<div class="product-area">
							<div class="row">
								<div class="col-lg-12">
									<div class="mr-table allproduct">
                        @include('alerts.admin.form-both')  
										<div class="table-responsive">
												<table id="geniustable" class="table table-hover dt-responsive" cellspacing="0" width="100%">
													<thead>
														<tr>
									                        <th width="33%">{{ __("#Sl") }}</th>
									                        <th width="67%">{{ __("Email") }}</th>
														</tr>
													</thead>
												</table>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>



@endsection    



@section('scripts')

    <script type="text/javascript">

(function($) {
		"use strict";

		$('#geniustable').DataTable({
			   ordering: false,
               processing: true,
               serverSide: true,
               ajax: '{{ route('admin-subs-datatables') }}',
               columns: [
                        { data: 'id', name: 'id' },
                        { data: 'email', name: 'email' }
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
                }
            });								
					
      	$(function() {
        $(".btn-area").append('<div class="table-contents">'+
        	'<a class="add-btn" href="{{route('admin-subs-download')}}">'+
          '<i class="fa fa-download"></i> <span class="remove-mobile">{{ __("Download") }}</span>'+
          '</a>'+
          '</div>');
      });	

})(jQuery);

    </script>
@endsection   