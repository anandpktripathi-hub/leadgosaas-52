<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Utility;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */

    public function __construct()
    {
        $this->middleware('guest');
    }

    public function create()
    {
        if (Utility::getValByName('signup_button') == 'on') {
            return view('auth.register');
        } else {
            return abort('404', 'Page not found');
        }
    }


    /**
     * Handle an incoming registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    // public function store(Request $request)
    // {

    //     if (env('RECAPTCHA_MODULE') == 'on') {
    //         $validation['g-recaptcha-response'] = 'required|captcha';
    //     } else {
    //         $validation = [];
    //     }
    //     $this->validate($request, $validation);

    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|string|email|max:255|unique:users',
    //         'password' => ['required', 'confirmed', Rules\Password::defaults()],
    //     ]);

    //     if (Utility::getValByName('Email_verify') == 'on') {

    //         $user = User::create([
    //             'name' => $request->name,
    //             'email' => $request->email,
    //             'password' => Hash::make($request->password),
    //             'type' => 'Owner',
    //             'lang' => Utility::getValByName('default_language'),
    //             'created_by' => 1,
    //             // 'email_verified_at' => '',
    //         ]);

    //         $adminRole = Role::findByName('Owner');

    //         $user->assignRole($adminRole);

    //         $user->assignPlan(1, 'monthly');

    //         $user->userDefaultData();

    //         $user->makeUserEmployeeRole($user->id);
    //         Utility::getSMTPDetails(1);
    //         $uArr = [
    //             'email' => $user->email,
    //             'password' => $request->password,
    //         ];

    //         // Send Email
    //         // event(new Registered($user));
    //          return view('auth.verify-email');

    //         Auth::login($user);


    //         try {

    //             event(new Registered($user));

    //             $adminRole = Role::findByName('Owner');
    //             $user->userDefaultData();
    //             $user->makeUserEmployeeRole($user->id);
    //             $user->assignRole('Owner');
    //         } catch (\Exception $e) {

    //             $user->delete();

    //             return redirect('/register/lang?')->with('status', __('Email SMTP settings does not configure so please contact to your site admin.'));
    //         }

    //         if (empty($lang)) {
    //             $lang = Utility::getValByName('default_language');
    //         }
    //         \App::setLocale($lang);
    //         return view('auth.verify-email', compact('lang'));

    //         // return redirect(RouteServiceProvider::HOME);

    //     } else {
    //         $user = User::create([
    //             'name' => $request->name,
    //             'email' => $request->email,
    //             'password' => Hash::make($request->password),
    //             'type' => 'Owner',
    //             'lang' => Utility::getValByName('default_language'),
    //             'created_by' => 1,
    //             'email_verified_at' => now(),

    //         ]);
    //         $uArr = [
    //             'email' => $user->email,
    //             'password' => $request->password,
    //         ];
    //         // Send Email
    //         $resp = Utility::sendEmailTemplate('New User', [$user->id => $user->email], $uArr);
    //         $adminRole = Role::findByName('Owner');

    //         $user->assignRole($adminRole);

    //         $user->assignPlan(1, 'monthly');

    //         $user->userDefaultData();

    //         $user->makeUserEmployeeRole($user->id);

    //         event(new Registered($user));

    //         Auth::login($user);

    //         return redirect(RouteServiceProvider::HOME);
    //     }
    // }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);
        if(Utility::getValByName('recaptcha_module')=='yes')
         {
            $validation['g-recaptcha-response'] = 'required';
        } else {
            $validation = [];
        }
        $this->validate($request, $validation);
        $slug = str_replace(' ', '-', strtolower($request->name));
        $user = User::create([
                        'name' => $request->name,
                        'email' => $request->email,
                        'password' => Hash::make($request->password),
                        'type' => 'Owner',
                        'lang' => Utility::getValByName('default_language'),
                        'created_by' => 1,
                        // 'email_verified_at' => '',
                    ]);
        $adminRole = Role::findByName('Owner');
        $user->assignRole($adminRole);
            $user->assignPlan(1, 'monthly');
            $user->userDefaultData();
            $user->makeUserEmployeeRole($user->id);
            Utility::getSMTPDetails(1);

        if (Utility::getValByName('Email_verify') == 'on') {
            try {
                $date = null;

                event(new Registered($user));
                Auth::login($user);
            } catch (\Exception $e) {
                $user->delete();
                return redirect('/register')->with('status', __('Email SMTP settings does not configure so please contact to your site admin.'));
            }
        } else {
            $date = date("Y-m-d H:i:s");

            $uArr = [
                'email' => $user->email,
                'password' => $request->password,
            ];
            Utility::sendEmailTemplate('new_user', [$user->id => $user->email], $uArr, $user->id);
            return redirect()->route('login');
        }
        if (empty($lang)) {
            $lang = Utility::getValByName('default_language');
        }
        \App::setLocale($lang);
        return view('auth.verify-email', compact('lang'));
    }


    public function showRegistrationForm($lang = '')
    {
        if (empty($lang)) {
            $lang = Utility::getValByName('default_language');
        }

        \App::setLocale($lang);

        if (Utility::getValByName('signup_button') == 'on') {
            return view('auth.register', compact('lang'));
        } else {
            return abort('404', 'Page not found');
        }
    }
}
