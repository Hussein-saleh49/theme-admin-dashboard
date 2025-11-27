@extends('admin.master')
@section('subtitle', __('keywords.show_message'))

@section('content')

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">

                <h2 class="h5 page-title mb-3">{{ __('keywords.show_message') }}</h2>

                <div class="card shadow-sm border-0">
                    <div class="card-body">


                        <div class="mb-3">
                            <label class="font-weight-bold">{{ __('keywords.name') }}</label>
                            <p class="text-muted">{{ $message->name }}</p>
                        </div>


                        <div class="mb-3">
                            <label class="font-weight-bold">{{ __('keywords.email') }}</label>
                            <p class="text-muted">
                                {{ $message->email ?? __('keywords.no_email') }}
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="font-weight-bold">{{ __('keywords.subject') }}</label>
                            <p class="text-muted">
                                {{ $message->subject ?? __('keywords.no_subject') }}
                            </p>
                        </div>
                        <div class="mb-3">
                            <label class="font-weight-bold">{{ __('keywords.message') }}</label>
                            <p class="text-muted">
                                {{ $message->message ?? __('keywords.no_message') }}
                            </p>
                        </div>




                        <div class="mb-3">
                            <label class="font-weight-bold">{{ __('keywords.created_at') }}</label>
                            <p class="text-muted">{{ $message->created_at->format('Y-m-d H:i') ?? '' }}</p>
                        </div>

                        <div class="d-flex justify-content-between mt-4">


                            <a href="{{ route('admin.messages.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fe fe-arrow-left mr-1"></i> {{ __('keywords.back') }}
                            </a>




                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection
