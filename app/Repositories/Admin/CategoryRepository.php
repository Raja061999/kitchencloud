<?php

namespace App\Repositories\Admin;



use App\Interfaces\Admin\CategoryInterface;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\Core;
use App\Model\Translation;
use App\Model\Category;
use App\Model\Product;
use Auth;

class CategoryRepository implements CategoryInterface
{

    private $translation;
    private $category;
    private $columns;
    private $product;
    private $auth;
    public $core;

    public function __construct(Core $core, Category $category, Translation $translation,Product $product)
    {
        $this->translation = $translation;
        $this->category    = $category;
        $this->auth        = auth('admin');
        $this->product     = $product;
        $this->columns     = ['name'];
        $this->core        = $core;
    }

    public function index($request){
        $search = $request['search'];
        $categories= $this->core->search($request,$this->category->where(['position' => 0]),$this->columns);
        $image_path = env('IMAGE_URL');
        return view('admin-views.category.index', compact('categories', 'search', 'image_path'));
    }

   public function sub_index($request){

        $query_param = [];
        $search = $request['search'];
        if ($request->has('search')) {
            $key = explode(' ', $request['search']);
            $categories = $this->category->with(['parent'])->where(['position' => 1])
                ->where(function ($q) use ($key) {
                    foreach ($key as $value) {
                        $q->orWhere('name', 'like', "%{$value}%");
                    }
                });
            $query_param = ['search' => $request['search']];
        } else {
            $categories = $this->category->with(['parent'])->where(['position' => 1]);
        }
        $categories = $categories->latest()->paginate($this->core->getPagination())->appends($query_param);
        return view('admin-views.category.sub-index', compact('categories', 'search'));
    }

    public function store($request)
    {

        $cat = $this->category->where('name', $request->name)->where('parent_id', $request->parent_id ?? 0)->first();
        if (isset($cat)) {
            return $this->core->toastr($request->parent_id == null ? 'Category' . ' already exists!' : 'Sub-category' . ' already exists!', 'error');
        }

        if (!empty($request->file('image'))) {
            $category_filePath = "category/";
            $image_name = $this->core->imageStatus($category_filePath, $request->file('image'));
        } else {
            $image_name = 'def.png';
        }
        if (!empty($request->file('banner_image'))) {
            $banner_filePath = "category/banner/";
            $banner_image_name = $this->core->imageStatus($banner_filePath, $request->file('banner_image'));
        } else {
            $banner_image_name = 'def.png';
        }

        $category = $this->category;
        $category->name = $request->name[array_search('en', $request->lang)];
        $category->image = $image_name;
        $category->banner_image = $banner_image_name;
        $category->parent_id = $request->parent_id == null ? 0 : $request->parent_id;
        $category->position = $request->position;
        $category->save();

        $data = [];
        foreach ($request->lang as $index => $key) {
            if ($request->name[$index] && $key != 'en') {
                $data[] = array(
                    'translationable_type' => 'App\Model\Category',
                    'translationable_id' => $category->id,
                    'locale' => $key,
                    'key' => 'name',
                    'value' => $request->name[$index],
                );
            }
        }
        if (count($data)) {
            $this->translation->insert($data);
        }

        return $this->core->toastr($request->parent_id == 0 ? \App\CentralLogics\translate('Category Added Successfully!') : \App\CentralLogics\translate('Sub Category Added Successfully!'));
    }

    public function edit($id)
    {
        $image_path = env('IMAGE_URL');
        $category = $this->category->withoutGlobalScopes()->with('translations')->find($id);
        return view('admin-views.category.edit', compact('category', 'image_path'));
    }

    public function status($request)
    {
        if($request->status == 1){
            $status = $this->core->changeStatus($this->category, 'status', $request->id, $request->status);
            if ($status) {
                $category = $this->category->find($request->id);
                return $this->core->toastr($category->parent_id == 0 ? \App\CentralLogics\translate('Category status updated!') : \App\CentralLogics\translate('Sub Category status updated!'));
            } else {
                return $this->core->toastr('Something went wrong! try again', 'error');
            }
        }
        $category_id = 0;
        $categories = [];
        $category = $this->category->find($request->id);
        $product = $this->product->get('category_ids');
        foreach($product as $id){
            $categories[] = json_decode($id['category_ids'], true);
        }
        foreach($categories as $list){
            if($request->id == $list[1]['id']){
                $category_id = $request->id;
            }
        }
        if($category_id != 0){
            return $this->core->toastr( \App\CentralLogics\translate('Change product status!'), 'warning');
        }
        if (Storage::disk('public')->exists('category/' . $category['image'])) {
            Storage::disk('public')->delete('category/' . $category['image']);
        }
        if ($category->childes->count() == 0) {
            $status = $this->core->changeStatus($this->category, 'status', $request->id, $request->status);
            if ($status) {
                $category = $this->category->find($request->id);
                return $this->core->toastr($category->parent_id == 0 ? \App\CentralLogics\translate('Category status updated!') : \App\CentralLogics\translate('Sub Category status updated!'));
            } else {
                return $this->core->toastr('Something went wrong! try again', 'error');
            }
        } else {
            return $this->core->toastr($category->parent_id == 0 ? \App\CentralLogics\translate('Change subcategories status!') : \App\CentralLogics\translate('Change categories status!'), 'warning');
        }   
    }

    public function update($id, $request)
    {
        $category = $this->category->find($id);
        $category->name = $request->name[array_search('en', $request->lang)];
        $category->parent_id = $request->parent_id == null ? 0 : $request->parent_id;
        if ($request->has('image') || $request->has('banner_image')) {
            $category_filePath = "category/";
            $category->image = $request->has('image') ? $this->core->imageStatus($category_filePath, $request->file('image')) : $category->image;
            $banner_filePath = "category/banner/";
            $category->banner_image = $request->has('banner_image') ? $this->core->imageStatus($banner_filePath, $request->file('banner_image')) : $category->banner_image;
        }
        $category->save();
        foreach ($request->lang as $index => $key) {
            if ($request->name[$index] && $key != 'en') {
                $this->translation->updateOrInsert(
                    [
                        'translationable_type' => 'App\Model\Category',
                        'translationable_id' => $category->id,
                        'locale' => $key,
                        'key' => 'name'
                    ],
                    ['value' => $request->name[$index]]
                );
            }
        }

        return $this->core->toastr($category->parent_id == 0 ? \App\CentralLogics\translate('Category updated successfully!') : \App\CentralLogics\translate('Sub Category updated successfully!'));

    }

    public function delete($request)
    {
        $category_id = 0;
        $categories = [];
        $category = $this->category->find($request->id);
        $product = $this->product->get('category_ids');
        foreach($product as $id){
            $categories[] = json_decode($id['category_ids'], true);
        }
        foreach($categories as $list){
            if($request->id == $list[1]['id']){
                $category_id = $request->id;
            }
        }
        if($category_id != 0){
            return $this->core->toastr( \App\CentralLogics\translate('Remove product first!'), 'warning');
        }
        if (Storage::disk('public')->exists('category/' . $category['image'])) {
            Storage::disk('public')->delete('category/' . $category['image']);
        }
        if ($category->childes->count() == 0) {
            $category->delete();
            return $this->core->toastr($category->parent_id == 0 ? \App\CentralLogics\translate('Category removed!') : \App\CentralLogics\translate('Sub Category removed!'));
        } else {
            return $this->core->toastr($category->parent_id == 0 ? \App\CentralLogics\translate('Remove subcategories first!') : \App\CentralLogics\translate('Remove categories first!'), 'warning');
        }
    }

    public function transform_products($filteredProducts)
    {
        $transformedData = [];
        foreach ($filteredProducts as $product) {
            $categoryAttributes = json_decode($product->category_ids, true);
            $category = Category::find($categoryAttributes[0]['id']);
            $subCategory = Category::find($categoryAttributes[1]['id']);
            $transformedProduct = $this->transform_only_products($product);

            $existingCategoryIndex = $this->findCategoryIndex($transformedData, $category->id);

            if ($existingCategoryIndex !== null) {
                $existingSubCategoryIndex = $this->findSubCategoryIndex(
                    $transformedData[$existingCategoryIndex]['subCategory'],
                    $subCategory->id
                );

                if ($existingSubCategoryIndex !== null) {
                    $transformedData[$existingCategoryIndex]['subCategory'][$existingSubCategoryIndex]['products'][] = $transformedProduct;
                    continue;
                }

                // If the subcategory doesn't exist, create it and add the product
                $transformedData[$existingCategoryIndex]['subCategory'][] = $this->createSubCategoryArray($subCategory, $categoryAttributes, $transformedProduct);
            } else {
                // If the category doesn't exist, create it along with subcategory and product
                $transformedData[] = $this->createCategoryArray($category, $subCategory, $categoryAttributes, $transformedProduct);
            }
        }

        return $transformedData;
    }

    private function findCategoryIndex($transformedData, $categoryId)
    {
        foreach ($transformedData as $index => $transformedCategory) {
            if ($transformedCategory['id'] === $categoryId) {
                return $index;
            }
        }

        return null;
    }

    private function findSubCategoryIndex($subCategories, $subCategoryId)
    {
        foreach ($subCategories as $index => $existingSubCategory) {
            if ($existingSubCategory['id'] === $subCategoryId) {
                return $index;
            }
        }

        return null;
    }

    private function createCategoryArray($category, $subCategory, $categoryAttributes, $transformedProduct)
    {
        return [
            'id' => $category->id,
            'name' => $category->name,
            'parent_id' => $category->parent_id,
            'position' => $categoryAttributes[0]['position'],
            'status' => $category->status,
            'created_at' => $category->created_at,
            'updated_at' => $category->updated_at,
            'image' => $_ENV['IMAGE_URL'] . $category->image,
            'banner_image' => $_ENV['IMAGE_URL'] . $category->banner_image,
            'subCategory' => [
                [
                    'id' => $subCategory->id,
                    'name' => $subCategory->name,
                    'parent_id' => $subCategory->parent_id,
                    'position' => $categoryAttributes[1]['position'],
                    'status' => $subCategory->status,
                    'created_at' => $subCategory->created_at,
                    'updated_at' => $subCategory->updated_at,
                    'image' => $_ENV['IMAGE_URL'] . $subCategory->image,
                    'banner_image' => $_ENV['IMAGE_URL'] . $subCategory->banner_image,
                    'products' => [$transformedProduct],
                    'translations' => $subCategory->translations,
                ],
            ],
            'translations' => $category->translations,
        ];
    }
    private function createSubCategoryArray($subCategory, $categoryAttributes, $transformedProduct)
    {
        return [
            'id' => $subCategory->id,
            'name' => $subCategory->name,
            'parent_id' => $subCategory->parent_id,
            'position' => $categoryAttributes[1]['position'],
            'status' => $subCategory->status,
            'created_at' => $subCategory->created_at,
            'updated_at' => $subCategory->updated_at,
            'image' => $_ENV['IMAGE_URL'] . $subCategory->image,
            'banner_image' => $_ENV['IMAGE_URL'] . $subCategory->banner_image,
            'products' => [$transformedProduct],
            'translations' => $subCategory->translations,
        ];
    }
    public function transform_only_products($product){

        $categoryAttributes          = json_decode($product->category_ids,true);
        $discount_price = $product->price - (($product->discount != 0) ? ($product->discount_type != 'amount' ? (($product->price / 100) * $product->discount) : ($product->discount)) : 0);
        $product['discount_price']   = round($discount_price, 2);
        $product['description']      = strip_tags($product->description);
        $product['category_ids']     = $categoryAttributes ?? '';
        // $product['offerTag']         = $product->offerTag ?? '';
        $product['addons']           = json_decode($product->addons,true) ?? [];
        $product['attributes']       = json_decode($product->attributes,true) ?? [];
        $product['ingredient']       = json_decode($product->ingredient,true) ?? [];
        $product['rating']           = $product->rating ?? '';
        $product['is_veg']           = $product->is_veg ?? true;
        $product['full_description'] = $product->full_description ?? '';
        unset($product['rating']);
        if(is_array(json_decode($product->image,true))){
            $decodedProductImages = json_decode($product->image,true);
            // return $product;
            if ($decodedProductImages[0] !== false) {
                $transformedImage = array_map(function ($image) {
                    return $_ENV['IMAGE_URL'] . $image;
                }, $decodedProductImages);
            } else {
                $transformedImage = [];
            }
        }
        else{
            $transformedImage = $product->image;
        }
        $product['image']     = $transformedImage;
        return $product;
    }
    public function transform_only_multiple_products($products){
        $allProducts = [];
        foreach ($products as  $product) {
            array_push($allProducts,$this->transform_only_products($product));
        }
        return $allProducts;
    }



}
