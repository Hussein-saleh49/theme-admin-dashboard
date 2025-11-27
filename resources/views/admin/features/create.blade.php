    @extends('admin.master')
@section('subtitle', __('keywords.add_new'))
@section('content')

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">
                <h2 class="h5 page-title">{{ __('keywords.add_new') }}</h2>

                <div class="card shadow">
                    <div class="card-body">


                        

                        <form action="{{ route('admin.features.store') }}" method="POST">
                            @csrf


                            <div class="form-group mb-3">
                               <x-form-label field="title"></x-form-label>
                                <input type="text" name="title" id="title" class="form-control"
                                    value="{{ old('title') }}">
                               <x-validation-error field="title"></x-validation-error>
                            </div>

                            <div class="form-group mb-3">
                               <x-form-label field="description"></x-form-label>
                                <textarea name="description" id="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                               <x-validation-error field="description"></x-validation-error>
                            </div>



                            <div class="form-group mb-3">
                                <x-form-label field="icon"></x-form-label>
                                <input type="text" name="icon" id="icon" class="form-control"
                                    value="{{ old('icon') }}" placeholder="">
                                <small class="text-muted"></small>
                               <x-validation-error field="icon"></x-validation-error>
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
