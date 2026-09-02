<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle a login request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended($request->user()->homeRoute());
        }

        return back()
            ->withErrors(['email' => 'These credentials do not match our records.'])
            ->onlyInput('email');
    }

    /**
     * Show the registration form.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle a registration request.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            // Account type
            'entity_type' => ['required', 'in:individual,company'],
            'company_name' => ['nullable', 'required_if:entity_type,company', 'string', 'max:255'],

            // Personal information
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'messenger' => ['required', 'string', 'max:40'],
            'messenger_nickname' => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Password::min(8)],

            // Experience
            'business_model' => ['required', 'in:affiliate,direct_advertiser,media_buying_agency,telegram_owner,none'],
            'campaign_targets' => ['required', 'array', 'min:1'],
            'campaign_targets.*' => ['in:sales,leads,reach,app_promotion,telegram_users,other'],
            'verticals' => ['required', 'string', 'max:1000'],
            'referral_source' => ['required', 'string', 'max:2000'],
            'commentary' => ['nullable', 'string', 'max:2000'],

            'terms' => ['accepted'],
        ]);

        $user = User::create([
            'name' => trim($validated['first_name'].' '.$validated['last_name']),
            'email' => $validated['email'],
            'entity_type' => $validated['entity_type'],
            'company_name' => $validated['company_name'] ?? null,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'country' => $validated['country'],
            'city' => $validated['city'],
            'address' => $validated['address'],
            'phone' => $validated['phone'] ?? null,
            'messenger' => $validated['messenger'],
            'messenger_nickname' => $validated['messenger_nickname'],
            'business_model' => $validated['business_model'],
            'campaign_targets' => $validated['campaign_targets'],
            'verticals' => $validated['verticals'],
            'referral_source' => $validated['referral_source'],
            'commentary' => $validated['commentary'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended($user->homeRoute());
    }

    /**
     * Log the user out.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
