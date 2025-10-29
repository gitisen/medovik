<?php

namespace App\Http\Controllers\Auth\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Models\User;
// use Mail;
use Illuminate\Support\Facades\Mail;

class PDFController extends Controller
{
    public function vendorAgreementPDF($id) {
        $data = User::where('id',$id)->first();

        $users_in_that_day = User::where('created_at','like',date("Y-m-d", strtotime($data['created_at'])).'%')->where('is_vendor','=',2)->pluck('id');

        $create_date_reverse = date("Y/m/d", strtotime($data['created_at']));
        $number = 0;
        foreach ($users_in_that_day as $key => $value) {
            if ($value == $data['id']) {
                $number = $key + 1;
                break;
            }
        }
        if ($number == 0) {
            return false;
        }

        $pdf = App::make('dompdf.wrapper');
        $pdf->loadView('pdf.vendorAgreementPDF', array('data' => $data,'number' => $number))->setPaper('a4');
        $public_path = str_replace('../', '', public_path());

        // $path = 'storage/all/vendor_agreement_pdf/'.$create_date_reverse.'/';
        $path = 'assets/documents/'.$id.'/';

        if (!is_dir(dirname($public_path.$path.'1'))) {
            mkdir(dirname($public_path.$path.'1'), 0775, true);
        }

        $pdf->save($public_path.$path.$number.'.pdf');
        // return $path.$number.'.pdf';
        return array(
            "pdf_url"=>$public_path.$path.$number.'.pdf',
            "vendor_email"=>$data['email']
        );
        // return url($path.$number.'.pdf');
        // return $pdf->stream('vendorAgreementPDF.pdf');
    }

    public function vendorAgreementPDFEmailSending($id)
    {
        $vendorAgreementPDF = $this->vendorAgreementPDF($id);
        if ($vendorAgreementPDF == false) {
            return "error";
        }
        $pdf_url = $vendorAgreementPDF['pdf_url'];
        $vendor_email = $vendorAgreementPDF['vendor_email'];
        // dd($pdf_url);
        $mail_data = array(
            'text'=> '
                        <div>Уважаемый Клиент,</div>
                        <p>Вы успешно прошли регистрацию в нашей системе.</p>
                        <p>Для завершения процесса подключения и активации вашего аккаунта в системе Медовик, просим распечатать приложенный к письму договор, подписать его и отправить обратно на eмейл:</p>
                        <p>
                            <a href="mailto:info@medovik.store">info@medovik.store</a>
                        </p>
                        <p>После получения подписанного договора, Администратор Медовик верифицирует и активирует ваш аккаунт в системе.</p>
                        <p>Уведомление об активации вашего аккаунта придет на емейл, указанный при регистрации в системе Медовик.</p>
                        <p>После получения уведомления о добавлении вашего аккаунта в систему Медовик, вы можете активно пользоваться услугами маркетплейса.</p>
                        <p>Успешной работы!!!</p>
                        <p>Команда Медовик</p>
                    '
        );

        try {
            Mail::send('mails.vendorAgreementPDFEmail', $mail_data, function($message) use ($pdf_url,$vendor_email){
                $message->to($vendor_email,'Medovik')
                        ->bcc(config('mail.vendor_agreement_bcc_email'))
                        ->attach($pdf_url)
                        ->subject('Medovik registration');
                // $message->from(env('MAIL_USERNAME'),'Medovik');
            });

            return 'success';
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }
}
