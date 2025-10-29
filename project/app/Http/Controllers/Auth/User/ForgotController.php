<?php

namespace App\Http\Controllers\Auth\User;

use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request as Req;
use App\{Mail\ResetPasswordMail,
    Models\Generalsetting,
    Models\Notification,
    Models\User,
    Classes\GeniusMailer,
    Http\Controllers\Controller};
use Validator;

use Illuminate\{Http\Request, Support\Facades\Auth, Support\Facades\Hash, Support\Facades\Mail};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App;

class ForgotController extends Controller
{
    protected $language;

    public function __construct()
    {
        $this->num = 5;
        $this->count = 1;
        $this->User = User::get();
        $this->middleware('guest');
        $this->language = DB::table('languages')->where('is_default','=',1)->first();
        App::setLocale($this->language->name);
    }

    public function index(){
        return view('frontend.forget');
    }

    public function forgot(Request $request)
    {
//        dd($request->all());
        $rules = [
            'email' =>'required|email'
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }


        // dd($request->all());
        $input =  $request->all();

        if (User::where('email',$request->email)->where('email_verified', 'yes')->count() > 0) {
            // user found
              $user = User::where('email',$request->email)->where('email_verified', 'yes')->first();
              $token = md5(time().$user->name.$user->email);
              $input['email_token'] = $token;
              $user->update($input);

            $resetLink = route('user.change.token',$token);
            Mail::to( $request->email)->send(new ResetPasswordMail($resetLink));

            return response()->json(array('ok'  => 1 ));

            //--- sms api send Section
//            $randomNumber = rand(config('app.rand_min'),config('app.rand_max'));
//            $client = new Client();
//            $headers = [
//                'Content-Type' => 'application/xml'
//            ];
//            $request_send = new Req('GET', 'https://smsc.ru/sys/send.php?login='.config('phone.SMSC_LOGIN').'&psw='.config('phone.SMSC_PASSWORD').'&phones=+37477889664&mes=your verification code is '.$randomNumber.'', $headers);
//            $request_blance = new Req('GET', 'https://smsc.ru/sys/balance.php?login='.config('phone.SMSC_LOGIN').'&psw='.config('phone.SMSC_PASSWORD').'' , $headers);
//            $request_send_cost = new Req('GET', 'https://smsc.ru/sys/send.php?login='.config('phone.SMSC_LOGIN').'&psw='.config('phone.SMSC_PASSWORD').'&phones=+37477889664&mes=sms price&cost=1' , $headers);
//
//            $res_send_cost = $client->sendAsync($request_send_cost)->wait();
//            $res_balance = $client->sendAsync($request_blance)->wait();
//            $just_send = $client->sendAsync($request_send)->wait();
//
//            $status_send=explode(' ',$just_send->getBody()->getContents());
//            $request_send_cost=explode(' ',$res_send_cost->getBody()->getContents());
//            $exp_balance=explode('.',$res_balance->getBody()->getContents());
//
//            //--- sms api send Section Ends
//
//            if ($status_send[0] == 'OK')
//            {
//                if ($request_send_cost[0] >= $exp_balance[0])
//                {
//                    return view('frontend.verify');
//                }else{
//                    User::where('id',$user->id)->update(['phone_code'=>$randomNumber]);
//                    Session::put('phonecode', $randomNumber);
//                    Session::put('userid', $user->id);
//                    Session::put('count_click', config('app.count_num'));
//                    Session::put('count_cl_sub', config('app.count_subm'));
////                    return view('frontend.verify');
//                    return response()->json(array('ok'  => 1 ));
////                    return response()->json(array('errors'  => 66 ));
//                }
//            }

//            return response()->json(__('Verification Link Sent Successfully!. Please Check your email.'));
        }
        else{
            // user not found
//      return redirect()->back()->with(array('errors' => [ 0 => __('No Account Found With This Phone.') ]));
            return response()->json(array('errors' => [ 0 => __('No Account Found With This Phone.') ]));
        }
    }

    public function phoneVerifyFormView()
    {
        return view('frontend.verify');
    }

    public function showChangePassForm($token)
    {
        if($token){
            if( User::where('email_token', $token)->exists() ){
                return view('user.changepass',compact('token'));
            }
        }
    }

    public function changepass(Request $request)
    {
        $token = $request->file_token;
        $admin =  User::where('email_token', $token)->first();
        if($admin){
            if ($request->cpass){
                if (Hash::check($request->cpass, $admin->password)){
                    if ($request->newpass == $request->renewpass){
                        $input['password'] = Hash::make($request->newpass);
                    }else{
                        return response()->json(array('errors' => [ 0 => __('Confirm password does not match.') ]));
                    }
                }else{
                    return response()->json(array('errors' => [ 0 => __('Current password does not match.') ]));
                }
            }
            $admin->email_token = null;
            $admin->update($input);

            $msg = __('Successfully changed your password.').'<a href="'.route('front.index').'?forgot=success"> '.__('Login Now').'</a>';
            return response()->json($msg);
        }else{
            return response()->json(array('errors' => [ 0 => __('Invalid Token.') ]));
        }
    }



    public function phoneVerifyForm(Request $request)
    {


        $session_user_id = Session::get('userid');
        $rules = [
            'phone_code' => 'required|min:4|max:4',
        ];
        $randomNumberNew = rand(config('app.rand_min'),config('app.rand_max'));
        if(isset($request->count_sub) && $request->count_sub == $this->num && intval($request->count_sub) == Session::get('count_cl_sub')){
            User::where('id',$session_user_id)->update(['phone_code'=>null]);
            Session::forget('count_click');
            Session::forget('phonecode');
            Session::forget('userid');
            Session::forget('count_cl_sub');
            return response()->json(array('errors_code' => 2));
        }
//        $count_submit;
        $count_submit= $this->count;
        if(isset($request->count_sub)){
            $session_count=Session::get('count_cl_sub') + 1;
            Session::put('count_cl_sub',$session_count);
            $count_submit=$count_submit + $request->count_sub;
        }
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('errors_code' => $validator->getMessageBag()->toArray(),'count_submit'=>$count_submit));
        }


        $this->User->where('id',$session_user_id)->first();
        $session_user_phone_code =Session::get('phonecode');
        $check_user = $this->User->where('id',$session_user_id)->first();
        $check_code = $this->User->where('id',$session_user_id)->where('phone_code',$request->phone_code)->first();

        // if (is_null($check_user) || is_null($check_user->updated_at)) {
        //     return response()->json(array('errors_code' => 2));
        // }
        if (Carbon::now(config('app.timezone_now'))->addMinutes(-3) > $check_user->updated_at and !is_null($check_user->phone_code) ) {
            User::where('id',$session_user_id)->update(['phone_code'=>null]);
            // Session::forget('count_click');
            Session::forget('phonecode');
            // Session::forget('userid');
            return response()->json(array('errors_code' => 4));
        }
        if (is_null($check_user->phone_code)) {
            return response()->json(array('errors_code' => 3,'count_submit'=>$count_submit));
        }
        if (is_null($check_code)) {
            return response()->json(array('errors_code' => 1,'count_submit'=>$count_submit));
        }


        $authuser =  User::where('id',$session_user_id)->where('phone_code',$request->phone_code)->update(['phone_verifi'=>'yes']);
        $user=  $this->User->where('id',$session_user_id)->first();
        Session::forget('userid');
        Session::forget('phonecode');
        Session::push('code', $request->phone_code);
        Auth::login($user);



        return response()->json(1);

    }

    public function verifyWithEmail($token)
    {

        $gs = Generalsetting::findOrFail(1);

        if($gs->is_verification_email == 1)
        {
            $user = User::where('email_token','=',$token)->first();

            if(isset($user))
            {
                $user->email_verified = 'Yes';

                $verify = $user->verifies()->first();

                if ($verify) {
                    $verify->status = 'Verified';

                    $verify->save();
                }

                $user->update();
                $notification = new Notification;
                $notification->user_id = $user->id;
                $notification->save();

                Session::push('code', $token);

                Auth::login($user);
                return redirect()->route('user-reset')->with('success',__('Email Verified Successfully'));
            }
        }
        else {
            return redirect()->back();
        }
    }

}
