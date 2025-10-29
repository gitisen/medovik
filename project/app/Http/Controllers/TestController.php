<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TestController extends Controller
{
    public function add_date_and_status_in_orders()
    {
        $orders = Order::get();
        foreach ($orders as $order){
            $cart = json_decode($order->cart, true);
            $new_items = [];
            if (isset($cart['items'])){

                foreach ($cart['items'] as $key => $item)
                {
                    //json_decode($item, true);

                    if ( isset($item) && !isset($item['date']))
                    {
                        $item['date'] = '2022-12-12 14:40-14:50';

                    }

                    if (isset($item) && !isset($item['status']))
                    {
                        $item['status'] = 'pending';
                    }
                    $new_items[$key] = $item;

                }
                $cart['items'] = $new_items;
                $order->cart = json_encode($cart);
                $order->update();

            }


        }

    }

    public static function changeItemSstatusFromOrderStatus($orders)
    {
        foreach ($orders as $order){


            $cart = json_decode($order->cart, true);
            $new_items = [];
            if (isset($cart['items'])){

                foreach ($cart['items'] as $key => $item)
                {

                    if (!in_array($item['status'], ['declined', 'user_declined'])){
                        $item['status'] = $order->status;
                    }
                    $new_items[$key] = $item;

                }
                $cart['items'] = $new_items;
                $order->cart = json_encode($cart);
                $order->update();
            }

        }
    }

    public function test_emails() {
        $id2 = 'test';
        $mail_data = array(
            'text'=>'<div>Ваш статус поменялся на ' . __($id2) . '</div>'
        );

        $mail_data['text'] .= '
            <p>Вы можете активно пользоваться услугами маркетплейса.</p>
            <p>Успешной работы!!!</p>
            <p>Команда Медовик</p>
        ';
        Mail::send('mails.vendor-verified', $mail_data, function($message) use ($id2){
            $message->to('muradyanhasmik07@gmail.com','Medovik')
            ->subject(__($id2));
        });
        dd(1);
    }




}







//$cart['items'][$request->item_id]['status'] = $request->status;
//
//$order->cart = json_encode($cart);
//$order->update();
