@extends('layouts.admin.app')

@section('title', \App\CentralLogics\translate('Add new category'))

@push('css_or_js')

@endpush

@section('content')

<div class="content container-fluid">
    <div class="mb-3">
        <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
            <img width="20" src="{{asset('assets/admin/img/icons/brand-setup.png')}}" alt="">
            Category Update
        </h2>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <form action="{{route('admin.gallery.update',[$galleries['id']])}}" method="post">
                        @csrf
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="input-label" for="category_name">Category</label><br>
                                <input type="text" class="form-control" id="category_name" name="category_name" placeholder="Enter the Category" value="{{$galleries['category']}}"><br><br>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-3">
                            <button type="reset" class="btn btn-secondary">{{\App\CentralLogics\translate('reset')}}</button>
                            <button type="submit" class="btn btn-primary">{{\App\CentralLogics\translate('update')}}</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
