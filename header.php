<?php
/**
 * Theme header.
 *
 * @package Consultancy
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<nav class="navbar navbar-expand-lg sticky-top py-3">
    <div class="container-xl">
        <a class="navbar-brand ltc-brand-font fw-bold" href="<?php echo esc_url(home_url('/')); ?>">
            <?php bloginfo('name'); ?>
        </a>
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNav"
            aria-controls="mainNav"
            aria-expanded="false"
            aria-label="<?php esc_attr_e('Toggle navigation', 'consultancy'); ?>"
        >
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'header_menu',
                    'menu_class'     => 'navbar-nav ms-auto align-items-lg-center gap-lg-2',
                    'container'      => false,
                    'depth'          => 2,
                    'fallback_cb'    => 'consultancy_primary_menu_fallback',
                )
            );
            ?>
            <div class="ms-lg-2 mt-3 mt-lg-0">
                <a class="btn ltc-btn-brand px-4" href="<?php echo esc_url(consultancy_get_page_url('booking', '/booking/')); ?>">
                    <?php esc_html_e('Book a Consultation', 'consultancy'); ?>
                </a>
            </div>
        </div>
    </div>
</nav>
