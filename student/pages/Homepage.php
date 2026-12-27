<?php
session_start();
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>PHYSIO ASSIST - Pusat Kesihatan UTeM</title>
<!-- Material Symbols Outlined -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<!-- Google Fonts: Plus Jakarta Sans & Inter -->
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@600;700;800&amp;display=swap" rel="stylesheet">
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
        },
      },
    }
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
<body class="bg-background text-on-surface antialiased font-body-md text-body-md selection:bg-tertiary-fixed-dim selection:text-primary">
<!-- TOP INFORMATION BAR (Slim Deep Navy) -->
<aside aria-label="Official Clinic Contact Notice" class="w-full bg-primary-container text-on-primary py-1.5 px-margin-mobile md:px-margin border-b border-primary/20">
<div class="max-w-7xl mx-auto flex items-center justify-between font-label-sm text-label-sm">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-tertiary-fixed-dim text-base select-none leading-none">mail</span>
<a class="hover:text-tertiary-fixed transition-colors duration-150 inline-flex items-center gap-1" href="mailto:pusatkesihatanutem@utem.edu.my">
<span class="font-semibold text-on-primary">Pusat Kesihatan UTeM</span>
<span class="text-on-primary-container hidden sm:inline">|</span>
<span class="text-on-primary-container hover:text-on-primary">pusatkesihatanutem@utem.edu.my</span>
</a>
</div>
<div class="hidden md:flex items-center gap-space-md text-on-primary-container">
<span class="flex items-center gap-1">
<span class="inline-block w-2 h-2 rounded-full bg-tertiary-fixed-dim animate-pulse"></span>
          Clinical Hours: 8:00 AM – 5:00 PM (Mon - Fri)
        </span>
<span class="text-on-primary/30">|</span>
<span class="flex items-center gap-1">
<span class="material-symbols-outlined text-sm">local_hospital</span>
          Emergency: Pusat Kesihatan Hotline +606-270 1000
        </span>
</div>
</div>
</aside>
<!-- MAIN NAVIGATION HEADER (TopNavBar Shared Component) -->
<header class="sticky top-0 z-50 bg-surface-container-lowest border-b border-outline-variant shadow-sm transition-all duration-200">
<nav aria-label="Main Navigation" class="w-full max-w-7xl mx-auto px-margin-mobile md:px-margin h-20 flex items-center justify-between">
<!-- Brand & Institution Anchor -->
<div class="flex items-center gap-3">
<img alt="UTeM Logo" class="h-11 w-auto object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBBxOloQfvJ__vxQdzUarBgPScrU7D2WHIbPyDeTYmXz9pRMQnWlQJMT-79rbFG6q5yADjuZVzrjdRyZB9f3gM7KGVVmd8FXThIGgg1uq2P8hZd0f75HiJvwjMUjq8DCGlV2We3BdjsZaUiKwkUjzNdeEMx1Q9lSMFtK0iJseRngiiXu6-gsIY5nMRYk1Qi-2_Ea72n7FTqSrgZbLQclWZi8d8uSNPNz_eQt59I7CGfkdupDg8VYmGJrw">
<div class="flex flex-col">
<span class="font-headline-md text-headline-md font-bold text-primary tracking-tight">PHYSIO ASSIST</span>
<span class="font-label-sm text-label-sm text-secondary font-medium -mt-1 hidden sm:block">Pusat Kesihatan UTeM</span>
</div>
</div>
<!-- Navigation Links -->
<div class="hidden md:flex items-center gap-8">
<a class="text-primary font-semibold border-b-2 border-tertiary-fixed-dim pb-1 transition-colors duration-200" href="#home">Home</a>
<a class="text-on-surface-variant font-medium hover:text-primary transition-colors duration-200" href="#services">Services</a>
<a class="text-on-surface-variant font-medium hover:text-primary transition-colors duration-200" href="#about">About Us</a>
</div>
<!-- Trailing Action Buttons -->
<div class="flex items-center gap-3">
<button class="px-4 py-2 text-primary font-semibold hover:bg-surface-container-low rounded-lg transition-all duration-150 active:scale-95 font-label-lg text-label-lg">
          Login
        </button>
<button class="bg-tertiary-fixed-dim hover:bg-[#e5b734] text-primary px-5 py-2.5 rounded-lg font-semibold font-label-lg text-label-lg transition-all duration-150 active:scale-95 shadow-sm hover:shadow flex items-center gap-1.5">
<span class="material-symbols-outlined text-base">calendar_month</span>
          Book Appointment
        </button>
</div>
</nav>
</header>
<!-- MAIN CONTENT CONTAINER -->
<main>
<!-- HERO SECTION -->
<section class="relative overflow-hidden bg-surface py-12 md:py-20 border-b border-surface-container-high" id="home">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
<!-- Hero Left Column: Narrative & Action Hub -->
<div class="lg:col-span-7 flex flex-col items-start gap-space-lg">
<!-- Institutional Verification Tag -->
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-secondary-fixed/50 border border-secondary/20">
<span class="material-symbols-outlined text-sm text-primary">verified</span>
<span class="font-label-md text-label-md text-primary font-semibold">UTeM Student &amp; Staff Health Division</span>
</div>
<!-- Main Heading -->
<h1 class="font-headline-xl text-headline-xl md:text-headline-xl text-primary tracking-tight">
              Your Movement, <br class="hidden sm:block">
<span class="relative inline-block">
                Our Priority.
                <span class="absolute bottom-1.5 left-0 w-full h-3 bg-tertiary-fixed/60 -z-10 rounded-sm"></span>
</span>
</h1>
<!-- Subtext -->
<p class="font-body-lg text-body-lg text-secondary max-w-2xl">
              Professional physiotherapy and rehabilitation services dedicated to UTeM students and staff to restore mobility, enhance recovery, and prevent injury.
            </p>
<!-- CTA Cluster -->
<div class="flex flex-wrap items-center gap-space-md pt-2 w-full sm:w-auto">
<a class="w-full sm:w-auto text-center bg-tertiary-fixed-dim hover:bg-[#e5b734] text-primary px-7 py-3.5 rounded-lg font-semibold font-label-lg text-label-lg shadow-sm transition-all duration-200 active:scale-95 flex items-center justify-center gap-2" href="#services">
<span class="material-symbols-outlined text-lg">calendar_add_on</span>
                Book Appointment
              </a>
<a class="w-full sm:w-auto text-center border border-primary text-primary hover:bg-surface-container px-7 py-3.5 rounded-lg font-semibold font-label-lg text-label-lg transition-all duration-200 active:scale-95 flex items-center justify-center gap-2" href="#services">
                Explore Services
                <span class="material-symbols-outlined text-lg">arrow_forward</span>
</a>
</div>
<!-- Key Indicators / Trust Badges -->
<div class="grid grid-cols-3 gap-4 pt-6 border-t border-outline-variant/40 w-full max-w-lg">
<div>
<p class="font-headline-md text-headline-md text-primary font-bold">100%</p>
<p class="font-label-sm text-label-sm text-secondary">Campus Subsidized</p>
</div>
<div>
<p class="font-headline-md text-headline-md text-primary font-bold">Certified</p>
<p class="font-label-sm text-label-sm text-secondary">MOH Practitioners</p>
</div>
<div>
<p class="font-headline-md text-headline-md text-primary font-bold">Same-Day</p>
<p class="font-label-sm text-label-sm text-secondary">Triage Slots</p>
</div>
</div>
</div>
<!-- Hero Right Column: Clinical Showcase Bento Card -->
<div class="lg:col-span-5 relative">
<div class="relative bg-surface-container-lowest rounded-xl border border-outline-variant shadow-md p-space-md overflow-hidden">
<!-- Clinical Card Header Indicator -->
<div class="flex items-center justify-between pb-3 border-b border-surface-container mb-4">
<div class="flex items-center gap-2">
<span class="w-3 h-3 rounded-full bg-tertiary-fixed-dim"></span>
<span class="font-label-md text-label-md text-primary font-semibold">Campus Physiotherapy Clinic</span>
</div>
<span class="font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-surface-container-high text-secondary">Pusat Kesihatan</span>
</div>
<!-- Visual Clinical Image Container -->
<div class="relative rounded-lg overflow-hidden h-72 md:h-80 w-full group">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out" data-alt="A modern university sports and musculoskeletal physiotherapy treatment room with an ergonomic treatment table and rehabilitation equipment. A certified clinical practitioner in professional medical attire guides an athletic university student through guided posture restoration and joint mobility exercises. High-key natural daylight illuminates clean white clinical walls with deep navy accent panels and subtle yellow equipment indicators, creating an authoritative, serene, and restorative medical environment." src="https://lh3.googleusercontent.com/aida-public/AB6AXuDmkS9Atw7SMQNFncn5pX6gwkdGq01WEp6M6eZbDBc-XRltjQDYL5cj5gZIKIcwH6dBgPKAxkvFqv_uqUK1abK2g8to9HHWZalx261V1wYCcLscDltOYE0aBz4LgVkmBA9lMHHMkHD6tAsbnHfvpS_Rqa8vH68_r5Mg7eVVArpnaeyNIagOu8p7q8oG30lXEHmH2CDN7GhV4baOdTWO1__3kC7ck40cd2fLh2D47deG">
<div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-primary/20 to-transparent"></div>
<!-- Floating Info Badge -->
<div class="absolute bottom-4 left-4 right-4 bg-surface-container-lowest/95 backdrop-blur-sm p-3 rounded-lg border border-white/50 shadow-sm flex items-center justify-between">
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-full bg-primary-container text-tertiary-fixed flex items-center justify-center">
<span class="material-symbols-outlined text-lg">medical_services</span>
</div>
<div>
<p class="font-label-md text-label-md font-bold text-primary">Active Treatment Suite</p>
<p class="font-body-sm text-body-sm text-secondary">Main Campus, Hang Tuah Jaya</p>
</div>
</div>
<span class="inline-flex items-center px-2 py-1 rounded text-label-sm font-semibold bg-tertiary-fixed/50 text-tertiary border border-tertiary-fixed-dim">
                    Walk-in / Online
                  </span>
</div>
</div>
<!-- Quick Slot Mini-Bar -->
<div class="mt-4 pt-3 border-t border-surface-container flex items-center justify-between text-secondary font-label-sm text-label-sm">
<span class="flex items-center gap-1.5">
<span class="material-symbols-outlined text-base text-primary">check_circle</span>
                  Complimentary for Registered Students
                </span>
<span class="font-semibold text-primary">UTeM Melaka</span>
</div>
</div>
<!-- Ambient Decorative Accent -->
<div class="absolute -bottom-6 -right-6 w-32 h-32 bg-tertiary-fixed/30 rounded-full blur-2xl -z-10"></div>
</div>
</div>
</div>
</section>
<!-- SECTION: ABOUT OUR UNIT -->
<section class="py-16 md:py-24 bg-surface-container-lowest border-b border-surface-container-high" id="about">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
<!-- Left: Institutional Narrative Card -->
<div class="lg:col-span-6 flex flex-col gap-space-md">
<div class="inline-flex items-center gap-2">
<span class="h-px w-8 bg-tertiary-fixed-dim"></span>
<span class="font-label-lg text-label-lg text-secondary font-bold tracking-wider">ABOUT OUR UNIT</span>
</div>
<h2 class="font-headline-lg text-headline-lg md:text-headline-lg text-primary tracking-tight">
              Pusat Kesihatan UTeM Physiotherapy Unit
            </h2>
<p class="font-body-lg text-body-lg text-secondary leading-relaxed">
              Operating under the direct supervision of Universiti Teknikal Malaysia Melaka's University Health Centre (Pusat Kesihatan), our dedicated physiotherapy unit is committed to preserving biomechanical wellness for our campus community.
            </p>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
              Whether addressing posture tension from rigorous engineering research, treating acute athletic injuries from university tournaments, or providing post-operative rehabilitation, our registered therapists deliver evidence-based therapy regimens in a modern, university-grade therapeutic environment.
            </p>
<!-- Core Unit Pillars -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md pt-2">
<div class="p-4 rounded-lg bg-surface-container-low border border-surface-container">
<div class="w-8 h-8 rounded-md bg-primary-container text-tertiary-fixed flex items-center justify-center mb-2">
<span class="material-symbols-outlined text-lg">psychology</span>
</div>
<h4 class="font-headline-sm text-headline-sm text-primary mb-1">Tailored Assessment</h4>
<p class="font-body-sm text-body-sm text-secondary">Individualized musculoskeletal evaluations aligned with clinical diagnostic criteria.</p>
</div>
<div class="p-4 rounded-lg bg-surface-container-low border border-surface-container">
<div class="w-8 h-8 rounded-md bg-primary-container text-tertiary-fixed flex items-center justify-center mb-2">
<span class="material-symbols-outlined text-lg">healing</span>
</div>
<h4 class="font-headline-sm text-headline-sm text-primary mb-1">Modern Equipment</h4>
<p class="font-body-sm text-body-sm text-secondary">Advanced electrotherapy, ultrasound modality, and focused therapeutic exercise rigs.</p>
</div>
</div>
</div>
<!-- Right: Campus Facility Vignette -->
<div class="lg:col-span-6">
<div class="grid grid-cols-12 gap-4">
<div class="col-span-12 rounded-xl overflow-hidden shadow-sm border border-outline-variant h-64 md:h-72">
<img class="w-full h-full object-cover" data-alt="A clean, state-of-the-art physiotherapy assessment room at a Malaysian university health center. Professional physiotherapists with clinical clipboards interact cordially with a student patient seated beside rehabilitation equipment. Bright diffuse lighting highlights white institutional surfaces, navy blue decorative accents, and yellow safety markers, giving an organized, trustworthy clinical feel." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAyScPTCkaDheAVaAM8HDiJj6OZo0sTlZvZQb1Q6g2IJmdyvpID8Iy_FI0_Lp8tw9tA8mGdy4yaJh0RfVCdJJyvTSMU2T1QSVsuRm95M-iaib4H_H5M2zQrDYQhoJfA5hHmFiw9wp1-PoW1wWvr5k4vI4-xol81R68zBvimq9lsdmgPkV_rBF1YoYfgnMQRviThfzJ33DfUQ7Zb2wIRDy7_R3mgVnLsLreRGCrXC1E-">
</div>
<div class="col-span-6 rounded-xl overflow-hidden shadow-sm border border-outline-variant h-44">
<img class="w-full h-full object-cover" data-alt="Close-up photograph of clinical physiotherapy equipment including an ultrasound therapy wand, resistance bands, and anatomical spine model on a clinical counter. The setting features pristine deep navy medical drawers and soft natural ambient lighting reflecting off high-grade rehabilitation equipment in an academic healthcare facility." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAJQeJDNrfJ1-iA4h90Wz9yAC5J6E9cVxrM90s_cywiZqukIjaQQDrnNjniLs4HuXFmwGO9xMxGEYk4VG4-RBvWAOIc3ihWvU-369B7kA79hkEBCj5LaxMHZeQ4amnwrqeqdf-Nz914AoQxxi6ztdzFtBhTqYNzhZftmPIqe8QI_eEWX0Ey0YVSbTwcbfkVXre-QjdmDyDUY66xK9esfJzk8lCuFRxzUYy44e890GVe">
</div>
<div class="col-span-6 bg-primary-container text-on-primary rounded-xl p-6 flex flex-col justify-between border border-primary">
<div>
<span class="font-label-sm text-label-sm text-tertiary-fixed-dim uppercase tracking-wider">Campus Location</span>
<h4 class="font-headline-sm text-headline-sm font-bold mt-1 text-on-primary">Bangunan Pusat Kesihatan</h4>
<p class="font-body-sm text-body-sm text-on-primary-container mt-1">Ground Floor, Near Kompleks Sukan UTeM, Durian Tunggal Campus.</p>
</div>
<div class="pt-4 border-t border-on-primary-container/20 flex items-center gap-2 text-tertiary-fixed font-label-md text-label-md font-semibold">
<span class="material-symbols-outlined text-base">pin_drop</span>
                  Main Campus, Melaka
                </div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- SECTION: FEATURED SERVICES CARDS -->
<section class="py-16 md:py-24 bg-surface border-b border-surface-container-high" id="services">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
<div>
<div class="inline-flex items-center gap-2 mb-2">
<span class="h-px w-8 bg-tertiary-fixed-dim"></span>
<span class="font-label-lg text-label-lg text-secondary font-bold tracking-wider">CLINICAL OFFERINGS</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-primary tracking-tight">
              Featured Specialized Services
            </h2>
<p class="font-body-md text-body-md text-secondary mt-2 max-w-xl">
              Targeted treatments configured to address sports, ergonomic, and degenerative physical constraints for students, faculty, and administrative staff.
            </p>
</div>
<div class="mt-4 md:mt-0">
<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-surface-container-lowest border border-outline-variant font-label-md text-label-md text-primary font-semibold">
<span class="material-symbols-outlined text-base text-tertiary-fixed-dim">info</span>
              All consults require appointment booking
            </span>
</div>
</div>
<!-- Bento Grid Services -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
<!-- Service Card 1: Musculoskeletal Care -->
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 flex flex-col justify-between hover:shadow-md transition-shadow duration-200 relative overflow-hidden group">
<div class="absolute top-0 left-0 w-1.5 h-full bg-tertiary-fixed-dim"></div>
<div>
<div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary-container group-hover:text-tertiary-fixed transition-colors duration-200 mb-5">
<span class="material-symbols-outlined text-2xl">accessibility_new</span>
</div>
<div class="flex items-center gap-2 mb-2">
<span class="font-label-sm text-label-sm px-2 py-0.5 rounded bg-surface-container text-secondary font-medium">Spine &amp; Joints</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-primary font-bold mb-2">Musculoskeletal Care</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed mb-4">
                Specialized diagnosis and hands-on therapy for persistent neck tension, lower back pain, scoliosis management, and joint stiffness common among computer laboratory workers and students.
              </p>
<ul class="space-y-2 mb-6 font-body-sm text-body-sm text-secondary">
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-base text-tertiary-fixed-dim">check</span>
                  Postural Correction &amp; Ergonomic Audit
                </li>
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-base text-tertiary-fixed-dim">check</span>
                  Spinal Mobilization &amp; Myofascial Release
                </li>
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-base text-tertiary-fixed-dim">check</span>
                  Chronic Desk-Strain Relief Protocols
                </li>
</ul>
</div>
<a class="inline-flex items-center justify-between pt-4 border-t border-surface-container font-label-md text-label-md font-semibold text-primary hover:text-secondary transition-colors" href="#services">
              Schedule Musculoskeletal Consult
              <span class="material-symbols-outlined text-lg">chevron_right</span>
</a>
</div>
<!-- Service Card 2: Sports Injury -->
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 flex flex-col justify-between hover:shadow-md transition-shadow duration-200 relative overflow-hidden group">
<div class="absolute top-0 left-0 w-1.5 h-full bg-primary"></div>
<div>
<div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary-container group-hover:text-tertiary-fixed transition-colors duration-200 mb-5">
<span class="material-symbols-outlined text-2xl">sports_gymnastics</span>
</div>
<div class="flex items-center gap-2 mb-2">
<span class="font-label-sm text-label-sm px-2 py-0.5 rounded bg-surface-container text-secondary font-medium">Athletic Care</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-primary font-bold mb-2">Sports Injury</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed mb-4">
                Fast-track evaluation and rehabilitation for varsity athletes and campus sports enthusiasts recovering from ACL tears, sprains, muscle strains, and repetitive impact trauma.
              </p>
<ul class="space-y-2 mb-6 font-body-sm text-body-sm text-secondary">
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-base text-tertiary-fixed-dim">check</span>
                  Acute Sprain &amp; Strain Protocol (PRICE)
                </li>
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-base text-tertiary-fixed-dim">check</span>
                  Therapeutic Ultrasound &amp; Kinesiology Taping
                </li>
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-base text-tertiary-fixed-dim">check</span>
                  Return-to-Play Functional Testing
                </li>
</ul>
</div>
<a class="inline-flex items-center justify-between pt-4 border-t border-surface-container font-label-md text-label-md font-semibold text-primary hover:text-secondary transition-colors" href="#services">
              Schedule Athletic Consult
              <span class="material-symbols-outlined text-lg">chevron_right</span>
</a>
</div>
<!-- Service Card 3: Rehabilitation -->
<div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 flex flex-col justify-between hover:shadow-md transition-shadow duration-200 relative overflow-hidden group">
<div class="absolute top-0 left-0 w-1.5 h-full bg-secondary"></div>
<div>
<div class="w-12 h-12 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary-container group-hover:text-tertiary-fixed transition-colors duration-200 mb-5">
<span class="material-symbols-outlined text-2xl">vital_signs</span>
</div>
<div class="flex items-center gap-2 mb-2">
<span class="font-label-sm text-label-sm px-2 py-0.5 rounded bg-surface-container text-secondary font-medium">Post-Op &amp; Restorative</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-primary font-bold mb-2">Rehabilitation</h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed mb-4">
                Structured progressive recovery plans following orthopedic surgery, bone fractures, or neurological conditions, restoring full functional range and self-reliance.
              </p>
<ul class="space-y-2 mb-6 font-body-sm text-body-sm text-secondary">
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-base text-tertiary-fixed-dim">check</span>
                  Post-Surgical Movement Re-education
                </li>
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-base text-tertiary-fixed-dim">check</span>
                  Strengthening &amp; Proprioceptive Work
                </li>
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-base text-tertiary-fixed-dim">check</span>
                  Personalized Home Routine Prescription
                </li>
</ul>
</div>
<a class="inline-flex items-center justify-between pt-4 border-t border-surface-container font-label-md text-label-md font-semibold text-primary hover:text-secondary transition-colors" href="#services">
              Schedule Rehab Assessment
              <span class="material-symbols-outlined text-lg">chevron_right</span>
</a>
</div>
</div>
<!-- Appointment Callout Banner -->
<div class="mt-12 bg-gradient-to-r from-primary-container to-[#1a385a] rounded-xl p-8 text-on-primary flex flex-col md:flex-row items-center justify-between gap-6">
<div class="flex items-start gap-4">
<div class="w-12 h-12 rounded-full bg-tertiary-fixed-dim text-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-2xl">event_available</span>
</div>
<div>
<h4 class="font-headline-sm text-headline-sm font-bold text-on-primary">Require Urgent Clinical Triage?</h4>
<p class="font-body-md text-body-md text-on-primary-container max-w-2xl mt-1">
                Patients with acute trauma or intense post-exercise joint limitation can visit the clinic counter directly during morning operating hours for rapid priority sorting.
              </p>
</div>
</div>
<button class="bg-tertiary-fixed-dim hover:bg-[#e5b734] text-primary px-6 py-3 rounded-lg font-semibold font-label-lg text-label-lg whitespace-nowrap transition-all duration-150 active:scale-95 shadow-sm">
            Check Clinic Slots
          </button>
</div>
</div>
</section>
<!-- SECTION: HOW IT WORKS (3-STEP PROCESS) -->
<section class="py-16 md:py-24 bg-surface-container-lowest border-b border-surface-container-high">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin">
<div class="text-center max-w-2xl mx-auto mb-16">
<div class="inline-flex items-center justify-center gap-2 mb-2">
<span class="h-px w-8 bg-tertiary-fixed-dim"></span>
<span class="font-label-lg text-label-lg text-secondary font-bold tracking-wider uppercase">Streamlined Journey</span>
<span class="h-px w-8 bg-tertiary-fixed-dim"></span>
</div>
<h2 class="font-headline-lg text-headline-lg text-primary tracking-tight">
            How It Works
          </h2>
<p class="font-body-md text-body-md text-secondary mt-2">
            Follow our intuitive 3-step pathway to receive clinical care without lengthy waiting times.
          </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
<!-- Connector Line (Desktop) -->
<div class="hidden md:block absolute top-1/4 left-1/6 right-1/6 h-0.5 bg-outline-variant -z-0"></div>
<!-- Step 1 -->
<div class="relative bg-surface rounded-xl border border-outline-variant p-8 flex flex-col items-center text-center z-10 hover:-translate-y-1 transition-transform duration-200">
<div class="w-16 h-16 rounded-full bg-primary text-tertiary-fixed-dim flex items-center justify-center mb-6 shadow-md relative">
<span class="material-symbols-outlined text-3xl">laptop_chromebook</span>
<span class="absolute -top-1 -right-1 w-6 h-6 rounded-full bg-tertiary-fixed-dim text-primary font-bold text-xs flex items-center justify-center border-2 border-surface">
                1
              </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-primary font-bold mb-2">1. Book Online</h3>
<p class="font-body-md text-body-md text-secondary leading-relaxed">
              Log in with your UTeM Single Sign-On (SSO) credentials, choose your required therapy category, and select an available time slot.
            </p>
<span class="mt-4 inline-block font-label-sm text-label-sm text-primary font-semibold bg-surface-container px-3 py-1 rounded-full">
              Average time: 2 mins
            </span>
</div>
<!-- Step 2 -->
<div class="relative bg-surface rounded-xl border border-outline-variant p-8 flex flex-col items-center text-center z-10 hover:-translate-y-1 transition-transform duration-200">
<div class="w-16 h-16 rounded-full bg-primary text-tertiary-fixed-dim flex items-center justify-center mb-6 shadow-md relative">
<span class="material-symbols-outlined text-3xl">clinical_notes</span>
<span class="absolute -top-1 -right-1 w-6 h-6 rounded-full bg-tertiary-fixed-dim text-primary font-bold text-xs flex items-center justify-center border-2 border-surface">
                2
              </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-primary font-bold mb-2">2. Consult Physiotherapist</h3>
<p class="font-body-md text-body-md text-secondary leading-relaxed">
              Arrive at Bangunan Pusat Kesihatan for your comprehensive clinical evaluation, physical tests, and hands-on therapeutic treatment.
            </p>
<span class="mt-4 inline-block font-label-sm text-label-sm text-primary font-semibold bg-surface-container px-3 py-1 rounded-full">
              45-60 min session
            </span>
</div>
<!-- Step 3 -->
<div class="relative bg-surface rounded-xl border border-outline-variant p-8 flex flex-col items-center text-center z-10 hover:-translate-y-1 transition-transform duration-200">
<div class="w-16 h-16 rounded-full bg-primary text-tertiary-fixed-dim flex items-center justify-center mb-6 shadow-md relative">
<span class="material-symbols-outlined text-3xl">directions_run</span>
<span class="absolute -top-1 -right-1 w-6 h-6 rounded-full bg-tertiary-fixed-dim text-primary font-bold text-xs flex items-center justify-center border-2 border-surface">
                3
              </span>
</div>
<h3 class="font-headline-sm text-headline-sm text-primary font-bold mb-2">3. Recover &amp; Thrive</h3>
<p class="font-body-md text-body-md text-secondary leading-relaxed">
              Access your digital recovery roadmap on PHYSIO ASSIST, monitor mobility scores, and schedule follow-ups till full rehabilitation.
            </p>
<span class="mt-4 inline-block font-label-sm text-label-sm text-primary font-semibold bg-surface-container px-3 py-1 rounded-full">
              Continuous support
            </span>
</div>
</div>
<!-- Conversion Button below steps -->
<div class="mt-12 text-center">
<button class="bg-tertiary-fixed-dim hover:bg-[#e5b734] text-primary px-8 py-3.5 rounded-lg font-bold font-label-lg text-label-lg transition-all duration-150 active:scale-95 shadow-sm inline-flex items-center gap-2">
<span class="material-symbols-outlined text-lg">calendar_add_on</span>
            Begin Your Recovery Today
          </button>
</div>
</div>
</section>
</main>
<!-- INSTITUTIONAL FOOTER (Deep Navy Blue #142B45) -->
<footer class="bg-primary text-on-primary border-t border-outline-variant">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin py-14">
<div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-on-primary-container/20">
<!-- Institutional Identity Column -->
<div class="md:col-span-4 flex flex-col gap-4">
<div class="flex items-center gap-3">
<img alt="UTeM Official Emblem Logo" class="h-10 w-10 object-contain bg-white rounded-full p-1" src="https://lh3.googleusercontent.com/aida/ALJJyrDkHtUxhRmh9cWxO66S2KxuYsLAEF1HLpuX72zMJ_mTQa60y0QpWbLgGEyrc4IXTaQFuHgj8RCNj1EFPTuL2NNuE5wjlP2bRaQgbUxvr8YTWJlMTLDqGxVWZcK07BjaTT2Z-luenIdDiLnKFqcbYu0hRCyucFNsonow-bRUlh5xhZPYatZp36hQ_YGWQTzHigwJ2EvdGxVNIPskXxEsCwsfaX8CaecjPoteX5X2-o-5">
<span class="font-headline-sm text-headline-sm font-bold text-on-primary tracking-tight">PHYSIO ASSIST</span>
</div>
<p class="font-body-sm text-body-sm text-on-primary-container leading-relaxed">
            The official physiotherapy service information and appointment management system of Pusat Kesihatan UTeM, Universiti Teknikal Malaysia Melaka.
          </p>
<div class="pt-2 text-on-primary-container font-label-sm text-label-sm flex flex-col gap-1">
<span class="">Hang Tuah Jaya, 76100 Durian Tunggal,</span>
<span class="">Melaka, Malaysia.</span>
</div>
</div>
<!-- Contact & Operating Hours -->
<div class="md:col-span-4 flex flex-col gap-3">
<h4 class="font-headline-sm text-headline-sm font-bold text-on-primary">Clinic Hours &amp; Contact</h4>
<ul class="space-y-2 font-body-sm text-body-sm text-on-primary-container">
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-base text-tertiary-fixed-dim mt-0.5">schedule</span>
<div>
<p class="text-on-primary font-semibold">Monday – Thursday</p>
<p class="">8:00 AM – 1:00 PM | 2:00 PM – 5:00 PM</p>
</div>
</li>
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-base text-tertiary-fixed-dim mt-0.5">schedule</span>
<div>
<p class="text-on-primary font-semibold">Friday</p>
<p class="">8:00 AM – 12:15 PM | 2:45 PM – 5:00 PM</p>
</div>
</li>
<li class="flex items-center gap-2 pt-1">
<span class="material-symbols-outlined text-base text-tertiary-fixed-dim">call</span>
<span class="">General Line: +606-270 1000 / 1234</span>
</li>
<li class="flex items-center gap-2">
<span class="material-symbols-outlined text-base text-tertiary-fixed-dim">mail</span>
<a class="hover:text-tertiary-fixed transition-colors" href="mailto:pusatkesihatanutem@utem.edu.my">
                pusatkesihatanutem@utem.edu.my
              </a>
</li>
</ul>
</div>
<!-- Quick Links Column -->
<div class="md:col-span-4 flex flex-col gap-3">
<h4 class="font-headline-sm text-headline-sm font-bold text-on-primary">Clinical Links</h4>
<div class="grid grid-cols-2 gap-2 font-label-md text-label-md">
<a class="text-on-primary-container hover:text-tertiary-fixed transition-colors py-1" href="#home">Home</a>
<a class="text-on-primary-container hover:text-tertiary-fixed transition-colors py-1" href="#services">Services</a>
<a class="text-on-primary-container hover:text-tertiary-fixed transition-colors py-1" href="#about">About Us</a>
<a class="text-on-primary-container hover:text-tertiary-fixed transition-colors py-1" href="#emergency">Emergency Contact</a>
<a class="text-on-primary-container hover:text-tertiary-fixed transition-colors py-1" href="#privacy">Privacy Policy</a>
<a class="text-on-primary-container hover:text-tertiary-fixed transition-colors py-1" href="#terms">Terms of Service</a>
<a class="text-on-primary-container hover:text-tertiary-fixed transition-colors py-1" href="#directory">Clinical Directory</a>
<a class="text-tertiary-fixed hover:underline py-1" href="#login">Staff Portal</a>
</div>
</div>
</div>
<!-- Copyright Sub-Footer Bar -->
<div class="pt-8 flex flex-col md:flex-row items-center justify-between gap-4 font-body-sm text-body-sm text-on-primary-container">
<p class="">© 2024 Pusat Kesihatan UTeM, Universiti Teknikal Malaysia Melaka. All rights reserved.</p>
<div class="flex items-center gap-6">
<a class="hover:text-tertiary-fixed transition-colors" href="#privacy">Privacy Policy</a>
<span class="">•</span>
<a class="hover:text-tertiary-fixed transition-colors" href="#terms">Terms of Service</a>
<span class="">•</span>
<a class="hover:text-tertiary-fixed transition-colors" href="#directory">Clinical Directory</a>
</div>
</div>
</div>
</footer>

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