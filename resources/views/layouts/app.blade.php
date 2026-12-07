<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', \App\Models\Setting::get('seo_meta_title', 'SkillLearner — Build Skill, Build Future'))</title>
    <meta name="description" content="@yield('meta_description', \App\Models\Setting::get('seo_meta_description', 'SkillLearner is India\'s premier digital education and affiliate platform empowering students with practical high-income skills.'))">
    <meta name="keywords" content="@yield('meta_keywords', \App\Models\Setting::get('seo_meta_keywords', 'affiliate marketing, digital skills, online courses, career growth, skilllearner'))">

    @if($gaId = \App\Models\Setting::get('google_analytics_id'))
        <!-- Google Analytics 4 -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $gaId }}');
        </script>
    @endif

    @if($pixelId = \App\Models\Setting::get('meta_pixel_id'))
        <!-- Meta Pixel Code -->
        <script>
            !function(f,b,e,v,n,t,s)
            {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};
            if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
            n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t,s)}(window, document,'script',
            'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '{{ $pixelId }}');
            fbq('track', 'PageView');
        </script>
    @endif

    {!! \App\Models\Setting::get('header_scripts', '') !!}

    <!-- Favicon & Browser Tab Icons -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset(\App\Models\Setting::get('site_favicon', 'favicon.png')) }}?v=3">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset(\App\Models\Setting::get('site_favicon', 'favicon.png')) }}?v=3">
    <link rel="shortcut icon" type="image/png" href="{{ asset(\App\Models\Setting::get('site_logo', 'images/logo.png')) }}?v=3">
    <link rel="apple-touch-icon" href="{{ asset(\App\Models\Setting::get('site_logo', 'images/logo.png')) }}?v=3">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-body: #070a12;
            --bg-card: rgba(15, 23, 42, 0.75);
            --bg-card-hover: rgba(30, 41, 59, 0.85);
            --border-glass: rgba(255, 255, 255, 0.08);
            --border-accent: rgba(5, 179, 150, 0.35);
            --text-title: #f8fafc;
            --text-body: #94a3b8;
            --primary: #05B396;
            --primary-gradient: linear-gradient(135deg, #05B396 0%, #048873 100%);
            --secondary-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
            --success: #10b981;
            --gold: #f59e0b;
            --danger: #ef4444;
            --radius-md: 14px;
            --radius-lg: 22px;
            --shadow-glow: 0 0 35px rgba(5, 179, 150, 0.25);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
        html, body { 
            /* background-color: var(--bg-body);  */
            /* color: var(--text-title);  */
            line-height: 1.6; 
            overflow-x: hidden !important; 
            max-width: 100vw !important;
            width: 100%;
            position: relative;
        }
        .glass { background: var(--bg-card); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); border: 1px solid var(--border-glass); border-radius: var(--radius-md); }
        
        /* Navigation Bar (Fixed Top) */
        header.nav { 
            position: fixed; 
            top: 0; 
            left: 0;
            right: 0;
            z-index: 1050; 
            height: 66px;
            padding: 0 2.5rem; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-bottom: 1px solid #f1f5f9; 
            background: #ffffff; 
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03);
            width: 100%;
            max-width: 100vw;
            box-sizing: border-box;
        }

        body {
            padding-top: 66px;
        }

        .brand { display: flex; align-items: center; gap: 8px; text-decoration: none; flex-shrink: 0; }
        .brand-logo-img { width: auto; max-width: 220px; object-fit: contain; display: block; }
        
        nav.menu { display: flex; gap: 1.8rem; align-items: center; }
        nav.menu > a { 
            color: #334155; 
            text-decoration: none; 
            font-size: 0.95rem; 
            font-weight: 600; 
            transition: color 0.2s ease; 
        }
        nav.menu > a:hover, nav.menu > a.active { color: #05B396; }

        /* Course Package Dropdown (Desktop Hover) */
        .nav-dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-trigger {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #334155;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            padding: 0.5rem 0;
            transition: all 0.2s ease;
        }

        .dropdown-trigger:hover {
            color: #05B396;
        }

        .dropdown-trigger svg.chevron {
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            stroke: #05B396;
        }

        .nav-dropdown:hover .dropdown-trigger svg.chevron {
            transform: rotate(180deg);
        }

        .dropdown-menu-box {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 210px;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.15), 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 0.9rem 0;
            margin-top: 0.4rem;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 1000;
            border: 1px solid #f1f5f9;
        }

        .nav-dropdown:hover .dropdown-menu-box {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item-link {
            display: block;
            padding: 0.65rem 1.4rem;
            color: #0f172a;
            font-size: 0.92rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-decoration: none;
            transition: all 0.15s ease;
        }

        .dropdown-item-link:hover {
            background: #f0fdfa;
            color: #05B396;
            padding-left: 1.6rem;
        }

        /* Top Right Icons & User Pill (Matches Home Page Emerald Theme) */
        .sl-circle-badge {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 2px solid #05B396;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(5, 179, 150, 0.08);
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(5, 179, 150, 0.18);
            transition: transform 0.2s;
            flex-shrink: 0;
        }

        .sl-circle-badge:hover {
            transform: scale(1.06);
        }

        /* User Profile Pill Button */
        .user-menu-wrapper {
            position: relative;
            flex-shrink: 0;
        }

        .user-pill-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 14px 4px 5px;
            border-radius: 50px;
            border: 1.5px solid #05B396;
            background: #ffffff;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(5, 179, 150, 0.15);
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .user-pill-btn:hover {
            box-shadow: 0 4px 15px rgba(5, 179, 150, 0.25);
            transform: translateY(-1px);
        }

        .user-pill-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid rgba(5, 179, 150, 0.4);
        }

        .user-pill-name {
            color: #05B396;
            font-weight: 700;
            font-size: 0.92rem;
            white-space: nowrap;
        }

        /* Profile SVG Button (Guest Account Direct Link to Login) */
        .profile-svg-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1.5px solid #05B396;
            background: #05B396;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(5, 179, 150, 0.28);
            transition: all 0.2s ease;
            text-decoration: none;
            padding: 0;
            flex-shrink: 0;
        }

        .profile-svg-btn:hover {
            background: #048873;
            border-color: #048873;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(5, 179, 150, 0.35);
            transform: translateY(-1px);
        }

        .profile-svg-btn svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
            transition: stroke 0.2s ease;
        }

        /* Website Nav Toggle Button (Mobile Logged In) */
        .website-nav-toggle-btn {
            display: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1.5px solid rgba(5, 179, 150, 0.4);
            background: #f0fdfa;
            color: #05B396;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            padding: 0;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(5, 179, 150, 0.15);
        }

        .website-nav-toggle-btn:hover, .website-nav-toggle-btn.active {
            background: #05B396;
            color: #ffffff;
            border-color: #05B396;
            box-shadow: 0 4px 14px rgba(5, 179, 150, 0.28);
        }

        /* User Dropdown Card */
        .user-dropdown-card {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            min-width: 200px;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12), 0 2px 8px rgba(0, 0, 0, 0.04);
            border: 1px solid #f1f5f9;
            padding: 0.6rem 0;
            z-index: 1065;
            display: none;
            animation: fadeInDown 0.2s ease;
        }

        .user-dropdown-card.active {
            display: block;
        }

        .dropdown-link-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.65rem 1.4rem;
            color: #334155;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
        }

        .dropdown-link-item:hover {
            background: #f0fdfa;
            color: #05B396;
        }

        .dropdown-link-item svg {
            color: #64748b;
            transition: color 0.15s;
            flex-shrink: 0;
        }

        .dropdown-link-item:hover svg {
            color: #05B396;
        }

        /* ==========================================================
           MOBILE TOGGLE BUTTON & SLIDE-IN DRAWERS (LEFT & RIGHT)
           ========================================================== */
        .mobile-toggle {
            display: none;
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 6px;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 5px;
            z-index: 1060;
            position: relative;
            pointer-events: auto;
            width: 38px;
            height: 38px;
            border-radius: 8px;
            transition: background 0.2s;
        }

        .mobile-toggle:hover {
            background: rgba(5, 179, 150, 0.08);
        }

        .mobile-toggle .bar {
            width: 22px;
            height: 2.5px;
            background-color: #0f172a;
            border-radius: 2px;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .mobile-portal-toggle-btn {
            display: none;
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 2px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: transform 0.15s ease;
            flex-shrink: 0;
        }

        .mobile-portal-toggle-btn:active {
            transform: scale(0.92);
        }

        /* Hamburger to X Transformation */
        .mobile-toggle.active .bar:nth-child(1) { 
            transform: translateY(7.5px) rotate(45deg); 
            background-color: #05B396; 
        }
        .mobile-toggle.active .bar:nth-child(2) { 
            opacity: 0; 
            transform: scale(0.2); 
        }
        .mobile-toggle.active .bar:nth-child(3) { 
            transform: translateY(-7.5px) rotate(-45deg); 
            background-color: #05B396; 
        }

        .mobile-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            z-index: 1040;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .mobile-overlay.active { 
            opacity: 1; 
            visibility: visible; 
            pointer-events: auto; 
        }

        .mobile-drawer {
            position: fixed;
            top: 0;
            width: 86%;
            max-width: 320px;
            height: 100vh;
            background: #ffffff;
            z-index: 1050;
            padding: 1.2rem 1.2rem 2.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Left Side Drawer: Main Website Navigation (Matches User Image) */
        .mobile-drawer-left {
            left: -340px;
            right: auto;
            border-right: 1px solid #e2e8f0;
            transition: left 0.32s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 15px 0 40px rgba(0, 0, 0, 0.18);
        }
        .mobile-drawer-left.active {
            left: 0;
        }

        /* Right Side Drawer: Student Portal / Account */
        .mobile-drawer-right {
            right: -340px;
            left: auto;
            border-left: 1px solid #e2e8f0;
            transition: right 0.32s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: -15px 0 40px rgba(0, 0, 0, 0.18);
        }
        .mobile-drawer-right.active {
            right: 0;
        }

        /* Mobile Portal Link Items */
        .mobile-portal-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.65rem 0.9rem;
            color: #334155;
            font-size: 0.92rem;
            font-weight: 600;
            text-decoration: none;
            border-radius: 10px;
            border-left: 3px solid transparent;
            transition: all 0.15s ease;
        }

        .mobile-portal-link .mob-icon {
            width: 18px;
            height: 18px;
            color: #64748b;
            flex-shrink: 0;
            transition: color 0.15s ease;
        }

        .mobile-portal-link:hover, .mobile-portal-link.active {
            background: #f0fdfa;
            color: #05B396;
            font-weight: 700;
            border-left-color: #05B396;
        }

        .mobile-portal-link:hover .mob-icon, .mobile-portal-link.active .mob-icon {
            color: #05B396;
        }

        .mobile-portal-link .mob-badge-pill {
            margin-left: auto;
            font-size: 0.68rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 10px;
            background: rgba(5, 179, 150, 0.12);
            color: #05B396;
            white-space: nowrap;
        }

        .mobile-portal-link .mob-badge-pill.super {
            background: rgba(124, 58, 237, 0.14);
            color: #7c3aed;
        }

        .mobile-nav-link {
            color: #334155;
            font-size: 0.95rem;
            font-weight: 700;
            text-decoration: none;
            padding: 0.65rem 0.5rem;
            border-bottom: 1px solid #f1f5f9;
            display: block;
        }

        .mobile-nav-link:hover, .mobile-nav-link.active { color: #05B396; }

        .mobile-accordion-btn {
            width: 100%;
            background: transparent;
            border: none;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            font-size: 0.95rem;
            font-weight: 700;
            padding: 0.65rem 0.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            text-align: left;
        }

        .mobile-accordion-btn svg { transition: transform 0.25s ease; stroke: #05B396; }
        .mobile-accordion-btn.open svg { transform: rotate(180deg); }

        .mobile-accordion-content {
            display: none;
            flex-direction: column;
            background: #f8fafc;
            border-radius: 10px;
            margin: 0.3rem 0 0.6rem;
            padding: 0.4rem 0;
        }

        .mobile-accordion-content.open { display: flex; }

        .mobile-sub-item {
            padding: 0.55rem 1.2rem;
            color: #0f172a;
            font-size: 0.88rem;
            font-weight: 800;
            text-decoration: none;
        }

        .mobile-sub-item:hover { color: #05B396; }

        /* Buttons & Utility */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 0.65rem 1.4rem; font-size: 0.95rem; font-weight: 700; border-radius: 10px; cursor: pointer; text-decoration: none; border: none; transition: all 0.25s ease; }
        .btn-primary { background: #05B396; color: #fff; }
        .btn-secondary { background: rgba(0, 0, 0, 0.05); color: #000; border: 1px solid rgba(0,0,0,0.1); }
        .btn-success { background: var(--secondary-gradient); color: #fff; }

        .container { max-width: 1200px; margin: 0 auto; padding: 4rem 2rem; }
        .text-gradient { background: linear-gradient(135deg, #05B396 0%, #0284c7 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero-title { font-size: clamp(2.2rem, 5.5vw, 3.8rem); font-weight: 800; line-height: 1.15; letter-spacing: -1.5px; margin-bottom: 1.4rem; color: #0B4F4A; }
        .hero-title .title-skill { color: #0B4F4A; }
        .hero-title .title-future { color: #0A6B5C; }
        .hero-subtitle { color: #000000 !important; font-weight: 700 !important; font-size: 1.25rem; max-width: 720px; margin: 0 auto 2.5rem; }
        .hero-image-wrapper { margin-top: 3.5rem; display: flex; justify-content: center; }
        .hero-tree-img { width: 100%; max-width: 950px; height: auto; border-radius: 18px; object-fit: contain; }

        /* Modals */
        .modal { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0, 0, 0, 0.7); display: none; align-items: center; justify-content: center; z-index: 9999; padding: 1rem; }
        .modal.active { display: flex; }
        .modal-box { width: 100%; max-width: 520px; padding: 2.2rem; border-radius: 16px; position: relative; background: #ffffff; border: 1px solid #e2e8f0; }
        .close-btn { position: absolute; top: 20px; right: 20px; background: transparent; border: none; color: #64748b; font-size: 1.6rem; cursor: pointer; }
        .form-group { margin-bottom: 1.2rem; }
        .form-group label { display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 0.4rem; }
        .form-control { width: 100%; padding: 0.8rem 1rem; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 8px; color: #0f172a; font-size: 0.95rem; outline: none; }
        .form-control:focus { border-color: #05B396; box-shadow: 0 0 0 3px rgba(5, 179, 150, 0.15); }

        .nav-right-actions {
            display: flex;
            gap: 0.85rem;
            align-items: center;
        }

        .why-sl-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 35px -5px rgba(0, 0, 0, 0.08), 0 10px 12px -6px rgba(0, 0, 0, 0.04) !important;
        }

        /* Responsive Breakpoints */
        @media (max-width: 992px) {
            header.nav { 
                padding: 0.65rem 1rem; 
                width: 100% !important;
                max-width: 100vw !important;
                box-sizing: border-box !important;
            }
            body {
                padding-top: 60px;
            }
            nav.menu { display: none; }
            .mobile-toggle { display: flex; }
            .mobile-portal-toggle-btn { display: flex !important; }
            .container { padding: 2.2rem 1rem; }
            .why-sl-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 1.25rem !important;
            }
            /* Elements hidden on mobile view per user request */
            .user-menu-wrapper { display: none !important; }
            .sl-circle-badge { display: none !important; }
            .website-nav-toggle-btn { display: none !important; }
        }

        @media (max-width: 640px) {
            body {
                padding-top: 54px;
            }
            .why-sl-grid {
                grid-template-columns: 1fr !important;
                gap: 1.1rem !important;
            }
            .hero { padding: 3rem 1.25rem 2rem !important; }
            .hero-title { font-size: 2.2rem !important; line-height: 1.2 !important; letter-spacing: -0.8px !important; margin-bottom: 1rem !important; }
            .hero-subtitle { font-size: 1.05rem !important; margin-bottom: 1.8rem !important; }
            .hero-image-wrapper { margin-top: 2rem !important; }
            .hero-tree-img { border-radius: 12px !important; }
            header.nav { 
                padding: 0.5rem 0.65rem !important; 
                width: 100% !important;
                max-width: 100vw !important;
                box-sizing: border-box !important;
                overflow: hidden !important;
            }
            .brand-logo-img { max-width: 125px; }
            .nav-right-actions { gap: 0.4rem !important; flex-shrink: 0; }
            .sl-circle-badge { display: none !important; }
            .website-nav-toggle-btn { display: none !important; }
            .user-menu-wrapper { display: none !important; }
            .profile-svg-btn { width: 32px; height: 32px; }
            .user-dropdown-card { right: 0; min-width: 195px; }
        }

        @media (max-width: 380px) {
            body {
                padding-top: 50px;
            }
            .hero-title { font-size: 1.85rem !important; letter-spacing: -0.5px !important; }
            .hero-subtitle { font-size: 0.95rem !important; }
            header.nav { padding: 0.45rem 0.5rem !important; }
            .brand-logo-img { max-width: 105px; }
            .nav-right-actions { gap: 0.25rem !important; }
            .user-menu-wrapper { display: none !important; }
            .mobile-toggle { width: 32px; height: 32px; padding: 4px; }
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        body.is-portal-page {
            background-color: #f8fafc !important;
            color: #0f172a;
        }

        /* Modern High-End Dark Footer matching Reference Design */
        .site-footer {
            background: #000000;
            color: #e2e8f0;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding: 4.5rem 1.5rem 2rem;
            position: relative;
            z-index: 10;
            margin-top: 4rem;
        }
        .site-footer .footer-container {
            max-width: 1240px;
            margin: 0 auto;
        }
        .site-footer .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr 1.35fr;
            gap: 3rem;
            align-items: start;
        }
        .site-footer .footer-col-title {
            color: #ffffff;
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: -0.3px;
            margin: 0 0 8px 0;
        }
        .site-footer .footer-accent-bar {
            width: 42px;
            height: 3px;
            background: #0A6B5C;
            border-radius: 2px;
            margin-bottom: 1.4rem;
        }
        .site-footer .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
        }
        .site-footer .footer-link {
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.94rem;
            font-weight: 500;
            transition: color 0.2s ease, transform 0.2s ease;
            display: inline-block;
        }
        .site-footer .footer-link:hover {
            color: #0A6B5C;
            transform: translateX(4px);
        }
        .site-footer .contact-list {
            display: flex;
            flex-direction: column;
            gap: 1.35rem;
        }
        .site-footer .contact-item {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .site-footer .contact-icon-bubble {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #0A6B5C;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(10, 107, 92, 0.35);
        }
        .site-footer .contact-title {
            color: #ffffff;
            font-size: 0.98rem;
            font-weight: 800;
            line-height: 1.2;
        }
        .site-footer .contact-value {
            color: #94a3b8;
            font-size: 0.9rem;
            margin-top: 3px;
            text-decoration: none;
            display: block;
            transition: color 0.2s ease;
        }
        .site-footer .contact-value:hover {
            color: #ffffff;
        }
        .site-footer .footer-bottom {
            margin-top: 3.5rem;
            padding-top: 1.8rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            color: #64748b;
            font-size: 0.88rem;
        }

        @media (max-width: 992px) {
            .site-footer .footer-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 2.5rem;
            }
        }
        @media (max-width: 640px) {
            .site-footer {
                padding: 3.5rem 1.25rem 2rem;
            }
            .site-footer .footer-grid {
                grid-template-columns: 1fr;
                gap: 2.2rem;
            }
            .site-footer .footer-bottom {
                flex-direction: column;
                text-align: center;
                gap: 0.75rem;
            }
        }

        /* Pagination SVG Safeguard (Prevents unbound SVG expansion) */
        nav[role="navigation"] svg,
        svg.w-5,
        svg.h-5,
        .w-5,
        .h-5 {
            width: 16px !important;
            height: 16px !important;
            max-width: 16px !important;
            max-height: 16px !important;
            min-width: 16px !important;
            min-height: 16px !important;
            display: inline-block !important;
            vertical-align: middle !important;
            flex-shrink: 0 !important;
        }
    </style>
    @php
        $isPortalOrAdmin = request()->is('admin*') || request()->is('my-courses*') || request()->is('dashboard*') || request()->is('profile*') || request()->is('kyc*') || request()->is('affiliate*') || request()->is('*referral*') || request()->is('marketing*') || request()->is('my-payout*') || request()->is('leaderboard*') || request()->is('qualification*') || request()->is('social-community*') || request()->is('webinars*') || request()->is('live-offers*') || request()->is('videos*');
    @endphp
    @if ($isPortalOrAdmin)
        <meta name="robots" content="noindex, nofollow">
    @endif
    @include('portal.styles')
    @stack('styles')
</head>
<body class="{{ $isPortalOrAdmin ? 'is-portal-page' : '' }}">

    <!-- Super Admin Impersonation Alert Banner -->
    @if(session()->has('impersonated_by'))
        <div style="background: linear-gradient(135deg, #e11d48 0%, #be123c 100%); color: #ffffff; padding: 10px 24px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 99999; box-shadow: 0 4px 15px rgba(225, 29, 72, 0.35); font-size: 0.88rem; border-bottom: 2px solid #fda4af;">
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <span style="background: rgba(255,255,255,0.22); padding: 3px 8px; border-radius: 4px; font-weight: 800; font-size: 0.72rem; letter-spacing: 0.5px; text-transform: uppercase;">
                    ⚡ Impersonation Active
                </span>
                <span>
                    Logged in as: <strong>{{ auth()->user()?->name ?? session('user.name') }}</strong> 
                    <span style="opacity: 0.85;">({{ auth()->user()?->email ?? session('user.email') }})</span>
                    — Role: <strong>{{ strtoupper(auth()->user()?->role ?? session('user.role', 'user')) }}</strong>
                </span>
            </div>
            <a href="{{ route('admin.impersonate.leave') }}" style="background: #ffffff; color: #e11d48; font-weight: 800; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-size: 0.82rem; box-shadow: 0 2px 8px rgba(0,0,0,0.18); display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; transition: all 0.2s ease;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Exit to Super Admin
            </a>
        </div>
    @endif

    <!-- Notification Alert Banners -->
    @if(session('alert') === 'sale_added')
        <div style="background: var(--success); color: #fff; text-align: center; padding: 10px; font-weight: 700; font-size: 0.95rem;">
            🎉 Congratulations! New Direct Commission of ₹2,200 credited to your wallet!
        </div>
    @elseif(session('alert') === 'payout_success')
        <div style="background: var(--success); color: #fff; text-align: center; padding: 10px; font-weight: 700; font-size: 0.95rem;">
            ✅ Payout request submitted! Your funds will be transferred to your account within 24 hours.
        </div>
    @elseif(session('alert') === 'welcome')
        {{-- <div style="background: #05B396; color: #fff; text-align: center; padding: 10px; font-weight: 700; font-size: 0.95rem;">
            🚀 Welcome to SkillLearner! Your student dashboard is ready and all courses are unlocked.
        </div> --}}
    @endif

    <!-- Top Navigation Bar (Matches Home Page Emerald Theme) -->
    <header class="nav">
        <!-- Left Brand & Mobile Left Menu Toggle -->
        <div style="display: flex; align-items: center; gap: 6px;">
            <!-- Mobile Left Hamburger Toggle (Opens Website Navigation from LEFT side) -->
            <button class="mobile-toggle mobile-left-toggle" id="mobileLeftMenuBtn" aria-label="Toggle Website Navigation" onclick="window.toggleLeftDrawer(event)" title="Website Menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>

            <!-- Logo: SkillLearner Official Logo -->
            <a href="{{ url('/') }}" class="brand" aria-label="SkillLearner Home">
                <img src="{{ asset('images/logo.png') }}" alt="SkillLearner" class="brand-logo-img">
            </a>
        </div>

        <!-- Desktop Navigation Menu (Matching Image 1: Home, About, Course Package, Contact, Courses, Job) -->
        <nav class="menu">
            <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
            <a href="{{ url('/about') }}" class="{{ request()->is('about') ? 'active' : '' }}">About</a>

            <!-- Package Dropdown -->
            <div class="nav-dropdown">
                <a href="{{ url('/plans') }}" class="dropdown-trigger {{ request()->is('plans*') || request()->is('programs*') ? 'active' : '' }}">
                    <span>Package</span>
                    <svg class="chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </a>
                <div class="dropdown-menu-box">
                    <a href="{{ url('/buy-now?package=basic') }}" class="dropdown-item-link">Basic</a>
                    <a href="{{ url('/buy-now?package=growth') }}" class="dropdown-item-link">Growth</a>
                    <a href="{{ url('/buy-now?package=advance') }}" class="dropdown-item-link">Advance</a>
                    <a href="{{ url('/buy-now?package=premium') }}" class="dropdown-item-link">Premium</a>
                    <a href="{{ url('/buy-now?package=infinity') }}" class="dropdown-item-link">Infinity</a>
                </div>
            </div>

            <a href="{{ url('/contact') }}" class="{{ request()->is('contact') ? 'active' : '' }}">Contact</a>
            <a href="{{ url('/courses') }}" class="{{ request()->is('courses*') ? 'active' : '' }}">Courses</a>
            <a href="{{ route('blogs.index') }}" class="{{ request()->is('blogs*') ? 'active' : '' }}">Blog</a>
            <a href="javascript:void(0)" onclick="alert('Placement & Freelance Job board unlocks upon course completion!')" class="{{ request()->is('job*') ? 'active' : '' }}">Job</a>
        </nav>

        <!-- Right Side: SL badge, User Pill (Strictly authenticated users only) -->
        <div class="nav-right-actions">
            @if (Auth::check() && session()->has('user'))
                <!-- SkillLearner Monogram Verified Badge -->
                <div class="sl-circle-badge" title="SkillLearner Verified Member">
                    <span style="font-weight: 900; font-size: 0.82rem; color: #05B396; letter-spacing: -0.5px;">SL</span>
                </div>

                <!-- User Profile Pill Button with Dropdown -->
                @php
                    $hUserRole = Auth::user()?->role ?? session('user.role', 'user');
                    if (in_array($hUserRole, ['affiliate', 'student'])) { $hUserRole = 'user'; }
                @endphp
                <div class="user-menu-wrapper">
                    <button class="user-pill-btn" id="userMenuBtn" onclick="toggleUserMenu(event)">
                        <img src="{{ session('user.avatar', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80') }}" alt="{{ session('user.name', 'User') }}" class="user-pill-avatar">
                        <span class="user-pill-name">{{ session('user.name', 'User') }}</span>
                        @if ($hUserRole === 'super_admin')
                            <span style="font-size: 0.65rem; background: #7c3aed; color: #fff; font-weight: 800; padding: 2px 6px; border-radius: 10px;">SUPER</span>
                        @elseif ($hUserRole === 'admin')
                            <span style="font-size: 0.65rem; background: #0284c7; color: #fff; font-weight: 800; padding: 2px 6px; border-radius: 10px;">ADMIN</span>
                        @endif
                    </button>

                    <!-- Dropdown Menu -->
                    <div class="user-dropdown-card" id="userDropdownCard">
                        @if ($hUserRole === 'super_admin' || $hUserRole === 'admin')
                            <div style="font-size: 0.68rem; font-weight: 800; color: #94a3b8; text-transform: uppercase; padding: 0.4rem 1rem 0.2rem 1rem;">Admin Controls</div>
                            <a href="{{ url('/admin') }}" class="dropdown-link-item" style="color: #05B396; font-weight: 700;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
                                <span>Revenue &amp; Dashboard</span>
                            </a>
                            <a href="{{ url('/admin/users') }}" class="dropdown-link-item" style="color: #7c3aed; font-weight: 700;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                <span>All Users &amp; Roles</span>
                            </a>
                            <a href="{{ url('/admin/kyc-requests') }}" class="dropdown-link-item">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="m9 15 2 2 4-4"/></svg>
                                <span>KYC Approvals</span>
                            </a>
                            <a href="{{ url('/admin/payout-requests') }}" class="dropdown-link-item">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M12 14v4"/><path d="m10 16 2-2 2 2"/></svg>
                                <span>Payout Approvals</span>
                            </a>
                            @if ($hUserRole === 'super_admin')
                                <a href="{{ url('/admin/settings') }}" class="dropdown-link-item" style="color: #05B396;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                                    <span>System Settings</span>
                                </a>
                            @endif
                            <div style="border-top: 1px solid #f1f5f9; margin: 0.4rem 0;"></div>
                        @endif

                        <a href="{{ url('/dashboard') }}" class="dropdown-link-item">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ url('/profile') }}" class="dropdown-link-item">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            <span>My Profile</span>
                        </a>
                        <a href="{{ url('/my-courses') }}" class="dropdown-link-item">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polygon points="10 8 16 12 10 16 10 8"></polygon>
                            </svg>
                            <span>My Course</span>
                        </a>
                        <a href="{{ url('/active-referrals') }}" class="dropdown-link-item">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="8.5" cy="7" r="4"></circle>
                                <polyline points="17 11 19 13 23 9"></polyline>
                            </svg>
                            <span>Active Referrals</span>
                        </a>
                        <a href="{{ url('/my-payout') }}" class="dropdown-link-item">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                <line x1="2" y1="10" x2="22" y2="10"></line>
                            </svg>
                            <span>My Payout</span>
                        </a>
                        <div style="border-top: 1px solid #f1f5f9; margin: 0.4rem 0;"></div>
                        <a href="{{ url('/logout') }}" class="dropdown-link-item" style="color: #ef4444;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                <polyline points="16 17 21 12 16 7"></polyline>
                                <line x1="21" y1="12" x2="9" y2="12"></line>
                            </svg>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            @else
                <!-- Guest My Account Direct Link (Desktop: Directly navigates to Login page, no dropdown popup) -->
                <div class="user-menu-wrapper">
                    <a href="{{ url('/login') }}" class="profile-svg-btn" id="guestUserMenuBtn" aria-label="My Account" title="Login / My Account">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </a>
                </div>
            @endif

            @if (Auth::check() && session()->has('user'))
                <!-- Mobile Student Portal Button (Visible only on mobile <= 992px) -->
                <button class="mobile-portal-toggle-btn" id="mobilePortalToggleBtn" onclick="window.toggleRightDrawer(event)" aria-label="Student Portal" title="Open Student Portal">
                    <img src="{{ session('user.avatar', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80') }}" alt="{{ session('user.name', 'User') }}" style="width: 34px; height: 34px; border-radius: 50%; object-fit: cover; border: 2px solid #05B396; display: block;">
                </button>
            @else
                <!-- Mobile Guest Account Button (Directly navigates to Login page, no dropdown / drawer) -->
                <a href="{{ url('/login') }}" class="mobile-portal-toggle-btn" id="mobileGuestToggleBtn" aria-label="Login / My Account" title="Login / My Account" style="text-decoration: none;">
                    <div style="width: 34px; height: 34px; border-radius: 50%; background: #05B396; border: 1.5px solid #05B396; display: flex; align-items: center; justify-content: center; color: #ffffff; box-shadow: 0 2px 8px rgba(5, 179, 150, 0.25);">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                </a>
            @endif

            <!-- Mobile Hamburger Toggle Button (Hidden fallback) -->
            <button class="mobile-toggle" id="mobileMenuBtn" aria-label="Toggle Navigation" onclick="window.toggleRightDrawer(event)" style="display: none;">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>
        </div>
    </header>

    <!-- Mobile Slide-In Drawer Navigation Backdrop -->
    <div class="mobile-overlay" id="mobileOverlay" onclick="window.closeAllMobileDrawers()"></div>

    <!-- Left Slide-In Drawer: Main Website Navigation (Matches User's Screenshot) -->
    <div class="mobile-drawer mobile-drawer-left" id="mobileLeftDrawer">
        <!-- Drawer Header with Logo & Close Button -->
        <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 0.8rem; border-bottom: 1px solid #f1f5f9; margin-bottom: 0.8rem;">
            <a href="{{ url('/') }}" style="text-decoration: none; display: flex; align-items: center;">
                <img src="{{ asset('images/logo.png') }}" alt="SkillLearner" style="width: auto; max-width: 140px; object-fit: contain;">
            </a>
            <button type="button" id="mobileLeftCloseBtn" onclick="window.closeLeftDrawer()" aria-label="Close Navigation" style="background: #f8fafc; border: 1px solid #e2e8f0; width: 32px; height: 32px; border-radius: 50%; font-size: 1.25rem; color: #64748b; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s;">&times;</button>
        </div>

        <!-- Main Website Navigation (Matches User's Screenshot: Home, About, Package ⌄, Contact, Courses, Job) -->
        <div style="display: flex; flex-direction: column; gap: 2px;">
            <a href="{{ url('/') }}" class="mobile-nav-link {{ request()->is('/') ? 'active' : '' }}">Home</a>
            <a href="{{ url('/about') }}" class="mobile-nav-link {{ request()->is('about') ? 'active' : '' }}">About</a>

            <!-- Package Accordion -->
            <div>
                <button type="button" class="mobile-accordion-btn" id="mobileCoursePackageBtn" onclick="toggleMobileAccordion(event)">
                    <span style="{{ request()->is('plans*') || request()->is('buy-now*') ? 'color: #05B396;' : '' }}">Package</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#05B396" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>
                <div class="mobile-accordion-content" id="mobileCoursePackageContent">
                    <a href="{{ url('/buy-now?package=basic') }}" class="mobile-sub-item">Basic</a>
                    <a href="{{ url('/buy-now?package=growth') }}" class="mobile-sub-item">Growth</a>
                    <a href="{{ url('/buy-now?package=advance') }}" class="mobile-sub-item">Advance</a>
                    <a href="{{ url('/buy-now?package=premium') }}" class="mobile-sub-item">Premium</a>
                    <a href="{{ url('/buy-now?package=infinity') }}" class="mobile-sub-item">Infinity</a>
                </div>
            </div>

            <a href="{{ url('/contact') }}" class="mobile-nav-link {{ request()->is('contact') ? 'active' : '' }}">Contact</a>
            <a href="{{ url('/courses') }}" class="mobile-nav-link {{ request()->is('courses*') ? 'active' : '' }}">Courses</a>
            <a href="{{ route('blogs.index') }}" class="mobile-nav-link {{ request()->is('blogs*') ? 'active' : '' }}">Blog</a>
            <a href="javascript:void(0)" onclick="alert('Placement & Freelance Job board unlocks upon course completion!')" class="mobile-nav-link {{ request()->is('job*') ? 'active' : '' }}">Job</a>
        </div>

        @if (!Auth::check() || !session()->has('user'))
            <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #f1f5f9; display: flex; flex-direction: column; gap: 0.6rem;">
                <a href="{{ url('/my-account') }}" class="btn btn-primary" style="width: 100%; text-align: center; justify-content: center;">Login / My Account</a>
                <a href="{{ url('/register') }}" class="btn btn-secondary" style="width: 100%; text-align: center; justify-content: center;">Register</a>
            </div>
        @else
            <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #f1f5f9;">
                <button type="button" onclick="window.closeLeftDrawer(); window.openRightDrawer();" class="btn btn-secondary" style="width: 100%; font-weight: 700; color: #05B396; border-color: #05B396;">
                    <span>Open Account &rarr;</span>
                </button>
            </div>
        @endif
    </div>

    <!-- Right Slide-In Drawer: Student Portal / Account -->
    <div class="mobile-drawer mobile-drawer-right" id="mobileDrawer">
        <!-- Drawer Header with Close Button -->
        <div style="display: flex; justify-content: flex-end; align-items: center; padding-bottom: 0.8rem; border-bottom: 1px solid #f1f5f9; margin-bottom: 0.8rem;">
            <button type="button" id="mobileCloseBtn" onclick="window.closeRightDrawer()" aria-label="Close Navigation" style="background: #f8fafc; border: 1px solid #e2e8f0; width: 32px; height: 32px; border-radius: 50%; font-size: 1.25rem; color: #64748b; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s;">&times;</button>
        </div>

        @if (Auth::check() && session()->has('user'))
            @php
                $drawerUserRole = Auth::user()?->role ?? session('user.role', 'user');
                if (in_array($drawerUserRole, ['affiliate', 'student'])) { $drawerUserRole = 'user'; }
                $drawerIsSuper = ($drawerUserRole === 'super_admin');
                $drawerIsAdmin = in_array($drawerUserRole, ['super_admin', 'admin']);
            @endphp

            <!-- User Profile Card in Mobile Drawer (Matches Desktop Sidebar) -->
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 0.85rem 1rem; margin-bottom: 0.85rem; display: flex; flex-direction: column; gap: 6px;">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                    @if ($drawerIsSuper)
                        <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.72rem; font-weight: 800; letter-spacing: 0.6px; text-transform: uppercase; padding: 3px 10px; border-radius: 20px; background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 100%); color: #ffffff; box-shadow: 0 2px 8px rgba(124, 58, 237, 0.28);">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7zm3 16h14"/></svg>
                            Super Admin
                        </span>
                    @elseif ($drawerIsAdmin)
                        <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.72rem; font-weight: 800; letter-spacing: 0.6px; text-transform: uppercase; padding: 3px 10px; border-radius: 20px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; box-shadow: 0 2px 8px rgba(2, 132, 199, 0.28);">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            Admin
                        </span>
                    @else
                        <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 0.72rem; font-weight: 800; letter-spacing: 0.6px; text-transform: uppercase; padding: 3px 10px; border-radius: 20px; background: rgba(5, 179, 150, 0.12); color: #05B396; border: 1px solid rgba(5, 179, 150, 0.35);">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            User
                        </span>
                    @endif

                    <img src="{{ session('user.avatar', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&auto=format&fit=crop&q=80') }}" alt="{{ session('user.name', 'User') }}" style="width: 34px; height: 34px; border-radius: 50%; object-fit: cover; border: 2px solid {{ $drawerIsSuper ? '#7c3aed' : ($drawerIsAdmin ? '#0284c7' : '#05B396') }}; flex-shrink: 0;">
                </div>
                <div style="font-weight: 800; font-size: 0.95rem; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ session('user.name', 'User') }}">
                    {{ session('user.name', 'User') }}
                </div>
                @if(session()->has('impersonated_by'))
                    <div style="margin-top: 4px;">
                        <a href="{{ route('admin.impersonate.leave') }}" style="display: flex; align-items: center; justify-content: center; gap: 5px; background: #e11d48; color: #ffffff; padding: 5px 10px; border-radius: 6px; font-size: 0.74rem; font-weight: 800; text-decoration: none; box-shadow: 0 2px 6px rgba(225, 29, 72, 0.25);">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            Exit Impersonation
                        </a>
                    </div>
                @endif
            </div>

            {{-- Super Admin & Admin Mobile Drawer Controls (100% Matches Desktop Sidebar Webview) --}}
            @if ($drawerIsAdmin)
                <!-- 1. ADMINISTRATION SECTION -->
                <div style="font-size: 0.72rem; font-weight: 800; color: #7c3aed; letter-spacing: 0.6px; text-transform: uppercase; margin-bottom: 0.35rem; padding-left: 0.3rem; display: flex; align-items: center; justify-content: space-between;">
                    <span>Administration</span>
                    @if ($drawerIsSuper)
                        <span style="background: #7c3aed; color: #fff; font-size: 0.62rem; font-weight: 800; padding: 1px 7px; border-radius: 10px;">SUPER ADMIN</span>
                    @endif
                </div>

                <div style="display: flex; flex-direction: column; gap: 2px; margin-bottom: 0.85rem; padding-bottom: 0.65rem; border-bottom: 1px dashed #cbd5e1;">
                    <!-- 1. Admin Dashboard -->
                    <a href="{{ url('/admin') }}" class="mobile-portal-link {{ request()->is('admin') ? 'active' : '' }}">
                        <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/>
                        </svg>
                        <span>Admin Dashboard</span>
                        <span class="mob-badge-pill" style="background: rgba(5, 179, 150, 0.15); color: #05B396;">Revenue</span>
                    </a>

                    <!-- 2. Mentor Management -->
                    <a href="{{ url('/admin/mentors') }}" class="mobile-portal-link {{ request()->is('admin/mentors*') ? 'active' : '' }}">
                        <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        <span>Mentor Management</span>
                        <span class="mob-badge-pill" style="background: rgba(124, 58, 237, 0.15); color: #7c3aed;">Mentors</span>
                    </a>

                    <!-- 3. All Users -->
                    <a href="{{ url('/admin/users') }}" class="mobile-portal-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                        <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        <span>All Users</span>
                        <span class="mob-badge-pill">Role Control</span>
                    </a>

                    <!-- 4. KYC Approvals -->
                    <a href="{{ url('/admin/kyc-requests') }}" class="mobile-portal-link {{ request()->is('admin/kyc-requests*') ? 'active' : '' }}">
                        <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><path d="m9 15 2 2 4-4"/>
                        </svg>
                        <span>KYC Approvals</span>
                    </a>

                    <!-- 5. Payout Approvals -->
                    <a href="{{ url('/admin/payout-requests') }}" class="mobile-portal-link {{ request()->is('admin/payout-requests*') ? 'active' : '' }}">
                        <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/><path d="M12 14v4"/><path d="m10 16 2-2 2 2"/>
                        </svg>
                        <span>Payout Approvals</span>
                    </a>

                    <!-- 6. Orders & Payments -->
                    <a href="{{ url('/admin/orders') }}" class="mobile-portal-link {{ request()->is('admin/orders*') ? 'active' : '' }}">
                        <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="4" width="20" height="16" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line><line x1="6" y1="15" x2="10" y2="15"></line>
                        </svg>
                        <span>Orders &amp; Payments</span>
                        <span class="mob-badge-pill">Refunds</span>
                    </a>

                    <!-- 7. Reports & Analytics -->
                    <a href="{{ route('admin.reports.index') }}" class="mobile-portal-link {{ request()->is('admin/reports*') ? 'active' : '' }}">
                        <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line>
                        </svg>
                        <span>Reports &amp; Analytics</span>
                        <span class="mob-badge-pill" style="background: rgba(14, 165, 233, 0.15); color: #0284c7;">Charts</span>
                    </a>

                    <!-- 8. Marketing Tools (Shorts / Photos) -->
                    <a href="{{ url('/admin/marketing-tools') }}" class="mobile-portal-link {{ request()->is('admin/marketing-tools*') ? 'active' : '' }}">
                        <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                            <polyline points="2 17 12 22 22 17"></polyline>
                            <polyline points="2 12 12 17 22 12"></polyline>
                        </svg>
                        <span>Marketing Tools</span>
                        <span class="mob-badge-pill" style="background: rgba(5, 179, 150, 0.15); color: #05B396;">Upload</span>
                    </a>

                    <!-- 9. Affiliate Training (YouTube / Photos) -->
                    <a href="{{ url('/admin/affiliate-training') }}" class="mobile-portal-link {{ request()->is('admin/affiliate-training*') ? 'active' : '' }}">
                        <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                        </svg>
                        <span>Affiliate Training</span>
                        <span class="mob-badge-pill" style="background: rgba(124, 58, 237, 0.15); color: #7c3aed;">Curriculum</span>
                    </a>

                    <!-- 10. Social Communities Management -->
                    <a href="{{ url('/admin/social-communities') }}" class="mobile-portal-link {{ request()->is('admin/social-communities*') ? 'active' : '' }}">
                        <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="2" y1="12" x2="22" y2="12"></line>
                            <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                        </svg>
                        <span>Social Community</span>
                        <span class="mob-badge-pill" style="background: rgba(37, 99, 235, 0.15); color: #2563eb;">Links</span>
                    </a>

                    <!-- 11. Live Offers & Posters -->
                    <a href="{{ url('/admin/live-offers') }}" class="mobile-portal-link {{ request()->is('admin/live-offers*') ? 'active' : '' }}">
                        <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <circle cx="12" cy="12" r="6"></circle>
                            <circle cx="12" cy="12" r="2"></circle>
                        </svg>
                        <span>Live Offers</span>
                        <span class="mob-badge-pill" style="background: rgba(5, 179, 150, 0.15); color: #05B396;">Posters</span>
                    </a>

                    <!-- 12. Webinars & Meetings -->
                    <a href="{{ url('/admin/webinars') }}" class="mobile-portal-link {{ request()->is('admin/webinars*') ? 'active' : '' }}">
                        <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="23 7 16 12 23 17 23 7"></polygon>
                            <rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect>
                        </svg>
                        <span>Live Webinars</span>
                        <span class="mob-badge-pill" style="background: rgba(2, 132, 199, 0.15); color: #0284c7;">Meeting</span>
                    </a>

                    <!-- 13. Qualification Contests & Posters -->
                    <a href="{{ url('/admin/qualifications') }}" class="mobile-portal-link {{ request()->is('admin/qualifications*') ? 'active' : '' }}">
                        <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="7"></circle>
                            <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline>
                        </svg>
                        <span>Qualifications</span>
                        <span class="mob-badge-pill" style="background: rgba(16, 185, 129, 0.15); color: #059669;">Posters</span>
                    </a>

                    @if ($drawerIsSuper)
                        <!-- 8. Course Option (Super Admin ONLY) -->
                        <a href="{{ url('/admin/courses') }}" class="mobile-portal-link {{ request()->is('admin/courses*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                            </svg>
                            <span>Course Option</span>
                            <span class="mob-badge-pill super">Show/Hide</span>
                        </a>

                        <!-- 9. Offer & Discounts (Super Admin ONLY) -->
                        <a href="{{ url('/admin/offers') }}" class="mobile-portal-link {{ request()->is('admin/offers*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                                <line x1="7" y1="7" x2="7.01" y2="7"></line>
                            </svg>
                            <span>Offer &amp; Discounts</span>
                            <span class="mob-badge-pill super" style="background: rgba(245, 158, 11, 0.18); color: #d97706;">5 Packages</span>
                        </a>

                        <!-- 10. Videos Management (Super Admin ONLY) -->
                        <a href="{{ url('/admin/videos') }}" class="mobile-portal-link {{ request()->is('admin/videos*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect>
                            </svg>
                            <span>Videos Management</span>
                            <span class="mob-badge-pill super">Show/Hide</span>
                        </a>

                        <!-- 11. Payment Gateway (Cashfree) (Super Admin ONLY) -->
                        <a href="{{ url('/admin/payment-gateway') }}" class="mobile-portal-link {{ request()->is('admin/payment-gateway*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                            <span>Payment Gateway</span>
                            <span class="mob-badge-pill super" style="background: rgba(16, 185, 129, 0.18); color: #059669;">Cashfree</span>
                        </a>

                        <!-- 12. Content Management (Super Admin ONLY) -->
                        <a href="{{ route('admin.content.categories') }}" class="mobile-portal-link {{ request()->is('admin/content*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                            </svg>
                            <span>Content Manage</span>
                            <span class="mob-badge-pill super" style="background: rgba(124, 58, 237, 0.18); color: #7c3aed;">CMS</span>
                        </a>

                        <!-- 13. Roles & Staff (RBAC) (Super Admin ONLY) -->
                        <a href="{{ route('admin.roles') }}" class="mobile-portal-link {{ request()->is('admin/roles*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                            <span>Roles &amp; Staff</span>
                            <span class="mob-badge-pill super" style="background: rgba(5, 179, 150, 0.18); color: #05B396;">RBAC</span>
                        </a>

                        <!-- 14. Activity Log & Audit Trail (Super Admin ONLY) -->
                        <a href="{{ route('admin.activity-logs') }}" class="mobile-portal-link {{ request()->is('admin/activity-logs*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                            </svg>
                            <span>Audit Trail</span>
                            <span class="mob-badge-pill super" style="background: rgba(15, 23, 42, 0.12); color: #0f172a;">Logs</span>
                        </a>

                        <!-- 15. System Settings (Super Admin ONLY) -->
                        <a href="{{ url('/admin/settings') }}" class="mobile-portal-link {{ request()->is('admin/settings*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                            </svg>
                            <span>System Settings</span>
                            <span class="mob-badge-pill super">Super Only</span>
                        </a>
                    @endif
                </div>

                <!-- 2. CORE PORTAL & LEARNING SECTION -->
                <div style="font-size: 0.72rem; font-weight: 800; color: #64748b; letter-spacing: 0.6px; text-transform: uppercase; margin-bottom: 0.35rem; padding-left: 0.3rem;">
                    Core Portal &amp; Learning
                </div>
                <div style="display: flex; flex-direction: column; gap: 2px;">
                    <!-- Dashboard -->
                    <a href="{{ url('/dashboard') }}" class="mobile-portal-link {{ request()->is('dashboard*') ? 'active' : '' }}">
                        <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <!-- My Course -->
                    <a href="{{ url('/my-courses') }}" class="mobile-portal-link {{ request()->is('videos*') || request()->is('my-courses*') ? 'active' : '' }}">
                        <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/>
                        </svg>
                        <span>My Course</span>
                    </a>

                    <!-- Profile -->
                    <a href="{{ url('/profile') }}" class="mobile-portal-link {{ request()->is('profile*') ? 'active' : '' }}">
                        <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                        </svg>
                        <span>Profile</span>
                    </a>

                    <!-- Social Community -->
                    <a href="{{ url('/social-community') }}" class="mobile-portal-link {{ request()->is('social-community*') ? 'active' : '' }}">
                        <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        <span>Social Community</span>
                    </a>

                    <!-- Leaderboard -->
                    <a href="{{ url('/leaderboard') }}" class="mobile-portal-link {{ request()->is('leaderboard*') ? 'active' : '' }}">
                        <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>
                        </svg>
                        <span>Leaderboard</span>
                    </a>
                </div>
                @else
                    {{-- Student / Affiliate Mobile Drawer Controls (100% Matches Desktop Sidebar Webview) --}}
                    <!-- 1. CORE PORTAL & LEARNING SECTION -->
                    <div style="font-size: 0.72rem; font-weight: 800; color: #64748b; letter-spacing: 0.6px; text-transform: uppercase; margin-bottom: 0.35rem; padding-left: 0.3rem;">
                        Core Portal &amp; Learning
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 2px; margin-bottom: 0.85rem; padding-bottom: 0.65rem; border-bottom: 1px dashed #cbd5e1;">
                        <!-- 1. Dashboard -->
                        <a href="{{ url('/dashboard') }}" id="mob-link-dashboard" class="mobile-portal-link {{ request()->is('dashboard*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                            </svg>
                            <span>Dashboard</span>
                        </a>

                        <!-- 2. My Course -->
                        <a href="{{ url('/my-courses') }}" id="mob-link-videos" class="mobile-portal-link {{ request()->is('videos*') || request()->is('my-courses*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/>
                            </svg>
                            <span>My Course</span>
                        </a>

                        <!-- 3. Profile -->
                        <a href="{{ url('/profile') }}" id="mob-link-profile" class="mobile-portal-link {{ request()->is('profile*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            <span>Profile</span>
                        </a>

                        <!-- 4. Social Community -->
                        <a href="{{ url('/social-community') }}" id="mob-link-community" class="mobile-portal-link {{ request()->is('social-community*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                            <span>Social Community</span>
                        </a>

                        <!-- 5. Leaderboard -->
                        <a href="{{ url('/leaderboard') }}" id="mob-link-leaderboard" class="mobile-portal-link {{ request()->is('leaderboard*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="20" x2="18" y2="10"></line>
                                <line x1="12" y1="20" x2="12" y2="4"></line>
                                <line x1="6" y1="20" x2="6" y2="14"></line>
                            </svg>
                            <span>Leaderboard</span>
                        </a>
                    </div>

                    <!-- 2. AFFILIATE & REWARDS SECTION -->
                    <div style="font-size: 0.72rem; font-weight: 800; color: #05B396; letter-spacing: 0.6px; text-transform: uppercase; margin-bottom: 0.35rem; padding-left: 0.3rem;">
                        Affiliate &amp; Rewards
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 2px;">
                        <!-- 1. Kyc -->
                        <a href="{{ url('/kyc') }}" id="mob-link-kyc" class="mobile-portal-link {{ request()->is('kyc*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                <polyline points="10 9 9 9 8 9"></polyline>
                            </svg>
                            <span>Kyc</span>
                        </a>

                        <!-- 2. Affiliate Link -->
                        <a href="{{ url('/affiliate-link') }}" id="mob-link-affiliate-link" class="mobile-portal-link {{ request()->is('affiliate-link*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                            </svg>
                            <span>Affiliate Link</span>
                        </a>

                        <!-- 3. Active Referral -->
                        <a href="{{ url('/active-referrals') }}" id="mob-link-active-referrals" class="mobile-portal-link {{ request()->is('active-referrals*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="8.5" cy="7" r="4"></circle>
                                <polyline points="17 11 19 13 23 9"></polyline>
                            </svg>
                            <span>Active Referral</span>
                        </a>

                        <!-- 4. Passive Referral -->
                        <a href="{{ url('/passive-referrals') }}" id="mob-link-passive-referrals" class="mobile-portal-link {{ request()->is('passive-referrals*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                            </svg>
                            <span>Passive Referral</span>
                        </a>

                        <!-- 5. Webinars -->
                        <a href="{{ url('/webinars') }}" id="mob-link-webinars" class="mobile-portal-link {{ request()->is('webinars*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="23 7 16 12 23 17 23 7"></polygon>
                                <rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect>
                            </svg>
                            <span>Webinars</span>
                        </a>

                        <!-- 6. Live Offers -->
                        <a href="{{ url('/live-offers') }}" id="mob-link-live-offers" class="mobile-portal-link {{ request()->is('live-offers*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <circle cx="12" cy="12" r="6"></circle>
                                <circle cx="12" cy="12" r="2"></circle>
                            </svg>
                            <span>Live Offers</span>
                        </a>

                        <!-- 7. Affiliate Training -->
                        <a href="{{ url('/affiliate-training') }}" id="mob-link-training" class="mobile-portal-link {{ request()->is('affiliate-training*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                            </svg>
                            <span>Affiliate Training</span>
                        </a>

                        <!-- 8. Upgrade Plan -->
                        <a href="{{ url('/plans') }}" id="mob-link-upgrade" class="mobile-portal-link {{ request()->is('plans*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                            </svg>
                            <span>Upgrade</span>
                        </a>

                        <!-- 9. Marketing Tool -->
                        <a href="{{ url('/marketing-tool') }}" id="mob-link-marketing" class="mobile-portal-link {{ request()->is('marketing-tool*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                                <polyline points="2 17 12 22 22 17"></polyline>
                                <polyline points="2 12 12 17 22 12"></polyline>
                            </svg>
                            <span>Marketing Tool</span>
                        </a>

                        <!-- 10. My Payout -->
                        <a href="{{ url('/my-payout') }}" id="mob-link-payout" class="mobile-portal-link {{ request()->is('my-payout*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                                <line x1="2" y1="10" x2="22" y2="10"></line>
                            </svg>
                            <span>My Payout</span>
                        </a>

                        <!-- 11. Qualification -->
                        <a href="{{ url('/qualification') }}" id="mob-link-qualification" class="mobile-portal-link {{ request()->is('qualification*') ? 'active' : '' }}">
                            <svg class="mob-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="8" r="7"></circle>
                                <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline>
                            </svg>
                            <span>Qualification</span>
                        </a>
                    </div>
                @endif

                <div style="margin-top: 1.2rem; padding-top: 0.8rem; border-top: 1px solid #f1f5f9;">
                    <a href="{{ url('/logout') }}" class="btn btn-secondary" style="width: 100%; color: #ef4444; border-color: rgba(239, 68, 68, 0.3); font-weight: 700; text-align: center; justify-content: center;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        <span>Logout Account</span>
                    </a>
                </div>
        @else
            <!-- Guest Quick Links -->
            <div style="margin-top: 1.2rem; padding-top: 1rem; border-top: 2px solid #f1f5f9; display: flex; flex-direction: column; gap: 0.6rem;">
                <a href="{{ url('/my-account') }}" class="btn btn-primary" style="width: 100%; text-align: center; justify-content: center;">Login / My Account</a>
                <a href="{{ url('/register') }}" class="btn btn-secondary" style="width: 100%; text-align: center; justify-content: center;">Register</a>
            </div>
        @endif
    </div>

    <!-- Main Content Area -->
    <main>
        @yield('content')
    </main>

    @if (! $isPortalOrAdmin)
    <!-- Modern Dark Footer based on Reference Design -->
    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-grid">
                
                <!-- Col 1: Brand Info -->
                <div>
                    <a href="{{ url('/') }}" style="display: inline-block; margin-bottom: 1.2rem;">
                        <img src="{{ asset('images/logo.png') }}" alt="SkillLearner" style="width: auto; max-width: 210px; height: auto; object-fit: contain; display: block;">
                    </a>
                    <p style="color: #94a3b8; font-size: 0.95rem; line-height: 1.7; margin: 0; max-width: 340px;">
                        Welcome to SkillLearner. We provide a platform for you to learn new skills and explore earning opportunities through our comprehensive courses and community.
                    </p>
                </div>

                <!-- Col 2: Quick Links -->
                <div>
                    <h3 class="footer-col-title">Quick Links</h3>
                    <div class="footer-accent-bar"></div>
                    <ul class="footer-links">
                        <li><a href="{{ url('/about') }}" class="footer-link">About Us</a></li>
                        <li><a href="{{ url('/contact') }}" class="footer-link">Contact Us</a></li>
                        <li><a href="#privacy" class="footer-link" onclick="openFooterLegalModal('privacy', event)">Privacy Policy</a></li>
                        <li><a href="#terms" class="footer-link" onclick="openFooterLegalModal('terms', event)">Terms &amp; Condition</a></li>
                        <li><a href="#refund" class="footer-link" onclick="openFooterLegalModal('refund', event)">Cancel &amp; Refund Policy</a></li>
                    </ul>
                </div>

                <!-- Col 3: Packages -->
                <div>
                    <h3 class="footer-col-title">Packages</h3>
                    <div class="footer-accent-bar"></div>
                    <ul class="footer-links">
                        <li><a href="{{ url('/courses') }}#basic" class="footer-link">Basic Package</a></li>
                        <li><a href="{{ url('/courses') }}#growth" class="footer-link">Growth Package</a></li>
                        <li><a href="{{ url('/courses') }}#advance" class="footer-link">Advance Package</a></li>
                        <li><a href="{{ url('/courses') }}#premium" class="footer-link">Premium Package</a></li>
                        <li><a href="{{ url('/courses') }}#infinity" class="footer-link">Infinity Package</a></li>
                    </ul>
                </div>

                <!-- Col 4: Get In Touch -->
                <div>
                    <h3 class="footer-col-title">Get In Touch</h3>
                    <div class="footer-accent-bar"></div>
                    <div class="contact-list">
                        
                        <!-- Address -->
                        <div class="contact-item">
                            <div class="contact-icon-bubble">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                            </div>
                            <div>
                                <div class="contact-title">Our Address</div>
                                <div class="contact-value" style="color: #94a3b8;">{{ \App\Models\Setting::get('contact_address', 'Mumbai, Maharashtra, India') }}</div>
                            </div>
                        </div>

                        <!-- Call Us -->
                        <div class="contact-item">
                            <div class="contact-icon-bubble">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="contact-title">Call Us</div>
                                <a href="tel:{{ preg_replace('/[^0-9]/', '', \App\Models\Setting::get('contact_phone', '8318373108')) }}" class="contact-value">{{ \App\Models\Setting::get('contact_phone', '8318373108') }}</a>
                            </div>
                        </div>

                        <!-- Mail Us -->
                        <div class="contact-item">
                            <div class="contact-icon-bubble">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                            </div>
                            <div>
                                <div class="contact-title">Mail Us</div>
                                <a href="mailto:{{ \App\Models\Setting::get('contact_email', 'support@skilllearner.org') }}" class="contact-value">{{ \App\Models\Setting::get('contact_email', 'support@skilllearner.org') }}</a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <!-- Bottom Copyright Bar -->
            <div class="footer-bottom">
                <p style="margin: 0;">&copy; {{ date('Y') }} <strong style="color: #cbd5e1;">SkillLearner</strong>. All Rights Reserved.</p>
                <p style="margin: 0;">Build Skills, Build Future. Empowering ambitious learners across India.</p>
            </div>
        </div>
    </footer>

    <!-- Footer Legal Policy Modal -->
    <div id="footerLegalModal" class="modal" style="display: none; position: fixed; inset: 0; background: rgba(0, 0, 0, 0.78); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px); z-index: 2100; align-items: center; justify-content: center; padding: 1.5rem;">
        <div style="background: #ffffff; border-radius: 20px; max-width: 640px; width: 100%; max-height: 85vh; overflow-y: auto; padding: 2.2rem; position: relative; box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.5); border: 1px solid rgba(226, 232, 240, 0.8);">
            <button type="button" onclick="closeFooterLegalModal()" style="position: absolute; top: 1.2rem; right: 1.2rem; background: #f1f5f9; border: none; width: 36px; height: 36px; border-radius: 50%; font-size: 1.4rem; cursor: pointer; display: flex; align-items: center; justify-content: center; color: #475569; transition: background 0.2s;" aria-label="Close">&times;</button>
            <h3 id="legalModalTitle" style="font-size: 1.45rem; font-weight: 800; color: #0c2340; margin-bottom: 1.2rem; display: flex; align-items: center; gap: 8px;">Privacy Policy</h3>
            <div id="legalModalBody" style="color: #475569; font-size: 0.96rem; line-height: 1.75;"></div>
        </div>
    </div>

    <script>
        function openFooterLegalModal(type, e) {
            if (e) e.preventDefault();
            var modal = document.getElementById('footerLegalModal');
            var title = document.getElementById('legalModalTitle');
            var body = document.getElementById('legalModalBody');
            if (!modal || !title || !body) return;

            if (type === 'privacy') {
                title.innerText = 'Privacy Policy';
                body.innerHTML = '<p><strong>SkillLearner</strong> respects your privacy and is committed to protecting your personal data. We collect essential information such as name, email, and contact number solely to provide access to your purchased courses, process student verifications, and ensure account security.</p><p style="margin-top: 1rem;">We maintain industry-standard security practices and never sell, rent, or trade your personal information to third parties. For data inquiries, reach out anytime to <strong>support.skilllearner@gmail.com</strong>.</p>';
            } else if (type === 'terms') {
                title.innerText = 'Terms & Conditions';
                body.innerHTML = '<p>Welcome to <strong>SkillLearner</strong>. By creating an account, browsing courses, or purchasing training packages on this platform, you agree to abide by our terms and conditions.</p><p style="margin-top: 1rem;">All course content, video lessons, and downloadable curriculum materials are protected intellectual property. They are licensed exclusively for your individual educational development and may not be copied, distributed, or resold without prior written authorization.</p>';
            } else if (type === 'refund') {
                title.innerText = 'Cancel & Refund Policy';
                body.innerHTML = '<p>At <strong>SkillLearner</strong>, our video courses and package curriculums are delivered via immediate digital access upon successful payment confirmation.</p><p style="margin-top: 1rem;">Because full digital resources, video masterclasses, and mentorship groups are unlocked instantly, purchases are generally non-refundable once dashboard access has been granted. In cases of duplicate transactions or proven technical system errors, please contact our support desk at <strong>support.skilllearner@gmail.com</strong> within 48 hours for immediate assistance.</p>';
            }
            modal.style.display = 'flex';
        }
        function closeFooterLegalModal() {
            var modal = document.getElementById('footerLegalModal');
            if (modal) modal.style.display = 'none';
        }
    </script>
    @endif

    <!-- Razorpay Simulated Modal (Available Globally) -->
    <div id="razorpayModal" class="modal">
        <div class="modal-box">
            <button class="close-btn" onclick="closeModal('razorpayModal')">&times;</button>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 1.2rem;">
                <span style="background: #0284c7; color: #fff; padding: 4px 10px; border-radius: 4px; font-size: 0.8rem; font-weight: 800;">Razorpay</span>
                <h3 style="font-size: 1.25rem;">Secure Checkout</h3>
            </div>
            
            <div style="background: rgba(0, 0, 0, 0.04); padding: 1rem; border-radius: 8px; margin-bottom: 1.4rem;">
                <div style="display: flex; justify-content: space-between;">
                    <span id="rzpPackage" style="font-weight: 700; color: #0f172a;">Advance Package</span>
                    <span id="rzpPrice" style="color: #10b981; font-weight: 800; font-size: 1.1rem;">₹3,499</span>
                </div>
                <div style="font-size: 0.78rem; color: #64748b; margin-top: 4px;">Instant Activation & Lifetime Access</div>
            </div>

            <form onsubmit="handleMockPayment(event)">
                <div class="form-group">
                    <label>Select Payment Option</label>
                    <select class="form-control">
                        <option>UPI (Google Pay, PhonePe, Paytm)</option>
                        <option>Debit / Credit Card</option>
                        <option>Net Banking</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>UPI ID or Phone Number</label>
                    <input type="text" class="form-control" placeholder="yourname@okhdfcbank" required>
                </div>
                <button type="submit" id="rzpSubmitBtn" class="btn btn-primary" style="width: 100%; padding: 0.85rem; background: #05B396; font-weight: 800;">
                    Pay & Complete Enrollment
                </button>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        // ==========================================================
        // DUAL MOBILE DRAWER SYSTEM (LEFT: Website Nav | RIGHT: Portal)
        // ==========================================================

        // LEFT DRAWER: Main Website Navigation (Home, About, Package, Contact, Courses, Job)
        window.toggleLeftDrawer = function(e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            const drawer = document.getElementById('mobileLeftDrawer');
            if (drawer && drawer.classList.contains('active')) {
                window.closeLeftDrawer();
            } else {
                window.closeRightDrawer();
                window.openLeftDrawer();
            }
        };

        window.openLeftDrawer = function() {
            const btn = document.getElementById('mobileLeftMenuBtn');
            const overlay = document.getElementById('mobileOverlay');
            const drawer = document.getElementById('mobileLeftDrawer');
            if (btn) btn.classList.add('active');
            if (overlay) overlay.classList.add('active');
            if (drawer) drawer.classList.add('active');
            document.body.style.overflow = 'hidden';
        };

        window.closeLeftDrawer = function() {
            const btn = document.getElementById('mobileLeftMenuBtn');
            const overlay = document.getElementById('mobileOverlay');
            const drawer = document.getElementById('mobileLeftDrawer');
            if (btn) btn.classList.remove('active');
            if (drawer) drawer.classList.remove('active');
            const rightDrawer = document.getElementById('mobileDrawer');
            if (!rightDrawer || !rightDrawer.classList.contains('active')) {
                if (overlay) overlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        };

        // RIGHT DRAWER: Student Portal & Account Management
        window.toggleRightDrawer = function(e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            const drawer = document.getElementById('mobileDrawer');
            if (drawer && drawer.classList.contains('active')) {
                window.closeRightDrawer();
            } else {
                window.closeLeftDrawer();
                window.openRightDrawer();
            }
        };

        window.openRightDrawer = function() {
            const overlay = document.getElementById('mobileOverlay');
            const drawer = document.getElementById('mobileDrawer');
            if (overlay) overlay.classList.add('active');
            if (drawer) drawer.classList.add('active');
            document.body.style.overflow = 'hidden';
        };

        window.closeRightDrawer = function() {
            const overlay = document.getElementById('mobileOverlay');
            const drawer = document.getElementById('mobileDrawer');
            if (drawer) drawer.classList.remove('active');
            const leftDrawer = document.getElementById('mobileLeftDrawer');
            if (!leftDrawer || !leftDrawer.classList.contains('active')) {
                if (overlay) overlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        };

        // Close Both Drawers
        window.closeAllMobileDrawers = function() {
            const leftDrawer = document.getElementById('mobileLeftDrawer');
            const rightDrawer = document.getElementById('mobileDrawer');
            const overlay = document.getElementById('mobileOverlay');
            const btn = document.getElementById('mobileLeftMenuBtn');
            const legacyBtn = document.getElementById('mobileMenuBtn');
            if (leftDrawer) leftDrawer.classList.remove('active');
            if (rightDrawer) rightDrawer.classList.remove('active');
            if (overlay) overlay.classList.remove('active');
            if (btn) btn.classList.remove('active');
            if (legacyBtn) legacyBtn.classList.remove('active');
            document.body.style.overflow = '';
        };

        // Backward-Compatibility Aliases
        window.toggleMobileMenu = function(e) { window.toggleRightDrawer(e); };
        window.openMobileMenu = function() { window.openRightDrawer(); };
        window.closeMobileMenu = function() { window.closeRightDrawer(); };
        window.toggleWebsiteDrawer = function(e) { window.toggleLeftDrawer(e); };
        window.openWebsiteDrawer = function() { window.openLeftDrawer(); };
        window.closeWebsiteDrawer = function() { window.closeLeftDrawer(); };

        // Package Accordion in Left Drawer
        window.toggleMobileAccordion = function(e) {
            if (e) e.preventDefault();
            const btn = document.getElementById('mobileCoursePackageBtn');
            const content = document.getElementById('mobileCoursePackageContent');
            if (btn) btn.classList.toggle('open');
            if (content) content.classList.toggle('open');
        };

        window.toggleWebsiteAccordion = function(e) {
            if (e) e.preventDefault();
            const btn = document.getElementById('websiteCoursePackageBtn');
            const content = document.getElementById('websiteCoursePackageContent');
            if (btn) btn.classList.toggle('open');
            if (content) content.classList.toggle('open');
        };

        window.mobileSwitchPortalTab = function(tabId) {
            window.closeAllMobileDrawers();
            if (window.location.pathname.includes('/dashboard')) {
                if (typeof window.switchPortalTab === 'function') {
                    window.switchPortalTab(tabId);
                }
            } else {
                window.location.href = "{{ url('/dashboard') }}?tab=" + tabId;
            }
        };

        // Close drawer on ESC key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                window.closeAllMobileDrawers();
                const card = document.getElementById('userDropdownCard');
                if (card) card.classList.remove('active');
            }
        });

        // User Profile Dropdown Toggle
        function toggleUserMenu(e) {
            e.stopPropagation();
            const card = document.getElementById('userDropdownCard');
            if (card) card.classList.toggle('active');
        }

        // Guest Profile Direct Link Handler (Navigates directly to Login page)
        function toggleGuestUserMenu(e) {
            if (e) e.preventDefault();
            window.location.href = "{{ url('/login') }}";
        }

        // Close dropdown when clicking anywhere outside
        document.addEventListener('click', (e) => {
            const card = document.getElementById('userDropdownCard');
            const btn = document.getElementById('userMenuBtn');
            if (card && card.classList.contains('active')) {
                if (btn && !btn.contains(e.target) && !card.contains(e.target)) {
                    card.classList.remove('active');
                }
            }
        });

        // Modal Handlers
        function openModal(id) {
            const m = document.getElementById(id);
            if (m) m.classList.add('active');
        }

        function closeModal(id) {
            const m = document.getElementById(id);
            if (m) m.classList.remove('active');
        }

        function openCheckout(name, price) {
            const pkg = document.getElementById('rzpPackage');
            const pr = document.getElementById('rzpPrice');
            if (pkg) pkg.innerText = name;
            if (pr) pr.innerText = '₹' + Number(price).toLocaleString('en-IN');
            openModal('razorpayModal');
        }

        function handleMockPayment(e) {
            e.preventDefault();
            const btn = document.getElementById('rzpSubmitBtn');
            btn.innerText = 'Connecting to Razorpay...';
            btn.disabled = true;

            setTimeout(() => {
                alert('🎉 Payment Successful!\nPackage activated and sponsor commission credited.');
                closeModal('razorpayModal');
                btn.innerText = 'Pay & Complete Enrollment';
                btn.disabled = false;
                window.location.href = "{{ url('/dashboard') }}?alert=welcome";
            }, 1500);
        }
    </script>
    @include('partials.login-video-modal')
    @stack('scripts')
</body>
</html>
