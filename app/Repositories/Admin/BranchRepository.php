<?php

namespace App\Repositories\Admin;

use App\Interfaces\Admin\BranchInterface;
use App\Model\Branch;
use App\Http\Resources\Core;
use App\Model\TableInfo;
use Carbon\Carbon;


class BranchRepository implements BranchInterface
{

    private $branch;

    private $core;

    private $tableInfo;

    public function __construct(Branch $branch, Core $core, TableInfo $tableInfo)
    {
        $this->branch = $branch;
        $this->core = $core;
        $this->tableInfo = $tableInfo;
    }
    public function list($request)
    {
        return  $this->core->search($request,$this->branch, ['name', 'email']);

    }
    public function store($request)
    {

        $tableNames = $request->input('table_name');
        $seatCounts = $request->input('seat_count');

        // Combine the arrays into a single associative array
        $tableData = [];
        for ($i = 0; $i < count($tableNames); $i++) {
            $tableData[] = [
                'table_name' => $tableNames[$i],
                'seat_count' => $seatCounts[$i],
            ];
        }

        //image upload
        if (!empty($request->file('image'))) {
            $branch_filePath = "branch/";
            $image_name = $this->core->imageStatus($branch_filePath, $request->file('image'));
        } else {
            $image_name = 'def.png';
        }


        $branch = $this->branch;
        $branch->name = $request->name;
        $branch->email = $request->email;
        $branch->longitude = $request->longitude;
        $branch->latitude = $request->latitude;
        $branch->coverage = $request->coverage ? $request->coverage : 0;
        $branch->address = $request->address;
        $branch->password = bcrypt($request->password);
        $branch->image = $image_name;
        $branch->phone = $request->number;
        $branch->Weekday_op_time = $request->weekday_opening_time ? Carbon::parse($request->weekday_opening_time)->format('H:i') : '';
        $branch->Weekday_cl_time = $request->weekday_closing_time ? Carbon::parse($request->weekday_closing_time)->format('H:i') : '';
        $branch->Weekend_op_time = $request->weekend_opening_time ? Carbon::parse($request->weekend_opening_time)->format('H:i') : '';
        $branch->Weekend_cl_time = $request->weekend_closing_time ? Carbon::parse($request->weekend_closing_time)->format('H:i') : '';
        $branch->save();
        $branch = $this->branch->where('name', $request->name)->first();
        $tableinfo = $this->tableInfo->create([
            'branch_id' => $branch->id,
            'table_info' => json_encode($tableData),
        ]);
                 return response()->json(['res' => 'Branch added successfully!'], 200);

    }
    public function edit($id)
    {

        $branch = $this->branch->find($id);
        $tableinfo = $this->tableInfo->where('branch_id', $id)->first();
        if ($tableinfo) {
            $tableData = json_decode($tableinfo->table_info, true);
        } else {
            $tableData = [];
        }
        $image_path = env('IMAGE_URL');
        return view('admin-views.branch.edit', compact('image_path', 'branch', 'tableData'));
    }
    public function update($request)
    {

        $tableNames = $request->input('table_name');
        $seatCounts = $request->input('seat_count');
        $id=$request->input('id');
        // Combine the arrays into a single associative array
        $tableData = [];
        for ($i = 0; $i < count($tableNames); $i++) {
            $tableData[] = [
                'table_name' => $tableNames[$i],
                'seat_count' => $seatCounts[$i],
            ];
        }
        $branch_filePath = "branch/";
        $branch = $this->branch->find($id);
        $branch->name = $request->name;
        $branch->email = $request->email;
        $branch->longitude = $request->longitude;
        $branch->latitude = $request->latitude;
        $branch->coverage = $request->coverage ? $request->coverage : 0;
        $branch->address = $request->address;
        $branch->phone = $request->number;
        $branch->Weekday_op_time = $request->weekday_opening_time ? Carbon::parse($request->weekday_opening_time)->format('H:i') : $branch->weekday_opening_time;
        $branch->Weekday_cl_time = $request->weekday_closing_time ? Carbon::parse($request->weekday_closing_time)->format('H:i') : $branch->weekday_closing_time;
        $branch->Weekend_op_time = $request->weekend_opening_time ? Carbon::parse($request->weekend_opening_time)->format('H:i') : $branch->weekend_opening_time;
        $branch->Weekend_cl_time = $request->weekend_closing_time ? Carbon::parse($request->weekend_closing_time)->format('H:i') : $branch->weekend_closing_time;
        $branch->image = $request->has('image') ? $this->core->imageStatus($branch_filePath, $request->file('image')) : $branch->image;
        if ($request['password'] != null) {
            $branch->password = bcrypt($request->password);
        }
        $branch->save();
        $branch = $this->branch->where('name', $request->name)->first();

        if ($id == "1") {
            $tableinfocheck = $this->tableInfo->where('branch_id', $id)->exists();

            if ($tableinfocheck) {
                $tableinfo = $this->tableInfo->where('branch_id', $id)->update([
                    'table_info' => json_encode($tableData),
                ]);
            } else {
                $tableinfo = $this->tableInfo->create([
                    'branch_id' => $id,
                    'table_info' => json_encode($tableData),
                ]);
            }


        } else {
            $tableinfo = $this->tableInfo->where('branch_id', $id)->update([
                'table_info' => json_encode($tableData),
            ]);

        }
         return response()->json(['res' => 'Branch updated successfully'], 200);
    }
    public function delete($request)
    {

        $tableinfo = $this->tableInfo->where('branch_id', $request->id)->first();
        $tableinfo->delete();
        $branch = $this->branch->find($request->id);
        $branch->delete();
        return $this->core->toastr('Branch removed!');
    }


}
