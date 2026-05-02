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
<link rel="stylesheet" href="<?php echo esc_url(get_template_directory_uri() . '/assets/css/home2-corporate.css'); ?>">

<div class="corp-page-wrapper">

<header class="corp-hero">
    <img
        class="corp-hero-img"
        src="https://blogs.worldbank.org/content/dam/sites/blogs/img/detail/mgr/shutterstock_1615256227.jpg"
        alt="Professional portrait setting"
    />
    <div class="container-xl corp-hero-content py-5">
        <div class="row">
            <div class="col-lg-7" data-corp-reveal>
                <p class="text-uppercase fw-semibold text-secondary"><?php esc_html_e('Islamic Finance Training & Advisory', 'consultancy'); ?></p>
                <h1 class="display-4 fw-bold mb-3" data-corp-reveal><?php esc_html_e('Authoritative Shariah Guidance for the Modern Financial Sector', 'consultancy'); ?></h1>
                <p class="lead text-dark-emphasis mb-4">
                    <?php esc_html_e('Authoritative Shariah consultancy serving Islamic banks, financial institutions, and fintech companies globally. We provide rigorous, academically robust guidance aligned with contemporary market practices.', 'consultancy'); ?>
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="<?php echo esc_url($booking_url); ?>" class="btn corp-btn-brand btn-lg"><?php esc_html_e('Book a Consultation', 'consultancy'); ?></a>
                    <a href="<?php echo esc_url($services_url); ?>" class="btn corp-btn-outline-brand btn-lg"><?php esc_html_e('Explore Services', 'consultancy'); ?></a>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="corp-section-space">
    <div class="container-xl">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6" data-corp-reveal>
                <h2 class="corp-section-title" data-corp-reveal><?php esc_html_e('A Scholarly Mission with Commercial Relevance', 'consultancy'); ?></h2>
                <p>
                    <?php esc_html_e('Lote Tree Consultancy Ltd provides specialized Shariah advisory services to Islamic banks, financial institutions, and fintech platforms, delivering dependable, rigorous, and commercially viable solutions.', 'consultancy'); ?>
                </p>
                <p class="corp-quote-box mb-0">
                    <?php esc_html_e('Whoever remains mindful of Allah, He will make a way out for them.', 'consultancy'); ?>
                </p>
            </div>
            <div class="col-lg-6" data-corp-reveal>
                <div class="corp-soft-card p-4">
                    <h3 class="h4 mb-3"><?php esc_html_e('Why Institutions Choose Lote Tree', 'consultancy'); ?></h3>
                    <ul class="mb-0" style="padding-left: 1.2rem;">
                        <li class="mb-2"><?php esc_html_e('Senior-level Shariah expertise with international advisory experience', 'consultancy'); ?></li>
                        <li class="mb-2"><?php esc_html_e('Clear, confidential consultation process for sensitive commercial matters', 'consultancy'); ?></li>
                        <li class="mb-2"><?php esc_html_e('Bespoke structural recommendations aligned with classical Shariah principles', 'consultancy'); ?></li>
                        <li><?php esc_html_e('Rigorous framework from product conceptualisation to market implementation', 'consultancy'); ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="corp-section-space corp-bg-warm">
    <div class="container-xl">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
            <h2 class="corp-section-title mb-0" data-corp-reveal><?php esc_html_e('Core Expertise', 'consultancy'); ?></h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-xl-4" data-corp-reveal>
                <a class="text-decoration-none" href="<?php echo esc_url($services_url . '#finance'); ?>">
                    <article class="corp-soft-card p-4 h-100">
                        <span class="corp-icon-badge mb-3"><i class="bi bi-bank"></i></span>
                        <h3 class="h5"><?php esc_html_e('Islamic Finance Advisory', 'consultancy'); ?></h3>
                        <p class="text-dark-emphasis mb-0"><?php esc_html_e('Product review, compliance guidance, and strategic Shariah consultation for financial institutions.', 'consultancy'); ?></p>
                    </article>
                </a>
            </div>
            <div class="col-md-6 col-xl-4" data-corp-reveal>
                <a class="text-decoration-none" href="<?php echo esc_url($services_url . '#estate-planning'); ?>">
                    <article class="corp-soft-card p-4 h-100">
                        <span class="corp-icon-badge mb-3"><i class="bi bi-shield-check"></i></span>
                        <h3 class="h5"><?php esc_html_e('Islamic Estate Planning', 'consultancy'); ?></h3>
                        <p class="text-dark-emphasis mb-0"><?php esc_html_e('Shariah-compliant legacy structures for high-net-worth individuals and family offices.', 'consultancy'); ?></p>
                    </article>
                </a>
            </div>
            <div class="col-md-6 col-xl-4" data-corp-reveal>
                <a class="text-decoration-none" href="<?php echo esc_url($services_url . '#speaking'); ?>">
                    <article class="corp-soft-card p-4 h-100">
                        <span class="corp-icon-badge mb-3"><i class="bi bi-mic"></i></span>
                        <h3 class="h5"><?php esc_html_e('Workshops & Public Speaking', 'consultancy'); ?></h3>
                        <p class="text-dark-emphasis mb-0"><?php esc_html_e('Seminars and keynote sessions tailored for corporate boards, executive teams, and institutional events.', 'consultancy'); ?></p>
                    </article>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="corp-section-space corp-offer-shell">
    <div class="container-xl">
        <div class="row align-items-end g-4 mb-4">
            <div class="col-lg-8" data-corp-reveal>
                <h2 class="corp-section-title mb-3" data-corp-reveal><?php esc_html_e('Our Capabilities', 'consultancy'); ?></h2>
                <p class="lead mb-0"><?php esc_html_e('Specialist Shariah consultancy designed for sustainable growth, institutional confidence, and practical implementation across modern financial markets.', 'consultancy'); ?></p>
            </div>
            <div class="col-lg-4 text-lg-end" data-corp-reveal>
                <a href="<?php echo esc_url($services_url); ?>" class="btn corp-btn-outline-brand"><?php esc_html_e('View All Capabilities', 'consultancy'); ?></a>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-xl-4" data-corp-reveal>
                <article class="corp-soft-card corp-offer-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="corp-offer-number">01</span>
                        <i class="bi bi-bank fs-4 text-secondary"></i>
                    </div>
                    <h3 class="h5"><?php esc_html_e('Islamic Banking', 'consultancy'); ?></h3>
                    <p><?php esc_html_e('Delivering expert Shariah advisory for banks, ensuring regulatory alignment with global Shariah standards, and guiding institutions towards robust, compliant product offerings.', 'consultancy'); ?></p>
                    <a class="corp-offer-link" href="<?php echo esc_url($services_url . '#finance'); ?>"><?php esc_html_e('Discover More', 'consultancy'); ?></a>
                </article>
            </div>
            <div class="col-md-6 col-xl-4" data-corp-reveal>
                <article class="corp-soft-card corp-offer-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="corp-offer-number">02</span>
                        <i class="bi bi-cpu fs-4 text-secondary"></i>
                    </div>
                    <h3 class="h5"><?php esc_html_e('Islamic Fintech', 'consultancy'); ?></h3>
                    <p><?php esc_html_e('Providing rigorous guidance on Shariah compliance for modern fintech applications, ensuring your technological innovations meet classical Islamic jurisprudence standards.', 'consultancy'); ?></p>
                    <a class="corp-offer-link" href="<?php echo esc_url($booking_url); ?>"><?php esc_html_e('Discover More', 'consultancy'); ?></a>
                </article>
            </div>
            <div class="col-md-6 col-xl-4" data-corp-reveal>
                <article class="corp-soft-card corp-offer-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="corp-offer-number">03</span>
                        <i class="bi bi-shield-check fs-4 text-secondary"></i>
                    </div>
                    <h3 class="h5"><?php esc_html_e('Private Client Advisory', 'consultancy'); ?></h3>
                    <p><?php esc_html_e('Specialized Islamic estate planning services assisting high-net-worth individuals and family offices in structuring assets optimally according to Shariah principles.', 'consultancy'); ?></p>
                    <a class="corp-offer-link" href="<?php echo esc_url($services_url . '#estate-planning'); ?>"><?php esc_html_e('Discover More', 'consultancy'); ?></a>
                </article>
            </div>
            <div class="col-md-6 col-xl-4" data-corp-reveal>
                <article class="corp-soft-card corp-offer-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="corp-offer-number">04</span>
                        <i class="bi bi-people fs-4 text-secondary"></i>
                    </div>
                    <h3 class="h5"><?php esc_html_e('Executive Training', 'consultancy'); ?></h3>
                    <p><?php esc_html_e('Offering specialized seminars on Islamic commercial jurisprudence, providing executive teams with practical insights to enhance organizational understanding of Shariah parameters.', 'consultancy'); ?></p>
                    <a class="corp-offer-link" href="<?php echo esc_url($services_url . '#speaking'); ?>"><?php esc_html_e('Discover More', 'consultancy'); ?></a>
                </article>
            </div>
            <div class="col-md-6 col-xl-4" data-corp-reveal>
                <article class="corp-soft-card corp-offer-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="corp-offer-number">05</span>
                        <i class="bi bi-mic fs-4 text-secondary"></i>
                    </div>
                    <h3 class="h5"><?php esc_html_e('Keynote Engagements', 'consultancy'); ?></h3>
                    <p><?php esc_html_e('Invite our scholars to bring authoritative perspectives on ethical investment, Shariah-compliant models, and global financial jurisprudence to your corporate events.', 'consultancy'); ?></p>
                    <a class="corp-offer-link" href="<?php echo esc_url($services_url . '#speaking'); ?>"><?php esc_html_e('Discover More', 'consultancy'); ?></a>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="corp-section-space corp-bg-warm">
    <div class="container-xl">
        <div class="corp-soft-card corp-about-split overflow-hidden">
            <div class="row g-0 align-items-stretch">
                <div class="col-lg-6" data-corp-reveal>
                    <div class="corp-about-copy h-100 d-flex flex-column justify-content-center">
                        <h2 class="corp-section-title" data-corp-reveal><?php esc_html_e('Firm Overview', 'consultancy'); ?></h2>
                        <p><?php esc_html_e('At Lote Tree Consultancy, we specialize in delivering expert, commercially aware guidance on Shariah principles and Islamic finance. Our firm is dedicated to equipping financial institutions, fintech innovators, and private clients with robust compliance frameworks.', 'consultancy'); ?></p>
                        <p class="text-dark-emphasis mb-4"><?php esc_html_e('We bridge the gap between classical scholarly rigor and contemporary financial delivery, empowering clients to operate with absolute confidence.', 'consultancy'); ?></p>
                        <div class="row g-4">
                            <div class="col-sm-6">
                                <div class="corp-about-metric">
                                    <strong><?php esc_html_e('Global Reach', 'consultancy'); ?></strong>
                                    <span><?php esc_html_e('Strategic support for institutions across the UK, Europe, Australia, and the US.', 'consultancy'); ?></span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="corp-about-metric">
                                    <strong><?php esc_html_e('Authoritative', 'consultancy'); ?></strong>
                                    <span><?php esc_html_e('Uncompromising standard of research and highly tailored institutional guidance.', 'consultancy'); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a class="btn corp-btn-brand" href="<?php echo esc_url(consultancy_get_page_url('about', '/about/')); ?>"><?php esc_html_e('Learn About Our Approach', 'consultancy'); ?></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-corp-reveal>
                    <div class="corp-about-photo h-100"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="corp-tree-divider"></div>

<section class="corp-section-space">
    <div class="container-xl">
        <div class="row g-4 align-items-end mb-4">
            <div class="col-lg-8" data-corp-reveal>
                <h2 class="corp-section-title mb-3" data-corp-reveal><?php esc_html_e('Client Feedback', 'consultancy'); ?></h2>
                <p class="lead mb-0"><?php esc_html_e('Insights from financial executives, legal professionals, and institutions who rely on our dependable Shariah guidance.', 'consultancy'); ?></p>
            </div>
            <div class="col-lg-4 text-lg-end" data-corp-reveal>
                <a class="btn corp-btn-outline-brand btn-sm" href="<?php echo esc_url($testimonials_url); ?>"><?php esc_html_e('View all Testimonials', 'consultancy'); ?></a>
            </div>
        </div>
        <div class="corp-testimonial-wrap" data-corp-reveal>
            <div class="corp-testimonial-slider owl-carousel owl-theme">
                <article class="corp-soft-card corp-testimonial-card p-4 h-100">
                    <div class="corp-stars mb-3">★★★★★</div>
                    <p class="mb-3"><?php esc_html_e('The guidance provided was exceptionally well-researched and directly applicable to our structural needs. The commercial awareness displayed was highly impressive.', 'consultancy'); ?></p>
                    <p><strong><?php esc_html_e('A. Rahman', 'consultancy'); ?></strong><br><?php esc_html_e('Partner, UK Legal Practice', 'consultancy'); ?></p>
                </article>
                <article class="corp-soft-card corp-testimonial-card p-4 h-100">
                    <div class="corp-stars mb-3">★★★★★</div>
                    <p class="mb-3"><?php esc_html_e('We required absolute certainty in our private wealth structuring. Lote Tree brought clarity, gravitas, and complete peace of mind to our family office.', 'consultancy'); ?></p>
                    <p><strong><?php esc_html_e('S. Khan', 'consultancy'); ?></strong><br><?php esc_html_e('Private Wealth Client, Australia', 'consultancy'); ?></p>
                </article>
                <article class="corp-soft-card corp-testimonial-card p-4 h-100">
                    <div class="corp-stars mb-3">★★★★★</div>
                    <p class="mb-3"><?php esc_html_e('Our fintech organization needed practical Shariah guidance with a clear understanding of modern markets. The advice was precise, rigorous, and seamless to implement.', 'consultancy'); ?></p>
                    <p><strong><?php esc_html_e('F. Mansour', 'consultancy'); ?></strong><br><?php esc_html_e('Fintech Director, France', 'consultancy'); ?></p>
                </article>
                <article class="corp-soft-card corp-testimonial-card p-4 h-100">
                    <div class="corp-stars mb-3">★★★★★</div>
                    <p class="mb-3"><?php esc_html_e('The executive training was masterful. Our board left with a robust, practical understanding of Islamic finance parameters that directly informs our strategy.', 'consultancy'); ?></p>
                    <p><strong><?php esc_html_e('N. Karim', 'consultancy'); ?></strong><br><?php esc_html_e('Institutional Executive, Australia', 'consultancy'); ?></p>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="corp-section-space corp-bg-warm">
    <div class="container-xl">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
            <h2 class="corp-section-title mb-0" data-corp-reveal><?php esc_html_e('Scholarly Publications', 'consultancy'); ?></h2>
            <a href="<?php echo esc_url($books_url); ?>" class="btn corp-btn-outline-brand"><?php esc_html_e('View All Publications', 'consultancy'); ?></a>
        </div>
    </div>
    <div class="container-xl">
        <div class="corp-soft-card p-4 mb-4" data-corp-reveal>

            <div class="row g-4 align-items-center">
                <div class="col-md-4">
                    <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&amp;fit=crop&amp;w=1000&amp;q=80" class="corp-book-cover w-100" style="height: 310px; object-fit: cover;" alt="Latest publication">
                </div>
                <div class="col-md-8">
                    <p class="small text-uppercase text-secondary mb-2">Featured Latest Publication</p>
                    <h2 class="h3" data-corp-reveal>Islamic Wealth, Legacy, and Responsibility</h2>
                    <p>Comprehensive guidance on preserving wealth ethically, structuring inheritance, and advancing social benefit through principled institutional planning.</p>
                    <a href="#" class="btn corp-btn-brand">Purchase on Amazon</a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4" data-corp-reveal>
                <article class="corp-soft-card p-3 h-100">
                    <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&amp;fit=crop&amp;w=1000&amp;q=80" class="corp-book-cover w-100 mb-3" style="height: 250px; object-fit: cover;" alt="Book cover">
                    <h3 class="h5">Foundations of Contemporary Islamic Finance</h3>
                    <p>Applied frameworks for corporate practitioners, legal teams, and financial advisors.</p>
                    <a href="#" class="btn corp-btn-outline-brand w-100 mt-2">Purchase</a>
                </article>
            </div>
            <div class="col-lg-4" data-corp-reveal>
                <article class="corp-soft-card p-3 h-100">
                    <img src="https://images.unsplash.com/photo-1491841550275-ad7854e35ca6?auto=format&amp;fit=crop&amp;w=1000&amp;q=80" class="corp-book-cover w-100 mb-3" style="height: 250px; object-fit: cover;" alt="Book cover">
                    <h3 class="h5">Practical Inheritance Structuring</h3>
                    <p>Readable and highly practical treatment of sensitive and complex estate matters.</p>
                    <a href="#" class="btn corp-btn-outline-brand w-100 mt-2">Purchase</a>
                </article>
            </div>
            <div class="col-lg-4" data-corp-reveal>
                <article class="corp-soft-card p-3 h-100">
                    <img src="https://images.unsplash.com/photo-1519682337058-a94d519337bc?auto=format&amp;fit=crop&amp;w=1000&amp;q=80" class="corp-book-cover w-100 mb-3" style="height: 250px; object-fit: cover;" alt="Book cover">
                    <h3 class="h5">Fatwa and Modern Financial Instruments</h3>
                    <p>Research-led reflections on emerging fintech products and contemporary market practice.</p>
                    <a href="#" class="btn corp-btn-outline-brand w-100 mt-2">Purchase</a>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="corp-section-space corp-bg-warm">
    <div class="container-xl">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
            <h2 class="corp-section-title mb-0" data-corp-reveal><?php esc_html_e('Industry Insights', 'consultancy'); ?></h2>
            <a href="<?php echo esc_url($blog_url); ?>" class="btn corp-btn-outline-brand"><?php esc_html_e('Read All Articles', 'consultancy'); ?></a>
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
                    <div class="col-lg-4" data-corp-reveal>
                        <article class="corp-soft-card corp-article-card h-100">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('large', array('class' => 'w-100', 'style' => 'height: 220px; object-fit: cover;')); ?>
                            <?php else : ?>
                                <img
                                    src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1000&q=80"
                                    class="w-100"
                                    style="height: 220px; object-fit: cover;"
                                    alt="Article"
                                />
                            <?php endif; ?>
                            <div class="p-4">
                                <p class="small text-uppercase text-secondary mb-1"><?php echo esc_html(get_the_date()); ?></p>
                                <h3 class="h5"><?php the_title(); ?></h3>
                                <a href="<?php the_permalink(); ?>" class="link-dark font-weight-bold" style="text-decoration: none; border-bottom: 1px solid currentColor; padding-bottom: 2px;"><?php esc_html_e('Read analysis', 'consultancy'); ?></a>
                            </div>
                        </article>
                    </div>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <div class="col-12" data-corp-reveal>
                    <div class="corp-soft-card p-4">
                        <p class="mb-0"><?php esc_html_e('No insights published yet. Check back soon for industry analysis.', 'consultancy'); ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="corp-section-space">
    <div class="container-xl">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7" data-corp-reveal>
                <h2 class="corp-section-title" data-corp-reveal><?php esc_html_e('Connect with the Firm', 'consultancy'); ?></h2>
                <p class="mb-4 lead"><?php esc_html_e('Stay informed on institutional seminars, policy briefings, and practical insights in Islamic finance and wealth structuring.', 'consultancy'); ?></p>
                <div class="d-flex gap-4 fs-3">
                    <a href="#" class="link-dark" style="color: var(--corp-primary-dark) !important;" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                    <a href="#" class="link-dark" style="color: var(--corp-primary-dark) !important;" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="link-dark" style="color: var(--corp-primary-dark) !important;" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-5" data-corp-reveal>
                <div class="ratio ratio-16x9 corp-soft-card p-2">
                    <iframe src="https://www.youtube.com/embed/aqz-KE-bpKQ" title="YouTube video" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="corp-section-space corp-bg-warm">
    <div class="container-xl text-center" data-corp-reveal>
        <h2 class="corp-section-title mb-4 mx-auto" style="padding-bottom: 25px;" data-corp-reveal><?php esc_html_e('Engage Our Consultancy', 'consultancy'); ?></h2>
        <p class="lead mb-5 mx-auto" style="max-width: 700px;"><?php esc_html_e('Schedule an exploratory consultation to discuss your institutional requirements or private wealth structuring needs.', 'consultancy'); ?></p>
        <a href="<?php echo esc_url($booking_url); ?>" class="btn corp-btn-brand btn-lg px-5 py-3"><?php esc_html_e('Schedule Consultation', 'consultancy'); ?></a>
    </div>
</section>

</div><!-- /.corp-page-wrapper -->

<script src="<?php echo esc_url(get_template_directory_uri() . '/assets/js/home2-corporate.js'); ?>"></script>
<?php
get_footer();
