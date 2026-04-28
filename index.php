<?php
/**
 * 📋 INDEX / BLOG LISTING TEMPLATE
 * Premium blog/news listing page. WordPress uses this as fallback template.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>

<!-- 🏔️ PAGE HERO -->
<section class="py-20 border-b border-gray-100 dark:border-deep-slate-800 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-azure-cobalt-500">🗞️ Latest</span>
        <h1 class="mt-4 font-display text-6xl sm:text-8xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic leading-none transition-colors">
            NEWS &<br/><span class="text-transparent bg-clip-text bg-gradient-to-r from-azure-cobalt-500 to-platinum-400">UPDATES</span>
        </h1>
        <p class="mt-6 text-xl text-gray-500 dark:text-gray-400 font-light max-w-2xl">
            The latest from the Nico Paz camp — match reports, transfer news, behind-the-scenes content, and exclusive updates.
        </p>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="grid lg:grid-cols-12 gap-12">

        <!-- MAIN CONTENT -->
        <main class="lg:col-span-8">
            <?php if ( have_posts() ) : ?>

            <!-- Featured Post -->
            <?php the_post(); ?>
            <article class="group mb-12">
                <a href="<?php the_permalink(); ?>" class="block bg-white dark:bg-deep-slate-900 rounded-[2.5rem] border border-gray-100 dark:border-deep-slate-800 overflow-hidden hover:border-azure-cobalt-500/30 hover:shadow-2xl hover:-translate-y-1 transition-all">
                    <?php if ( has_post_thumbnail() ) : ?>
                    <div class="aspect-[21/9] overflow-hidden">
                        <?php the_post_thumbnail('large', ['class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-700']); ?>
                    </div>
                    <?php else: ?>
                    <div class="aspect-[21/9] bg-gradient-to-br from-azure-cobalt-500/10 to-transparent dark:from-azure-cobalt-500/20 flex items-center justify-center">
                        <span class="font-display text-8xl font-black italic text-azure-cobalt-500/20">PAZ</span>
                    </div>
                    <?php endif; ?>
                    <div class="p-10">
                        <div class="flex flex-wrap items-center gap-4 mb-4">
                            <?php $cats = get_the_category(); if ($cats): ?>
                            <span class="px-3 py-1 rounded-full bg-azure-cobalt-500 text-white text-[10px] font-black uppercase tracking-widest"><?php echo esc_html($cats[0]->name); ?></span>
                            <?php endif; ?>
                            <span class="text-xs text-gray-400"><?php echo esc_html(get_the_date('F j, Y')); ?></span>
                            <span class="text-xs text-gray-400"><?php echo esc_html(max(1, round(str_word_count(get_the_content())/200))); ?> min read</span>
                        </div>
                        <h2 class="font-display text-4xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic group-hover:text-azure-cobalt-500 transition-colors"><?php the_title(); ?></h2>
                        <p class="mt-4 text-gray-500 dark:text-gray-400 leading-relaxed"><?php echo wp_trim_words(get_the_excerpt(), 25); ?></p>
                        <span class="mt-6 inline-flex items-center gap-2 text-azure-cobalt-500 font-bold text-sm group-hover:gap-4 transition-all">
                            Read More <span>→</span>
                        </span>
                    </div>
                </a>
            </article>

            <!-- Remaining posts -->
            <?php if ( have_posts() ) : ?>
            <div class="space-y-6">
                <?php while ( have_posts() ) : the_post(); ?>
                <article>
                    <a href="<?php the_permalink(); ?>" class="group flex gap-6 bg-white dark:bg-deep-slate-900 rounded-3xl border border-gray-100 dark:border-deep-slate-800 overflow-hidden hover:border-azure-cobalt-500/30 hover:shadow-xl hover:-translate-y-0.5 transition-all p-6">
                        <?php if ( has_post_thumbnail() ) : ?>
                        <div class="w-28 h-28 flex-shrink-0 rounded-2xl overflow-hidden">
                            <?php the_post_thumbnail('thumbnail', ['class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500']); ?>
                        </div>
                        <?php else: ?>
                        <div class="w-28 h-28 flex-shrink-0 rounded-2xl bg-azure-cobalt-500/10 flex items-center justify-center">
                            <span class="font-display text-2xl font-black italic text-azure-cobalt-500/30">PAZ</span>
                        </div>
                        <?php endif; ?>
                        <div class="flex-1 min-w-0">
                            <?php $cats = get_the_category(); if ($cats): ?>
                            <span class="text-[10px] font-black uppercase tracking-widest text-azure-cobalt-500 mb-2 block"><?php echo esc_html($cats[0]->name); ?></span>
                            <?php endif; ?>
                            <h3 class="font-bold text-deep-slate-950 dark:text-white group-hover:text-azure-cobalt-500 transition-colors leading-snug"><?php the_title(); ?></h3>
                            <p class="text-sm text-gray-500 mt-2 line-clamp-2"><?php echo wp_trim_words(get_the_excerpt(), 18); ?></p>
                            <div class="mt-4 flex items-center gap-4 text-xs text-gray-400">
                                <span><?php echo esc_html(get_the_date('M j, Y')); ?></span>
                                <span>·</span>
                                <span><?php echo esc_html(max(1, round(str_word_count(get_the_content())/200))); ?> min read</span>
                            </div>
                        </div>
                    </a>
                </article>
                <?php endwhile; ?>
            </div>
            <?php endif; ?>

            <!-- Pagination -->
            <div class="mt-16">
                <?php
                the_posts_pagination([
                    'mid_size'  => 2,
                    'prev_text' => '← Previous',
                    'next_text' => 'Next →',
                ]);
                ?>
            </div>

            <?php else : ?>
            <div class="text-center py-32">
                <span class="font-display text-8xl font-black italic text-gray-100 dark:text-deep-slate-800 transition-colors">No posts yet</span>
                <p class="text-gray-500 mt-6 text-lg">The team is working on fresh content. Check back soon.</p>
                <a href="<?php echo esc_url(admin_url('post-new.php')); ?>" class="mt-8 inline-block px-8 py-4 bg-azure-cobalt-500 text-white font-bold rounded-2xl hover:bg-azure-cobalt-600 transition-colors">
                    Add Your First Post →
                </a>
            </div>
            <?php endif; ?>
        </main>

        <!-- SIDEBAR -->
        <aside class="lg:col-span-4 space-y-8">
            <!-- Search -->
            <div class="bg-white dark:bg-deep-slate-900 rounded-3xl border border-gray-100 dark:border-deep-slate-800 p-6 transition-colors">
                <?php get_search_form(); ?>
            </div>

            <!-- Categories -->
            <div class="bg-white dark:bg-deep-slate-900 rounded-3xl border border-gray-100 dark:border-deep-slate-800 p-8 transition-colors">
                <h3 class="font-display text-xl font-black text-deep-slate-950 dark:text-white italic tracking-tight mb-6 transition-colors">Topics</h3>
                <ul class="space-y-2">
                    <?php foreach ( get_categories(['hide_empty' => false]) as $cat ) : ?>
                    <li>
                        <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>"
                           class="flex items-center justify-between p-3 rounded-xl text-sm font-bold transition-all hover:bg-azure-cobalt-500/5 text-gray-600 dark:text-gray-300 hover:text-azure-cobalt-500">
                            <span><?php echo esc_html($cat->name); ?></span>
                            <span class="text-xs text-gray-400 dark:text-gray-500"><?php echo esc_html($cat->count); ?></span>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Popular Tags -->
            <div class="bg-white dark:bg-deep-slate-900 rounded-3xl border border-gray-100 dark:border-deep-slate-800 p-8 transition-colors">
                <h3 class="font-display text-xl font-black text-deep-slate-950 dark:text-white italic tracking-tight mb-6 transition-colors">Popular Tags</h3>
                <div class="flex flex-wrap gap-2">
                    <?php foreach ( get_tags(['number' => 15]) as $tag ) : ?>
                    <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>"
                       class="px-4 py-2 rounded-full text-xs font-bold bg-gray-100 dark:bg-deep-slate-800 text-gray-600 dark:text-gray-300 hover:bg-azure-cobalt-500 hover:text-white transition-all">
                       #<?php echo esc_html($tag->name); ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Sticky CTA -->
            <div class="sticky top-24 bg-deep-slate-950 dark:bg-azure-cobalt-500 rounded-3xl p-8 text-white overflow-hidden relative">
                <div class="absolute -top-8 -right-8 w-32 h-32 rounded-full bg-white/5 blur-2xl"></div>
                <p class="text-[10px] font-black uppercase tracking-widest opacity-60 mb-2">Merch Drop</p>
                <h3 class="font-display text-2xl font-black italic leading-tight mb-3">Official Kit Available Now</h3>
                <p class="text-sm opacity-70 leading-relaxed mb-6">Match jerseys, training gear & exclusive collectibles.</p>
                <a href="<?php echo esc_url(home_url('/shop')); ?>"
                   class="block text-center py-3 bg-azure-cobalt-500 dark:bg-white text-white dark:text-azure-cobalt-500 rounded-xl font-black text-sm uppercase tracking-widest hover:opacity-90 transition-opacity">
                    Shop Now →
                </a>
            </div>
        </aside>
    </div>
</div>

<?php get_footer(); ?>
