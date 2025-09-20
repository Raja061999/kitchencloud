@extends('layouts.admin.app')

@section('title', translate('About us'))

@push('css_or_js')

@endpush

@section('content')
    <div class="content container-fluid">
        <div class="mb-4">
            <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
                <img width="20" src="{{asset('assets/admin/img/icons/pages.png')}}" alt="">
                {{\App\CentralLogics\translate('pages')}}
            </h2>
        </div>

        <div class="inline-page-menu mb-4">
            @include('admin-views.business-settings.partial.page-nav')
        </div>

        <div class="card">
            <div class="card-body">
                <form method="post" action="{{ route('admin.business-settings.copy_rights_page_save') }}">
                    @csrf
                    <div class="form-group">
                        <label for="year">Year:</label>
                        <input type="number" name="year" id="year" class="form-control" value="{{ $copyright->year ?? '' }}" required>
                    </div>
                    <div class="form-group">
                        <label for="company_name">Company Name:</label>
                        <input type="text" name="company_name" id="company_name" class="form-control" value="{{ $copyright->company_name ?? '' }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('script_2')
    <script src="//cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
    <script type="text/javascript">
        $(document).ready(function () {
            $('.ckeditor').ckeditor();
        });
    </script>
@endpush
