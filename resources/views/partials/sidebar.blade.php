<style>
.desired-sidebar{display:block!important}.sidebar:not(.desired-sidebar){display:none!important}.desired-sidebar nav{max-height:calc(100vh - 170px);overflow-y:auto;scrollbar-width:thin;scrollbar-color:#d77b28 transparent;padding-right:4px}.desired-sidebar nav::-webkit-scrollbar{width:5px}.desired-sidebar nav::-webkit-scrollbar-thumb{background:#d77b28;border-radius:8px}.desired-sidebar nav p{margin-top:18px}.desired-sidebar .sidebar-brand-label{color:#1f2937!important;font-size:12px;font-weight:800;letter-spacing:.01em;text-shadow:0 1px 0 rgba(255,255,255,.75)}
</style>
<aside class="sidebar desired-sidebar">
    <button class="sidebar-toggle" id="desired-sidebar-toggle" type="button" aria-label="Collapse sidebar" aria-expanded="true" title="Collapse sidebar"><span aria-hidden="true">&#9776;</span></button>
    <div class="brand"><img src="{{ asset('assets/mess-logo.png') }}" alt="MessMate"><div><strong class="sidebar-brand-label">HOSTEL / MESS MANAGEMENT</strong></div></div>
    <nav>
        <p>MAIN MENU</p>
        <a class="{{ ($activeMenu ?? '') === 'dashboard' ? 'active' : '' }}" href="{{ route('dashboard') }}">▦ <span>Dashboard</span></a>
        <a class="{{ ($activeMenu ?? '') === 'monthly' ? 'active' : '' }}" href="{{ route('monthly-reports') }}">▣ <span>Monthly Report</span></a>
        <a class="{{ ($activeMenu ?? '') === 'daily' ? 'active' : '' }}" href="{{ route('daily-meals') }}">♆ <span>Daily Meal Management</span></a>
        <a class="{{ ($activeMenu ?? '') === 'bazar' ? 'active' : '' }}" href="{{ route('bazars') }}">♨ <span>Bazar Management</span></a>
        <a href="{{ route('dashboard') }}#financial-summary">৳ <span>Financial Management</span></a>
        <a href="{{ route('monthly-reports') }}">◉ <span>Due Payment</span></a>
        <a href="{{ route('dashboard') }}#financial-summary">♧ <span>Bua / Cook Bill</span></a>
        <p>MEMBER MANAGEMENT</p>
        <a class="{{ ($activeMenu ?? '') === 'members' ? 'active' : '' }}" href="{{ route('members.index') }}">♧ <span>All Members</span></a>
        <a href="{{ route('members.create') }}">♙ <span>Add Member</span></a>
        <a href="{{ route('members.index') }}">▥ <span>Member Report</span></a>
        <a href="{{ route('dashboard') }}#meal-menu">▣ <span>Meal Schedule</span></a>
        <p>COMMUNICATION</p>
        <a href="{{ route('dashboard') }}#notices">◯ <span>Messages</span></a>
        <a href="{{ route('dashboard') }}#notices">♧ <span>Notice & Events</span></a>
        <p>ADMINISTRATION</p>
        <a href="#">♧ <span>User Management</span></a>
        <a href="#">◉ <span>Role & Permissions</span></a>
        <a href="#">▥ <span>Activity Logs</span></a>
        <a href="#">⚙ <span>Settings</span></a>
    </nav>
    <div class="side-bottom"><form method="POST" action="{{ route('logout') }}" class="logout-form">@csrf<button class="logout-button" type="submit">↪ <span>Log out</span></button></form><div class="help">?<div><b>Need help?</b><small>View documentation</small></div>→</div><div class="version">MessMate v1.0.0 <span>● Online</span></div></div>
</aside>
<script>
const desiredToggle=document.getElementById('desired-sidebar-toggle');if(desiredToggle){const small=()=>window.matchMedia('(max-width: 750px)').matches;const desiredKey=small()?'messmate-sidebar-expanded-mobile':'messmate-sidebar-expanded-desktop';const setDesiredSidebar=expanded=>{document.body.classList.toggle('layout-expanded',expanded);document.body.classList.toggle('layout-collapsed',!expanded);desiredToggle.setAttribute('aria-expanded',String(expanded));desiredToggle.setAttribute('aria-label',expanded?'Collapse sidebar':'Expand sidebar');desiredToggle.title=expanded?'Collapse sidebar':'Expand sidebar';desiredToggle.querySelector('span').innerHTML=expanded?'&#9776;':'&#8250;';localStorage.setItem(desiredKey,expanded?'1':'0')};setDesiredSidebar((localStorage.getItem(desiredKey)??(small()?'0':'1'))==='1');desiredToggle.addEventListener('click',()=>setDesiredSidebar(!document.body.classList.contains('layout-expanded')))}
</script>
<script>
document.querySelectorAll('.desired-sidebar nav a').forEach(link=>{const label=link.textContent.trim();if(label.includes('Financial Management'))link.href='{{ route('financial.index') }}';if(label.includes('Meal Schedule'))link.href='{{ route('meal-schedule') }}';if(label.includes('Messages'))link.href='{{ route('admin.messages') }}';if(label.includes('Notice & Events'))link.href='{{ route('admin.notices') }}';if(label.includes('User Management')||label.includes('Role & Permissions')||label.includes('Settings'))link.href='{{ route('admin.users') }}';if(label.includes('Activity Logs'))link.href='{{ route('admin.logs') }}';});
</script>
