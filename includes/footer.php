<?php // LeadFlow — Footer Include (otomatik üretildi) ?>
<footer role="contentinfo" class="w-full py-16 px-4 sm:px-6 lg:px-8 bg-surface-dim border-t border-primary/10">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12 max-w-6xl mx-auto">
        <div>
            <span class="text-script text-2xl text-primary block mb-4" data-kv="business_name">Site 2 Lokantası</span>
            <p class="text-white/40 text-sm leading-relaxed mb-4 font-light">Site 2 Lokantası, geleneksel Türk lezzetlerini modern bir anlayışla sunarak unutulmaz bir yemek deneyimi vaat ediyor. Misafirlerimizi ağırlamaktan mutluluk duyarız.</p>
        </div>
        <div>
            <h4 class="text-primary text-xs uppercase tracking-[0.2em] font-medium mb-6">Hızlı Erişim</h4>
            <ul class="space-y-3 text-white/50 text-sm font-light">
                <li><a href="/#menu" class="hover:text-primary transition-colors">Menü</a></li>
                <li><a href="/#specials" class="hover:text-primary transition-colors">Günün Menüsü</a></li>
                <li><a href="/#chef" class="hover:text-primary transition-colors">Şefimiz</a></li>
                <li><a href="/#gallery" class="hover:text-primary transition-colors">Galeri</a></li>
                <li><a href="/#events" class="hover:text-primary transition-colors">Etkinlikler</a></li>
                <li><a href="/blog/" class="hover:text-primary transition-colors">Blog</a></li>
                <li><a href="/#reservation" class="hover:text-primary transition-colors">İletişim</a></li>
            </ul>
        </div>
        <div>
            <h4 class="text-primary text-xs uppercase tracking-[0.2em] font-medium mb-6">İletişim</h4>
            <ul class="space-y-3 text-white/50 text-sm font-light">
                <li class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-sm">call</span> <a href="tel:">Bilgi için arayın</a></li>
                <li class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-sm">schedule</span> Her gün 11:30 - 23:00</li>
                <li class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-sm">mail</span> <span data-kv="email"></span></li>
                <li class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-sm">location_on</span> <span>Ankara, Türkiye</span></li>
            </ul>
            <div id="kvSocialLinks" class="flex gap-4 mt-8">
                
            </div>
        </div>
        <div>
            <h4 class="text-primary text-xs uppercase tracking-[0.2em] font-medium mb-6">Bültenimize Katılın</h4>
            <p class="text-white/40 text-sm mb-5 font-light">Kampanya ve etkinliklerden haberdar olun.</p>
            <form class="space-y-3" onsubmit="event.preventDefault();">
                <input type="email" placeholder="E-posta adresiniz" class="w-full bg-transparent border border-white/10 focus:border-primary focus:ring-0 text-on-surface py-2.5 px-4 text-sm placeholder:text-white/25 font-light rounded"/>
                <button type="submit" class="btn-primary w-full text-xs uppercase tracking-[0.15em] py-3">Abone Ol</button>
            </form>
        </div>
    </div>
    <!-- Hizmet Bölgeleri — SEO Internal Links -->
    <div class="max-w-7xl mx-auto mt-12 pt-8 border-t border-white/10">
        <h3 class="text-xs uppercase tracking-widest text-[#FFB300] mb-4">Hizmet Bölgelerimiz</h3>
        <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-white/60">
            {{__SEO_LINKS_DEFERRED__}}
        </div>
    </div>
    <div class="max-w-7xl mx-auto mt-8 pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4 text-[10px] text-white/25 uppercase tracking-widest">
        <span>&copy; 2026 Site 2 Lokantası &middot; Designed with Precision</span>
        <div class="flex gap-6">
            <a class="hover:text-primary transition-colors" href="/gizlilik-politikasi">Gizlilik Politikası</a>
            <a class="hover:text-primary transition-colors" href="/kvkk">KVKK Aydınlatma</a>
            <a class="hover:text-primary transition-colors" href="/kullanim-sartlari">Kullanım Şartları</a>
        </div>
    </div>
</footer>