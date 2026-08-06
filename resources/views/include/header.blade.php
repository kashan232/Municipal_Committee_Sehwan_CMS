<div class="nav-header">
    <a href="#" class="brand-logo" style="padding: 10px; display: flex; justify-content: center; align-items: center;">
        <img id="main-logo" src="{{ asset('logo.jpeg') }}" alt="Municipal Committee Sehwan" style="width: 90px; height: 90px; border-radius: 50%; box-shadow: 0 4px 10px rgba(0,0,0,0.3); transition: all 0.3s ease;">
    </a>
    <div class="nav-control">
        <div class="hamburger">
            <span class="line"></span><span class="line"></span><span class="line"></span>
        </div>
    </div>
</div>

<style>
    /* Shrink the logo when the sidebar is minimized */
    [data-sidebar-style="mini"] .nav-header .brand-logo #main-logo,
    .menu-toggle .nav-header .brand-logo #main-logo {
        width: 45px !important;
        height: 45px !important;
    }
    
    /* Ensure the logo fits on mobile screens too */
    @media (max-width: 767px) {
        .nav-header .brand-logo #main-logo {
            width: 50px !important;
            height: 50px !important;
        }
    }
</style>
