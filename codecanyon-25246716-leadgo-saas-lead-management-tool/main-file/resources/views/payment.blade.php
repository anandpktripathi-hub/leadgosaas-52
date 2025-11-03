@extends('layouts.admin')

@section('title')
    {{ __('Buy Plan') }}
@endsection
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page"><a href="{{ route('plans.index') }}">{{ __('plan') }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ __('Buy Plan') }}</li>
@endsection

@section('content')

    <div class="row">
        <div class="col-sm-12">
            <div class="row">
                <div class="col-xl-3">
                    <div class="card sticky-top" style="top:30px">
                        <div class="list-group list-group-flush" id="useradd-sidenav">
                            @if (isset($admin_payment_setting['is_manually_enabled']) && $admin_payment_setting['is_manually_enabled'] == 'on')
                                <a href="#tabs-14" class="list-group-item list-group-item-action border-0">
                                    {{ __('Manually') }} <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif
                            @if (isset($admin_payment_setting['is_banktransfer_enabled']) &&
                                    $admin_payment_setting['is_banktransfer_enabled'] == 'on')
                                <a href="#tabs-15" class="list-group-item list-group-item-action border-0">
                                    {{ __('Bank Transfer') }} <div class="float-end"><i class="ti ti-chevron-right"></i>
                                    </div></a>
                            @endif
                            @if (isset($admin_payment_setting['is_paypal_enabled']) && $admin_payment_setting['is_paypal_enabled'] == 'on')
                                <a href="#tabs-1"
                                    class="list-group-item list-group-item-action active border-0">{{ __('Paypal') }} <div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif
                            @if (isset($admin_payment_setting['is_stripe_enabled']) && $admin_payment_setting['is_stripe_enabled'] == 'on')
                                <a href="#tabs-2"
                                    class="list-group-item list-group-item-action border-0">{{ __('Stripe') }}<div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif
                            @if (isset($admin_payment_setting['is_paystack_enabled']) && $admin_payment_setting['is_paystack_enabled'] == 'on')
                                <a href="#tabs-3" class="list-group-item list-group-item-action border-0">
                                    {{ __('Paystack') }} <div class="float-end"><i class="ti ti-chevron-right"></i></div>
                                </a>
                            @endif

                            @if (isset($admin_payment_setting['is_flutterwave_enabled']) && $admin_payment_setting['is_flutterwave_enabled'] == 'on')
                                <a href="#tabs-4"
                                    class="list-group-item list-group-item-action border-0">{{ __('Flutterwave') }} <div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if (isset($admin_payment_setting['is_razorpay_enabled']) && $admin_payment_setting['is_razorpay_enabled'] == 'on')
                                <a href="#tabs-5"
                                    class="list-group-item list-group-item-action border-0">{{ __('Razorpay') }}<div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if (isset($admin_payment_setting['is_paytm_enabled']) && $admin_payment_setting['is_paytm_enabled'] == 'on')
                                <a href="#tabs-6"
                                    class="list-group-item list-group-item-action border-0">{{ __('Paytm') }}<div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if (isset($admin_payment_setting['is_mercado_enabled']) && $admin_payment_setting['is_mercado_enabled'] == 'on')
                                <a href="#tabs-7"
                                    class="list-group-item list-group-item-action border-0">{{ __('Mercado Pago') }}<div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if (isset($admin_payment_setting['is_mollie_enabled']) && $admin_payment_setting['is_mollie_enabled'] == 'on')
                                <a href="#tabs-8"
                                    class="list-group-item list-group-item-action border-0">{{ __('Mollie') }}<div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if (isset($admin_payment_setting['is_skrill_enabled']) && $admin_payment_setting['is_skrill_enabled'] == 'on')
                                <a href="#tabs-9"
                                    class="list-group-item list-group-item-action border-0">{{ __('Skrill') }}<div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if (isset($admin_payment_setting['is_coingate_enabled']) && $admin_payment_setting['is_coingate_enabled'] == 'on')
                                <a href="#tabs-10"
                                    class="list-group-item list-group-item-action border-0">{{ __('Coingate') }}<div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if (isset($admin_payment_setting['is_paymentwall_enabled']) && $admin_payment_setting['is_paymentwall_enabled'] == 'on')
                                <a href="#tabs-11"
                                    class="list-group-item list-group-item-action border-0">{{ __('PaymentWall') }}<div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if (isset($admin_payment_setting['is_toyyibpay_enabled']) && $admin_payment_setting['is_toyyibpay_enabled'] == 'on')
                                <a href="#tabs-12"
                                    class="list-group-item list-group-item-action border-0">{{ __('Toyyibpay') }}<div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if (isset($admin_payment_setting['is_payfast_enabled']) && $admin_payment_setting['is_payfast_enabled'] == 'on')
                                <a href="#tabs-13"
                                    class="list-group-item list-group-item-action border-0">{{ __('Payfast') }}<div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if (isset($admin_payment_setting['is_iyzipay_enabled']) && $admin_payment_setting['is_iyzipay_enabled'] == 'on')
                                <a href="#tabs-16"
                                    class="list-group-item list-group-item-action border-0">{{ __('Iyzipay') }}<div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if (isset($admin_payment_setting['is_sspay_enabled']) && $admin_payment_setting['is_sspay_enabled'] == 'on')
                                <a href="#tabs-17"
                                    class="list-group-item list-group-item-action border-0">{{ __('Sspay') }}<div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if (isset($admin_payment_setting['is_paytab_enabled']) && $admin_payment_setting['is_paytab_enabled'] == 'on')
                                <a href="#tabs-18"
                                    class="list-group-item list-group-item-action border-0">{{ __('Paytab') }}<div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if (isset($admin_payment_setting['is_benefit_enabled']) && $admin_payment_setting['is_benefit_enabled'] == 'on')
                                <a href="#tabs-19"
                                    class="list-group-item list-group-item-action border-0">{{ __('Benefit') }}<div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if (isset($admin_payment_setting['is_cashefree_enabled']) && $admin_payment_setting['is_cashefree_enabled'] == 'on')
                                <a href="#tabs-20"
                                    class="list-group-item list-group-item-action border-0">{{ __('Cashfree') }}<div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif


                            @if (isset($admin_payment_setting['is_aamarpay_enabled']) && $admin_payment_setting['is_aamarpay_enabled'] == 'on')
                                <a href="#tabs-21"
                                    class="list-group-item list-group-item-action border-0">{{ __('Aamarpay') }}<div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if (isset($admin_payment_setting['is_paytr_enabled']) && $admin_payment_setting['is_paytr_enabled'] == 'on')
                                <a href="#tabs-22"
                                    class="list-group-item list-group-item-action border-0">{{ __('Pay TR') }}<div
                                        class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if (isset($admin_payment_setting['is_yookassa_enabled']) && $admin_payment_setting['is_yookassa_enabled'] == 'on')
                            <a href="#tabs-23"
                                class="list-group-item list-group-item-action border-0">{{ __('YooKassa') }}<div
                                    class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif
                            @if (isset($admin_payment_setting['is_midtrans_enabled']) && $admin_payment_setting['is_midtrans_enabled'] == 'on')
                            <a href="#tabs-24"
                                class="list-group-item list-group-item-action border-0">{{ __('Midtrans') }} <div
                                    class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                            @if (isset($admin_payment_setting['is_xendit_enabled']) && $admin_payment_setting['is_xendit_enabled'] == 'on')
                            <a href="#tabs-25"
                                class="list-group-item list-group-item-action border-0">{{ __('Xendit') }} <div
                                    class="float-end"><i class="ti ti-chevron-right"></i></div></a>
                            @endif

                        </div>
                    </div>
                </div>
                <div class="col-xl-9">
                    @if (isset($admin_payment_setting['is_manually_enabled']) && $admin_payment_setting['is_manually_enabled'] == 'on')
                        <div id="tabs-14" class="card">
                            <div class="card-header">
                                <h5 class=" h6 mb-0">{{ __('Manually') }}</h5>
                            </div>
                            <div class="card-body">
                                <div class="col-12">
                                    <span class="me-2">
                                        {{ __('Requesting manual payment for the planned amount for the subscriptions plan.') }}
                                    </span>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-sm-12">
                                        <div class="text-sm-right">
                                            @if (\Auth::user()->type != 'Super Admin' && \Auth::user()->plan != $plan->id)
                                                @if ($plan->id != 1)
                                                    @if (\Auth::user()->requested_plan != $plan->id)
                                                        <div class="col-4">
                                                            <a href="{{ route('send.request', [\Illuminate\Support\Facades\Crypt::encrypt($plan->id)]) }}"
                                                                class="btn btn-primary btn-icon"
                                                                data-title="{{ __('Send Request') }}"
                                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                                title="{{ __('Send Request') }}">
                                                                <span
                                                                    class="btn-inner--icon">{{ __('Send Request') }}</span>
                                                            </a>
                                                        </div>
                                                    @else
                                                        <div class="col-4">
                                                            <a href="{{ route('request.cancel', \Auth::user()->id) }}"
                                                                class="btn btn-icon  btn-danger"
                                                                data-title="{{ __('Cancle Request') }}"
                                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                                title="{{ __('Cancle Request') }}">
                                                                <span
                                                                    class="btn-inner--icon">{{ __('Cancel Request') }}</span>
                                                            </a>
                                                        </div>
                                                    @endif
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endif
                    @if (isset($admin_payment_setting['is_banktransfer_enabled']) &&
                            $admin_payment_setting['is_banktransfer_enabled'] == 'on')
                        <div id="tabs-15" class="card">
                            <div class="card-header">
                                <h5 class=" h6 mb-0">{{ __('Bank Transfer') }}</h5>
                            </div>
                            <div class="card-body">
                                <form role="form" action="{{ route('plan.paid.by.bank', $plan->id) }}" method="POST"
                                    class="require-validation" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-12 pb-3" style="display: none">
                                            <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                                @if ($frequency == 'monthly')
                                                    <label class="btn btn-sm btn-primary active">
                                                        <input type="hidden" name="banktransfer_payment_frequency"
                                                            class="payment_frequency" data-from="banktransfer"
                                                            value="monthly"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                            autocomplete="off"
                                                            checked="">{{ __('Monthly Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                    </label>
                                                @elseif($frequency == 'annual')
                                                    <label class="btn btn-sm btn-primary">
                                                        <input type="hidden" name="banktransfer_payment_frequency"
                                                            class="payment_frequency" data-from="banktransfer"
                                                            value="annual"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                            autocomplete="off">{{ __('Annual Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                    </label>
                                                @endif
                                            </div>
                                        </div>
                                        <h5 class="me-2">
                                            {{ __('Bank Details:') }}
                                        </h5>
                                        <div class="col-lg-5 col-md-6 col-sm-12 form-group">
                                            {!! !isset($admin_payment_setting['bank_details']) || is_null($admin_payment_setting['bank_details'])
                                                ? ''
                                                : $admin_payment_setting['bank_details'] !!}
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                            {{ Form::label('Payment Receipt', __('Payment Receipt'), ['class' => 'col-form-label']) }}
                                            <input type="file" class="form-control" required="required"
                                                name="payment_receipt" id="file">
                                        </div>
                                        <div class="col-10">
                                            <div class="form-group">
                                                <label for="banktransfer_coupon"
                                                    class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                <input type="text" id="banktransfer_coupon" name="coupon"
                                                    class="form-control coupon" data-from="banktransfer"
                                                    placeholder="{{ __('Enter Coupon Code') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group pt-1 mt-3">
                                                <a href="#"
                                                    class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                    data-from="banktransfer">{{ __('Apply') }}</a>
                                            </div>
                                        </div>
                                        {{-- <div class="col-12 text-right banktransfer-coupon-tr" style="display: none">
                                        <b>{{__('Coupon Discount')}}</b> : <b class="banktransfer-coupon-price"></b>
                                    </div> --}}
                                        <div class="col-lg-5 col-md-6 col-sm-12">
                                            <h5 class="col-label">
                                                {{ __('Plan Price:-') }}
                                                <span>{{ $plan->price }}</span>
                                            </h5>
                                        </div>
                                        {{-- <div class="col-lg-5 col-md-6 col-sm-12">
                                            <h5 class="col-label" style="margin-bottom: auto;">
                                                {{ __('Net Amount:-') }}
                                                <span class="banktransfer-final-price">{{ $plan->price }}</span>
                                            </h5>
                                            <small>{{ __('(After Coupon Apply)') }}</small>
                                        </div> --}}
                                        <div class="col-md-6 banktransfer-coupon-tr" style="display: none">
                                            <b>{{ __('Net Amount') }}</b> : <b class="banktransfer-final-price"></b><br>
                                            <small>{{ __('(After Apply Coupon)') }}</small>
                                        </div>
                                    <div class="row mt-3">
                                        <div class="col-sm-12">
                                            <div class="text-sm-right">
                                                <input type="hidden" name="plan_id"
                                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                                <button class="btn btn-primary m-b-10 m-r-10" type="submit">
                                                    <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                        class="banktransfer-final-price">{{ $plan->price }}</span>)
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                    @if (isset($admin_payment_setting['is_paypal_enabled']) && $admin_payment_setting['is_paypal_enabled'] == 'on')
                        <div id="tabs-1" class="card">
                            <div class="card-header">
                                <h5 class=" h6 mb-0">{{ __('Pay Using Paypal') }}</h5>
                            </div>
                            <div class="card-body">
                                <form role="form" action="{{ route('paypal.create', $plan->id) }}" method="post"
                                    class="require-validation" id="paypal-payment-form">
                                    @csrf
                                    <input type="hidden" name="code"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="row">
                                        <div class="col-12 pb-3">
                                            <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                                @if ($frequency == 'monthly')
                                                    <label class="btn btn-sm btn-primary active">
                                                        <input type="hidden" name="paypal_payment_frequency"
                                                            class="payment_frequency" data-from="paypal" value="monthly"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                            autocomplete="off"
                                                            checked="">{{ __('Monthly Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                    </label>
                                                @elseif($frequency == 'annual')
                                                    <label class="btn btn-sm btn-primary">
                                                        <input type="hidden" name="paypal_payment_frequency"
                                                            class="payment_frequency" data-from="paypal" value="annual"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                            autocomplete="off">{{ __('Annual Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                    </label>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-12 my-3">
                                            <input type="hidden" id="paypal" value="paypal" name="payment_processor"
                                                class="custom-control-input">
                                            <h5 class="col-form-label text-dark mb-2">{{ __('Payment Type') }}</h5>
                                            <div class="d-flex">
                                                <div class="mr-2" style="margin-right: 15px;">
                                                    <div class="border card p-3">
                                                        <div class="form-check">
                                                            <input type="radio" id="one_time_type" value="one-time"
                                                                name="payment_type" class="form-check-input" checked>
                                                            <label class="form-check-labe text-dark"
                                                                for="one_time_type">{{ __('One Time') }}</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mr-2">
                                                    <div class="border card p-3">
                                                        <div class="form-check">
                                                            <input type="radio" id="recurring_type" value="recurring"
                                                                name="payment_type" class="form-check-input">
                                                            <label class="form-check-labe text-dark"
                                                                for="recurring_type">{{ __('Reccuring') }}</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- <div class="col-12 mb-3">
                                                <div class="row">
                                                    <div class="col-lg-10 col-mg-10 col-sm-12 col-xs-12">
                                                        <div class="form-group">
                                                            <input type="text" id="coupon" name="coupon" class="form-control" placeholder="{{__('Enter Coupon Code Here')}}"/>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 col-mg-2 col-sm-12 col-xs-12">
                                                        <a href="#" class="btn btn-print-invoice  btn-primary m-b-10 m-r-10 apply-coupon" id="apply-coupon">{{__('Apply')}}</a>
                                                    </div>
                                                </div>
                                            </div> --}}
                                        <div class="col-10">
                                            <div class="form-group">
                                                <label for="paypal_coupon"
                                                    class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                <input type="text" id="paypal_coupon" name="coupon"
                                                    class="form-control coupon" data-from="paypal"
                                                    placeholder="{{ __('Enter Coupon Code') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group pt-1 mt-3">
                                                <a href="#"
                                                    class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                    data-from="paypal">{{ __('Apply') }}</a>
                                            </div>
                                        </div>
                                        <div class="col-12 text-right paypal-coupon-tr" style="display: none">
                                            <b>{{ __('Coupon Discount') }}</b> : <b class="paypal-coupon-price"></b>
                                        </div>


                                        <div class="col-12 text-right">
                                            <input type="hidden" name="plan_id"
                                                value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                            <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10"
                                                type="submit">
                                                <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                    class="paypal-final-price">{{ $plan->price }}</span>)
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (
                        $admin_payment_setting['is_stripe_enabled'] == 'on' &&
                            !empty($admin_payment_setting['stripe_key']) &&
                            !empty($admin_payment_setting['stripe_secret']))
                        <div id="tabs-2" class="card">
                            <div class="card-header">
                                <h5 class=" h6 mb-0">{{ __('Pay Using Stripe') }}</h5>
                            </div>
                            <div class="card-body">
                                <form role="form" action="{{ route('stripe.post') }}" method="post"
                                    class="require-validation" id="payment-form">
                                    @csrf

                                    <input type="hidden" name="frequency" value="{{ $frequency }}">
                                    <div class="mb-3 rounded stripe-payment-div">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="form-label" for="card-name-on"
                                                        class="form-label">{{ __('Name on card') }}</label>
                                                    <input type="text" name="name" id="card-name-on"
                                                        class="form-control required"
                                                        placeholder="{{ \Auth::user()->name }}">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div id="card-element"></div>
                                                <div id="card-errors" role="alert"></div>
                                            </div>
                                            <div class="col-10">
                                                <div class="form-group">
                                                    <label for="stripe_coupon"
                                                        class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                    <input type="text" id="stripe_coupon" name="coupon"
                                                        class="form-control coupon" data-from="stripe"
                                                        placeholder="{{ __('Enter Coupon Code') }}">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group pt-1 mt-3">
                                                    <a href="#"
                                                        class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                        data-from="stripe">{{ __('Apply') }}</a>
                                                </div>
                                            </div>
                                            <div class="col-12 text-right stripe-coupon-tr" style="display: none">
                                                <b>{{ __('Coupon Discount') }}</b> : <b class="stripe-coupon-price"></b>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-12">
                                                <div class="error" style="display: none;">
                                                    <div class='alert-danger alert'>
                                                        {{ __('Please correct the errors and try again.') }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-12 text-right">
                                        <input type="hidden" name="plan_id"
                                            value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                        <button type="submit" class="btn btn-print-invoice  btn-primary m-b-10 m-r-10"><i
                                                class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                class="stripe-final-price">{{ $plan->price }}</span>)</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif




                    @if (isset($admin_payment_setting['is_paystack_enabled']) && $admin_payment_setting['is_paystack_enabled'] == 'on')
                        <div id="tabs-3" class="card">
                            <div class="card-header">
                                <h5 class=" h6 mb-0">{{ __('Pay Using Paystack') }}</h5>
                            </div>
                            <div class="card-body">
                                <form role="form" action="{{ route('plan.pay.with.paystack') }}" method="post"
                                    class="require-validation" id="paystack-payment-form">
                                    @csrf
                                    <input type="hidden" name="code"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="row">
                                        <div class="col-12 pb-3 mb-3">
                                            <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                                @if ($frequency == 'monthly')
                                                    <label class="btn btn-sm btn-primary active">
                                                        <input type="hidden" name="paystack_payment_frequency"
                                                            class="payment_frequency" data-from="paystack"
                                                            value="monthly"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                            autocomplete="off"
                                                            checked="">{{ __('Monthly Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                    </label>
                                                @elseif($frequency == 'annual')
                                                    <label class="btn btn-sm btn-primary">
                                                        <input type="hidden" name="paystack_payment_frequency"
                                                            class="payment_frequency" data-from="paystack" value="annual"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                            autocomplete="off">{{ __('Annual Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                    </label>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-10">
                                            <div class="form-group">
                                                <label for="paystack_coupon"
                                                    class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                <input type="text" id="paystack_coupon" name="coupon"
                                                    class="form-control coupon" data-from="paystack"
                                                    placeholder="{{ __('Enter Coupon Code') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group pt-1 mt-3">
                                                <a href="#"
                                                    class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                    data-from="paystack">{{ __('Apply') }}</a>
                                            </div>
                                        </div>
                                        <div class="col-12 text-right paystack-coupon-tr" style="display: none">
                                            <b>{{ __('Coupon Discount') }}</b> : <b class="paystack-coupon-price"></b>
                                        </div>
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="error" style="display: none;">
                                                    <div class='alert-danger alert'>
                                                        {{ __('Please correct the errors and try again.') }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-sm-12">
                                            <div class="text-sm-right">
                                                <input type="hidden" name="plan_id"
                                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                                <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10"
                                                    type="button" id="pay_with_paystack">
                                                    <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                        class="paystack-final-price">{{ $plan->price }}</span>)
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (isset($admin_payment_setting['is_flutterwave_enabled']) && $admin_payment_setting['is_flutterwave_enabled'] == 'on')
                        <div id="tabs-4" class="card">
                            <div class="card-header">
                                <h5 class=" h6 mb-0">{{ __('Pay Using Flutterwave') }}</h5>
                            </div>
                            <div class="card-body">
                                <form role="form" action="{{ route('plan.pay.with.flaterwave') }}" method="post"
                                    class="require-validation" id="flaterwave-payment-form">
                                    @csrf
                                    <input type="hidden" name="code"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="row">
                                        <div class="col-12 pb-3">
                                            <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                                @if ($frequency == 'monthly')
                                                    <label class="btn btn-sm btn-primary active">
                                                        <input type="hidden" name="flaterwave_payment_frequency"
                                                            class="flaterwave_frequency" data-from="flaterwave"
                                                            value="monthly"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                            autocomplete="off"
                                                            checked="">{{ __('Monthly Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                    </label>
                                                @elseif($frequency == 'annual')
                                                    <label class="btn btn-sm btn-primary">
                                                        <input type="hidden" name="flaterwave_payment_frequency"
                                                            class="flaterwave_frequency" data-from="flaterwave"
                                                            value="annual"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                            autocomplete="off">{{ __('Annual Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                    </label>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-10">
                                            <div class="form-group">
                                                <label for="flaterwave_coupon"
                                                    class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                <input type="text" id="flaterwave_coupon" name="coupon"
                                                    class="form-control coupon" data-from="flaterwave"
                                                    placeholder="{{ __('Enter Coupon Code') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group pt-1 mt-3">
                                                <a href="#"
                                                    class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                    data-from="flaterwave">{{ __('Apply') }}</a>
                                            </div>
                                        </div>
                                        <div class="col-12 text-right flaterwave-coupon-tr" style="display: none">
                                            <b>{{ __('Coupon Discount') }}</b> : <b class="flaterwave-coupon-price"></b>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="error" style="display: none;">
                                                <div class='alert-danger alert'>
                                                    {{ __('Please correct the errors and try again.') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-sm-12">

                                            <div class="text-sm-right">
                                                <input type="hidden" name="plan_id"
                                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                                <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10"
                                                    type="button" id="pay_with_flaterwave">
                                                    <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                        class="flaterwave-final-price">{{ $plan->price }}</span>)
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (isset($admin_payment_setting['is_razorpay_enabled']) && $admin_payment_setting['is_razorpay_enabled'] == 'on')
                        <div id="tabs-5" class="card">
                            <div class="card-header">
                                <h5 class=" h6 mb-0">{{ __('Pay Using Razorpay') }}</h5>
                            </div>
                            <div class="card-body">
                                <form role="form" action="{{ route('plan.pay.with.razorpay') }}" method="post"
                                    class="require-validation" id="razorpay-payment-form">
                                    @csrf
                                    <input type="hidden" name="code"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="row">
                                        <div class="col-12 pb-3">
                                            <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                                @if ($frequency == 'monthly')
                                                    <label class="btn btn-sm btn-primary active">
                                                        <input type="hidden" name="razorpay_payment_frequency"
                                                            class="razorpay_frequency" data-from="razorpay"
                                                            value="monthly"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                            autocomplete="off"
                                                            checked="">{{ __('Monthly Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                    </label>
                                                @elseif($frequency == 'annual')
                                                    <label class="btn btn-sm btn-primary">
                                                        <input type="hidden" name="razorpay_payment_frequency"
                                                            class="razorpay_frequency" data-from="razorpay"
                                                            value="annual"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                            autocomplete="off">{{ __('Annual Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                    </label>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-10">
                                            <div class="form-group">
                                                <label for="flaterwave_coupon"
                                                    class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                <input type="text" id="razorpay_coupon" name="coupon"
                                                    class="form-control coupon" data-from="razorpay"
                                                    placeholder="{{ __('Enter Coupon Code') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group pt-1 mt-3">
                                                <a href="#"
                                                    class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                    data-from="razorpay">{{ __('Apply') }}</a>
                                            </div>
                                        </div>
                                        <div class="col-12 text-right razorpay-coupon-tr" style="display: none">
                                            <b>{{ __('Coupon Discount') }}</b> : <b class="razorpay-coupon-price"></b>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="error" style="display: none;">
                                                <div class='alert-danger alert'>
                                                    {{ __('Please correct the errors and try again.') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-sm-12">
                                            <div class="text-sm-right">
                                                <input type="hidden" name="plan_id"
                                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                                <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10"
                                                    type="button" id="pay_with_razorpay">
                                                    <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                        class="razorpay-final-price">{{ $plan->price }}</span>)
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (isset($admin_payment_setting['is_paytm_enabled']) && $admin_payment_setting['is_paytm_enabled'] == 'on')
                        <div id="tabs-6" class="card">
                            <div class="card-header">
                                <h5 class=" h6 mb-0">{{ __('Pay Using Paytm') }}</h5>
                            </div>
                            <div class="card-body">
                                <form role="form" action="{{ route('plan.pay.with.paytm') }}" method="post"
                                    class="require-validation" id="paytm-payment-form">
                                    @csrf
                                    <input type="hidden" name="code"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="row">
                                        <div class="col-12 pb-3">
                                            <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                                @if ($frequency == 'monthly')
                                                    <label class="btn btn-sm btn-primary active">
                                                        <input type="hidden" name="paytm_payment_frequency"
                                                            class="paytm_frequency" data-from="paytm" value="monthly"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                            autocomplete="off"
                                                            checked="">{{ __('Monthly Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                    </label>
                                                @elseif($frequency == 'annual')
                                                    <label class="btn btn-sm btn-primary">
                                                        <input type="hidden" name="paytm_payment_frequency"
                                                            class="paytm_frequency" data-from="paytm" value="annual"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                            autocomplete="off">{{ __('Annual Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                    </label>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-11">
                                            <div class="form-group">
                                                <label for="paytm_coupon"
                                                    class="col-form-label text-dark">{{ __('Mobile Number') }}</label>
                                                <input type="text" id="mobile" name="mobile"
                                                    class="form-control mobile" data-from="mobile"
                                                    placeholder="{{ __('Enter Mobile Number') }}" required>
                                            </div>
                                        </div>
                                        <div class="col-10">
                                            <div class="form-group">
                                                <label for="flaterwave_coupon"
                                                    class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                <input type="text" id="paytm_coupon" name="coupon"
                                                    class="form-control coupon" data-from="paytm"
                                                    placeholder="{{ __('Enter Coupon Code') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group pt-1 mt-3">
                                                <a href="#"
                                                    class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                    data-from="paytm">{{ __('Apply') }}</a>
                                            </div>
                                        </div>
                                        <div class="col-12 text-right paytm-coupon-tr" style="display: none">
                                            <b>{{ __('Coupon Discount') }}</b> : <b class="paytm-coupon-price"></b>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="error" style="display: none;">
                                                <div class='alert-danger alert'>
                                                    {{ __('Please correct the errors and try again.') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-sm-12">
                                            <div class="text-sm-right">
                                                <input type="hidden" name="plan_id"
                                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                                <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10"
                                                    type="submit" id="pay_with_paytm">
                                                    <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                        class="paytm-final-price">{{ $plan->price }}</span>)
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (isset($admin_payment_setting['is_mercado_enabled']) && $admin_payment_setting['is_mercado_enabled'] == 'on')
                        <div id="tabs-7" class="card">
                            <div class="card-header">
                                <h5 class=" h6 mb-0">{{ __('Pay Using Mercado Pago') }}</h5>
                            </div>
                            <div class="card-body">
                                <form role="form" action="{{ route('plan.pay.with.mercado') }}" method="post"
                                    class="require-validation" id="mercado-payment-form">
                                    @csrf
                                    <input type="hidden" name="code"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="row">
                                        <div class="col-12 pb-3">
                                            <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                                @if ($frequency == 'monthly')
                                                    <label class="btn btn-sm btn-primary active">
                                                        <input type="hidden" name="mercado_payment_frequency"
                                                            class="mercado_frequency" data-from="mercado" value="monthly"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                            autocomplete="off"
                                                            checked="">{{ __('Monthly Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                    </label>
                                                @elseif($frequency == 'annual')
                                                    <label class="btn btn-sm btn-primary">
                                                        <input type="hidden" name="mercado_payment_frequency"
                                                            class="mercado_frequency" data-from="mercado" value="annual"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                            autocomplete="off">{{ __('Annual Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                    </label>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-10">
                                            <div class="form-group">
                                                <label for="mercado_coupon"
                                                    class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                <input type="text" id="mercado_coupon" name="coupon"
                                                    class="form-control coupon" data-from="mercado"
                                                    placeholder="{{ __('Enter Coupon Code') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group pt-1 mt-3">
                                                <a href="#"
                                                    class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                    data-from="mercado">{{ __('Apply') }}</a>
                                            </div>
                                        </div>
                                        <div class="col-12 text-right mercado-coupon-tr" style="display: none">
                                            <b>{{ __('Coupon Discount') }}</b> : <b class="mercado-coupon-price"></b>
                                        </div>

                                    </div>

                                    <div class="row">
                                        <div class="col-12">
                                            <div class="error" style="display: none;">
                                                <div class='alert-danger alert'>
                                                    {{ __('Please correct the errors and try again.') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-sm-12">
                                            <div class="text-sm-right">
                                                <input type="hidden" name="plan_id"
                                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                                <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10"
                                                    type="submit" id="pay_with_paytm">
                                                    <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                        class="mercado-final-price">{{ $plan->price }}</span>)
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (isset($admin_payment_setting['is_mollie_enabled']) && $admin_payment_setting['is_mollie_enabled'] == 'on')
                        <div id="tabs-8" class="card">
                            <div class="card-header">
                                <h5 class=" h6 mb-0">{{ __('Pay Using mollie') }}</h5>
                            </div>
                            <div class="card-body">
                                <form role="form" action="{{ route('plan.pay.with.mollie') }}" method="post"
                                    class="require-validation" id="mollie-payment-form">
                                    @csrf
                                    <input type="hidden" name="code"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="row">
                                        <div class="col-12 pb-3">
                                            <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                                @if ($frequency == 'monthly')
                                                    <label class="btn btn-sm btn-primary active">
                                                        <input type="hidden" name="mollie_payment_frequency"
                                                            class="mollie_frequency" data-from="mollie" value="monthly"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                            autocomplete="off"
                                                            checked="">{{ __('Monthly Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                    </label>
                                                @elseif($frequency == 'annual')
                                                    <label class="btn btn-sm btn-primary">
                                                        <input type="hidden" name="mollie_payment_frequency"
                                                            class="mollie_frequency" data-from="mollie" value="annual"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                            autocomplete="off">{{ __('Annual Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                    </label>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-10">
                                            <div class="form-group">
                                                <label for="mollie_coupon"
                                                    class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                <input type="text" id="mollie_coupon" name="coupon"
                                                    class="form-control coupon" data-from="mollie"
                                                    placeholder="{{ __('Enter Coupon Code') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group pt-1 mt-3">
                                                <a href="#"
                                                    class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                    data-from="mollie">{{ __('Apply') }}</a>
                                            </div>
                                        </div>
                                        <div class="col-12 text-right mollie-coupon-tr" style="display: none">
                                            <b>{{ __('Coupon Discount') }}</b> : <b class="mollie-coupon-price"></b>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12">
                                            <div class="error" style="display: none;">
                                                <div class='alert-danger alert'>
                                                    {{ __('Please correct the errors and try again.') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-sm-12">
                                            <div class="text-sm-right">
                                                <input type="hidden" name="plan_id"
                                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                                <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10"
                                                    type="submit" id="pay_with_mollie">
                                                    <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                        class="mollie-final-price">{{ $plan->price }}</span>)
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (isset($admin_payment_setting['is_skrill_enabled']) && $admin_payment_setting['is_skrill_enabled'] == 'on')
                        <div id="tabs-9" class="card">
                            <div class="card-header">
                                <h5 class=" h6 mb-0">{{ __('Pay Using Skrill') }}</h5>
                            </div>
                            <div class="card-body">
                                <form role="form" action="{{ route('plan.pay.with.skrill') }}" method="post"
                                    class="require-validation" id="skrill-payment-form">
                                    @csrf
                                    <input type="hidden" name="code"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="row">
                                        <div class="col-12 pb-3">
                                            <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                                @if ($frequency == 'monthly')
                                                    <label class="btn btn-sm btn-primary active">
                                                        <input type="hidden" name="skrill_payment_frequency"
                                                            class="skrill_frequency" data-from="skrill" value="monthly"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                            autocomplete="off"
                                                            checked="">{{ __('Monthly Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                    </label>
                                                @elseif($frequency == 'annual')
                                                    <label class="btn btn-sm btn-primary">
                                                        <input type="hidden" name="skrill_payment_frequency"
                                                            class="skrill_frequency" data-from="skrill" value="annual"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                            autocomplete="off">{{ __('Annual Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                    </label>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-10">
                                            <div class="form-group">
                                                <label for="skrill_coupon"
                                                    class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                <input type="text" id="skrill_coupon" name="coupon"
                                                    class="form-control coupon" data-from="skrill"
                                                    placeholder="{{ __('Enter Coupon Code') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group pt-1 mt-3">
                                                <a href="#"
                                                    class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                    data-from="skrill">{{ __('Apply') }}</a>
                                            </div>
                                        </div>
                                        <div class="col-12 text-right skrill-coupon-tr" style="display: none">
                                            <b>{{ __('Coupon Discount') }}</b> : <b class="skrill-coupon-price"></b>
                                        </div>
                                    </div>
                                    @php
                                        $skrill_data = [
                                            'transaction_id' => md5(date('Y-m-d') . strtotime('Y-m-d H:i:s') . 'user_id'),
                                            'user_id' => 'user_id',
                                            'amount' => 'amount',
                                            'currency' => 'currency',
                                        ];
                                        session()->put('skrill_data', $skrill_data);
                                    @endphp
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="error" style="display: none;">
                                                <div class='alert-danger alert'>
                                                    {{ __('Please correct the errors and try again.') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-sm-12">
                                            <div class="text-sm-right">
                                                <input type="hidden" name="plan_id"
                                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                                <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10"
                                                    type="submit" id="pay_with_skrill">
                                                    <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                        class="skrill-final-price">{{ $plan->price }}</span>)
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (isset($admin_payment_setting['is_coingate_enabled']) && $admin_payment_setting['is_coingate_enabled'] == 'on')
                        <div id="tabs-10" class="card">
                            <div class="card-header">
                                <h5 class=" h6 mb-0">{{ __('Pay Using Coingate') }}</h5>
                            </div>
                            <div class="card-body">
                                <form role="form" action="{{ route('plan.pay.with.coingate') }}" method="post"
                                    class="require-validation" id="coingate-payment-form">
                                    @csrf
                                    <input type="hidden" name="code"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="row">
                                        <div class="col-12 pb-3">
                                            <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                                @if ($frequency == 'monthly')
                                                    <label class="btn btn-sm btn-primary active">
                                                        <input type="hidden" name="coingate_payment_frequency"
                                                            class="coingate_frequency" data-from="coingate"
                                                            value="monthly"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                            autocomplete="off"
                                                            checked="">{{ __('Monthly Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                    </label>
                                                @elseif($frequency == 'annual')
                                                    <label class="btn btn-sm btn-primary">
                                                        <input type="hidden" name="coingate_payment_frequency"
                                                            class="coingate_frequency" data-from="coingate"
                                                            value="annual"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                            autocomplete="off">{{ __('Annual Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                    </label>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-10">
                                            <div class="form-group">
                                                <label for="coingate_coupon"
                                                    class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                <input type="text" id="coingate_coupon" name="coupon"
                                                    class="form-control coupon" data-from="coingate"
                                                    placeholder="{{ __('Enter Coupon Code') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group pt-1 mt-3">
                                                <a href="#"
                                                    class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                    data-from="coingate">{{ __('Apply') }}</a>
                                            </div>
                                        </div>
                                        <div class="col-12 text-right mollie-coupon-tr" style="display: none">
                                            <b>{{ __('Coupon Discount') }}</b> : <b class="coingate-coupon-price"></b>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="error" style="display: none;">
                                                <div class='alert-danger alert'>
                                                    {{ __('Please correct the errors and try again.') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-sm-12">
                                            <div class="text-sm-right">
                                                <input type="hidden" name="plan_id"
                                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                                <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10"
                                                    type="submit" id="pay_with_coingate">
                                                    <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                        class="coingate-final-price">{{ $plan->price }}</span>)
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (isset($admin_payment_setting['is_paymentwall_enabled']) && $admin_payment_setting['is_paymentwall_enabled'] == 'on')
                        <div id="tabs-11" class="card">
                            <div class="card-header">
                                <h5 class=" h6 mb-0">{{ __('Pay Using PaymentWall') }}</h5>
                            </div>
                            <div class="card-body">
                                <form role="form" action="{{ route('paymentwall') }}" method="post"
                                    id="paymentwall-payment-form" class="w3-container w3-display-middle w3-card-4">
                                    @csrf
                                    <input type="hidden" name="code"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="row">
                                        <div class="col-12 pb-3">
                                            <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                                @if ($frequency == 'monthly')
                                                    <label class="btn btn-sm btn-primary active">
                                                        <input type="hidden" name="paymentwall_payment_frequency"
                                                            class="paymentwall_frequency" data-from="paymentwall"
                                                            value="monthly"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                            autocomplete="off"
                                                            checked="">{{ __('Monthly Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                    </label>
                                                @elseif($frequency == 'annual')
                                                    <label class="btn btn-sm btn-primary">
                                                        <input type="hidden" name="paymentwall_payment_frequency"
                                                            class="paymentwall_frequency" data-from="paymentwall"
                                                            value="annual"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                            autocomplete="off">{{ __('Annual Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                    </label>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-10">
                                            <div class="form-group">
                                                <label for="paymentwall_coupon"
                                                    class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                <input type="text" id="paymentwall_coupon" name="coupon"
                                                    class="form-control coupon" data-from="paymentwall"
                                                    placeholder="{{ __('Enter Coupon Code') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group pt-1 mt-3">
                                                <a href="#"
                                                    class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                    data-from="paymentwall">{{ __('Apply') }}</a>
                                            </div>
                                        </div>
                                        <div class="col-12 text-right paymentwall-coupon-tr" style="display: none">
                                            <b>{{ __('Coupon Discount') }}</b> : <b class="paymentwall-coupon-price"></b>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="error" style="display: none;">
                                                <div class='alert-danger alert'>
                                                    {{ __('Please correct the errors and try again.') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3 mr-3">
                                        <div class="text-sm-right">
                                            <input type="hidden" name="plan_id"
                                                value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                            <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10"
                                                type="submit" id="pay_with_paymentwall">
                                                <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                    class="paymentwall-final-price">{{ $plan->price }}</span>)</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (isset($admin_payment_setting['is_toyyibpay_enabled']) && $admin_payment_setting['is_toyyibpay_enabled'] == 'on')
                        <div id="tabs-12" class="card">
                            <div class="card-header">
                                <h5 class=" h6 mb-0">{{ __('Pay Using Toyyibpay') }}</h5>
                            </div>
                            <div class="card-body">
                                <form role="form" action="{{ route('plan.pay.with.toyyibpay') }}" method="post"
                                    id="toyyibpay-payment-form" class="w3-container w3-display-middle w3-card-4">
                                    @csrf
                                    <input type="hidden" name="code"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <div class="row">
                                        <div class="col-12 pb-3">
                                            <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                                @if ($frequency == 'monthly')
                                                    <label class="btn btn-sm btn-primary active">
                                                        <input type="hidden" name="toyyibpay_payment_frequency"
                                                            class="toyyibpayl_frequency" data-from="toyyibpay"
                                                            value="monthly"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                            autocomplete="off"
                                                            checked="">{{ __('Monthly Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                    </label>
                                                @elseif($frequency == 'annual')
                                                    <label class="btn btn-sm btn-primary">
                                                        <input type="hidden" name="toyyibpay_payment_frequency"
                                                            class="toyyibpay_frequency" data-from="toyyibpay"
                                                            value="annual"
                                                            data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                            autocomplete="off">{{ __('Annual Payments') }}<br>
                                                        {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                    </label>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-10">
                                            <div class="form-group">
                                                <label for="toyyibpay_coupon"
                                                    class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                <input type="text" id="toyyibpay_coupon" name="coupon"
                                                    class="form-control coupon" data-from="toyyibpay"
                                                    placeholder="{{ __('Enter Coupon Code') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group pt-1 mt-3">
                                                <a href="#"
                                                    class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                    data-from="toyyibpay">{{ __('Apply') }}</a>
                                            </div>
                                        </div>
                                        <div class="col-12 text-right toyyibpay-coupon-tr" style="display: none">
                                            <b>{{ __('Coupon Discount') }}</b> : <b class="toyyibpay-coupon-price"></b>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="error" style="display: none;">
                                                <div class='alert-danger alert'>
                                                    {{ __('Please correct the errors and try again.') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3 mr-3">
                                        <div class="text-sm-right">
                                            <input type="hidden" name="plan_id"
                                                value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                            <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10"
                                                type="submit" id="pay_with_toyyibpay">
                                                <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                    class="toyyibpay-final-price">{{ $plan->price }}</span>)</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    @if (isset($admin_payment_setting['is_payfast_enabled']) && $admin_payment_setting['is_payfast_enabled'] == 'on')
                        <div id="tabs-13" class="card">
                            <div class="card-header">
                                <h5 class=" h6 mb-0">{{ __('Pay Using Payfast') }}</h5>
                            </div>
                            <div class="card-body">
                                @if (
                                    $admin_payment_setting['is_payfast_enabled'] == 'on' &&
                                        !empty($admin_payment_setting['payfast_merchant_id']) &&
                                        !empty($admin_payment_setting['payfast_merchant_key']) &&
                                        !empty($admin_payment_setting['payfast_signature']) &&
                                        !empty($admin_payment_setting['payfast_mode']))
                                    <div
                                        class="tab-pane {{ ($admin_payment_setting['is_payfast_enabled'] == 'on' && !empty($admin_payment_setting['payfast_merchant_id']) && !empty($admin_payment_setting['payfast_merchant_key'])) == 'on' ? 'active' : '' }}">
                                        @php
                                            $pfHost = $admin_payment_setting['payfast_mode'] == 'sandbox' ? 'sandbox.payfast.co.za' : 'www.payfast.co.za';
                                        @endphp
                                        <form role="form" action={{ 'https://' . $pfHost . '/eng/process' }}
                                            method="post" class="require-validation" id="payfast-form">

                                            {{-- <form role="form" action="{{ route('payfast.payment') }}" method="post" id="payfast-payment-form" class="w3-container w3-display-middle w3-card-4"> --}}
                                            @csrf
                                            <input type="hidden" name="code"
                                                value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                            <div class="row">
                                                <div class="col-12 pb-3">
                                                    <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                                        @if ($frequency == 'monthly')
                                                            <label class="btn btn-sm btn-primary active">
                                                                <input type="hidden" name="payfast_payment_frequency"
                                                                    class="payfast_frequency" data-from="payfast"
                                                                    value="monthly"
                                                                    data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                                    autocomplete="off"
                                                                    checked="">{{ __('Monthly Payments') }}<br>
                                                                {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                            </label>
                                                        @elseif($frequency == 'annual')
                                                            <label class="btn btn-sm btn-primary">
                                                                <input type="hidden" name="payfast_payment_frequency"
                                                                    class="payfast_frequency" data-from="payfast"
                                                                    value="annual"
                                                                    data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                                    autocomplete="off">{{ __('Annual Payments') }}<br>
                                                                {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                            </label>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-md-10">
                                                    <div class="form-group">
                                                        <label for="payfast_coupon"
                                                            class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                                        <input type="text" id="payfast_coupon" name="coupon"
                                                            class="form-control coupon" data-from="payfast"
                                                            placeholder="{{ __('Enter Coupon Code') }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-2">
                                                    <div class="form-group pt-1 mt-3">
                                                        <a href="#"
                                                            class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                            data-from="payfast">{{ __('Apply') }}</a>
                                                    </div>
                                                </div>
                                                <div class="col-12 text-right payfast-coupon-tr" style="display: none">
                                                    <b>{{ __('Coupon Discount') }}</b> : <b
                                                        class="payfast-coupon-price"></b>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="error" style="display: none;">
                                                        <div class='alert-danger alert'>
                                                            {{ __('Please correct the errors and try again.') }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="get-payfast-inputs"></div>
                                            <div class="form-group mt-3 mr-3">
                                                <div class="text-sm-right">
                                                    <input type="hidden" name="plan_id" id="plan_id"
                                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                                    <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10"
                                                        type="submit" id="payfast-get-status">
                                                        <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }}
                                                        (<span
                                                            class="payfast-final-price">{{ $plan->price }}</span>)</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                            </div>
                    @endif
                </div>
                @endif

                @if (isset($admin_payment_setting['is_iyzipay_enabled']) && $admin_payment_setting['is_iyzipay_enabled'] == 'on')
                    <div id="tabs-16" class="card">
                        <div class="card-header">
                            <h5 class=" h6 mb-0">{{ __('Pay Using Iyzipay') }}</h5>
                        </div>
                        <div class="card-body">

                            <form role="form" action="{{ route('iyzipay.payment.init') }}" method="post"
                                class="require-validation" id="iyzipay-form">
                                @csrf
                                <input type="hidden" name="code"
                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                <div class="row">
                                    <div class="col-12 pb-3">
                                        <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                            @if ($frequency == 'monthly')
                                                <label class="btn btn-sm btn-primary active">
                                                    <input type="hidden" name="iyzipay_payment_frequency"
                                                        class="iyzipay_frequency" data-from="iyzipay" value="monthly"
                                                        data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                        autocomplete="off"
                                                        checked="">{{ __('Monthly Payments') }}<br>
                                                    {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                </label>
                                            @elseif($frequency == 'annual')
                                                <label class="btn btn-sm btn-primary">
                                                    <input type="hidden" name="iyzipay_payment_frequency"
                                                        class="iyzipay_frequency" data-from="iyzipay" value="annual"
                                                        data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                        autocomplete="off">{{ __('Annual Payments') }}<br>
                                                    {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                </label>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-10">
                                        <div class="form-group">
                                            <label for="iyzipay_coupon"
                                                class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                            <input type="text" id="iyzipay_coupon" name="coupon"
                                                class="form-control coupon" data-from="iyzipay"
                                                placeholder="{{ __('Enter Coupon Code') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group pt-1 mt-3">
                                            <a href="#"
                                                class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                data-from="iyzipay">{{ __('Apply') }}</a>
                                        </div>
                                    </div>
                                    <div class="col-12 text-right iyzipay-coupon-tr" style="display: none">
                                        <b>{{ __('Coupon Discount') }}</b> : <b class="iyzipay-coupon-price"></b>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="error" style="display: none;">
                                            <div class='alert-danger alert'>
                                                {{ __('Please correct the errors and try again.') }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div id="get-iyzipay-inputs"></div>
                                <div class="form-group mt-3 mr-3">
                                    <div class="text-sm-right">
                                        <input type="hidden" name="plan_id" id="plan_id"
                                            value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                        <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10" type="submit"
                                            id="iyzipay-get-status">
                                            <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                class="iyzipay-final-price">{{ $plan->price }}</span>)</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif

                @if (isset($admin_payment_setting['is_sspay_enabled']) && $admin_payment_setting['is_sspay_enabled'] == 'on')
                    <div id="tabs-17" class="card">
                        <div class="card-header">
                            <h5 class=" h6 mb-0">{{ __('Pay Using Sspay') }}</h5>
                        </div>
                        <div class="card-body">

                            <form role="form" action="{{ route('plan.sspaypayment') }}" method="post"
                                class="require-validation" id="sspay-form">
                                @csrf
                                <input type="hidden" name="code"
                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                <div class="row">
                                    <div class="col-12 pb-3">
                                        <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                            @if ($frequency == 'monthly')
                                                <label class="btn btn-sm btn-primary active">
                                                    <input type="hidden" name="sspay_payment_frequency"
                                                        class="sspay_frequency" data-from="sspay" value="monthly"
                                                        data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                        autocomplete="off"
                                                        checked="">{{ __('Monthly Payments') }}<br>
                                                    {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                </label>
                                            @elseif($frequency == 'annual')
                                                <label class="btn btn-sm btn-primary">
                                                    <input type="hidden" name="sspay_payment_frequency"
                                                        class="sspay_frequency" data-from="sspay" value="annual"
                                                        data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                        autocomplete="off">{{ __('Annual Payments') }}<br>
                                                    {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                </label>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-10">
                                        <div class="form-group">
                                            <label for="sspay_coupon"
                                                class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                            <input type="text" id="sspay_coupon" name="coupon"
                                                class="form-control coupon" data-from="sspay"
                                                placeholder="{{ __('Enter Coupon Code') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group pt-1 mt-3">
                                            <a href="#"
                                                class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                data-from="sspay">{{ __('Apply') }}</a>
                                        </div>
                                    </div>
                                    <div class="col-12 text-right sspay-coupon-tr" style="display: none">
                                        <b>{{ __('Coupon Discount') }}</b> : <b class="sspay-coupon-price"></b>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="error" style="display: none;">
                                            <div class='alert-danger alert'>
                                                {{ __('Please correct the errors and try again.') }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div id="get-sspay-inputs"></div>
                                <div class="form-group mt-3 mr-3">
                                    <div class="text-sm-right">
                                        <input type="hidden" name="plan_id" id="plan_id"
                                            value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                        <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10" type="submit"
                                            id="sspay-get-status">
                                            <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                class="sspay-final-price">{{ $plan->price }}</span>)</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif



                @if (isset($admin_payment_setting['is_paytab_enabled']) && $admin_payment_setting['is_paytab_enabled'] == 'on')
                    <div id="tabs-18" class="card">
                        <div class="card-header">
                            <h5 class=" h6 mb-0">{{ __('Pay Using Paytab') }}</h5>
                        </div>
                        <div class="card-body">

                            <form role="form" action="{{ route('plan.pay.with.paytab') }}" method="post"
                                class="require-validation" id="paytab-form">
                                @csrf
                                <input type="hidden" name="code"
                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                <div class="row">
                                    <div class="col-12 pb-3">
                                        <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                            @if ($frequency == 'monthly')
                                                <label class="btn btn-sm btn-primary active">
                                                    <input type="hidden" name="paytab_payment_frequency"
                                                        class="paytab_frequency" data-from="paytab" value="monthly"
                                                        data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                        autocomplete="off"
                                                        checked="">{{ __('Monthly Payments') }}<br>
                                                    {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                </label>
                                            @elseif($frequency == 'annual')
                                                <label class="btn btn-sm btn-primary">
                                                    <input type="hidden" name="paytab_payment_frequency"
                                                        class="paytab_frequency" data-from="paytab" value="annual"
                                                        data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                        autocomplete="off">{{ __('Annual Payments') }}<br>
                                                    {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                </label>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-10">
                                        <div class="form-group">
                                            <label for="paytab_coupon"
                                                class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                            <input type="text" id="paytab_coupon" name="coupon"
                                                class="form-control coupon" data-from="paytab"
                                                placeholder="{{ __('Enter Coupon Code') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group pt-1 mt-3">
                                            <a href="#"
                                                class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                data-from="paytab">{{ __('Apply') }}</a>
                                        </div>
                                    </div>
                                    <div class="col-12 text-right paytab-coupon-tr" style="display: none">
                                        <b>{{ __('Coupon Discount') }}</b> : <b class="paytab-coupon-price"></b>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="error" style="display: none;">
                                            <div class='alert-danger alert'>
                                                {{ __('Please correct the errors and try again.') }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div id="get-paytab-inputs"></div>
                                <div class="form-group mt-3 mr-3">
                                    <div class="text-sm-right">
                                        <input type="hidden" name="plan_id" id="plan_id"
                                            value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                        <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10" type="submit"
                                            id="paytab-get-status">
                                            <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                class="paytab-final-price">{{ $plan->price }}</span>)</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif


                @if (isset($admin_payment_setting['is_benefit_enabled']) && $admin_payment_setting['is_benefit_enabled'] == 'on')
                    <div id="tabs-19" class="card">
                        <div class="card-header">
                            <h5 class=" h6 mb-0">{{ __('Pay Using Benefit') }}</h5>
                        </div>
                        <div class="card-body">

                            <form role="form" action="{{ route('benefit.initiate') }}" method="post"
                                class="require-validation" id="benefit-form">
                                @csrf
                                <input type="hidden" name="code"
                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                <div class="row">
                                    <div class="col-12 pb-3">
                                        <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                            @if ($frequency == 'monthly')
                                                <label class="btn btn-sm btn-primary active">
                                                    <input type="hidden" name="benefit_payment_frequency"
                                                        class="benefit_frequency" data-from="benefit" value="monthly"
                                                        data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                        autocomplete="off"
                                                        checked="">{{ __('Monthly Payments') }}<br>
                                                    {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                </label>
                                            @elseif($frequency == 'annual')
                                                <label class="btn btn-sm btn-primary">
                                                    <input type="hidden" name="benefit_payment_frequency"
                                                        class="benefit_frequency" data-from="benefit" value="annual"
                                                        data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                        autocomplete="off">{{ __('Annual Payments') }}<br>
                                                    {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                </label>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-10">
                                        <div class="form-group">
                                            <label for="benefit_coupon"
                                                class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                            <input type="text" id="benefit_coupon" name="coupon"
                                                class="form-control coupon" data-from="benefit"
                                                placeholder="{{ __('Enter Coupon Code') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group pt-1 mt-3">
                                            <a href="#"
                                                class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                data-from="benefit">{{ __('Apply') }}</a>
                                        </div>
                                    </div>
                                    <div class="col-12 text-right benefit-coupon-tr" style="display: none">
                                        <b>{{ __('Coupon Discount') }}</b> : <b class="benefit-coupon-price"></b>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="error" style="display: none;">
                                            <div class='alert-danger alert'>
                                                {{ __('Please correct the errors and try again.') }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div id="get-benefit-inputs"></div>
                                <div class="form-group mt-3 mr-3">
                                    <div class="text-sm-right">
                                        <input type="hidden" name="plan_id" id="plan_id"
                                            value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                        <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10" type="submit"
                                            id="benefit-get-status">
                                            <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                class="benefit-final-price">{{ $plan->price }}</span>)</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif


                @if (isset($admin_payment_setting['is_cashefree_enabled']) && $admin_payment_setting['is_cashefree_enabled'] == 'on')
                    <div id="tabs-20" class="card">
                        <div class="card-header">
                            <h5 class=" h6 mb-0">{{ __('Pay Using Cashfree') }}</h5>
                        </div>
                        <div class="card-body">

                            <form role="form" action="{{ route('cashfree.payment') }}" method="post"
                                class="require-validation" id="cashefree-form">
                                @csrf
                                <input type="hidden" name="code"
                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                <div class="row">
                                    <div class="col-12 pb-3">
                                        <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                            @if ($frequency == 'monthly')
                                                <label class="btn btn-sm btn-primary active">
                                                    <input type="hidden" name="cashefree_payment_frequency"
                                                        class="cashefree_frequency" data-from="cashefree"
                                                        value="monthly"
                                                        data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                        autocomplete="off"
                                                        checked="">{{ __('Monthly Payments') }}<br>
                                                    {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                </label>
                                            @elseif($frequency == 'annual')
                                                <label class="btn btn-sm btn-primary">
                                                    <input type="hidden" name="cashefree_payment_frequency"
                                                        class="cashefree_frequency" data-from="cashefree"
                                                        value="annual"
                                                        data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                        autocomplete="off">{{ __('Annual Payments') }}<br>
                                                    {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                </label>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-10">
                                        <div class="form-group">
                                            <label for="cashefree_coupon"
                                                class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                            <input type="text" id="cashefree_coupon" name="coupon"
                                                class="form-control coupon" data-from="cashefree"
                                                placeholder="{{ __('Enter Coupon Code') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group pt-1 mt-3">
                                            <a href="#"
                                                class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                data-from="cashefree">{{ __('Apply') }}</a>
                                        </div>
                                    </div>
                                    <div class="col-12 text-right cashefree-coupon-tr" style="display: none">
                                        <b>{{ __('Coupon Discount') }}</b> : <b class="cashefree-coupon-price"></b>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="error" style="display: none;">
                                            <div class='alert-danger alert'>
                                                {{ __('Please correct the errors and try again.') }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div id="get-cashefree-inputs"></div>
                                <div class="form-group mt-3 mr-3">
                                    <div class="text-sm-right">
                                        <input type="hidden" name="plan_id" id="plan_id"
                                            value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                        <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10" type="submit"
                                            id="cashefree-get-status">
                                            <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                class="cashefree-final-price">{{ $plan->price }}</span>)</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif

                @if (isset($admin_payment_setting['is_aamarpay_enabled']) && $admin_payment_setting['is_aamarpay_enabled'] == 'on')
                    <div id="tabs-21" class="card">
                        <div class="card-header">
                            <h5 class=" h6 mb-0">{{ __('Pay Using Aamarpay') }}</h5>
                        </div>
                        <div class="card-body">

                            <form role="form" action="{{ route('pay.aamarpay.payment') }}" method="post"
                                class="require-validation" id="aamarpay-form">
                                @csrf
                                <input type="hidden" name="code"
                                    value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                <div class="row">
                                    <div class="col-12 pb-3">
                                        <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                            @if ($frequency == 'monthly')
                                                <label class="btn btn-sm btn-primary active">
                                                    <input type="hidden" name="aamarpay_payment_frequency"
                                                        class="aamarpay_frequency" data-from="aamarpay"
                                                        value="monthly"
                                                        data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                        autocomplete="off"
                                                        checked="">{{ __('Monthly Payments') }}<br>
                                                    {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                </label>
                                            @elseif($frequency == 'annual')
                                                <label class="btn btn-sm btn-primary">
                                                    <input type="hidden" name="aamarpay_payment_frequency"
                                                        class="aamarpay_frequency" data-from="aamarpay" value="annual"
                                                        data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                        autocomplete="off">{{ __('Annual Payments') }}<br>
                                                    {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                </label>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-10">
                                        <div class="form-group">
                                            <label for="aamarpay_coupon"
                                                class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                            <input type="text" id="aamarpay_coupon" name="coupon"
                                                class="form-control coupon" data-from="aamarpay"
                                                placeholder="{{ __('Enter Coupon Code') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group pt-1 mt-3">
                                            <a href="#"
                                                class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                data-from="aamarpay">{{ __('Apply') }}</a>
                                        </div>
                                    </div>
                                    <div class="col-12 text-right aamarpay-coupon-tr" style="display: none">
                                        <b>{{ __('Coupon Discount') }}</b> : <b class="aamarpay-coupon-price"></b>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="error" style="display: none;">
                                            <div class='alert-danger alert'>
                                                {{ __('Please correct the errors and try again.') }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div id="get-aamarpay-inputs"></div>
                                <div class="form-group mt-3 mr-3">
                                    <div class="text-sm-right">
                                        <input type="hidden" name="plan_id" id="plan_id"
                                            value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                        <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10" type="submit"
                                            id="aamarpay-get-status">
                                            <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                class="aamarpay-final-price">{{ $plan->price }}</span>)</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif

                @if (isset($admin_payment_setting['is_paytr_enabled']) && $admin_payment_setting['is_paytr_enabled'] == 'on')
                    <div id="tabs-22" class="card">
                        <div class="card-header">
                            <h5 class=" h6 mb-0">{{ __('Pay Using Pay TR') }}</h5>
                        </div>
                        <div class="card-body">

                            <form role="form" action="{{ route('plan.pay.with.paytr') }}" method="post"
                                class="require-validation" id="paytr-form">
                                @csrf

                                <div class="row">
                                    <div class="col-12 pb-3">
                                        <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                            @if ($frequency == 'monthly')
                                                <label class="btn btn-sm btn-primary active">
                                                    <input type="hidden" name="paytr_payment_frequency"
                                                        class="paytr_frequency" data-from="paytr"
                                                        value="monthly"
                                                        data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                        autocomplete="off"
                                                        checked="">{{ __('Monthly Payments') }}<br>
                                                    {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                </label>
                                            @elseif($frequency == 'annual')
                                                <label class="btn btn-sm btn-primary">
                                                    <input type="hidden" name="paytr_payment_frequency"
                                                        class="paytr_frequency" data-from="paytr" value="annual"
                                                        data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                        autocomplete="off">{{ __('Annual Payments') }}<br>
                                                    {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                </label>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-10">
                                        <div class="form-group">
                                            <label for="paytr_coupon"
                                                class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                            <input type="text" id="paytr_coupon" name="coupon"
                                                class="form-control coupon" data-from="paytr"
                                                placeholder="{{ __('Enter Coupon Code') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group pt-1 mt-3">
                                            <a href="#"
                                                class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                data-from="paytr">{{ __('Apply') }}</a>
                                        </div>
                                    </div>
                                    <div class="col-12 text-right paytr-coupon-tr" style="display: none">
                                        <b>{{ __('Coupon Discount') }}</b> : <b class="paytr-coupon-price"></b>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="error" style="display: none;">
                                            <div class='alert-danger alert'>
                                                {{ __('Please correct the errors and try again.') }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div id="get-paytr-inputs"></div>
                                <div class="form-group mt-3 mr-3">
                                    <div class="text-sm-right">
                                        <input type="hidden" name="plan_id" id="plan_id"
                                            value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                        <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10" type="submit"
                                            id="paytr-get-status">
                                            <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                class="paytr-final-price">{{ $plan->price }}</span>)</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif

                @if (isset($admin_payment_setting['is_yookassa_enabled']) && $admin_payment_setting['is_yookassa_enabled'] == 'on')
                <div id="tabs-23" class="card">
                    <div class="card-header">
                        <h5 class=" h6 mb-0">{{ __('Pay Using Yookassa') }}</h5>
                    </div>
                    <div class="card-body">
                        <form role="form" action="{{ route('plan.pay.with.yookassa') }}" method="post"
                            class="require-validation" id="yookassa-form">
                            @csrf
                            <div class="row">
                                <div class="col-12 pb-3">
                                    <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                        @if ($frequency == 'monthly')
                                            <label class="btn btn-sm btn-primary active">
                                                <input type="hidden" name="yookassa_payment_frequency"
                                                    class="yookassa_frequency" data-from="yookassa"
                                                    value="monthly"
                                                    data-price="{{ (isset($admin_payment_setting['currency_symbol']) ? $admin_payment_setting['currency_symbol'] : '$') . $plan->monthly_price }}"
                                                    autocomplete="off"
                                                    checked="">{{ __('Monthly Payments') }}<br>
                                                {{ (isset($admin_payment_setting['currency_symbol']) ? $admin_payment_setting['currency_symbol'] : '$') . $plan->monthly_price }}
                                            </label>
                                        @elseif($frequency == 'annual')
                                            <label class="btn btn-sm btn-primary">
                                                <input type="hidden" name="yookassa_payment_frequency"
                                                    class="yookassa_frequency" data-from="yookassa" value="annual"
                                                    data-price="{{ (isset($admin_payment_setting['currency_symbol']) ? $admin_payment_setting['currency_symbol'] : '$') . $plan->annual_price }}"
                                                    autocomplete="off">{{ __('Annual Payments') }}<br>
                                                {{ (isset($admin_payment_setting['currency_symbol']) ? $admin_payment_setting['currency_symbol'] : '$') . $plan->annual_price }}
                                            </label>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-10">
                                    <div class="form-group">
                                        <label for="yookassa_coupon"
                                            class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                        <input type="text" id="yookassa_coupon" name="coupon"
                                            class="form-control coupon" data-from="yookassa"
                                            placeholder="{{ __('Enter Coupon Code') }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group pt-1 mt-3">
                                        <a href="#"
                                            class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                            data-from="yookassa">{{ __('Apply') }}</a>
                                    </div>
                                </div>
                                <div class="col-12 text-right yookassa-coupon-tr" style="display: none">
                                    <b>{{ __('Coupon Discount') }}</b> : <b class="yookassa-coupon-price"></b>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="error" style="display: none;">
                                        <div class='alert-danger alert'>
                                            {{ __('Please correct the errors and try again.') }}</div>
                                    </div>
                                </div>
                            </div>
                            <div id="get-yookassa-inputs"></div>
                            <div class="form-group mt-3 mr-3">
                                <div class="text-sm-right">
                                    <input type="hidden" name="plan_id" id="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10" type="submit"
                                        id="yookassa-get-status">
                                        <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                            class="yookassa-final-price">{{ $plan->price }}</span>)</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                @endif

                @if (isset($admin_payment_setting['is_midtrans_enabled']) && $admin_payment_setting['is_midtrans_enabled'] == 'on')
                    <div id="tabs-22" class="card">
                        <div class="card-header">
                            <h5 class=" h6 mb-0">{{ __('Pay Using Midtrans') }}</h5>
                        </div>
                        <div class="card-body">

                            <form role="form" action="{{ route('plan.get.midtrans') }}" method="post"
                                class="require-validation" id="midtrans-form">
                                @csrf

                                <div class="row">
                                    <div class="col-12 pb-3">
                                        <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                            @if ($frequency == 'monthly')
                                                <label class="btn btn-sm btn-primary active">
                                                    <input type="hidden" name="midtrans_payment_frequency"
                                                        class="midtrans_frequency" data-from="midtrans"
                                                        value="monthly"
                                                        data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                        autocomplete="off"
                                                        checked="">{{ __('Monthly Payments') }}<br>
                                                    {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                                </label>
                                            @elseif($frequency == 'annual')
                                                <label class="btn btn-sm btn-primary">
                                                    <input type="hidden" name="midtrans_payment_frequency"
                                                        class="midtrans_frequency" data-from="midtrans" value="annual"
                                                        data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                        autocomplete="off">{{ __('Annual Payments') }}<br>
                                                    {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                                </label>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-10">
                                        <div class="form-group">
                                            <label for="midtrans_coupon"
                                                class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                            <input type="text" id="midtrans_coupon" name="coupon"
                                                class="form-control coupon" data-from="midtrans"
                                                placeholder="{{ __('Enter Coupon Code') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group pt-1 mt-3">
                                            <a href="#"
                                                class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                                data-from="midtrans">{{ __('Apply') }}</a>
                                        </div>
                                    </div>
                                    <div class="col-12 text-right midtrans-coupon-tr" style="display: none">
                                        <b>{{ __('Coupon Discount') }}</b> : <b class="midtrans-coupon-price"></b>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="error" style="display: none;">
                                            <div class='alert-danger alert'>
                                                {{ __('Please correct the errors and try again.') }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div id="get-midtrans-inputs"></div>
                                <div class="form-group mt-3 mr-3">
                                    <div class="text-sm-right">
                                        <input type="hidden" name="plan_id" id="plan_id"
                                            value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                        <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10" type="submit"
                                            id="midtrans-get-status">
                                            <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                                class="midtrans-final-price">{{ $plan->price }}</span>)</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif

                @if (isset($admin_payment_setting['is_xendit_enabled']) && $admin_payment_setting['is_xendit_enabled'] == 'on')
                <div id="tabs-22" class="card">
                    <div class="card-header">
                        <h5 class=" h6 mb-0">{{ __('Pay Using xendit') }}</h5>
                    </div>
                    <div class="card-body">

                        <form role="form" action="{{ route('plan.xendit.payment') }}" method="post"
                            class="require-validation" id="xendit-form">
                            @csrf

                            <div class="row">
                                <div class="col-12 pb-3">
                                    <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
                                        @if ($frequency == 'monthly')
                                            <label class="btn btn-sm btn-primary active">
                                                <input type="hidden" name="xendit_payment_frequency"
                                                    class="xendit_frequency" data-from="xendit"
                                                    value="monthly"
                                                    data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}"
                                                    autocomplete="off"
                                                    checked="">{{ __('Monthly Payments') }}<br>
                                                {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->monthly_price }}
                                            </label>
                                        @elseif($frequency == 'annual')
                                            <label class="btn btn-sm btn-primary">
                                                <input type="hidden" name="xendit_payment_frequency"
                                                    class="xendit_frequency" data-from="xendit" value="annual"
                                                    data-price="{{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}"
                                                    autocomplete="off">{{ __('Annual Payments') }}<br>
                                                {{ (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->annual_price }}
                                            </label>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-10">
                                    <div class="form-group">
                                        <label for="xendit_coupon"
                                            class="col-form-label text-dark">{{ __('Coupon') }}</label>
                                        <input type="text" id="xendit_coupon" name="coupon"
                                            class="form-control coupon" data-from="xendit"
                                            placeholder="{{ __('Enter Coupon Code') }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group pt-1 mt-3">
                                        <a href="#"
                                            class="btn btn-print-invoice  btn-primary m-b-2 m-r-10 mt-4 apply-coupon"
                                            data-from="xendit">{{ __('Apply') }}</a>
                                    </div>
                                </div>
                                <div class="col-12 text-right xendit-coupon-tr" style="display: none">
                                    <b>{{ __('Coupon Discount') }}</b> : <b class="xendit-coupon-price"></b>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="error" style="display: none;">
                                        <div class='alert-danger alert'>
                                            {{ __('Please correct the errors and try again.') }}</div>
                                    </div>
                                </div>
                            </div>
                            <div id="get-xendit-inputs"></div>
                            <div class="form-group mt-3 mr-3">
                                <div class="text-sm-right">
                                    <input type="hidden" name="plan_id" id="plan_id"
                                        value="{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}">
                                    <button class="btn btn-print-invoice  btn-primary m-b-10 m-r-10" type="submit"
                                        id="xendit-get-status">
                                        <i class="mdi mdi-cash-multiple mr-1"></i> {{ __('Pay Now') }} (<span
                                            class="xendit-final-price">{{ $plan->price }}</span>)</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            </div>

        </div>
        <!-- [ sample-page ] end -->
    </div>
    </div>
@endsection
@push('script')

    <script>
        var scrollSpy = new bootstrap.ScrollSpy(document.body, {
            target: '#useradd-sidenav',
            offset: 300,

        })
        $(".list-group-item").click(function() {
            $('.list-group-item').filter(function() {
                return this.href == id;
            }).parent().removeClass('text-primary');
        });
    </script>
    <script src="https://js.paystack.co/v1/inline.js"></script>
    <script src="https://api.ravepay.co/flwv3-pug/getpaidx/api/flwpbf-inline.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script src="https://js.stripe.com/v3/"></script>
    <script type="text/javascript">
        @if (isset($admin_payment_setting['is_stripe_enabled']) &&
                $admin_payment_setting['is_stripe_enabled'] == 'on' &&
                !empty($admin_payment_setting['stripe_key']) &&
                !empty($admin_payment_setting['stripe_secret']))
            var stripe = Stripe('{{ $admin_payment_setting['stripe_key'] }}');
            var elements = stripe.elements();

            // Custom styling can be passed to options when creating an Element.
            var style = {
                base: {
                    // Add your base input styles here. For example:
                    fontSize: '14px',
                    color: '#32325d',
                },
            };

            // Create an instance of the card Element.
            var card = elements.create('card', {
                style: style
            });

            // Add an instance of the card Element into the `card-element` <div>.
            card.mount('#card-element');
            // Create a token or display an error when the form is submitted.
            var form = document.getElementById('payment-form');

            form.addEventListener('submit', (event) => {
                event.preventDefault();
                stripe.createToken(card).then(function(result) {
                    if (result.error) {
                        $("#card-errors").html(result.error.message);
                        toastrs('Error', result.error.message, 'error');
                    } else {
                        // Send the token to your server.
                        stripeTokenHandler(result.token);
                    }
                });
            });

            function stripeTokenHandler(token) {
                // Insert the token ID into the form so it gets submitted to the server
                var form = document.getElementById('payment-form');
                var hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'hidden');
                hiddenInput.setAttribute('name', 'stripeToken');
                hiddenInput.setAttribute('value', token.id);
                form.appendChild(hiddenInput);
                // Submit the form
                form.submit();
            }
        @endif
    </script>
    <script>
        $(document).ready(function() {
            $('.list-group-item').on('click', function() {
                var href = $(this).attr('data-href');
                $('.tabs-card').addClass('d-none');
                $(href).removeClass('d-none');
                $('#tabs .list-group-item').removeClass('text-primary');
                $(this).addClass('text-primary');
            });

            $('.payment_frequency:first').trigger('change');
        });

        $(document).on('change', '.payment_frequency', function(e) {
            var price = $(this).attr('data-price');
            var where = $(this).attr('data-from');
            $('.' + where + '-final-price').text(price);

            if ($('#' + where + '_coupon').val() != null && $('#' + where + '_coupon').val() != '') {
                applyCoupon($('#' + where + '_coupon').val(), where);
            }
        });

        $(document).on('click', '.apply-coupon', function(e) {
            e.preventDefault();
            var where = $(this).attr('data-from');
            applyCoupon($('#' + where + '_coupon').val(), where);
        })

        function applyCoupon(coupon_code, where) {

            if (coupon_code != null && coupon_code != '') {

                $.ajax({
                    url: '{{ route('apply.coupon') }}',
                    datType: 'json',
                    data: {
                        plan_id: '{{ $plan->id }}',
                        coupon: coupon_code,
                        frequency: "{{ $frequency }}"
                    },
                    success: function(data) {
                        if (data.is_success) {
                            $('.' + where + '-coupon-tr').show().find('.' + where + '-coupon-price').text(data
                                .discount_price);
                            $('.' + where + '-final-price').text(data.final_price);
                            show_toastr('Success', data.message, 'success');
                        } else {
                            $('.' + where + '-coupon-tr').hide().find('.' + where + '-coupon-price').text('');
                            $('.' + where + '-final-price').text(data.final_price);
                            show_toastr('Error', data.message, 'error');
                        }
                        get_payfast_status(data.price, coupon_code);
                    }
                })
            } else {
                show_toastr('Error', '{{ __('Invalid Coupon Code.') }}', 'error');
                $('.' + where + '-coupon-tr').hide().find('.' + where + '-coupon-price').text('');
                var price = $('input[name="' + where + '_payment_frequency"]:checked').attr('data-price');
                $('.' + where + '-final-price').text(price);
            }
        }


        //    Paystack Payment
    </script>
    @if (
        !empty($admin_payment_setting['is_paystack_enabled']) &&
            isset($admin_payment_setting['is_paystack_enabled']) &&
            $admin_payment_setting['is_paystack_enabled'] == 'on')
        <script>
            $(document).on("click", "#pay_with_paystack", function() {

                $('#paystack-payment-form').ajaxForm(function(res) {
                    if (res.flag == 1) {
                        var coupon_id = res.coupon;

                        var paystack_callback = "{{ url('/plan/paystack') }}";
                        var order_id = '{{ time() }}';
                        var handler = PaystackPop.setup({
                            key: '{{ $admin_payment_setting['paystack_public_key'] }}',
                            email: res.email,
                            amount: res.total_price * 100,
                            currency: res.currency,
                            ref: 'pay_ref_id' + Math.floor((Math.random() * 1000000000) +
                                1
                            ), // generates a pseudo-unique reference. Please replace with a reference you generated. Or remove the line entirely so our API will generate one for you
                            metadata: {
                                custom_fields: [{
                                    display_name: "Email",
                                    variable_name: "email",
                                    value: res.email,
                                }]
                            },

                            callback: function(response) {
                                console.log(response.reference, order_id);
                                window.location.href = paystack_callback + '/' + response
                                    .reference + '/' + '{{ encrypt($plan->id) }}' +
                                    '?coupon_id=' + coupon_id + '&payment_frequency=' + res
                                    .payment_frequency
                            },
                            onClose: function() {
                                alert('window closed');
                            }
                        });
                        handler.openIframe();
                    } else if (res.flag == 2) {

                    } else {
                        show_toastr('Error', data.message, 'msg');
                    }

                }).submit();
            });
        </script>
    @endif

    @if (
        !empty($admin_payment_setting['is_flutterwave_enabled']) &&
            isset($admin_payment_setting['is_flutterwave_enabled']) &&
            $admin_payment_setting['is_flutterwave_enabled'] == 'on')
        <script>
            //    Flaterwave Payment
            $(document).on("click", "#pay_with_flaterwave", function() {
                $('#flaterwave-payment-form').ajaxForm(function(res) {
                    if (res.flag == 1) {
                        var coupon_id = res.coupon;
                        var API_publicKey = '';
                        if ("{{ isset($admin_payment_setting['flutterwave_public_key']) }}") {
                            API_publicKey = "{{ $admin_payment_setting['flutterwave_public_key'] }}";
                        }
                        var nowTim = "{{ date('d-m-Y-h-i-a') }}";
                        var flutter_callback = "{{ url('/plan/flaterwave') }}";
                        var x = getpaidSetup({
                            PBFPubKey: API_publicKey,
                            customer_email: '{{ Auth::user()->email }}',
                            amount: res.total_price,
                            currency: '{{ env('CURRENCY') }}',
                            txref: nowTim + '__' + Math.floor((Math.random() * 1000000000)) +
                                'fluttpay_online-' +
                                {{ date('Y-m-d') }},
                            meta: [{
                                metaname: "payment_id",
                                metavalue: "id"
                            }],
                            onclose: function() {},
                            callback: function(response) {
                                var txref = response.tx.txRef;
                                if (
                                    response.tx.chargeResponseCode == "00" ||
                                    response.tx.chargeResponseCode == "0"
                                ) {
                                    window.location.href = flutter_callback + '/' + txref + '/' +
                                        '{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}?coupon_id=' +
                                        coupon_id + '&payment_frequency=' + res.payment_frequency;
                                } else {
                                    // redirect to a failure page.
                                }
                                x.close(); // use this to close the modal immediately after payment.
                            }
                        });
                    } else if (res.flag == 2) {

                    } else {
                        show_toastr('Error', data.message, 'msg');
                    }

                }).submit();
            });
        </script>
    @endif

    @if (
        !empty($admin_payment_setting['is_razorpay_enabled']) &&
            isset($admin_payment_setting['is_razorpay_enabled']) &&
            $admin_payment_setting['is_razorpay_enabled'] == 'on')
        <script>
            // Razorpay Payment
            $(document).on("click", "#pay_with_razorpay", function() {
                $('#razorpay-payment-form').ajaxForm(function(res) {
                    if (res.flag == 1) {

                        var razorPay_callback = '{{ url('/plan/razorpay') }}';
                        var totalAmount = res.total_price * 100;
                        var coupon_id = res.coupon;
                        var API_publicKey = '';
                        if ("{{ isset($admin_payment_setting['razorpay_public_key']) }}") {
                            API_publicKey = "{{ $admin_payment_setting['razorpay_public_key'] }}";
                        }
                        var options = {
                            "key": API_publicKey, // your Razorpay Key Id
                            "amount": totalAmount,
                            "name": 'Plan',
                            "currency": '{{ env('CURRENCY') }}',
                            "description": "",
                            "handler": function(response) {
                                window.location.href = razorPay_callback + '/' + response
                                    .razorpay_payment_id + '/' +
                                    '{{ \Illuminate\Support\Facades\Crypt::encrypt($plan->id) }}?coupon_id=' +
                                    coupon_id + '&payment_frequency=' + res.payment_frequency;
                            },
                            "theme": {
                                "color": "#528FF0"
                            }
                        };
                        var rzp1 = new Razorpay(options);
                        rzp1.open();
                    } else if (res.flag == 2) {

                    } else {
                        show_toastr('Error', data.message, 'msg');
                    }

                }).submit();
            });
        </script>
    @endif


    @if (
        !empty($admin_payment_setting['is_payfast_enabled']) &&
            isset($admin_payment_setting['is_payfast_enabled']) &&
            $admin_payment_setting['is_payfast_enabled'] == 'on')
        {{-- @if (!empty($admin_payment_setting['is_payfast_enabled'] == 'on' && !empty($admin_payment_setting['payfast_merchant_id']) && !empty($admin_payment_setting['payfast_merchant_key']))) --}}
        <script>
            // Payfast Payment
            $(document).ready(function() {
                get_payfast_status(amount = 0, coupon = null);
            })

            function get_payfast_status(amount, coupon) {
                var frequency = "{{ $frequency }}";
                var plan_id = '{{ $plan->id }}';

                $.ajax({
                    url: '{{ route('payfast.payment') }}',
                    method: 'POST',
                    data: {
                        'plan_id': plan_id,
                        'coupon_amount': amount,
                        'coupon_code': coupon,
                        'frequency': frequency

                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        if (data.success == true) {
                            $('#get-payfast-inputs').append(data.inputs);

                        } else {
                            show_toastr('Error', data.inputs, 'error')
                        }
                    }
                });
            }
        </script>
    @endif

@endpush

