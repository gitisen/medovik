<?php

namespace App\Http\Controllers\User;

use App\{
    Models\Order,
    Models\FavoriteSeller,
    Models\PaymentGateway,
    Models\VendorOrder,
    Models\Customeraddresses,
};

use Illuminate\{Http\Request, Support\Facades\Hash, Support\Facades\Session};
use Carbon\Carbon;
use Validator;
use Illuminate\Support\Facades\Auth;


class UserController extends UserBaseController
{

    public function index()
    {

        if (Session::has('guest_user')){
            Session::forget('guest_user');
            return redirect()->route('front.cart');
        }

        $user = $this->user;
        if ($user->is_vendor) {
            return redirect()->route('vendor.dashboard');
        }

        $arr =  ['pending','processing','completed','user_declined', 'declined','on delivery'];
        $user->refresh();
        $orders = $user->orders;
        // $items = (json_decode($user->orders()->whereId(350)->first()->cart, true))['items'];

        // $this->changeOrdersStatusByItemStatuses($orders);   // esi es em pajkel vor avtomat sax ordern@ useri chsarqi panding HAMLET
        $user->refresh();
        return view('user.dashboard',compact('user'));
    }

    public function profile()
    {
        $user = $this->user;
        if ($user->is_vendor) {
            return redirect()->route('front.cart');
        }
        $all_address=Customeraddresses::where('user_id',Auth::id())->get();
        $carb=Carbon::now()->format('Y-m-d');
        // dd($all_address);
        return view('user.profile',compact('user','all_address','carb'));
    }

    public function profileupdate(Request $request)
    {
        if ($request->item_id && Customeraddresses::where('id', $request->item_id)->where('user_id', \auth()->id())){
            Customeraddresses::find($request->item_id)->delete();
            $msg = __('Successfully deleted your Address');
            return redirect()->back()->with('del',$msg);
        }
        if ($request->new_address && $request->new_address=='for_num') {
            $rules =[
                'index'=>'required',
                'address'=>'required',
                'kodhouse'=>'nullable',
                'name'=>'required',
                'mkad'=>'required',
            ];
            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
              return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
            }
            $def_city=$request->city='Москва';
            $user_address=Customeraddresses::create([
                'user_id'=>Auth::id(),
                'name'=>$request->name,
                'city'=>$def_city,
                'kodhouse'=>$request->kodhouse,
                'index'=>$request->index,
                'address'=>$request->address,
                'mkad'=>$request->mkad
            ]);

            $msg = __('Successfully updated your profile');
            return response()->json(['success' => 1, 'message' => $msg]);
        }
        if ($request->new_address && $request->new_address=='five_num') {
            $rules =[
                'index'=>'required',
                'address'=>'required',
                'kodhouse'=>'nullable',
                'name'=>'required',
            ];
            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
              return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
            }
            $def_city=$request->city='Москва';
            $user_address=Customeraddresses::where('user_id',$request->user_id)->where('id',$request->id)->update([

                'name'=>$request->name,
                'city'=>$def_city,
                'kodhouse'=>$request->kodhouse,
                'index'=>$request->index,
                'address'=>$request->address,
                'mkad'=>$request->mkad
            ]);
            $msg = __('Successfully updated your profile');
            return response()->json(['success' => 1, 'message' => $msg]);
        }
        if (isset($request->delete_fild) && $request->delete_fild=='666' && isset($request->item_id)) {
           $delete_fild_address=Customeraddresses::where('id',$request->item_id)->delete();
           $user = $this->user;
           $all_address=Customeraddresses::where('user_id',Auth::id())->get();
           return view('user.profile',compact('user','all_address'));
        }
        if (isset($request->singlebox)) {
            $var;
            if ($request->ischeck=='true') {
                $var=1;
            }else{
                $var=0;
            }
            $updatesatus=Customeraddresses::where('id',$request->id)->update(['address_status'=>$var]);
            return response()->json($updatesatus);
        }
        if (isset($request->main_form) && $request->main_form == '12') {
            $rules =[
                'email' => 'required|unique:users,email,'.$this->user->id,
                'postal_code'=>'required',
                'address'=>'required',
                'date'=>'required',
                // 'phone'=>'required',
                'name'=>'required',
            ];
            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
              return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
            }
            $input = $request->all();
            $input['date'] = Carbon::createFromFormat('m/d/Y', $input['date'])->format('Y/m/d');
            // $input['phone'] = '+7'.$input['phone'];
            unset($input['phone']);

            $data = $this->user;
            $data->update($input);
            $msg = __('Successfully updated your profile');
            return response()->json(['success' => 1, 'message' => $msg]);
        }

    }

    public function resetform()
    {
        return view('user.reset');
    }

    public function reset(Request $request)
    {

        if (Session::has('code')){
            $rules =
                [
                    'newpass' => 'required|min:8|max:20',
                    'renewpass' => 'required|min:8|max:20',
                ];
        }else{
            $rules =
                [
                    'cpass' => 'required|min:2|max:20',
                    'newpass' => 'required|min:8|max:20',
                    'renewpass' => 'required|min:8|max:20',
                ];
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
          return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        $user = $this->user;

        if ($request->cpass){
            if (Hash::check($request->cpass, $user->password)){
                if ($request->newpass == $request->renewpass){
                    $input['password'] = Hash::make($request->newpass);
                }else{
                    return response()->json(array('errors' => [ 0 => __('Confirm password does not match.') ]));
                }
            }else{
                return response()->json(array('errors' => [ 0 => __('Current password does not match.') ]));
            }
        }else{

                if ($request->newpass == $request->renewpass){
                    $input['password'] = Hash::make($request->newpass);
                    Session::forget('code');
                }else{
                    return response()->json(array('errors' => [ 0 => __('Confirm password does not match.') ]));
                }
        }

        $user->update($input);
        $msg = __('Successfully changed your password');
        return response()->json($msg);
    }

    public function loadpayment($slug1,$slug2)
    {
        $data['payment'] = $slug1;
        $data['pay_id'] = $slug2;
        $data['gateway'] = '';
        if($data['pay_id'] != 0) {
            $data['gateway'] = PaymentGateway::findOrFail($data['pay_id']);
        }
        return view('load.payment-user',$data);
    }

    public function favorite($id1,$id2)
    {
        $fav = new FavoriteSeller();
        $fav->user_id = $id1;
        $fav->vendor_id = $id2;
        $fav->save();
        $data['icon'] = '<i class="icofont-check"></i>';
        $data['text'] = __('Favorite');
        return response()->json($data);
    }

    public function favorites()
    {
        $user = $this->user;
        $favorites = FavoriteSeller::where('user_id','=',$user->id)->get();
        return view('user.favorite',compact('user','favorites'));
    }


    public function favdelete($id)
    {
        $wish = FavoriteSeller::findOrFail($id);
        $wish->delete();
        return redirect()->route('user-favorites')->with('success',__('Successfully Removed The Seller.'));
    }

    public function affilate_code()
    {
        $user = $this->user;
        return view('user.affilate.affilate-program',compact('user'));
    }


    public function affilate_history()
    {
        $user = $this->user;
        $affilates = Order::where('status','=','completed')->where('affilate_users','!=',null)->get();
        $final_affilate_users = array();
        $i = 0;
        foreach($affilates as $order){
            $affilate_users = json_decode($order->affilate_users,true);
            foreach($affilate_users as $key => $auser){
                if($auser['user_id'] == $user->id){
                    $final_affilate_users[$i]['customer_name'] = $order->customer_name;
                    $final_affilate_users[$i]['product_id'] = $auser['product_id'];
                    $final_affilate_users[$i]['charge'] = \PriceHelper::showOrderCurrencyPrice(($auser['charge'] * $order->currency_value),$order->currency_sign);

                    $i++;
                }
            }
        }
        return view('user.affilate.affilate-history',compact('user','final_affilate_users'));
    }


    public function changeOrdersStatusByItemStatuses($orders)
    {
//        $arr_statuses = [];
        foreach ($orders as $order){
            $arr_statuses = [];
            $items = (json_decode($order->cart, true))['items'];
            $status = 'declined';
            if (count($items) == 1){
                $status = reset($items)['status'];
            }else{
                foreach ($items as $item)
                {
                    if (isset($item['status']))
                    {
                        if (!in_array($item['status'],$arr_statuses))
                            array_push($arr_statuses, $item['status']);
                    }
                }
//                dd($arr_statuses);
                if (count($items) == 1){
                    $status = reset($arr_statuses)['status'];
                }else{
                    switch (true) {
                        case in_array('pending',$arr_statuses):
                            $status = 'processing';
                            break;
                        case in_array('processing',$arr_statuses):
                            $status = 'processing';
                            break;
                        case in_array('on delivery',$arr_statuses):
                            $status = 'on delivery';
                            break;
                        case  in_array('completed',$arr_statuses):
                            $status = 'completed';
                            break;
                    }
                }
            }
//            if ($status != $order->status){
                VendorOrder::where('order_id', '=', $order->id)->update(['status' => $status]);
                $order->update([
                    'status' => $status,
                ]);
                $order->refresh();
//            }

        }
//dd(123);
        return $orders;
    }

    public function profileupdateItem(Request $request)
    {
//        dd($request->all());
        if ($request->item_id && Customeraddresses::where('id', $request->item_id)->where('user_id', \auth()->id())){
//dd(123);
            Customeraddresses::where('user_id', \auth()->id() )->update(['address_status'=> 0]);
            $add = Customeraddresses::find($request->item_id);
            $add->address_status = 1;
            $add->update();
//            Customeraddresses::find($request->item_id)->update(['address_status'=> 1]);
//            dd($add);
            $msg = __('Successfully changed your default Address');
            return redirect()->back()->with('del',$msg);

        }
    }


}
