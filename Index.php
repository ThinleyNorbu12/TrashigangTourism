<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Trashigang Tourism | Jewel of the East, Bhutan</title>
<meta name="description" content="Explore the ancient trade crossroads of eastern Bhutan. Discover Trashigang — the Jewel of the East — its dzongs, Brokpa villages, sacred temples, and untamed wilderness.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  :root {
    --clay:    #C4572A;
    --saffron: #E8973A;
    --pine:    #2B4A3B;
    --mist:    #EEE8DF;
    --ink:     #1C1712;
    --stone:   #7A6F65;
    --cream:   #FAF7F2;
    --white:   #FFFFFF;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  html { scroll-behavior: smooth; }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--cream);
    color: var(--ink);
    line-height: 1.6;
    overflow-x: hidden;
  }

  /* ── NAV ── */
  nav {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 100;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 40px;
    height: 68px;
    background: rgba(28,23,18,0.82);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(255,255,255,0.08);
  }

  .nav-logo {
    display: flex;
    flex-direction: column;
    line-height: 1;
    text-decoration: none;
  }
  .nav-logo span:first-child {
    font-family: 'Cormorant Garamond', serif;
    font-size: 22px;
    font-weight: 600;
    color: var(--saffron);
    letter-spacing: 0.04em;
  }
  .nav-logo span:last-child {
    font-size: 10px;
    font-weight: 300;
    color: rgba(255,255,255,0.5);
    letter-spacing: 0.18em;
    text-transform: uppercase;
    margin-top: 1px;
  }

  .nav-links {
    display: flex;
    gap: 32px;
    list-style: none;
  }
  .nav-links a {
    color: rgba(255,255,255,0.78);
    text-decoration: none;
    font-size: 13px;
    font-weight: 400;
    letter-spacing: 0.04em;
    transition: color 0.2s;
  }
  .nav-links a:hover { color: var(--saffron); }

  .nav-cta {
    background: var(--clay);
    color: white !important;
    padding: 8px 20px;
    border-radius: 2px;
    font-weight: 500 !important;
    transition: background 0.2s !important;
  }
  .nav-cta:hover { background: #a8451e !important; color: white !important; }

  /* ── HERO ── */
  .hero {
    position: relative;
    height: 100vh;
    min-height: 600px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    overflow: hidden;
    background: var(--ink);
  }

  .hero-bg {
    position: absolute;
    inset: 0;
    background: 
      linear-gradient(to bottom, rgba(28,23,18,0.2) 0%, rgba(28,23,18,0.55) 60%, rgba(28,23,18,0.9) 100%),
      url('https://upload.wikimedia.org/wikipedia/commons/thumb/3/35/Trashigang_Dzong_from_above_panorama.jpg/1280px-Trashigang_Dzong_from_above_panorama.jpg') center/cover no-repeat;
  }

  .hero-eyebrow {
    position: relative;
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 0.28em;
    text-transform: uppercase;
    color: var(--saffron);
    margin-bottom: 20px;
  }

  .hero-title {
    position: relative;
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(54px, 9vw, 110px);
    font-weight: 300;
    color: var(--white);
    line-height: 0.95;
    letter-spacing: -0.01em;
    margin-bottom: 28px;
  }
  .hero-title em {
    font-style: italic;
    color: var(--saffron);
  }

  .hero-sub {
    position: relative;
    font-size: clamp(15px, 1.8vw, 18px);
    font-weight: 300;
    color: rgba(255,255,255,0.75);
    max-width: 560px;
    margin: 0 auto 40px;
    line-height: 1.7;
  }

  .hero-actions {
    position: relative;
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
  }

  .btn-primary {
    background: var(--clay);
    color: white;
    padding: 14px 32px;
    border: none;
    border-radius: 2px;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    font-weight: 500;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    transition: background 0.2s, transform 0.2s;
  }
  .btn-primary:hover { background: #a8451e; transform: translateY(-1px); }

  .btn-outline {
    background: transparent;
    color: white;
    padding: 13px 32px;
    border: 1px solid rgba(255,255,255,0.4);
    border-radius: 2px;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    font-weight: 400;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    transition: border-color 0.2s, background 0.2s;
  }
  .btn-outline:hover { border-color: var(--saffron); background: rgba(232,151,58,0.1); }

  .hero-scroll {
    position: absolute;
    bottom: 36px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    color: rgba(255,255,255,0.4);
    font-size: 10px;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    animation: bounce 2.5s infinite;
  }
  .hero-scroll::before {
    content: '';
    width: 1px;
    height: 40px;
    background: linear-gradient(to bottom, transparent, rgba(255,255,255,0.4));
  }

  @keyframes bounce {
    0%, 100% { transform: translateX(-50%) translateY(0); }
    50% { transform: translateX(-50%) translateY(6px); }
  }

  /* ── INTRO ── */
  .intro {
    max-width: 800px;
    margin: 100px auto;
    padding: 0 40px;
    text-align: center;
  }

  .section-eyebrow {
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 0.28em;
    text-transform: uppercase;
    color: var(--clay);
    margin-bottom: 20px;
    display: block;
  }

  .section-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(36px, 5vw, 58px);
    font-weight: 300;
    line-height: 1.15;
    color: var(--ink);
    margin-bottom: 24px;
  }
  .section-title em { font-style: italic; color: var(--clay); }

  .section-body {
    font-size: 17px;
    font-weight: 300;
    color: var(--stone);
    line-height: 1.8;
    margin-bottom: 16px;
  }

  .divider {
    width: 48px;
    height: 2px;
    background: var(--saffron);
    margin: 36px auto;
  }

  /* ── EXPLORE GRID ── */
  .explore {
    padding: 80px 40px;
    background: var(--ink);
  }

  .explore-header {
    text-align: center;
    margin-bottom: 56px;
  }
  .explore-header .section-eyebrow { color: var(--saffron); }
  .explore-header .section-title { color: var(--white); }

  .explore-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    grid-template-rows: auto auto;
    gap: 2px;
    max-width: 1200px;
    margin: 0 auto;
  }

  .explore-card {
    position: relative;
    overflow: hidden;
    cursor: pointer;
    background: #2a2420;
  }
  .explore-card:first-child {
    grid-column: span 2;
  }
  .explore-card:last-child {
    grid-column: span 2;
  }

  .explore-card img {
    width: 100%;
    height: 340px;
    object-fit: cover;
    display: block;
    transition: transform 0.6s ease, filter 0.4s ease;
    filter: brightness(0.75);
  }
  .explore-card:first-child img,
  .explore-card:last-child img { height: 420px; }

  .explore-card:hover img { transform: scale(1.05); filter: brightness(0.6); }

  .explore-card-body {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    padding: 28px 28px 24px;
    background: linear-gradient(to top, rgba(28,23,18,0.92) 0%, transparent 100%);
  }

  .explore-tag {
    display: inline-block;
    font-size: 9px;
    font-weight: 500;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--saffron);
    border: 1px solid var(--saffron);
    padding: 3px 10px;
    border-radius: 2px;
    margin-bottom: 10px;
  }

  .explore-card h3 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 26px;
    font-weight: 400;
    color: white;
    line-height: 1.2;
    margin-bottom: 6px;
  }
  .explore-card:first-child h3,
  .explore-card:last-child h3 { font-size: 34px; }

  .explore-card p {
    font-size: 13px;
    color: rgba(255,255,255,0.65);
    font-weight: 300;
    line-height: 1.5;
  }

  /* ── QUICK FACTS ── */
  .facts {
    background: var(--mist);
    padding: 80px 40px;
  }

  .facts-inner {
    max-width: 1100px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 64px;
    align-items: center;
  }

  .facts-list {
    list-style: none;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 32px 24px;
  }

  .facts-list li {
    border-left: 2px solid var(--saffron);
    padding-left: 16px;
  }

  .facts-list .fact-label {
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--stone);
    display: block;
    margin-bottom: 4px;
  }

  .facts-list .fact-value {
    font-family: 'Cormorant Garamond', serif;
    font-size: 20px;
    font-weight: 400;
    color: var(--ink);
    line-height: 1.3;
  }

  /* ── THINGS TO DO ── */
  .things {
    padding: 80px 40px;
    background: var(--cream);
  }

  .things-inner {
    max-width: 1200px;
    margin: 0 auto;
  }

  .things-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 48px;
  }

  .things-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
  }

  .thing-card {
    background: white;
    border-radius: 2px;
    overflow: hidden;
    transition: transform 0.25s, box-shadow 0.25s;
  }
  .thing-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(28,23,18,0.12); }

  .thing-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    display: block;
    filter: brightness(0.9);
    transition: filter 0.3s;
  }
  .thing-card:hover img { filter: brightness(1); }

  .thing-body {
    padding: 20px;
  }
  .thing-body .explore-tag { color: var(--clay); border-color: var(--clay); }
  .thing-body h4 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 22px;
    font-weight: 400;
    color: var(--ink);
    margin: 8px 0 6px;
    line-height: 1.2;
  }
  .thing-body p {
    font-size: 13px;
    color: var(--stone);
    font-weight: 300;
    line-height: 1.55;
  }

  /* ── QUOTE BAND ── */
  .quote-band {
    background: var(--pine);
    padding: 80px 40px;
    text-align: center;
  }

  .quote-band blockquote {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(24px, 4vw, 42px);
    font-weight: 300;
    font-style: italic;
    color: white;
    max-width: 780px;
    margin: 0 auto 20px;
    line-height: 1.4;
  }

  .quote-band cite {
    font-size: 12px;
    font-weight: 400;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.5);
    font-style: normal;
  }

  /* ── PLAN ── */
  .plan {
    padding: 80px 40px;
    background: var(--mist);
  }

  .plan-inner {
    max-width: 1100px;
    margin: 0 auto;
  }

  .plan-header { text-align: center; margin-bottom: 56px; }

  .plan-cards {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
  }

  .plan-card {
    background: white;
    border-radius: 2px;
    padding: 32px 24px;
    text-align: center;
    transition: box-shadow 0.25s;
    border-top: 3px solid transparent;
    cursor: default;
  }
  .plan-card:hover {
    box-shadow: 0 8px 30px rgba(28,23,18,0.1);
    border-top-color: var(--clay);
  }

  .plan-icon {
    width: 48px;
    height: 48px;
    margin: 0 auto 16px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .plan-icon svg { width: 32px; height: 32px; stroke: var(--clay); fill: none; stroke-width: 1.5; }

  .plan-card h4 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 21px;
    font-weight: 400;
    color: var(--ink);
    margin-bottom: 10px;
  }
  .plan-card p {
    font-size: 13px;
    color: var(--stone);
    font-weight: 300;
    line-height: 1.6;
  }

  /* ── FESTIVAL HIGHLIGHT ── */
  .festival {
    padding: 80px 40px;
    background: var(--cream);
  }

  .festival-inner {
    max-width: 1100px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
  }

  .festival-img-wrap {
    position: relative;
  }
  .festival-img-wrap img {
    width: 100%;
    height: 480px;
    object-fit: cover;
    border-radius: 2px;
    display: block;
  }
  .festival-badge {
    position: absolute;
    bottom: -20px;
    right: -20px;
    background: var(--clay);
    color: white;
    padding: 20px 24px;
    font-family: 'Cormorant Garamond', serif;
    font-size: 15px;
    font-weight: 400;
    text-align: center;
    line-height: 1.3;
    max-width: 160px;
    border-radius: 2px;
  }
  .festival-badge strong {
    display: block;
    font-size: 28px;
    font-weight: 600;
    margin-bottom: 2px;
  }

  /* ── FOOTER ── */
  footer {
    background: var(--ink);
    color: rgba(255,255,255,0.55);
    padding: 60px 40px 32px;
  }

  .footer-inner {
    max-width: 1100px;
    margin: 0 auto;
  }

  .footer-top {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 48px;
    margin-bottom: 48px;
  }

  .footer-brand h2 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 28px;
    font-weight: 400;
    color: var(--saffron);
    margin-bottom: 8px;
  }
  .footer-brand p {
    font-size: 13px;
    font-weight: 300;
    line-height: 1.7;
    max-width: 260px;
  }

  .footer-col h5 {
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 0.22em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.8);
    margin-bottom: 16px;
  }
  .footer-col ul { list-style: none; }
  .footer-col ul li { margin-bottom: 10px; }
  .footer-col ul a {
    color: rgba(255,255,255,0.5);
    text-decoration: none;
    font-size: 13px;
    font-weight: 300;
    transition: color 0.2s;
  }
  .footer-col ul a:hover { color: var(--saffron); }

  .footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.08);
    padding-top: 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 12px;
    font-weight: 300;
  }

  /* ── RESPONSIVE ── */
  @media (max-width: 900px) {
    .explore-grid { grid-template-columns: 1fr 1fr; }
    .explore-card:first-child,
    .explore-card:last-child { grid-column: span 2; }
    .things-grid { grid-template-columns: 1fr 1fr; }
    .plan-cards { grid-template-columns: 1fr 1fr; }
    .facts-inner { grid-template-columns: 1fr; }
    .festival-inner { grid-template-columns: 1fr; }
    .footer-top { grid-template-columns: 1fr 1fr; }
    .nav-links { display: none; }
  }

  @media (max-width: 600px) {
    .things-grid { grid-template-columns: 1fr; }
    .plan-cards { grid-template-columns: 1fr; }
    nav { padding: 0 20px; }
    .intro, .explore, .things, .facts, .plan, .festival, footer { padding-left: 20px; padding-right: 20px; }
    .festival-badge { right: 0; bottom: -16px; }
  }
</style>
</head>
<body>

<!-- NAV -->
<nav>
  <a href="#" class="nav-logo">
    <span>Trashigang</span>
    <span>Jewel of the East · Bhutan</span>
  </a>
  <ul class="nav-links">
    <li><a href="#explore">Attractions</a></li>
    <li><a href="#things">Things To Do</a></li>
    <li><a href="#festival">Festivals</a></li>
    <li><a href="#plan">Plan Your Trip</a></li>
    <li><a href="#contact" class="nav-cta">Contact</a></li>
  </ul>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg"></div>
  <p class="hero-eyebrow">Eastern Bhutan · Dzongkhag</p>
  <h1 class="hero-title">The <em>Jewel</em><br>of the East</h1>
  <p class="hero-sub">Where ancient trade routes meet misty gorges, Brokpa herders roam alpine meadows, and the Drangme Chhu carries stories older than memory.</p>
  <div class="hero-actions">
    <a href="#explore" class="btn-primary">Discover Trashigang</a>
    <a href="#plan" class="btn-outline">Plan Your Visit</a>
  </div>
  <div class="hero-scroll">Scroll</div>
</section>

<!-- INTRO -->
<section class="intro">
  <span class="section-eyebrow">Welcome to Trashigang</span>
  <h2 class="section-title">Bhutan's Largest District,<br><em>Easternmost Soul</em></h2>
  <div class="divider"></div>
  <p class="section-body">Perched at 1,200 metres above the confluence of the Drangme Chhu and Gamri rivers, Trashigang — "Auspicious Mountain" — is Bhutan's largest dzongkhag and one of its most culturally layered. For centuries it thrived as a crossroads between Tibet and Assam, a meeting point of traders, monks, and semi-nomadic Brokpa herders. That history is still alive in its dzongs, its looms, its festival chants, and in the faces of Sharchops and Merak-Sakteng communities who call this rugged east home.</p>
  <p class="section-body">This is not a postcard Bhutan. This is the real one — unhurried, textured, and quietly extraordinary.</p>
</section>

<!-- EXPLORE GRID -->
<section class="explore" id="explore">
  <div class="explore-header">
    <span class="section-eyebrow">Discover</span>
    <h2 class="section-title" style="color:white;">Explore <em style="color:var(--saffron)">Trashigang</em></h2>
  </div>
  <div class="explore-grid">

    <div class="explore-card">
      <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/35/Trashigang_Dzong_from_above_panorama.jpg/1280px-Trashigang_Dzong_from_above_panorama.jpg"
           alt="Trashigang Dzong perched above the river confluence" loading="lazy">
      <div class="explore-card-body">
        <span class="explore-tag">Heritage</span>
        <h3>Trashigang Dzong</h3>
        <p>Built in 1659 above the river confluence — the "Fortress of the Auspicious Hill" and spiritual heart of the east.</p>
      </div>
    </div>

    <div class="explore-card">
      <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b7/Gom_Kora.jpg/800px-Gom_Kora.jpg"
           alt="Gomphu Kora temple" loading="lazy">
      <div class="explore-card-body">
        <span class="explore-tag">Sacred</span>
        <h3>Gomphu Kora</h3>
        <p>A pilgrimage site 23 km from town where Guru Rinpoche is said to have meditated, ringed by banana groves and rice terraces.</p>
      </div>
    </div>

    <div class="explore-card">
      <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/ef/Merak_2016.jpg/800px-Merak_2016.jpg"
           alt="Merak Brokpa village" loading="lazy">
      <div class="explore-card-body">
        <span class="explore-tag">Community</span>
        <h3>Merak & Sakteng</h3>
        <p>Remote Brokpa villages at 3,500 m — unique dress, yak-herding culture, alpine meadows, and the legend of the Yeti.</p>
      </div>
    </div>

    <div class="explore-card">
      <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c5/Bhutan_weaving.jpg/800px-Bhutan_weaving.jpg"
           alt="Traditional Bhutanese weaving" loading="lazy">
      <div class="explore-card-body">
        <span class="explore-tag">Craft</span>
        <h3>Radhi & the Weavers</h3>
        <p>The "Rice Bowl of the East" — where women produce rare bura silk on traditional back-strap looms amid terraced paddy fields.</p>
      </div>
    </div>

    <div class="explore-card">
      <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/52/Rangjung_Woesel_Choeling_Monastery.jpg/800px-Rangjung_Woesel_Choeling_Monastery.jpg"
           alt="Rangjung Monastery" loading="lazy">
      <div class="explore-card-body">
        <span class="explore-tag">Spiritual</span>
        <h3>Rangjung Monastery</h3>
        <p>A major centre of Nyingma Vajrayana Buddhism — founded 1989, now a vibrant community of monks and a peaceful pilgrim destination.</p>
      </div>
    </div>

  </div>
</section>

<!-- QUICK FACTS -->
<section class="facts">
  <div class="facts-inner">
    <div>
      <span class="section-eyebrow">At a Glance</span>
      <h2 class="section-title">Facts About<br><em>Trashigang</em></h2>
      <div class="divider" style="margin-left:0;"></div>
      <p class="section-body">Bhutan's largest district stretches from subtropical lowlands to high-altitude pastures — a single dzongkhag that holds more ecological and cultural diversity than many countries.</p>
    </div>
    <ul class="facts-list">
      <li>
        <span class="fact-label">Location</span>
        <span class="fact-value">Eastern Bhutan, bordering India & Tibet</span>
      </li>
      <li>
        <span class="fact-label">Elevation</span>
        <span class="fact-value">600 m – 4,500 m above sea level</span>
      </li>
      <li>
        <span class="fact-label">Largest River</span>
        <span class="fact-value">Drangme Chhu — the widest river in Bhutan</span>
      </li>
      <li>
        <span class="fact-label">Nickname</span>
        <span class="fact-value">Jewel of the East</span>
      </li>
      <li>
        <span class="fact-label">Wildlife</span>
        <span class="fact-value">Sakteng Wildlife Sanctuary — red panda, snow leopard, migoi</span>
      </li>
      <li>
        <span class="fact-label">Best Time</span>
        <span class="fact-value">October – December &amp; March – May</span>
      </li>
      <li>
        <span class="fact-label">Language</span>
        <span class="fact-value">Sharchop (Tshangla) &amp; Dzongkha</span>
      </li>
      <li>
        <span class="fact-label">Access</span>
        <span class="fact-value">Yonphula Airport, Trashigang town</span>
      </li>
    </ul>
  </div>
</section>

<!-- THINGS TO DO -->
<section class="things" id="things">
  <div class="things-inner">
    <div class="things-header">
      <div>
        <span class="section-eyebrow">Experiences</span>
        <h2 class="section-title" style="margin-bottom:0;">Things To <em>Do</em></h2>
      </div>
      <a href="#plan" class="btn-primary">Plan Your Trip</a>
    </div>
    <div class="things-grid">

      <div class="thing-card">
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/7d/Bhutan_trekking.jpg/800px-Bhutan_trekking.jpg"
             alt="Merak-Sakteng Trek" loading="lazy">
        <div class="thing-body">
          <span class="explore-tag">Adventure</span>
          <h4>Merak–Sakteng Trek</h4>
          <p>A multi-day trek through alpine pastures and remote Brokpa villages, with views across the eastern Himalayas rarely seen by outsiders.</p>
        </div>
      </div>

      <div class="thing-card">
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/1/1a/Bhutan_masked_dance.jpg/800px-Bhutan_masked_dance.jpg"
             alt="Tshechu festival mask dance" loading="lazy">
        <div class="thing-body">
          <span class="explore-tag">Festival</span>
          <h4>Trashigang Tshechu</h4>
          <p>Three days of sacred mask dances (chaam), folk songs, and the unveiling of the great Thongdrel — held each November–December at the Dzong.</p>
        </div>
      </div>

      <div class="thing-card">
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/4f/Bhutan_weaving_woman.jpg/800px-Bhutan_weaving_woman.jpg"
             alt="Traditional weaving workshop" loading="lazy">
        <div class="thing-body">
          <span class="explore-tag">Culture</span>
          <h4>Weaving Workshops</h4>
          <p>Visit the National Handloom Centre at Khaling and Radhi village — watch women weave intricate silk and cotton on hand looms, and bring a piece home.</p>
        </div>
      </div>

      <div class="thing-card">
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/01/Birdwatching_Bhutan.jpg/800px-Birdwatching_Bhutan.jpg"
             alt="Birdwatching in Bhutan forests" loading="lazy">
        <div class="thing-body">
          <span class="explore-tag">Nature</span>
          <h4>Birdwatching</h4>
          <p>Khaling and Sakteng are home to 35+ species. Spot the rare black-necked crane, rufous-necked hornbill, and satyr tragopan in pristine forest corridors.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- QUOTE BAND -->
<section class="quote-band">
  <blockquote>
    "Trashigang is not a destination you stumble into — it is one you earn, and once earned, it stays with you."
  </blockquote>
  <cite>— Journeys of Eastern Bhutan</cite>
</section>

<!-- FESTIVAL HIGHLIGHT -->
<section class="festival" id="festival">
  <div class="festival-inner">
    <div class="festival-img-wrap">
      <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5d/Tsechu_festival_Bhutan.jpg/800px-Tsechu_festival_Bhutan.jpg"
           alt="Trashigang Tshechu festival" loading="lazy">
      <div class="festival-badge">
        <strong>Nov–Dec</strong>
        Annual<br>Tshechu
      </div>
    </div>
    <div>
      <span class="section-eyebrow">Festival Spotlight</span>
      <h2 class="section-title">Trashigang<br><em>Tshechu</em></h2>
      <div class="divider" style="margin-left:0;"></div>
      <p class="section-body">Once a year, the Trashigang Dzong becomes the stage for one of eastern Bhutan's most significant religious festivals. Over three days, monks and laypeople perform sacred chaam mask dances representing the eight manifestations of Guru Rinpoche, accompanied by long horns, cymbals, and generations of devotion.</p>
      <p class="section-body">The centrepiece is the unfurling of the Thongdrel — an enormous silk tapestry of Guru Tshengyed — at dawn, when early morning light catches its golden threads. Viewing it is believed to bring liberation from the cycle of rebirth.</p>
      <p class="section-body">The surrounding market days also draw Brokpa traders from Merak and Sakteng in their distinctive yak-wool attire — a living portrait of Trashigang's ethnic richness.</p>
      <br>
      <a href="#plan" class="btn-primary">Plan Your Festival Visit</a>
    </div>
  </div>
</section>

<!-- PLAN YOUR TRIP -->
<section class="plan" id="plan">
  <div class="plan-inner">
    <div class="plan-header">
      <span class="section-eyebrow">Practical Info</span>
      <h2 class="section-title">Plan Your <em>Journey</em></h2>
    </div>
    <div class="plan-cards">

      <div class="plan-card">
        <div class="plan-icon">
          <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        </div>
        <h4>Where to Stay</h4>
        <p>From the welcoming Lingkhar Lodge to cosy guesthouses in Trashigang town — and immersive Brokpa homestays in Merak & Sakteng.</p>
      </div>

      <div class="plan-card">
        <div class="plan-icon">
          <svg viewBox="0 0 24 24"><path d="M17.8 19.2L16 11l3.5-3.5C21 6 21 4 21 4s-2 0-3.5 1.5L14 9 5.8 7.2c-.3-.1-.5.1-.7.3l-.8.8c-.2.2-.3.4-.2.7l2 4.5 2.6 2.6-3.4 3.4c-.1.1-.1.3 0 .4l1.1 1.1c.1.1.3.1.4 0l3.4-3.4 4.5 2c.3.1.6 0 .7-.2l.8-.8c.2-.2.3-.5.2-.7z"/></svg>
        </div>
        <h4>Getting There</h4>
        <p>Fly into Yonphula Airport from Paro (Drukair), or take the scenic highway east from Mongar — a spectacular mountain drive through Bhutan's heartland.</p>
      </div>

      <div class="plan-card">
        <div class="plan-icon">
          <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
        <h4>Best Time to Visit</h4>
        <p>October to December for clear skies and Tshechu. March to May for rhododendrons and bird migrations. Avoid the heavy monsoon months of July–August.</p>
      </div>

      <div class="plan-card">
        <div class="plan-icon">
          <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
        </div>
        <h4>Permits & Entry</h4>
        <p>All visitors to Bhutan need an approved visa and Sustainable Development Fee. Trekking to Merak–Sakteng requires additional restricted area permits arranged via a licensed tour operator.</p>
      </div>

    </div>
  </div>
</section>

<!-- FOOTER -->
<footer id="contact">
  <div class="footer-inner">
    <div class="footer-top">
      <div class="footer-brand">
        <h2>Trashigang</h2>
        <p>Bhutan's largest dzongkhag — a living crossroads of trade, culture, and wilderness in the kingdom's far east.</p>
      </div>
      <div class="footer-col">
        <h5>Explore</h5>
        <ul>
          <li><a href="#">Trashigang Dzong</a></li>
          <li><a href="#">Gomphu Kora</a></li>
          <li><a href="#">Merak & Sakteng</a></li>
          <li><a href="#">Rangjung Monastery</a></li>
          <li><a href="#">Radhi Village</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h5>Things To Do</h5>
        <ul>
          <li><a href="#">Merak–Sakteng Trek</a></li>
          <li><a href="#">Tshechu Festival</a></li>
          <li><a href="#">Birdwatching</a></li>
          <li><a href="#">Weaving Workshops</a></li>
          <li><a href="#">Village Trails</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h5>Plan Your Trip</h5>
        <ul>
          <li><a href="#">Getting There</a></li>
          <li><a href="#">Where to Stay</a></li>
          <li><a href="#">Permits & Entry</a></li>
          <li><a href="#">Suggested Itineraries</a></li>
          <li><a href="#">Visitor Guidelines</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2026 Trashigang Tourism. All rights reserved.</span>
      <span>Trashigang Dzongkhag, Eastern Bhutan</span>
    </div>
  </div>
</footer>

</body>
</html>