<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Epin;
use App\Models\Member;
use App\Models\Package;
use App\Services\EpinService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EpinManagementController extends Controller
{
    public function __construct(
        protected EpinService $epinService
    ) {}

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $packageId = $request->query('package_id');

        $query = Epin::with(['package', 'owner.user', 'usedBy.user'])->orderBy('id', 'desc');

        if ($status) {
            $query->where('status', $status);
        }
        if ($packageId) {
            $query->where('package_id', $packageId);
        }

        $epins = $query->paginate(20);
        $packages = Package::where('status', 'active')->get();

        $totalEpins = Epin::count();
        $availableEpins = Epin::where('status', 'available')->count();
        $usedEpins = Epin::where('status', 'used')->count();

        return view('admin.epins.index', compact('epins', 'packages', 'status', 'packageId', 'totalEpins', 'availableEpins', 'usedEpins'));
    }

    public function generate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'package_id' => ['required', 'exists:packages,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:500'],
            'owner_code' => ['nullable', 'string'],
        ]);

        $package = Package::findOrFail($validated['package_id']);
        $owner = null;

        if (!empty($validated['owner_code'])) {
            $owner = Member::where('member_code', $validated['owner_code'])
                ->orWhereHas('user', fn($q) => $q->where('username', $validated['owner_code']))
                ->first();

            if (!$owner) {
                return back()->withErrors(['owner_code' => 'Assignee member not found.']);
            }
        }

        try {
            $this->epinService->generateEpins($package, (int) $validated['quantity'], $request->user(), $owner);
            return back()->with('success', "Successfully generated {$validated['quantity']} E-PIN(s) for {$package->name}.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
