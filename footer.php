<?php
/**
 * 🧱 PREMIUM GLOBAL FOOTER TEMPLATE
 * This file closes the site content and contains the multi-layered elite footer.
 * It features a prominent newsletter CTA, deep-navigation links, and social integration.
 */

if (!defined('ABSPATH')) {
    exit; // 🔒 Security: Prevent direct file access
}
?>


<!-- 🏛️ ELITE FOOTER EXPERIENCE -->
<footer class="relative mt-32 border-t border-arctic-100 bg-white dark:border-deep-slate-800 dark:bg-deep-slate-950 transition-colors duration-500 overflow-hidden shadow-[inset_0_2px_4px_rgba(0,0,0,0.02)]">
    
    <!-- 🌊 Atmospheric Background Glows -->
    <div class="absolute -top-24 -left-24 w-96 h-96 bg-azure-cobalt-500/[0.03] blur-[120px] rounded-full pointer-events-none"></div>
    <div class="absolute -bottom-24 -right-24 w-[32rem] h-[32rem] bg-azure-cobalt-500/[0.03] blur-[150px] rounded-full pointer-events-none"></div>

    <!-- 📧 LAYER 1: PREMIUM NEWSLETTER CTA -->
    <div class="border-b border-arctic-100 dark:border-deep-slate-900 transition-colors">
        <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
            <div class="relative rounded-[3.5rem] bg-deep-slate-950 p-10 sm:p-20 overflow-hidden group">
                <!-- Inner glow for the newsletter card -->
                <div class="absolute inset-0 bg-gradient-to-br from-azure-cobalt-600/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-1000"></div>
                <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                
                <div class="relative z-10 grid lg:grid-cols-2 gap-12 items-center">
                    <div class="space-y-6">
                        <span class="text-[10px] font-black uppercase tracking-[0.4em] text-azure-cobalt-400">Join the Elite</span>
                        <h2 class="font-display text-[clamp(2.5rem,6vw,4rem)] font-black text-white tracking-tighter italic leading-none">
                            INSIDE THE<br/><span class="text-azure-cobalt-400">INNER CIRCLE</span>
                        </h2>
                        <p class="text-lg text-white/60 font-light leading-relaxed max-w-md italic">
                            <?php esc_html_e('Be the first to receive exclusive match insights, pre-release merch drops, and behind-the-scenes content.', 'nico-paz-theme'); ?>
                        </p>
                    </div>
                    

                    <div class="relative">
                        <form class="newsletter-container flex flex-col sm:flex-row gap-4 p-2 rounded-[2rem] bg-white/5 border border-white/10 backdrop-blur-sm transition-all focus-within:border-azure-cobalt-500/50">
                            <input 
                                type="email" 
                                placeholder="Enter your email" 
                                required
                                class="flex-1 px-8 py-5 bg-transparent text-white text-sm focus:outline-none placeholder-white/30 font-medium"
                            >
                            <button type="submit" class="px-10 py-5 bg-azure-cobalt-500 text-white font-black text-[11px] uppercase tracking-widest rounded-2xl hover:bg-azure-cobalt-600 transition-all hover:scale-[1.02] active:scale-95 shadow-xl shadow-azure-cobalt-500/20">
                                <?php esc_html_e('Subscribe Now', 'nico-paz-theme'); ?>
                            </button>
                        </form>
                        <p class="mt-4 text-[10px] text-white/30 uppercase tracking-widest px-4">
                            <?php esc_html_e('No spam. Just pure football excellence.', 'nico-paz-theme'); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 🗺️ LAYER 2: DEEP NAVIGATION & BRANDING -->
    <div class="mx-auto max-w-7xl px-4 py-24 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-20">
            
            <!-- 🖋️ Brand Identity Column -->
            <div class="lg:col-span-5 space-y-10">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-4 group">
                    <div class="relative h-14 w-14 overflow-hidden rounded-full border-2 border-azure-cobalt-500 shadow-2xl transition-transform duration-500 group-hover:rotate-[360deg] group-hover:scale-110">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/resources/images/profile.jpg'); ?>" alt="Nico Paz" class="h-full w-full object-cover">
                    </div>
                    <div class="flex flex-col">
                        <span class="text-2xl font-black font-display tracking-tighter text-deep-slate-950 dark:text-white uppercase italic group-hover:text-azure-cobalt-500 transition-colors leading-none">
                            <?php bloginfo('name'); ?>
                        </span>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.3em] mt-1">Official Portal</span>
                    </div>
                </a>
                
                <p class="text-gray-500 dark:text-gray-400 leading-relaxed font-light max-w-sm italic text-lg">
                    <?php esc_html_e('From the volcanic heart of Tenerife to the legendary halls of Madrid, Nico Paz represents the next evolution of midfield artistry.', 'nico-paz-theme'); ?>
                </p>

                <!-- 🔗 Premium Social Integration -->
                <div class="flex gap-4 pt-4">
                    <?php 
                    $social_links = [
                        [
                            'name' => 'Instagram', 
                            'url'  => 'https://www.instagram.com/nicopaz10/', 
                            'svg'  => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>'
                        ],
                        [
                            'name' => 'X', 
                            'url'  => 'https://x.com/nicopaz10', 
                            'svg'  => '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>'
                        ],
                        [
                            'name' => 'TikTok', 
                            'url'  => 'https://www.tiktok.com/@nicopaz10', 
                            'svg'  => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.9-.32-1.9-.23-2.71.28-.94.62-1.53 1.63-1.59 2.75-.04 1.05.41 2.1 1.2 2.78.85.74 2.01.91 3.03.7 1.21-.31 2.15-1.35 2.39-2.54.05-.2.08-.41.09-.62-.03-3.27-.01-6.55-.02-9.83z"/></svg>'
                        ],
                        [
                            'name' => 'Transfermarkt', 
                            'url'  => 'https://www.transfermarkt.com/nico-paz/profil/spieler/903270', 
                            'svg'  => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M2 3h20v18H2V3zm18 16V5H4v14h16zM6 7h12v2H6V7zm0 4h12v2H6v-2zm0 4h12v2H6v-2z"/></svg>'
                        ],
                    ];
                    foreach($social_links as $sl): ?>
                        <a href="<?php echo esc_url($sl['url']); ?>" target="_blank" rel="noopener noreferrer" class="w-12 h-12 rounded-2xl bg-gray-50 dark:bg-deep-slate-900 border border-gray-100 dark:border-deep-slate-800 flex items-center justify-center text-deep-slate-950 dark:text-white hover:bg-azure-cobalt-500 hover:border-azure-cobalt-500 hover:text-white transition-all hover:-translate-y-1 shadow-sm hover:shadow-xl hover:shadow-azure-cobalt-500/20" title="<?php echo esc_attr($sl['name']); ?>">
                            <?php echo $sl['svg']; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 🗺️ Navigation Column -->
            <div class="lg:col-span-3 space-y-10">
                <h4 class="text-xs font-black uppercase tracking-[0.4em] text-azure-cobalt-500"><?php esc_html_e('Explore', 'nico-paz-theme'); ?></h4>
                <nav>
                    <?php
                    if (has_nav_menu('footer')) {
                        wp_nav_menu([
                            'theme_location' => 'footer',
                            'container'      => false,
                            'menu_class'     => 'flex flex-col gap-5 text-sm font-bold text-gray-500 dark:text-gray-400',
                            'fallback_cb'    => false,
                            'add_li_class'   => 'hover:text-azure-cobalt-500 dark:hover:text-white transition-all hover:translate-x-2'
                        ]);
                    } else {
                        // 🛠️ FALLBACK EXPLORE LINKS
                        echo '<ul class="flex flex-col gap-5 text-sm font-bold text-gray-500 dark:text-gray-400">';
                        echo '<li><a href="'.home_url('/').'" class="hover:text-azure-cobalt-500 transition-all hover:translate-x-2">Home Archive</a></li>';
                        echo '<li><a href="'.home_url('/shop').'" class="hover:text-azure-cobalt-500 transition-all hover:translate-x-2">Official Store</a></li>';
                        echo '<li><a href="'.home_url('/live-match').'" class="hover:text-azure-cobalt-500 transition-all hover:translate-x-2">Live Center</a></li>';
                        echo '<li><a href="'.home_url('/contact').'" class="hover:text-azure-cobalt-500 transition-all hover:translate-x-2">Fan Support</a></li>';
                        echo '</ul>';
                    }
                    ?>
                </nav>
            </div>

            <!-- 📍 Global Offices / Rep -->
            <div class="lg:col-span-4 space-y-10">
                <h4 class="text-xs font-black uppercase tracking-[0.4em] text-azure-cobalt-500"><?php esc_html_e('Representation', 'nico-paz-theme'); ?></h4>
                <div class="space-y-8">
                    <div class="flex gap-6 group">
                        <div class="w-10 h-10 rounded-xl bg-azure-cobalt-500/10 flex flex-shrink-0 items-center justify-center text-azure-cobalt-500 font-bold italic">C</div>
                        <div>
                            <p class="font-bold text-deep-slate-950 dark:text-white transition-colors text-sm uppercase tracking-widest">Como, Italy</p>
                            <p class="text-xs text-gray-500 mt-1"><?php esc_html_e('Como 1907 Training Centre', 'nico-paz-theme'); ?></p>
                        </div>
                    </div>
                    <div class="flex gap-6 group">
                        <div class="w-10 h-10 rounded-xl bg-azure-cobalt-500/10 flex flex-shrink-0 items-center justify-center text-azure-cobalt-500 font-bold italic">M</div>
                        <div>
                            <p class="font-bold text-deep-slate-950 dark:text-white transition-colors text-sm uppercase tracking-widest">Madrid, Spain</p>
                            <p class="text-xs text-gray-500 mt-1"><?php esc_html_e('Represented by the Nico Paz Media Team', 'nico-paz-theme'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- 🏁 LAYER 3: LEGAL & UTILITY -->
        <div class="mt-32 pt-10 border-t border-arctic-100 dark:border-deep-slate-900 flex flex-col lg:flex-row justify-between items-center gap-10">
            <div class="flex flex-col items-center lg:items-start gap-2">
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em]">
                    &copy; <?php echo esc_html(gmdate('Y')); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('All Rights Reserved.', 'nico-paz-theme'); ?>
                </p>
                <p class="text-[10px] font-bold text-azure-cobalt-500 uppercase tracking-widest">
                    <?php esc_html_e('Designed for Excellence.', 'nico-paz-theme'); ?>
                </p>
            </div>
            
            <div class="flex flex-wrap justify-center gap-x-12 gap-y-4 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">
                <a href="<?php echo home_url('/privacy-policy'); ?>" class="hover:text-azure-cobalt-500 transition-colors"><?php esc_html_e('Privacy', 'nico-paz-theme'); ?></a>
                <a href="<?php echo home_url('/legal-notice'); ?>" class="hover:text-azure-cobalt-500 transition-colors"><?php esc_html_e('Legal Notice', 'nico-paz-theme'); ?></a>
                <a href="#" class="hover:text-azure-cobalt-500 transition-colors"><?php esc_html_e('Press Assets', 'nico-paz-theme'); ?></a>
                <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="group flex items-center gap-2 hover:text-azure-cobalt-500 transition-colors">
                    <span><?php esc_html_e('Back to Top', 'nico-paz-theme'); ?></span>
                    <span class="w-6 h-6 rounded-full border border-gray-200 dark:border-deep-slate-800 flex items-center justify-center group-hover:border-azure-cobalt-500 transition-colors">↑</span>
                </button>
            </div>
        </div>
    </div>
<script>
/**
 * 🧲 MAGNETIC FLOW ENGINE v1.1
 * Includes Global Scroll Indicators & Mouse Tracking
 */
document.addEventListener('DOMContentLoaded', () => {
    const sections = document.querySelectorAll('section');
    
    sections.forEach(section => {
        // 🛠️ Ensure section can hold absolute elements
        const computedStyle = window.getComputedStyle(section);
        if (computedStyle.position === 'static') {
            section.style.position = 'relative';
        }

        // 🖱️ Inject Clickable Scroll Indicator
        if (!section.querySelector('.global-scroll-indicator') && !section.classList.contains('no-indicator')) {
            const nextSection = section.nextElementSibling;
            const targetId = (nextSection && nextSection.tagName === 'SECTION') ? '#' + nextSection.id : '#footer';
            
            const indicator = document.createElement('a');
            indicator.href = targetId;
            indicator.className = 'global-scroll-indicator absolute bottom-12 right-12 flex flex-col items-center gap-3 opacity-30 hover:opacity-100 transition-all z-20 hidden lg:flex cursor-pointer group';
            indicator.onclick = (e) => {
                if (targetId.startsWith('#')) {
                    e.preventDefault();
                    const el = document.querySelector(targetId);
                    if (el) el.scrollIntoView({ behavior: 'smooth' });
                }
            };
            indicator.innerHTML = `
                <span class="text-[7px] font-black uppercase tracking-[0.5em] dark:text-white text-deep-slate-950 [writing-mode:vertical-lr] mb-2 opacity-50 group-hover:text-azure-cobalt-500 transition-colors">Next_Section</span>
                <div class="w-[1px] h-14 bg-gray-200 dark:bg-white/10 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-full bg-azure-cobalt-500 origin-top animate-scroll-liquid"></div>
                </div>
            `;
            section.appendChild(indicator);
        }

        // 📽️ Reveal Animation Engine
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        section.querySelectorAll('.reveal-up, .reveal-left, .reveal-right').forEach(el => observer.observe(el));

        // 🧲 Mouse Tracking
        section.addEventListener('mousemove', (e) => {
            const rect = section.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;

            const interactives = section.querySelectorAll('.animate-mouse');
            interactives.forEach(el => {
                const strength = el.getAttribute('data-strength') || 25;
                el.style.transform = `translate3d(${x * strength}px, ${y * strength}px, 0)`;
            });

            const spotlight = section.querySelector('.section-spotlight');
            if (spotlight) {
                spotlight.style.transform = `translate3d(${e.clientX - rect.left}px, ${e.clientY - rect.top}px, 0) translate3d(-50%, -50%, 0)`;
                spotlight.style.opacity = '1';
            }
        });

        section.addEventListener('mouseleave', () => {
            const interactives = section.querySelectorAll('.animate-mouse');
            interactives.forEach(el => {
                el.style.transition = 'transform 0.6s cubic-bezier(0.23, 1, 0.32, 1)';
                el.style.transform = `translate3d(0, 0, 0)`;
                setTimeout(() => { el.style.transition = ''; }, 600);
            });
            const spotlight = section.querySelector('.section-spotlight');
            if (spotlight) spotlight.style.opacity = '0';
        });
    });
});
</script>

<style>
@keyframes scroll-liquid {
    0% { transform: scaleY(0); transform-origin: top; }
    50% { transform: scaleY(1); transform-origin: top; }
    51% { transform: scaleY(1); transform-origin: bottom; }
    100% { transform: scaleY(0); transform-origin: bottom; }
}
.animate-scroll-liquid { animation: scroll-liquid 2s cubic-bezier(0.76, 0, 0.24, 1) infinite; }
</style>

<!-- 🔌 Required WordPress hook -->
<?php wp_footer(); ?>

</body>
</html>
