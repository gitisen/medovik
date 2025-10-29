<div class="modal  show" id="ajax-modal" tabindex="-1" style="display: block; " role="dialog" aria-labelledby="modal1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header d-block text-center">
                <button id="close-modal" type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title">{!! $message !!}</h4>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                @if($user_declined)
                    <a class="btn btn-success product-btn" href="{{route('vendor-order-status', ["id1" => $order_number, "status" => "processing"])}}">{{__("Confirm")}}</a>
                    <a   href="{{route('vendor-order-show',$order_number)}}" class="btn btn-warning product-btn"><i class="fa fa-eye"></i>  {{__("Details")}} </a>
                @endif
            </div>
            <!-- Modal footer -->
        </div>
    </div>
</div>
