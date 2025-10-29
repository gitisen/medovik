<?php

namespace App\Http\Controllers\Vendor;

use App\{Models\Allergen,
    Models\AllergensProduct,
    Models\Gallery,
    Models\NutritionalValue,
    Models\Product,
    Models\Category,
    Models\Currency,
    Models\Attribute,
    Models\Subcategory,
    Models\Childcategory,
    Models\Generalsetting,
    Models\AttributeOption
};

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

use Auth;
use Image;
use Validator;
use Datatables;

class ProductController extends VendorBaseController
{

    //*** JSON Request
    public function datatables()
    {
        $user = $this->user;
        $datas = $user->products()->where('product_type', 'normal')->latest('id')->get();

        //--- Integrating This Collection Into Datatables
        return Datatables::of($datas)
            ->editColumn('name', function (Product $data) {
                $name = mb_strlen(strip_tags($data->name), 'UTF-8') > 29 ? mb_substr(strip_tags($data->name), 0, 29, 'UTF-8') . '...' : strip_tags($data->name);
                $id = '<small>' . __('Product SKU') . ': <a href="' . route('front.product', $data->slug) . '" target="_blank">' . $data->sku . '</a></small>';
                return $name . '<br>' . $id;
            })
            ->editColumn('price', function (Product $data) {
                $price = $data->price;
                return \PriceHelper::showAdminCurrencyPrice($price);
            })
            ->addColumn('status', function (Product $data) {
                $class = $data->status == 1 ? 'drop-success' : 'drop-danger';
                $s = $data->status == 1 ? 'selected' : '';
                $ns = $data->status == 0 ? 'selected' : '';
                $current_value = $data->status == 1 ? __('Activated') : __('Deactivated');

                return '<div class="action-list b"><select class="select-product select_change process select droplinks ' . $class . '"><option data-val="1" value="' . route('vendor-prod-status', ['id1' => $data->id, 'id2' => 1]) . '" ' . $s . '>' . __('Activated') . '</option><option data-val="0" value="' . route('vendor-prod-status', ['id1' => $data->id, 'id2' => 0]) . '" ' . $ns . '>' . __('Deactivated') . '</option></select>
                <div class="nice-select process select-mobile droplinks '.$class.'" tabindex="0"><span class="current">'.$current_value.'</span><ul class="list"><li data-value="'. route('vendor-prod-status', ['id1' => $data->id, 'id2' => 1]) .'" class="option activated '.$s.'">'.__("Activated").'</li><li data-value="'. route('vendor-prod-status', ['id1' => $data->id, 'id2' => 0]) .'" class="option deactivated '.$ns.'">'.__("Deactivated").'</li></ul></div></div>';
            })
            ->addColumn('action', function (Product $data) {
                return '<div class="action-list a"><a href="' . route('vendor-prod-edit', $data->id) . '"> <i class="fas fa-edit"></i>' . __('Edit') . '</a><a href="javascript" class="set-gallery" data-toggle="modal" data-target="#setgallery"><input type="hidden" value="' . $data->id . '"><i class="fas fa-eye"></i> ' . __('View Gallery') . '</a><a href="javascript:;" data-href="' . route('vendor-prod-delete', $data->id) . '" data-toggle="modal" data-target="#confirm-delete" class="delete"><i class="fas fa-trash-alt"></i></a></div>';
            })
            ->rawColumns(['name', 'status', 'action'])
            ->toJson(); //--- Returning Json Data To Client Side
    }

    //*** JSON Request
    public function catalogdatatables()
    {
        $datas = Product::where('product_type', 'normal')->where('status', '=', 1)->where('is_catalog', '=', 1)->latest('id')->get();

        //--- Integrating This Collection Into Datatables
        return Datatables::of($datas)
            ->editColumn('name', function (Product $data) {
                $name = mb_strlen(strip_tags($data->name), 'UTF-8') > 29 ? mb_substr(strip_tags($data->name), 0, 29, 'UTF-8') . '...' : strip_tags($data->name);
                $id = '<small>' . __('Product ID') . ': <a href="' . route('front.product', $data->slug) . '" target="_blank">' . sprintf("%'.08d", $data->id) . '</a></small>';
                return $name . '<br>' . $id;
            })
            ->editColumn('price', function (Product $data) {
                $price = round($data->price * $this->curr->value, 2);
                return \PriceHelper::showAdminCurrencyPrice($price);
            })
            ->addColumn('action', function (Product $data) {
                $user = $this->user;
                $ck = $user->products()->where('catalog_id', '=', $data->id)->count() > 0;
                $catalog = $ck ? '<a href="javascript:;"> ' . __('Added To Catalog') . '</a>' : '<a href="' . route('vendor-prod-catalog-edit', $data->id) . '"><i class="fas fa-plus"></i> ' . __('Add To Catalog') . '</a>';
                return '<div class="action-list">' . $catalog . '</div>';
            })
            ->rawColumns(['name', 'status', 'action'])
            ->toJson(); //--- Returning Json Data To Client Side
    }

    public function index()
    {
        return view('vendor.product.index');
    }

    /* public function types(){
         return view('vendor.product.create.physical');
     }*/

    public function catalogs()
    {
        return view('vendor.product.catalogs');
    }

    //*** GET Request
    public function create()
    {
        $cats = Category::all();
        $sign = $this->curr;

        if ($this->gs->physical == 1) {
            return view('vendor.product.create.physical', compact('cats', 'sign'));
        } else {
            return back();
        }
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
    public function import()
    {

        $cats = Category::all();
        $sign = $this->curr;
        return view('vendor.product.productcsv', compact('cats', 'sign'));
    }

    public function importSubmit(Request $request)
    {
        $user = $this->user;
        $package = $user->subscribes()->orderBy('id', 'desc')->first();
        $prods = $user->products()->orderBy('id', 'desc')->get()->count();

        if (Generalsetting::find(1)->verify_product == 1) {
            if (!$user->checkStatus()) {
                return response()->json(array('errors' => [0 => __('You must complete your verfication first.')]));
            }
        }

        if ($prods < $package->allowed_products || $package->allowed_products == 0) {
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
                $extensions = ['csv'];
                if (!in_array($file->getClientOriginalExtension(), $extensions)) {
                    return response()->json(array('errors' => ['Image format not supported']));
                }
                $filename = time() . '-' . $file->getClientOriginalName();
                $file->move('assets/temp_files', $filename);
            }

            //$filename = $request->file('csvfile')->getClientOriginalName();
            //return response()->json($filename);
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
//                $input['category_id'] = $request->category_id;
//                $input['subcategory_id'] = $request->subcategory_id;
//                $input['childcategory_id'] = $request->childcategory_id;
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
                            $input['user_id'] = $user->id;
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
            $msg = __("New Product Added Successfully.") . $log;
            return response()->json($msg);


        } else {
            //--- Redirect Section
            return response()->json(array('errors' => [0 => 'You Can\'t Add More Products.']));

            //--- Redirect Section Ends
        }
    }

    //*** POST Request
    public function store(Request $request)
    {
        if ($request['subcategory_id'] == null)
        {
            $request['childcategory_id'] = null;
        }

//dd($request->all());
        $user = $this->user;
         // $package = $user->subscribes()->latest('id')->first();

        $prods = $user->products()->latest('id')->get()->count();
        if (Generalsetting::find(1)->verify_product == 1) {
            if (!$user->checkStatus()) {
                return response()->json(array('errors' => [0 => __('You must complete your verfication first.')]));
            }
        }
        $ingredient_min_price = (int)$request->price * (-1);
        if ($user->checkStatus()) {
            //--- Validation Section
            $rules = [
                'name' => 'required|max:140',
                'category_id' => 'required',
                'sku' => 'required',
                'price' => 'required|numeric|min:1|max:10000000',
                'previous_price' => 'numeric|min:1|max:10000000|nullable',
//                'minimum_qty' => 'required_if:minimum_qty_check,1|numeric|min:1|nullable',
//                'maximum_qty' => 'required_if:maximum_qty_check,1|numeric|min:1|nullable',
                'minimum_qty' => 'required|numeric|gt:0',
                'maximum_qty' => 'required',
                'shelf_life' => 'integer|min:0|nullable',
                'ship' => 'integer|min:0|nullable',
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
                'attributes.*.options.*.price' => "numeric|min:{$ingredient_min_price}|nullable",

                'file' => 'mimes:zip',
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
                if ($request->price_per == '100 Gram' && $divider != '') {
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
            $validator->messages()->add('attributes.*.options.*.price.numeric', 'The Ingredients price  must be a number.');
            $validator->messages()->add('attributes.*.options.*.price.min', 'The Ingredients price must be at least :min.');

            if ($validator->fails()) {
                return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
            }
            //--- Validation Section Ends

            //--- Logic Section
            $data = new Product;
            $sign = $this->curr;
            $input = $request->all();
            // Check File
            if ($file = $request->file('file')) {
                $extensions = ['zip'];
                if (!in_array($file->getClientOriginalExtension(), $extensions)) {
                    return response()->json(array('errors' => ['Image format not supported']));
                }
                $name = \PriceHelper::ImageCreateName($file);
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

            // Check Physical
            /*if($request->type == "Physical")
            {*/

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

            // Check Cooking Time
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

            $input['user_id'] = $this->user->id;

            $attributes = $input['attributes'] ?? null;
            $copyAttr = $attributes;
            if (empty($attributes)) {
                $input['attributes'] = NULL;
            } else {
                foreach ($attributes as &$value) {
                    foreach ($value['options'] as &$option) {
//                        $option['price'] = abs((int)$option['price']);
                        $option['price'] = ((int)$option['price']);
                    }
                }
                $jsonAttr = json_encode($attributes);
                $input['attributes'] = $jsonAttr;
            }

            // Save Data
            $data->fill($input)->save();

            // Set SLug
            $prod = Product::find($data->id);

            //Check Allergens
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
                        $nutrValueData->carbohydrates = $input['nutr_value_carbohydrates'] ?? null;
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
                    dd($e);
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
                            $attrOpt->price = ((int)$option['price']);
//                            $attrOpt->price = abs((int)$option['price']);
                            $attrOpt->save();
                        }
                    }
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollback();
                    dd($e);
                }
            }

            $prod->slug = Str::slug($data->name, '-') . '-' . strtolower($data->sku);

            // Set Thumbnail
            $img = Image::make(public_path() . '/assets/images/products/' . $prod->photo)->resize(285, 285);
            $thumbnail = time() . Str::random(8) . '.jpg';
            $img->save(public_path() . '/assets/images/thumbnails/' . $thumbnail);
            $prod->thumbnail = $thumbnail;
            $prod->update();

            // Add To Gallery If any
            $lastid = $data->id;
//            dd($request->file('gallery'));
            if ($files = $request->file('gallery')) {
                foreach ($files as $key => $file) {
//                    if (in_array($key, $request->galval)) {
                        $gallery = new Gallery;
                        $name = time() . \Str::random(8) . str_replace(' ', '', $file->getClientOriginalExtension());
                        $file->move('assets/images/galleries', $name);
                        $gallery['photo'] = $name;
                        $gallery['product_id'] = $lastid;
                        $gallery->save();
//                    }
                }
            }
            /*$lastid = $data->id;
            if ($files = $request->file('gallery')) {
                foreach ($files as $key => $file) {
                    $extensions = ['jpeg', 'jpg', 'png', 'svg'];
                    if (!in_array($file->getClientOriginalExtension(), $extensions)) {
                        return response()->json(array('errors' => ['Image format not supported']));
                    }
                    if (in_array($key, $request->galval)) {
                        $gallery = new Gallery;
                        $name = \PriceHelper::ImageCreateName($file);
                        dd($file->getRealPath());
                        $img = Image::make($file->getRealPath())->resize(800, 800);
                        $thumbnail = time() . Str::random(8) . '.jpg';
                        $img->save(public_path() . '/assets/images/galleries/' . $name);
                        $gallery['photo'] = $name;
                        $gallery['product_id'] = $lastid;
                        $gallery->save();
                    }
                }
            }*/
            //logic Section Ends

            //--- Redirect Section
            $msg = __('New Product Added Successfully.') . '<a href="' . route('vendor-prod-index') . '">' . __('View Product Lists.') . '</a>';
            return response()->json($msg);
            //--- Redirect Section Ends
        } else {
            //--- Redirect Section
            return response()->json(array('errors' => [0 => __('You Can\'t Add More Product.')]));

            //--- Redirect Section Ends
        }

    }

    //*** GET Request
    public function edit($id)
    {
        // dd($id);
        $data = Product::findOrFail($id);
        $sign = $this->curr;
        $cats = Category::all();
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

        return view('vendor.product.edit.physical', compact('data', 'sign', 'cats', 'attributes',
            'allergens', 'attributeOptions', 'nutritionalValue'));
    }


    //*** GET Request CATALOG
    public function catalogedit($id)
    {
        $cats = Category::all();
        $data = Product::findOrFail($id);
        $sign = $this->curr;


        if ($data->type == 'Digital')
            return view('vendor.product.edit.catalog.digital', compact('cats', 'data', 'sign'));
        elseif ($data->type == 'License')
            return view('vendor.product.edit.catalog.license', compact('cats', 'data', 'sign'));
        else
            return view('vendor.product.edit.catalog.physical', compact('cats', 'data', 'sign'));
    }

    //*** POST Request
    public function update(Request $request, $id)
    {
        if ($request['subcategory_id'] == null)
        {
            $request['childcategory_id'] = null;
        }
    //    dd( $request->measure_check, $request->nutr_value_check );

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
            'ship' => 'integer|min:0|nullable',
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
        //min max check end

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


        // Check Physical
        /*if($data->type == "Physical")
        {*/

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
//        if ($request->shipping_time_check == "") {
//            $input['ship'] = null;
//        }
//
//        if ($request->shelf_life_check == "") {
//            $input['shelf_life'] = null;
//        } else {
//            $input['shelf_life'] = $request->shelf_life;
//        }

        // Check Measurement
        if ($request->measure_check != 1) {
            $input['measure'] = null;
        } else {
            $input['measure'] = $request->price_per ?? null;
        }

        // Check Shipping Time
//        if ($request->shipping_time_check == "") {
//            $input['ship'] = null;
//        }

        ///for Allergens work
        $request->allergen_check = 1;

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
        } else {
            AllergensProduct::where('product_id', $data->id)->delete();
        }

        if ($request->measure_check == 1 && !empty($request->nutr_value_check)) {
            DB::beginTransaction();
            try {
                NutritionalValue::where('product_id', $data->id)->delete();
                if (!empty($request->nutr_value_check_per100grams)) {
                    $nutrValueData = new NutritionalValue;
                    $nutrValueData->product_id = $id;
                    $nutrValueData->carbohydrates = $input['nutr_value_carbohydrates'] ?? 0;
                    $nutrValueData->fats = $input['nutr_value_fats'] ?? 0;
                    $nutrValueData->proteins = $input['nutr_value_proteins'] ?? 0;
                    $nutrValueData->kkal = $input['nutr_value_kkal'] ?? 0;
                    $nutrValueData->measure = '100 Gram';
                    $nutrValueData->save();
                }
                if (!empty($request->nutr_value_check_per_product)) {

                    $nutrValueData = new NutritionalValue;
                    $nutrValueData->product_id = $id;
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
                dd($e);
            }
        } else if (empty($request->nutr_value_check)) {
            NutritionalValue::where('product_id', $data->id)->delete();
        }
//dd($request->attributes_check);
        // store ingredients for physical product
        if (!is_null($data) && $request->attributes_check && $copyAttr != null) {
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
                    if ($oldattrOpts != null) {
                        $oldattrOpts->delete();
                    }
                    foreach ($attribute['options'] as $keyOption => $option) {
                        $attrOpt = new AttributeOption;
                        $attrOpt->attribute_id = $attrData->id;
                        $attrOptName = str_replace('_', ' ', $keyOption);
                        $attrOpt->name = ucwords(strtolower($attrOptName));
                        $attrOpt->show_status = $option['option_show_check'];
                        $attrOpt->price = ((int)$option['price']);
//                        $attrOpt->price = abs((int)$option['price']);
                        $attrOpt->save();
                    }
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                dd($e);
            }
        }
        //-- Logic Section Ends

        //--- Redirect Section
        $msg = __('Product Updated Successfully.') . '<a href="' . route('vendor-prod-index') . '">' . __('View Product Lists.') . '</a>';
        return response()->json($msg);
        //--- Redirect Section Ends
    }

    //*** POST Request CATALOG
    public function catalogupdate(Request $request, $id)
    {

        $user = $this->user;
        $package = $user->subscribes()->latest('id')->first();
        $prods = $user->products()->latest('id')->get()->count();
        if (Generalsetting::find(1)->verify_product == 1) {
            if (!$user->checkStatus()) {
                return response()->json(array('errors' => [0 => __('You must complete your verfication first.')]));
            }
        }
        if ($prods < $package->allowed_products || $package->allowed_products == 0) {

            //--- Validation Section
            $rules = [
                'file' => 'mimes:zip'
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
            }
            //--- Validation Section Ends

            //--- Logic Section
            $data = new Product;
            $sign = $this->curr;
            $input = $request->all();
            // Check File
            if ($file = $request->file('file')) {
                $extensions = ['zip'];
                if (!in_array($file->getClientOriginalExtension(), $extensions)) {
                    return response()->json(array('errors' => ['Image format not supported']));
                }
                $name = \PriceHelper::ImageCreateName($file);
                $file->move('assets/files', $name);
                $input['file'] = $name;
            }

            $image = $request->photo;
            if ($request->is_photo == '1') {
                list($type, $image) = explode(';', $image);
                list(, $image) = explode(',', $image);
                $image = base64_decode($image);
                $image_name = time() . Str::random(8) . '.png';
                $path = 'assets/images/products/' . $image_name;
                file_put_contents($path, $image);

            } else {
                $image_name = $request->photo;
            }

            $input['photo'] = $image_name;

            // Check Physical
            if ($request->type == "Physical") {

                //--- Validation Section
                $rules = ['sku' => 'min:8|unique:products'];

                $validator = Validator::make($request->all(), $rules);

                if ($validator->fails()) {
                    return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
                }
                //--- Validation Section Ends


                // Check Condition
                if ($request->product_condition_check == "") {
                    $input['product_condition'] = 0;
                }

                // Check Preorderd
                if ($request->preordered_check == "") {
                    $input['preordered'] = 0;
                }

                // Check Minimum Qty
                if ($request->minimum_qty_check == "") {
                    $input['minimum_qty'] = null;
                }


                // Check Shipping Time
                if ($request->shipping_time_check == "") {
                    $input['ship'] = null;
                }

                // Check Size
                if (empty($request->size_check)) {
                    $input['size'] = null;
                    $input['size_qty'] = null;
                    $input['size_price'] = null;
                } else {
                    if (in_array(null, $request->size) || in_array(null, $request->size_qty)) {
                        $input['size'] = null;
                        $input['size_qty'] = null;
                        $input['size_price'] = null;
                    } else {
                        $input['size'] = implode(',', $request->size);
                        $input['size_qty'] = implode(',', $request->size_qty);
                        $size_prices = $request->size_price;
                        $s_price = array();
                        foreach ($size_prices as $key => $sPrice) {
                            $s_price[$key] = $sPrice / $sign->value;
                        }

                        $input['size_price'] = implode(',', $s_price);
                    }
                }

                // Check Whole Sale
                if (empty($request->whole_check)) {
                    $input['whole_sell_qty'] = null;
                    $input['whole_sell_discount'] = null;
                } else {
                    if (in_array(null, $request->whole_sell_qty) || in_array(null, $request->whole_sell_discount)) {
                        $input['whole_sell_qty'] = null;
                        $input['whole_sell_discount'] = null;
                    } else {
                        $input['whole_sell_qty'] = implode(',', $request->whole_sell_qty);
                        $input['whole_sell_discount'] = implode(',', $request->whole_sell_discount);
                    }
                }


                // Check Color
                if (empty($request->color_check)) {
                    $input['color'] = null;
                } else {
                    $input['color'] = implode(',', $request->color);
                }

                // Check Measurement
                if ($request->mesasure_check == "") {
                    $input['measure'] = null;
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

            // Check License

            if ($request->type == "License") {

                if (in_array(null, $request->license) || in_array(null, $request->license_qty)) {
                    $input['license'] = null;
                    $input['license_qty'] = null;
                } else {
                    $input['license'] = implode(',,', $request->license);
                    $input['license_qty'] = implode(',', $request->license_qty);
                }

            }

            // Check Features
            if (in_array(null, $request->features) || in_array(null, $request->colors)) {
                $input['features'] = null;
                $input['colors'] = null;
            } else {
                $input['features'] = implode(',', str_replace(',', ' ', $request->features));
                $input['colors'] = implode(',', str_replace(',', ' ', $request->colors));
            }

            //tags
            if (!empty($request->tags)) {
                $input['tags'] = implode(',', $request->tags);
            }

            // Conert Price According to Currency
            $input['price'] = ($input['price'] / $sign->value);
            $input['previous_price'] = ($input['previous_price'] / $sign->value);
            $input['user_id'] = $this->user->id;

            // store filtering attributes for physical product
            $attrArr = [];
            if (!empty($request->category_id)) {
                $catAttrs = Attribute::where('attributable_id', $request->category_id)->where('attributable_type', 'App\Models\Category')->get();
                if (!empty($catAttrs)) {
                    foreach ($catAttrs as $key => $catAttr) {
                        $in_name = $catAttr->input_name;
                        if ($request->has("$in_name")) {
                            $attrArr["$in_name"]["values"] = $request["$in_name"];
                            $attrArr["$in_name"]["prices"] = $request["$in_name" . "_price"];
                            if ($catAttr->details_status) {
                                $attrArr["$in_name"]["details_status"] = 1;
                            } else {
                                $attrArr["$in_name"]["details_status"] = 0;
                            }
                        }
                    }
                }
            }

            if (!empty($request->subcategory_id)) {
                $subAttrs = Attribute::where('attributable_id', $request->subcategory_id)->where('attributable_type', 'App\Models\Subcategory')->get();
                if (!empty($subAttrs)) {
                    foreach ($subAttrs as $key => $subAttr) {
                        $in_name = $subAttr->input_name;
                        if ($request->has("$in_name")) {
                            $attrArr["$in_name"]["values"] = $request["$in_name"];
                            $attrArr["$in_name"]["prices"] = $request["$in_name" . "_price"];
                            if ($subAttr->details_status) {
                                $attrArr["$in_name"]["details_status"] = 1;
                            } else {
                                $attrArr["$in_name"]["details_status"] = 0;
                            }
                        }
                    }
                }
            }
            if (!empty($request->childcategory_id)) {
                $childAttrs = Attribute::where('attributable_id', $request->childcategory_id)->where('attributable_type', 'App\Models\Childcategory')->get();
                if (!empty($childAttrs)) {
                    foreach ($childAttrs as $key => $childAttr) {
                        $in_name = $childAttr->input_name;
                        if ($request->has("$in_name")) {
                            $attrArr["$in_name"]["values"] = $request["$in_name"];
                            $attrArr["$in_name"]["prices"] = $request["$in_name" . "_price"];
                            if ($childAttr->details_status) {
                                $attrArr["$in_name"]["details_status"] = 1;
                            } else {
                                $attrArr["$in_name"]["details_status"] = 0;
                            }
                        }
                    }
                }
            }


            if (empty($attrArr)) {
                $input['attributes'] = NULL;
            } else {
                $jsonAttr = json_encode($attrArr);
                $input['attributes'] = $jsonAttr;
            }

            // Save Data
            $data->fill($input)->save();

            // Set SLug

            $prod = Product::find($data->id);
            if ($prod->type != 'Physical') {
                $prod->slug = Str::slug($data->name, '-') . '-' . strtolower(Str::random(3) . $data->id . Str::random(3));
            } else {
                $prod->slug = Str::slug($data->name, '-') . '-' . strtolower($data->sku);
            }
            $photo = $prod->photo;
            if ($request->is_photo == '0') {
                // Set Photo
                $newimg = Image::make(public_path() . '/assets/images/products/' . $prod->photo)->resize(800, 800);
                $photo = time() . Str::random(8) . '.jpg';
                $newimg->save(public_path() . '/assets/images/products/' . $photo);
            }


            // Set Thumbnail
            $img = Image::make(public_path() . '/assets/images/products/' . $prod->photo)->resize(285, 285);
            $thumbnail = time() . Str::random(8) . '.jpg';
            $img->save(public_path() . '/assets/images/thumbnails/' . $thumbnail);
            $prod->thumbnail = $thumbnail;
            $prod->photo = $photo;
            $prod->update();

            // Add To Gallery If any
            $lastid = $data->id;
            if ($files = $request->file('gallery')) {
                foreach ($files as $key => $file) {
                    $extensions = ['jpeg', 'jpg', 'png', 'svg'];
                    if (!in_array($file->getClientOriginalExtension(), $extensions)) {
                        return response()->json(array('errors' => ['Image format not supported']));
                    }
                    if (in_array($key, $request->galval)) {
                        $gallery = new Gallery;
                        $name = \PriceHelper::ImageCreateName($file);
                        $img = Image::make($file->getRealPath())->resize(800, 800);
                        $thumbnail = time() . Str::random(8) . '.jpg';
                        $img->save(public_path() . '/assets/images/galleries/' . $name);
                        $gallery['photo'] = $name;
                        $gallery['product_id'] = $lastid;
                        $gallery->save();
                    }
                }
            }
            //logic Section Ends

            //--- Redirect Section
            $msg = __('New Product Added Successfully.') . '<a href="' . route('vendor-prod-index') . '">' . __('View Product Lists.') . '</a>';
            return response()->json($msg);
            //--- Redirect Section Ends
        } else {
            //--- Redirect Section
            return response()->json(array('errors' => [0 => __('You Can\'t Add More Product.')]));

            //--- Redirect Section Ends
        }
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
            if (file_exists(public_path() . '/assets/images/products/' . $data->photo)) {
                unlink(public_path() . '/assets/images/products/' . $data->photo);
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
