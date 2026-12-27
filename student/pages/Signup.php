<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHYSIO ASSIST - Sign Up</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: "#00162e",
            "primary-container": "#142b45",
            secondary: "#48607f",
            "tertiary-fixed-dim": "#efc13e",
            surface: "#f8f9fb",
            "surface-container-low": "#f3f4f6",
            "outline-variant": "#c4c6ce",
          },
          fontFamily: {
            headline: ["Plus Jakarta Sans"],
            body: ["Inter"],
          },
        },
      },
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
<body class="min-h-screen bg-surface text-primary font-body flex flex-col">
  <header class="bg-white border-b border-outline-variant px-6 py-4">
    <div class="max-w-6xl mx-auto flex items-center justify-between">
      <a href="Homepage.php" class="flex items-center gap-3">
        <div class="rounded-lg bg-primary-container text-white p-3 font-bold">UTeM</div>
        <div>
          <b class="font-headline text-xl">PHYSIO ASSIST</b>
          <p class="text-sm text-secondary">Pusat Kesihatan UTeM</p>
        </div>
      </a>
      <a href="Loginpage.php" class="font-semibold text-secondary">Login</a>
    </div>
  </header>

  <main class="flex-1 flex items-center justify-center p-5">
    <section class="w-full max-w-xl bg-white border border-outline-variant rounded-2xl shadow-lg p-7 md:p-10">
      <div class="text-center mb-7">
        <div class="inline-flex rounded-full bg-yellow-100 text-primary px-3 py-1 text-xs font-semibold mb-3">
          UTeM Student &amp; Staff Portal
        </div>
        <h1 class="font-headline text-3xl font-bold">Create Your Account</h1>
        <p class="text-secondary mt-2">
          Register to manage your physiotherapy appointments and recovery progress.
        </p>
      </div>

      <form id="signupForm" class="space-y-4">
        <div>
          <label class="block text-sm font-semibold mb-1" for="fullName">Full Name</label>
          <input
            id="fullName"
            name="fullName"
            required
            class="w-full rounded-lg border-gray-300 bg-surface-container-low"
            placeholder="Enter your full name"
          >
        </div>

        <div>
          <label class="block text-sm font-semibold mb-1" for="matric">Matric Number / Staff ID</label>
          <input
            id="matric"
            name="matric"
            required
            class="w-full rounded-lg border-gray-300 bg-surface-container-low"
            placeholder="e.g. B032110045"
          >
        </div>

        <div>
          <label class="block text-sm font-semibold mb-1" for="faculty">Faculty / Department</label>
          <input
            id="faculty"
            name="faculty"
            required
            class="w-full rounded-lg border-gray-300 bg-surface-container-low"
            placeholder="e.g. FTMK"
          >
        </div>

        <div>
          <label class="block text-sm font-semibold mb-1" for="signupEmail">UTeM Email</label>
          <input
            id="signupEmail"
            name="email"
            type="email"
            required
            class="w-full rounded-lg border-gray-300 bg-surface-container-low"
            placeholder="name@student.utem.edu.my"
          >
        </div>

        <div>
          <label class="block text-sm font-semibold mb-1" for="signupPassword">Create Password</label>
          <input
            id="signupPassword"
            name="password"
            type="password"
            minlength="8"
            required
            class="w-full rounded-lg border-gray-300 bg-surface-container-low"
            placeholder="At least 8 characters"
          >
        </div>

        <div>
          <label class="block text-sm font-semibold mb-1" for="confirmPassword">Confirm Password</label>
          <input
            id="confirmPassword"
            name="confirmPassword"
            type="password"
            minlength="8"
            required
            class="w-full rounded-lg border-gray-300 bg-surface-container-low"
            placeholder="Re-enter your password"
          >
        </div>

        <label class="flex gap-2 items-start text-sm text-secondary">
          <input id="termsAgree" type="checkbox" required class="mt-1 rounded">
          I confirm that the information provided is accurate.
        </label>

        <button
          class="w-full rounded-lg bg-[#efc13e] hover:bg-yellow-400 py-3 font-bold text-primary"
          type="submit"
        >
          Create Account
        </button>

        <p id="signupMessage" class="text-sm text-center" role="status"></p>
      </form>

      <p class="text-center text-sm text-secondary mt-6">
        Already registered? <a href="Loginpage.php" class="font-bold text-primary underline">Sign in here</a>
      </p>

      <p class="text-xs text-center text-secondary mt-5">
        Demo project: accounts are stored on the server for this demo. This is not connected to UTeM's official authentication system.
      </p>
    </section>
  </main>

  <script src="app.js"></script>
</body>
</html>
