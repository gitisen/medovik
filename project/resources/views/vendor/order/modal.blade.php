<div class="modal  show" id="ajax-modal" tabindex="-1" style="display: block; " role="dialog" aria-labelledby="modal1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header d-block text-center vendor-modal-header">
                <button id="close-modal" type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
                </button>
                <h4 class="modal-title modal-title-confirm">{!! $message !!}</h4>
            </div>

            <!-- Modal body -->
            <div class="modal-body vendor-modal-body">
                @if($user_declined)
                    <a class="btn btn-vendor product-btn" href="{{route('vendor-order-status', ["id1" => $order_number, "status" => "processing"])}}">{{__("Confirm")}}</a>
                    <a   href="{{route('vendor-order-show',$order_number)}}" class="btn product-btn vendor-modal-details"><i class="fa fa-eye"></i>  {{__("Details")}} </a>
                @endif
            </div>
            <!-- Modal footer -->
        </div>
    </div>
</div>
