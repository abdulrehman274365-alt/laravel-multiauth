<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Plans;
use Illuminate\Http\Request;
use App\Services\ActivityLogger;


class SubscriptionController extends Controller
{
    public function index()
    {
        $user_type = null;
        if (auth()->check()) {
            $user_type = auth()->user()->user_type;
        }
        $plans = Plans::all();
        if ($user_type == "owner" || $user_type == "employee") {
            return redirect()->route('workspaces.index');
        }
        return view("plans.v1.index", compact("plans"));
    }
    public function purchasePlan(Request $request)
    {
        $user = auth()->user();
        $data = $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);
        $plan = Plans::findOrFail($data['plan_id']);
        $current = $user->plan_id ? Plans::find($user->plan_id) : null;
        $alreadyOwner = $user->user_type === 'owner';

        if ($current && (int) $current->id === (int) $plan->id) {
            return back()->with([
                'toast' => [
                    'type' => 'info',
                    'title' => 'Current plan',
                    'message' => 'You are already on ' . $plan->title . '.',
                ],
            ]);
        }

        if ($current && (int) $plan->price <= (int) $current->price) {
            return back()->withErrors([
                'plan_id' => 'Choose a higher plan to upgrade.',
            ])->withInput();
        }

        $user->update([
            'user_type' => 'owner',
            'status' => 'active',
            'plan_id' => $plan->id,
        ]);

        ActivityLogger::store([
            'model' => 'User',
            'log_title' => $current ? 'Plan Upgraded' : 'Purchase Successful',
            'function' => 'purchasePlan',
            'user_log' => $current
                ? 'You upgraded to the ' . $plan->title . ' plan.'
                : 'Congratulations! ' . $user->name . ', your purchase is successfully complete. You can now create your workspaces to start working.',
            'owner_log' => $user->name . ($current ? ' upgraded to ' : ' purchased ') . $plan->title . '.',
            'general_log' => 'User ID (' . $user->id . ') ' . ($current ? 'upgraded to' : 'purchased') . ' plan ID (' . $plan->id . ').',
            'log_icon' => 'ri-shopping-cart-line',
            'log_style' => [
                'color' => '#0d6efd',
                'backgroundColor' => '#cfe2ff',
            ],
        ]);

        if ($alreadyOwner) {
            return redirect()->route('user.plan')->with([
                'toast' => [
                    'type' => 'success',
                    'title' => 'Plan updated',
                    'message' => 'You are now on the ' . $plan->title . ' plan.',
                ],
            ]);
        }

        return redirect()->route('workspaces.index');
    }
}
