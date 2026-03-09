<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <title>Yasmin AI · Your private, tool-powered assistant</title>
  <meta name="description" content="Yasmin AI is a professional assistant with onboarding, memory, tools, and offline-ready PWA experience." />

  <!-- Theme -->
  <meta name="theme-color" content="#fcf6f0" />

  <!-- Favicons (RealFaviconGenerator files) -->
  <link rel="apple-touch-icon" href="{{ asset('favicons/apple-touch-icon.png') }}">
  <link rel="icon" href="{{ asset('favicons/favicon.ico') }}" sizes="any">
  <link rel="icon" href="{{ asset('favicons/favicon.svg') }}" type="image/svg+xml">
  <link rel="icon" type="image/png" href="{{ asset('favicons/favicon-96x96.png') }}" sizes="96x96">
  <link rel="manifest" href="{{ asset('favicons/site.webmanifest') }}">

  <!-- Social preview (optional but nice) -->
  <meta property="og:title" content="Yasmin AI" />
  <meta property="og:description" content="Private, tool-powered assistant with onboarding + offline-ready PWA." />
  <meta property="og:image" content="{{ asset('brand/yasmin-icon.png') }}" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    :root{
      --bg:#fcf6f0;
      --ink:#2c241e;
      --muted:#6a5649;

      --cream:#fff8f1;
      --cream2:#fff1e6;
      --line: rgba(90,69,55,.16);

      --accent1:#ac6e4c;
      --accent2:#c28f6e;
      --accent3:#9f6848;

      --shadowA: 0 24px 70px -40px rgba(60, 40, 25, .35);
      --shadowB: 0 14px 30px -18px rgba(60, 40, 25, .35);
    }

    *{ margin:0; padding:0; box-sizing:border-box; }
    body{
      font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      background: var(--bg);
      background-image:
        radial-gradient(circle at 10% 20%, rgba(255, 225, 200, 0.45) 0%, transparent 35%),
        radial-gradient(circle at 92% 70%, rgba(210, 170, 140, 0.25) 0%, transparent 42%),
        radial-gradient(circle at 55% 105%, rgba(190, 120, 70, 0.12) 0%, transparent 55%);
      color:var(--ink);
      line-height:1.55;
      min-height:100vh;
    }

    .page{ max-width: 1240px; margin:0 auto; padding: 26px 18px 70px; }

    /* NAV */
    .nav{
      display:flex; justify-content:space-between; align-items:center; gap:14px;
      padding: 14px 4px;
    }
    .brand{ display:flex; align-items:center; gap:12px; text-decoration:none; color:inherit; }
    .brand img{
      width:44px; height:44px; border-radius:16px;
      box-shadow: 0 14px 26px -18px rgba(150,95,62,.55);
      border:1px solid rgba(255,255,255,.7);
      background: #fff;
      object-fit:cover;
    }
    .brand b{ font-size:14px; letter-spacing:-.01em; }
    .brand small{ display:block; color:var(--muted); font-size:12px; margin-top:2px; }

    .navlinks{ display:flex; gap:8px; flex-wrap:wrap; justify-content:flex-end; }
    .navlinks a{
      text-decoration:none; color: rgba(44,36,30,.85);
      font-weight:650; font-size:13px;
      padding:10px 12px;
      border-radius:999px;
      border: 1px solid transparent;
      transition:.15s;
    }
    .navlinks a:hover{
      border-color: rgba(172,110,76,.25);
      background: rgba(255,248,241,.65);
    }
    .navlinks .cta{
      background: rgba(31,22,17,.95);
      color:#fdede1;
      border: 1px solid rgba(165,132,107,.75);
    }

    /* HERO */
    .hero{
      display:grid;
      grid-template-columns: 1.1fr .9fr;
      gap: 26px;
      align-items:center;
      padding-top: 10px;
    }
    @media (max-width: 980px){ .hero{ grid-template-columns:1fr; } }

    .chiprow{
      display:flex; flex-wrap:wrap; gap:10px 12px; align-items:center;
      margin-top: 6px; margin-bottom: 16px;
    }
    .chip{
      background: rgba(240,225,214,.75);
      border-radius:999px;
      padding: 9px 16px;
      font-size: 13px;
      font-weight: 600;
      color: #553e2e;
      display:inline-flex;
      align-items:center;
      gap:9px;
      border: 1px solid rgba(231,207,190,.9);
      box-shadow: 0 8px 18px -14px rgba(180,145,122,.75);
    }
    .chip.dark{
      background: rgba(46,34,27,.95);
      color:#f7e2d4;
      border-color: rgba(46,34,27,.35);
      box-shadow: 0 14px 24px -18px rgba(46,34,27,.65);
    }

    .headline h1{
      font-size: clamp(2.6rem, 6.5vw, 5rem);
      font-weight: 820;
      line-height: 1.03;
      letter-spacing: -0.04em;
      color:#251d17;
      margin: 10px 0 10px;
    }
    .gradient{
      background: linear-gradient(115deg, var(--accent1), var(--accent2), var(--accent3));
      -webkit-background-clip:text; background-clip:text; color:transparent;
      text-shadow: 0 2px 10px rgba(190, 120, 70, 0.16);
    }

    .subline{
      font-size: 18px;
      font-weight: 420;
      color: #5a4537;
      max-width: 65ch;
      border-left: 5px solid rgba(219,188,168,.95);
      padding-left: 16px;
      margin: 10px 0 16px;
    }

    .desc{
      font-size: 16px;
      color: #3f3229;
      max-width: 72ch;
      margin-bottom: 18px;
    }

    .actions{ display:flex; flex-wrap:wrap; gap: 10px 12px; align-items:center; }
    .btn{
      display:inline-flex; align-items:center; gap:10px;
      padding: 12px 18px;
      border-radius: 999px;
      font-weight: 750;
      font-size: 14px;
      text-decoration:none;
      border: 1px solid rgba(230,204,187,.95);
      transition:.12s;
      user-select:none;
    }
    .btn.primary{
      background: rgba(31,22,17,.95);
      color:#fdede1;
      border-color: rgba(165,132,107,.75);
      box-shadow: 0 20px 26px -18px rgba(41,31,24,.9);
    }
    .btn.primary:hover{ transform: translateY(-1px); opacity:.96; }
    .btn.ghost{
      background: rgba(255,235,220,.62);
      color:#7d5f4b;
    }
    .btn.ghost:hover{ transform: translateY(-1px); background: rgba(255,235,220,.82); }

    /* Right: App preview */
    .previewWrap{
      position:relative;
      padding: 18px 0 0;
    }
    .preview{
      background: linear-gradient(155deg, #ead3c2, #fbeee5);
      border-radius: 34px;
      padding: 18px;
      box-shadow: 0 22px 36px -26px rgba(131,107,88,.85);
      border: 2px solid rgba(255,252,245,.9);
      overflow:hidden;
    }
    .previewTop{
      display:flex; align-items:center; justify-content:space-between; gap:10px;
      padding: 10px 10px 14px;
    }
    .miniBrand{ display:flex; align-items:center; gap:10px; }
    .miniBrand img{ width:32px; height:32px; border-radius:12px; border:1px solid rgba(255,255,255,.8); }
    .miniBrand b{ font-size:13px; }
    .miniBrand span{ display:block; font-size:11px; color:#6a5649; margin-top:1px; }

    .screen{
      background: rgba(255,255,255,.55);
      border: 1px solid rgba(239,214,196,.85);
      border-radius: 26px;
      padding: 14px;
      box-shadow: 0 14px 22px -18px rgba(180,145,122,.55);
    }
    .bubble{
      max-width: 90%;
      padding: 10px 12px;
      border-radius: 18px;
      font-size: 13px;
      border: 1px solid rgba(90,69,55,.10);
      margin: 10px 0;
    }
    .bUser{ margin-left:auto; background: rgba(255,255,255,.8); }
    .bAi{ background: rgba(240,225,214,.72); }
    .bHint{ background: rgba(46,34,27,.92); color:#f7e2d4; border-color: rgba(46,34,27,.35); }

    /* App sections */
    .section{
      margin-top: 34px;
      padding-top: 18px;
      border-top: 1px solid rgba(238,219,203,.9);
    }
    .section h2{
      font-size: 18px;
      font-weight: 820;
      letter-spacing:-.02em;
      color:#2f231d;
    }
    .section p{ margin-top: 8px; color: var(--muted); font-size: 14px; max-width: 80ch; }

    .grid{
      margin-top: 14px;
      display:grid;
      grid-template-columns: repeat(3, minmax(0,1fr));
      gap: 12px;
    }
    @media (max-width: 980px){ .grid{ grid-template-columns: 1fr; } }

    .tile{
      background: rgba(255,248,241,.55);
      border: 1px solid rgba(239,214,196,.85);
      border-radius: 22px;
      padding: 14px 14px;
      box-shadow: 0 12px 22px -18px rgba(180,145,122,.55);
    }
    .tile .t{
      display:flex; align-items:center; gap:10px; margin-bottom: 8px;
      font-weight: 820;
    }
    .tile .icon{
      width:38px; height:38px; border-radius: 16px;
      background: rgba(255,255,255,.9);
      border: 1px solid rgba(237,217,203,.95);
      display:grid; place-items:center;
      color:#ad7557;
      box-shadow: 0 14px 20px -18px rgba(179,139,114,.8);
    }
    .tile p{ color: var(--muted); font-size: 13px; }

    /* onboarding steps */
    .steps{
      margin-top: 14px;
      display:grid;
      grid-template-columns: repeat(4, minmax(0,1fr));
      gap: 10px;
    }
    @media (max-width: 980px){ .steps{ grid-template-columns:1fr; } }

    .step{
      padding: 12px 14px;
      border-radius: 20px;
      border: 1px solid rgba(239,214,196,.85);
      background: rgba(255,255,255,.45);
    }
    .step b{ display:flex; align-items:center; gap:10px; font-size: 13px; }
    .step small{ display:block; margin-top: 6px; color: var(--muted); font-size: 12px; }

    /* footer */
    .footer{
      margin-top: 26px;
      padding-top: 16px;
      border-top: 1px solid rgba(238,219,203,.9);
      display:flex; flex-wrap:wrap;
      justify-content:space-between; gap: 10px 14px;
      color:#6f5543;
      font-size: 13px;
    }
    .pill{
      display:inline-flex; align-items:center; gap:8px;
      padding: 9px 14px;
      border-radius: 999px;
      background: rgba(240,225,214,.75);
      border: 1px solid rgba(231,207,190,.9);
    }
  </style>
</head>

<body>
  <div class="page">

    <!-- NAV -->
    <div class="nav">
      <a class="brand" href="#">
        <img src="{{ asset('brand/yasmin-icon.png') }}" alt="Yasmin AI icon">
        <div>
          <b>Yasmin AI</b>
          <small>onboarding • tools • offline PWA</small>
        </div>
      </a>

      <div class="navlinks">
        <a href="#features">Features</a>
        <a href="#onboarding">Onboarding</a>
        <a href="#pwa">PWA</a>
        <a href="#" id="installBtn" style="display:none;">Install</a>
        <a class="cta" href="{{ route('register') }}">Get Started</a>
      </div>
    </div>

    <!-- HERO -->
    <div class="chiprow">
      <span class="chip"><i class="fa-solid fa-seedling"></i> warm & consistent tone</span>
      <span class="chip dark"><i class="fa-solid fa-moon"></i> Yasmin v0 · in development</span>
      <span class="chip"><i class="fa-solid fa-wifi"></i> offline-ready PWA</span>
    </div>

    <section class="hero">
      <div class="headline">
        <h1>
          <span class="gradient">Yasmin</span><br>
          built to understand your intent.
        </h1>

        <div class="subline">
          Not just answers — guided help, with onboarding that makes Yasmin “yours”.
        </div>

        <p class="desc">
          This app starts with a first-time setup: your purpose, preferences, and acceptance of terms.
          Yasmin uses that context to reply in the right style and focus — whether it’s coding, school work,
          business tasks, or personal organization.
        </p>

        <div class="actions">
          <a class="btn primary" href="{{ route('register') }}">
            <i class="fa-solid fa-wand-magic-sparkles"></i> Get Started
          </a>
          <a class="btn ghost" href="#features">
            <i class="fa-regular fa-compass"></i> Explore features
          </a>
          <a class="btn ghost" href="#pwa">
            <i class="fa-solid fa-mobile-screen"></i> PWA / Offline
          </a>
        </div>
      </div>

      <div class="previewWrap">
        <div class="preview">
          <div class="previewTop">
            <div class="miniBrand">
              <img src="{{ asset('brand/yasmin-icon.png') }}" alt="">
              <div>
                <b>Yasmin AI</b>
                <span>tool-powered assistant</span>
              </div>
            </div>
            <span style="font-size:12px;color:#6a5649;"><i class="fa-regular fa-circle-dot"></i> private mode</span>
          </div>

          <div class="screen">
            <div class="bubble bUser">Yasmin, I’m using you for coding + school projects. Keep replies clear.</div>
            <div class="bubble bAi">Noted 🙂 I’ll explain step-by-step, and keep examples practical. Want beginner or advanced style?</div>
            <div class="bubble bHint"><i class="fa-solid fa-bolt"></i> Offline: you can still open the app & cached pages when internet is off.</div>
          </div>
        </div>
      </div>
    </section>

    <!-- FEATURES -->
    <section id="features" class="section">
      <h2>Featured for the Yasmin AI app</h2>
      <p>
        The landing is not just “marketing” — it reflects the real product: onboarding, memory, tools, and offline capability.
      </p>

      <div class="grid">
        <div class="tile">
          <div class="t"><span class="icon"><i class="fa-solid fa-user-check"></i></span> Professional onboarding</div>
          <p>First-time setup asks your purpose, preferred tone, and terms acceptance — so Yasmin stays consistent.</p>
        </div>

        <div class="tile">
          <div class="t"><span class="icon"><i class="fa-solid fa-screwdriver-wrench"></i></span> Tools for accuracy</div>
          <p>Connect search, documents, and other tools so Yasmin avoids guessing and gives reliable outputs.</p>
        </div>

        <div class="tile">
          <div class="t"><span class="icon"><i class="fa-solid fa-shield-heart"></i></span> Privacy-first design</div>
          <p>Local-first in development (Ollama). Later you can choose cloud hosting without changing the UI.</p>
        </div>
      </div>
    </section>

    <!-- ONBOARDING -->
    <section id="onboarding" class="section">
      <h2>Onboarding flow</h2>
      <p>Quick setup, then Yasmin uses your profile settings every time.</p>

      <div class="steps">
        <div class="step">
          <b><i class="fa-solid fa-1"></i> Purpose</b>
          <small>Why are you using Yasmin? (coding, school, business, etc.)</small>
        </div>
        <div class="step">
          <b><i class="fa-solid fa-2"></i> Preferences</b>
          <small>Language, tone, detail level, style (beginner vs advanced).</small>
        </div>
        <div class="step">
          <b><i class="fa-solid fa-3"></i> Terms</b>
          <small>Professional consent: versioned terms acceptance stored securely.</small>
        </div>
        <div class="step">
          <b><i class="fa-solid fa-4"></i> Ready</b>
          <small>Redirect to chat/dashboard with your context loaded.</small>
        </div>
      </div>
    </section>

    <!-- PWA -->
    <section id="pwa" class="section">
      <h2>PWA + offline</h2>
      <p>
        With your favicon pack + webmanifest, Yasmin can be installed like a real app.
        Next we’ll add a service worker to cache shell pages and later cache chats.
      </p>
      <div style="margin-top:12px; display:flex; gap:10px; flex-wrap:wrap;">
        <span class="pill"><i class="fa-solid fa-check"></i> Installable</span>
        <span class="pill"><i class="fa-solid fa-check"></i> Offline app shell</span>
        <span class="pill"><i class="fa-solid fa-check"></i> Cached assets</span>
        <span class="pill"><i class="fa-solid fa-check"></i> Offline chat history (next)</span>
      </div>
    </section>

    <!-- FOOTER -->
    <div class="footer">
      <span>© {{ date('Y') }} Yasmin AI</span>
      <span class="pill"><i class="fa-solid fa-folder"></i> laravel dev build</span>
      <span class="pill"><i class="fa-solid fa-globe"></i> yasmin.yaliid.cloud</span>
    </div>

  </div>

  <script>
    // PWA install prompt
    let deferredPrompt = null;
    const installBtn = document.getElementById("installBtn");

    window.addEventListener("beforeinstallprompt", (e) => {
      e.preventDefault();
      deferredPrompt = e;
      installBtn.style.display = "inline-block";
    });

    installBtn?.addEventListener("click", async (e) => {
      e.preventDefault();
      if (!deferredPrompt) return;
      deferredPrompt.prompt();
      await deferredPrompt.userChoice;
      deferredPrompt = null;
      installBtn.style.display = "none";
    });
  </script>
</body>
</html>