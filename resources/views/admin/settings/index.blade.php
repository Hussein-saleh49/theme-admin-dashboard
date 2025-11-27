@extends('admin.master')
@section('subtitle', __('keywords.edit'))
@section('content')

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">
                <h2 class="h5 page-title">{{ __('keywords.edit') }}</h2>

                <div class="card shadow">
                    <div class="card-body">


                        <x-auth-session-status status="{{ session('status') }}"></x-auth-session-status>

                        <form action="{{ route("admin.settings.update", $setting) }}" method="POST">
                            @csrf
                            @method("put")

                            <div class="form-group mb-3">
                                <label for="address">{{ __('keywords.address') }}</label>
                                <input type="text" name="address" id="address" class="form-control"
                                    value="{{ $setting->address }}">
                                @error('address')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="email">{{ __('keywords.email') }}</label>
                                <input type="text" name="email" id="email" class="form-control"
                                    value="{{ $setting->email }}">
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="phone">{{ __('keywords.phone') }}</label>
                                <input type="tel" name="phone" id="phone" class="form-control"
                                    value="{{ $setting->phone }}">
                                @error('phone')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="facebook">{{ __('keywords.facbook') }}</label>
                                <input type="url" name="facebook" id="facebook" class="form-control"
                                    value="{{ $setting->facebook }}">
                                @error('facebook')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="youtube">{{ __('keywords.youtube') }}</label>
                                <input type="url" name="youtube" id="youtube" class="form-control"
                                    value="{{ $setting->youtube }}">
                                @error('youtube')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="linkedin">{{ __('keywords.linkedin') }}</label>
                                <input type="url" name="linkedin" id="linkedin" class="form-control"
                                    value="{{ $setting->linkedin }}">
                                @error('linkedin')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="twitter">{{ __('keywords.twitter') }}</label>
                                <input type="url" name="twitter" id="twitter" class="form-control"
                                    value="{{ $setting->twitter }}">
                                @error('twitter')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="instgram">{{ __('keywords.instgram') }}</label>
                                <input type="url" name="instgram" id="instgram" class="form-control"
                                    value="{{ $setting->instgram }}">
                                @error('instgram')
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
