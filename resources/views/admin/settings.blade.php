<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>System Settings</title>
    <link rel="stylesheet" href="{{ asset('css/mess.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard-modules.css') }}">
    <style>
        .settings-card{padding:24px;width:100%}
        .settings-card h2{margin:0 0 6px;font-size:16px}
        .settings-sub{margin:0 0 18px;color:var(--muted);font-size:12px}
        .settings-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
        .settings-field{display:grid;gap:6px}
        .settings-field.full{grid-column:1 / -1}
        .settings-field label{font-size:12px;font-weight:600;color:var(--ink)}
        .logo-upload-row{display:flex;align-items:center;gap:14px;flex-wrap:wrap}
        .logo-preview{width:46px;height:46px;border-radius:10px;border:1px solid var(--line);object-fit:contain;background:#fff;padding:4px}
        .settings-actions{margin-top:18px;display:flex;justify-content:flex-end}
        @media(max-width:980px){.settings-grid{grid-template-columns:repeat(2,1fr)}}
        @media(max-width:640px){.settings-grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="main modules-main">
    <header class="topbar">
        <div>
            <span class="crumb">Administration</span>
            <h1>Settings</h1>
        </div>
    </header>

    @if(session('success'))
        <div class="member-alert success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="member-alert" style="background:#fff0ed;color:#bd4336;border:1px solid #f4c7bf;padding:12px 16px;border-radius:9px;margin-bottom:16px">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="card settings-card">
        <h2>Mess &amp; Branding Configuration</h2>
        <p class="settings-sub">Manage site logo, sidebar title, version label, footer copyright, and contact details.</p>
        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="settings-grid">
                <div class="settings-field">
                    <label for="logo">Site Logo (Sidebar &amp; Login)</label>
                    <div class="logo-upload-row">
                        <img class="logo-preview" src="{{ $settings['logo_url'] }}" alt="Current logo">
                        <input id="logo" name="logo" type="file" accept="image/*,.svg,.ico">
                    </div>
                </div>
                <div class="settings-field">
                    <label for="favicon">Favicon (Browser Tab Icon)</label>
                    <div class="logo-upload-row">
                        <img class="logo-preview" src="{{ $settings['favicon_url'] }}" alt="Current favicon">
                        <input id="favicon" name="favicon" type="file" accept=".ico,image/*,.svg">
                    </div>
                </div>
                <div class="settings-field"></div>
                <div class="settings-field">
                    <label for="mess_name">Hostel / Mess Name</label>
                    <input id="mess_name" name="mess_name" value="{{ old('mess_name', $settings['mess_name']) }}" required>
                </div>
                <div class="settings-field">
                    <label for="brand_label">Sidebar Brand Label</label>
                    <input id="brand_label" name="brand_label" value="{{ old('brand_label', $settings['brand_label']) }}" required>
                </div>
                <div class="settings-field">
                    <label for="app_version">Sidebar Version Text</label>
                    <input id="app_version" name="app_version" value="{{ old('app_version', $settings['app_version']) }}" required>
                </div>
                <div class="settings-field">
                    <label for="copyright_text">Footer Copyright Text</label>
                    <input id="copyright_text" name="copyright_text" value="{{ old('copyright_text', $settings['copyright_text']) }}" required>
                </div>
                <div class="settings-field">
                    <label for="currency_symbol">Currency Symbol</label>
                    <input id="currency_symbol" name="currency_symbol" value="{{ old('currency_symbol', $settings['currency_symbol']) }}" required>
                </div>
                <div class="settings-field">
                    <label for="contact_phone">Admin / Manager Contact Phone</label>
                    <input id="contact_phone" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone']) }}" placeholder="e.g. 017XXXXXXXX">
                </div>
                <div class="settings-field full">
                    <label for="address">Hostel / Mess Address</label>
                    <input id="address" name="address" value="{{ old('address', $settings['address']) }}" placeholder="Enter address">
                </div>
            </div>
            <div class="settings-actions">
                <button class="button" type="submit">Save Settings</button>
            </div>
        </form>
    </section>
</main>
</body>
</html>
