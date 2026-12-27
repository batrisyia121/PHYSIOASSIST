<?php
session_start();
if (empty($_SESSION['user'])) { header('Location: Loginpage.php'); exit; }
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>PHYSIO ASSIST - Student Dashboard</title>
<!-- Google Fonts & Material Symbols -->
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<!-- Tailwind CSS with custom theme config -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          "colors": {
            "on-secondary": "#ffffff",
            "outline": "#74777e",
            "inverse-on-surface": "#f0f1f3",
            "on-tertiary": "#ffffff",
            "primary-container": "#142b45",
            "tertiary-fixed": "#ffdf94",
            "surface-tint": "#4a607c",
            "surface-bright": "#f8f9fb",
            "on-primary-container": "#7d93b2",
            "surface-container-highest": "#e1e2e4",
            "tertiary-fixed-dim": "#efc13e",
            "primary-fixed-dim": "#b2c8e9",
            "on-primary": "#ffffff",
            "on-primary-fixed": "#031c36",
            "primary-fixed": "#d3e4ff",
            "surface-container": "#edeef0",
            "surface-dim": "#d9dadc",
            "on-error-container": "#93000a",
            "on-background": "#191c1e",
            "on-primary-fixed-variant": "#334863",
            "inverse-primary": "#b2c8e9",
            "on-surface-variant": "#43474d",
            "surface-container-high": "#e7e8ea",
            "outline-variant": "#c4c6ce",
            "secondary-fixed-dim": "#afc8ec",
            "error-container": "#ffdad6",
            "surface": "#f8f9fb",
            "primary": "#00162e",
            "secondary-container": "#c0d9fd",
            "surface-variant": "#e1e2e4",
            "on-secondary-fixed": "#001c37",
            "secondary-fixed": "#d2e4ff",
            "on-tertiary-fixed-variant": "#594400",
            "tertiary": "#1d1400",
            "background": "#f8f9fb",
            "on-secondary-container": "#475f7e",
            "error": "#ba1a1a",
            "surface-container-lowest": "#ffffff",
            "inverse-surface": "#2e3132",
            "on-tertiary-container": "#b48c00",
            "tertiary-container": "#362800",
            "on-surface": "#191c1e",
            "secondary": "#48607f",
            "surface-container-low": "#f3f4f6",
            "on-tertiary-fixed": "#241a00",
            "on-error": "#ffffff",
            "on-secondary-fixed-variant": "#304866"
          },
          "borderRadius": {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
          },
          "spacing": {
            "space-xs": "0.25rem",
            "gutter-mobile": "1rem",
            "space-lg": "1.5rem",
            "space-xl": "2rem",
            "space-md": "1rem",
            "margin": "2rem",
            "gutter": "1.5rem",
            "space-sm": "0.5rem",
            "margin-mobile": "1rem"
          },
          "fontFamily": {
            "headline-md": ["Plus Jakarta Sans"],
            "headline-xl-mobile": ["Plus Jakarta Sans"],
            "body-sm": ["Inter"],
            "headline-xl": ["Plus Jakarta Sans"],
            "headline-lg": ["Plus Jakarta Sans"],
            "label-lg": ["Inter"],
            "headline-lg-mobile": ["Plus Jakarta Sans"],
            "body-lg": ["Inter"],
            "body-md": ["Inter"],
            "headline-sm": ["Plus Jakarta Sans"],
            "label-md": ["Inter"],
            "label-sm": ["Inter"]
          },
          "fontSize": {
            "headline-md": ["22px", { "lineHeight": "28px", "fontWeight": "600" }],
            "headline-xl-mobile": ["30px", { "lineHeight": "38px", "letterSpacing": "-0.01em", "fontWeight": "700" }],
            "body-sm": ["12px", { "lineHeight": "16px", "fontWeight": "400" }],
            "headline-xl": ["40px", { "lineHeight": "48px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
            "headline-lg": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.015em", "fontWeight": "600" }],
            "label-lg": ["14px", { "lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600" }],
            "headline-lg-mobile": ["24px", { "lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600" }],
            "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
            "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
            "headline-sm": ["18px", { "lineHeight": "24px", "fontWeight": "600" }],
            "label-md": ["12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "600" }],
            "label-sm": ["11px", { "lineHeight": "14px", "letterSpacing": "0.03em", "fontWeight": "600" }]
          }
        },
      },
    }
  </script>
<style id="physio-mobile-responsive-fix">
  html, body { width:100%; max-width:100%; overflow-x:hidden; }
  *, *::before, *::after { box-sizing:border-box; }
  img, video, canvas, svg { max-width:100%; }
  @media (max-width: 767px) {
    body { width:100%; min-width:0; overflow-x:hidden; }
    body > aside, body > div > aside {
      position:fixed !important; top:0 !important; left:0 !important;
      width:min(82vw, 285px) !important; max-width:285px !important;
      height:100dvh !important; z-index:100 !important;
      transform:translateX(-105%); transition:transform .25s ease;
      overflow-y:auto !important; overflow-x:hidden !important;
    }
    body.physio-menu-open > aside,
    body.physio-menu-open > div > aside { transform:translateX(0) !important; }
    .ml-64 { margin-left:0 !important; }
    .pl-64 { padding-left:0 !important; }
    main, main.flex-1, main.ml-64 {
      width:100% !important; max-width:100% !important;
      min-width:0 !important; margin-left:0 !important;
      padding-left:16px !important; padding-right:16px !important;
    }
    header { max-width:100%; min-width:0; flex-wrap:wrap; gap:10px; }
    header.px-margin, header.px-\[.*\] { padding-left:16px !important; padding-right:16px !important; }
    main h1 { overflow-wrap:anywhere; }
    main .grid { grid-template-columns:minmax(0,1fr) !important; }
    main .lg\:col-span-8, main .lg\:col-span-4,
    main .md\:col-span-6, main .md\:col-span-4,
    main .md\:col-span-8 { grid-column:1 / -1 !important; }
    main .flex-row { flex-wrap:wrap; }
    main table { min-width:560px; }
    main .overflow-x-auto { max-width:100%; overflow-x:auto; }
    main input, main select, main textarea, main button { max-width:100%; }
    main .p-margin { padding:16px !important; }
    main .px-margin { padding-left:16px !important; padding-right:16px !important; }
    main .gap-space-lg { gap:16px !important; }
    .physio-mobile-menu-button {
      display:inline-flex !important; align-items:center; justify-content:center;
      width:42px; height:42px; border:0; border-radius:10px;
      background:#142b45; color:#fff; box-shadow:0 2px 8px #0002;
      position:fixed; top:12px; left:12px; z-index:110;
    }
    .physio-mobile-overlay {
      position:fixed; inset:0; z-index:90; background:rgba(8,20,35,.55);
      display:none;
    }
    body.physio-menu-open .physio-mobile-overlay { display:block; }
    body:not(.physio-menu-open) .physio-mobile-menu-button { display:inline-flex; }
    body:has(> header.md\\:hidden) .physio-mobile-menu-button { display:none !important; }
  }
  @media (max-width:767px) {
    header:not(:has(#mobileMenuBtn)) { padding-left:68px !important; }
    #sidebar.-translate-x-full { transform:translateX(-105%) !important; }
    #sidebar.translate-x-0 { transform:translateX(0) !important; }
  }
  @media (min-width:768px) { .physio-mobile-menu-button,.physio-mobile-overlay { display:none !important; } }
</style>

<style id="physio-final-mobile-fix">
@media (max-width: 767px) {
  html, body { width:100% !important; max-width:100% !important; min-width:0 !important; overflow-x:hidden !important; }
  body { display:block !important; }
  body > aside, body > div > aside, aside.fixed {
    position:fixed !important; inset:0 auto 0 0 !important;
    width:min(82vw, 290px) !important; max-width:290px !important;
    height:100dvh !important; z-index:1002 !important;
    transform:translateX(-105%) !important;
    transition:transform .25s ease !important;
    overflow-y:auto !important; overflow-x:hidden !important;
    margin:0 !important;
  }
  body.physio-menu-open > aside,
  body.physio-menu-open > div > aside,
  body.physio-menu-open aside.fixed { transform:translateX(0) !important; }
  .ml-64, .pl-64, [class~="ml-64"], [class~="pl-64"] {
    margin-left:0 !important; padding-left:0 !important;
  }
  body > div:not(.physio-mobile-overlay),
  body > main, body main, main.flex-1 {
    width:100% !important; max-width:100% !important; min-width:0 !important;
    margin-left:0 !important;
  }
  main { padding-left:14px !important; padding-right:14px !important; }
  header { max-width:100% !important; min-width:0 !important; flex-wrap:wrap !important; gap:10px !important; }
  main .grid { grid-template-columns:minmax(0,1fr) !important; }
  main [class*="col-span-"] { grid-column:1 / -1 !important; }
  main .flex-row { flex-wrap:wrap !important; }
  main section, main article, main .rounded-xl, main .rounded-2xl { min-width:0 !important; max-width:100% !important; }
  main img { max-width:100%; }
  main input, main select, main textarea { width:100%; max-width:100%; min-width:0; }
  main button { max-width:100%; }
  main table { min-width:560px; }
  main .overflow-x-auto { max-width:100% !important; overflow-x:auto !important; }
  main h1, main h2, main h3, main p, main span { overflow-wrap:anywhere; }
  .physio-mobile-trigger {
    display:flex !important; position:fixed !important; top:12px !important; left:12px !important;
    width:42px !important; height:42px !important; align-items:center !important;
    justify-content:center !important; border:0 !important; border-radius:10px !important;
    background:#142b45 !important; color:#fff !important; z-index:1004 !important;
    box-shadow:0 2px 10px #0003 !important; font-size:24px !important;
  }
  .physio-mobile-shade {
    display:none; position:fixed; inset:0; background:rgba(8,20,35,.55);
    z-index:1001;
  }
  body.physio-menu-open .physio-mobile-shade { display:block; }
  body:not(.physio-menu-open) .physio-mobile-trigger { display:flex !important; }
  body > div.pl-64 { padding-top:58px !important; }
  body > div.pl-64 > header { padding-left:64px !important; padding-right:14px !important; }
}
@media (min-width:768px) {
  .physio-mobile-trigger, .physio-mobile-shade { display:none !important; }
}
@media (max-width:420px) {
  main { padding-left:12px !important; padding-right:12px !important; }
  main .p-margin, main .p-8, main .p-6 { padding:14px !important; }
  main .gap-space-lg { gap:12px !important; }
}
</style>


<style id="physio-final-mobile-polish">
@media (max-width:767px){
 html,body{max-width:100%;overflow-x:hidden}
 body{min-width:0}
 header{display:flex;flex-wrap:wrap;align-items:center;gap:10px;padding:12px 14px!important}
 header>div{min-width:0;max-width:100%;flex-wrap:wrap}
 header p,header span{overflow-wrap:anywhere}
 main{min-width:0;max-width:100%;width:100%}
 .physio-mobile-trigger{top:12px!important;left:12px!important}
 body:has(.physio-mobile-trigger) header{padding-left:64px!important}
 main h1{font-size:clamp(1.7rem,7vw,2.25rem)!important;line-height:1.15!important}
 main .grid{min-width:0}
 main form,main section,main article{min-width:0}
}
</style>
</head>
<body class="bg-surface-container-low text-on-surface antialiased min-h-screen flex selection:bg-tertiary-fixed selection:text-primary">
<!-- SideNavBar Anchor Component (Execution per JSON & Style Guide) -->
<aside class="fixed top-0 left-0 h-full w-64 bg-gradient-to-b from-[#142B45] to-[#263F5C] border-r border-outline-variant/30 flex flex-col justify-between py-space-lg px-space-md z-40 shadow-md">
<!-- Brand / Header -->
<div class="flex flex-col gap-space-lg">
<div class="flex items-center gap-space-sm px-space-xs">
<div class="w-11 h-11 rounded-lg bg-surface-container-lowest p-1 flex items-center justify-center shadow-sm overflow-hidden flex-shrink-0">
<img alt="UTeM Logo" class="w-full h-full object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAXr3qIovTI0kSgphXB5YFUlDCrBCTXB-_wxtvgj9NuYWmG3HMoXMrqPJd4MxEhbG2-U7HMZ0-snExLmxGOYERnugksOm0Jqh8JxUnaYeDb1eQwoigdy33Hrp5sAawkihu9QTDPHTMxHhXnnU8KWuUgSXSbGWpaAd5tHIiD4cDXbfOJc5ZarjzPtIjYNruKDZvvm5D0Evt0tjankxMLdkpCJtb4Z5eIowcf0WtR9Rs1SHifJuLUYzPxjQ">
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm font-bold text-on-primary tracking-tight leading-none">PHYSIO ASSIST</span>
<span class="font-label-sm text-label-sm text-on-primary-container mt-1">Pusat Kesihatan UTeM</span>
</div>
</div>
<!-- Quick Session CTA in Sidebar -->
<button class="w-full bg-tertiary-fixed-dim hover:bg-tertiary-fixed text-primary font-label-lg text-label-lg py-space-sm px-space-md rounded-lg flex items-center justify-center gap-space-xs shadow-sm transition-all duration-150 active:scale-95">
<span class="material-symbols-outlined text-[18px]">add_circle</span>
<span class="">Book New Session</span>
</button>
<!-- Main Portal Navigation Links -->
<nav class="flex flex-col gap-1.5 mt-space-xs">
<!-- Student Dashboard (Active) -->
<a class="flex items-center gap-space-sm bg-primary text-tertiary-fixed font-semibold px-space-md py-space-sm rounded-lg border-l-4 border-tertiary-fixed-dim shadow-inner transition-all duration-150" href="Studentdashboard.php">
<span class="material-symbols-outlined text-tertiary-fixed" data-icon="dashboard">dashboard</span>
<span class="font-label-md text-label-md">Student Dashboard</span>
</a>
<!-- Book Appointment -->
<a class="flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-sm rounded-lg hover:bg-primary/50 hover:text-on-primary transition-colors duration-200" href="Bookappoinment.php">
<span class="material-symbols-outlined" data-icon="calendar_add_on">calendar_add_on</span>
<span class="font-label-md text-label-md">Book Appointment</span>
</a>
<!-- My Appointments -->
<a class="flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-sm rounded-lg hover:bg-primary/50 hover:text-on-primary transition-colors duration-200" href="Myappoinment.php">
<span class="material-symbols-outlined" data-icon="event_available">event_available</span>
<span class="font-label-md text-label-md">My Appointments</span>
</a>
<!-- My Profile -->
<a class="flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-sm rounded-lg hover:bg-primary/50 hover:text-on-primary transition-colors duration-200" href="Myprofile.php">
<span class="material-symbols-outlined" data-icon="account_circle">account_circle</span>
<span class="font-label-md text-label-md">My Profile</span>
</a>
<!-- Logout -->
<a class="flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-sm rounded-lg hover:bg-error/30 hover:text-error-container transition-colors duration-200 mt-2" href="Logout.php">
<span class="material-symbols-outlined" data-icon="logout">logout</span>
<span class="font-label-md text-label-md">Logout</span>
</a>
</nav>
</div>
<!-- Sidebar Institutional Sub-links -->
<div class="border-t border-outline-variant/20 pt-space-md flex flex-col gap-1">
<a class="flex items-center gap-space-sm text-on-primary-container hover:text-on-primary font-label-sm text-label-sm px-space-md py-1.5 rounded-lg transition-colors" href="#support">
<span class="material-symbols-outlined text-[18px]" data-icon="help">help</span>
<span class="">Support</span>
</a>
<a class="flex items-center gap-space-sm text-on-primary-container hover:text-on-primary font-label-sm text-label-sm px-space-md py-1.5 rounded-lg transition-colors" href="#settings">
<span class="material-symbols-outlined text-[18px]" data-icon="settings">settings</span>
<span class="">Settings</span>
</a>
<div class="px-space-md pt-2">
<p class="font-body-sm text-[10px] text-on-primary-container/70 leading-tight">UTeM Clinical Care v2.4</p>
</div>
</div>
</aside>
<!-- Main Canvas Content Area -->
<div class="pl-64 flex-1 flex flex-col min-w-0">
<!-- Top Bar Component -->
<header class="w-full bg-surface-container-lowest border-b border-outline-variant/40 sticky top-0 z-30 px-margin py-3 flex items-center justify-between shadow-sm">
<div class="flex items-center gap-space-md">
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-primary tracking-tight font-bold">Ahmad Danial bin Razak</span>
<span class="font-label-sm text-label-sm text-secondary font-medium tracking-wide">Matric No: B032110045 • Faculty of FTMK</span>
</div>
</div>
<div class="flex items-center gap-space-md">
<!-- Date Display -->
<div class="hidden md:flex items-center gap-1.5 bg-surface-container-low px-3 py-1.5 rounded-lg border border-outline-variant/40 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">calendar_today</span>
<span class="">Monday, 27 October 2024</span>
</div>
<!-- Notification Action -->
<button class="relative w-10 h-10 rounded-lg border border-outline-variant/40 flex items-center justify-center text-secondary hover:text-primary hover:bg-surface-container-low transition-colors duration-150">
<span class="material-symbols-outlined" data-icon="notifications">notifications</span>
<span class="absolute top-2 right-2 w-2 h-2 rounded-full bg-tertiary-fixed-dim ring-2 ring-surface-container-lowest"></span>
</button>
<!-- Quick Top CTA -->
<button class="bg-tertiary-fixed-dim hover:bg-tertiary-fixed text-primary font-label-lg text-label-lg px-4 py-2 rounded-lg flex items-center gap-1.5 shadow-sm transition-all duration-150 active:scale-95">
<span class="material-symbols-outlined text-[18px]">add</span>
<span class="">Book New Appointment</span>
</button>
</div>
</header>
<!-- Content Workspace -->
<main class="flex-1 px-margin py-space-lg max-w-7xl w-full mx-auto flex flex-col gap-space-lg">
<!-- Welcome Banner -->
<section class="w-full rounded-xl bg-gradient-to-r from-[#142B45] via-[#1E3A5F] to-[#263F5C] p-space-lg text-on-primary relative overflow-hidden shadow-sm border border-primary-container">
<!-- Ambient decorative shapes -->
<div class="absolute -right-12 -top-12 w-48 h-48 bg-tertiary-fixed-dim/10 rounded-full blur-2xl pointer-events-none"></div>
<div class="absolute right-32 -bottom-10 w-40 h-40 bg-secondary-fixed/10 rounded-full blur-xl pointer-events-none"></div>
<div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div class="flex flex-col gap-1 max-w-2xl">
<div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-white/10 backdrop-blur-md text-tertiary-fixed font-label-sm text-label-sm w-fit border border-white/10">
<span class="material-symbols-outlined text-[14px]">verified</span>
<span class="">Active Physical Therapy Patient</span>
</div>
<h1 class="font-headline-lg text-headline-lg font-bold text-on-primary tracking-tight mt-1">Welcome Back, Danial! 👋</h1>
<p class="font-body-md text-body-md text-on-primary-container">Your rehabilitation journey is on track. Follow your prescribed home stretch routines between clinical appointments.</p>
</div>
<div class="flex items-center gap-3">
<div class="bg-white/10 backdrop-blur-md rounded-lg p-3 border border-white/10 flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-tertiary-fixed-dim flex items-center justify-center text-primary font-bold text-base">
                83%
              </div>
<div class="flex flex-col pr-2">
<span class="font-label-sm text-label-sm text-tertiary-fixed">Recovery Milestone</span>
<span class="font-body-sm text-body-sm text-white/90">Knee Ligament Phase 2</span>
</div>
</div>
</div>
</div>
</section>
<!-- Summary Metrics (3 Cards) -->
<section class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
<!-- Card 1: Total Appointments -->
<div class="bg-surface-container-lowest p-space-md rounded-xl border border-outline-variant/40 shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface-variant">Total Appointments</span>
<span class="font-headline-lg text-headline-lg font-bold text-primary mt-1">6</span>
<span class="font-body-sm text-body-sm text-secondary mt-0.5">Since August 2024</span>
</div>
<div class="w-12 h-12 rounded-xl bg-surface-container-low border border-outline-variant/30 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[26px]">medical_services</span>
</div>
</div>
<!-- Card 2: Upcoming Appointments -->
<div class="bg-surface-container-lowest p-space-md rounded-xl border-2 border-tertiary-fixed-dim/70 shadow-sm flex items-center justify-between relative overflow-hidden">
<div class="absolute top-0 left-0 h-1 w-full bg-tertiary-fixed-dim"></div>
<div class="flex flex-col">
<div class="flex items-center gap-1.5">
<span class="font-label-md text-label-md text-primary font-semibold">Upcoming Appointments</span>
<span class="w-2 h-2 rounded-full bg-tertiary-fixed-dim animate-pulse"></span>
</div>
<span class="font-headline-lg text-headline-lg font-bold text-primary mt-1">1</span>
<span class="font-label-sm text-label-sm text-tertiary font-medium bg-[#FFF1C2] px-2 py-0.5 rounded w-fit mt-0.5">Scheduled for tomorrow</span>
</div>
<div class="w-12 h-12 rounded-xl bg-[#FFF1C2] border border-tertiary-fixed-dim flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[26px]">event_upcoming</span>
</div>
</div>
<!-- Card 3: Completed Appointments -->
<div class="bg-surface-container-lowest p-space-md rounded-xl border border-outline-variant/40 shadow-sm flex items-center justify-between">
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface-variant">Completed Appointments</span>
<span class="font-headline-lg text-headline-lg font-bold text-primary mt-1">5</span>
<span class="font-body-sm text-body-sm text-[#1B5E20] font-medium flex items-center gap-1 mt-0.5">
<span class="material-symbols-outlined text-[14px]">check_circle</span> 100% Attendance Rate
            </span>
</div>
<div class="w-12 h-12 rounded-xl bg-[#E8F5E9] border border-emerald-200 flex items-center justify-center text-[#1B5E20]">
<span class="material-symbols-outlined text-[26px]">task_alt</span>
</div>
</div>
</section>
<!-- Asymmetric Bento Layout: Upcoming Appointment & Announcements -->
<section class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- Left Column: Upcoming Appointment Details Card (7 Cols) -->
<div class="lg:col-span-7 flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[22px]">calendar_month</span>
<h2 class="font-headline-sm text-headline-sm font-bold text-primary">Upcoming Appointment Details</h2>
</div>
<span class="font-label-sm text-label-sm text-secondary">Session ID: #PT-2024-884</span>
</div>
<!-- Active Appointment Card -->
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-sm overflow-hidden flex flex-col">
<!-- Triage / Clinical Header Indicator -->
<div class="h-1.5 w-full bg-tertiary-fixed-dim"></div>
<div class="p-space-lg flex flex-col gap-space-md">
<!-- Top Row Status & Service Title -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-space-sm border-b border-outline-variant/30">
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-secondary uppercase tracking-wider font-semibold">Treatment Program</span>
<h3 class="font-headline-sm text-headline-sm font-bold text-primary">Sports Injury Rehabilitation</h3>
</div>
<!-- Status Badge -->
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FFF1C2] text-primary border border-tertiary-fixed-dim font-label-md text-label-md w-fit">
<span class="w-2 h-2 rounded-full bg-tertiary-fixed-dim"></span>
                  Confirmed/Approved
                </span>
</div>
<!-- Key Metadata Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md py-space-xs">
<!-- Date & Time -->
<div class="flex items-start gap-3 p-3 rounded-lg bg-surface-container-low border border-outline-variant/30">
<div class="w-9 h-9 rounded-lg bg-white flex items-center justify-center text-primary shadow-xs border border-outline-variant/20">
<span class="material-symbols-outlined text-[20px]">calendar_today</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Scheduled Date</span>
<span class="font-headline-sm text-[16px] font-bold text-primary">28 Oct 2024</span>
<span class="font-body-sm text-body-sm text-secondary">Time: 10:00 AM (45 Mins)</span>
</div>
</div>
<!-- Assigned Physiotherapist -->
<div class="flex items-start gap-3 p-3 rounded-lg bg-surface-container-low border border-outline-variant/30">
<div class="w-9 h-9 rounded-lg bg-white flex items-center justify-center text-primary shadow-xs border border-outline-variant/20">
<span class="material-symbols-outlined text-[20px]">person</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Physiotherapist</span>
<span class="font-headline-sm text-[16px] font-bold text-primary">En. Khairul Nizam</span>
<span class="font-body-sm text-body-sm text-secondary">Senior Physiotherapist PKU</span>
</div>
</div>
<!-- Venue / Location -->
<div class="flex items-start gap-3 p-3 rounded-lg bg-surface-container-low border border-outline-variant/30 sm:col-span-2">
<div class="w-9 h-9 rounded-lg bg-white flex items-center justify-center text-primary shadow-xs border border-outline-variant/20">
<span class="material-symbols-outlined text-[20px]">location_on</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Venue &amp; Clinical Room</span>
<span class="font-headline-sm text-[16px] font-bold text-primary">Bilik Fisioterapi PKU</span>
<span class="font-body-sm text-body-sm text-secondary">Aras 1, Bangunan Pusat Kesihatan Universiti, Kampus Induk Durian Tunggal</span>
</div>
</div>
</div>
<!-- Clinical Instructions note -->
<div class="p-3 bg-secondary-fixed/20 border border-secondary-fixed-dim/40 rounded-lg flex items-start gap-2.5">
<span class="material-symbols-outlined text-secondary text-[20px] mt-0.5">info</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">
<strong class="font-semibold text-primary">Patient Note:</strong> Please wear appropriate university athletic wear. Bring your student matric card and previous recovery diary.
                </p>
</div>
<!-- Action Buttons -->
<div class="flex flex-wrap items-center justify-end gap-space-sm pt-space-xs border-t border-outline-variant/30">
<button class="px-4 py-2 rounded-lg border border-outline-variant text-secondary font-label-md text-label-md hover:bg-surface-container-low transition-colors duration-150">
                  Reschedule
                </button>
<button class="px-4 py-2 rounded-lg bg-primary hover:bg-[#142B45] text-white font-label-md text-label-md shadow-sm transition-colors duration-150 flex items-center gap-1.5">
<span class="">View Details</span>
<span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</button>
</div>
</div>
</div>
</div>
<!-- Right Column: Latest Clinical Announcements & Guidelines (5 Cols) -->
<div class="lg:col-span-5 flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-primary text-[22px]">campaign</span>
<h2 class="font-headline-sm text-headline-sm font-bold text-primary">Latest Clinical Announcements</h2>
</div>
<span class="font-label-sm text-label-sm text-secondary font-medium">PKU Updates</span>
</div>
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-sm p-space-md flex flex-col gap-space-md">
<!-- Announcement 1 -->
<div class="p-3.5 rounded-lg border border-outline-variant/30 hover:border-tertiary-fixed-dim transition-colors bg-white flex flex-col gap-1.5">
<div class="flex items-center justify-between">
<span class="font-label-sm text-[11px] font-semibold text-primary bg-secondary-fixed/30 px-2 py-0.5 rounded">Special Schedule</span>
<span class="font-body-sm text-[11px] text-outline">26 Oct 2024</span>
</div>
<h4 class="font-headline-sm text-[15px] font-bold text-primary">Operating Hours During Exam Week</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                The Physiotherapy Unit will extend services until 7:00 PM throughout the final examination period. Evening slots are reserved for acute muscle spasm relief.
              </p>
<div class="flex items-center gap-1 text-secondary font-label-sm text-label-sm mt-1 cursor-pointer hover:text-primary">
<span class="">Read Official Circular</span>
<span class="material-symbols-outlined text-[14px]">arrow_outward</span>
</div>
</div>
<!-- Announcement 2 -->
<div class="p-3.5 rounded-lg border border-outline-variant/30 hover:border-tertiary-fixed-dim transition-colors bg-white flex flex-col gap-1.5">
<div class="flex items-center justify-between">
<span class="font-label-sm text-[11px] font-semibold text-tertiary bg-[#FFF1C2] px-2 py-0.5 rounded">New Equipment</span>
<span class="font-body-sm text-[11px] text-outline">21 Oct 2024</span>
</div>
<h4 class="font-headline-sm text-[15px] font-bold text-primary">New Ultrasound Therapy Machine Available</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Pusat Kesihatan UTeM has acquired a state-of-the-art dual-frequency ultrasound device for deep tissue tendonitis management and scar tissue reduction.
              </p>
<div class="flex items-center gap-1 text-secondary font-label-sm text-label-sm mt-1 cursor-pointer hover:text-primary">
<span class="">Consultation Guidelines</span>
<span class="material-symbols-outlined text-[14px]">arrow_outward</span>
</div>
</div>
<!-- Announcement 3 (Mini Alert) -->
<div class="p-3 rounded-lg bg-surface-container-low border border-outline-variant/20 flex items-center justify-between">
<div class="flex items-center gap-2.5">
<span class="material-symbols-outlined text-primary text-[20px]">medical_information</span>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-primary font-bold">Emergency Sports Triage</span>
<span class="font-body-sm text-[11px] text-on-surface-variant">Hotline: +606-270 1234 (Ext. 209)</span>
</div>
</div>
<a class="px-2.5 py-1 bg-surface-container-lowest border border-outline-variant text-primary font-label-sm text-label-sm rounded hover:bg-surface-container-high transition-colors" href="tel:+6062701234">Call</a>
</div>
</div>
</div>
</section>
<!-- Bottom Clinical Workflow / Rehabilitation Pathway Micro-view -->
<section class="w-full bg-surface-container-lowest p-space-lg rounded-xl border border-outline-variant/40 shadow-sm flex flex-col gap-space-md">
<div class="flex flex-col md:flex-row md:items-center justify-between gap-2">
<div>
<h3 class="font-headline-sm text-headline-sm font-bold text-primary">Prescribed Rehabilitation Pathway</h3>
<p class="font-body-sm text-body-sm text-secondary">Supervised by Pusat Kesihatan UTeM Sports Therapy Board</p>
</div>
<div class="flex items-center gap-2">
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Stage 2 of 4 (Mobility &amp; Load Restoration)</span>
</div>
</div>
<!-- Visual Progress Tracker -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-3 pt-2">
<div class="p-3 rounded-lg bg-[#E8F5E9] border border-emerald-200 flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-[#1B5E20] font-bold">Step 1: Evaluation</span>
<span class="material-symbols-outlined text-[#1B5E20] text-[18px]">check_circle</span>
</div>
<span class="font-body-sm text-[12px] text-on-surface-variant">Joint mobility &amp; pain mapping (Completed)</span>
</div>
<div class="p-3 rounded-lg bg-[#FFF1C2] border-2 border-tertiary-fixed-dim flex flex-col gap-1">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-primary font-bold">Step 2: Targeted Rehab</span>
<span class="material-symbols-outlined text-primary text-[18px]">progress_activity</span>
</div>
<span class="font-body-sm text-[12px] text-on-surface-variant">Active sessions with En. Khairul Nizam</span>
</div>
<div class="p-3 rounded-lg bg-surface-container-low border border-outline-variant/30 flex flex-col gap-1 opacity-70">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-secondary font-semibold">Step 3: Strength Testing</span>
<span class="material-symbols-outlined text-outline text-[18px]">lock</span>
</div>
<span class="font-body-sm text-[12px] text-on-surface-variant">Isokinetic quadriceps stress assay</span>
</div>
<div class="p-3 rounded-lg bg-surface-container-low border border-outline-variant/30 flex flex-col gap-1 opacity-70">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-secondary font-semibold">Step 4: Sports Clearance</span>
<span class="material-symbols-outlined text-outline text-[18px]">sports</span>
</div>
<span class="font-body-sm text-[12px] text-on-surface-variant">Final discharge certification by PKU</span>
</div>
</div>
</section>
</main>
<!-- Institutional Footer Anchor Component (per JSON blueprint) -->
<footer class="w-full py-space-xl px-margin bg-primary text-on-primary flex flex-col md:flex-row justify-between items-center gap-space-md mt-auto border-t border-outline-variant/20">
<div class="flex flex-col md:flex-row items-center gap-space-md text-center md:text-left">
<span class="font-headline-sm text-headline-sm font-bold text-on-primary tracking-tight">PHYSIO ASSIST</span>
<span class="font-body-sm text-body-sm text-on-primary-container">© 2024 Pusat Kesihatan UTeM, Universiti Teknikal Malaysia Melaka. All rights reserved.</span>
</div>
<div class="flex flex-wrap items-center justify-center gap-space-md font-label-sm text-label-sm">
<a class="text-on-primary-container hover:text-tertiary-fixed transition-colors duration-200" href="#privacy">Privacy Policy</a>
<a class="text-on-primary-container hover:text-tertiary-fixed transition-colors duration-200" href="#terms">Terms of Service</a>
<a class="text-on-primary-container hover:text-tertiary-fixed transition-colors duration-200" href="#directory">Clinical Directory</a>
<a class="text-on-primary-container hover:text-tertiary-fixed transition-colors duration-200" href="#emergency">Emergency Contact</a>
</div>
</footer>
</div>

<script src="app.js"></script>

<script id="physio-final-mobile-menu">
(function () {
  function setupMobileMenu() {
    if (window.innerWidth > 767 || !document.querySelector('aside')) return;
    if (!document.querySelector('.physio-mobile-trigger')) {
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'physio-mobile-trigger';
      btn.setAttribute('aria-label', 'Open navigation menu');
      btn.setAttribute('aria-expanded', 'false');
      btn.innerHTML = '&#9776;';
      document.body.appendChild(btn);
      var shade = document.createElement('div');
      shade.className = 'physio-mobile-shade';
      shade.addEventListener('click', closeMenu);
      document.body.appendChild(shade);
      btn.addEventListener('click', function () {
        var open = document.body.classList.toggle('physio-menu-open');
        btn.setAttribute('aria-expanded', String(open));
        btn.innerHTML = open ? '&times;' : '&#9776;';
      });
    }
    function closeMenu() {
      document.body.classList.remove('physio-menu-open');
      var btn = document.querySelector('.physio-mobile-trigger');
      if (btn) { btn.setAttribute('aria-expanded', 'false'); btn.innerHTML = '&#9776;'; }
    }
    document.querySelectorAll('aside a, aside button').forEach(function (el) {
      if (!el.dataset.mobileCloseBound) {
        el.dataset.mobileCloseBound = '1';
        el.addEventListener('click', closeMenu);
      }
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeMenu(); });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', setupMobileMenu);
  else setupMobileMenu();
  window.addEventListener('resize', function () {
    if (window.innerWidth > 767) document.body.classList.remove('physio-menu-open');
    else setupMobileMenu();
  });
})();
</script>

</body></html>