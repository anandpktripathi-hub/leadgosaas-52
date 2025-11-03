@extends('layouts.admin')
@section('page-title')
    {{__('User')}}
@endsection
@section('title')
    {{__('Plan Request')}}
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{__('Plan Request')}}</li>
@endsection


@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table pc-dt-simple">
                            <thead>
                                <tr>
                                    <th>{{__('User Name')}}</th>
                                    <th>{{__('Plan Name')}}</th>
                                    <th>{{__('Max User')}}</th>
                                    <th>{{__('Max Client')}}</th>
                                    <th>{{__('Max Deals')}}</th>
                                    <th>{{__('Duration')}}</th>
                                    <th>{{__('Plan Request Date')}}</th>
                                    <th width="150px">{{__('Action')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($plan_requests->count() > 0)
                                    @foreach($plan_requests as $prequest)
                                    {{-- @dd($prequest->user->plan->name) --}}
                                        <tr>
                                            <td>
                                                <div class="font-style font-weight-bold">{{ $prequest->user->name }}</div>
                                            </td>
                                            <td>
                                                <div class="font-style font-weight-bold">{{ $prequest->plan->name }}</div>
                                            </td>
                                            <td>
                                                <div class="font-weight-bold">{{ $prequest->plan->max_users }}</div>

                                            </td>
                                            <td>
                                                <div class="font-weight-bold">{{ $prequest->plan->max_clients }}</div>

                                            </td>
                                            <td>
                                                <div class="font-weight-bold">{{ $prequest->plan->max_deals }}</div>

                                            </td>
                                            <td>
                                                <div class="font-style font-weight-bold">{{ ($prequest->duration == 'monthly') ? __('One Month') : __('One Year') }}</div>
                                            </td>
                                            <td>{{ \App\Models\Utility::getDateFormated($prequest->created_at,true) }}</td>
                                            <td>
                                                <div>
                                                    <a href="{{route('response.request',[$prequest->id,1])}}" class="action-btn bg-success ms-2">
                                                        <i class="ti ti-check"></i>
                                                    </a>
                                                    <a href="{{route('response.request',[$prequest->id,0])}}" class="action-btn bg-danger ms-2">
                                                        <i class="ti ti-x"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <th scope="col" colspan="8"><h6 class="text-center">{{__('No Manually Plan Request Found.')}}</h6></th>
                                    </tr>
                                @endif
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
