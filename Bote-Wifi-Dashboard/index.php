<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Bote-WiFi — Client Portal</title>
  <meta name="description" content="Bote-WiFi Portable WiFi System — Insert bottles to earn connection time." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

  <style>
    /* ============================================================
       RESET & BASE
    ============================================================ */
    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html, body {
      height: 100%;
      font-family: 'Inter', sans-serif;
      font-size: 14px;
      color: #1e293b;
      background-color: #eef1f8;
    }

    a { text-decoration: none; color: inherit; }
    button { font-family: inherit; cursor: pointer; }

    /* ============================================================
       UTILITY
    ============================================================ */
    .hidden { display: none !important; }

    /* ============================================================
       PAGE SHELL
    ============================================================ */
    .page-shell {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* ============================================================
       HEADER
    ============================================================ */
    .site-header {
      background: #ffffff;
      border-bottom: 1px solid #e2e8f0;
      height: 60px;
      display: flex;
      align-items: center;
      padding: 0 32px;
      position: relative;
      flex-shrink: 0;
    }

    /* Logo — pinned left */
    .logo {
      font-size: 17px;
      font-weight: 800;
      color: #1e293b;
      letter-spacing: -0.01em;
      z-index: 1;
    }

    /* Nav tabs — absolutely centered */
    .nav-tabs {
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      display: flex;
      gap: 28px;
    }

    .nav-tab {
      font-size: 14px;
      font-weight: 600;
      color: #64748b;
      padding-bottom: 4px;
      border-bottom: 2px solid #cbd5e1;
      transition: color 0.12s, border-color 0.12s;
      white-space: nowrap;
    }

    .nav-tab.active {
      color: #8B1A1A;
      border-bottom-color: #8B1A1A;
    }

    .nav-tab:hover:not(.active) { color: #475569; }

    /* Header right icons — shown during active/paused session */
    .header-icons {
      margin-left: auto;
      display: flex;
      align-items: center;
      gap: 14px;
      z-index: 1;
    }

    .header-icon-btn {
      width: 32px;
      height: 32px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      color: #64748b;
      cursor: pointer;
      transition: background-color 0.12s;
    }

    .header-icon-btn:hover { background-color: #f1f5f9; }
    .header-icon-btn svg { width: 19px; height: 19px; }

    /* ============================================================
       TAB VIEW WRAPPER
    ============================================================ */
    .tab-view {
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    /* ============================================================
       INSERT VIEW — MAIN CONTENT
    ============================================================ */
    .insert-content {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 64px 24px 48px;
    }

    /* Greeting */
    .greeting {
      font-size: 52px;
      font-weight: 800;
      color: #8B1A1A;
      letter-spacing: -0.02em;
      line-height: 1;
      margin-bottom: 12px;
    }

    .greeting-subtitle {
      font-size: 14px;
      color: #94a3b8;
      font-weight: 400;
      margin-bottom: 36px;
    }

    /* ============================================================
       INSERT BOTTLE BUTTON
    ============================================================ */
    #btn-insert {
      display: block;
      background: #22c55e;
      color: #ffffff;
      border: none;
      border-radius: 999px;
      padding: 15px 0;
      width: 100%;
      max-width: 320px;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.09em;
      text-transform: uppercase;
      text-align: center;
      margin-bottom: 16px;
      transition: background-color 0.14s, opacity 0.14s;
    }

    #btn-insert:hover:not(:disabled) { background: #16a34a; }
    #btn-insert:disabled { opacity: 0.45; cursor: not-allowed; }

    /* ============================================================
       NOTIFICATION BANNER
    ============================================================ */
    .notif-banner {
      /* default display: flex set by JS by removing .hidden */
      width: 100%;
      max-width: 520px;
      display: flex;
      align-items: center;
      gap: 16px;
      border-radius: 14px;
      padding: 18px 22px;
      margin-bottom: 16px;
      animation: slideIn 0.2s ease-out;
    }

    @keyframes slideIn {
      from { opacity: 0; transform: translateY(-8px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .notif-banner.accepted { background: #22c55e; }
    .notif-banner.rejected { background: #6B0A0A; }

    /* Close button inside notification */
    .notif-close-btn {
      width: 46px;
      height: 46px;
      min-width: 46px;
      background: rgba(255, 255, 255, 0.22);
      border: none;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      color: rgba(255, 255, 255, 0.9);
      flex-shrink: 0;
      transition: background-color 0.12s;
    }

    .notif-close-btn:hover { background: rgba(255, 255, 255, 0.32); }
    .notif-close-btn svg { width: 18px; height: 18px; }

    .notif-body {
      display: flex;
      flex-direction: column;
      gap: 3px;
    }

    .notif-title {
      font-size: 20px;
      font-weight: 800;
      color: #ffffff;
      line-height: 1.2;
    }

    .notif-subtitle {
      font-size: 13px;
      color: rgba(255, 255, 255, 0.82);
      font-weight: 400;
    }

    /* ============================================================
       BOTTLES COUNT BADGE
    ============================================================ */
    .bottles-badge {
      display: inline-flex;
      align-items: center;
      border: 1.5px solid #cbd5e1;
      background: #f1f5f9;
      border-radius: 999px;
      padding: 8px 22px;
      font-size: 11px;
      font-weight: 700;
      color: #64748b;
      letter-spacing: 0.07em;
      text-transform: uppercase;
      margin-bottom: 36px;
    }

    .bottles-badge-count {
      color: #1e293b;
      font-weight: 800;
    }

    /* ============================================================
       TIMER CARD (shared by both Insert + Connect views)
    ============================================================ */
    .timer-card {
      background: #ffffff;
      border-radius: 16px;
      box-shadow: 0 2px 14px rgba(0, 0, 0, 0.07);
      padding: 28px 32px 26px;
      width: 100%;
      max-width: 520px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 22px;
      margin-bottom: 30px;
    }

    /* Inner gray panel */
    .timer-inner {
      background: #eef1f8;
      border-radius: 12px;
      padding: 26px 40px 28px;
      width: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 12px;
    }

    .timer-label {
      font-size: 10px;
      font-weight: 700;
      color: #94a3b8;
      letter-spacing: 0.12em;
      text-transform: uppercase;
    }

    .timer-display {
      font-size: 68px;
      font-weight: 700;
      color: #b8c0cc;
      letter-spacing: 0.04em;
      line-height: 1;
      font-variant-numeric: tabular-nums;
    }

    /* ============================================================
       START SESSION BUTTON — two visual states
    ============================================================ */
    #btn-start-session {
      border: none;
      border-radius: 999px;
      padding: 15px 0;
      width: 100%;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.09em;
      text-transform: uppercase;
      transition: background-color 0.14s;
    }

    /* Disabled / no bottles yet */
    #btn-start-session.state-disabled {
      background: #86efac;
      color: #ffffff;
      cursor: default;
    }

    /* Enabled — bottles inserted */
    #btn-start-session.state-enabled {
      background: #22c55e;
      color: #ffffff;
      cursor: pointer;
    }

    #btn-start-session.state-enabled:hover { background: #16a34a; }

    /* ============================================================
       SESSION NOTE (Insert view)
    ============================================================ */
    .session-note {
      font-size: 13px;
      color: #94a3b8;
      font-weight: 400;
      text-align: center;
    }

    /* ============================================================
       TERMINATE BUTTON (both views)
    ============================================================ */
    .terminate-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: none;
      border: none;
      padding: 0;
      font-size: 11px;
      font-weight: 700;
      color: #64748b;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      cursor: pointer;
      transition: color 0.12s;
    }

    .terminate-btn:hover { color: #8B1A1A; }
    .terminate-btn svg { width: 15px; height: 15px; flex-shrink: 0; }

    /* ============================================================
       CONNECT VIEW — MAIN CONTENT
    ============================================================ */
    .connect-content {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 60px 24px 48px;
    }

    /* Network status badge */
    .network-status-badge {
      background: #e8ecf5;
      color: #6b7b9e;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      padding: 6px 18px;
      border-radius: 999px;
      margin-bottom: 16px;
    }

    /* Session heading */
    .session-heading {
      font-size: 44px;
      font-weight: 800;
      color: #8B1A1A;
      letter-spacing: -0.02em;
      line-height: 1.1;
      margin-bottom: 36px;
      text-align: center;
    }

    /* ============================================================
       PAUSE SESSION BUTTON (dark maroon)
    ============================================================ */
    .btn-pause {
      border: none;
      border-radius: 999px;
      padding: 15px 0;
      width: 100%;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.09em;
      text-transform: uppercase;
      background: #6B0A0A;
      color: #ffffff;
      cursor: pointer;
      transition: background-color 0.14s;
    }

    .btn-pause:hover { background: #580808; }

    /* ============================================================
       RESUME SESSION BUTTON (vibrant green)
    ============================================================ */
    .btn-resume {
      border: none;
      border-radius: 999px;
      padding: 15px 0;
      width: 100%;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.09em;
      text-transform: uppercase;
      background: #22c55e;
      color: #ffffff;
      cursor: pointer;
      transition: background-color 0.14s;
    }

    .btn-resume:hover { background: #16a34a; }

    /* Resume note (shown only when paused) */
    .resume-note {
      font-size: 13px;
      color: #94a3b8;
      font-weight: 400;
      text-align: center;
      line-height: 1.55;
    }

    /* ============================================================
       FOOTER
    ============================================================ */
    .site-footer {
      text-align: center;
      padding: 20px 24px;
      font-size: 10px;
      font-weight: 600;
      color: #94a3b8;
      letter-spacing: 0.09em;
      text-transform: uppercase;
      border-top: 1px solid #e2e8f0;
      flex-shrink: 0;
    }

    /* ============================================================
       RESPONSIVE — TABLET (≤ 600px)
    ============================================================ */
    @media (max-width: 600px) {

      /* Header: drop absolute centering so logo + tabs don't overlap */
      .site-header {
        padding: 0 16px;
        gap: 0;
      }

      .logo {
        font-size: 15px;
        flex-shrink: 0;
      }

      /* Nav tabs: pull out of absolute flow, push right */
      .nav-tabs {
        position: static;
        transform: none;
        margin-left: auto;
        gap: 20px;
      }

      .nav-tab {
        font-size: 13px;
      }

      /* Header right icons: hide on small screens to save space */
      .header-icons {
        display: none !important;
      }

      /* Insert content: reduce vertical breathing room */
      .insert-content {
        padding: 44px 16px 36px;
      }

      /* Connect content */
      .connect-content {
        padding: 44px 16px 36px;
      }

      /* Greeting heading */
      .greeting {
        font-size: 42px;
      }

      /* Subtitle */
      .greeting-subtitle {
        font-size: 13px;
        margin-bottom: 28px;
        text-align: center;
      }

      /* INSERT button matches greeting content width */
      #btn-insert {
        max-width: 100%;
      }

      /* Notification banner */
      .notif-banner {
        padding: 14px 16px;
        gap: 12px;
        border-radius: 12px;
      }

      .notif-title    { font-size: 17px; }
      .notif-subtitle { font-size: 12px; }

      .notif-close-btn {
        width: 40px;
        height: 40px;
        min-width: 40px;
      }

      /* Bottle badge: wrap text on narrow screens */
      .bottles-badge {
        font-size: 10px;
        padding: 7px 16px;
        letter-spacing: 0.05em;
        text-align: center;
        margin-bottom: 28px;
      }

      /* Timer card: reduce outer padding */
      .timer-card {
        padding: 20px 16px 20px;
        border-radius: 14px;
        gap: 18px;
        margin-bottom: 22px;
      }

      /* Inner timer panel */
      .timer-inner {
        padding: 20px 16px 22px;
        border-radius: 10px;
        gap: 10px;
      }

      /* Clock digits */
      .timer-display {
        font-size: 52px;
        letter-spacing: 0.02em;
      }

      /* Session heading on Connect tab */
      .session-heading {
        font-size: 36px;
        margin-bottom: 28px;
      }

      /* Session note */
      .session-note  { font-size: 12px; }
      .resume-note   { font-size: 12px; }
    }

    /* ============================================================
       RESPONSIVE — SMALL MOBILE (≤ 380px)
    ============================================================ */
    @media (max-width: 380px) {

      .site-header { padding: 0 12px; }
      .logo        { font-size: 14px; }

      .nav-tabs    { gap: 14px; }
      .nav-tab     { font-size: 12px; }

      /* Insert + Connect content */
      .insert-content  { padding: 36px 12px 28px; }
      .connect-content { padding: 36px 12px 28px; }

      /* Headings */
      .greeting       { font-size: 36px; }
      .session-heading { font-size: 30px; }

      /* Clock shrinks further so colons don't wrap */
      .timer-display  { font-size: 44px; }

      /* Notification */
      .notif-title    { font-size: 15px; }
      .notif-subtitle { font-size: 11px; }
      .notif-close-btn { width: 36px; height: 36px; min-width: 36px; }

      /* Bottle badge */
      .bottles-badge  { font-size: 9px; padding: 6px 12px; }

      /* Timer card */
      .timer-card     { padding: 16px 12px 16px; }
      .timer-inner    { padding: 16px 12px 18px; }

      /* Terminate link */
      .terminate-btn  { font-size: 10px; }
    }
  </style>
</head>
<body>

<div class="page-shell">

  <!-- ============================================================
       HEADER
  ============================================================ -->
  <header class="site-header" id="site-header">

    <div class="logo" id="logo">Bote-WiFi</div>

    <nav class="nav-tabs" id="nav-tabs" aria-label="Page Navigation">
      <a href="#" class="nav-tab active" id="tab-insert" aria-current="page">Insert</a>
      <a href="#" class="nav-tab"         id="tab-connect">Connect</a>
    </nav>

    <!-- Right icons: shown when session is active or paused -->
    <div class="header-icons hidden" id="header-icons">
      <!-- WiFi icon -->
      <div class="header-icon-btn" aria-label="Network status">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M5 12.55a11 11 0 0 1 14.08 0"/>
          <path d="M1.42 9a16 16 0 0 1 21.16 0"/>
          <path d="M8.53 16.11a6 6 0 0 1 6.95 0"/>
          <line x1="12" y1="20" x2="12.01" y2="20"/>
        </svg>
      </div>
      <!-- User circle icon -->
      <div class="header-icon-btn" aria-label="Account">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"/>
          <circle cx="12" cy="9" r="3"/>
          <path d="M6.168 18.849A4 4 0 0 1 10 16h4a4 4 0 0 1 3.832 2.849"/>
        </svg>
      </div>
    </div>

  </header>

  <!-- ============================================================
       INSERT TAB VIEW
  ============================================================ -->
  <div id="view-insert" class="tab-view">
    <div class="insert-content">

      <!-- Greeting -->
      <h1 class="greeting" id="greeting">Hello!</h1>
      <p class="greeting-subtitle">Insert a plastic bottle to start connecting.</p>

      <!-- Insert / Insert Another button -->
      <button id="btn-insert" type="button" aria-label="Start inserting a bottle">
        START INSERTING BOTTLE
      </button>

      <!-- Notification banner (hidden by default) -->
      <div class="notif-banner hidden" id="notif-banner" role="alert" aria-live="assertive">
        <button class="notif-close-btn" id="notif-close" type="button" aria-label="Dismiss notification">
          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
               stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="6"  x2="6"  y2="18"/>
            <line x1="6"  y1="6"  x2="18" y2="18"/>
          </svg>
        </button>
        <div class="notif-body">
          <div class="notif-title"    id="notif-title">Bottle Accepted</div>
          <div class="notif-subtitle" id="notif-subtitle">Total connection time increased!</div>
        </div>
      </div>

      <!-- Total valid bottles badge -->
      <div class="bottles-badge" role="status" aria-live="polite" aria-label="Total valid bottles inserted">
        TOTAL VALID BOTTLES INSERTED:&nbsp;<span class="bottles-badge-count" id="bottle-count">0</span>
      </div>

      <!-- Timer card -->
      <div class="timer-card" id="insert-timer-card">
        <div class="timer-inner">
          <div class="timer-label">TOTAL CONNECTION TIME</div>
          <div class="timer-display" id="earned-timer" aria-label="Total earned connection time">00:00:00</div>
        </div>

        <!-- Start session button -->
        <button class="state-disabled" id="btn-start-session" type="button">
          START SESSION
        </button>

        <p class="session-note">You cannot add more bottles when connected.</p>
      </div>

      <!-- Terminate -->
      <button class="terminate-btn" id="btn-terminate-insert" type="button" aria-label="Terminate entire session">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
          <polyline points="16 17 21 12 16 7"/>
          <line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
        TERMINATE ENTIRE SESSION
      </button>

    </div>
  </div>
  <!-- end view-insert -->

  <!-- ============================================================
       CONNECT TAB VIEW
  ============================================================ -->
  <div id="view-connect" class="tab-view hidden">
    <div class="connect-content">

      <!-- Network status badge -->
      <div class="network-status-badge">NETWORK STATUS</div>

      <!-- Dynamic heading: "Session in Progress" / "Session Paused" -->
      <h1 class="session-heading" id="session-heading">Session in Progress</h1>

      <!-- Countdown timer card -->
      <div class="timer-card" id="connect-timer-card">
        <div class="timer-inner">
          <div class="timer-label">REMAINING CONNECTION TIME</div>
          <div class="timer-display" id="remaining-timer" role="timer" aria-label="Remaining connection time">
            00:00:00
          </div>
        </div>

        <!-- Pause / Resume button — class toggled by JS -->
        <button class="btn-pause" id="btn-pause-resume" type="button">
          PAUSE SESSION
        </button>

        <!-- Resume note: shown only when paused -->
        <p class="resume-note hidden" id="resume-note">
          Restoring your connection will resume the countdown timer.
        </p>
      </div>

      <!-- Terminate -->
      <button class="terminate-btn" id="btn-terminate-connect" type="button" aria-label="Terminate entire session">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
          <polyline points="16 17 21 12 16 7"/>
          <line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
        TERMINATE ENTIRE SESSION
      </button>

    </div>
  </div>
  <!-- end view-connect -->

  <!-- ============================================================
       FOOTER
  ============================================================ -->
  <footer class="site-footer" id="site-footer">
    &copy; 2026 BOTE-WIFI &ndash; ALL RIGHTS RESERVED.
  </footer>

</div>
<!-- end page-shell -->

<!-- ============================================================
     JAVASCRIPT — STATE MACHINE + LOGIC
============================================================ -->
<script>
  /* ----------------------------------------------------------
     STATE
  ---------------------------------------------------------- */
  var state = {
    phase:            'idle',   // 'idle' | 'session_active' | 'session_paused' | 'ended'
    activeTab:        'insert',
    bottleCount:      0,
    earnedSeconds:    0,        // accumulated from valid bottles (each = 300s / 5 min)
    remainingSeconds: 0,        // countdown value
    countdownTimer:   null,
    notifTimer:       null
  };

  /* ----------------------------------------------------------
     DOM REFERENCES
  ---------------------------------------------------------- */
  var tabInsert          = document.getElementById('tab-insert');
  var tabConnect         = document.getElementById('tab-connect');
  var viewInsert         = document.getElementById('view-insert');
  var viewConnect        = document.getElementById('view-connect');
  var headerIcons        = document.getElementById('header-icons');

  // Insert view
  var btnInsert          = document.getElementById('btn-insert');
  var notifBanner        = document.getElementById('notif-banner');
  var notifClose         = document.getElementById('notif-close');
  var notifTitle         = document.getElementById('notif-title');
  var notifSubtitle      = document.getElementById('notif-subtitle');
  var bottleCountEl      = document.getElementById('bottle-count');
  var earnedTimerEl      = document.getElementById('earned-timer');
  var btnStartSession    = document.getElementById('btn-start-session');

  // Connect view
  var sessionHeading     = document.getElementById('session-heading');
  var remainingTimerEl   = document.getElementById('remaining-timer');
  var btnPauseResume     = document.getElementById('btn-pause-resume');
  var resumeNote         = document.getElementById('resume-note');

  /* ----------------------------------------------------------
     UTILITIES
  ---------------------------------------------------------- */
  function pad(n) { return String(n).padStart(2, '0'); }

  function formatTime(totalSeconds) {
    var s = Math.max(0, totalSeconds);
    var h = Math.floor(s / 3600);
    var m = Math.floor((s % 3600) / 60);
    var sec = s % 60;
    return pad(h) + ':' + pad(m) + ':' + pad(sec);
  }

  /* ----------------------------------------------------------
     NOTIFICATION
  ---------------------------------------------------------- */
  function showNotification(type) {
    clearTimeout(state.notifTimer);

    // Apply type class
    notifBanner.classList.remove('accepted', 'rejected');
    notifBanner.classList.add(type);
    notifBanner.classList.remove('hidden');

    if (type === 'accepted') {
      notifTitle.textContent    = 'Bottle Accepted';
      notifSubtitle.textContent = 'Total connection time increased!';
    } else {
      notifTitle.textContent    = 'Bottle Rejected';
      notifSubtitle.textContent = 'Please insert a valid plastic bottle!';
    }

    // Auto-dismiss after 5 seconds
    state.notifTimer = setTimeout(dismissNotification, 5000);
  }

  function dismissNotification() {
    clearTimeout(state.notifTimer);
    notifBanner.classList.add('hidden');
  }

  notifClose.addEventListener('click', dismissNotification);

  /* ----------------------------------------------------------
     INSERT BOTTLE SIMULATION
     - 70% chance valid, 30% chance rejected
     - Each valid bottle adds 5 minutes (300 seconds)
  ---------------------------------------------------------- */
  btnInsert.addEventListener('click', function () {
    if (btnInsert.disabled) return;

    var isValid = (Math.random() < 0.70);

    if (isValid) {
      state.bottleCount++;
      state.earnedSeconds += 300;                          // +5 minutes
      bottleCountEl.textContent = state.bottleCount;
      earnedTimerEl.textContent = formatTime(state.earnedSeconds);
      btnInsert.textContent = 'INSERT ANOTHER BOTTLE';
      activateStartSession();
      showNotification('accepted');
    } else {
      btnInsert.textContent = 'START INSERTING BOTTLE';
      showNotification('rejected');
    }
  });

  /* ----------------------------------------------------------
     START SESSION BUTTON
  ---------------------------------------------------------- */
  function activateStartSession() {
    btnStartSession.className = 'state-enabled';
  }

  function deactivateStartSession() {
    btnStartSession.className = 'state-disabled';
  }

  btnStartSession.addEventListener('click', function () {
    if (state.earnedSeconds <= 0 || state.phase !== 'idle') return;

    // Transition to active session
    state.phase            = 'session_active';
    state.remainingSeconds = state.earnedSeconds;

    // Disable Insert button during session
    btnInsert.disabled = true;

    // Update Connect view and switch to it
    updateConnectView();
    switchTab('connect');
    startCountdown();
  });

  /* ----------------------------------------------------------
     COUNTDOWN TIMER
  ---------------------------------------------------------- */
  function startCountdown() {
    clearInterval(state.countdownTimer);
    state.countdownTimer = setInterval(function () {
      if (state.phase !== 'session_active') return;
      state.remainingSeconds--;
      remainingTimerEl.textContent = formatTime(state.remainingSeconds);
      if (state.remainingSeconds <= 0) {
        clearInterval(state.countdownTimer);
        onSessionExpired();
      }
    }, 1000);
  }

  function pauseCountdown() {
    clearInterval(state.countdownTimer);
  }

  /* ----------------------------------------------------------
     SESSION EXPIRED (timer reached 0)
  ---------------------------------------------------------- */
  function onSessionExpired() {
    state.phase = 'ended';
    resetAll();
  }

  /* ----------------------------------------------------------
     PAUSE / RESUME
  ---------------------------------------------------------- */
  btnPauseResume.addEventListener('click', function () {
    if (state.phase === 'session_active') {
      state.phase = 'session_paused';
      pauseCountdown();
      updateConnectView();

    } else if (state.phase === 'session_paused') {
      state.phase = 'session_active';
      startCountdown();
      updateConnectView();
    }
  });

  /* Update all dynamic elements in the Connect view */
  function updateConnectView() {
    if (state.phase === 'session_active') {
      sessionHeading.textContent    = 'Session in Progress';
      btnPauseResume.textContent    = 'PAUSE SESSION';
      btnPauseResume.className      = 'btn-pause';
      resumeNote.classList.add('hidden');
      headerIcons.classList.remove('hidden');

    } else if (state.phase === 'session_paused') {
      sessionHeading.textContent    = 'Session Paused';
      btnPauseResume.textContent    = 'RESUME SESSION';
      btnPauseResume.className      = 'btn-resume';
      resumeNote.classList.remove('hidden');
      headerIcons.classList.remove('hidden');
    }
  }

  /* ----------------------------------------------------------
     TERMINATE (both Insert + Connect views)
  ---------------------------------------------------------- */
  document.getElementById('btn-terminate-insert').addEventListener('click', resetAll);
  document.getElementById('btn-terminate-connect').addEventListener('click', resetAll);

  function resetAll() {
    clearInterval(state.countdownTimer);
    clearTimeout(state.notifTimer);

    // Reset state
    state.phase            = 'idle';
    state.bottleCount      = 0;
    state.earnedSeconds    = 0;
    state.remainingSeconds = 0;

    // Reset Insert view UI
    btnInsert.textContent        = 'START INSERTING BOTTLE';
    btnInsert.disabled           = false;
    bottleCountEl.textContent    = '0';
    earnedTimerEl.textContent    = '00:00:00';
    remainingTimerEl.textContent = '00:00:00';
    notifBanner.classList.add('hidden');
    notifBanner.classList.remove('accepted', 'rejected');
    resumeNote.classList.add('hidden');
    headerIcons.classList.add('hidden');
    deactivateStartSession();

    // Switch back to Insert tab
    switchTab('insert');
  }

  /* ----------------------------------------------------------
     TAB SWITCHING
  ---------------------------------------------------------- */
  function switchTab(tab) {
    state.activeTab = tab;
    if (tab === 'insert') {
      viewInsert.classList.remove('hidden');
      viewConnect.classList.add('hidden');
      tabInsert.classList.add('active');
      tabConnect.classList.remove('active');
      tabInsert.setAttribute('aria-current', 'page');
      tabConnect.removeAttribute('aria-current');
    } else {
      viewInsert.classList.add('hidden');
      viewConnect.classList.remove('hidden');
      tabConnect.classList.add('active');
      tabInsert.classList.remove('active');
      tabConnect.setAttribute('aria-current', 'page');
      tabInsert.removeAttribute('aria-current');
    }
  }

  tabInsert.addEventListener('click', function (e) {
    e.preventDefault();
    // Allow switching to Insert from any state
    switchTab('insert');
  });

  tabConnect.addEventListener('click', function (e) {
    e.preventDefault();
    // Only allow Connect tab if a session is underway
    if (state.phase === 'session_active' || state.phase === 'session_paused') {
      switchTab('connect');
    }
  });
</script>

</body>
</html>
