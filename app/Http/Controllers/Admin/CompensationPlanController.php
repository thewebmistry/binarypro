<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CompensationPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompensationPlanController extends Controller
{
    public function index(): View
    {
        $plan = CompensationPlan::getDefault();
        $plans = CompensationPlan::all();
        return view('admin.compensation.index', compact('plan', 'plans'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $plan = CompensationPlan::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'pair_ratio' => ['required', 'string', 'in:1:1,2:1_or_1:2'],
            'matching_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'min_matching_volume' => ['required', 'numeric', 'min:1'],
            'daily_cap_amount' => ['required', 'numeric', 'min:0'],
            'weekly_cap_amount' => ['required', 'numeric', 'min:0'],
            'flush_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'direct_referral_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'carry_forward_enabled' => ['boolean'],
            'require_sponsor_each_leg' => ['boolean'],
            'require_active_package' => ['boolean'],
        ]);

        $oldValues = $plan->toArray();

        $plan->update([
            'name' => $validated['name'],
            'pair_ratio' => $validated['pair_ratio'],
            'matching_percentage' => $validated['matching_percentage'],
            'min_matching_volume' => $validated['min_matching_volume'],
            'daily_cap_amount' => $validated['daily_cap_amount'],
            'weekly_cap_amount' => $validated['weekly_cap_amount'],
            'flush_percentage' => $validated['flush_percentage'],
            'direct_referral_percentage' => $validated['direct_referral_percentage'],
            'carry_forward_enabled' => $request->boolean('carry_forward_enabled'),
            'require_sponsor_each_leg' => $request->boolean('require_sponsor_each_leg'),
            'require_active_package' => $request->boolean('require_active_package'),
        ]);

        AuditLog::log("compensation_plan_updated", $plan, $oldValues, $plan->toArray());

        return back()->with('success', 'Compensation plan configuration updated successfully.');
    }
}
