<?php

namespace App\Http\Controllers\Auth\User;

use App\{
    Models\User,
    Classes\GeniusMailer,
    Http\Controllers\Controller
};

use Illuminate\{
  Http\Request,
  Support\Facades\Hash
};
use Auth;
use Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request as Req;
use App;

class PhoneVerifyController extends Controller
{
    protected $num;
    protected $count;
    protected $User;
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
        if ($user->is_vendor) {

            if ($user->is_vendor == 2) {
				(new PDFController)->vendorAgreementPDFEmailSending($user->id);
			}
            return response()->json(['success' => 1, 'is_vendor' => 1, 'message' => __('Аккаунт создан. Вы получите по почте инструкции по верификации.')]);
        }
		Auth::login($user);
		return response()->json(['success' => 1, 'is_vendor' => 0]);

	}

    public function phoneVerifisec(Request $request)
    {
        if (Session::get('count_click') > 0) {
            $session_count=Session::get('count_click')-1;
            Session::put('count_click',$session_count);
            $randomNumberNew = rand(config('app.rand_min'),config('app.rand_max'));

            $us_id=Session::get('userid');
            $user = User::find($us_id);
            $user_phone = $user->phone;

            $client = new Client();
            $headers = [
                'Content-Type' => 'application/xml'
            ];
            $request_send = new Req('GET', 'https://smsc.ru/sys/send.php?login='.config('phone.SMSC_LOGIN').'&psw='.config('phone.SMSC_PASSWORD').'&phones='.$user_phone.'&mes=youre new verification code is '.$randomNumberNew.'', $headers);
            $request_blance = new Req('GET', 'https://smsc.ru/sys/balance.php?login='.config('phone.SMSC_LOGIN').'&psw='.config('phone.SMSC_PASSWORD').'' , $headers);
            $request_send_cost = new Req('GET', 'https://smsc.ru/sys/send.php?login='.config('phone.SMSC_LOGIN').'&psw='.config('phone.SMSC_PASSWORD').'&phones='.$user_phone.'&mes=sms price&cost=1' , $headers);

            $res_send_cost = $client->sendAsync($request_send_cost)->wait();
            $res_balance = $client->sendAsync($request_blance)->wait();
            $just_send = $client->sendAsync($request_send)->wait();

            $status_send=explode(' ',$just_send->getBody()->getContents());
            $request_send_cost=explode(' ',$res_send_cost->getBody()->getContents());
            $exp_balance=explode('.',$res_balance->getBody()->getContents());
            // dd($status_send[0] == 'ok');
            if ($status_send[0] == 'OK'){
                if ($request_send_cost[0] >= $exp_balance[0]) {
                    return response()->json(11);
                }else{
                    User::where('id',$us_id)->update(['phone_code'=>$randomNumberNew]);
                    Session::put('phonecode', $randomNumberNew);
                    return response()->json(12);
                }
            }

            return response()->json(11);

        }else{
          if (Session::get('count_click') == 0) {
            Session::forget('count_click');
            Session::forget('phonecode');
            Session::forget('userid');
            return response()->json(10);
          }

          return response()->json(1);
        }



    }
    public function phoneVerifi()
    {
        if (Session::has('language'))
        {
            $langg = DB::table('languages')->find(Session::get('language'));
        }
        else
        {
            $langg = DB::table('languages')->where('is_default','=',1)->first();
        }
        // dd(Session::get('language'), app()->getLocale());
        return view('frontend.phoneverifi');
    }

}
