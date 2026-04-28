<?php
/**
 * ⚙️ THEME FUNCTIONS & SETUP
 * This file handles theme features, navigation menus, and asset enqueuing.
 */

if (!defined('ABSPATH')) {
    exit; // 🔒 Security: Prevent direct file access
}

/**
 * 🛠️ THEME INITIALIZATION
 * Enables support for critical WordPress features and WooCommerce.
 */
add_action('after_setup_theme', function () {
    // 🌍 Load Text Domain: Enables translations from the /languages directory.
    load_theme_textdomain('nico-paz-theme', get_template_directory() . '/languages');

    // 🏷️ Automatic Title Tag: Let WordPress manage the <title> tag.
    add_theme_support('title-tag');
    
    // 📸 Featured Images: Enable thumbnails for posts and pages.
    add_theme_support('post-thumbnails');
    
    // 🛒 WooCommerce Support: Enable e-commerce functionality.
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-slider'); // 🎞️ Enable gallery slider
    add_theme_support('wc-product-gallery-zoom');   // 🔍 Enable hover zoom
    add_theme_support('wc-product-gallery-lightbox'); // 🖼️ Enable image lightbox

    // 🌐 Modern HTML5 Support: Output semantic markup for core components.
    add_theme_support(
        'html5',
        array(
            'comment-list', 
            'comment-form', 
            'search-form', 
            'gallery', 
            'caption', 
            'style', 
            'script', 
        )
    );

    // 🧭 Navigation Menus: Register header + footer menus.
    register_nav_menus([
        'primary' => __('Primary Menu', 'nico-paz-theme'),
        'footer'  => __('Footer Menu',  'nico-paz-theme'),
    ]);

    // 📐 Custom image sizes for the new page templates.
    add_image_size('nico-hero',   1600, 700, true); // Hero banners
    add_image_size('nico-thumb',  600,  400, true); // Card thumbnails
    add_image_size('nico-square', 400,  400, true); // Gallery / square grid
});

/**
 * ✂️ EXCERPT LENGTH
 * Sets the default excerpt to 25 words for tighter card layouts.
 */
add_filter('excerpt_length', function () { return 25; }, 999);

/**
 * 📖 EXCERPT MORE
 * Replaces the default [...] with an ellipsis for cleaner styling.
 */
add_filter('excerpt_more', function () { return '…'; });

/**
 * 🔍 CUSTOM SEARCH FORM
 * Outputs a styled search form matching our design system.
 */
add_filter('get_search_form', function () {
    return '<form role="search" method="get" action="' . esc_url(home_url('/')) . '" class="relative">
        <input type="search" name="s" placeholder="' . esc_attr__('Search stories…', 'nico-paz-theme') . '"
            value="' . esc_attr(get_search_query()) . '"
            class="w-full px-5 py-3 pr-12 rounded-2xl border border-gray-200 dark:border-deep-slate-700 bg-gray-50 dark:bg-deep-slate-800 text-deep-slate-950 dark:text-white text-sm font-medium focus:outline-none focus:ring-2 focus:ring-azure-cobalt-500 transition-all placeholder-gray-400" />
        <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 flex items-center justify-center text-gray-400 hover:text-azure-cobalt-500 transition-colors">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </button>
    </form>';
});

/**
 * 🎨 NAVIGATION LINK STYLING
 * Dynamically injects Tailwind classes into the navigation <a> tags.
 */
add_filter('nav_menu_link_attributes', function ($atts, $item, $args, $depth) {
    // Only apply to the primary header menu.
    if (!isset($args->theme_location) || $args->theme_location !== 'primary') {
        return $atts;
    }


    // 🏗️ Elite Pill Styling: Clean capsules with scale effects
    $classes = 'px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-[0.2em] transition-all duration-300 hover:scale-105 active:scale-95';

    // 🎯 Mode-aware colors
    $classes .= ' text-gray-400 hover:text-azure-cobalt-500 dark:text-gray-500 dark:hover:text-azure-cobalt-400';

    // 🎯 Active State: Highlight the current page link with a subtle background
    if (!empty($item->current)) {
        $classes .= ' bg-white dark:bg-azure-cobalt-500/10 text-azure-cobalt-600 dark:text-azure-cobalt-400 shadow-sm';
    }

    // Append new classes to existing ones.
    $atts['class'] = isset($atts['class']) ? $atts['class'] . ' ' . $classes : $classes;

    return $atts;
}, 10, 4);

/**
 * 🏟️ CUSTOM POST TYPES
 * Registers 'Matches' to manage match reports separately from news.
 */
add_action('init', function () {
    register_post_type('match', [
        'labels' => [
            'name'          => __('Matches', 'nico-paz-theme'),
            'singular_name' => __('Match',   'nico-paz-theme'),
            'add_new_item'  => __('Add New Match', 'nico-paz-theme'),
        ],
        'public'      => true,
        'has_archive' => true,
        'menu_icon'   => 'dashicons-sports',
        'supports'    => ['title', 'editor', 'thumbnail', 'excerpt'],
        'rewrite'     => ['slug' => 'matches'],
        'show_in_rest' => true, // 🔧 Enable Gutenberg
    ]);

    // 🚀 AUTO-CREATE LEGAL & PRIVACY PAGES
    $legal_pages = [
        'legal-notice'   => ['title' => 'Legal Notice', 'template' => 'page-legal.php'],
        'privacy-policy' => ['title' => 'Privacy Policy', 'template' => 'page-privacy.php'],
    ];

    foreach ($legal_pages as $slug => $data) {
        if (!get_page_by_path($slug)) {
            wp_insert_post([
                'post_title'   => $data['title'],
                'post_name'    => $slug,
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'meta_input'   => [
                    '_wp_page_template' => $data['template']
                ]
            ]);
        }
    }
});

/**
 * 📊 MATCH STATS META BOXES
 * Allows admin to add live data (Score, Opponent, Player Stats) to matches.
 */
add_action('add_meta_boxes', function () {
    add_meta_box(
        'match_stats_box',
        __('Live Match Center Data', 'nico-paz-theme'),
        function ($post) {
            wp_nonce_field('match_stats_save', 'match_stats_nonce');
            $opponent   = get_post_meta($post->ID, '_match_opponent', true);
            $score      = get_post_meta($post->ID, '_match_score', true);
            $rating     = get_post_meta($post->ID, '_match_rating', true);
            $passes     = get_post_meta($post->ID, '_match_key_passes', true);
            $status     = get_post_meta($post->ID, '_match_status', true);
            ?>
            <div style="padding: 10px;">
                <p>
                    <label style="display:block; font-weight:bold;">Opponent Team:</label>
                    <input type="text" name="match_opponent" value="<?php echo esc_attr($opponent); ?>" style="width:100%;" placeholder="e.g. AC Milan" />
                </p>
                <p>
                    <label style="display:block; font-weight:bold;">Current Score:</label>
                    <input type="text" name="match_score" value="<?php echo esc_attr($score); ?>" style="width:100%;" placeholder="e.g. 2 - 1" />
                </p>
                <p>
                    <label style="display:block; font-weight:bold;">Nico's Rating:</label>
                    <input type="text" name="match_rating" value="<?php echo esc_attr($rating); ?>" style="width:100%;" placeholder="e.g. 8.4" />
                </p>
                <p>
                    <label style="display:block; font-weight:bold;">Key Passes:</label>
                    <input type="number" name="match_key_passes" value="<?php echo esc_attr($passes); ?>" style="width:100%;" />
                </p>
                <p>
                    <label style="display:block; font-weight:bold;">Status:</label>
                    <select name="match_status" style="width:100%;">
                        <option value="live" <?php selected($status, 'live'); ?>>🔴 Live In Progress</option>
                        <option value="final" <?php selected($status, 'final'); ?>>🏁 Match Final</option>
                    </select>
                </p>
                <p style="color: #888; font-size: 11px;">
                    Use the main <strong>Editor</strong> above to add minute-by-minute moments (one per line recommended).
                </p>
            </div>
            <?php
        },
        'match'
    );
});

add_action('save_post', function ($post_id) {
    if (!isset($_POST['match_stats_nonce']) || !wp_verify_nonce($_POST['match_stats_nonce'], 'match_stats_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    
    $fields = ['match_opponent', 'match_score', 'match_rating', 'match_key_passes', 'match_status'];
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
        }
    }
});

/**
 * 🔌 ENQUEUE SCRIPTS & STYLES
 * Loads the compiled CSS and custom JS for the theme.
 */
add_action('wp_enqueue_scripts', function () {
    // 🎨 Theme Stylesheet: Path to the Tailwind-compiled CSS.
    $css_file_path = get_template_directory() . '/dist/css/app.css';

    if (file_exists($css_file_path)) {
        wp_enqueue_style(
            'nico-paz-theme-app',
            get_template_directory_uri() . '/dist/css/app.css',
            [],
            filemtime($css_file_path) // 🛠️ Versioning based on file modification time.
        );
    }

    // ⚙️ Navigation Logic: Custom JS for mobile menu behavior.
    $menu_js_path = get_template_directory() . '/js/menu.js';
    if (file_exists($menu_js_path)) {
        wp_enqueue_script(
            'nico-paz-menu',
            get_template_directory_uri() . '/js/menu.js',
            [],
            filemtime($menu_js_path),
            true // 🚀 Load in footer for better performance.
        );
        
        // 🌍 Pass translatable strings to the JS file.
        wp_localize_script(
            'nico-paz-menu',
            'nicoPazNav',
            [
                'openLabel'  => __('Open menu', 'nico-paz-theme'),
                'closeLabel' => __('Close menu', 'nico-paz-theme'),
            ]
        );
    }
});

/**
 * 🛒 WOOCOMMERCE INTEGRATION
 * Customizations to make WooCommerce feel like part of the "Elite" system.
 */
if (class_exists('WooCommerce')) {
    
    // 🛠️ Remove default WooCommerce wrappers (we use woocommerce.php instead)
    remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
    remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);

    // 🎨 Customizing the loop columns (3 columns for premium spacing)
    add_filter('loop_shop_columns', function() { return 3; });

    // 🏷️ Update "Add to Cart" text to be more elite
    add_filter('woocommerce_product_add_to_cart_text', function() { return __('Secure Gear', 'nico-paz-theme'); });
}

/**
 * 🌍 MULTILINGUAL ENGINE
 * Handles switching between English (EN) and Spanish (ES).
 */
add_filter('locale', function ($locale) {
    if (isset($_GET['lang'])) {
        $lang = sanitize_text_field($_GET['lang']);
        if ($lang === 'es') {
            setcookie('nico_paz_lang', 'es_ES', time() + (86400 * 30), "/");
            return 'es_ES';
        } else {
            setcookie('nico_paz_lang', 'en_US', time() + (86400 * 30), "/");
            return 'en_US';
        }
    } elseif (isset($_COOKIE['nico_paz_lang'])) {
        $saved_lang = sanitize_text_field($_COOKIE['nico_paz_lang']);
        return ($saved_lang === 'es_ES') ? 'es_ES' : 'en_US';
    }
    return $locale;
});

/**
 * 🛠️ HELPER: Get Current Language Code
 */
function get_nico_lang() {
    $locale = get_locale();
    return (strpos($locale, 'es') !== false) ? 'ES' : 'EN';
}