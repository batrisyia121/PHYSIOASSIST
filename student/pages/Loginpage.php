
<?php
session_start();

if (!empty($_SESSION['user'])) {
    header('Location: Studentdashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - PHYSIO ASSIST | Pusat Kesihatan UTeM</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#00162e',
                        secondary: '#48607f',
                        tertiary: '#1d1400',
                        'tertiary-fixed-dim': '#efc13e',
                        'surface': '#f8f9fb',
                        'surface-container-low': '#f3f4f6',
                        'surface-container-lowest': '#ffffff',
                        'outline-variant': '#c4c6ce',
                        'secondary-container': '#c0d9fd',
                        'secondary-fixed': '#d2e4ff',
                        'error-container': '#ffdad6',
                        'on-error-container': '#93000a'
                    },
                    fontFamily: {
                        headline: ['Plus Jakarta Sans', 'sans-serif'],
                        body: ['Inter', 'sans-serif']
                    }
                }
            }
        };
    </script>

    <!-- Responsive CSS -->
    <style>
        * {
            box-sizing: border-box;
        }

        html {
            width: 100%;
            min-height: 100%;
        }

        body {
            margin: 0;
            width: 100%;
            min-height: 100vh;
            overflow-x: hidden;
            font-family: 'Inter', sans-serif;
            background: #f8f9fb;
        }

        h1, h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        input, button {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        .login-card {
            width: 100%;
            max-width: 480px;
        }

        .login-input {
            width: 100%;
            min-width: 0;
        }

        .ambient-background {
            position: absolute;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .ambient-circle {
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.25;
        }

        .ambient-one {
            background: #c0d9fd;
            top: -100px;
            left: -100px;
        }

        .ambient-two {
            background: #ffdf94;
            bottom: -100px;
            right: -100px;
        }

        /* Tablet */
        @media screen and (max-width: 768px) {
            main {
                padding: 24px 16px;
            }

            .login-card {
                max-width: 460px;
            }

            footer .footer-content {
                flex-direction: column;
                text-align: center;
            }
        }

        /* Mobile */
        @media screen and (max-width: 600px) {

            header {
                padding: 12px 16px;
            }

            header .header-content {
                gap: 10px;
            }

            header .portal-version {
                display: none;
            }

            header .brand-logo {
                width: 38px;
                height: 38px;
            }

            header .brand-name {
                font-size: 16px;
            }

            header .brand-subtitle {
                font-size: 10px;
            }

            main {
                padding: 24px 14px;
                align-items: flex-start;
            }

            .login-wrapper {
                width: 100%;
                padding: 0;
            }

            .login-card {
                width: 100%;
                max-width: 100%;
                border-radius: 14px;
            }

            .login-card-content {
                padding: 22px 18px;
            }

            .university-logo {
                width: 68px;
                height: 68px;
            }

            .welcome-heading {
                font-size: 18px;
            }

            .welcome-description {
                font-size: 13px;
                line-height: 1.6;
            }

            .login-form {
                gap: 16px;
            }

            .login-input {
                min-height: 46px;
                font-size: 14px;
            }

            .remember-section {
                flex-wrap: wrap;
                gap: 10px;
                font-size: 12px;
            }

            .submit-button {
                min-height: 48px;
                font-size: 14px;
            }

            .signup-section {
                margin-left: -18px;
                margin-right: -18px;
                margin-bottom: -22px;
                padding: 18px;
            }

            .triage-heading {
                font-size: 10px;
            }

            .triage-description {
                font-size: 11px;
                line-height: 1.6;
            }

            .status-ribbon {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
                padding: 0 4px;
            }

            footer {
                padding: 18px 12px;
            }

            footer .footer-links {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 8px;
                font-size: 11px;
            }

            footer .footer-description {
                font-size: 11px;
                line-height: 1.6;
            }

            .ambient-circle {
                width: 250px;
                height: 250px;
                filter: blur(70px);
            }
        }

        /* Very small phones */
        @media screen and (max-width: 360px) {
            .login-card-content {
                padding: 18px 14px;
            }

            .signup-section {
                margin-left: -14px;
                margin-right: -14px;
                margin-bottom: -18px;
                padding: 14px;
            }

            .welcome-heading {
                font-size: 17px;
            }

            .remember-section {
                font-size: 11px;
            }
        }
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

</head>

<body class="bg-surface text-primary flex flex-col min-h-screen">

    <!-- HEADER -->
    <header class="w-full bg-white border-b border-gray-200 py-3 px-8">

        <div class="header-content max-w-7xl mx-auto flex items-center justify-between">

            <div class="flex items-center gap-3">

                <img
                    class="brand-logo h-10 w-auto object-contain"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBBxOloQfvJ__vxQdzUarBgPScrU7D2WHIbPyDeTYmXz9pRMQnWlQJMT-79rbFG6q5yADjuZVzrjdRyZB9f3gM7KGVVmd8FXThIGgg1uq2P8hZd0f75HiJvwjMUjq8DCGlV2We3BdjsZaUiKwkUjzNdeEMx1Q9lSMFtK0iJseRngiiXu6-gsIY5nMRYk1Qi-2_Ea72n7FTqSrgZbLQclWZi8d8uSNPNz_eQt59I7CGfkdupDg8VYmGJrw"
                    alt="UTeM Logo"
                >

                <div class="flex flex-col">
                    <span class="brand-name font-headline font-bold text-primary tracking-tight">
                        PHYSIO ASSIST
                    </span>

                    <span class="brand-subtitle text-xs text-secondary">
                        Pusat Kesihatan UTeM
                    </span>
                </div>

            </div>

            <div class="portal-version text-xs bg-gray-100 border border-gray-200 rounded-lg px-3 py-2 text-secondary">
                <span class="material-symbols-outlined text-sm align-middle">verified</span>
                Portal Versi 2.4.0
            </div>

        </div>
    </header>


    <!-- MAIN CONTENT -->
    <main class="flex-1 flex items-center justify-center p-6 relative">

        <div class="ambient-background">
            <div class="ambient-circle ambient-one"></div>
            <div class="ambient-circle ambient-two"></div>
        </div>

        <div class="login-wrapper w-full flex flex-col items-center relative z-10">

            <!-- LOGIN CARD -->
            <div class="login-card bg-white rounded-xl shadow-xl overflow-hidden">

                <!-- TOP ACCENT -->
                <div class="h-1.5 w-full bg-gradient-to-r from-blue-950 via-blue-600 to-yellow-400"></div>

                <div class="login-card-content p-8 flex flex-col">

                    <!-- UNIVERSITY LOGO -->
                    <div class="flex flex-col items-center text-center">

                        <div class="university-logo w-20 h-20 rounded-xl bg-gray-100 flex items-center justify-center p-2 shadow-sm mb-3">

                            <img
                                class="w-full h-full object-contain"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBa8OoLWOC6aOcFuR0CGOGqdNI399MuRuCkV8O_4Rvu8sPKezYj7rYslTrciEb7Lb_KA5lrb1zh4PqzgremGMA1-EYqKUB8xcWnpZLrZaLn5xUy8ifUW6MqwyP6Wu8wOsuHy7MEokuGmCu8PkH63ODtJCH4t1Keqf70-6JA3kZbPGSjtrm0L3q23DVz3ZuovXGZK5eI9ySrTN0OR3ILWHiU1PKqGS6PEqGgJdklFOqNT6LpW2IeXhjKZg"
                                alt="UTeM Official Emblem"
                            >

                        </div>

                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-950 text-xs mb-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-900 animate-pulse"></span>
                            Pusat Kesihatan Universiti
                        </div>

                        <h1 class="font-headline text-2xl font-bold tracking-tight text-primary">
                            PHYSIO ASSIST
                        </h1>

                        <p class="text-xs text-secondary mt-2 max-w-xs leading-relaxed">
                            Sistem Maklumat & Tempahan Temujanji Fisioterapi Pelajar & Staf UTeM
                        </p>

                    </div>


                    <!-- WELCOME -->
                    <div class="mt-7 mb-5">

                        <h2 class="welcome-heading font-headline text-lg font-semibold flex items-center gap-2">
                            Welcome Back!
                            <span class="material-symbols-outlined text-yellow-500">waving_hand</span>
                        </h2>

                        <p class="welcome-description text-sm text-gray-600 mt-2 leading-relaxed">
                            Log in to manage appointments, rehabilitation progress, and therapy plans.
                        </p>

                    </div>


                    <!-- LOGIN FORM -->
                    <form
                        class="login-form flex flex-col gap-4"
                        id="loginForm"
                        
                    >

                        <!-- STUDENT ID -->
                        <div>

                            <label for="studentId" class="block text-sm font-semibold text-primary mb-2">
                                Student ID / Staff Email
                            </label>

                            <div class="relative">

                                <span class="material-symbols-outlined absolute left-3 top-3 text-secondary">
                                    badge
                                </span>

                                <input
                                    class="login-input pl-11 pr-4 py-3 bg-gray-100 rounded-lg text-sm outline-none focus:ring-2 focus:ring-yellow-400 focus:bg-white transition"
                                    id="studentId"
                                    name="studentId"
                                    placeholder="UTeM email or matric number"
                                    type="text"
                                    required
                                >

                            </div>

                        </div>


                        <!-- PASSWORD -->
                        <div>

                            <label for="password" class="block text-sm font-semibold text-primary mb-2">
                                Portal Password
                            </label>

                            <div class="relative">

                                <span class="material-symbols-outlined absolute left-3 top-3 text-secondary">
                                    lock
                                </span>

                                <input
                                    class="login-input pl-11 pr-12 py-3 bg-gray-100 rounded-lg text-sm outline-none focus:ring-2 focus:ring-yellow-400 focus:bg-white transition"
                                    id="password"
                                    name="password"
                                    placeholder="Enter your confidential password"
                                    type="password"
                                    required
                                >

                                <button
                                    type="button"
                                    id="toggle-password"
                                    aria-label="Toggle password visibility"
                                    class="absolute right-3 top-3 text-secondary"
                                >
                                    <span class="material-symbols-outlined" id="password-icon">
                                        visibility
                                    </span>
                                </button>

                            </div>

                        </div>


                        <!-- REMEMBER ME -->
                        <div class="remember-section flex items-center justify-between pt-1 text-xs">

                            <label class="flex items-center gap-2 cursor-pointer">
                                <input
                                    type="checkbox"
                                    id="rememberMe"
                                    class="w-4 h-4 accent-blue-900"
                                >
                                <span class="text-gray-600">Remember me</span>
                            </label>

                            <a href="#" class="text-secondary font-semibold hover:text-primary">
                                Forgot password?
                            </a>

                        </div>


                        <!-- LOGIN BUTTON -->
                        <button
                            type="submit"
                            id="submitBtn"
                            class="submit-button w-full mt-2 py-3 px-6 rounded-lg bg-yellow-400 hover:bg-yellow-300 text-primary font-headline font-semibold shadow-sm flex items-center justify-center gap-2 transition"
                        >
                            <span>Sign In to Portal</span>

                            <span class="material-symbols-outlined">
                                arrow_forward
                            </span>
                        </button>

                    </form>


                    <!-- SIGNUP SECTION -->
                    <div class="signup-section mt-6 pt-6 text-center bg-gray-50 -mx-8 -mb-8 p-8 flex flex-col gap-4">

                        <p class="text-sm text-secondary">
                            Don't have an active profile?

                            <a href="#" class="text-primary font-bold ml-1">
                                Sign up here
                            </a>
                        </p>


                        <!-- URGENT NOTICE -->
                        <div class="bg-white p-3 rounded-lg flex items-start gap-3 text-left shadow-sm">

                            <div class="p-1 rounded bg-red-100 text-red-700 mt-1">
                                <span class="material-symbols-outlined text-lg">
                                    emergency
                                </span>
                            </div>

                            <div class="flex-1 min-w-0">

                                <span class="triage-heading text-xs uppercase tracking-wider text-red-600 font-bold">
                                    Urgent Rehabilitation Triage
                                </span>

                                <p class="triage-description text-xs text-gray-600 mt-1 leading-relaxed">
                                    For acute sports injuries or post-operative stiffness, contact PKU Hotline:

                                    <a href="tel:+6062701000" class="font-semibold text-primary whitespace-nowrap">
                                        +606-270 1000
                                    </a>
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- STATUS RIBBON -->
            <div class="status-ribbon mt-5 w-full max-w-[480px] flex flex-wrap items-center justify-between gap-3 text-xs text-secondary">

                <div class="flex items-center gap-2 bg-gray-100 px-3 py-2 rounded-full">

                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75 animate-ping"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                    </span>

                    <span class="font-medium text-gray-700">
                        PKU Core API: Connected
                    </span>

                </div>


                <div class="flex items-center gap-2 bg-gray-100 px-3 py-2 rounded-full">

                    <span class="material-symbols-outlined text-sm">
                        verified_user
                    </span>

                    <span>
                        TLS 1.3 256-bit Encrypted
                    </span>

                </div>

            </div>

        </div>

    </main>


    <!-- FOOTER -->
    <footer class="w-full bg-white border-t border-gray-200 py-5 px-8">

        <div class="footer-content max-w-7xl mx-auto flex flex-row items-center justify-between gap-4">

            <p class="footer-description text-xs text-secondary">
                Pusat Kesihatan Universiti Teknikal Malaysia Melaka
            </p>

            <div class="footer-links flex items-center gap-4 text-xs text-secondary">

                <a href="#" class="hover:text-primary">Privacy Policy</a>

                <span>•</span>

                <a href="#" class="hover:text-primary">Terms of Service</a>

                <span>•</span>

                <a href="#" class="hover:text-primary">Help Desk</a>

            </div>

        </div>

    </footer>


<script src="app.js"></script>

</body>
</html>
