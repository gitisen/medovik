<?php

namespace App\Http\Controllers\Auth\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Validator;
use Illuminate\Support\Facades\DB;
use App;

class LoginController extends Controller
{
    protected $language;

    public function __construct()
    {
      $this->middleware('guest:admin', ['except' => ['logout']]);
      $this->language = DB::table('admin_languages')->where('is_default','=',1)->first();
      App::setLocale($this->language->name);
    }

    public function showForm()
    {
      return view('admin.login');
    }


    public function login(Request $request)
    {
        //--- Validation Section
        $rules = [
                  'email'   => 'required|email',
                  'password' => 'required'
                ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
          return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

      // Attempt to log the user in
      if (Auth::guard('admin')->attempt(['email' => $request->email, 'password' => $request->password], $request->remember)) {
        // if successful, then redirect to their intended location
        return response()->json(redirect()->intended(route('admin.dashboard'))->getTargetUrl());
      }

      // if unsuccessful, then redirect back to the login with the form data
          return response()->json(array('errors' => [ 0 => 'Credentials Doesn\'t Match !' ]));
    }


    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect('/');
    }
}
