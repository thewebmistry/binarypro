<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Epin;
use App\Models\Member;
use App\Models\Package;
use App\Services\EpinService;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EpinController extends Controller
{
    public function __construct(
        protected EpinService $epinService,
        protected WalletService $walletService
    ) {}

    public function index(Request $request): View
    {
        $member = $request->user()->member;
        $epins = $member->epins()->with('package')->orderBy('id', 'desc')->paginate(15);
        $packages = Package::where('status', 'active')->get();
        $fundWallet = $member->getWallet('fund');

        return view('member.epins.index', compact('member', 'epins', 'packages', 'fundWallet'));
    }

    public function generate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'package_id' => ['required', 'exists:packages,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $member = $request->user()->member;
        $package = Package::findOrFail($validated['package_id']);
        $totalCost = $package->price * $validated['quantity'];

        try {
            // Debit fund wallet
            $this->walletService->debit(
                $member,
                'fund',
                $totalCost,
                'epin_purchase',
                "Generated {$validated['quantity']} E-PIN(s) for {$package->name}.",
                'package',
                (string) $package->id
            );

            // Generate epins
            $this->epinService->generateEpins($package, $validated['quantity'], $request->user(), $member);

            return back()->with('success', "Successfully generated {$validated['quantity']} E-PIN(s).");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function transfer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'epin_code' => ['required', 'string'],
            'recipient_code' => ['required', 'string'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $fromMember = $request->user()->member;
        $toMember = Member::where('member_code', $validated['recipient_code'])
            ->orWhereHas('user', fn($q) => $q->where('username', $validated['recipient_code']))
            ->first();

        if (!$toMember) {
            return back()->withErrors(['recipient_code' => 'Recipient member not found.']);
        }

        $epin = Epin::where('code', $validated['epin_code'])->where('owner_id', $fromMember->id)->first();
        if (!$epin) {
            return back()->withErrors(['epin_code' => 'E-PIN not found or does not belong to you.']);
        }

        try {
            $this->epinService->transferEpin($epin, $fromMember, $toMember, $validated['remarks'] ?? null);
            return back()->with('success', "Successfully transferred E-PIN {$epin->code} to {$toMember->member_code}.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
