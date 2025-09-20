@extends('layouts.admin.app')

@section('title', translate('Update Role'))

@push('css_or_js')

@endpush

@section('content')
    <div class="content container-fluid">
        <div class="mb-3">
            <h2 class="text-capitalize mb-0 d-flex align-items-center gap-2">
                <img width="20" src="{{asset('assets/admin/img/icons/deliveryman.png')}}" alt="">
                {{\App\CentralLogics\translate('Update_Role')}}
            </h2>
            <div class="col-lg-12 col-sm-4 col-md-6 d-flex justify-content-sm-end">
                <a href="{{route('admin.permission.role.index')}}" class="btn btn-primary">
                    <i class="tio-back-ui"></i>
                    {{\App\CentralLogics\translate('Back')}}
                </a>
            </div>
        </div>

        <form action="{{route('admin.permission.role.update',[$role->id])}}" method="post" enctype="multipart/form-data">
            @csrf
            @method('put')
            <div class="card mb-3">
                <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="input-label">{{\App\CentralLogics\translate('Role')}} {{\App\CentralLogics\translate('name')}}</label>
                                    <input type="text" name="name" value="{{$role->name }}" class="form-control" placeholder="{{\App\CentralLogics\translate('Role')}} {{\App\CentralLogics\translate('name')}}"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="permission-select-wrapper">
                                        <div class="d-flex justify-content-between">
                                            <label class="input-label">
                                                {{\App\CentralLogics\translate('select_permissions')}}
                                                <span class="input-label-secondary"></span>
                                            </label>
                                            <div class="buttons">
                                                <button type="button" id="select-all-btn" class="btn btn-primary">Select All</button>
                                                <button type="button" id="deselect-all-btn" class="btn btn-danger">Deselect All</button>
                                            </div>
                                        </div>
                                        <select name="permissions[]" id="choice_attributes" class="form-control js-select2-custom" multiple="multiple">
                                            @foreach ($permissions as $permission)
                                                <option value="{{ $permission->id }}" @if($role->permissions->contains($permission)) selected @endif>
                                                    {{ $permission->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end  gap-3">
                            <button type="reset" class="btn btn-secondary">{{\App\CentralLogics\translate('reset')}}</button>
                            <button type="submit" class="btn btn-primary">{{\App\CentralLogics\translate('submit')}}</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

@endsection

@push('script_2')
    <script>
        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function (e) {
                    $('#viewer').attr('src', e.target.result);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        $("#customFileEg1").change(function () {
            readURL(this);
        });
    </script>

    <script src="{{asset('assets/admin/js/spartan-multi-image-picker.js')}}"></script>

    <script type="text/javascript">
        $(function () {
            $("#coba").spartanMultiImagePicker({
                fieldName: 'identity_image[]',
                maxCount: 5,
                rowHeight: '160px',
                groupClassName: 'col-6 col-sm-4 col-md-6',
                maxFileSize: '',
                placeholderImage: {
                    image: '{{asset('assets/admin/img/400x400/img2.jpg')}}',
                    width: '100%'
                },
                dropFileLabel: "Drop Here",
                onAddRow: function (index, file) {

                },
                onRenderedPreview: function (index) {

                },
                onRemoveRow: function (index) {

                },
                onExtensionErr: function (index, file) {
                    toastr.error('{{ translate("Please only input png or jpg type file") }}', {
                        CloseButton: true,
                        ProgressBar: true
                    });
                },
                onSizeErr: function (index, file) {
                    toastr.error('{{ translate("File size too big") }}', {
                        CloseButton: true,
                        ProgressBar: true
                    });
                }
            });
        });
        $('#select-all-btn').click(() => {
                $('#choice_attributes option').attr('selected', true);
                $('#choice_attributes').select2();
            });
            $('#deselect-all-btn').click(() => {
                $('#choice_attributes option').attr('selected', false);
                $('#choice_attributes').select2();
            });
    </script>

@endpush
