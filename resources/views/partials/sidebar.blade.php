<style>
.sidebar:not(.desired-sidebar){display:none!important}
.desired-sidebar{display:flex!important;flex-direction:column;position:fixed;top:0;left:0;width:250px;height:100vh;padding:25px 17px;border-right:1px solid #f0ece8;z-index:20;background:#fff;box-shadow:6px 0 24px rgba(75,50,25,.12);overflow:hidden;font-family:'IBM Plex Sans','DM Sans',sans-serif;transition:width .22s ease,padding .22s ease,box-shadow .22s ease}
.desired-sidebar .brand{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;background:transparent;border-radius:0;padding:34px 8px 20px;margin:0}
.desired-sidebar .brand img{width:64px;height:64px;object-fit:contain;flex-shrink:0}
.desired-sidebar .brand div{width:100%;text-align:center}
.desired-sidebar .sidebar-brand-label{display:block;max-width:210px;margin:0 auto;text-align:center;white-space:normal;color:#1f2937!important;font-family:Poppins,'Plus Jakarta Sans',sans-serif;font-size:16px;font-weight:800;line-height:1.25;letter-spacing:.02em;text-shadow:0 1px 0 rgba(255,255,255,.75)}
.desired-sidebar nav{flex:1;min-height:0;background:transparent;border-radius:0;padding:0 4px 12px 0;overflow-y:auto;scrollbar-width:thin;scrollbar-color:#d77b28 transparent}
.desired-sidebar nav::-webkit-scrollbar{width:5px}
.desired-sidebar nav::-webkit-scrollbar-thumb{background:#d77b28;border-radius:8px}
.desired-sidebar nav p{display:block!important;font-size:10px!important;color:#b2b1c1;font-weight:700;letter-spacing:1px;padding:0 12px;margin:18px 0 8px}
.desired-sidebar nav p:first-child{margin-top:4px}
.desired-sidebar nav a{display:flex;align-items:center;gap:13px;color:#87869a;text-decoration:none;padding:10px 11px;border-radius:6px;margin:2px 0;font-size:12px!important;font-weight:500;line-height:1.35;transition:background .15s ease,color .15s ease}
.desired-sidebar nav a.active,.desired-sidebar nav a:hover{background:#ff8b22;color:#fff;font-weight:600}
.desired-sidebar .side-bottom{margin-top:auto;padding:10px 4px 0;background:transparent}
.desired-sidebar .logout-form{margin:6px 0 0}
.desired-sidebar .logout-button{width:100%;display:flex;align-items:center;gap:10px;border:0;background:#fff2e6;color:#ff8b22;text-align:left;padding:12px;border-radius:11px;font:600 13px 'IBM Plex Sans','DM Sans',sans-serif;cursor:pointer;transition:background .15s ease}
.desired-sidebar .logout-button:hover{background:#ffe5cc}
.desired-sidebar .logout-button span{margin-left:0}
.desired-sidebar .version{font-size:10px;color:#b0afbd;padding:14px 6px 0}
.desired-sidebar .version span{float:right;color:#43b38a}
.desired-sidebar .sidebar-toggle{position:absolute;z-index:2;top:16px;right:16px;width:29px;height:29px;display:grid;place-items:center;border:1px solid #f3dfcd;border-radius:50%;background:#fff;color:#ff8b22;box-shadow:0 4px 12px #56381718;cursor:pointer;font-size:16px;line-height:1}
.desired-sidebar .sidebar-toggle:hover{background:#fff4ea}
.main{margin-left:250px;transition:margin-left .22s ease}
body.layout-collapsed .desired-sidebar{width:76px;padding-left:10px;padding-right:10px}
body.layout-collapsed .main{margin-left:76px}
body.layout-collapsed .desired-sidebar .sidebar-toggle{right:50%;transform:translateX(50%)}
body.layout-collapsed .desired-sidebar .brand{justify-content:center;padding:38px 0 20px}
body.layout-collapsed .desired-sidebar .brand img{width:38px;height:38px}
body.layout-collapsed .desired-sidebar .brand div,body.layout-collapsed .desired-sidebar nav p,body.layout-collapsed .desired-sidebar nav a span,body.layout-collapsed .desired-sidebar .side-bottom{display:none!important}
body.layout-collapsed .desired-sidebar nav a{justify-content:center;gap:0;padding:13px 7px;font-size:17px!important}
body.dark-mode .desired-sidebar{background:#22232e;border-right-color:#343542;color:#eeeef5}
body.dark-mode .desired-sidebar .sidebar-brand-label{color:#eeeef5!important}
body.dark-mode .desired-sidebar nav a{color:#b4b4c6}
body.dark-mode .desired-sidebar nav a.active,body.dark-mode .desired-sidebar nav a:hover{color:#fff}
body.dark-mode .desired-sidebar .sidebar-toggle{background:#292a37;border-color:#3a3b49}
@media(max-width:750px){
 .desired-sidebar{width:65px;padding:18px 8px}
 .desired-sidebar .brand img{width:38px;height:38px}
 .main{margin-left:65px}
 body.layout-collapsed .desired-sidebar{width:65px;padding:18px 8px}
 body.layout-collapsed .main{margin-left:65px}
 body.layout-expanded .desired-sidebar{width:250px;padding:25px 17px}
 body.layout-expanded .main{margin-left:250px}
 body.layout-expanded .desired-sidebar .brand{flex-direction:column;align-items:center;justify-content:center;padding:34px 8px 20px}
 body.layout-expanded .desired-sidebar .brand img{width:64px;height:64px}
 body.layout-expanded .desired-sidebar .brand div,body.layout-expanded .desired-sidebar nav p,body.layout-expanded .desired-sidebar nav a span,body.layout-expanded .desired-sidebar .side-bottom{display:block!important}
 body.layout-expanded .desired-sidebar nav a{justify-content:flex-start;gap:13px;padding:10px 11px;font-size:12px!important}
}
</style>
@php($brand = \App\Models\SystemSetting::branding())
<aside class="sidebar desired-sidebar">
    <button class="sidebar-toggle" id="desired-sidebar-toggle" type="button" aria-label="Collapse sidebar" aria-expanded="true" title="Collapse sidebar"><span aria-hidden="true">&#9776;</span></button>
    <div class="brand"><img src="{{ $brand['logo_url'] }}" alt="{{ $brand['mess_name'] }}"><div><strong class="sidebar-brand-label">{{ $brand['brand_label'] }}</strong></div></div>
    <nav>
        <p>MAIN MENU</p>
        <a class="{{ ($activeMenu ?? '') === 'dashboard' || request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">▦ <span>Dashboard</span></a>
        <a class="{{ ($activeMenu ?? '') === 'monthly' || request()->routeIs('monthly-reports') ? 'active' : '' }}" href="{{ route('monthly-reports') }}">▣ <span>Monthly Report</span></a>
        <a class="{{ ($activeMenu ?? '') === 'daily' || request()->routeIs('daily-meals*') ? 'active' : '' }}" href="{{ route('daily-meals') }}">♆ <span>Daily Meal Management</span></a>
        <a class="{{ ($activeMenu ?? '') === 'bazar' || request()->routeIs('bazars*') ? 'active' : '' }}" href="{{ route('bazars') }}">♨ <span>Bazar Management</span></a>
        <a class="{{ ($activeMenu ?? '') === 'financial' || request()->routeIs('financial.*') ? 'active' : '' }}" href="{{ route('financial.index') }}">৳ <span>Financial Management</span></a>
        <p>MEMBER MANAGEMENT</p>
        <a class="{{ ($activeMenu ?? '') === 'members' || request()->routeIs('members.*') ? 'active' : '' }}" href="{{ route('members.index') }}">♧ <span>All Members</span></a>
        <a href="{{ route('members.create') }}">♙ <span>Add Member</span></a>
        <a href="{{ route('members.index') }}">▥ <span>Member Report</span></a>
        <p>COMMUNICATION</p>
        <a class="{{ request()->routeIs('admin.messages') ? 'active' : '' }}" href="{{ route('admin.messages') }}">◯ <span>Messages</span></a>
        <a class="{{ request()->routeIs('admin.notices') ? 'active' : '' }}" href="{{ route('admin.notices') }}">♧ <span>Notice & Events</span></a>
        <p>ADMINISTRATION</p>
        <a class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users') }}">♧ <span>User Management</span></a>
        <a class="{{ request()->routeIs('admin.roles*') ? 'active' : '' }}" href="{{ route('admin.roles') }}">◉ <span>Role & Permissions</span></a>
        <a class="{{ request()->routeIs('admin.logs') ? 'active' : '' }}" href="{{ route('admin.logs') }}">▥ <span>Activity Logs</span></a>
        <a class="{{ request()->routeIs('admin.settings*') ? 'active' : '' }}" href="{{ route('admin.settings') }}">⚙ <span>Settings</span></a>
    </nav>
    <div class="side-bottom"><form method="POST" action="{{ route('logout') }}" class="logout-form">@csrf<button class="logout-button" type="submit">↪ <span>Log out</span></button></form><div class="version">{{ $brand['app_version'] }} <span>● Online</span></div></div>
</aside>
<script>
(()=>{let link=document.querySelector("link[rel~='icon']");if(!link){link=document.createElement('link');link.rel='icon';document.head.appendChild(link);}link.href=@json($brand['favicon_url']);const toggle=document.getElementById('desired-sidebar-toggle');if(!toggle)return;const small=()=>window.matchMedia('(max-width: 750px)').matches;const key=()=>small()?'messmate-sidebar-expanded-mobile':'messmate-sidebar-expanded-desktop';const setState=expanded=>{document.body.classList.toggle('layout-expanded',expanded);document.body.classList.toggle('layout-collapsed',!expanded);toggle.setAttribute('aria-expanded',String(expanded));toggle.setAttribute('aria-label',expanded?'Collapse sidebar':'Expand sidebar');toggle.title=expanded?'Collapse sidebar':'Expand sidebar';toggle.querySelector('span').innerHTML=expanded?'&#9776;':'&#8250;';localStorage.setItem(key(),expanded?'1':'0')};setState((localStorage.getItem(key())??(small()?'0':'1'))==='1');toggle.addEventListener('click',()=>setState(!document.body.classList.contains('layout-expanded')));})();
</script>
