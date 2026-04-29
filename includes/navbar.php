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
    .nav-link { position: relative; }
    .nav-link { color: #1b1c1a !important; }
    .nav-link.active { color: #b58c67 !important; }
    .nav-link::after { content: ''; position: absolute; bottom: -4px; left: 50%; width: 0; height: 1px; background: #b58c67; transition: all 0.3s ease; transform: translateX(-50%); }
    .nav-link:hover::after, .nav-link.active::after { width: 100%; }
    .nav-link:hover, .nav-scrolled .nav-link.active { color: #B71C1C !important; }
    .nav-scrolled { background: rgba(255, 245, 245, 0.88) !important; backdrop-filter: blur(20px) !important; -webkit-backdrop-filter: blur(20px) !important; border-bottom: 1px solid rgba(183, 28, 28, 0.1) !important; box-shadow: 0 1px 20px rgba(183, 28, 28, 0.06) !important; }
    .nav-scrolled .nav-link { color: #1b1c1a !important; }
    .nav-scrolled .nav-link:hover, .nav-scrolled .nav-link.active { color: #B71C1C !important; }
    #mobileMenu { max-height: 0; opacity: 0; overflow: hidden; transition: max-height 0.4s ease, opacity 0.3s ease, padding 0.3s ease; padding-top: 0; padding-bottom: 0; }
    #mobileMenu.open { max-height: calc(100vh - 120px); opacity: 1; padding-top: 0.5rem; padding-bottom: 1.5rem; overflow-y: auto; }
    #scrollTopBtn { opacity: 0; pointer-events: none; transition: all 0.5s ease; }
    #scrollTopBtn.visible { opacity: 1; pointer-events: auto; }
</style>
<div id="topBar" class="hidden lg:flex fixed top-0 w-full z-[60] h-[38px] justify-between items-center px-12 border-b border-white/5 text-[0.65rem] tracking-[0.18em] uppercase text-on-surface-variant/70 bg-surface-dim/80 backdrop-blur-sm">
    <div class="flex items-center gap-6">
        <a href="tel:" data-kv-href="phone_raw" data-kv-href-prefix="tel:" class="flex items-center gap-1.5 hover:text-primary transition-colors"><span class="material-symbols-outlined text-xs">call</span> <span data-kv="phone">Bilgi için arayın</span></a>
        <a href="<?= $lp ?>reservation" class="flex items-center gap-1.5 hover:text-primary transition-colors"><span class="material-symbols-outlined text-xs">schedule</span> <span data-kv="working_hours_short">Her gün 11:30 - 23:00</span></a>
    </div>
    <div id="kvTopBarSocial" class="flex items-center gap-6">
        
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════ -->
<!-- NAVBAR                                                  -->
<!-- ═══════════════════════════════════════════════════════ -->
<nav id="mainNav" role="navigation" class="glass-nav fixed top-0 lg:top-[38px] w-full z-50 flex flex-wrap justify-between items-center px-6 sm:px-8 lg:px-12 py-5 lg:py-6 max-w-full">
    <a href="<?= $lp ?>hero" class="group flex items-center gap-3">
        <span class="text-script text-3xl text-primary group-hover:scale-105 transition-transform duration-300" data-kv="business_name">Site 2 Lokantası</span>
    </a>
    <div class="hidden lg:flex space-x-10 items-center">
        <a class="nav-link text-sm tracking-[0.15em] uppercase font-light text-[#f5f0eb]/80 hover:text-[#b58c67] transition-colors duration-300" href="<?= $lp ?>hero">Ana Sayfa</a>
        <a class="nav-link text-sm tracking-[0.15em] uppercase font-light text-[#f5f0eb]/80 hover:text-[#b58c67] transition-colors duration-300" href="<?= $lp ?>menu">Menü</a>
        <a class="nav-link text-sm tracking-[0.15em] uppercase font-light text-[#f5f0eb]/80 hover:text-[#b58c67] transition-colors duration-300" href="<?= $lp ?>chef">Şefimiz</a>
        <a class="nav-link text-sm tracking-[0.15em] uppercase font-light text-[#f5f0eb]/80 hover:text-[#b58c67] transition-colors duration-300" href="<?= $lp ?>gallery">Galeri</a>
        <a class="nav-link text-sm tracking-[0.15em] uppercase font-light text-[#f5f0eb]/80 hover:text-[#b58c67] transition-colors duration-300" href="<?= $lp ?>testimonials">Yorumlar</a>
        <a class="nav-link text-sm tracking-[0.15em] uppercase font-light text-[#f5f0eb]/80 hover:text-[#b58c67] transition-colors duration-300" href="<?= $lp ?>blog">Blog</a>
        <a class="nav-link text-sm tracking-[0.15em] uppercase font-light text-[#f5f0eb]/80 hover:text-[#b58c67] transition-colors duration-300" href="<?= $lp ?>reservation">İletişim</a>
    </div>
    <div class="flex items-center space-x-4 lg:space-x-6">
        <a class="btn-outline text-sm tracking-[0.12em] uppercase hidden sm:inline-block py-3 px-6" href="<?= $lp ?>reservation">Rezervasyon</a>
            <!-- Hamburger buton + menü main.js tarafından oluşturulur -->
    </div>
    <!-- Mobile Menu (inline) -->
</nav>

<!-- ═══════════════════════════════════════════════════════ -->
<!-- HERO SLIDER                                             -->
<!-- ═══════════════════════════════════════════════════════ -->