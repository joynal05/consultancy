<?php
/**
 * Front page template.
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
<header class="hero">
    <img
        class="hero-img"
        src="https://blogs.worldbank.org/content/dam/sites/blogs/img/detail/mgr/shutterstock_1615256227.jpg"
        alt="Professional portrait setting"
    />
    <div class="container-xl hero-content py-5">
        <div class="row">
            <div class="col-lg-7" data-reveal>
                <p class="text-uppercase fw-semibold text-secondary"><?php esc_html_e('Islamic Finance Training & Advisory', 'consultancy'); ?></p>
                <h1 class="display-4 fw-bold mb-3"><?php esc_html_e('Shariah Guidance Rooted in Scholarship and Practical Clarity', 'consultancy'); ?></h1>
                <p class="lead text-dark-emphasis mb-4">
                    <?php esc_html_e('Trusted consultancy across Islamic finance, estate planning, fintech, research, and public speaking, serving clients in the UK, Australia, France, and the United States.', 'consultancy'); ?>
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="<?php echo esc_url($booking_url); ?>" class="btn btn-brand btn-lg"><?php esc_html_e('Book a Consultation', 'consultancy'); ?></a>
                    <a href="<?php echo esc_url($services_url); ?>" class="btn btn-outline-brand btn-lg"><?php esc_html_e('Explore Services', 'consultancy'); ?></a>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="py-5">
    <div class="container-xl">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6" data-reveal>
                <h2 class="section-title"><?php esc_html_e('A Scholarly Mission with Contemporary Relevance', 'consultancy'); ?></h2>
                <p>
                    <?php esc_html_e('Lote Tree Consultancy Ltd supports individuals, families, businesses, and institutions seeking dependable, rigorous, and practical Shariah guidance.', 'consultancy'); ?>
                </p>
                <p class="quote-box mb-0">
                    <?php esc_html_e('Whoever remains mindful of Allah, He will make a way out for them.', 'consultancy'); ?>
                </p>
            </div>
            <div class="col-lg-6" data-reveal>
                <div class="soft-card p-4">
                    <h3 class="h4 mb-3"><?php esc_html_e('Why Clients Choose Lote Tree', 'consultancy'); ?></h3>
                    <ul class="mb-0">
                        <li><?php esc_html_e('Senior-level Shariah expertise with international advisory experience', 'consultancy'); ?></li>
                        <li><?php esc_html_e('Clear, confidential consultation process for sensitive matters', 'consultancy'); ?></li>
                        <li><?php esc_html_e('Personalized recommendations aligned with Islamic principles', 'consultancy'); ?></li>
                        <li><?php esc_html_e('Structured pathways from inquiry to implementation', 'consultancy'); ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-warm">
    <div class="container-xl">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
            <h2 class="section-title mb-0"><?php esc_html_e('Core Services', 'consultancy'); ?></h2>
            <a href="<?php echo esc_url($services_url); ?>" class="btn btn-outline-brand"><?php esc_html_e('View All Services', 'consultancy'); ?></a>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-xl-4" data-reveal>
                <a class="text-decoration-none" href="<?php echo esc_url($services_url . '#estate-planning'); ?>">
                    <article class="soft-card p-4 h-100">
                        <span class="icon-badge mb-3"><i class="bi bi-shield-check"></i></span>
                        <h3 class="h5"><?php esc_html_e('Islamic Estate Planning', 'consultancy'); ?></h3>
                        <p class="text-dark-emphasis mb-0"><?php esc_html_e('Shariah-compliant wills and legacy structures for family security.', 'consultancy'); ?></p>
                    </article>
                </a>
            </div>
            <div class="col-md-6 col-xl-4" data-reveal>
                <a class="text-decoration-none" href="<?php echo esc_url($services_url . '#finance'); ?>">
                    <article class="soft-card p-4 h-100">
                        <span class="icon-badge mb-3"><i class="bi bi-bank"></i></span>
                        <h3 class="h5"><?php esc_html_e('Islamic Finance Advisory', 'consultancy'); ?></h3>
                        <p class="text-dark-emphasis mb-0"><?php esc_html_e('Product review, compliance guidance, and strategic Shariah consultation.', 'consultancy'); ?></p>
                    </article>
                </a>
            </div>
            <div class="col-md-6 col-xl-4" data-reveal>
                <a class="text-decoration-none" href="<?php echo esc_url($services_url . '#speaking'); ?>">
                    <article class="soft-card p-4 h-100">
                        <span class="icon-badge mb-3"><i class="bi bi-mic"></i></span>
                        <h3 class="h5"><?php esc_html_e('Workshops & Public Speaking', 'consultancy'); ?></h3>
                        <p class="text-dark-emphasis mb-0"><?php esc_html_e('Seminars and keynote sessions for institutions, teams, and events.', 'consultancy'); ?></p>
                    </article>
                </a>
            </div>
        </div>
    </div>
</section>

<div class="tree-divider"></div>

<section class="py-5">
    <div class="container-xl">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7" data-reveal>
                <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-3">
                    <h2 class="section-title mb-0"><?php esc_html_e('Client Testimonials', 'consultancy'); ?></h2>
                    <a class="btn btn-outline-brand btn-sm" href="<?php echo esc_url($testimonials_url); ?>"><?php esc_html_e('View all', 'consultancy'); ?></a>
                </div>
                <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="soft-card p-4">
                                <p class="mb-2"><?php esc_html_e('The guidance was both academically robust and practically implementable. We felt confident in every decision that followed.', 'consultancy'); ?></p>
                                <div class="stars">★★★★★</div>
                                <p class="mb-0 mt-2"><strong><?php esc_html_e('A. Rahman', 'consultancy'); ?></strong>, <?php esc_html_e('Solicitor, United Kingdom', 'consultancy'); ?></p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="soft-card p-4">
                                <p class="mb-2"><?php esc_html_e('Exceptional clarity and professionalism. The estate planning consultation brought complete peace of mind to our family.', 'consultancy'); ?></p>
                                <div class="stars">★★★★★</div>
                                <p class="mb-0 mt-2"><strong><?php esc_html_e('S. Khan', 'consultancy'); ?></strong>, <?php esc_html_e('Healthcare Professional, Australia', 'consultancy'); ?></p>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden"><?php esc_html_e('Previous', 'consultancy'); ?></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden"><?php esc_html_e('Next', 'consultancy'); ?></span>
                    </button>
                </div>
            </div>
            <div class="col-lg-5" data-reveal>
                <h3 class="h4 mb-3"><?php esc_html_e('Featured Publication', 'consultancy'); ?></h3>
                <article class="soft-card p-3">
                    <img
                        src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=900&q=80"
                        class="book-cover w-100 mb-3"
                        style="height: 260px"
                        alt="Featured publication"
                    />
                    <h4 class="h5"><?php esc_html_e('Foundations of Contemporary Islamic Finance', 'consultancy'); ?></h4>
                    <p class="mb-3"><?php esc_html_e('A practical and scholarly guide for advisors, institutions, and students of Islamic finance.', 'consultancy'); ?></p>
                    <a href="<?php echo esc_url($books_url); ?>" class="btn btn-brand"><?php esc_html_e('View Publications', 'consultancy'); ?></a>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-warm">
    <div class="container-xl">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
            <h2 class="section-title mb-0"><?php esc_html_e('Latest Articles', 'consultancy'); ?></h2>
            <a href="<?php echo esc_url($blog_url); ?>" class="btn btn-outline-brand"><?php esc_html_e('Read More', 'consultancy'); ?></a>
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
                    <div class="col-lg-4" data-reveal>
                        <article class="soft-card article-card h-100">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('large', array('class' => 'w-100', 'style' => 'height: 220px')); ?>
                            <?php else : ?>
                                <img
                                    src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1000&q=80"
                                    class="w-100"
                                    style="height: 220px"
                                    alt="Article"
                                />
                            <?php endif; ?>
                            <div class="p-4">
                                <p class="small text-uppercase text-secondary mb-1"><?php echo esc_html(get_the_date()); ?></p>
                                <h3 class="h5"><?php the_title(); ?></h3>
                                <a href="<?php the_permalink(); ?>" class="link-dark"><?php esc_html_e('Continue reading', 'consultancy'); ?></a>
                            </div>
                        </article>
                    </div>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <div class="col-12" data-reveal>
                    <div class="soft-card p-4">
                        <p class="mb-0"><?php esc_html_e('No articles yet. Publish your first post to populate this section.', 'consultancy'); ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container-xl">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7" data-reveal>
                <h2 class="section-title"><?php esc_html_e('Follow Lote Tree Consultancy', 'consultancy'); ?></h2>
                <p class="mb-4"><?php esc_html_e('Stay connected for upcoming seminars, weekly reflections, and practical guidance in Islamic finance and estate planning.', 'consultancy'); ?></p>
                <div class="d-flex gap-3 fs-4">
                    <a href="#" class="link-dark" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="link-dark" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                    <a href="#" class="link-dark" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="link-dark" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-5" data-reveal>
                <div class="ratio ratio-16x9 soft-card p-2">
                    <iframe src="https://www.youtube.com/embed/aqz-KE-bpKQ" title="YouTube video" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-warm">
    <div class="container-xl text-center" data-reveal>
        <h2 class="mb-3"><?php esc_html_e('Begin Your Consultation Journey', 'consultancy'); ?></h2>
        <p class="mb-4"><?php esc_html_e('Schedule directly online with transparent pricing and instant confirmation.', 'consultancy'); ?></p>
        <a href="<?php echo esc_url($booking_url); ?>" class="btn btn-brand btn-lg px-5"><?php esc_html_e('Book Now', 'consultancy'); ?></a>
    </div>
</section>

<?php
get_footer();
