<?php

namespace App\Http\Controllers\Vendor;

use App\{Helpers\AttributeHelper,
    Models\Category,
    Models\Attribute,
    Models\Product,
    Models\Subcategory,
    Models\Childcategory,
    Models\AttributeOption
};
use Illuminate\{
    Support\Str,
    Http\Request
};
use Session;
use Validator;

class AttributeController extends VendorBaseController
{

    public function attrCreateForProduct($id =null)
    {
        //$data = Product::findOrFail($id);
        $type = 'product';
        return view('vendor.attribute.create', compact('type', 'id'));
    }

    public function store(Request $request)
    {
        //--- Validation Section
        $rules = [
            'name' => 'required',
            'options' => ['required',
                function ($options, $value, $fail) {
                    if (AttributeHelper::array_has_dupes($value)) {
                        $fail(__('Options name cannot be duplicate.'));
                    }
                },
            ],
            'options.*' => 'required'
        ];
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

        //--- Logic Section
        $in = $request->all();
        $in['attributable_id'] = $request->product_id ?? null;


        if ($request->id) {
            $prod = Product::find($request->id);
//            $in['attributable_id'] = $prod->id;
        }



        if ($request->type == 'product') {
            $in['attributable_type'] = 'App\Models\Product';
        }
        $in['input_name'] = Str::slug($request->name, '_', 'ru');

        if (request()->has('price_status')) {
            $in['price_status'] = 1;
        } else {
            $in['price_status'] = 0;
        }

        if (request()->has('details_status')) {
            $in['details_status'] = 1;
        } else {
            $in['details_status'] = 0;
        }

        $prod = Product::find(\Session::get('prod_id'));
        if ($prod)
        $in['attributable_id'] = $prod->id;

        $newAttr = Attribute::create($in);
        //--- Logic Section Ends

        $newOpts = [];
        $opts = $request->options;
        foreach ($opts as $key => $opt) {
            $attrOpt = new AttributeOption;
            $attrOpt->attribute_id = $newAttr->id;
            $attrOpt->name = $opt;
            $attrOpt->save();
            $newOpts[] = $attrOpt;
        }

        if ($prod) {

            $attr = json_decode($prod->attributes, true);

            $prod_new_attr['name'] = $newAttr['name'];
            $prod_new_attr['id'] = $newAttr['id'];
            $prod_new_attr['price_status'] = $newAttr['price_status'];
            $prod_new_attr['details_flag'] = $newAttr['details_status'];

            foreach ($newOpts as $opt) {
                $prod_new_attr['options'][$opt['name']]['option_name'] = $opt['name'];
                $prod_new_attr['options'][$opt['name']]['option_show_check'] = "0";
                $prod_new_attr['options'][$opt['name']]['price'] = 0;
            }
            $attr[$prod_new_attr['name']] = $prod_new_attr;

            $prod->attributes = json_encode($attr);
            $prod->save();
        }
        //--- Redirect Section
        $msg = __('New Data Added Successfully.');
        //Redirect::back()->withErrors($Validator)->withInput($request->all());
        // dd($request->all());
        $return = [
            'attribute_data' => $newAttr,
            'attribute_options' => $newOpts
        ];

        if ($request->id){
            $prod  = Product::find($request->id);
            if ($prod){
                $attr = json_decode($prod['attributes'], true);
//        dd($attr);
                $attr[$request->name]['name'] = $request->name;
                $attr[$request->name]['id'] = (string)$newAttr['id'];
                $attr[$request->name]['price_status'] = "1";
                $attr[$request->name]['details_flag'] = "1";
                $attr[$request->name]['name'] = $request->name;
//        $attr[$request->name]['options'] = $request->name;

                foreach ($newOpts as $option){
                    $attr[$request->name]['options'][$option['name']]['option_name'] =$option['name'];
                    $attr[$request->name]['options'][$option['name']]['option_show_check'] ='0';
                    $attr[$request->name]['options'][$option['name']]['price'] =0;
                }
//        dd($attr);
                $prod['attributes'] = json_encode($attr);
                $prod->update();
            }
        }
//        dd($prod);







//        dd($newAttr, $newOpts, $attr);
        return response()->json($return);
        /*return response()->json($msg);*/
        //--- Redirect Section Ends
    }

    /*public function manage(Request $request, $id) {
      if ($request->type == 'category') {
        $data['data'] = Category::find($id);
      }
      if ($request->type == 'subcategory') {
        $data['data'] = Subcategory::find($id);
      }
      if ($request->type == 'childcategory') {
        $data['data'] = Childcategory::find($id);
      }
      $data['type'] = $request->type;
      return view('admin.attribute.manage', $data);
    }*/

    public function attrEditForProduct()
    {
        //$data = Product::findOrFail($id);
        $type = 'product';
        return view('vendor.attribute.edit', compact('type'));
    }

    public function edit($id)
    {
        $data['attr'] = Attribute::find($id);
        return view('vendor.attribute.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
//        dump($request->all());
        //--- Validation Section
        $rules = [
            'name' => 'required',
            'options' => ['required',
                function ($options, $value, $fail) {
                    if (AttributeHelper::array_has_dupes($value)) {
                        $fail(__('Options name cannot be duplicate.'));
                    }
                },
            ],
            'options.*' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

        $attr = Attribute::find($id);
        $attr->name = $request->name;
        $attr->input_name = Str::slug($request->name, '_', 'ru');

        if (request()->has('price_status')) {
            $attr->price_status = 1;
        } else {
            $attr->price_status = 0;
        }

        if (request()->has('details_status')) {
            $attr->details_status = 1;
        } else {
            $attr->details_status = 0;
        }

        $attr->save();

        $attrOpts = AttributeOption::where('attribute_id', $id);
        $attrOpts->delete();
        $newAttrOpt = [];
        /////////////////////////////////
        $price = 0;
        $status = 0;
//        dd($request->optionsprice);
        foreach ($request->options as $key => $option) {
            $price = 0;
//            if(isset($request->optionsprice)){
            if($request->optionsprice && isset($request->optionsprice[$key])){
                $price = $request->optionsprice[$key];
            }
//            if(isset($request->optionsstatus)){
            if($request->optionsstatus && isset($request->optionsstatus[$key])){
                $status = $request->optionsstatus[$key];
            }
            $arr = ['attribute_id'=>$id,'name' => $option,'price'=>$price,'show_status'=>$status];
            $newAttrOpt[] = $arr;
            // $newOpt->save();
            // $newAttrOpt[] = $newOpt;
        }
        AttributeOption::insert($newAttrOpt);
        ////////////////////////////////////////
        //--- Redirect Section
        /*$msg = __('New Data Added Successfully.');
        return response()->json($msg);*/
        //--- Redirect Section Ends

        $return = [
            'attribute_data' => $attr,
            'attribute_options' => $newAttrOpt
        ];
//        dd($return);
        return response()->json($return);
    }

    public function options($id)
    {
        $options = AttributeOption::where('attribute_id', $id)->get();
        return response()->json($options);
    }

    public function destroy($id)
    {
        $attr = Attribute::find($id);
        $attr->attribute_options()->delete();
        $attr->delete();

        //--- Redirect Section
        Session::flash('success', __('Data deleted successfully!'));
        return back();
        //--- Redirect Section Ends
    }

    public function attrPriceUpdate(Request $request)
    {
        $attr_id = $request->input('attr_id');
        $option_name = $request->input('option_name');
        $option_val = $request->input('option_val');
//        dd($attr_id, $option_name, $option_val);

        $options = AttributeOption::where('attribute_id', $attr_id)->where('name', $option_name)->update(
            ['price' => $option_val ]
        );

    }

}
