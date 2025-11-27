@extends('admin.master')
@section('subtitle', __('keywords.edit'))
@section('content')

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">
                <h2 class="h5 page-title">{{ __('keywords.edit') }}</h2>

                <div class="card shadow">
                    <div class="card-body">




                        <form action="{{ route("admin.features.update", $feature) }}" method="POST">
                            @csrf
                            @method("put")

                            <div class="form-group mb-3">
                                <label for="title">{{ __('keywords.title') }}</label>
                                <input type="text" name="title" id="title" class="form-control"
                                    value="{{ $feature->title }}">
                                @error('title')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="description">{{ __('keywords.description') }}</label>
                                <textarea name="description" id="description" class="form-control" rows="4">{{ $feature->description }}</textarea>
                                @error('description')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>



                            <div class="form-group mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    @if (!empty($feature->icon))
                                        <i id="preview-icon" class="{{ $feature->icon }} fe-24 mr-2"></i>
                                        <span class="text-muted">Preview</span>
                                    @else
                                        <i id="preview-icon" class="fe fe-help-circle fe-24 mr-2"></i>
                                    @endif
                                </div>
                                <label for="icon">{{ __('keywords.icon') }}</label>
                                <input type="text" name="icon" id="icon" class="form-control"
                                    value="{{ $feature->icon }}" placeholder="">
                                <small class="text-muted"></small>
                                @error('icon')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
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
