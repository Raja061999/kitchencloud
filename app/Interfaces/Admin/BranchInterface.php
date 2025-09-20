<?php
namespace App\Interfaces\Admin;

interface BranchInterface
{
    public function list($request);
    public function store($request);
    public function edit($id);
    public function update($request);
    public function delete($request);



}
