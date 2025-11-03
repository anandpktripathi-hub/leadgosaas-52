
    <form class="pl-3 pr-3" method="post" enctype="multipart/form-data" action="{{ route('plans.update',$plan->id) }}">
        @csrf
        @method('put')
<div class="modal-body">
    <div class="row">
        <div class="text-end">
            <a href="#" data-size="lg" class="btn btn-sm btn-primary btn-icon" data-ajax-popup-over="true" data-url="{{ route('generate',['plan']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate') }}" data-title="{{ __('Generate Plan Name & Description') }}">
                <i class="fas fa-robot"></i>{{ __(' Generate with AI') }}
            </a>
        </div>
            <div class="col-6 form-group">
                <label for="name" class="col-form-label">{{ __('Name') }} *</label>
                <input type="text" class="form-control" id="name" name="name" value="{{$plan->name}}" required/>
            </div>
            <div class="col-6 form-group">
                <label for="trial_days" class="col-form-label">{{ __('Trial Days') }} *</label>
                <input type="number" min="0" class="form-control mb-1" id="trial_days" name="trial_days" value="{{ $plan->trial_days }}" required/>
                {{-- <span class="text-xs">{{__('Note: "-1" for unlimited')}}</span> --}}
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="monthly_price" class="col-form-label">{{ __('Monthly Price') }} *</label>
                    <div class="input-group col-md-12">
                        <div class="input-group-text">{{ (env('CURRENCY_SYMBOL')) ? env('CURRENCY_SYMBOL') : '$' }}</div>
                        <input type="number" min="0" class="form-control" id="monthly_price" name="monthly_price" value="{{ $plan->monthly_price }}" required/>
                    </div>
                </div>
            </div>
            <div class="col-6 form-group">
                <label for="annual_price" class="col-form-label">{{ __('Annual Price') }} *</label>
                <div class="input-group col-md-12">
                    <div class="input-group-text">{{ (env('CURRENCY_SYMBOL')) ? env('CURRENCY_SYMBOL') : '$' }}</div>
                    <input type="number" min="0" class="form-control" id="annual_price" name="annual_price" value="{{ $plan->annual_price }}" required/>
                </div>
            </div>
            <div class="col-6 form-group">
                <label for="max_users" class="col-form-label">{{ __('Maximum Users') }} *</label>
                <input type="number" class="form-control mb-1" id="max_users" name="max_users" value="{{ $plan->max_users }}" required/>
                <span class="text-xs">{{__('Note: "-1" for unlimited')}}</span>
            </div>
            <div class="col-6 form-group">
                <label for="max_clients" class="col-form-label">{{ __('Maximum Clients') }} *</label>
                <input type="number" class="form-control mb-1" id="max_clients" name="max_clients" value="{{ $plan->max_clients }}" required/>
                <span class="text-xs">{{__('Note: "-1" for unlimited')}}</span>
            </div>
            <div class="col-6 form-group">
                <label for="max_projects" class="col-form-label">{{ __('Maximum Deals') }} *</label>
                <input type="number" class="form-control mb-1" id="max_deals" name="max_deals" value="{{ $plan->max_deals }}" required/>
                <span class="text-xs">{{__('Note: "-1" for unlimited')}}</span>
            </div>
            @if($plan->id != 1)
            <div class="col-6 form-group">
                <label for="company_storage" class="col-form-label">{{ __('Storage Limit') }} *</label>
                <input type="number" class="form-control mb-1" id="company_storage" name="company_storage" value="{{ $plan->company_storage }}" required/>
                <span class="text-xs">{{__('Note: "1" for 1 MB')}}</span>
            </div>
            @endif
            <div class="col-6 form-group">
                <label for="" class="col-form-label">{{ __('Enable') }}</label>
                <div class="form-check custom-switch">
                    <input type="checkbox" class="form-check-input" name="status" id="status" {{ ($plan->status == 1) ? 'checked' : '' }}>
                    <label class="form-check-labe" for="status"></label>
                </div>
            </div>
            @if($plan->id != 1)
            <div class="col-6">
                <div class="custom-control form-switch pt-2">
                    <input type="checkbox" class="form-check-input" name="enable_chatgpt" id="enable_chatgpt"
                    {{ isset($plan['enable_chatgpt']) && $plan['enable_chatgpt'] == 'on' ? 'checked' : '' }}>
                <label class="custom-control-label form-check-label"
                    for="enable_chatgpt">{{ __('Enable Chatgpt') }}</label>
                </div>
            </div>
            @endif
            <div class="col-12 form-group">
                <label for="description" class="col-form-label">{{ __('Description') }}</label>
                <textarea class="form-control" id="description" name="description"></textarea>
            </div>
        </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn  btn-light" data-bs-dismiss="modal">{{__('Close')}}</button>
    <button type="submit" class="btn  btn-primary">{{__('Update')}}</button>
</div>

</form>

