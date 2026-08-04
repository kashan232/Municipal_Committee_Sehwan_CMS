<div class="dlabnav">
    <div class="dlabnav-scroll">
        @if(Auth::check() && Auth::user()->usertype == 'admin')
        <ul class="metismenu" id="menu">
            <li class="nav-label first">Main Menu</li>
            <li>
                <a class="ai-icon" href="{{ route('home') }}" aria-expanded="false">
                    <i class="la la-home"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            <li>
                <a class="ai-icon" href="{{ route('agents') }}" aria-expanded="false">
                    <i class="la la-building"></i>
                    <span class="nav-text">Users</span>
                </a>
            </li>

            <li>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="la la-user"></i>
                    <span class="nav-text">Complaints</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('bhc-complaints') }}">BHC Complaints</a></li>
                    <li><a href="{{ route('extension-complaints') }}">Extension Complaints</a></li>
                    <li><a href="{{ route('bhc-registration-inquiry') }}">BHC Registration Inquiry</a></li>
                </ul>
            </li>
         

            <li>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="la la-signal"></i>
                    <span class="nav-text">Reports</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('Reporting-by-date') }}">Reporting By Date</a></li>
                    <li><a href="{{ route('Reporting-by-filters') }}">Reporting By Dist/Taluka</a></li>
                </ul>
            </li>

        </ul>
        @endif

        @if(Auth::check() && Auth::user()->usertype == 'Director_General')
        <ul class="metismenu" id="menu">
            <li class="nav-label first">Main Menu</li>
            <li>
                <a class="ai-icon" href="{{ route('home') }}" aria-expanded="false">
                    <i class="la la-home"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="la la-user"></i>
                    <span class="nav-text">Complaints</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('bhc-complaints') }}">BHC Complaints</a></li>
                    <li><a href="{{ route('extension-complaints') }}">Extension Complaints</a></li>
                    <li><a href="{{ route('bhc-registration-inquiry') }}">BHC Registration Inquiry</a></li>
                </ul>
            </li>
            <li>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="la la-signal"></i>
                    <span class="nav-text">Reports</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('Reporting-by-date') }}">Reporting By Date</a></li>
                    <li><a href="{{ route('Reporting-by-filters') }}">Reporting By Dist/Taluka</a></li>
                </ul>
            </li>

        </ul>
        @endif

        @if(Auth::check() && Auth::user()->usertype == 'Agent')
        <ul class="metismenu" id="menu">
            <li class="nav-label first">Main Menu</li>
            <li>
                <a class="ai-icon" href="{{ route('home') }}" aria-expanded="false">
                    <i class="la la-home"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            <li>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="la la-user"></i>
                    <span class="nav-text">BHC Complains</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('bhc-complaints-form') }}">Create Complain</a></li>
                    <li><a href="{{ route('bhc-complaints') }}">Complains</a></li>
                    <li><a href="{{ route('bhc-registration-inquiry') }}">BHC Registration Inquiry</a></li>
                </ul>
            </li>

             <li>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="la la-user"></i>
                    <span class="nav-text">Extension Complains</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('Ict-complaints-form') }}">Create Complain</a></li>
                    <li><a href="{{ route('extension-complaints') }}">Complains</a></li>

                </ul>
            </li>
            <li>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="la la-signal"></i>
                    <span class="nav-text">Reports</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('Reporting-by-date') }}">Reporting By Date</a></li>
                    <!-- <li><a href="{{ route('Reporting-by-districts') }}">Reporting By Districts</a></li> -->
                    <!-- <li><a href="{{ route('Reporting-by-search') }}">Reporting By CNIC</a></li> -->
                    <!-- <li><a href="{{ route('Reporting-by-type') }}">Reporting By Complaint Type</a></li> -->
                </ul>
            </li>
        </ul>
        @endif

        @if(Auth::check() && Auth::user()->usertype == 'DD')
        <ul class="metismenu" id="menu">
            <li class="nav-label first">Main Menu</li>
            <li>
                <a class="ai-icon" href="{{ route('home') }}" aria-expanded="false">
                    <i class="la la-home"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            <li>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="la la-user"></i>
                    <span class="nav-text">BHC Complains</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('bhc-complaints') }}">Complains</a></li>
                    <li><a href="{{ route('bhc-registration-inquiry') }}">BHC Registration Inquiry</a></li>
                </ul>
            </li>

             <li>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="la la-user"></i>
                    <span class="nav-text">Extension Complains</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('extension-complaints') }}">Complains</a></li>

                </ul>
            </li>
            <li>
                <a class="has-arrow" href="javascript:void()" aria-expanded="false">
                    <i class="la la-signal"></i>
                    <span class="nav-text">Reports</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('Reporting-by-date') }}">Reporting By Date</a></li>
                    <!-- <li><a href="{{ route('Reporting-by-districts') }}">Reporting By Districts</a></li> -->
                    <!-- <li><a href="{{ route('Reporting-by-search') }}">Reporting By CNIC</a></li> -->
                    <!-- <li><a href="{{ route('Reporting-by-type') }}">Reporting By Complaint Type</a></li> -->
                </ul>
            </li>
        </ul>
        @endif

    </div>
</div>