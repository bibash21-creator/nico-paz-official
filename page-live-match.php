<?php
/**
 * 🏟️ TEMPLATE NAME: Live Match Center
 * A dedicated page for real-time match updates and player statistics.
 */

if (!defined('ABSPATH')) { exit; }

get_header();

// 🔍 Fetch the most recent match (Live or Final)
$latest_match = new WP_Query([
    'post_type'      => 'match',
    'posts_per_page' => 1,
    'orderby'        => 'date',
    'order'          => 'DESC'
]);

if ($latest_match->have_posts()) : $latest_match->the_post();
    $post_id  = get_the_ID();
    $opponent = get_post_meta($post_id, '_match_opponent', true) ?: 'TBD';
    $score    = get_post_meta($post_id, '_match_score', true) ?: '0 - 0';
    $rating   = get_post_meta($post_id, '_match_rating', true) ?: '0.0';
    $passes   = get_post_meta($post_id, '_match_key_passes', true) ?: '0';
    $status   = get_post_meta($post_id, '_match_status', true) ?: 'live';
?>

<!-- 🔴 LIVE MATCH CENTER HERO -->
<section class="relative py-24 min-h-[60vh] flex items-center overflow-hidden bg-white dark:bg-deep-slate-950 transition-colors duration-500">
    <!-- Atmospheric Glow -->
    <div class="absolute inset-0 bg-gradient-to-br from-red-500/10 to-transparent -z-10"></div>
    <div class="section-spotlight absolute w-[600px] h-[600px] bg-red-500/5 blur-[120px] rounded-full pointer-events-none opacity-0 transition-opacity duration-700 z-0"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-16">
            
            <!-- ⚔️ IDENTITY -->
            <div class="flex flex-col items-center lg:items-start text-center lg:text-left space-y-6">
                <div class="inline-flex items-center gap-4 px-4 py-2 rounded-full bg-red-600 text-white animate-mouse" data-strength="10">
                    <span class="w-2 h-2 rounded-full bg-white <?php echo ($status === 'live') ? 'animate-ping' : ''; ?>"></span>
                    <span class="text-[10px] font-black uppercase tracking-[0.4em]"><?php echo ($status === 'live') ? 'Live Match' : 'Match Result'; ?></span>
                </div>
                <h1 class="font-display text-6xl sm:text-8xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic leading-none animate-mouse" data-strength="30">
                    COMO 1907<br/><span class="text-azure-cobalt-500 px-4 italic">VS</span><br/><?php echo esc_html(strtoupper($opponent)); ?>
                </h1>
            </div>

            <!-- 🔢 LIVE SCORE CARD -->
            <div class="relative group animate-mouse" data-strength="40">
                <div class="absolute inset-0 bg-red-600 blur-3xl opacity-10 group-hover:opacity-20 transition-opacity"></div>
                <div class="relative px-12 py-10 rounded-[4rem] bg-white dark:bg-deep-slate-900 border border-gray-100 dark:border-white/10 shadow-2xl flex flex-col items-center">
                    <p class="text-8xl sm:text-9xl font-display font-black text-deep-slate-950 dark:text-white italic leading-none">
                        <?php echo esc_html($score); ?>
                    </p>
                    <p class="mt-8 text-xs font-black text-red-600 uppercase tracking-[0.5em] animate-pulse">
                        <?php echo ($status === 'live') ? 'In Progress' : 'Final Whistle'; ?>
                    </p>
                </div>
            </div>

            <!-- 📊 PLAYER STATS HUD -->
            <div class="grid grid-cols-2 gap-6 animate-mouse" data-strength="20">
                <div class="p-8 rounded-3xl bg-arctic-50 dark:bg-white/5 border border-arctic-100 dark:border-white/10 text-center min-w-[160px]">
                    <p class="text-[10px] font-black text-azure-cobalt-500 uppercase tracking-widest mb-2">Match Rating</p>
                    <p class="text-4xl font-display font-black text-deep-slate-950 dark:text-white italic"><?php echo esc_html($rating); ?></p>
                </div>
                <div class="p-8 rounded-3xl bg-arctic-50 dark:bg-white/5 border border-arctic-100 dark:border-white/10 text-center min-w-[160px]">
                    <p class="text-[10px] font-black text-azure-cobalt-500 uppercase tracking-widest mb-2">Key Passes</p>
                    <p class="text-4xl font-display font-black text-deep-slate-950 dark:text-white italic"><?php echo esc_html($passes); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- 🖱️ SCROLL INDICATOR -->
    <div class="absolute bottom-8 right-12 flex flex-col items-center gap-4 opacity-20">
        <span class="text-[8px] font-black uppercase tracking-[0.3em] text-deep-slate-950 dark:text-white vertical-text">Match_Timeline</span>
        <div class="w-5 h-8 border-2 border-deep-slate-950 dark:border-white rounded-full flex justify-center p-1">
            <div class="w-1 h-2 bg-deep-slate-950 dark:bg-white rounded-full animate-scroll-mouse"></div>
        </div>
    </div>
</section>

<!-- 🗞️ LIVE TIMELINE -->
<section class="py-24 bg-white dark:bg-deep-slate-950 transition-colors">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative p-12 rounded-[3.5rem] bg-arctic-50 dark:bg-white/5 border border-arctic-100 dark:border-white/10">
            <div class="flex items-center justify-between mb-12">
                <h3 class="font-display text-3xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic uppercase">Match Timeline</h3>
                <span class="px-4 py-1 rounded-full border border-gray-200 dark:border-white/10 text-[8px] font-black uppercase tracking-widest text-gray-500">Live_Stream_Active</span>
            </div>
            
            <div class="space-y-12">
                <?php 
                // We use the post content for the timeline. 
                // Admin can enter moments like "72' Nico Paz creates another opening!"
                $content = get_the_content();
                if ($content) :
                    $moments = explode("\n", $content);
                    foreach ($moments as $moment) : 
                        if (trim($moment) == '') continue;
                        // Try to extract minute (e.g. 72')
                        preg_match('/(\d+\'?)/', $moment, $matches);
                        $minute = !empty($matches[1]) ? $matches[1] : '•';
                        $text = str_replace($minute, '', $moment);
                ?>
                    <div class="flex gap-8 group">
                        <div class="flex flex-col items-center">
                            <span class="text-lg font-black text-azure-cobalt-500 min-w-[40px]"><?php echo esc_html($minute); ?></span>
                            <div class="w-[2px] h-full bg-azure-cobalt-500/10 group-last:hidden mt-2"></div>
                        </div>
                        <p class="text-lg text-gray-600 dark:text-gray-400 font-serif italic leading-relaxed group-hover:text-deep-slate-950 dark:group-hover:text-white transition-colors">
                            <?php echo esc_html($text); ?>
                        </p>
                    </div>
                <?php endforeach; else : ?>
                    <p class="text-center text-gray-400 italic">Starting soon. Waiting for the opening whistle...</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php 
else : 
    // FALLBACK IF NO MATCHES FOUND
    ?>
    <section class="py-48 text-center bg-white dark:bg-deep-slate-950">
        <h2 class="font-display text-4xl font-black italic">No Live Matches Scheduled</h2>
        <p class="mt-4 text-gray-500 italic">Check back during match day for live updates.</p>
    </section>
<?php 
endif; 
wp_reset_postdata();

get_footer(); 
?>

<style>
    .vertical-text { writing-mode: vertical-rl; }
    @keyframes scroll-mouse { 0% { transform: translateY(0); opacity: 1; } 100% { transform: translateY(12px); opacity: 0; } }
    .animate-scroll-mouse { animation: scroll-mouse 2s infinite; }
</style>
