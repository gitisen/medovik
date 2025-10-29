<?php

namespace App\Http\Controllers\Vendor;

use App\{
    Models\Category,
    Models\Subcategory,
    Models\VendorOrder,
    Models\Verification,
    Models\Generalsetting
};
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Carbon\Carbon;
use Validator;

class VendorController extends VendorBaseController
{

    //*** GET Request
    public function index()
    {

        $data['days'] = "";
        $data['sales'] = "";
        Carbon::setLocale('ru'); // Set locale to Russian
        for($i = 0; $i < 30; $i++) {
            // $data['days'] .= "'".date("d M", strtotime('-'. $i .' days'))."',";
            $data['days'] .= "'".Carbon::now()->subDays($i)->translatedFormat('d M')."',";

            $data['sales'] .=  "'".VendorOrder::where('user_id','=',$this->user->id)->where('status','=','completed')->whereDate('created_at', '=', date("Y-m-d", strtotime('-'. $i .' days')))->count()."',";
        }
        $data['pproducts'] = Product::where('user_id','=',$this->user->id)->latest('id')->take(6)->get();
        $data['rorders'] = VendorOrder::where('user_id','=',$this->user->id)->latest('id')->take(10)->get();
        $data['user'] = $this->user;
        $data['pending'] = VendorOrder::where('user_id','=',$this->user->id)->where('status','=','pending')->get();
        $data['processing'] = VendorOrder::where('user_id','=',$this->user->id)->where('status','=','processing')->get();
        $data['completed'] = VendorOrder::where('user_id','=',$this->user->id)->where('status','=','completed')->get();
        return view('vendor.index',$data);
    }
    public function editPassiveStatus(Request $request)
    {
        $data['days'] = "";
        $data['sales'] = "";
        for($i = 0; $i < 30; $i++) {
            $data['days'] .= "'".date("d M", strtotime('-'. $i .' days'))."',";

            $data['sales'] .=  "'".VendorOrder::where('user_id','=',$this->user->id)->where('status','=','completed')->whereDate('created_at', '=', date("Y-m-d", strtotime('-'. $i .' days')))->count()."',";
        }
        $data['pproducts'] = Product::where('user_id','=',$this->user->id)->latest('id')->take(6)->get();
        $data['rorders'] = VendorOrder::where('user_id','=',$this->user->id)->latest('id')->take(10)->get();
        $data['user'] = $this->user;
        $data['pending'] = VendorOrder::where('user_id','=',$this->user->id)->where('status','=','pending')->get();
        $data['processing'] = VendorOrder::where('user_id','=',$this->user->id)->where('status','=','processing')->get();
        $data['completed'] = VendorOrder::where('user_id','=',$this->user->id)->where('status','=','completed')->get();

        $update_user_status=User::where('id',Auth::id())->update(['active_passive_satatus'=>0]);

        return view('vendor.index',$data);
    }
    public function editActiveStatus(Request $request)
    {
        $data['days'] = "";
        $data['sales'] = "";
        for($i = 0; $i < 30; $i++) {
            $data['days'] .= "'".date("d M", strtotime('-'. $i .' days'))."',";

            $data['sales'] .=  "'".VendorOrder::where('user_id','=',$this->user->id)->where('status','=','completed')->whereDate('created_at', '=', date("Y-m-d", strtotime('-'. $i .' days')))->count()."',";
        }
        $data['pproducts'] = Product::where('user_id','=',$this->user->id)->latest('id')->take(6)->get();
        $data['rorders'] = VendorOrder::where('user_id','=',$this->user->id)->latest('id')->take(10)->get();
        $data['user'] = $this->user;
        $data['pending'] = VendorOrder::where('user_id','=',$this->user->id)->where('status','=','pending')->get();
        $data['processing'] = VendorOrder::where('user_id','=',$this->user->id)->where('status','=','processing')->get();
        $data['completed'] = VendorOrder::where('user_id','=',$this->user->id)->where('status','=','completed')->get();
        $update_user_status=User::where('id',Auth::id())->update(['active_passive_satatus'=>1]);

        return view('vendor.index',$data);
    }

    public function profileupdate(Request $request)
    {
        // dd($request);
        //--- Validation Section
        $rules = [
               'shop_image.*'  => 'mimes:jpeg,jpg,png,svg',
               'photo'  => 'mimes:jpeg,jpg,png,svg',
               'shop_name' => 'min:2',
               'shop_details' => 'min:15',
               'cancel_time'  => 'required'
        ];


        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
          return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

        $user = User::findOrFail(Auth::id());

        $data = $request->all();

        if (isset($data['date_of_state_registration'])) {
            if ($data['date_of_state_registration'][2] != '.'){
                $data['date_of_state_registration'] = explode('-',$data['date_of_state_registration'])[2].'.'.explode('-',$data['date_of_state_registration'])[1].'.'.explode('-',$data['date_of_state_registration'])[0];
            }

            $data['date_of_state_registration']= Carbon::createFromFormat('d.m.Y', $data['date_of_state_registration']);
        }

        // $data['work_deys']=$request->work_deys;

        $data['shop_image']=json_decode($user->shop_image, true);

        if(isset($request->deleted_images)) {
            $deleted_images = json_decode($request->deleted_images, true);
            if(!empty($deleted_images)) {
                $data['shop_image'] = array_values(array_diff($data['shop_image'], $deleted_images));
            }
        }

        if ($file = $request->file('photo'))
        {
            $name = \PriceHelper::ImageCreateName($file);
            $file->move('assets/images/vendor',$name);

            if($user->photo != null)
            {
                if (file_exists(public_path().'/assets/images/vendor/'.$user->photo)) {
                    unlink(public_path().'/assets/images/vendor/'.$user->photo);
                }
            }
            $data['photo'] = $name;
        }

        if (is_array($request->shop_image) && $file = $request->file('shop_image'))
        {
            for ($i=0; $i < count($file); $i++)
            {
                $names = \PriceHelper::ImageCreateName($file[$i]);

                if (file_exists(public_path().'/assets/images/vendor/'.$names)) {
                    unlink(public_path().'/assets/images/vendor/'.$names);
                }

                $file[$i]->move('assets/images/vendor',$names);
                $data['shop_image'][] = $names;
            }
        }

        $user->update($data);
        $msg = 'Vendor Information Updated Successfully.';
        return response()->json($msg);
    }

    // Spcial Settings All post requests will be done in this method
    public function socialupdate(Request $request)
    {
        //--- Logic Section
        $input = $request->all();
        $data = $this->user;
        if ($request->f_check == ""){
            $input['f_check'] = 0;
        }
        if ($request->t_check == ""){
            $input['t_check'] = 0;
        }

        if ($request->g_check == ""){
            $input['g_check'] = 0;
        }

        if ($request->l_check == ""){
            $input['l_check'] = 0;
        }
        $data->update($input);
        //--- Logic Section Ends
        //--- Redirect Section
        $msg = __('Data Updated Successfully.');
        return response()->json($msg);
        //--- Redirect Section Ends

    }

    //*** GET Request
    public function profile()
    {
        $data = $this->user;
        $carb=Carbon::now()->format('Y-m-d');
        return view('vendor.profile',compact('data','carb'));
    }

    //*** GET Request
    public function ship()
    {
        $gs = Generalsetting::find(1);
        if($gs->vendor_ship_info == 0) {
            return redirect()->back();
        }
        $data = $this->user;
        return view('vendor.ship',compact('data'));
    }

    //*** GET Request
    public function banner()
    {
        $data = $this->user;
        return view('vendor.banner',compact('data'));
    }

    //*** GET Request
    public function social()
    {
        $data = $this->user;
        return view('vendor.social',compact('data'));
    }

    //*** GET Request
    public function subcatload($id)
    {
        $cat = Category::findOrFail($id);
        return view('load.subcategory',compact('cat'));
    }

    //*** GET Request
    public function childcatload($id)
    {
        $subcat = Subcategory::findOrFail($id);
        return view('load.childcategory',compact('subcat'));
    }

    //*** GET Request
    public function verify()
    {
        $data = $this->user;
        if($data->checkStatus())
        {
            return redirect()->back();
        }
        return view('vendor.verify',compact('data'));
    }

    //*** GET Request
    public function warningVerify($id)
    {
        $verify = Verification::findOrFail($id);
        $data = $this->user;
        return view('vendor.verify',compact('data','verify'));
    }

    //*** POST Request
    public function verifysubmit(Request $request)
    {
        //--- Validation Section
//        dd($request->all());

        $rules = [
              'attachments.*'  => 'required|mimes:jpeg,jpg,png,svg,txt,pdf,doc,docx,xls,xlsx,ppt,pptx|max:10000',
              'attachments'  => 'required',
            'text' => 'required',
        ];
        $customs = [
            'attachments.*.mimes' => __('Only jpeg, jpg, png, svg, txt, pdf, doc, docx, xls, xlsx, ppt, pptx are allowed'),
            'attachments.*.max' => __('Sorry! Maximum allowed size for an image is 10MB'),
        ];

        $validator = Validator::make($request->all(), $rules,$customs);

        if ($validator->fails()) {
          return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

        $data = new Verification();
        $input = $request->all();

        $input['attachments'] = '';
        $i = 0;
                if ($files = $request->file('attachments')){
                    foreach ($files as  $key => $file){
                        $name = \PriceHelper::ImageCreateName($file);
                        if($i == count($files) - 1){
                            $input['attachments'] .= $name;
                        }
                        else {
                            $input['attachments'] .= $name.',';
                        }

                        $file_style=explode('.',$name);
                            //jpeg,jpg,png,svg,txt,pdf,doc,docx,xls,xlsx,ppt,pptx
                        if ($file_style[1]=='png' || $file_style[1]=='jpeg' || $file_style[1]=='jpg' || $file_style[1]=='svg') {
                            $file->move('assets/images/attachments',$name);
                        } else {
                            $file->move('assets/files/verifi_file',$name);
                        }
                    $i++;
                    }
                }
        $input['status'] = 'Pending';
        $input['user_id'] = $this->user->id;
        if($request->verify_id != '0')
        {
            $verify = Verification::findOrFail($request->verify_id);
            $input['admin_warning'] = 0;
            $verify->update($input);
        }
        else{

            $data->fill($input)->save();
        }

        //--- Redirect Section
        $msg = '<div class="text-center"><i class="fas fa-check-circle fa-4x"></i><br><h3>'.__("Your Documents Submitted Successfully.").'</h3></div>';
        return response()->json($msg);
        //--- Redirect Section Ends
    }

}
