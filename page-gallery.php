<?php
/**
 * 📸 TEMPLATE NAME: Media Gallery
 * Displays a curated gallery of images with lightbox functionality.
 * Template Name: Media Gallery
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();

// Get images from the theme's resources directory
$images = [
    ['file' => 'celebration.jpg',  'caption' => 'Trophy Celebration',    'cat' => 'Celebrations'],
    ['file' => 'action-shot.jpg',  'caption' => 'In Action on the Pitch','cat' => 'Match Action'],
    ['file' => 'trophy-gold.jpg',  'caption' => 'The Gold Trophy Lift',  'cat' => 'Celebrations'],
    ['file' => 'match.jpg',        'caption' => 'Match Day Focus',        'cat' => 'Match Action'],
    ['file' => 'trophy-lift.jpg',  'caption' => 'Champions Moment',       'cat' => 'Celebrations'],
    ['file' => 'pointing.jpg',     'caption' => 'Leading the Line',       'cat' => 'Training'],
    ['file' => 'profile.jpg',      'caption' => 'Official Portrait',      'cat' => 'Portrait'],
    ['file' => 'stadium-archive.jpg', 'caption' => 'Grand Arena View',    'cat' => 'Stadium'],
    ['file' => 'match-atmosphere.jpg', 'caption' => 'Pitch Atmosphere',   'cat' => 'Match Action'],
    ['file' => 'technical-training.jpg', 'caption' => 'Skill Drills',     'cat' => 'Training'],
    ['file' => 'football-vision.jpg', 'caption' => 'The Focus',           'cat' => 'Training'],
];

$cats = array_unique( array_column( $images, 'cat' ) );
?>

<!-- 🏔️ PAGE HERO -->
<section class="relative py-24 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-azure-cobalt-500/10 via-transparent to-platinum-400/5 dark:from-deep-slate-800/50 dark:to-transparent -z-10"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-azure-cobalt-500">Visual Archive</span>
        <h1 class="mt-4 font-display text-6xl sm:text-8xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic leading-none transition-colors">
            MEDIA<br/><span class="text-transparent bg-clip-text bg-gradient-to-r from-azure-cobalt-500 to-platinum-400">GALLERY</span>
        </h1>
        <p class="mt-6 text-xl text-gray-500 dark:text-gray-400 leading-relaxed font-light max-w-2xl">
            Every frame tells a story. An exclusive visual archive of Nico Paz across clubs, competitions, and milestone moments in his career.
        </p>
    </div>
</section>

<!-- 🔵 CATEGORY FILTER TABS -->
<section class="py-8 border-b border-gray-100 dark:border-deep-slate-800 sticky top-16 bg-white/95 dark:bg-deep-slate-950/95 backdrop-blur z-40 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap gap-3 items-center">
            <button class="gallery-filter active-filter px-5 py-2 rounded-full text-xs font-black uppercase tracking-widest transition-all" data-cat="all">
                All Photos
            </button>
            <?php foreach ( $cats as $cat ) : ?>
            <button class="gallery-filter px-5 py-2 rounded-full text-xs font-black uppercase tracking-widest transition-all" data-cat="<?php echo esc_attr( strtolower( str_replace( ' ', '-', $cat ) ) ); ?>">
                <?php echo esc_html( $cat ); ?>
            </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 🖼️ MASONRY GALLERY GRID -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="columns-1 sm:columns-2 lg:columns-3 xl:columns-4 gap-4 space-y-4" id="gallery-grid">
            <?php foreach ( $images as $idx => $img ) :
                $src = get_template_directory_uri() . '/resources/images/' . $img['file'];
                $cat_slug = strtolower( str_replace( ' ', '-', $img['cat'] ) );
            ?>
            <div class="gallery-item break-inside-avoid group cursor-pointer relative overflow-hidden rounded-3xl border border-gray-100 dark:border-deep-slate-800 hover:border-azure-cobalt-500/40 shadow-sm hover:shadow-2xl hover:shadow-azure-cobalt-500/20 transition-all duration-500 hover:-translate-y-1"
                 data-cat="<?php echo esc_attr($cat_slug); ?>"
                 data-src="<?php echo esc_url($src); ?>"
                 data-caption="<?php echo esc_attr($img['caption']); ?>"
                 data-index="<?php echo esc_attr($idx); ?>"
                 onclick="openLightbox(<?php echo esc_attr($idx); ?>)">
                <img
                    src="<?php echo esc_url($src); ?>"
                    alt="<?php echo esc_attr($img['caption']); ?>"
                    class="w-full h-auto object-cover group-hover:scale-105 transition-transform duration-700"
                    loading="lazy"
                >
                <!-- Overlay -->
                <div class="absolute inset-0 bg-gradient-to-t from-deep-slate-950/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                    <span class="text-[10px] font-black uppercase tracking-[0.2em] text-azure-cobalt-400 mb-1"><?php echo esc_html($img['cat']); ?></span>
                    <p class="text-white font-bold text-sm"><?php echo esc_html($img['caption']); ?></p>
                </div>
                <!-- Zoom Icon -->
                <div class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 💬 LIGHTBOX MODAL -->
<div id="lightbox" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-deep-slate-950/95 backdrop-blur-xl">
    <button id="lb-close" class="absolute top-6 right-6 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-colors z-10">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <button id="lb-prev" class="absolute left-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-colors z-10">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </button>
    <button id="lb-next" class="absolute right-6 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center text-white transition-colors z-10">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    </button>
    <div class="max-w-5xl w-full text-center">
        <img id="lb-img" src="" alt="" class="max-h-[75vh] max-w-full rounded-3xl mx-auto object-contain shadow-2xl">
        <div class="mt-6">
            <p id="lb-caption" class="text-white font-bold text-lg"></p>
            <p id="lb-counter" class="text-gray-400 text-sm mt-1"></p>
        </div>
    </div>
</div>

<style>
.gallery-filter { background: transparent; color: #64748b; border: 2px solid #e2e8f0; }
.gallery-filter:hover, .gallery-filter.active-filter { background: #2563eb; color: #fff; border-color: #2563eb; }
.dark .gallery-filter { border-color: #1e293b; color: #64748b; }
.dark .gallery-filter:hover, .dark .gallery-filter.active-filter { background: #2563eb; color: #fff; border-color: #2563eb; }
</style>

<script>
(function(){
    // Gallery filter
    const filters = document.querySelectorAll('.gallery-filter');
    const items   = document.querySelectorAll('.gallery-item');
    filters.forEach(btn => {
        btn.addEventListener('click', () => {
            filters.forEach(b => b.classList.remove('active-filter'));
            btn.classList.add('active-filter');
            const cat = btn.dataset.cat;
            items.forEach(item => {
                item.style.display = (cat === 'all' || item.dataset.cat === cat) ? 'block' : 'none';
            });
        });
    });

    // Lightbox
    const lbImages = <?php
        $js_imgs = array_map(function($img) {
            return ['src' => get_template_directory_uri() . '/resources/images/' . $img['file'], 'caption' => $img['caption']];
        }, $images);
        echo json_encode($js_imgs);
    ?>;
    let current = 0;
    const lb    = document.getElementById('lightbox');
    const lbImg = document.getElementById('lb-img');
    const lbCap = document.getElementById('lb-caption');
    const lbCnt = document.getElementById('lb-counter');

    window.openLightbox = (idx) => {
        current = idx;
        showLb();
        lb.classList.remove('hidden');
        lb.classList.add('flex');
    };
    const showLb = () => {
        const d = lbImages[current];
        lbImg.src = d.src;
        lbImg.alt = d.caption;
        lbCap.textContent = d.caption;
        lbCnt.textContent = `${current + 1} / ${lbImages.length}`;
    };
    document.getElementById('lb-close').onclick = () => { lb.classList.add('hidden'); lb.classList.remove('flex'); };
    document.getElementById('lb-prev').onclick  = () => { current = (current - 1 + lbImages.length) % lbImages.length; showLb(); };
    document.getElementById('lb-next').onclick  = () => { current = (current + 1) % lbImages.length; showLb(); };
    document.addEventListener('keydown', e => {
        if (!lb.classList.contains('flex')) return;
        if (e.key === 'Escape') lb.classList.add('hidden'), lb.classList.remove('flex');
        if (e.key === 'ArrowLeft') { current = (current - 1 + lbImages.length) % lbImages.length; showLb(); }
        if (e.key === 'ArrowRight') { current = (current + 1) % lbImages.length; showLb(); }
    });
})();
</script>

<?php get_footer(); ?>
