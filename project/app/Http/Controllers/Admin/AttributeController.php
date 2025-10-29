<?php

namespace App\Http\Controllers\Admin;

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

class AttributeController extends AdminBaseController
{
    public function attrCreateForCategory($catid) {
      $data = Category::findOrFail($catid);
      $type = 'category';
      return view('admin.attribute.create', compact('data', 'type'));
    }

    public function attrCreateForSubcategory($subcatid) {
      $data = Subcategory::findOrFail($subcatid);
      $type = 'subcategory';
      return view('admin.attribute.create', compact('data', 'type'));
    }

    public function attrCreateForChildcategory($childcatid) {
      $data = Childcategory::findOrFail($childcatid);
      $type = 'childcategory';
      return view('admin.attribute.create', compact('data', 'type'));
    }

    public function attrCreateForProduct() {
        //$data = Product::findOrFail($id);
        $type = 'product';
        return view('admin.attribute.create', compact( 'type'));
    }

    public function store(Request $request) {
        //--- Validation Section
      $rules = [
          'name' => [
              'required',
              /*function ($attribute, $value, $fail) {
                  if (strtolower($value) == 'color' || strtolower($value) == 'size' || mb_strtolower($value) == 'цвет' ) {
                      $fail(__('Attribute name cannot be color and size.'));
                  }
              },*/
          ],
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
        $prod = Product::find(Session::get('prod_id'));
//
//      if ($prod)
//        $in['attributable_id'] = $prod->id;


      $newAttr = Attribute::create($in);
//      dd($newAttr);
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


//        dd(json_decode($prod->attributes, true), $request->all());
//        dd($attr, $in);


//            foreach ($attributes as &$value) {
//                foreach ($value['options'] as &$option) {
//                    $option['price'] = ((int)$option['price']);
////                    $option['price'] = abs((int)$option['price']);
//                }
//            }
//            $jsonAttr = json_encode($attributes);







//        dd($attr, $newAttr, $newOpts);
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
//        dd(json_decode($prod->attributes, true));

//        dd(json_decode($prod->attributes));

        //--- Redirect Section
        $msg = __('New Data Added Successfully.');
        //Redirect::back()->withErrors($Validator)->withInput($request->all());
        $return = [
            'attribute_data' => $newAttr,
            'attribute_options' => $newOpts
        ];

        return response()->json($return);
        /*return response()->json($msg);*/
        //--- Redirect Section Ends
    }

    public function manage(Request $request, $id)
    {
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
    }

    public function attrEditForProduct()
    {
        //$data = Product::findOrFail($id);
        $type = 'product';
        return view('admin.attribute.edit', compact('type'));
    }

    public function edit($id) {
      $data['attr'] = Attribute::find($id);
       // dd($data['attr']);
      return view('admin.attribute.edit', compact( 'data'));
    }

    public function update(Request $request, $id) {
      //--- Validation Section
//       dd($request->all());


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

      //////////////////////////////////////////////////
      $price = 0;
      $status = 0;
//      dd($request->all());
      foreach ($request->options as $key => $option) {
          $price = 0;
          if(isset($request->optionsprice)){
              if (isset($request->optionsprice[$key]))
              $price = $request->optionsprice[$key];
          }
          if(isset($request->optionsstatus)){
              if (isset($request->optionsstatus[$key]))
              $status = $request->optionsstatus[$key]??null;
          }
          $arr = ['attribute_id'=>$id,'name' => $option,'price'=>$price,'show_status'=>$status];
          $newAttrOpt[] = $arr;

      }
      AttributeOption::insert($newAttrOpt);
      /////////////////////////////////////////////



      //--- Redirect Section
      /*$msg = __('New Data Added Successfully.');
      return response()->json($msg);*/
      //--- Redirect Section Ends

        $return = [
            'attribute_data' => $attr,
            'attribute_options' => $newAttrOpt
        ];

        return response()->json($return);
    }

    public function options($id) {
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
