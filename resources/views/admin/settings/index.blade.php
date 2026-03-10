<x-admin-layout pageTitle="Settings">

<form method="POST" action="{{ route('admin.settings.update') }}" id="settings-form">
    @csrf
    @method('PUT')

    {{-- Tabs Navigation --}}
    <ul class="nav nav-tabs mb-3" id="settingsTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="tab-general" data-toggle="tab" href="#general" role="tab"><i class="fas fa-building mr-1"></i> General</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="tab-theme" data-toggle="tab" href="#theme" role="tab"><i class="fas fa-palette mr-1"></i> Theme</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="tab-mail" data-toggle="tab" href="#mail" role="tab"><i class="fas fa-envelope mr-1"></i> Mail</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="tab-billing" data-toggle="tab" href="#billing" role="tab"><i class="fas fa-file-invoice-dollar mr-1"></i> Billing</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="tab-security" data-toggle="tab" href="#security" role="tab"><i class="fas fa-shield-alt mr-1"></i> Security</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="tab-maintenance" data-toggle="tab" href="#maintenance" role="tab"><i class="fas fa-tools mr-1"></i> Maintenance</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="tab-automation" data-toggle="tab" href="#automation" role="tab"><i class="fas fa-robot mr-1"></i> Automation</a>
        </li>
    </ul>

    {{-- Tab Content --}}
    <div class="tab-content" id="settingsTabContent">

        {{-- ============================================================ --}}
        {{-- GENERAL / BRANDING TAB --}}
        {{-- ============================================================ --}}
        <div class="tab-pane fade show active" id="general" role="tabpanel">
            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-building mr-2"></i>General / Branding</h3></div>
                <div class="card-body">
                    <div class="form-group row">
                        <label for="company_name" class="col-sm-3 col-form-label">Company Name</label>
                        <div class="col-sm-9">
                            <input type="text" name="company_name" id="company_name" class="form-control" value="{{ $settings['company_name'] ?? config('app.name') }}" placeholder="{{ config('app.name') }}">
                            <small class="form-text text-muted">Displayed in the navigation bar and login page.</small>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="company_url" class="col-sm-3 col-form-label">Company URL</label>
                        <div class="col-sm-9">
                            <input type="url" name="company_url" id="company_url" class="form-control" value="{{ $settings['company_url'] ?? '' }}" placeholder="https://example.com">
                            <small class="form-text text-muted">Your company website URL.</small>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="logo_url" class="col-sm-3 col-form-label">Logo URL</label>
                        <div class="col-sm-9">
                            <input type="text" name="logo_url" id="logo_url" class="form-control" value="{{ $settings['logo_url'] ?? '' }}" placeholder="https://example.com/logo.png">
                            <small class="form-text text-muted">URL to your logo image, used in navigation and emails.</small>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="timezone" class="col-sm-3 col-form-label">Timezone</label>
                        <div class="col-sm-9">
                            <select name="timezone" id="timezone" class="form-control">
                                @foreach(['UTC','America/New_York','America/Chicago','America/Denver','America/Los_Angeles','America/Toronto','America/Sao_Paulo','Europe/London','Europe/Paris','Europe/Berlin','Europe/Amsterdam','Europe/Moscow','Asia/Tokyo','Asia/Shanghai','Asia/Kolkata','Asia/Dubai','Asia/Singapore','Australia/Sydney','Pacific/Auckland'] as $tz)
                                    <option value="{{ $tz }}" {{ ($settings['timezone'] ?? 'UTC') === $tz ? 'selected' : '' }}>{{ $tz }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="locale" class="col-sm-3 col-form-label">Default Locale</label>
                        <div class="col-sm-9">
                            <select name="locale" id="locale" class="form-control">
                                @foreach(['en' => 'English', 'es' => 'Español', 'fr' => 'Français', 'de' => 'Deutsch', 'pt' => 'Português', 'nl' => 'Nederlands', 'it' => 'Italiano', 'ja' => '日本語', 'zh' => '中文', 'ru' => 'Русский'] as $code => $name)
                                    <option value="{{ $code }}" {{ ($settings['locale'] ?? 'en') === $code ? 'selected' : '' }}>{{ $name }} ({{ $code }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- THEME TAB --}}
        {{-- ============================================================ --}}
        <div class="tab-pane fade" id="theme" role="tabpanel">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title"><i class="fas fa-palette mr-2"></i>Theme</h3>
                    <a href="{{ route('admin.themes.create') }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-plus mr-1"></i> Create Custom Theme
                    </a>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Select a theme for the client area. Built-in themes change the color palette, file themes can override views and components, and custom themes let you write your own CSS.</p>

                    <div class="row">
                        @foreach($themes as $key => $themeItem)
                        <div class="col-lg-4 col-md-6 mb-3">
                            <label class="d-block mb-0" style="cursor:pointer;">
                                <input type="radio" name="theme" value="{{ $key }}" class="d-none theme-radio" {{ $activeTheme === $key ? 'checked' : '' }}>
                                <div class="card mb-0 theme-card {{ $activeTheme === $key ? 'border-primary' : '' }}" style="border-width: 2px; transition: all 0.15s ease;">
                                    <div class="rounded-top overflow-hidden" style="height: 100px; background: {{ $themeItem['preview']['bg'] ?? '#131a20' }}; position: relative;">
                                        <div style="height: 28px; background: {{ $themeItem['preview']['nav'] ?? '#192029' }}; padding: 6px 12px; display: flex; align-items: center; gap: 6px;">
                                            <div style="width: 14px; height: 14px; border-radius: 3px; background: {{ $themeItem['preview']['accent'] ?? '#0891b2' }};"></div>
                                            <div style="width: 50px; height: 6px; border-radius: 2px; background: rgba(255,255,255,0.3);"></div>
                                            <div style="flex:1;"></div>
                                            <div style="width: 6px; height: 6px; border-radius: 50%; background: rgba(255,255,255,0.25);"></div>
                                            <div style="width: 6px; height: 6px; border-radius: 50%; background: rgba(255,255,255,0.25);"></div>
                                        </div>
                                        <div style="padding: 8px 12px; display: flex; gap: 6px;">
                                            <div style="flex: 1; height: 50px; border-radius: 4px; background: {{ $themeItem['preview']['card'] ?? '#2d3a45' }};"></div>
                                            <div style="flex: 1; height: 50px; border-radius: 4px; background: {{ $themeItem['preview']['card'] ?? '#2d3a45' }};"></div>
                                        </div>
                                        @if($activeTheme === $key)
                                            <div style="position: absolute; top: 6px; right: 6px; width: 20px; height: 20px; border-radius: 50%; background: {{ $themeItem['preview']['accent'] ?? '#0891b2' }}; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-check text-white" style="font-size: 10px;"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="card-body py-2 px-3">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h6 class="mb-0 font-weight-bold">{{ $themeItem['name'] }}</h6>
                                            <div class="d-flex align-items-center gap-1">
                                                @if(($themeItem['source'] ?? '') === 'built-in')
                                                    <span class="badge badge-secondary" style="font-size: 10px;">Built-in</span>
                                                @elseif(($themeItem['source'] ?? '') === 'file')
                                                    <span class="badge badge-info" style="font-size: 10px;">Installed from files</span>
                                                @elseif(($themeItem['source'] ?? '') === 'database')
                                                    <span class="badge badge-success" style="font-size: 10px;">Custom</span>
                                                @endif
                                            </div>
                                        </div>
                                        <small class="text-muted">{{ $themeItem['description'] }}</small>
                                        @if(($themeItem['source'] ?? '') === 'database' && !empty($themeItem['db_id']))
                                            <div class="mt-2 d-flex gap-1">
                                                <a href="{{ route('admin.themes.edit', $themeItem['db_id']) }}" class="btn btn-xs btn-outline-secondary" onclick="event.preventDefault(); window.location.href=this.href;">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <form method="POST" action="{{ route('admin.themes.destroy', $themeItem['db_id']) }}" class="d-inline" onsubmit="return confirm('Delete this theme?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-xs btn-outline-danger" onclick="event.stopPropagation();">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                        @if(($themeItem['source'] ?? '') === 'file' && !empty($themeItem['author']))
                                            <small class="text-muted d-block mt-1">by {{ $themeItem['author'] }}</small>
                                        @endif
                                    </div>
                                </div>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- MAIL / SMTP TAB --}}
        {{-- ============================================================ --}}
        <div class="tab-pane fade" id="mail" role="tabpanel">
            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-envelope mr-2"></i>Mail / SMTP Configuration</h3></div>
                <div class="card-body">
                    <div class="form-group row">
                        <label for="mail_driver" class="col-sm-3 col-form-label">Mail Driver</label>
                        <div class="col-sm-9">
                            <select name="mail_driver" id="mail_driver" class="form-control">
                                @foreach(['smtp' => 'SMTP', 'sendmail' => 'Sendmail', 'log' => 'Log (testing)'] as $val => $label)
                                    <option value="{{ $val }}" {{ ($settings['mail.driver'] ?? 'log') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="mail_host" class="col-sm-3 col-form-label">SMTP Host</label>
                        <div class="col-sm-9">
                            <input type="text" name="mail_host" id="mail_host" class="form-control" value="{{ $settings['mail.host'] ?? '' }}" placeholder="smtp.example.com">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="mail_port" class="col-sm-3 col-form-label">SMTP Port</label>
                        <div class="col-sm-9">
                            <input type="number" name="mail_port" id="mail_port" class="form-control" value="{{ $settings['mail.port'] ?? 587 }}" placeholder="587">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="mail_username" class="col-sm-3 col-form-label">SMTP Username</label>
                        <div class="col-sm-9">
                            <input type="text" name="mail_username" id="mail_username" class="form-control" value="{{ $settings['mail.username'] ?? '' }}" placeholder="user@example.com">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="mail_password" class="col-sm-3 col-form-label">SMTP Password</label>
                        <div class="col-sm-9">
                            <input type="password" name="mail_password" id="mail_password" class="form-control" value="{{ $settings['mail.password'] ?? '' }}" placeholder="Leave blank to keep current">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="mail_encryption" class="col-sm-3 col-form-label">Encryption</label>
                        <div class="col-sm-9">
                            <select name="mail_encryption" id="mail_encryption" class="form-control">
                                @foreach(['tls' => 'TLS', 'ssl' => 'SSL', '' => 'None'] as $val => $label)
                                    <option value="{{ $val }}" {{ ($settings['mail.encryption'] ?? 'tls') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="mail_from_address" class="col-sm-3 col-form-label">From Address</label>
                        <div class="col-sm-9">
                            <input type="email" name="mail_from_address" id="mail_from_address" class="form-control" value="{{ $settings['mail.from_address'] ?? '' }}" placeholder="noreply@example.com">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="mail_from_name" class="col-sm-3 col-form-label">From Name</label>
                        <div class="col-sm-9">
                            <input type="text" name="mail_from_name" id="mail_from_name" class="form-control" value="{{ $settings['mail.from_name'] ?? '' }}" placeholder="{{ config('app.name') }}">
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="button" id="test-email-btn" class="btn btn-outline-info">
                        <i class="fas fa-paper-plane mr-1"></i> Send Test Email
                    </button>
                    <span id="test-email-status" class="ml-2"></span>
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- BILLING TAB --}}
        {{-- ============================================================ --}}
        <div class="tab-pane fade" id="billing" role="tabpanel">
            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-file-invoice-dollar mr-2"></i>Billing</h3></div>
                <div class="card-body">
                    <div class="form-group row">
                        <label for="billing_invoice_prefix" class="col-sm-3 col-form-label">Invoice Number Prefix</label>
                        <div class="col-sm-9">
                            <input type="text" name="billing_invoice_prefix" id="billing_invoice_prefix" class="form-control" value="{{ $settings['billing.invoice_prefix'] ?? 'INV-' }}" placeholder="INV-">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="billing_currency_symbol" class="col-sm-3 col-form-label">Currency Symbol</label>
                        <div class="col-sm-9">
                            <input type="text" name="billing_currency_symbol" id="billing_currency_symbol" class="form-control" value="{{ $settings['billing.currency_symbol'] ?? '$' }}" placeholder="$" style="max-width: 100px;">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="billing_currency_code" class="col-sm-3 col-form-label">Currency Code</label>
                        <div class="col-sm-9">
                            <input type="text" name="billing_currency_code" id="billing_currency_code" class="form-control" value="{{ $settings['billing.currency_code'] ?? 'USD' }}" placeholder="USD" style="max-width: 120px;">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="billing_invoice_due_days" class="col-sm-3 col-form-label">Invoice Due Days</label>
                        <div class="col-sm-9">
                            <input type="number" name="billing_invoice_due_days" id="billing_invoice_due_days" class="form-control" value="{{ $settings['billing.invoice_due_days'] ?? 14 }}" min="1" style="max-width: 120px;">
                            <small class="form-text text-muted">Number of days before an invoice is considered overdue.</small>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="billing_auto_suspend_days" class="col-sm-3 col-form-label">Auto-suspend Days After Due</label>
                        <div class="col-sm-9">
                            <input type="number" name="billing_auto_suspend_days" id="billing_auto_suspend_days" class="form-control" value="{{ $settings['billing.auto_suspend_days'] ?? 3 }}" min="0" style="max-width: 120px;">
                            <small class="form-text text-muted">Days after due date before services are automatically suspended.</small>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Enable Auto-suspend</label>
                        <div class="col-sm-9">
                            <div class="custom-control custom-switch mt-2">
                                <input type="hidden" name="billing_auto_suspend" value="0">
                                <input type="checkbox" class="custom-control-input" id="billing_auto_suspend" name="billing_auto_suspend" value="1" {{ ($settings['billing.auto_suspend'] ?? '1') === '1' ? 'checked' : '' }}>
                                <label class="custom-control-label" for="billing_auto_suspend">Automatically suspend services with overdue invoices</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Enable Renewal Invoices</label>
                        <div class="col-sm-9">
                            <div class="custom-control custom-switch mt-2">
                                <input type="hidden" name="billing_renewal_invoices" value="0">
                                <input type="checkbox" class="custom-control-input" id="billing_renewal_invoices" name="billing_renewal_invoices" value="1" {{ ($settings['billing.renewal_invoices'] ?? '1') === '1' ? 'checked' : '' }}>
                                <label class="custom-control-label" for="billing_renewal_invoices">Automatically generate renewal invoices before service expiry</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- SECURITY TAB --}}
        {{-- ============================================================ --}}
        <div class="tab-pane fade" id="security" role="tabpanel">
            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-shield-alt mr-2"></i>Security</h3></div>
                <div class="card-body">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Allow Registration</label>
                        <div class="col-sm-9">
                            <div class="custom-control custom-switch mt-2">
                                <input type="hidden" name="security_allow_registration" value="0">
                                <input type="checkbox" class="custom-control-input" id="security_allow_registration" name="security_allow_registration" value="1" {{ ($settings['security.allow_registration'] ?? '1') === '1' ? 'checked' : '' }}>
                                <label class="custom-control-label" for="security_allow_registration">Allow new users to register accounts</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Force Email Verification</label>
                        <div class="col-sm-9">
                            <div class="custom-control custom-switch mt-2">
                                <input type="hidden" name="security_force_email_verification" value="0">
                                <input type="checkbox" class="custom-control-input" id="security_force_email_verification" name="security_force_email_verification" value="1" {{ ($settings['security.force_email_verification'] ?? '0') === '1' ? 'checked' : '' }}>
                                <label class="custom-control-label" for="security_force_email_verification">Require users to verify their email address before accessing the panel</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Require 2FA for Admins</label>
                        <div class="col-sm-9">
                            <div class="custom-control custom-switch mt-2">
                                <input type="hidden" name="security_require_2fa_admin" value="0">
                                <input type="checkbox" class="custom-control-input" id="security_require_2fa_admin" name="security_require_2fa_admin" value="1" {{ ($settings['security.require_2fa_admin'] ?? '0') === '1' ? 'checked' : '' }}>
                                <label class="custom-control-label" for="security_require_2fa_admin">Require two-factor authentication for admin accounts</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="security_login_rate_limit" class="col-sm-3 col-form-label">Login Rate Limit</label>
                        <div class="col-sm-9">
                            <div class="input-group" style="max-width: 200px;">
                                <input type="number" name="security_login_rate_limit" id="security_login_rate_limit" class="form-control" value="{{ $settings['security.login_rate_limit'] ?? 5 }}" min="1" max="60">
                                <div class="input-group-append"><span class="input-group-text">per minute</span></div>
                            </div>
                            <small class="form-text text-muted">Maximum failed login attempts before throttling.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- MAINTENANCE TAB --}}
        {{-- ============================================================ --}}
        <div class="tab-pane fade" id="maintenance" role="tabpanel">
            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-tools mr-2"></i>Maintenance</h3></div>
                <div class="card-body">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Maintenance Mode</label>
                        <div class="col-sm-9">
                            <div class="custom-control custom-switch mt-2">
                                <input type="hidden" name="maintenance_mode" value="0">
                                <input type="checkbox" class="custom-control-input" id="maintenance_mode" name="maintenance_mode" value="1" {{ ($settings['maintenance.mode'] ?? '0') === '1' ? 'checked' : '' }}>
                                <label class="custom-control-label" for="maintenance_mode">Enable maintenance mode (clients will see a maintenance page)</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="maintenance_message" class="col-sm-3 col-form-label">Maintenance Message</label>
                        <div class="col-sm-9">
                            <textarea name="maintenance_message" id="maintenance_message" class="form-control" rows="4" placeholder="We are currently performing scheduled maintenance. Please check back soon.">{{ $settings['maintenance.message'] ?? '' }}</textarea>
                            <small class="form-text text-muted">Message displayed to clients during maintenance.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- AUTOMATION TAB --}}
        {{-- ============================================================ --}}
        <div class="tab-pane fade" id="automation" role="tabpanel">
            <div class="card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-robot mr-2"></i>Cron Automation</h3></div>
                <div class="card-body">
                    <p class="text-muted mb-3">These commands run daily via the Laravel scheduler. Add <code>* * * * * cd {{ base_path() }} && php artisan schedule:run >> /dev/null 2>&1</code> to your server crontab.</p>
                    <table class="table table-bordered">
                        <thead><tr><th>Command</th><th>Description</th><th>Last Run</th><th>Action</th></tr></thead>
                        <tbody>
                            @php
                                $automations = [
                                    ['cmd' => 'billing:suspend-overdue', 'desc' => 'Suspend services with overdue invoices', 'key' => 'cron.suspend_overdue_last_run'],
                                    ['cmd' => 'billing:generate-renewals', 'desc' => 'Generate renewal invoices for active services', 'key' => 'cron.generate_renewals_last_run'],
                                    ['cmd' => 'billing:send-reminders', 'desc' => 'Send payment reminders for upcoming due invoices', 'key' => 'cron.send_reminders_last_run'],
                                ];
                            @endphp
                            @foreach($automations as $auto)
                                <tr>
                                    <td><code>{{ $auto['cmd'] }}</code></td>
                                    <td>{{ $auto['desc'] }}</td>
                                    <td>
                                        @php $lastRun = \App\Models\Setting::get($auto['key']); @endphp
                                        @if($lastRun)
                                            <span class="text-success"><i class="fas fa-check-circle mr-1"></i>{{ \Carbon\Carbon::parse($lastRun)->format('M d, Y H:i') }}</span>
                                        @else
                                            <span class="text-muted">Never</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.automation.run', $auto['cmd']) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-primary" onclick="return confirm('Run {{ $auto['cmd'] }} now?')"><i class="fas fa-play mr-1"></i> Run Now</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>{{-- /.tab-content --}}

    <div class="mb-4">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save Settings</button>
    </div>
</form>

<script>
// Theme card selection
document.querySelectorAll('.theme-radio').forEach(function(radio) {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.theme-card').forEach(function(card) {
            card.classList.remove('border-primary');
            card.style.borderColor = '';
            var check = card.querySelector('.fa-check');
            if (check) check.closest('div[style*="position: absolute"]')?.remove();
        });
        if (this.checked) {
            this.closest('label').querySelector('.theme-card').classList.add('border-primary');
        }
    });
});

// Persist active tab in URL hash
document.querySelectorAll('#settingsTabs a[data-toggle="tab"]').forEach(function(tab) {
    tab.addEventListener('shown.bs.tab', function(e) {
        history.replaceState(null, null, e.target.getAttribute('href'));
    });
});
var hash = window.location.hash;
if (hash) {
    var tab = document.querySelector('#settingsTabs a[href="' + hash + '"]');
    if (tab) tab.click();
}

// Send Test Email via AJAX
document.getElementById('test-email-btn')?.addEventListener('click', function() {
    var btn = this;
    var status = document.getElementById('test-email-status');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Sending...';
    status.innerHTML = '';

    fetch('{{ route("admin.settings.test-email") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({})
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            status.innerHTML = '<span class="text-success"><i class="fas fa-check mr-1"></i>' + data.message + '</span>';
        } else {
            status.innerHTML = '<span class="text-danger"><i class="fas fa-times mr-1"></i>' + (data.message || 'Failed to send test email.') + '</span>';
        }
    })
    .catch(function() {
        status.innerHTML = '<span class="text-danger"><i class="fas fa-times mr-1"></i>Network error. Please try again.</span>';
    })
    .finally(function() {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane mr-1"></i> Send Test Email';
    });
});
</script>

</x-admin-layout>
