<?php

namespace App\Http\Controllers\Payment\Checkout;

use App\{Http\Controllers\Front\CartController,
    Models\Cart,
    Models\User,
    Models\Product,
    Models\Customeraddresses,
    Models\Order,
    Models\VendorOrder,
    Models\PaymentGateway,
    Models\UserNotification,
    Classes\GeniusMailer};
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\Request;
use Cartalyst\Stripe\Laravel\Facades\Stripe;
use Illuminate\Support\Facades\Auth;
use Session;
use OrderHelper;
use Validator;
use Carbon\Carbon;

use Illuminate\Support\Str;

class StripeController extends CheckoutBaseControlller
{
    public function __construct()
    {
        parent::__construct();
        $data = PaymentGateway::whereKeyword('stripe')->first();
        $paydata = $data->convertAutoData();
        \Config::set('services.stripe.key', $paydata['key']);
        \Config::set('services.stripe.secret', $paydata['secret']);
    }
    public function ChangeTimeDate(Request $request)
    {
//         dd($request->all());

        $t_oldCart = Session::get('cart');
        $t_cart = new Cart($t_oldCart);


        if (isset($request->def) && $request->def == 1){
            $req_all=$request->all()['array'];
            foreach ($t_cart->items as $key => $value) {

                if (isset($req_all[$key])){
                    $t_cart->items[$key]['date'] = "";
                    $t_cart->items[$key]['date'] = $req_all[$key]['date_prod'].' '.$req_all[$key]['min'].'-'.$req_all[$key]['max'];
                }
            }
        }
        $oldCart = Session::get('cart');
        $cart = new Cart($oldCart);

        foreach ($oldCart->items as $key => $value) {
            if ($key == $request->keyofprod) {

                $oldCart->items[$key]['date'] = "";
//                $oldCart->items[$key]['date'] = $request->keyofproddate.' '.$request->mintime.'-'.$request->maxtime;
                $oldCart->items[$key]['date'] = substr($t_cart->items[$key]['date'], 0,10).' '.$request->mintime.'-'.$request->maxtime;
                if ($request->keyofproddate) {

                    $oldCart->items[$key]['date'] = "";
                    $oldCart->items[$key]['date'] = $request->keyofproddate.' '.$request->mintime.'-'.$request->maxtime;
//                    $oldCart->items[$key]['date'] = substr($t_cart->items[$key]['date'], 0,10).' '.$request->mintime.'-'.$request->maxtime;

                }

            }


        }

        Session::put('cart',$oldCart);

        $oldCart=Session::get('cart');
        // dd($oldCart);
        $cart = new Cart($oldCart);
        $products = $cart->items;
        // dd($products);
        $num=1;
        return response()->json(['products'=>$products,'num'=>$num]);
    }
    public function DeleteProdCart(Request $request)
    {
        $curr = $this->curr;
        $oldCart = Session::has('cart') ? Session::get('cart') : null;
        $cart = new Cart($oldCart);
        $cart->removeItem($request->prod_key_val);
        Session::forget('cart');
        Session::forget('already');
        Session::forget('coupon');
        Session::forget('coupon_total');
        Session::forget('coupon_total1');
        Session::forget('coupon_percentage');
        if (count($cart->items) > 0) {
            Session::put('cart', $cart);
                $data[0] = $cart->totalPrice;
                $data[3] = $data[0];


                if($this->gs->currency_format == 0){
                    $data[0] = $curr->sign.round($data[0] * $curr->value,2);
                    $data[3] = $curr->sign.round($data[3] * $curr->value,2);

                }
                else{
                    $data[0] = round($data[0] * $curr->value,2).$curr->sign;
                    $data[3] = round($data[3] * $curr->value,2).$curr->sign;
                }

            $data['key'] = 1;
            $data['products'] = $cart->items;
            return response()->json($data);
        } else {

            $data[0] = 0;

            if($this->gs->currency_format == 0){
                $data[1] = $curr->sign.round($data[0] * $curr->value,2);

            }
            else{
                $data[1] = round($data[0] * $curr->value,2).$curr->sign;
            }

            return response()->json(0);
        }
    }
    public function store(Request $request)
    {
//        dd($request->all());
        if (CartController::refreshSession() == 0){
            return redirect()->route('front.cart');
        }

        $t_oldCart = Session::get('cart');
        $t_cart = new Cart($t_oldCart);

        $request['new_items'] = $t_cart->items;

       $time = config('app.real_delevery_time');

        if (!is_null($request->diff_address) && $request->diff_address == 'different_address') {
            $rules = [
//                'name_user'  =>'required',
//                'kodhouse'   =>'required',
//                'address'    => 'required',
//                'index'      => 'required',
            ];
        }else{
            if (isset($request->style_pay) && $request->style_pay == 0) {
                $rules = [
                    'personal_name'    =>'required',
                    'personal_email'   =>'required',
                    'postal_code'      =>'required',
                    'customer_phone'   =>'required',
                    'customer_address' =>'required',
                    'customer_name'    =>'required',
                    'customer_email'   =>'required',
//                    'new_items.*.date'   =>[
//                        'required',
//                        'regex:/^\d{4}-\d{2}-\d{2}\s\d{2}:\d{2}-\d{2}:\d{2}$/'
//                    ],
                ];
            }else{
                $rules = [
                    'customer_name' => 'required',
                    'customer_phone' =>'required',
//                    'new_items.*.date'   =>[
//                        'required',
//                        'regex:/^\d{4}-\d{2}-\d{2}\s\d{2}:\d{2}-\d{2}:\d{2}$/'
//                    ],
                ];
            }
        }

        $messages = [
            'new_items.*.date.*' => 'The date and time required',
        ];
        $attributes = [
            'new_items.*.date' => 'date and time',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
//            dd(array('errors' => $validator->getMessageBag()->toArray()));
            return redirect()->back()->with(array('errors' => $validator->getMessageBag()->toArray()));
        }
        $danger_url = route('front.checkout');
        $total = $request->total;
        $oldCart = Session::get('cart');
        $cart = new Cart($oldCart);
        $t_oldCart = Session::get('cart');
        $t_cart = new Cart($t_oldCart);



        // $var_true=false;
        // $oldCart = Session::get('cart');
        // $cart = new Cart($oldCart);
        // $oldCart->totalPrice=0;
        // foreach ($oldCart->items as $key => $item) {

        //     $al_prods=Product::whereIn('id',array($item['item']['id']))->first();

        //     if ($al_prods->price !=  $item['item_price']) {
        //         $oldCart->items[$key]['item_price'] = '';
        //         $oldCart->items[$key]['item_price'] = $al_prods->price;
        //         $oldCart->items[$key]['price'] = '';
        //         $oldCart->items[$key]['price'] = $al_prods->price * $oldCart->items[$key]['qty'];
        //         $var_true = true;
        //     }
        //     $oldCart->totalPrice += $oldCart->items[$key]['price'];
        // }
        // if ($var_true==true) {
        //     Session::put('cart',$t_oldCart);
        //     return redirect()->route('front.cart')->with('change_prod',__("The price of the product(s) has been changed."));
        // }
            // dd($t_cart);
       if (is_null($t_cart->items)){
            return redirect()->route('front.cart');
       }



        foreach ($t_cart->items as $key => $value) {
            $t_cart->items[$key]['status']='pending';
            if (strlen($value['date']) == 10) {
//                dd($value);
                $t_cart->items[$key]['status']='pending';
                $t_cart->items[$key]['date']=$value['date'];
            }else{
                $split_date=explode(' ', $t_cart->items[$key]['date']);
                $split_time=explode('-',$split_date[1]);
                if (Carbon::now(config('app.timezone_now'))->format('Y-m-d') == $split_date[0]){
                    if (Carbon::now(config('app.timezone_now'))->format('H:i') >= $time || $split_time[0] >= $time) {

                        $add_one_day_to_date=Carbon::parse($split_date[0])->addDay()->format('Y-m-d');
                        $t_cart->items[$key]['date'] ="";
                        $t_cart->items[$key]['date'] = $add_one_day_to_date.' '.$split_time[0].'-'.$split_time[1] ;
                    }else{
                        $t_cart->items[$key]['status']='pending';
                        $t_cart->items[$key]['date']=$value['date'];
                    }
                }
            }

        }
        $user  = \auth()->user();

        if ($request->shipping != "pickup" && $request->diff_address != 'different_address'){

//            dd($request->all(), \auth()->user());
            if (
                !(
//$request->customer_email == $user->email &&
//                $request->customer_name == $user->name &&
                $request->customer_address == $user->address
//                && $request->postal_code == $user->postal_code
            )

            ){
                $request->address = $request->customer_address;
//                dd(1231);
                $def_city=$request->city='Москва';
                $user_address=Customeraddresses::create([
                    'user_id'=>$user->id,
                    'name'=>$request->customer_name,
                    'city'=>$def_city,
                    'index'=>$request->postal_code,
                    'address'=> $request->customer_address,
                    'mkad'=>$request->mkad
                ]);
            }
        }



        if ($request->shipping == "pickup"){
            $deliv_price = 0;
        }else{
            foreach ($t_cart->items as $key => $item) {
                if (isset($item['date']))
                    $cart_items_group_by_date[$item['date']][$key] = $item;
            }
            ksort($cart_items_group_by_date, SORT_NUMERIC);
            $count_del = count($cart_items_group_by_date);

            if ($request->mkad){
                if ( $request->mkad == 0){
                    $deliv_price = $count_del * 700;
                }else{
                    $deliv_price = $count_del * 1500;
                }
            }else{
                if ( $request->check_mkad == 0){
                    $deliv_price = $count_del * 700;
                }else{
                    $deliv_price = $count_del * 1500;
                }
            }
        }



        $new_cart = [];
        $new_cart['totalQty'] = $t_cart->totalQty;
//        $new_cart['totalPrice'] = $request->total;
        $new_cart['totalPrice'] = $t_cart->totalPrice + $deliv_price;
        $new_cart['check_mkad'] = $request->check_mkad;
        $new_cart['items'] = $t_cart->items;
        $new_cart = json_encode($new_cart);
        $temp_affilate_users = OrderHelper::product_affilate_check($cart); // For Product Based Affilate Checking
        $affilate_users = $temp_affilate_users == null ? null : json_encode($temp_affilate_users);
        $item_number = Str::random(4).time();
        $order = new Order;
        $request['total'] = $t_cart->totalPrice + $deliv_price;
        $request['real_price'] = $t_cart->totalPrice;
        $input = $request->all();
        $input['cart'] = $new_cart;
        $input['user_id'] = Auth::check() ? Auth::user()->id : NULL;
        $input['affilate_users'] = $affilate_users;
        $input['order_note'] =  $request->order_notes ;
        $input['pay_amount'] =  $request->total ;
        $input['order_number'] = $item_number;
        $input['wallet_price'] = $request->wallet_price / $this->curr->value;
        $input['payment_status'] = "Completed";
        $input['tax_location'] = 'Moscow';
        $input['customer_country'] =  'Moscow';
        $input['customer_name'] =  $user->name;
        $input['customer_email'] =  $user->email;
        $input['customer_phone'] =  $user->phone;
        $input['customer_address'] =  $user->address;
        $input['customer_zip'] =  $user->postal_code;
        $input['customer_city'] =  'Moscow';
        $input['shipping_city'] =  'Moscow';
        $input['shipping_country'] =  'Moscow';
         if (is_null($request->name_user)) {
//            $input['customer_name'] =  $request->customer_name ;
             $input['shipping_name'] =  $request->customer_name ;

         }else{
//             $input['customer_name'] =  $request->name_user ;
            $input['shipping_name'] =  $request->name_user ;
         }
         if (is_null($request->address)) {
//            $input['customer_address'] =  $request->customer_address ;
             $input['shipping_address'] =  $request->customer_address ;

         }else{
//             $input['customer_address'] =  $request->addreess ;
            $input['shipping_address'] =  $request->address ;
         }
        if (is_null($request->index)) {
            $input['shipping_zip'] =  $request->postal_code ;
        }else{
            $input['shipping_zip'] =  $request->index ;
        }

        if (!is_null($request->customer_phone)) {
            $input['shipping_phone'] =  $request->customer_phone ;
        }else{
            $input['shipping_phone'] =   $user->phone;
        }

        if (!is_null($request->customer_email)) {
            $input['shipping_email'] =  $request->customer_email ;
        }else{
            $input['shipping_email'] = $user->email;
        }

        $input['tax'] = 0;
        if($input['dp'] == 1){
            $input['status'] = 'completed';
        }
        $input['vendor_shipping_id'] = $request->user_idv;
        if (isset($request->shipping) && $request->shipping =='pickup') {
//            $input['customer_name'] =  $request->customer_name ;
            $input['shipping'] =  'pickup' ;

        }else{
//             $input['customer_name'] =  $request->name_user ;
            $input['shipping'] =  'shipto' ;
        }
        $order->fill($input)->save();
        $order->refresh();
        $cart_ref=json_decode($order->cart,true);
        $vendor_user=User::where('id',$request->user_idv)->first();
        // dd($cart_ref['items']);
        foreach ($cart_ref['items'] as $key => $value) {
           if (strlen($value['date']) == 10) {
            $cart_ref['items'][$key]['date'] .= ' '.substr($vendor_user->start_time,0,-3).'-'.substr($vendor_user->end_time,0,-3);
            $split_date_sec=explode(' ',$cart_ref['items'][$key]['date']);
            $split_time_sec=explode('-',$split_date_sec[1]);
            if (Carbon::now(config('app.timezone_now'))->format('Y-m-d') == $split_date_sec[0]){
               if (Carbon::now(config('app.timezone_now'))->format('H:i') >= $time || $split_time_sec[0] >= $time) {
                    $add_one_day_to_date_sec=Carbon::parse($split_date_sec[0])->addDay()->format('Y-m-d');
                    $cart_ref['items'][$key]['date'] ="";
                    $cart_ref['items'][$key]['date'] = $add_one_day_to_date_sec.' '.substr($vendor_user->start_time,0,-3).'-'.substr($vendor_user->end_time,0,-3);
                }
            }

           }
        }
        // dd($cart_ref);
        $order->cart=json_encode($cart_ref);
        $order->update();
        $order->refresh();


        // dd($cart_ref=json_decode($order->cart,true));
        $vendororder=VendorOrder::create([
            'user_id'=>$request->user_idv,
            'order_id'=>$order->id,
            'qty'=>count($t_cart->items),
            'price'=>$request->total,
            'order_number'=>$order->order_number,
        ]);
//        if (isset($request->isset_deferent) && $request->isset_deferent==11) {
//            $rules = [
//                'name'   => 'required',
//                'kodhouse' =>'required',
//                'address' =>'required',
//                'index' =>'required',
//                'mkad_sec' =>'required',
//            ];
//            $validator = Validator::make($request->all(), $rules);
//            if ($validator->fails()) {
//                return redirect()->back()->with(array('errors' => $validator->getMessageBag()->toArray()));
//            }
//            $data = $request->all();
//            $customeraddresses = new Customeraddresses;
//            $data['user_id'] = Auth::check() ? Auth::user()->id : NULL;
//            $data['name'] = $request->name;
//            $data['city'] = 'Maskva';
//            $data['kodhouse'] = $request->kodhouse ?? $request->postal_code;
//            $data['address'] = $request->address;
//            $data['index'] = $request->index;
//            $data['mkad'] = $request->mkad_sec;
//            $data['address_status'] = 0;
//            $customeraddresses->fill($data)->save();
//        }

        $id_v = $vendor_user->id;
        UserNotification::create([
            'user_id' => $id_v,
            'order_number' => $item_number,
            'is_read' => 0
        ]);
        $tempcart = new Cart($oldCart);
        Session::forget('cart');
        return view('frontend.success',compact('tempcart','order'));
//        return redirect()->route('front.index');
            // if (Session::has('affilate')) {
            //     $val = $request->total / $this->curr->value;
            //     $val = $val / 100;
            //     $sub = $val * $this->gs->affilate_charge;
            //     if($temp_affilate_users != null){
            //         $t_sub = 0;
            //         foreach($temp_affilate_users as $t_cost){
            //             $t_sub += $t_cost['charge'];
            //         }
            //         $sub = $sub - $t_sub;
            //     }
            //     if($sub > 0){
            //         $user = OrderHelper::affilate_check(Session::get('affilate'),$sub,$input['dp']); // For Affiliate Checking
            //         $input['affilate_user'] = Session::get('affilate');
            //         $input['affilate_charge'] = $sub;
            //     }

            // }





        // $data = PaymentGateway::whereKeyword('stripe')->first();
        // $total = $request->total;

        // if($request->pass_check) {
        //     $auth = OrderHelper::auth_check($input); // For Authentication Checking
        //     if(!$auth['auth_success']){
        //         return redirect()->back()->with('unsuccess',$auth['error_message']);
        //     }
        // }

        // if (!Session::has('cart')) {
        //     return redirect()->route('front.cart')->with('success',__("You don't have any product to checkout."));
        // }

        // $item_name = $this->gs->title." Order";

        // $item_amount = $total;
        // $success_url = route('front.payment.return');

        // // Validate Card Data

        // $validator = \Validator::make($request->all(),[
        //     'cardNumber' => 'required',
        //     'cardCVC' => 'required',
        //     'month' => 'required',
        //     'year' => 'required',
        // ]);


        // if ($validator->passes()) {
        //     $stripe = Stripe::make(\Config::get('services.stripe.secret'));
        //     try{
        //         $token = $stripe->tokens()->create([
        //             'card' =>[
        //                     'number' => $input['cardNumber'],
        //                     'exp_month' => $input['month'],
        //                     'exp_year' => $input['year'],
        //                     'cvc' => $input['cardCVC'],
        //                 ],
        //             ]);
        //         if (!isset($token['id'])) {
        //             return back()->with('error',__('Token Problem With Your Token.'));
        //         }

        //         $charge = $stripe->charges()->create([
        //             'card' => $token['id'],
        //             'currency' => $this->curr->name,
        //             'amount' => $item_amount,
        //             'description' => $item_name,
        //             ]);

        //         if ($charge['status'] == 'succeeded') {

        //             $oldCart = Session::get('cart');
        //             $cart = new Cart($oldCart);
        //             OrderHelper::license_check($cart); // For License Checking
        //             $t_oldCart = Session::get('cart');
        //             $t_cart = new Cart($t_oldCart);
        //             $new_cart = [];
        //             $new_cart['totalQty'] = $t_cart->totalQty;
        //             $new_cart['totalPrice'] = $t_cart->totalPrice;
        //             $new_cart['items'] = $t_cart->items;
        //             $new_cart = json_encode($new_cart);
        //             $temp_affilate_users = OrderHelper::product_affilate_check($cart); // For Product Based Affilate Checking
        //             $affilate_users = $temp_affilate_users == null ? null : json_encode($temp_affilate_users);

        //             $order = new Order;
        //             $input['cart'] = $new_cart;
        //             $input['user_id'] = Auth::check() ? Auth::user()->id : NULL;
        //             $input['affilate_users'] = $affilate_users;
        //             $input['pay_amount'] = $item_amount / $this->curr->value;
        //             $input['order_number'] = $item_number;
        //             $input['wallet_price'] = $request->wallet_price / $this->curr->value;
        //             $input['payment_status'] = "Completed";
        //             $input['txnid'] = $charge['balance_transaction'];
        //             $input['charge_id'] = $charge['id'];
        //             if($input['tax_type'] == 'state_tax'){
        //                 $input['tax_location'] = State::findOrFail($input['tax'])->state;
        //             }else{
        //                 $input['tax_location'] = Country::findOrFail($input['tax'])->country_name;
        //             }
        //             $input['tax'] = Session::get('current_tax');

        //             if($input['dp'] == 1){
        //                 $input['status'] = 'completed';
        //             }
        //             if (Session::has('affilate')) {
        //                 $val = $request->total / $this->curr->value;
        //                 $val = $val / 100;
        //                 $sub = $val * $this->gs->affilate_charge;
        //                 if($temp_affilate_users != null){
        //                     $t_sub = 0;
        //                     foreach($temp_affilate_users as $t_cost){
        //                         $t_sub += $t_cost['charge'];
        //                     }
        //                     $sub = $sub - $t_sub;
        //                 }
        //                 if($sub > 0){
        //                     $user = OrderHelper::affilate_check(Session::get('affilate'),$sub,$input['dp']); // For Affiliate Checking
        //                     $input['affilate_user'] = Session::get('affilate');
        //                     $input['affilate_charge'] = $sub;
        //                 }

        //             }

        //             $order->fill($input)->save();
        //             $order->tracks()->create(['title' => 'Pending', 'text' => 'You have successfully placed your order.' ]);
        //             $order->notifications()->create();

        //             if($input['coupon_id'] != "") {
        //                 OrderHelper::coupon_check($input['coupon_id']); // For Coupon Checking
        //             }

        //             OrderHelper::size_qty_check($cart); // For Size Quantiy Checking
        //             OrderHelper::stock_check($cart); // For Stock Checking
        //             OrderHelper::vendor_order_check($cart,$order); // For Vendor Order Checking

        //             Session::put('temporder',$order);
        //             Session::put('tempcart',$cart);
        //             Session::forget('cart');
        //             Session::forget('already');
        //             Session::forget('coupon');
        //             Session::forget('coupon_total');
        //             Session::forget('coupon_total1');
        //             Session::forget('coupon_percentage');

        //             if ($order->user_id != 0 && $order->wallet_price != 0) {
        //                 OrderHelper::add_to_transaction($order,$order->wallet_price); // Store To Transactions
        //             }

        //             //Sending Email To Buyer
        //             $data = [
        //                 'to' => $order->customer_email,
        //                 'type' => "new_order",
        //                 'cname' => $order->customer_name,
        //                 'oamount' => "",
        //                 'aname' => "",
        //                 'aemail' => "",
        //                 'wtitle' => "",
        //                 'onumber' => $order->order_number,
        //             ];

        //             $mailer = new GeniusMailer();
        //             $mailer->sendAutoOrderMail($data,$order->id);

        //             //Sending Email To Admin
        //             $data = [
        //                 'to' => $this->ps->contact_email,
        //                 'subject' => "New Order Recieved!!",
        //                 'body' => "Hello Admin!<br>Your store has received a new order.<br>Order Number is ".$order->order_number.".Please login to your panel to check. <br>Thank you.",
        //             ];
        //             $mailer = new GeniusMailer();
        //             $mailer->sendCustomMail($data);

        //             return redirect($success_url);

        //         }

        //     }catch (Exception $e){
        //         return back()->with('unsuccess', $e->getMessage());
        //     }catch (\Cartalyst\Stripe\Exception\CardErrorException $e){
        //         return back()->with('unsuccess', $e->getMessage());
        //     }catch (\Cartalyst\Stripe\Exception\MissingParameterException $e){
        //         return back()->with('unsuccess', $e->getMessage());
        //     }
        // }
        //     return back()->with('unsuccess', __('Please Enter Valid Credit Card Informations.'));

    }
}
