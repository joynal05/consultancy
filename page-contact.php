<?php
/**
 * Contact page template.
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
        <h1 class="display-5" data-reveal><?php esc_html_e('Contact', 'consultancy'); ?></h1>
        <p class="lead mb-0"><?php esc_html_e('Send an enquiry and our team will respond promptly.', 'consultancy'); ?></p>
    </div>
</header>

<section class="pb-5">
    <div class="container-xl">
        <div class="row g-4">
            <div class="col-lg-7" data-reveal>
                <div class="ltc-soft-card p-4">
                    <h2 class="h4 mb-3" data-reveal><?php esc_html_e('Contact Form', 'consultancy'); ?></h2>
                    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                        <?php the_content(); ?>
                    <?php endwhile; endif; ?>
                    <p class="mb-0 text-dark-emphasis"><?php esc_html_e('Tip: Add a form plugin shortcode in this page content to replace this placeholder area.', 'consultancy'); ?></p>
                </div>
            </div>
            <div class="col-lg-5" data-reveal>
                <div class="ltc-soft-card p-4 h-100">
                    <h2 class="h5" data-reveal><?php esc_html_e('Contact Details', 'consultancy'); ?></h2>
                    <ul class="list-unstyled ltc-contact-info mb-4">
                        <li><strong><?php esc_html_e('Email:', 'consultancy'); ?></strong> info@lotetreeconsultancy.com</li>
                        <li><strong><?php esc_html_e('Phone / WhatsApp:', 'consultancy'); ?></strong> +44 (0)20 0000 0000</li>
                        <li><strong><?php esc_html_e('Primary Jurisdiction:', 'consultancy'); ?></strong> <?php esc_html_e('United Kingdom', 'consultancy'); ?></li>
                    </ul>
                    <p class="mb-0"><?php esc_html_e('Form submissions can be saved in WordPress and forwarded via SMTP plugins.', 'consultancy'); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
