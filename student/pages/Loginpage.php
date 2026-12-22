<?php
session_start();
if (!empty($_SESSION['user'])) { header('Location: Studentdashboard.php'); exit; }
?>
<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Login - PHYSIO ASSIST | Pusat Kesihatan UTeM</title>
<!-- Google Fonts: Plus Jakarta Sans & Inter -->
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@500;600;700;800&amp;display=swap" rel="stylesheet"/>
<!-- Material Symbols Outlined -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<!-- Tailwind CSS v3 with Plugins -->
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
<meta content="web_standard" name="shell-type"/></head>
<body class="bg-surface text-on-surface font-body-md text-body-md antialiased min-h-screen flex flex-col justify-between selection:bg-tertiary-fixed selection:text-tertiary">
<!-- Minimal Header for Authentication View -->
<header class="w-full bg-surface-container-lowest border-b border-outline-variant py-space-sm px-margin">
<div class="max-w-7xl mx-auto flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<img alt="UTeM Logo" class="h-10 w-auto object-contain" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBBxOloQfvJ__vxQdzUarBgPScrU7D2WHIbPyDeTYmXz9pRMQnWlQJMT-79rbFG6q5yADjuZVzrjdRyZB9f3gM7KGVVmd8FXThIGgg1uq2P8hZd0f75HiJvwjMUjq8DCGlV2We3BdjsZaUiKwkUjzNdeEMx1Q9lSMFtK0iJseRngiiXu6-gsIY5nMRYk1Qi-2_Ea72n7FTqSrgZbLQclWZi8d8uSNPNz_eQt59I7CGfkdupDg8VYmGJrw"/>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-primary tracking-tight">PHYSIO ASSIST</span>
<span class="font-label-sm text-label-sm text-secondary">Pusat Kesihatan UTeM</span>
</div>
</div>
<div class="flex items-center gap-space-md">
<span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-secondary bg-surface-container-low px-space-sm py-1 rounded-lg border border-outline-variant">
<span class="material-symbols-outlined text-[14px] text-tertiary-fixed-dim" style="font-variation-settings: 'FILL' 1;">verified</span>
          Portal Versi 2.4.0
        </span>
</div>
</div>
</header>
<!-- Main Canvas: Centered Clinical Card with Asymmetric Accent Elements -->
<main class="flex-1 flex items-center justify-center p-space-md md:p-space-xl relative overflow-hidden"><div class="flex flex-col w-full items-center justify-center py-space-sm md:py-space-md">
<!-- Ambient background elements -->
<div class="absolute inset-0 pointer-events-none overflow-hidden flex items-center justify-center">
<div class="w-[500px] h-[500px] rounded-full bg-secondary-container/20 blur-3xl -top-24 -left-20 absolute"></div>
<div class="w-[420px] h-[420px] rounded-full bg-tertiary-fixed/30 blur-3xl -bottom-24 -right-20 absolute"></div>
</div>
<div class="w-full max-w-[480px] relative z-10 px-space-xs">
<!-- Elevated Primary Clinical Card -->
<div class="bg-surface-container-lowest rounded-xl shadow-xl overflow-hidden transition-all duration-300">
<!-- Distinctive Dual-Color Status Accent Trim -->
<div class="h-1.5 w-full bg-gradient-to-r from-primary-container via-secondary to-tertiary-fixed-dim"></div>
<div class="p-space-lg md:p-space-xl flex flex-col">
<!-- University Emblematics & Portal Title -->
<div class="flex flex-col items-center text-center">
<div class="w-20 h-20 rounded-xl bg-surface-container-low flex items-center justify-center p-space-xs shadow-sm mb-space-sm group transition-transform hover:scale-105">
<img alt="UTeM Official Emblem" class="w-full h-full object-contain filter contrast-105" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBa8OoLWOC6aOcFuR0CGOGqdNI399MuRuCkV8O_4Rvu8sPKezYj7rYslTrciEb7Lb_KA5lrb1zh4PqzgremGMA1-EYqKUB8xcWnpZLrZaLn5xUy8ifUW6MqwyP6Wu8wOsuHy7MEokuGmCu8PkH63ODtJCH4t1Keqf70-6JA3kZbPGSjtrm0L3q23DVz3ZuovXGZK5eI9ySrTN0OR3ILWHiU1PKqGS6PEqGgJdklFOqNT6LpW2IeXhjKZg"/>
</div>
<div class="inline-flex items-center gap-1.5 px-space-sm py-0.5 rounded-full bg-secondary-fixed/40 text-on-secondary-fixed font-label-sm text-label-sm mb-space-xs">
<span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
<span>Pusat Kesihatan Universiti</span>
</div>
<h1 class="font-headline-md text-headline-md text-primary tracking-tight font-bold">
            PHYSIO ASSIST
          </h1>
<p class="font-body-sm text-body-sm text-secondary max-w-[340px]">
            Sistem Maklumat &amp; Tempahan Temujanji Fisioterapi Pelajar &amp; Staf UTeM
          </p>
</div>
<!-- Greeting Subheader -->
<div class="mt-space-lg mb-space-md text-left">
<h2 class="font-headline-sm text-headline-sm text-on-surface font-semibold flex items-center gap-space-xs">
            Welcome Back!
            <span class="text-tertiary-fixed-dim material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">waving_hand</span>
</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
            Log in to manage appointments, rehabilitation progress, and therapy plans.
          </p>
</div>
<!-- Authentication Form -->
<form class="space-y-space-md" id="loginForm" onsubmit="event.preventDefault(); handleLogin();">
<!-- Student ID / Email Field -->
<div class="space-y-space-xs">
<label class="block font-label-md text-label-md text-primary font-medium" for="studentId">
              Student ID / Staff Email
            </label>
<div class="relative">
<div class="absolute inset-y-0 left-0 pl-space-sm flex items-center pointer-events-none text-secondary">
<span class="material-symbols-outlined text-[20px]">badge</span>
</div>
<input class="w-full pl-10 pr-space-md py-2.5 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-tertiary-fixed-dim transition-all" id="studentId" name="studentId" placeholder="UTeM email or matric number" required="" type="text"/>
</div>
</div>
<!-- Password Field with Visibility Toggle -->
<div class="space-y-space-xs">
<div class="flex items-center justify-between">
<label class="block font-label-md text-label-md text-primary font-medium" for="password">
                Portal Password
              </label>
</div>
<div class="relative">
<div class="absolute inset-y-0 left-0 pl-space-sm flex items-center pointer-events-none text-secondary">
<span class="material-symbols-outlined text-[20px]">lock</span>
</div>
<input class="w-full pl-10 pr-11 py-2.5 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-tertiary-fixed-dim transition-all" id="password" name="password" placeholder="Enter your confidential password" required="" type="password"/>
<button aria-label="Toggle password visibility" class="absolute inset-y-0 right-0 pr-space-sm flex items-center text-secondary hover:text-primary transition-colors focus:outline-none" id="toggle-password" type="button">
<span class="material-symbols-outlined text-[20px]" id="password-icon">visibility</span>
</button>
</div>
</div>
<!-- Auxiliary Options (Remember Me & Forgot Password) -->
<div class="flex items-center justify-between pt-space-xs font-label-md text-label-md">
<label class="flex items-center gap-space-xs cursor-pointer select-none">
<input class="w-4 h-4 rounded text-primary-container bg-surface-container-low focus:ring-tertiary-fixed-dim cursor-pointer accent-primary-container" id="rememberMe" type="checkbox"/>
<span class="text-on-surface-variant font-medium">Remember me</span>
</label>
<a class="text-secondary hover:text-primary font-semibold transition-colors flex items-center gap-0.5" href="#">
<span>Forgot password?</span>
</a>
</div>
<!-- Primary Submit Button -->
<button class="w-full mt-space-sm py-3 px-space-lg rounded-lg bg-tertiary-fixed-dim hover:bg-tertiary-fixed text-tertiary font-headline-sm text-headline-sm font-semibold tracking-wide shadow-sm hover:shadow-md flex items-center justify-center gap-space-sm transition-all duration-200 active:scale-[0.99]" id="submitBtn" type="submit">
<span>Sign In to Portal</span>
<span class="material-symbols-outlined text-[20px]">arrow_forward</span>
</button>
</form>
<!-- Secondary Navigation / Signup Prompt -->
<div class="mt-space-md pt-space-md text-center bg-surface-container-low/60 -mx-space-lg -mb-space-lg md:-mx-space-xl md:-mb-space-xl p-space-lg flex flex-col gap-space-sm">
<p class="font-body-md text-body-md text-secondary">
            Don't have an active profile? 
            <a class="text-primary font-bold hover:underline ml-1 inline-flex items-center gap-0.5" href="#">
              Sign up here
              <span class="material-symbols-outlined text-[14px]">open_in_new</span>
</a>
</p>
<!-- Urgent Triage Notice Callout -->
<div class="w-full bg-surface-container-lowest p-space-sm rounded-lg flex items-start gap-space-sm text-left shadow-sm">
<div class="p-1 rounded bg-error-container text-on-error-container shrink-0 mt-0.5">
<span class="material-symbols-outlined text-[18px] block" style="font-variation-settings: 'FILL' 1;">emergency</span>
</div>
<div class="flex-1 min-w-0">
<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-error font-bold">Urgent Rehabilitation Triage</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                For acute sports injuries or post-operative stiffness, contact PKU Hotline: 
                <a class="font-semibold text-primary hover:underline whitespace-nowrap" href="tel:+6062701000">+606-270 1000</a>
</p>
</div>
</div>
</div>
</div>
</div>
<!-- Security & Live Infrastructure Status Ribbon -->
<div class="mt-space-md flex flex-wrap items-center justify-between px-space-xs gap-space-xs text-secondary font-label-sm text-label-sm">
<div class="flex items-center gap-1.5 bg-surface-container-low px-space-sm py-1 rounded-full shadow-sm">
<span class="relative flex h-2 w-2">
<span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
<span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
</span>
<span class="font-medium text-on-surface">PKU Core API: Connected</span>
</div>
<div class="flex items-center gap-1 bg-surface-container-low px-space-sm py-1 rounded-full shadow-sm">
<span class="material-symbols-outlined text-[15px] text-secondary">verified_user</span>
<span>TLS 1.3 256-bit Encrypted</span>
</div>
</div>
</div>
</div>
<script>
  function handleLogin() {
    const btn = document.getElementById('submitBtn');
    if (!btn) return;
    
    const originalContent = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = `
      <span class="material-symbols-outlined animate-spin text-[20px]">progress_activity</span>
      <span>Authenticating UTeM ID...</span>
    `;
    
    setTimeout(() => {
      btn.innerHTML = `
        <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
        <span>Access Granted</span>
      `;
      setTimeout(() => {
        btn.disabled = false;
        btn.innerHTML = originalContent;
      }, 1500);
    }, 1200);
  }
</script></main>
<!-- Institutional Footer -->
<footer class="w-full bg-surface-container-lowest border-t border-outline-variant py-space-md px-margin text-center">
<div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-space-sm">
<p class="font-body-sm text-body-sm text-secondary">
        Pusat Kesihatan Universiti Teknikal Malaysia Melaka
      </p>
<div class="flex items-center gap-space-md font-body-sm text-body-sm text-secondary">
<a class="hover:text-primary transition-colors" href="#">Privacy Policy</a>
<span class="">•</span>
<a class="hover:text-primary transition-colors" href="#">Terms of Service</a>
<span class="">•</span>
<a class="hover:text-primary transition-colors" href="#">Help Desk</a>
</div>
</div>
</footer>
<!-- Micro-Interactions Script -->
<script>
    const passwordInput = document.getElementById('password');
    const toggleButton = document.getElementById('toggle-password');
    const passwordIcon = document.getElementById('password-icon');

    if (toggleButton && passwordInput && passwordIcon) {
      toggleButton.addEventListener('click', () => {
        const isPassword = passwordInput.getAttribute('type') === 'password';
        passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
        passwordIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
      });
    }
  </script>
<script src="app.js"></script>
</body></html>
⋮⋮⋮⋮