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
<header class="ltc-hero">
    <img
        class="ltc-hero-img"
        src="https://blogs.worldbank.org/content/dam/sites/blogs/img/detail/mgr/shutterstock_1615256227.jpg"
        alt="Professional portrait setting"
    />
    <div class="container-xl ltc-hero-content py-5">
        <div class="row">
            <div class="col-lg-7" data-reveal>
                <p class="text-uppercase fw-semibold text-secondary"><?php esc_html_e('Islamic Finance Training & Advisory', 'consultancy'); ?></p>
                <h1 class="display-4 fw-bold mb-3" data-reveal><?php esc_html_e('Shariah Guidance Rooted in Scholarship and Practical Clarity', 'consultancy'); ?></h1>
                <p class="lead text-dark-emphasis mb-4">
                    <?php esc_html_e('Trusted consultancy across Islamic finance, estate planning, fintech, research, and public speaking, serving clients in the UK, Australia, France, and the United States.', 'consultancy'); ?>
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="<?php echo esc_url($booking_url); ?>" class="btn ltc-btn-brand btn-lg"><?php esc_html_e('Book a Consultation', 'consultancy'); ?></a>
                    <a href="<?php echo esc_url($services_url); ?>" class="btn ltc-btn-outline-brand btn-lg"><?php esc_html_e('Explore Services', 'consultancy'); ?></a>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="ltc-section-space">
    <div class="container-xl">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6" data-reveal>
                <h2 class="ltc-section-title" data-reveal><?php esc_html_e('A Scholarly Mission with Contemporary Relevance', 'consultancy'); ?></h2>
                <p>
                    <?php esc_html_e('Lote Tree Consultancy Ltd supports individuals, families, businesses, and institutions seeking dependable, rigorous, and practical Shariah guidance.', 'consultancy'); ?>
                </p>
                <p class="ltc-quote-box mb-0">
                    <?php esc_html_e('Whoever remains mindful of Allah, He will make a way out for them.', 'consultancy'); ?>
                </p>
            </div>
            <div class="col-lg-6" data-reveal>
                <div class="ltc-soft-card p-4">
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

<section class="ltc-section-space ltc-bg-warm">
    <div class="container-xl">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
            <h2 class="ltc-section-title mb-0" data-reveal><?php esc_html_e('Core Services', 'consultancy'); ?></h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-xl-4" data-reveal>
                <a class="text-decoration-none" href="<?php echo esc_url($services_url . '#estate-planning'); ?>">
                    <article class="ltc-soft-card p-4 h-100">
                        <span class="ltc-icon-badge mb-3"><i class="bi bi-shield-check"></i></span>
                        <h3 class="h5"><?php esc_html_e('Islamic Estate Planning', 'consultancy'); ?></h3>
                        <p class="text-dark-emphasis mb-0"><?php esc_html_e('Shariah-compliant wills and legacy structures for family security.', 'consultancy'); ?></p>
                    </article>
                </a>
            </div>
            <div class="col-md-6 col-xl-4" data-reveal>
                <a class="text-decoration-none" href="<?php echo esc_url($services_url . '#finance'); ?>">
                    <article class="ltc-soft-card p-4 h-100">
                        <span class="ltc-icon-badge mb-3"><i class="bi bi-bank"></i></span>
                        <h3 class="h5"><?php esc_html_e('Islamic Finance Advisory', 'consultancy'); ?></h3>
                        <p class="text-dark-emphasis mb-0"><?php esc_html_e('Product review, compliance guidance, and strategic Shariah consultation.', 'consultancy'); ?></p>
                    </article>
                </a>
            </div>
            <div class="col-md-6 col-xl-4" data-reveal>
                <a class="text-decoration-none" href="<?php echo esc_url($services_url . '#speaking'); ?>">
                    <article class="ltc-soft-card p-4 h-100">
                        <span class="ltc-icon-badge mb-3"><i class="bi bi-mic"></i></span>
                        <h3 class="h5"><?php esc_html_e('Workshops & Public Speaking', 'consultancy'); ?></h3>
                        <p class="text-dark-emphasis mb-0"><?php esc_html_e('Seminars and keynote sessions for institutions, teams, and events.', 'consultancy'); ?></p>
                    </article>
                </a>
            </div>
        </div>
    </div>
</section>

<section class="ltc-section-space ltc-offer-shell">
    <div class="container-xl">
        <div class="row align-items-end g-4 mb-4">
            <div class="col-lg-8" data-reveal>
                <h2 class="ltc-section-title mb-3" data-reveal><?php esc_html_e('What Do We Offer ?', 'consultancy'); ?></h2>
                <p class="lead mb-0"><?php esc_html_e('Specialist Shariah consultancy designed for ethical growth, family confidence, and practical implementation across modern financial and institutional contexts.', 'consultancy'); ?></p>
            </div>
            <div class="col-lg-4 text-lg-end" data-reveal>
                <a href="<?php echo esc_url($services_url); ?>" class="btn ltc-btn-outline-brand"><?php esc_html_e('View All Services', 'consultancy'); ?></a>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-xl-4" data-reveal>
                <article class="ltc-soft-card ltc-offer-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="ltc-offer-number">01</span>
                        <i class="bi bi-bank fs-4 text-secondary"></i>
                    </div>
                    <h3 class="h5"><?php esc_html_e('Islamic Finance', 'consultancy'); ?></h3>
                    <p><?php esc_html_e('Delivering expert Shariah advisory in Islamic finance, ensuring compliance with Shariah principles, promoting ethical practices, and guiding clients towards sustainable and responsible growth.', 'consultancy'); ?></p>
                    <a class="ltc-offer-link" href="<?php echo esc_url($services_url . '#finance'); ?>"><?php esc_html_e('Find out more', 'consultancy'); ?></a>
                </article>
            </div>
            <div class="col-md-6 col-xl-4" data-reveal>
                <article class="ltc-soft-card ltc-offer-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="ltc-offer-number">02</span>
                        <i class="bi bi-shield-check fs-4 text-secondary"></i>
                    </div>
                    <h3 class="h5"><?php esc_html_e('Islamic Estate Planning', 'consultancy'); ?></h3>
                    <p><?php esc_html_e('Our Islamic estate planning service helps individuals and families ensure their assets are distributed in accordance with Islamic principles. We ensure that your wishes are respected and the heirs remain happy.', 'consultancy'); ?></p>
                    <a class="ltc-offer-link" href="<?php echo esc_url($services_url . '#estate-planning'); ?>"><?php esc_html_e('Find Out More', 'consultancy'); ?></a>
                </article>
            </div>
            <div class="col-md-6 col-xl-4" data-reveal>
                <article class="ltc-soft-card ltc-offer-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="ltc-offer-number">03</span>
                        <i class="bi bi-cpu fs-4 text-secondary"></i>
                    </div>
                    <h3 class="h5"><?php esc_html_e('Islamic Fintech', 'consultancy'); ?></h3>
                    <p><?php esc_html_e('Providing expert guidance on Islamic fintech rules and regulations, ensuring compliance with Shariah principles, and helping businesses navigate the evolving landscape of ethical financial technology solutions.', 'consultancy'); ?></p>
                    <a class="ltc-offer-link" href="<?php echo esc_url($booking_url); ?>"><?php esc_html_e('Find out more', 'consultancy'); ?></a>
                </article>
            </div>
            <div class="col-md-6 col-xl-4" data-reveal>
                <article class="ltc-soft-card ltc-offer-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="ltc-offer-number">04</span>
                        <i class="bi bi-people fs-4 text-secondary"></i>
                    </div>
                    <h3 class="h5"><?php esc_html_e('Workshops & Seminars', 'consultancy'); ?></h3>
                    <p><?php esc_html_e('Offering specialized workshops and seminars on Islamic Shariah consultancy, providing in-depth knowledge and practical insights to enhance understanding of Shariah principles in business and finance.', 'consultancy'); ?></p>
                    <a class="ltc-offer-link" href="<?php echo esc_url($services_url . '#speaking'); ?>"><?php esc_html_e('Find Out More', 'consultancy'); ?></a>
                </article>
            </div>
            <div class="col-md-6 col-xl-4" data-reveal>
                <article class="ltc-soft-card ltc-offer-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="ltc-offer-number">05</span>
                        <i class="bi bi-mic fs-4 text-secondary"></i>
                    </div>
                    <h3 class="h5"><?php esc_html_e('Invite As A Speaker', 'consultancy'); ?></h3>
                    <p><?php esc_html_e('Invite Shaykh Ibrahim at one of your events. His expertise showcase Islamic financial principles, ethical investment practices, and Shariah-compliant business models.', 'consultancy'); ?></p>
                    <a class="ltc-offer-link" href="<?php echo esc_url($services_url . '#speaking'); ?>"><?php esc_html_e('Find Out More', 'consultancy'); ?></a>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="ltc-section-space ltc-bg-warm">
    <div class="container-xl">
        <div class="ltc-soft-card ltc-about-split overflow-hidden">
            <div class="row g-0 align-items-stretch">
                <div class="col-lg-6" data-reveal>
                    <div class="ltc-about-copy h-100 d-flex flex-column justify-content-center">
                        <h2 class="ltc-section-title" data-reveal><?php esc_html_e('About Us', 'consultancy'); ?></h2>
                        <p><?php esc_html_e('At Lotetree Shariah Consultancy, we specialise in providing expert guidance on Shariah principles and Islamic finance. Our firm is dedicated to helping businesses, financial institutions, and individuals navigate the complexities of Shariah-compliant practices.', 'consultancy'); ?></p>
                        <p class="text-dark-emphasis mb-4"><?php esc_html_e('We combine scholarly rigor with practical delivery so clients can move from uncertainty to confident action.', 'consultancy'); ?></p>
                        <div class="row g-4">
                            <div class="col-sm-6">
                                <div class="ltc-about-metric">
                                    <strong><?php esc_html_e('Global', 'consultancy'); ?></strong>
                                    <span><?php esc_html_e('Support for clients across the UK, Europe, Australia, and the United States.', 'consultancy'); ?></span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="ltc-about-metric">
                                    <strong><?php esc_html_e('Practical', 'consultancy'); ?></strong>
                                    <span><?php esc_html_e('Guidance tailored for institutions, professionals, and families.', 'consultancy'); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a class="btn ltc-btn-brand" href="<?php echo esc_url(consultancy_get_page_url('about', '/about/')); ?>"><?php esc_html_e('View Our Gallery', 'consultancy'); ?></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-reveal>
                    <div class="ltc-about-photo h-100"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="ltc-tree-divider"></div>

<section class="ltc-section-space">
    <div class="container-xl">
        <div class="row g-4 align-items-end mb-4">
            <div class="col-lg-8" data-reveal>
                <h2 class="ltc-section-title mb-3" data-reveal><?php esc_html_e('Client Testimonials', 'consultancy'); ?></h2>
                <p class="lead mb-0"><?php esc_html_e('Feedback from professionals, institutions, and families who value clarity, scholarship, and dependable Shariah guidance.', 'consultancy'); ?></p>
            </div>
            <div class="col-lg-4 text-lg-end" data-reveal>
                <a class="btn ltc-btn-outline-brand btn-sm" href="<?php echo esc_url($testimonials_url); ?>"><?php esc_html_e('View all', 'consultancy'); ?></a>
            </div>
        </div>
        <div class="ltc-testimonial-wrap" data-reveal>
            <div class="ltc-testimonial-slider owl-carousel owl-theme">
                <article class="ltc-soft-card ltc-testimonial-card p-4 h-100">
                    <div class="ltc-stars mb-3">★★★★★</div>
                    <p class="mb-3"><?php esc_html_e('The guidance was both academically robust and practically implementable. We felt confident in every decision that followed.', 'consultancy'); ?></p>
                    <p><strong><?php esc_html_e('A. Rahman', 'consultancy'); ?></strong><br><?php esc_html_e('Solicitor, United Kingdom', 'consultancy'); ?></p>
                </article>
                <article class="ltc-soft-card ltc-testimonial-card p-4 h-100">
                    <div class="ltc-stars mb-3">★★★★★</div>
                    <p class="mb-3"><?php esc_html_e('Exceptional clarity and professionalism. The estate planning consultation brought complete peace of mind to our family.', 'consultancy'); ?></p>
                    <p><strong><?php esc_html_e('S. Khan', 'consultancy'); ?></strong><br><?php esc_html_e('Healthcare Professional, Australia', 'consultancy'); ?></p>
                </article>
                <article class="ltc-soft-card ltc-testimonial-card p-4 h-100">
                    <div class="ltc-stars mb-3">★★★★★</div>
                    <p class="mb-3"><?php esc_html_e('Our organisation needed practical Shariah guidance with commercial awareness. The advice was precise, balanced, and easy to implement.', 'consultancy'); ?></p>
                    <p><strong><?php esc_html_e('F. Mansour', 'consultancy'); ?></strong><br><?php esc_html_e('Product Director, France', 'consultancy'); ?></p>
                </article>
                <article class="ltc-soft-card ltc-testimonial-card p-4 h-100">
                    <div class="ltc-stars mb-3">★★★★★</div>
                    <p class="mb-3"><?php esc_html_e('The workshop delivery was clear, engaging, and genuinely useful for our team. Participants left with practical understanding, not just theory.', 'consultancy'); ?></p>
                    <p><strong><?php esc_html_e('N. Karim', 'consultancy'); ?></strong><br><?php esc_html_e('Community Director, Australia', 'consultancy'); ?></p>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="ltc-section-space ltc-bg-warm">
    <div class="container-xl">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
            <h2 class="ltc-section-title mb-0" data-reveal><?php esc_html_e('Publications', 'consultancy'); ?></h2>
            <a href="<?php echo esc_url($books_url); ?>" class="btn ltc-btn-outline-brand"><?php esc_html_e('View All Books', 'consultancy'); ?></a>
        </div>
    </div>
    <div class="container-xl">
        <div class="ltc-soft-card p-4 mb-4" data-reveal>

            <div class="row g-4 align-items-center">
                <div class="col-md-4">
                    <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&amp;fit=crop&amp;w=1000&amp;q=80" class="ltc-book-cover w-100" style="height: 310px" alt="Latest publication">
                </div>
                <div class="col-md-8">
                    <p class="small text-uppercase text-secondary mb-2">Featured Latest Publication</p>
                    <h2 class="h3" data-reveal>Islamic Wealth, Legacy, and Responsibility</h2>
                    <p>Comprehensive guidance on preserving wealth ethically, structuring inheritance, and advancing social benefit through principled planning.</p>
                    <a href="#" class="btn ltc-btn-brand">Purchase on Amazon</a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4" data-reveal>
                <article class="ltc-soft-card p-3 h-100">
                    <img src="https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&amp;fit=crop&amp;w=1000&amp;q=80" class="ltc-book-cover w-100 mb-3" style="height: 250px" alt="Book cover">
                    <h3 class="h5">Foundations of Contemporary Islamic Finance</h3>
                    <p>Applied frameworks for practitioners and advisors.</p>
                    <a href="#" class="btn ltc-btn-outline-brand">Purchase</a>
                </article>
            </div>
            <div class="col-lg-4" data-reveal>
                <article class="ltc-soft-card p-3 h-100">
                    <img src="https://images.unsplash.com/photo-1491841550275-ad7854e35ca6?auto=format&amp;fit=crop&amp;w=1000&amp;q=80" class="ltc-book-cover w-100 mb-3" style="height: 250px" alt="Book cover">
                    <h3 class="h5">Practical Inheritance in Muslim Families</h3>
                    <p>Readable and practical treatment of sensitive inheritance matters.</p>
                    <a href="#" class="btn ltc-btn-outline-brand">Purchase</a>
                </article>
            </div>
            <div class="col-lg-4" data-reveal>
                <article class="ltc-soft-card p-3 h-100">
                    <img src="https://images.unsplash.com/photo-1519682337058-a94d519337bc?auto=format&amp;fit=crop&amp;w=1000&amp;q=80" class="ltc-book-cover w-100 mb-3" style="height: 250px" alt="Book cover">
                    <h3 class="h5">Fatwa and Modern Financial Instruments</h3>
                    <p>Research-led reflections on emerging products and market practice.</p>
                    <a href="#" class="btn ltc-btn-outline-brand">Purchase</a>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="ltc-section-space ltc-bg-warm">
    <div class="container-xl">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
            <h2 class="ltc-section-title mb-0" data-reveal><?php esc_html_e('Latest Articles', 'consultancy'); ?></h2>
            <a href="<?php echo esc_url($blog_url); ?>" class="btn ltc-btn-outline-brand"><?php esc_html_e('Read More', 'consultancy'); ?></a>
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
                        <article class="ltc-soft-card ltc-article-card h-100">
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
                    <div class="ltc-soft-card p-4">
                        <p class="mb-0"><?php esc_html_e('No articles yet. Publish your first post to populate this section.', 'consultancy'); ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="ltc-section-space">
    <div class="container-xl">
        <div class="row g-4 align-items-center">
            <div class="col-lg-7" data-reveal>
                <h2 class="ltc-section-title" data-reveal><?php esc_html_e('Follow Lote Tree Consultancy', 'consultancy'); ?></h2>
                <p class="mb-4"><?php esc_html_e('Stay connected for upcoming seminars, weekly reflections, and practical guidance in Islamic finance and estate planning.', 'consultancy'); ?></p>
                <div class="d-flex gap-3 fs-4">
                    <a href="#" class="link-dark" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="link-dark" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                    <a href="#" class="link-dark" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="link-dark" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-5" data-reveal>
                <div class="ratio ratio-16x9 ltc-soft-card p-2">
                    <iframe src="https://www.youtube.com/embed/aqz-KE-bpKQ" title="YouTube video" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ltc-section-space ltc-bg-warm">
    <div class="container-xl text-center" data-reveal>
        <h2 class="mb-3" data-reveal><?php esc_html_e('Begin Your Consultation Journey', 'consultancy'); ?></h2>
        <p class="mb-4"><?php esc_html_e('Schedule directly online with transparent pricing and instant confirmation.', 'consultancy'); ?></p>
        <a href="<?php echo esc_url($booking_url); ?>" class="btn ltc-btn-brand btn-lg px-5"><?php esc_html_e('Book Now', 'consultancy'); ?></a>
    </div>
</section>

<?php
get_footer();
