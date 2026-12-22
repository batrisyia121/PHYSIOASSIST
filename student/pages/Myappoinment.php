<?php
session_start();
if (empty($_SESSION['user'])) { header('Location: Loginpage.php'); exit; }
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>PHYSIO ASSIST - My Appointments</title>
<!-- Material Symbols Outlined -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<!-- Fonts -->
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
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
        },
      },
    }
  </script>
</head>
<body class="bg-background text-on-surface antialiased min-h-screen flex flex-col md:flex-row font-body-md text-body-md selection:bg-tertiary-fixed selection:text-tertiary">
<!-- Mobile Top Bar for small screens -->
<header class="md:hidden bg-primary-container text-on-primary flex items-center justify-between p-space-md border-b border-outline-variant sticky top-0 z-50">
<div class="flex items-center gap-space-sm">
<img alt="Universiti Teknikal Malaysia Melaka Seal" class="w-8 h-8 rounded bg-surface-container-lowest object-contain p-0.5" src="https://lh3.googleusercontent.com/aida/ALJJyrDkHtUxhRmh9cWxO66S2KxuYsLAEF1HLpuX72zMJ_mTQa60y0QpWbLgGEyrc4IXTaQFuHgj8RCNj1EFPTuL2NNuE5wjlP2bRaQgbUxvr8YTWJlMTLDqGxVWZcK07BjaTT2Z-luenIdDiLnKFqcbYu0hRCyucFNsonow-bRUlh5xhZPYatZp36hQ_YGWQTzHigwJ2EvdGxVNIPskXxEsCwsfaX8CaecjPoteX5X2-o-5">
<span class="font-headline-sm text-headline-sm font-bold tracking-tight text-on-primary">PHYSIO ASSIST</span>
</div>
<div class="flex items-center gap-space-sm">
<button aria-label="Notifications" class="text-on-primary-container p-1 rounded hover:bg-primary transition-colors">
<span class="material-symbols-outlined text-[20px]" data-icon="notifications">notifications</span>
</button>
<button aria-label="Toggle Menu" class="text-on-primary p-1 rounded hover:bg-primary transition-colors" id="mobileMenuBtn">
<span class="material-symbols-outlined text-[24px]" data-icon="menu">menu</span>
</button>
</div>
</header>
<!-- Left Sidebar Navigation (SideNavBar JSON component implementation) -->
<aside class="fixed md:sticky top-0 left-0 h-screen w-64 flex flex-col justify-between py-space-lg px-space-md z-40 bg-gradient-to-b from-[#142B45] to-[#263F5C] border-r border-outline-variant shadow-md transition-transform duration-300 -translate-x-full md:translate-x-0" id="sidebar">
<!-- Header Branding -->
<div>
<div class="flex items-center gap-space-sm px-space-xs mb-space-lg">
<img alt="UTeM Logo" class="w-11 h-11 rounded-lg bg-surface-container-lowest object-contain p-1 shadow-sm flex-shrink-0" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAXr3qIovTI0kSgphXB5YFUlDCrBCTXB-_wxtvgj9NuYWmG3HMoXMrqPJd4MxEhbG2-U7HMZ0-snExLmxGOYERnugksOm0Jqh8JxUnaYeDb1eQwoigdy33Hrp5sAawkihu9QTDPHTMxHhXnnU8KWuUgSXSbGWpaAd5tHIiD4cDXbfOJc5ZarjzPtIjYNruKDZvvm5D0Evt0tjankxMLdkpCJtb4Z5eIowcf0WtR9Rs1SHifJuLUYzPxjQ">
<div>
<h1 class="font-headline-sm text-headline-sm font-bold text-on-primary tracking-tight leading-tight">PHYSIO ASSIST</h1>
<p class="font-label-sm text-label-sm text-on-primary-container tracking-wide">Pusat Kesihatan UTeM</p>
</div>
</div>
<!-- Book New Session Quick Action -->
<div class="mb-space-lg px-space-xs">
<button class="w-full bg-[#F4C542] hover:bg-[#E5B734] text-[#142B45] font-semibold py-2.5 px-space-md rounded-lg flex items-center justify-center gap-space-xs transition-all duration-150 shadow-sm active:scale-95 text-label-lg font-label-lg">
<span class="material-symbols-outlined text-[20px]" data-icon="calendar_add_on">calendar_add_on</span>
<span class="">Book New Session</span>
</button>
</div>
<!-- Navigation Tabs -->
<nav class="space-y-1">
<!-- Student Dashboard -->
<a class="flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-sm rounded-lg hover:bg-primary hover:text-on-primary transition-colors duration-200 font-label-md text-label-md" href="#">
<span class="material-symbols-outlined text-[20px]" data-icon="dashboard">dashboard</span>
<span class="">Student Dashboard</span>
</a>
<!-- Book Appointment -->
<a class="flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-sm rounded-lg hover:bg-primary hover:text-on-primary transition-colors duration-200 font-label-md text-label-md" href="#">
<span class="material-symbols-outlined text-[20px]" data-icon="calendar_add_on">calendar_add_on</span>
<span class="">Book Appointment</span>
</a>
<!-- My Appointments (Active State: JSON instruction and Prompt exact match) -->
<a class="flex items-center gap-space-sm bg-primary text-tertiary-fixed font-semibold px-space-md py-space-sm rounded-lg border-l-4 border-tertiary-fixed-dim transition-all duration-150 font-label-md text-label-md shadow-sm" href="#">
<span class="material-symbols-outlined text-[20px] text-tertiary-fixed-dim" data-icon="event_available">event_available</span>
<span class="text-[#F4C542]">My Appointments</span>
</a>
<!-- My Profile -->
<a class="flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-sm rounded-lg hover:bg-primary hover:text-on-primary transition-colors duration-200 font-label-md text-label-md" href="#">
<span class="material-symbols-outlined text-[20px]" data-icon="account_circle">account_circle</span>
<span class="">My Profile</span>
</a>
<!-- Logout -->
<a class="flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-sm rounded-lg hover:bg-primary hover:text-on-primary transition-colors duration-200 font-label-md text-label-md" href="#">
<span class="material-symbols-outlined text-[20px]" data-icon="logout">logout</span>
<span class="">Logout</span>
</a>
</nav>
</div>
<!-- Footer Utility Links -->
<div class="border-t border-outline-variant/30 pt-space-md space-y-1">
<a class="flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-sm rounded-lg hover:bg-primary hover:text-on-primary transition-colors duration-200 font-label-sm text-label-sm" href="#">
<span class="material-symbols-outlined text-[18px]" data-icon="help">help</span>
<span class="">Support</span>
</a>
<a class="flex items-center gap-space-sm text-on-primary-container font-medium px-space-md py-space-sm rounded-lg hover:bg-primary hover:text-on-primary transition-colors duration-200 font-label-sm text-label-sm" href="#">
<span class="material-symbols-outlined text-[18px]" data-icon="settings">settings</span>
<span class="">Settings</span>
</a>
<div class="px-space-md pt-2">
<div class="flex items-center gap-2 text-on-primary-container text-[11px]">
<span class="inline-block w-2 h-2 rounded-full bg-emerald-400"></span>
<span class="">Klinik UTeM Online</span>
</div>
</div>
</div>
</aside>
<!-- Overlay for Mobile Menu -->
<div class="fixed inset-0 bg-[#142B45]/60 backdrop-blur-sm z-30 hidden md:hidden" id="mobileOverlay"></div>
<!-- Main Canvas / Workspace -->
<main class="flex-1 flex flex-col min-w-0 bg-background overflow-y-auto">
<!-- Sub-header & Institutional Quick Profile Bar -->
<div class="bg-surface-container-lowest border-b border-outline-variant py-space-sm px-space-lg flex items-center justify-between">
<div class="flex items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm">
<span class="font-medium text-secondary">Portal Pelajar</span>
<span class="material-symbols-outlined text-[14px]" data-icon="chevron_right">chevron_right</span>
<span class="text-primary font-semibold">My Appointments</span>
</div>
<div class="flex items-center gap-space-md">
<div class="relative hidden sm:block">
<span class="material-symbols-outlined text-outline text-[18px] absolute left-2.5 top-2" data-icon="mail">mail</span>
<span class="w-2 h-2 rounded-full bg-tertiary-fixed-dim absolute top-1.5 right-1.5 border border-surface-container-lowest"></span>
</div>
<div class="flex items-center gap-space-sm pl-space-sm border-l border-outline-variant">
<div class="w-8 h-8 rounded-full bg-[#142B45] text-tertiary-fixed flex items-center justify-center font-bold text-xs">
            NA
          </div>
<div class="hidden sm:block text-left leading-tight">
<p class="font-label-sm text-label-sm font-semibold text-primary">Naim Anwar</p>
<p class="font-label-sm text-[11px] text-outline">B032110294</p>
</div>
</div>
</div>
</div>
<!-- Main Content Container -->
<div class="p-space-md md:p-space-xl max-w-7xl mx-auto w-full space-y-space-lg">
<!-- Page Header Banner / Intro -->
<section class="flex flex-col md:flex-row md:items-center justify-between gap-space-md">
<div>
<h2 class="font-headline-lg text-headline-lg text-primary tracking-tight">My Appointments</h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">View, manage, and track your physiotherapy sessions.</p>
</div>
<!-- Right Action Button -->
<div class="flex items-center gap-space-sm">
<button class="inline-flex items-center gap-space-xs bg-[#F4C542] hover:bg-[#E5B734] text-[#142B45] font-semibold px-space-lg py-2.5 rounded-lg shadow-sm transition-all duration-200 hover:shadow active:scale-95 font-label-lg text-label-lg">
<span class="material-symbols-outlined text-[20px]" data-icon="calendar_add_on">calendar_add_on</span>
<span class="">Book New Session</span>
</button>
</div>
</section>
<!-- Clinical Metrics Bento Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-space-md shadow-sm flex items-center gap-space-md">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-[26px]" data-icon="calendar_month">calendar_month</span>
</div>
<div>
<p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Total Bookings</p>
<p class="font-headline-md text-headline-md font-bold text-primary">4</p>
</div>
</div>
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-space-md shadow-sm flex items-center gap-space-md">
<div class="w-12 h-12 rounded-lg bg-[#E8F5E9] flex items-center justify-center text-[#1B5E20]">
<span class="material-symbols-outlined text-[26px]" data-icon="check_circle">check_circle</span>
</div>
<div>
<p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Approved</p>
<p class="font-headline-md text-headline-md font-bold text-[#1B5E20]">1</p>
</div>
</div>
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-space-md shadow-sm flex items-center gap-space-md">
<div class="w-12 h-12 rounded-lg bg-[#FFF1C2] flex items-center justify-center text-[#142B45]">
<span class="material-symbols-outlined text-[26px]" data-icon="hourglass_top">hourglass_top</span>
</div>
<div>
<p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Pending Review</p>
<p class="font-headline-md text-headline-md font-bold text-primary">1</p>
</div>
</div>
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-space-md shadow-sm flex items-center gap-space-md">
<div class="w-12 h-12 rounded-lg bg-[#EDEEF0] flex items-center justify-center text-secondary">
<span class="material-symbols-outlined text-[26px]" data-icon="history">history</span>
</div>
<div>
<p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Completed</p>
<p class="font-headline-md text-headline-md font-bold text-secondary">2</p>
</div>
</div>
</div>
<!-- Top Controls Card (Filter Bar, Search Bar, & Action Clusters) -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-space-md md:p-space-lg shadow-sm space-y-space-md">
<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-space-md">
<!-- Search Input Control -->
<div class="relative w-full lg:max-w-md">
<div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-outline">
<span class="material-symbols-outlined text-[20px]" data-icon="search">search</span>
</div>
<input class="w-full pl-10 pr-4 py-2.5 bg-surface-container-lowest border border-outline-variant rounded-lg text-body-md font-body-md placeholder-outline focus:border-primary focus:ring-2 focus:ring-[#F4C542]/40 transition-colors" placeholder="Search by Appointment ID or Service..." type="text">
</div>
<!-- Utility Export Action -->
<div class="flex items-center gap-space-sm justify-end">
<button class="inline-flex items-center gap-space-xs text-[#263F5C] bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant px-space-md py-2 rounded-lg text-label-md font-label-md transition-colors shadow-sm">
<span class="material-symbols-outlined text-[18px]" data-icon="file_download">file_download</span>
<span class="">Export Record</span>
</button>
<button class="inline-flex items-center gap-space-xs text-[#263F5C] bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant px-space-md py-2 rounded-lg text-label-md font-label-md transition-colors shadow-sm">
<span class="material-symbols-outlined text-[18px]" data-icon="filter_list">filter_list</span>
<span class="">Filters</span>
</button>
</div>
</div>
<!-- Status Filter Tabs -->
<div class="border-t border-outline-variant/60 pt-space-sm flex flex-wrap items-center gap-space-xs sm:gap-space-sm overflow-x-auto">
<!-- Filter Tab: All -->
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-label-md font-label-md bg-[#142B45] text-on-primary shadow-sm">
<span class="">All</span>
<span class="bg-[#263F5C] text-tertiary-fixed text-[11px] px-1.5 py-0.5 rounded-full font-semibold">4</span>
</button>
<!-- Filter Tab: Pending -->
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-label-md font-label-md bg-surface-container-lowest text-[#263F5C] border border-outline-variant hover:bg-surface-container-low transition-colors">
<span class="">Pending</span>
<span class="bg-[#FFF1C2] text-[#142B45] text-[11px] px-1.5 py-0.5 rounded-full font-semibold">1</span>
</button>
<!-- Filter Tab: Approved -->
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-label-md font-label-md bg-surface-container-lowest text-[#263F5C] border border-outline-variant hover:bg-surface-container-low transition-colors">
<span class="">Approved</span>
<span class="bg-[#E8F5E9] text-[#1B5E20] text-[11px] px-1.5 py-0.5 rounded-full font-semibold">1</span>
</button>
<!-- Filter Tab: Completed -->
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-label-md font-label-md bg-surface-container-lowest text-[#263F5C] border border-outline-variant hover:bg-surface-container-low transition-colors">
<span class="">Completed</span>
<span class="bg-surface-container-high text-on-surface-variant text-[11px] px-1.5 py-0.5 rounded-full font-semibold">2</span>
</button>
<!-- Filter Tab: Cancelled -->
<button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-label-md font-label-md bg-surface-container-lowest text-[#263F5C] border border-outline-variant hover:bg-surface-container-low transition-colors">
<span class="">Cancelled</span>
<span class="bg-surface-container-high text-outline text-[11px] px-1.5 py-0.5 rounded-full font-semibold">0</span>
</button>
</div>
</div>
<!-- Clean Data Table Container -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
<div class="overflow-x-auto">
<table class="w-full border-collapse text-left">
<thead>
<tr class="bg-surface-container-low/70 border-b border-outline-variant text-primary">
<th class="py-3.5 px-space-lg font-label-md text-label-md uppercase tracking-wider font-semibold" scope="col">Appointment ID</th>
<th class="py-3.5 px-space-md font-label-md text-label-md uppercase tracking-wider font-semibold" scope="col">Service Type</th>
<th class="py-3.5 px-space-md font-label-md text-label-md uppercase tracking-wider font-semibold" scope="col">Date &amp; Time</th>
<th class="py-3.5 px-space-md font-label-md text-label-md uppercase tracking-wider font-semibold" scope="col">Physiotherapist</th>
<th class="py-3.5 px-space-md font-label-md text-label-md uppercase tracking-wider font-semibold" scope="col">Status</th>
<th class="py-3.5 px-space-lg font-label-md text-label-md uppercase tracking-wider font-semibold text-right" scope="col">Actions</th>
</tr>
</thead>
<tbody class="divide-y divide-outline-variant/60 font-body-md text-body-md">
<!-- Row 1: Approved Appointment -->
<tr class="hover:bg-surface-container-low/40 transition-colors group">
<td class="py-4 px-space-lg font-semibold text-primary">
<div class="flex items-center gap-space-xs">
<span class="w-2 h-2 rounded-full bg-emerald-500"></span>
<span class="font-mono text-[13px] tracking-tight text-primary font-bold">PA-2024-0089</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="font-medium text-primary">Sports Injury Rehabilitation</div>
<div class="text-on-surface-variant text-body-sm font-body-sm">Pusat Kesihatan Rehab Bay 2</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex items-center gap-1.5 text-primary font-medium">
<span class="material-symbols-outlined text-[16px] text-secondary" data-icon="calendar_today">calendar_today</span>
<span class="">28 Oct 2024</span>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant text-body-sm font-body-sm">
<span class="material-symbols-outlined text-[16px] text-secondary" data-icon="schedule">schedule</span>
<span class="">10:00 AM</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="flex items-center gap-space-xs">
<div class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center text-xs font-bold">
                      KN
                    </div>
<span class="font-medium text-primary">En. Khairul Nizam</span>
</div>
</td>
<td class="py-4 px-space-md">
<!-- Badge: Approved (Green/Navy tone) -->
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-label-sm font-label-sm bg-[#E8F5E9] text-[#1B5E20] border border-[#A5D6A7]">
<span class="w-1.5 h-1.5 rounded-full bg-[#1B5E20]"></span>
                    Approved
                  </span>
</td>
<td class="py-4 px-space-lg text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-space-xs">
<button class="px-3 py-1.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-[#142B45] font-semibold text-label-sm font-label-sm border border-outline-variant transition-colors">
                      View Details
                    </button>
<button class="px-3 py-1.5 rounded-lg bg-transparent hover:bg-red-50 text-error font-medium text-label-sm font-label-sm border border-error/30 transition-colors">
                      Cancel
                    </button>
</div>
</td>
</tr>
<!-- Row 2: Pending Appointment -->
<tr class="hover:bg-surface-container-low/40 transition-colors group">
<td class="py-4 px-space-lg font-semibold text-primary">
<div class="flex items-center gap-space-xs">
<span class="w-2 h-2 rounded-full bg-[#E5B734]"></span>
<span class="font-mono text-[13px] tracking-tight text-primary font-bold">PA-2024-0092</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="font-medium text-primary">Posture &amp; Movement Assessment</div>
<div class="text-on-surface-variant text-body-sm font-body-sm">Assessment Studio A</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex items-center gap-1.5 text-primary font-medium">
<span class="material-symbols-outlined text-[16px] text-secondary" data-icon="calendar_today">calendar_today</span>
<span class="">04 Nov 2024</span>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant text-body-sm font-body-sm">
<span class="material-symbols-outlined text-[16px] text-secondary" data-icon="schedule">schedule</span>
<span class="">02:30 PM</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="flex items-center gap-space-xs">
<div class="w-7 h-7 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center text-xs font-bold">
                      SS
                    </div>
<span class="font-medium text-primary">Pn. Siti Sarah</span>
</div>
</td>
<td class="py-4 px-space-md">
<!-- Badge: Pending (Yellow tone) -->
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-label-sm font-label-sm bg-[#FFF1C2] text-[#142B45] border border-[#F4C542]">
<span class="w-1.5 h-1.5 rounded-full bg-[#142B45]"></span>
                    Pending
                  </span>
</td>
<td class="py-4 px-space-lg text-right whitespace-nowrap">
<div class="flex items-center justify-end gap-space-xs">
<button class="px-3 py-1.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-[#142B45] font-semibold text-label-sm font-label-sm border border-outline-variant transition-colors">
                      View Details
                    </button>
<button class="px-3 py-1.5 rounded-lg bg-transparent hover:bg-red-50 text-error font-medium text-label-sm font-label-sm border border-error/30 transition-colors">
                      Cancel
                    </button>
</div>
</td>
</tr>
<!-- Row 3: Completed Appointment 1 -->
<tr class="hover:bg-surface-container-low/40 transition-colors group">
<td class="py-4 px-space-lg font-semibold text-primary">
<div class="flex items-center gap-space-xs">
<span class="w-2 h-2 rounded-full bg-slate-400"></span>
<span class="font-mono text-[13px] tracking-tight text-on-surface-variant font-bold">PA-2024-0065</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="font-medium text-primary">Exercise Therapy</div>
<div class="text-on-surface-variant text-body-sm font-body-sm">Gymnasium Rehab Wing</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex items-center gap-1.5 text-primary font-medium">
<span class="material-symbols-outlined text-[16px] text-secondary" data-icon="calendar_today">calendar_today</span>
<span class="">14 Oct 2024</span>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant text-body-sm font-body-sm">
<span class="material-symbols-outlined text-[16px] text-secondary" data-icon="schedule">schedule</span>
<span class="">09:00 AM</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="flex items-center gap-space-xs">
<div class="w-7 h-7 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center text-xs font-bold">
                      KN
                    </div>
<span class="font-medium text-primary">En. Khairul Nizam</span>
</div>
</td>
<td class="py-4 px-space-md">
<!-- Badge: Completed (Blue/Grey tone) -->
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-label-sm font-label-sm bg-surface-container text-secondary border border-outline-variant">
<span class="material-symbols-outlined text-[13px]" data-icon="check">check</span>
                    Completed
                  </span>
</td>
<td class="py-4 px-space-lg text-right whitespace-nowrap">
<button class="px-3.5 py-1.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-[#142B45] font-semibold text-label-sm font-label-sm border border-outline-variant transition-colors">
                    View Summary
                  </button>
</td>
</tr>
<!-- Row 4: Completed Appointment 2 -->
<tr class="hover:bg-surface-container-low/40 transition-colors group">
<td class="py-4 px-space-lg font-semibold text-primary">
<div class="flex items-center gap-space-xs">
<span class="w-2 h-2 rounded-full bg-slate-400"></span>
<span class="font-mono text-[13px] tracking-tight text-on-surface-variant font-bold">PA-2024-0041</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="font-medium text-primary">Musculoskeletal Physiotherapy</div>
<div class="text-on-surface-variant text-body-sm font-body-sm">Therapy Suite 4</div>
</td>
<td class="py-4 px-space-md whitespace-nowrap">
<div class="flex items-center gap-1.5 text-primary font-medium">
<span class="material-symbols-outlined text-[16px] text-secondary" data-icon="calendar_today">calendar_today</span>
<span class="">02 Oct 2024</span>
</div>
<div class="flex items-center gap-1.5 text-on-surface-variant text-body-sm font-body-sm">
<span class="material-symbols-outlined text-[16px] text-secondary" data-icon="schedule">schedule</span>
<span class="">11:30 AM</span>
</div>
</td>
<td class="py-4 px-space-md">
<div class="flex items-center gap-space-xs">
<div class="w-7 h-7 rounded-full bg-surface-container-high text-on-surface-variant flex items-center justify-center text-xs font-bold">
                      AZ
                    </div>
<span class="font-medium text-primary">En. Azlan</span>
</div>
</td>
<td class="py-4 px-space-md">
<!-- Badge: Completed -->
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-label-sm font-label-sm bg-surface-container text-secondary border border-outline-variant">
<span class="material-symbols-outlined text-[13px]" data-icon="check">check</span>
                    Completed
                  </span>
</td>
<td class="py-4 px-space-lg text-right whitespace-nowrap">
<button class="px-3.5 py-1.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-[#142B45] font-semibold text-label-sm font-label-sm border border-outline-variant transition-colors">
                    View Summary
                  </button>
</td>
</tr>
</tbody>
</table>
</div>
<!-- Pagination Section -->
<div class="p-space-md border-t border-outline-variant flex flex-col sm:flex-row items-center justify-between gap-space-md bg-surface-container-lowest">
<div class="text-body-sm font-body-sm text-on-surface-variant">
            Showing <span class="font-semibold text-primary">1</span> to <span class="font-semibold text-primary">4</span> of <span class="font-semibold text-primary">4</span> appointment records
          </div>
<div class="flex items-center gap-space-xs">
<button aria-label="Previous Page" class="p-1.5 rounded-lg border border-outline-variant text-outline hover:bg-surface-container-low transition-colors disabled:opacity-50" disabled="">
<span class="material-symbols-outlined text-[18px]" data-icon="chevron_left">chevron_left</span>
</button>
<button class="w-8 h-8 rounded-lg bg-[#142B45] text-on-primary font-semibold text-label-sm font-label-sm flex items-center justify-center shadow-sm">
              1
            </button>
<button aria-label="Next Page" class="p-1.5 rounded-lg border border-outline-variant text-outline hover:bg-surface-container-low transition-colors disabled:opacity-50" disabled="">
<span class="material-symbols-outlined text-[18px]" data-icon="chevron_right">chevron_right</span>
</button>
</div>
</div>
</div>
<!-- Information Clinical Banner -->
<section class="bg-gradient-to-r from-surface-container-low to-surface-container-lowest border border-outline-variant rounded-xl p-space-lg flex flex-col md:flex-row items-start md:items-center justify-between gap-space-md shadow-sm">
<div class="flex items-start gap-space-md">
<div class="w-10 h-10 rounded-lg bg-[#FFF1C2] text-[#142B45] flex items-center justify-center flex-shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[24px]" data-icon="info">info</span>
</div>
<div>
<h4 class="font-headline-sm text-headline-sm text-primary font-semibold">Appointment Rescheduling Policy</h4>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mt-0.5">
              Cancellation or session modifications must be submitted at least 24 hours prior to your scheduled rehabilitation slot. For emergency clinic inquiries, contact Pusat Kesihatan UTeM extension 3122.
            </p>
</div>
</div>
<button class="whitespace-nowrap px-space-md py-2 text-[#263F5C] hover:text-primary font-semibold text-label-md font-label-md border border-outline-variant rounded-lg bg-surface-container-lowest hover:bg-surface-container-low transition-colors">
          Read Guidelines
        </button>
</section>
</div>
<!-- Institutional Footer (Footer component from JSON) -->
<footer class="mt-auto bg-primary text-on-primary w-full py-space-xl px-margin flex flex-col md:flex-row justify-between items-center gap-space-md border-t border-outline-variant">
<div>
<p class="font-body-sm text-body-sm text-on-primary-container text-center md:text-left">
          © 2024 Pusat Kesihatan UTeM, Universiti Teknikal Malaysia Melaka. All rights reserved.
        </p>
</div>
<div class="flex flex-wrap items-center justify-center gap-space-md">
<a class="text-on-primary-container font-label-sm text-label-sm hover:text-tertiary-fixed transition-colors duration-200" href="#">Privacy Policy</a>
<span class="text-outline-variant/40">•</span>
<a class="text-on-primary-container font-label-sm text-label-sm hover:text-tertiary-fixed transition-colors duration-200" href="#">Terms of Service</a>
<span class="text-outline-variant/40">•</span>
<a class="text-on-primary-container font-label-sm text-label-sm hover:text-tertiary-fixed transition-colors duration-200" href="#">Clinical Directory</a>
<span class="text-outline-variant/40">•</span>
<a class="text-on-primary-container font-label-sm text-label-sm hover:text-tertiary-fixed transition-colors duration-200" href="#">Emergency Contact</a>
</div>
</footer>
</main>
<script>
    // Responsive Mobile Drawer Toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const sidebar = document.getElementById('sidebar');
    const mobileOverlay = document.getElementById('mobileOverlay');

    function toggleMobileMenu() {
      const isClosed = sidebar.classList.contains('-translate-x-full');
      if (isClosed) {
        sidebar.classList.remove('-translate-x-full');
        mobileOverlay.classList.remove('hidden');
      } else {
        sidebar.classList.add('-translate-x-full');
        mobileOverlay.classList.add('hidden');
      }
    }

    if (mobileMenuBtn && sidebar && mobileOverlay) {
      mobileMenuBtn.addEventListener('click', toggleMobileMenu);
      mobileOverlay.addEventListener('click', toggleMobileMenu);
    }
  </script>

<script src="app.js"></script>
</body></html>