<?php
session_start();
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Services - PHYSIO ASSIST | Pusat Kesihatan UTeM</title>
<!-- Google Fonts: Plus Jakarta Sans & Inter -->
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet">
<!-- Material Symbols Outlined -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<!-- Tailwind CSS v3 -->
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
    };
  </script>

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

</head>
<body class="bg-background text-on-surface antialiased min-h-screen flex flex-col selection:bg-tertiary-fixed selection:text-tertiary">
<!-- Top Announcement / Email Utility Bar -->
<div class="bg-primary-container text-surface border-b border-outline-variant/30 py-1.5 px-margin">
<div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between text-body-sm font-body-sm text-surface-container-high gap-1">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-tertiary-fixed-dim text-sm" data-icon="mail">mail</span>
<span class="font-medium text-surface-bright">Pusat Kesihatan UTeM</span>
<span class="text-outline-variant">|</span>
<a class="hover:text-tertiary-fixed transition-colors duration-150" href="mailto:pusatkesihatanutem@utem.edu.my">pusatkesihatanutem@utem.edu.my</a>
</div>
<div class="flex items-center gap-space-md text-surface-container-high">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-xs text-tertiary-fixed-dim" data-icon="schedule">schedule</span>
<span class="">Mon - Fri: 8:00 AM - 5:00 PM</span>
</span>
<span class="hidden md:inline text-outline-variant">|</span>
<span class="hidden md:inline text-xs text-secondary-fixed-dim">Clinical Scheduling Hotline: +60 6-270 1000</span>
</div>
</div>
</div>
<!-- Shared Component: TopNavBar (Web Header) -->
<header class="w-full sticky top-0 z-50 bg-surface-container-lowest shadow-sm border-b border-outline-variant">
<div class="max-w-7xl mx-auto px-margin py-3 flex items-center justify-between">
<!-- Brand Cluster -->
<a class="flex items-center gap-space-sm group" href="#">
<img alt="UTeM Logo" class="h-11 w-auto object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD_BC4RN4fIQUs9LxK4p4uWNcB0PsuDe8xDTK7os45uV3-GZZBdst3fPQ9A_bM9fR59BLG7WwNrT_IrTqYKjq8VhFulbFe2ihnn4qBw9nIkh3bNUMoywgDtu9Ety6G_zkdwSgIcai6GXY_Wv8KZPfcJS9lui9HiGk1xl91Owt7Em7E1QLpObEam2Ex0Hh2sJ-eglbXvDv5cwP2B7lgK1CKGHeYdtZMaxhUQaFFRBpzkRGmaVlNdAcwn6g">
<div class="flex flex-col">
<span class="font-headline-md text-headline-md font-bold text-primary tracking-tight group-hover:text-secondary transition-colors duration-200">PHYSIO ASSIST</span>
<span class="font-label-sm text-label-sm text-secondary font-medium tracking-wide">Pusat Kesihatan UTeM</span>
</div>
</a>
<!-- Navigation Links -->
<nav class="hidden md:flex items-center gap-8">
<a class="font-body-md text-body-md text-on-surface-variant font-medium hover:text-primary transition-colors duration-200" href="#">Home</a>
<a class="font-body-md text-body-md text-primary font-semibold border-b-2 border-tertiary-fixed-dim pb-1" href="#">Services</a>
<a class="font-body-md text-body-md text-on-surface-variant font-medium hover:text-primary transition-colors duration-200" href="#">About Us</a>
</nav>
<!-- Trailing Action Cluster -->
<div class="flex items-center gap-space-md">
<!-- Optional Trailing Notification / Mail Icons -->
<div class="hidden lg:flex items-center gap-space-sm text-secondary">
<button aria-label="Inbox messages" class="p-2 rounded-lg hover:bg-surface-container-low transition-colors duration-150">
<span class="material-symbols-outlined text-xl" data-icon="mail">mail</span>
</button>
<button aria-label="Notifications" class="p-2 rounded-lg hover:bg-surface-container-low transition-colors duration-150">
<span class="material-symbols-outlined text-xl" data-icon="notifications">notifications</span>
</button>
</div>
<a class="hidden sm:inline-block font-label-lg text-label-lg text-secondary px-3 py-2 rounded-lg hover:bg-surface-container-low transition-colors duration-200" href="#">
          Login
        </a>
<button class="bg-tertiary-fixed-dim hover:bg-tertiary-fixed text-primary font-headline-sm text-sm px-5 py-2.5 rounded-lg shadow-sm font-semibold transition-all duration-200 ease-in-out active:scale-95 flex items-center gap-1.5 border border-tertiary-fixed-dim">
<span class="material-symbols-outlined text-base" data-icon="calendar_add_on">calendar_add_on</span>
<span class="">Book Appointment</span>
</button>
</div>
</div>
</header>
<!-- Main Content Container -->
<main class="flex-1 w-full bg-background pb-16">
<!-- Hero / Header Banner -->
<section class="relative bg-gradient-to-br from-primary-container via-primary-container to-secondary py-14 px-margin text-on-primary overflow-hidden">
<!-- Subtle Ambient Decorative Watermark Elements -->
<div class="absolute -right-24 -top-24 w-96 h-96 rounded-full bg-secondary/20 blur-3xl pointer-events-none"></div>
<div class="absolute right-1/3 bottom-0 w-64 h-32 bg-tertiary-fixed/10 blur-2xl pointer-events-none"></div>
<div class="max-w-7xl mx-auto relative z-10">
<!-- Breadcrumb Micro-bar -->
<div class="flex items-center gap-2 text-body-sm font-body-sm text-secondary-fixed-dim mb-4">
<a class="hover:text-surface-bright" href="#">Home</a>
<span class="material-symbols-outlined text-xs" data-icon="chevron_right">chevron_right</span>
<span class="text-tertiary-fixed-dim font-medium">Services Catalog</span>
</div>
<div class="max-w-3xl">
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container-lowest/10 border border-surface-container-lowest/20 mb-4 backdrop-blur-sm">
<span class="material-symbols-outlined text-tertiary-fixed-dim text-base" data-icon="verified">verified</span>
<span class="font-label-sm text-label-sm text-secondary-fixed font-semibold tracking-wide">University Health Centre • UTeM Accredited</span>
</div>
<h1 class="font-headline-xl text-headline-xl text-on-primary font-bold tracking-tight mb-4">
            Explore Our Physiotherapy Services
          </h1>
<p class="font-body-lg text-body-lg text-surface-container-high leading-relaxed">
            Comprehensive clinical care tailored for UTeM athletes, students, and university community. Experience evidence-based rehabilitation supported by certified university medical practitioners.
          </p>
</div>
<!-- Quick Filter Metrics / Pills -->
<div class="mt-8 pt-6 border-t border-secondary/40 flex flex-wrap items-center gap-4 text-body-sm">
<span class="font-label-md text-label-md text-secondary-fixed-dim">Clinical Focus:</span>
<span class="inline-flex items-center gap-1.5 px-3 py-1 bg-surface-container-lowest/15 rounded-lg text-surface-bright">
<span class="material-symbols-outlined text-xs text-tertiary-fixed-dim" data-icon="check_circle">check_circle</span>
            Post-Operative Recovery
          </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1 bg-surface-container-lowest/15 rounded-lg text-surface-bright">
<span class="material-symbols-outlined text-xs text-tertiary-fixed-dim" data-icon="check_circle">check_circle</span>
            SUKIPT Athlete Support
          </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1 bg-surface-container-lowest/15 rounded-lg text-surface-bright">
<span class="material-symbols-outlined text-xs text-tertiary-fixed-dim" data-icon="check_circle">check_circle</span>
            Ergonomic &amp; Study Strain Care
          </span>
</div>
</div>
</section>
<!-- Services Catalog Grid Section -->
<section class="max-w-7xl mx-auto px-margin py-12">
<!-- Section Intro Header -->
<div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
<div>
<span class="font-label-md text-label-md text-secondary uppercase tracking-wider font-semibold">Specialized Modules</span>
<h2 class="font-headline-lg text-headline-lg text-primary font-bold tracking-tight mt-1">Core Clinical Offerings</h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-md">
          Appointments include initial bio-mechanic diagnostics, targeted physiotherapy sessions, and guided home reconditioning regimens.
        </p>
</div>
<!-- Bento-inspired 5 Core Cards Layout (3 Top, 2 Bottom Asymmetric Layout) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<!-- Card 1: Musculoskeletal Physiotherapy -->
<article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between border-l-4 border-l-tertiary-fixed-dim p-space-lg">
<div>
<!-- Header with Icon & Duration Badge -->
<div class="flex items-start justify-between mb-4">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-primary-container border border-outline-variant/30">
<span class="material-symbols-outlined text-2xl text-primary" data-icon="personal_injury">personal_injury</span>
</div>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low text-primary font-label-sm text-label-sm font-semibold border border-outline-variant/40">
<span class="material-symbols-outlined text-xs text-secondary" data-icon="timer">timer</span>
                45 mins
              </span>
</div>
<!-- Title & Description -->
<h3 class="font-headline-sm text-headline-sm font-bold text-primary mb-2">Musculoskeletal Physiotherapy</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-6 leading-relaxed">
              Targeted clinical treatment for acute neck, chronic back strain, ligament sprains, muscle tears, and degenerative joint pain resulting from daily academic and workstation wear.
            </p>
<!-- Target Conditions Tags -->
<div class="mb-6">
<h4 class="font-label-sm text-label-sm text-secondary uppercase tracking-wider mb-2 font-semibold">Target Conditions</h4>
<div class="flex flex-wrap gap-1.5">
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Cervical Spondylosis</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Lumbar Strain</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Sciatica</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Myofascial Pain</span>
</div>
</div>
</div>
<!-- Bottom Action -->
<div class="pt-4 border-t border-outline-variant/40 mt-auto">
<button class="w-full bg-tertiary-fixed-dim hover:bg-tertiary-fixed text-primary font-label-lg text-label-lg font-semibold py-2.5 px-4 rounded-lg flex items-center justify-center gap-2 transition-all duration-200 active:scale-95 shadow-sm">
<span class="">Book This Service</span>
<span class="material-symbols-outlined text-base" data-icon="arrow_forward">arrow_forward</span>
</button>
</div>
</article>
<!-- Card 2: Sports Injury Rehabilitation -->
<article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between border-l-4 border-l-tertiary-fixed-dim p-space-lg">
<div>
<!-- Header with Icon & Duration Badge -->
<div class="flex items-start justify-between mb-4">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-primary-container border border-outline-variant/30">
<span class="material-symbols-outlined text-2xl text-primary" data-icon="sports_martial_arts">sports_martial_arts</span>
</div>
<div class="flex items-center gap-2">
<span class="px-2 py-0.5 bg-primary-container text-tertiary-fixed font-label-sm text-label-sm rounded font-bold uppercase tracking-wider">Athletes</span>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low text-primary font-label-sm text-label-sm font-semibold border border-outline-variant/40">
<span class="material-symbols-outlined text-xs text-secondary" data-icon="timer">timer</span>
                  60 mins
                </span>
</div>
</div>
<!-- Title & Description -->
<h3 class="font-headline-sm text-headline-sm font-bold text-primary mb-2">Sports Injury Rehabilitation</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-6 leading-relaxed">
              Specialized active rehabilitation protocol designated for SUKIPT varsity athletes, tournament performers, and campus sports club members seeking return-to-play clearance.
            </p>
<!-- Target Conditions Tags -->
<div class="mb-6">
<h4 class="font-label-sm text-label-sm text-secondary uppercase tracking-wider mb-2 font-semibold">Target Conditions</h4>
<div class="flex flex-wrap gap-1.5">
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">ACL / MCL Post-Op</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Ankle Sprains</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Rotator Cuff Tears</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Shin Splints</span>
</div>
</div>
</div>
<!-- Bottom Action -->
<div class="pt-4 border-t border-outline-variant/40 mt-auto">
<button class="w-full bg-tertiary-fixed-dim hover:bg-tertiary-fixed text-primary font-label-lg text-label-lg font-semibold py-2.5 px-4 rounded-lg flex items-center justify-center gap-2 transition-all duration-200 active:scale-95 shadow-sm">
<span class="">Book This Service</span>
<span class="material-symbols-outlined text-base" data-icon="arrow_forward">arrow_forward</span>
</button>
</div>
</article>
<!-- Card 3: Pain Management -->
<article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between border-l-4 border-l-tertiary-fixed-dim p-space-lg">
<div>
<!-- Header with Icon & Duration Badge -->
<div class="flex items-start justify-between mb-4">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-primary-container border border-outline-variant/30">
<span class="material-symbols-outlined text-2xl text-primary" data-icon="healing">healing</span>
</div>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low text-primary font-label-sm text-label-sm font-semibold border border-outline-variant/40">
<span class="material-symbols-outlined text-xs text-secondary" data-icon="timer">timer</span>
                40 mins
              </span>
</div>
<!-- Title & Description -->
<h3 class="font-headline-sm text-headline-sm font-bold text-primary mb-2">Pain Management</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-6 leading-relaxed">
              Advanced therapeutic physical modalities including therapeutic ultrasound, TENS electrotherapy, cryotherapy, and thermotherapy for symptomatic chronic pain relief.
            </p>
<!-- Target Conditions Tags -->
<div class="mb-6">
<h4 class="font-label-sm text-label-sm text-secondary uppercase tracking-wider mb-2 font-semibold">Target Conditions</h4>
<div class="flex flex-wrap gap-1.5">
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Tendinopathy</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Bursitis</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Nerve Impingement</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Chronic Arthralgia</span>
</div>
</div>
</div>
<!-- Bottom Action -->
<div class="pt-4 border-t border-outline-variant/40 mt-auto">
<button class="w-full bg-tertiary-fixed-dim hover:bg-tertiary-fixed text-primary font-label-lg text-label-lg font-semibold py-2.5 px-4 rounded-lg flex items-center justify-center gap-2 transition-all duration-200 active:scale-95 shadow-sm">
<span class="">Book This Service</span>
<span class="material-symbols-outlined text-base" data-icon="arrow_forward">arrow_forward</span>
</button>
</div>
</article>
<!-- Card 4: Exercise Therapy (Spans 1 col on mobile, 1.5 equivalent in flex/grid) -->
<article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between border-l-4 border-l-tertiary-fixed-dim p-space-lg lg:col-span-1 md:col-span-1">
<div>
<!-- Header with Icon & Duration Badge -->
<div class="flex items-start justify-between mb-4">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-primary-container border border-outline-variant/30">
<span class="material-symbols-outlined text-2xl text-primary" data-icon="fitness_center">fitness_center</span>
</div>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low text-primary font-label-sm text-label-sm font-semibold border border-outline-variant/40">
<span class="material-symbols-outlined text-xs text-secondary" data-icon="timer">timer</span>
                50 mins
              </span>
</div>
<!-- Title & Description -->
<h3 class="font-headline-sm text-headline-sm font-bold text-primary mb-2">Exercise Therapy</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-6 leading-relaxed">
              Customized recovery regimens, functional strength reconditioning, neuromuscular balance training, and progression tracking designed for sustainable physical fitness.
            </p>
<!-- Target Conditions Tags -->
<div class="mb-6">
<h4 class="font-label-sm text-label-sm text-secondary uppercase tracking-wider mb-2 font-semibold">Target Conditions</h4>
<div class="flex flex-wrap gap-1.5">
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Muscle Atrophy</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Post-Cast Mobility</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Core Instability</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Balance Disorders</span>
</div>
</div>
</div>
<!-- Bottom Action -->
<div class="pt-4 border-t border-outline-variant/40 mt-auto">
<button class="w-full bg-tertiary-fixed-dim hover:bg-tertiary-fixed text-primary font-label-lg text-label-lg font-semibold py-2.5 px-4 rounded-lg flex items-center justify-center gap-2 transition-all duration-200 active:scale-95 shadow-sm">
<span class="">Book This Service</span>
<span class="material-symbols-outlined text-base" data-icon="arrow_forward">arrow_forward</span>
</button>
</div>
</article>
<!-- Card 5: Posture and Movement Assessment (Spans 2 cols on desktop for balanced bento grid) -->
<article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between border-l-4 border-l-tertiary-fixed-dim p-space-lg lg:col-span-2 md:col-span-1">
<div>
<!-- Header with Icon & Duration Badge -->
<div class="flex items-start justify-between mb-4">
<div class="flex items-center gap-3">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-primary-container border border-outline-variant/30">
<span class="material-symbols-outlined text-2xl text-primary" data-icon="accessibility_new">accessibility_new</span>
</div>
<div>
<span class="px-2 py-0.5 bg-surface-container-high text-primary font-label-sm text-label-sm rounded font-medium">Screening &amp; Prevention</span>
</div>
</div>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low text-primary font-label-sm text-label-sm font-semibold border border-outline-variant/40">
<span class="material-symbols-outlined text-xs text-secondary" data-icon="timer">timer</span>
                45 mins
              </span>
</div>
<!-- Title & Description -->
<h3 class="font-headline-sm text-headline-sm font-bold text-primary mb-2">Posture and Movement Assessment</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-6 leading-relaxed max-w-2xl">
              Comprehensive ergonomic screening, spinal curvature evaluation, and bio-mechanical gait analysis. Tailored specifically for staff workstation ergonomics, coding marathons, and thesis writing postures.
            </p>
<!-- Target Conditions Tags -->
<div class="mb-6">
<h4 class="font-label-sm text-label-sm text-secondary uppercase tracking-wider mb-2 font-semibold">Target Conditions</h4>
<div class="flex flex-wrap gap-1.5">
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Forward Head Posture (Tech Neck)</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Kyphosis / Scoliosis Screening</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Gait Asymmetry</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Workplace Ergonomic Strain</span>
</div>
</div>
</div>
<!-- Bottom Action -->
<div class="pt-4 border-t border-outline-variant/40 mt-auto flex flex-col sm:flex-row items-center justify-between gap-4">
<span class="text-body-sm font-body-sm text-secondary flex items-center gap-1.5">
<span class="material-symbols-outlined text-sm text-primary" data-icon="description">description</span>
              Includes digital ergonomic posture diagnostic report
            </span>
<button class="w-full sm:w-auto min-w-[200px] bg-tertiary-fixed-dim hover:bg-tertiary-fixed text-primary font-label-lg text-label-lg font-semibold py-2.5 px-6 rounded-lg flex items-center justify-center gap-2 transition-all duration-200 active:scale-95 shadow-sm">
<span class="">Book This Service</span>
<span class="material-symbols-outlined text-base" data-icon="arrow_forward">arrow_forward</span>
</button>
</div>
</article>
</div>
</section>
<!-- Clinical Protocol Highlights / Information Banner -->
<section class="max-w-7xl mx-auto px-margin my-6">
<div class="bg-surface-container-low rounded-xl p-space-lg border border-outline-variant/60 flex flex-col md:flex-row items-center justify-between gap-6">
<div class="flex items-start gap-4">
<div class="p-3 bg-primary text-tertiary-fixed-dim rounded-lg hidden sm:block">
<span class="material-symbols-outlined text-3xl" data-icon="medical_information">medical_information</span>
</div>
<div>
<h4 class="font-headline-sm text-headline-sm font-bold text-primary">Student &amp; Staff Subsidized Healthcare</h4>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">
              Registered UTeM undergraduate, postgraduate students, and active university faculty members are eligible for fully subsidized clinical physiotherapy sessions under university health scheme.
            </p>
</div>
</div>
<div class="shrink-0 flex items-center gap-3">
<span class="font-label-sm text-label-sm text-secondary font-medium">Required at counter:</span>
<span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-container-lowest border border-outline-variant text-primary font-label-sm font-semibold">
<span class="material-symbols-outlined text-sm" data-icon="badge">badge</span>
            UTeM Matric / Staff Card
          </span>
</div>
</div>
</section>
<!-- Bottom CTA Banner -->
<section class="max-w-7xl mx-auto px-margin pt-6 pb-8">
<div class="bg-gradient-to-r from-primary to-primary-container text-on-primary rounded-2xl p-8 md:p-12 relative overflow-hidden shadow-md">
<!-- Background Ambient Accent -->
<div class="absolute -right-10 -bottom-10 w-72 h-72 rounded-full bg-secondary-container/10 blur-2xl"></div>
<div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
<div class="max-w-2xl text-center md:text-left">
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-tertiary-fixed/20 text-tertiary-fixed font-label-sm text-label-sm font-semibold mb-3">
<span class="material-symbols-outlined text-sm" data-icon="contact_support">contact_support</span>
              Personalized Guidance Available
            </div>
<h3 class="font-headline-lg text-headline-lg font-bold text-on-primary mb-3">
              Need assistance deciding?
            </h3>
<p class="font-body-lg text-body-lg text-surface-container-high leading-relaxed">
              Contact Pusat Kesihatan UTeM or book an initial consultation. Our senior physiotherapists will evaluate your specific musculoskeletal condition and formulate an optimal recovery path.
            </p>
</div>
<!-- Action Buttons -->
<div class="flex flex-col sm:flex-row items-center gap-4 w-full md:w-auto shrink-0">
<a class="w-full sm:w-auto bg-surface-container-lowest/10 hover:bg-surface-container-lowest/20 text-on-primary font-label-lg text-label-lg font-semibold py-3 px-6 rounded-lg border border-surface-container-lowest/30 flex items-center justify-center gap-2 transition-all duration-200" href="mailto:pusatkesihatanutem@utem.edu.my">
<span class="material-symbols-outlined text-base" data-icon="call">call</span>
<span class="">Contact Us</span>
</a>
<button class="w-full sm:w-auto bg-tertiary-fixed-dim hover:bg-tertiary-fixed text-primary font-label-lg text-label-lg font-semibold py-3 px-8 rounded-lg shadow-sm flex items-center justify-center gap-2 transition-all duration-200 active:scale-95">
<span class="material-symbols-outlined text-base" data-icon="event_note">event_note</span>
<span class="">Book Initial Consultation</span>
</button>
</div>
</div>
</div>
</section>
</main>
<!-- Shared Component: Institutional Footer -->
<footer class="w-full bg-primary text-on-primary border-t border-outline-variant py-space-xl px-margin">
<div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-space-md">
<!-- Brand & Copyright -->
<div class="flex flex-col items-center md:items-start text-center md:text-left gap-1">
<div class="flex items-center gap-2">
<span class="font-headline-sm text-headline-sm font-bold text-on-primary">PHYSIO ASSIST</span>
<span class="text-xs text-secondary-fixed-dim bg-primary-container px-2 py-0.5 rounded">UTeM Clinic</span>
</div>
<p class="font-body-sm text-body-sm text-on-primary-container">
          © 2024 Pusat Kesihatan UTeM, Universiti Teknikal Malaysia Melaka. All rights reserved.
        </p>
</div>
<!-- Links Cluster -->
<nav class="flex flex-wrap justify-center items-center gap-6 font-label-sm text-label-sm">
<a class="text-on-primary-container hover:text-tertiary-fixed transition-colors duration-200" href="#">Privacy Policy</a>
<a class="text-on-primary-container hover:text-tertiary-fixed transition-colors duration-200" href="#">Terms of Service</a>
<a class="text-on-primary-container hover:text-tertiary-fixed transition-colors duration-200" href="#">Clinical Directory</a>
<a class="text-tertiary-fixed hover:underline flex items-center gap-1 font-semibold" href="#">
<span class="material-symbols-outlined text-xs" data-icon="emergency">emergency</span>
<span class="">Emergency Contact</span>
</a>
</nav>
</div>
</footer>

<script src="app.js"></script>
</body></html>
<!DOCTYPE html><html lang="en"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>Services - PHYSIO ASSIST | Pusat Kesihatan UTeM</title>
<!-- Google Fonts: Plus Jakarta Sans & Inter -->
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet">
<!-- Material Symbols Outlined -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<!-- Tailwind CSS v3 -->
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
    };
  </script>
</head>
<body class="bg-background text-on-surface antialiased min-h-screen flex flex-col selection:bg-tertiary-fixed selection:text-tertiary">
<!-- Top Announcement / Email Utility Bar -->
<div class="bg-primary-container text-surface border-b border-outline-variant/30 py-1.5 px-margin">
<div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between text-body-sm font-body-sm text-surface-container-high gap-1">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-tertiary-fixed-dim text-sm" data-icon="mail">mail</span>
<span class="font-medium text-surface-bright">Pusat Kesihatan UTeM</span>
<span class="text-outline-variant">|</span>
<a class="hover:text-tertiary-fixed transition-colors duration-150" href="mailto:pusatkesihatanutem@utem.edu.my">pusatkesihatanutem@utem.edu.my</a>
</div>
<div class="flex items-center gap-space-md text-surface-container-high">
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-xs text-tertiary-fixed-dim" data-icon="schedule">schedule</span>
<span class="">Mon - Fri: 8:00 AM - 5:00 PM</span>
</span>
<span class="hidden md:inline text-outline-variant">|</span>
<span class="hidden md:inline text-xs text-secondary-fixed-dim">Clinical Scheduling Hotline: +60 6-270 1000</span>
</div>
</div>
</div>
<!-- Shared Component: TopNavBar (Web Header) -->
<header class="w-full sticky top-0 z-50 bg-surface-container-lowest shadow-sm border-b border-outline-variant">
<div class="max-w-7xl mx-auto px-margin py-3 flex items-center justify-between">
<!-- Brand Cluster -->
<a class="flex items-center gap-space-sm group" href="#">
<img alt="UTeM Logo" class="h-11 w-auto object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD_BC4RN4fIQUs9LxK4p4uWNcB0PsuDe8xDTK7os45uV3-GZZBdst3fPQ9A_bM9fR59BLG7WwNrT_IrTqYKjq8VhFulbFe2ihnn4qBw9nIkh3bNUMoywgDtu9Ety6G_zkdwSgIcai6GXY_Wv8KZPfcJS9lui9HiGk1xl91Owt7Em7E1QLpObEam2Ex0Hh2sJ-eglbXvDv5cwP2B7lgK1CKGHeYdtZMaxhUQaFFRBpzkRGmaVlNdAcwn6g">
<div class="flex flex-col">
<span class="font-headline-md text-headline-md font-bold text-primary tracking-tight group-hover:text-secondary transition-colors duration-200">PHYSIO ASSIST</span>
<span class="font-label-sm text-label-sm text-secondary font-medium tracking-wide">Pusat Kesihatan UTeM</span>
</div>
</a>
<!-- Navigation Links -->
<nav class="hidden md:flex items-center gap-8">
<a class="font-body-md text-body-md text-on-surface-variant font-medium hover:text-primary transition-colors duration-200" href="#">Home</a>
<a class="font-body-md text-body-md text-primary font-semibold border-b-2 border-tertiary-fixed-dim pb-1" href="#">Services</a>
<a class="font-body-md text-body-md text-on-surface-variant font-medium hover:text-primary transition-colors duration-200" href="#">About Us</a>
</nav>
<!-- Trailing Action Cluster -->
<div class="flex items-center gap-space-md">
<!-- Optional Trailing Notification / Mail Icons -->
<div class="hidden lg:flex items-center gap-space-sm text-secondary">
<button aria-label="Inbox messages" class="p-2 rounded-lg hover:bg-surface-container-low transition-colors duration-150">
<span class="material-symbols-outlined text-xl" data-icon="mail">mail</span>
</button>
<button aria-label="Notifications" class="p-2 rounded-lg hover:bg-surface-container-low transition-colors duration-150">
<span class="material-symbols-outlined text-xl" data-icon="notifications">notifications</span>
</button>
</div>
<a class="hidden sm:inline-block font-label-lg text-label-lg text-secondary px-3 py-2 rounded-lg hover:bg-surface-container-low transition-colors duration-200" href="#">
          Login
        </a>
<button class="bg-tertiary-fixed-dim hover:bg-tertiary-fixed text-primary font-headline-sm text-sm px-5 py-2.5 rounded-lg shadow-sm font-semibold transition-all duration-200 ease-in-out active:scale-95 flex items-center gap-1.5 border border-tertiary-fixed-dim">
<span class="material-symbols-outlined text-base" data-icon="calendar_add_on">calendar_add_on</span>
<span class="">Book Appointment</span>
</button>
</div>
</div>
</header>
<!-- Main Content Container -->
<main class="flex-1 w-full bg-background pb-16">
<!-- Hero / Header Banner -->
<section class="relative bg-gradient-to-br from-primary-container via-primary-container to-secondary py-14 px-margin text-on-primary overflow-hidden">
<!-- Subtle Ambient Decorative Watermark Elements -->
<div class="absolute -right-24 -top-24 w-96 h-96 rounded-full bg-secondary/20 blur-3xl pointer-events-none"></div>
<div class="absolute right-1/3 bottom-0 w-64 h-32 bg-tertiary-fixed/10 blur-2xl pointer-events-none"></div>
<div class="max-w-7xl mx-auto relative z-10">
<!-- Breadcrumb Micro-bar -->
<div class="flex items-center gap-2 text-body-sm font-body-sm text-secondary-fixed-dim mb-4">
<a class="hover:text-surface-bright" href="#">Home</a>
<span class="material-symbols-outlined text-xs" data-icon="chevron_right">chevron_right</span>
<span class="text-tertiary-fixed-dim font-medium">Services Catalog</span>
</div>
<div class="max-w-3xl">
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-surface-container-lowest/10 border border-surface-container-lowest/20 mb-4 backdrop-blur-sm">
<span class="material-symbols-outlined text-tertiary-fixed-dim text-base" data-icon="verified">verified</span>
<span class="font-label-sm text-label-sm text-secondary-fixed font-semibold tracking-wide">University Health Centre • UTeM Accredited</span>
</div>
<h1 class="font-headline-xl text-headline-xl text-on-primary font-bold tracking-tight mb-4">
            Explore Our Physiotherapy Services
          </h1>
<p class="font-body-lg text-body-lg text-surface-container-high leading-relaxed">
            Comprehensive clinical care tailored for UTeM athletes, students, and university community. Experience evidence-based rehabilitation supported by certified university medical practitioners.
          </p>
</div>
<!-- Quick Filter Metrics / Pills -->
<div class="mt-8 pt-6 border-t border-secondary/40 flex flex-wrap items-center gap-4 text-body-sm">
<span class="font-label-md text-label-md text-secondary-fixed-dim">Clinical Focus:</span>
<span class="inline-flex items-center gap-1.5 px-3 py-1 bg-surface-container-lowest/15 rounded-lg text-surface-bright">
<span class="material-symbols-outlined text-xs text-tertiary-fixed-dim" data-icon="check_circle">check_circle</span>
            Post-Operative Recovery
          </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1 bg-surface-container-lowest/15 rounded-lg text-surface-bright">
<span class="material-symbols-outlined text-xs text-tertiary-fixed-dim" data-icon="check_circle">check_circle</span>
            SUKIPT Athlete Support
          </span>
<span class="inline-flex items-center gap-1.5 px-3 py-1 bg-surface-container-lowest/15 rounded-lg text-surface-bright">
<span class="material-symbols-outlined text-xs text-tertiary-fixed-dim" data-icon="check_circle">check_circle</span>
            Ergonomic &amp; Study Strain Care
          </span>
</div>
</div>
</section>
<!-- Services Catalog Grid Section -->
<section class="max-w-7xl mx-auto px-margin py-12">
<!-- Section Intro Header -->
<div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
<div>
<span class="font-label-md text-label-md text-secondary uppercase tracking-wider font-semibold">Specialized Modules</span>
<h2 class="font-headline-lg text-headline-lg text-primary font-bold tracking-tight mt-1">Core Clinical Offerings</h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-md">
          Appointments include initial bio-mechanic diagnostics, targeted physiotherapy sessions, and guided home reconditioning regimens.
        </p>
</div>
<!-- Bento-inspired 5 Core Cards Layout (3 Top, 2 Bottom Asymmetric Layout) -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
<!-- Card 1: Musculoskeletal Physiotherapy -->
<article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between border-l-4 border-l-tertiary-fixed-dim p-space-lg">
<div>
<!-- Header with Icon & Duration Badge -->
<div class="flex items-start justify-between mb-4">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-primary-container border border-outline-variant/30">
<span class="material-symbols-outlined text-2xl text-primary" data-icon="personal_injury">personal_injury</span>
</div>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low text-primary font-label-sm text-label-sm font-semibold border border-outline-variant/40">
<span class="material-symbols-outlined text-xs text-secondary" data-icon="timer">timer</span>
                45 mins
              </span>
</div>
<!-- Title & Description -->
<h3 class="font-headline-sm text-headline-sm font-bold text-primary mb-2">Musculoskeletal Physiotherapy</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-6 leading-relaxed">
              Targeted clinical treatment for acute neck, chronic back strain, ligament sprains, muscle tears, and degenerative joint pain resulting from daily academic and workstation wear.
            </p>
<!-- Target Conditions Tags -->
<div class="mb-6">
<h4 class="font-label-sm text-label-sm text-secondary uppercase tracking-wider mb-2 font-semibold">Target Conditions</h4>
<div class="flex flex-wrap gap-1.5">
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Cervical Spondylosis</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Lumbar Strain</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Sciatica</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Myofascial Pain</span>
</div>
</div>
</div>
<!-- Bottom Action -->
<div class="pt-4 border-t border-outline-variant/40 mt-auto">
<button class="w-full bg-tertiary-fixed-dim hover:bg-tertiary-fixed text-primary font-label-lg text-label-lg font-semibold py-2.5 px-4 rounded-lg flex items-center justify-center gap-2 transition-all duration-200 active:scale-95 shadow-sm">
<span class="">Book This Service</span>
<span class="material-symbols-outlined text-base" data-icon="arrow_forward">arrow_forward</span>
</button>
</div>
</article>
<!-- Card 2: Sports Injury Rehabilitation -->
<article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between border-l-4 border-l-tertiary-fixed-dim p-space-lg">
<div>
<!-- Header with Icon & Duration Badge -->
<div class="flex items-start justify-between mb-4">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-primary-container border border-outline-variant/30">
<span class="material-symbols-outlined text-2xl text-primary" data-icon="sports_martial_arts">sports_martial_arts</span>
</div>
<div class="flex items-center gap-2">
<span class="px-2 py-0.5 bg-primary-container text-tertiary-fixed font-label-sm text-label-sm rounded font-bold uppercase tracking-wider">Athletes</span>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low text-primary font-label-sm text-label-sm font-semibold border border-outline-variant/40">
<span class="material-symbols-outlined text-xs text-secondary" data-icon="timer">timer</span>
                  60 mins
                </span>
</div>
</div>
<!-- Title & Description -->
<h3 class="font-headline-sm text-headline-sm font-bold text-primary mb-2">Sports Injury Rehabilitation</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-6 leading-relaxed">
              Specialized active rehabilitation protocol designated for SUKIPT varsity athletes, tournament performers, and campus sports club members seeking return-to-play clearance.
            </p>
<!-- Target Conditions Tags -->
<div class="mb-6">
<h4 class="font-label-sm text-label-sm text-secondary uppercase tracking-wider mb-2 font-semibold">Target Conditions</h4>
<div class="flex flex-wrap gap-1.5">
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">ACL / MCL Post-Op</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Ankle Sprains</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Rotator Cuff Tears</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Shin Splints</span>
</div>
</div>
</div>
<!-- Bottom Action -->
<div class="pt-4 border-t border-outline-variant/40 mt-auto">
<button class="w-full bg-tertiary-fixed-dim hover:bg-tertiary-fixed text-primary font-label-lg text-label-lg font-semibold py-2.5 px-4 rounded-lg flex items-center justify-center gap-2 transition-all duration-200 active:scale-95 shadow-sm">
<span class="">Book This Service</span>
<span class="material-symbols-outlined text-base" data-icon="arrow_forward">arrow_forward</span>
</button>
</div>
</article>
<!-- Card 3: Pain Management -->
<article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between border-l-4 border-l-tertiary-fixed-dim p-space-lg">
<div>
<!-- Header with Icon & Duration Badge -->
<div class="flex items-start justify-between mb-4">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-primary-container border border-outline-variant/30">
<span class="material-symbols-outlined text-2xl text-primary" data-icon="healing">healing</span>
</div>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low text-primary font-label-sm text-label-sm font-semibold border border-outline-variant/40">
<span class="material-symbols-outlined text-xs text-secondary" data-icon="timer">timer</span>
                40 mins
              </span>
</div>
<!-- Title & Description -->
<h3 class="font-headline-sm text-headline-sm font-bold text-primary mb-2">Pain Management</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-6 leading-relaxed">
              Advanced therapeutic physical modalities including therapeutic ultrasound, TENS electrotherapy, cryotherapy, and thermotherapy for symptomatic chronic pain relief.
            </p>
<!-- Target Conditions Tags -->
<div class="mb-6">
<h4 class="font-label-sm text-label-sm text-secondary uppercase tracking-wider mb-2 font-semibold">Target Conditions</h4>
<div class="flex flex-wrap gap-1.5">
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Tendinopathy</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Bursitis</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Nerve Impingement</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Chronic Arthralgia</span>
</div>
</div>
</div>
<!-- Bottom Action -->
<div class="pt-4 border-t border-outline-variant/40 mt-auto">
<button class="w-full bg-tertiary-fixed-dim hover:bg-tertiary-fixed text-primary font-label-lg text-label-lg font-semibold py-2.5 px-4 rounded-lg flex items-center justify-center gap-2 transition-all duration-200 active:scale-95 shadow-sm">
<span class="">Book This Service</span>
<span class="material-symbols-outlined text-base" data-icon="arrow_forward">arrow_forward</span>
</button>
</div>
</article>
<!-- Card 4: Exercise Therapy (Spans 1 col on mobile, 1.5 equivalent in flex/grid) -->
<article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between border-l-4 border-l-tertiary-fixed-dim p-space-lg lg:col-span-1 md:col-span-1">
<div>
<!-- Header with Icon & Duration Badge -->
<div class="flex items-start justify-between mb-4">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-primary-container border border-outline-variant/30">
<span class="material-symbols-outlined text-2xl text-primary" data-icon="fitness_center">fitness_center</span>
</div>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low text-primary font-label-sm text-label-sm font-semibold border border-outline-variant/40">
<span class="material-symbols-outlined text-xs text-secondary" data-icon="timer">timer</span>
                50 mins
              </span>
</div>
<!-- Title & Description -->
<h3 class="font-headline-sm text-headline-sm font-bold text-primary mb-2">Exercise Therapy</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-6 leading-relaxed">
              Customized recovery regimens, functional strength reconditioning, neuromuscular balance training, and progression tracking designed for sustainable physical fitness.
            </p>
<!-- Target Conditions Tags -->
<div class="mb-6">
<h4 class="font-label-sm text-label-sm text-secondary uppercase tracking-wider mb-2 font-semibold">Target Conditions</h4>
<div class="flex flex-wrap gap-1.5">
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Muscle Atrophy</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Post-Cast Mobility</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Core Instability</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Balance Disorders</span>
</div>
</div>
</div>
<!-- Bottom Action -->
<div class="pt-4 border-t border-outline-variant/40 mt-auto">
<button class="w-full bg-tertiary-fixed-dim hover:bg-tertiary-fixed text-primary font-label-lg text-label-lg font-semibold py-2.5 px-4 rounded-lg flex items-center justify-center gap-2 transition-all duration-200 active:scale-95 shadow-sm">
<span class="">Book This Service</span>
<span class="material-symbols-outlined text-base" data-icon="arrow_forward">arrow_forward</span>
</button>
</div>
</article>
<!-- Card 5: Posture and Movement Assessment (Spans 2 cols on desktop for balanced bento grid) -->
<article class="bg-surface-container-lowest rounded-xl border border-outline-variant/60 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between border-l-4 border-l-tertiary-fixed-dim p-space-lg lg:col-span-2 md:col-span-1">
<div>
<!-- Header with Icon & Duration Badge -->
<div class="flex items-start justify-between mb-4">
<div class="flex items-center gap-3">
<div class="w-12 h-12 rounded-lg bg-surface-container-low flex items-center justify-center text-primary-container border border-outline-variant/30">
<span class="material-symbols-outlined text-2xl text-primary" data-icon="accessibility_new">accessibility_new</span>
</div>
<div>
<span class="px-2 py-0.5 bg-surface-container-high text-primary font-label-sm text-label-sm rounded font-medium">Screening &amp; Prevention</span>
</div>
</div>
<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container-low text-primary font-label-sm text-label-sm font-semibold border border-outline-variant/40">
<span class="material-symbols-outlined text-xs text-secondary" data-icon="timer">timer</span>
                45 mins
              </span>
</div>
<!-- Title & Description -->
<h3 class="font-headline-sm text-headline-sm font-bold text-primary mb-2">Posture and Movement Assessment</h3>
<p class="font-body-md text-body-md text-on-surface-variant mb-6 leading-relaxed max-w-2xl">
              Comprehensive ergonomic screening, spinal curvature evaluation, and bio-mechanical gait analysis. Tailored specifically for staff workstation ergonomics, coding marathons, and thesis writing postures.
            </p>
<!-- Target Conditions Tags -->
<div class="mb-6">
<h4 class="font-label-sm text-label-sm text-secondary uppercase tracking-wider mb-2 font-semibold">Target Conditions</h4>
<div class="flex flex-wrap gap-1.5">
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Forward Head Posture (Tech Neck)</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Kyphosis / Scoliosis Screening</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Gait Asymmetry</span>
<span class="px-2.5 py-0.5 rounded-md bg-surface-container-low text-on-surface-variant font-label-sm text-label-sm">Workplace Ergonomic Strain</span>
</div>
</div>
</div>
<!-- Bottom Action -->
<div class="pt-4 border-t border-outline-variant/40 mt-auto flex flex-col sm:flex-row items-center justify-between gap-4">
<span class="text-body-sm font-body-sm text-secondary flex items-center gap-1.5">
<span class="material-symbols-outlined text-sm text-primary" data-icon="description">description</span>
              Includes digital ergonomic posture diagnostic report
            </span>
<button class="w-full sm:w-auto min-w-[200px] bg-tertiary-fixed-dim hover:bg-tertiary-fixed text-primary font-label-lg text-label-lg font-semibold py-2.5 px-6 rounded-lg flex items-center justify-center gap-2 transition-all duration-200 active:scale-95 shadow-sm">
<span class="">Book This Service</span>
<span class="material-symbols-outlined text-base" data-icon="arrow_forward">arrow_forward</span>
</button>
</div>
</article>
</div>
</section>
<!-- Clinical Protocol Highlights / Information Banner -->
<section class="max-w-7xl mx-auto px-margin my-6">
<div class="bg-surface-container-low rounded-xl p-space-lg border border-outline-variant/60 flex flex-col md:flex-row items-center justify-between gap-6">
<div class="flex items-start gap-4">
<div class="p-3 bg-primary text-tertiary-fixed-dim rounded-lg hidden sm:block">
<span class="material-symbols-outlined text-3xl" data-icon="medical_information">medical_information</span>
</div>
<div>
<h4 class="font-headline-sm text-headline-sm font-bold text-primary">Student &amp; Staff Subsidized Healthcare</h4>
<p class="font-body-md text-body-md text-on-surface-variant mt-1">
              Registered UTeM undergraduate, postgraduate students, and active university faculty members are eligible for fully subsidized clinical physiotherapy sessions under university health scheme.
            </p>
</div>
</div>
<div class="shrink-0 flex items-center gap-3">
<span class="font-label-sm text-label-sm text-secondary font-medium">Required at counter:</span>
<span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-container-lowest border border-outline-variant text-primary font-label-sm font-semibold">
<span class="material-symbols-outlined text-sm" data-icon="badge">badge</span>
            UTeM Matric / Staff Card
          </span>
</div>
</div>
</section>
<!-- Bottom CTA Banner -->
<section class="max-w-7xl mx-auto px-margin pt-6 pb-8">
<div class="bg-gradient-to-r from-primary to-primary-container text-on-primary rounded-2xl p-8 md:p-12 relative overflow-hidden shadow-md">
<!-- Background Ambient Accent -->
<div class="absolute -right-10 -bottom-10 w-72 h-72 rounded-full bg-secondary-container/10 blur-2xl"></div>
<div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
<div class="max-w-2xl text-center md:text-left">
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-tertiary-fixed/20 text-tertiary-fixed font-label-sm text-label-sm font-semibold mb-3">
<span class="material-symbols-outlined text-sm" data-icon="contact_support">contact_support</span>
              Personalized Guidance Available
            </div>
<h3 class="font-headline-lg text-headline-lg font-bold text-on-primary mb-3">
              Need assistance deciding?
            </h3>
<p class="font-body-lg text-body-lg text-surface-container-high leading-relaxed">
              Contact Pusat Kesihatan UTeM or book an initial consultation. Our senior physiotherapists will evaluate your specific musculoskeletal condition and formulate an optimal recovery path.
            </p>
</div>
<!-- Action Buttons -->
<div class="flex flex-col sm:flex-row items-center gap-4 w-full md:w-auto shrink-0">
<a class="w-full sm:w-auto bg-surface-container-lowest/10 hover:bg-surface-container-lowest/20 text-on-primary font-label-lg text-label-lg font-semibold py-3 px-6 rounded-lg border border-surface-container-lowest/30 flex items-center justify-center gap-2 transition-all duration-200" href="mailto:pusatkesihatanutem@utem.edu.my">
<span class="material-symbols-outlined text-base" data-icon="call">call</span>
<span class="">Contact Us</span>
</a>
<button class="w-full sm:w-auto bg-tertiary-fixed-dim hover:bg-tertiary-fixed text-primary font-label-lg text-label-lg font-semibold py-3 px-8 rounded-lg shadow-sm flex items-center justify-center gap-2 transition-all duration-200 active:scale-95">
<span class="material-symbols-outlined text-base" data-icon="event_note">event_note</span>
<span class="">Book Initial Consultation</span>
</button>
</div>
</div>
</div>
</section>
</main>
<!-- Shared Component: Institutional Footer -->
<footer class="w-full bg-primary text-on-primary border-t border-outline-variant py-space-xl px-margin">
<div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-space-md">
<!-- Brand & Copyright -->
<div class="flex flex-col items-center md:items-start text-center md:text-left gap-1">
<div class="flex items-center gap-2">
<span class="font-headline-sm text-headline-sm font-bold text-on-primary">PHYSIO ASSIST</span>
<span class="text-xs text-secondary-fixed-dim bg-primary-container px-2 py-0.5 rounded">UTeM Clinic</span>
</div>
<p class="font-body-sm text-body-sm text-on-primary-container">
          © 2024 Pusat Kesihatan UTeM, Universiti Teknikal Malaysia Melaka. All rights reserved.
        </p>
</div>
<!-- Links Cluster -->
<nav class="flex flex-wrap justify-center items-center gap-6 font-label-sm text-label-sm">
<a class="text-on-primary-container hover:text-tertiary-fixed transition-colors duration-200" href="#">Privacy Policy</a>
<a class="text-on-primary-container hover:text-tertiary-fixed transition-colors duration-200" href="#">Terms of Service</a>
<a class="text-on-primary-container hover:text-tertiary-fixed transition-colors duration-200" href="#">Clinical Directory</a>
<a class="text-tertiary-fixed hover:underline flex items-center gap-1 font-semibold" href="#">
<span class="material-symbols-outlined text-xs" data-icon="emergency">emergency</span>
<span class="">Emergency Contact</span>
</a>
</nav>
</div>
</footer>

<script src="app.js"></script>
</body></html>