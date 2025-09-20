@extends('layouts.admin.app')

@section('title', \App\CentralLogics\translate('Add new category'))

@push('css_or_js')

@endpush

@section('content')

<div class="content container-fluid">
    <div class="mb-3">
        <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
            <img width="20" src="{{asset('assets/admin/img/icons/brand-setup.png')}}" alt="">
            {{\App\CentralLogics\translate('Sub Category Setup')}}
        </h2>
    </div>
    <div class="card">
        <div class="card-body">
            <form action="{{route('admin.gallery.store')}}" method="post">
                @csrf
                <div class="col-sm-6">
                    <div class="form-group">
                        <label class="input-label" for="category_name">{{\App\CentralLogics\translate('Category')}} *</label><br>
                        <input class="form-control" type="text" id="category_name" name="category_name" maxlength="21" placeholder="Enter the Category"><br>
                    </div>
                </div>

                <div class="col-12">
                    <div class="d-flex justify-content-end gap-3">
                        <button type="reset" class="btn btn-secondary">{{\App\CentralLogics\translate('reset')}}</button>
                        <button type="submit" class="btn btn-primary">{{\App\CentralLogics\translate('submit')}}</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
    <div class="card mt-3">
        <div class="px-20 py-3">
            <div class="row gy-2 align-items-center">
                <div class="col-lg-8 col-sm-4 col-md-6">
                    <h5 class="text-capitalize d-flex align-items-center gap-2 mb-0">
                    {{\App\CentralLogics\translate('Category List')}}
                    </h5>
                </div>
                <div class="col-lg-4 col-sm-8 col-md-6">
                    <form action="{{url()->current()}}" method="GET">
                        <div class="input-group">
                            <input id="data_Search_" type="search" name="search" class="form-control"
                                placeholder="{{translate('Search by Category')}}" aria-label="Search" value="{{$search}}" required autocomplete="off">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-primary">{{\App\CentralLogics\translate('search')}} </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="table-responsive datatable-custom">
            <table class="table table-borderless table-thead-bordered table-nowrap table-align-middle card-table">
                <thead class="thead-light">
                    <tr>
                        <th>SI</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($galleries as $key => $gallery)
                    <tr>
                        <td>{{$key + 1}}</td>
                        <td>{{$gallery['category']}}</td>
                        <td>
                            @if($gallery['status']==1)
                                <label class="switcher">
                                    <input type="checkbox" class="switcher_input" {{$gallery['status']==1? 'checked' : ''}} id="{{$gallery['id']}}"
                                        onclick="location.href='{{route('admin.gallery.status',[$gallery['id'],0])}}'">
                                    <span class="switcher_control"></span>
                                </label>
                            @else
                                <label class="switcher">
                                    <input type="checkbox" class="switcher_input" {{$gallery['status']==1? 'checked' : ''}} id="{{$gallery['id']}}"
                                        onclick="location.href='{{route('admin.gallery.status',[$gallery['id'],1])}}'">
                                    <span class="switcher_control"></span>
                                </label>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a class="btn btn-outline-info square-btn"
                                    href="{{route('admin.gallery.edit',[$gallery['id']])}}"><i class="tio tio-edit"
                                     data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('edit')}}"></i></a>
                                <a class="btn btn-outline-danger square-btn" href="javascript:"
                                    onclick="form_alert('gallery-{{$gallery['id']}}','{{\App\CentralLogics\translate('Want to delete this ?')}}')"><i class="tio tio-delete"
                                     data-toggle="tooltip" data-placement="top" title="{{ \App\CentralLogics\translate('delete')}}"></i></a>
                            </div>
                            <form action="{{route('admin.gallery.delete',[$gallery['id']])}}"
                                method="post" id="gallery-{{$gallery['id']}}">
                                @csrf @method('delete')
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection


