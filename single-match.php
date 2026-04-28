<?php
/**
 * 🏟️ CUSTOM TEMPLATE: Single Match Report
 * Displays a match report with a prominent scoreline and technical breakdown.
 * WordPress Template Hierarchy: single-match.php
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();

while ( have_posts() ) : the_post();
    $score       = get_post_meta(get_the_ID(), '_nico_score', true) ?: '0 - 0';
    $opponent    = get_post_meta(get_the_ID(), '_nico_opponent', true) ?: 'Opponent';
    $competition = get_post_meta(get_the_ID(), '_nico_competition', true) ?: 'Competition';
?>

<!-- 🏔️ MATCH HERO: Large scoreline and atmosphere -->
<section class="relative min-h-[60vh] flex items-center justify-center overflow-hidden py-32 bg-deep-slate-950 text-white">
    <!-- Atmospheric background -->
    <div class="absolute inset-0 opacity-40">
        <?php if ( has_post_thumbnail() ) : the_post_thumbnail('full', ['class' => 'w-full h-full object-cover']); endif; ?>
        <div class="absolute inset-0 bg-gradient-to-t from-deep-slate-950 via-deep-slate-950/60 to-transparent"></div>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-4 text-center space-y-8" data-animate>
        <span class="inline-flex items-center gap-3 px-4 py-1.5 rounded-full border border-white/10 bg-white/5 backdrop-blur-sm">
            <span class="text-[10px] font-black uppercase tracking-[0.4em] text-azure-cobalt-400"><?php echo esc_html($competition); ?></span>
        </span>
        
        <div class="flex flex-col md:flex-row items-center justify-center gap-12 sm:gap-24">
            <div class="space-y-4">
                <div class="w-24 h-24 rounded-full bg-white/10 border border-white/20 flex items-center justify-center text-4xl shadow-2xl">🇦🇷</div>
                <p class="font-display text-2xl font-black italic tracking-tighter">NICO PAZ</p>
            </div>
            
            <div class="font-display text-8xl sm:text-9xl font-black italic tracking-tighter text-azure-cobalt-500 drop-shadow-[0_0_50px_rgba(37,99,235,0.3)]">
                <?php echo esc_html($score); ?>
            </div>

            <div class="space-y-4">
                <div class="w-24 h-24 rounded-full bg-white/10 border border-white/20 flex items-center justify-center text-4xl shadow-2xl">⚔️</div>
                <p class="font-display text-2xl font-black italic tracking-tighter uppercase"><?php echo esc_html($opponent); ?></p>
            </div>
        </div>

        <h1 class="font-display text-4xl sm:text-6xl font-black italic tracking-tighter leading-none pt-8">
            <?php the_title(); ?>
        </h1>
    </div>
</section>

<!-- 📊 MATCH TECHNICALS: Quick stats -->
<div class="relative z-20 -mt-12 max-w-5xl mx-auto px-4">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php 
        $stats = [
            ['l' => 'Minutes', 'v' => '90\''],
            ['l' => 'Goals', 'v' => '1'],
            ['l' => 'Assists', 'v' => '1'],
            ['l' => 'Accuracy', 'v' => '89%'],
        ];
        foreach($stats as $s): ?>
            <div class="bg-white dark:bg-deep-slate-900 p-8 rounded-3xl border border-gray-100 dark:border-deep-slate-800 shadow-xl transition-colors">
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-1"><?php echo $s['l']; ?></p>
                <p class="font-display text-3xl font-black italic text-azure-cobalt-500"><?php echo $s['v']; ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- 📝 FULL REPORT -->
<section class="py-32">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="prose prose-lg dark:prose-invert max-w-none
            prose-headings:font-display prose-headings:font-black prose-headings:tracking-tighter prose-headings:italic
            prose-p:text-gray-600 dark:prose-p:text-gray-300 prose-p:leading-relaxed
            prose-blockquote:border-l-azure-cobalt-500 prose-blockquote:bg-azure-cobalt-500/5 transition-colors">
            <?php the_content(); ?>
        </div>

        <!-- Call to Action -->
        <div class="mt-20 p-12 rounded-[3.5rem] bg-gray-50 dark:bg-deep-slate-900 border border-gray-100 dark:border-deep-slate-800 text-center transition-colors">
            <h3 class="font-display text-3xl font-black text-deep-slate-950 dark:text-white italic tracking-tight mb-4 transition-colors">Ready for the Next Battle?</h3>
            <p class="text-gray-500 dark:text-gray-400 mb-8 max-w-md mx-auto">Get your match-day kit and show your support in the upcoming fixtures.</p>
            <a href="<?php echo esc_url(home_url('/shop')); ?>" class="inline-flex items-center gap-6 px-12 py-6 bg-deep-slate-950 dark:bg-azure-cobalt-500 text-white font-black rounded-2xl hover:scale-105 transition-all shadow-2xl">
                <span class="uppercase tracking-widest text-sm">Shop Match Kit</span>
                <span class="w-8 h-[2px] bg-white"></span>
            </a>
        </div>
    </div>
</section>

<?php 
endwhile;
get_footer(); ?>
