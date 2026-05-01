<?php
// LeadFlow — Navbar Include (otomatik üretildi)
// $pageType: 'home' (fixed, nav-hero) veya 'sub' (sticky, nav-scrolled)
$isHome = isset($pageType) && $pageType === 'home';
$navPosition = $isHome ? 'fixed' : 'sticky';
$navState = $isHome ? 'nav-hero' : 'nav-scrolled';
$topStyle = $isHome ? ' style="top:36px"' : '';
$lp = $isHome ? '#' : '/#';
?>
<style>
    /* Nav link active */
        .nav-link { position: relative; transition: color 0.3s ease; }
        .nav-link.active { color: #E8A838 !important; font-weight: 600; }
        .nav-link::after { content: ''; position: absolute; bottom: -4px; left: 50%; width: 0; height: 2px; background: #E8A838; transition: all 0.3s ease; transform: translateX(-50%); }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }
        .nav-scrolled .nav-link.active { color: #D4962F !important; }
        .nav-scrolled .nav-link::after { background: #D4962F; }
    .nav-link { color: #0A0A0A !important; }
    .nav-link { position: relative; transition: color 0.3s ease; }
    .nav-link:hover, .nav-scrolled .nav-link.active { color: #1B1B1B !important; }
    .nav-link.active { color: #E8A838 !important; font-weight: 600; }
    .nav-link::after { content: ''; position: absolute; bottom: -4px; left: 50%; width: 0; height: 2px; background: #E8A838; transition: all 0.3s ease; transform: translateX(-50%); }
    .nav-link:hover::after, .nav-link.active::after { width: 100%; }
    .nav-link.active { color: #D4962F !important; }
    .nav-link::after { background: #D4962F; }
    .nav-link.active { color: #E8A838 !important; }
    .nav-scrolled { background: rgba(255, 255, 255, 0.95) !important; backdrop-filter: blur(20px) !important; -webkit-backdrop-filter: blur(20px) !important; border-bottom: 1px solid rgba(0, 0, 0, 0.06) !important; box-shadow: 0 1px 20px rgba(0, 0, 0, 0.04) !important; }
    .nav-scrolled .nav-link { color: #0A0A0A !important; }
    .nav-scrolled .nav-link:hover, .nav-scrolled .nav-link.active { color: #1B1B1B !important; }
    .nav-scrolled .nav-link.active { color: #D4962F !important; }
    .nav-scrolled .nav-link::after { background: #D4962F; }
    #mobileMenu .nav-link.active { color: #E8A838 !important; }
    #mobileMenu { max-height: 0; opacity: 0; overflow: hidden; transition: max-height 0.4s ease, opacity 0.3s ease, padding 0.3s ease; padding-top: 0; padding-bottom: 0; }
    #mobileMenu.open { max-height: calc(100vh - 120px); opacity: 1; padding-top: 0.5rem; padding-bottom: 1.5rem; overflow-y: auto; }
    #scrollTopBtn { opacity: 0; pointer-events: none; transition: opacity 0.5s ease-out, transform 0.5s ease-out; }
    #scrollTopBtn.visible { opacity: 1; pointer-events: auto; }
</style>
<div id="topBar" class="w-full bg-dark border-b border-white/5 py-2.5 text-xs z-[60] relative">
<div class="flex justify-between items-center px-4 sm:px-6 lg:px-12">
<div class="flex items-center gap-5 text-white/60">
<a href="tel:" data-kv-href="phone_raw" data-kv-href-prefix="tel:" class="flex items-center gap-1.5 hover:text-accent transition-colors">
<svg class="text-sm text-accent" style="width:1em;height:1em;vertical-align:middle;flex-shrink:0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
<span data-kv="phone">Bilgi için arayın</span>
</a>
<span class="hidden lg:flex items-center gap-1.5">
<svg class="text-sm text-accent" style="width:1em;height:1em;vertical-align:middle;flex-shrink:0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
<span data-kv="working_hours_short">Haftanın her günü 11:30 - 23:00</span>
</span>
</div>
<div class="flex items-center justify-center gap-3 text-white/60 sm:w-[160px]" id="kvTopBarSocial">

</div>
</div>
</div>

<!-- TopNavBar -->
<nav id="mainNav" role="navigation" class="<?= $navPosition ?> w-full z-50 bg-transparent flex flex-wrap justify-between items-center px-4 sm:px-6 lg:px-12 h-20 lg:h-24 transition-all duration-500" style="top: 0;">
<a href="/" class="group flex items-center gap-2.5 hover:scale-105 transition-transform duration-500 ease-in-out">
<div class="w-10 h-10 border-2 border-white/30 flex items-center justify-center group-hover:border-accent transition-colors duration-300">
<span class="material-symbols-outlined text-accent text-lg" style="font-variation-settings: 'FILL' 1;">restaurant</span>
</div>
<span class="text-lg lg:text-xl font-serif font-bold text-white tracking-[0.1em] drop-shadow-[0_0_12px_rgba(232,168,56,0.15)]" data-kv="business_name" style="font-variant-ligatures: discretionary-ligatures;">Site 2 Lokantası</span>
</a>
<div class="hidden lg:flex items-center gap-8">
<a class="nav-link text-white/70 hover:text-accent transition-colors duration-300 text-xs font-medium tracking-[0.15em] uppercase pb-1" href="<?= $lp ?>menu">Menu</a>
<a class="nav-link text-white/70 hover:text-accent transition-colors duration-300 text-xs font-medium tracking-[0.15em] uppercase pb-1" href="<?= $lp ?>hakkimizda">Hakkimizda</a>
<a class="nav-link text-white/70 hover:text-accent transition-colors duration-300 text-xs font-medium tracking-[0.15em] uppercase pb-1" href="<?= $lp ?>galeri">Galeri</a>
<a class="nav-link text-white/70 hover:text-accent transition-colors duration-300 text-xs font-medium tracking-[0.15em] uppercase pb-1" href="<?= $lp ?>yorumlar">Yorumlar</a>
<a class="nav-link text-white/70 hover:text-accent transition-colors duration-300 text-xs font-medium tracking-[0.15em] uppercase pb-1" href="<?= $lp ?>blog">Blog</a>
<a class="nav-link text-white/70 hover:text-accent transition-colors duration-300 text-xs font-medium tracking-[0.15em] uppercase pb-1" href="<?= $lp ?>reservation">Iletisim</a>
</div>
<div class="flex items-center gap-4">
<a class="hidden lg:inline-flex bg-accent text-on-primary-fixed font-bold py-3 px-8 text-xs uppercase tracking-[0.15em] hover:bg-accent-dim transition-all duration-300" href="<?= $lp ?>reservation">
            Rezervasyon
        </a>
            <!-- Hamburger buton + menü main.js tarafından oluşturulur -->
</div>
</nav>