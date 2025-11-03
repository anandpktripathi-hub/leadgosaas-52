
<form class="pl-3 pr-3" method="post" enctype="multipart/form-data" action="{{ route('plans.store') }}">
    @csrf
<div class="modal-body">
    <div class="row">
        <div class="text-end">
            <a href="#" data-size="lg" class="btn btn-sm btn-primary btn-icon" data-ajax-popup-over="true" data-url="{{ route('generate',['plan']) }}" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('Generate') }}" data-title="{{ __('Generate Plan Name & Description') }}">
                <i class="fas fa-robot"></i>{{ __(' Generate with AI') }}
            </a>
        </div>
            <div class="col-6 form-group">
                <label for="name" class="col-form-label">{{ __('Name') }} *</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Enter Plan Name" required/>
            </div>
            <div class="col-6 form-group">
                <label for="trial_days" class="col-form-label">{{ __('Trial Days') }} *</label>
                <input type="text" class="form-control mb-1" id="trial_days" name="trial_days" required/>
                {{-- <span class="text-xs">{{__('Note: "0" for lifetime')}}</span> --}}
            </div>
            <div class="col-6 form-group">
                <label for="monthly_price" class="col-form-label">{{ __('Monthly Price') }} *</label>
                <div class="input-group col-md-12">
                    <div class="input-group-text">{{ (env('CURRENCY_SYMBOL')) ? env('CURRENCY_SYMBOL') : '$' }}</div>
                    <input class="form-control" required="required" min="0" name="monthly_price" type="number" id="monthly_price">
                </div>
            </div>
            <div class="col-6 form-group">
                <label for="annual_price" class="col-form-label">{{ __('Annual Price') }} *</label>
                <div class="input-group col-md-12">
                    <div class="input-group-text">{{ (env('CURRENCY_SYMBOL')) ? env('CURRENCY_SYMBOL') : '$' }}</div>
                    <input class="form-control" required="required" min="0" name="annual_price" type="number" id="annual_price">
                </div>
            </div>
            <div class="col-6 form-group">
                <label for="max_users" class="col-form-label">{{ __('Maximum Users') }} *</label>

                <input type="number" class="form-control mb-1" id="max_users" name="max_users" required/>
                <span class="text-xs">{{__('Note: "-1" for unlimited')}}</span>
            </div>
            <div class="col-6 form-group">
                <label for="max_clients" class="col-form-label">{{ __('Maximum Clients') }} *</label>
                <input type="number" class="form-control mb-1" id="max_clients" name="max_clients" required/>
                <span class="text-xs">{{__('Note: "-1" for unlimited')}}</span>
            </div>
            <div class="col-6 form-group">
                <label for="max_projects" class="col-form-label">{{ __('Maximum Deals') }} *</label>
                <input type="number" class="form-control mb-1" id="max_deals" name="max_deals" required/>
                <span class="text-xs">{{__('Note: "-1" for unlimited')}}</span>
            </div>
            <div class="col-6 form-group">
                <label for="company_storage" class="col-form-label">{{ __('Storage Limit') }} *</label>
                <input type="number" class="form-control mb-1" id="company_storage" name="company_storage" required/>
                <span class="text-xs">{{__('Note: "1" for 1 MB')}}</span>
            </div>
            <div class="col-6 form-group">
                <label for="" class="col-form-label">{{ __('Enable') }}</label>
                <div class="form-check custom-switch">
                    <input type="checkbox" class="form-check-input" name="status" id="status">
                    <label class="form-check-labe" for="status"></label>
                </div>
            </div>
            <div class="col-6">
                <div class="custom-control form-switch pt-2">
                    <input type="checkbox" class="form-check-input" name="enable_chatgpt" id="enable_chatgpt">
                <label class="custom-control-label form-check-label"
                    for="enable_chatgpt">{{ __('Enable Chatgpt') }}</label>
                </div>
            </div>
            <div class="col-12 form-group">
                <label for="description" class="col-form-label">{{ __('Description') }}</label>
                <textarea class="form-control" id="description" name="description"></textarea>
            </div>
         </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn  btn-light" data-bs-dismiss="modal">{{__('Close')}}</button>
    <button type="submit" class="btn  btn-primary">{{__('Create')}}</button>
</div>

</form>

