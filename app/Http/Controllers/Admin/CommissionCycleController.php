<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommissionTransaction;
use App\Services\CompensationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommissionCycleController extends Controller
{
    public function __construct(
        protected CompensationService $compensationService
    ) {}

    public function index(Request $request): View
    {
        $type = $request->query('type');
        $date = $request->query('date');
        $status = $request->query('status');

        $query = CommissionTransaction::with(['member.user', 'sourceMember.user'])->orderBy('id', 'desc');

        if ($type) {
            $query->where('commission_type', $type);
        }
        if ($date) {
            $query->where('cycle_date', $date);
        }
        if ($status) {
            $query->where('status', $status);
        }

        $commissions = $query->paginate(20);
        $totalSettled = CommissionTransaction::where('status', 'settled')->sum('amount');
        $todaySettled = CommissionTransaction::where('status', 'settled')->whereDate('created_at', today())->sum('amount');

        return view('admin.commissions.index', compact('commissions', 'totalSettled', 'todaySettled', 'type', 'date', 'status'));
    }

    public function runCycle(Request $request): RedirectResponse
    {
        $date = $request->input('cycle_date', now()->toDateString());
        $result = $this->compensationService->runBinaryMatchingCycle($date);

        return back()->with('success', "Binary matching cycle for {$date} processed successfully. Members: {$result['processed']}, Total Payout: \${$result['total_payout']}");
    }
}
