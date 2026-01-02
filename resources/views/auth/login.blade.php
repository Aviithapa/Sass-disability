@extends('auth.layout.app')

@section('content')
    <div class="container">

        <div class="grid grid-cols-12 m-0">

            <div class="col-span-12 p-0">
                <div class="login-card login-dark">
                    <div>
                        <div class="login-main">

                            <form class="theme-form" method="POST" action="{{ route('auth.login.submit') }}">
                                @csrf

                                <h4>{{ __('Sign in to account') }}</h4>
                                <p>{{ __('Enter your email & password to login') }}</p>


                                <div class="form-group">
                                    <label class="col-form-label">{{ __('Email Address') }}</label>
                                    <input class="form-control" type="email" name="login" value="{{ old('login') }}"
                                        required placeholder="test@gmail.com" />
                                    @error('login')
                                        <span class="font-danger text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label">{{ __('Password') }}</label>
                                    <div class="form-input relative">
                                        <input class="form-control" type="password" name="password" required
                                            placeholder="*********" />
                                    </div>
                                    @error('password')
                                        <span class="font-danger text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group mb-0">
                                    <div class="form-check flex gap-1 items-center">
                                        <input class="checkbox-primary form-check-input custom-checkbox" id="remember"
                                            type="checkbox" name="remember" />
                                        <label class="text-muted form-check-label !mb-0" for="remember">
                                            {{ __('Remember password') }}
                                        </label>
                                    </div>
                                    <a class="link" href="{{ route('auth.forgot') }}">
                                        {{ __('Forgot password?') }}
                                    </a>

                                    <div class="text-end">
                                        <button class="btn btn-primary btn-block w-full text-white mt-[24px]"
                                            type="submit">
                                            {{ __('Sign in') }}
                                        </button>
                                    </div>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- latest jquery-->
        <script src="{{ asset('assets/js/config.js') }}"></script>
        <!-- Plugins JS Ends--><!-- Theme js-->
        {{-- <script src="{{ asset('assets/js/script.js') }}"></script> --}}
    </div>
@endsection
