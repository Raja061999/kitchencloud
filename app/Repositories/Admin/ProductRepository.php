<?php
namespace App\Repositories\Admin;

use App\Interfaces\Admin\ProductInterface;
use App\CentralLogics\Helpers;
use App\Model\Category;
use App\Model\Product;
use App\Model\Review;
use Illuminate\Support\Facades\Validator;
use App\Rules\EqualImageSize;
use Illuminate\Support\Facades\Storage;
use App\Model\Translation;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Http\Resources\Core;
use Illuminate\Validation\Rule;
class ProductRepository implements ProductInterface{

     private $category;
     private $product;
     private $review;
     private $translation;
     private  $core;
     private  $helpers;
    public function __construct(Category $category,Product $product,Review $review,Translation  $translation,Core $core,Helpers $helpers){
      $this->category = $category;
      $this->product = $product;
      $this->review = $review;
      $this->translation = $translation;
      $this->core = $core;
      $this->helpers = $helpers;
    }

    public function variant_combination($request){
        $options = [];
        $price = $request->price;
        $product_name = $request->name;

        if ($request->has('choice_no')) {
            foreach ($request->choice_no as $key => $no) {
                $name = 'choice_options_' . $no;
                $my_str = implode('', $request[$name]);
                array_push($options, explode(',', $my_str));
            }
        }

        $result = [[]];
        foreach ($options as $property => $property_values) {
            $tmp = [];
            foreach ($result as $result_item) {
                foreach ($property_values as $property_value) {
                    $tmp[] = array_merge($result_item, [$property => $property_value]);
                }
            }
            $result = $tmp;
        }
        $combinations = $result;
        return response()->json([
            'view' => view('admin-views.product.partials._variant-combinations', compact('combinations', 'price', 'product_name'))->render(),
        ]);
    }
    public function get_categories($request){

        $cat = $this->category->where(['parent_id' => $request->parent_id,'status'=> 1])->get();
        $res = '<option value="' . 0 . '" disabled selected>---Select---</option>';
        foreach ($cat as $row) {
            if ($row->id == $request->sub_category) {
                $res .= '<option value="' . $row->id . '" selected >' . $row->name . '</option>';
            } else {
                $res .= '<option value="' . $row->id . '">' . $row->name . '</option>';
            }
        }
        return response()->json([
            'options' => $res,
        ]);
    }
    public function index(){

        $categories = $this->category->where(['position' => 0,'status'=> 1])->get();
        return view('admin-views.product.index', compact('categories'));
    }
    public function list($request){

        $search = $request['search'];
        $products = $this->core->search($request,$this->product,['id', 'name']);
        $image_path = env('IMAGE_URL');
        return view('admin-views.product.list', compact('products', 'search', 'image_path'));
    }
    public function search($request){

        $key = explode(' ', $request['search']);
        $products = $this->product->where(function ($q) use ($key) {
            foreach ($key as $value) {
                $q->orWhere('name', 'like', "%{$value}%");
            }
        })->get();
        return response()->json([
            'view' => view('admin-views.product.partials._table', compact('products'))->render()
        ]);

    }
    public function view($id){

        $image_path = env('IMAGE_URL');
        $product = $this->product->where(['id' => $id])->first();
        $reviews = $this->review->where(['product_id' => $id])->latest()->paginate($this->helpers->pagination_limit());
        return view('admin-views.product.view', compact('product', 'reviews','image_path'));
    }
    public function store($request){
        $request->merge(['temp' => $request->name[0]]);
        $request->merge(['short_description' => strip_tags($request->description[0])]);


        $validator = Validator::make($request->all(), [
            'temp' => [
                'required',
                Rule::unique('products','name')->where(function ($query) {
                    $query->whereNull('deleted_at');
                }),
            ],
            'category_id' => 'required',
            'images' => ['required', 'array', new EqualImageSize],
            'total_stock' => 'required|numeric|min:1',
            'price' => 'required|numeric|min:1',
            'sub_category_id' => 'required',
            'short_description' => 'required',
            'full_description' => 'required',
            'tax_type' => 'required',
            'unit' => 'required',
            'tax' => 'required',

        ], [
            'temp.required' => 'Product name is required!',
            'category_id.required' => 'Category  is required!',
            'sub_category_id.required' => 'Sub category  is required!',
            'full_description.required' => 'Full Description is required',
            'short_description' => 'Short Description is required',
            'price.min' => 'Price cannot be 0!' ,
            'tax_type' => 'Tax type is required',
            'unit' => 'Unit is required',
            'tax' => 'Tax is required',
            'total_stock.min' => 'Stock cannot be 0',
            'total_stock' => 'Total stock is required',
            'temp.unique' => 'Product name has been already taken'
        ]);

        if ($request['discount_type'] == 'percent') {
            $dis = ($request['price'] / 100) * $request['discount'];
        } else {
            $dis = $request['discount'];
        }

        if ($request['price'] <= $dis) {
            $validator->getMessageBag()->add('unit_price', 'Discount can not be more or equal to the price!');
        }

        $img_names = [];
        if (!empty($request->file('images'))) {
            foreach ($request->images as $img) {
                $product_filePath="product/";
                $image_data = $this->core->imageStatus($product_filePath, $img);
                $img_names[] = $image_data;
            }
            $image_data = json_encode($img_names);
        } else {
            $image_data = json_encode([]);
        }

        $p = new Product;
        $p->name = $request->name[array_search('en', $request->lang)];
        // dd($request->name);

        $category = [];
        if ($request->category_id != null) {
            $category[] = [
                'id' => $request->category_id,
                'position' => 1,
            ];
        }
        if ($request->sub_category_id != null) {
            $category[] = [
                'id' => $request->sub_category_id,
                'position' => 2,
            ];
        }
        if ($request->sub_sub_category_id != null) {
            $category[] = [
                'id' => $request->sub_sub_category_id,
                'position' => 3,
            ];
        }

        $p->category_ids = json_encode($category);
        $p->description = $request->description[array_search('en', $request->lang)];

        $choice_options = [];
        if ($request->has('choice')) {
            foreach ($request->choice_no as $key => $no) {
                $str = 'choice_options_' . $no;
                if ($request[$str][0] == null) {
                    $validator->getMessageBag()->add('name', 'Attribute choice option values can not be null!');
                    return response()->json(['errors' => $this->helpers->error_processor($validator)]);
                }
                $item['name'] = 'choice_' . $no;
                $item['title'] = $request->choice[$key];
                $item['options'] = explode(',', implode('|', preg_replace('/\s+/', ' ', $request[$str])));
                $choice_options[] = $item;
            }
        }

        $p->choice_options = json_encode($choice_options);
        $variations = [];
        $options = [];
        if ($request->has('choice_no')) {
            foreach ($request->choice_no as $key => $no) {
                $name = 'choice_options_' . $no;
                $my_str = implode('|', $request[$name]);
                $options[] = explode(',', $my_str);
            }
        }
        //Generates the combinations of customer choice options
        $combinations = $this->helpers->combinations($options);

        $stock_count = 0;
        if (count($combinations[0]) > 0) {
            foreach ($combinations as $key => $combination) {
                $str = '';
                foreach ($combination as $k => $item) {
                    if ($k > 0) {
                        $str .= '-' . str_replace(' ', '', $item);
                    } else {
                        $str .= str_replace(' ', '', $item);
                    }
                }
                $item = [];
                $item['type'] = $str;
                $item['price'] = abs($request['price_' . str_replace('.', '_', $str)]);
                $item['stock'] = abs($request['stock_' . str_replace('.', '_', $str)]);
                $variations[] = $item;
                $stock_count += $item['stock'];
            }
        } else {
            $stock_count = (integer)$request['total_stock'];
        }

        if ((integer)$request['total_stock'] != $stock_count) {
            $validator->getMessageBag()->add('total_stock', 'Stock calculation mismatch!');
        }

        if ($validator->getMessageBag()->count() > 0) {
            return response()->json(['errors' => $this->helpers->error_processor($validator)]);
        }

        $data = $request->input('ingredient');

        $myArray = explode(',', $data);
        $encoded =  json_encode($myArray, true);

        $currency = $this->helpers->currency_symbol();
        //combinations end
        $p->variations = json_encode($variations);
        $p->price = $request->price;
        $p->unit = $request->unit;
        $p->image = $image_data;
        $p->currency = $currency;

        $p->tax = $request->tax_type == 'amount' ? $request->tax : $request->tax;
        $p->tax_type = $request->tax_type;

        $p->discount = $request->discount_type == 'amount' ? $request->discount : $request->discount;
        $p->discount_type = $request->discount_type;
        $p->total_stock = $request->total_stock;
        $p->special_menu = !(is_numeric($request->special_menu)) ? ($request->special_menu == 'on' ? 1 : 0) : $request->special_menu;
        $p->is_veg = !(is_numeric($request->is_veg)) ? ($request->is_veg == 'on' ? 1 : 0) : $request->is_veg;
        $p->is_addons = !(is_numeric($request->is_addons)) ? ($request->is_addons == 'on' ? 1 : 0) : $request->is_addons;
        $p->addons = $request->has('addons') ? json_encode($request->addons) : null;
        $p->ingredient = $encoded;
        $p->full_description = $request->full_description;
        $p->chef_choice = !(is_numeric($request->chef_choice)) ? ($request->chef_choice == 'on' ? 1 : 0) : $request->chef_choice;



        $p->attributes = $request->has('attribute_id') ? json_encode($request->attribute_id) : json_encode([]);
        $p->save();

        $data = [];
        foreach ($request->lang as $index => $key) {
            if ($request->name[$index] && $key != 'en') {
                $data[] = array(
                    'translationable_type' => 'App\Model\Product',
                    'translationable_id' => $p->id,
                    'locale' => $key,
                    'key' => 'name',
                    'value' => $request->name[$index],
                );
            }
            if ($request->description[$index] && $key != 'en') {
                $data[] = array(
                    'translationable_type' => 'App\Model\Product',
                    'translationable_id' => $p->id,
                    'locale' => $key,
                    'key' => 'description',
                    'value' => $request->description[$index],
                );
            }
        }

        $this->translation->insert($data);

        return response()->json([], 200);
    }
    public function edit($id){

        $image_path = env('IMAGE_URL');
        $product = $this->product->withoutGlobalScopes()->with('translations')->find($id);
        $product_category = json_decode($product->category_ids);
        $ingredient = str_replace(['[', ']', '"'], '', $product->ingredient);
        $categories = $this->category->where(['parent_id' => 0,'status'=>1])->get();
        return view('admin-views.product.edit', compact('product', 'product_category', 'categories', 'image_path','ingredient'));
    }
    public function status($request){

        $product = $this->product->find($request->id);
        $product->status = $request->status;
        $product->save();

        return $this->core->toastr('Product status updated!');
    }
    public function update($request, $id){

        $request->merge(['temp' => $request->name[0]]);
        $request->merge(['short_description' => strip_tags($request->description[0])]);


        $validator = Validator::make($request->all(), [
            'temp' => [
                'required',
                Rule::unique('products', 'name')->where(function ($query) use ($id) {
                    $query->whereNot('id', $id)->whereNull('deleted_at');
                }),
            ],
            'category_id' => 'required',
            'images' => [ 'array', new EqualImageSize],
            'total_stock' => 'required|numeric|min:1',
            'price' => 'required|numeric|min:1',
            'sub_category_id' => 'required',
            'short_description' => 'required',
            'full_description' => 'required',
            'tax_type' => 'required',
            'unit' => 'required',
            'tax' => 'required',

        ],
            [
                'temp.required' => 'Product name is required!',
                'category_id.required' => 'Category  is required!',
                'sub_category_id.required' => 'Sub category  is required!',
                'full_description.required' => 'Full Description is required',
                'short_description' => 'Short Description is required',
                'price.min' => 'Price cannot be 0!',
                'tax_type' => 'Tax type is required',
                'unit' => 'Unit is required',
                'tax' => 'Tax is required',
                'total_stock.min' => 'Stock cannot be 0',
                'total_stock' => 'Total stock is required',
                'temp.unique' => 'Product Name has been already taken'
            ]
        );
        if ($request['discount_type'] == 'percent') {
            $dis = ($request['price'] / 100) * $request['discount'];
        } else {
            $dis = $request['discount'];
        }

        if ($request['price'] <= $dis) {
            $validator->getMessageBag()->add('unit_price', 'Discount can not be more or equal to the price!');
        }

        $p = $this->product->find($id);
        $images = json_decode($p->image);
        if (!empty($request->file('images'))) {
            foreach ($request->images as $img) {

                $product_filePath="product/";
                $image_data = $this->core->imageStatus($product_filePath, $img);
                $images[] = $image_data;
            }

        }

        if (!count($images)) {
            $validator->getMessageBag()->add('images', 'Image can not be empty!');
        }

        $p->name = $request->name[array_search('en', $request->lang)];

        $category = [];
        if ($request->category_id != null) {
            $category[] = [
                'id' => $request->category_id,
                'position' => 1,
            ];
        }
        if ($request->sub_category_id != null) {
            $category[] = [
                'id' => $request->sub_category_id,
                'position' => 2,
            ];
        }
        if ($request->sub_sub_category_id != null) {
            $category[] = [
                'id' => $request->sub_sub_category_id,
                'position' => 3,
            ];
        }

        $p->category_ids = json_encode($category);
        $p->description = $request->description[array_search('en', $request->lang)];

        $choice_options = [];
        if ($request->has('choice')) {
            foreach ($request->choice_no as $key => $no) {
                $str = 'choice_options_' . $no;
                if ($request[$str][0] == null) {
                    $validator->getMessageBag()->add('name', 'Attribute choice option values can not be null!');
                    return response()->json(['errors' => $this->helpers->error_processor($validator)]);
                }
                $item['name'] = 'choice_' . $no;
                $item['title'] = $request->choice[$key];
                $item['options'] = explode(',', implode('|', preg_replace('/\s+/', ' ', $request[$str])));
                $choice_options[] = $item;
            }
        }
        $p->choice_options = json_encode($choice_options);
        $variations = [];
        $options = [];
        if ($request->has('choice_no')) {
            foreach ($request->choice_no as $key => $no) {
                $name = 'choice_options_' . $no;
                $my_str = implode('|', $request[$name]);
                $options[] = explode(',', $my_str);
            }
        }

        //Generates the combinations of customer choice options
        $combinations = $this->helpers->combinations($options);
        $stock_count = 0;
        if (count($combinations[0]) > 0) {
            foreach ($combinations as $key => $combination) {
                $str = '';
                foreach ($combination as $k => $item) {
                    if ($k > 0) {
                        $str .= '-' . str_replace(' ', '', $item);
                    } else {
                        $str .= str_replace(' ', '', $item);
                    }
                }
                $item = [];
                $item['type'] = $str;
                $item['price'] = abs($request['price_' . str_replace('.', '_', $str)]);
                $item['stock'] = abs($request['stock_' . str_replace('.', '_', $str)]);
                $variations[] = $item;
                $stock_count += $item['stock'];
            }
        } else {
            $stock_count = (integer)$request['total_stock'];
        }

        if ((integer)$request['total_stock'] != $stock_count) {
            $validator->getMessageBag()->add('total_stock', 'Stock calculation mismatch!');
        }

        if ($validator->getMessageBag()->count() > 0) {
            return response()->json(['errors' => $this->helpers->error_processor($validator)]);
        }

        $data = $request->input('ingredient');
        $data = implode(',', $data);
        $myArray = explode(',', $data);
        $encoded =  json_encode($myArray, true);

        //combinations end
        $currency = $this->helpers->currency_symbol();
        $p->currency =$currency;
        $p->variations = json_encode($variations);
        $p->unit = $request->unit;
        $p->image = json_encode($images);
        $p->price = $request->price;

        $p->tax = $request->tax_type == 'amount' ? $request->tax : $request->tax;
        $p->tax_type = $request->tax_type;

        $p->discount = $request->discount_type == 'amount' ? $request->discount : $request->discount;
        $p->discount_type = $request->discount_type;
        $p->total_stock = $request->total_stock;
        $p->special_menu = !(is_numeric($request->special_menu)) ? ($request->special_menu == 'on' ? 1 : 0) : $request->special_menu;
        $p->is_veg = !(is_numeric($request->is_veg)) ? ($request->is_veg == 'on' ? 1 : 0) : $request->is_veg;
        $p->is_addons = !(is_numeric($request->is_addons)) ? ($request->is_addons == 'on' ? 1 : 0) : $request->is_addons;
        $p->addons = $request->has('addons') ? json_encode($request->addons) : null;
        $p->ingredient = $encoded;
        $p->full_description = $request->full_description;
        $p->chef_choice = !(is_numeric($request->chef_choice)) ? ($request->chef_choice == 'on' ? 1 : 0) : $request->chef_choice;

        $p->attributes = $request->has('attribute_id') ? json_encode($request->attribute_id) : json_encode([]);
        $p->save();


        foreach ($request->lang as $index => $key) {
            if ($request->name[$index] && $key != 'en') {
                $this->translation->updateOrInsert(
                    ['translationable_type' => 'App\Model\Product',
                        'translationable_id' => $p->id,
                        'locale' => $key,
                        'key' => 'name'],
                    ['value' => $request->name[$index]]
                );
            }
            if ($request->description[$index] && $key != 'en') {
                $this->translation->updateOrInsert(
                    ['translationable_type' => 'App\Model\Product',
                        'translationable_id' => $p->id,
                        'locale' => $key,
                        'key' => 'description'],
                    ['value' => $request->description[$index]]
                );
            }
        }

        return response()->json([], 200);

    }
    public function delete($request){

        $product = $this->product->find($request->id);
        foreach (json_decode($product['image'], true) as $img) {
            if (Storage::disk('s3')->exists('product/'.'.'.pathinfo($img, PATHINFO_EXTENSION), $img)) {
                Storage::disk('s3')->delete('product/'.'.'.pathinfo($img, PATHINFO_EXTENSION), $img);
            }
        }
        $product->delete();
        return $this->core->toastr(translate('Product removed!'));
    }
    public function remove_image($id, $name){

        $product = $this->product->find($id);
        $name = 'product/./'.$name;
        $img_arr = [];
        foreach (json_decode($product['image'], true) as $img) {
            if (strcmp($img, $name) != 0) {
                $img_arr[] = $img;
            }
        }

        if (count($img_arr) == 0) {
            return $this->core->toastr(translate('Product must have at least one image!'));
        }

        if (Storage::disk('s3')->exists('product/'.'.'.pathinfo($name, PATHINFO_EXTENSION), $name)) {
            Storage::disk('s3')->delete('product/'.'.'.pathinfo($name, PATHINFO_EXTENSION), $name);
        }

        $this->product->where(['id' => $id])->update([
            'image' => json_encode($img_arr)
        ]);

        return $this->core->toastr(translate('Product must have at least one image!'));


    }
    public function bulk_import_data($request){

        try {
            $collections = (new FastExcel)->import($request->file('products_file'));
        } catch (\Exception $exception) {
            return $this->core->toastr(translate('You have uploaded a wrong format file, please upload the right file.'),'error');
        }

        $col_key = ['name','description','price','tax','category_id','sub_category_id','discount','discount_type','tax_type','unit','total_stock'];
        foreach ($collections as $key => $collection) {

            foreach ($collection as $key => $value) {
                if ($key!="" && !in_array($key, $col_key)) {
                    return $this->core->toastr('Please upload the correct format file.','error');
                }
            }
        }

        $data = [];
        $dis = 0;

        foreach ($collections as $key => $collection) {
            if ($collection[$key] === "") {
                return $this->core->toastr('Please fill '.$key.' field of row ' . ($key + 2),'error');
            }


            if (!is_numeric($collection[$key])) {
                return $this->core->toastr(''.ucfirst($key).' of row ' . ($key + 2) . ' must be number','error');
            }

            $product = [
                'discount_type' => $collection['discount_type'],
                'discount' => $collection['discount'],
            ];
            if ($collection['price'] <= $this->helpers->discount_calculate($product, $collection['price'])) {
                return $this->core->toastr('Discount can not be more or equal to the price!','error');
            }
        }

        foreach ($collections as $collection) {
            $data[] = [
                'name' => $collection['name'],
                'description' => $collection['description'],
                'image' => json_encode(['def.png']),
                'price' => $collection['price'],
                'variations' => json_encode([]),
                'tax' => $collection['tax'],
                'status' => 1,
                'attributes' => json_encode([]),
                'category_ids' => json_encode([['id' => (string)$collection['category_id'], 'position' => 0], ['id' => (string)$collection['sub_category_id'], 'position' => 1]]),
                'choice_options' => json_encode([]),
                'discount' => $collection['discount'],
                'discount_type' => $collection['discount_type'],
                'tax_type' => $collection['tax_type'],
                'unit' => $collection['unit'],
                'total_stock' => $collection['total_stock'],
                'created_at' => now(),
                'updated_at' => now()
            ];
        }
       $this->product->insert($data);
        return $this->core->toastr(count($data) . translate('_Products imported successfully'));
    }
    public function bulk_export_data(){


        $storage = [];
        $products = $this->product->all();

        foreach ($products as $item) {
            $category_id = 0;
            $sub_category_id = 0;
            foreach (json_decode($item->category_ids, true) as $category) {
                if ($category['position'] == 1) {
                    $category_id = $category['id'];
                } else if ($category['position'] == 2) {
                    $sub_category_id = $category['id'];
                }
            }

            if (!isset($item->name)) {
                $item->name = 'Unnamed Product';
            }

            if (!isset($item->description)) {
                $item->description = 'No description available';
            }

            $storage[] = [
                'name' => $item->name,
                'description' => $item->description,
                'category_id' => $category_id,
                'sub_category_id' => $sub_category_id,
                'price' => $item->price,
                'tax' => $item->tax,
                'status' => $item->status,
                'discount' => $item->discount,
                'discount_type' => $item->discount_type,
                'tax_type' => $item->tax_type,
                'unit' => $item->unit,
                'total_stock' => $item->total_stock,
            ];
        }

        return (new FastExcel($storage))->download('products.xlsx');
    }



}
