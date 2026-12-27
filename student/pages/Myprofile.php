<?php
session_start();
if (empty($_SESSION['user'])) { header('Location: Loginpage.php'); exit; }
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>PHYSIO ASSIST - Student Profile</title>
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
    .custom-sidebar-gradient {
      background: linear-gradient(135deg, #142b45 0%, #263f5c 100%);
    }
    .elevation-low {
      box-shadow: 0 2px 8px -2px rgba(20, 43, 69, 0.06), 0 1px 4px -1px rgba(20, 43, 69, 0.04);
    }
    .elevation-mid {
      box-shadow: 0 12px 24px -6px rgba(20, 43, 69, 0.10), 0 4px 8px -2px rgba(20, 43, 69, 0.04);
    }
    .elevation-high {
      box-shadow: 0 24px 48px -12px rgba(20, 43, 69, 0.18);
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
<body class="bg-surface font-body-md text-on-surface antialiased min-h-screen flex flex-col justify-between">
<!-- Main Portal Shell Wrapper -->
<div class="flex flex-1 min-h-screen">
<!-- SideNavBar Portal Drawer (Shared Component Anchor) -->
<aside class="fixed top-0 left-0 h-full w-64 flex flex-col justify-between py-space-lg px-space-md z-40 custom-sidebar-gradient border-r border-outline-variant shadow-md">
<!-- Sidebar Top Header & Nav -->
<div class="flex flex-col gap-space-lg">
<!-- Logo & Brand Header -->
<div class="flex items-center gap-space-sm px-space-xs pb-space-sm border-b border-white/10">
<img alt="UTeM Logo" class="w-10 h-10 object-contain rounded-full bg-white p-1 shadow-sm" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAXr3qIovTI0kSgphXB5YFUlDCrBCTXB-_wxtvgj9NuYWmG3HMoXMrqPJd4MxEhbG2-U7HMZ0-snExLmxGOYERnugksOm0Jqh8JxUnaYeDb1eQwoigdy33Hrp5sAawkihu9QTDPHTMxHhXnnU8KWuUgSXSbGWpaAd5tHIiD4cDXbfOJc5ZarjzPtIjYNruKDZvvm5D0Evt0tjankxMLdkpCJtb4Z5eIowcf0WtR9Rs1SHifJuLUYzPxjQ">
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm font-bold text-on-primary tracking-tight leading-tight">PHYSIO ASSIST</span>
<span class="font-label-sm text-label-sm text-on-primary-container leading-none">Pusat Kesihatan UTeM</span>
</div>
</div>
<!-- Primary Navigation Links -->
<nav aria-label="Student Portal Navigation" class="flex flex-col gap-1.5">
<!-- Student Dashboard -->
<a class="flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-sm rounded-lg hover:bg-primary hover:text-on-primary transition-colors duration-200" href="Studentdashboard.php">
<span class="material-symbols-outlined text-[20px]" data-icon="dashboard">dashboard</span>
<span class="font-label-md text-label-md">Student Dashboard</span>
</a>
<!-- Book Appointment -->
<a class="flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-sm rounded-lg hover:bg-primary hover:text-on-primary transition-colors duration-200" href="Bookappoinment.php">
<span class="material-symbols-outlined text-[20px]" data-icon="calendar_add_on">calendar_add_on</span>
<span class="font-label-md text-label-md">Book Appointment</span>
</a>
<!-- My Appointments -->
<a class="flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-sm rounded-lg hover:bg-primary hover:text-on-primary transition-colors duration-200" href="Myappoinment.php">
<span class="material-symbols-outlined text-[20px]" data-icon="event_available">event_available</span>
<span class="font-label-md text-label-md">My Appointments</span>
</a>
<!-- My Profile (ACTIVE TAB) -->
<a aria-current="page" class="flex items-center gap-space-sm bg-primary text-tertiary-fixed font-semibold px-space-md py-space-sm rounded-lg border-l-4 border-tertiary-fixed-dim" href="Myprofile.php">
<span class="material-symbols-outlined text-[20px] text-tertiary-fixed-dim" data-icon="account_circle" data-weight="fill" style="font-variation-settings: 'FILL' 1;">account_circle</span>
<span class="font-label-md text-label-md text-tertiary-fixed">My Profile</span>
</a>
<!-- Logout Button (Triggers Modal) -->
<button class="w-full text-left flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-sm rounded-lg hover:bg-primary hover:text-on-primary transition-colors duration-200" id="sidebar-logout-btn" type="button">
<span class="material-symbols-outlined text-[20px]" data-icon="logout">logout</span>
<span class="font-label-md text-label-md">Logout</span>
</button>
</nav>
</div>
<!-- Sidebar Footer Links -->
<div class="flex flex-col gap-1 border-t border-white/10 pt-space-md">
<a class="flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-xs rounded-lg hover:bg-primary hover:text-on-primary transition-colors duration-200" href="#support">
<span class="material-symbols-outlined text-[18px]" data-icon="help">help</span>
<span class="font-label-sm text-label-sm">Support</span>
</a>
<a class="flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-xs rounded-lg hover:bg-primary hover:text-on-primary transition-colors duration-200" href="#settings">
<span class="material-symbols-outlined text-[18px]" data-icon="settings">settings</span>
<span class="font-label-sm text-label-sm">Settings</span>
</a>
</div>
</aside>
<!-- Main Content Area -->
<main class="ml-64 flex-1 flex flex-col min-w-0 bg-surface">
<!-- Sub-Header Top Bar for Mobile & Quick Actions -->
<header class="w-full bg-surface-container-lowest border-b border-outline-variant py-3 px-margin flex items-center justify-between shadow-sm sticky top-0 z-30">
<div class="flex items-center gap-3">
<span class="text-secondary font-label-md text-label-md flex items-center gap-1">
<span class="material-symbols-outlined text-sm" data-icon="dashboard">dashboard</span>
            Portal /
          </span>
<span class="text-primary font-label-md text-label-md font-bold">My Profile</span>
</div>
<div class="flex items-center gap-3">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#E8F5E9] text-[#1B5E20] border border-[#A5D6A7]">
<span class="w-2 h-2 rounded-full bg-[#2E7D32] animate-pulse"></span>
            UTeM Medical Portal Live
          </span>
</div>
</header>
<!-- Scrollable Content Canvas -->
<div class="p-margin max-w-6xl w-full mx-auto space-y-space-lg flex-1">
<!-- Header Text -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-space-sm border-b border-outline-variant pb-space-md">
<div>
<h1 class="font-headline-lg text-headline-lg font-bold text-primary tracking-tight">Student Profile</h1>
<p class="font-body-md text-body-md text-on-surface-variant">Manage your personal details and account settings.</p>
</div>
<!-- Quick Status Indicator -->
<div class="flex items-center gap-space-xs bg-surface-container-lowest px-space-md py-space-xs rounded-lg border border-outline-variant elevation-low">
<span class="material-symbols-outlined text-secondary" data-icon="verified_user">verified_user</span>
<span class="font-label-sm text-label-sm text-on-surface">Verified UTeM Identity</span>
</div>
</div>
<!-- Profile Overview Header Card -->
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-space-lg elevation-low relative overflow-hidden">
<!-- Subtle Top Indicator Bar -->
<div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-primary-container via-tertiary-fixed-dim to-secondary"></div>
<div class="flex flex-col md:flex-row md:items-center justify-between gap-space-lg pt-1">
<div class="flex flex-col sm:flex-row items-start sm:items-center gap-space-lg">
<!-- Student Avatar Image / Photo -->
<div class="relative">
<img data-profile-avatar class="w-24 h-24 rounded-full object-cover border-4 border-surface-container-low elevation-low ring-2 ring-outline-variant" alt="Your profile picture" src="" onerror="this.style.display='none'">
<div class="mt-2 flex flex-wrap gap-2">
<button type="button" id="upload-profile-picture" class="rounded-lg bg-[#142B45] px-3 py-1.5 text-xs font-semibold text-white">Change picture</button>
<button type="button" id="remove-profile-picture" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700">Remove</button>
<input type="file" id="profile-picture-input" accept="image/jpeg,image/png,image/webp" class="hidden">
</div>
<span class="absolute bottom-0 right-0 bg-[#F4C542] text-primary p-1 rounded-full border-2 border-surface-container-lowest shadow" title="Verified Student">
<span class="material-symbols-outlined text-[16px] block" data-icon="school">school</span>
</span>
</div>
<!-- Student Basic Identification Details -->
<div class="space-y-1">
<div class="flex flex-wrap items-center gap-space-sm">
<h2 data-profile-name class="font-headline-md text-headline-md font-bold text-primary">UTeM Student</h2>
<!-- Active Student Status Badge -->
<span class="inline-flex items-center px-space-sm py-0.5 rounded-full text-xs font-semibold bg-[#FFF1C2] text-primary border border-tertiary-fixed-dim">
<span class="w-1.5 h-1.5 rounded-full bg-[#142B45] mr-1.5"></span>
                    Active Student
                  </span>
</div>
<div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-on-surface-variant font-label-md text-label-md">
<span class="flex items-center gap-1 font-semibold text-secondary">
<span class="material-symbols-outlined text-[16px]" data-icon="badge">badge</span>
                    Student ID: <span data-profile-matric class="text-primary font-bold"></span>
</span>
<span class="hidden sm:inline text-outline-variant">•</span>
<span class="flex items-center gap-1 text-on-surface-variant">
<span class="material-symbols-outlined text-[16px]" data-icon="domain">domain</span>
                    Fakulti Teknologi Maklumat dan Komunikasi (FTMK)
                  </span>
</div>
<p class="font-body-sm text-body-sm text-outline flex items-center gap-1 pt-0.5">
<span class="material-symbols-outlined text-[14px]" data-icon="medical_information">medical_information</span>
                  UTeM Health Clinic Registered Patient • Physiotherapy Therapy Track
                </p>
</div>
</div>
<!-- Profile Overview Quick Action -->
<div class="flex items-center self-end sm:self-center gap-2">
<button class="inline-flex items-center gap-space-xs px-4 py-2 rounded-lg bg-surface-container-low border border-outline-variant text-secondary font-label-md text-label-md hover:bg-surface-container hover:text-primary transition-all duration-200" id="toggle-edit-mode-btn" type="button">
<span class="material-symbols-outlined text-[18px]" data-icon="edit">edit</span>
<span class="">Edit Profile</span>
</button>
</div>
</div>
</div>
<!-- Bento Grid Sections: Section 1 & Section 2 -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<!-- Section 1: Personal Information Form (editable) - 7 cols on large screens -->
<section class="lg:col-span-7 bg-surface-container-lowest rounded-xl border border-outline-variant p-space-lg elevation-low flex flex-col justify-between">
<div>
<div class="flex items-center justify-between border-b border-outline-variant pb-space-sm mb-space-md">
<div class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[22px]" data-icon="person">person</span>
<h3 class="font-headline-sm text-headline-sm font-bold text-primary">Personal Information</h3>
</div>
<span class="text-xs font-medium text-outline">Academic Year 2023/2024</span>
</div>
<!-- Form Controls Grid -->
<form class="space-y-space-md" id="profile-form">
<!-- Full Name -->
<div>
<label class="block font-label-md text-label-md font-semibold text-primary mb-1" for="fullName">Full Name</label>
<div class="relative">
<input class="w-full bg-white border border-outline-variant rounded-lg px-4 py-2.5 font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary-container focus:ring-2 focus:ring-[#FFF1C2] transition-colors" id="fullName" name="fullName" type="text" value="Ahmad Danial bin Razak">
<span class="absolute right-3 top-3 text-outline">
<span class="material-symbols-outlined text-[18px]" data-icon="badge">badge</span>
</span>
</div>
</div>
<!-- Student ID (Read-only) -->
<div>
<div class="flex items-center justify-between mb-1">
<label class="block font-label-md text-label-md font-semibold text-primary" for="studentId">Student ID</label>
<span class="font-label-sm text-label-sm text-secondary bg-surface-container-high px-2 py-0.5 rounded text-[11px] font-medium flex items-center gap-1">
<span class="material-symbols-outlined text-[13px]" data-icon="lock">lock</span>
                      Read-only
                    </span>
</div>
<div class="relative">
<input class="w-full bg-surface-container-low border border-outline-variant rounded-lg px-4 py-2.5 font-body-md text-body-md text-secondary cursor-not-allowed select-none font-mono" id="studentId" name="studentId" readonly="" type="text" value="B032110045">
<span class="absolute right-3 top-3 text-outline">
<span class="material-symbols-outlined text-[18px]" data-icon="pin">pin</span>
</span>
</div>
<p class="mt-1 font-body-sm text-body-sm text-outline">Student ID is linked with UTeM Academic Information System (SMAP).</p>
</div>
<!-- Grid for Email and Phone -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<!-- University Email -->
<div>
<label class="block font-label-md text-label-md font-semibold text-primary mb-1" for="email">University Email</label>
<input class="w-full bg-white border border-outline-variant rounded-lg px-4 py-2.5 font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary-container focus:ring-2 focus:ring-[#FFF1C2] transition-colors" id="email" name="email" type="email" value="b032110045@student.utem.edu.my">
</div>
<!-- Phone Number -->
<div>
<label class="block font-label-md text-label-md font-semibold text-primary mb-1" for="phone">Phone Number</label>
<input class="w-full bg-white border border-outline-variant rounded-lg px-4 py-2.5 font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary-container focus:ring-2 focus:ring-[#FFF1C2] transition-colors" id="phone" name="phone" type="tel" value="+60 11-2345 6789">
</div>
</div>
<!-- Faculty & Program -->
<div class="space-y-space-md pt-1">
<!-- Faculty -->
<div>
<label class="block font-label-md text-label-md font-semibold text-primary mb-1" for="faculty">Faculty</label>
<input class="w-full bg-white border border-outline-variant rounded-lg px-4 py-2.5 font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary-container focus:ring-2 focus:ring-[#FFF1C2] transition-colors" id="faculty" name="faculty" type="text" value="Fakulti Teknologi Maklumat dan Komunikasi (FTMK)">
</div>
<!-- Program -->
<div>
<label class="block font-label-md text-label-md font-semibold text-primary mb-1" for="program">Program</label>
<input class="w-full bg-white border border-outline-variant rounded-lg px-4 py-2.5 font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary-container focus:ring-2 focus:ring-[#FFF1C2] transition-colors" id="program" name="program" type="text" value="Diploma Sains Komputer">
</div>
</div>
<!-- Form Action Buttons -->
<div class="pt-space-md border-t border-outline-variant flex items-center justify-end gap-space-sm">
<button class="px-5 py-2.5 rounded-lg border border-outline-variant bg-transparent text-secondary font-label-lg text-label-lg hover:bg-surface-container-low transition-colors duration-200" type="reset">
                    Cancel
                  </button>
<button class="px-6 py-2.5 rounded-lg bg-[#F4C542] hover:bg-[#E5B734] text-primary font-label-lg text-label-lg font-semibold shadow-sm focus:outline-none focus:ring-2 focus:ring-[#FFF1C2] transition-colors duration-200 flex items-center gap-1.5" type="submit">
<span class="material-symbols-outlined text-[18px]" data-icon="check_circle">check_circle</span>
                    Save Changes
                  </button>
</div>
</form>
</div>
</section>
<!-- Right Column: Section 2 (Security) & Quick Clinic Records - 5 cols -->
<div class="lg:col-span-5 space-y-space-lg">
<!-- Section 2: Security & Change Password -->
<section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-space-lg elevation-low">
<div class="flex items-center gap-space-xs border-b border-outline-variant pb-space-sm mb-space-md">
<span class="material-symbols-outlined text-primary text-[22px]" data-icon="shield">shield</span>
<h3 class="font-headline-sm text-headline-sm font-bold text-primary">Security &amp; Change Password</h3>
</div>
<form class="space-y-space-md" id="password-form">
<!-- Current Password -->
<div>
<label class="block font-label-md text-label-md font-semibold text-primary mb-1" for="currentPassword">Current Password</label>
<div class="relative">
<input class="w-full bg-white border border-outline-variant rounded-lg px-4 py-2.5 font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary-container focus:ring-2 focus:ring-[#FFF1C2] transition-colors" id="currentPassword" name="currentPassword" placeholder="••••••••••••" type="password">
<span class="absolute right-3 top-3 text-outline">
<span class="material-symbols-outlined text-[18px]" data-icon="lock_clock">lock_clock</span>
</span>
</div>
</div>
<!-- New Password -->
<div>
<label class="block font-label-md text-label-md font-semibold text-primary mb-1" for="newPassword">New Password</label>
<div class="relative">
<input class="w-full bg-white border border-outline-variant rounded-lg px-4 py-2.5 font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary-container focus:ring-2 focus:ring-[#FFF1C2] transition-colors" id="newPassword" name="newPassword" placeholder="Enter at least 8 characters" type="password">
<span class="absolute right-3 top-3 text-outline">
<span class="material-symbols-outlined text-[18px]" data-icon="key">key</span>
</span>
</div>
</div>
<!-- Confirm New Password -->
<div>
<label class="block font-label-md text-label-md font-semibold text-primary mb-1" for="confirmPassword">Confirm New Password</label>
<div class="relative">
<input class="w-full bg-white border border-outline-variant rounded-lg px-4 py-2.5 font-body-md text-body-md text-on-surface focus:outline-none focus:border-primary-container focus:ring-2 focus:ring-[#FFF1C2] transition-colors" id="confirmPassword" name="confirmPassword" placeholder="Re-enter your new password" type="password">
<span class="absolute right-3 top-3 text-outline">
<span class="material-symbols-outlined text-[18px]" data-icon="password">password</span>
</span>
</div>
<p class="mt-1.5 font-body-sm text-body-sm text-outline">Password must contain minimum 8 characters with letters &amp; numbers.</p>
</div>
<!-- Update Password Button -->
<div class="pt-space-sm">
<button class="w-full py-2.5 px-4 rounded-lg bg-primary-container hover:bg-secondary text-white font-label-lg text-label-lg font-semibold transition-all duration-200 flex items-center justify-center gap-2 shadow-sm" type="submit">
<span class="material-symbols-outlined text-[18px]" data-icon="security_update_good">security_update_good</span>
                    Update Password
                  </button>
</div>
</form>
</section>
<!-- Supplementary Bento Card: Physiotherapy Appointment History Summary -->
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-space-md elevation-low">
<div class="flex items-center justify-between mb-3 pb-2 border-b border-outline-variant">
<span class="font-label-md text-label-md font-bold text-primary flex items-center gap-1.5">
<span class="material-symbols-outlined text-secondary text-[18px]" data-icon="fitness_center">fitness_center</span>
                  Rehabilitation Summary
                </span>
<span class="font-body-sm text-body-sm text-secondary font-medium">Session #4 of 6</span>
</div>
<div class="flex items-center justify-between text-xs py-1">
<span class="text-on-surface-variant font-medium">Primary Therapist:</span>
<span class="text-primary font-semibold">Dr. Khairul Azman (PT)</span>
</div>
<div class="flex items-center justify-between text-xs py-1">
<span class="text-on-surface-variant font-medium">Treatment Focus:</span>
<span class="text-primary font-semibold">Cervical Spine Mobility</span>
</div>
<div class="mt-3 bg-surface-container-low rounded-lg p-2.5 flex items-center gap-2">
<span class="material-symbols-outlined text-tertiary-fixed-dim text-[18px]" data-icon="info">info</span>
<span class="text-[11px] leading-tight text-on-surface-variant">Next follow-up appointment is scheduled for Thursday, 10:00 AM at Sports Clinic Bilik 3.</span>
</div>
</div>
<!-- Emergency Contact Reminder Card -->
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-space-md elevation-low flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-10 h-10 rounded-full bg-error-container text-error flex items-center justify-center">
<span class="material-symbols-outlined" data-icon="emergency">emergency</span>
</div>
<div>
<h4 class="font-label-md text-label-md font-bold text-primary">Emergency Health Center</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">Hotline: +60 6-270 1000</p>
</div>
</div>
<a class="px-3 py-1.5 rounded-lg border border-outline-variant text-xs font-semibold text-secondary hover:bg-surface-container-low transition-colors" href="tel:+6062701000">
                Call
              </a>
</div>
</div>
</div>
</div>
<!-- Institutional Footer (Shared Component Anchor) -->
<footer class="w-full bg-primary text-on-primary py-space-md px-margin flex flex-col md:flex-row justify-between items-center gap-space-md border-t border-outline-variant mt-space-xl">
<p class="font-body-sm text-body-sm text-on-primary-container text-center md:text-left">
          © 2024 Pusat Kesihatan UTeM, Universiti Teknikal Malaysia Melaka. All rights reserved.
        </p>
<div class="flex flex-wrap items-center justify-center gap-space-md text-on-primary-container font-label-sm text-label-sm">
<a class="hover:text-tertiary-fixed transition-colors duration-200" href="#">Privacy Policy</a>
<span class="text-white/20">•</span>
<a class="hover:text-tertiary-fixed transition-colors duration-200" href="#">Terms of Service</a>
<span class="text-white/20">•</span>
<a class="hover:text-tertiary-fixed transition-colors duration-200" href="#">Clinical Directory</a>
<span class="text-white/20">•</span>
<a class="hover:text-tertiary-fixed transition-colors duration-200" href="#">Emergency Contact</a>
</div>
</footer>
</main>
</div>
<!-- Logout Confirmation Modal (Overlay Component) -->
<div class="fixed inset-0 z-50 flex items-center justify-center bg-[#142B45]/50 backdrop-blur-sm transition-opacity duration-200" id="logout-modal">
<div class="bg-surface-container-lowest max-w-md w-full mx-4 rounded-xl border border-outline-variant p-space-lg elevation-high relative transform transition-transform duration-200 scale-100 animate-in fade-in zoom-in">
<!-- Close Icon Button -->
<button class="absolute top-4 right-4 text-outline hover:text-primary transition-colors" id="modal-close-icon" type="button">
<span class="material-symbols-outlined text-[20px]" data-icon="close">close</span>
</button>
<!-- Modal Icon & Header -->
<div class="flex items-start gap-space-md">
<div class="w-12 h-12 rounded-full bg-[#FFF1C2] border border-tertiary-fixed-dim text-primary flex items-center justify-center flex-shrink-0">
<span class="material-symbols-outlined text-[24px]" data-icon="logout">logout</span>
</div>
<div class="space-y-1">
<h3 class="font-headline-sm text-headline-sm font-bold text-primary">Are you sure you want to log out?</h3>
<p class="font-body-md text-body-md text-on-surface-variant">
            You will need to re-authenticate with your student credentials to access your PHYSIO ASSIST portal and physiotherapy booking calendar.
          </p>
</div>
</div>
<!-- Actions -->
<div class="mt-space-lg pt-space-md border-t border-outline-variant flex items-center justify-end gap-space-sm">
<button class="px-5 py-2.5 rounded-lg border border-outline-variant bg-transparent text-secondary font-label-lg text-label-lg hover:bg-surface-container-low transition-colors duration-200" id="cancel-logout-btn" type="button">
          Cancel
        </button>
<a class="px-6 py-2.5 rounded-lg bg-[#F4C542] hover:bg-[#E5B734] text-primary font-label-lg text-label-lg font-semibold shadow-sm focus:outline-none focus:ring-2 focus:ring-[#FFF1C2] transition-colors duration-200 inline-flex items-center gap-1.5" href="#" id="confirm-logout-btn">
<span class="material-symbols-outlined text-[18px]" data-icon="logout">logout</span>
          Yes, Log Out
        </a>
</div>
</div>
</div>
<!-- Interactive JavaScript for micro-interactions -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
      const modal = document.getElementById('logout-modal');
      const sidebarLogoutBtn = document.getElementById('sidebar-logout-btn');
      const cancelLogoutBtn = document.getElementById('cancel-logout-btn');
      const modalCloseIcon = document.getElementById('modal-close-icon');
      const toggleEditModeBtn = document.getElementById('toggle-edit-mode-btn');
      const fullNameInput = document.getElementById('fullName');

      // Function to show modal
      function showLogoutModal() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
      }

      // Function to hide modal
      function hideLogoutModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
      }

      // Event listeners for modal toggle
      if (sidebarLogoutBtn) sidebarLogoutBtn.addEventListener('click', showLogoutModal);
      if (cancelLogoutBtn) cancelLogoutBtn.addEventListener('click', hideLogoutModal);
      if (modalCloseIcon) modalCloseIcon.addEventListener('click', hideLogoutModal);

      // Dismiss on backdrop click
      modal.addEventListener('click', (e) => {
        if (e.target === modal) hideLogoutModal();
      });

      // Quick focus to personal details on edit profile button
      if (toggleEditModeBtn && fullNameInput) {
        toggleEditModeBtn.addEventListener('click', () => {
          fullNameInput.focus();
          fullNameInput.select();
        });
      }
    });
  </script>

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