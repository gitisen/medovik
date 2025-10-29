<?php

namespace App\Http\Controllers\Admin;

use App\{Models\Allergen,
    Models\AllergensProduct,
    Models\NutritionalValue,
    Models\Product,
    Models\Gallery,
    Models\Category,
    Models\Currency,
    Models\Attribute,
    Models\Subcategory,
    Models\Childcategory,
    Models\AttributeOption
};
use Illuminate\{Http\Request, Support\Facades\DB, Support\Str};

use Image;
use Validator;
use Datatables;

class ProductController extends AdminBaseController
{
    //*** JSON Request
    public function datatables(Request $request)
    {
        if ($request->type == 'all') {
            $datas = Product::whereProductType('normal')->latest('id')->get();
        } else if ($request->type == 'deactive') {
            $datas = Product::whereProductType('normal')->whereStatus(0)->latest('id')->get();
        }

        //--- Integrating This Collection Into Datatables
            return Datatables::of($datas)
            ->editColumn('name', function (Product $data) {
                $name = mb_strlen($data->name, 'UTF-8') > 29 ? mb_substr($data->name, 0, 29, 'UTF-8') . '...' : $data->name;
                $id3 =  $data->sku ;
                $vendor_name = $data->checkVendor();
                return
                '<div class="product_total_wrapper">
                <span class="product_name">'.$name.'</span>
                <span class="sku_wrapper"><span>' . __("Sku:").' ' .'</span><a href="' . route('front.product', $data->slug) . '" target="_blank" class="product_link">'.$id3.'</a></span>
                <span class="vendor_wrapper">'.$vendor_name.'</span>
                </div>';
                })
            ->editColumn('price', function (Product $data) {
                $price = $data->price;
                return \PriceHelper::showAdminCurrencyPrice($price);
            })
            ->addColumn('action', function (Product $data) {
                return ' <div class="action-list flex-column" >
                        <button class="open_action_cont"> ' . __("Actions") . '<i class="fas fa-chevron-down"></i></button>
                            <div class="action_cont d-none">
                                <a href="' . route('admin-prod-edit', $data->id) . '"> <i class="fas fa-edit"></i> ' . __("Edit") . '</a>
                                <a href="javascript" class="set-gallery" data-toggle="modal" data-target="#setgallery"><input type="hidden" value="' . $data->id . '"><i class="fas fa-eye"></i> ' . __("View Gallery") . '</a>
                                <a data-href="' . route('admin-prod-feature', $data->id) . '" class="feature" data-toggle="modal" data-target="#modal2"> <i class="fas fa-star"></i> ' . __("Highlight") . '</a>
                                <a href="javascript:;" data-href="' . route('admin-prod-delete', $data->id) . '" data-toggle="modal" data-target="#confirm-delete" class="delete"><i class="fas fa-trash-alt"></i> ' . __("Delete") . '</a>
                            </div>
                        </div>';
            })
            ->addColumn('status', function (Product $data) {
                $class = $data->status == 1 ? 'drop-success' : 'drop-danger';
                $s = $data->status == 1 ? 'selected' : '';
                $ns = $data->status == 0 ? 'selected' : '';
                $current_value = $data->status == 1 ? __('Activated') : __('Deactivated');

                return '<div class="action-list">
                <select class="select-product select_change process select droplinks ' . $class . '"><option data-val="1" value="' . route('admin-prod-status', ['id1' => $data->id, 'id2' => 1]) . '" ' . $s . '>' . __("Activated") . '</option><option data-val="0" value="' . route('admin-prod-status', ['id1' => $data->id, 'id2' => 0]) . '" ' . $ns . '>' . __("Deactivated") . '</option></select><div class="nice-select process select-mobile droplinks '.$class.'" tabindex="0"><span class="current">'.$current_value.'</span><ul class="list"><li data-value="'. route('admin-prod-status',['id1' => $data->id, 'id2' => 1]).'" class="option activated '.$s.'">'.__("Activated").'</li><li data-value="'. route('admin-prod-status',['id1' => $data->id, 'id2' => 0]).'" class="option deactivated '.$ns.'">'.__("Deactivated").'</li></ul></div></div>';
            })
            ->rawColumns(['name', 'status', 'action'])
            ->toJson(); //--- Returning Json Data To Client Side
    }

    //*** JSON Request
    public function catalogdatatables()
    {
        $datas = Product::where('is_catalog', '=', 1)->orderBy('id', 'desc');

        //--- Integrating This Collection Into Datatables
        return Datatables::of($datas)
            ->editColumn('name', function (Product $data) {
                $name = mb_strlen($data->name, 'UTF-8') > 29 ? mb_substr($data->name, 0, 29, 'UTF-8') . '...' : $data->name;
                $id = '<small>' . __("ID") . ': <a href="' . route('front.product', $data->slug) . '" target="_blank">' . sprintf("%'.08d", $data->id) . '</a></small>';
                $id3 = $data->type == 'Physical' ? '<small class="ml-2"> ' . __("SKU") . ': <a href="' . route('front.product', $data->slug) . '" target="_blank">' . $data->sku . '</a>' : '';
                return $name . '<br>' . $id . $id3 . $data->checkVendor();
            })
            ->editColumn('price', function (Product $data) {
                $price = $data->price * $this->curr->value;
                return \PriceHelper::showAdminCurrencyPrice($price);
            })
            ->editColumn('stock', function (Product $data) {
                $stck = (string)$data->stock;
                if ($stck == "0")
                    return __("Out Of Stock");
                elseif ($stck == null)
                    return __("Unlimited");
                else
                    return $data->stock;
            })
            ->addColumn('status', function (Product $data) {
                $class = $data->status == 1 ? 'drop-success' : 'drop-danger';
                $s = $data->status == 1 ? 'selected' : '';
                $ns = $data->status == 0 ? 'selected' : '';
                return '<div class="action-list"><select class="process select droplinks ' . $class . '"><option data-val="1" value="' . route('admin-prod-status', ['id1' => $data->id, 'id2' => 1]) . '" ' . $s . '>' . __("Activated") . '</option><option data-val="0" value="' . route('admin-prod-status', ['id1' => $data->id, 'id2' => 0]) . '" ' . $ns . '>' . __("Deactivated") . '</option>/select></div>';
            })
            ->addColumn('action', function (Product $data) {
                return '<div class="godropdown"><button class="go-dropdown-toggle">  ' . __("Actions") . '<i class="fas fa-chevron-down"></i></button><div class="action-list"><a href="' . route('admin-prod-edit', $data->id) . '"> <i class="fas fa-edit"></i> ' . __("Edit") . '</a><a href="javascript" class="set-gallery" data-toggle="modal" data-target="#setgallery"><input type="hidden" value="' . $data->id . '"><i class="fas fa-eye"></i> ' . __("View Gallery") . '</a><a data-href="' . route('admin-prod-feature', $data->id) . '" class="feature" data-toggle="modal" data-target="#modal2"> <i class="fas fa-star"></i> ' . __("Highlight") . '</a><a href="javascript:;" data-href="' . route('admin-prod-catalog', ['id1' => $data->id, 'id2' => 0]) . '" data-toggle="modal" data-target="#catalog-modal"><i class="fas fa-trash-alt"></i> ' . __("Remove Catalog") . '</a></div></div>';
            })
            ->rawColumns(['name', 'status', 'action'])
            ->toJson(); //--- Returning Json Data To Client Side
    }

    public function productscatalog()
    {
        return view('admin.product.catalog');
    }

    public function index()
    {
        return view('admin.product.index');
    }

    /*public function types(){
        return view('admin.product.create.physical');
    }*/

    public function deactive()
    {
        return view('admin.product.deactive');
    }


    public function productsettings()
    {
        return view('admin.product.settings');
    }


    //*** GET Request
    public function create()
    {
        $categories = Category::all();
        $sign = $this->curr;
        return view('admin.product.create.physical', compact('categories', 'sign'));
    }

    //*** GET Request
    public function status($id1, $id2)
    {
        $data = Product::findOrFail($id1);
        $data->status = $id2;
        $data->update();
        //--- Redirect Section
        $msg = __('Status Updated Successfully.');
        return response()->json($msg);
        //--- Redirect Section Ends
    }


    //*** POST Request
    public function uploadUpdate(Request $request, $id)
    {

        //--- Validation Section
        $rules = [
            'image' => 'required',
        ];
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }

        $data = Product::findOrFail($id);

        //--- Validation Section Ends
        $image = $request->image;
        list($type, $image) = explode(';', $image);
        list(, $image) = explode(',', $image);
        $image = base64_decode($image);
        $image_name = time() . Str::random(8) . '.png';
        $path = 'assets/images/products/' . $image_name;
        file_put_contents($path, $image);
        if ($data->photo != null) {
            if (file_exists(public_path() . '/assets/images/products/' . $data->photo)) {
                unlink(public_path() . '/assets/images/products/' . $data->photo);
            }
        }
        $input['photo'] = $image_name;
        $data->update($input);
        if ($data->thumbnail != null) {
            if (file_exists(public_path() . '/assets/images/thumbnails/' . $data->thumbnail)) {
                unlink(public_path() . '/assets/images/thumbnails/' . $data->thumbnail);
            }
        }

        $img = Image::make(public_path() . '/assets/images/products/' . $data->photo)->resize(285, 285);
        $thumbnail = time() . Str::random(8) . '.jpg';
        $img->save(public_path() . '/assets/images/thumbnails/' . $thumbnail);
        $data->thumbnail = $thumbnail;
        $data->update();
        return response()->json(['status' => true, 'file_name' => $image_name]);
    }

    //*** POST Request
    public function store(Request $request)
    {
        if ($request['subcategory_id'] == null)
        {
            $request['childcategory_id'] = null;
        }
        //--- Validation Section
        $ingredient_min_price = (int)$request->price * (-1);
        $rules = [
            'name' => 'required|max:140',
            'category_id' => 'required',
            'sku' => 'required',
            'price' => 'required|numeric|min:1|max:10000000',
            'previous_price' => 'numeric|min:1|max:10000000|nullable',
            'minimum_qty' => 'required|numeric|gt:0',
            'maximum_qty' => 'required',
        //    'minimum_qty' => 'required_if:minimum_qty_check,1|numeric|min:1|nullable',
        //    'maximum_qty' => 'required_if:maximum_qty_check,1|numeric|min:1|nullable',
            'shelf_life' => 'integer|min:0|nullable',
            'ship' => 'required|integer|min:0|nullable',
            'details' => ['required',
                function ($attribute, $value, $fail) {
                    if ($value == '<br>') {
                        $fail(__('Поле Описание не может быть пустым.'));
                    }
                },
            ],
            'policy' => ['required',
                function ($attribute, $value, $fail) {
                    if ($value == '<br>') {
                        $fail(__('Поле политики не может быть пустым.'));
                    }
                },
            ],
            'photo' => 'required',

            'price_per' => 'required',
            'nutr_value_fats_kkal' => 'numeric|min:0|nullable',
            'nutr_value_kkal' => 'numeric|min:0|nullable',
            'nutr_value_proteins' => 'numeric|min:0|nullable',
            'nutr_value_fats' => 'numeric|min:0|nullable',
            'nutr_value_carbohydrates' => 'numeric|min:0|nullable',
            'nutr_value_proteins_per_product' => 'numeric|min:0|nullable',
            'nutr_value_fats_per_product' => 'numeric|min:0|nullable',
            'nutr_value_carbohydrates_per_product' => 'numeric|min:0|nullable',
            'file' => 'mimes:zip',
            'attributes.*.options.*.price' => "numeric|min:{$ingredient_min_price}|nullable",
        ];

        //min max check start
        $array_first=[];
        $array_sec=[];
        $divider='';
        if (!is_null($request->minimum_qty) && !is_null($request->maximum_qty)){
            if ($request->maximum_qty != 0 &&  $request->minimum_qty != 0) {
                $divider=$request->maximum_qty % $request->minimum_qty;
            }
            if ($request->minimum_qty <= $request->maximum_qty) {
                $array_first=[false];
            }else{
                $array_first=[true];
            }

            if ($request->price_per == '100 Gram' && $divider  !='') {
                if ($divider == 0) {
                    $array_sec=[false];
                } else {
                    $array_sec=[true];
                }
            }
            if ($request->price_per == '1 Piece') {
                $array_sec=[false];
            }
        }
        if (!empty($array_first) && !empty($array_sec)) {
            if ($array_first[0] != false && $array_sec[0] != false) {
                return response()->json(array('errors'=>true,'error_less_then'=>$array_first,'error_divider'=>$array_sec));
            }
            if ($array_first[0] == false && $array_sec[0] == true) {
                return response()->json(array('errors'=>true,'error_divider'=>$array_sec));
            }
            if ($array_first[0] == true && $array_sec[0] == false) {
                return response()->json(array('errors'=>true,'error_less_then'=>$array_first));
            }
        }
        //min max check end



        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

        //--- Logic Section
        $data = new Product;
        $input = $request->all();

        // Check File
        if ($file = $request->file('file')) {
            $name = time() . \Str::random(8) . str_replace(' ', '', $file->getClientOriginalExtension());
            $file->move('assets/files', $name);
            $input['file'] = $name;
        }

        $image = $request->photo;
        list($type, $image) = explode(';', $image);
        list(, $image) = explode(',', $image);
        $image = base64_decode($image);
        $image_name = time() . Str::random(8) . '.png';
        $path = 'assets/images/products/' . $image_name;
        file_put_contents($path, $image);
        $input['photo'] = $image_name;

        // Product is always Physical

        //--- Validation Section
        $rules = ['sku' => 'min:8|unique:products'];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

        // Check Minimum Qty
        if ($request->minimum_qty_check == "") {
            $input['minimum_qty'] = null;
        }

        // Check Maximum Qty
        if ($request->maximum_qty_check == "") {
            $input['maximum_qty'] = null;
        }

        // Check Shipping Time
        if ($request->shipping_time_check == "") {
            $input['ship'] = null;
        } else {
            $input['ship'] = $request->ship;
        }

        if ($request->shelf_life_check == "") {
            $input['shelf_life'] = null;
        } else {
            $input['shelf_life'] = $request->shelf_life;
        }

        // Check Measurement
        if ($request->measure_check != 1) {
            $input['measure'] = null;
        } else {
            $input['measure'] = $request->price_per ?? null;
        }

        //Check Allergens
        if (empty($request->allergen_check)) {
            $input['allergens'] = null;
        } else {
            $input['allergens'] = '';
            if ($request->allergen_gluten == 'Yes') {
                $input['allergens'] .= ' Gluten ';
            }
            if ($request->allergen_lactose == 'Yes') {
                $input['allergens'] .= ' Lactose ';
            }
            if ($request->allergen_nuts == 'Yes') {
                $input['allergens'] .= ' Nuts ';
            }
        }

        // Check Seo
        if (empty($request->seo_check)) {
            $input['meta_tag'] = null;
            $input['meta_description'] = null;
        } else {
            if (!empty($request->meta_tag)) {
                $input['meta_tag'] = implode(',', $request->meta_tag);
            }
        }

        //tags
        if (!empty($request->tags)) {
            $input['tags'] = implode(',', $request->tags);
        }

        $attributes = $input['attributes'] ?? null;
        $copyAttr = $attributes;
        if (empty($request->attributes)) {
            $input['attributes'] = NULL;
        } else {
            foreach ($attributes as &$value) {
                foreach ($value['options'] as &$option) {
                    $option['price'] = ((int)$option['price']);
                //    $option['price'] = abs((int)$option['price']);
                }
            }
            $jsonAttr = json_encode($attributes);
            $input['attributes'] = $jsonAttr;
        }

        // Save Data
        $data->fill($input)->save();

        // Set SLug
        $prod = Product::find($data->id);

        //Write Allergens to the table
        if (!empty($request->allergen_check)) {
            DB::beginTransaction();
            try {
                $englishToRussianNames = (new Allergen)->englishToRussianNames;
                $allergensProductGluten = new AllergensProduct;
                $allergensProductLactose = new AllergensProduct;
                $allergensProductNuts = new AllergensProduct;

                $allergensProductGluten->allergen_id = Allergen::where('name', array_search('Gluten', $englishToRussianNames))->first()->id;
                $allergensProductGluten->product_id = $data->id;
                if ($request->allergen_gluten == 'Yes') {
                    $allergensProductGluten->product_has_allergen = 'Yes';
                } else {
                    $allergensProductGluten->product_has_allergen = 'No';
                }
                $allergensProductGluten->save();


                $allergensProductLactose->allergen_id = Allergen::where('name', array_search('Lactose', $englishToRussianNames))->first()->id;
                $allergensProductLactose->product_id = $data->id;
                if ($request->allergen_lactose == 'Yes') {
                    $allergensProductLactose->product_has_allergen = 'Yes';
                } else {
                    $allergensProductLactose->product_has_allergen = 'No';
                }
                $allergensProductLactose->save();


                $allergensProductNuts->allergen_id = Allergen::where('name', array_search('Nuts', $englishToRussianNames))->first()->id;
                $allergensProductNuts->product_id = $data->id;
                if ($request->allergen_nuts == 'Yes') {
                    $allergensProductNuts->product_has_allergen = 'Yes';
                } else {
                    $allergensProductNuts->product_has_allergen = 'No';
                }
                $allergensProductNuts->save();

                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                dd($e);
            }
        }

        //record info about nutritional values
        if ($request->measure_check == 1 && !empty($request->nutr_value_check)) {
            DB::beginTransaction();
            try {
                if (!empty($request->nutr_value_check_per100grams)) {
                    $nutrValueData = new NutritionalValue;
                    $nutrValueData->product_id = $prod->id;
                    $nutrValueData->carbohydrates = $input['nutr_value_carbohydrates'] ?? 0;
                    $nutrValueData->fats = $input['nutr_value_fats'] ?? 0;
                    $nutrValueData->proteins = $input['nutr_value_proteins'] ?? 0;
                    $nutrValueData->kkal = $input['nutr_value_kkal'] ?? 0;
                    $nutrValueData->measure = '100 Gram';
                    $nutrValueData->save();
                }
                if (!empty($request->nutr_value_check_per_product)) {
                    $nutrValueData = new NutritionalValue;
                    $nutrValueData->product_id = $prod->id;
                    $nutrValueData->carbohydrates = $input['nutr_value_carbohydrates_per_product'] ?? 0;
                    $nutrValueData->fats = $input['nutr_value_fats_per_product'] ?? 0;
                    $nutrValueData->proteins = $input['nutr_value_proteins_per_product'] ?? 0;
                    $nutrValueData->kkal = $input['nutr_value_fats_kkal'] ?? 0;
                    $nutrValueData->measure = '1 Piece';
                    $nutrValueData->save();
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                // dd($e);
            }
        }


        // store ingredients for physical product
        if (!is_null($prod) && $request->attributes_check && $copyAttr != null) {
            DB::beginTransaction();
            try {
                foreach ($copyAttr as $keyAttribute => $attribute) {
                    $attrData = Attribute::find($attribute['id']);
                    $attrData->input_name = strtolower($keyAttribute);
                    $attrData->attributable_type = 'App\Models\Product';
                    $attrName = str_replace('_', ' ', $keyAttribute);
                    $attrData->name = ucwords(strtolower($attrName));
                    $attrData->attributable_id = $prod->id;

                    $attrData->save();
                    $oldattrOpts = AttributeOption::where('attribute_id', $attrData->id);
                    $oldattrOpts->delete();
                    foreach ($attribute['options'] as $keyOption => $option) {
                        $attrOpt = new AttributeOption;
                        $attrOpt->attribute_id = $attrData->id;
                        $attrOptName = str_replace('_', ' ', $keyOption);
                        $attrOpt->name = ucwords(strtolower($attrOptName));
                        $attrOpt->show_status = $option['option_show_check'];
                    //    $attrOpt->price = abs((int)$option['price']) ?? null;
                        $attrOpt->price = ((int)$option['price']) ?? null;
                        $attrOpt->save();
                    }
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                // dd($e);
            }
        }
        $prod->slug = Str::slug($data->name, '-') . '-' . strtolower($data->sku);
        //}

        // Set Thumbnail
        $img = Image::make(public_path() . '/assets/images/products/' . $prod->photo)->resize(285, 285);
        $thumbnail = time() . Str::random(8) . '.jpg';
        $img->save(public_path() . '/assets/images/thumbnails/' . $thumbnail);
        $prod->thumbnail = $thumbnail;
        $prod->update();

        // Add To Gallery If any
        $lastid = $data->id;
        if ($files = $request->file('gallery')) {
            foreach ($files as $key => $file) {
                // if (in_array($key, $request->galval)) {
                    $gallery = new Gallery;
                    $name = time() . \Str::random(8) . str_replace(' ', '', $file->getClientOriginalExtension());
                    $file->move('assets/images/galleries', $name);
                    $gallery['photo'] = $name;
                    $gallery['product_id'] = $lastid;
                    $gallery->save();
                // }
            }
        }
        //logic Section Ends

        //--- Redirect Section
        $msg = __("New Product Added Successfully.") . '<a href="' . route('admin-prod-index') . '">' . __("View Product Lists.") . '</a>';
        return response()->json($msg);
        //--- Redirect Section Ends
    }

    //*** GET Request
    public function import()
    {

        $cats = Category::all();
        $sign = $this->curr;
        return view('admin.product.productcsv', compact('cats', 'sign'));
    }

    //*** POST Request
    public function importSubmit(Request $request)
    {
        $log = "";
        //--- Validation Section
        $rules = [
            'csvfile' => 'required|mimes:csv,txt',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }

        $filename = '';
        if ($file = $request->file('csvfile')) {
            $filename = time() . '-' . $file->getClientOriginalExtension();
            $file->move('assets/temp_files', $filename);
        }

        $datas = "";

        $file = fopen(public_path('assets/temp_files/' . $filename), "r");
        $i = 1;

        while (($line = fgetcsv($file)) !== FALSE) {

            if ($i != 1) {

                if (!Product::where('sku', $line[0])->exists()) {
                    //--- Validation Section Ends

                    //--- Logic Section
                    $data = new Product;
                    $sign = Currency::where('is_default', '=', 1)->first();

                    $input['type'] = 'Physical';
                    $input['sku'] = $line[0];

                    $input['category_id'] = null;
                    $input['subcategory_id'] = null;
                    $input['childcategory_id'] = null;

                    $mcat = Category::where(DB::raw('lower(name)'), strtolower($line[1]));
                    //$mcat = Category::where("name", $line[1]);

                    if ($mcat->exists()) {
                        $input['category_id'] = $mcat->first()->id;

                        if ($line[2] != "") {
                            $scat = Subcategory::where(DB::raw('lower(name)'), strtolower($line[2]));

                            if ($scat->exists()) {
                                $input['subcategory_id'] = $scat->first()->id;
                            }
                        }
                        if ($line[3] != "") {
                            $chcat = Childcategory::where(DB::raw('lower(name)'), strtolower($line[3]));

                            if ($chcat->exists()) {
                                $input['childcategory_id'] = $chcat->first()->id;
                            }
                        }

                        $input['photo'] = $line[5];
                        $input['name'] = $line[4];
                        $input['details'] = $line[6];
                        $input['color'] = $line[13];
                        $input['price'] = $line[7];
                        $input['previous_price'] = $line[8] != "" ? $line[8] : null;
                        $input['stock'] = $line[9];
                        $input['size'] = $line[10];
                        $input['size_qty'] = $line[11];
                        $input['size_price'] = $line[12];
                        $input['youtube'] = $line[15];
                        $input['policy'] = $line[16];
                        $input['meta_tag'] = $line[17];
                        $input['meta_description'] = $line[18];
                        $input['tags'] = $line[14];
                        $input['product_type'] = $line[19];
                        $input['affiliate_link'] = $line[20];
                        $input['slug'] = Str::slug($input['name'], '-') . '-' . strtolower($input['sku']);

                        $image_url = $line[5];

                        $ch = curl_init();
                        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                        curl_setopt($ch, CURLOPT_URL, $image_url);
                        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 20);
                        curl_setopt($ch, CURLOPT_USERAGENT, $_SERVER['HTTP_USER_AGENT']);
                        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
                        curl_setopt($ch, CURLOPT_HEADER, true);
                        curl_setopt($ch, CURLOPT_NOBODY, true);

                        $content = curl_exec($ch);
                        $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);

                        $thumb_url = '';

                        if (strpos($contentType, 'image/') !== false) {
                            $fimg = Image::make($line[5])->resize(800, 800);
                            $fphoto = time() . Str::random(8) . '.jpg';
                            $fimg->save(public_path() . '/assets/images/products/' . $fphoto);
                            $input['photo'] = $fphoto;
                            $thumb_url = $line[5];
                        } else {
                            $fimg = Image::make(public_path() . '/assets/images/noimage.png')->resize(800, 800);
                            $fphoto = time() . Str::random(8) . '.jpg';
                            $fimg->save(public_path() . '/assets/images/products/' . $fphoto);
                            $input['photo'] = $fphoto;
                            $thumb_url = public_path() . '/assets/images/noimage.png';
                        }

                        $timg = Image::make($thumb_url)->resize(285, 285);
                        $thumbnail = time() . Str::random(8) . '.jpg';
                        $timg->save(public_path() . '/assets/images/thumbnails/' . $thumbnail);
                        $input['thumbnail'] = $thumbnail;

                        // Conert Price According to Currency
                        $input['price'] = ($input['price'] / $sign->value);
                        $input['previous_price'] = ($input['previous_price'] / $sign->value);

                        // Save Data
                        $data->fill($input)->save();

                    } else {
                        $log .= "<br>" . __('Row No') . ": " . $i . " - " . __('No Category Found!') . "<br>";
                    }

                } else {
                    $log .= "<br>" . __('Row No') . ": " . $i . " - " . __('Duplicate Product Code!') . "<br>";
                }
            }

            $i++;
        }
        fclose($file);

        //--- Redirect Section
        $msg = __('Bulk Product File Imported Successfully.') . $log;
        return response()->json($msg);
    }

    //*** GET Request
    public function edit($id)
    {
        $data = Product::findOrFail($id);
        $sign = $this->curr;
        $cats = Category::all();
//        dd(123);
         \Session::put('prod_id', $data->id);



        $attributes = Attribute::where('attributable_id', $id)->where('attributable_type', 'App\Models\Product')->get();
        $attributeOptions = [];
        foreach ($attributes as $attribute) {
            $attrId = $attribute->id;
            $attributeOptions[$attrId] = AttributeOption::where('attribute_id', $attrId)->get();
        }

        $allergens = [];
        if (AllergensProduct::where('product_id', $id)->first() != null) {
            $allergensFromTable = AllergensProduct::where('product_id', $id)->get()->toArray();
            $englishToRussianNames = (new Allergen)->englishToRussianNames;

            foreach ($allergensFromTable as $value) {
                $allergenName = $englishToRussianNames[Allergen::find($value['allergen_id'])->name];
                $allergens[$allergenName] = [
                    'allergen_value' => $value['product_has_allergen'] //product has allergen or not (Yes or No)
                ];
            }
            //dd($allergens);
        }

        if (NutritionalValue::where('product_id', $id)->first() != null) {
            if ($data->measure == '100 Gram') {
                $nutritionalValue[] = NutritionalValue::where('product_id', $id)->first()->toArray();
            } else if ($data->measure == '1 Piece') {
                $nutritionalValue = NutritionalValue::where('product_id', $id)->get()->toArray();
            } else {
                $nutritionalValue = null;
            }
        } else {
            $nutritionalValue = null;
        }

        return view('admin.product.edit.physical', compact('data', 'sign', 'cats', 'attributes',
            'allergens', 'attributeOptions', 'nutritionalValue'));
    }

    //*** POST Request
    public function update(Request $request, $id)
    {
        if ($request['subcategory_id'] == null)
        {
            $request['childcategory_id'] = null;
        }
        // dd($request->nutr_value_check_per100grams);
            //    dd( $request->measure_check, $request->nutr_value_check_per_product );

        //--- Validation Section
        $ingredient_min_price = (int)$request->price * (-1);
        $rules = [
            'name' => 'required|max:140',
            'category_id' => 'required',
            'sku' => 'required',
            'price' => 'required|numeric|min:1|max:10000000',
            'previous_price' => 'numeric|min:1|max:10000000|nullable',
//            'minimum_qty' => 'required_if:minimum_qty_check,1|numeric|min:1|nullable',
//            'maximum_qty' => 'required_if:maximum_qty_check,1|numeric|min:1|nullable',
            'minimum_qty' => 'required|numeric|gt:0',
            'maximum_qty' => 'required',
            'shelf_life' => 'integer|min:0|nullable',
            'ship' => 'required|integer|min:0|nullable',
            'details' => ['required',
                function ($attribute, $value, $fail) {
                    if ($value == '<br>') {
                        $fail(__('The details field cannot be empty.'));
                    }
                },
            ],
            'policy' => ['required',
                function ($attribute, $value, $fail) {
                    if ($value == '<br>') {
                        $fail(__('The policy field cannot be empty.'));
                    }
                },
            ],
            'photo' => 'required',

            'price_per' => 'required',
            'nutr_value_fats_kkal' => 'numeric|min:0|nullable',
            'nutr_value_kkal' => 'numeric|min:0|nullable',
            'nutr_value_proteins' => 'min:0|nullable',
            'nutr_value_fats' => 'min:0|nullable',
            'nutr_value_carbohydrates' => 'min:0|nullable',
            'nutr_value_proteins_per_product' => 'min:0|nullable',
            'nutr_value_fats_per_product' => 'min:0|nullable',
            'nutr_value_carbohydrates_per_product' => 'min:0|nullable',
            'file' => 'mimes:zip',
            'attributes.*.options.*.price' => "numeric|min:{$ingredient_min_price}|nullable",
        ];
        //min max check start
        $array_first=[];
        $array_sec=[];
        $divider='';
        if (!is_null($request->minimum_qty) && !is_null($request->maximum_qty)){
            if ($request->maximum_qty != 0 &&  $request->minimum_qty != 0) {
                $divider=$request->maximum_qty % $request->minimum_qty;
            }


            if ($request->minimum_qty <= $request->maximum_qty) {
                $array_first=[false];
            }else{
                $array_first=[true];
            }
            if ($request->price_per == '100 Gram' &&  $divider != '') {
                if ($divider == 0) {
                    $array_sec=[false];
                } else {
                    $array_sec=[true];
                }
            }
        }
        if (!empty($array_first)) {
            if ($array_first[0] == true) {
              return response()->json(array('errors'=>true,'error_less_then'=>$array_first));
            }
        }
        if (!empty($array_first) && !empty($array_sec)) {
            if ($array_first[0] != false && $array_sec[0] != false) {
                return response()->json(array('errors'=>true,'error_less_then'=>$array_first,'error_divider'=>$array_sec));
            }
            if ($array_first[0] == false && $array_sec[0] == true) {
                return response()->json(array('errors'=>true,'error_divider'=>$array_sec));
            }
            if ($array_first[0] == true && $array_sec[0] == false) {
                return response()->json(array('errors'=>true,'error_less_then'=>$array_first));
            }
        }
        //min max check start


        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends

        //-- Logic Section
        $data = Product::findOrFail($id);
        $sign = $this->curr;
        $input = $request->all();

        //Check Types
        if ($request->type_check == 1) {
            $input['link'] = null;
        } else {
            if ($data->file != null) {
                if (file_exists(public_path() . '/assets/files/' . $data->file)) {
                    unlink(public_path() . '/assets/files/' . $data->file);
                }
            }
            $input['file'] = null;
        }

        //--- Validation Section
        $rules = ['sku' => 'min:8|unique:products,sku,' . $id];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        //--- Validation Section Ends


        // Check Minimum Qty
        if ($request->minimum_qty_check == "") {
            $input['minimum_qty'] = null;
        }

        // Check Maximum Qty
        if ($request->maximum_qty_check == "") {
            $input['maximum_qty'] = null;
        }

        // Check Shipping Time
        if ($request->shipping_time_check == "") {
            $input['ship'] = null;
        }

        if ($request->shelf_life_check == "") {
            $input['shelf_life'] = null;
        } else {
            $input['shelf_life'] = $request->shelf_life;
        }

        // Check Measurement
        if ($request->measure_check != 1) {
            $input['measure'] = null;
        } else {
            $input['measure'] = $request->price_per ?? null;
        }


        //Check Allergens
        if (empty($request->allergen_check)) {
            if ($request->allergen_nuts == 'No'
                && $request->allergen_lactose == 'No' && $request->allergen_gluten == 'Yes') {
                $input['allergens'] = null;
            }
        } else {
            $input['allergens'] = '';
            if ($request->allergen_gluten == 'Yes') {
                $input['allergens'] .= ' Gluten ';
            }
            if ($request->allergen_lactose == 'Yes') {
                $input['allergens'] .= ' Lactose ';
            }
            if ($request->allergen_nuts == 'Yes') {
                $input['allergens'] .= ' Nuts ';
            }
        }


        // Check Seo
        if (empty($request->seo_check)) {
            $input['meta_tag'] = null;
            $input['meta_description'] = null;
        } else {
            if (!empty($request->meta_tag)) {
                $input['meta_tag'] = implode(',', $request->meta_tag);
            }
        }

        //Product Tags
        if (!empty($request->tags)) {
            $input['tags'] = implode(',', $request->tags);
        }
        if (empty($request->tags)) {
            $input['tags'] = null;
        }

        $attributes = $input['attributes'] ?? null;
        $copyAttr = $attributes;
        // store filtering attributes for product
        if (empty($attributes)) {
            $input['attributes'] = NULL;
        } else {
            foreach ($attributes as &$value) {
                foreach ($value['options'] as &$option) {
                    $option['price'] = ((int)$option['price']);
                    $option['option_show_check'] = 1;
                }
            }
            $jsonAttr = json_encode($attributes);
            $input['attributes'] = $jsonAttr;
        }
//        dd($request->attributes_check);
        // if ($request->attributes_check != 1){
        //     $input['attributes'] = null;
        // }

        $data->slug = Str::slug($data->name, '-') . '-' . strtolower($data->sku);

        $data->update($input);

        //Write Allergens to the table
        if (!empty($request->allergen_check)) {
            DB::beginTransaction();
            try {
                AllergensProduct::where('product_id', $data->id)->delete();

                $englishToRussianNames = (new Allergen)->englishToRussianNames;
                $allergensProductGluten = new AllergensProduct;
                $allergensProductLactose = new AllergensProduct;
                $allergensProductNuts = new AllergensProduct;

                $allergensProductGluten->allergen_id = Allergen::where('name', array_search('Gluten', $englishToRussianNames))->first()->id;
                $allergensProductGluten->product_id = $id;
                if ($request->allergen_gluten == 'Yes') {
                    $allergensProductGluten->product_has_allergen = 'Yes';
                } else {
                    $allergensProductGluten->product_has_allergen = 'No';
                }
                $allergensProductGluten->save();


                $allergensProductLactose->allergen_id = Allergen::where('name', array_search('Lactose', $englishToRussianNames))->first()->id;
                $allergensProductLactose->product_id = $id;
                if ($request->allergen_lactose == 'Yes') {
                    $allergensProductLactose->product_has_allergen = 'Yes';
                } else {
                    $allergensProductLactose->product_has_allergen = 'No';
                }
                $allergensProductLactose->save();


                $allergensProductNuts->allergen_id = Allergen::where('name', array_search('Nuts', $englishToRussianNames))->first()->id;
                $allergensProductNuts->product_id = $data->id;
                if ($request->allergen_nuts == 'Yes') {
                    $allergensProductNuts->product_has_allergen = 'Yes';
                } else {
                    $allergensProductNuts->product_has_allergen = 'No';
                }
                $allergensProductNuts->save();

                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                // dd($e);
            }
        } else {
            AllergensProduct::where('product_id', $data->id)->delete();
        }

        if ($request->measure_check == 1 && !empty($request->nutr_value_check)) {
            DB::beginTransaction();
            try {
                NutritionalValue::where('product_id', $data->id)->delete();
                if (!empty($request->nutr_value_check_per100grams)) {
                    $nutrValueData = new NutritionalValue;
                    $nutrValueData->product_id = $data->id;
                    $nutrValueData->carbohydrates = $input['nutr_value_carbohydrates'] ?? 0;
                    $nutrValueData->fats = $input['nutr_value_fats'] ?? 0;
                    $nutrValueData->proteins = $input['nutr_value_proteins'] ?? 0;
                    $nutrValueData->kkal = $input['nutr_value_kkal'] ?? 0;
                    $nutrValueData->measure = '100 Gram';
                    $nutrValueData->save();
                }
                if (!empty($request->nutr_value_check_per_product)) {
                    $nutrValueData = new NutritionalValue;
                    $nutrValueData->product_id = $data->id;
                    $nutrValueData->carbohydrates = $input['nutr_value_carbohydrates_per_product'] ?? 0;
                    $nutrValueData->fats = $input['nutr_value_fats_per_product'] ?? 0;
                    $nutrValueData->proteins = $input['nutr_value_proteins_per_product'] ?? 0;
                    $nutrValueData->kkal = $input['nutr_value_fats_kkal'] ?? 0;
                    $nutrValueData->measure = '1 Piece';
                    $nutrValueData->save();
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                // dd($e);
            }
        } else if (empty($request->nutr_value_check)) {
            NutritionalValue::where('product_id', $data->id)->delete();
        }
//dd($data,$request->attributes_check , $copyAttr );
        // store ingredients for physical product
        if (!is_null($data) && $request->attributes_check =="1" && $copyAttr != null) {
            DB::beginTransaction();
            try {
                foreach ($copyAttr as $keyAttribute => $attribute) {
                    $attrData = Attribute::find($attribute['id']);
                    $attrData->input_name = strtolower($keyAttribute);
                    $attrData->attributable_type = 'App\Models\Product';
                    $attrName = str_replace('_', ' ', $keyAttribute);
                    $attrData->name = ucwords(strtolower($attrName));
                    $attrData->attributable_id = $data->id;

                    $attrData->save();
                    $oldattrOpts = AttributeOption::where('attribute_id', $attrData->id);
                    $oldattrOptsRem = $oldattrOpts;
                    if ($oldattrOpts != null) {
                        $oldattrOpts->delete();
                    }
                    foreach ($attribute['options'] as $keyOption => $option) {
                        $attrOpt = new AttributeOption;
                        $attrOpt->attribute_id = $attrData->id;
                        $attrOptName = str_replace('_', ' ', $keyOption);
                        $attrOpt->name = ucwords(strtolower($attrOptName));
                        $attrOpt->show_status = $option['option_show_check'];
//                        $attrOpt->price = abs((int)$option['price']) ?? null;
                        $attrOpt->price = ((int)$option['price']) ?? null;
                        $attrOpt->save();
                    }
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                // dd($e);
            }
        }
        //-- Logic Section Ends

        //--- Redirect Section
        $msg = __("Product Updated Successfully.") . '<a href="' . route('admin-prod-index') . '">' . __("View Product Lists.") . '</a>';
        return response()->json($msg);
        //--- Redirect Section Ends
    }

    //*** GET Request
    public function feature($id)
    {
        $data = Product::findOrFail($id);
        return view('admin.product.highlight', compact('data'));
    }

    //*** POST Request
    public function featuresubmit(Request $request, $id)
    {
        //-- Logic Section
        $data = Product::findOrFail($id);
        $input = $request->all();
        if ($request->featured == "") {
            $input['featured'] = 0;
        }


        $data->update($input);
        //-- Logic Section Ends

        //--- Redirect Section
        $msg = __('Highlight Updated Successfully.');
        return response()->json($msg);
        //--- Redirect Section Ends

    }

    //*** GET Request
    public function destroy($id)
    {

        $data = Product::findOrFail($id);
        if ($data->galleries->count() > 0) {
            foreach ($data->galleries as $gal) {
                if (file_exists(public_path() . '/assets/images/galleries/' . $gal->photo)) {
                    unlink(public_path() . '/assets/images/galleries/' . $gal->photo);
                }
                $gal->delete();
            }

        }

        if ($data->reports->count() > 0) {
            foreach ($data->reports as $gal) {
                $gal->delete();
            }
        }

        if ($data->ratings->count() > 0) {
            foreach ($data->ratings as $gal) {
                $gal->delete();
            }
        }
        if ($data->wishlists->count() > 0) {
            foreach ($data->wishlists as $gal) {
                $gal->delete();
            }
        }
        if ($data->clicks->count() > 0) {
            foreach ($data->clicks as $gal) {
                $gal->delete();
            }
        }
        if ($data->comments->count() > 0) {
            foreach ($data->comments as $gal) {
                if ($gal->replies->count() > 0) {
                    foreach ($gal->replies as $key) {
                        $key->delete();
                    }
                }
                $gal->delete();
            }
        }

        if (!filter_var($data->photo, FILTER_VALIDATE_URL)) {
            if ($data->photo) {
                if (file_exists(public_path() . '/assets/images/products/' . $data->photo)) {
                    unlink(public_path() . '/assets/images/products/' . $data->photo);
                }
            }

        }

        if (file_exists(public_path() . '/assets/images/thumbnails/' . $data->thumbnail) && $data->thumbnail != "") {
            unlink(public_path() . '/assets/images/thumbnails/' . $data->thumbnail);
        }

        if ($data->file != null) {
            if (file_exists(public_path() . '/assets/files/' . $data->file)) {
                unlink(public_path() . '/assets/files/' . $data->file);
            }
        }
        $data->delete();
        //--- Redirect Section
        $msg = __('Product Deleted Successfully.');
        return response()->json($msg);
        //--- Redirect Section Ends

// PRODUCT DELETE ENDS
    }

    public function settingUpdate(Request $request)
    {
        //--- Logic Section
        $input = $request->all();
        $data = \App\Models\Generalsetting::findOrFail(1);

        if (!empty($request->product_page)) {
            $input['product_page'] = implode(',', $request->product_page);
        } else {
            $input['product_page'] = null;
        }

        if (!empty($request->wishlist_page)) {
            $input['wishlist_page'] = implode(',', $request->wishlist_page);
        } else {
            $input['wishlist_page'] = null;
        }

        cache()->forget('generalsettings');

        $data->update($input);
        //--- Logic Section Ends

        //--- Redirect Section
        $msg = __('Data Updated Successfully.');
        return response()->json($msg);
        //--- Redirect Section Ends
    }

    public function getAttributes(Request $request)
    {
        $model = '';
        if ($request->type == 'category') {
            $model = 'App\Models\Category';
        } elseif ($request->type == 'subcategory') {
            $model = 'App\Models\Subcategory';
        } elseif ($request->type == 'childcategory') {
            $model = 'App\Models\Childcategory';
        }

        $attributes = Attribute::where('attributable_id', $request->id)->where('attributable_type', $model)->get();
        $attrOptions = [];
        foreach ($attributes as $key => $attribute) {
            $options = AttributeOption::where('attribute_id', $attribute->id)->get();
            $attrOptions[] = ['attribute' => $attribute, 'options' => $options];
        }
        return response()->json($attrOptions);
    }
}
