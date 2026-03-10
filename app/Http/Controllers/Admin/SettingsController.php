<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomTheme;
use App\Models\Setting;
use App\Services\ThemeService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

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

    public function createTheme()
    {
        return view('admin.settings.theme-editor', [
            'pageTitle' => 'Create Custom Theme',
            'theme' => null,
        ]);
    }

    public function storeTheme(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'required|string|max:100|unique:custom_themes,slug|regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
            'author' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:500',
            'css' => 'nullable|string|max:65000',
            'preview_bg' => 'nullable|string|max:20',
            'preview_card' => 'nullable|string|max:20',
            'preview_nav' => 'nullable|string|max:20',
            'preview_accent' => 'nullable|string|max:20',
        ]);

        // Ensure slug doesn't collide with built-in or file themes
        $builtInSlugs = array_keys(ThemeService::builtIn());
        $fileSlugs = array_keys(ThemeService::discoverFileThemes());
        if (in_array($request->slug, array_merge($builtInSlugs, $fileSlugs))) {
            return back()->withErrors(['slug' => 'This slug is already used by a built-in or file theme.'])->withInput();
        }

        CustomTheme::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'author' => $request->author,
            'description' => $request->description,
            'css' => $request->css,
            'preview' => [
                'bg' => $request->preview_bg ?: '#131a20',
                'card' => $request->preview_card ?: '#2d3a45',
                'nav' => $request->preview_nav ?: '#192029',
                'accent' => $request->preview_accent ?: '#0891b2',
            ],
        ]);

        return redirect()->route('admin.settings.index')->with('success', 'Custom theme created successfully.');
    }

    public function editTheme(CustomTheme $theme)
    {
        return view('admin.settings.theme-editor', [
            'pageTitle' => 'Edit Theme: ' . $theme->name,
            'theme' => $theme,
        ]);
    }

    public function updateTheme(Request $request, CustomTheme $theme)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'required|string|max:100|regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/|unique:custom_themes,slug,' . $theme->id,
            'author' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:500',
            'css' => 'nullable|string|max:65000',
            'preview_bg' => 'nullable|string|max:20',
            'preview_card' => 'nullable|string|max:20',
            'preview_nav' => 'nullable|string|max:20',
            'preview_accent' => 'nullable|string|max:20',
        ]);

        $builtInSlugs = array_keys(ThemeService::builtIn());
        $fileSlugs = array_keys(ThemeService::discoverFileThemes());
        if (in_array($request->slug, array_merge($builtInSlugs, $fileSlugs))) {
            return back()->withErrors(['slug' => 'This slug is already used by a built-in or file theme.'])->withInput();
        }

        $theme->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'author' => $request->author,
            'description' => $request->description,
            'css' => $request->css,
            'preview' => [
                'bg' => $request->preview_bg ?: '#131a20',
                'card' => $request->preview_card ?: '#2d3a45',
                'nav' => $request->preview_nav ?: '#192029',
                'accent' => $request->preview_accent ?: '#0891b2',
            ],
        ]);

        return redirect()->route('admin.settings.index')->with('success', 'Theme updated successfully.');
    }

    public function destroyTheme(CustomTheme $theme)
    {
        // If the deleted theme was active, revert to default
        if (ThemeService::active() === $theme->slug) {
            Setting::set('theme', 'pterodactyl');
        }

        $theme->delete();

        return redirect()->route('admin.settings.index')->with('success', 'Theme deleted successfully.');
    }
}
