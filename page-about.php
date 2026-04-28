<?php
/**
 * 📄 TEMPLATE NAME: The Nico Paz Story
 * This page provides an editorial long-form look at the life and career of Nico Paz.
 * Template Name: About
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>

<!-- 🏔️ EDITORIAL HERO -->
<section class="relative min-h-[70vh] flex items-center overflow-hidden py-32 transition-colors duration-500">
    <div class="absolute inset-0 bg-gradient-to-br from-azure-cobalt-500/10 via-transparent to-platinum-400/5 dark:from-deep-slate-900/40 dark:to-transparent -z-10"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-3 px-4 py-1.5 rounded-full border border-azure-cobalt-500/20 bg-azure-cobalt-500/5 backdrop-blur-sm mb-8">
                <span class="text-[10px] font-black uppercase tracking-[0.3em] text-azure-cobalt-600 dark:text-azure-cobalt-400">The Definitive Journey</span>
            </span>
            <h1 class="font-display text-6xl sm:text-9xl font-black text-deep-slate-950 dark:text-white leading-[0.85] tracking-tighter italic transition-colors">
                BORN TO<br/>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-azure-cobalt-500 to-platinum-400">CREATE.</span>
            </h1>
            <p class="mt-12 text-2xl text-gray-500 dark:text-gray-400 leading-relaxed font-light transition-colors">
                From the volcanic shores of Tenerife to the legendary Santiago Bernabéu, and now the shores of Lake Como. The story of Nico Paz is a blueprint for modern midfield elegance.
            </p>
        </div>
    </div>
</section>

<!-- 🌊 CHAPTER 1: THE VOLCANIC ROOTS -->
<section class="py-32 overflow-hidden border-t border-gray-100 dark:border-deep-slate-800 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-24 items-center">
            <div class="space-y-8" data-animate>
                <span class="text-[10px] font-black uppercase tracking-[0.4em] text-gray-400">Chapter I</span>
                <h2 class="font-display text-5xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic transition-colors">Tenerife Origins</h2>
                <div class="prose prose-lg dark:prose-invert prose-p:text-gray-500 dark:prose-p:text-gray-400 transition-colors">
                    <p>Nico Paz was born in Santa Cruz de Tenerife, Spain, in 2004. As the son of former Argentine international defender Pablo Paz, football wasn't just a sport—it was his heritage. Growing up in the Canary Islands, Nico's talent was evident from the moment he stepped onto the pitch for CD Tenerife's youth system.</p>
                    <p>His father's influence provided the tactical foundation, but it was Nico's own flair and vision that drew the attention of Europe's biggest clubs before he had even reached his teenage years.</p>
                </div>
                <div class="flex items-center gap-6 p-6 rounded-3xl bg-gray-50 dark:bg-deep-slate-900 border border-gray-100 dark:border-deep-slate-800 transition-colors">
                    <div class="w-12 h-12 rounded-2xl bg-azure-cobalt-500/10 flex items-center justify-center text-azure-cobalt-500 font-black italic">!</div>
                    <p class="text-sm text-gray-500 italic">"He had a sense of the game that you usually only see in veterans. At 10 years old, he was already dictating the tempo."</p>
                </div>
            </div>
            <div class="relative group" data-animate>
                <div class="aspect-[4/5] rounded-[3rem] overflow-hidden border-8 border-white dark:border-deep-slate-900 shadow-2xl transition-colors">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/resources/images/pointing.jpg'); ?>" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-1000">
                </div>
                <div class="absolute -top-6 -right-6 w-32 h-32 bg-azure-cobalt-500/10 rounded-full blur-3xl"></div>
            </div>
        </div>
    </div>
</section>

<!-- ⚪ CHAPTER 2: THE WHITE HOUSE -->
<section class="py-32 bg-deep-slate-950 text-white overflow-hidden relative">
    <!-- Decorative Logo Background -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-[40rem] font-display font-black italic text-white/5 pointer-events-none uppercase tracking-tighter">Madrid</div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-24 items-center">
            <div class="order-2 lg:order-1 relative" data-animate>
                <div class="aspect-[1/1] rounded-[4rem] overflow-hidden border border-white/10 p-4 bg-white/5 backdrop-blur-sm">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/resources/images/trophy-lift.jpg'); ?>" class="w-full h-full object-cover rounded-[3rem]">
                </div>
                <div class="absolute -bottom-8 -left-8 bg-azure-cobalt-500 p-8 rounded-3xl shadow-2xl animate-float">
                    <p class="font-display text-4xl font-black italic">UCL 23/24</p>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-white/70 mt-2">Historic Scorer</p>
                </div>
            </div>
            <div class="order-1 lg:order-2 space-y-8" data-animate>
                <span class="text-[10px] font-black uppercase tracking-[0.4em] text-azure-cobalt-400">Chapter II</span>
                <h2 class="font-display text-5xl font-black text-white tracking-tighter italic">La Fábrica Years</h2>
                <div class="prose prose-lg prose-invert prose-p:text-white/60">
                    <p>Joining Real Madrid's academy in 2016 was the turning point. Over eight seasons in 'La Fábrica', Nico transformed from a promising island talent into a strategic mastermind. He captained youth squads and became a standout for Real Madrid Castilla under Raúl González.</p>
                    <p>The pinnacle came on November 29, 2023. Stepping onto the grass of the Santiago Bernabéu in the Champions League, Nico didn't just participate—he conquered. His decisive goal against Napoli made him the first Argentine since his father to score for the club, etching his name into Real Madrid folklore.</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-6 rounded-3xl border border-white/10 bg-white/5">
                        <p class="text-4xl font-black font-display italic text-azure-cobalt-400">8</p>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-white/40 mt-1">Seasons in Madrid</p>
                    </div>
                    <div class="p-6 rounded-3xl border border-white/10 bg-white/5">
                        <p class="text-4xl font-black font-display italic text-azure-cobalt-400">1</p>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-white/40 mt-1">UCL Senior Goal</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 🦢 CHAPTER 3: THE ITALIAN PROJECT -->
<section class="py-32 overflow-hidden bg-white dark:bg-deep-slate-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center space-y-8 mb-24" data-animate>
            <span class="text-[10px] font-black uppercase tracking-[0.4em] text-gray-400">Chapter III</span>
            <h2 class="font-display text-5xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic transition-colors">Como & Fàbregas</h2>
            <p class="text-xl text-gray-500 dark:text-gray-400 leading-relaxed font-light">In the summer of 2024, Nico chose the shores of Lake Como for his next tactical evolution. Under the personal mentorship of Cesc Fàbregas, he has embraced a central role in the club's ambitious Serie A return.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <?php 
            $pillars = [
                ['title' => 'The Vision', 'desc' => 'Adopting the "Fabregas Method"—learning to manipulate time and space in the midfield.', 'icon' => '👁️'],
                ['title' => 'The Leadership', 'desc' => 'Taking the iconic Number 10 and becoming the heartbeat of a rising Italian force.', 'icon' => '🎭'],
                ['title' => 'The Evolution', 'desc' => 'Integrating Italian tactical defensive discipline with his innate Spanish flair.', 'icon' => '🧬'],
            ];
            foreach($pillars as $p): ?>
                <div class="p-10 rounded-[3rem] bg-gray-50 dark:bg-deep-slate-900 border border-gray-100 dark:border-deep-slate-800 hover:border-azure-cobalt-500/30 transition-all group hover:-translate-y-2">
                    <span class="text-4xl block mb-6"><?php echo $p['icon']; ?></span>
                    <h4 class="font-display text-2xl font-black text-deep-slate-950 dark:text-white italic tracking-tight mb-4 transition-colors"><?php echo esc_html($p['title']); ?></h4>
                    <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed"><?php echo esc_html($p['desc']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 📊 TECHNICAL GRID: Highlighting the Profile -->
<section class="py-32 border-t border-gray-100 dark:border-deep-slate-800 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-azure-cobalt-500 p-12 sm:p-24 rounded-[4rem] text-white relative overflow-hidden">
            <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-white/10 blur-[120px] rounded-full"></div>
            
            <div class="grid lg:grid-cols-12 gap-16 items-center relative z-10">
                <div class="lg:col-span-4 text-center lg:text-left">
                    <span class="text-[10px] font-black uppercase tracking-[0.4em] text-white/60">Profile DNA</span>
                    <h3 class="mt-4 font-display text-5xl font-black italic tracking-tighter">The Complete Midfielder</h3>
                </div>
                <div class="lg:col-span-8 grid grid-cols-2 sm:grid-cols-4 gap-12">
                    <?php 
                    $dna = [
                        ['label' => 'Passing', 'val' => 'Elite'],
                        ['label' => 'Dribbling', 'val' => 'Precise'],
                        ['label' => 'Vision', 'val' => 'Global'],
                        ['label' => 'Composure', 'val' => 'Total']
                    ];
                    foreach($dna as $d): ?>
                        <div class="space-y-1">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-white/60"><?php echo esc_html($d['label']); ?></p>
                            <p class="text-2xl font-black italic"><?php echo esc_html($d['val']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 🖼️ CALL TO ACTION: Media Gallery -->
<section class="py-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-[4rem] overflow-hidden relative group">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/resources/images/celebration.jpg'); ?>" class="w-full h-[60vh] object-cover group-hover:scale-110 transition-transform duration-1000">
            <div class="absolute inset-0 bg-gradient-to-t from-deep-slate-950 via-deep-slate-950/40 to-transparent flex flex-col justify-end p-12 sm:p-24">
                <div class="max-w-2xl space-y-6">
                    <h2 class="font-display text-5xl sm:text-7xl font-black text-white tracking-tighter italic leading-none">EXPLORE THE<br/>VISUAL ARCHIVE</h2>
                    <p class="text-lg text-white/70 font-light italic">Every match, every celebration, and every milestone captured in high definition.</p>
                    <div class="pt-6">
                        <a href="<?php echo esc_url(home_url('/gallery')); ?>" class="inline-flex items-center gap-6 px-12 py-6 bg-white text-deep-slate-950 font-black rounded-2xl hover:scale-105 transition-all shadow-2xl">
                            <span class="uppercase tracking-widest text-sm">Open Gallery</span>
                            <span class="w-8 h-[2px] bg-deep-slate-950"></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
