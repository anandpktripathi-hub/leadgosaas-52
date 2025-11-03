@extends('layouts.admin')

@section('title')
    {{__('Orders')}}
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">{{__('Orders')}}</li>
@endsection


@section('content')

    <div class="row">
        <div class="col-xl-12">
            <div class="card table-card">
                <div class="card-header card-body table-border-style">
                    <div class="table-responsive">
                        <table class="table pc-dt-simple">
                            <thead>
                                <tr>
                                    <th>{{__('Order Id')}}</th>
                                    <th>{{__('Name')}}</th>
                                    <th>{{__('Plan Name')}}</th>
                                    <th>{{__('Price')}}</th>
                                    <th>{{__('Status')}}</th>
                                    <th>{{__('Payment Type')}}</th>
                                    <th>{{__('Date')}}</th>
                                    <th>{{__('Coupon')}}</th>
                                    <th>{{__('Invoice')}}</th>
                                    @if (\Auth::user()->type == 'Super Admin')
                                    <th>{{__('Action')}}</th>
                                    @endif

                                </tr>
                            </thead>
                            <tbody>
                               @foreach($orders as $order)
                                <tr>
                                    <td>{{$order->order_id}}</td>
                                    <td>{{$order->user_name}}</td>
                                    <td>{{$order->plan_name}}</td>
                                    <td>$ {{number_format($order->price)}}</td>
                                    <td>
                                        @if($order->payment_status == 'succeeded')
                                            <span class="badge rounded p-2 px-3 btn-status bg-success">{{ucfirst($order->payment_status)}}</span>
                                        @elseif($order->payment_status == 'Success')
                                            <span class="badge rounded p-2 px-3 btn-status bg-success">{{ucfirst($order->payment_status)}}</span>
                                        @elseif($order->payment_status == 'success')
                                            <span class="badge rounded p-2 px-3 btn-status bg-success">{{ucfirst($order->payment_status)}}</span>
                                        @elseif($order->payment_status == 'Pending')
                                            <span class="badge rounded p-2 px-3 btn-status bg-warning">{{ucfirst($order->payment_status)}}</span>
                                        @else
                                            <span class="badge rounded p-2 px-3 btn-status bg-danger">{{ucfirst($order->payment_status)}}</span>
                                        @endif
                                    </td>
                                    <td>{{$order->payment_type}}</td>
                                    <td>{{$order->created_at->format('d M Y')}}</td>
                                    <td>{{!empty($order->use_coupon)?$order->use_coupon->coupon_detail->name:'-'}}</td>
                                    <td class="Id">
                                        @if(empty($order->receipt))
                                            <p>-</p>
                                        @elseif($order->receipt =='free coupon')
                                            <p>{{__('Used 100 % discount coupon code.')}}</p>
                                        @else
                                            <a href="{{$order->receipt}}" class="btn  btn-outline-primary" target="_blank"><i class="fas fa-file-invoice"></i> {{__('Invoice')}}</a>
                                        @endif
                                    </td>
                                    <td>
                                    @if (\Auth::user()->type == 'Super Admin')
                                    @if ($order->payment_status == 'Pending')
                                    <div class="action-btn bg-warning ms-2">
                                        <a href="#" data-size="lg" data-url="{{ route('order.show',$order->id) }}" data-ajax-popup="true" data-title="{{__('Payment Status')}}" class="mx-3 btn btn-sm d-inline-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="top" title="{{__('Approve')}}" ><i class="ti ti-caret-right text-white"></i></a>
                                    </div>
                                    @endif
                                        <div class="action-btn bg-danger ms-2">
                                        {!! Form::open(['method' => 'DELETE', 'route' => ['order.destroy', $order->id]]) !!}
                                            <a href="#!" class="mx-3 btn btn-sm d-inline-flex align-items-center show_confirm" data-bs-toggle="tooltip" data-bs-placement="top" title="{{__('Delete Order')}}">
                                               <span class="text-white"> <i class="ti ti-trash"></i></span></a>
                                            </a>
                                        {!! Form::close() !!}
                                    </div>
                                    @endif

                                </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
