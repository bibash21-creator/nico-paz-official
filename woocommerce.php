<?php
/**
 * 🛒 WOOCOMMERCE TEMPLATE
 * This file handles all WooCommerce pages (Shop, Single Product, Cart, Checkout, etc.)
 * it ensures they follow our "Elite" design system.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

get_header();
?>

<!-- 🛍️ SHOP HERO -->
<section class="relative py-20 bg-arctic-50 dark:bg-deep-slate-900/40 transition-colors overflow-hidden">
    <div class="absolute inset-0 opacity-10 pointer-events-none">
        <div class="absolute top-0 right-0 w-96 h-96 bg-azure-cobalt-500/20 blur-[100px] rounded-full"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="max-w-2xl">
            <span class="text-[10px] font-black uppercase tracking-[0.3em] text-azure-cobalt-500">Official Merchandise</span>
            <h1 class="mt-4 font-display text-5xl sm:text-7xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic leading-none transition-colors">
                THE<br/><span class="text-transparent bg-clip-text bg-gradient-to-r from-azure-cobalt-500 to-platinum-400">OFFICIAL SHOP</span>
            </h1>
            <p class="mt-6 text-lg text-gray-500 dark:text-gray-400 font-light italic leading-relaxed">
                <?php esc_html_e( 'Exclusive gear, signed memorabilia, and the latest Como 1907 kits. Wear the vision.', 'nico-paz-theme' ); ?>
            </p>
        </div>
    </div>
</section>

<!-- 📦 MAIN SHOP CONTENT -->
<div class="py-24 bg-white dark:bg-deep-slate-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="woocommerce-custom-wrapper prose dark:prose-invert max-w-none">
            <?php 
            /**
             * 🔌 WooCommerce Content Hook
             * This function outputs the entire WooCommerce loop, product, or checkout page.
             * We wrap it in our custom container to maintain the "Elite" layout.
             */
            woocommerce_content(); 
            ?>
        </div>

    </div>
</div>

<!-- 🎨 WOOCOMMERCE CUSTOM STYLING (Internal for quick results) -->
<style>
    /* Premiumizing WooCommerce Elements */
    .woocommerce ul.products li.product {
        @apply bg-white dark:bg-deep-slate-900 rounded-[2.5rem] border border-arctic-100 dark:border-deep-slate-800 p-6 transition-all shadow-sm overflow-hidden !important;
    }
    .woocommerce ul.products li.product:hover {
        @apply -translate-y-2 shadow-2xl border-azure-cobalt-500/30 !important;
    }
    .woocommerce ul.products li.product .woocommerce-loop-product__title {
        @apply font-display text-xl font-black italic text-deep-slate-950 dark:text-white py-4 !important;
    }
    .woocommerce ul.products li.product .price {
        @apply text-azure-cobalt-500 font-black text-lg !important;
    }
    .woocommerce ul.products li.product .button {
        @apply bg-deep-slate-950 dark:bg-azure-cobalt-500 text-white rounded-xl px-6 py-3 text-xs font-black uppercase tracking-widest transition-all hover:bg-azure-cobalt-600 !important;
    }
    .woocommerce span.onsale {
        @apply bg-azure-cobalt-500 text-white font-black uppercase text-[10px] tracking-widest px-4 py-2 rounded-full !important;
    }
    /* Product Images */
    .woocommerce ul.products li.product img {
        @apply rounded-2xl mb-4 !important;
    }
</style>

<?php get_footer(); ?>
