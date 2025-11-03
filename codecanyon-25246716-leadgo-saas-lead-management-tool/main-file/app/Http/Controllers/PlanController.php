<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Deal;
use App\Models\Plan;
use App\Models\User;
use App\Models\Utility;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class PlanController extends Controller
{
    public function __construct()
    {
        $this->middleware(
            [
                'auth',
                'XSS',
            ]
        );
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        if(\Auth::user()->can('Manage Plans') || \Auth::user()->can('Buy Plan'))
        {

            if(Auth::user()->type == 'Super Admin')
            {
                $plans = Plan::all();

                $payment_setting = Utility::payment_settings();

                return view('plans.admin_index', compact('plans','payment_setting'));
            }
            else
            {

                $plans = Plan::where('status', '=', 1)->get();

                $payment_setting = Utility::payment_settings();

                return view('plans.index', compact('plans','payment_setting'));
            }
        }
        else
        {
            return redirect()->route('home')->with('error', __('Permission Denied.'));
            //return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if(\Auth::user()->can('Create Plan'))
        {
            $plan = new Plan();

            return view('plans.create', compact('plan'));
        }
        else
        {
            return response()->json(['error' => __('Permission Denied.')], 401);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if(\Auth::user()->can('Create Plan'))
        {
            $payment_setting = Utility::set_payment_settings();
            if(count($payment_setting)>0)
            {
                $validation                  = [];
                $validation['name']          = 'required|unique:plans';
                $validation['monthly_price'] = 'required|numeric|min:0';
                $validation['annual_price']  = 'required|numeric|min:0';
                $validation['trial_days']    = 'required|numeric|min:0';
                $validation['max_users']     = 'required|numeric';
                $validation['max_clients']   = 'required|numeric';
                $validation['max_deals']     = 'required|numeric';
                $validation['company_storage']     = 'required|numeric';

                if($request->image)
                {
                    $validation['image'] = 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
                }

                $validator = \Validator::make($request->all(), $validation);
                if($validator->fails())
                {
                    $messages = $validator->getMessageBag();

                    return redirect()->back()->with('error', $messages->first());
                }

                $post = $request->all();
                if($request->image)
                {
                    $avatarName = 'plan_' . time() . '.' . $request->image->getClientOriginalExtension();
                    $request->image->storeAs('plans', $avatarName);
                    $post['image'] = $avatarName;
                }
                $post['status'] = ($request->status == 'on') ? 1 : 0;
                if($request->enable_chatgpt == 'on')
                {
                    $post['enable_chatgpt']     = $request->enable_chatgpt;
                }
                else
                {
                    $post['enable_chatgpt'] = 'off';
                }

                if(Plan::create($post))
                {
                    return redirect()->back()->with('success', __('Plan created Successfully!'));
                }
                else
                {
                    return redirect()->back()->with('error', __('Something is wrong'));
                }
            }
            else
            {
                return redirect()->back()->with('error', __('Please set stripe/paypal api key & secret key for add new plan'));
            }
        }
        else
        {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Plan $plan
     *
     * @return \Illuminate\Http\Response
     */
    public function show(Plan $plan)
    {
        return redirect()->back()->with('error', __('Something is wrong'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Plan $plan
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(Plan $plan)
    {
        if(\Auth::user()->can('Edit Plan'))
        {
            return view('plans.edit', compact('plan'));
        }
        else
        {
            return response()->json(['error' => __('Permission Denied.')], 401);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Plan $plan
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Plan $plan, Request $request)
    {

        if(\Auth::user()->can('Edit Plan'))
        {
            $payment_setting = Utility::set_payment_settings();
            if(count($payment_setting)>0)
            {
                if($plan)
                {
                    $validation                  = [];
                    $validation['name']          = 'required|unique:plans,name,' . $plan->id;
                    $validation['monthly_price'] = 'required|numeric|min:0';
                    $validation['annual_price']  = 'required|numeric|min:0';
                    $validation['trial_days']    = 'required|numeric|min:0';
                    $validation['max_users']     = 'required|numeric';
                    $validation['max_clients']   = 'required|numeric';
                    $validation['max_deals']     = 'required|numeric';
                    // $validation['company_storage']     = 'required|numeric';


                    if($request->image)
                    {
                        $validation['image'] = 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048';
                    }

                    $validator = \Validator::make($request->all(), $validation);
                    if($validator->fails())

                    {
                        $messages = $validator->getMessageBag();

                        return redirect()->back()->with('error', $messages->first());
                    }

                    $post = $request->all();
                    if($request->image)
                    {
                        $avatarName = 'plan_' . time() . '.' . $request->image->getClientOriginalExtension();
                        $request->image->storeAs('plans', $avatarName);
                        $post['image'] = $avatarName;
                    }
                    $post['status'] = ($request->status == 'on') ? 1 : 0;

                    if(isset($request->enable_chatgpt) && $request->enable_chatgpt == 'on')
                    {
                        $post['enable_chatgpt']     = $request->enable_chatgpt;
                    }
                    else
                    {
                        $post['enable_chatgpt'] = 'off';
                    }
                    if($plan->update($post))
                    {
                        return redirect()->back()->with('success', __('Plan updated Successfully!'));
                    }
                    else
                    {
                        return redirect()->back()->with('error', __('Something is wrong'));
                    }
                }
                else
                {
                    return redirect()->back()->with('error', __('Plan not found'));
                }
            }
            else
            {
                return redirect()->back()->with('error', __('Please set payment api key & secret key for update plan'));
            }
        }
        else
        {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Plan $plan
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(Plan $plan)
    {
        return redirect()->back()->with('error', __('Something is wrong'));
    }

    public function payment($frequency, $code)
    {
        if(\Auth::user()->can('Buy Plan'))
        {

            if($frequency == 'monthly' || $frequency == 'annual')
            {
                $planID = \Illuminate\Support\Facades\Crypt::decrypt($code);
                $plan   = Plan::find($planID);
                if($plan)
                {
                    $plan->price = (env('CURRENCY_SYMBOL') ? env('CURRENCY_SYMBOL') : '$') . $plan->{$frequency.'_price'};
                    $admin_payment_setting = Utility::payment_settings();
                    return view('payment', compact('plan', 'frequency','admin_payment_setting'));
                }
                else
                {
                    return redirect()->back()->with('error', __('Plan is deleted.'));
                }
            }
            else
            {
                return redirect()->back()->with('error', __('Something vent wrong.'));
            }
        }
        else
        {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }

    public function userPlan(Request $request)
    {
        if(\Auth::user()->can('Buy Plan'))
        {
            $objUser = \Auth::user();
            $planID  = \Illuminate\Support\Facades\Crypt::decrypt($request->code);
            $plan    = Plan::find($planID);
            if($plan)
            {
                if($plan->price <= 0)
                {
                    $objUser->assignPlan($plan->id);

                    return redirect()->route('plans.index')->with('success', __('Plan activated Successfully!'));
                }
                else
                {
                    return redirect()->back()->with('error', __('Something is wrong'));
                }
            }
            else
            {
                return redirect()->back()->with('error', __('Plan not found'));
            }
        }
        else
        {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }



    public function preparePayment(Request $request)
    {
        $plan_id = \Illuminate\Support\Facades\Crypt::decrypt($request->code);
        // dd($plan_id);
        $plan    = Plan::find($plan_id);

        $authuser = Auth::user();

        $stripe_session = '';

        if($plan)
        {

            /* Check for code usage */
            $plan->discounted_price = false;

            $payment_frequency = $request->payment_frequency;

            $price = $plan->{$payment_frequency . '_price'};

            if(isset($request->coupon) && !empty($request->coupon))
            {
                $request->coupon = trim($request->coupon);
                $coupons         = Coupon::where('code', strtoupper($request->coupon))->where('is_active', '1')->first();
                if(!empty($coupons))
                {
                    $usedCoupun             = $coupons->used_coupon();
                    $discount_value         = ($plan->{$payment_frequency . '_price'} / 100) * $coupons->discount;
                    $plan->discounted_price = $price = $plan->{$payment_frequency . '_price'} - $discount_value;

                    if($usedCoupun >= $coupons->limit)
                    {
                        return redirect()->back()->with('error', __('This coupon code has expired.'));
                    }
                }
                else
                {
                    return redirect()->back()->with('error', __('This coupon code is invalid or has expired.'));
                }
            }


            if($price <= 0)
            {

                $authuser->plan = $plan->id;
                $authuser->save();

                $assignPlan = $authuser->assignPlan($plan->id, $request->payment_frequency);

                if($assignPlan['is_success'] == true && !empty($plan))
                {
                    if(!empty($authuser->payment_subscription_id) && $authuser->payment_subscription_id != '')
                    {
                        try
                        {
                            $authuser->cancel_subscription($authuser->id);
                        }
                        catch(\Exception $exception)
                        {
                            \Log::debug($exception->getMessage());
                        }
                    }

                    $orderID = strtoupper(str_replace('.', '', uniqid('', true)));
                    Order::create(
                        [
                            'order_id' => $orderID,
                            'name' => null,
                            'email' => null,
                            'card_number' => null,
                            'card_exp_month' => null,
                            'card_exp_year' => null,
                            'plan_name' => $plan->name,
                            'plan_id' => $plan->id,
                            'price' => $price,
                            'price_currency' => !empty(env('CURRENCY_CODE')) ? env('CURRENCY_CODE') : 'usd',
                            'txn_id' => '',
                            'payment_type' => __('Paypal'),
                            'payment_status' => 'succeeded',
                            'receipt' => null,
                            'user_id' => $authuser->id,
                        ]
                    );

                    return redirect()->route('home')->with('success', __('Plan successfully upgraded.'));
                }
                else
                {
                    return redirect()->back()->with('error', __('Plan fail to upgrade.'));
                }
            }


            switch($request->payment_processor)
            {
                case 'paypal':

                    $result = app('App\Http\Controllers\PaypalController')->paypalCreate($request, $plan);
                    break;

                case 'stripe':

                    $stripe_session = app('App\Http\Controllers\StripePaymentController')->stripeCreate($request, $plan);
                    break;
            }
            return redirect()->route('payment', [$payment_frequency,$request->code])->with(['stripe_session' => $stripe_session]);
        }
        else
        {
            return redirect()->back()->with('error', __('Plan not found'));
        }
    }


    public function planTrial(Request $request, $plan_id)
    {
        $plan = Plan::find($plan_id);
        $user = Auth::user();

        if($plan && $user->type == 'Owner' && $user->is_trial_done == 0)
        {
            $days                   = $plan->trial_days == '-1' ? '36500' : $plan->trial_days;
            $user->is_trial_done    = 1;
            $user->plan             = $plan->id;
            $user->plan_expire_date = Carbon::now()->addDays($days)->isoFormat('YYYY-MM-DD');
            $user->save();

            // Make Some Restriction for User
            $deals     = Deal::where('created_by', '=', $user->ownerId())->get();
            $dealCount = 0;
            foreach($deals as $deal)
            {
                $dealCount++;
                $deal->is_active = ($dealCount <= $plan->max_deals) ? 1 : 0;
                $deal->save();
            }

            $users     = User::where('type', '!=', 'Client')->where('created_by', '=', $user->ownerId())->get();
            $userCount = 0;
            foreach($users as $user)
            {
                $userCount++;
                $user->is_active = ($userCount <= $plan->max_users) ? 1 : 0;
                $user->save();
            }

            $clients     = User::where('type', '=', 'Client')->where('created_by', '=', $user->ownerId())->get();
            $clientCount = 0;
            foreach($clients as $client)
            {
                $clientCount++;
                $client->is_active = ($clientCount <= $plan->max_clients) ? 1 : 0;
                $client->save();
            }

            // End Restrictions

            return redirect()->route('home')->with('success', __('Your trial has been started'));
        }
        else
        {
            return redirect()->back()->with('error', __('Permission Denied.'));
        }
    }
}
