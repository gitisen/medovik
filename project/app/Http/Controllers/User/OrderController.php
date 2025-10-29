<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\{Models\Order, Models\Product, Models\VendorOrder};
use YooKassa\Client;
use Illuminate\Support\Facades\DB;
use App;


class OrderController extends UserBaseController
{
    protected $user;
    protected $language;
    
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->user = \Auth::user();
    
            return $next($request);
        });
        $this->language = DB::table('languages')->where('is_default','=',1)->first();
        App::setLocale($this->language->name);
    }

    public function orders()
    {
        $user = $this->user;
        $orders = Order::where('user_id','=',$user->id)->latest('id')->get();
        // $c = new UserController();   //Hamlet
        // $orders = $c->changeOrdersStatusByItemStatuses($orders);
        return view('user.order.index',compact('user','orders'));
    }

    public function ordertrack()
    {
        $user = $this->user;
        return view('user.order-track',compact('user'));
    }

    public function trackload($id)
    {
        $user = $this->user;
        $order = $user->orders()->where('order_number','=',$id)->first();
        $datas = array('Pending','Processing','On Delivery','Completed');
        return view('load.track-load',compact('order','datas'));

    }


    public function order($id)
    {
        return $this->edit_or_show($id, 'user.order.details');
    }

    public function orderdownload($slug,$id)
    {
        $user = $this->user;
        $order = Order::where('order_number','=',$slug)->first();
        $prod = Product::findOrFail($id);
        if(!isset($order) || $prod->type == 'Physical' || $order->user_id != $user->id)
        {
            return redirect()->back();
        }
        return response()->download(public_path('assets/files/'.$prod->file));
    }

    public function orderprint($id)
    {
        $user = $this->user;
        $order = Order::findOrfail($id);
        $cart = json_decode($order->cart, true);
        return view('user.order.print',compact('user','order','cart'));
    }

    public function trans()
    {
        $id = $_GET['id'];
        $trans = $_GET['tin'];
        $order = Order::findOrFail($id);
        $order->txnid = $trans;
        $order->update();
        $data = $order->txnid;
        return response()->json($data);
    }
    public function edit($id)
    {
        $user = $this->user;
        $order = $user->orders()->whereId($id)->firstOrFail();
        if (!(in_array($order->status ,['declined', 'user_declined']) || ($order->created_at < \Carbon\Carbon::now(config('app.timezone_now'))->addMinutes(-30)) ))
        {
            return $this->edit_or_show($id, 'user.order.edit');
        }
        return redirect()->route('user-orders');
    }

    public function cancel(Request $request)
    {
        return $this->statusDeclinedUser($request);
    }

    public function delete_item(Request $request)
    {


        $user = $this->user;
        $order = $user->orders()->whereId($request->id)->firstOrFail();

        if (!(in_array($order->status ,['declined', 'user_declined']) || ($order->created_at < \Carbon\Carbon::now(config('app.timezone_now'))->addMinutes(-30)) ))
        {
            $cart = json_decode($order->cart, true);


            //////////////////////part1
            $cart_items_group_by_date = [];
            if (isset($cart['items']) ) {
                foreach ($cart['items'] as $key => $item) {
                    if (isset($item['date']))
                        $cart_items_group_by_date[$item['date']][$key] = $item;
                }
                ksort($cart_items_group_by_date, SORT_NUMERIC);
            }

            //////////////////////part1 end
            $order->totalQty -= $cart['items'][$request->item]['qty'];
            $order->pay_amount -= $cart['items'][$request->item]['price'];
            $cart['totalPrice'] = $order->pay_amount;
//            unset($cart['items'][$request->item]);
            $cart['items'][$request->item]['status'] =  'user_declined';

            if (!$cart['items']){
                $cart['totalPrice'] = 0;
                $cart['totalPrice'] = 0;
            }
/////////////////////////part2
            $cart_items_group_by_date1 = [];
            if (isset($cart['items']) ) {
                foreach ($cart['items'] as $key => $item) {
                    if (isset($item['date']))
                        $cart_items_group_by_date1[$item['date']][$key] = $item;
                }
                ksort($cart_items_group_by_date1, SORT_NUMERIC);
            }
//            dd($cart_items_group_by_date1);
            $total_del_price = 0;
            foreach ($cart_items_group_by_date1 as $item){
                $count =  collect($item)->where('status', 'pending')->count();
                if ($count != 0){
                    $total_del_price += $cart['check_mkad'] == 0?700:1500;
                }
                if (in_array($cart['items'][$request->item], $item) && $count == 0){
                    $delivery_price = $cart['check_mkad'] == 0?700:1500;
                    $order->pay_amount -= $delivery_price;
                    $cart['totalPrice'] -= $delivery_price;
                }
            }
//die();
//
//            if($order->shipping == "shipto"){
//
//                if(count($cart_items_group_by_date1)!= count($cart_items_group_by_date)){
//                    $delivery_price = $cart['check_mkad'] == 0?700:1500;
//                    $order->pay_amount -= $delivery_price;
//                    $cart['totalPrice'] -= $delivery_price;
//                }
//            }
//////////////////////////////////////////part2 end
if($cart['totalPrice'] == 0){
    $order['status'] = 'user_declined';
}

            $order->cart = json_encode($cart);
            $order->update();
        }



        return redirect()->route('user-order-edit', ['id' => $request->id]);

    }

    public function edit_or_show($id, $blade)
    {
        $cart_items_group_by_date = [];
        $user = $this->user;
        $order = $user->orders()->whereId($id)->firstOrFail();
        $cart = json_decode($order->cart, true);
        if (isset($cart['items']) ) {
            foreach ($cart['items'] as $key => $item) {
                if (isset($item['date']))
                    $cart_items_group_by_date[$item['date']][$key] = $item;
            }
            ksort($cart_items_group_by_date, SORT_NUMERIC);
        }
        return view($blade,compact('user','order','cart', 'cart_items_group_by_date'));
    }

    /**
     Route Name user-order-status-decline
     */
    public function statusDeclinedUser(Request $request)
    {
        $user = $this->user;
        $order = $user->orders()->whereId($request->id)->firstOrFail();
        if (!(in_array($order->status ,['declined', 'user_declined']) || ($order->created_at < \Carbon\Carbon::now(config('app.timezone_now'))->addMinutes(-30)) )) {
            // HAMLET

            VendorOrder::where('order_id', '=', $order->id)->update(['status' => 'user_declined']);
            $order->update([
                'status' => 'user_declined',
                'pay_amount' => 0,
                'declined_message' => $request->message
            ]);

            $cart = json_decode($order->cart, true);
            foreach($cart['items'] as $key => $prod)
            {
                    $cart['items'][$key]['status'] =  'user_declined';

            }
            $order->cart = json_encode($cart);
            $order->update();

            // Cancel payment
            try {
                $client = new Client();
                $client->setAuth(config('services.yookassa.shop_id'), config('services.yookassa.secret_key'));
                $response = $client->cancelPayment($order->pay_id, uniqid('', true));
                $order->payment_status = 'Canceled';
                $order->update();
            } catch (\Exception $e) {
                return redirect()->route('user-order', ['id' => $order->id])->with('unsuccess',__('Произашла ошибка при отмене платежа.'));
            }

        }

        return redirect()->route('user-order', ['id' => $order->id])->with('order_deleted',__('Order Deleted Successfully'));
    }


    public function convertPrice(Request $request){

        $data =  Product::convertPrice($request->price);

        return response()->json(['price' => $data]);


    }

    public function update_order(Request $request)
    {
        // dd($request->quantity);
        $user = $this->user;
        $order = $user->orders()->whereId($request->id)->firstOrFail();
        $cart = json_decode($order->cart, true);
        $cart_items_group_by_date = [];
        if (isset($cart['items']) ) {
            foreach ($cart['items'] as $key => $item) {
                if (isset($item['date']))
                    $cart_items_group_by_date[$item['date']][$key] = $item;
            }
            ksort($cart_items_group_by_date, SORT_NUMERIC);
        }
//        $count_of_delivery = count($cart_items_group_by_date);

        $sum_of_delivery = 0;
        foreach ($cart_items_group_by_date as $item){
            $count =  collect($item)->where('status', 'pending')->count();
            if ($count != 0){
                $sum_of_delivery += $order['check_mkad'] == 0?700:1500;
            }
        }

        if (!(in_array($order->status ,['declined', 'user_declined']) || ($order->created_at < \Carbon\Carbon::now(config('app.timezone_now'))->addMinutes(-30)) )) {
            $total = 0;
            foreach ($request->quantity as $pr => $val)
            {


                if($cart['items'][$pr]['item']['measure'] == "100 Gram"){
                    $gr =100;
                }else{
                    $gr = 1;
                }
                if ((!$cart['items'][$pr]['item']['maximum_qty']
                        || ($cart['items'][$pr]['item']['maximum_qty']
                            && ($cart['items'][$pr]['item']['maximum_qty'] >= $val*$gr)))
                    && (!$cart['items'][$pr]['item']['minimum_qty']
                        || ($cart['items'][$pr]['item']['minimum_qty']
                            && ($cart['items'][$pr]['item']['minimum_qty'] <= $val*$gr)))
                    && ($cart['items'][$pr]['status'] != 'user_declined')
                )
                {

                    $cart['items'][$pr]['qty'] = $val;
                    $cart['items'][$pr]['price'] = $val* $cart['items'][$pr]['item_price'] ;
                    $total += $cart['items'][$pr]['price']  ;
                }

            }


            if($order->shipping == "shipto"){

//                $delivery_price = $cart['check_mkad'] == 0?700:1500;

                $total_price = $total +  $sum_of_delivery;
            }else{
                $total_price = $total;
            }

            if ($total_price > $order['pay_amount']) {
                $client = new Client();
                $client->setAuth(config('services.yookassa.shop_id'), config('services.yookassa.secret_key'));
                if ($order->payment_status == 'Completed') {
                    try {
                        $response = $client->cancelPayment($order->pay_id, uniqid('', true));
                        $order->payment_status = 'Canceled';
                        $order->update();
                    } catch (\Exception $e) {
                        dd($e->getMessage());
                    }
                }
                try {
                    $payment = $client->createPayment(
                        array(
                            'amount' => array(
                                'value' => $total_price,
                                'currency' => 'RUB',
                            ),
                            'payment_method_data' => array(
                                'type' => 'bank_card',
                            ),
                            'confirmation' => array(
                                'type' => 'redirect',
                                'return_url' => 'http://medovik.production.am/checkout/finish?order_num='.$order->order_number.'&action=update',
                            ),
                            'capture' => false,
                            'description' => 'Заказ №'.$order->id,
                            'metadata' => array(
                                'order_id' => $order->id,
                            )
                        ),
                        uniqid('', true)
                    );
                } catch (\Exception $e) {
                    dd($e->getMessage());
                    return redirect()->route('user-order', ['id' => $order->id])->with('unsuccess',__('Произашла ошибка при отмене платежа.'));
                }
                $order->pay_id = $payment->getId();
                $confirmation_url = $payment->getConfirmation()->getConfirmationUrl();
            }

            $cart['totalPrice'] = $total_price;
            $order['pay_amount'] = $total_price;

            if ($total_price == 0){
                $order['status'] = 'user_declined';
            }

            if(json_decode($order->cart, true) != $cart){
                $order->cart = json_encode($cart);
                $order->update();
                if (isset($confirmation_url)) {
                    return redirect()->to($confirmation_url);
                }
                return redirect()->route('user-order', ['id' => $order->id])->with('order_changed',__('Изменения вашего заказа отправлены кондитеру'));

            }

        }
        return redirect()->route('user-order', ['id' => $order->id]);
    }

    public function orderConfirmation(Request $request)
    {
        $order = Order::where('order_number', $request->order_num)->first();
        try {
            $client = new Client();
            $client->setAuth(config('services.yookassa.shop_id'), config('services.yookassa.secret_key'));
            $payment = $client->getPaymentInfo($order->pay_id);
            $payment_status = $payment->getStatus();
            if (in_array($payment_status, ['succeeded', 'waiting_for_capture'])) {
                $order->payment_status = 'Awaiting';
            }
            if($payment_status == 'pending') {
                $payment_data = ['confirmation_url' => $payment->getConfirmation()->getConfirmationUrl()];
                $order->payment_data = json_encode($payment_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                $order->payment_status = 'Failed';
            }
            $order->save();
        } catch (\Exception $e) {
            dump($e->getMessage());
        }
        
        $tempcart = json_decode($order->cart, true);
        if (!empty($request->action) && $request->action == 'update') {
            return redirect()->route('user-order', ['id' => $order->id])->with('order_changed',__('Изменения вашего заказа отправлены кондитеру'));
        }
        return view('frontend.success',compact('tempcart','order'));
    }

}
