<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\{Helpers\StatusHelper,
    Http\Controllers\TestController,
    Models\Cart,
    Models\User,
    Models\Order,
    Models\Product,
    Models\OrderTrack,
    Classes\GeniusMailer,
    Models\Generalsetting,
    Models\VendorOrder};
use Illuminate\Http\Request;
use Datatables;
use Session;
use Illuminate\Support\Facades\DB;
use App;

class OrderController extends AdminBaseController
{
    protected $language;
    protected $gs;

    public function __construct()
    {
        $this->language = DB::table('admin_languages')->where('is_default','=',1)->first();
        App::setLocale($this->language->name);
        $this->gs = DB::table('generalsettings')->first();
    }

    //*** GET Request
    public function orders(Request $request)
    {
        if($request->status == 'pending'){
            return view('admin.order.pending');
        }else if($request->status == 'processing'){
            return view('admin.order.processing');
        }else if($request->status == 'completed'){
            return view('admin.order.completed');
        }else if($request->status == 'declined'){
            return view('admin.order.declined');
        }else if($request->status == 'user_declined'){
            return view('admin.order.user_declined');
        }else{
            return view('admin.order.index');
        }

    }

    public function processing()
    {
        return view('admin.order.processing');
    }

    public function completed()
    {
        return view('admin.order.completed');
    }

    public function declined()
    {
        return view('admin.order.declined');
    }

    public function datatables($status)
    {

        if($status == 'pending'){
            $datas = Order::where('status','=','pending')->latest('id')->get();
        }
        elseif($status == 'processing') {
            $datas = Order::where('status','=','processing')->latest('id')->get();
        }
        elseif($status == 'completed') {
            $datas = Order::where('status','=','completed')->latest('id')->get();
        }
        elseif($status == 'declined') {
            $datas = Order::where('status','=','declined')->latest('id')->get();
        }
        elseif($status == 'user_declined') {
            $datas = Order::where('status','=','user_declined')->latest('id')->get();
        }
        else{
          $datas = Order::latest('id')->get();
        }

         //--- Integrating This Collection Into Datatables
         return Datatables::of($datas)
                            ->editColumn('id', function(Order $data) {
                                $id = '<a href="'.route('admin-order-invoice',$data->id).'">'.$data->order_number.'</a>';
                                return $id;
                            })
                            ->editColumn('pay_amount', function (Order $data) {
                                return  \PriceHelper::showOrderCurrencyPrice((json_decode($data->cart, true)['totalPrice']),$data->currency_sign) ;
//                                return \PriceHelper::showOrderCurrencyPrice((($data->pay_amount + $data->wallet_price) * $data->currency_value),$data->currency_sign);
                            })
                            ->editColumn('totalQty', function (Order $data) {

                                 return count(json_decode($data->cart, true)['items']);
                            })
                            ->addColumn('action', function(Order $data) {
                                $orders = '<a href="javascript:;" data-href="'. route('admin-order-edit',$data->id) .'" class="delivery" data-toggle="modal" data-target="#modal1"><img src="/assets/images/orders/delivery_status.svg" alt="Delivery icon" class="orders-delivery-icon"> '.__('Delivery Status').'</a>';
                                return '
                                <div class="godropdown">
                                <button class="open_action_cont_ord go-dropdown-toggle">'.__('Actions').'
                                <img src="/assets/images/orders/select_arrow.svg" alt="Arrow icon" class="orders-arrow-icon">
                                </button>
                                    <div class="action-list action_cont d-none">
                                    <a href="' . route('admin-order-show',$data->id) . '" >
                                    <img src="/assets/images/orders/action_eye.svg" alt="Eye icon" class="orders-eye-icon"> '.__('Details').'</a>
                                   '.$orders.'
                                    </div>
                                </div>';
                            })
                            ->rawColumns(['id','action'])
                            ->toJson(); //--- Returning Json Data To Client Side
    }

    public function show($id)
    {
        $order = Order::findOrFail($id);
        $cart = json_decode($order->cart, true);
        $cart_items_group_by_date = array();

        foreach ($cart['items'] as $key => $item) {
            if (isset($item['date']))
            $cart_items_group_by_date[$item['date']][$key] = $item;
        }

        ksort($cart_items_group_by_date, SORT_NUMERIC);


        return view('admin.order.details',compact('order','cart', 'cart_items_group_by_date'));
    }

    public function invoice($id)
    {
        $order = Order::findOrFail($id);
        $cart = json_decode($order->cart, true);
        return view('admin.order.invoice',compact('order','cart'));
    }

    public function emailsub(Request $request)
    {
        $gs = Generalsetting::findOrFail(1);
        if($gs->is_smtp == 1)
        {
            $data = [
                    'to' => $request->to,
                    'subject' => $request->subject,
                    'body' => $request->message,
            ];

            $mailer = new GeniusMailer();
            // $mailer->sendCustomMail($data);
        }
        else
        {
            $data = 0;
            $headers = "From: ".$gs->from_name."<".$gs->from_email.">";
            $mail = mail($request->to,$request->subject,$request->message,$headers);
            if($mail) {
                $data = 1;
            }
        }

        return response()->json($data);
    }

    public function printpage($id)
    {
        $order = Order::findOrFail($id);
        $cart = json_decode($order->cart, true);
        return view('admin.order.print',compact('order','cart'));
    }

    public function license(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $cart = json_decode($order->cart, true);
        $cart['items'][$request->license_key]['license'] = $request->license;
        $new_cart = json_encode($cart);
        $order->cart = $new_cart;
        $order->update();
        $msg = __('Successfully Changed The License Key.');
        return redirect()->back()->with('license',$msg);
    }

    public function edit($id)
    {
        $data = Order::find($id);
        return view('admin.order.delivery',compact('data'));
    }

    //*** POST Request
    public function update(Request $request, $id)
    {
        $data = Order::findOrFail($id);



        $gs = Generalsetting::findOrFail(1);
        $input = $request->all();

        if (in_array($data['status'], ['declined', 'user_declined', 'pending'])){
            $input['status'] = $data['status'];
        }

        $input['shipping_city'] = 'Москва';
        if($request->has('status')){
            if ($input['status'] == "completed"){
                    foreach($data->vendororders as $vorder)
                    {
                        $uprice = User::find($vorder->user_id);
                        $uprice->current_balance = $uprice->current_balance + $vorder->price;
                        $uprice->update();
                    }
                    if( User::where('id', $data->affilate_user)->exists() ){
                        $auser = User::where('id', $data->affilate_user)->first();
                        $auser->affilate_income += $data->affilate_charge;
                        $auser->update();
                    }
                    if( $data->affilate_users != null ){
                        $ausers = json_decode($data->affilate_users, true);
                        foreach($ausers as $auser){
                            $user = User::find($auser['user_id']);
                            if($user){
                                $user->affilate_income += $auser['charge'];
                                $user->update();
                            }
                        }
                    }

                    $cart = json_decode($data->cart, true);
                    foreach($cart['items'] as $key => $prod)
                    {
                        if (!in_array($cart['items'][$key]['status'] , ['user_declined','declined'])) {
                            $cart['items'][$key]['status'] =  $input['status'];
                        }

                    }
                    $data->cart = json_encode($cart);

                    // $maildata = [
                    //     'to' => $data->customer_email,
                    //     'subject' => 'Your order '.$data->order_number.' is Confirmed!',
                    //     'body' => "Hello ".$data->customer_name.","."\n Thank you for shopping with us. We are looking forward to your next visit.",
                    // ];
                    // $mailer = new GeniusMailer();
                    // $mailer->sendCustomMail($maildata);
                }
                if ($input['status'] == "pending"){
                    $cart = json_decode($data->cart, true);
                    foreach($cart['items'] as $key => $prod)
                    {
                        if (!in_array($cart['items'][$key]['status'] , ['user_declined','declined'])) {
                            $cart['items'][$key]['status'] =  $input['status'];
                        }

                    }
                    $data->cart = json_encode($cart);
                }
                if ($input['status'] == "processing"){
                    $cart = json_decode($data->cart, true);
                    foreach($cart['items'] as $key => $prod)
                    {
                        if (!in_array($cart['items'][$key]['status'] , ['user_declined','declined'])) {
                            $cart['items'][$key]['status'] =  $input['status'];
                        }

                    }
                    $data->cart = json_encode($cart);
                }
                if ($input['status'] == "on delivery"){
                    $cart = json_decode($data->cart, true);
                    foreach($cart['items'] as $key => $prod)
                    {
                        if (!in_array($cart['items'][$key]['status'] , ['user_declined','declined'])) {
                            $cart['items'][$key]['status'] =  $input['status'];
                        }

                    }
                    $data->cart = json_encode($cart);
                }


                if ($input['status'] == "declined"){
                    if($data->user_id != 0){
                        if($data->wallet_price != 0){
                            $user = User::find($data->user_id);
                            if( $user ){
                                $user->balance = $user->balance + $data->wallet_price;
                                $user->save();
                            }
                        }
                    }
                    $cart = json_decode($data->cart, true);
                    foreach($cart['items'] as $prod)
                    {
                        $x = (string)$prod['stock'];
                        if($x != null)
                        {
                            $product = Product::findOrFail($prod['item']['id']);
                            $product->stock = $product->stock + $prod['qty'];
                            $product->update();
                        }
                    }
                    foreach($cart['items'] as $prod)
                    {
                        $x = (string)$prod['size_qty'];
                        if(!empty($x))
                        {
                            $product = Product::findOrFail($prod['item']['id']);
                            $x = (int)$x;
                            $temp = $product->size_qty;
                            $temp[$prod['size_key']] = $x;
                            $temp1 = implode(',', $temp);
                            $product->size_qty =  $temp1;
                            $product->update();
                        }
                    }

                    foreach($cart['items'] as $key => $prod)
                    {
                        if (!in_array($cart['items'][$key]['status'] , ['user_declined','declined'])) {
                            $cart['items'][$key]['status'] =  $input['status'];
                        }

                    }
                    $data->cart = json_encode($cart);
                    // $maildata = [
                    //     'to' => $data->customer_email,
                    //     'subject' => 'Your order '.$data->order_number.' is Declined!',
                    //     'body' => "Hello ".$data->customer_name.","."\n We are sorry for the inconvenience caused. We are looking forward to your next visit.",
                    // ];
                    // $mailer = new GeniusMailer();
                    // $mailer->sendCustomMail($maildata);
                }

                $data->update($input);
                $data->refresh();
            StatusHelper::changeItemSstatusFromOrderStatus([$data]);

                // if($request->track_text)
                // {
                //         $title = ucwords($request->status);
                //         $ck = OrderTrack::where('order_id','=',$id)->where('title','=',$title)->first();
                //         if($ck){
                //             $ck->order_id = $id;
                //             $ck->title = $title;
                //             $ck->text = $request->track_text;
                //             $ck->update();
                //         }
                //         else {
                //             $data = new OrderTrack;
                //             $data->order_id = $id;
                //             $data->title = $title;
                //             $data->text = $request->track_text;
                //             $data->save();
                //         }
                // }

                $msg = __('Status Updated Successfully.');

                return response()->json($msg);
        }

        $data->update($input);
        $msg = __('Data Updated Successfully.');
        if($request->has('order_note')){
            return response()->json($msg);
        }
        //--- Redirect Section

//        return response()->json($msg);
        return redirect()->back()->with('success',$msg);

    }

    public function product_submit(Request $request)
    {

        $rules = [
            'sku' => 'required'
        ];
        $validator = \Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }

         \Illuminate\Support\Facades\Session::put('date_input',$request->date_input);

        $order_id = $request->order_id;
        $order = Order::find($order_id);
        $sku = $request->sku;
        $product = Product::whereStatus(1)->where('sku',$sku)->first();
        $data = array();
        if(!$product){
            $data[0] = false;
            $data[1] = __('No Product Found.');
        }else{
            $data[0] = true;
            $data[1] = $product->id;
        }
        return response()->json($data);
    }

    public function product_show($id)
    {
        $data['productt'] = Product::find($id);
        $data['curr'] = $this->curr;
        return view('admin.order.add-product',$data);
    }

    public function addcart($id)
    {
//        dd(123);

        $date = \Illuminate\Support\Facades\Session::get('date_input');

        $order = Order::find($id);
        $id = $_GET['id'];
        $qty = $_GET['qty'];
        $size = str_replace(' ','-',$_GET['size']);
        $color = $_GET['color'];
        $size_qty = $_GET['size_qty'];
        $size_price = (double)$_GET['size_price'];
        $size_key = $_GET['size_key'];
        $affilate_user = isset($_GET['affilate_user']) ? $_GET['affilate_user'] : '0';
        $keys =  $_GET['keys'];
        $keys = explode(",",$keys);
        $values = $_GET['values'];
        $values = explode(",",$values);
        $prices = $_GET['prices'];
        $prices = explode(",",$prices);
        $keys = $keys == "" ? '' : implode(',',$keys);
        $values = $values == "" ? '' : implode(',',$values );
        $size_price = ($size_price / $order->currency_value);
        $prod = Product::where('id','=',$id)->first(['id', 'sku', 'user_id','slug','name','photo','size','size_qty','size_price','color','price','stock','type','file','link','license','license_qty','measure','whole_sell_qty','whole_sell_discount','attributes','minimum_qty', 'maximum_qty', 'ship']);
        if($prod->user_id != 0){
        $prc = $prod->price + $this->gs->fixed_commission + ($prod->price/100) * $this->gs->percentage_commission;
        $prod->price = round($prc,2);
        }

        if ($prod->measure == "100 Gram"){
            $qty /=100;

        }
        if(!empty($prices)){
            if(!empty($prices[0])){
                foreach($prices as $data){
                    $prod->price += ($data / $order->currency_value);
                }
            }
        }

        if(in_array($order['status'], ['declined', 'user_declined'])){
            return redirect()->back();
        }

$order_cart = json_decode($order->cart, true);
//dd($prod);
        if ($prod['maximum_qty'] > 0){
//            dd($order_cart['items']);
            if (isset($order_cart['items']) && in_array($prod->id, array_column( array_column($order_cart['items'], 'item'), 'id'))){
                $qty_item = 0;
                foreach ($order_cart['items'] as $k => $item ){

                    if ($item['item']['id'] == $prod->id){
                        $qty_item += $item['qty'];
//                        break;


                    }

                }
                if ($prod->measure == "100 Gram"){
                    $max = $prod->maximum_qty /100;
                    $qty_add = $qty /100;

                }else{
                    $max = $prod->maximum_qty;
                    $qty_add = $qty;
                }
                if ($max < $qty_item + $qty_add)
                {
                   return redirect()->back()->with('unsuccess',__('Maximum Quantity is:').' '.$prod->maximum_qty);
                }

            }

        }


        if(!empty($prod->license_qty))
        {
        $lcheck = 1;
            foreach($prod->license_qty as $ttl => $dtl)
            {
                if($dtl < 1)
                {
                    $lcheck = 0;
                }
                else
                {
                    $lcheck = 1;
                    break;
                }
            }
                if($lcheck == 0)
                {
                    return 0;
                }
        }
        if(empty($size))
        {
            if(!empty($prod->size))
            {
            $size = trim($prod->size[0]);
            }
            $size = str_replace(' ','-',$size);
        }

        if(empty($color))
        {
            if(!empty($prod->color))
            {
            $color = $prod->color[0];

            }
        }
        $color = str_replace('#','',$color);
        $oldCart = Session::has('cart') ? Session::get('cart') : null;
        $cart = new Cart($oldCart);
$status = 'processing';
        if (explode(" ", $date)[0] < Carbon::now(config('app.timezone_now'))->addDays($prod['ship']??0)->toDateString()){
            return redirect()->back()->with('unsuccess',__('Minimum Day from order is:').' '.Carbon::now(config('app.timezone_now'))->addDays($prod['ship'])->toDateString());
        }








        if(!empty($cart->items)){
            if(!empty($cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)])){

                $status = $cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['status'];
                if ($prod->measure != "100 Gram"){
                    $minimum_qty = (int)$prod->minimum_qty;
                }else{
                    $minimum_qty = ((int)$prod->minimum_qty)/100;
                }
                if($cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['qty'] < $minimum_qty ){
                    return redirect()->back()->with('unsuccess',__('Minimum Quantity is:').' '.$prod->minimum_qty);
                }
            }
            else{
                if($prod->minimum_qty != null){
                    if ($prod->measure != "100 Gram"){
                        $minimum_qty = (int)$prod->minimum_qty;
                    }else{
                        $minimum_qty = ((int)$prod->minimum_qty)/100;
                    }

                    if($qty < $minimum_qty){
                        return redirect()->back()->with('unsuccess',__('Minimum Quantity is:').' '.$prod->minimum_qty);
                    }
                }
            }
        }else{
            if ($prod->measure != "100 Gram"){
                $minimum_qty = (int)$prod->minimum_qty;
            }else{
                $minimum_qty = ((int)$prod->minimum_qty)/100;
            }


//            $minimum_qty = (int)$prod->minimum_qty;
            if($prod->minimum_qty != null){
                if($qty < $minimum_qty){
                    return redirect()->back()->with('unsuccess',__('Minimum Quantity is:').' '.$prod->minimum_qty);
                }
            }

        }





        $cart->addnum($prod, $prod->id, $qty, $size,$color,$size_qty,$size_price,$size_key,$keys,$values,$affilate_user, null, $status);
        if($cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['dp'] == 1)
        {
            return redirect()->back()->with('unsuccess',__('This item is already in the cart.'));
        }
        if($cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['stock'] < 0)
        {
            return redirect()->back()->with('unsuccess',__('Out Of Stock.'));
        }
        if($cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['size_qty'])
        {
            if($cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['qty'] > $cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['size_qty'])
            {
                return redirect()->back()->with('unsuccess',__('Out Of Stock.'));
            }
        }

        $cart->totalPrice = 0;
        foreach($cart->items as $data)

        $cart->totalPrice += $data['price'];
        $o_cart = json_decode($order->cart, true);

        $order->totalQty = $order->totalQty + $cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['qty'];
        $order->pay_amount = $order->pay_amount + $cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['price'];

        $prev_qty = 0;
        $prev_price = 0;

        if(!empty($o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)])){
            $prev_qty = $o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['qty'];
            $prev_price = $o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['price'];
            $status = $o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['status'];
        }

        $prev_qty += $cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['qty'];
        $prev_price += $cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['price'];
        $prev_status = $cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['status'];
//dd($o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)]);
        $o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)] = $cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)];
        $o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['qty'] = $prev_qty;
        $o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['price'] = $prev_price;
        $o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['date'] =$date;
        $o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['status'] = $status;
//        dd($o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)]);
//        dd($o_cart);
        $o_cart['totalPrice'] = $order->pay_amount;
        $order->cart = json_encode($o_cart);
        $order->update();
        return redirect()->back()->with('success',__('Successfully Added To Cart.'));
    }


    public function product_edit($id,$itemid,$orderid)
    {

        $product = Product::find($itemid);
        $order = Order::find($orderid);
        $cart = json_decode($order->cart, true);
        $data['productt'] = $product;
        $data['item_id'] = $id;
        $data['prod'] = $id;
        $data['order'] = $order;
        $data['item'] = $cart['items'][$id];
        $data['curr'] = $this->curr;

        return view('admin.order.edit-product',$data);
    }


    public function updatecart($id)
    {
        $order = Order::find($id);
        $date = $_GET['date'];
        $status = $_GET['status'];
        $id = $_GET['id'];
        $qty = $_GET['qty'];
        $size = str_replace(' ','-',$_GET['size']);
        $color = $_GET['color'];
        $size_qty = $_GET['size_qty'];
        $size_price = (double)$_GET['size_price'];
        $size_key = $_GET['size_key'];
        $affilate_user = isset($_GET['affilate_user']) ? $_GET['affilate_user'] : '0';
        $keys =  $_GET['keys'];
        $keys = explode(",",$keys);
        $values = $_GET['values'];
        $values = explode(",",$values);
        $prices = $_GET['prices'];
        $prices = explode(",",$prices);
        $keys = $keys == "" ? '' : implode(',',$keys);
        $values = $values == "" ? '' : implode(',',$values );

        $item_id = $_GET['item_id'];




        $size_price = ($size_price / $order->currency_value);
        $prod = Product::where('id','=',$id)->first(['id','sku', 'user_id','slug','name','photo','size','size_qty','size_price','color','price','stock','type','file','link','license','license_qty','measure','whole_sell_qty','whole_sell_discount','attributes','minimum_qty', 'maximum_qty']);


        if ($prod->measure == "100 Gram"){
            $qty =$qty/100;

        }


        if($prod->user_id != 0){
        $prc = $prod->price + $this->gs->fixed_commission + ($prod->price/100) * $this->gs->percentage_commission;
        $prod->price = round($prc,2);
        }
        if(!empty($prices)){
            if(!empty($prices[0])){
                foreach($prices as $data){
                    $prod->price += ($data / $order->currency_value);
                }
            }
        }

        if(!empty($prod->license_qty))
        {
        $lcheck = 1;
            foreach($prod->license_qty as $ttl => $dtl)
            {
                if($dtl < 1)
                {
                    $lcheck = 0;
                }
                else
                {
                    $lcheck = 1;
                    break;
                }
            }
                if($lcheck == 0)
                {
                    return 0;
                }
        }
        if(empty($size))
        {
            if(!empty($prod->size))
            {
            $size = trim($prod->size[0]);
            }
            $size = str_replace(' ','-',$size);
        }



        $order_cart = json_decode($order->cart, true);

        if(in_array($order_cart['items'][$item_id]['status'], ['declined', 'user_declined'])){
            return redirect()->back();
        }


        if ($prod['maximum_qty'] > 0){
            if (isset($order_cart['items']) && in_array($prod->id, array_column( array_column($order_cart['items'], 'item'), 'id'))){
                $qty_item = 0;
                foreach ($order_cart['items'] as $k => $item ){

                    if ($item['item']['id'] == $prod->id){
                        $qty_item += $item['qty'];
//                        break;
                    }
                }
                if ($prod->measure == "100 Gram"){
                    $max = $prod->maximum_qty /100;
                    $qty_add = $qty;

                }else{
                    $max = $prod->maximum_qty;
                    $qty_add = $qty;
                }
                if ($max < $qty_item + $qty_add - $order_cart['items'][$item_id]['qty'])
                {
                    return redirect()->back()->with('unsuccess',__('Maximum Quantity is:').' '.$prod->maximum_qty);
                }

            }

        }
//dd($order_cart['items'][$item_id],$order_cart['items'][$item_id]['item_price'], $qty);

        if($prod->minimum_qty != null){
            if ($prod->measure != "100 Gram"){
                $minimum_qty = (int)$prod->minimum_qty;
            }else{
                $minimum_qty = ((int)$prod->minimum_qty)/100;
            }
            if($qty < $minimum_qty){
                return redirect()->back()->with('unsuccess',__('Minimum Quantity is:').' '.$prod->minimum_qty);
            }
        }

        $order_cart['items'][$item_id]['qty'] = $qty;
        $order_cart['items'][$item_id]['price'] = $qty* $order_cart['items'][$item_id]['item_price'];

//
//
//        if(empty($color))
//        {
//            if(!empty($prod->color))
//            {
//            $color = $prod->color[0];
//
//            }
//        }
//        $color = str_replace('#','',$color);
//        $oldCart = Session::has('cart') ? Session::get('cart') : null;
//        $cart = new Cart($oldCart);



//        if(!empty($cart->items)){
//            if(!empty($cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)])){
//                $minimum_qty = (int)$prod->minimum_qty;
//                if($cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['qty'] < $minimum_qty ){
//                    return redirect()->back()->with('unsuccess',__('Minimum Quantity is:').' '.$prod->minimum_qty);
//                }
//            }
//            else{
//                if($prod->minimum_qty != null){
//                    if ($prod->measure != "100 Gram"){
//                        $minimum_qty = (int)$prod->minimum_qty;
//                    }else{
//                        $minimum_qty = ((int)$prod->minimum_qty)/100;
//                    }
//                    if($qty < $minimum_qty){
//                        return redirect()->back()->with('unsuccess',__('Minimum Quantity is:').' '.$prod->minimum_qty);
//                    }
//                }
//            }
//        }else{
//            if ($prod->measure != "100 Gram"){
//                $minimum_qty = (int)$prod->minimum_qty;
//            }else{
//                $minimum_qty = ((int)$prod->minimum_qty)/100;
//            }
//            if($prod->minimum_qty != null){
//                if($qty < $minimum_qty){
//                    return redirect()->back()->with('unsuccess',__('Minimum Quantity is:').' '.$prod->minimum_qty);
//                }
//            }
//        }
//        $cart->addnum($prod, $prod->id, $qty, $size,$color,$size_qty,$size_price,$size_key,$keys,$values,$affilate_user, $date, $status);
//
//        if($cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['dp'] == 1)
//        {
//            return redirect()->back()->with('unsuccess',__('This item is already in the cart.'));
//        }
//        if($cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['stock'] < 0)
//        {
//            return redirect()->back()->with('unsuccess',__('Out Of Stock.'));
//        }
//        if($cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['size_qty'])
//        {
//            if($cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['qty'] > $cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['size_qty'])
//            {
//                return redirect()->back()->with('unsuccess',__('Out Of Stock.'));
//            }
//        }

        $order_cart['totalPrice'] = 0;
        $order_cart['totalQty'] = 0;

        foreach($order_cart['items'] as $data){
            $order_cart['totalPrice'] += $data['price'];
            $order_cart['totalQty'] += $data['qty'];
        }


        //
//TODO  Petk ekac jamanak avelacnel logikan
        if ($order['shipping'] == 'shipto'){

            if (isset($order_cart['items']) ) {
                foreach ($order_cart['items'] as $key => $item) {
                    if (isset($item['date']))
                        $cart_items_group_by_date[$item['date']][$key] = $item;
                }
                ksort($cart_items_group_by_date, SORT_NUMERIC);
            }
            $delivery = count($cart_items_group_by_date)* ($order_cart['check_mkad'] == 0?700:1500);


        }else{
            $delivery = 0;
        }
        $order_cart['totalPrice']+=$delivery;
//TODO  Petk ekac jamanak avelacnel logikan, arden patrast

//        $o_cart = json_decode($order_cart, true);



//        if(!empty($o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)])){
//
//            $cart_qty = $cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['qty'];
//            $cart_price =  $cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['price'];
//
//            $prev_qty = $o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['qty'];
//            $prev_price = $o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['price'];
//
//            $temp_qty = 0;
//            $temp_price = 0;
//
//            if($o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['qty'] < $cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['qty']){
//
//                $temp_qty = $cart_qty - $prev_qty;
//                $temp_price = $cart_price - $prev_price;
//
//                $order->totalQty += $temp_qty;
//                $order->pay_amount += $temp_price;
//                $prev_qty += $temp_qty;
//                $prev_price += $temp_price;
//
//            }elseif($o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['qty'] > $cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['qty']){
//
//                $temp_qty = $prev_qty - $cart_qty;
//                $temp_price = $prev_price - $cart_price;
//
//                $order->totalQty -= $temp_qty;
//                $order->pay_amount -= $temp_price;
//                $prev_qty -= $temp_qty;
//                $prev_price -= $temp_price;
//
//            }
//
//        }
//        else{
//
//            $order->totalQty -= $o_cart['items'][$item_id]['qty'];
//
//            $order->pay_amount -= $o_cart['items'][$item_id]['price'];
//
//            unset($o_cart['items'][$item_id]);
//
//
//
//            $order->totalQty = $order->totalQty + $cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['qty'];
//            $order->pay_amount = $order->pay_amount + $cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['price'];
//
//            $prev_qty = 0;
//            $prev_price = 0;
//
//            if(!empty($o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)])){
//                $prev_qty = $o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['qty'];
//                $prev_price = $o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['price'];
//            }
//
//            $prev_qty += $cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['qty'];
//            $prev_price += $cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['price'];
//
//
//        }
//        $o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)] = $cart->items[$id.$size.$color.str_replace(str_split(' ,'),'',$values)];
//        $o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['qty'] = $prev_qty;
//        $o_cart['items'][$id.$size.$color.str_replace(str_split(' ,'),'',$values)]['price'] = $prev_price;
        $order_cart['totalPrice'] = $order['pay_amount'];
        $order->cart = json_encode($order_cart);
        $order->update();
        return redirect()->back()->with('success',__('Successfully Updated The Cart.'));

    }















    public function product_delete($id,$orderid)
    {


        $order = Order::find($orderid);
        $cart = json_decode($order->cart, true);

        $order->totalQty = $order->totalQty - $cart['items'][$id]['qty'];
        $order->pay_amount = $order->pay_amount - $cart['items'][$id]['price'];
        unset( $cart['items'][$id]);
        $order->cart = json_encode($cart);

        $order->update();


        return redirect()->back()->with('success',__('Successfully Deleted From The Cart.'));
    }

    public function order_items_status_update(Request $request)
    {
        $order = Order::find($request->order_id);
        $cart = json_decode($order->cart, true);

        if ($order && $cart['items'][$request->item_id]['status'] != 'pending' ){
            $cart['items'][$request->item_id]['status'] = $request->status;

            $order->cart = json_encode($cart);
            $order->update();
            $c = new \App\Http\Controllers\User\UserController();
            $c->changeOrdersStatusByItemStatuses([$order]);

            return response()->json(['order_item_status_update' => true]);
        }

        return false;
    }


}
