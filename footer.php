<?php
/**
 * Theme footer.
 *
 * @package Consultancy
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<footer class="ltc-footer py-5">
    <div class="container-xl">
        <div class="row g-4">
            <div class="col-lg-4">
                <h3 class="h5 text-light mb-2"><?php bloginfo('name'); ?></h3>
                <p class="mb-0">
                    <?php esc_html_e('Professional Shariah consultancy for individuals, institutions, and global clients.', 'consultancy'); ?>
                </p>
            </div>
            <div class="col-lg-4">
                <h4 class="h6 text-uppercase"><?php esc_html_e('Quick Links', 'consultancy'); ?></h4>
                <ul class="list-unstyled mb-0">
                    <li><a href="<?php echo esc_url(consultancy_get_page_url('about', '/about/')); ?>"><?php esc_html_e('About', 'consultancy'); ?></a></li>
                    <li><a href="<?php echo esc_url(consultancy_get_page_url('services', '/services/')); ?>"><?php esc_html_e('Services', 'consultancy'); ?></a></li>
                    <li><a href="<?php echo esc_url(consultancy_get_page_url('books', '/books/')); ?>"><?php esc_html_e('Books & Publications', 'consultancy'); ?></a></li>
                    <li><a href="<?php echo esc_url(consultancy_get_page_url('booking', '/booking/')); ?>"><?php esc_html_e('Booking', 'consultancy'); ?></a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h4 class="h6 text-uppercase"><?php esc_html_e('Connect', 'consultancy'); ?></h4>
                <div class="ltc-social-links d-flex gap-2 mb-3">
                    <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    <a href="#" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                </div>
                <p class="mb-0">&copy; <?php echo esc_html(date_i18n('Y')); ?> <?php bloginfo('name'); ?></p>
            </div>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
