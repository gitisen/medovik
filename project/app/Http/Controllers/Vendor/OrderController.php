<?php

namespace App\Http\Controllers\Vendor;

use Carbon\Carbon;
use App\{Helpers\StatusHelper, Http\Controllers\TestController, Models\Order, Models\VendorOrder};
use Illuminate\Http\Request;
use Datatables;
use App\Models\Currency;
use YooKassa\Client;
use Illuminate\Support\Facades\Mail;

class OrderController extends VendorBaseController
{

    //*** JSON Request
    public function datatables()
    {
        $user = $this->user;

        $datas = Order::with(array('vendororders' => function($query) use ($user) {
            $query->where('user_id', $user->id);
        }))->orderBy('created_at','desc')->get()->reject(function($item) use ($user){
            if($item->vendororders()->where('user_id','=',$user->id)->count() == 0){
                return true;
            }
            return false;
          });


         //--- Integrating This Collection Into Datatables
         return Datatables::of($datas)
                            ->editColumn('totalQty', function(Order $data) {
                                return $data->vendororders()->where('user_id','=',$this->user->id)->sum('qty');
                            })
                            ->editColumn('pay_amount', function (Order $data) {
                                $iconrub = Currency::where('is_default','=',1)->first();
                                return number_format($data->pay_amount, 0, '', '').' '.$iconrub->sign;
                                // return \PriceHelper::showOrderCurrencyPrice(($data->vendororders()->where('user_id','=',$this->user->id)->sum('price') * $data->currency_value),$data->currency_sign);
                            })
                            ->editColumn('payment_status', function(Order $data) {
                                return __($data->payment_status);
                            })
                            ->addColumn('action', function(Order $data)  {

                                $user = $this->user;
                                $passive_red = '';
                                $passive_green = '';

                                if ($data->created_at > Carbon::now(config('app.timezone_now'))->addMinutes(- $user->cancel_time))
                                {
                                    $passive_red = 'style="pointer-events: none;background: #FF8080;";';
                                    $passive_green = 'style="pointer-events: none;background: #85DDB7;"';
                                }

                                $html = '';
                                switch ($data->status){
                                    case 'on delivery';

                                    if ($data->shipping == 'shipto'){
                                        $delivery = __('On Delivery');
                                    }else{
                                        $delivery = __('Ready for pick up');
                                    }
                                        $html = '
                                   <div class="">
                                                <a   href="'.route("vendor-order-show",$data->order_number).'" class="btn btn-custom-orang product-btn"><i class="fa fa-eye"></i>  '.__("Details").' </a>
                                                <a style="pointer-events: none;padding: 6px 22px;" href="#" class="btn btn-secondary product-btn custom-seconday-btn order-accepted">  '.$delivery.' </a>
                                </div>';
                                        break;


                                    case 'declined';
                                        $html = '
                                   <div class="actons">
                                <a   href="'.route("vendor-order-show",$data->order_number).'" class="btn btn-custom-orang product-btn"><i class="fa fa-eye"></i>  '.__("Details").' </a>
                                <button type="button" class="btn btn-secondary custom-seconday-btn" data-toggle="modal" data-target="#exampleModal'.$data->order_number.'">
                                             '.__("Order Canceled").'
                                </button>
                                ';
                                    break;
                                    case 'completed';
                                        $html = '
                                   <div class="actons">
                                <a   href="'.route("vendor-order-show",$data->order_number).'" class="btn btn-custom-orang product-btn"><i class="fa fa-eye"></i>  '.__("Details").' </a>
                                <a style="pointer-events: none;padding: 6px 22px;" href="#" class="btn btn-secondary product-btn custom-seconday-btn order-accepted">  '.__("Order Completed").' </a>
                                </div>';
                                        break;
                                    case 'user_declined';

                                        $html = '
                                   <div class="">
                                <a   href="'.route("vendor-order-show",$data->order_number).'" class="btn btn-custom-orang product-btn"><i class="fa fa-eye"></i>  '.__("Details").' </a>
                      <button type="button" class="btn btn-secondary custom-seconday-btn" data-toggle="modal" data-target="#exampleModal'.$data->order_number.'">'.__("Canceled By User").'</button>
                        <!-- Modal -->
                        <div class="modal fade" id="exampleModal'.$data->order_number.'" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content reason-content qqqqqqqqqqqqq">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Prichina otmeni</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
                                </button>
                            </div>
                            <div class="modal-body">
                                '.'<p class="reason-content-text">'.$data->declined_message.'</p>'.
                            '</div>
                            <div class="modal-footer">
                                <button type="button" class="btn reason-close-button" data-dismiss="modal">Ok</button>
                            </div>
                            </div>
                        </div>
                        </div>';
                                break;
                            case 'processing';
                                $html = '
                            <div class="">
                        <a   href="'.route("vendor-order-show",$data->order_number).'" class="btn btn-custom-orang product-btn"><i class="fa fa-eye"></i>  '.__("Details").' </a>
                        <a style="pointer-events: none;padding: 6px 22px;" href="#" class="btn btn-secondary product-btn custom-seconday-btn order-accepted">  '.__("Order Accepted").' </a>
                        </div>';
                                break;
                            default:

                                if ($data->created_at != $data->updated_at){
                                    $html = '
                            <div >
                        <a   href="'.route("vendor-order-show",$data->order_number).'" class="btn btn-custom-orang product-btn"><i class="fa fa-eye"></i>  '.__("Details").' </a>



                        <button data-toggle="modal" data-target="#exampleModalCenter" href="javascript:;" data-order-number="'.$data->order_number.'" id="confirm-ajax"  '. $passive_green.'  class="btn btn-success product-btn confirm"> '.__("Confirm").' </button>




                        <a id="product_btn_cancel" data-toggle="modal" data-target="#vendorform'.$data->order_number.'" href="javascript:;" '. $passive_red.' class="btn btn-danger product-btn cancel">  '.__("Cancel").' </a>
                        </div>';
                                    }else{
                                        $html = '
                                        <div>
                                            <a   href="'.route("vendor-order-show",$data->order_number).'" class="btn btn-custom-orang product-btn"><i class="fa fa-eye"></i>  '.__("Details").' </a>

                                            <a class="btn btn-success product-btn confirm" '. $passive_green.'  href="'.route('vendor-order-status', ["id1" => $data->order_number, "status" => "processing"]).'">'.__("Confirm").'</a>

                                            <a data-toggle="modal" data-target="#vendorform'.$data->order_number.'" href="javascript:;" '. $passive_red.' class="btn btn-danger product-btn cancel">  '.__("Cancel").' </a>
                                        </div>
                                        <div class="modal" id="vendorform'.$data->order_number.'" tabindex="-1" role="dialog" aria-labelledby="vendorformLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title">'.__('Reason for cancelation').'</h4>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true"><img src="/assets/images/categories/close_icon.svg" alt="Close icon" class="close-icon"></span>
                                                            </button>
                                                    </div>
                                                    <form method="POST" action="'.route('vendor-order-status-decline').'">
                                                    '. csrf_field() . '
                                                        <div class="modal-body">
                                                            <div class="container-fluid p-0">
                                                                <div class="row">
                                                                    <div class="col-md-12">
                                                                        <div class="contact-form">
                                                                            <input name="message" class="form-control" type="text">
                                                                            <input name="slug" value="'.$data->order_number.'" class="form-control" type="hidden">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary">'.__('Save changes').'</button>
                                                            </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>';
                                    }
                                }
                                return $html;
                            })
                            ->rawColumns(['id','action'])
                            ->toJson(); //--- Returning Json Data To Client Side

    }

    public function index(){
        $user = $this->user;
        $datas = Order::with(array('vendororders' => function($query) use ($user) {
            $query->where('user_id', $user->id);
        }))->orderBy('created_at','desc')->get()->reject(function($item) use ($user){
            if($item->vendororders()->where('user_id','=',$user->id)->count() == 0){
                return true;
            }
            return false;
        });
        return view('vendor.order.index')->with('orders', $datas);
    }


    public function show($slug)
    {
        $user = $this->user;
        $order = Order::where('order_number','=',$slug)->first();
        $cart = json_decode($order->cart, true);

        if ($cart['items']){
            foreach ($cart['items'] as $key => $item) {
                if (isset($item['date']))
                    $cart_items_group_by_date[$item['date']][$key] = $item;
            }
        }else{
            $cart_items_group_by_date = [];
        }

        ksort($cart_items_group_by_date, SORT_NUMERIC);
        return view('vendor.order.details',compact('user','order','cart', 'cart_items_group_by_date'));
    }

    public function license(Request $request, $slug)
    {
        $order = Order::where('order_number','=',$slug)->first();
        $cart = json_decode($order->cart, true);
        $cart['items'][$request->license_key]['license'] = $request->license;
        $new_cart = json_encode($cart);
        $order->cart = $new_cart;
        $order->update();
        $msg = __('Successfully Changed The License Key.');
        return redirect()->back()->with('license',$msg);
    }

    public function invoice($slug)
    {
        $user = $this->user;
        $order = Order::where('order_number','=',$slug)->first();
        $cart = json_decode($order->cart, true);;
        return view('vendor.order.invoice',compact('user','order','cart'));
    }

    public function printpage($slug)
    {
        $user = $this->user;
        $order = Order::where('order_number','=',$slug)->first();
        $cart = json_decode($order->cart, true);;
        return view('vendor.order.print',compact('user','order','cart'));
    }

    public function status($slug,$status)
    {

        $mainorder = Order::where('order_number','=',$slug)->first();
        if ($mainorder->status == "completed"){
            return redirect()->back()->with('success',__('This Order is Already Completed'));
        }
        // elseif (!in_array($mainorder->status, ['pending','processing','on delivery'])){
        // }
        // elseif (!in_array($mainorder->status, ['pending','processing','on delivery'])){
        //     //TODO
        //     abort(404);
        // }else{
        //     $user = $this->user;
        //     VendorOrder::where('order_number','=',$slug)->where('user_id','=',$user->id)->update(['status' => $status]);
        //     Order::where('order_number','=',$slug)->update(['status' => $status]);
        //     return redirect()->route('vendor-order-index')->with('success',__('Order Status Updated Successfully'));
        // }

        if ($mainorder->status == "pending" && $status == "processing"){
            $user = $this->user;
            VendorOrder::where('order_number','=',$slug)->where('user_id','=',$user->id)->update(['status' => $status]);
            $mainorder->update(['status' => $status]);
            StatusHelper::changeItemSstatusFromOrderStatus([$mainorder]);

            $datas = Order::with(array('vendororders' => function($query) use ($user) {
                $query->where('user_id', $user->id);
            }))->orderBy('created_at','desc')->get()->reject(function($item) use ($user){
                if($item->vendororders()->where('user_id','=',$user->id)->count() == 0){
                    return true;
                }
                return false;
            });

            // Capture payment
            try {
                $client = new Client();
                $client->setAuth(config('services.yookassa.shop_id'), config('services.yookassa.secret_key'));
                $response = $client->capturePayment(
                    array(
                        'amount' => array(
                            'value' => $mainorder->pay_amount,
                            'currency' => 'RUB',
                        ),
                    ),
                    $mainorder->pay_id,
                    uniqid('', true)
                );
                if ($response->getStatus() == 'succeeded') {
                    $mainorder->update(['payment_status' => 'Confirmed']);
                }
            } catch (\Exception $e) {
                return redirect()->route('vendor-order-index')->with('unsuccess',__('Произашла ошибка при списовании средств.'))->with('orders', $datas);
            }

            try {
                $customer_email = $mainorder->customer->email;
                $mail_data = array(
                    'text'=>'Your order status changed'
                );
                Mail::send('mails.order-status-change', $mail_data, function($message) use ($customer_email) {
                    $message->to($customer_email,'Medovik')->subject('test');
                });
            } catch (\Exception $e) {
                // dd($e->getMessage());
            }

            return redirect()->route('vendor-order-index')->with('success',__('Order Status Updated Successfully'))->with('orders', $datas);
        }
    }

    public function statusDecline(Request $request)
    {
//        dd($request->all());
        $mainorder = Order::where('order_number','=',$request->slug)->first();
        if ($mainorder->status == "completed"){
            return redirect()->route('vendor-order-index')->with('success',__('Order Already Completed'));
        }elseif (!in_array($mainorder->status, ['pending','processing','on delivery'])){
            return redirect()->route('vendor-order-index')->with('success',__('Order Already Deleted'));
        }else{
            $user = $this->user;
            VendorOrder::where('order_number','=',$request->slug)->where('user_id','=',$user->id)->update(['status' => 'declined']);
            //TODO
            Order::where('order_number','=',$request->slug)
                ->update([
                    'status' => 'declined',
                    'declined_message'=> $request->message
            ]);
            $cart = json_decode($mainorder->cart, true);
            $new_items = [];
            if (isset($cart['items'])){

                foreach ($cart['items'] as $key => $item)
                {
                        $item['status'] = 'declined';
                    $new_items[$key] = $item;

                }
                $cart['items'] = $new_items;
                $mainorder->cart = json_encode($cart);
                $mainorder->update();
            }

            // Cancel payment
            try {
                $client = new Client();
                $client->setAuth(config('services.yookassa.shop_id'), config('services.yookassa.secret_key'));
                $response = $client->cancelPayment($mainorder->pay_id, uniqid('', true));
                $mainorder->payment_status = 'Canceled';
                $mainorder->update();
            } catch (\Exception $e) {
                return redirect()->route('vendor-order-index')->with('unsuccess',__('Произашла ошибка при отмене платежа.'));
            }

            return redirect()->route('vendor-order-index')->with('success',__('Order Status Updated Successfully'));
        }
    }

    public function cancel($slug)
    {
        $user = $this->user;
        $order = Order::where('order_number','=',$slug)->first();
    }

    public function order_items_status_update(Request $request)
    {
//        dd($request->all());
        $order = Order::find($request->order_id);

//        if (($this->user->id != $order->vendor->id) || $order->status == 'pending'){
//            return false;
//        }

        $order = Order::find($request->order_id);
        $cart = json_decode($order->cart, true);

        if ($order && $cart['items'][$request->item_id]['status'] != 'pending' && $cart['items'][$request->item_id]['status'] != 'declined' && $cart['items'][$request->item_id]['status'] != 'user_declined' && $cart['items'][$request->item_id]['status'] != 'completed' ){
            $cart['items'][$request->item_id]['status'] = $request->status;

            $order->cart = json_encode($cart);
            $order->update();
            $c = new \App\Http\Controllers\User\UserController();
            $c->changeOrdersStatusByItemStatuses([$order]);

            return response()->json(['order_item_status_update' => true]);
        }

        return false;


//        $method = new \App\Http\Controllers\Admin\OrderController();
//        return $method->order_items_status_update($request);
    }

    public function order_status_confirm(Request $request)
    {
        $user = $this->user;
        $order = Order::where('order_number',$request->order_id)->first();
        // dd($order);
        if(!is_null($order->vendor)){
            if ($this->user->id != $order->vendor->id){ // alik order->vendor null a
                return false;
            }
        }


        if ($order->status == 'user_declined')
        {
            return view('vendor.order.modal', ['order_number' => $order->order_number,
                'message' => 'причина отмены со стороны клиента<br>'.  $order->declined_message,
                'user_declined' => false ])->render();

        }elseif  ($order->created_at == $order->updated_at)
        {
            $this->status($request->order_id, 'processing');
            return redirect()->route('vendor-order-index')->with('success',__('Order Status Updated Successfully'));
        }

        return view('vendor.order.modal', [
            'order_number' => $order->order_number,
            'message' => 'В этом Заказе есть изменения, поэтому, пожалуйста, подтвердите свой ответ после проверки деталей.',
            'user_declined' => true])->render();
    }

}

