<?php
/**
 * The front page template file - Premium Version.
 * This version implements advanced UI/UX features like glassmorphism and spotlight effects.
 *
 * @package nico-paz-theme
 */

// Security guard: prevents direct access to this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Load the global header.php file.
get_header();
?>

<!-- Hero Section: Elite Media Selector -->
<section id="hero-selector" class="relative min-h-screen flex items-center overflow-hidden bg-black select-none">
	
	<!-- 📽️ ACTIVE CANVAS: The main display area -->
	<div id="active-canvas" class="absolute inset-0 z-0">
		<div id="canvas-inner" class="relative w-full h-full">
			<img id="main-view" src="<?php echo esc_url( get_template_directory_uri() . '/resources/images/nico-hero-1.png' ); ?>" class="w-full h-full object-cover transition-all duration-1000 scale-105 blur-none" style="object-position: 50% 15%;" alt="Nico Paz Active">
			<!-- Overlays for Depth -->
			<div class="absolute inset-0 bg-gradient-to-r from-black via-black/20 to-transparent"></div>
			<div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent"></div>
			<!-- 🔦 Section Spotlight -->
			<div class="section-spotlight absolute w-[600px] h-[600px] bg-azure-cobalt-500/10 blur-[120px] rounded-full pointer-events-none opacity-0 transition-opacity duration-700 z-10"></div>
		</div>
	</div>

	<div class="max-w-[100vw] w-full px-6 sm:px-12 lg:px-24 relative z-10">
		<div class="grid lg:grid-cols-12 items-center min-h-[100svh] pt-32 pb-12">
			
			<!-- 🖋️ CONTENT HUD -->
			<div class="lg:col-span-7 space-y-8">
				<div class="inline-flex items-center gap-4 px-6 py-2 rounded-full border border-white/10 bg-black/40 backdrop-blur-xl reveal-up">
					<span class="text-[10px] font-black uppercase tracking-[0.6em] text-azure-cobalt-400"><?php esc_html_e( 'Media.Sequence_Active', 'nico-paz-theme' ); ?></span>
				</div>

				<div class="space-y-0">
					<h1 class="font-display text-[clamp(4rem,20vw,12rem)] font-black text-white leading-[0.75] tracking-tighter uppercase italic reveal-left animate-mouse" data-strength="40">
						NICO
					</h1>
					<h1 class="font-display text-[clamp(4rem,20vw,12rem)] font-black leading-[0.75] tracking-tighter uppercase italic text-transparent stroke-text reveal-right animate-mouse" data-strength="60" style="-webkit-text-stroke: 2px rgba(59, 130, 246, 0.8);">
						PAZ
					</h1>
				</div>

				<div class="max-w-xl reveal-up">
					<p class="text-2xl sm:text-3xl text-white/70 leading-relaxed font-serif italic mb-10">
						<?php esc_html_e( 'Select your perspective. Explore the cinematic journey of Nico Paz through the official media archive.', 'nico-paz-theme' ); ?>
					</p>
					<div class="flex flex-wrap gap-8">
						<a href="<?php echo esc_url( home_url( '/shop' ) ); ?>" class="px-10 py-5 bg-white text-black font-black rounded-full hover:bg-azure-cobalt-500 hover:text-white transition-all uppercase tracking-widest text-[10px]">
							<?php esc_html_e( 'Access Store', 'nico-paz-theme' ); ?>
						</a>
						<div class="flex items-center gap-4 text-white/40 uppercase tracking-[0.3em] text-[8px] font-black">
							<span class="w-12 h-[1px] bg-white/20"></span>
							<?php esc_html_e( 'Archive Sync Ready', 'nico-paz-theme' ); ?>
						</div>
					</div>
				</div>
			</div>

			<!-- 🎞️ SELECTOR STRIP: Adaptive Scroller (Vertical on Desktop, Horizontal on Mobile) -->
			<div class="lg:col-span-5 flex justify-end w-full lg:h-full py-12">
				<div id="selector-strip" class="relative w-full lg:max-w-[200px] flex lg:flex-col gap-4 h-[120px] lg:h-[60vh] overflow-x-auto lg:overflow-y-auto custom-scrollbar scroll-smooth animate-mouse" data-strength="10">
					<?php 
					$all_images = [
						'nico-hero-1.png', 'nico-hero-2.png', 'nico-hero-3.png', 
						'action-shot.jpg', 'celebration.jpg', 'match.jpg', 
						'pointing.jpg', 'profile.jpg', 'trophy-gold.jpg', 'trophy-lift.jpg',
						'Copilot_20260410_172308.png', 'Copilot_20260410_174337.png', 'nico-paz-elite-1.png',
						'stadium-archive.jpg', 'match-atmosphere.jpg', 'technical-training.jpg', 'football-vision.jpg'
					];
					foreach ($all_images as $img) : ?>
						<div class="selector-item group relative aspect-video h-full lg:h-auto lg:w-full shrink-0 rounded-2xl overflow-hidden border-2 border-white/5 cursor-pointer hover:border-azure-cobalt-500 transition-all duration-500 hover:scale-[1.02]" data-img="<?php echo esc_url( get_template_directory_uri() . '/resources/images/' . $img ); ?>">
							<img src="<?php echo esc_url( get_template_directory_uri() . '/resources/images/' . $img ); ?>" class="w-full h-full object-cover grayscale opacity-40 group-hover:grayscale-0 group-hover:opacity-100 transition-all" style="object-position: 50% 15%;" alt="Sequence Segment">
							<div class="absolute inset-0 bg-black/40 group-hover:bg-transparent transition-colors"></div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>



<script>
	/**
	 * 🧊 ELITE SELECTOR ENGINE v4.0
	 * Handles direct image selection with cinematic cross-fades
	 */
	document.addEventListener('DOMContentLoaded', () => {
		const mainView = document.getElementById('main-view');
		const items = document.querySelectorAll('.selector-item');
		const strip = document.getElementById('selector-strip');
		
		items.forEach((item, index) => {
			item.addEventListener('click', () => {
				const newImg = item.getAttribute('data-img');
				mainView.classList.add('opacity-0', 'scale-110');
				
				setTimeout(() => {
					mainView.src = newImg;
					mainView.classList.remove('opacity-0', 'scale-110');
				}, 400);

				items.forEach(i => i.classList.remove('border-azure-cobalt-500', 'ring-4', 'ring-azure-cobalt-500/20'));
				item.classList.add('border-azure-cobalt-500', 'ring-4', 'ring-azure-cobalt-500/20');
			});
		});



		items[0].click();
	});
</script>

<style>
	#hero-selector { height: 100vh; }
	.custom-scrollbar::-webkit-scrollbar { width: 4px; }
	.custom-scrollbar::-webkit-scrollbar-track { background: rgba(255,255,255,0.05); }
	.custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(59, 130, 246, 0.4); border-radius: 2px; }
	.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(59, 130, 246, 0.8); }
	.selector-item { transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1); }
	
	.reveal-up { opacity: 0; transform: translateY(30px); transition: all 1.2s cubic-bezier(0.23, 1, 0.32, 1); }
	.reveal-left { opacity: 0; transform: translateX(-40px); transition: all 1.5s cubic-bezier(0.23, 1, 0.32, 1); }
	.reveal-right { opacity: 0; transform: translateX(40px); transition: all 1.5s cubic-bezier(0.23, 1, 0.32, 1) 0.1s; }
	
	/* Entrance Animations */
	.reveal-up.active, .reveal-left.active, .reveal-right.active { opacity: 1; transform: translate(0); }

	.stroke-text { color: transparent; -webkit-text-stroke: 2px white; }

	@keyframes liquid-pulse {
		0%, 100% { transform: scale(1); }
		50% { transform: scale(1.05); }
	}
	@keyframes scroll-mouse {
		0% { transform: translateY(0); opacity: 1; }
		100% { transform: translateY(12px); opacity: 0; }
	}
	.animate-scroll-mouse { animation: scroll-mouse 2s infinite; }
	.vertical-text { writing-mode: vertical-rl; }
</style>
</section>

<!-- 🔴 LIVE MATCH CENTER: Real-time Game Updates -->
<?php 
$latest_match = new WP_Query([
	'post_type'      => 'match',
	'posts_per_page' => 1,
	'orderby'        => 'date',
	'order'          => 'DESC'
]);

if ($latest_match->have_posts()) : $latest_match->the_post();
	$post_id  = get_the_ID();
	$opponent = get_post_meta($post_id, '_match_opponent', true) ?: 'Opponent';
	$score    = get_post_meta($post_id, '_match_score', true) ?: '0 - 0';
	$rating   = get_post_meta($post_id, '_match_rating', true) ?: '0.0';
	$passes   = get_post_meta($post_id, '_match_key_passes', true) ?: '0';
	$status   = get_post_meta($post_id, '_match_status', true) ?: 'live';
?>
<section id="live-match-center" class="relative py-12 bg-white dark:bg-deep-slate-950 border-y border-arctic-100 dark:border-deep-slate-800 transition-colors overflow-hidden">
    <!-- Pulsing Live Glow -->
    <div class="absolute -top-20 -left-20 w-64 h-64 bg-red-500/5 blur-[80px] rounded-full animate-pulse-slow"></div>
	
	<!-- 🔦 Section Spotlight -->
    <div class="section-spotlight absolute w-[500px] h-[500px] bg-red-500/5 blur-[100px] rounded-full pointer-events-none opacity-0 transition-opacity duration-700 z-0"></div>
    
    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-12">
            
            <!-- Left: Match Identity -->
            <div class="flex flex-col sm:flex-row items-center gap-8 text-center sm:text-left">
                <div class="relative">
                    <div class="absolute inset-0 bg-red-500 blur-lg opacity-20 <?php echo ($status === 'live') ? 'animate-pulse' : ''; ?>"></div>
                    <span class="relative px-4 py-2 bg-red-600 text-white text-[10px] font-black uppercase tracking-[0.4em] rounded-full"><?php echo ($status === 'live') ? 'Live Match' : 'Match Result'; ?></span>
                </div>
                <div>
                    <h2 class="font-display text-2xl sm:text-4xl font-black text-deep-slate-950 dark:text-white italic tracking-tighter transition-colors animate-mouse" data-strength="20">Como 1907 <span class="text-azure-cobalt-500 px-2 italic">vs</span> <?php echo esc_html($opponent); ?></h2>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">LATEST FIXTURE • SERIE A</p>
                </div>
            </div>

            <!-- Center: Score & Minute -->
            <div class="flex items-center gap-6">
                <div class="text-center">
                    <p class="text-5xl sm:text-7xl font-display font-black text-deep-slate-950 dark:text-white italic transition-colors"><?php echo esc_html($score); ?></p>
                    <p class="text-xs font-black text-red-600 uppercase tracking-widest <?php echo ($status === 'live') ? 'animate-pulse' : ''; ?> mt-2"><?php echo ($status === 'live') ? 'In Progress' : 'Final'; ?></p>
                </div>
            </div>

            <!-- Right: Nico's Live Stats -->
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-arctic-50 dark:bg-white/5 p-4 rounded-2xl border border-arctic-100 dark:border-white/10 min-w-[120px] transition-colors">
                    <p class="text-[9px] font-black text-azure-cobalt-500 uppercase tracking-widest">Rating</p>
                    <p class="text-2xl font-display font-black text-deep-slate-950 dark:text-white italic"><?php echo esc_html($rating); ?></p>
                </div>
                <div class="bg-arctic-50 dark:bg-white/5 p-4 rounded-2xl border border-arctic-100 dark:border-white/10 min-w-[120px] transition-colors">
                    <p class="text-[9px] font-black text-azure-cobalt-500 uppercase tracking-widest">Key Passes</p>
                    <p class="text-2xl font-display font-black text-deep-slate-950 dark:text-white italic"><?php echo esc_html($passes); ?></p>
                </div>
            </div>

        </div>

        <!-- Minute-by-Minute Feed -->
        <div class="mt-12 p-6 sm:p-8 rounded-[2rem] sm:rounded-[3rem] bg-arctic-50 dark:bg-white/5 border border-arctic-100 dark:border-white/10 transition-colors">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-xs font-black text-deep-slate-950 dark:text-white uppercase tracking-[0.3em] italic">Live Commentary</h3>
                <a href="<?php echo esc_url( home_url('/live-match') ); ?>" class="text-[8px] font-black uppercase tracking-widest text-azure-cobalt-500 hover:underline">Full Timeline →</a>
            </div>
            
            <div class="space-y-6">
                <?php 
                $content = get_the_content();
                if ($content) :
                    $moments = explode("\n", $content);
                    $moments = array_slice($moments, 0, 3); // Only show top 3 on home
                    foreach ($moments as $moment) : 
                        if (trim($moment) == '') continue;
                ?>
                    <div class="flex gap-6 group">
                        <span class="text-sm font-black text-azure-cobalt-500">•</span>
                        <p class="text-sm text-gray-600 dark:text-gray-400 font-medium italic transition-colors group-hover:text-deep-slate-950 dark:group-hover:text-white"><?php echo esc_html($moment); ?></p>
                    </div>
                <?php endforeach; else : ?>
                    <p class="text-xs text-gray-400 italic">No commentary data available for this match.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; wp_reset_postdata(); ?>

<!-- 📊 STATS BAR: Highlights career data points -->
<div class="relative z-10 -mt-12 px-6 lg:px-8">
	<div class="max-w-6xl mx-auto">
		<!-- 📦 Glass Container for Stats -->
		<div class="bg-white dark:bg-deep-slate-900 p-8 rounded-[2rem] border border-gray-100 dark:border-deep-slate-800 shadow-xl dark:shadow-2xl transition-all duration-500 grid grid-cols-2 md:grid-cols-4 gap-8">
			<?php 
			// 📝 Stats Array: Easy to update data points
			$stats = [
				['label' => 'Current Club', 'value' => 'Como 1907'],
				['label' => 'Jersey Number', 'value' => '10'],
				['label' => 'Strong Foot', 'value' => 'Left'],
				['label' => 'Nationality', 'value' => 'Argentina 🇦🇷']
			];
			foreach ($stats as $stat): ?>
				<div class="space-y-1">
					<p class="text-[10px] font-bold uppercase tracking-widest text-gray-400"><?php echo esc_html($stat['label']); ?></p>
					<p class="text-xl font-black text-deep-slate-950 dark:text-white transition-colors animate-mouse" data-strength="15"><?php echo esc_html($stat['value']); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<!-- 🛒 SHOP SPOTLIGHT: Featured merchandise section -->
<section class="py-20 lg:py-32 transition-colors duration-500">
	<div class="max-w-6xl mx-auto px-6 lg:px-8">
		<!-- 🏷️ Section Heading -->
		<div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-16">
			<div class="space-y-2">
				<h2 class="font-display text-4xl sm:text-5xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic transition-colors">
					<?php esc_html_e( 'THE COLLECTION', 'nico-paz-theme' ); ?>
				</h2>
				<p class="text-gray-500 dark:text-gray-400 font-light text-lg italic transition-colors">
					<?php esc_html_e( 'Official technical gear and limited drops.', 'nico-paz-theme' ); ?>
				</p>
			</div>
			<!-- 🔗 Link to the full shop page -->
			<a href="<?php echo esc_url( home_url( '/shop' ) ); ?>" class="group flex items-center gap-3 text-sm font-bold text-deep-slate-950 dark:text-white uppercase tracking-widest transition-colors">
				<span><?php esc_html_e( 'Full Catalog', 'nico-paz-theme' ); ?></span>
				<span class="w-8 h-[2px] bg-deep-slate-950 dark:bg-white group-hover:w-12 transition-all"></span>
			</a>
		</div>

		<!-- 🛍️ Product Grid -->
		<div class="relative">
			<?php if ( class_exists( 'WooCommerce' ) ): ?>
				<div class="premium-shop-grid">
					<?php echo do_shortcode( '[products limit="4" columns="4"]' ); ?>
				</div>
			<?php else: ?>
				<!-- Placeholder items if WooCommerce isn't installed -->
				<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
					<?php for($i=1; $i<=4; $i++): ?>
						<div class="bg-white dark:bg-deep-slate-900 p-5 rounded-3xl group hover-lift transition-all border border-gray-100 dark:border-white/10 shadow-sm hover:shadow-xl">
							<div class="aspect-square bg-gray-50 dark:bg-white/5 rounded-2xl mb-6 flex items-center justify-center overflow-hidden relative">
								<span class="text-deep-slate-950/5 dark:text-white/5 font-black text-6xl italic">PAZ</span>
								<div class="absolute inset-0 bg-gradient-to-t from-gray-200/60 dark:from-deep-slate-950/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
							</div>
							<div class="space-y-1">
								<h3 class="font-bold text-deep-slate-950 dark:text-white transition-colors"><?php esc_html_e( 'Match Day Jersey', 'nico-paz-theme' ); ?></h3>
								<p class="text-azure-cobalt-500 font-black text-sm transition-colors">$95.00</p>
							</div>
						</div>
					<?php endfor; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<!-- 📖 NARRATIVE SECTION: Focus on playstyle and achievements -->
<section class="py-20 lg:py-32 relative overflow-hidden transition-colors duration-500">
	<!-- 🌀 Decorative Blur Highlight: Adds atmospheric depth behind the content -->
	<div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[120%] h-[120%] bg-azure-cobalt-500/5 blur-[150px] -z-10 transition-colors"></div>
	<!-- 🔦 Section Spotlight -->
	<div class="section-spotlight absolute w-[600px] h-[600px] bg-azure-cobalt-500/10 blur-[120px] rounded-full pointer-events-none opacity-0 transition-opacity duration-700 z-0"></div>

	<div class="max-w-6xl mx-auto px-6 lg:px-8">
		<div class="grid lg:grid-cols-2 gap-12 lg:gap-24 items-center">
			<!-- 🖼️ Visual Side: The Trophy Legacy Image -->
			<div class="relative" data-animate>
				<!-- 🥂 Glass Frame container: Premium border and backdrop blur -->
				<div class="p-2 rounded-[3rem] border border-gray-100 dark:border-white/10 bg-white/50 dark:bg-white/5 backdrop-blur shadow-2xl">
					<div class="relative aspect-[4/5] rounded-[2.5rem] overflow-hidden">
						<img 
							src="<?php echo esc_url( get_template_directory_uri() . '/resources/images/trophy-gold.jpg' ); ?>" 
							alt="Nico Paz Trophy celebration" 
							class="w-full h-full object-cover transition-all duration-1000"
						>
						<!-- 🌓 Adaptive Fade Overlay: Ensures visual continuity with the background -->
						<div class="absolute inset-0 bg-gradient-to-t from-white/80 via-transparent to-transparent dark:from-deep-slate-950 dark:opacity-60 transition-all"></div>
					</div>
				</div>
				<!-- 🏅 Floating Achievement Badge: Highlighting UCL success with animation -->
				<div class="absolute -bottom-6 right-0 sm:-bottom-10 sm:-right-10 bg-white dark:bg-deep-slate-900 p-6 rounded-3xl shadow-2xl animate-float border border-gray-100 dark:border-deep-slate-800 transition-colors animate-mouse" data-strength="30">
					<p class="text-4xl font-black text-deep-slate-950 dark:text-white leading-none transition-colors"><?php esc_html_e( 'UCL', 'nico-paz-theme' ); ?></p>
					<p class="text-[10px] font-bold uppercase tracking-widest text-azure-cobalt-500 mt-2 transition-colors"><?php esc_html_e( 'Scorer', 'nico-paz-theme' ); ?></p>
				</div>
			</div>

			<!-- 🖋️ Text Side: Copywriting -->
			<div class="space-y-12" data-animate>
				<div class="space-y-6">
					<h2 class="font-display text-4xl sm:text-6xl font-black text-deep-slate-950 dark:text-white tracking-tighter leading-[0.9] italic transition-colors">
						<?php esc_html_e( 'CRAFTING THE', 'nico-paz-theme' ); ?><br/>
						<span class="text-transparent bg-clip-text bg-gradient-to-r from-azure-cobalt-600 to-platinum-400 dark:from-azure-cobalt-400 dark:to-platinum-200 transition-colors"><?php esc_html_e( 'LEGACY', 'nico-paz-theme' ); ?></span>
					</h2>
					<p class="text-2xl text-gray-500 dark:text-gray-400 leading-relaxed font-serif italic transition-colors">
						<?php esc_html_e( 'Every match is a canvas. Nico Paz uses his panoramic vision and technical precision to paint a new future for Argentine football.', 'nico-paz-theme' ); ?>
					</p>
				</div>

				<!-- 🧩 Skill Attributes Grid: Using iconography and theme-aware colors -->
				<div class="grid sm:grid-cols-2 gap-8">
					<div class="space-y-4">
						<div class="w-12 h-12 rounded-2xl bg-azure-cobalt-500/10 flex items-center justify-center text-azure-cobalt-600 dark:text-azure-cobalt-400 transition-colors">
							<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
						</div>
						<h4 class="text-deep-slate-950 dark:text-white font-bold text-lg transition-colors"><?php esc_html_e( 'Elite Vision', 'nico-paz-theme' ); ?></h4>
						<p class="text-gray-500 dark:text-gray-500 text-sm leading-relaxed transition-colors"><?php esc_html_e( 'Identifying pockets of space that others simply don\'t see.', 'nico-paz-theme' ); ?></p>
					</div>
					<div class="space-y-4">
						<div class="w-12 h-12 rounded-2xl bg-platinum-400/10 flex items-center justify-center text-platinum-500 transition-colors">
							<svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
						</div>
						<h4 class="text-deep-slate-950 dark:text-white font-bold text-lg transition-colors"><?php esc_html_e( 'Match Control', 'nico-paz-theme' ); ?></h4>
						<p class="text-gray-500 dark:text-gray-500 text-sm leading-relaxed transition-colors"><?php esc_html_e( 'Dictating the tempo of the game with technical elegance.', 'nico-paz-theme' ); ?></p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>



<!-- 🗞️ NEWS HIGHLIGHTS: Latest from the blog -->
<section class="py-20 lg:py-32 bg-arctic-50 dark:bg-deep-slate-900/20 transition-colors">
	<div class="max-w-6xl mx-auto px-6 lg:px-8">
		<div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-16">
			<div class="space-y-2">
				<h2 class="font-display text-4xl sm:text-5xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic transition-colors">
					<?php esc_html_e( 'LATEST STORIES', 'nico-paz-theme' ); ?>
				</h2>
				<p class="text-gray-500 dark:text-gray-400 font-light text-lg italic transition-colors">
					<?php esc_html_e( 'Match reports, interviews, and behind-the-scenes.', 'nico-paz-theme' ); ?>
				</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/news' ) ); ?>" class="group flex items-center gap-3 text-sm font-bold text-deep-slate-950 dark:text-white uppercase tracking-widest transition-colors">
				<span><?php esc_html_e( 'View All News', 'nico-paz-theme' ); ?></span>
				<span class="w-8 h-[2px] bg-deep-slate-950 dark:bg-white group-hover:w-12 transition-all"></span>
			</a>
		</div>


		<div class="grid md:grid-cols-3 gap-8">
			<?php 
			$news_query = new WP_Query([
				'post_type'      => ['post', 'match'],
				'posts_per_page' => 3
			]);
			if ( $news_query->have_posts() ) : 
				while ( $news_query->have_posts() ) : $news_query->the_post(); 
					$is_match = get_post_type() === 'match';

				?>
					<article class="group bg-white dark:bg-deep-slate-900 rounded-3xl border border-arctic-100 dark:border-deep-slate-800 overflow-hidden hover:border-azure-cobalt-500/30 shadow-sm hover:shadow-2xl transition-all">
						<a href="<?php the_permalink(); ?>" class="block">
							<div class="aspect-[16/9] overflow-hidden bg-gray-100 dark:bg-deep-slate-800 relative">
								<?php if ( $is_match ) : ?>
									<div class="absolute top-4 left-4 z-10 px-3 py-1 rounded-full bg-deep-slate-950 text-white text-[8px] font-black uppercase tracking-widest border border-white/10">Match Report</div>
								<?php endif; ?>

								<?php if ( has_post_thumbnail() ) : 
									the_post_thumbnail('medium_large', ['class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500', 'loading' => 'lazy']);
								else : ?>
									<div class="w-full h-full flex items-center justify-center font-display text-4xl font-black text-azure-cobalt-500/10 italic">PAZ</div>
								<?php endif; ?>
							</div>
							<div class="p-8 space-y-4">
								<p class="text-[10px] font-black uppercase tracking-widest text-azure-cobalt-500"><?php echo get_the_date('M j, Y'); ?></p>
								<h3 class="text-xl font-bold text-deep-slate-950 dark:text-white transition-colors group-hover:text-azure-cobalt-500"><?php the_title(); ?></h3>
								<p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2 leading-relaxed italic font-serif">
									<?php echo wp_trim_words( get_the_excerpt(), 15 ); ?>
								</p>
							</div>
						</a>
					</article>
				<?php endwhile; wp_reset_postdata(); 
			else : ?>
				<?php for($i=1; $i<=3; $i++): ?>
					<article class="group bg-white dark:bg-deep-slate-900 rounded-3xl border border-gray-100 dark:border-deep-slate-800 overflow-hidden opacity-50">
						<div class="aspect-[16/9] bg-gray-100 dark:bg-deep-slate-800 flex items-center justify-center">
							<span class="text-azure-cobalt-500/10 font-black text-4xl italic">NEWS</span>
						</div>
						<div class="p-8 space-y-4">
							<div class="h-2 w-20 bg-gray-100 dark:bg-deep-slate-800 rounded-full"></div>
							<div class="h-4 w-full bg-gray-100 dark:bg-deep-slate-800 rounded-full"></div>
							<div class="h-4 w-2/3 bg-gray-100 dark:bg-deep-slate-800 rounded-full"></div>
						</div>
					</article>
				<?php endfor; ?>
			<?php endif; ?>
		</div>
	</div>
</section>

<!-- 🖼️ CINEMATIC GALLERY: Expanded Media Archive -->
<section id="media-gallery" class="py-20 lg:py-32 bg-white dark:bg-deep-slate-950 transition-colors">
	<div class="max-w-7xl mx-auto px-6 lg:px-8">
		<div class="text-center mb-20">
			<span class="text-[10px] font-black uppercase tracking-[0.4em] text-azure-cobalt-500">Visual Journey</span>
			<h2 class="mt-4 font-display text-4xl sm:text-7xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic leading-none">
				CINEMATIC<br/><span class="text-azure-cobalt-500">ARCHIVE</span>
			</h2>
		</div>

		<!-- Masonry-style Grid -->
		<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
			<?php 
			$gallery_images = [
				['img' => 'nico-hero-2.png', 'span' => 'col-span-2 row-span-2'],
				['img' => 'action-shot.jpg', 'span' => ''],
				['img' => 'celebration.jpg', 'span' => ''],
				['img' => 'pointing.jpg', 'span' => 'col-span-2'],
				['img' => 'profile.jpg', 'span' => ''],
				['img' => 'match.jpg', 'span' => ''],
				['img' => 'trophy-lift.jpg', 'span' => 'col-span-2 row-span-2'],
				['img' => 'nico-hero-3.png', 'span' => ''],
				['img' => 'trophy-gold.jpg', 'span' => ''],
				['img' => 'nico-paz-elite-1.png', 'span' => 'col-span-2'],
			];
			foreach ($gallery_images as $item) : ?>
				<div class="relative overflow-hidden rounded-3xl group <?php echo $item['span']; ?> animate-mouse" data-strength="15">
					<img 
						src="<?php echo esc_url( get_template_directory_uri() . '/resources/images/' . $item['img'] ); ?>" 
						class="w-full h-full object-cover object-top transition-transform duration-1000 group-hover:scale-110" 
						alt="Gallery Moment"
						loading="lazy"
					>
					<div class="absolute inset-0 bg-azure-cobalt-950/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-6">
						<span class="text-[8px] font-black uppercase tracking-[0.2em] text-white bg-azure-cobalt-500 px-3 py-1 rounded-full">Archive_Entry</span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 🎥 VIDEO TEASER: Immersive highlight reel section -->
<section class="relative py-48 overflow-hidden transition-colors duration-500">
	<!-- Background Video/Image placeholder -->
	<div class="absolute inset-0 -z-10 bg-deep-slate-950">
		<img src="<?php echo esc_url( get_template_directory_uri() . '/resources/images/match.jpg' ); ?>" class="w-full h-full object-cover opacity-30 grayscale">
		<div class="absolute inset-0 bg-gradient-to-t from-deep-slate-950 via-deep-slate-950/60 to-deep-slate-950"></div>
	</div>

	<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-8">
		<div class="inline-flex items-center gap-3 px-6 py-2 rounded-full border border-white/10 bg-white/5 backdrop-blur-sm">
			<span class="text-[10px] font-black uppercase tracking-[0.3em] text-white">The Highlight Reel</span>
		</div>
		<h2 class="font-display text-[clamp(3rem,8vw,6rem)] font-black text-white tracking-tighter leading-[0.85] italic">
			WATCH THE<br/>
			<span class="text-transparent bg-clip-text bg-gradient-to-r from-azure-cobalt-400 to-white">PRECISION</span>
		</h2>
		<p class="text-xl text-white/60 font-light max-w-2xl mx-auto leading-relaxed">
			Experience every pass, every goal, and every moment of magic from the current season.
		</p>
		<div class="pt-8">
			<button class="group relative inline-flex items-center gap-6 px-12 py-6 bg-white text-deep-slate-950 font-black rounded-2xl hover:scale-105 transition-all shadow-2xl">
				<svg class="w-6 h-6 fill-azure-cobalt-500" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
				<span class="uppercase tracking-widest text-sm"><?php esc_html_e( 'Play Highlights', 'nico-paz-theme' ); ?></span>
			</button>
		</div>
	</div>
</section>

<?php 
/**
 * 🧱 FOOTER SECTION
 */
get_footer(); 
?>
