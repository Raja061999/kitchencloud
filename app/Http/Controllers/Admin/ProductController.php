<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;
use App\Interfaces\Admin\ProductInterface;  
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\Core;
class ProductController extends Controller
{
    private $productInterface;
    private Core $core;

    public function __construct(ProductInterface $productInterface,Core $core)
    {
        $this->productInterface = $productInterface;
        $this->core=$core;

    }

    public function variant_combination(Request $request)
    {
        $response = $this->productInterface->variant_combination($request);
        return $response;
    }

    public function get_categories(Request $request)
    {
        $response = $this->productInterface->get_categories($request);
        return $response;
    }
    public function index()
    {
        if(isset(Auth::guard('admin')->user()->id)){
            $this->core->global_gate('add_new_product_page_access');
        }
       $response = $this->productInterface->index();
        return $response;
    }

    public function list(Request $request)
    {
        if(isset(Auth::guard('admin')->user()->id)){
        $this->core->global_gate('product_list_page_access');
        }
        $response = $this->productInterface->list($request);
        return $response;
    }

    public function search(Request $request)
    {
        $response = $this->productInterface->search($request);
        return $response;
    }

    public function view($id)
    {
        $response = $this->productInterface->view($id);
        return $response;
    }

    public function store(Request $request)
    {
        $response = $this->productInterface->store($request);
        return $response;
    }

    public function edit($id)
    {
        $response = $this->productInterface->edit($id);
        return $response;
    }

    public function status(Request $request)
    {
        $response = $this->productInterface->status($request);
        return $response;
    }

    public function update(Request $request, $id)
    {

        $response = $this->productInterface->update($request, $id);
        return $response;
    }

    public function delete(Request $request)
    {
        $response = $this->productInterface->delete($request);
        return $response;
    }

    public function remove_image($id, $name)
    {
        $response = $this->productInterface->remove_image($id, $name);
        return $response;
    }
    public function bulk_import_index()
    {
        $this->core->global_gate('product_bulk_import_page_access');
        return view('admin-views.product.bulk-import');
    }

    public function bulk_import_data(Request $request)
    {

        $response = $this->productInterface->bulk_import_data($request);
        return $response;
    }
    public function bulk_export_data()
    {
        $this->core->global_gate('product_bulk_import_page_access');
        $response = $this->productInterface->bulk_export_data();
        return $response;
    }
}
