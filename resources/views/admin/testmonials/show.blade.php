@extends('admin.master')
@section('subtitle', __('keywords.show_testmonial'))

@section('content')

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">

                <h2 class="h5 page-title mb-3">{{ __('keywords.show_testmonial') }}</h2>

                <div class="card shadow-sm border-0">
                    <div class="card-body">


                        <div class="mb-3">
                            <label class="font-weight-bold">{{ __('keywords.name') }}</label>
                            <p class="text-muted">{{ $testmonial->name }}</p>
                        </div>


                        <div class="mb-3">
                            <label class="font-weight-bold">{{ __('keywords.position') }}</label>
                            <p class="text-muted">
                                {{ $testmonial->position ?? __('keywords.no_position') }}
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="font-weight-bold">{{ __('keywords.description') }}</label>
                            <p class="text-muted">
                                {{ $testmonial->description ?? __('keywords.no_description') }}
                            </p>
                        </div>


                        <div class="mb-3">
                            <label class="form-label fw-bold">{{ __('keywords.image') }}</label>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ asset('storage/testmonials/' . $testmonial->image) }}" class="img-thumbnail"
                                    style="width: 80px; height: 80px; object-fit: cover;" alt="Preview Image">
                                <span class="text-muted">Preview image</span>
                            </div>
                        </div>



                        <div class="mb-3">
                            <label class="font-weight-bold">{{ __('keywords.created_at') }}</label>
                            <p class="text-muted">{{ $testmonial->created_at->format('Y-m-d H:i') ?? '' }}</p>
                        </div>

                        <div class="d-flex justify-content-between mt-4">


                            <a href="{{ route('admin.testmonials.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fe fe-arrow-left mr-1"></i> {{ __('keywords.back') }}
                            </a>


                            <a href="{{ route('admin.testmonials.edit', $testmonial) }}" class="btn btn-primary btn-sm">
                                <i class="fe fe-edit mr-1"></i> {{ __('keywords.edit') }}
                            </a>

                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection
