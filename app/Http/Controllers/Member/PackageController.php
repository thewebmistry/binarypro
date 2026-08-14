<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Package;
use App\Services\CompensationService;
use App\Services\EpinService;
use App\Services\WalletService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function __construct(
        protected CompensationService $compensationService,
        protected WalletService $walletService,
        protected EpinService $epinService
    ) {}

    public function index(Request $request): View
    {
        $member = $request->user()->member;
        $packages = Package::where('status', 'active')->get();
        $orders = $request->user()->orders()->with('package')->orderBy('id', 'desc')->paginate(10);
        $fundWallet = $member->getWallet('fund');

        return view('member.packages.index', compact('member', 'packages', 'orders', 'fundWallet'));
    }

    public function purchase(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'package_id' => ['required', 'exists:packages,id'],
            'payment_method' => ['required', 'in:fund_wallet,epin'],
            'epin_code' => ['nullable', 'string'],
        ]);

        $user = $request->user();
        $member = $user->member;
        $package = Package::findOrFail($validated['package_id']);

        try {
            if ($validated['payment_method'] === 'epin') {
                $epin = $this->epinService->redeemEpin($validated['epin_code'], $member);

                $order = Order::create([
                    'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                    'user_id' => $user->id,
                    'package_id' => $package->id,
                    'subtotal' => $package->price,
                    'total_amount' => $package->price,
                    'total_bv' => $package->bv,
                    'total_pv' => $package->pv,
                    'payment_method' => 'epin',
                    'transaction_reference' => $epin->code,
                ]);

                $this->compensationService->processPackagePurchase($order);
            } else {
                // Debit fund wallet
                $this->walletService->debit(
                    $member,
                    'fund',
                    (float) $package->price,
                    'package_purchase',
                    "Purchase of package {$package->name}.",
                    'package',
                    (string) $package->id
                );

                $order = Order::create([
                    'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                    'user_id' => $user->id,
                    'package_id' => $package->id,
                    'subtotal' => $package->price,
                    'total_amount' => $package->price,
                    'total_bv' => $package->bv,
                    'total_pv' => $package->pv,
                    'payment_method' => 'fund_wallet',
                ]);

                $this->compensationService->processPackagePurchase($order);
            }

            return back()->with('success', "Package {$package->name} activated successfully!");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
