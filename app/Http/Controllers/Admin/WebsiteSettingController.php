<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class WebsiteSettingController extends Controller
{
    public function index()
    {
        $settings = WebsiteSetting::all()->groupBy('group');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method']);

        // Explicitly handle boolean switches (like announcement_enabled, indexing_enabled)
        $booleanKeys = ['announcement_enabled', 'indexing_enabled'];
        foreach ($booleanKeys as $bKey) {
            $data[$bKey] = $request->has($bKey) ? '1' : '0';
        }

        foreach ($data as $key => $value) {
            // Protect against dangerous injections or sensitive credentials
            if (in_array($key, ['DB_PASSWORD', 'APP_KEY', 'AWS_SECRET_ACCESS_KEY'])) {
                continue;
            }

            WebsiteSetting::set($key, $value);
        }

        ActivityLog::record('settings_updated', 'Updated website global settings');

        return back()->with('success', 'Website settings have been successfully updated.');
    }

    public function clearCache()
    {
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        ActivityLog::record('cache_cleared', 'Cleared system cache and optimized compiled views');

        return back()->with('success', 'DirectAdmin system cache, views, and configuration successfully purged.');
    }
}
