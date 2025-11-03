@php
    if (empty($lang)) {
        $lang = Utility::getValByName('default_language');
    }
@endphp


@extends('layouts.auth')

@section('title')
    {{ __('Email Varification') }}
@endsection
@section('language-bar')
@php
    $languages = App\Models\Utility::languages();

@endphp
    <div class="lang-dropdown-only-desk">
        <li class="dropdown dash-h-item drp-language">
            <a class="dash-head-link dropdown-toggle btn" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="drp-text"> {{ ucFirst($languages[$lang]) }}
                </span>
                <img src="{{ asset('assets/images/down-arrow.svg') }}">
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
<div class="card-body ">
        {{-- <div class="col-4"> --}}
            @if (session('status') == 'verification-link-sent')
                <div class="mb-4 font-medium text-lg mt-4 text-green-600 text-primary">
                    {{ __('A new verification link has been sent to the email address you provided during registration.') }}
                </div>
            @endif
            <h4 class="text-primary font-weight-normal"><strong>{{__('Verify Your Email Address')}}</strong></h4>
            <div class="mb-4 text-lg text-gray-600">
                {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
            </div>

            <div class="mt-4 flex items-center justify-between">
                    <div class="row">
                        <div class="col-auto">
                            <form method="POST" action="{{ route('verification.send') }}">
                                @csrf

                                <button type="submit" class="btn btn-primary btn-sm">{{ __('Resend Verification Email') }}
                                </button>


                            </form>
                        </div>
                        <div class="col-auto">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                               <button type="submit" class="btn btn-danger btn-sm">    {{ __('Logout') }}</button>
                            </form>
                        </div>
                    </div>
                </div>
        {{-- </div> --}}

</div>

@endsection
