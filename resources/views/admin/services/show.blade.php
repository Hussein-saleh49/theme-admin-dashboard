@extends('admin.master')
@section('subtitle', __("keywords.show_service"))

@section('content')

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">

                <h2 class="h5 page-title mb-3">{{ __('keywords.show_service') }}</h2>

                <div class="card shadow-sm border-0">
                    <div class="card-body">

                     
                        <div class="mb-3">
                            <label class="font-weight-bold">{{ __('keywords.title') }}</label>
                            <p class="text-muted">{{ $service->title }}</p>
                        </div>

                      
                        <div class="mb-3">
                            <label class="font-weight-bold">{{ __('keywords.description') }}</label>
                            <p class="text-muted">
                                {{ $service->description ?? __('keywords.no_description') }}
                            </p>
                        </div>

                 
                        <div class="mb-3">
                            <label class="font-weight-bold">{{ __('keywords.icon') }}</label>
                            <div class="d-flex align-items-center">
                                <i class="{{ $service->icon }} fe-24 mr-2"></i>
                                <span class="text-muted">{{ $service->icon }}</span>
                            </div>
                        </div>

                       
                        <div class="mb-3">
                            <label class="font-weight-bold">{{ __('keywords.created_at') }}</label>
                            <p class="text-muted">{{ $service->created_at->format('Y-m-d H:i')??"" }}</p>
                        </div>

                        <div class="d-flex justify-content-between mt-4">

                          
                            <a href="{{ route('admin.services.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fe fe-arrow-left mr-1"></i> {{ __('keywords.back') }}
                            </a>

                          
                            <a href="{{ route('admin.services.edit', $service) }}" 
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
