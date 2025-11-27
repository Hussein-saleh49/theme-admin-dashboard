@extends('admin.master')
@section('subtitle', __("keywords.show_feature"))

@section('content')

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">

                <h2 class="h5 page-title mb-3">{{ __('keywords.show_feature') }}</h2>

                <div class="card shadow-sm border-0">
                    <div class="card-body">

                     
                        <div class="mb-3">
                            <label class="font-weight-bold">{{ __('keywords.title') }}</label>
                            <p class="text-muted">{{ $feature->title }}</p>
                        </div>

                      
                        <div class="mb-3">
                            <label class="font-weight-bold">{{ __('keywords.description') }}</label>
                            <p class="text-muted">
                                {{ $feature->description ?? __('keywords.no_description') }}
                            </p>
                        </div>

                 
                        <div class="mb-3">
                            <label class="font-weight-bold">{{ __('keywords.icon') }}</label>
                            <div class="d-flex align-items-center">
                                <i class="{{ $feature->icon }} fe-24 mr-2"></i>
                                <span class="text-muted">{{ $feature->icon }}</span>
                            </div>
                        </div>

                       
                        <div class="mb-3">
                            <label class="font-weight-bold">{{ __('keywords.created_at') }}</label>
                            <p class="text-muted">{{ $feature->created_at->format('Y-m-d H:i')??"" }}</p>
                        </div>

                        <div class="d-flex justify-content-between mt-4">

                          
                            <a href="{{ route('admin.features.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fe fe-arrow-left mr-1"></i> {{ __('keywords.back') }}
                            </a>

                          
                            <a href="{{ route('admin.features.edit', $feature) }}" 
                               class="btn btn-primary btn-sm">
                                <i class="fe fe-edit mr-1"></i> {{ __('keywords.edit') }}
                            </a>

                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection
