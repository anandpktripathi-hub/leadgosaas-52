{{ Form::model($order, array('route' => array('order.approval', $order->id,$frequency), 'method' => 'get')) }}
<div class="modal-body">
    <div class="row">
        <div class="col-md-6 form-group">
            <label class="form-label" for="order_id"
                class="form-label">{{ __('Order Id') }}</label><br>
        </div>
        <div class="col-md-6 form-group">
            {!! $order->order_id !!}
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 form-group">
            <label class="form-label" for="plan_name"
                class="form-label">{{ __('Plan Name') }}</label><br>
        </div>
        <div class="col-md-6 form-group">
            {!! $order->plan_name !!}
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 form-group">
            <label class="form-label" for="price"
                class="form-label">{{ __('Price') }}</label><br>
        </div>
        <div class="col-md-6 form-group">
            {!! $order->price !!}
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 form-group">
            <label class="form-label" for="payment_type"
                class="form-label">{{ __('Payment Type') }}</label><br>
        </div>
        <div class="col-md-6 form-group">
            {!! $order->payment_type !!}
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 form-group">
            <label class="form-label" for="payment_status"
                class="form-label">{{ __('Payment Status') }}</label><br>
        </div>
        <div class="col-md-6 form-group">
            {!! $order->payment_status !!}
        </div>
    </div>
        <div class="row">
            <div class="col-md-6 form-group">
                <label class="form-label" for="bank_details"
                    class="form-label">{{ __('Bank Details : ') }}</label><br>
            </div>
            <div class="col-md-6 form-group">
                {!! $admin_payment_setting['bank_details'] !!}
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 form-group">
                <label class="form-label" for="receipt"
                    class="form-label">{{ __('Receipt') }}</label><br>
            </div>
            <div class="col-md-6 form-group">
                <a class="btn btn-primary" href="{{  $order->receipt }}" download="">
                    <i class="ti ti-download text-white" data-bs-toggle="tooltip" data-bs-original-title="{{ __('Download') }}"></i>
                </a>
                {{-- {!! $order->receipt !!} --}}
            </div>
        </div>
</div>
<div class="modal-footer">
    {{ Form::hidden('payment_approval',null,['class' => 'payment_approval']) }}
    <button type="submit" class="btn  btn-primary approvepayment_request_button">{{__('Approval')}}</button>
    <button type="submit" value="reject" class="btn  btn-danger denypayment_request_button" data-bs-dismiss="modal">{{__('Reject')}}</button>

</div>
{{-- <div class="modal-footer">
    {{ Form::hidden('payment_approval',null,['class' => 'payment_approval']) }}
    <button type="button" class="btn  btn-light" data-bs-dismiss="modal">{{ __('Close') }}</button>
    <input type="submit" class="btn btn-danger denypayment_request_button" value="{{ __('Deny') }}">
    <input type="submit" class="btn btn-primary approvepayment_request_button" value="{{ __('Approve') }}">
</div> --}}


{{ Form::close() }}

