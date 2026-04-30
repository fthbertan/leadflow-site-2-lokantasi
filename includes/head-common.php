<?php // LeadFlow — Ortak Head Bileşenleri (otomatik üretildi) ?>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0, viewport-fit=cover" name="viewport"/>
<meta name="theme-color" content="#BF360C"/>
<link rel="manifest" href="/manifest.json"/>
<link rel="stylesheet" href="/css/style.css"/>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              "primary": "#1B1B1B",
              "primary-light": "#333333",
              "primary-container": "#333333",
              "accent": "#E8A838",
              "accent-dim": "#D4962F",
              "dark": "#0A0A0A",
              "surface": "#FAFAF8",
              "surface-dim": "#F0F0EC",
              "surface-container": "#F5F5F0",
              "surface-container-low": "#F8F8F5",
              "surface-container-high": "#EDEDEA",
              "surface-container-highest": "#E5E5E2",
              "surface-container-lowest": "#FFFFFF",
              "on-surface": "#0A0A0A",
              "on-surface-variant": "#666666",
              "on-primary": "#FFFFFF",
              "on-primary-fixed": "#0A0A0A",
              "outline": "#CCCCCC",
              "outline-variant": "#E0E0E0",
              "secondary": "#999999",
              "error": "#DC2626",
            },
            fontFamily: {
              "serif": ["DM Serif Display", "serif"],
              "headline": ["DM Serif Display", "serif"],
              "body": ["DM Sans", "sans-serif"],
              "sans": ["DM Sans", "sans-serif"],
              "label": ["DM Sans", "sans-serif"],
            },
            borderRadius: {"DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem"},
          },
        },
      }
    </script>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
<style>
        body { font-family: 'DM Sans', sans-serif; }
    .font-serif { font-family: 'DM Serif Display', serif; }
</style>
<style>
:root {
  --lf-primary: #BF360C;
  --lf-primary-rgb: 191, 54, 12;
  --lf-primary-light: #D84315;
  --lf-primary-light-rgb: 216, 67, 21;
  --lf-accent: #FFB300;
  --lf-accent-rgb: 255, 179, 0;
  --lf-accent-dim: #FFA000;
  --lf-accent-dim-rgb: 255, 160, 0;
  --lf-accent-dark: #C68400;
  --lf-accent-dark-rgb: 198, 132, 0;
  --lf-dark: #4E1A0A;
  --lf-dark-rgb: 78, 26, 10;
  --lf-surface: #FFF3E0;
  --lf-surface-rgb: 255, 243, 224;
  --lf-text: #1a1a2e;
  --lf-text-muted: #4e4e4e;
  --lf-text-light: #666666;
  --lf-bg-section: #f5f5f7;
}
/* Ortak stiller */
:focus-visible{outline:2px solid var(--lf-accent);outline-offset:2px}
::-webkit-scrollbar{width:6px}
::-webkit-scrollbar-track{background:var(--lf-surface)}
::-webkit-scrollbar-thumb{background:var(--lf-primary);border-radius:3px}
@keyframes shimmer{0%{background-position:-200% 0}100%{background-position:200% 0}}
.btn-shimmer{background:linear-gradient(110deg,var(--lf-accent-dim) 0%,var(--lf-accent) 25%,var(--lf-accent) 50%,var(--lf-accent) 75%,var(--lf-accent-dim) 100%);background-size:200% 100%;animation:shimmer 4s linear infinite}
.btn-cta{background:linear-gradient(110deg,var(--lf-accent-dark) 0%,var(--lf-accent) 25%,var(--lf-accent-dim) 50%,var(--lf-accent) 75%,var(--lf-accent-dark) 100%);background-size:200% 100%;animation:shimmer 4s linear infinite}
.btn-cta:hover{filter:brightness(1.1);transform:scale(1.05)}
/* Mobil menü — GPU-hızlandırmalı animasyon (transform+opacity) */
#mobileMenu{position:absolute;left:0;right:0;top:100%;opacity:0;transform:translateY(-8px);pointer-events:none;max-height:0;overflow:hidden;transition:opacity .25s ease,transform .25s ease,max-height .3s ease;z-index:50;will-change:opacity,transform}
#mobileMenu.open{opacity:1;transform:translateY(0);pointer-events:auto;max-height:85vh;overflow-y:auto}
#mobileMenu .nav-link{opacity:0;transform:translateY(-8px);transition:opacity .25s ease,transform .25s ease,color .2s ease}
#mobileMenu.open .nav-link{opacity:1;transform:translateY(0)}
#mobileMenu.open .nav-link:nth-child(1){transition-delay:.05s}
#mobileMenu.open .nav-link:nth-child(2){transition-delay:.1s}
#mobileMenu.open .nav-link:nth-child(3){transition-delay:.15s}
#mobileMenu.open .nav-link:nth-child(4){transition-delay:.2s}
#mobileMenu.open .nav-link:nth-child(5){transition-delay:.25s}
#mobileMenu.open .nav-link:nth-child(6){transition-delay:.3s}
#mobileMenu.open .nav-link:nth-child(7){transition-delay:.35s}
#mobileMenu.open .nav-link:nth-child(8){transition-delay:.4s}
#mobileMenuBtn .menu-icon{display:block;transition:opacity .2s ease,transform .3s ease}
#mobileMenuBtn .close-icon{display:none;transition:opacity .2s ease,transform .3s ease}
#mobileMenuBtn.active .menu-icon{display:none}
#mobileMenuBtn.active .close-icon{display:block;animation:spinIn .3s ease}
@keyframes spinIn{from{transform:rotate(-90deg) scale(.5);opacity:0}to{transform:rotate(0) scale(1);opacity:1}}
#callButton{bottom:calc(8.5rem + env(safe-area-inset-bottom, 0px))!important}
#waButton{bottom:calc(5rem + env(safe-area-inset-bottom, 0px))!important}
#instagramButton{bottom:calc(1.5rem + env(safe-area-inset-bottom, 0px))!important}
/* ScrollTop ok */
#scrollTopBtn{position:fixed;left:1.5rem;bottom:calc(1.5rem + env(safe-area-inset-bottom, 0px))!important;z-index:100;opacity:0;pointer-events:none;filter:drop-shadow(0 2px 8px rgba(var(--lf-accent-rgb),0.35));transition:opacity .5s,filter .3s,transform .3s;background:none;border:none;cursor:pointer}
#scrollTopBtn.visible{opacity:1!important;pointer-events:auto!important}
#scrollTopBtn:hover{filter:drop-shadow(0 0 14px rgba(var(--lf-accent-rgb),0.6));transform:scale(1.1)}
@media(min-width:768px){#callButton{bottom:calc(8rem + env(safe-area-inset-bottom, 0px))!important}#waButton{bottom:calc(5rem + env(safe-area-inset-bottom, 0px))!important}#instagramButton{bottom:calc(2rem + env(safe-area-inset-bottom, 0px))!important}#scrollTopBtn{left:2rem;bottom:calc(2rem + env(safe-area-inset-bottom, 0px))!important}}
/* Sticky rezervasyon butonu (mobil) */
#stickyReservation{position:fixed;bottom:1.25rem;left:50%;z-index:90;transform:translateX(-50%) translateY(120px);transition:all .3s ease-out;padding-bottom:env(safe-area-inset-bottom, 0px)}
@media(min-width:1024px){#stickyReservation{display:none!important}}
@keyframes waBounce{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}
.wa-bounce{animation:waBounce 2s ease-in-out infinite}
.wa-bounce:hover{animation:none}
</style>
