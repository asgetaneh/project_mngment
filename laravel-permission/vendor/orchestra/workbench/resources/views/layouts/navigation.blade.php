<!-- Top Information Bar -->
<div style="background: #002d52; color: white; padding: 5px 60px; display: flex; justify-content: space-between; font-size: 11px; font-weight: bold;">
    <div>ICT Project Management System </div>
    <div>ictdo@ju.edu.et</div>
</div>

<!-- Main Navigation -->
<nav style="background: #fff; border-bottom: 1px solid #eee; padding: 15px 60px;">
    <div style="display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto;">
        
        <!-- Branding -->
        <div style="display: flex; align-items: center; gap: 15px;">
            <img src="https://ju.edu.et/wp-content/uploads/2021/05/logo.png" alt="JU Logo" style="height: 45px;">
            <div style="border-left: 2px solid #0067B8; padding-left: 15px;">
                <div style="font-weight: 900; font-size: 18px; color: #0067B8; line-height: 1;">JIMMA UNIVERSITY</div>
                <div style="font-size: 11px; color: #666; font-weight: bold; margin-top: 4px; text-transform: uppercase;">
                    ICT Development Directorate
                </div>
            </div>
        </div>

        <!-- Central Menu -->
        <ul style="display: flex; list-style: none; gap: 30px; margin: 0; padding: 0;">
            <li><a href="/" style="text-decoration: none; color: #333; font-size: 13px; font-weight: 700; text-transform: uppercase;">Home</a></li>
            <li><a href="#" style="text-decoration: none; color: #333; font-size: 13px; font-weight: 700; text-transform: uppercase;">About JU</a></li>
            <li><a href="#" style="text-decoration: none; color: #333; font-size: 13px; font-weight: 700; text-transform: uppercase;">Academics</a></li>
            <li><a href="#" style="text-decoration: none; color: #333; font-size: 13px; font-weight: 700; text-transform: uppercase;">ICT Services</a></li>
        </ul>

        <!-- Right Side: User Status (Buttons Removed) -->
        <div style="font-size: 13px; color: #666; font-weight: 600;">
            @auth
                {{ Auth::user()->name }}
            @else
                Portal Guest
            @endauth
        </div>
    </div>
</nav>

<!-- Breadcrumb / Page Title Area -->
<div style="background: #fafafa; padding: 30px 60px; border-bottom: 1px solid #f0f0f0;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <h1 style="margin: 0; font-size: 36px; font-weight: 800; color: #1a1a1a;">Log In</h1>
        <div style="font-size: 13px; color: #888; margin-top: 10px; font-weight: 500;">
            Home &nbsp;>&nbsp; ICT Development Office &nbsp;>&nbsp; <span style="color: #0067B8;">Log In</span>
        </div>
    </div>
</div>