<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Verification;

use Illuminate\Http\Request;
use Datatables;
use Illuminate\Support\Facades\Mail;

class VerificationController extends AdminBaseController
{
    //*** JSON Request
    public function datatables($status)
    {
        if($status == 'Pending'){
            $datas = Verification::where('status','=','Pending')->orderby('id','desc')->get();
        }
        else{
           $datas = Verification::where('status','!=','Pending')->orderby('id','desc')->get();
        }

         return Datatables::of($datas)
                            ->addColumn('name', function(Verification $data) {
                                $name = isset($data->user->owner_name) ? $data->user->owner_name : "";
                                return  $name;
                            })
                            ->addColumn('email', function(Verification $data) {
                                $name = isset($data->user->email) ? $data->user->email : __('Removed');
                                return  $name;
                            })
                            ->editColumn('text', function(Verification $data) {
                                $details = mb_strlen($data->text,'UTF-8') > 250 ? mb_substr($data->text,0,250,'UTF-8').'...' : $data->text;
                                return  $details;
                            })
                            ->addColumn('status', function(Verification $data) {
                                $class = $data->status == 'Pending' ? '' : ($data->status == 'Verified' ? 'drop-success' : 'drop-danger');
                                $s = $data->status == 'Verified' ? 'selected' : '';
                                $ns = $data->status == 'Declined' ? 'selected' : '';
                                $current_value = __( $data->status );


                                return '<div class="action-list"><select class="select-verification process select vendor-droplinks '.$class.'">'.
                                 '<option value="'. route('admin-vr-st',['id1' => $data->id, 'id2' => 'Pending']).'" '.$s.'>'.__("Pending").'</option>'.
                                '<option value="'. route('admin-vr-st',['id1' => $data->id, 'id2' => 'Verified']).'" '.$s.'>'.__("Verified").'</option>'.
                                '<option value="'. route('admin-vr-st',['id1' => $data->id, 'id2' => 'Declined']).'" '.$ns.'>'.__("Declined").'</option></select><div class="nice-select process select-mobile droplinks '.$class.'" tabindex="0"><span class="current">'.$current_value.'</span><ul class="list"><li data-value="'. route('admin-vr-st',['id1' => $data->id, 'id2' => 'Pending']).'" class="option">'.__("Pending").'</li><li data-value="'. route('admin-vr-st',['id1' => $data->id, 'id2' => 'Verified']).'" class="option">'.__("Verified").'</li><li data-value="'. route('admin-vr-st',['id1' => $data->id, 'id2' => 'Declined']).'" class="option">'.__("Declined").'</li></ul></div></div>';
                            })
                            ->addColumn('action', function(Verification $data) {
                                return '<div class="action-list">
                                            <a href="' . route('admin-vendor-show',$data->user_id) . '" >
                                            <i class="fas fa-eye"></i></a>
                                            <a href="javascript:;" data-href="' . route('admin-vr-delete',$data->id) . '" data-toggle="modal" data-target="#confirm-delete" class="delete">
                                            <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </div>';
                            })
                            ->rawColumns(['status','action'])
                            ->toJson(); //--- Returning Json Data To Client Side
    }

    public function verificatons($slug)
    {
        if($slug == 'all'){
            return view('admin.verify.index');
        }else if($slug == 'pending'){
            return view('admin.verify.pending');
        }

    }

    public function show()
    {
        $data[0] = 0;
        $id = $_GET['id'];
        $prod1 = Verification::findOrFail($id);
        $prod = explode(',', $prod1->attachments);
        if(count($prod))
        {
            $data[0] = 1;
            $data[1] = $prod;
            $data[2] = $prod1->text;
            $data[3] = ''.route('admin-vr-st',['id1' => $prod1->id, 'id2' => 'Verified']).'';
            $data[4] = ''.route('admin-vr-st',['id1' => $prod1->id, 'id2' => 'Declined']).'';
        }
        return response()->json($data);
    }


    public function edit($id)
    {
        $data = Order::find($id);
        return view('admin.order.delivery',compact('data'));
    }


    //*** POST Request
    public function update(Request $request, $id)
    {
        //--- Logic Section
        $data = Order::findOrFail($id);

        $input = $request->all();


        // Then Save Without Changing it.
            $input['status'] = "completed";
            $data->update($input);
            //--- Logic Section Ends

        //--- Redirect Section
        $msg = __('Status Updated Successfully.');
        return response()->json($msg);
        //--- Redirect Section Ends

    }


    //*** GET Request
    public function status($id1,$id2)
    {
        $verification = Verification::findOrFail($id1);
        $verification->status = $id2;
        $verification->update();
        $vendor = User::find($verification->user_id);
        $msg[0] = __('Status Updated Successfully.');
        try {
            $mail_data = array(
                'text'=>'<div>Ваш статус поменялся на ' . __($id2) . '</div>'
            );
            if ($id2 == 'Verified') {
                $mail_data['text'] .= '
                    <p>Вы можете активно пользоваться услугами маркетплейса.</p>
                    <p>Успешной работы!!!</p>
                    <p>Команда Медовик</p>
                ';
            }
            elseif ($id2 == "Declined") {
                $mail_data['text'] .= '
                    <p>Вы можете активно пользоваться услугами маркетплейса.</p>
                    <p>Успешной работы!!!</p>
                    <p>Команда Медовик</p>
                ';
            }
            Mail::send('mails.vendor-verified', $mail_data, function($message) use ($vendor, $id2){
                $message->to($vendor->email,'Medovik')
                ->subject(__($id2));
                // $message->from(env('MAIL_USERNAME'),'Medovik');
            });
            return response()->json($msg);
        } catch (\Exception $e) {
            // dd($e->getMessage());
            // return $e->getMessage();
        }
        //--- Redirect Section
        
        return response()->json($msg);
        //--- Redirect Section Ends

    }

    //*** GET Request
    public function destroy($id)
    {
        $data = Verification::findOrFail($id);
        $photos =  explode(',',$data->attachments);
        foreach($photos as $photo){
            try {
                if (file_exists('/assets/images/attachments/'.$photo)){
                    unlink('/assets/images/attachments/'.$photo);
                }
            } catch (\Exception $e) {
                //throw $e;
            }
        }
        $data->delete();
        //--- Redirect Section
        $msg = __('Data Deleted Successfully.');
        return response()->json($msg);
        //--- Redirect Section Ends

    }

}
