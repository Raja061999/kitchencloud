<?php

namespace App\Repositories\Admin;


use App\Interfaces\Admin\AttributeInterface;
use App\CentralLogics\Helpers;
use App\Model\Attribute;
use App\Model\Translation;
use App\Http\Resources\Core;



class AttributeRepository implements AttributeInterface
{
    private $core;

    public $attribute;

    private $translation;


    public function __construct( Attribute $attribute,Translation $translation,Core $core)
    {
        $this->attribute = $attribute;
        $this->translation = $translation;
        $this->core = $core;

    }

    public function index($request)
    {
        $query_param = [];
        $search = $request['search'];
        if ($request->has('search')) {
            $key = explode(' ', $request['search']);
            $attributes = $this->attribute->where(function ($q) use ($key) {
                foreach ($key as $value) {
                    $q->orWhere('name', 'like', "%{$value}%");
                }
            });
            $query_param = ['search' => $request['search']];
        } else {
            $attributes = $this->attribute;
        }


        $attributes = $attributes->orderBy('name')->paginate(Helpers::pagination_limit())->appends($query_param);
        return view('admin-views.attribute.index', compact('attributes', 'search'));
    }

    public function store($request)
    {

        $attribute = new $this->attribute;
        $attribute->name = $request->name;
        $attribute->save();

        $data = [];
        foreach ($request->lang as $index => $key) {
            if ($request->name[$index] && $key != 'en') {
                $data[] = array(
                    'translationable_type' => 'App\Model\Attribute',
                    'translationable_id' => $attribute->id,
                    'locale' => $key,
                    'key' => 'name',
                    'value' => $request->name[$index],
                );
            }
        }
        if (count($data)) {
            $this->translation->insert($data);
        }
        return $this->core->toastr(translate('Attribute added successfully!'));
    }

    public function update($request,$id)
    {
        $attribute = $this->attribute->find($id);
        $attribute->name = $request->name[array_search('en', $request->lang)];
        $attribute->save();

        foreach ($request->lang as $index => $key) {
            if ($request->name[$index] && $key != 'en') {
                $this->translation->updateOrInsert(
                    [
                        'translationable_type'  => 'App\Model\Attribute',
                        'translationable_id'    => $attribute->id,
                        'locale'                => $key,
                        'key'                   => 'name'
                    ],
                    [
                        'value'                 => $request->name[$index]
                    ]
                );
            }
        }

      return $this->core->toastr(translate('Attribute updated successfully!'),'success', 'admin.attribute.add-new');
    }

    public function delete($request)
    {
        $attribute = $this->attribute->find($request->id);
        $attribute->delete();
        return $this->core->toastr(translate('Attribute removed!'));
    }
}

