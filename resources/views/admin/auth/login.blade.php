@extends('admin.auth.master')
@section('content')
    <div class="row align-items-center h-100">
        
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form class="col-lg-3 col-md-4 col-10 mx-auto text-center" action="{{ route('admin.login') }}" method="POST">
            @csrf
            @include("admin.partials.switcher")
            
            <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="./index.html">
                <svg version="1.1" id="logo" class="navbar-brand-img brand-md" xmlns="http://www.w3.org/2000/svg"
                    xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 120 120" xml:space="preserve">
                    <g>
                        <polygon class="st0" points="78,105 15,105 24,87 87,87 	" />
                        <polygon class="st0" points="96,69 33,69 42,51 105,51 	" />
                        <polygon class="st0" points="78,33 15,33 24,15 87,15 	" />
                    </g>
                </svg>
            </a>
            
            <h1 class="h6 mb-3">{{ __("auth.login_title") }}</h1>

            <div class="form-group">
                <label for="inputEmail" class="sr-only">{{ __("auth.email") }}</label>
                <input type="email" name="email" id="inputEmail" value="{{ old('email') }}" 
                       class="form-control form-control-lg"
                       placeholder="{{ __('auth.email_placeholder') }}" autofocus="">
                @error('email')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="inputPassword" class="sr-only">{{ __('auth.password') }}</label>
                <input type="password" id="inputPassword" name="password" 
                       class="form-control form-control-lg"
                       placeholder="{{ __('auth.password_placeholder') }}">
                @error('password')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="checkbox mb-3">
                <label>
                    <input type="checkbox" name="remember-me" value="remember-me"> {{ __('auth.stay_logged_in') }}
                </label>
            </div>

            <button class="btn btn-lg btn-primary btn-block" type="submit">{{ __('auth.login_button') }}</button>

            <p class="mt-5 mb-3 text-muted">© 2020</p>
        </form>
    </div>
@endsection
