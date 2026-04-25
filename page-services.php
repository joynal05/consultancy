<?php
/**
 * Services page template.
 *
 * @package Consultancy
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
$booking_url = consultancy_get_page_url('booking', '/booking/');
?>
<header class="py-5">
    <div class="container-xl">
        <h1 class="display-5" data-reveal><?php esc_html_e('Services', 'consultancy'); ?></h1>
        <p class="lead mb-0"><?php esc_html_e('Each service includes clear scope, audience, process, and direct booking access.', 'consultancy'); ?></p>
    </div>
</header>

<section class="pb-5">
    <div class="container-xl">
        <div class="row g-4">
            <div id="estate-planning" class="col-lg-6" data-reveal>
                <article class="ltc-soft-card p-4 h-100">
                    <h2 class="h4" data-reveal><?php esc_html_e('Islamic Estate Planning', 'consultancy'); ?></h2>
                    <p><strong><?php esc_html_e('Who it is for:', 'consultancy'); ?></strong> <?php esc_html_e('Families and individuals seeking Shariah-compliant legacy planning.', 'consultancy'); ?></p>
                    <a href="<?php echo esc_url($booking_url); ?>" class="btn ltc-btn-outline-brand"><?php esc_html_e('Book Estate Planning', 'consultancy'); ?></a>
                </article>
            </div>
            <div class="col-lg-6" data-reveal>
                <article class="ltc-soft-card p-4 h-100">
                    <h2 class="h4" data-reveal><?php esc_html_e('Islamic Inheritance Consultation', 'consultancy'); ?></h2>
                    <p><strong><?php esc_html_e('Who it is for:', 'consultancy'); ?></strong> <?php esc_html_e('Families managing inheritance distribution and legal coordination.', 'consultancy'); ?></p>
                    <a href="<?php echo esc_url($booking_url); ?>" class="btn ltc-btn-outline-brand"><?php esc_html_e('Book Inheritance Consultation', 'consultancy'); ?></a>
                </article>
            </div>
            <div id="finance" class="col-lg-6" data-reveal>
                <article class="ltc-soft-card p-4 h-100">
                    <h2 class="h4" data-reveal><?php esc_html_e('Islamic Finance (Shariah Advisory)', 'consultancy'); ?></h2>
                    <p><strong><?php esc_html_e('Who it is for:', 'consultancy'); ?></strong> <?php esc_html_e('Professionals, firms, and institutions requiring compliance guidance.', 'consultancy'); ?></p>
                    <a href="<?php echo esc_url($booking_url); ?>" class="btn ltc-btn-outline-brand"><?php esc_html_e('Book Finance Advisory', 'consultancy'); ?></a>
                </article>
            </div>
            <div id="speaking" class="col-lg-6" data-reveal>
                <article class="ltc-soft-card p-4 h-100">
                    <h2 class="h4" data-reveal><?php esc_html_e('Invite as a Speaker', 'consultancy'); ?></h2>
                    <p><strong><?php esc_html_e('Who it is for:', 'consultancy'); ?></strong> <?php esc_html_e('Conferences, universities, masajid, and industry events.', 'consultancy'); ?></p>
                    <a href="<?php echo esc_url($booking_url); ?>" class="btn ltc-btn-outline-brand"><?php esc_html_e('Invite to Speak', 'consultancy'); ?></a>
                </article>
            </div>
            <div class="col-lg-12" data-reveal>
                <article class="ltc-soft-card p-4">
                    <h2 class="h4" data-reveal><?php esc_html_e('Research & Fatwa', 'consultancy'); ?></h2>
                    <p><strong><?php esc_html_e('Who it is for:', 'consultancy'); ?></strong> <?php esc_html_e('Legal teams, institutions, and complex personal cases requiring scholarly judgement.', 'consultancy'); ?></p>
                    <a href="<?php echo esc_url($booking_url); ?>" class="btn ltc-btn-outline-brand"><?php esc_html_e('Submit Research Request', 'consultancy'); ?></a>
                </article>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
