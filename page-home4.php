<?php
/**
 * Front page template (Version 4).
 *
 * @package Consultancy
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

$services_url     = consultancy_get_page_url('services', '/services/');
$booking_url      = consultancy_get_page_url('booking', '/booking/');
$testimonials_url = consultancy_get_page_url('testimonials', '/testimonials/');
$books_url        = consultancy_get_page_url('books', '/books/');
$blog_url         = consultancy_get_blog_url();
?>
<link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/home4-corporate.css'); ?>">

<div class="corp4-page-wrapper">

<header class="corp4-hero">
    <div class="container-xl">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-2 order-lg-1" data-corp4-reveal>
                <h1 class="fw-bold mb-4"><?php esc_html_e('Excellence in Shariah Consultancy & Islamic Finance', 'consultancy'); ?></h1>
                <p class="lead text-dark-emphasis mb-5">
                    <?php esc_html_e('Expert guidance delivered with scholarly authority and professional rigor. Specializing in Islamic estate planning, finance, fintech, and advanced seminars for a global clientele.', 'consultancy'); ?>
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="<?php echo esc_url($booking_url); ?>" class="btn corp4-btn-brand"><?php esc_html_e('Book a Consultation', 'consultancy'); ?></a>
                    <a href="<?php echo esc_url($services_url); ?>" class="btn corp4-btn-outline"><?php esc_html_e('Explore Services', 'consultancy'); ?></a>
                </div>
            </div>
            <div class="col-lg-5 offset-lg-1 order-1 order-lg-2" data-corp4-reveal>
                <div class="corp4-hero-img-wrap">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=800&q=80" alt="Shaykh Ibrahim" />
                </div>
            </div>
        </div>
    </div>
</header>

<section class="corp4-intro" data-corp4-reveal>
    <div class="container-xl">
        <p>
            <?php esc_html_e('“Lote Tree Consultancy is dedicated to providing dependable, rigorous, and highly practical Shariah guidance, bridging the profound depth of classical Islamic scholarship with the precise demands of the modern financial sector.”', 'consultancy'); ?>
        </p>
    </div>
</section>

<section class="corp4-section-space corp4-bg-warm corp4-tree-bg">
    <div class="container-xl">
        <h2 class="corp4-section-title" data-corp4-reveal><?php esc_html_e('Core Services', 'consultancy'); ?></h2>
        <div class="row g-4 mt-2">
            <!-- 1 -->
            <div class="col-md-6 col-lg-4" data-corp4-reveal>
                <div class="corp4-service-card">
                    <div class="icon-wrap"><i class="bi bi-bank"></i></div>
                    <h3><?php esc_html_e('Islamic Finance', 'consultancy'); ?></h3>
                    <p class="mb-4 text-dark-emphasis"><?php esc_html_e('Shariah advisory and compliance for financial institutions navigating complex markets.', 'consultancy'); ?></p>
                    <a href="<?php echo esc_url($services_url . '#finance'); ?>" class="fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;"><?php esc_html_e('Learn More', 'consultancy'); ?></a>
                </div>
            </div>
            <!-- 2 -->
            <div class="col-md-6 col-lg-4" data-corp4-reveal>
                <div class="corp4-service-card">
                    <div class="icon-wrap"><i class="bi bi-shield-check"></i></div>
                    <h3><?php esc_html_e('Estate Planning', 'consultancy'); ?></h3>
                    <p class="mb-4 text-dark-emphasis"><?php esc_html_e('Confidential Islamic inheritance consultation and will structuring for absolute peace of mind.', 'consultancy'); ?></p>
                    <a href="<?php echo esc_url($services_url . '#estate-planning'); ?>" class="fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;"><?php esc_html_e('Learn More', 'consultancy'); ?></a>
                </div>
            </div>
            <!-- 3 -->
            <div class="col-md-6 col-lg-4" data-corp4-reveal>
                <div class="corp4-service-card">
                    <div class="icon-wrap"><i class="bi bi-cpu"></i></div>
                    <h3><?php esc_html_e('Islamic Fintech', 'consultancy'); ?></h3>
                    <p class="mb-4 text-dark-emphasis"><?php esc_html_e('Expert consultation ensuring technological innovation strictly adheres to Shariah principles.', 'consultancy'); ?></p>
                    <a href="<?php echo esc_url($services_url . '#fintech'); ?>" class="fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;"><?php esc_html_e('Learn More', 'consultancy'); ?></a>
                </div>
            </div>
            <!-- 4 -->
            <div class="col-md-6 col-lg-4" data-corp4-reveal>
                <div class="corp4-service-card">
                    <div class="icon-wrap"><i class="bi bi-journal-check"></i></div>
                    <h3><?php esc_html_e('Research & Fatwa', 'consultancy'); ?></h3>
                    <p class="mb-4 text-dark-emphasis"><?php esc_html_e('In-depth, scholarly judgments and formal research on contemporary commercial practices.', 'consultancy'); ?></p>
                    <a href="<?php echo esc_url($services_url . '#research'); ?>" class="fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;"><?php esc_html_e('Learn More', 'consultancy'); ?></a>
                </div>
            </div>
            <!-- 5 -->
            <div class="col-md-6 col-lg-4" data-corp4-reveal>
                <div class="corp4-service-card">
                    <div class="icon-wrap"><i class="bi bi-people"></i></div>
                    <h3><?php esc_html_e('Workshops & Seminars', 'consultancy'); ?></h3>
                    <p class="mb-4 text-dark-emphasis"><?php esc_html_e('Engaging educational sessions tailored for institutions, businesses, and community groups.', 'consultancy'); ?></p>
                    <a href="<?php echo esc_url($services_url . '#workshops'); ?>" class="fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;"><?php esc_html_e('Learn More', 'consultancy'); ?></a>
                </div>
            </div>
            <!-- 6 -->
            <div class="col-md-6 col-lg-4" data-corp4-reveal>
                <div class="corp4-service-card">
                    <div class="icon-wrap"><i class="bi bi-mic"></i></div>
                    <h3><?php esc_html_e('Invite as a Speaker', 'consultancy'); ?></h3>
                    <p class="mb-4 text-dark-emphasis"><?php esc_html_e('Book Shaykh Ibrahim for keynote addresses and specialized panels globally.', 'consultancy'); ?></p>
                    <a href="<?php echo esc_url($services_url . '#speaking'); ?>" class="fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;"><?php esc_html_e('Learn More', 'consultancy'); ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="corp4-section-space">
    <div class="container-xl">
        <div class="d-flex justify-content-between align-items-end mb-5" data-corp4-reveal>
            <h2 class="corp4-section-title mb-0 text-start"><?php esc_html_e('Client Testimonials', 'consultancy'); ?></h2>
            <a href="<?php echo esc_url($testimonials_url); ?>" class="btn corp4-btn-outline d-none d-md-inline-block"><?php esc_html_e('Read All Reviews', 'consultancy'); ?></a>
        </div>
        
        <div class="corp4-testimonial-slider owl-carousel owl-theme" data-corp4-reveal>
            <div class="corp4-testimonial-card h-100">
                <div class="stars">★★★★★</div>
                <blockquote class="mb-4"><?php esc_html_e('The estate planning consultation brought complete peace of mind to our family. Exceptional clarity and professionalism.', 'consultancy'); ?></blockquote>
                <p class="mb-0 text-uppercase fw-bold" style="letter-spacing: 1px; font-size: 0.85rem;"><?php esc_html_e('S. Khan', 'consultancy'); ?><br><span class="fw-normal text-secondary"><?php esc_html_e('Healthcare Professional, Australia', 'consultancy'); ?></span></p>
            </div>
            <div class="corp4-testimonial-card h-100">
                <div class="stars">★★★★★</div>
                <blockquote class="mb-4"><?php esc_html_e('Our organisation needed practical Shariah guidance with commercial awareness. The advice was precise, balanced, and easy to implement.', 'consultancy'); ?></blockquote>
                <p class="mb-0 text-uppercase fw-bold" style="letter-spacing: 1px; font-size: 0.85rem;"><?php esc_html_e('F. Mansour', 'consultancy'); ?><br><span class="fw-normal text-secondary"><?php esc_html_e('Product Director, France', 'consultancy'); ?></span></p>
            </div>
            <div class="corp4-testimonial-card h-100">
                <div class="stars">★★★★★</div>
                <blockquote class="mb-4"><?php esc_html_e('The guidance was both academically robust and practically implementable. We felt confident in every decision that followed.', 'consultancy'); ?></blockquote>
                <p class="mb-0 text-uppercase fw-bold" style="letter-spacing: 1px; font-size: 0.85rem;"><?php esc_html_e('A. Rahman', 'consultancy'); ?><br><span class="fw-normal text-secondary"><?php esc_html_e('Solicitor, United Kingdom', 'consultancy'); ?></span></p>
            </div>
        </div>
    </div>
</section>

<section class="corp4-section-space corp4-bg-warm">
    <div class="container-xl">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-corp4-reveal>
                <img src="https://images.unsplash.com/photo-1589829085413-56de8ae18c73?auto=format&fit=crop&w=800&q=80" alt="Books" class="img-fluid rounded shadow-sm" />
            </div>
            <div class="col-lg-6 offset-lg-1" data-corp4-reveal>
                <h2 class="corp4-section-title text-start mb-4"><?php esc_html_e('Featured Publications', 'consultancy'); ?></h2>
                <h3 class="h4 mb-3" style="font-family: var(--corp4-font-body); font-weight: 700; color: var(--corp4-text);"><?php esc_html_e('Islamic Wealth, Legacy, and Responsibility', 'consultancy'); ?></h3>
                <p class="mb-4"><?php esc_html_e('A comprehensive exploration of wealth preservation, ethical inheritance, and the overarching responsibilities tied to Islamic estate planning in contemporary society.', 'consultancy'); ?></p>
                <div class="d-flex gap-3">
                    <a href="#" class="btn corp4-btn-brand"><?php esc_html_e('Purchase on Amazon', 'consultancy'); ?></a>
                    <a href="<?php echo esc_url($books_url); ?>" class="btn corp4-btn-outline"><?php esc_html_e('View All Books', 'consultancy'); ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="corp4-section-space">
    <div class="container-xl">
        <div class="d-flex justify-content-between align-items-end mb-5" data-corp4-reveal>
            <h2 class="corp4-section-title mb-0 text-start"><?php esc_html_e('Latest Insights', 'consultancy'); ?></h2>
            <a href="<?php echo esc_url($blog_url); ?>" class="btn corp4-btn-outline d-none d-md-inline-block"><?php esc_html_e('Read Blog', 'consultancy'); ?></a>
        </div>
        <div class="row g-4">
            <?php
            $front_posts = new WP_Query(
                array(
                    'post_type'           => 'post',
                    'posts_per_page'      => 3,
                    'ignore_sticky_posts' => true,
                )
            );
            ?>
            <?php if ($front_posts->have_posts()) : ?>
                <?php while ($front_posts->have_posts()) : $front_posts->the_post(); ?>
                    <div class="col-lg-4" data-corp4-reveal>
                        <article class="h-100 border-0">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('large', array('class' => 'w-100 rounded-top', 'style' => 'height: 240px; object-fit: cover;')); ?>
                            <?php else : ?>
                                <img
                                    src="https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1000&q=80"
                                    class="w-100 rounded-top"
                                    style="height: 240px; object-fit: cover;"
                                    alt="Article"
                                />
                            <?php endif; ?>
                            <div class="pt-4">
                                <p class="small text-uppercase fw-bold mb-2" style="color: var(--corp4-primary); letter-spacing: 1px;"><?php echo esc_html(get_the_date()); ?></p>
                                <h3 class="h4 mb-3"><a href="<?php the_permalink(); ?>" class="text-decoration-none" style="color: var(--corp4-primary-dark);"><?php the_title(); ?></a></h3>
                                <a href="<?php the_permalink(); ?>" class="fw-bold text-uppercase" style="font-size: 0.8rem; letter-spacing: 1px;"><?php esc_html_e('Read Article', 'consultancy'); ?> &rarr;</a>
                            </div>
                        </article>
                    </div>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <div class="col-12" data-corp4-reveal>
                    <div class="p-4 bg-light rounded text-center">
                        <p class="mb-0"><?php esc_html_e('Insights and articles will appear here shortly.', 'consultancy'); ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="corp4-section-space corp4-bg-warm">
    <div class="container-xl">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6" data-corp4-reveal>
                <h2 class="corp4-section-title text-start mb-4"><?php esc_html_e('Connect & Media', 'consultancy'); ?></h2>
                <p class="lead mb-4"><?php esc_html_e('Stay updated with weekly reflections, practical guidance, and notifications about upcoming seminars by following Lote Tree Consultancy.', 'consultancy'); ?></p>
                <div class="d-flex gap-3">
                    <a href="#" class="corp4-social-link" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="corp4-social-link" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                    <a href="#" class="corp4-social-link" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="corp4-social-link" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-6" data-corp4-reveal>
                <div class="ratio ratio-16x9 rounded overflow-hidden shadow-sm">
                    <iframe src="https://www.youtube.com/embed/aqz-KE-bpKQ" title="YouTube video" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="corp4-section-space text-center" data-corp4-reveal>
    <div class="container-xl">
        <h2 class="corp4-section-title mb-4"><?php esc_html_e('Ready to Secure Your Appointment?', 'consultancy'); ?></h2>
        <p class="lead mb-5 mx-auto" style="max-width: 650px;">
            <?php esc_html_e('Experience clear, confidential, and professional Shariah guidance. Schedule directly online with transparent pricing.', 'consultancy'); ?>
        </p>
        <a href="<?php echo esc_url($booking_url); ?>" class="btn corp4-btn-brand btn-lg" style="padding: 18px 45px; font-size: 1rem;"><?php esc_html_e('Book Your Consultation Now', 'consultancy'); ?></a>
    </div>
</section>

</div><!-- /.corp4-page-wrapper -->

<script src="<?php echo esc_url(get_template_directory_uri() . '/assets/js/home4-corporate.js'); ?>"></script>
<?php
get_footer();
