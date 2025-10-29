<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Mail\VendorDocumentMail;
use App\Models\VendorDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App;
use Illuminate\Support\Facades\Mail;

class DocumentController extends Controller
{
    protected $language;

    public function __construct()
    {
        $this->language = DB::table('admin_languages')->where('is_default','=',1)->first();
        App::setLocale($this->language->name);
    }

    public function index()
    {
        $vendor = \Auth::user();
        $documents = VendorDocument::where('vendor_id', $vendor->id)->get();
        return view('vendor.document.index')->with(compact('documents'));
    }

    public function uploadDocumentByVendor(Request $request)
    {
        if ($request->hasFile('vendor_doc')) {
            $document = $request->file('vendor_doc');
            $docpath = 'assets/images/vendor';
            $docfilename = $document->getClientOriginalName();
            $docname = pathinfo($docfilename, PATHINFO_FILENAME);
            $document->move($docpath, $docfilename);
            $documents[] = ['vendor_id' => \Auth::user()->id, 'url' => '/' . $docpath . '/' . $docfilename, 'name' => $docname];
            $fullPath = '/' . $docpath . '/' . $docfilename;

            VendorDocument::insert($documents);

            Mail::to('info@medovikoff.store')->send(new VendorDocumentMail($fullPath,\Auth::user()->email));
        }

        return redirect()->back();
    }
}
