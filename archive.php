<?php
/**
 * 📰 ARCHIVE / NEWS & UPDATES TEMPLATE
 * Displays all posts in a premium editorial layout with sidebar.
 * WordPress Template Hierarchy: archive.php (also used for category, tag, date archives)
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();

$term  = get_queried_object();
$title = is_category() ? single_cat_title('', false)
       : (is_tag()     ? single_tag_title('', false)
       : (is_date()    ? get_the_date('F Y')
       : __('News & Updates', 'nico-paz-theme')));
?>

<!-- 🏔️ ARCHIVE HERO -->
<section class="py-20 border-b border-gray-100 dark:border-deep-slate-800 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-azure-cobalt-500">
            <?php echo is_category() ? '🏷️ Category' : (is_tag() ? '🔖 Tag' : '🗞️ Latest Stories'); ?>
        </span>
        <h1 class="mt-4 font-display text-6xl sm:text-8xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic leading-none transition-colors">
            <?php echo esc_html($title); ?>
        </h1>
        <?php if ( is_category() && category_description() ) : ?>
        <p class="mt-6 text-xl text-gray-500 dark:text-gray-400 font-light leading-relaxed max-w-2xl">
            <?php echo esc_html( category_description() ); ?>
        </p>
        <?php endif; ?>
        <p class="mt-4 text-sm text-gray-400"><?php echo esc_html( $wp_query->found_posts ); ?> <?php esc_html_e('stories found', 'nico-paz-theme'); ?></p>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="grid lg:grid-cols-12 gap-12">

        <!-- 🗞️ MAIN POSTS GRID -->
        <main class="lg:col-span-8">
            <?php if ( have_posts() ) : ?>

            <!-- Featured top post -->
            <?php the_post(); ?>
            <a href="<?php the_permalink(); ?>" class="group block mb-10 bg-white dark:bg-deep-slate-900 rounded-[2.5rem] border border-gray-100 dark:border-deep-slate-800 overflow-hidden hover:border-azure-cobalt-500/30 hover:shadow-2xl transition-all">
                <?php if ( has_post_thumbnail() ) : ?>
                <div class="aspect-[16/8] overflow-hidden">
                    <?php the_post_thumbnail('large', ['class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-700']); ?>
                </div>
                <?php else: ?>
                <div class="aspect-[16/8] bg-gradient-to-br from-azure-cobalt-500/10 to-platinum-400/10 flex items-center justify-center">
                    <span class="font-display text-8xl font-black italic text-azure-cobalt-500/20">PAZ</span>
                </div>
                <?php endif; ?>
                <div class="p-10">
                    <?php $cats = get_the_category(); if ($cats): ?>
                    <span class="px-3 py-1 rounded-full bg-azure-cobalt-500/10 text-azure-cobalt-600 dark:text-azure-cobalt-400 text-[10px] font-black uppercase tracking-widest border border-azure-cobalt-500/20">
                        <?php echo esc_html($cats[0]->name); ?>
                    </span>
                    <?php endif; ?>
                    <h2 class="mt-4 font-display text-4xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic group-hover:text-azure-cobalt-500 transition-colors">
                        <?php the_title(); ?>
                    </h2>
                    <p class="mt-4 text-gray-500 dark:text-gray-400 leading-relaxed"><?php echo wp_trim_words(get_the_excerpt(), 30); ?></p>
                    <div class="mt-6 flex items-center gap-6 text-xs text-gray-400">
                        <span><?php echo esc_html(get_the_date('F j, Y')); ?></span>
                        <span><?php echo esc_html(max(1, round(str_word_count(get_the_content()) / 200))); ?> min read</span>
                        <span class="text-azure-cobalt-500 font-bold group-hover:gap-3 transition-all">Read More →</span>
                    </div>
                </div>
            </a>

            <!-- Remaining posts grid -->
            <?php if ( have_posts() ) : ?>
            <div class="grid sm:grid-cols-2 gap-6">
                <?php while ( have_posts() ) : the_post(); ?>
                <a href="<?php the_permalink(); ?>" class="group flex flex-col bg-white dark:bg-deep-slate-900 rounded-3xl border border-gray-100 dark:border-deep-slate-800 overflow-hidden hover:border-azure-cobalt-500/30 hover:shadow-xl hover:-translate-y-1 transition-all">
                    <?php if ( has_post_thumbnail() ) : ?>
                    <div class="aspect-[16/9] overflow-hidden">
                        <?php the_post_thumbnail('medium_large', ['class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500']); ?>
                    </div>
                    <?php else: ?>
                    <div class="aspect-[16/9] bg-azure-cobalt-500/5 dark:bg-deep-slate-800 flex items-center justify-center transition-colors">
                        <span class="font-display text-4xl font-black italic text-azure-cobalt-500/20">PAZ</span>
                    </div>
                    <?php endif; ?>
                    <div class="p-6 flex-1 flex flex-col">
                        <?php $cats = get_the_category(); if ($cats): ?>
                        <span class="text-[10px] font-black uppercase tracking-widest text-azure-cobalt-500 mb-3"><?php echo esc_html($cats[0]->name); ?></span>
                        <?php endif; ?>
                        <h3 class="font-bold text-deep-slate-950 dark:text-white group-hover:text-azure-cobalt-500 transition-colors leading-snug flex-1"><?php the_title(); ?></h3>
                        <p class="text-sm text-gray-500 mt-3 line-clamp-2"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                        <div class="mt-5 pt-5 border-t border-gray-100 dark:border-deep-slate-800 flex justify-between text-xs text-gray-400 transition-colors">
                            <span><?php echo esc_html(get_the_date('M j, Y')); ?></span>
                            <span><?php echo esc_html(max(1, round(str_word_count(get_the_content())/200))); ?> min read</span>
                        </div>
                    </div>
                </a>
                <?php endwhile; ?>
            </div>
            <?php endif; ?>

            <!-- Pagination -->
            <div class="mt-16 flex items-center justify-center gap-2">
                <?php
                the_posts_pagination([
                    'mid_size'  => 2,
                    'prev_text' => '← Prev',
                    'next_text' => 'Next →',
                    'class'     => 'flex gap-2',
                ]);
                ?>
            </div>

            <?php else : ?>
            <div class="text-center py-32">
                <p class="font-display text-6xl font-black italic text-gray-200 dark:text-deep-slate-800 transition-colors">No stories<br/>yet.</p>
                <p class="text-gray-500 mt-4">Check back soon — the team is working on fresh content.</p>
            </div>
            <?php endif; ?>
        </main>

        <!-- 📌 SIDEBAR -->
        <aside class="lg:col-span-4 space-y-8">

            <!-- Categories Widget -->
            <div class="bg-white dark:bg-deep-slate-900 rounded-3xl border border-gray-100 dark:border-deep-slate-800 p-8 transition-colors">
                <h3 class="font-display text-xl font-black text-deep-slate-950 dark:text-white italic tracking-tight mb-6 transition-colors">Browse Topics</h3>
                <ul class="space-y-2">
                    <?php
                    $categories = get_categories(['hide_empty' => false]);
                    foreach ( $categories as $cat ) :
                    $is_active = is_category($cat->term_id);
                    ?>
                    <li>
                        <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>"
                           class="flex items-center justify-between p-3 rounded-xl text-sm font-bold transition-all hover:bg-azure-cobalt-500/5 <?php echo $is_active ? 'bg-azure-cobalt-500/10 text-azure-cobalt-600 dark:text-azure-cobalt-400' : 'text-gray-600 dark:text-gray-300'; ?>">
                            <span><?php echo esc_html($cat->name); ?></span>
                            <span class="text-xs text-gray-400"><?php echo esc_html($cat->count); ?></span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Recent Posts Widget -->
            <div class="bg-white dark:bg-deep-slate-900 rounded-3xl border border-gray-100 dark:border-deep-slate-800 p-8 transition-colors">
                <h3 class="font-display text-xl font-black text-deep-slate-950 dark:text-white italic tracking-tight mb-6 transition-colors">Recent Posts</h3>
                <div class="space-y-4">
                    <?php
                    $recent = new WP_Query(['posts_per_page' => 5, 'post__not_in' => [get_the_ID()]]);
                    while ( $recent->have_posts() ) : $recent->the_post(); ?>
                    <a href="<?php the_permalink(); ?>" class="flex gap-4 group">
                        <?php if (has_post_thumbnail()) : ?>
                        <div class="w-16 h-16 flex-shrink-0 rounded-xl overflow-hidden">
                            <?php the_post_thumbnail('thumbnail', ['class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform']); ?>
                        </div>
                        <?php endif; ?>
                        <div>
                            <h4 class="text-sm font-bold text-deep-slate-950 dark:text-white group-hover:text-azure-cobalt-500 transition-colors leading-snug"><?php the_title(); ?></h4>
                            <p class="text-xs text-gray-400 mt-1"><?php echo esc_html(get_the_date('M j, Y')); ?></p>
                        </div>
                    </a>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            </div>

            <!-- Sticky CTA Card -->
            <div class="sticky top-24 bg-azure-cobalt-500 rounded-3xl p-8 text-white">
                <p class="text-[10px] font-black uppercase tracking-widest opacity-70 mb-3">Official Shop</p>
                <h3 class="font-display text-2xl font-black italic leading-tight mb-4">Get the Official Nico Paz Kit</h3>
                <p class="text-sm opacity-80 leading-relaxed mb-6">Match jerseys, training gear, and exclusive limited edition drops. Direct from the official store.</p>
                <a href="<?php echo esc_url(home_url('/shop')); ?>" class="block text-center py-3 bg-white text-azure-cobalt-500 rounded-xl font-black text-sm uppercase tracking-widest hover:bg-azure-cobalt-500 hover:text-white hover:border hover:border-white transition-all">
                    Visit Shop →
                </a>
            </div>
        </aside>
    </div>
</div>

<?php get_footer(); ?>
