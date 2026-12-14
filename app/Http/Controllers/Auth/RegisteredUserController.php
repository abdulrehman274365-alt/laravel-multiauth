<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\RegisterOtpMail;
use App\Mail\WelcomeMail;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use App\Services\ActivityLogger;



class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */
    public function create(Request $request)
    {
        $source = "";
        if ($request->source) {
            $source = $request->source;
        }
        //dd($source);
        session()->forget('register.pending');

        return view('auth.register', compact('source'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $otp = (string) random_int(100000, 999999);

        session([
            'register.pending' => [
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'otp' => $otp,
                'expires_at' => now()->addMinute()->getTimestamp(),
            ],
        ]);

        try {
            Mail::to($data['email'])->send(new RegisterOtpMail($data['name'], $otp));
        } catch (\Throwable $exception) {
            session()->forget('register.pending');
            Log::error('Registration code failed: ' . $exception->getMessage());

            return response()->json([
                'message' => 'Could not send the code. Try again.',
            ], 500);
        }

        return response()->json([
            'email' => $data['email'],
            'seconds' => 60,
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $pending = session('register.pending');

        if (!$pending || now()->getTimestamp() > (int) ($pending['expires_at'] ?? 0)) {
            session()->forget('register.pending');

            return response()->json([
                'message' => 'The code expired. Register again.',
            ], 422);
        }

        if (!hash_equals((string) $pending['otp'], (string) $request->otp)) {
            return response()->json([
                'message' => 'That code is not correct.',
            ], 422);
        }

        if (User::where('email', $pending['email'])->exists()) {
            session()->forget('register.pending');

            return response()->json([
                'message' => 'An account with this email already exists.',
            ], 422);
        }

        $user = User::create([
            'name' => $pending['name'],
            'email' => $pending['email'],
            'password' => $pending['password'],
            'is_registered' => true,
        ]);

        session()->forget('register.pending');

        event(new Registered($user));

        try {
            Mail::to($user->email)->send(new WelcomeMail($user));
        } catch (\Throwable $exception) {
            Log::error('Welcome email failed for user ' . $user->id . ': ' . $exception->getMessage());
        }

        Auth::login($user);
        ActivityLogger::store([
            'model' => 'User',
            'log_title' => 'Register Successful',
            'function' => 'RegisterUser',
            'user_log' => 'Welcome! ' . auth()->user()->name,
            'owner_log' => auth()->user()->name . ' registered recently.',
            'general_log' => 'User ID ( ' . auth()->user()->id . ' ) registered recently.',
            'log_icon' => 'ri-user-add-line',
            'log_style' => [
                'color' => '#198754',
                'backgroundColor' => '#d1e7dd',
            ],
        ]);

        return response()->json([
            'redirect' => url(RouteServiceProvider::PLANS),
        ]);
    }
}
