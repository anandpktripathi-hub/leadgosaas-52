@extends('layouts.auth')

@section('title')
    {{ __('Register') }}
@endsection

@php
    $languages = App\Models\Utility::languages();
    $settings =   App\Models\Utility::settings();
    config(
        [
            'captcha.secret' => $settings['google_recaptcha_secret'],
            'captcha.sitekey' => $settings['google_recaptcha_key'],
            'options' => [
                'timeout' => 30,
            ],
        ]
    );

@endphp
@section('language-bar')
<div class="lang-dropdown-only-desk">
    <li class="dropdown dash-h-item drp-language">
        <a class="dash-head-link dropdown-toggle btn" href="#" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="drp-text"> {{ ucFirst($languages[$lang]) }}
            </span>

        </a>
        <div class="dropdown-menu dash-h-dropdown dropdown-menu-end">
            @foreach($languages as $code => $language)
                <a href="{{ route('login',$code) }}" tabindex="0" class="dropdown-item {{ $code == $lang ? 'active':'' }}">
                    <span>{{ ucFirst($language)}}</span>
                </a>
            @endforeach
        </div>
    </li>
</div>
@endsection
@section('content')

        <div class="card-body">
            @if (session('status'))
            <div class="mb-4 font-medium text-lg text-green-600 text-danger">
                {{ __('Email SMTP settings does not configured so please contact to your site admin.') }}
            </div>
        @endif
            <div class="d-flex">
                <h2 class="mb-3 f-w-600">{{ __('Register') }}
                </h2>
            </div>
            <form method="POST" action="{{ route('register') }}" class="needs-validation" validate="">
            @csrf
                <div class="">
                    <div class="form-group mb-3">
                        <label class="form-label d-flex">{{__('Username')}}</label>
                        <input id="name" type="name" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autofocus placeholder="Enter Your Name">
                        @error('name')
                        <span class="invalid-feedback" role="alert">
                            <small>{{ $message }}</small>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label d-flex">{{__('Email address')}}</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus placeholder="Enter Your Email">
                        @error('email')
                        <span class="invalid-feedback" role="alert">
                            <small>{{ $message }}</small>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label d-flex">{{__('Password')}}</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Enter Your Password">
                         @error('password')
                        <span class="invalid-feedback" role="alert">
                            <small>{{ $message }}</small>
                        </span>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label d-flex">{{__('Confirm Password')}}</label>
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="Confirm Your Password">
                         @error('password')
                        <span class="invalid-feedback" role="alert">
                            <small>{{ $message }}</small>
                        </span>
                        @enderror
                    </div>
                    @if(Utility::getValByName('recaptcha_module')=='yes')

                        <div class="form-group mb-3">
                            {!! NoCaptcha::display() !!}
                            @error('g-recaptcha-response')
                            <span class="small text-danger" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    @endif

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-block mt-2" id="login_button">{{__('Register')}}</button>
                    </div>


                    <div class="my-4 text-xs text-muted text-left">
                        <p>
                            {{__("Already have an account?")}} <a href="{{route('login',$lang)}}">{{__('Login')}}</a>
                        </p>

                    </div>

                </div>
            </form>
        </div>
@endsection
@push('custom-scripts')
@if(Utility::getValByName('recaptcha_module')=='yes')


        {!! NoCaptcha::renderJs() !!}
@endif
@endpush
