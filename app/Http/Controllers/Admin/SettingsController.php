<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CustomTheme;
use App\Models\Setting;
use App\Services\ThemeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SettingsController extends Controller
{
    public function index()
    {
        $settingKeys = [
            'company_name', 'company_url', 'logo_url', 'timezone', 'locale',
            'mail.driver', 'mail.host', 'mail.port', 'mail.username', 'mail.password',
            'mail.encryption', 'mail.from_address', 'mail.from_name',
            'billing.invoice_prefix', 'billing.currency_symbol', 'billing.currency_code',
            'billing.invoice_due_days', 'billing.auto_suspend_days', 'billing.auto_suspend',
            'billing.renewal_invoices',
            'security.allow_registration', 'security.force_email_verification',
            'security.require_2fa_admin', 'security.login_rate_limit',
            'maintenance.mode', 'maintenance.message',
        ];

        $settings = [];
        foreach ($settingKeys as $key) {
            $settings[$key] = Setting::get($key);
        }

        return view('admin.settings.index', [
            'pageTitle' => 'Settings',
            'themes' => ThemeService::all(),
            'activeTheme' => ThemeService::active(),
            'settings' => $settings,
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'theme' => 'required|in:' . implode(',', array_keys(ThemeService::all())),
            'company_name' => 'nullable|string|max:100',
            'company_url' => 'nullable|url|max:255',
            'logo_url' => 'nullable|string|max:500',
            'timezone' => 'nullable|string|max:50',
            'locale' => 'nullable|string|max:10',
            'mail_driver' => 'nullable|in:smtp,sendmail,log',
            'mail_host' => 'nullable|string|max:255',
            'mail_port' => 'nullable|integer|min:1|max:65535',
            'mail_username' => 'nullable|string|max:255',
            'mail_password' => 'nullable|string|max:255',
            'mail_encryption' => 'nullable|in:tls,ssl,',
            'mail_from_address' => 'nullable|email|max:255',
            'mail_from_name' => 'nullable|string|max:255',
            'billing_invoice_prefix' => 'nullable|string|max:20',
            'billing_currency_symbol' => 'nullable|string|max:10',
            'billing_currency_code' => 'nullable|string|max:10',
            'billing_invoice_due_days' => 'nullable|integer|min:1|max:365',
            'billing_auto_suspend_days' => 'nullable|integer|min:0|max:365',
            'billing_auto_suspend' => 'nullable|in:0,1',
            'billing_renewal_invoices' => 'nullable|in:0,1',
            'security_allow_registration' => 'nullable|in:0,1',
            'security_force_email_verification' => 'nullable|in:0,1',
            'security_require_2fa_admin' => 'nullable|in:0,1',
            'security_login_rate_limit' => 'nullable|integer|min:1|max:60',
            'maintenance_mode' => 'nullable|in:0,1',
            'maintenance_message' => 'nullable|string|max:2000',
        ]);

        // Map form field names to setting keys
        $map = [
            'theme' => 'theme',
            'company_name' => 'company_name',
            'company_url' => 'company_url',
            'logo_url' => 'logo_url',
            'timezone' => 'timezone',
            'locale' => 'locale',
            'mail_driver' => 'mail.driver',
            'mail_host' => 'mail.host',
            'mail_port' => 'mail.port',
            'mail_username' => 'mail.username',
            'mail_encryption' => 'mail.encryption',
            'mail_from_address' => 'mail.from_address',
            'mail_from_name' => 'mail.from_name',
            'billing_invoice_prefix' => 'billing.invoice_prefix',
            'billing_currency_symbol' => 'billing.currency_symbol',
            'billing_currency_code' => 'billing.currency_code',
            'billing_invoice_due_days' => 'billing.invoice_due_days',
            'billing_auto_suspend_days' => 'billing.auto_suspend_days',
            'billing_auto_suspend' => 'billing.auto_suspend',
            'billing_renewal_invoices' => 'billing.renewal_invoices',
            'security_allow_registration' => 'security.allow_registration',
            'security_force_email_verification' => 'security.force_email_verification',
            'security_require_2fa_admin' => 'security.require_2fa_admin',
            'security_login_rate_limit' => 'security.login_rate_limit',
            'maintenance_mode' => 'maintenance.mode',
            'maintenance_message' => 'maintenance.message',
        ];

        $settings = [];
        foreach ($map as $field => $key) {
            if ($request->has($field)) {
                $settings[$key] = $request->input($field);
            }
        }

        // Only update mail password if a new one was provided
        $mailPassword = $request->input('mail_password');
        if ($mailPassword !== null && $mailPassword !== '') {
            $settings['mail.password'] = $mailPassword;
        }

        Setting::setMany($settings);

        AuditLog::log('settings.update', null, ['updated_keys' => array_keys($settings)]);

        return redirect()->route('admin.settings.index')->with('success', 'Settings saved successfully.');
    }

    public function testEmail()
    {
        try {
            $to = auth()->user()->email;
            $fromAddr = Setting::get('mail.from_address', config('mail.from.address'));
            $fromName = Setting::get('mail.from_name', config('mail.from.name', config('app.name')));

            Mail::raw('This is a test email from ' . Setting::get('company_name', config('app.name')) . '. If you received this, your mail settings are configured correctly.', function ($message) use ($to, $fromAddr, $fromName) {
                $message->to($to)
                    ->from($fromAddr, $fromName)
                    ->subject('Test Email - ' . Setting::get('company_name', config('app.name')));
            });

            return response()->json(['success' => true, 'message' => 'Test email sent to ' . $to]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed: ' . $e->getMessage()], 422);
        }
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

    public function runAutomation(string $command)
    {
        $allowed = [
            'billing:suspend-overdue',
            'billing:generate-renewals',
            'billing:send-reminders',
        ];

        if (!in_array($command, $allowed)) {
            return back()->with('error', 'Invalid automation command.');
        }

        Artisan::call($command);
        $output = trim(Artisan::output());

        return redirect()->route('admin.settings.index')->with('success', "Command '{$command}' executed. Output: {$output}");
    }
}
