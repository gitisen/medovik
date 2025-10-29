<?php

namespace App\Helpers;

class StatusHelper
{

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

}
