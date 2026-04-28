<?php
/**
 * 📊 TEMPLATE NAME: The Professional Career
 * Displays an elite breakdown of stats, honors, and technical attributes.
 * Template Name: Career
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>

<!-- 🏔️ CAREER ASCENSION HERO -->
<section class="relative min-h-[70vh] flex items-center overflow-hidden bg-white dark:bg-deep-slate-950 transition-colors duration-500">
    <!-- Kinetic background pattern -->
    <div class="absolute inset-0 opacity-[0.03] dark:opacity-[0.07] pointer-events-none">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiMyNTYzZWIiIGZpbGwtb3BhY2l0eT0iMSI+PHBhdGggZD0iTTM2IDM0djJoLTR2LTJoNHptMCA0djJoLTR2LTJoNHptLTM2IDB2Mmg0di0yaDR6bTAgNHYyaDR2LTJoNHoiLz48L2c+PC9nPjwvc3ZnPg==')] bg-repeat"></div>
    </div>
    
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid lg:grid-cols-2 gap-20 items-center">
            <div class="space-y-10" data-animate>
                <div class="inline-flex items-center gap-4 px-4 py-2 rounded-full border border-azure-cobalt-500/20 bg-azure-cobalt-500/5 backdrop-blur-sm">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-azure-cobalt-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-azure-cobalt-500"></span>
                    </span>
                    <span class="text-[10px] font-black uppercase tracking-[0.4em] text-azure-cobalt-600 dark:text-azure-cobalt-400">Professional Record</span>
                </div>
                
                <h1 class="font-display text-7xl sm:text-9xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic leading-none transition-colors">
                    ELITE<br/><span class="text-transparent bg-clip-text bg-gradient-to-r from-azure-cobalt-500 to-platinum-400">EVOLUTION</span>
                </h1>
                
                <p class="text-xl text-gray-500 dark:text-gray-400 font-light leading-relaxed max-w-xl italic">
                    <?php esc_html_e('A data-driven odyssey through the career of Nico Paz. From the academy of Madrid to the tactical theaters of Italy.', 'nico-paz-theme'); ?>
                </p>

                <div class="flex flex-wrap gap-8 pt-6">
                    <div class="space-y-1">
                        <p class="text-4xl font-display font-black text-azure-cobalt-500 italic">2024</p>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Serie A Debut</p>
                    </div>
                    <div class="w-px h-12 bg-gray-100 dark:border-deep-slate-800"></div>
                    <div class="space-y-1">
                        <p class="text-4xl font-display font-black text-azure-cobalt-500 italic">#10</p>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Midfield Hub</p>
                    </div>
                    <div class="w-px h-12 bg-gray-100 dark:border-deep-slate-800"></div>
                    <div class="space-y-1">
                        <p class="text-4xl font-display font-black text-azure-cobalt-500 italic">🇦🇷</p>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">National Team</p>
                    </div>
                </div>
            </div>

            <!-- Kinetic Stat Cards -->
            <div class="grid grid-cols-2 gap-6 relative">
                <div class="absolute inset-0 bg-azure-cobalt-500/10 blur-[120px] rounded-full"></div>
                <div class="bg-white dark:bg-deep-slate-900 p-8 rounded-[3rem] border border-gray-100 dark:border-deep-slate-800 shadow-2xl relative z-10 translate-y-12">
                    <p class="text-[10px] font-black uppercase tracking-widest text-azure-cobalt-500 mb-4">Total G/A</p>
                    <p class="text-6xl font-display font-black text-deep-slate-950 dark:text-white italic leading-none">64</p>
                </div>
                <div class="bg-deep-slate-950 p-8 rounded-[3rem] border border-white/5 shadow-2xl relative z-10">
                    <p class="text-[10px] font-black uppercase tracking-widest text-azure-cobalt-400 mb-4">UCL Scorer</p>
                    <p class="text-6xl font-display font-black text-white italic leading-none">Yes</p>
                </div>
                <div class="bg-azure-cobalt-500 p-8 rounded-[3rem] shadow-2xl relative z-10 translate-y-12">
                    <p class="text-[10px] font-black uppercase tracking-widest text-white/60 mb-4">Pass Accuracy</p>
                    <p class="text-6xl font-display font-black text-white italic leading-none">89%</p>
                </div>
                <div class="bg-white dark:bg-deep-slate-900 p-8 rounded-[3rem] border border-gray-100 dark:border-deep-slate-800 shadow-2xl relative z-10">
                    <p class="text-[10px] font-black uppercase tracking-widest text-platinum-500 mb-4">Current Value</p>
                    <p class="text-4xl font-display font-black text-deep-slate-950 dark:text-white italic leading-none">€15M+</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- 🛡️ CLUB RESUME -->
<section class="py-32 bg-arctic-50 dark:bg-deep-slate-900/20 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-20">
            <h2 class="font-display text-5xl sm:text-7xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic leading-none transition-colors">THE CLUB<br/>JOURNEY</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-10">
            <?php
            $clubs = [
                ['name' => 'Como 1907', 'role' => 'Main Midfield Hub', 'years' => '2024 - Present', 'desc' => 'Leading the tactical project under Cesc Fàbregas in Serie A.', 'logo' => '🇮🇹'],
                ['name' => 'Real Madrid', 'role' => 'Academy to UCL', 'years' => '2016 - 2024', 'desc' => 'Graduated from La Fábrica to score in the Champions League.', 'logo' => '🇪🇸'],
                ['name' => 'CD Tenerife', 'role' => 'The Beginning', 'years' => '2014 - 2016', 'desc' => 'Early development in the Canary Islands before the Madrid call.', 'logo' => '🌋'],
            ];
            foreach($clubs as $club): ?>
                <div class="p-10 rounded-[3.5rem] bg-white dark:bg-deep-slate-900 border border-arctic-100 dark:border-deep-slate-800 shadow-sm hover:shadow-2xl hover:border-azure-cobalt-500/30 transition-all group">
                    <div class="w-16 h-16 rounded-2xl bg-azure-cobalt-500/5 flex items-center justify-center text-4xl mb-8 group-hover:scale-110 transition-transform"><?php echo $club['logo']; ?></div>
                    <h3 class="font-display text-3xl font-black text-deep-slate-950 dark:text-white italic tracking-tight mb-2"><?php echo $club['name']; ?></h3>
                    <p class="text-azure-cobalt-500 font-bold text-xs uppercase tracking-widest mb-6"><?php echo $club['years']; ?></p>
                    <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed"><?php echo $club['desc']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 📊 DATA VISUALIZATION -->
<section class="py-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-20 items-start">
            
            <!-- Statistical Breakdown -->
            <div class="lg:col-span-7">
                <h2 class="font-display text-5xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic mb-12 transition-colors">SEASONAL<br/>METRICS</h2>
                <div class="overflow-hidden rounded-[2.5rem] border border-arctic-100 dark:border-deep-slate-800 transition-colors shadow-2xl bg-white dark:bg-deep-slate-950">
                    <table class="w-full text-sm">
                        <thead class="bg-arctic-50 dark:bg-deep-slate-900 border-b border-arctic-100 dark:border-deep-slate-800">
                            <tr>
                                <th class="text-left px-8 py-5 text-[10px] font-black uppercase tracking-widest text-gray-400">Season</th>
                                <th class="text-center px-4 py-5 text-[10px] font-black uppercase tracking-widest text-gray-400">Apps</th>
                                <th class="text-center px-4 py-5 text-[10px] font-black uppercase tracking-widest text-gray-400">Goals</th>
                                <th class="text-center px-4 py-5 text-[10px] font-black uppercase tracking-widest text-gray-400">Assists</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 dark:divide-deep-slate-800 bg-white dark:bg-deep-slate-950 transition-colors">
                            <?php 
                            $stats_rows = [
                                ['s' => '25/26', 'a' => 28, 'g' => 9, 'as' => 14],
                                ['s' => '24/25', 'a' => 34, 'g' => 10, 'as' => 15],
                                ['s' => '23/24', 'a' => 12, 'g' => 2, 'as' => 3],
                            ];
                            foreach($stats_rows as $row): ?>
                                <tr class="group hover:bg-azure-cobalt-500/5 transition-colors">
                                    <td class="px-8 py-6 font-bold text-deep-slate-950 dark:text-white"><?php echo $row['s']; ?></td>
                                    <td class="text-center px-4 py-6 font-black text-gray-400"><?php echo $row['a']; ?></td>
                                    <td class="text-center px-4 py-6 font-black text-azure-cobalt-500 text-lg"><?php echo $row['g']; ?></td>
                                    <td class="text-center px-4 py-6 font-black text-platinum-500 text-lg"><?php echo $row['as']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Attribute Radar -->
            <div class="lg:col-span-5 bg-deep-slate-950 rounded-[4rem] p-12 text-white relative overflow-hidden group">
                <div class="absolute inset-0 bg-gradient-to-br from-azure-cobalt-600/20 to-transparent"></div>
                <h3 class="font-display text-4xl font-black italic tracking-tighter mb-10 relative z-10">PLAYER<br/>PROFILE</h3>
                
                <div class="space-y-8 relative z-10">
                    <?php
                    $attr_list = [
                        ['n' => 'Tactical IQ', 'v' => 94],
                        ['n' => 'Vision',      'v' => 92],
                        ['n' => 'Technique',   'v' => 90],
                        ['n' => 'Composure',   'v' => 88],
                    ];
                    foreach($attr_list as $al): ?>
                        <div class="space-y-3">
                            <div class="flex justify-between items-end">
                                <span class="text-xs font-black uppercase tracking-widest text-white/40"><?php echo $al['n']; ?></span>
                                <span class="font-display text-2xl font-black italic text-azure-cobalt-400"><?php echo $al['v']; ?></span>
                            </div>
                            <div class="h-1 bg-white/5 rounded-full overflow-hidden">
                                <div class="h-full bg-azure-cobalt-500 rounded-full skill-bar" style="width:0%" data-width="<?php echo $al['v']; ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 🏆 HONOURS SECTION -->
<section class="py-32 border-t border-gray-100 dark:border-deep-slate-800 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-4 gap-8">
            <div class="md:col-span-1">
                 <h2 class="font-display text-5xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic leading-none transition-colors">AWARDS</h2>
            </div>
            <div class="md:col-span-3 grid sm:grid-cols-3 gap-6">
                 <?php 
                 $awards = [
                    ['y' => '2024', 't' => 'UCL Winner', 'o' => 'Real Madrid'],
                    ['y' => '2024', 't' => 'La Liga', 'o' => 'Real Madrid'],
                    ['y' => '2023', 't' => 'Best Youngster', 'o' => 'RFEF'],
                 ];
                 foreach($awards as $aw): ?>
                    <div class="p-8 rounded-[2.5rem] bg-gray-50 dark:bg-deep-slate-900 border border-gray-100 dark:border-deep-slate-800 transition-colors">
                        <p class="text-azure-cobalt-500 font-black text-xs italic mb-2"><?php echo $aw['y']; ?></p>
                        <h4 class="font-bold text-deep-slate-950 dark:text-white text-lg transition-colors"><?php echo $aw['t']; ?></h4>
                        <p class="text-xs text-gray-500 mt-1"><?php echo $aw['o']; ?></p>
                    </div>
                 <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Skill Bar Animation Script -->
<script>
(function(){
    const bars = document.querySelectorAll('.skill-bar');
    const obs = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.style.width = e.target.dataset.width;
                obs.unobserve(e.target);
            }
        });
    }, { threshold: 0.1 });
    bars.forEach(b => obs.observe(b));
})();
</script>

<?php get_footer(); ?>
