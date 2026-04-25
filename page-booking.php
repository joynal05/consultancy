<?php
/**
 * Booking page template.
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
        <h1 class="display-5" data-reveal><?php esc_html_e('Booking & Appointments', 'consultancy'); ?></h1>
        <p class="lead mb-0"><?php esc_html_e('Select a service, choose a slot, and complete your booking workflow.', 'consultancy'); ?></p>
    </div>
</header>

<section class="pb-5">
    <div class="container-xl">
        <div class="row g-4">
            <div class="col-lg-4" data-reveal>
                <div class="ltc-soft-card p-4 h-100">
                    <h2 class="h5" data-reveal><?php esc_html_e('Service Pricing', 'consultancy'); ?></h2>
                    <ul class="mb-0">
                        <li><?php esc_html_e('1:1 Consultation (60 min): GBP 180', 'consultancy'); ?></li>
                        <li><?php esc_html_e('Islamic Estate Planning: From GBP 350', 'consultancy'); ?></li>
                        <li><?php esc_html_e('Public Speaking Booking: GBP 500 deposit', 'consultancy'); ?></li>
                        <li><?php esc_html_e('Workshop / Seminar: Custom Quote', 'consultancy'); ?></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-8" data-reveal>
                <div class="ltc-soft-card p-4">
                    <h2 class="h4 mb-3" data-reveal><?php esc_html_e('Booking Form', 'consultancy'); ?></h2>
                    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                        <?php the_content(); ?>
                    <?php endwhile; endif; ?>
                    <p class="mb-3 text-dark-emphasis"><?php esc_html_e('Tip: Add your booking plugin shortcode in this page content to replace this placeholder area.', 'consultancy'); ?></p>
                    <label class="form-label"><?php esc_html_e('Selected Time Slot', 'consultancy'); ?></label>
                    <input id="ltc-selectedSlot" type="text" class="form-control mb-3" placeholder="Select a slot below" readonly />
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="ltc-booking-slot" data-slot="Mon 10:00 AM">Mon 10:00 AM</button>
                        <button type="button" class="ltc-booking-slot" data-slot="Mon 2:00 PM">Mon 2:00 PM</button>
                        <button type="button" class="ltc-booking-slot" data-slot="Tue 11:30 AM">Tue 11:30 AM</button>
                        <button type="button" class="ltc-booking-slot" data-slot="Wed 1:00 PM">Wed 1:00 PM</button>
                        <button type="button" class="ltc-booking-slot" data-slot="Thu 4:00 PM">Thu 4:00 PM</button>
                        <button type="button" class="ltc-booking-slot" data-slot="Fri 9:30 AM">Fri 9:30 AM</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 ltc-bg-warm">
    <div class="container-xl">
        <div class="row g-4">
            <div class="col-lg-6" data-reveal>
                <h2 class="ltc-section-title" data-reveal><?php esc_html_e('Automated Notifications', 'consultancy'); ?></h2>
                <ul>
                    <li><?php esc_html_e('Client booking confirmation email with summary and next steps', 'consultancy'); ?></li>
                    <li><?php esc_html_e('Internal alert email for each new booking and inquiry', 'consultancy'); ?></li>
                    <li><?php esc_html_e('Optional reminder emails 24 hours before appointments', 'consultancy'); ?></li>
                </ul>
            </div>
            <div class="col-lg-6" data-reveal>
                <h2 class="ltc-section-title" data-reveal><?php esc_html_e('CRM-Ready Admin Notes', 'consultancy'); ?></h2>
                <ul>
                    <li><?php esc_html_e('All bookings and contact submissions stored as contact records', 'consultancy'); ?></li>
                    <li><?php esc_html_e('Calendar status view: confirmed, pending, completed, cancelled', 'consultancy'); ?></li>
                    <li><?php esc_html_e('CSV export support for contacts and bookings', 'consultancy'); ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
