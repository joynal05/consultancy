<?php
/**
 * Testimonials page template.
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
        <h1 class="display-5" data-reveal><?php esc_html_e('Client Testimonials', 'consultancy'); ?></h1>
        <p class="lead mb-0"><?php esc_html_e('Trusted by professionals, institutions, and families across multiple countries.', 'consultancy'); ?></p>
    </div>
</header>

<section class="pb-5">
    <div class="container-xl">
        <div class="row g-4">
            <div class="col-lg-4" data-reveal>
                <article class="ltc-soft-card p-4 h-100">
                    <div class="ltc-stars">★★★★★</div>
                    <p class="mt-2"><?php esc_html_e('Structured, deeply informed, and highly practical. Exactly what we needed for our institutional project.', 'consultancy'); ?></p>
                    <p class="mb-0"><strong><?php esc_html_e('M. Ali', 'consultancy'); ?></strong><br /><?php esc_html_e('Head of Compliance, United Kingdom', 'consultancy'); ?></p>
                </article>
            </div>
            <div class="col-lg-4" data-reveal>
                <article class="ltc-soft-card p-4 h-100">
                    <div class="ltc-stars">★★★★★</div>
                    <p class="mt-2"><?php esc_html_e('The inheritance consultation resolved months of uncertainty with clarity and compassion.', 'consultancy'); ?></p>
                    <p class="mb-0"><strong><?php esc_html_e('R. Ahmed', 'consultancy'); ?></strong><br /><?php esc_html_e('Family Advisor, United States', 'consultancy'); ?></p>
                </article>
            </div>
            <div class="col-lg-4" data-reveal>
                <article class="ltc-soft-card p-4 h-100">
                    <div class="ltc-stars">★★★★★</div>
                    <p class="mt-2"><?php esc_html_e('A compelling and balanced workshop. Participants consistently praised both depth and accessibility.', 'consultancy'); ?></p>
                    <p class="mb-0"><strong><?php esc_html_e('N. Karim', 'consultancy'); ?></strong><br /><?php esc_html_e('Community Director, Australia', 'consultancy'); ?></p>
                </article>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
