<?php
/**
 * 🛡️ TEMPLATE NAME: Privacy Policy
 */
get_header(); ?>

<section class="py-32 bg-white dark:bg-deep-slate-950 transition-colors">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-[10px] font-black uppercase tracking-[0.4em] text-azure-cobalt-500">Data Protection</span>
        <h1 class="mt-4 font-display text-5xl sm:text-7xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic uppercase">Privacy Policy</h1>
        
        <div class="mt-16 prose prose-xl dark:prose-invert font-serif italic text-gray-600 dark:text-gray-400 leading-relaxed space-y-8">
            <p>Your privacy is of the utmost importance to us. This Privacy Policy outlines how we collect, use, and protect your personal data when you interact with the Nico Paz platform.</p>
            
            <h3 class="font-display text-2xl font-black text-deep-slate-950 dark:text-white uppercase not-italic">1. Data Collection</h3>
            <p>We may collect personal information such as your name, email address, and fan preferences when you subscribe to our newsletter or purchase official merchandise.</p>
            
            <h3 class="font-display text-2xl font-black text-deep-slate-950 dark:text-white uppercase not-italic">2. Use of Information</h3>
            <p>Collected data is used solely to enhance your fan experience, process orders, and provide you with exclusive updates about Nico's career.</p>
            
            <h3 class="font-display text-2xl font-black text-deep-slate-950 dark:text-white uppercase not-italic">3. Cookies</h3>
            <p>We use cookies to remember your language preferences and provide a seamless navigation experience. You can manage cookie settings through your browser at any time.</p>
            
            <h3 class="font-display text-2xl font-black text-deep-slate-950 dark:text-white uppercase not-italic">4. Contact</h3>
            <p>If you have any questions regarding your data, please reach out through our official <a href="<?php echo home_url('/contact'); ?>" class="text-azure-cobalt-500 underline">Fan Support</a> portal.</p>
        </div>
    </div>
</section>

<?php get_footer(); ?>
