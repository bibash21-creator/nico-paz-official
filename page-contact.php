<?php
/**
 * 📬 TEMPLATE NAME: Contact & Fan Zone
 * Fan contact form, social links, FAQ, and press enquiries.
 * Template Name: Contact
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

// Handle form submission via WordPress
$form_success = false;
$form_error   = false;

if ( $_SERVER['REQUEST_METHOD'] === 'POST' && isset( $_POST['nico_contact_nonce'] ) ) {
    if ( wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nico_contact_nonce'] ) ), 'nico_contact_form' ) ) {
        $name    = sanitize_text_field( wp_unslash( $_POST['contact_name']    ?? '' ) );
        $email   = sanitize_email(      wp_unslash( $_POST['contact_email']   ?? '' ) );
        $subject = sanitize_text_field( wp_unslash( $_POST['contact_subject'] ?? '' ) );
        $message = sanitize_textarea_field( wp_unslash( $_POST['contact_message'] ?? '' ) );

        if ( $name && is_email( $email ) && $message ) {
            $to      = get_option( 'admin_email' );
            $headers = [ 'Content-Type: text/html; charset=UTF-8', "Reply-To: {$name} <{$email}>" ];
            $body    = "<strong>From:</strong> {$name} &lt;{$email}&gt;<br><strong>Subject:</strong> {$subject}<br><br>" . nl2br( $message );
            $form_success = wp_mail( $to, "Nico Paz Fan Contact: {$subject}", $body, $headers );
        }

        if ( ! $form_success ) { $form_error = true; }
    }
}

get_header();
?>

<!-- 🏔️ PAGE HERO -->
<section class="relative py-24 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-azure-cobalt-500/8 to-transparent -z-10"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-azure-cobalt-500">Get In Touch</span>
        <h1 class="mt-4 font-display text-6xl sm:text-8xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic leading-none transition-colors animate-mouse" data-strength="40">
            FAN<br/><span class="text-transparent bg-clip-text bg-gradient-to-r from-azure-cobalt-500 to-platinum-400">ZONE</span>
        </h1>
        <p class="mt-6 text-2xl text-gray-500 dark:text-gray-400 leading-relaxed font-serif italic max-w-2xl">
            Questions about merchandise? Media enquiries? Or just want to send your support to Nico? This is your place.
        </p>

        <!-- 🖱️ SCROLL INDICATOR -->
        <div class="absolute bottom-12 right-12 flex flex-col items-center gap-4 opacity-20 hidden lg:flex">
            <span class="text-[8px] font-black uppercase tracking-[0.3em] text-deep-slate-950 dark:text-white vertical-text">Scroll_Down</span>
            <div class="w-5 h-8 border-2 border-deep-slate-950 dark:border-white rounded-full flex justify-center p-1">
                <div class="w-1 h-2 bg-deep-slate-950 dark:bg-white rounded-full animate-scroll-mouse"></div>
            </div>
        </div>
    </div>

    <style>
        @keyframes scroll-mouse { 0% { transform: translateY(0); opacity: 1; } 100% { transform: translateY(12px); opacity: 0; } }
        .animate-scroll-mouse { animation: scroll-mouse 2s infinite; }
        .vertical-text { writing-mode: vertical-rl; }
    </style>
</section>

<!-- 📊 SOCIAL STATS BAR -->
<section class="py-12 border-y border-gray-100 dark:border-deep-slate-800 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-8">
            <?php
            $social_stats = [
                ['platform' => 'Instagram', 'handle' => '@nicopaz', 'followers' => '1.2M', 'icon' => '📸', 'color' => 'from-pink-500 to-purple-500', 'url' => '#'],
                ['platform' => 'X / Twitter','handle' => '@nicopaz',  'followers' => '480K', 'icon' => '🐦', 'color' => 'from-gray-900 to-gray-700', 'url' => '#'],
                ['platform' => 'TikTok',     'handle' => '@nicopaz',  'followers' => '890K', 'icon' => '🎵', 'color' => 'from-gray-900 to-gray-800', 'url' => '#'],
                ['platform' => 'YouTube',    'handle' => 'Nico Paz',  'followers' => '210K', 'icon' => '▶️', 'color' => 'from-red-600 to-red-500', 'url' => '#'],
            ];
            foreach ( $social_stats as $s ) : ?>
            <a href="<?php echo esc_url($s['url']); ?>" target="_blank" rel="noopener noreferrer"
               class="flex flex-col gap-2 p-6 rounded-3xl bg-white dark:bg-deep-slate-900 border border-gray-100 dark:border-deep-slate-800 hover:border-azure-cobalt-500/30 hover:-translate-y-1 hover:shadow-xl transition-all group">
                <span class="text-2xl"><?php echo $s['icon']; ?></span>
                <p class="font-display text-3xl font-black text-deep-slate-950 dark:text-white italic group-hover:text-azure-cobalt-500 transition-colors animate-mouse" data-strength="20"><?php echo esc_html($s['followers']); ?></p>
                <p class="text-xs font-bold uppercase tracking-widest text-gray-400"><?php echo esc_html($s['platform']); ?></p>
                <p class="text-xs text-gray-500"><?php echo esc_html($s['handle']); ?></p>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 📬 CONTACT FORM + INFO GRID -->
<section class="py-32">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-5 gap-16">

            <!-- LEFT: Info Sidebar -->
            <div class="lg:col-span-2 space-y-8">
                <div>
                    <h2 class="font-display text-4xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic transition-colors">Send a<br/>Message</h2>
                    <p class="mt-4 text-gray-500 dark:text-gray-400 leading-relaxed font-serif italic text-lg">
                        Fill in the form and your message will be routed to the appropriate team. We read every message and aim to respond within 72 hours.
                    </p>
                </div>

                <!-- Contact Type Cards -->
                <div class="space-y-3">
                    <?php
                    $contact_types = [
                        ['icon' => '🛒', 'title' => 'Shop & Merchandise',   'desc' => 'Order issues, sizing, returns.'],
                        ['icon' => '📸', 'title' => 'Press & Media',        'desc' => 'Interview requests, image licensing.'],
                        ['icon' => '🤝', 'title' => 'Brand Partnerships',   'desc' => 'Sponsorship & collaboration opportunities.'],
                        ['icon' => '💙', 'title' => 'Fan Mail',             'desc' => 'Messages of support for Nico.'],
                    ];
                    foreach ( $contact_types as $ct ) : ?>
                    <div class="flex gap-4 p-5 rounded-2xl bg-gray-50 dark:bg-deep-slate-900 border border-gray-100 dark:border-deep-slate-800 transition-colors">
                        <span class="text-2xl flex-shrink-0"><?php echo $ct['icon']; ?></span>
                        <div>
                            <h4 class="font-bold text-deep-slate-950 dark:text-white text-sm transition-colors"><?php echo esc_html($ct['title']); ?></h4>
                            <p class="text-xs text-gray-500 mt-0.5"><?php echo esc_html($ct['desc']); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Response time -->
                <div class="p-6 rounded-3xl bg-azure-cobalt-500/5 border border-azure-cobalt-500/10">
                    <p class="text-xs font-black uppercase tracking-widest text-azure-cobalt-600 dark:text-azure-cobalt-400 mb-2">Average Response Time</p>
                    <p class="font-display text-4xl font-black text-deep-slate-950 dark:text-white italic">< 72h</p>
                    <p class="text-xs text-gray-500 mt-2">Mon – Fri, 9am – 5pm CET</p>
            <!-- RIGHT: Form Container -->
            <div class="lg:col-span-3">
                
                <?php 
                /**
                 * 🔌 GRAVITY FORMS INTEGRATION
                 * We check if Gravity Forms is active. If so, we can use a shortcode.
                 * To use Gravity Forms: Create a form in WP Admin and replace '1' with your form ID.
                 */
                $gravity_form_id = 1; // Change this to your Gravity Form ID
                if ( class_exists( 'GFAPI' ) ) : 
                    echo do_shortcode( '[gravityform id="' . $gravity_form_id . '" title="false" description="false" ajax="true"]' );
                else : 
                    // Fallback to Premium Native Form
                    if ( $form_success ) : ?>
                    <div class="p-10 rounded-[2.5rem] bg-azure-cobalt-500/5 border border-azure-cobalt-500/20 text-center">
                        <div class="w-20 h-20 rounded-full bg-azure-cobalt-500 flex items-center justify-center text-white text-3xl mx-auto mb-6">✓</div>
                        <h3 class="font-display text-3xl font-black text-deep-slate-950 dark:text-white italic">Message Sent!</h3>
                        <p class="text-gray-500 mt-3">We'll be in touch within 72 hours. Gracias for reaching out!</p>
                    </div>
                    <?php else : ?>
                    <form method="POST" action="" class="space-y-6 bg-white dark:bg-deep-slate-900 p-10 rounded-[2.5rem] border border-gray-100 dark:border-deep-slate-800 shadow-xl transition-colors">
                        <?php wp_nonce_field( 'nico_contact_form', 'nico_contact_nonce' ); ?>

                        <?php if ( $form_error ) : ?>
                        <div class="p-4 rounded-2xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 text-sm font-medium">
                            Something went wrong. Please try again or email us directly.
                        </div>
                        <?php endif; ?>

                        <!-- Name + Email -->
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2" for="contact_name">Your Name <span class="text-azure-cobalt-500">*</span></label>
                                <input type="text" id="contact_name" name="contact_name" required placeholder="e.g. Marco Rossi"
                                    class="w-full px-5 py-4 rounded-2xl border border-gray-200 dark:border-deep-slate-700 bg-gray-50 dark:bg-deep-slate-800 text-deep-slate-950 dark:text-white text-sm font-medium focus:outline-none focus:ring-2 focus:ring-azure-cobalt-500 focus:border-transparent transition-all placeholder-gray-400">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2" for="contact_email">Email Address <span class="text-azure-cobalt-500">*</span></label>
                                <input type="email" id="contact_email" name="contact_email" required placeholder="you@example.com"
                                    class="w-full px-5 py-4 rounded-2xl border border-gray-200 dark:border-deep-slate-700 bg-gray-50 dark:bg-deep-slate-800 text-deep-slate-950 dark:text-white text-sm font-medium focus:outline-none focus:ring-2 focus:ring-azure-cobalt-500 focus:border-transparent transition-all placeholder-gray-400">
                            </div>
                        </div>

                        <!-- Subject Dropdown -->
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2" for="contact_subject">Subject</label>
                            <select id="contact_subject" name="contact_subject"
                                class="w-full px-5 py-4 rounded-2xl border border-gray-200 dark:border-deep-slate-700 bg-gray-50 dark:bg-deep-slate-800 text-deep-slate-950 dark:text-white text-sm font-medium focus:outline-none focus:ring-2 focus:ring-azure-cobalt-500 transition-all">
                                <option value="Fan Message">Fan Message</option>
                                <option value="Shop & Merchandise">Shop & Merchandise</option>
                                <option value="Press & Media">Press & Media</option>
                                <option value="Brand Partnership">Brand Partnership</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <!-- Message -->
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2" for="contact_message">Your Message <span class="text-azure-cobalt-500">*</span></label>
                            <textarea id="contact_message" name="contact_message" required rows="6" placeholder="Write your message here..."
                                class="w-full px-5 py-4 rounded-2xl border border-gray-200 dark:border-deep-slate-700 bg-gray-50 dark:bg-deep-slate-800 text-deep-slate-950 dark:text-white text-sm font-medium focus:outline-none focus:ring-2 focus:ring-azure-cobalt-500 focus:border-transparent transition-all placeholder-gray-400 resize-none"></textarea>
                        </div>

                        <!-- Submit -->
                        <button type="submit"
                            class="w-full py-5 bg-deep-slate-950 dark:bg-azure-cobalt-500 text-white font-black rounded-2xl hover:bg-azure-cobalt-500 dark:hover:bg-azure-cobalt-600 transition-all hover:scale-[1.02] active:scale-[0.98] shadow-xl text-sm uppercase tracking-widest">
                            Send Message →
                        </button>
                        <p class="text-xs text-gray-400 text-center">We respect your privacy. Your data is never shared.</p>
                    </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- ❓ FAQ ACCORDION -->
<section class="py-32 bg-gray-50/50 dark:bg-deep-slate-900/20 transition-colors">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="font-display text-5xl font-black text-deep-slate-950 dark:text-white tracking-tighter italic transition-colors">Frequently<br/>Asked</h2>
            <p class="mt-4 text-gray-500 dark:text-gray-400">Got questions? We've got answers.</p>
        </div>

        <div class="space-y-3" id="faq">
            <?php
            $faqs = [
                ['q' => 'Can I get an autograph or personalised item?', 'a' => 'We occasionally run signed merchandise drops through the official shop. Follow us on social media to be the first to know when these are available. Direct autograph requests can be sent via the contact form above.'],
                ['q' => 'How long does shipping take for shop orders?', 'a' => 'Standard shipping within Europe takes 3–7 business days. International orders (Americas, Asia, Oceania) typically take 10–21 days. Expedited shipping is available at checkout for most regions.'],
                ['q' => 'Is this the official Nico Paz website?', 'a' => 'Yes — this is the official fan portal and merchandise hub managed by the Nico Paz team. All content is verified and merchandise is officially licensed.'],
                ['q' => 'How can journalists request an interview?', 'a' => 'Media requests are handled by our press team. Please use the Contact Form above and select "Press & Media" as the subject. We aim to respond to all press enquiries within 48 hours.'],
                ['q' => 'Are there any fan events or meet-and-greets planned?', 'a' => 'Events are posted on our News & Updates page and social media channels when confirmed. Subscribers to our newsletter get early access to fan event announcements and ticket presales.'],
                ['q' => 'Can I use images from this site for my content?', 'a' => 'Images on this site are subject to copyright. You may use images for editorial and non-commercial purposes with attribution. Commercial use requires written permission from the press team.'],
            ];
            foreach ( $faqs as $idx => $faq ) : ?>
            <div class="faq-item bg-white dark:bg-deep-slate-900 rounded-2xl border border-gray-100 dark:border-deep-slate-800 overflow-hidden transition-all hover:border-azure-cobalt-500/20">
                <button class="faq-trigger w-full flex items-center justify-between p-6 text-left gap-4" onclick="toggleFaq(this)">
                    <span class="font-bold text-deep-slate-950 dark:text-white text-sm transition-colors"><?php echo esc_html($faq['q']); ?></span>
                    <span class="faq-icon flex-shrink-0 w-8 h-8 rounded-full bg-gray-100 dark:bg-deep-slate-800 flex items-center justify-center text-gray-500 dark:text-gray-400 transition-all text-sm font-black">+</span>
                </button>
                <div class="faq-body hidden px-6 pb-6">
                    <p class="text-gray-500 dark:text-gray-400 leading-relaxed text-sm border-t border-gray-100 dark:border-deep-slate-800 pt-4 transition-colors font-serif italic"><?php echo esc_html($faq['a']); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
function toggleFaq(btn) {
    const body = btn.nextElementSibling;
    const icon = btn.querySelector('.faq-icon');
    const isOpen = !body.classList.contains('hidden');
    // Close all
    document.querySelectorAll('.faq-body').forEach(b => b.classList.add('hidden'));
    document.querySelectorAll('.faq-icon').forEach(i => { i.textContent = '+'; i.style.background = ''; i.style.color = ''; });
    // Open clicked if was closed
    if (!isOpen) {
        body.classList.remove('hidden');
        icon.textContent = '−';
        icon.style.background = '#2563eb';
        icon.style.color = '#fff';
    }
}
</script>

<?php get_footer(); ?>
