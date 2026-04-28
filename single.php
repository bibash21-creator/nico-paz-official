<?php
/**
 * 📰 SINGLE POST TEMPLATE
 * Displays an individual news/blog post with full content, author card, and related posts.
 * WordPress Template Hierarchy: single.php
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();

// Start WordPress loop for single post context
while ( have_posts() ) :
    the_post();

    $category    = get_the_category();
    $cat_name    = ! empty( $category ) ? $category[0]->name : 'News';
    $read_time   = max( 1, round( str_word_count( get_the_content() ) / 200 ) );
?>

<!-- 📖 READING PROGRESS BAR -->
<div id="progress-bar" class="fixed top-0 left-0 h-1 bg-azure-cobalt-500 z-[200] transition-all duration-100 ease-out" style="width:0%"></div>

<!-- 🏔️ ARTICLE HERO -->
<article>
    <header class="relative py-20 sm:py-32 overflow-hidden">
        <!-- Background featured image if available -->
        <?php if ( has_post_thumbnail() ) : ?>
        <div class="absolute inset-0 -z-10">
            <?php the_post_thumbnail('full', ['class' => 'w-full h-full object-cover opacity-10 dark:opacity-20']); ?>
            <div class="absolute inset-0 bg-gradient-to-b from-white via-white/90 to-white dark:from-deep-slate-950 dark:via-deep-slate-950/90 dark:to-deep-slate-950"></div>
        </div>
        <?php endif; ?>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="flex items-center gap-2 text-xs text-gray-400 font-bold uppercase tracking-widest mb-8">
                <a href="<?php echo esc_url( home_url() ); ?>" class="hover:text-azure-cobalt-500 transition-colors"><?php esc_html_e('Home', 'nico-paz-theme'); ?></a>
                <span>/</span>
                <a href="<?php echo esc_url( home_url('/news') ); ?>" class="hover:text-azure-cobalt-500 transition-colors"><?php esc_html_e('News', 'nico-paz-theme'); ?></a>
                <span>/</span>
                <span class="text-deep-slate-950 dark:text-white transition-colors"><?php the_title(); ?></span>
            </nav>

            <!-- Category tag -->
            <div class="flex flex-wrap items-center gap-4 mb-8">
                <span class="px-4 py-2 rounded-full bg-azure-cobalt-500/10 text-azure-cobalt-600 dark:text-azure-cobalt-400 text-[10px] font-black uppercase tracking-widest border border-azure-cobalt-500/20">
                    <?php echo esc_html( $cat_name ); ?>
                </span>
                <span class="text-xs text-gray-400 font-medium"><?php echo esc_html( $read_time ); ?> min read</span>
                <span class="text-xs text-gray-400 font-medium"><?php echo esc_html( get_the_date('F j, Y') ); ?></span>
            </div>

            <!-- Title -->
            <h1 class="font-display text-4xl sm:text-6xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic leading-[0.9] transition-colors">
                <?php the_title(); ?>
            </h1>

            <?php if ( has_excerpt() ) : ?>
            <p class="mt-8 text-xl text-gray-500 dark:text-gray-400 leading-relaxed font-light">
                <?php the_excerpt(); ?>
            </p>
            <?php endif; ?>

            <!-- Author info bar -->
            <div class="mt-10 flex items-center gap-4 pt-8 border-t border-gray-100 dark:border-deep-slate-800 transition-colors">
                <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-azure-cobalt-500/30">
                    <?php echo get_avatar( get_the_author_meta('email'), 48, '', '', ['class' => 'w-full h-full object-cover']); ?>
                </div>
                <div>
                    <p class="font-bold text-sm text-deep-slate-950 dark:text-white transition-colors"><?php the_author(); ?></p>
                    <p class="text-xs text-gray-400"><?php esc_html_e('Official Nico Paz Team', 'nico-paz-theme'); ?></p>
                </div>
            </div>
        </div>
    </header>

    <!-- 🖼️ FEATURED IMAGE (full width) -->
    <?php if ( has_post_thumbnail() ) : ?>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
        <div class="rounded-[2.5rem] overflow-hidden shadow-2xl">
            <?php the_post_thumbnail('large', ['class' => 'w-full h-auto object-cover max-h-[60vh]']); ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- 📝 ARTICLE CONTENT -->
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="prose prose-lg dark:prose-invert max-w-none
            prose-headings:font-display prose-headings:font-black prose-headings:tracking-tighter prose-headings:italic
            prose-h2:text-4xl prose-h3:text-3xl
            prose-p:text-gray-600 dark:prose-p:text-gray-300 prose-p:leading-relaxed
            prose-a:text-azure-cobalt-500 prose-a:no-underline hover:prose-a:underline
            prose-strong:text-deep-slate-950 dark:prose-strong:text-white
            prose-blockquote:border-l-azure-cobalt-500 prose-blockquote:bg-azure-cobalt-500/5 prose-blockquote:rounded-r-2xl prose-blockquote:py-4 prose-blockquote:px-6
            prose-img:rounded-2xl prose-img:shadow-xl transition-colors">
            <?php the_content(); ?>
        </div>

        <!-- Tags -->
        <?php $tags = get_the_tags(); if ( $tags ) : ?>
        <div class="flex flex-wrap gap-2 mt-12 pt-8 border-t border-gray-100 dark:border-deep-slate-800 transition-colors">
            <?php foreach ( $tags as $tag ) : ?>
            <a href="<?php echo esc_url( get_tag_link($tag->term_id) ); ?>"
               class="px-4 py-2 rounded-full bg-gray-100 dark:bg-deep-slate-800 text-xs font-bold text-gray-500 dark:text-gray-400 hover:bg-azure-cobalt-500 hover:text-white transition-all">
               #<?php echo esc_html($tag->name); ?>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Share Buttons -->
        <div class="mt-12 p-8 rounded-[2rem] bg-gray-50 dark:bg-deep-slate-900 border border-gray-100 dark:border-deep-slate-800 transition-colors">
            <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-5">Share This Article</p>
            <div class="flex flex-wrap gap-3">
                <?php
                $post_url   = rawurlencode( get_permalink() );
                $post_title = rawurlencode( get_the_title() );
                $shares = [
                    ['label' => 'Twitter/X', 'url' => "https://twitter.com/intent/tweet?url={$post_url}&text={$post_title}",          'icon' => '🐦'],
                    ['label' => 'Facebook',  'url' => "https://www.facebook.com/sharer/sharer.php?u={$post_url}",                      'icon' => '📘'],
                    ['label' => 'WhatsApp',  'url' => "https://api.whatsapp.com/send?text={$post_title}%20{$post_url}",               'icon' => '💬'],
                    ['label' => 'Copy Link', 'url' => '#', 'icon' => '🔗', 'onclick' => 'navigator.clipboard.writeText(window.location.href);this.textContent="Copied!";'],
                ];
                foreach ( $shares as $share ) : ?>
                <a href="<?php echo esc_url($share['url']); ?>"
                   <?php if (!empty($share['onclick'])) echo 'onclick="' . esc_attr($share['onclick']) . '"'; ?>
                   target="<?php echo ($share['url'] !== '#') ? '_blank' : '_self'; ?>"
                   rel="noopener noreferrer"
                   class="flex items-center gap-2 px-4 py-3 rounded-xl bg-white dark:bg-deep-slate-800 border border-gray-200 dark:border-deep-slate-700 text-xs font-bold text-deep-slate-950 dark:text-white hover:bg-azure-cobalt-500 hover:text-white hover:border-azure-cobalt-500 transition-all">
                    <span><?php echo $share['icon']; ?></span>
                    <?php echo esc_html($share['label']); ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- 👤 AUTHOR BIO -->
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
        <div class="p-8 rounded-[2.5rem] bg-white dark:bg-deep-slate-900 border border-gray-100 dark:border-deep-slate-800 flex flex-col sm:flex-row gap-6 transition-colors">
            <div class="flex-shrink-0 w-20 h-20 rounded-2xl overflow-hidden border-2 border-azure-cobalt-500/30">
                <?php echo get_avatar(get_the_author_meta('email'), 80, '', '', ['class' => 'w-full h-full object-cover']); ?>
            </div>
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-azure-cobalt-500 mb-2">Written by</p>
                <h3 class="font-display text-2xl font-black text-deep-slate-950 dark:text-white italic tracking-tight transition-colors"><?php the_author(); ?></h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2 leading-relaxed">
                    <?php echo esc_html( get_the_author_meta('description') ?: 'Official content from the Nico Paz media team. Bringing fans closer to the action.' ); ?>
                </p>
            </div>
        </div>
    </div>

</article>

<!-- 🔗 PREV / NEXT NAVIGATION -->
<nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 border-t border-gray-100 dark:border-deep-slate-800 transition-colors">
    <div class="grid sm:grid-cols-2 gap-6">
        <?php $prev = get_previous_post(); if ( $prev ) : ?>
        <a href="<?php echo esc_url( get_permalink($prev->ID) ); ?>"
           class="flex flex-col gap-2 p-6 rounded-3xl bg-white dark:bg-deep-slate-900 border border-gray-100 dark:border-deep-slate-800 hover:border-azure-cobalt-500/30 hover:-translate-y-1 hover:shadow-xl transition-all group text-left">
            <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">← Previous</span>
            <span class="font-bold text-deep-slate-950 dark:text-white group-hover:text-azure-cobalt-500 transition-colors text-sm"><?php echo esc_html( get_the_title($prev->ID) ); ?></span>
        </a>
        <?php endif; ?>
        <?php $next = get_next_post(); if ( $next ) : ?>
        <a href="<?php echo esc_url( get_permalink($next->ID) ); ?>"
           class="flex flex-col gap-2 p-6 rounded-3xl bg-white dark:bg-deep-slate-900 border border-gray-100 dark:border-deep-slate-800 hover:border-azure-cobalt-500/30 hover:-translate-y-1 hover:shadow-xl transition-all group text-right ml-auto w-full">
            <span class="text-[10px] font-black uppercase tracking-widest text-gray-400">Next →</span>
            <span class="font-bold text-deep-slate-950 dark:text-white group-hover:text-azure-cobalt-500 transition-colors text-sm"><?php echo esc_html( get_the_title($next->ID) ); ?></span>
        </a>
        <?php endif; ?>
    </div>
</nav>

<!-- 🗞️ RELATED POSTS -->
<?php
$related = new WP_Query([
    'category__in'        => wp_get_post_categories( get_the_ID() ),
    'post__not_in'        => [ get_the_ID() ],
    'posts_per_page'      => 3,
    'orderby'             => 'rand',
    'ignore_sticky_posts' => true,
]);
if ( $related->have_posts() ) : ?>
<section class="py-24 bg-gray-50/50 dark:bg-deep-slate-900/20 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-display text-4xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic mb-10 transition-colors">Related Stories</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php while ( $related->have_posts() ) : $related->the_post(); ?>
            <a href="<?php the_permalink(); ?>"
               class="group flex flex-col bg-white dark:bg-deep-slate-900 rounded-3xl border border-gray-100 dark:border-deep-slate-800 overflow-hidden hover:border-azure-cobalt-500/30 hover:shadow-2xl hover:-translate-y-1 transition-all">
                <?php if ( has_post_thumbnail() ) : ?>
                <div class="aspect-[16/9] overflow-hidden">
                    <?php the_post_thumbnail('medium_large', ['class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500']); ?>
                </div>
                <?php else: ?>
                <div class="aspect-[16/9] bg-azure-cobalt-500/10 flex items-center justify-center">
                    <span class="font-display text-5xl font-black italic text-azure-cobalt-500/20">PAZ</span>
                </div>
                <?php endif; ?>
                <div class="p-6 flex-1">
                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2"><?php echo esc_html(get_the_date('M j, Y')); ?></p>
                    <h3 class="font-bold text-deep-slate-950 dark:text-white group-hover:text-azure-cobalt-500 transition-colors leading-snug"><?php the_title(); ?></h3>
                    <p class="text-sm text-gray-500 mt-3 line-clamp-2"><?php echo wp_trim_words( get_the_excerpt(), 15 ); ?></p>
                </div>
            </a>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Progress Bar Script -->
<script>
(function(){
    const bar = document.getElementById('progress-bar');
    window.addEventListener('scroll', () => {
        const h = document.documentElement;
        const pct = (h.scrollTop / (h.scrollHeight - h.clientHeight)) * 100;
        bar.style.width = Math.min(pct, 100) + '%';
    });
})();
</script>

<?php
endwhile;
get_footer();
?>
