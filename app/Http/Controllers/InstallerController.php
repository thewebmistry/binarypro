<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class InstallerController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (file_exists(storage_path('installed'))) {
            return redirect()->route('login');
        }

        $requirements = [
            'PHP Version >= 8.2' => version_compare(PHP_VERSION, '8.2.0', '>='),
            'PDO Extension' => extension_loaded('pdo'),
            'BCMath Extension' => extension_loaded('bcmath'),
            'OpenSSL Extension' => extension_loaded('openssl'),
            'Mbstring Extension' => extension_loaded('mbstring'),
            'JSON Extension' => extension_loaded('json'),
            'cURL Extension' => extension_loaded('curl'),
            'Storage Directory Writable' => is_writable(storage_path()),
            'Bootstrap Cache Writable' => is_writable(base_path('bootstrap/cache')),
        ];

        $allPassed = !in_array(false, $requirements, true);

        return view('installer.index', compact('requirements', 'allPassed'));
    }

    public function runSetup(Request $request): RedirectResponse
    {
        if (file_exists(storage_path('installed'))) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_username' => ['required', 'string', 'alpha_dash'],
            'admin_email' => ['required', 'email'],
            'admin_password' => ['required', 'string', 'min:8'],
            'company_name' => ['required', 'string', 'max:255'],
        ]);

        try {
            // Run migrations and seeds
            Artisan::call('migrate:fresh --seed --force');

            // Update or create Master Admin
            User::updateOrCreate(
                ['email' => $validated['admin_email']],
                [
                    'name' => $validated['admin_name'],
                    'username' => $validated['admin_username'],
                    'password' => Hash::make($validated['admin_password']),
                    'role' => 'super_admin',
                    'status' => 'active',
                ]
            );

            // Mark as installed
            file_put_contents(storage_path('installed'), now()->toIso8601String());

            return redirect()->route('login')->with('success', 'BinaryPro installed successfully! You can now log in.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Installation failed: ' . $e->getMessage()]);
        }
    }
}
