<?php

namespace App\Http\Controllers\Auth\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\Session;

use Validator;
use App\Models\User;
use App\Helpers\Phonehelp;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request as Req;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest', ['except' => ['logout', 'userLogout']]);
    }

    public function login(Request $request)
    {
        //--- Validation Section
        $rules = [
                  'email'   => 'required',
                  'password' => 'required'
                ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
          return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

      // Attempt to log the user in
      $email= $request->email;
      $check_ban=User::where('email',$email)->first();

      if (is_null($check_ban)) {
        return response()->json(array('errors' => [ 0 => __('Аккаунт не найден.') ]));
      }


      // dd($check_ban->is_vendor, $check_ban->verifies->count() > 0, !$check_ban->verifies->count());
//        if (($check_ban->verifies->count() > 0 && $check_ban->verifies[0]->status != 'Verified') || !$check_ban->verifies->count()) {
//          return response()->json(array('errors' => [ 0 => __('Ваша электронная почта не подтверждена ') ]));
//        }

        if ($check_ban->email_verified !== 'Yes') {
            return response()->json(array('errors' => [ 0 => __('Ваша электронная почта не подтверждена ') ]));
        }

        if ($check_ban->is_vendor === 1){
            return response()->json(array('errors' => [ 0 => __('Ваш аккаунт деактивирован') ]));
        }

      if (Auth::attempt(['email' => $email, 'password' => $request->password])) {

          if (!is_null($check_ban)) {

              Auth::login($check_ban);

//              if ($check_ban->phone_verifi=='yes') {
//                  Auth::login($check_ban);
//              }else{
//                  Auth::logout();
//                  //--- sms api send Section
//                  $randomNumber = rand(config('app.rand_min'),config('app.rand_max'));
//                  $client = new Client();
//                  $headers = [
//                      'Content-Type' => 'application/xml'
//                  ];
//                  $request_send = new Req('GET', 'https://smsc.ru/sys/send.php?login='.config('phone.SMSC_LOGIN').'&psw='.config('phone.SMSC_PASSWORD').'&phones=+37477889664&mes=your verification code is '.$randomNumber.'', $headers);
//                  $request_blance = new Req('GET', 'https://smsc.ru/sys/balance.php?login='.config('phone.SMSC_LOGIN').'&psw='.config('phone.SMSC_PASSWORD').'' , $headers);
//                  $request_send_cost = new Req('GET', 'https://smsc.ru/sys/send.php?login='.config('phone.SMSC_LOGIN').'&psw='.config('phone.SMSC_PASSWORD').'&phones=+37477889664&mes=sms price&cost=1' , $headers);
//
//                  $res_send_cost = $client->sendAsync($request_send_cost)->wait();
//                  $res_balance = $client->sendAsync($request_blance)->wait();
//                  $just_send = $client->sendAsync($request_send)->wait();
//
//                  $status_send=explode(' ',$just_send->getBody()->getContents());
//                  $request_send_cost=explode(' ',$res_send_cost->getBody()->getContents());
//                  $exp_balance=explode('.',$res_balance->getBody()->getContents());
//
//                  //--- sms api send Section Ends
//                  if ($status_send[0] == 'OK')
//                  {
//
//
//                      if ($request_send_cost[0] >= $exp_balance[0])
//                      {
//
//                          return response()->json(11);
//                      }else{
//
//                          User::where('id',$check_ban->id)->update(['phone_code'=>$randomNumber]);
//                          Session::put('phonecode', $randomNumber);
//                          Session::put('userid', $check_ban->id);
//                          Session::put('count_click', config('app.count_num'));
//                          Session::put('count_cl_sub', config('app.count_subm'));
//                          Auth::logout();
//                          return response()->json(array('errors'  => 66 ));
//                      }
//                  }
//              }
          }
          if ($check_ban->ban==1)
          {
              return response()->json(array('errors' => [ 0 => __('Your Account Has Been Banned.') ]));
          }
          // if(Auth::user()->email_verified == 'No')
          // {
          //   Auth::logout();
          //   return response()->json(array('errors' => [ 0 => __('Your Email is not Verified!') ]));
          // }
          if(Auth::user()->ban == 1)
          {
            Auth::logout();
            return response()->json(array('errors' => [ 0 => __('Your Account Has Been Banned.') ]));
          }

          if(empty($request->auth_modal))
          {
            if(!empty($request->modal))
            {
              if(!empty($request->vendor))
              {
                if(Auth::user()->is_vendor == 2)
                {
                  return response()->json(route('vendor.dashboard'));
                }
                else {
                  return response()->json(route('user-package'));
                }
              }
            return response()->json(1);

            }
          }
          return response()->json(redirect()->intended(route('user-dashboard'))->getTargetUrl());
      }

      return response()->json(array('errors' => [ 0 => __('Credentials Doesn\'t Match !') ]));
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }

}
