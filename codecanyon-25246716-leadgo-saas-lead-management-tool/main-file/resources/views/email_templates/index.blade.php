@extends('layouts.admin')
@section('title')
    {{ __('Email Templates') }}
@endsection

@push('head')
    <link rel="stylesheet" href="{{ asset('custom/libs/summernote/summernote-bs4.css') }}">
@endpush

@push('script')
    <script src="{{ asset('custom/libs/summernote/summernote-bs4.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 200,
            });
        });
    </script>
@endpush

@section('breadcrumb')

    @if (\Auth::user()->type == 'Super Admin')
        <li class="breadcrumb-item active" aria-current="page">{{ __('Email Templates') }}</li>
        <li class="breadcrumb-item active" aria-current="page">{{ $emailTemplate->name }}</li>
    @else
        <li class="breadcrumb-item active" aria-current="page">{{ __('Setup') }}</li>
        <li class="breadcrumb-item active" aria-current="page">{{ __('Email Templates') }}</li>
    @endif
@endsection
@php
    $lang = isset($users->lang) ? $users->lang : 'en';
    if ($lang == null) {
        $lang = 'en';
    }
    $LangName = App\Models\languages::where('code', $currEmailTempLang->lang)->first();

@endphp
@section('action-button')
    @if (\Auth::user()->type == 'Super Admin')
        <div class="text-end mb-3">
            <div class="d-flex justify-content-end flex-wrap drp-languages">
                <ul class="list-unstyled mb-0 m-2">
                    <li class="dropdown dash-h-item drp-language" style="list-style-type: none;">
                        <a class="dash-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                            role="button" aria-haspopup="false" aria-expanded="false">
                            <span class="drp-text hide-mob text-primary">{{ ucfirst($LangName->fullName) }}</span>
                            <i class="ti ti-chevron-down drp-arrow nocolor"></i>
                        </a>
                        <div class="dropdown-menu dash-h-dropdown dropdown-menu-end">
                            @foreach (Utility::languages() as $code => $lang)
                                <a href="{{ route('manageemail.lang', [$emailTemplate->id, $code]) }}"
                                    class="dropdown-item {{ $currEmailTempLang->lang == $lang ? 'text-primary' : '' }}">
                                    <span>{{ ucfirst($lang) }}</span>
                                </a>
                            @endforeach

                        </div>
                    </li>
                </ul>
                <ul class="list-unstyled mb-0 m-2">
                    <li class="dropdown dash-h-item drp-language" style="list-style-type: none;">
                        <a class="dash-head-link dropdown-toggle arrow-none" data-bs-toggle="dropdown" href="#"
                            role="button" aria-haspopup="false" aria-expanded="false">
                            <span class="drp-text hide-mob text-primary">{{ __('Template: ') }}
                                {{ $emailTemplate->name }}</span>
                            <i class="ti ti-chevron-down drp-arrow nocolor"></i>
                        </a>
                        <div class="dropdown-menu dash-h-dropdown dropdown-menu-end">
                            @foreach ($EmailTemplates as $EmailTemplate)
                                <a href="{{ route('manageemail.lang', [$EmailTemplate->id, Request::segment(3) ? Request::segment(3) : \Cookie::get('LANGUAGE')]) }}"
                                    class="dropdown-item">
                                    <span>{{ $EmailTemplate->name }}</span>
                                </a>
                            @endforeach

                        </div>
                    </li>
                </ul>
                <a href="#" data-size="lg" class="btn btn-invoice btn-primary btn-icon" data-ajax-popup-over="true"
                    data-url="{{ route('generate', ['email template']) }}" data-bs-toggle="tooltip" data-bs-placement="top"
                    title="{{ __('Generate') }}" style="margin-top: 7px;" data-title="{{ __('Generate Email Content') }}">
                    <i class="fas fa-robot"></i>{{ __(' Generate with AI') }}
                </a>
            </div>
        </div>
    @endif
@endsection


@section('content')
    @if (\Auth::user()->type == 'Super Admin')
        <div class="row">

            <div class="col-12">
                <div class="row">

                </div>
                <div class="card">
                    <div class="card-body">

                        <div class="language-wrap">
                            <div class="row">
                                <h6>{{ __('Place Holders') }}</h6>
                                <div class="col-lg-12 col-md-9 col-sm-12 language-form-wrap">

                                    <div class="card">
                                        <div class="card-header card-body">
                                            <div class="row text-xs">
                                                @if ($emailTemplate->name == 'Assign Deal' || $emailTemplate->name == 'Move Deal')
                                                    <div class="row">
                                                        {{-- <h6 class="font-weight-bold">{{__('Deal')}}</h6> --}}
                                                        <p class="col-4">{{ __('Deal Name') }} : <span
                                                                class="pull-right text-primary">{deal_name}</span></p>
                                                        <p class="col-4">{{ __('Deal Pipeline') }} : <span
                                                                class="pull-right text-primary">{deal_pipeline}</span></p>
                                                        <p class="col-4">{{ __('Deal Stage') }} : <span
                                                                class="pull-right text-primary">{deal_stage}</span></p>
                                                        <p class="col-4">{{ __('Deal Status') }} : <span
                                                                class="pull-right text-primary">{deal_status}</span></p>
                                                        <p class="col-4">{{ __('Deal Price') }} : <span
                                                                class="pull-right text-primary">{deal_price}</span></p>
                                                        <p class="col-4">{{ __('Deal Old Stage') }} : <span
                                                                class="pull-right text-primary">{deal_old_stage}</span></p>
                                                        <p class="col-4">{{ __('Deal New Stage') }} : <span
                                                                class="pull-right text-primary">{deal_new_stage}</span></p>
                                                    </div>
                                                @endif

                                                @if ($emailTemplate->name == 'Create Task')
                                                    <div class="row">
                                                        {{-- <h6 class="font-weight-bold">{{__('Task')}}</h6> --}}
                                                        <p class="col-4">{{ __('Task Name') }} : <span
                                                                class="pull-right text-primary">{task_name}</span></p>
                                                        <p class="col-4">{{ __('Task Priority') }} : <span
                                                                class="pull-right text-primary">{task_priority}</span></p>
                                                        <p class="col-4">{{ __('Task Status') }} : <span
                                                                class="pull-right text-primary">{task_status}</span></p>
                                                    </div>
                                                @endif
                                                @if ($emailTemplate->name == 'Assign Lead' || $emailTemplate->name == 'Move Lead')
                                                    <div class="row">
                                                        {{-- <h6 class="font-weight-bold">{{__('Lead')}}</h6> --}}
                                                        <p class="col-4">{{ __('Lead Name') }} : <span
                                                                class="pull-right text-primary">{lead_name}</span></p>
                                                        <p class="col-4">{{ __('Lead Email') }} : <span
                                                                class="pull-right text-primary">{lead_email}</span></p>
                                                        <p class="col-4">{{ __('Lead Pipeline') }} : <span
                                                                class="pull-right text-primary">{lead_pipeline}</span></p>
                                                        <p class="col-4">{{ __('Lead Stage') }} : <span
                                                                class="pull-right text-primary">{lead_stage}</span></p>
                                                        <p class="col-4">{{ __('Lead Old Stage') }} : <span
                                                                class="pull-right text-primary">{lead_old_stage}</span></p>
                                                        <p class="col-4">{{ __('Lead New Stage') }} : <span
                                                                class="pull-right text-primary">{lead_new_stage}</span></p>
                                                    </div>
                                                @endif
                                                @if ($emailTemplate->name == 'Assign Estimation')
                                                    <div class="row">
                                                        {{-- <h6 class="font-weight-bold">{{__('Estimation')}}</h6> --}}
                                                        <p class="col-4">{{ __('Estimation Id') }} : <span
                                                                class="pull-right text-primary">{estimation_name}</span></p>
                                                        <p class="col-4">{{ __('Estimation Client') }} : <span
                                                                class="pull-right text-primary">{estimation_client}</span>
                                                        </p>
                                                        <p class="col-4">{{ __('Estimation Status') }} : <span
                                                                class="pull-right text-primary">{estimation_status}</span>
                                                        </p>
                                                    </div>
                                                @endif
                                                @if ($emailTemplate->name == 'Contract')
                                                    <div class="row">
                                                        {{-- <h6 class="font-weight-bold">{{__('Contract')}}</h6> --}}
                                                        <p class="col-4">{{ __('Contract Subject') }} : <span
                                                                class="pull-right text-primary">{contract_subject}</span>
                                                        </p>
                                                        <p class="col-4">{{ __('Contract Client') }} : <span
                                                                class="pull-right text-primary">{contract_client}</span>
                                                        </p>
                                                        <p class="col-4">{{ __('Contract Start Date') }} : <span
                                                                class="pull-right text-primary">{contract_start_date}</span>
                                                        </p>
                                                        <p class="col-4">{{ __('Contract End Date') }} : <span
                                                                class="pull-right text-primary">{contract_end_date}</span>
                                                        </p>
                                                    </div>
                                                @endif
                                                <div class="row">
                                                    {{-- <h6 class="font-weight-bold">{{__('Other')}}</h6> --}}
                                                    <p class="col-4">{{ __('App Name') }} : <span
                                                            class="pull-right text-primary">{app_name}</span></p>
                                                    <p class="col-4">{{ __('Company Name') }} : <span
                                                            class="pull-right text-primary">{company_name}</span></p>
                                                    <p class="col-4">{{ __('App Url') }} : <span
                                                            class="pull-right text-primary">{app_url}</span></p>
                                                    <p class="col-4">{{ __('Email') }} : <span
                                                            class="pull-right text-primary">{email}</span></p>
                                                    <p class="col-4">{{ __('Password') }} : <span
                                                            class="pull-right text-primary">{password}</span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-9 col-sm-12 language-form-wrap">
                                    {{ Form::model($currEmailTempLang, ['route' => ['email_template.update', $currEmailTempLang->parent_id], 'method' => 'PUT']) }}
                                    <div class="row">
                                        <div class="form-group col-12">
                                            {{ Form::label('subject', __('Subject'), ['class' => 'form-control-label text-dark']) }}
                                            {{ Form::text('subject', null, ['class' => 'form-control font-style', 'required' => 'required']) }}
                                        </div>

                                        <div class="form-group col-md-6">
                                            {{ Form::label('name', __('Name'), ['class' => 'form-control-label text-dark']) }}
                                            {{ Form::text('name', $emailTemplate->name, ['class' => 'form-control font-style', 'disabled' => 'disabled']) }}
                                        </div>
                                        <div class="form-group col-md-6">
                                            {{ Form::label('from', __('From'), ['class' => 'form-control-label text-dark']) }}
                                            {{ Form::text('from', $emailTemplate->from, ['class' => 'form-control font-style', 'required' => 'required']) }}
                                        </div>
                                        <div class="form-group col-12">
                                            {{ Form::label('content', __('Email Message'), ['class' => 'form-control-label text-dark']) }}
                                            {{ Form::textarea('content', $currEmailTempLang->content, ['class' => 'summernote', 'required' => 'required']) }}

                                        </div>

                                        @can('Edit Email Template Lang')
                                            <div class="col-md-12 text-end">
                                                {{ Form::hidden('lang', null) }}
                                                <input type="submit" value="{{ __('Save') }}"
                                                    class="btn btn-print-invoice  btn-primary">
                                            </div>
                                        @endcan
                                    </div>
                                    {{ Form::close() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @elseif(\Auth::user()->type == 'Owner')
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header card-body table-border-style">
                        <div class="">
                            <table class="table mb-0 pc-dt-simple">
                                <thead>
                                    <tr>
                                        <th width="92%"> {{ __('Name') }}</th>
                                        @if (\Auth::user()->type == 'Super Admin')
                                            <th> {{ __('Action') }}</th>
                                        @elseif(\Auth::user()->type == 'Owner')
                                            <th> {{ __('On/Off') }}</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($EmailTemplates as $EmailTemplate)
                                        <tr>
                                            <td>{{ $EmailTemplate->name }}</td>
                                            <td class="">

                                                @can('On-Off Email Template')
                                                    <div class="form-check form-switch form-switch-right mb-2">
                                                        <label class="form-check-label">
                                                            <input type="checkbox"
                                                                class="form-check-input email-template-checkbox"
                                                                id="email_tempalte_{{ $EmailTemplate->template->id }}"
                                                                @if ($EmailTemplate->template->is_active == 1) checked="checked" @endcan type="checkbox" value="{{ $EmailTemplate->template->is_active }}" data-url="{{ route('status.email.language', [$EmailTemplate->template->id]) }}"/>
                                                        <span class="slider1 round"></span>
                                                    </label>
                                                </div>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div> @endif
                                                                @push('script') <script type="text/javascript">
                                                                    @can('On-Off Email Template')
                                                                        $(document).on("click", ".email-template-checkbox", function() {
                                                                            var chbox = $(this);
                                                                            $.ajax({
                                                                                url: chbox.attr('data-url'),
                                                                                data: {
                                                                                    _token: $('meta[name="csrf-token"]').attr('content'),
                                                                                    status: chbox.val()
                                                                                },
                                                                                type: 'PUT',
                                                                                success: function(response) {
                                                                                    if (response.is_success) {
                                                                                        show_toastr('Success', response.success, 'success');
                                                                                        if (chbox.val() == 1) {
                                                                                            $('#' + chbox.attr('id')).val(0);
                                                                                        } else {
                                                                                            $('#' + chbox.attr('id')).val(1);
                                                                                        }
                                                                                    } else {
                                                                                        show_toastr('Error', response.error, 'error');
                                                                                    }
                                                                                },
                                                                                error: function(response) {
                                                                                    response = response.responseJSON;
                                                                                    if (response.is_success) {
                                                                                        show_toastr('Error', response.error, 'error');
                                                                                    } else {
                                                                                        show_toastr('Error', response, 'error');
                                                                                    }
                                                                                }
                                                                            })
                                                                        });
                                                                    @endcan
                                                                </script>
                                                            @endpush
                                                        @endsection
