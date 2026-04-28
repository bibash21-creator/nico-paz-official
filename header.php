<?php
// Security guard: prevents direct access to this file.
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly for security.
}
?>
<!DOCTYPE html>
<!-- Output the HTML tag with the language attributes set in WordPress admin -->
<html <?php language_attributes(); ?>>
<head>
    <!-- Set the character set (usually UTF-8) -->
    <meta charset="<?php bloginfo('charset'); ?>">
    <!-- Ensure responsive behavior on mobile devices -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Load Google Fonts: Syne (Edgy/Modern) and Cormorant Garamond (Classical/Elegant) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Syne:wght@400..800&display=swap" rel="stylesheet">
    
    <!-- Required wp_head() hook for plugins and theme to output scripts/styles -->
    <?php wp_head(); ?>

    <!-- Inline script to prevent theme "flash" (FOUC) by checking preference immediately -->
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<!-- 👤 Body tag: Base theme classes for light/dark mode with smooth transitions -->
<body <?php body_class('bg-white text-deep-slate-950 dark:bg-deep-slate-950 dark:text-gray-100 antialiased min-h-screen transition-colors duration-500'); ?>>
<?php wp_body_open(); ?> <!-- 🔌 WP hook after body start -->





<!-- 🏛️ VERTICAL COMMAND POD: Transparent Top then Minimal Vertical Nav -->
<header id="dynamic-header" class="fixed top-0 left-0 w-full z-50 transition-all duration-700 ease-[cubic-bezier(0.23,1,0.32,1)]">
    <div id="nav-container" class="mx-auto w-full transition-all duration-700">
        <!-- The Actual Navbar Content -->
        <div id="nav-content" class="relative flex items-center justify-between gap-4 lg:gap-8 px-6 py-4 lg:px-8 lg:py-8 bg-transparent transition-all duration-500">
            
            <!-- 🎨 BRAND LOGO -->
            <div class="flex items-center gap-4 shrink-0">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-2 lg:gap-4 group/logo">
                    <div class="relative h-10 w-10 lg:h-14 lg:w-14 overflow-hidden rounded-full border-2 border-white/40 shadow-2xl transition-transform duration-300">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/resources/images/profile.jpg'); ?>" alt="Nico Paz" class="h-full w-full object-cover">
                    </div>
                    <div id="brand-text" class="flex flex-col">
                        <span class="text-sm lg:text-lg font-black font-display tracking-widest text-white uppercase italic leading-none">
                            NICO <span class="text-azure-cobalt-400 px-1">PAZ</span>
                        </span>
                        <span class="text-[8px] lg:text-[10px] font-bold text-white/60 uppercase tracking-[0.4em] mt-1"><?php esc_html_e( 'Official Midfield Maestro', 'nico-paz-theme' ); ?></span>
                    </div>
                </a>
            </div>

            <!-- 📱 MOBILE MENU TOGGLE -->
            <button id="primary-menu-toggle" class="relative z-[70] lg:hidden flex items-center gap-2 px-4 py-2 bg-white/5 backdrop-blur-md border border-white/10 rounded-full text-white transition-all active:scale-95" aria-expanded="false" aria-controls="primary-navigation">
                <span class="text-[10px] font-black uppercase tracking-widest"><?php esc_html_e( 'Menu', 'nico-paz-theme' ); ?></span>
                <div class="relative w-5 h-5 overflow-hidden">
                    <svg id="icon-menu-open" class="absolute inset-0 w-full h-full transition-all duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8h16M4 16h16" /></svg>
                    <svg id="icon-menu-close" class="absolute inset-0 w-full h-full opacity-0 translate-y-4 transition-all duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </div>
            </button>

            <!-- 🌒 OVERLAY -->
            <div id="menu-overlay" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[60] hidden opacity-0 transition-opacity duration-500" aria-hidden="true"></div>

            <nav id="primary-navigation" class="flex flex-col lg:flex-row items-center gap-4 lg:gap-8 transition-transform duration-500 max-lg:fixed max-lg:top-0 max-lg:right-0 max-lg:h-[100svh] max-lg:w-[85vw] sm:max-lg:w-80 max-lg:bg-deep-slate-950/95 max-lg:backdrop-blur-2xl max-lg:pt-28 max-lg:p-10 max-lg:border-l max-lg:border-white/10 max-lg:translate-x-full max-lg:z-[65]">
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'nav-menu flex items-center gap-2',
                ]);
                ?>
                <!-- Hardcoded Links for instant access -->
                <a href="<?php echo esc_url( home_url( '/live-match' ) ); ?>" class="px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-[0.2em] border border-white/20 text-white hover:bg-red-600 hover:border-red-600 transition-all hover:scale-105">
                    <?php esc_html_e( 'Live', 'nico-paz-theme' ); ?>
                </a>
                <a href="<?php echo esc_url( home_url( '/shop' ) ); ?>" class="px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-[0.2em] bg-azure-cobalt-500 text-white shadow-lg hover:bg-azure-cobalt-600 transition-all hover:scale-105">
                    <?php esc_html_e( 'Shop', 'nico-paz-theme' ); ?>
                </a>

                <!-- 📱 MOBILE-ONLY ACTIONS (Language / Theme) -->
                <div class="flex lg:hidden items-center gap-4 mt-8 pt-8 border-t border-white/10 w-full justify-center">
                    <div class="flex items-center gap-1 p-1 bg-white/5 backdrop-blur-md border border-white/10 rounded-full animate-mouse" data-strength="5">
                        <a href="?lang=en" class="px-3 py-1.5 rounded-full text-[8px] font-black tracking-widest transition-all <?php echo (get_nico_lang() === 'EN') ? 'bg-white text-deep-slate-950 shadow-sm' : 'text-white/40 hover:text-white'; ?>">EN</a>
                        <a href="?lang=es" class="px-3 py-1.5 rounded-full text-[8px] font-black tracking-widest transition-all <?php echo (get_nico_lang() === 'ES') ? 'bg-white text-deep-slate-950 shadow-sm' : 'text-white/40 hover:text-white'; ?>">ES</a>
                    </div>
                    <button class="theme-toggle-mobile p-3 text-white/80 hover:text-white transition-colors">
                        <svg class="w-5 h-5 dark:hidden" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                        <svg class="w-5 h-5 hidden dark:block" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
            </nav>

            <!-- 🌓 ACTIONS (Desktop Only) -->
            <div class="hidden lg:flex items-center gap-6 shrink-0">
                <!-- Docking Cycle Button -->
                <button id="dock-cycle" class="hidden p-4 bg-white/5 backdrop-blur-md border border-white/10 rounded-full text-white hover:bg-azure-cobalt-500 transition-all shadow-lg" title="Change Dock Position">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4L9 9m5-5h4m0 0v4m0-4l-5 5M4 16v4m0 0h4m-4 0l5-5m10 5v-4m0 4h-4m4 0l-5-5" /></svg>
                </button>

                <div class="flex items-center gap-4">
                    <!-- 🌍 LANGUAGE TOGGLER -->
                    <div class="flex items-center gap-1 p-1 bg-white/5 backdrop-blur-md border border-white/10 rounded-full animate-mouse" data-strength="5">
                        <a href="?lang=en" class="px-3 py-1.5 rounded-full text-[8px] font-black tracking-widest transition-all <?php echo (get_nico_lang() === 'EN') ? 'bg-white text-deep-slate-950 shadow-sm' : 'text-white/40 hover:text-white'; ?>">EN</a>
                        <a href="?lang=es" class="px-3 py-1.5 rounded-full text-[8px] font-black tracking-widest transition-all <?php echo (get_nico_lang() === 'ES') ? 'bg-white text-deep-slate-950 shadow-sm' : 'text-white/40 hover:text-white'; ?>">ES</a>
                    </div>

                    <button id="theme-toggle" class="p-3 text-white/80 hover:text-white transition-colors">
                        <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                        <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
            </div>
        </div>
        <!-- 🌊 ELITE SCROLL PROGRESS BAR -->
        <div id="scroll-progress-container" class="absolute bottom-0 left-0 w-full h-[2px] overflow-hidden pointer-events-none opacity-0 transition-opacity duration-700">
            <div id="scroll-progress-bar" class="h-full w-0 bg-gradient-to-r from-azure-cobalt-600 via-azure-cobalt-400 via-azure-cobalt-500 via-azure-cobalt-300 via-azure-cobalt-400 to-azure-cobalt-600 transition-all duration-100 ease-out shadow-[0_0_15px_rgba(59,130,246,0.8)]"></div>
        </div>
    </div>
</header>

<script>
    const header = document.getElementById('dynamic-header');
    const content = document.getElementById('nav-content');
    const nav = document.getElementById('primary-navigation');
    const menu = nav.querySelector('ul');
    const dockBtn = document.getElementById('dock-cycle');
    const brandText = document.getElementById('brand-text');
    
    let isFloating = false;
    let positions = ['top', 'right', 'bottom', 'left'];
    let currentPosIndex = 0;

    // 🌊 Velocity Tracking for "Flowing" Effect
    let lastScrollY = window.scrollY;
    let scrollVelocity = 0;

    window.addEventListener('scroll', () => {
        // 📊 Calculate Scroll Progress & Velocity
        const currentScrollY = window.scrollY;
        scrollVelocity = Math.abs(currentScrollY - lastScrollY);
        lastScrollY = currentScrollY;

        const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = (winScroll / height) * 100;
        
        const progressBar = document.getElementById('scroll-progress-bar');
        const progressContainer = document.getElementById('scroll-progress-container');

        if (progressBar && progressContainer) {
            progressBar.style.width = scrolled + "%";
            
            // 👁️ Visibility: Only show when scrolled away from origin
            if (winScroll > 10) {
                progressContainer.classList.remove('opacity-0');
                progressContainer.classList.add('opacity-100');
            } else {
                progressContainer.classList.add('opacity-0');
                progressContainer.classList.remove('opacity-100');
            }
            
            // 🏎️ Dynamic Speed & Glow based on Velocity
            const duration = Math.max(0.3, 2.5 - (scrollVelocity / 20));
            const glow = Math.min(25, 10 + (scrollVelocity / 4));
            document.documentElement.style.setProperty('--scroll-flow-duration', duration + 's');
            document.documentElement.style.setProperty('--scroll-glow-intensity', glow + 'px');
        }

        if (window.scrollY > 80 && !isFloating) {
            enterFloatingMode();
        } else if (window.scrollY <= 80 && isFloating) {
            exitFloatingMode();
        }
    });

    function enterFloatingMode() {
        isFloating = true;
        header.classList.remove('top-0', 'left-0', 'w-full');
        header.classList.add('w-auto');
        
        content.classList.remove('px-6', 'lg:px-8', 'py-4', 'lg:py-8');
        content.classList.add('rounded-[4rem]', 'border', 'glass-clear', 'shadow-2xl', 'flex', 'items-center', 'justify-between');
        
        dockBtn.classList.remove('hidden');
        brandText.classList.add('hidden');
        applyPosition(positions[currentPosIndex]);
    }

    function exitFloatingMode() {
        isFloating = false;
        header.style.top = '0';
        header.style.left = '0';
        header.style.bottom = 'auto';
        header.style.right = 'auto';
        header.style.width = '100%';
        header.style.height = 'auto';
        header.style.transform = 'none';
        header.classList.add('top-0', 'left-0', 'w-full');
        header.classList.remove('w-auto');
        
        content.classList.add('px-6', 'lg:px-8', 'py-4', 'lg:py-8');
        content.classList.remove('px-4', 'px-8', 'py-4', 'py-8', 'rounded-[4rem]', 'border', 'glass-clear', 'shadow-2xl', 'flex-row', 'flex-col', 'border-transparent', 'w-full', 'h-full');
        
        // 🔧 FIX: Ensure nav returns to horizontal layout for Live/Shop buttons
        nav.classList.remove('flex-col', 'gap-4');
        nav.classList.add('flex-row', 'gap-8');
        
        menu.classList.remove('flex-row', 'flex-col');
        
        dockBtn.classList.add('hidden');
        brandText.classList.remove('hidden');
    }

    dockBtn.addEventListener('click', () => {
        currentPosIndex = (currentPosIndex + 1) % positions.length;
        applyPosition(positions[currentPosIndex]);
    });

    function applyPosition(pos) {
        // Reset base styles
        header.style.top = 'auto';
        header.style.bottom = 'auto';
        header.style.left = 'auto';
        header.style.right = 'auto';
        header.style.width = 'auto';
        header.style.height = 'auto';
        header.style.transform = 'none';
        
        // Reset dynamic classes
        content.classList.remove('border-transparent', 'flex-row', 'flex-col', 'px-4', 'px-8', 'py-4', 'py-8', 'py-12', 'w-full', 'h-full', 'gap-4', 'gap-6', 'gap-8', 'gap-12');
        nav.classList.remove('flex-row', 'flex-col', 'gap-2', 'gap-4', 'gap-6', 'gap-8');
        menu.classList.remove('flex-row', 'flex-col', 'gap-2', 'gap-4', 'gap-6', 'gap-8', 'items-start', 'items-center');
        
        if (pos === 'top' || pos === 'bottom') {
            // Horizontal Orientation: Stretched wide, horizontal links
            content.classList.add('flex-row', 'px-8', 'py-4', 'w-full', 'gap-8');
            nav.classList.add('flex-row', 'gap-6');
            menu.classList.add('flex-row', 'gap-4', 'items-center');
            
            header.style.left = '40px';
            header.style.right = '40px';
            header.style[pos] = '20px';
        } else {
            // Vertical Orientation: Centered, vertical links (Longer via Stack)
            content.classList.add('flex-col', 'px-6', 'py-8', 'border-transparent', 'gap-6');
            nav.classList.add('flex-col', 'gap-4');
            menu.classList.add('flex-col', 'gap-4', 'items-center');
            
            header.style.top = '50%';
            header.style.transform = 'translateY(-50%)';
            header.style[pos] = '20px';
        }
    }
</script>

<style>
    /* 🌊 Crystal Glass Effects (Dynamic) */
    .glass-clear {
        background: rgba(255, 255, 255, 0.1) !important;
        backdrop-filter: blur(40px) saturate(1.5) !important;
        border-color: rgba(255, 255, 255, 0.2) !important;
    }
    .dark .glass-clear {
        background: rgba(0, 0, 0, 0.2) !important;
        border-color: rgba(255, 255, 255, 0.05) !important;
    }

    /* 🎨 INTELLIGENT TYPOGRAPHY: Mode & Page Aware */
    
    /* Initial Top State: Theme Aware by default (Slate on light, White on dark) */
    #dynamic-header:not(.w-auto) .nav-menu a,
    #dynamic-header:not(.w-auto) #brand-text span,
    #dynamic-header:not(.w-auto) button svg {
        color: #0f172a; /* Slate-900 */
        transition: color 0.3s ease;
    }
    .dark #dynamic-header:not(.w-auto) .nav-menu a,
    .dark #dynamic-header:not(.w-auto) #brand-text span,
    .dark #dynamic-header:not(.w-auto) button svg {
        color: white;
    }

    /* 🔥 SPECIAL CASE: Front Page Hero (Force White for Cinematic Transparency) */
    .home #dynamic-header:not(.w-auto) .nav-menu a,
    .home #dynamic-header:not(.w-auto) #brand-text span,
    .home #dynamic-header:not(.w-auto) button svg {
        color: white !important;
    }
    .home #dynamic-header:not(.w-auto) .border-white\/40 {
        border-color: rgba(255, 255, 255, 0.6) !important;
    }

    /* ⚓ FLOATING POD: High Contrast Theme Aware */
    #dynamic-header.w-auto .nav-menu a,
    #dynamic-header.w-auto button svg {
        color: #0f172a !important;
    }
    .dark #dynamic-header.w-auto .nav-menu a,
    .dark #dynamic-header.w-auto button svg {
        color: white !important;
    }

    /* Nav Hover Effects */
    .nav-menu a:hover {
        color: #3b82f6 !important; /* Azure Cobalt 500 */
    }

    /* 🌊 ELITE PROGRESS BAR: Dense Liquid Flow Animation */
    #scroll-progress-bar {
        background-size: 300% 100%; /* Denser pattern */
        animation: progress-flow var(--scroll-flow-duration, 2.5s) linear infinite;
        box-shadow: 0 0 var(--scroll-glow-intensity, 15px) rgba(59,130,246,0.8);
        transition: width 0.1s ease-out, box-shadow 0.3s ease;
    }

    @keyframes progress-flow {
        0% { background-position: 100% 0%; }
        100% { background-position: -100% 0%; }
    }

    /* ⚓ Adaptive Progress: Adjust when in Floating Pod mode */
    #dynamic-header.w-auto #scroll-progress-container {
        bottom: 4px; /* Lift slightly off the bottom edge */
        left: 10%;
        width: 80%;
        border-radius: 99px;
        height: 3px;
        opacity: 0.8;
    }

    /* 📱 MOBILE & TABLET RESPONSIVENESS REFINEMENTS */
    @media (max-width: 1023px) {
        #nav-content { padding-left: 1.5rem !important; padding-right: 1.5rem !important; padding-top: 1rem !important; padding-bottom: 1rem !important; }
        #dynamic-header.w-auto { left: 15px !important; right: 15px !important; width: auto !important; }
        #dynamic-header.w-auto .glass-clear { border-radius: 2rem !important; }
        .nav-menu { flex-direction: column !important; width: 100%; gap: 1rem !important; }
        .nav-menu a { width: 100%; text-align: center; }
        #brand-text span:first-child { font-size: 1rem; }
        #brand-text span:last-child { font-size: 8px; }
    }
</style>

    <!-- Theme Toggle Logic Script -->
    <script>
        function toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
            // Update icons for desktop toggle
            var darkIcon = document.getElementById('theme-toggle-dark-icon');
            var lightIcon = document.getElementById('theme-toggle-light-icon');
            if(darkIcon && lightIcon) {
                darkIcon.classList.toggle('hidden', document.documentElement.classList.contains('dark'));
                lightIcon.classList.toggle('hidden', !document.documentElement.classList.contains('dark'));
            }
        }

        // Desktop Toggle
        var themeToggleBtn = document.getElementById('theme-toggle');
        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', toggleTheme);
            // Init icon
            var darkIcon = document.getElementById('theme-toggle-dark-icon');
            var lightIcon = document.getElementById('theme-toggle-light-icon');
            if(darkIcon && lightIcon) {
                darkIcon.classList.toggle('hidden', document.documentElement.classList.contains('dark'));
                lightIcon.classList.toggle('hidden', !document.documentElement.classList.contains('dark'));
            }
        }

        // Mobile Toggles
        document.querySelectorAll('.theme-toggle-mobile').forEach(btn => {
            btn.addEventListener('click', toggleTheme);
        });
    </script>
