<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;

class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function create(Request $request)
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * Handle an incoming new password request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Here we will attempt to reset the user's password. If it is successful we
        // will update the password on an actual user model and persist it to the
        // database. Otherwise we will parse the error and return the response.
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($request->password),
                    'remember_token' => Str::random(60),
                ])->save();

                $log = [
                    'user_id' => $user->id,
                    'model' => 'User',
                    'log_title' => 'Password Reset',
                    'function' => 'resetPassword',
                    'user_log' => 'You reset your password using the email reset link.',
                    'owner_log' => $user->name . ' reset their password using the email reset link.',
                    'general_log' => 'User ID (' . $user->id . ') reset their password from the email reset link.',
                    'log_icon' => 'ri-mail-lock-line',
                    'log_style' => [
                        'color' => '#fd7e14',
                        'backgroundColor' => '#fff3cd',
                    ],
                ];

                $workspaceIds = $user->workspaces()->pluck('workspaces.id');
                if ($workspaceIds->isEmpty()) {
                    ActivityLogger::store($log);
                } else {
                    foreach ($workspaceIds as $workspaceId) {
                        ActivityLogger::store($log + ['workspace_id' => $workspaceId]);
                    }
                }

                event(new PasswordReset($user));
            }
        );

        // If the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. If there is an error we can
        // redirect them back to where they came from with their error message.
        return $status == Password::PASSWORD_RESET
                    ? redirect()->route('login')->with('status', __($status))
                    : back()->withInput($request->only('email'))
                            ->withErrors(['email' => __($status)]);
    }
}
