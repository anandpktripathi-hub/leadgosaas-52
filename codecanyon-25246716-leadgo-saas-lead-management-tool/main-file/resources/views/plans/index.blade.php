@extends('layouts.admin')

@section('title')
    {{ __('Buy Plan') }}
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{ __('Plan') }}</li>
@endsection

@section('content')
    <div class="row">
        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" href="#monthly" role="tab"
                    aria-controls="pills-home" aria-selected="true">{{ __('Monthly') }}</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" href="#annually" role="tab"
                    aria-controls="pills-profile" aria-selected="false">{{ __('Annually') }}</a>
            </li>
        </ul>
        <div class="col-12">
            <div class="tab-content">
                <div id="monthly" class="tab-pane in active">
                    <div class="row">
                        @foreach ($plans as $key => $plan)
                            <div class="col-lg-4 col-xl-3 col-md-6 col-sm-6">
                                <div class="card plan_card price-card price-1 wow animate__fadeInUp" data-wow-delay="0.2s"
                                    style="
                                    visibility: visible;
                                    animation-delay: 0.2s;
                                    animation-name: fadeInUp;
                                  ">
                                    <div class="card-body">
                                        <span class="price-badge bg-primary">{{ $plan->name }}</span>

                                        @if (\Auth::user()->type == 'Owner' && \Auth::user()->plan == $plan->id)
                                            <div class="d-flex flex-row-reverse m-0 p-0 ">
                                                <span class="d-flex align-items-center ">
                                                    <i class="f-10 lh-1 fas fa-circle text-success"></i>
                                                    <span class="ms-2">{{ __('Active') }}</span>
                                                </span>
                                            </div>
                                        @endif

                                        <h1 class="mb-4 f-w-600  ">
                                            {{ env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$' }}{{ number_format($plan->monthly_price) }}<small
                                                class="text-sm">/{{ __('Month') }}</small></h1>
                                        <p class="mb-0">
                                            {{ __('Trial : ') . $plan->trial_days . __(' Days') }}<br />
                                        </p>
                                        @if ($plan->description)
                                            <p class="mb-0">
                                                {{ $plan->description }}<br />
                                            </p>
                                        @endif

                                        <ul class="list-unstyled my-4">
                                            <li>
                                                <span class="theme-avtar">
                                                    <i class="text-primary ti ti-circle-plus"></i></span>
                                                {{ $plan->max_users < 0 ? __('Unlimited') : $plan->max_users }}
                                                {{ __('Users') }}

                                            </li>
                                            <li>
                                                <span class="theme-avtar">
                                                    <i class="text-primary ti ti-circle-plus"></i></span>
                                                {{ $plan->max_clients < 0 ? __('Unlimited') : $plan->max_clients }}
                                                {{ __('Clients') }}
                                            </li>
                                            <li>
                                                <span class="theme-avtar">
                                                    <i class="text-primary ti ti-circle-plus"></i></span>
                                                {{ $plan->max_deals < 0 ? __('Unlimited') : $plan->max_deals }}
                                                {{ __('Deals') }}
                                            </li>
                                            <li>
                                                <span class="theme-avtar">
                                                    <i class="text-primary ti ti-circle-plus"></i></span>
                                                {{ $plan->company_storage < 0 ? __('Unlimited') : $plan->company_storage }}
                                                {{ __('MB Storage Limit') }}
                                            </li>
                                            <li class="white-sapce-nowrap"><span class="theme-avtar"><i
                                                class="text-primary ti ti-circle-plus"></i></span>{{ $plan->enable_chatgpt == 'on' ? __('Enable') : __('Disable') }}
                                        {{ __('Chat GPT') }}</li>
                                        </ul>
                                        <div class="row">
                                            @if (\Auth::user()->plan == $plan->id &&
                                                date('Y-m-d') < \Auth::user()->plan_expire_date &&
                                                \Auth::user()->is_trial_done != 1)
                                                <div class="col-12">
                                                    <p class="server-plan font-weight-bold text-center mx-sm-5">
                                                        {{ __('Expire on ') }}
                                                        {{ date('d M Y', strtotime(\Auth::user()->plan_expire_date)) }}
                                                    </p>
                                                </div>
                                            @elseif(\Auth::user()->plan == $plan->id &&
                                                !empty(\Auth::user()->plan_expire_date) &&
                                                \Auth::user()->plan_expire_date < date('Y-m-d'))
                                                <div class="col-12">
                                                    <p class="server-plan font-weight-bold text-center mx-sm-5">
                                                        {{ __('Expired') }}
                                                    </p>
                                                </div>
                                            @elseif(\Auth::user()->plan == $plan->id &&
                                                !empty(\Auth::user()->plan_expire_date) &&
                                                \Auth::user()->is_trial_done == 1)
                                                <div class="col-12">
                                                    <p class="server-plan font-weight-bold text-center mx-sm-5">
                                                        {{ __('Trial Expire on ') . date('d M Y', strtotime(\Auth::user()->plan_expire_date)) }}
                                                    </p>
                                                </div>
                                            @elseif(\Auth::user()->is_trial_done == 0 && \Auth::user()->plan_expire_date < date('Y-m-d'))
                                                <div class=" {{ $plan->id == 1 ? 'col-12' : 'col-8' }}">
                                                    <a href="{{ route('plan.trial', $plan->id) }}"
                                                        id="trial_{{ $plan->id }}"
                                                        class="btn btn-primary d-flex justify-content-center align-items-center mx-sm-5">{{ __('Take a Trial') }}
                                                        <i class="fas fa-arrow-right"></i></a>
                                                </div>
                                                {{-- @elseif($plan->trial_days<=0)
                                          <div class="col-12">
                                              <p class="server-plan font-weight-bold text-center">
                                                {{__('Plan Expire : lifetime ')}}
                                            </p>
                                            </div> --}}
                                                @php
                                                    $plan_expire_date = \Auth::user()->plan_expire_date;
                                                @endphp
                                            @elseif (\Auth::user()->type == 'Owner' && \Auth::user()->plan == $plan->id)
                                                <p class="mb-0">
                                                    {{ __('Plan Expired : ') }}
                                                    {{ !empty($plan_expire_date) ? \Auth::user()->dateFormat($plan_expire_date) : 'lifetime' }}
                                                </p>
                                            @elseif($plan->monthly_price <= 0)
                                                <div class=" {{ $plan->id == 1 ? 'col-12' : 'col-8' }}">
                                                    {{-- <a href="{{route('plan.trial',$plan->id)}}" id="trial_{{ $plan->id }}" class="btn btn-primary d-flex justify-content-center align-items-center mx-sm-5">{{__('Take a Trial')}} <i class="fas fa-arrow-right"></i></a> --}}
                                                </div>
                                            @else
                                                <div class="{{ $plan->id == 1 ? 'col-12' : 'col-8' }}">
                                                    <a href="{{ route('payment', ['monthly', \Illuminate\Support\Facades\Crypt::encrypt($plan->id)]) }}"
                                                        class="btn  btn-primary btn-sm d-flex justify-content-center align-items-center ">{{ __('Subscribe') }}
                                                        <i class="ti ti-shopping-cart m-1"></i></a>
                                                    <p></p>
                                                </div>
                                            @endif

                                            @if (\Auth::user()->type != 'Super Admin' && \Auth::user()->plan != $plan->id)
                                                @if ($plan->id != 1)
                                                    @if (\Auth::user()->requested_plan != $plan->id)
                                                        <div class="col-4">
                                                            <a href="{{ route('send.request', [\Illuminate\Support\Facades\Crypt::encrypt($plan->id)]) }}"
                                                                class="btn btn-primary btn-icon btn-sm"
                                                                data-title="{{ __('Send Request') }}"
                                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                                title="{{ __('Send Request') }}">
                                                                <span class="btn-inner--icon"><i
                                                                        class="ti ti-arrow-forward-up"></i></span>
                                                            </a>
                                                        </div>
                                                    @else
                                                        <div class="col-4">
                                                            <a href="{{ route('request.cancel', \Auth::user()->id) }}"
                                                                class="btn btn-icon btn-sm
                                                          btn-danger"
                                                                data-title="{{ __('Cancle Request') }}"
                                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                                title="{{ __('Cancle Request') }}">
                                                                <span class="btn-inner--icon"><i
                                                                        class="fas fa-times"></i></span>
                                                            </a>
                                                        </div>
                                                    @endif
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div id="annually" class="tab-pane">
                    <div class="row">
                        @foreach ($plans as $key => $plan)
                            <div class="col-lg-4 col-xl-3 col-md-6 col-sm-6">
                                <div class="card plan_card price-card price-1 wow animate__fadeInUp" data-wow-delay="0.2s"
                                    style="
                                    visibility: visible;
                                    animation-delay: 0.2s;
                                    animation-name: fadeInUp;">
                                    <div class="card-body">
                                        <span class="price-badge bg-primary">{{ $plan->name }}</span>

                                        @if (\Auth::user()->type == 'Owner' && \Auth::user()->plan == $plan->id)
                                            <div class="d-flex flex-row-reverse m-0 p-0 ">
                                                <span class="d-flex align-items-center ">
                                                    <i class="f-10 lh-1 fas fa-circle text-success"></i>
                                                    <span class="ms-2">{{ __('Active') }}</span>
                                                </span>
                                            </div>
                                        @endif

                                        <h1 class="mb-4 f-w-600">
                                            {{ env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$' }}{{ number_format($plan->annual_price) }}<small
                                                class="text-sm">/{{ __('Annual') }}</small></h1>
                                        <p class="mb-0">
                                            {{ __('Trial : ') . $plan->trial_days . __(' Days') }}<br/>
                                        </p>
                                        @if ($plan->description)
                                            <p class="mb-0">
                                                {{ $plan->description }}<br />
                                            </p>
                                        @endif

                                        <ul class="list-unstyled my-4">
                                            <li>
                                                <span class="theme-avtar">
                                                    <i class="text-primary ti ti-circle-plus"></i></span>
                                                {{ $plan->max_users < 0 ? __('Un') : $plan->max_users }}
                                                {{ __('Users') }}
                                            </li>
                                            <li>
                                                <span class="theme-avtar">
                                                    <i class="text-primary ti ti-circle-plus"></i></span>
                                                {{ $plan->max_clients < 0 ? __('Un') : $plan->max_clients }}
                                                {{ __('Clients') }}
                                            </li>
                                            <li>
                                                <span class="theme-avtar">
                                                    <i class="text-primary ti ti-circle-plus"></i></span>
                                                {{ $plan->max_deals < 0 ? __('Un') : $plan->max_deals }}
                                                {{ __('Deals') }}
                                            </li>
                                            <li>
                                                <span class="theme-avtar">
                                                    <i class="text-primary ti ti-circle-plus"></i></span>
                                                {{ $plan->company_storage < 0 ? __('Un') : $plan->company_storage }}
                                                {{ __('MB Storage Limit') }}
                                            </li>
                                            <li class="white-sapce-nowrap"><span class="theme-avtar"><i
                                                class="text-primary ti ti-circle-plus"></i></span>{{ $plan->enable_chatgpt == 'on' ? __('Enable') : __('Disable') }}
                                        {{ __('Chat GPT') }}</li>
                                        </ul>
                                        <div class="row">
                                            @if (\Auth::user()->plan == $plan->id &&
                                                date('Y-m-d') < \Auth::user()->plan_expire_date &&
                                                \Auth::user()->is_trial_done != 1)
                                                <div class="col-12">
                                                    <p class="server-plan font-weight-bold text-center mx-sm-5">
                                                        {{ __('Expire on ') }}
                                                        {{ date('d M Y', strtotime(\Auth::user()->plan_expire_date)) }}
                                                    </p>
                                                </div>
                                            @elseif(\Auth::user()->plan == $plan->id &&
                                                !empty(\Auth::user()->plan_expire_date) &&
                                                \Auth::user()->plan_expire_date < date('Y-m-d'))
                                                <div class="col-12">
                                                    <p class="server-plan font-weight-bold text-center mx-sm-5">
                                                        {{ __('Expired') }}
                                                    </p>
                                                </div>
                                            @elseif(\Auth::user()->plan == $plan->id &&
                                                !empty(\Auth::user()->plan_expire_date) &&
                                                \Auth::user()->is_trial_done == 1)
                                                <div class="col-12">
                                                    <p class="server-plan font-weight-bold text-center mx-sm-5">
                                                        {{ __('Current Trial Expire on ') . date('d M Y', strtotime(\Auth::user()->plan_expire_date)) }}
                                                    </p>
                                                </div>
                                            @elseif(\Auth::user()->is_trial_done == 0 && \Auth::user()->plan_expire_date < date('Y-m-d'))
                                                <div class=" {{ $plan->id == 1 ? 'col-12' : 'col-8' }}">
                                                    <a href="{{ route('plan.trial', $plan->id) }}"
                                                        id="trial_{{ $plan->id }}"
                                                        class="btn btn-primary d-flex justify-content-center align-items-center mx-sm-5">{{ __('Take a Trial') }}
                                                        <i class="fas fa-arrow-right"></i></a>
                                                </div>
                                                {{-- @elseif($plan->trial_days<=0)
                                          <div class="col-12">
                                              <p class="server-plan font-weight-bold text-center">
                                                {{__('Plan Expire : Un ')}}
                                            </p>
                                            </div> --}}
                                                @php
                                                    $plan_expire_date = \Auth::user()->plan_expire_date;
                                                @endphp
                                            @elseif (\Auth::user()->type == 'Owner' && \Auth::user()->plan == $plan->id)
                                                {{-- <p class="mb-0">
                                                    {{ __('Plan Expired : ') }}
                                                    {{ !empty($plan_expire_date) ? \Auth::user()->dateFormat($plan_expire_date) : 'lifetime' }}
                                                </p> --}}
                                            @elseif($plan->annual_price <= 0)
                                                <div class=" {{ $plan->id == 1 ? 'col-12' : 'col-8' }}">
                                                    {{-- <a href="{{route('plan.trial',$plan->id)}}" id="trial_{{ $plan->id }}" class="btn btn-primary d-flex justify-content-center align-items-center mx-sm-5">{{__('Take a Trial')}} <i class="fas fa-arrow-right"></i></a> --}}
                                                </div>
                                            @else
                                                <div class="{{ $plan->id == 1 ? 'col-12' : 'col-8' }}">
                                                    <a href="{{ route('payment', ['annual', \Illuminate\Support\Facades\Crypt::encrypt($plan->id)]) }}"
                                                        class="btn  btn-primary btn-sm d-flex justify-content-center align-items-center ">{{ __('Subscribe') }}
                                                        <i class="fas fa-arrow-right m-1"></i></a>
                                                    <p></p>
                                                </div>
                                            @endif

                                            @if (\Auth::user()->type != 'Super Admin' && \Auth::user()->plan != $plan->id)
                                                @if ($plan->id != 1)
                                                    @if (\Auth::user()->requested_plan != $plan->id)
                                                        <div class="col-4">
                                                            <a href="{{ route('send.request', [\Illuminate\Support\Facades\Crypt::encrypt($plan->id)]) }}"
                                                                class="btn btn-primary btn-icon btn-sm"
                                                                data-title="{{ __('Send Request') }}"
                                                                data-toggle="tooltip">
                                                                <span class="btn-inner--icon"><i
                                                                        class="ti ti-corner-up-right"></i></span>
                                                            </a>
                                                        </div>
                                                    @else
                                                        <div class="col-4">
                                                            <a href="{{ route('request.cancel', \Auth::user()->id) }}"
                                                                class="btn btn-icon btn-sm btn-danger"
                                                                data-title="{{ __('Cancle Request') }}"
                                                                data-toggle="tooltip">
                                                                <span class="btn-inner--icon"><i
                                                                        class="fas fa-times"></i></span>
                                                            </a>
                                                        </div>
                                                    @endif
                                                @endif
                                            @endif
                                            @if (\Auth::user()->type == 'Owner' && \Auth::user()->plan == $plan->id)
                                            @if (!empty(\Auth::user()->plan_expire_date))
                                                <p class="mb-0">{{ __('Lifetime') }}</p>
                                            @else
                                                <p class="mb-0">
                                                    {{ __('Expire on ') }}
                                                    {{ date('d M Y', strtotime(\Auth::user()->plan_expire_date)) }}
                                                </p>
                                            @endif
                                        @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
