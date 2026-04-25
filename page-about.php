<?php
/**
 * About page template.
 *
 * @package Consultancy
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<header class="py-5">
    <div class="container-xl">
        <h1 class="display-5" data-reveal><?php esc_html_e('About Shaykh Ibrahim', 'consultancy'); ?></h1>
        <p class="lead mb-0"><?php esc_html_e('Scholarly authority with practical advisory experience across international markets.', 'consultancy'); ?></p>
    </div>
</header>

<section class="pb-5">
    <div class="container-xl">
        <div class="row g-4 align-items-center">
            <div class="col-lg-5" data-reveal>
                <img
                    src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=1200&q=80"
                    class="w-100 rounded-4"
                    alt="Shaykh Ibrahim"
                />
            </div>
            <div class="col-lg-7" data-reveal>
                <h2 class="ltc-section-title" data-reveal><?php esc_html_e('Biography', 'consultancy'); ?></h2>
                <p><?php esc_html_e('Shaykh Ibrahim leads Lote Tree Consultancy Ltd with a focus on rigorous Shariah analysis and real-world implementation across Islamic finance, estate planning, fintech advisory, and research.', 'consultancy'); ?></p>
                <p><?php esc_html_e('He has served private clients, legal practitioners, family offices, and institutions in the United Kingdom, Australia, France, and the United States.', 'consultancy'); ?></p>
                <a href="<?php echo esc_url(consultancy_get_page_url('booking', '/booking/')); ?>" class="btn ltc-btn-brand"><?php esc_html_e('Book a Consultation', 'consultancy'); ?></a>
            </div>
        </div>
    </div>
</section>

<section class="py-5 ltc-bg-warm">
    <div class="container-xl">
        <div class="row g-4">
            <div class="col-lg-6" data-reveal>
                <h2 class="ltc-section-title" data-reveal><?php esc_html_e('Areas of Specialisation', 'consultancy'); ?></h2>
                <div class="ltc-timeline-item mb-3"><strong><?php esc_html_e('Islamic Estate Planning:', 'consultancy'); ?></strong> <?php esc_html_e('Structuring legacy plans and wills in line with Shariah.', 'consultancy'); ?></div>
                <div class="ltc-timeline-item mb-3"><strong><?php esc_html_e('Islamic Inheritance Consultation:', 'consultancy'); ?></strong> <?php esc_html_e('Clear guidance for sensitive family circumstances.', 'consultancy'); ?></div>
                <div class="ltc-timeline-item mb-3"><strong><?php esc_html_e('Islamic Finance Advisory:', 'consultancy'); ?></strong> <?php esc_html_e('Product review, governance, and compliance analysis.', 'consultancy'); ?></div>
                <div class="ltc-timeline-item"><strong><?php esc_html_e('Research & Fatwa:', 'consultancy'); ?></strong> <?php esc_html_e('Scholarly responses for contemporary legal and financial questions.', 'consultancy'); ?></div>
            </div>
            <div class="col-lg-6" data-reveal>
                <div class="ltc-soft-card p-4 h-100">
                    <h3 class="h4 mb-3"><?php esc_html_e('Mission & Values', 'consultancy'); ?></h3>
                    <ul class="mb-0">
                        <li><?php esc_html_e('Scholarly integrity and evidential rigor', 'consultancy'); ?></li>
                        <li><?php esc_html_e('Confidentiality and client care', 'consultancy'); ?></li>
                        <li><?php esc_html_e('Practical pathways to implementation', 'consultancy'); ?></li>
                        <li><?php esc_html_e('Service to communities and institutions', 'consultancy'); ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
