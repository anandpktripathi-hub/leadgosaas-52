@extends('layouts.admin')

@section('title')
    {{ __('Manage Plans') }}
@endsection

@section('action-button')

    @can('Create Plan')
        @if (count($payment_setting) > 0)
            <a href="#" class="btn btn-sm btn-primary btn-icon m-1" data-bs-toggle="tooltip" data-bs-placement="top"
                title="{{ __('Create Plan') }}" data-ajax-popup="true" data-size="lg" data-title="{{ __('Create Plan') }}"
                data-url="{{ route('plans.create') }}"><i class="ti ti-plus text-white"></i></a>
        @endif
    @endcan

@endsection

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{ __('Plan') }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            @can('Create Plan')
                @if (count($payment_setting) == 0)
                    <div class="alert alert-warning"><i class="fe fe-info"></i>
                        {{ __('Please set payment api key & secret key for add new plan') }}</div>
                @endif
                @endif
            </div>
        </div>
        <div class="row">
            @foreach ($plans as $key => $plan)
                <div class="col-lg-4 col-xl-3 col-md-6 col-sm-6">
                    <div class="card price-card plan-card price-1 wow animate__fadeInUp" data-wow-delay="0.2s"
                        style="
                        visibility: visible;
                        animation-delay: 0.2s;
                        animation-name: fadeInUp;
                      ">
                        <div class="card-body">
                            <span class="price-badge bg-primary">{{ $plan->name }}</span>
                            <div class="d-flex flex-row-reverse m-0 p-0 ">
                                @can('Edit Plan')
                                    <div class="action-btn bg-primary ms-2">
                                        <a href="#" class="mx-3 btn btn-sm d-inline-flex align-items-center"
                                            data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Edit Plan') }}"
                                            data-ajax-popup="true" data-size="lg" data-title="{{ __('Edit Plan') }}"
                                            data-url="{{ route('plans.edit', $plan->id) }}"><i
                                                class="ti ti-pencil text-white"></i></a>
                                    </div>
                @endif
            </div>
            <h1 class="mb-4 f-w-600  ">
                {{ env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$' }}{{ number_format($plan->monthly_price) }}<small
                    class="text-sm">/{{ __('Month') }}</small></h1>
            <h1 class="mb-4 f-w-600  ">
                {{ env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$' }}{{ $plan->annual_price }}<small
                    class="text-sm">/{{ __('Annual') }}</small></h1>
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
                    {{ $plan->max_users < 0 ? __('Unlimited') : $plan->max_users }} {{ __('Users') }}
                </li>
                <li>
                    <span class="theme-avtar">
                        <i class="text-primary ti ti-circle-plus"></i></span>
                    {{ $plan->max_clients < 0 ? __('Unlimited') : $plan->max_clients }} {{ __('Clients') }}
                </li>
                <li>
                    <span class="theme-avtar">
                        <i class="text-primary ti ti-circle-plus"></i></span>
                    {{ $plan->max_deals < 0 ? __('Unlimited') : $plan->max_deals }} {{ __('Deals') }}
                </li>
                <li>
                    <span class="theme-avtar">
                        <i class="text-primary ti ti-circle-plus"></i></span>
                    {{ $plan->company_storage < 0 ? __('Unlimited') : $plan->company_storage }} {{ __('MB Storage Limit') }}
                </li>
                <li class="white-sapce-nowrap"><span class="theme-avtar"><i
                            class="text-primary ti ti-circle-plus"></i></span>{{ $plan->enable_chatgpt == 'on' ? __('Enable') : __('Disable') }}
                    {{ __('Chat GPT') }}
                </li>
            </ul>
            </div>
            </div>


            </div>
            @endforeach
            </div>
        @endsection
