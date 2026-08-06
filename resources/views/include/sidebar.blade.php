<style>
    /* Custom Sidebar Styling */
    .dlabnav {
        background: linear-gradient(180deg, #044b25 0%, #023319 100%) !important;
        box-shadow: 4px 0 20px rgba(0,0,0,0.1);
    }
    
    [data-sibebarbg="color_2"][data-theme-version="dark"] .dlabnav .metismenu > li > a, 
    [data-sibebarbg="color_2"] .dlabnav .metismenu > li > a,
    .dlabnav .metismenu > li > a {
        color: #ffffff !important;
        font-weight: 500;
        border-radius: 10px;
        margin: 5px 15px;
        padding: 12px 20px;
        transition: all 0.3s ease;
        background: transparent !important;
        box-shadow: none !important;
    }

    [data-sibebarbg="color_2"][data-theme-version="dark"] .dlabnav .metismenu > li > a i, 
    [data-sibebarbg="color_2"] .dlabnav .metismenu > li > a i,
    .dlabnav .metismenu > li > a i {
        color: #ffffff !important;
    }

    .dlabnav .metismenu > li:hover > a, 
    .dlabnav .metismenu > li.mm-active > a {
        background: rgba(220, 167, 37, 0.15) !important;
        color: #dca725 !important;
        box-shadow: inset 4px 0 0 #dca725 !important;
        border: none !important;
    }

    .dlabnav .metismenu > li:hover > a i,
    .dlabnav .metismenu > li.mm-active > a i {
        color: #dca725 !important;
    }

    .dlabnav .metismenu ul {
        background: transparent;
    }

    .dlabnav .metismenu ul li a {
        color: #ffffff !important;
        padding: 10px 20px 10px 50px;
        position: relative;
        transition: all 0.3s ease;
        opacity: 0.85;
    }

    .dlabnav .metismenu ul li a:hover,
    .dlabnav .metismenu ul li a.mm-active {
        color: #dca725 !important;
        opacity: 1;
        transform: translateX(5px);
    }

    .dlabnav .metismenu ul li a::before {
        content: '';
        position: absolute;
        left: 30px;
        top: 50%;
        transform: translateY(-50%);
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        transition: all 0.3s;
    }

    .dlabnav .metismenu ul li a:hover::before,
    .dlabnav .metismenu ul li a.mm-active::before {
        background: #dca725;
        box-shadow: 0 0 10px #dca725;
    }

    .nav-label {
        color: rgba(255, 255, 255, 0.3) !important;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 11px;
        padding-left: 25px !important;
        margin-top: 15px;
    }

    .nav-header {
        background: #044b25 !important;
        border-bottom: 1px solid rgba(255,255,255,0.05) !important;
    }
    
    /* Fix Hamburger (Toggle) Icon color */
    .nav-header .nav-control .hamburger .line {
        background-color: #ffffff !important;
    }
    .nav-header .nav-control .hamburger.is-active .line {
        background-color: #ffffff !important;
    }
    
    /* Fix Menu Dropdown Arrow Color */
    .dlabnav .metismenu .has-arrow:after {
        border-color: #ffffff !important;
    }

    /* Fix Mini Sidebar Hover Flyout */
    [data-sidebar-style="mini"] .dlabnav .metismenu > li:hover > a,
    .menu-toggle .dlabnav .metismenu > li:hover > a {
        background: #044b25 !important;
        border-radius: 0 10px 0 0 !important;
        box-shadow: 5px 0 15px rgba(0,0,0,0.2) !important;
        width: 260px !important;
    }
    
    [data-sidebar-style="mini"] .dlabnav .metismenu > li:hover > a .nav-text,
    .menu-toggle .dlabnav .metismenu > li:hover > a .nav-text {
        display: inline-block !important;
        white-space: nowrap !important;
        padding-left: 10px !important;
    }
    
    [data-sidebar-style="mini"] .dlabnav .metismenu > li:hover > ul,
    .menu-toggle .dlabnav .metismenu > li:hover > ul {
        background: #044b25 !important;
        box-shadow: 5px 5px 15px rgba(0,0,0,0.2) !important;
        border-radius: 0 0 10px 10px !important;
        width: 260px !important;
    }
</style>

<div class="dlabnav">
    <div class="dlabnav-scroll">
        <ul class="metismenu" id="menu">
            <li class="nav-label first">Main Menu</li>
            
            @if(Auth::user()->usertype == 'admin' || Auth::user()->can('view dashboard'))
            <li>
                <a class="ai-icon" href="{{ route('home') }}" aria-expanded="false">
                    <i class="la la-home"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            @endif

            @if(Auth::user()->usertype == 'admin' || Auth::user()->can('manage users'))
            <li>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="la la-users"></i>
                    <span class="nav-text">User Management</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('admin.users.index') }}">Users</a></li>
                    <li><a href="{{ route('admin.roles.index') }}">Roles</a></li>
                    <li><a href="{{ route('admin.permissions.index') }}">Permissions</a></li>
                </ul>
            </li>
            
            <li>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="la la-map-marker"></i>
                    <span class="nav-text">Locations Setup</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('admin.districts.index') }}">Districts</a></li>
                    <li><a href="{{ route('admin.talukas.index') }}">Talukas</a></li>
                    <li><a href="{{ route('admin.ucs.index') }}">Union Councils</a></li>
                    <li><a href="{{ route('admin.locations.import') }}">Bulk Import</a></li>
                </ul>
            </li>
            @endif

            @canany(['complaint-list', 'complaint-create'])
            <li>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="la la-bullhorn"></i>
                    <span class="nav-text">Complaints</span>
                </a>
                <ul aria-expanded="false">
                    @can('complaint-create')
                    <li><a href="{{ route('bhc-complaints-form') }}">Create Complaint</a></li>
                    @endcan
                    @can('complaint-list')
                    <li><a href="{{ route('bhc-complaints') }}">View Complaints</a></li>
                    @endcan
                </ul>
            </li>
            @endcanany
         
            @if(Auth::user()->usertype == 'admin' || Auth::user()->can('view reports'))
            <li>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="la la-bar-chart"></i>
                    <span class="nav-text">Reports</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('reports.date') }}">Reporting By Date</a></li>
                    <li><a href="{{ route('reports.location') }}">Reporting By Location</a></li>
                    <li><a href="{{ route('reports.status') }}">Reporting By Status</a></li>
                    <li><a href="{{ route('reports.category') }}">Reporting By Category</a></li>
                </ul>
            </li>
            @endif

        </ul>
    </div>
</div>
