<?php

namespace App\Http\Controllers\Auth\User;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use App\{Mail\RegisterFormMail,
    Models\User,
    Models\Notification,
    Classes\GeniusMailer,
    Models\Generalsetting,
    Http\Controllers\Controller};
use App\Models\Verification;
use Illuminate\Http\Request;
use Auth;
use Validator;
use Illuminate\Validation\Rule;
use GuzzleHttp\Psr7\Request as Req;
use GuzzleHttp\Client;
use Carbon\Carbon;

class RegisterController extends Controller
{

    public function register(Request $request)
    {
        $gs = Generalsetting::findOrFail(1);

        if($gs->is_capcha == 1)
        {
            $rules = [
                'g-recaptcha-response' => 'required|captcha'
            ];
            $customs = [
                'g-recaptcha-response.required' => "Please verify that you are not a robot.",
                'g-recaptcha-response.captcha' => "Captcha error! try again later or contact site admin..",
            ];
            $validator = Validator::make($request->all(), $rules, $customs);
            if ($validator->fails()) {
                return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
            }
        }
        // $num='+7';
        // if (isset($request->phone)) {
        // 	$request->merge(['phone'=>$num.$request->phone]);
        // }

        $num='+7';
        if (isset($request->phone)) {
            $request->merge(['phone'=>$num.$request->phone]);
        }

        //--- Validation Section
        if (isset($request->sign)) {
            $rules = [
                'name'=>'required|min:2|max:80',
                'phone' => 'required|min:12|max:12|unique:users,phone,NULL,id,phone_verifi,yes',
                'email'=>'required|regex:/(.+)@(.+)\.(.+)/i|max:255|unique:users,email,NULL,id,phone_verifi,yes',
                //	'address'=>'required',
                'password'=>'required|confirmed|min:8|max:20',
                // 'password' => ['required','confirmed', 'min:8', 'max:20'],
                'agre' => 'required'
            ];
        }else{
            $rules = [
                // 'name'                              =>'required',
                'confectionery_name_full'			=>'required|min:2',
//                'ogrn'								=>'sometimes|min:13|max:15|unique:users,ogrn,NULL,id,phone_verifi,yes',
//                'inn'								=>'required|min:10|max:12|unique:users,inn,NULL,id,phone_verifi,yes',
                'ogrn'								=>'sometimes|min:13|max:15',
                'inn'								=>'required|min:10|max:12',
                // 'okved'								=>'required',
                // 'date_of_state_registration'		=>'required',
                'legal_address'						=>'required|min:4',
                'actual_address'					=>'required|min:4',
                'phone'								=>'required|min:12|max:12',
                'email'                             => 'required|email|unique:users,email',
                'password'                          =>'required|confirmed|min:8|max:20',
                'agre'                              =>'required'
            ];
        }

        if ($request->has('keep')){
             $rules['kpp'] = 'required|min:4';
        }

        $validator = Validator::make($request->all(), $rules, ['email.required' => __('validation.required_email')]);
        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }

        $request['date_of_state_registration'] = Carbon::parse($request->date_of_state_registration)->toDateString();

        //--- Validation Section Ends
        if(isset($request->agre) && $request->agre == 1)
        {
            // Delete existing but not verified user
            User::where('email', $request->email)->where('phone_verifi', 'no')->delete();

            $randomNumber = rand(config('app.rand_min'),config('app.rand_max'));
            $user = new User;
            $input = $request->all();
            $input['phone_code']=$randomNumber;
            $input['phone']=$request->phone;
            $input['password'] = bcrypt($request['password']);
            $token = md5(time().$request->name.$request->email);
            $input['verification_link'] = $token;
            $input['affilate_code'] = md5($request->name.$request->email);

            $user->fill($input)->save();
            Verification::create(['user_id' => $user->id, 'status' => 'Pending']);

            if(!empty($request->vendor))
            {
                // $input['is_vendor'] = 2;
                $user->is_vendor = 2;
                $user->save();
            }

            if($gs->is_verification_email == 1)
            {
                $to = $request->email;
                $token = md5(time().$request->name.$request->email);

                Mail::to($to)->send(new RegisterFormMail($token));
                return response()->json(2);
            } else {

                $user->email_verified = 'Yes';

                $user->update();
                $notification = new Notification;
                $notification->user_id = $user->id;
                $notification->save();
                // return response()->json(1);
                // Welcome Email For User

                $data = [
                    'to' => $user->email,
                    'type' => "new_registration",
                    'cname' => $user->name,
                    'oamount' => "",
                    'aname' => "",
                    'aemail' => "",
                    'onumber' => "",
                ];
                $client = new Client();
                $headers = [
                    'Content-Type' => 'application/xml'
                ];
                $message = sprintf('Вход в ЛК: код %d ООО Медея Маркетплейс Medovik.Store', $randomNumber);
                $request_send = new Req('GET', 'https://smsc.ru/sys/send.php?login='.config('phone.SMSC_LOGIN').'&psw='.config('phone.SMSC_PASSWORD').'&phones='.$user->phone.'&mes='.$message.'', $headers);
                $request_blance = new Req('GET', 'https://smsc.ru/sys/balance.php?login='.config('phone.SMSC_LOGIN').'&psw='.config('phone.SMSC_PASSWORD').'' , $headers);
                $request_send_cost = new Req('GET', 'https://smsc.ru/sys/send.php?login='.config('phone.SMSC_LOGIN').'&psw='.config('phone.SMSC_PASSWORD').'&phones=+37498477801&mes=sms price&cost=1' , $headers);

                $res_send_cost = $client->sendAsync($request_send_cost)->wait();
                $res_balance = $client->sendAsync($request_blance)->wait();
                $just_send = $client->sendAsync($request_send)->wait();

                $status_send=explode(' ',$just_send->getBody()->getContents());
                $request_send_cost=explode(' ',$res_send_cost->getBody()->getContents());
                $exp_balance=explode('.',$res_balance->getBody()->getContents());
                // dd($status_send[0] == 'OK');
                if ($status_send[0] == 'OK'){
                    if ($request_send_cost[0] >= $exp_balance[0]) {
                        if (isset($request->sign)) {
                            Auth::login($user);
                        }
                    }else{
                    }
                }
                $lastuser=$user->refresh();
                User::where('id',$lastuser->id)->update(['phone_code'=>$randomNumber]);
                Session::put('phonecode', $randomNumber);
                Session::put('userid', $lastuser->id);
                Session::put('count_click', config('app.count_num'));
                return response()->json(1);
            }
        }
        if (isset($request->sign)) {

            $randomNumber = rand(config('app.rand_min'),config('app.rand_max'));
            $client = new Client();
            $headers = [
                'Content-Type' => 'application/xml'
            ];
            $message = sprintf('Вход в ЛК: код %d ООО Медея Маркетплейс Medovik.Store', $randomNumber);
            $request_send = new Req('GET', 'https://smsc.ru/sys/send.php?login='.config('phone.SMSC_LOGIN').'&psw='.config('phone.SMSC_PASSWORD').'&phones='.$user->phone.'&mes='.$message.'', $headers);
            $request_blance = new Req('GET', 'https://smsc.ru/sys/balance.php?login='.config('phone.SMSC_LOGIN').'&psw='.config('phone.SMSC_PASSWORD').'' , $headers);
            $request_send_cost = new Req('GET', 'https://smsc.ru/sys/send.php?login='.config('phone.SMSC_LOGIN').'&psw='.config('phone.SMSC_PASSWORD').'&phones=+37498477801&mes=sms price&cost=1' , $headers);

            $res_send_cost = $client->sendAsync($request_send_cost)->wait();
            $res_balance = $client->sendAsync($request_blance)->wait();
            $just_send = $client->sendAsync($request_send)->wait();

            $status_send=explode(' ',$just_send->getBody()->getContents());
            $request_send_cost=explode(' ',$res_send_cost->getBody()->getContents());
            $exp_balance=explode('.',$res_balance->getBody()->getContents());
            // dd($status_send[0] == 'ok');
            // dd($status_send[0]);
            if ($status_send[0] == 'OK'){

                if ($request_send_cost[0] >= $exp_balance[0]) {
                    return response()->json(1);
                }else{

                    $user = new User;
                    $input = $request->all();
                    $input['phone_code']=$randomNumber;
                    $input['name']=$request->name;
                    $input['phone']=$request->phone;
                    $input['password'] = bcrypt($request['password']);
                    $input['email']=$request->email;
                    $input['address']=$request->address;
                    $user->fill($input)->save();
                    $lastuser=$user->refresh();
                    User::where('id',$lastuser->id)->update(['phone_code'=>$randomNumber]);
                    Session::put('phonecode', $randomNumber);
                    Session::put('userid', $lastuser->id);
                    Session::put('count_click', config('app.count_num'));
                    Session::put('count_cl_sub', config('app.count_subm'));

                    return response()->json(1);
                }
            }

        }

    }

    public function token($token)
    {
        $gs = Generalsetting::findOrFail(1);

        if($gs->is_verification_email == 1)
        {
            $user = User::where('verification_link','=',$token)->first();
            if(isset($user))
            {
                $user->email_verified = 'Yes';

//                $verify = $user->verifies()->first();
//
//                if ($verify) {
//                    $verify->status = 'Verified';
//
//                    $verify->save();
//                }

                $user->update();
                $notification = new Notification;
                $notification->user_id = $user->id;
                $notification->save();

                // Welcome Email For User

                $data = [
                    'to' => $user->email,
                    'type' => "new_registration",
                    'cname' => $user->name,
                    'oamount' => "",
                    'aname' => "",
                    'aemail' => "",
                    'onumber' => "",
                ];
                $mailer = new GeniusMailer();
                //	$mailer->sendAutoMail($data);


                Auth::login($user);
                return redirect()->route('vendor.doc.index')->with('success',__('Email Verified Successfully'));
            }
        }
        else {
            return redirect()->back();
        }
    }
}
