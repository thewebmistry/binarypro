<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Rank;
use App\Services\RankService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RankManagementController extends Controller
{
    public function __construct(
        protected RankService $rankService
    ) {}

    public function index(): View
    {
        $ranks = Rank::withCount('members')->orderBy('level', 'asc')->get();
        return view('admin.ranks.index', compact('ranks'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'level' => ['required', 'integer', 'unique:ranks,level'],
            'min_personal_bv' => ['required', 'numeric', 'min:0'],
            'min_left_bv' => ['required', 'numeric', 'min:0'],
            'min_right_bv' => ['required', 'numeric', 'min:0'],
            'min_direct_active' => ['required', 'integer', 'min:0'],
            'bonus_amount' => ['required', 'numeric', 'min:0'],
            'gift_description' => ['nullable', 'string', 'max:255'],
        ]);

        $rank = Rank::create(array_merge($validated, ['status' => 'active']));
        AuditLog::log("rank_created", $rank);

        return back()->with('success', "Rank {$rank->name} created successfully.");
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $rank = Rank::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'min_personal_bv' => ['required', 'numeric', 'min:0'],
            'min_left_bv' => ['required', 'numeric', 'min:0'],
            'min_right_bv' => ['required', 'numeric', 'min:0'],
            'min_direct_active' => ['required', 'integer', 'min:0'],
            'bonus_amount' => ['required', 'numeric', 'min:0'],
            'gift_description' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $old = $rank->toArray();
        $rank->update($validated);
        AuditLog::log("rank_updated", $rank, $old, $rank->toArray());

        return back()->with('success', "Rank {$rank->name} updated successfully.");
    }

    public function triggerEvaluation(): RedirectResponse
    {
        $count = $this->rankService->evaluateAllRanks();
        return back()->with('success', "Rank evaluation executed. Promoted {$count} member(s).");
    }
}
