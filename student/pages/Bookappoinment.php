<?php
session_start();
if (empty($_SESSION['user'])) { header('Location: Loginpage.php'); exit; }
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>PHYSIO ASSIST - Book Appointment</title>
<!-- Google Fonts & Material Symbols -->
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<!-- Tailwind CSS CDN -->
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
            "headline-md": ["22px", {"lineHeight": "28px", "fontWeight": "600"}],
            "headline-xl-mobile": ["30px", {"lineHeight": "38px", "letterSpacing": "-0.01em", "fontWeight": "700"}],
            "body-sm": ["12px", {"lineHeight": "16px", "fontWeight": "400"}],
            "headline-xl": ["40px", {"lineHeight": "48px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
            "headline-lg": ["32px", {"lineHeight": "40px", "letterSpacing": "-0.015em", "fontWeight": "600"}],
            "label-lg": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600"}],
            "headline-lg-mobile": ["24px", {"lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600"}],
            "body-lg": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
            "body-md": ["14px", {"lineHeight": "20px", "fontWeight": "400"}],
            "headline-sm": ["18px", {"lineHeight": "24px", "fontWeight": "600"}],
            "label-md": ["12px", {"lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "600"}],
            "label-sm": ["11px", {"lineHeight": "14px", "letterSpacing": "0.03em", "fontWeight": "600"}]
          }
        }
      }
    }
  </script>
<style>
    .material-symbols-outlined {
      font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
      display: inline-block;
      vertical-align: middle;
      line-height: 1;
    }
    .custom-gradient-navy {
      background: linear-gradient(135deg, #142B45 0%, #263F5C 100%);
    }
    .ambient-shadow {
      box-shadow: 0 2px 8px -2px rgba(20, 43, 69, 0.06), 0 1px 4px -1px rgba(20, 43, 69, 0.04);
    }
    .popover-shadow {
      box-shadow: 0 12px 24px -6px rgba(20, 43, 69, 0.10), 0 4px 8px -2px rgba(20, 43, 69, 0.04);
    }
  </style>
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

<style id="physio-booking-mobile-header-fix">
@media (max-width: 767px) {
  /* Keep the booking page top bar clear of the floating menu button. */
  body > div.ml-64 > header {
    height: auto !important;
    min-height: 0 !important;
    padding: 12px 12px 12px 66px !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: stretch !important;
    justify-content: flex-start !important;
    gap: 10px !important;
    position: sticky !important;
    top: 0 !important;
  }
  body > div.ml-64 > header > div:first-child {
    width: 100% !important;
    min-width: 0 !important;
    display: flex !important;
    align-items: flex-start !important;
    gap: 7px !important;
    font-size: 11px !important;
    line-height: 1.35 !important;
    white-space: normal !important;
  }
  body > div.ml-64 > header > div:first-child > span:last-child {
    min-width: 0 !important;
    overflow-wrap: normal !important;
  }
  body > div.ml-64 > header > div:last-child {
    width: 100% !important;
    min-width: 0 !important;
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    justify-content: space-between !important;
    flex-wrap: nowrap !important;
    gap: 7px !important;
  }
  body > div.ml-64 > header > div:last-child > div:first-child {
    min-width: 0 !important;
    max-width: 44% !important;
    padding: 5px 8px !important;
    white-space: normal !important;
    line-height: 1.25 !important;
    font-size: 10px !important;
  }
  body > div.ml-64 > header > div:last-child > button {
    flex: 0 0 34px !important;
    width: 34px !important;
    height: 34px !important;
  }
  body > div.ml-64 > header > div:last-child > div:nth-child(3) {
    display: none !important;
  }
  body > div.ml-64 > header > div:last-child > div:last-child {
    min-width: 0 !important;
    flex: 0 1 auto !important;
    gap: 6px !important;
  }
  body > div.ml-64 > header > div:last-child > div:last-child > div:last-child {
    min-width: 0 !important;
  }
  body > div.ml-64 > header > div:last-child > div:last-child span {
    font-size: 10px !important;
    line-height: 1.25 !important;
    overflow-wrap: anywhere !important;
  }
  body > div.ml-64 > main {
    padding-top: 18px !important;
  }
  body > div.ml-64 > main nav[aria-label="Breadcrumbs"] {
    margin-top: 2px !important;
    margin-bottom: 8px !important;
    flex-wrap: wrap !important;
  }
}
@media (max-width: 380px) {
  body > div.ml-64 > header { padding-left: 62px !important; padding-right: 9px !important; }
  body > div.ml-64 > header > div:last-child > div:first-child { max-width: 40% !important; }
  body > div.ml-64 > header > div:last-child > div:last-child > div:last-child { display:none !important; }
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
<body class="bg-background text-on-surface min-h-screen flex antialiased font-body-md text-body-md">
<!-- Left Sidebar (Portal Drawer Anchor) -->
<aside class="fixed top-0 left-0 h-full w-64 flex flex-col justify-between py-space-lg px-space-md z-40 custom-gradient-navy border-r border-outline-variant shadow-md">
<!-- Top Header & Brand -->
<div class="flex flex-col gap-space-lg">
<div class="flex items-center gap-space-sm px-space-xs">
<div class="w-11 h-11 rounded-lg bg-surface-container-lowest p-1 flex items-center justify-center shadow-sm shrink-0">
<img alt="UTeM Logo" class="w-full h-full object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAXr3qIovTI0kSgphXB5YFUlDCrBCTXB-_wxtvgj9NuYWmG3HMoXMrqPJd4MxEhbG2-U7HMZ0-snExLmxGOYERnugksOm0Jqh8JxUnaYeDb1eQwoigdy33Hrp5sAawkihu9QTDPHTMxHhXnnU8KWuUgSXSbGWpaAd5tHIiD4cDXbfOJc5ZarjzPtIjYNruKDZvvm5D0Evt0tjankxMLdkpCJtb4Z5eIowcf0WtR9Rs1SHifJuLUYzPxjQ">
</div>
<div class="flex flex-col overflow-hidden">
<span class="font-headline-sm text-headline-sm font-bold text-on-primary tracking-tight truncate">PHYSIO ASSIST</span>
<span class="font-label-sm text-label-sm text-on-primary-container tracking-wider truncate">Pusat Kesihatan UTeM</span>
</div>
</div>
<!-- Navigation Tabs (5 Tabs per JSON blueprint) -->
<nav aria-label="Main Navigation" class="flex flex-col gap-1.5">
<!-- 1: Student Dashboard -->
<a class="flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-sm rounded-lg hover:bg-primary hover:text-on-primary transition-colors duration-200" href="Studentdashboard.php">
<span class="material-symbols-outlined text-[20px]">dashboard</span>
<span class="font-label-md text-label-md">Student Dashboard</span>
</a>
<!-- 2: Book Appointment (ACTIVE) -->
<a class="flex items-center gap-space-sm bg-primary text-tertiary-fixed font-semibold px-space-md py-space-sm rounded-lg border-l-4 border-tertiary-fixed-dim shadow-sm" href="Bookappoinment.php">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">calendar_add_on</span>
<span class="font-label-md text-label-md">Book Appointment</span>
</a>
<!-- 3: My Appointments -->
<a class="flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-sm rounded-lg hover:bg-primary hover:text-on-primary transition-colors duration-200" href="Myappoinment.php">
<span class="material-symbols-outlined text-[20px]">event_available</span>
<span class="font-label-md text-label-md">My Appointments</span>
</a>
<!-- 4: My Profile -->
<a class="flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-sm rounded-lg hover:bg-primary hover:text-on-primary transition-colors duration-200" href="Myprofile.php">
<span class="material-symbols-outlined text-[20px]">account_circle</span>
<span class="font-label-md text-label-md">My Profile</span>
</a>
<!-- 5: Logout -->
<a class="flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-sm rounded-lg hover:bg-primary hover:text-on-primary transition-colors duration-200 mt-2" href="Logout.php">
<span class="material-symbols-outlined text-[20px]">logout</span>
<span class="font-label-md text-label-md">Logout</span>
</a>
</nav>
</div>
<!-- Bottom Actions / Quick Portal Info -->
<div class="flex flex-col gap-space-sm border-t border-outline-variant/30 pt-space-md">
<div class="px-space-xs py-space-xs flex items-center justify-between">
<a class="flex items-center gap-1.5 text-on-primary-container hover:text-tertiary-fixed text-label-sm font-label-sm transition-colors" href="#support">
<span class="material-symbols-outlined text-[16px]">help</span>
<span class="">Support</span>
</a>
<a class="flex items-center gap-1.5 text-on-primary-container hover:text-tertiary-fixed text-label-sm font-label-sm transition-colors" href="#settings">
<span class="material-symbols-outlined text-[16px]">settings</span>
<span class="">Settings</span>
</a>
</div>
<div class="bg-primary/60 rounded-lg p-space-sm border border-outline-variant/20 flex items-center gap-space-sm">
<span class="material-symbols-outlined text-tertiary-fixed-dim text-[20px]">health_and_safety</span>
<div class="text-on-primary">
<p class="font-label-sm text-label-sm font-semibold">Clinical Support</p>
<p class="font-body-sm text-body-sm text-on-primary-container">Ext. 2380 / 2381</p>
</div>
</div>
</div>
</aside>
<!-- Main Canvas Wrapper -->
<div class="ml-64 flex-1 flex flex-col min-h-screen">
<!-- Top Bar Component -->
<header class="w-full sticky top-0 z-30 px-margin bg-surface-container-lowest border-b border-outline-variant shadow-sm flex items-center justify-between h-16">
<div class="flex items-center gap-space-sm text-on-surface-variant">
<span class="material-symbols-outlined text-[20px]">medical_services</span>
<span class="font-label-md text-label-md text-on-surface-variant">Pusat Kesihatan Universiti • Division of Sports &amp; Rehabilitation Therapy</span>
</div>
<!-- Action Items & Indicators -->
<div class="flex items-center gap-space-md">
<div class="flex items-center gap-1.5 px-space-sm py-1 bg-surface-container-low rounded-full border border-outline-variant">
<span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-medium">Clinic Open (08:30 - 17:00)</span>
</div>
<button class="w-9 h-9 rounded-lg border border-outline-variant flex items-center justify-center text-on-surface-variant hover:text-primary hover:bg-surface-container-low transition-colors duration-200" type="button">
<span class="material-symbols-outlined text-[20px]">mail</span>
</button>
<button class="w-9 h-9 rounded-lg border border-outline-variant flex items-center justify-center text-on-surface-variant hover:text-primary hover:bg-surface-container-low transition-colors duration-200 relative" type="button">
<span class="material-symbols-outlined text-[20px]">notifications</span>
<span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-tertiary-fixed-dim"></span>
</button>
<div class="h-6 w-px bg-outline-variant"></div>
<div class="flex items-center gap-space-sm">
<div class="w-8 h-8 rounded-full bg-primary-container text-tertiary-fixed flex items-center justify-center font-bold text-xs">
            AD
          </div>
<div class="flex flex-col text-left leading-tight">
<span class="font-label-md text-label-md text-primary font-semibold">Ahmad Danial</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">B032110045</span>
</div>
</div>
</div>
</header>
<!-- Content Workspace -->
<main class="flex-1 p-margin max-w-7xl w-full mx-auto">
<!-- Breadcrumb & Header Section -->
<div class="mb-space-lg flex flex-col gap-1">
<nav aria-label="Breadcrumbs" class="flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm mb-1">
<a class="hover:text-primary transition-colors" href="#">Dashboard</a>
<span class="material-symbols-outlined text-[14px]">chevron_right</span>
<span class="text-primary font-semibold">Book Appointment</span>
</nav>
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-sm">
<div>
<h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">Book a Physiotherapy Appointment</h1>
<p class="font-body-md text-body-md text-on-surface-variant mt-0.5">Submit your clinical rehabilitation booking request for evaluation by registered UTeM physiotherapists.</p>
</div>
<div class="flex items-center gap-space-sm shrink-0">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FFF1C2] text-[#142B45] border border-[#F4C542] font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[14px]" style="font-variation-settings: 'FILL' 1;">verified</span>
              Direct Referral Active
            </span>
</div>
</div>
</div>
<!-- Main Layout Grid: Bento / Asymmetric Split -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- Left: Booking Form Card (8 Columns) -->
<div class="lg:col-span-8 bg-surface-container-lowest rounded-xl border border-outline-variant p-space-lg ambient-shadow">
<form class="space-y-space-lg" onsubmit="event.preventDefault();">
<!-- Student Verification Strip (Read-Only) -->
<div>
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-lg text-label-lg text-primary font-semibold flex items-center gap-1.5">
<span class="material-symbols-outlined text-secondary text-[18px]">badge</span>
                  Student Patient Credentials
                </span>
<span class="font-label-sm text-label-sm text-on-surface-variant bg-surface-container-low px-2 py-0.5 rounded border border-outline-variant">Auto-verified via SMP</span>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md p-space-md bg-surface-container-low rounded-lg border border-outline-variant">
<div>
<label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Student Full Name</label>
<div class="relative">
<input class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-space-md py-2.5 font-label-md text-label-md text-primary font-semibold cursor-not-allowed select-all focus:ring-0" readonly="" type="text" value="Ahmad Danial bin Razak">
<span class="material-symbols-outlined absolute right-3 top-2.5 text-on-surface-variant text-[18px]">lock</span>
</div>
</div>
<div>
<label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Student Matric ID &amp; Faculty</label>
<div class="relative">
<input class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-space-md py-2.5 font-label-md text-label-md text-primary font-semibold cursor-not-allowed select-all focus:ring-0" readonly="" type="text" value="B032110045 | FTMK">
<span class="material-symbols-outlined absolute right-3 top-2.5 text-on-surface-variant text-[18px]">school</span>
</div>
</div>
</div>
</div>
<hr class="border-outline-variant/60">
<!-- Physiotherapy Service Dropdown -->
<div>
<label class="block font-label-lg text-label-lg text-primary mb-1" for="service-selector">
                Physiotherapy Service <span class="text-error">*</span>
</label>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">Select the specialized clinical therapy procedure appropriate for your condition.</p>
<div class="relative">
<select class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-space-md py-3 font-body-md text-body-md text-primary appearance-none focus:border-primary focus:ring-2 focus:ring-[#FFF1C2] transition-colors" id="service-selector">
<option disabled="" value="">-- Choose Recommended Service --</option>
<option selected="" value="sports">Sports Injury Rehabilitation</option>
<option value="musculo">Musculoskeletal Physiotherapy</option>
<option value="pain">Pain Management</option>
<option value="exercise">Exercise Therapy</option>
<option value="posture">Posture Assessment</option>
</select>
<span class="material-symbols-outlined pointer-events-none absolute right-3.5 top-3.5 text-on-surface-variant">expand_more</span>
</div>
</div>
<!-- Date Picker & Time Slots Section -->
<div class="space-y-space-md">
<div>
<label class="block font-label-lg text-label-lg text-primary mb-1">
                  Preferred Date <span class="text-error">*</span>
</label>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">Select your prospective date at the Pusat Kesihatan UTeM physiotherapy wing.</p>
<div class="relative max-w-md">
<input class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-space-md py-2.5 font-body-md text-body-md text-primary focus:border-primary focus:ring-2 focus:ring-[#FFF1C2] transition-colors" type="date" value="2024-11-20">
</div>
</div>
<!-- Available Time Slots (Interactive Pills) -->
<div>
<div class="flex items-center justify-between mb-space-xs">
<label class="block font-label-lg text-label-lg text-primary">
                    Available Time Slots <span class="text-error">*</span>
</label>
<span class="font-label-sm text-label-sm text-secondary font-medium">Duration: 45 Minutes</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-sm">Real-time room availability based on current duty roster.</p>
<div aria-label="Available Time Slots" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-space-sm" role="radiogroup">
<!-- Slot 1: 09:00 AM -->
<label class="cursor-pointer border border-outline-variant rounded-lg p-2.5 text-center flex flex-col items-center justify-center bg-surface-container-lowest hover:border-primary transition-all duration-150">
<input class="sr-only" name="time_slot" type="radio" value="09:00 AM">
<span class="font-label-md text-label-md font-semibold text-secondary">09:00 AM</span>
<span class="font-body-sm text-[10px] text-on-surface-variant mt-0.5">3 slots left</span>
</label>
<!-- Slot 2: 10:00 AM [Selected] -->
<label class="cursor-pointer rounded-lg p-2.5 text-center flex flex-col items-center justify-center bg-primary text-white border-2 border-primary shadow-sm relative transition-all duration-150">
<input checked="" class="sr-only" name="time_slot" type="radio" value="10:00 AM">
<div class="flex items-center gap-1.5">
<span class="w-2 h-2 rounded-full bg-[#F4C542]"></span>
<span class="font-label-md text-label-md font-semibold text-white">10:00 AM</span>
</div>
<span class="font-body-sm text-[10px] text-[#ffdf94] mt-0.5 font-medium">Selected Slot</span>
</label>
<!-- Slot 3: 11:30 AM -->
<label class="cursor-pointer border border-outline-variant rounded-lg p-2.5 text-center flex flex-col items-center justify-center bg-surface-container-lowest hover:border-primary transition-all duration-150">
<input class="sr-only" name="time_slot" type="radio" value="11:30 AM">
<span class="font-label-md text-label-md font-semibold text-secondary">11:30 AM</span>
<span class="font-body-sm text-[10px] text-on-surface-variant mt-0.5">1 slot left</span>
</label>
<!-- Slot 4: 02:30 PM -->
<label class="cursor-pointer border border-outline-variant rounded-lg p-2.5 text-center flex flex-col items-center justify-center bg-surface-container-lowest hover:border-primary transition-all duration-150">
<input class="sr-only" name="time_slot" type="radio" value="02:30 PM">
<span class="font-label-md text-label-md font-semibold text-secondary">02:30 PM</span>
<span class="font-body-sm text-[10px] text-on-surface-variant mt-0.5">4 slots left</span>
</label>
<!-- Slot 5: 03:30 PM -->
<label class="cursor-pointer border border-outline-variant rounded-lg p-2.5 text-center flex flex-col items-center justify-center bg-surface-container-lowest hover:border-primary transition-all duration-150">
<input class="sr-only" name="time_slot" type="radio" value="03:30 PM">
<span class="font-label-md text-label-md font-semibold text-secondary">03:30 PM</span>
<span class="font-body-sm text-[10px] text-on-surface-variant mt-0.5">2 slots left</span>
</label>
</div>
</div>
</div>
<!-- Reason for Appointment -->
<div>
<label class="block font-label-lg text-label-lg text-primary mb-1" for="appointment-reason">
                Reason for Appointment <span class="text-error">*</span>
</label>
<div class="relative">
<input class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg px-space-md py-2.5 font-body-md text-body-md text-primary focus:border-primary focus:ring-2 focus:ring-[#FFF1C2] transition-colors" id="appointment-reason" type="text" value="Ankle sprain during inter-faculty football training">
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Briefly outline your primary symptom, injury onset, or referral diagnosis.</p>
</div>
<!-- Additional Notes / Medical History -->
<div>
<label class="block font-label-lg text-label-lg text-primary mb-1" for="medical-history">
                Additional Notes / Medical History
              </label>
<textarea class="w-full bg-surface-container-lowest border border-outline-variant rounded-lg p-space-md font-body-md text-body-md text-primary focus:border-primary focus:ring-2 focus:ring-[#FFF1C2] transition-colors resize-y" id="medical-history" placeholder="Please list past surgical history, current prescription medications, or movement restrictions (Optional)..." rows="3"></textarea>
</div>
<!-- Confirmation Checkbox -->
<div class="p-space-md bg-surface-container-low rounded-lg border border-outline-variant">
<label class="flex items-start gap-space-sm cursor-pointer select-none">
<input checked="" class="mt-1 h-4 w-4 rounded border-outline text-[#142B45] focus:ring-[#F4C542]" type="checkbox">
<span class="font-body-md text-body-md text-primary leading-normal">
                  I confirm that the information provided is accurate and agree to clinic attendance rules.
                </span>
</label>
</div>
<!-- Action Buttons: Yellow Primary and Dark Navy Secondary -->
<div class="flex items-center justify-end gap-space-md pt-space-sm">
<button class="px-space-lg py-2.5 rounded-lg border border-outline-variant text-secondary font-semibold hover:bg-surface-container-low transition-colors duration-150" type="button">
                Cancel
              </button>
<button class="inline-flex items-center gap-2 px-space-xl py-2.5 rounded-lg bg-[#F4C542] hover:bg-[#E5B734] text-[#142B45] font-semibold shadow-sm focus:outline-none focus:ring-4 focus:ring-[#FFF1C2] active:scale-95 transition-all duration-150" type="submit">
<span class="material-symbols-outlined text-[20px]">check_circle</span>
<span class="">Submit Booking</span>
</button>
</div>
</form>
</div>
<!-- Right: Helpful Info Side Box & Context Bento (4 Columns) -->
<div class="lg:col-span-4 space-y-space-lg">
<!-- Important Notice Sticky Box -->
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-space-lg ambient-shadow relative overflow-hidden">
<div class="absolute top-0 left-0 w-full h-1 bg-[#F4C542]"></div>
<div class="flex items-start gap-space-sm mb-space-sm">
<div class="w-8 h-8 rounded-lg bg-[#FFF1C2] flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[#142B45] text-[20px]">info</span>
</div>
<div>
<h3 class="font-headline-sm text-headline-sm text-primary">Important Notice</h3>
<span class="font-label-sm text-label-sm text-on-surface-variant">Pusat Kesihatan UTeM Protocols</span>
</div>
</div>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed mb-space-md">
              Please arrive <strong class="text-primary font-semibold">10 minutes prior</strong> to your slot at Pusat Kesihatan UTeM. Late arrivals exceeding 15 minutes may require rescheduling to avoid delay for ongoing patient treatments.
            </p>
<div class="space-y-space-sm border-t border-outline-variant/60 pt-space-sm">
<div class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md">
<span class="material-symbols-outlined text-[18px] text-secondary">check</span>
<span class="">Bring your student identification card</span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md">
<span class="material-symbols-outlined text-[18px] text-secondary">check</span>
<span class="">Wear comfortable, loose athletic wear</span>
</div>
<div class="flex items-center gap-2 text-on-surface-variant font-label-md text-label-md">
<span class="material-symbols-outlined text-[18px] text-secondary">check</span>
<span class="">Bring previous medical scan reports if any</span>
</div>
</div>
</div>
<!-- Clinic Location & Contact Card -->
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-space-lg ambient-shadow">
<h4 class="font-headline-sm text-headline-sm text-primary mb-space-sm flex items-center gap-2">
<span class="material-symbols-outlined text-secondary text-[20px]">apartment</span>
              Therapy Facility
            </h4>
<div class="space-y-space-sm text-on-surface-variant font-body-sm text-body-sm">
<div class="flex items-start gap-2">
<span class="material-symbols-outlined text-[18px] shrink-0 text-primary">pin_drop</span>
<p class="">Level 1, Rehabilitation Wing, Pusat Kesihatan UTeM, Main Campus Hang Tuah Jaya, 76100 Durian Tunggal, Melaka.</p>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] shrink-0 text-primary">call</span>
<p class="">+60 6-270 2380 / +60 6-270 2381</p>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] shrink-0 text-primary">schedule</span>
<p class="">Mon - Thu: 8:00 AM - 5:00 PM | Fri: 8:00 AM - 12:15 PM, 2:45 PM - 5:00 PM</p>
</div>
</div>
<!-- Triage Priority Indicator Banner -->
<div class="mt-space-md p-space-sm bg-surface-container-low rounded-lg border border-outline-variant flex items-center justify-between">
<div class="flex items-center gap-2">
<span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
<span class="font-label-sm text-label-sm font-semibold text-primary">Standard Student Triage</span>
</div>
<span class="font-label-sm text-label-sm text-on-surface-variant">Tier 2 Routine</span>
</div>
</div>
<!-- Quick FAQ / Support Mini Card -->
<div class="bg-primary text-white rounded-xl p-space-md shadow-md flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-surface-container-lowest/10 flex items-center justify-center text-tertiary-fixed">
<span class="material-symbols-outlined text-[22px]">contact_support</span>
</div>
<div>
<p class="font-label-md text-label-md font-semibold text-white">Need an urgent slot?</p>
<p class="font-body-sm text-body-sm text-on-primary-container">Walk-in for acute athletic trauma</p>
</div>
</div>
<a class="px-3 py-1.5 rounded-lg bg-surface-container-lowest text-primary text-label-sm font-label-sm font-semibold hover:bg-surface-tint hover:text-white transition-colors" href="#">
              Call Hotline
            </a>
</div>
</div>
</div>
</main>
<!-- Footer Component (Institutional Anchor) -->
<footer class="w-full py-space-xl px-margin flex flex-col md:flex-row justify-between items-center gap-space-md bg-primary text-on-primary border-t border-outline-variant mt-auto">
<div class="flex items-center gap-space-sm">
<span class="font-headline-sm text-headline-sm font-bold text-on-primary tracking-tight">PHYSIO ASSIST</span>
<span class="text-on-primary-container font-body-sm text-body-sm">|</span>
<span class="text-on-primary-container font-body-sm text-body-sm">© 2024 Pusat Kesihatan UTeM, Universiti Teknikal Malaysia Melaka. All rights reserved.</span>
</div>
<nav aria-label="Footer Directory" class="flex flex-wrap items-center gap-space-md text-on-primary-container font-label-sm text-label-sm">
<a class="hover:text-tertiary-fixed transition-colors duration-200" href="#">Privacy Policy</a>
<a class="hover:text-tertiary-fixed transition-colors duration-200" href="#">Terms of Service</a>
<a class="hover:text-tertiary-fixed transition-colors duration-200" href="#">Clinical Directory</a>
<a class="hover:text-tertiary-fixed transition-colors duration-200" href="#">Emergency Contact</a>
</nav>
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