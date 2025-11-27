@extends('admin.master')
@section('subtitle', __('keywords.add_new'))
@section('content')

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">
                <h2 class="h5 page-title">{{ __('keywords.add_new') }}</h2>

                <div class="card shadow">
                    <div class="card-body">




                        <form action="{{ route('admin.testmonials.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf


                            <div class="form-group mb-3">
                                <x-form-label field="name"></x-form-label>
                                <input type="text" name="name" id="name" class="form-control"
                                    value="{{ old('name') }}">
                                <x-validation-error field="name"></x-validation-error>
                            </div>
                            <div class="form-group mb-3">
                                <x-form-label field="position"></x-form-label>
                                <input type="text" name="position" id="position" class="form-control"
                                    value="{{ old('position') }}">
                                <x-validation-error field="position"></x-validation-error>
                            </div>

                            <div class="form-group mb-3">
                                <x-form-label field="description"></x-form-label>
                                <textarea name="description" id="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                                <x-validation-error field="description"></x-validation-error>
                            </div>



                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="image" name="image">
                                <label class="custom-file-label" for="image">Choose file</label>
                                <small class="text-muted"></small>
                                <x-validation-error field="image"></x-validation-error>
                                
                            </div>




                            <div class="d-flex justify-content-end">
                                <x-submit-button></x-submit-button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection
