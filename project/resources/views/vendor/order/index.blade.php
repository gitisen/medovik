@extends('layouts.vendor')

@section('content')

                    <div class="content-area all-orders vendor">
                        <div class="mr-breadcrumb">
                            <div class="row">
                                <div class="col-lg-12">
                                        <h4 class="heading">{{ __('All Orders') }}</h4>
                                        <ul class="links">
                                            <li>
                                                <a href="{{ route('vendor.dashboard') }}">{{ __('Dashboard') }} </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('vendor-order-index') }}">{{ __('Orders') }}</a>
                                            </li>
                                            <li>
                                                <a href="{{ route('vendor-order-index') }}">{{ __('All Orders') }}</a>
                                            </li>

                                        </ul>
                                </div>
                            </div>
                        </div>
                        <div class="product-area">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="mr-table allproduct">
                                        @include('alerts.form-success')

                                        <div class="table-responsive">
                                        <div class="gocover" style="background: url({{asset('assets/images/'.$gs->admin_loader)}}) no-repeat scroll center center rgba(45, 45, 45, 0.5);"></div>
                                                <table id="geniustable" class="table table-hover dt-responsive vendor-cencel-modal-sibling" cellspacing="0" width="100%">
                                                    <thead>
                                                        <tr>
                                                            <th>{{ __('Order Number') }}</th>
                                                            <th>{{ __('Total Product') }}</th>
                                                            <th>{{ __('Total Cost') }}</th>
                                                            <th>{{ __('Payment Status') }}</th>
                                                            <th>{{ __('Actions') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                    </tbody>

                                                </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
@foreach($orders as $data)
    <div class="modal fade" id="exampleModal{{$data->order_number}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content reason-content reason-cancel">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">{{__('Reason for cancelation')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M20 20L4 4" stroke="#752914" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M20 4L4 20" stroke="#752914" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        </span>
                    </button>
                </div>
                <div class="modal-body">
                    <p class="reason-content-text">{{$data->declined_message}}</p>
                    </div>
                <div class="modal-footer">
                    <button type="button" class="btn reason-close-button" data-dismiss="modal">{{__('Close')}}</button>
                </div>
            </div>
        </div>
    </div>
    <div class="vendor-cencel-modal modal" id="vendorform{{$data->order_number}}" tabindex="-1" role="dialog" aria-labelledby="vendorformLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">{{__('Reason for cancelation')}}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
                    </button>
                </div>
                <form method="POST" action="{{route('vendor-order-status-decline')}}">
                    @csrf
                    <div class="modal-body">
                        <div class="container-fluid p-0">
                            <div class="">
                                <div class="col-md-12">
                                    <div class="contact-form">
                                        <input name="message" class="form-control" type="text">
                                        <input name="slug" value="{{$data->order_number}}" class="form-control" type="hidden">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn">{{__('Save changes')}}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
{{-- ORDER MODAL --}}

<div class="modal fade" id="vendor-status" tabindex="-1" role="dialog" aria-labelledby="modal1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
    <div class="submit-loader">
        <img  src="{{asset('assets/images/'.$gs->admin_loader)}}" alt="">
    </div>
    <div class="modal-header d-block text-center">
        <h4 class="modal-title d-inline-block">{{ __('Update Status') }}</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>

      <!-- Modal body -->
      <div class="modal-body">
        <p class="text-center">{{ __("You are about to update the order's Status.") }}</p>
        <p class="text-center">{{ __('Do you want to proceed?') }}</p>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer justify-content-center">
            <button type="button" class="btn btn-default" data-dismiss="modal">{{ __('Cancel') }}</button>
            <a class="btn btn-success btn-ok order-btn">{{ __('Proceed') }}</a>
      </div>

    </div>
  </div>
</div>

{{-- ORDER MODAL ENDS --}}

@endsection

@section('scripts')

{{-- DATA TABLE --}}

    <script type="text/javascript">


(function($) {
		"use strict";

$(document).on('change','.vendor-btn',function(){
    $('#vendor-status').modal('show');
    $('#vendor-status').find('.btn-ok').attr('href', $(this).val());

});

           var table = $('#geniustable').DataTable({
               ordering: false,
               processing: true,
               serverSide: true,
               stateSave: true,
               ajax: '{{ route('vendor-order-datatables') }}',
               columns: [
                        { data: 'order_number', name: 'order_number' },
                        { data: 'totalQty'},
                        { data: 'pay_amount'},
                        { data: 'payment_status', name: 'payment_status' },
                        { data: 'action', name: 'action' }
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




})(jQuery);


// $(document).ready(function () {
//     $('select[name="geniustable_length"]').select2();
// });



$(document).on('click', '.confirm' ,function() {

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        url:"{{ route('vendor-order-status-confirm') }}",
        method:"POST",
        data:{
            order_id: $(this).attr("data-order-number")
        },

        success:function(data)
        {
            if(!$('#geniustable ~ #ajax-modal').length) {
            $('#geniustable').parent().append(data);
           }


        }



    });



    // console.log($('#confirm-ajax').parents("#geniustable").parent().html());



    // if($(this).parents("#geniustable").siblings('#geniustable ~ #ajax-modal').css("display", "none")) {
            //         $(this).parent().parent().parent().parent().siblings('#geniustable ~ #ajax-modal').css("display", "block");
            //     }
});

$(document).on('click', '.close' ,function() {
    console.log($(this).parents('.modal'));
    // $(this).parents('.modal').modal("hide");

    if($(this).parents('#geniustable ~ #ajax-modal').css("display", "block")){
        $(this).parents('#geniustable ~ #ajax-modal').css("display", "none");
    }
});





</script>

{{-- DATA TABLE --}}

@endsection
