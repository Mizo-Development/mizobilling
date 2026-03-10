<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ThemeService;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        return view('admin.settings.index', [
            'pageTitle' => 'Settings',
            'themes' => ThemeService::all(),
            'activeTheme' => ThemeService::active(),
            'companyName' => Setting::get('company_name', config('app.name')),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'theme' => 'required|in:' . implode(',', array_keys(ThemeService::all())),
            'company_name' => 'nullable|string|max:100',
        ]);

        Setting::set('theme', $request->input('theme'));

        if ($request->has('company_name')) {
            Setting::set('company_name', $request->input('company_name'));
        }

        return redirect()->route('admin.settings.index')->with('success', 'Settings saved successfully.');
    }
}
