<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
.sidebar:not(.desired-sidebar){display:none!important}
.desired-sidebar{display:flex!important;flex-direction:column;position:fixed;top:0;left:0;width:250px;height:100vh;padding:14px 16px 18px;border-right:1px solid #f1ede8;z-index:20;background:#fff;box-shadow:4px 0 24px rgba(36,35,58,.06);overflow:hidden;font-family:'IBM Plex Sans','DM Sans',sans-serif;transition:width .22s ease,padding .22s ease,box-shadow .22s ease}
.desired-sidebar .brand{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;background:transparent;border-radius:0;border-bottom:1px solid #f3efe9;padding:6px 8px 14px;margin:0 0 6px}
.desired-sidebar .brand img{width:64px;height:64px;object-fit:contain;flex-shrink:0}
.desired-sidebar .brand div{width:100%;text-align:center}
.desired-sidebar .sidebar-brand-label{display:block;max-width:210px;margin:0 auto;text-align:center;white-space:normal;color:#1f2937!important;font-family:Poppins,'Plus Jakarta Sans',sans-serif;font-size:16px;font-weight:800;line-height:1.25;letter-spacing:.02em;text-shadow:0 1px 0 rgba(255,255,255,.75)}
.desired-sidebar nav{flex:1;min-height:0;background:transparent;border-radius:0;padding:4px 4px 12px 0;overflow-y:auto;scrollbar-width:thin;scrollbar-color:#e5a263 transparent}
.desired-sidebar nav::-webkit-scrollbar{width:5px}
.desired-sidebar nav::-webkit-scrollbar-thumb{background:#e5a263;border-radius:8px}
.desired-sidebar nav p{display:block!important;font-size:10px!important;color:#9ca3af;font-weight:700;letter-spacing:.08em;padding:0 12px;margin:16px 0 6px}
.desired-sidebar nav p:first-child{margin-top:4px}
.desired-sidebar nav a{display:flex;align-items:center;gap:11px;color:#6b7280;text-decoration:none;padding:10px 12px;border-radius:9px;margin:2px 0;font-size:13px!important;font-weight:500;line-height:1.35;transition:background .16s ease,color .16s ease,transform .12s ease,box-shadow .16s ease}
.desired-sidebar nav a i{font-size:15px;width:20px;text-align:center;flex-shrink:0;line-height:1}
.desired-sidebar nav a:hover{background:#fff4ea;color:#e86f09}
.desired-sidebar nav a.active{background:linear-gradient(135deg,#ff8b22,#f97316);color:#fff;font-weight:600;box-shadow:0 4px 12px rgba(255,139,34,.26)}
.desired-sidebar .side-bottom{margin-top:auto;padding:10px 2px 0;border-top:1px solid #f3efe9;background:transparent}
.desired-sidebar .logout-form{margin:4px 0 0}
.desired-sidebar .logout-button{width:100%;display:flex;align-items:center;justify-content:center;gap:8px;border:1px solid #ffe0c2;background:#fff5eb;color:#ea6c00;padding:11px 12px;border-radius:10px;font:600 13px 'IBM Plex Sans','DM Sans',sans-serif;cursor:pointer;transition:background .15s ease,border-color .15s ease}
.desired-sidebar .logout-button i{font-size:15px;line-height:1}
.desired-sidebar .logout-button:hover{background:#ffe8d2;border-color:#ffcf9e}
.desired-sidebar .logout-button span{margin-left:0}
.desired-sidebar .version{font-size:10px;color:#9ca3af;padding:12px 6px 0}
.desired-sidebar .version span{float:right;color:#22a06b;font-weight:600}
.desired-sidebar .sidebar-toggle{position:absolute;z-index:2;top:14px;right:14px;width:30px;height:30px;display:grid;place-items:center;border:1px solid #f3dfcd;border-radius:50%;background:#fff;color:#ff8b22;box-shadow:0 4px 12px rgba(86,56,23,.1);cursor:pointer;font-size:16px;line-height:1;transition:background .15s ease,transform .15s ease}
.desired-sidebar .sidebar-toggle:hover{background:#fff4ea;transform:scale(1.05)}
.main{margin-left:250px;transition:margin-left .22s ease}
body.layout-collapsed .desired-sidebar{width:76px;padding-left:10px;padding-right:10px}
body.layout-collapsed .main{margin-left:76px}
body.layout-collapsed .desired-sidebar .sidebar-toggle{right:50%;transform:translateX(50%)}
body.layout-collapsed .desired-sidebar .sidebar-toggle:hover{transform:translateX(50%) scale(1.05)}
body.layout-collapsed .desired-sidebar .brand{justify-content:center;padding:38px 0 16px}
body.layout-collapsed .desired-sidebar .brand img{width:38px;height:38px}
body.layout-collapsed .desired-sidebar .brand div,body.layout-collapsed .desired-sidebar nav p,body.layout-collapsed .desired-sidebar nav a span,body.layout-collapsed .desired-sidebar .side-bottom{display:none!important}
body.layout-collapsed .desired-sidebar nav a{justify-content:center;gap:0;padding:12px 7px;font-size:17px!important}
body.layout-collapsed .desired-sidebar nav a i{font-size:18px;width:auto}
body.dark-mode .desired-sidebar{background:#22232e;border-right-color:#343542;color:#eeeef5}
body.dark-mode .desired-sidebar .brand,body.dark-mode .desired-sidebar .side-bottom{border-color:#343542}
body.dark-mode .desired-sidebar .sidebar-brand-label{color:#eeeef5!important}
body.dark-mode .desired-sidebar nav a{color:#b4b4c6}
body.dark-mode .desired-sidebar nav a:hover{background:#2d2e3d;color:#ff9e44}
body.dark-mode .desired-sidebar nav a.active{background:linear-gradient(135deg,#ff8b22,#f97316);color:#fff}
body.dark-mode .desired-sidebar .sidebar-toggle{background:#292a37;border-color:#3a3b49}
body.dark-mode .desired-sidebar .logout-button{background:#2d2520;border-color:#4d3728;color:#ffa34d}
@media(max-width:750px){
 .desired-sidebar{width:65px;padding:18px 8px}
 .desired-sidebar .brand img{width:38px;height:38px}
 .main{margin-left:65px}
 body.layout-collapsed .desired-sidebar{width:65px;padding:18px 8px}
 body.layout-collapsed .main{margin-left:65px}
 body.layout-expanded .desired-sidebar{width:250px;padding:14px 16px 18px}
 body.layout-expanded .main{margin-left:250px}
 body.layout-expanded .desired-sidebar .brand{flex-direction:column;align-items:center;justify-content:center;padding:6px 8px 14px}
 body.layout-expanded .desired-sidebar .brand img{width:64px;height:64px}
 body.layout-expanded .desired-sidebar .brand div,body.layout-expanded .desired-sidebar nav p,body.layout-expanded .desired-sidebar nav a span,body.layout-expanded .desired-sidebar .side-bottom{display:block!important}
 body.layout-expanded .desired-sidebar nav a{justify-content:flex-start;gap:11px;padding:10px 12px;font-size:13px!important}
 body.layout-expanded .desired-sidebar nav a i{font-size:15px;width:20px}
}
</style>
@php($brand = \App\Models\SystemSetting::branding())
<aside class="sidebar desired-sidebar">
    <button class="sidebar-toggle" id="desired-sidebar-toggle" type="button" aria-label="Collapse sidebar" aria-expanded="true" title="Collapse sidebar"><i class="bi bi-list" aria-hidden="true"></i></button>
    <div class="brand"><img src="{{ $brand['logo_url'] }}" alt="{{ $brand['mess_name'] }}"><div><strong class="sidebar-brand-label">{{ $brand['brand_label'] }}</strong></div></div>
    <nav>
        <p>MAIN MENU</p>
        <a class="{{ ($activeMenu ?? '') === 'dashboard' || request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2-fill" aria-hidden="true"></i> <span>Dashboard</span></a>
        <a class="{{ ($activeMenu ?? '') === 'monthly' || request()->routeIs('monthly-reports') ? 'active' : '' }}" href="{{ route('monthly-reports') }}"><i class="bi bi-bar-chart-line-fill" aria-hidden="true"></i> <span>Monthly Report</span></a>
        <a class="{{ ($activeMenu ?? '') === 'daily' || request()->routeIs('daily-meals*') ? 'active' : '' }}" href="{{ route('daily-meals') }}"><i class="bi bi-calendar2-check-fill" aria-hidden="true"></i> <span>Daily Meal Management</span></a>
        <a class="{{ ($activeMenu ?? '') === 'bazar' || request()->routeIs('bazars*') ? 'active' : '' }}" href="{{ route('bazars') }}"><i class="bi bi-bag-check-fill" aria-hidden="true"></i> <span>Bazar Management</span></a>
        <a class="{{ ($activeMenu ?? '') === 'financial' || request()->routeIs('financial.*') ? 'active' : '' }}" href="{{ route('financial.index') }}"><i class="bi bi-wallet2" aria-hidden="true"></i> <span>Financial Management</span></a>
        <p>MEMBER MANAGEMENT</p>
        <a class="{{ ($activeMenu ?? '') === 'members' || request()->routeIs('members.*') ? 'active' : '' }}" href="{{ route('members.index') }}"><i class="bi bi-people-fill" aria-hidden="true"></i> <span>All Members</span></a>
        <a href="{{ route('members.create') }}"><i class="bi bi-person-plus-fill" aria-hidden="true"></i> <span>Add Member</span></a>
        <a href="{{ route('members.index') }}"><i class="bi bi-file-earmark-person-fill" aria-hidden="true"></i> <span>Member Report</span></a>
        <p>COMMUNICATION</p>
        <a class="{{ request()->routeIs('admin.messages') ? 'active' : '' }}" href="{{ route('admin.messages') }}"><i class="bi bi-chat-left-text-fill" aria-hidden="true"></i> <span>Messages</span></a>
        <a class="{{ request()->routeIs('admin.notices') ? 'active' : '' }}" href="{{ route('admin.notices') }}"><i class="bi bi-megaphone-fill" aria-hidden="true"></i> <span>Notice &amp; Events</span></a>
        <p>ADMINISTRATION</p>
        <a class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users') }}"><i class="bi bi-person-gear" aria-hidden="true"></i> <span>User Management</span></a>
        <a class="{{ request()->routeIs('admin.logs') ? 'active' : '' }}" href="{{ route('admin.logs') }}"><i class="bi bi-clock-history" aria-hidden="true"></i> <span>Activity Logs</span></a>
        <a class="{{ request()->routeIs('admin.settings*') ? 'active' : '' }}" href="{{ route('admin.settings') }}"><i class="bi bi-gear-fill" aria-hidden="true"></i> <span>Settings</span></a>
    </nav>
    <div class="side-bottom"><form method="POST" action="{{ route('logout') }}" class="logout-form">@csrf<button class="logout-button" type="submit"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> <span>Log out</span></button></form><div class="version">{{ $brand['app_version'] }} <span>● Online</span></div></div>
</aside>
<script>
(()=>{let link=document.querySelector("link[rel~='icon']");if(!link){link=document.createElement('link');link.rel='icon';document.head.appendChild(link);}link.href=@json($brand['favicon_url']);const toggle=document.getElementById('desired-sidebar-toggle');if(!toggle)return;const small=()=>window.matchMedia('(max-width: 750px)').matches;const key=()=>small()?'messmate-sidebar-expanded-mobile':'messmate-sidebar-expanded-desktop';const setState=expanded=>{document.body.classList.toggle('layout-expanded',expanded);document.body.classList.toggle('layout-collapsed',!expanded);toggle.setAttribute('aria-expanded',String(expanded));toggle.setAttribute('aria-label',expanded?'Collapse sidebar':'Expand sidebar');toggle.title=expanded?'Collapse sidebar':'Expand sidebar';const icon=toggle.querySelector('i');if(icon){icon.className=expanded?'bi bi-list':'bi bi-chevron-right';}localStorage.setItem(key(),expanded?'1':'0')};setState((localStorage.getItem(key())??(small()?'0':'1'))==='1');toggle.addEventListener('click',()=>setState(!document.body.classList.contains('layout-expanded')));})();
</script>
