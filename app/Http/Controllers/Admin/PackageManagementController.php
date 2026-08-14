<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PackageManagementController extends Controller
{
    public function index(): View
    {
        $packages = Package::withCount('members')->get();
        return view('admin.packages.index', compact('packages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'bv' => ['required', 'numeric', 'min:0'],
            'pv' => ['required', 'numeric', 'min:0'],
            'direct_commission' => ['required', 'numeric', 'min:0'],
            'direct_commission_type' => ['required', 'in:percentage,fixed'],
            'daily_capping' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $package = Package::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . rand(100, 999),
            'price' => $validated['price'],
            'bv' => $validated['bv'],
            'pv' => $validated['pv'],
            'direct_commission' => $validated['direct_commission'],
            'direct_commission_type' => $validated['direct_commission_type'],
            'daily_capping' => $validated['daily_capping'],
            'status' => 'active',
            'description' => $validated['description'],
        ]);

        AuditLog::log("package_created", $package);

        return back()->with('success', "Package {$package->name} created successfully.");
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $package = Package::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'bv' => ['required', 'numeric', 'min:0'],
            'pv' => ['required', 'numeric', 'min:0'],
            'direct_commission' => ['required', 'numeric', 'min:0'],
            'direct_commission_type' => ['required', 'in:percentage,fixed'],
            'daily_capping' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'description' => ['nullable', 'string'],
        ]);

        $oldValues = $package->toArray();
        $package->update($validated);

        AuditLog::log("package_updated", $package, $oldValues, $package->toArray());

        return back()->with('success', "Package {$package->name} updated successfully.");
    }
}
