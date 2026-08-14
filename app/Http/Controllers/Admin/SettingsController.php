<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        $settings = Setting::all()->groupBy('group');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->except(['_token', '_method']);

        foreach ($data as $key => $value) {
            $setting = Setting::where('key', $key)->first();
            if ($setting) {
                $setting->update(['value' => (string) $value]);
            } else {
                Setting::create([
                    'key' => $key,
                    'value' => (string) $value,
                    'group' => 'general',
                    'type' => 'string',
                ]);
            }
            Cache::forget("setting_{$key}");
        }

        Cache::flush();

        AuditLog::log("settings_updated", null, null, $data);

        return back()->with('success', 'System settings saved successfully.');
    }
}
