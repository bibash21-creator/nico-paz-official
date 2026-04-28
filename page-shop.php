<?php
/**
 * 🛒 TEMPLATE NAME: Official Shop
 * Dedicated shop page for Nico Paz merchandise.
 * Template Name: Shop
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

get_header();
?>

<!-- 🏔️ SHOP HERO -->
<section class="relative py-24 overflow-hidden bg-white dark:bg-deep-slate-950 transition-colors duration-500">
    <div class="absolute inset-0 bg-gradient-to-br from-azure-cobalt-500/10 to-transparent -z-10"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-[10px] font-black uppercase tracking-[0.4em] text-azure-cobalt-500">Elite Gear</span>
        <h1 class="mt-4 font-display text-6xl sm:text-9xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic leading-none transition-colors animate-mouse" data-strength="50">
            OFFICIAL<br/><span class="text-transparent bg-clip-text bg-gradient-to-r from-azure-cobalt-600 to-platinum-400">STORE</span>
        </h1>
        
        <!-- 🖱️ SCROLL INDICATOR -->
        <div class="absolute bottom-12 right-12 flex flex-col items-center gap-4 opacity-20 hidden lg:flex">
            <span class="text-[8px] font-black uppercase tracking-[0.3em] text-deep-slate-950 dark:text-white vertical-text">Scroll_Down</span>
            <div class="w-5 h-8 border-2 border-deep-slate-950 dark:border-white rounded-full flex justify-center p-1">
                <div class="w-1 h-2 bg-deep-slate-950 dark:bg-white rounded-full animate-scroll-mouse"></div>
            </div>
        </div>
    </div>

    <style>
        @keyframes scroll-mouse { 0% { transform: translateY(0); opacity: 1; } 100% { transform: translateY(12px); opacity: 0; } }
        .animate-scroll-mouse { animation: scroll-mouse 2s infinite; }
        .vertical-text { writing-mode: vertical-rl; }
    </style>
</section>

<!-- 🛍️ SHOP CONTENT -->
<section class="py-24 bg-white dark:bg-deep-slate-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <?php if ( class_exists( 'WooCommerce' ) ) : ?>
            <!-- WooCommerce Active: Output standard shop loop or custom layout -->
            <div class="woocommerce-container">
                <?php woocommerce_content(); ?>
            </div>
        <?php else : ?>
            <!-- Fallback: Premium Dummy Products -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-10">
                <?php
                $dummy_products = [
                    [
                        'name'  => 'Match Day Jersey',
                        'price' => '$95.00',
                        'tag'   => 'Authentic',
                        'desc'  => 'Official 24/25 Home Kit with PAZ 10 printing.',
                        'bg'    => 'bg-gray-50 dark:bg-white/5'
                    ],
                    [
                        'name'  => 'Elite Training Hoody',
                        'price' => '$120.00',
                        'tag'   => 'Techwear',
                        'desc'  => 'Performance tech-fabric for maximum mobility.',
                        'bg'    => 'bg-azure-cobalt-500/5'
                    ],
                    [
                        'name'  => 'Signature Match Ball',
                        'price' => '$45.00',
                        'tag'   => 'Limited',
                        'desc'  => 'High-visibility design with holographic accents.',
                        'bg'    => 'bg-platinum-400/10'
                    ],
                    [
                        'name'  => 'Fan Collection Scarf',
                        'price' => '$25.00',
                        'tag'   => 'Essential',
                        'desc'  => 'Double-knit premium acrylic with woven crest.',
                        'bg'    => 'bg-gray-100 dark:bg-deep-slate-900'
                    ],
                ];

                foreach ( $dummy_products as $p ) : ?>
                    <div class="group relative flex flex-col h-full bg-white dark:bg-deep-slate-900 rounded-[2.5rem] border border-gray-100 dark:border-white/10 overflow-hidden hover:border-azure-cobalt-500/40 transition-all duration-500 hover:shadow-2xl hover:-translate-y-2">
                        
                        <!-- Product Image Area -->
                        <div class="aspect-[4/5] <?php echo $p['bg']; ?> flex items-center justify-center relative overflow-hidden">
                            <!-- Premium Placeholder Content -->
                            <div class="absolute inset-0 flex flex-col items-center justify-center opacity-20 group-hover:opacity-40 transition-opacity">
                                <span class="font-display text-8xl font-black italic tracking-tighter text-azure-cobalt-500">PAZ</span>
                            </div>
                            
                            <!-- Badges -->
                            <div class="absolute top-6 left-6">
                                <span class="px-3 py-1 rounded-full bg-white/80 dark:bg-deep-slate-950/80 backdrop-blur-md text-[8px] font-black uppercase tracking-widest text-deep-slate-950 dark:text-white border border-white/20">
                                    <?php echo esc_html($p['tag']); ?>
                                </span>
                            </div>

                            <!-- Overlay Button -->
                            <div class="absolute inset-x-6 bottom-6 translate-y-12 group-hover:translate-y-0 transition-transform duration-500">
                                <button class="w-full py-4 bg-deep-slate-950 text-white dark:bg-white dark:text-black font-black text-[10px] uppercase tracking-widest rounded-2xl shadow-xl">
                                    <?php esc_html_e('Configure_Gear', 'nico-paz-theme'); ?>
                                </button>
                            </div>
                        </div>

                        <!-- Info Area -->
                        <div class="p-8 space-y-4">
                            <div class="flex justify-between items-start">
                                <h3 class="font-bold text-xl text-deep-slate-950 dark:text-white transition-colors"><?php echo esc_html($p['name']); ?></h3>
                                <p class="text-azure-cobalt-500 font-black italic animate-mouse" data-strength="15"><?php echo esc_html($p['price']); ?></p>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed font-serif italic">
                                <?php echo esc_html($p['desc']); ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- WooCommerce Notice for User -->
            <div class="mt-32 p-12 rounded-[3rem] bg-azure-cobalt-500/5 border border-azure-cobalt-500/10 text-center max-w-3xl mx-auto">
                <h3 class="font-display text-3xl font-black text-deep-slate-950 dark:text-white italic mb-4">Elite Commerce Mode</h3>
                <p class="text-lg text-gray-500 dark:text-gray-400 leading-relaxed font-serif italic mb-8">
                    To enable real transactions, inventory management, and checkout, please install and activate **WooCommerce**. This theme will automatically detect and style the official store once active.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <div class="px-6 py-2 bg-white dark:bg-deep-slate-800 rounded-full border border-gray-100 dark:border-white/10 text-[10px] font-bold uppercase tracking-widest text-azure-cobalt-500">Gravity Forms Compatible</div>
                    <div class="px-6 py-2 bg-white dark:bg-deep-slate-800 rounded-full border border-gray-100 dark:border-white/10 text-[10px] font-bold uppercase tracking-widest text-azure-cobalt-500">WooCommerce Ready</div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php get_footer(); ?>
