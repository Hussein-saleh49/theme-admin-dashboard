@extends('admin.master')
@section('subtitle', __('keywords.edit'))
@section('content')

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">
                <h2 class="h5 page-title">{{ __('keywords.edit') }}</h2>

                <div class="card shadow">
                    <div class="card-body">




                        <form action="{{ route('admin.testmonials.update', $testmonial) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('put')

                            <div class="form-group mb-3">
                                <x-form-label field="name"></x-form-label>
                                <input type="text" name="name" id="name" class="form-control"
                                    value="{{ $testmonial->name }}">
                                <x-validation-error field="name"></x-validation-error>
                            </div>
                            <div class="form-group mb-3">
                                <x-form-label field="position"></x-form-label>
                                <input type="text" name="position" id="position" class="form-control"
                                    value="{{ $testmonial->position }}">
                                <x-validation-error field="position"></x-validation-error>
                            </div>

                            <div class="form-group mb-3">
                                <x-form-label field="description"></x-form-label>
                                <textarea name="description" id="description" class="form-control" rows="4">{{ $testmonial->description }}</textarea>
                                <x-validation-error field="description"></x-validation-error>
                            </div>

                              @if (!empty($testmonial->image))
                                        <img src="{{ asset("storage/testmonials/".$testmonial->image) }}" alt='image' width="50px"></i>
                                        <span class="text-muted">Preview</span>
                                    @else
                                        <i id="preview-icon" class="fe fe-help-circle fe-24 mr-2"></i>
                                    @endif

                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="image" name="image">
                                <label class="custom-file-label" for="image">Choose file</label>
                                <small class="text-muted"></small>
                                <x-validation-error field="image"></x-validation-error>

                            </div>


                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-success">
                                    <i class="fe fe-plus fe-16 mr-1"></i> {{ __('keywords.edit') }}
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection
